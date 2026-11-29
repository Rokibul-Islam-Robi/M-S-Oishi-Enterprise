<?php
declare(strict_types=1);

class CorePageSeo
{
    public static function all(): array
    {
        return Database::fetchAll('SELECT * FROM core_pages_seo ORDER BY id ASC');
    }

    public static function findByKey(string $key): ?array
    {
        return Cache::remember('core_page_seo_' . $key, 600, function () use ($key) {
            return Database::fetchOne('SELECT * FROM core_pages_seo WHERE page_key = ? LIMIT 1', [$key]);
        });
    }

    public static function updateByKey(string $key, array $data): bool
    {
        Cache::forget('core_page_seo_' . $key);
        $sets = [];
        foreach (array_keys($data) as $col) {
            $sets[] = "`{$col}` = ?";
        }
        $sql = 'UPDATE `core_pages_seo` SET ' . implode(', ', $sets) . ' WHERE `page_key` = ?';
        $vals = array_values($data);
        $vals[] = $key;
        return Database::query($sql, $vals)->rowCount() >= 0;
    }

    public static function extractSeoFields(?string $existingOgImage = null): array
    {
        $ogImage = Upload::image($_FILES['og_image'] ?? [], 'seo', $existingOgImage);
        $manualOgPath = trim((string) ($_POST['og_image_path'] ?? ''));
        if (($_FILES['og_image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE && $manualOgPath !== '') {
            $ogImage = $manualOgPath;
        }
        $robots = trim((string) ($_POST['robots_directive'] ?? 'index, follow'));
        if (!in_array($robots, ['index, follow', 'noindex, follow', 'noindex, nofollow'], true)) {
            $robots = 'index, follow';
        }

        return [
            'meta_title' => trim((string) ($_POST['meta_title'] ?? '')),
            'meta_description' => trim((string) ($_POST['meta_description'] ?? '')),
            'meta_keywords' => trim((string) ($_POST['meta_keywords'] ?? '')),
            'og_title' => trim((string) ($_POST['og_title'] ?? '')),
            'og_description' => trim((string) ($_POST['og_description'] ?? '')),
            'og_image' => $ogImage ?: null,
            'robots_directive' => $robots,
        ];
    }

    public static function saveSectionSeo(string $key): void
    {
        $item = self::findByKey($key);
        if (!$item) {
            return;
        }
        self::updateByKey($key, self::extractSeoFields($item['og_image'] ?? null));
    }
}
