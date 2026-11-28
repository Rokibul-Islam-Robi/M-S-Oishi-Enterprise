<?php
declare(strict_types=1);

class AboutItem extends BaseModel
{
    protected static string $table = 'about_items';
    protected static string $orderBy = 'sort_order ASC, id ASC';

    public static function byType(string $sectionType, bool $onlyActive = true): array
    {
        $sql = 'SELECT * FROM `' . static::$table . '` WHERE `section_type` = ?';
        if ($onlyActive) {
            $sql .= ' AND `is_active` = 1';
        }
        $sql .= ' ORDER BY ' . static::$orderBy;
        return Database::fetchAll($sql, [$sectionType]);
    }
}
