<?php
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$path = __DIR__ . $uri;
if ($uri !== '/' && file_exists($path) && !is_dir($path)) {
    return false;
}
if (preg_match('~^/([a-z0-9_\-]+)/?$~i', $uri, $m)) {
    $candidate = __DIR__ . '/' . $m[1] . '.php';
    if (is_file($candidate)) {
        require $candidate;
        return;
    }
}
if ($uri === '/' || $uri === '') {
    require __DIR__ . '/index.php';
    return;
}
http_response_code(404);
require __DIR__ . '/404.php';
