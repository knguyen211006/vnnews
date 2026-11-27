<?php
/**
 * VNNews CMS - Cross-Version CLI Bootstrap Helper
 * Compatible with PHP 5.4, 5.5, 5.6, 7.x, and 8.x (no PHP 7+ syntax)
 */

error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);

if (php_sapi_name() !== 'cli') {
    exit(1);
}

$cmd = isset($argv[1]) ? $argv[1] : '';

switch ($cmd) {
    case 'version-ok':
        echo PHP_VERSION . "\n";
        exit(version_compare(PHP_VERSION, '5.4.0', '>=') ? 0 : 1);

    case 'check-ext':
        $ext = isset($argv[2]) ? $argv[2] : '';
        exit(($ext !== '' && extension_loaded($ext)) ? 0 : 1);

    case 'sleep':
        $sec = isset($argv[2]) ? (int)$argv[2] : 1;
        if ($sec < 1) {
            $sec = 1;
        }
        if ($sec > 30) {
            $sec = 30;
        }
        sleep($sec);
        exit(0);

    case 'open-browser':
        $host = isset($argv[2]) ? $argv[2] : '127.0.0.1';
        $port = isset($argv[3]) ? (int)$argv[3] : 8000;
        for ($i = 0; $i < 20; $i++) {
            $errno = 0;
            $errstr = '';
            $fp = @fsockopen($host, $port, $errno, $errstr, 1);
            if ($fp) {
                fclose($fp);
                break;
            }
            usleep(500000);
        }
        $url = 'http://' . $host . ':' . $port;
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            @pclose(@popen('start "" "' . $url . '"', 'r'));
        }
        exit(0);

    case 'check-port':
        $host = isset($argv[2]) ? $argv[2] : '127.0.0.1';
        $port = isset($argv[3]) ? (int)$argv[3] : 3306;
        $errno = 0;
        $errstr = '';
        $fp = @fsockopen($host, $port, $errno, $errstr, 1);
        if ($fp) {
            fclose($fp);
            exit(0);
        }
        exit(1);

    case 'find-free-port':
        $start = isset($argv[2]) ? (int)$argv[2] : 8000;
        if ($start < 1024 || $start > 65000) {
            $start = 8000;
        }
        for ($p = $start; $p < $start + 100; $p++) {
            $errno = 0;
            $errstr = '';
            $fp = @fsockopen('127.0.0.1', $p, $errno, $errstr, 0.2);
            if ($fp) {
                fclose($fp);
                continue;
            }
            $sock = @stream_socket_server('tcp://127.0.0.1:' . $p, $errno, $errstr);
            if ($sock) {
                fclose($sock);
                echo $p . "\n";
                exit(0);
            }
        }
        echo $start . "\n";
        exit(1);

    case 'detect-myini-port':
        $iniPath = isset($argv[2]) ? $argv[2] : '';
        $port = 3306;
        if ($iniPath !== '' && is_file($iniPath)) {
            $lines = @file($iniPath, FILE_IGNORE_NEW_LINES);
            if (is_array($lines)) {
                $inMysqld = false;
                foreach ($lines as $line) {
                    $trim = trim($line);
                    if ($trim === '' || $trim[0] === '#' || $trim[0] === ';') {
                        continue;
                    }
                    if ($trim[0] === '[') {
                        $inMysqld = (strtolower($trim) === '[mysqld]');
                        continue;
                    }
                    if ($inMysqld && preg_match('/^port\s*=\s*(\d+)/i', $trim, $m)) {
                        $port = (int)$m[1];
                        break;
                    }
                }
            }
        }
        echo $port . "\n";
        exit(0);

    case 'setup-db':
        exit(vnnews_setup_db());

    default:
        fwrite(STDERR, "Usage: php core/bootstrap_cli.php <version-ok|check-ext|check-port|find-free-port|detect-myini-port|setup-db>\n");
        exit(1);
}

function vnnews_env($key, $default)
{
    $val = getenv($key);
    if ($val === false || $val === '') {
        return $default;
    }
    return $val;
}

function vnnews_connect_mysql($host, $port, $user, $pass, &$usedCharset)
{
    $charsets = array('utf8mb4', 'utf8');
    $lastEx = null;
    foreach ($charsets as $cs) {
        try {
            $dsn = 'mysql:host=' . $host . ';port=' . $port . ';charset=' . $cs;
            $pdo = new PDO($dsn, $user, $pass, array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ));
            $pdo->exec('SET NAMES ' . $cs);
            $usedCharset = $cs;
            return $pdo;
        } catch (Exception $e) {
            $lastEx = $e;
        }
    }
    throw $lastEx;
}

function vnnews_split_sql($sql)
{
    $statements = array();
    $len = strlen($sql);
    $buffer = '';
    $inSingle = false;
    $inDouble = false;
    $inBacktick = false;

    for ($i = 0; $i < $len; $i++) {
        $ch = $sql[$i];
        $next = ($i + 1 < $len) ? $sql[$i + 1] : '';

        // Inside single-quoted string
        if ($inSingle) {
            $buffer .= $ch;
            if ($ch === '\\' && $i + 1 < $len) {
                $buffer .= $next;
                $i++;
            } elseif ($ch === "'") {
                if ($next === "'") {
                    $buffer .= $next;
                    $i++;
                } else {
                    $inSingle = false;
                }
            }
            continue;
        }

        // Inside double-quoted string
        if ($inDouble) {
            $buffer .= $ch;
            if ($ch === '\\' && $i + 1 < $len) {
                $buffer .= $next;
                $i++;
            } elseif ($ch === '"') {
                if ($next === '"') {
                    $buffer .= $next;
                    $i++;
                } else {
                    $inDouble = false;
                }
            }
            continue;
        }

        // Inside backtick identifier
        if ($inBacktick) {
            $buffer .= $ch;
            if ($ch === '`') {
                $inBacktick = false;
            }
            continue;
        }

        // Skip -- line comments
        if ($ch === '-' && $next === '-') {
            $third = ($i + 2 < $len) ? $sql[$i + 2] : '';
            if ($third === ' ' || $third === "\t" || $third === "\r" || $third === "\n" || $third === '') {
                while ($i < $len && $sql[$i] !== "\n") {
                    $i++;
                }
                continue;
            }
        }

        // Skip # line comments
        if ($ch === '#') {
            while ($i < $len && $sql[$i] !== "\n") {
                $i++;
            }
            continue;
        }

        // Block comments /* ... */ (keep MySQL /*! ... */ conditional comments)
        if ($ch === '/' && $next === '*') {
            $isConditional = ($i + 2 < $len && $sql[$i + 2] === '!');
            $startPos = $i;
            $i += 2;
            while ($i + 1 < $len && !($sql[$i] === '*' && $sql[$i + 1] === '/')) {
                $i++;
            }
            $i += 1; // point to '/'
            if ($isConditional) {
                $buffer .= substr($sql, $startPos, $i - $startPos + 1);
            }
            continue;
        }

        if ($ch === "'") {
            $inSingle = true;
            $buffer .= $ch;
            continue;
        }
        if ($ch === '"') {
            $inDouble = true;
            $buffer .= $ch;
            continue;
        }
        if ($ch === '`') {
            $inBacktick = true;
            $buffer .= $ch;
            continue;
        }

        if ($ch === ';') {
            $trimmed = trim($buffer);
            if ($trimmed !== '') {
                $statements[] = $trimmed;
            }
            $buffer = '';
            continue;
        }

        $buffer .= $ch;
    }

    $trimmed = trim($buffer);
    if ($trimmed !== '') {
        $statements[] = $trimmed;
    }

    return $statements;
}

function vnnews_exec_compat($pdo, $stmt, $usedCharset)
{
    $sql = $stmt;
    if ($usedCharset === 'utf8') {
        $sql = str_ireplace('utf8mb4_unicode_ci', 'utf8_unicode_ci', $sql);
        $sql = str_ireplace('utf8mb4', 'utf8', $sql);
    }

    $attempts = 0;
    while ($attempts < 4) {
        $attempts++;
        try {
            $pdo->exec($sql);
            return;
        } catch (PDOException $e) {
            $driverCode = isset($e->errorInfo[1]) ? (int)$e->errorInfo[1] : 0;

            // MySQL 5.5/5.6: Specified key was too long (767 bytes with utf8mb4 varchar(255))
            if ($driverCode === 1071 || $driverCode === 1709) {
                $rewritten = preg_replace('/varchar\(255\)/i', 'varchar(191)', $sql);
                if ($rewritten !== null && $rewritten !== $sql) {
                    $sql = $rewritten;
                    continue;
                }
            }

            // MySQL 5.5 InnoDB: FULLTEXT indexes not supported
            if ($driverCode === 1214) {
                $rewritten = preg_replace('/,?\s*FULLTEXT\s+KEY\s+`[^`]+`\s*\([^)]+\)/i', '', $sql);
                if ($rewritten !== null && $rewritten !== $sql) {
                    $sql = $rewritten;
                    continue;
                }
            }

            // Older MySQL without utf8mb4 / unknown collation
            if ($driverCode === 1115 || $driverCode === 1273) {
                $rewritten = str_ireplace('utf8mb4_unicode_ci', 'utf8_unicode_ci', $sql);
                $rewritten = str_ireplace('utf8mb4', 'utf8', $rewritten);
                if ($rewritten !== $sql) {
                    $sql = $rewritten;
                    continue;
                }
            }

            throw $e;
        }
    }
}

function vnnews_setup_db()
{
    if (!extension_loaded('pdo_mysql')) {
        echo "[LOI DB] PHP chua bat extension pdo_mysql. Hay kiem tra file php.ini.\n";
        return 2;
    }

    $host = vnnews_env('DB_HOST', '127.0.0.1');
    $port = vnnews_env('DB_PORT', '3306');
    $dbName = vnnews_env('DB_DATABASE', 'cms_tin_tuc');
    $user = vnnews_env('DB_USERNAME', 'root');
    $pass = getenv('DB_PASSWORD');
    if ($pass === false) {
        $pass = '';
    }

    try {
        $usedCharset = 'utf8mb4';
        $pdo = vnnews_connect_mysql($host, $port, $user, $pass, $usedCharset);

        $stmt = $pdo->prepare('SHOW DATABASES LIKE ?');
        $stmt->execute(array($dbName));
        $dbExists = ($stmt->fetch() !== false);

        $hasPostsTable = false;
        if ($dbExists) {
            $pdo->exec('USE `' . str_replace('`', '', $dbName) . '`');
            $tStmt = $pdo->query("SHOW TABLES LIKE 'posts'");
            $hasPostsTable = ($tStmt && $tStmt->fetch() !== false);
        }

        if ($dbExists && $hasPostsTable) {
            echo "      Database {$dbName} da san sang (cong {$port}).\n";
            return 0;
        }

        $schemaFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'schema.sql';
        if (!is_file($schemaFile)) {
            echo "[LOI DB] Khong tim thay file database/schema.sql.\n";
            return 1;
        }

        $sqlContent = file_get_contents($schemaFile);
        if ($sqlContent === false) {
            echo "[LOI DB] Khong the doc file database/schema.sql.\n";
            return 1;
        }

        // Remove UTF-8 BOM if present
        if (substr($sqlContent, 0, 3) === "\xEF\xBB\xBF") {
            $sqlContent = substr($sqlContent, 3);
        }

        echo "      Dang tu dong khoi tao database {$dbName} tu database/schema.sql...\n";
        $statements = vnnews_split_sql($sqlContent);
        foreach ($statements as $query) {
            vnnews_exec_compat($pdo, $query, $usedCharset);
        }

        $pdo->exec('USE `' . str_replace('`', '', $dbName) . '`');
        $count = (int)$pdo->query('SELECT COUNT(*) FROM posts')->fetchColumn();
        echo "      Da tao va nap du lieu {$dbName} thanh cong ({$count} bai viet mau)!\n";
        return 0;
    } catch (Exception $e) {
        echo '[LOI DB] ' . $e->getMessage() . "\n";
        return 1;
    }
}
