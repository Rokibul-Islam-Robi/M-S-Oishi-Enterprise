<?php
declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Register shutdown function to catch any fatal error before Lambda crashes
register_shutdown_function(function (): void {
    $err = error_get_last();
    if ($err !== null && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR], true)) {
        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: text/html; charset=utf-8');
        }
        echo '<div style="font-family:sans-serif;padding:32px;background:#0f172a;color:#f8fafc;max-width:800px;margin:40px auto;border-radius:12px;border:1px solid #334155;">';
        echo '<h2 style="color:#f87171;margin-top:0;">PHP Fatal Error on Vercel</h2>';
        echo '<p><strong>Message:</strong> ' . htmlspecialchars((string) $err['message'], ENT_QUOTES, 'UTF-8') . '</p>';
        echo '<p><strong>Location:</strong> ' . htmlspecialchars((string) $err['file'] . ':' . $err['line'], ENT_QUOTES, 'UTF-8') . '</p>';
        echo '</div>';
    }
});

$rootIndex = dirname(__DIR__) . '/index.php';

if (!file_exists($rootIndex)) {
    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    echo '<div style="font-family:sans-serif;padding:32px;background:#0f172a;color:#f8fafc;max-width:800px;margin:40px auto;border-radius:12px;border:1px solid #334155;">';
    echo '<h2 style="color:#f87171;margin-top:0;">File Bundle Notice</h2>';
    echo '<p>Could not locate root <code>index.php</code> at <code>' . htmlspecialchars($rootIndex) . '</code>.</p>';
    echo '<p>Current directory files: <pre>' . htmlspecialchars(print_r(scandir(__DIR__), true)) . '</pre></p>';
    echo '</div>';
    exit(1);
}

try {
    require $rootIndex;
} catch (\Throwable $e) {
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=utf-8');
    }
    echo '<div style="font-family:sans-serif;padding:32px;background:#0f172a;color:#f8fafc;max-width:800px;margin:40px auto;border-radius:12px;border:1px solid #334155;">';
    echo '<h2 style="color:#f87171;margin-top:0;">Application Exception on Vercel</h2>';
    echo '<p><strong>Message:</strong> ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<p><strong>File:</strong> ' . htmlspecialchars($e->getFile() . ':' . $e->getLine(), ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<pre style="background:#0b1120;padding:16px;border-radius:8px;overflow-x:auto;color:#cbd5e1;">' . htmlspecialchars($e->getTraceAsString(), ENT_QUOTES, 'UTF-8') . '</pre>';
    echo '</div>';
}
