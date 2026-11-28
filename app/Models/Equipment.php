<?php
declare(strict_types=1);

class Equipment extends BaseModel
{
    protected static string $table = 'equipment';
    protected static string $orderBy = 'sort_order ASC, id ASC';

    public static function categories(bool $onlyActive = true): array
    {
        $sql = 'SELECT DISTINCT `category` FROM `' . static::$table . '`';
        if ($onlyActive) {
            $sql .= ' WHERE `is_active` = 1';
        }
        $sql .= ' ORDER BY FIELD(`category`, \'Construction Equipment\', \'Machinery\', \'Tools & Testing\', \'Safety Equipment\', \'Office Equipment\'), `category` ASC';
        return array_column(Database::fetchAll($sql), 'category');
    }
}
