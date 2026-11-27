<?php
/**
 * AuthController — Đăng nhập, Đăng ký, Đăng xuất & Quên mật khẩu (PHP thuần)
 */
class AuthController
{
    public function showLogin()
    {
        if (Auth::check()) {
            redirect_to(Auth::isUser() ? '/' : '/dashboard');
        }
        view_render('auth.login', array('title' => 'Đăng nhập | VNNews CMS'));
    }

    public function login()
    {
        verify_csrf();

        // Giới hạn tốc độ đăng nhập (tối đa 5 lần thất bại / 60 giây)
        $attempts = isset($_SESSION['login_attempts']) ? (int)$_SESSION['login_attempts'] : 0;
        $lockUntil = isset($_SESSION['login_lock_until']) ? (int)$_SESSION['login_lock_until'] : 0;
        if ($lockUntil > time()) {
            flash_set('error', 'Bạn đã thử đăng nhập sai quá nhiều lần. Vui lòng thử lại sau ít phút.');
            redirect_to('/dang-nhap');
        }

        $email = trim((string)(isset($_POST['email']) ? $_POST['email'] : ''));
        $password = (string)(isset($_POST['password']) ? $_POST['password'] : '');
        set_old_input(array('email' => $email));

        $user = db_fetch_one('SELECT * FROM users WHERE email = ? LIMIT 1', array($email));
        if (!$user || !password_verify($password, $user['password'])) {
            $attempts++;
            $_SESSION['login_attempts'] = $attempts;
            if ($attempts >= 5) {
                $_SESSION['login_lock_until'] = time() + 60;
                $_SESSION['login_attempts'] = 0;
            }
            flash_set('error', 'Email hoặc mật khẩu không chính xác.');
            redirect_to('/dang-nhap');
        }

        if (!(int)$user['is_active']) {
            flash_set('error', 'Tài khoản của bạn đã bị quản trị viên khóa.');
            redirect_to('/dang-nhap');
        }

        unset($_SESSION['login_attempts'], $_SESSION['login_lock_until']);
        Auth::login($user);
        flash_set('success', 'Đăng nhập thành công! Chào mừng ' . $user['name'] . '.');
        redirect_to($user['role'] === 'user' ? '/' : '/dashboard');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            redirect_to(Auth::isUser() ? '/' : '/dashboard');
        }
        view_render('auth.register', array('title' => 'Đăng ký Tài khoản Độc giả | VNNews CMS'));
    }

    public function register()
    {
        verify_csrf();
        $name = trim((string)(isset($_POST['name']) ? $_POST['name'] : ''));
        $email = trim((string)(isset($_POST['email']) ? $_POST['email'] : ''));
        $password = (string)(isset($_POST['password']) ? $_POST['password'] : '');
        $confirm = (string)(isset($_POST['password_confirmation']) ? $_POST['password_confirmation'] : '');

        set_old_input(array('name' => $name, 'email' => $email));

        $errors = array();
        if ($name === '' || mb_strlen($name, 'UTF-8') < 2) {
            $errors[] = 'Họ tên phải có ít nhất 2 ký tự.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Địa chỉ email không hợp lệ.';
        } elseif ((int)db_scalar('SELECT COUNT(*) FROM users WHERE email = ?', array($email)) > 0) {
            $errors[] = 'Email này đã được sử dụng.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự.';
        } elseif ($password !== $confirm) {
            $errors[] = 'Xác nhận mật khẩu không khớp.';
        }

        if (!empty($errors)) {
            flash_set('error', implode(' ', $errors));
            redirect_to('/dang-ky');
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        db_execute("
            INSERT INTO users (name, email, password, role, is_active, created_at, updated_at)
            VALUES (?, ?, ?, 'user', 1, NOW(), NOW())
        ", array($name, $email, $hash));

        $newUser = db_fetch_one('SELECT * FROM users WHERE id = ?', array((int)db()->lastInsertId()));
        Auth::login($newUser);
        flash_set('success', 'Đăng ký tài khoản người dùng thành công! Bây giờ bạn có thể bình luận bài viết.');
        redirect_to('/');
    }

    public function logout()
    {
        verify_csrf();
        Auth::logout();
        flash_set('success', 'Bạn đã đăng xuất khỏi hệ thống.');
        redirect_to('/');
    }

    public function showForgot()
    {
        view_render('auth.forgot-password', array('title' => 'Quên mật khẩu | VNNews CMS'));
    }

    public function sendReset()
    {
        verify_csrf();
        $email = trim((string)(isset($_POST['email']) ? $_POST['email'] : ''));
        $user = db_fetch_one('SELECT * FROM users WHERE email = ? LIMIT 1', array($email));
        if (!$user) {
            flash_set('error', 'Không tìm thấy tài khoản với email này.');
            redirect_to('/quen-mat-khau');
        }
        $token = bin2hex(random_bytes(24));
        db_execute('DELETE FROM password_reset_tokens WHERE email = ?', array($email));
        db_execute('INSERT INTO password_reset_tokens (email, token, created_at) VALUES (?, ?, NOW())', array($email, $token));
        flash_set('success', 'Đã tạo liên kết đặt lại mật khẩu (chế độ local): ' . app_url('/dat-lai-mat-khau/' . $token . '?email=' . urlencode($email)));
        redirect_to('/quen-mat-khau');
    }

    public function showReset($token)
    {
        $email = isset($_GET['email']) ? trim((string)$_GET['email']) : '';
        view_render('auth.reset-password', array('title' => 'Đặt lại mật khẩu', 'token' => $token, 'email' => $email));
    }

    public function updatePassword()
    {
        verify_csrf();
        $email = trim((string)(isset($_POST['email']) ? $_POST['email'] : ''));
        $token = trim((string)(isset($_POST['token']) ? $_POST['token'] : ''));
        $password = (string)(isset($_POST['password']) ? $_POST['password'] : '');
        $confirm = (string)(isset($_POST['password_confirmation']) ? $_POST['password_confirmation'] : '');

        $row = db_fetch_one('SELECT * FROM password_reset_tokens WHERE email = ? AND token = ? LIMIT 1', array($email, $token));
        if (!$row) {
            flash_set('error', 'Token đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.');
            redirect_to('/quen-mat-khau');
        }
        if (strlen($password) < 6 || $password !== $confirm) {
            flash_set('error', 'Mật khẩu tối thiểu 6 ký tự và phải khớp xác nhận.');
            redirect_back('/quen-mat-khau');
        }
        db_execute('UPDATE users SET password = ?, updated_at = NOW() WHERE email = ?', array(password_hash($password, PASSWORD_BCRYPT), $email));
        db_execute('DELETE FROM password_reset_tokens WHERE email = ?', array($email));
        flash_set('success', 'Đổi mật khẩu thành công! Vui lòng đăng nhập.');
        redirect_to('/dang-nhap');
    }
}
