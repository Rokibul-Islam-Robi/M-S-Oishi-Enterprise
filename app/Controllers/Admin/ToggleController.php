<?php
declare(strict_types=1);

class ToggleController
{
    public function toggle(string $entity, string $id): void
    {
        Auth::requireAdmin();
        Csrf::verify();

        $allowed = [
            'projects' => 'projects',
            'services' => 'services',
            'clients' => 'clients',
            'menus' => 'menus',
            'sliders' => 'sliders',
            'pages' => 'pages',
            'capabilities' => 'capabilities',
            'objectives' => 'objectives',
            'metrics' => 'metrics',
            'about_items' => 'about_items',
            'team_members' => 'team_members',
            'resources' => 'resources',
            'equipment' => 'equipment',
            'news_posts' => 'news_posts',
            'faqs' => 'faqs',
            'theme_palettes' => 'theme_palettes',
        ];

        header('Content-Type: application/json; charset=utf-8');
        if (!isset($allowed[$entity])) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Invalid entity']);
            return;
        }

        $table = $allowed[$entity];
        $row = Database::fetchOne("SELECT id, is_active FROM `{$table}` WHERE id = ? LIMIT 1", [(int) $id]);
        if (!$row) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'error' => 'Not found']);
            return;
        }

        $newState = empty($row['is_active']) ? 1 : 0;
        Database::update($table, (int) $id, ['is_active' => $newState]);
        echo json_encode(['ok' => true, 'is_active' => $newState]);
    }
}
