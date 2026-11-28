<?php
declare(strict_types=1);

class Service extends BaseModel
{
    protected static string $table = 'services';
    protected static string $orderBy = 'sort_order ASC, id ASC';

    public static function groups(bool $onlyActive = true): array
    {
        $sql = 'SELECT DISTINCT `category_group` FROM `' . static::$table . '`';
        if ($onlyActive) {
            $sql .= ' WHERE `is_active` = 1';
        }
        $sql .= ' ORDER BY FIELD(`category_group`, \'Civil & Infrastructure\', \'Electromechanical & Energy\', \'Supply, Medical & Environment\'), `category_group` ASC';
        $rows = Database::fetchAll($sql);
        return array_column($rows, 'category_group');
    }
}
