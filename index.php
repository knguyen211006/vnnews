<?php
/**
 * VNNews CMS - Pure PHP (5.4+ / 7.x / 8.x) Front Controller & Router
 */

error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);

if (function_exists('session_status')) {
    $needSession = (session_status() === PHP_SESSION_NONE);
} else {
    $needSession = (session_id() === '');
}
if ($needSession) {
    $started = @session_start();
    if (!$started) {
        $fallbackSessionDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'vnnews_sessions';
        if (!is_dir($fallbackSessionDir)) {
            @mkdir($fallbackSessionDir, 0777, true);
        }
        if (is_dir($fallbackSessionDir)) {
            session_save_path($fallbackSessionDir);
            @session_start();
        }
    }
}

date_default_timezone_set('Asia/Ho_Chi_Minh');

define('BASE_PATH', __DIR__);
define('ROOT_PATH', __DIR__);

require_once BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/core/Helpers.php';
require_once BASE_PATH . '/core/Auth.php';
require_once BASE_PATH . '/core/Services.php';

require_once BASE_PATH . '/controllers/PublicController.php';
require_once BASE_PATH . '/controllers/AuthController.php';
require_once BASE_PATH . '/controllers/AuthorController.php';
require_once BASE_PATH . '/controllers/AdminController.php';

// Determine HTTP method (with _method spoofing for HTML forms)
$method = strtoupper(isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET');
if ($method === 'POST' && !empty($_POST['_method'])) {
    $spoofed = strtoupper(trim((string) $_POST['_method']));
    if (in_array($spoofed, array('PUT', 'PATCH', 'DELETE'), true)) {
        $method = $spoofed;
    }
}

// Parse request path relative to base_path_prefix()
$requestUri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
$path = parse_url($requestUri, PHP_URL_PATH);
if (!is_string($path)) {
    $path = '/';
}

$prefix = base_path_prefix();
if ($prefix !== '' && strpos($path, $prefix) === 0) {
    $path = substr($path, strlen($prefix));
}
if ($path === '' || $path[0] !== '/') {
    $path = '/' . $path;
}
if ($path !== '/' && substr($path, -1) === '/') {
    $path = rtrim($path, '/');
}

// Global error handler for uncaught exceptions
try {
    // 1. Auth routes
    if ($path === '/dang-nhap') {
        $ctrl = new AuthController();
        if ($method === 'GET') { $ctrl->showLogin(); exit; }
        if ($method === 'POST') { $ctrl->login(); exit; }
    }
    if ($path === '/dang-ky') {
        $ctrl = new AuthController();
        if ($method === 'GET') { $ctrl->showRegister(); exit; }
        if ($method === 'POST') { $ctrl->register(); exit; }
    }
    if ($path === '/dang-xuat' && $method === 'POST') {
        (new AuthController())->logout();
        exit;
    }
    if ($path === '/quen-mat-khau') {
        $ctrl = new AuthController();
        if ($method === 'GET') { $ctrl->showForgot(); exit; }
        if ($method === 'POST') { $ctrl->sendReset(); exit; }
    }
    if ($path === '/dat-lai-mat-khau' && $method === 'POST') {
        (new AuthController())->updatePassword();
        exit;
    }
    if (preg_match('#^/dat-lai-mat-khau/([A-Za-z0-9\-_]+)$#', $path, $m) && $method === 'GET') {
        (new AuthController())->showReset($m[1]);
        exit;
    }

    // 2. Dashboard (Author & Admin)
    if (strpos($path, '/dashboard') === 0) {
        // Admin routes: /dashboard/admin/...
        if (strpos($path, '/dashboard/admin') === 0) {
            $admin = new AdminController();

            if ($path === '/dashboard/admin/moderation' && $method === 'GET') {
                $admin->moderationIndex();
                exit;
            }
            if (preg_match('#^/dashboard/admin/moderation/(\d+)/preview$#', $path, $m) && $method === 'GET') {
                $admin->moderationPreview((int) $m[1]);
                exit;
            }
            if (preg_match('#^/dashboard/admin/moderation/(\d+)/approve$#', $path, $m) && $method === 'POST') {
                $admin->approvePost((int) $m[1]);
                exit;
            }
            if (preg_match('#^/dashboard/admin/moderation/(\d+)/reject$#', $path, $m) && $method === 'POST') {
                $admin->rejectPost((int) $m[1]);
                exit;
            }
            if ($path === '/dashboard/admin/moderation/bulk' && $method === 'POST') {
                $admin->bulkModeration();
                exit;
            }
            if (preg_match('#^/dashboard/admin/posts/(\d+)/unpublish$#', $path, $m) && $method === 'POST') {
                $admin->unpublishPost((int) $m[1]);
                exit;
            }

            // Categories
            if ($path === '/dashboard/admin/categories') {
                if ($method === 'GET') { $admin->categoriesIndex(); exit; }
                if ($method === 'POST') { $admin->categoriesStore(); exit; }
            }
            if (preg_match('#^/dashboard/admin/categories/(\d+)$#', $path, $m)) {
                if (in_array($method, array('PUT', 'PATCH', 'POST'), true)) { $admin->categoriesUpdate((int) $m[1]); exit; }
                if ($method === 'DELETE') { $admin->categoriesDestroy((int) $m[1]); exit; }
            }

            // Tags
            if ($path === '/dashboard/admin/tags') {
                if ($method === 'GET') { $admin->tagsIndex(); exit; }
                if ($method === 'POST') { $admin->tagsStore(); exit; }
            }
            if ($path === '/dashboard/admin/tags/merge' && $method === 'POST') {
                $admin->tagsMerge();
                exit;
            }
            if (preg_match('#^/dashboard/admin/tags/(\d+)$#', $path, $m) && $method === 'DELETE') {
                $admin->tagsDestroy((int) $m[1]);
                exit;
            }

            // Users
            if ($path === '/dashboard/admin/users') {
                if ($method === 'GET') { $admin->usersIndex(); exit; }
                if ($method === 'POST') { $admin->usersStore(); exit; }
            }
            if (preg_match('#^/dashboard/admin/users/(\d+)/toggle-active$#', $path, $m) && in_array($method, array('PATCH', 'POST'), true)) {
                $admin->usersToggle((int) $m[1]);
                exit;
            }
            if (preg_match('#^/dashboard/admin/users/(\d+)$#', $path, $m) && $method === 'DELETE') {
                $admin->usersDestroy((int) $m[1]);
                exit;
            }

            // Comments
            if ($path === '/dashboard/admin/comments' && $method === 'GET') {
                $admin->commentsIndex();
                exit;
            }
            if (preg_match('#^/dashboard/admin/comments/(\d+)/status$#', $path, $m) && in_array($method, array('PATCH', 'POST'), true)) {
                $admin->commentsStatus((int) $m[1]);
                exit;
            }
            if (preg_match('#^/dashboard/admin/comments/(\d+)$#', $path, $m) && $method === 'DELETE') {
                $admin->commentsDestroy((int) $m[1]);
                exit;
            }

            // Settings
            if ($path === '/dashboard/admin/settings') {
                if ($method === 'GET') { $admin->settingsEdit(); exit; }
                if (in_array($method, array('PUT', 'POST'), true)) { $admin->settingsUpdate(); exit; }
            }

            abort_http(404, 'Trang quản trị không tồn tại.');
        }

        // Author routes
        $author = new AuthorController();
        if ($path === '/dashboard' && $method === 'GET') {
            $author->dashboard();
            exit;
        }
        if ($path === '/dashboard/profile') {
            if ($method === 'GET') { $author->profile(); exit; }
            if (in_array($method, array('PUT', 'POST'), true)) { $author->updateProfile(); exit; }
        }
        if ($path === '/dashboard/profile/password' && in_array($method, array('PUT', 'POST'), true)) {
            $author->updatePassword();
            exit;
        }
        if ($path === '/dashboard/posts/autosave' && $method === 'POST') {
            $author->postsAutosave();
            exit;
        }
        if ($path === '/dashboard/upload-image' && $method === 'POST') {
            $author->uploadEditorImage();
            exit;
        }
        if ($path === '/dashboard/posts') {
            if ($method === 'GET') { $author->postsIndex(); exit; }
            if ($method === 'POST') { $author->postsStore(); exit; }
        }
        if ($path === '/dashboard/posts/create' && $method === 'GET') {
            $author->postsCreate();
            exit;
        }
        if (preg_match('#^/dashboard/posts/(\d+)/edit$#', $path, $m) && $method === 'GET') {
            $author->postsEdit((int) $m[1]);
            exit;
        }
        if (preg_match('#^/dashboard/posts/(\d+)/submit$#', $path, $m) && $method === 'POST') {
            $author->postsSubmit((int) $m[1]);
            exit;
        }
        if (preg_match('#^/dashboard/posts/(\d+)$#', $path, $m)) {
            if (in_array($method, array('PUT', 'PATCH', 'POST'), true)) { $author->postsUpdate((int) $m[1]); exit; }
            if ($method === 'DELETE') { $author->postsDestroy((int) $m[1]); exit; }
        }

        abort_http(404, 'Trang dashboard không tồn tại.');
    }

    // 3. Public routes
    $pub = new PublicController();

    if ($path === '/' && $method === 'GET') {
        $pub->home();
        exit;
    }
    if ($path === '/sitemap.xml' && $method === 'GET') {
        $pub->sitemap();
        exit;
    }
    if (preg_match('#^/chuyen-muc/([a-z0-9\-]+)$#', $path, $m) && $method === 'GET') {
        $pub->category($m[1]);
        exit;
    }
    if (preg_match('#^/tag/([a-z0-9\-]+)$#', $path, $m) && $method === 'GET') {
        $pub->tag($m[1]);
        exit;
    }
    if (preg_match('#^/tac-gia/(\d+)$#', $path, $m) && $method === 'GET') {
        $pub->author((int) $m[1]);
        exit;
    }
    if ($path === '/tim-kiem' && $method === 'GET') {
        $pub->search();
        exit;
    }
    if (preg_match('#^/bai-viet/(\d+)/binh-luan$#', $path, $m) && $method === 'POST') {
        $pub->storeComment((int) $m[1]);
        exit;
    }
    if (preg_match('#^/([a-z0-9\-]+)/([a-z0-9\-]+)$#', $path, $m) && $method === 'GET') {
        $pub->postDetail($m[1], $m[2]);
        exit;
    }

    abort_http(404, 'Trang bạn tìm kiếm không tồn tại.');
} catch (Exception $ex) {
    error_log('[VNNews PHP] ' . $ex->getMessage() . ' in ' . $ex->getFile() . ':' . $ex->getLine());
    abort_http(500, 'Đã xảy ra lỗi hệ thống: ' . $ex->getMessage());
} catch (Throwable $ex) {
    error_log('[VNNews PHP] ' . $ex->getMessage() . ' in ' . $ex->getFile() . ':' . $ex->getLine());
    abort_http(500, 'Đã xảy ra lỗi hệ thống: ' . $ex->getMessage());
}
