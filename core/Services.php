<?php
/**
 * Tầng Nghiệp vụ (Services) viết bằng PHP thuần + PDO (tương thích PHP 7.4+ & 8.x)
 */

class SidebarService
{
    public static function getCommonData()
    {
        // Cây danh mục cha - con kèm số lượng bài đã xuất bản
        $allCats = db_fetch_all("
            SELECT c.*, COUNT(p.id) AS posts_count
            FROM categories c
            LEFT JOIN posts p ON p.category_id = c.id AND p.status = 'published' AND p.deleted_at IS NULL
            GROUP BY c.id
            ORDER BY c.sort_order ASC, c.id ASC
        ");

        $parents = array();
        $childrenByParent = array();
        foreach ($allCats as $cat) {
            if (empty($cat['parent_id'])) {
                $cat['children'] = array();
                $parents[$cat['id']] = $cat;
            } else {
                $childrenByParent[$cat['parent_id']][] = $cat;
            }
        }
        foreach ($parents as $pid => $pcat) {
            if (isset($childrenByParent[$pid])) {
                $parents[$pid]['children'] = $childrenByParent[$pid];
            }
        }

        // Top 5 bài đọc nhiều nhất
        $topPosts = db_fetch_all("
            SELECT p.id, p.title, p.slug, p.views, p.published_at,
                   c.name AS category_name, c.slug AS category_slug
            FROM posts p
            INNER JOIN categories c ON c.id = p.category_id
            WHERE p.status = 'published' AND p.deleted_at IS NULL
            ORDER BY p.views DESC
            LIMIT 5
        ");

        // Tag Cloud kèm số lượng bài viết
        $tags = db_fetch_all("
            SELECT t.id, t.name, t.slug, COUNT(p.id) AS posts_count
            FROM tags t
            INNER JOIN post_tag pt ON pt.tag_id = t.id
            INNER JOIN posts p ON p.id = pt.post_id AND p.status = 'published' AND p.deleted_at IS NULL
            GROUP BY t.id
            ORDER BY posts_count DESC, t.name ASC
            LIMIT 20
        ");

        return array(
            'navCategories' => array_values($parents),
            'allCategories' => $allCats,
            'topPosts'      => $topPosts,
            'popularTags'   => $tags,
        );
    }
}

class ViewCounterService
{
    public static function recordView($postId)
    {
        $ua = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
        if ($ua !== '' && preg_match('/bot|crawl|slurp|spider|mediapartners/i', $ua)) {
            return false;
        }

        $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
        $sessionKey = 'viewed_post_' . (int)$postId;
        $now = time();

        // Chống F5 trong cửa sổ 30 phút (1800 giây) theo Session
        if (isset($_SESSION[$sessionKey]) && ($now - (int)$_SESSION[$sessionKey]) < 1800) {
            return false;
        }

        // Kiểm tra thêm theo IP trong 24 giờ qua
        $recent = db_scalar(
            'SELECT COUNT(*) FROM post_views WHERE post_id = ? AND ip_address = ? AND viewed_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)',
            array($postId, $ip)
        );
        if ((int)$recent > 0) {
            $_SESSION[$sessionKey] = $now;
            return false;
        }

        $_SESSION[$sessionKey] = $now;
        db_execute(
            'INSERT INTO post_views (post_id, ip_address, user_agent, viewed_at) VALUES (?, ?, ?, NOW())',
            array($postId, $ip, mb_substr($ua, 0, 490, 'UTF-8'))
        );
        db_execute('UPDATE posts SET views = views + 1 WHERE id = ?', array($postId));
        return true;
    }
}

class CommentService
{
    public static function getNestedComments($postId)
    {
        $rows = db_fetch_all("
            SELECT cm.*, u.role AS user_role, u.avatar AS user_avatar
            FROM comments cm
            LEFT JOIN users u ON u.id = cm.user_id
            WHERE cm.post_id = ? AND cm.status = 'approved' AND cm.deleted_at IS NULL
            ORDER BY cm.created_at ASC
        ", array($postId));

        $byId = array();
        foreach ($rows as $r) {
            $r['replies'] = array();
            $byId[$r['id']] = $r;
        }

        $roots = array();
        foreach ($byId as $id => $item) {
            if (empty($item['parent_id'])) {
                $roots[$id] = $item;
            } elseif (isset($roots[$item['parent_id']])) {
                $roots[$item['parent_id']]['replies'][$id] = $item;
            } else {
                // Cấp 3: tìm cha cấp 2 trong roots
                $placed = false;
                foreach ($roots as $rId => $rootItem) {
                    if (isset($rootItem['replies'][$item['parent_id']])) {
                        $roots[$rId]['replies'][$item['parent_id']]['replies'][$id] = $item;
                        $placed = true;
                        break;
                    }
                }
                if (!$placed) {
                    $roots[$id] = $item;
                }
            }
        }
        return $roots;
    }

    public static function createComment($postId, $data)
    {
        $parentId = !empty($data['parent_id']) ? (int)$data['parent_id'] : null;

        // Giới hạn độ sâu tối đa 3 cấp
        if ($parentId !== null) {
            $parent = db_fetch_one('SELECT id, parent_id, post_id FROM comments WHERE id = ? AND post_id = ? AND deleted_at IS NULL', array($parentId, $postId));
            if (!$parent) {
                $parentId = null;
            } elseif (!empty($parent['parent_id'])) {
                $grandParent = db_fetch_one('SELECT id, parent_id FROM comments WHERE id = ? AND deleted_at IS NULL', array($parent['parent_id']));
                if ($grandParent && !empty($grandParent['parent_id'])) {
                    // Đang trả lời vào cấp 3 -> quy chiếu về cấp 2 để giữ độ sâu tối đa 3 tầng
                    $parentId = (int)$parent['parent_id'];
                }
            }
        }

        $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
        $userId = !empty($data['user_id']) ? (int)$data['user_id'] : null;
        $content = trim(strip_tags((string)$data['content']));

        db_execute("
            INSERT INTO comments (post_id, user_id, parent_id, author_name, author_email, content, status, ip_address, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, 'approved', ?, NOW(), NOW())
        ", array(
            $postId,
            $userId,
            $parentId,
            trim((string)$data['author_name']),
            trim((string)$data['author_email']),
            $content,
            $ip,
        ));

        return (int)db()->lastInsertId();
    }
}

class SearchService
{
    public static function search($filters, $perPage = 10, $page = 1)
    {
        $where = array("p.status = 'published'", "p.deleted_at IS NULL");
        $params = array();

        $q = isset($filters['q']) ? trim((string)$filters['q']) : '';
        if ($q !== '') {
            $where[] = '(p.title LIKE ? OR p.excerpt LIKE ? OR p.content LIKE ?)';
            $like = '%' . $q . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        if (!empty($filters['category'])) {
            $cat = db_fetch_one('SELECT id FROM categories WHERE slug = ? OR id = ? LIMIT 1', array($filters['category'], $filters['category']));
            if ($cat) {
                $children = db_fetch_all('SELECT id FROM categories WHERE parent_id = ?', array($cat['id']));
                $catIds = array((int)$cat['id']);
                foreach ($children as $ch) {
                    $catIds[] = (int)$ch['id'];
                }
                $placeholders = implode(',', array_fill(0, count($catIds), '?'));
                $where[] = "p.category_id IN ({$placeholders})";
                foreach ($catIds as $cid) {
                    $params[] = $cid;
                }
            }
        }

        if (!empty($filters['tag'])) {
            $where[] = 'EXISTS (SELECT 1 FROM post_tag pt INNER JOIN tags t ON t.id = pt.tag_id WHERE pt.post_id = p.id AND (t.slug = ? OR t.id = ?))';
            $params[] = $filters['tag'];
            $params[] = $filters['tag'];
        }

        if (!empty($filters['from_date'])) {
            $where[] = 'DATE(p.published_at) >= ?';
            $params[] = $filters['from_date'];
        }
        if (!empty($filters['to_date'])) {
            $where[] = 'DATE(p.published_at) <= ?';
            $params[] = $filters['to_date'];
        }

        $whereSql = implode(' AND ', $where);
        $total = (int)db_scalar("SELECT COUNT(*) FROM posts p WHERE {$whereSql}", $params);

        $page = max(1, (int)$page);
        $offset = ($page - 1) * $perPage;

        $sql = "
            SELECT p.*, u.name AS author_name, u.avatar AS author_avatar,
                   c.name AS category_name, c.slug AS category_slug
            FROM posts p
            INNER JOIN users u ON u.id = p.user_id
            INNER JOIN categories c ON c.id = p.category_id
            WHERE {$whereSql}
            ORDER BY p.published_at DESC, p.id DESC
            LIMIT {$perPage} OFFSET {$offset}
        ";
        $items = db_fetch_all($sql, $params);

        return array(
            'items'       => $items,
            'total'       => $total,
            'per_page'    => $perPage,
            'current_page'=> $page,
            'last_page'   => max(1, (int)ceil($total / $perPage)),
        );
    }

    public static function highlight($text, $keyword)
    {
        $safe = e($text);
        $keyword = trim((string)$keyword);
        if ($keyword === '') {
            return $safe;
        }
        $words = preg_split('/\s+/', $keyword);
        foreach ($words as $w) {
            if (mb_strlen($w, 'UTF-8') >= 2) {
                $pattern = '/' . preg_quote(e($w), '/') . '/iu';
                $safe = preg_replace($pattern, '<mark class="bg-warning px-1 rounded">$0</mark>', $safe);
            }
        }
        return $safe;
    }
}

class PostService
{
    public static function generateUniqueSlug($title, $ignoreId = null)
    {
        $base = slugify($title);
        $slug = $base;
        $i = 1;
        while (true) {
            if ($ignoreId !== null) {
                $exists = db_scalar('SELECT COUNT(*) FROM posts WHERE slug = ? AND id != ?', array($slug, $ignoreId));
            } else {
                $exists = db_scalar('SELECT COUNT(*) FROM posts WHERE slug = ?', array($slug));
            }
            if ((int)$exists === 0) {
                return $slug;
            }
            $slug = $base . '-' . $i;
            $i++;
        }
    }

    public static function syncTags($postId, $tagInput)
    {
        db_execute('DELETE FROM post_tag WHERE post_id = ?', array($postId));
        if (empty($tagInput)) {
            return;
        }
        $items = is_array($tagInput) ? $tagInput : explode(',', (string)$tagInput);
        $attached = array();
        foreach ($items as $item) {
            $val = trim((string)$item);
            if ($val === '') {
                continue;
            }
            if (ctype_digit($val)) {
                $tag = db_fetch_one('SELECT id FROM tags WHERE id = ?', array((int)$val));
            } else {
                $slug = slugify($val);
                $tag = db_fetch_one('SELECT id FROM tags WHERE slug = ?', array($slug));
                if (!$tag) {
                    db_execute('INSERT INTO tags (name, slug, created_at, updated_at) VALUES (?, ?, NOW(), NOW())', array($val, $slug));
                    $tag = array('id' => (int)db()->lastInsertId());
                }
            }
            if ($tag && !isset($attached[$tag['id']])) {
                db_execute('INSERT INTO post_tag (post_id, tag_id) VALUES (?, ?)', array($postId, $tag['id']));
                $attached[$tag['id']] = true;
            }
        }
    }

    public static function uploadImage($fileKey, $subFolder = 'thumbnails')
    {
        if (empty($_FILES[$fileKey]) || $_FILES[$fileKey]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        $file = $_FILES[$fileKey];
        if ($file['size'] > 2 * 1024 * 1024) {
            throw new Exception('Ảnh tải lên vượt quá giới hạn 2MB.');
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExt = array('jpg', 'jpeg', 'png', 'webp', 'gif');
        if (!in_array($ext, $allowedExt, true)) {
            throw new Exception('Chỉ chấp nhận ảnh định dạng JPG, PNG, WebP hoặc GIF.');
        }

        $dir = ROOT_PATH . '/uploads/' . $subFolder;
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $filename = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $dest = $dir . '/' . $filename;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            throw new Exception('Không thể lưu tệp ảnh tải lên.');
        }
        return 'uploads/' . $subFolder . '/' . $filename;
    }
}
