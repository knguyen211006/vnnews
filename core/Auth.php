<?php
/**
 * Quản lý Xác thực (Authentication) & Phân quyền (RBAC + Ownership) bằng PHP thuần
 */
class Auth
{
    private static $cachedUser = null;

    public static function user()
    {
        if (empty($_SESSION['user_id'])) {
            return null;
        }
        if (self::$cachedUser !== null && self::$cachedUser['id'] == $_SESSION['user_id']) {
            return self::$cachedUser;
        }
        $user = db_fetch_one('SELECT * FROM users WHERE id = ? LIMIT 1', array($_SESSION['user_id']));
        if (!$user || !(int)$user['is_active']) {
            self::logout();
            return null;
        }
        self::$cachedUser = $user;
        return $user;
    }

    public static function check()
    {
        return self::user() !== null;
    }

    public static function id()
    {
        $u = self::user();
        return $u ? (int)$u['id'] : null;
    }

    public static function isAdmin()
    {
        $u = self::user();
        return $u && $u['role'] === 'admin';
    }

    public static function isAuthor()
    {
        $u = self::user();
        return $u && $u['role'] === 'author';
    }

    public static function isUser()
    {
        $u = self::user();
        return $u && $u['role'] === 'user';
    }

    public static function login($user)
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        self::$cachedUser = $user;
    }

    public static function logout()
    {
        unset($_SESSION['user_id']);
        self::$cachedUser = null;
    }

    public static function requireAuth()
    {
        if (!self::check()) {
            flash_set('error', 'Vui lòng đăng nhập để tiếp tục.');
            redirect_to('/dang-nhap');
        }
    }

    public static function requireRole($roles)
    {
        self::requireAuth();
        $user = self::user();
        if (!in_array($user['role'], (array)$roles, true)) {
            abort_http(403, 'Bạn không có quyền truy cập chức năng này.');
        }
    }

    public static function canEditPost($post)
    {
        $user = self::user();
        if (!$user) {
            return false;
        }
        if ($user['role'] === 'admin') {
            return true;
        }
        return (int)$post['user_id'] === (int)$user['id'];
    }
}
