<?php
declare(strict_types=1);

class Database
{
    private static ?PDO $pdo = null;

    public static function connection(): PDO
    {
        if (self::$pdo === null) {
            $cfg = require __DIR__ . '/../config/database.php';
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $cfg['host'],
                $cfg['port'],
                $cfg['dbname'],
                $cfg['charset']
            );
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            // Enable SSL for cloud databases (e.g. TiDB Cloud Serverless)
            $isRemote = !in_array($cfg['host'], ['127.0.0.1', 'localhost', '::1'], true);
            if ($isRemote) {
                if (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
                    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
                }
                if (defined('PDO::MYSQL_ATTR_SSL_CA')) {
                    $bundledCa = __DIR__ . '/../config/cacert.pem';
                    if (file_exists($bundledCa)) {
                        $resolved = realpath($bundledCa);
                        $options[PDO::MYSQL_ATTR_SSL_CA] = $resolved !== false ? $resolved : $bundledCa;
                    } else {
                        $caPaths = [
                            '/etc/ssl/certs/ca-certificates.crt',
                            '/etc/pki/tls/certs/ca-bundle.crt',
                            '/etc/ssl/cert.pem',
                        ];
                        foreach ($caPaths as $ca) {
                            if (file_exists($ca)) {
                                $options[PDO::MYSQL_ATTR_SSL_CA] = $ca;
                                break;
                            }
                        }
                    }
                }
            }

            try {
                self::$pdo = new PDO($dsn, $cfg['username'], $cfg['password'], $options);
            } catch (PDOException $e) {
                if ($isRemote) {
                    $systemCa = '/etc/ssl/certs/ca-certificates.crt';
                    if (file_exists($systemCa) && ($options[PDO::MYSQL_ATTR_SSL_CA] ?? '') !== $systemCa) {
                        $options[PDO::MYSQL_ATTR_SSL_CA] = $systemCa;
                        self::$pdo = new PDO($dsn, $cfg['username'], $cfg['password'], $options);
                    } else {
                        throw $e;
                    }
                } else {
                    throw $e;
                }
            }
        }
        return self::$pdo;
    }

    public static function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = self::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function fetchAll(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    public static function fetchOne(string $sql, array $params = []): ?array
    {
        $row = self::query($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public static function insert(string $table, array $data): int
    {
        $columns = array_keys($data);
        $placeholders = array_fill(0, count($columns), '?');
        $sql = sprintf(
            'INSERT INTO `%s` (`%s`) VALUES (%s)',
            $table,
            implode('`, `', $columns),
            implode(', ', $placeholders)
        );
        self::query($sql, array_values($data));
        return (int) self::connection()->lastInsertId();
    }

    public static function update(string $table, int $id, array $data): bool
    {
        $sets = [];
        foreach (array_keys($data) as $col) {
            $sets[] = "`{$col}` = ?";
        }
        $sql = sprintf('UPDATE `%s` SET %s WHERE `id` = ?', $table, implode(', ', $sets));
        $values = array_values($data);
        $values[] = $id;
        return self::query($sql, $values)->rowCount() >= 0;
    }

    public static function delete(string $table, int $id): bool
    {
        $sql = sprintf('DELETE FROM `%s` WHERE `id` = ?', $table);
        return self::query($sql, [$id])->rowCount() > 0;
    }
}
