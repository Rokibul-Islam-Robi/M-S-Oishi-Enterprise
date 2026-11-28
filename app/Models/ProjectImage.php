<?php
declare(strict_types=1);

class ProjectImage extends BaseModel
{
    protected static string $table = 'project_images';
    protected static string $orderBy = 'sort_order ASC, id ASC';

    public static function byProject(int $projectId): array
    {
        return Database::fetchAll(
            'SELECT * FROM `project_images` WHERE `project_id` = ? ORDER BY sort_order ASC, id ASC',
            [$projectId]
        );
    }
}
