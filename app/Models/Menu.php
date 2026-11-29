<?php
declare(strict_types=1);

class Menu extends BaseModel
{
    protected static string $table = 'menus';
    protected static string $orderBy = 'sort_order ASC, id ASC';

    public static function byLocation(string $location, bool $onlyActive = true): array
    {
        $cacheKey = "menus_{$location}_" . ($onlyActive ? '1' : '0');
        return Cache::remember($cacheKey, 600, function () use ($location, $onlyActive) {
            $sql = 'SELECT * FROM menus WHERE location = ?';
            if ($onlyActive) {
                $sql .= ' AND is_active = 1';
            }
            $sql .= ' ORDER BY sort_order ASC, id ASC';
            return Database::fetchAll($sql, [$location]);
        });
    }
}
