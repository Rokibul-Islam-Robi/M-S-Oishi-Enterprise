<?php
declare(strict_types=1);

// Support cloud database URL if provided (e.g. mysql://user:pass@host:port/dbname)
$dbUrl = getenv('DATABASE_URL') ?: getenv('MYSQL_URL');
if ($dbUrl) {
    $parsed = parse_url($dbUrl);
    if ($parsed && isset($parsed['host'])) {
        return [
            'host' => $parsed['host'],
            'port' => (string) ($parsed['port'] ?? 3306),
            'dbname' => ltrim($parsed['path'] ?? '', '/'),
            'username' => $parsed['user'] ?? 'root',
            'password' => $parsed['pass'] ?? '',
            'charset' => 'utf8mb4',
        ];
    }
}

return [
    'host' => getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? '127.0.0.1'),
    'port' => (string) (getenv('DB_PORT') ?: ($_ENV['DB_PORT'] ?? '3306')),
    'dbname' => getenv('DB_NAME') ?: getenv('DB_DATABASE') ?: ($_ENV['DB_NAME'] ?? 'oishi_enterprise'),
    'username' => getenv('DB_USER') ?: getenv('DB_USERNAME') ?: ($_ENV['DB_USER'] ?? 'root'),
    'password' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : (getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : ($_ENV['DB_PASS'] ?? '')),
    'charset' => getenv('DB_CHARSET') ?: 'utf8mb4',
];
