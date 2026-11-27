<?php
/**
 * AuthorController — Dashboard, Hồ sơ cá nhân & CRUD Bài viết của Tác giả/Admin (PHP thuần)
 */
class AuthorController
{
    public function dashboard()
    {
        Auth::requireRole(array('admin', 'author'));
        $user = Auth::user();
        $isAdmin = Auth::isAdmin();

        if ($isAdmin) {
            $stats = array(
                'total_posts'     => (int)db_scalar('SELECT COUNT(*) FROM posts WHERE deleted_at IS NULL'),
                'published_posts' => (int)db_scalar("SELECT COUNT(*) FROM posts WHERE status = 'published' AND deleted_at IS NULL"),
                'pending_posts'   => (int)db_scalar("SELECT COUNT(*) FROM posts WHERE status = 'pending' AND deleted_at IS NULL"),
                'rejected_posts'  => (int)db_scalar("SELECT COUNT(*) FROM posts WHERE status = 'rejected' AND deleted_at IS NULL"),
                'total_views'     => (int)db_scalar('SELECT COALESCE(SUM(views), 0) FROM posts WHERE deleted_at IS NULL'),
                'total_comments'  => (int)db_scalar('SELECT COUNT(*) FROM comments WHERE deleted_at IS NULL'),
            );
            $recentPosts = db_fetch_all("
                SELECT p.*, u.name AS author_name, c.name AS category_name
                FROM posts p
                INNER JOIN users u ON u.id = p.user_id
                INNER JOIN categories c ON c.id = p.category_id
                WHERE p.deleted_at IS NULL
                ORDER BY p.updated_at DESC
                LIMIT 6
            ");
        } else {
            $uid = (int)$user['id'];
            $stats = array(
                'total_posts'     => (int)db_scalar('SELECT COUNT(*) FROM posts WHERE user_id = ? AND deleted_at IS NULL', array($uid)),
                'published_posts' => (int)db_scalar("SELECT COUNT(*) FROM posts WHERE user_id = ? AND status = 'published' AND deleted_at IS NULL", array($uid)),
                'pending_posts'   => (int)db_scalar("SELECT COUNT(*) FROM posts WHERE user_id = ? AND status = 'pending' AND deleted_at IS NULL", array($uid)),
                'rejected_posts'  => (int)db_scalar("SELECT COUNT(*) FROM posts WHERE user_id = ? AND status = 'rejected' AND deleted_at IS NULL", array($uid)),
                'total_views'     => (int)db_scalar('SELECT COALESCE(SUM(views), 0) FROM posts WHERE user_id = ? AND deleted_at IS NULL', array($uid)),
                'total_comments'  => (int)db_scalar('SELECT COUNT(*) FROM comments cm INNER JOIN posts p ON p.id = cm.post_id WHERE p.user_id = ? AND cm.deleted_at IS NULL', array($uid)),
            );
            $recentPosts = db_fetch_all("
                SELECT p.*, u.name AS author_name, c.name AS category_name
                FROM posts p
                INNER JOIN users u ON u.id = p.user_id
                INNER JOIN categories c ON c.id = p.category_id
                WHERE p.user_id = ? AND p.deleted_at IS NULL
                ORDER BY p.updated_at DESC
                LIMIT 6
            ", array($uid));
        }

        // Thống kê lượt xem 30 ngày gần nhất cho biểu đồ Chart.js
        $chartLabels = array();
        $chartData = array();
        $rawViews = db_fetch_all("
            SELECT DATE(viewed_at) AS d, COUNT(*) AS cnt
            FROM post_views
            WHERE viewed_at >= DATE_SUB(CURDATE(), INTERVAL 29 DAY)
            GROUP BY DATE(viewed_at)
        ");
        $byDate = array();
        foreach ($rawViews as $rv) {
            $byDate[$rv['d']] = (int)$rv['cnt'];
        }
        for ($i = 29; $i >= 0; $i--) {
            $dateKey = date('Y-m-d', strtotime("-{$i} days"));
            $chartLabels[] = date('d/m', strtotime($dateKey));
            $chartData[] = isset($byDate[$dateKey]) ? $byDate[$dateKey] : 0;
        }

        view_render('dashboard.index', array(
            'title'       => $isAdmin ? 'Tổng quan Quản trị Toàn Hệ thống' : 'Bảng điều khiển Tác giả',
            'stats'       => $stats,
            'recentPosts' => $recentPosts,
            'chartLabels' => $chartLabels,
            'chartData'   => $chartData,
        ), 'dashboard');
    }

    public function profile()
    {
        Auth::requireRole(array('admin', 'author', 'user'));
        view_render('dashboard.profile', array(
            'title' => 'Hồ sơ cá nhân',
            'user'  => Auth::user(),
        ), 'dashboard');
    }

    public function updateProfile()
    {
        Auth::requireRole(array('admin', 'author', 'user'));
        verify_csrf();
        $user = Auth::user();
        $name = trim((string)(isset($_POST['name']) ? $_POST['name'] : $user['name']));
        $bio = trim((string)(isset($_POST['bio']) ? $_POST['bio'] : ''));

        if ($name === '') {
            flash_set('error', 'Họ tên không được để trống.');
            redirect_to('/dashboard/profile');
        }

        db_execute('UPDATE users SET name = ?, bio = ?, updated_at = NOW() WHERE id = ?', array($name, $bio, $user['id']));
        flash_set('success', 'Đã cập nhật hồ sơ cá nhân.');
        redirect_to('/dashboard/profile');
    }

    public function updatePassword()
    {
        Auth::requireRole(array('admin', 'author', 'user'));
        verify_csrf();
        $user = Auth::user();
        $current = (string)(isset($_POST['current_password']) ? $_POST['current_password'] : '');
        $newPass = (string)(isset($_POST['password']) ? $_POST['password'] : '');
        $confirm = (string)(isset($_POST['password_confirmation']) ? $_POST['password_confirmation'] : '');

        if (!password_verify($current, $user['password'])) {
            flash_set('error', 'Mật khẩu hiện tại không đúng.');
            redirect_to('/dashboard/profile');
        }
        if (strlen($newPass) < 6 || $newPass !== $confirm) {
            flash_set('error', 'Mật khẩu mới tối thiểu 6 ký tự và phải khớp xác nhận.');
            redirect_to('/dashboard/profile');
        }

        db_execute('UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?', array(password_hash($newPass, PASSWORD_BCRYPT), $user['id']));
        flash_set('success', 'Đổi mật khẩu thành công.');
        redirect_to('/dashboard/profile');
    }

    public function postsIndex()
    {
        Auth::requireRole(array('admin', 'author'));
        $user = Auth::user();
        $isAdmin = Auth::isAdmin();

        $where = array('p.deleted_at IS NULL');
        $params = array();
        if (!$isAdmin) {
            $where[] = 'p.user_id = ?';
            $params[] = (int)$user['id'];
        }
        $q = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
        if ($q !== '') {
            $where[] = 'p.title LIKE ?';
            $params[] = '%' . $q . '%';
        }
        $status = isset($_GET['status']) ? trim((string)$_GET['status']) : '';
        if ($status !== '') {
            $where[] = 'p.status = ?';
            $params[] = $status;
        }
        $catId = isset($_GET['category_id']) ? trim((string)$_GET['category_id']) : '';
        if ($catId !== '') {
            $where[] = 'p.category_id = ?';
            $params[] = (int)$catId;
        }

        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
        $orderBy = ($sort === 'views') ? 'p.views DESC' : 'p.created_at DESC';

        $whereSql = implode(' AND ', $where);
        $posts = db_fetch_all("
            SELECT p.*, u.name AS author_name, c.name AS category_name, c.slug AS category_slug
            FROM posts p
            INNER JOIN users u ON u.id = p.user_id
            INNER JOIN categories c ON c.id = p.category_id
            WHERE {$whereSql}
            ORDER BY {$orderBy}
        ", $params);

        $categories = db_fetch_all('SELECT * FROM categories ORDER BY sort_order ASC, name ASC');

        view_render('dashboard.posts.index', array(
            'title'      => $isAdmin ? 'Tất cả bài viết' : 'Bài viết của tôi',
            'posts'      => $posts,
            'categories' => $categories,
            'filters'    => array('q' => $q, 'status' => $status, 'category_id' => $catId, 'sort' => $sort),
        ), 'dashboard');
    }

    public function postsCreate()
    {
        Auth::requireRole(array('admin', 'author'));
        $categories = db_fetch_all('SELECT * FROM categories ORDER BY sort_order ASC, name ASC');
        $tags = db_fetch_all('SELECT * FROM tags ORDER BY name ASC');
        view_render('dashboard.posts.form', array(
            'title'       => 'Viết bài mới',
            'post'        => null,
            'categories'  => $categories,
            'tags'        => $tags,
            'selectedTags'=> array(),
        ), 'dashboard');
    }

    public function postsStore()
    {
        Auth::requireRole(array('admin', 'author'));
        verify_csrf();
        $user = Auth::user();

        $title = trim((string)(isset($_POST['title']) ? $_POST['title'] : ''));
        $slugInput = trim((string)(isset($_POST['slug']) ? $_POST['slug'] : ''));
        $excerpt = trim((string)(isset($_POST['excerpt']) ? $_POST['excerpt'] : ''));
        $content = sanitize_html(isset($_POST['content']) ? $_POST['content'] : '');
        $categoryId = (int)(isset($_POST['category_id']) ? $_POST['category_id'] : 0);
        $action = isset($_POST['action']) ? $_POST['action'] : 'draft';

        if ($title === '' || $categoryId <= 0 || trim(strip_tags($content)) === '') {
            set_old_input($_POST);
            flash_set('error', 'Vui lòng nhập tiêu đề, chọn chuyên mục và nội dung bài viết.');
            redirect_to('/dashboard/posts/create');
        }

        $slug = $slugInput !== '' ? PostService::generateUniqueSlug($slugInput) : PostService::generateUniqueSlug($title);
        $status = ($action === 'submit') ? 'pending' : 'draft';
        if (Auth::isAdmin() && $action === 'publish') {
            $status = 'published';
        }
        $publishedAt = ($status === 'published') ? date('Y-m-d H:i:s') : null;
        $isFeatured = (Auth::isAdmin() && !empty($_POST['is_featured'])) ? 1 : 0;

        $thumbnail = null;
        try {
            $thumbnail = PostService::uploadImage('thumbnail', 'thumbnails');
        } catch (Exception $e) {
            set_old_input($_POST);
            flash_set('error', $e->getMessage());
            redirect_to('/dashboard/posts/create');
        }

        db_execute("
            INSERT INTO posts (user_id, category_id, title, slug, excerpt, content, thumbnail, status, is_featured, published_at, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
        ", array($user['id'], $categoryId, $title, $slug, $excerpt, $content, $thumbnail, $status, $isFeatured, $publishedAt));

        $postId = (int)db()->lastInsertId();
        $tagInput = isset($_POST['tags']) ? $_POST['tags'] : array();
        PostService::syncTags($postId, $tagInput);

        flash_set('success', $status === 'pending' ? 'Đã gửi bài viết chờ Admin duyệt!' : 'Đã lưu bài viết thành công.');
        redirect_to('/dashboard/posts');
    }

    public function postsEdit($id)
    {
        Auth::requireRole(array('admin', 'author'));
        $post = db_fetch_one('SELECT * FROM posts WHERE id = ? AND deleted_at IS NULL', array((int)$id));
        if (!$post) {
            abort_http(404, 'Không tìm thấy bài viết.');
        }
        if (!Auth::canEditPost($post)) {
            abort_http(403, 'Bạn không có quyền chỉnh sửa bài viết của tác giả khác.');
        }

        $categories = db_fetch_all('SELECT * FROM categories ORDER BY sort_order ASC, name ASC');
        $tags = db_fetch_all('SELECT * FROM tags ORDER BY name ASC');
        $selectedRows = db_fetch_all('SELECT tag_id FROM post_tag WHERE post_id = ?', array($post['id']));
        $selectedTags = array();
        foreach ($selectedRows as $sr) {
            $selectedTags[] = (int)$sr['tag_id'];
        }

        view_render('dashboard.posts.form', array(
            'title'        => 'Chỉnh sửa bài viết',
            'post'         => $post,
            'categories'   => $categories,
            'tags'         => $tags,
            'selectedTags' => $selectedTags,
        ), 'dashboard');
    }

    public function postsUpdate($id)
    {
        Auth::requireRole(array('admin', 'author'));
        verify_csrf();
        $post = db_fetch_one('SELECT * FROM posts WHERE id = ? AND deleted_at IS NULL', array((int)$id));
        if (!$post) {
            abort_http(404, 'Không tìm thấy bài viết.');
        }
        if (!Auth::canEditPost($post)) {
            abort_http(403, 'Bạn không có quyền chỉnh sửa bài viết của tác giả khác.');
        }

        $title = trim((string)(isset($_POST['title']) ? $_POST['title'] : ''));
        $slugInput = trim((string)(isset($_POST['slug']) ? $_POST['slug'] : ''));
        $excerpt = trim((string)(isset($_POST['excerpt']) ? $_POST['excerpt'] : ''));
        $content = sanitize_html(isset($_POST['content']) ? $_POST['content'] : '');
        $categoryId = (int)(isset($_POST['category_id']) ? $_POST['category_id'] : 0);
        $action = isset($_POST['action']) ? $_POST['action'] : 'draft';

        if ($title === '' || $categoryId <= 0 || trim(strip_tags($content)) === '') {
            flash_set('error', 'Vui lòng nhập đầy đủ tiêu đề, chuyên mục và nội dung.');
            redirect_to('/dashboard/posts/' . $post['id'] . '/edit');
        }

        $slug = $slugInput !== '' ? PostService::generateUniqueSlug($slugInput, $post['id']) : PostService::generateUniqueSlug($title, $post['id']);
        $status = $post['status'];
        if ($action === 'submit') {
            $status = 'pending';
        } elseif ($action === 'draft') {
            $status = 'draft';
        } elseif (Auth::isAdmin() && $action === 'publish') {
            $status = 'published';
        } elseif (!Auth::isAdmin() && $post['status'] === 'published') {
            // Author sửa bài đã xuất bản -> tự đưa về chờ duyệt lại
            $status = 'pending';
        }

        $publishedAt = $post['published_at'];
        if ($status === 'published' && empty($publishedAt)) {
            $publishedAt = date('Y-m-d H:i:s');
        }
        $isFeatured = Auth::isAdmin() ? (!empty($_POST['is_featured']) ? 1 : 0) : (int)$post['is_featured'];

        $thumbnail = $post['thumbnail'];
        try {
            $newThumb = PostService::uploadImage('thumbnail', 'thumbnails');
            if ($newThumb !== null) {
                $thumbnail = $newThumb;
            }
        } catch (Exception $e) {
            flash_set('error', $e->getMessage());
            redirect_to('/dashboard/posts/' . $post['id'] . '/edit');
        }

        db_execute("
            UPDATE posts SET category_id = ?, title = ?, slug = ?, excerpt = ?, content = ?, thumbnail = ?, status = ?, is_featured = ?, published_at = ?, reject_reason = NULL, updated_at = NOW()
            WHERE id = ?
        ", array($categoryId, $title, $slug, $excerpt, $content, $thumbnail, $status, $isFeatured, $publishedAt, $post['id']));

        $tagInput = isset($_POST['tags']) ? $_POST['tags'] : array();
        PostService::syncTags($post['id'], $tagInput);

        flash_set('success', 'Đã cập nhật bài viết thành công.');
        redirect_to('/dashboard/posts');
    }

    public function postsDestroy($id)
    {
        Auth::requireRole(array('admin', 'author'));
        verify_csrf();
        $post = db_fetch_one('SELECT * FROM posts WHERE id = ? AND deleted_at IS NULL', array((int)$id));
        if (!$post) {
            abort_http(404);
        }
        if (!Auth::canEditPost($post)) {
            abort_http(403, 'Bạn không có quyền xóa bài viết này.');
        }

        db_execute('UPDATE posts SET deleted_at = NOW() WHERE id = ?', array($post['id']));
        flash_set('success', 'Đã xóa bài viết (xóa mềm).');
        redirect_to('/dashboard/posts');
    }

    public function postsSubmit($id)
    {
        Auth::requireRole(array('admin', 'author'));
        verify_csrf();
        $post = db_fetch_one('SELECT * FROM posts WHERE id = ? AND deleted_at IS NULL', array((int)$id));
        if (!$post || !Auth::canEditPost($post)) {
            abort_http(403);
        }
        db_execute("UPDATE posts SET status = 'pending', reject_reason = NULL, updated_at = NOW() WHERE id = ?", array($post['id']));
        flash_set('success', 'Đã gửi bài viết chờ Admin phê duyệt.');
        redirect_to('/dashboard/posts');
    }

    public function postsAutosave()
    {
        Auth::requireRole(array('admin', 'author'));
        verify_csrf();
        $user = Auth::user();
        $postId = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;
        $title = trim((string)(isset($_POST['title']) ? $_POST['title'] : ''));
        $excerpt = trim((string)(isset($_POST['excerpt']) ? $_POST['excerpt'] : ''));
        $content = sanitize_html(isset($_POST['content']) ? $_POST['content'] : '');
        $categoryId = (int)(isset($_POST['category_id']) ? $_POST['category_id'] : 1);

        if ($title === '') {
            json_response(array('saved' => false));
        }
        if ($postId > 0) {
            $post = db_fetch_one('SELECT * FROM posts WHERE id = ?', array($postId));
            if ($post && Auth::canEditPost($post) && in_array($post['status'], array('draft', 'rejected'), true)) {
                db_execute('UPDATE posts SET title = ?, excerpt = ?, content = ?, updated_at = NOW() WHERE id = ?', array($title, $excerpt, $content, $postId));
                json_response(array('saved' => true, 'post_id' => $postId, 'time' => date('H:i:s')));
            }
        }
        json_response(array('saved' => false));
    }

    public function uploadEditorImage()
    {
        Auth::requireRole(array('admin', 'author'));
        try {
            $path = PostService::uploadImage('file', 'editor');
            if (!$path) {
                json_response(array('error' => 'Không có file được tải lên.'), 400);
            }
            json_response(array('location' => app_url($path)));
        } catch (Exception $e) {
            json_response(array('error' => $e->getMessage()), 422);
        }
    }
}
