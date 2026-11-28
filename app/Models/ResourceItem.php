<?php
declare(strict_types=1);

class ResourceItem extends BaseModel
{
    protected static string $table = 'resources';
    protected static string $orderBy = 'sort_order ASC, id ASC';

    public static function publicAll(): array
    {
        return Database::fetchAll(
            'SELECT * FROM `' . static::$table . '` WHERE `is_active` = 1 AND `is_public` = 1 ORDER BY ' . static::$orderBy
        );
    }
}
