<?php
/**
 * Cấu hình kết nối CSDL MySQL bằng PDO thuần (tương thích PHP 7.4+ & PHP 8.x)
 */
class Database
{
    private static $pdo = null;

    public static function connection()
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $host = '127.0.0.1';
        $port = '3306';
        $dbname = 'cms_tin_tuc';
        $username = 'root';
        $password = '';
        $charset = 'utf8mb4';

        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";
        $options = array(
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        );

        try {
            self::$pdo = new PDO($dsn, $username, $password, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            die('<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><title>Lỗi kết nối CSDL</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
                <body class="bg-light p-5"><div class="container"><div class="alert alert-danger shadow-sm">
                <h4 class="alert-heading">Không thể kết nối MySQL (cms_tin_tuc)!</h4>
                <p>Vui lòng bật <strong>MySQL</strong> trong XAMPP Control Panel và đảm bảo đã import file <code>database/schema.sql</code>.</p>
                <hr><small class="text-muted">' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</small>
                </div></div></body></html>');
        }

        return self::$pdo;
    }
}

function db()
{
    return Database::connection();
}

function db_fetch_all($sql, $params = array())
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function db_fetch_one($sql, $params = array())
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row !== false ? $row : null;
}

function db_scalar($sql, $params = array(), $default = 0)
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $val = $stmt->fetchColumn();
    return $val !== false ? $val : $default;
}

function db_execute($sql, $params = array())
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}
