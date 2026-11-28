<?php
declare(strict_types=1);

// Router script for PHP built-in development server:
// php -S 127.0.0.1:8000 dev-router.php

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
$filePath = __DIR__ . $uri;

// Serve existing static files from assets/, uploads/, image/, or static pdfs
if ($uri !== '/' && is_file($filePath)) {
    if (preg_match('#^/(assets|uploads|image)/#', $uri) || preg_match('#\.pdf$#i', $uri)) {
        return false;
    }
}

require __DIR__ . '/index.php';
