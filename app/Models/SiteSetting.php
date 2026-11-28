<?php
declare(strict_types=1);

class SiteSetting
{
    private static ?array $cache = null;

    public static function allMap(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }
        $rows = Database::fetchAll('SELECT setting_key, setting_value FROM site_settings');
        $map = [];
        foreach ($rows as $row) {
            $map[$row['setting_key']] = $row['setting_value'];
        }
        self::$cache = $map;
        return $map;
    }

    public static function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            Database::query(
                'INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)',
                [$key, $value]
            );
        }
        self::$cache = null;
    }
}
