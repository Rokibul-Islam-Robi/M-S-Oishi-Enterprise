<?php
declare(strict_types=1);

class Project extends BaseModel
{
    protected static string $table = 'projects';
    protected static string $orderBy = 'sort_order ASC, id DESC';

    public static function byStatus(string $status, bool $onlyActive = true): array
    {
        $sql = 'SELECT * FROM projects WHERE status_type = ?';
        if ($onlyActive) {
            $sql .= ' AND is_active = 1';
        }
        $sql .= ' ORDER BY sort_order ASC, id DESC';
        return Database::fetchAll($sql, [$status]);
    }

    public static function categories(bool $onlyActive = true): array
    {
        $sql = 'SELECT DISTINCT `category` FROM `projects`';
        if ($onlyActive) {
            $sql .= ' WHERE `is_active` = 1';
        }
        $sql .= ' ORDER BY `category` ASC';
        return array_values(array_filter(array_column(Database::fetchAll($sql), 'category')));
    }

    public static function years(bool $onlyActive = true): array
    {
        $sql = 'SELECT DISTINCT `completion_year` FROM `projects`';
        if ($onlyActive) {
            $sql .= ' WHERE `is_active` = 1';
        }
        $sql .= ' ORDER BY `completion_year` DESC';
        return array_values(array_filter(array_column(Database::fetchAll($sql), 'completion_year')));
    }

    public static function locations(bool $onlyActive = true): array
    {
        $sql = 'SELECT DISTINCT `location` FROM `projects`';
        if ($onlyActive) {
            $sql .= ' WHERE `is_active` = 1';
        }
        $sql .= ' ORDER BY `location` ASC';
        return array_values(array_filter(array_column(Database::fetchAll($sql), 'location')));
    }
}
