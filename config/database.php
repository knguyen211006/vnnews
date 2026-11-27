<?php
/**
 * Cấu hình kết nối CSDL MySQL bằng PDO thuần (tương thích PHP 5.4+ / 7.x / 8.x)
 */
class Database
{
    private static $pdo = null;

    public static function connection()
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $host = getenv('DB_HOST');
        $host = ($host !== false && $host !== '') ? $host : '127.0.0.1';

        $port = getenv('DB_PORT');
        $port = ($port !== false && $port !== '') ? $port : '3306';

        $dbname = getenv('DB_DATABASE');
        $dbname = ($dbname !== false && $dbname !== '') ? $dbname : 'cms_tin_tuc';

        $username = getenv('DB_USERNAME');
        $username = ($username !== false && $username !== '') ? $username : 'root';

        $password = getenv('DB_PASSWORD');
        $password = ($password !== false) ? $password : '';

        $options = array(
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        );

        $connected = false;
        $lastError = null;
        foreach (array('utf8mb4', 'utf8') as $charset) {
            $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";
            try {
                self::$pdo = new PDO($dsn, $username, $password, $options);
                self::$pdo->exec("SET NAMES {$charset}");
                $connected = true;
                break;
            } catch (PDOException $e) {
                $lastError = $e;
            }
        }

        if (!$connected) {
            if (function_exists('http_response_code')) {
                http_response_code(500);
            } else {
                header('HTTP/1.1 500 Internal Server Error', true, 500);
            }
            $errMsg = $lastError ? $lastError->getMessage() : 'Unknown database error';
            die('<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><title>Lỗi kết nối CSDL</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
                <body class="bg-light p-5"><div class="container"><div class="alert alert-danger shadow-sm">
                <h4 class="alert-heading">Không thể kết nối MySQL (' . htmlspecialchars($dbname, ENT_QUOTES, 'UTF-8') . ' - cổng ' . htmlspecialchars($port, ENT_QUOTES, 'UTF-8') . ')!</h4>
                <p>Vui lòng bật <strong>MySQL</strong> trong XAMPP/Laragon/WAMP Control Panel và đảm bảo đã import file <code>database/schema.sql</code>.</p>
                <hr><small class="text-muted">' . htmlspecialchars($errMsg, ENT_QUOTES, 'UTF-8') . '</small>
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
