<?php
/**
 * Local development router for PHP built-in web server.
 * This handles serving static assets and clean URL routing without .php extensions.
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = urldecode($uri);
$file = __DIR__ . $uri;

// If the requested path is a directory, check for index.php/index.html
if (is_dir($file)) {
    if (file_exists($file . '/index.php')) {
        include $file . '/index.php';
        return;
    } elseif (file_exists($file . '/index.html')) {
        return false;
    }
}

// If the requested file exists (like static css, js, images), serve it directly
if (file_exists($file) && !is_dir($file)) {
    return false;
}

// If the file exists with a .php extension, execute it
if (file_exists($file . '.php')) {
    include $file . '.php';
    return;
}

// Fallback to index.php for root or let php built-in server handle 404
if ($uri === '/') {
    include __DIR__ . '/index.php';
    return;
}

return false;
