<?php
/**
 * PublicController — Giao diện Độc giả, Tìm kiếm, Bình luận & Sitemap (PHP thuần)
 */
class PublicController
{
    public function home()
    {
        $common = SidebarService::getCommonData();

        $featuredPosts = db_fetch_all("
            SELECT p.*, u.name AS author_name, c.name AS category_name, c.slug AS category_slug
            FROM posts p
            INNER JOIN users u ON u.id = p.user_id
            INNER JOIN categories c ON c.id = p.category_id
            WHERE p.status = 'published' AND p.deleted_at IS NULL AND p.is_featured = 1
            ORDER BY p.published_at DESC
            LIMIT 5
        ");

        if (count($featuredPosts) === 0) {
            $featuredPosts = db_fetch_all("
                SELECT p.*, u.name AS author_name, c.name AS category_name, c.slug AS category_slug
                FROM posts p
                INNER JOIN users u ON u.id = p.user_id
                INNER JOIN categories c ON c.id = p.category_id
                WHERE p.status = 'published' AND p.deleted_at IS NULL
                ORDER BY p.published_at DESC
                LIMIT 5
            ");
        }

        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = 8;
        $offset = ($page - 1) * $perPage;
        $total = (int)db_scalar("SELECT COUNT(*) FROM posts WHERE status = 'published' AND deleted_at IS NULL");

        $latestPosts = db_fetch_all("
            SELECT p.*, u.name AS author_name, c.name AS category_name, c.slug AS category_slug
            FROM posts p
            INNER JOIN users u ON u.id = p.user_id
            INNER JOIN categories c ON c.id = p.category_id
            WHERE p.status = 'published' AND p.deleted_at IS NULL
            ORDER BY p.published_at DESC, p.id DESC
            LIMIT {$perPage} OFFSET {$offset}
        ");

        // Nhóm bài viết theo 3 chuyên mục cha nổi bật
        $categoryBlocks = array();
        foreach (array_slice($common['navCategories'], 0, 3) as $pcat) {
            $catIds = array((int)$pcat['id']);
            foreach ($pcat['children'] as $ch) {
                $catIds[] = (int)$ch['id'];
            }
            $ph = implode(',', array_fill(0, count($catIds), '?'));
            $pcat['posts'] = db_fetch_all("
                SELECT p.*, u.name AS author_name, c.name AS category_name, c.slug AS category_slug
                FROM posts p
                INNER JOIN users u ON u.id = p.user_id
                INNER JOIN categories c ON c.id = p.category_id
                WHERE p.status = 'published' AND p.deleted_at IS NULL AND p.category_id IN ({$ph})
                ORDER BY p.published_at DESC
                LIMIT 4
            ", $catIds);
            if (!empty($pcat['posts'])) {
                $categoryBlocks[] = $pcat;
            }
        }

        view_render('public.home', array_merge($common, array(
            'title'          => get_setting('site_name', 'VNNews CMS - Tạp chí Công nghệ & Đời sống'),
            'featuredPosts'  => $featuredPosts,
            'latestPosts'    => $latestPosts,
            'categoryBlocks' => $categoryBlocks,
            'pagination'     => array(
                'current_page' => $page,
                'last_page'    => max(1, (int)ceil($total / $perPage)),
                'total'        => $total,
            ),
        )), 'public');
    }

    public function category($slug)
    {
        $category = db_fetch_one('SELECT * FROM categories WHERE slug = ? LIMIT 1', array($slug));
        if (!$category) {
            abort_http(404, 'Không tìm thấy chuyên mục này.');
        }

        $common = SidebarService::getCommonData();
        $children = db_fetch_all('SELECT * FROM categories WHERE parent_id = ? ORDER BY sort_order ASC', array($category['id']));
        $catIds = array((int)$category['id']);
        foreach ($children as $ch) {
            $catIds[] = (int)$ch['id'];
        }

        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = 10;
        $offset = ($page - 1) * $perPage;
        $ph = implode(',', array_fill(0, count($catIds), '?'));

        $total = (int)db_scalar("SELECT COUNT(*) FROM posts WHERE status = 'published' AND deleted_at IS NULL AND category_id IN ({$ph})", $catIds);
        $posts = db_fetch_all("
            SELECT p.*, u.name AS author_name, c.name AS category_name, c.slug AS category_slug
            FROM posts p
            INNER JOIN users u ON u.id = p.user_id
            INNER JOIN categories c ON c.id = p.category_id
            WHERE p.status = 'published' AND p.deleted_at IS NULL AND p.category_id IN ({$ph})
            ORDER BY p.published_at DESC
            LIMIT {$perPage} OFFSET {$offset}
        ", $catIds);

        view_render('public.category', array_merge($common, array(
            'title'      => $category['name'] . ' | VNNews CMS',
            'category'   => $category,
            'children'   => $children,
            'posts'      => $posts,
            'pagination' => array(
                'current_page' => $page,
                'last_page'    => max(1, (int)ceil($total / $perPage)),
                'total'        => $total,
            ),
        )), 'public');
    }

    public function tag($slug)
    {
        $tag = db_fetch_one('SELECT * FROM tags WHERE slug = ? LIMIT 1', array($slug));
        if (!$tag) {
            abort_http(404, 'Không tìm thấy thẻ từ khóa này.');
        }

        $common = SidebarService::getCommonData();
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $total = (int)db_scalar("
            SELECT COUNT(*) FROM posts p
            INNER JOIN post_tag pt ON pt.post_id = p.id
            WHERE pt.tag_id = ? AND p.status = 'published' AND p.deleted_at IS NULL
        ", array($tag['id']));

        $posts = db_fetch_all("
            SELECT p.*, u.name AS author_name, c.name AS category_name, c.slug AS category_slug
            FROM posts p
            INNER JOIN post_tag pt ON pt.post_id = p.id
            INNER JOIN users u ON u.id = p.user_id
            INNER JOIN categories c ON c.id = p.category_id
            WHERE pt.tag_id = ? AND p.status = 'published' AND p.deleted_at IS NULL
            ORDER BY p.published_at DESC
            LIMIT {$perPage} OFFSET {$offset}
        ", array($tag['id']));

        view_render('public.tag', array_merge($common, array(
            'title'      => 'Thẻ #' . $tag['name'] . ' | VNNews CMS',
            'tag'        => $tag,
            'posts'      => $posts,
            'pagination' => array(
                'current_page' => $page,
                'last_page'    => max(1, (int)ceil($total / $perPage)),
                'total'        => $total,
            ),
        )), 'public');
    }

    public function author($id)
    {
        $author = db_fetch_one('SELECT * FROM users WHERE id = ? LIMIT 1', array((int)$id));
        if (!$author) {
            abort_http(404, 'Không tìm thấy tác giả.');
        }

        $common = SidebarService::getCommonData();
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $total = (int)db_scalar("SELECT COUNT(*) FROM posts WHERE user_id = ? AND status = 'published' AND deleted_at IS NULL", array($author['id']));
        $posts = db_fetch_all("
            SELECT p.*, u.name AS author_name, c.name AS category_name, c.slug AS category_slug
            FROM posts p
            INNER JOIN users u ON u.id = p.user_id
            INNER JOIN categories c ON c.id = p.category_id
            WHERE p.user_id = ? AND p.status = 'published' AND p.deleted_at IS NULL
            ORDER BY p.published_at DESC
            LIMIT {$perPage} OFFSET {$offset}
        ", array($author['id']));

        view_render('public.author', array_merge($common, array(
            'title'      => 'Tác giả: ' . $author['name'] . ' | VNNews CMS',
            'author'     => $author,
            'posts'      => $posts,
            'pagination' => array(
                'current_page' => $page,
                'last_page'    => max(1, (int)ceil($total / $perPage)),
                'total'        => $total,
            ),
        )), 'public');
    }

    public function search()
    {
        $common = SidebarService::getCommonData();
        $filters = array(
            'q'         => isset($_GET['q']) ? trim((string)$_GET['q']) : '',
            'category'  => isset($_GET['category']) ? trim((string)$_GET['category']) : '',
            'tag'       => isset($_GET['tag']) ? trim((string)$_GET['tag']) : '',
            'from_date' => isset($_GET['from_date']) ? trim((string)$_GET['from_date']) : '',
            'to_date'   => isset($_GET['to_date']) ? trim((string)$_GET['to_date']) : '',
        );
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $result = SearchService::search($filters, 10, $page);

        view_render('public.search', array_merge($common, array(
            'title'   => 'Tìm kiếm tin tức | VNNews CMS',
            'filters' => $filters,
            'result'  => $result,
        )), 'public');
    }

    public function postDetail($categorySlug, $postSlug)
    {
        $post = db_fetch_one("
            SELECT p.*, u.name AS author_name, u.bio AS author_bio, u.avatar AS author_avatar,
                   c.name AS category_name, c.slug AS category_slug, c.parent_id AS category_parent_id
            FROM posts p
            INNER JOIN users u ON u.id = p.user_id
            INNER JOIN categories c ON c.id = p.category_id
            WHERE p.slug = ? AND c.slug = ? AND p.status = 'published' AND p.deleted_at IS NULL
            LIMIT 1
        ", array($postSlug, $categorySlug));

        if (!$post) {
            abort_http(404, 'Bài viết không tồn tại hoặc chưa được xuất bản.');
        }

        ViewCounterService::recordView($post['id']);
        $post['views'] = (int)db_scalar('SELECT views FROM posts WHERE id = ?', array($post['id']));

        $tags = db_fetch_all("
            SELECT t.* FROM tags t
            INNER JOIN post_tag pt ON pt.tag_id = t.id
            WHERE pt.post_id = ?
        ", array($post['id']));

        $parentCategory = null;
        if (!empty($post['category_parent_id'])) {
            $parentCategory = db_fetch_one('SELECT * FROM categories WHERE id = ?', array($post['category_parent_id']));
        }

        $comments = CommentService::getNestedComments($post['id']);
        $commentsCount = (int)db_scalar("SELECT COUNT(*) FROM comments WHERE post_id = ? AND status = 'approved' AND deleted_at IS NULL", array($post['id']));

        $relatedPosts = db_fetch_all("
            SELECT p.*, c.name AS category_name, c.slug AS category_slug
            FROM posts p
            INNER JOIN categories c ON c.id = p.category_id
            WHERE p.category_id = ? AND p.id != ? AND p.status = 'published' AND p.deleted_at IS NULL
            ORDER BY p.published_at DESC
            LIMIT 4
        ", array($post['category_id'], $post['id']));

        $common = SidebarService::getCommonData();

        view_render('public.post', array_merge($common, array(
            'title'           => $post['title'] . ' | VNNews CMS',
            'metaDescription' => $post['excerpt'],
            'post'            => $post,
            'tags'            => $tags,
            'parentCategory'  => $parentCategory,
            'comments'        => $comments,
            'commentsCount'   => $commentsCount,
            'relatedPosts'    => $relatedPosts,
        )), 'public');
    }

    public function storeComment($postId)
    {
        verify_csrf();

        if (!Auth::check()) {
            flash_set('error', 'Bạn cần đăng nhập hoặc đăng ký tài khoản Người dùng để bình luận bài viết.');
            redirect_to('/dang-nhap');
        }

        $post = db_fetch_one("SELECT id, user_id, slug, category_id FROM posts WHERE id = ? AND status = 'published' AND deleted_at IS NULL", array((int)$postId));
        if (!$post) {
            abort_http(404, 'Bài viết không tồn tại.');
        }

        $user = Auth::user();
        $content = trim((string)(isset($_POST['content']) ? $_POST['content'] : ''));

        if ($content === '') {
            flash_set('error', 'Vui lòng nhập nội dung bình luận.');
            redirect_back();
        }

        CommentService::createComment($post['id'], array(
            'user_id'      => $user['id'],
            'parent_id'    => !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null,
            'author_name'  => $user['name'],
            'author_email' => $user['email'],
            'content'      => $content,
        ));

        flash_set('success', 'Bình luận của bạn đã được gửi thành công!');
        redirect_back();
    }

    public function sitemap()
    {
        header('Content-Type: application/xml; charset=utf-8');
        $categories = db_fetch_all('SELECT slug, updated_at FROM categories ORDER BY id ASC');
        $posts = db_fetch_all("
            SELECT p.slug, p.updated_at, c.slug AS category_slug
            FROM posts p
            INNER JOIN categories c ON c.id = p.category_id
            WHERE p.status = 'published' AND p.deleted_at IS NULL
            ORDER BY p.published_at DESC
        ");
        view_render('public.sitemap', array('categories' => $categories, 'posts' => $posts));
    }
}
