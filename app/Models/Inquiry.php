<?php
declare(strict_types=1);

class Inquiry extends BaseModel
{
    protected static string $table = 'inquiries';
    protected static string $orderBy = 'id DESC';

    public static function unreadCount(): int
    {
        $row = Database::fetchOne('SELECT COUNT(*) AS total FROM inquiries WHERE is_read = 0');
        return (int) ($row['total'] ?? 0);
    }

    public static function recent(int $limit = 5): array
    {
        return Database::fetchAll('SELECT * FROM inquiries ORDER BY id DESC LIMIT ' . max(1, $limit));
    }
}
