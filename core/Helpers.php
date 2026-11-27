<?php
/**
 * Các hàm tiện ích dùng chung cho toàn bộ hệ thống VNNews CMS (PHP thuần 5.4+ / 7.x / 8.x)
 */

// --- Compatibility Polyfills for older PHP (5.4 / 5.5 / 5.6) & missing extensions ---

if (!function_exists('hash_equals')) {
    function hash_equals($known_string, $user_string)
    {
        if (!is_string($known_string) || !is_string($user_string)) {
            return false;
        }
        $known_len = strlen($known_string);
        if ($known_len !== strlen($user_string)) {
            return false;
        }
        $ret = 0;
        for ($i = 0; $i < $known_len; $i++) {
            $ret |= ord($known_string[$i]) ^ ord($user_string[$i]);
        }
        return $ret === 0;
    }
}

if (!defined('PASSWORD_BCRYPT')) {
    define('PASSWORD_BCRYPT', 1);
}

if (!function_exists('password_hash')) {
    function password_hash($password, $algo, $options = array())
    {
        $cost = isset($options['cost']) ? (int)$options['cost'] : 10;
        if ($cost < 4 || $cost > 31) {
            $cost = 10;
        }
        $saltRaw = secure_random_hex(16);
        $salt = substr(str_replace('+', '.', base64_encode(pack('H*', $saltRaw))), 0, 22);
        return crypt((string)$password, sprintf('$2y$%02d$%s', $cost, $salt));
    }
}

if (!function_exists('password_verify')) {
    function password_verify($password, $hash)
    {
        $ret = crypt((string)$password, (string)$hash);
        if (!is_string($ret) || strlen($ret) !== strlen((string)$hash) || strlen($ret) <= 13) {
            return false;
        }
        return hash_equals((string)$hash, $ret);
    }
}

if (!function_exists('mb_strlen')) {
    function mb_strlen($str, $encoding = 'UTF-8')
    {
        if (function_exists('iconv_strlen')) {
            $len = @iconv_strlen((string)$str, $encoding);
            if ($len !== false) {
                return $len;
            }
        }
        return strlen(utf8_decode((string)$str));
    }
}

if (!function_exists('mb_substr')) {
    function mb_substr($str, $start, $length = null, $encoding = 'UTF-8')
    {
        if (function_exists('iconv_substr')) {
            $res = ($length === null)
                ? @iconv_substr((string)$str, (int)$start, mb_strlen($str, $encoding), $encoding)
                : @iconv_substr((string)$str, (int)$start, (int)$length, $encoding);
            if ($res !== false) {
                return $res;
            }
        }
        return ($length === null) ? substr((string)$str, (int)$start) : substr((string)$str, (int)$start, (int)$length);
    }
}

if (!function_exists('mb_strrpos')) {
    function mb_strrpos($haystack, $needle, $offset = 0, $encoding = 'UTF-8')
    {
        if (function_exists('iconv_strrpos')) {
            $pos = @iconv_strrpos((string)$haystack, (string)$needle, $encoding);
            if ($pos !== false) {
                return $pos;
            }
        }
        return strrpos((string)$haystack, (string)$needle, (int)$offset);
    }
}

if (!function_exists('mb_strtolower')) {
    function mb_strtolower($str, $encoding = 'UTF-8')
    {
        $upper = array('Á','À','Ả','Ã','Ạ','Ă','Ắ','Ằ','Ẳ','Ẵ','Ặ','Â','Ấ','Ầ','Ẩ','Ẫ','Ậ','Đ','É','È','Ẻ','Ẽ','Ẹ','Ê','Ế','Ề','Ể','Ễ','Ệ','Í','Ì','Ỉ','Ĩ','Ị','Ó','Ò','Ỏ','Õ','Ọ','Ô','Ố','Ồ','Ổ','Ỗ','Ộ','Ơ','Ớ','Ờ','Ở','Ỡ','Ợ','Ú','Ù','Ủ','Ũ','Ụ','Ư','Ứ','Ừ','Ử','Ữ','Ự','Ý','Ỳ','Ỷ','Ỹ','Ỵ');
        $lower = array('á','à','ả','ã','ạ','ă','ắ','ằ','ẳ','ẵ','ặ','â','ấ','ầ','ẩ','ẫ','ậ','đ','é','è','ẻ','ẽ','ẹ','ê','ế','ề','ể','ễ','ệ','í','ì','ỉ','ĩ','ị','ó','ò','ỏ','õ','ọ','ô','ố','ồ','ổ','ỗ','ộ','ơ','ớ','ờ','ở','ỡ','ợ','ú','ù','ủ','ũ','ụ','ư','ứ','ừ','ử','ữ','ự','ý','ỳ','ỷ','ỹ','ỵ');
        return str_replace($upper, $lower, strtolower((string)$str));
    }
}

if (!function_exists('mb_strtoupper')) {
    function mb_strtoupper($str, $encoding = 'UTF-8')
    {
        $lower = array('á','à','ả','ã','ạ','ă','ắ','ằ','ẳ','ẵ','ặ','â','ấ','ầ','ẩ','ẫ','ậ','đ','é','è','ẻ','ẽ','ẹ','ê','ế','ề','ể','ễ','ệ','í','ì','ỉ','ĩ','ị','ó','ò','ỏ','õ','ọ','ô','ố','ồ','ổ','ỗ','ộ','ơ','ớ','ờ','ở','ỡ','ợ','ú','ù','ủ','ũ','ụ','ư','ứ','ừ','ử','ữ','ự','ý','ỳ','ỷ','ỹ','ỵ');
        $upper = array('Á','À','Ả','Ã','Ạ','Ă','Ắ','Ằ','Ẳ','Ẵ','Ặ','Â','Ấ','Ầ','Ẩ','Ẫ','Ậ','Đ','É','È','Ẻ','Ẽ','Ẹ','Ê','Ế','Ề','Ể','Ễ','Ệ','Í','Ì','Ỉ','Ĩ','Ị','Ó','Ò','Ỏ','Õ','Ọ','Ô','Ố','Ồ','Ổ','Ỗ','Ộ','Ơ','Ớ','Ờ','Ở','Ỡ','Ợ','Ú','Ù','Ủ','Ũ','Ụ','Ư','Ứ','Ừ','Ử','Ữ','Ự','Ý','Ỳ','Ỷ','Ỹ','Ỵ');
        return str_replace($lower, $upper, strtoupper((string)$str));
    }
}

function secure_random_hex($bytes = 16)
{
    $bytes = max(1, (int)$bytes);
    if (function_exists('random_bytes')) {
        try {
            return bin2hex(random_bytes($bytes));
        } catch (Exception $e) {
            // Fallback below
        }
    }
    if (function_exists('openssl_random_pseudo_bytes')) {
        $raw = openssl_random_pseudo_bytes($bytes);
        if ($raw !== false) {
            return bin2hex($raw);
        }
    }
    $out = '';
    while (strlen($out) < $bytes * 2) {
        $out .= md5(uniqid((string)mt_rand(), true));
    }
    return substr($out, 0, $bytes * 2);
}

function set_http_status($code)
{
    $code = (int)$code;
    if (function_exists('http_response_code')) {
        http_response_code($code);
    } else {
        header('HTTP/1.1 ' . $code, true, $code);
    }
}

function base_path_prefix()
{
    static $prefix = null;
    if ($prefix !== null) {
        return $prefix;
    }
    if (php_sapi_name() === 'cli-server') {
        $prefix = '';
        return $prefix;
    }
    $scriptName = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '';
    $dir = str_replace('\\', '/', dirname($scriptName));
    $dir = rtrim($dir, '/');
    if ($dir === '' || $dir === '.') {
        $prefix = '';
    } else {
        $prefix = $dir;
    }
    return $prefix;
}

function app_url($path = '')
{
    $prefix = base_path_prefix();
    $path = '/' . ltrim($path, '/');
    if ($path === '/') {
        return $prefix === '' ? '/' : $prefix . '/';
    }
    return $prefix . $path;
}

function current_url()
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '127.0.0.1:8000';
    $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
    return $scheme . '://' . $host . $uri;
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function csrf_token()
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = secure_random_hex(32);
    }
    return $_SESSION['_csrf_token'];
}

function csrf_field()
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf()
{
    $token = isset($_POST['_token']) ? $_POST['_token'] : (isset($_SERVER['HTTP_X_CSRF_TOKEN']) ? $_SERVER['HTTP_X_CSRF_TOKEN'] : '');
    if (empty($token) || empty($_SESSION['_csrf_token']) || !hash_equals($_SESSION['_csrf_token'], (string)$token)) {
        abort_http(403, 'Phiên làm việc đã hết hạn hoặc CSRF token không hợp lệ. Vui lòng tải lại trang.');
    }
}

function flash_set($key, $message)
{
    $_SESSION['_flash'][$key] = $message;
}

function flash_get($key, $default = null)
{
    if (isset($_SESSION['_flash'][$key])) {
        $val = $_SESSION['_flash'][$key];
        unset($_SESSION['_flash'][$key]);
        return $val;
    }
    return $default;
}

function flash_has($key)
{
    return isset($_SESSION['_flash'][$key]);
}

function set_old_input($data)
{
    $_SESSION['_old_input'] = $data;
}

function old($key, $default = '')
{
    if (isset($_SESSION['_old_input'][$key])) {
        return $_SESSION['_old_input'][$key];
    }
    return $default;
}

function clear_old_input()
{
    unset($_SESSION['_old_input']);
}

function set_errors($errors)
{
    $_SESSION['_errors'] = $errors;
}

function get_errors()
{
    if (isset($_SESSION['_errors'])) {
        return $_SESSION['_errors'];
    }
    return array();
}

function clear_errors()
{
    unset($_SESSION['_errors']);
}

function redirect_to($path)
{
    $target = (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) ? $path : app_url($path);
    header('Location: ' . $target);
    exit;
}

function redirect_back($fallback = '/')
{
    $ref = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
    if (!empty($ref)) {
        header('Location: ' . $ref);
        exit;
    }
    redirect_to($fallback);
}

function abort_http($code = 404, $message = '')
{
    set_http_status($code);
    $viewFile = ROOT_PATH . '/views/errors/' . $code . '.php';
    if (file_exists($viewFile)) {
        $errorMessage = $message;
        include $viewFile;
    } else {
        echo '<h1>HTTP ' . (int)$code . '</h1><p>' . e($message) . '</p>';
    }
    exit;
}

function view_render($view, $data = array(), $layout = null)
{
    extract($data, EXTR_SKIP);
    $viewFile = ROOT_PATH . '/views/' . str_replace('.', '/', $view) . '.php';
    if (!file_exists($viewFile)) {
        abort_http(500, 'Không tìm thấy giao diện: ' . $view);
    }

    if ($layout !== null) {
        ob_start();
        include $viewFile;
        $content = ob_get_clean();
        $layoutFile = ROOT_PATH . '/views/layouts/' . $layout . '.php';
        include $layoutFile;
    } else {
        include $viewFile;
    }
    clear_old_input();
    clear_errors();
}

function json_response($data, $status = 200)
{
    set_http_status($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, defined('JSON_UNESCAPED_UNICODE') ? JSON_UNESCAPED_UNICODE : 0);
    exit;
}

function slugify($text)
{
    $text = mb_strtolower(trim((string)$text), 'UTF-8');
    $unicode = array(
        'a' => 'á|à|ả|ã|ạ|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ',
        'd' => 'đ',
        'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',
        'i' => 'í|ì|ỉ|ĩ|ị',
        'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',
        'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',
        'y' => 'ý|ỳ|ỷ|ỹ|ỵ',
    );
    foreach ($unicode as $ascii => $pattern) {
        $text = preg_replace('/(' . $pattern . ')/u', $ascii, $text);
    }
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    $text = trim($text, '-');
    return $text !== '' ? $text : 'bai-viet-' . time();
}

function limit_text($text, $limit = 160)
{
    $text = trim(preg_replace('/\s+/u', ' ', strip_tags((string)$text)));
    if (mb_strlen($text, 'UTF-8') <= $limit) {
        return $text;
    }
    $cut = mb_substr($text, 0, $limit, 'UTF-8');
    $lastSpace = mb_strrpos($cut, ' ', 0, 'UTF-8');
    if ($lastSpace !== false && $lastSpace > (int)($limit * 0.6)) {
        $cut = mb_substr($cut, 0, $lastSpace, 'UTF-8');
    }
    $cut = rtrim($cut, " \t\n\r\0\x0B,.;:!?\"'([{-–—");
    // Nếu còn dấu ngoặc đơn hoặc ngoặc kép mở mà chưa đóng, loại bỏ dấu mở lẻ
    if (substr_count($cut, '(') > substr_count($cut, ')')) {
        $cut .= ')';
    }
    if (substr_count($cut, '"') % 2 !== 0) {
        $cut .= '"';
    }
    return $cut . '...';
}

function sanitize_html($html)
{
    $html = (string)$html;
    if (trim($html) === '') {
        return '';
    }
    // Loại bỏ các thẻ nguy hiểm cùng nội dung bên trong
    $html = preg_replace('#<(script|style|iframe|object|embed|form|input|button|textarea|select)\b[^>]*>.*?</\1>#is', '', $html);
    $html = preg_replace('#<(script|style|iframe|object|embed|meta|link|base)\b[^>]*\/?>#is', '', $html);

    // Chỉ giữ lại whitelist các thẻ an toàn
    $allowed = '<p><br><b><strong><i><em><u><s><h1><h2><h3><h4><h5><h6><ul><ol><li><blockquote><pre><code><table><thead><tbody><tr><th><td><a><img><hr><div><span>';
    $html = strip_tags($html, $allowed);

    // Loại bỏ mọi thuộc tính sự kiện on* (onclick, onerror, onload...) và javascript:
    $html = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/iu', '', $html);
    $html = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/iu', '$1="#"', $html);

    return $html;
}

function get_setting($key, $default = '')
{
    static $cache = null;
    if ($cache === null) {
        $cache = array();
        try {
            $rows = db_fetch_all('SELECT `key`, `value` FROM settings');
            foreach ($rows as $row) {
                $cache[$row['key']] = $row['value'];
            }
        } catch (Exception $e) {
            $cache = array();
        }
    }
    return isset($cache[$key]) && $cache[$key] !== '' ? $cache[$key] : $default;
}

function post_thumbnail_url($post)
{
    $postId = isset($post['id']) ? max(1, (int) $post['id']) : 1;
    $localNum = (($postId - 1) % 30) + 1;
    $fallback = app_url('/uploads/thumbnails/post-' . $localNum . '.jpg');

    $thumb = isset($post['thumbnail']) ? trim((string)$post['thumbnail']) : '';
    if ($thumb === '' || strpos($thumb, 'picsum.photos') !== false) {
        return $fallback;
    }
    if (strpos($thumb, 'http://') === 0 || strpos($thumb, 'https://') === 0) {
        return $thumb;
    }
    if (strpos($thumb, 'uploads/') === 0) {
        return app_url('/' . $thumb);
    }
    if (file_exists(ROOT_PATH . '/uploads/' . $thumb)) {
        return app_url('/uploads/' . $thumb);
    }
    if (file_exists(ROOT_PATH . '/storage/' . $thumb)) {
        return app_url('/storage/' . $thumb);
    }
    return $fallback;
}

function user_initials($name)
{
    $words = preg_split('/\s+/', trim((string)$name));
    if (count($words) >= 2) {
        $first = mb_substr($words[0], 0, 1, 'UTF-8');
        $last = mb_substr($words[count($words) - 1], 0, 1, 'UTF-8');
        return mb_strtoupper($first . $last, 'UTF-8');
    }
    return mb_strtoupper(mb_substr((string)$name, 0, 2, 'UTF-8'), 'UTF-8');
}

function reading_time_minutes($html)
{
    $words = str_word_count(strip_tags((string)$html));
    return max(1, (int)ceil($words / 200));
}

function post_status_badge($status)
{
    $map = array(
        'published' => array('label' => 'Đã xuất bản', 'class' => 'bg-success'),
        'pending'   => array('label' => 'Chờ duyệt',   'class' => 'bg-warning text-dark'),
        'draft'     => array('label' => 'Bản nháp',    'class' => 'bg-secondary'),
        'rejected'  => array('label' => 'Bị từ chối',  'class' => 'bg-danger'),
    );
    return isset($map[$status]) ? $map[$status] : array('label' => $status, 'class' => 'bg-secondary');
}

function time_ago_vn($datetime)
{
    if (empty($datetime)) {
        return '';
    }
    $ts = strtotime($datetime);
    $diff = time() - $ts;
    if ($diff < 60) {
        return 'Vừa xong';
    }
    if ($diff < 3600) {
        return floor($diff / 60) . ' phút trước';
    }
    if ($diff < 86400) {
        return floor($diff / 3600) . ' giờ trước';
    }
    return date('d/m/Y H:i', $ts);
}
