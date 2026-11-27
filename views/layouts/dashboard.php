<?php
$currentUser = Auth::user();
$isAdmin = Auth::isAdmin();
$pendingCount = $isAdmin ? (int) db_scalar("SELECT COUNT(*) FROM posts WHERE status = 'pending' AND deleted_at IS NULL") : 0;
$pageTitle = isset($title) ? $title : (isset($pageTitle) ? $pageTitle : 'Bảng điều khiển - VNNews CMS');

$reqPath = parse_url((isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/'), PHP_URL_PATH);
$prefix = base_path_prefix();
if ($prefix !== '' && strpos((string) $reqPath, $prefix) === 0) {
    $reqPath = substr((string) $reqPath, strlen($prefix));
}
?>
<!DOCTYPE html>
<html lang="vi" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <link rel="icon" type="image/x-icon" href="<?php echo e(app_url('/favicon.ico')); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body { font-family: 'Be Vietnam Pro', sans-serif; }
        .sidebar-wrapper {
            width: 265px;
            min-height: 100vh;
            background: #1e293b;
            color: #e2e8f0;
            flex-shrink: 0;
        }
        .sidebar-wrapper .nav-link {
            color: #cbd5e1;
            border-radius: 0.5rem;
            padding: 0.6rem 0.9rem;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-size: 0.92rem;
            transition: all 0.2s;
        }
        .sidebar-wrapper .nav-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .sidebar-wrapper .nav-link.active { background: #0d6efd; color: #fff; font-weight: 600; }
        .sidebar-heading {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94a3b8;
            padding: 0.9rem 0.9rem 0.35rem;
            font-weight: 700;
        }
    </style>

    <script>
        (function() {
            const saved = localStorage.getItem('vnnews_theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', saved);
        })();
    </script>
</head>
<body class="bg-body-tertiary">
<div class="d-flex min-vh-100">

    <!-- Sidebar Desktop -->
    <aside class="sidebar-wrapper d-none d-lg-flex flex-column p-3">
        <a href="<?php echo e(app_url('/dashboard')); ?>" class="text-white text-decoration-none d-flex align-items-center gap-2 px-2 pb-3 border-bottom border-secondary mb-2">
            <i class="bi bi-newspaper fs-4 text-primary"></i>
            <span class="fs-5 fw-bold">VNNews <span class="text-info">CMS</span></span>
        </a>

        <div class="sidebar-heading"><?php echo (isset($currentUser['role']) ? $currentUser['role'] : 'user') === 'user' ? 'Tài khoản Độc giả' : 'Không gian Tác giả'; ?></div>
        <ul class="nav flex-column">
            <?php if (in_array((isset($currentUser['role']) ? $currentUser['role'] : ''), array('admin', 'author'), true)): ?>
                <li class="nav-item">
                    <a href="<?php echo e(app_url('/dashboard')); ?>" class="nav-link <?php echo ($reqPath === '/dashboard') ? 'active' : ''; ?>">
                        <i class="bi bi-speedometer2"></i> Tổng quan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(app_url('/dashboard/posts')); ?>" class="nav-link <?php echo (strpos($reqPath, '/dashboard/posts') === 0 && $reqPath !== '/dashboard/posts/create') ? 'active' : ''; ?>">
                        <i class="bi bi-file-earmark-richtext"></i> Bài viết của tôi
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(app_url('/dashboard/posts/create')); ?>" class="nav-link <?php echo ($reqPath === '/dashboard/posts/create') ? 'active' : ''; ?>">
                        <i class="bi bi-pencil-square"></i> Viết bài mới
                    </a>
                </li>
            <?php endif; ?>
            <li class="nav-item">
                <a href="<?php echo e(app_url('/dashboard/profile')); ?>" class="nav-link <?php echo ($reqPath === '/dashboard/profile') ? 'active' : ''; ?>">
                    <i class="bi bi-person-badge"></i> Hồ sơ cá nhân
                </a>
            </li>
        </ul>

        <?php if ($isAdmin): ?>
            <div class="sidebar-heading mt-2">Quản trị Hệ thống (Admin)</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="<?php echo e(app_url('/dashboard/admin/moderation')); ?>" class="nav-link <?php echo (strpos($reqPath, '/dashboard/admin/moderation') === 0) ? 'active' : ''; ?>">
                        <i class="bi bi-check2-square"></i> Duyệt bài viết
                        <?php if ($pendingCount > 0): ?>
                            <span class="badge bg-danger ms-auto rounded-pill"><?php echo $pendingCount; ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(app_url('/dashboard/admin/categories')); ?>" class="nav-link <?php echo (strpos($reqPath, '/dashboard/admin/categories') === 0) ? 'active' : ''; ?>">
                        <i class="bi bi-folder2-open"></i> Quản lý Chuyên mục
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(app_url('/dashboard/admin/tags')); ?>" class="nav-link <?php echo (strpos($reqPath, '/dashboard/admin/tags') === 0) ? 'active' : ''; ?>">
                        <i class="bi bi-tags-fill"></i> Quản lý Thẻ (Tags)
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(app_url('/dashboard/admin/comments')); ?>" class="nav-link <?php echo (strpos($reqPath, '/dashboard/admin/comments') === 0) ? 'active' : ''; ?>">
                        <i class="bi bi-chat-left-dots-fill"></i> Quản lý Bình luận
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(app_url('/dashboard/admin/users')); ?>" class="nav-link <?php echo (strpos($reqPath, '/dashboard/admin/users') === 0) ? 'active' : ''; ?>">
                        <i class="bi bi-people-fill"></i> Quản lý Người dùng
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(app_url('/dashboard/admin/settings')); ?>" class="nav-link <?php echo (strpos($reqPath, '/dashboard/admin/settings') === 0) ? 'active' : ''; ?>">
                        <i class="bi bi-sliders"></i> Cài đặt Hệ thống
                    </a>
                </li>
            </ul>
        <?php endif; ?>

        <div class="mt-auto pt-3 border-top border-secondary">
            <a href="<?php echo e(app_url('/')); ?>" class="btn btn-outline-light btn-sm w-100 mb-2" target="_blank">
                <i class="bi bi-box-arrow-up-right me-1"></i>Xem Trang Độc Giả
            </a>
            <form action="<?php echo e(app_url('/dang-xuat')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-danger btn-sm w-100">
                    <i class="bi bi-box-arrow-right me-1"></i>Đăng xuất
                </button>
            </form>
        </div>
    </aside>

    <!-- Nội dung bên phải -->
    <div class="flex-grow-1 d-flex flex-column min-vh-100" style="min-width: 0;">
        <header class="navbar navbar-expand bg-body border-bottom px-3 py-2 shadow-sm">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h6 class="mb-0 fw-bold"><?php echo e(isset($headerTitle) ? $headerTitle : $pageTitle); ?></h6>
            </div>

            <div class="ms-auto d-flex align-items-center gap-3">
                <a href="<?php echo e(app_url('/')); ?>" class="btn btn-sm btn-outline-primary d-none d-sm-inline-flex align-items-center gap-1" target="_blank">
                    <i class="bi bi-globe2"></i> Xem trang chủ
                </a>

                <button type="button" id="dashThemeBtn" class="btn btn-sm btn-outline-secondary" title="Đổi giao diện Sáng / Tối">
                    <i class="bi bi-moon-stars-fill" id="dashThemeIcon"></i>
                </button>

                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-body dropdown-toggle" data-bs-toggle="dropdown">
                        <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold" style="width: 34px; height: 34px; font-size: 0.85rem;">
                            <?php echo e(user_initials(isset($currentUser['name']) ? $currentUser['name'] : 'U')); ?>
                        </span>
                        <div class="d-none d-md-block lh-sm text-start">
                            <?php $cleanDashName = trim((string) preg_replace('/\s*\(.*?\)\s*/', '', (string) (isset($currentUser['name']) ? $currentUser['name'] : ''))); ?>
                            <div class="fw-semibold small"><?php echo e($cleanDashName !== '' ? $cleanDashName : (isset($currentUser['name']) ? $currentUser['name'] : '')); ?></div>
                            <span class="badge <?php echo $isAdmin ? 'bg-danger' : 'bg-info text-dark'; ?>" style="font-size: 0.68rem;">
                                <?php echo strtoupper(e(isset($currentUser['role']) ? $currentUser['role'] : 'author')); ?>
                            </span>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 small">
                        <li><a class="dropdown-item" href="<?php echo e(app_url('/dashboard/profile')); ?>"><i class="bi bi-person-badge me-2"></i>Hồ sơ cá nhân</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(app_url('/dashboard/posts/create')); ?>"><i class="bi bi-pencil-square me-2"></i>Viết bài mới</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="<?php echo e(app_url('/dang-xuat')); ?>" method="POST" class="m-0">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="dropdown-item text-danger fw-semibold">
                                    <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

                <form action="<?php echo e(app_url('/dang-xuat')); ?>" method="POST" class="m-0">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Đăng xuất">
                        <i class="bi bi-box-arrow-right"></i> <span class="d-none d-xl-inline">Đăng xuất</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="p-3 p-md-4 flex-grow-1">
            <?php include ROOT_PATH . '/views/components/alert-toast.php'; ?>
            <?php echo $content; ?>
        </main>
    </div>
</div>

<!-- Offcanvas Mobile Sidebar -->
<div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header border-bottom border-secondary">
        <h5 class="offcanvas-title fw-bold">VNNews CMS</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
        <a href="<?php echo e(app_url('/dashboard')); ?>" class="btn btn-outline-light btn-sm mb-2 text-start">Tổng quan</a>
        <a href="<?php echo e(app_url('/dashboard/posts')); ?>" class="btn btn-outline-light btn-sm mb-2 text-start">Bài viết của tôi</a>
        <a href="<?php echo e(app_url('/dashboard/posts/create')); ?>" class="btn btn-outline-light btn-sm mb-2 text-start">Viết bài mới</a>
        <a href="<?php echo e(app_url('/dashboard/profile')); ?>" class="btn btn-outline-light btn-sm mb-2 text-start">Hồ sơ cá nhân</a>
        <?php if ($isAdmin): ?>
            <hr class="border-secondary">
            <a href="<?php echo e(app_url('/dashboard/admin/moderation')); ?>" class="btn btn-outline-warning btn-sm mb-2 text-start">Duyệt bài viết (<?php echo $pendingCount; ?>)</a>
            <a href="<?php echo e(app_url('/dashboard/admin/categories')); ?>" class="btn btn-outline-light btn-sm mb-2 text-start">Chuyên mục</a>
            <a href="<?php echo e(app_url('/dashboard/admin/tags')); ?>" class="btn btn-outline-light btn-sm mb-2 text-start">Thẻ (Tags)</a>
            <a href="<?php echo e(app_url('/dashboard/admin/comments')); ?>" class="btn btn-outline-light btn-sm mb-2 text-start">Bình luận</a>
            <a href="<?php echo e(app_url('/dashboard/admin/users')); ?>" class="btn btn-outline-light btn-sm mb-2 text-start">Người dùng</a>
            <a href="<?php echo e(app_url('/dashboard/admin/settings')); ?>" class="btn btn-outline-light btn-sm mb-2 text-start">Cài đặt</a>
        <?php endif; ?>
        <form action="<?php echo e(app_url('/dang-xuat')); ?>" method="POST" class="mt-auto">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-danger btn-sm w-100">Đăng xuất</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function() {
        const btn = document.getElementById('dashThemeBtn');
        const icon = document.getElementById('dashThemeIcon');
        function sync(theme) {
            if (!icon) return;
            icon.className = theme === 'dark' ? 'bi bi-sun-fill text-warning' : 'bi bi-moon-stars-fill';
        }
        sync(document.documentElement.getAttribute('data-bs-theme') || 'light');
        if (btn) {
            btn.addEventListener('click', function() {
                const curr = document.documentElement.getAttribute('data-bs-theme') || 'light';
                const next = curr === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-bs-theme', next);
                localStorage.setItem('vnnews_theme', next);
                sync(next);
            });
        }
    })();
</script>
</body>
</html>
