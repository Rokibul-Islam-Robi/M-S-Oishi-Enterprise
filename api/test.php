<?php
declare(strict_types=1);

header('Content-Type: text/plain; charset=utf-8');
echo "=== VERCEL PHP DIAGNOSTIC ===\n";
echo "PHP Version: " . PHP_VERSION . "\n";
echo "Server Software: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'N/A') . "\n";
echo "Request URI: " . ($_SERVER['REQUEST_URI'] ?? 'N/A') . "\n\n";

echo "=== ENVIRONMENT VARIABLES ===\n";
echo "DB_HOST: " . (getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? 'NOT SET')) . "\n";
echo "DB_PORT: " . (getenv('DB_PORT') ?: ($_ENV['DB_PORT'] ?? 'NOT SET')) . "\n";
echo "DB_USER: " . (getenv('DB_USER') ?: ($_ENV['DB_USER'] ?? 'NOT SET')) . "\n";
echo "DB_PASS: " . (!empty(getenv('DB_PASS')) || !empty($_ENV['DB_PASS']) ? 'EXISTS (length: ' . strlen(getenv('DB_PASS') ?: $_ENV['DB_PASS']) . ')' : 'NOT SET') . "\n";
echo "DB_NAME: " . (getenv('DB_NAME') ?: ($_ENV['DB_NAME'] ?? 'NOT SET')) . "\n\n";

echo "=== EXTENSIONS ===\n";
echo "PDO Loaded: " . (extension_loaded('pdo') ? 'YES' : 'NO') . "\n";
echo "PDO MySQL Loaded: " . (extension_loaded('pdo_mysql') ? 'YES' : 'NO') . "\n";
echo "OpenSSL Loaded: " . (extension_loaded('openssl') ? 'YES' : 'NO') . "\n\n";

echo "=== FILES CHECK ===\n";
$rootDir = dirname(__DIR__);
echo "Root Dir: " . $rootDir . "\n";
echo "Root exists: " . (is_dir($rootDir) ? 'YES' : 'NO') . "\n";
echo "Root index.php exists: " . (file_exists($rootDir . '/index.php') ? 'YES' : 'NO') . "\n";
echo "app/ exists: " . (is_dir($rootDir . '/app') ? 'YES' : 'NO') . "\n";
echo "core/ exists: " . (is_dir($rootDir . '/core') ? 'YES' : 'NO') . "\n";
echo "config/ exists: " . (is_dir($rootDir . '/config') ? 'YES' : 'NO') . "\n";
echo "views/ exists: " . (is_dir($rootDir . '/views') ? 'YES' : 'NO') . "\n\n";

echo "=== DATABASE CONNECTION TEST ===\n";
$caPath = dirname(__DIR__) . '/config/cacert.pem';
echo "Ca path: " . $caPath . " (exists: " . (file_exists($caPath) ? 'YES' : 'NO') . ")\n";
echo "MYSQL_ATTR_SSL_CA defined: " . (defined('PDO::MYSQL_ATTR_SSL_CA') ? 'YES (' . PDO::MYSQL_ATTR_SSL_CA . ')' : 'NO') . "\n";
echo "MYSQL_ATTR_SSL_VERIFY_SERVER_CERT defined: " . (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT') ? 'YES (' . PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT . ')' : 'NO') . "\n";

require_once dirname(__DIR__) . '/core/Database.php';
try {
    $p = Database::connection();
    $count = $p->query("SELECT COUNT(*) FROM site_settings")->fetchColumn();
    echo "SUCCESS! Connected to TiDB Cloud. Site settings rows: " . $count . "\n";
    $projCount = $p->query("SELECT COUNT(*) FROM projects")->fetchColumn();
    echo "Total projects in DB: " . $projCount . "\n";
} catch (Throwable $e) {
    echo "DB Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ':' . $e->getLine() . "\n";
}
