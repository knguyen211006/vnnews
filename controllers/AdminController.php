<?php
/**
 * AdminController — Kiểm duyệt bài viết, Chuyên mục, Tags, Users, Bình luận & Cài đặt (PHP thuần)
 */
class AdminController
{
    public function moderationIndex()
    {
        Auth::requireRole('admin');
        $status = isset($_GET['status']) ? trim((string)$_GET['status']) : 'pending';
        $allowed = array('pending', 'rejected', 'published', 'all');
        if (!in_array($status, $allowed, true)) {
            $status = 'pending';
        }

        $where = 'p.deleted_at IS NULL';
        $params = array();
        if ($status !== 'all') {
            $where .= ' AND p.status = ?';
            $params[] = $status;
        }

        $posts = db_fetch_all("
            SELECT p.*, u.name AS author_name, u.email AS author_email, c.name AS category_name
            FROM posts p
            INNER JOIN users u ON u.id = p.user_id
            INNER JOIN categories c ON c.id = p.category_id
            WHERE {$where}
            ORDER BY p.updated_at DESC
        ", $params);

        $counts = array(
            'pending'   => (int)db_scalar("SELECT COUNT(*) FROM posts WHERE status = 'pending' AND deleted_at IS NULL"),
            'rejected'  => (int)db_scalar("SELECT COUNT(*) FROM posts WHERE status = 'rejected' AND deleted_at IS NULL"),
            'published' => (int)db_scalar("SELECT COUNT(*) FROM posts WHERE status = 'published' AND deleted_at IS NULL"),
        );

        view_render('dashboard.admin.moderation', array(
            'title'         => 'Kiểm duyệt & Xuất bản Bài viết',
            'posts'         => $posts,
            'currentStatus' => $status,
            'counts'        => $counts,
        ), 'dashboard');
    }

    public function moderationPreview($id)
    {
        Auth::requireRole('admin');
        $post = db_fetch_one("
            SELECT p.*, u.name AS author_name, u.email AS author_email, c.name AS category_name
            FROM posts p
            INNER JOIN users u ON u.id = p.user_id
            INNER JOIN categories c ON c.id = p.category_id
            WHERE p.id = ? AND p.deleted_at IS NULL
        ", array((int)$id));
        if (!$post) {
            abort_http(404);
        }
        $tags = db_fetch_all('SELECT t.* FROM tags t INNER JOIN post_tag pt ON pt.tag_id = t.id WHERE pt.post_id = ?', array($post['id']));
        view_render('dashboard.admin.preview', array(
            'title' => 'Xem trước: ' . $post['title'],
            'post'  => $post,
            'tags'  => $tags,
        ), 'dashboard');
    }

    public function approvePost($id)
    {
        Auth::requireRole('admin');
        verify_csrf();
        $admin = Auth::user();
        db_execute("
            UPDATE posts
            SET status = 'published', reject_reason = NULL, approved_by = ?, published_at = COALESCE(published_at, NOW()), updated_at = NOW()
            WHERE id = ?
        ", array($admin['id'], (int)$id));
        flash_set('success', 'Đã phê duyệt và xuất bản bài viết.');
        redirect_to('/dashboard/admin/moderation');
    }

    public function rejectPost($id)
    {
        Auth::requireRole('admin');
        verify_csrf();
        $reason = trim((string)(isset($_POST['reject_reason']) ? $_POST['reject_reason'] : ''));
        if ($reason === '') {
            flash_set('error', 'Vui lòng nhập lý do từ chối bài viết.');
            redirect_back('/dashboard/admin/moderation');
        }
        db_execute("
            UPDATE posts SET status = 'rejected', reject_reason = ?, updated_at = NOW() WHERE id = ?
        ", array($reason, (int)$id));
        flash_set('success', 'Đã từ chối bài viết và gửi lý do cho tác giả.');
        redirect_to('/dashboard/admin/moderation');
    }

    public function unpublishPost($id)
    {
        Auth::requireRole('admin');
        verify_csrf();
        db_execute("UPDATE posts SET status = 'draft', updated_at = NOW() WHERE id = ?", array((int)$id));
        flash_set('success', 'Đã gỡ bài viết về trạng thái Bản nháp.');
        redirect_to('/dashboard/admin/moderation?status=published');
    }

    public function bulkModeration()
    {
        Auth::requireRole('admin');
        verify_csrf();
        $ids = isset($_POST['post_ids']) ? (array)$_POST['post_ids'] : array();
        $action = isset($_POST['bulk_action']) ? $_POST['bulk_action'] : '';
        $reason = trim((string)(isset($_POST['bulk_reject_reason']) ? $_POST['bulk_reject_reason'] : ''));

        if (empty($ids)) {
            flash_set('error', 'Vui lòng chọn ít nhất một bài viết.');
            redirect_to('/dashboard/admin/moderation');
        }

        $cleanIds = array_map('intval', $ids);
        $ph = implode(',', array_fill(0, count($cleanIds), '?'));

        if ($action === 'approve') {
            $admin = Auth::user();
            $params = array_merge(array($admin['id']), $cleanIds);
            db_execute("UPDATE posts SET status = 'published', reject_reason = NULL, approved_by = ?, published_at = COALESCE(published_at, NOW()), updated_at = NOW() WHERE id IN ({$ph})", $params);
            flash_set('success', 'Đã duyệt hàng loạt ' . count($cleanIds) . ' bài viết.');
        } elseif ($action === 'reject') {
            if ($reason === '') {
                flash_set('error', 'Vui lòng nhập lý do khi từ chối hàng loạt.');
                redirect_to('/dashboard/admin/moderation');
            }
            $params = array_merge(array($reason), $cleanIds);
            db_execute("UPDATE posts SET status = 'rejected', reject_reason = ?, updated_at = NOW() WHERE id IN ({$ph})", $params);
            flash_set('success', 'Đã từ chối hàng loạt ' . count($cleanIds) . ' bài viết.');
        }
        redirect_to('/dashboard/admin/moderation');
    }

    public function categoriesIndex()
    {
        Auth::requireRole('admin');
        $categories = db_fetch_all("
            SELECT c.*, p.name AS parent_name,
                   (SELECT COUNT(*) FROM posts ps WHERE ps.category_id = c.id AND ps.deleted_at IS NULL) AS posts_count
            FROM categories c
            LEFT JOIN categories p ON p.id = c.parent_id
            ORDER BY c.sort_order ASC, c.id ASC
        ");
        $parents = db_fetch_all('SELECT * FROM categories WHERE parent_id IS NULL ORDER BY sort_order ASC, name ASC');

        view_render('dashboard.admin.categories', array(
            'title'      => 'Quản lý Chuyên mục Đa cấp',
            'categories' => $categories,
            'parents'    => $parents,
        ), 'dashboard');
    }

    public function categoriesStore()
    {
        Auth::requireRole('admin');
        verify_csrf();
        $name = trim((string)(isset($_POST['name']) ? $_POST['name'] : ''));
        $slugInput = trim((string)(isset($_POST['slug']) ? $_POST['slug'] : ''));
        $parentId = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
        $sortOrder = isset($_POST['sort_order']) ? (int)$_POST['sort_order'] : 0;
        $description = trim((string)(isset($_POST['description']) ? $_POST['description'] : ''));

        if ($name === '') {
            flash_set('error', 'Tên chuyên mục không được để trống.');
            redirect_to('/dashboard/admin/categories');
        }
        $slug = $slugInput !== '' ? slugify($slugInput) : slugify($name);
        db_execute("
            INSERT INTO categories (name, slug, description, parent_id, sort_order, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, NOW(), NOW())
        ", array($name, $slug, $description, $parentId, $sortOrder));

        flash_set('success', 'Đã thêm chuyên mục mới.');
        redirect_to('/dashboard/admin/categories');
    }

    public function categoriesUpdate($id)
    {
        Auth::requireRole('admin');
        verify_csrf();
        $name = trim((string)(isset($_POST['name']) ? $_POST['name'] : ''));
        $parentId = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
        $sortOrder = isset($_POST['sort_order']) ? (int)$_POST['sort_order'] : 0;
        $description = trim((string)(isset($_POST['description']) ? $_POST['description'] : ''));

        if ($parentId === (int)$id) {
            $parentId = null;
        }
        db_execute('UPDATE categories SET name = ?, description = ?, parent_id = ?, sort_order = ?, updated_at = NOW() WHERE id = ?', array($name, $description, $parentId, $sortOrder, (int)$id));
        flash_set('success', 'Đã cập nhật chuyên mục.');
        redirect_to('/dashboard/admin/categories');
    }

    public function categoriesDestroy($id)
    {
        Auth::requireRole('admin');
        verify_csrf();
        $hasPosts = (int)db_scalar('SELECT COUNT(*) FROM posts WHERE category_id = ? AND deleted_at IS NULL', array((int)$id));
        $hasChildren = (int)db_scalar('SELECT COUNT(*) FROM categories WHERE parent_id = ?', array((int)$id));
        if ($hasPosts > 0 || $hasChildren > 0) {
            flash_set('error', 'Không thể xóa chuyên mục đang có bài viết hoặc chuyên mục con.');
            redirect_to('/dashboard/admin/categories');
        }
        db_execute('DELETE FROM categories WHERE id = ?', array((int)$id));
        flash_set('success', 'Đã xóa chuyên mục.');
        redirect_to('/dashboard/admin/categories');
    }

    public function tagsIndex()
    {
        Auth::requireRole('admin');
        $tags = db_fetch_all("
            SELECT t.*, COUNT(pt.post_id) AS posts_count
            FROM tags t
            LEFT JOIN post_tag pt ON pt.tag_id = t.id
            GROUP BY t.id
            ORDER BY posts_count DESC, t.name ASC
        ");
        view_render('dashboard.admin.tags', array('title' => 'Quản lý Thẻ (Tags)', 'tags' => $tags), 'dashboard');
    }

    public function tagsStore()
    {
        Auth::requireRole('admin');
        verify_csrf();
        $name = trim((string)(isset($_POST['name']) ? $_POST['name'] : ''));
        if ($name === '') {
            flash_set('error', 'Tên thẻ không được để trống.');
            redirect_to('/dashboard/admin/tags');
        }
        $slug = slugify($name);
        db_execute('INSERT IGNORE INTO tags (name, slug, created_at, updated_at) VALUES (?, ?, NOW(), NOW())', array($name, $slug));
        flash_set('success', 'Đã thêm thẻ từ khóa mới.');
        redirect_to('/dashboard/admin/tags');
    }

    public function tagsDestroy($id)
    {
        Auth::requireRole('admin');
        verify_csrf();
        db_execute('DELETE FROM post_tag WHERE tag_id = ?', array((int)$id));
        db_execute('DELETE FROM tags WHERE id = ?', array((int)$id));
        flash_set('success', 'Đã xóa thẻ từ khóa.');
        redirect_to('/dashboard/admin/tags');
    }

    public function tagsMerge()
    {
        Auth::requireRole('admin');
        verify_csrf();
        $fromId = (int)(isset($_POST['from_tag_id']) ? $_POST['from_tag_id'] : 0);
        $toId = (int)(isset($_POST['to_tag_id']) ? $_POST['to_tag_id'] : 0);
        if ($fromId <= 0 || $toId <= 0 || $fromId === $toId) {
            flash_set('error', 'Vui lòng chọn 2 thẻ khác nhau để gộp.');
            redirect_to('/dashboard/admin/tags');
        }
        $postIds = db_fetch_all('SELECT post_id FROM post_tag WHERE tag_id = ?', array($fromId));
        foreach ($postIds as $row) {
            db_execute('INSERT IGNORE INTO post_tag (post_id, tag_id) VALUES (?, ?)', array($row['post_id'], $toId));
        }
        db_execute('DELETE FROM post_tag WHERE tag_id = ?', array($fromId));
        db_execute('DELETE FROM tags WHERE id = ?', array($fromId));
        flash_set('success', 'Đã gộp thẻ trùng thành công.');
        redirect_to('/dashboard/admin/tags');
    }

    public function usersIndex()
    {
        Auth::requireRole('admin');
        $users = db_fetch_all("
            SELECT u.*, (SELECT COUNT(*) FROM posts p WHERE p.user_id = u.id AND p.deleted_at IS NULL) AS posts_count
            FROM users u
            ORDER BY u.role ASC, u.id ASC
        ");
        view_render('dashboard.admin.users', array('title' => 'Quản lý Người dùng', 'users' => $users), 'dashboard');
    }

    public function usersStore()
    {
        Auth::requireRole('admin');
        verify_csrf();
        $name = trim((string)(isset($_POST['name']) ? $_POST['name'] : ''));
        $email = trim((string)(isset($_POST['email']) ? $_POST['email'] : ''));
        $reqRole = isset($_POST['role']) ? trim((string)$_POST['role']) : 'author';
        $role = in_array($reqRole, array('admin', 'author', 'user'), true) ? $reqRole : 'author';
        $password = (string)(isset($_POST['password']) ? $_POST['password'] : 'password123');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash_set('error', 'Vui lòng nhập họ tên và email hợp lệ.');
            redirect_to('/dashboard/admin/users');
        }
        if ((int)db_scalar('SELECT COUNT(*) FROM users WHERE email = ?', array($email)) > 0) {
            flash_set('error', 'Email đã tồn tại trong hệ thống.');
            redirect_to('/dashboard/admin/users');
        }
        db_execute("
            INSERT INTO users (name, email, password, role, is_active, created_at, updated_at)
            VALUES (?, ?, ?, ?, 1, NOW(), NOW())
        ", array($name, $email, password_hash($password, PASSWORD_BCRYPT), $role));

        flash_set('success', 'Đã tạo tài khoản (' . strtoupper($role) . ') thành công.');
        redirect_to('/dashboard/admin/users');
    }

    public function usersToggle($id)
    {
        Auth::requireRole('admin');
        verify_csrf();
        $current = Auth::user();
        if ((int)$id === (int)$current['id']) {
            flash_set('error', 'Không thể tự khóa tài khoản của chính mình.');
            redirect_to('/dashboard/admin/users');
        }
        db_execute('UPDATE users SET is_active = IF(is_active = 1, 0, 1), updated_at = NOW() WHERE id = ?', array((int)$id));
        flash_set('success', 'Đã cập nhật trạng thái hoạt động của tài khoản.');
        redirect_to('/dashboard/admin/users');
    }

    public function usersDestroy($id)
    {
        Auth::requireRole('admin');
        verify_csrf();
        $current = Auth::user();
        if ((int)$id === (int)$current['id']) {
            flash_set('error', 'Không thể tự xóa tài khoản của chính mình.');
            redirect_to('/dashboard/admin/users');
        }
        db_execute('DELETE FROM users WHERE id = ?', array((int)$id));
        flash_set('success', 'Đã xóa người dùng.');
        redirect_to('/dashboard/admin/users');
    }

    public function commentsIndex()
    {
        Auth::requireRole('admin');
        $where = 'cm.deleted_at IS NULL';
        $params = array();
        $q = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
        if ($q !== '') {
            $where .= ' AND (cm.author_name LIKE ? OR cm.author_email LIKE ? OR cm.content LIKE ?)';
            $like = '%' . $q . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        $status = isset($_GET['status']) ? trim((string)$_GET['status']) : '';
        if ($status !== '') {
            $where .= ' AND cm.status = ?';
            $params[] = $status;
        }

        $comments = db_fetch_all("
            SELECT cm.*, p.title AS post_title, p.slug AS post_slug, c.slug AS category_slug
            FROM comments cm
            INNER JOIN posts p ON p.id = cm.post_id
            INNER JOIN categories c ON c.id = p.category_id
            WHERE {$where}
            ORDER BY cm.created_at DESC
        ", $params);

        view_render('dashboard.admin.comments', array(
            'title'    => 'Quản lý Bình luận Độc giả',
            'comments' => $comments,
            'filters'  => array('q' => $q, 'status' => $status),
        ), 'dashboard');
    }

    public function commentsStatus($id)
    {
        Auth::requireRole('admin');
        verify_csrf();
        $cm = db_fetch_one('SELECT id, status FROM comments WHERE id = ?', array((int)$id));
        if ($cm) {
            $newStatus = ($cm['status'] === 'approved') ? 'pending' : 'approved';
            db_execute('UPDATE comments SET status = ?, updated_at = NOW() WHERE id = ?', array($newStatus, (int)$id));
        }
        flash_set('success', 'Đã cập nhật trạng thái hiển thị bình luận.');
        redirect_to('/dashboard/admin/comments');
    }

    public function commentsDestroy($id)
    {
        Auth::requireRole('admin');
        verify_csrf();
        db_execute('UPDATE comments SET deleted_at = NOW() WHERE id = ?', array((int)$id));
        flash_set('success', 'Đã xóa bình luận.');
        redirect_to('/dashboard/admin/comments');
    }

    public function settingsEdit()
    {
        Auth::requireRole('admin');
        $rows = db_fetch_all('SELECT `key`, `value` FROM settings');
        $settings = array();
        foreach ($rows as $r) {
            $settings[$r['key']] = $r['value'];
        }
        view_render('dashboard.admin.settings', array('title' => 'Cài đặt Hệ thống', 'settings' => $settings), 'dashboard');
    }

    public function settingsUpdate()
    {
        Auth::requireRole('admin');
        verify_csrf();
        $keys = array('site_name', 'site_description', 'contact_email', 'posts_per_page', 'footer_text');
        foreach ($keys as $k) {
            if (isset($_POST[$k])) {
                $val = trim((string)$_POST[$k]);
                $exists = (int)db_scalar('SELECT COUNT(*) FROM settings WHERE `key` = ?', array($k));
                if ($exists > 0) {
                    db_execute('UPDATE settings SET `value` = ?, updated_at = NOW() WHERE `key` = ?', array($val, $k));
                } else {
                    db_execute('INSERT INTO settings (`key`, `value`, created_at, updated_at) VALUES (?, ?, NOW(), NOW())', array($k, $val));
                }
            }
        }
        flash_set('success', 'Đã lưu cấu hình hệ thống.');
        redirect_to('/dashboard/admin/settings');
    }
}
