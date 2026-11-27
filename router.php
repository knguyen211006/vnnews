<?php
/**
 * Router for PHP built-in development server (PHP 5.4+ / 7.x / 8.x):
 * php -S 127.0.0.1:8000 router.php
 */

$requestUri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
$parsedPath = parse_url($requestUri, PHP_URL_PATH);
$uri = urldecode(is_string($parsedPath) ? $parsedPath : '/');
$filePath = __DIR__ . $uri;

if ($uri !== '/' && is_file($filePath)) {
    return false;
}

require __DIR__ . '/index.php';
