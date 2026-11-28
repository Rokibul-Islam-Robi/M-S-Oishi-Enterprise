<?php
declare(strict_types=1);

class TeamMember extends BaseModel
{
    protected static string $table = 'team_members';
    protected static string $orderBy = 'sort_order ASC, id ASC';

    public static function departments(bool $onlyActive = true): array
    {
        $sql = 'SELECT DISTINCT `department` FROM `' . static::$table . '`';
        if ($onlyActive) {
            $sql .= ' WHERE `is_active` = 1';
        }
        $sql .= ' ORDER BY FIELD(`department`, \'Management\', \'Civil Engineering\', \'Electrical Engineering\', \'IT & Accounts\', \'Site Supervision\'), `department` ASC';
        $rows = Database::fetchAll($sql);
        return array_column($rows, 'department');
    }
}
