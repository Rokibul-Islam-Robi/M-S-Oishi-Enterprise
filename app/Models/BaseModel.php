<?php
declare(strict_types=1);

abstract class BaseModel
{
    protected static string $table = '';
    protected static string $orderBy = 'sort_order ASC, id ASC';

    public static function all(bool $onlyActive = false): array
    {
        $cacheKey = 'model_' . static::$table . '_all_' . ($onlyActive ? '1' : '0');
        return Cache::remember($cacheKey, 600, function () use ($onlyActive) {
            $sql = 'SELECT * FROM `' . static::$table . '`';
            if ($onlyActive) {
                $sql .= ' WHERE `is_active` = 1';
            }
            $sql .= ' ORDER BY ' . static::$orderBy;
            return Database::fetchAll($sql);
        });
    }

    public static function find(int $id): ?array
    {
        return Database::fetchOne('SELECT * FROM `' . static::$table . '` WHERE `id` = ? LIMIT 1', [$id]);
    }

    public static function findBySlug(string $slug, bool $onlyActive = true): ?array
    {
        $sql = 'SELECT * FROM `' . static::$table . '` WHERE `slug` = ?';
        if ($onlyActive) {
            $sql .= ' AND `is_active` = 1';
        }
        $sql .= ' LIMIT 1';
        return Database::fetchOne($sql, [$slug]);
    }

    public static function create(array $data): int
    {
        Cache::flush();
        return Database::insert(static::$table, $data);
    }

    public static function updateById(int $id, array $data): bool
    {
        Cache::flush();
        return Database::update(static::$table, $id, $data);
    }

    public static function deleteById(int $id): bool
    {
        Cache::flush();
        return Database::delete(static::$table, $id);
    }

    public static function countAll(): int
    {
        $row = Database::fetchOne('SELECT COUNT(*) AS total FROM `' . static::$table . '`');
        return (int) ($row['total'] ?? 0);
    }
}
