<?php
declare(strict_types=1);

class SeoSetting
{
    public static function current(): array
    {
        return Cache::remember('seo_settings_current', 600, function () {
            return Database::fetchOne('SELECT * FROM seo_settings WHERE id = 1 LIMIT 1') ?: [];
        });
    }

    public static function save(array $data): void
    {
        Cache::forget('seo_settings_current');
        Database::update('seo_settings', 1, $data);
    }
}
