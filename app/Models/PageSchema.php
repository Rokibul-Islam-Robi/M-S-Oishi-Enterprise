<?php
declare(strict_types=1);

class PageSchema
{
    public static function ensureTable(): void
    {
        static $ensured = false;
        if ($ensured) {
            return;
        }
        $ensured = true;
        try {
            Database::query('
                CREATE TABLE IF NOT EXISTS `page_schemas` (
                  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                  `page_key` VARCHAR(80) NOT NULL DEFAULT "all",
                  `page_label` VARCHAR(150) NOT NULL,
                  `name` VARCHAR(150) NOT NULL,
                  `schema_type` VARCHAR(80) NOT NULL,
                  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                  `sort_order` INT NOT NULL DEFAULT 0,
                  `structured_data` LONGTEXT NOT NULL,
                  `meta_properties` LONGTEXT DEFAULT NULL,
                  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                  PRIMARY KEY (`id`),
                  KEY `idx_page_key` (`page_key`),
                  KEY `idx_is_active` (`is_active`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ');
        } catch (\Throwable $e) {
            // Silently continue if table exists or permission issues
        }
    }

    public static function activeForPage(string $pageKey): array
    {
        self::ensureTable();
        $cacheKey = 'page_schemas_active_' . preg_replace('/[^a-zA-Z0-9_\-:]/', '_', $pageKey);
        return Cache::remember($cacheKey, 600, static function () use ($pageKey): array {
            try {
                self::ensureTable();
                self::seedDefaults();
                $sql = 'SELECT * FROM `page_schemas` WHERE (`page_key` = ? OR `page_key` = "all") AND `is_active` = 1 ORDER BY `sort_order` ASC, `id` ASC';
                return Database::fetchAll($sql, [$pageKey]);
            } catch (\Throwable $e) {
                return [];
            }
        });
    }

    public static function allByPage(string $pageKey, bool $activeOnly = false): array
    {
        self::ensureTable();
        try {
            $sql = 'SELECT * FROM `page_schemas` WHERE `page_key` = ?';
            if ($activeOnly) {
                $sql .= ' AND `is_active` = 1';
            }
            $sql .= ' ORDER BY `sort_order` ASC, `id` ASC';
            return Database::fetchAll($sql, [$pageKey]);
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function all(): array
    {
        self::ensureTable();
        try {
            return Database::fetchAll('SELECT * FROM `page_schemas` ORDER BY `page_key` ASC, `sort_order` ASC, `id` ASC');
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function find(int $id): ?array
    {
        self::ensureTable();
        try {
            return Database::fetchOne('SELECT * FROM `page_schemas` WHERE `id` = ? LIMIT 1', [$id]);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function create(array $data): int
    {
        self::ensureTable();
        Cache::flush();
        return Database::insert('page_schemas', $data);
    }

    public static function update(int $id, array $data): bool
    {
        self::ensureTable();
        Cache::flush();
        return Database::update('page_schemas', $id, $data);
    }

    public static function delete(int $id): bool
    {
        self::ensureTable();
        Cache::flush();
        return Database::delete('page_schemas', $id);
    }

    public static function toggle(int $id): bool
    {
        $item = self::find($id);
        if (!$item) {
            return false;
        }
        $newStatus = (int) ($item['is_active']) === 1 ? 0 : 1;
        return self::update($id, ['is_active' => $newStatus]);
    }

    /**
     * Build unified catalog of all pages across the website with Schema coverage status.
     */
    public static function catalogPages(): array
    {
        $schemas = self::all();
        $schemaStats = [];
        foreach ($schemas as $s) {
            $k = (string) $s['page_key'];
            if (!isset($schemaStats[$k])) {
                $schemaStats[$k] = [
                    'total' => 0,
                    'active' => 0,
                    'types' => [],
                ];
            }
            $schemaStats[$k]['total']++;
            if ((int) $s['is_active'] === 1) {
                $schemaStats[$k]['active']++;
                $schemaStats[$k]['types'][] = (string) $s['schema_type'];
            }
        }

        $catalog = [];

        // 1. Global (Site-wide)
        $catalog[] = self::formatCatalogItem(
            'all',
            'Global (All Pages / Sitewide)',
            '/*',
            'core',
            $schemaStats['all'] ?? null,
            true
        );

        // 2. Core Pages from core_pages_seo
        $corePages = CorePageSeo::all();
        foreach ($corePages as $cp) {
            $k = (string) $cp['page_key'];
            $metaConfigured = !empty($cp['meta_title']) || !empty($cp['meta_description']);
            $catalog[] = self::formatCatalogItem(
                $k,
                (string) ($cp['page_label'] ?? ucfirst($k)),
                (string) ($cp['route_path'] ?? '/' . $k),
                'core',
                $schemaStats[$k] ?? null,
                $metaConfigured
            );
        }

        // 3. Services from services table
        $services = Database::fetchAll('SELECT id, title, slug, is_active FROM services ORDER BY sort_order ASC, id ASC');
        foreach ($services as $svc) {
            $k = 'service:' . $svc['slug'];
            $catalog[] = self::formatCatalogItem(
                $k,
                'Service: ' . $svc['title'],
                '/services/' . $svc['slug'],
                'services',
                $schemaStats[$k] ?? null,
                true
            );
        }

        // 4. Projects from projects table
        $projects = Database::fetchAll('SELECT id, title, slug, is_active, status_type FROM projects ORDER BY sort_order ASC, id DESC LIMIT 40');
        foreach ($projects as $proj) {
            $k = 'project:' . $proj['slug'];
            $catalog[] = self::formatCatalogItem(
                $k,
                'Project: ' . $proj['title'],
                '/projects/' . $proj['slug'],
                'projects',
                $schemaStats[$k] ?? null,
                true
            );
        }

        // 5. Custom Pages from pages table
        $pages = Database::fetchAll('SELECT id, title, slug, is_active FROM pages ORDER BY id ASC');
        foreach ($pages as $p) {
            $k = 'page:' . $p['slug'];
            $catalog[] = self::formatCatalogItem(
                $k,
                'Page: ' . $p['title'],
                '/' . $p['slug'],
                'custom',
                $schemaStats[$k] ?? null,
                true
            );
        }

        return $catalog;
    }

    private static function formatCatalogItem(string $key, string $label, string $route, string $category, ?array $stats, bool $metaConfigured): array
    {
        $total = $stats['total'] ?? 0;
        $active = $stats['active'] ?? 0;
        $types = array_values(array_unique($stats['types'] ?? []));
        $typesStr = !empty($types) ? implode(', ', $types) : 'None';
        $status = $total > 0 ? 'CONFIGURED' : 'NOT CONFIGURED';

        return [
            'key' => $key,
            'label' => $label,
            'route' => $route,
            'category' => $category,
            'total_schemas' => $total,
            'active_schemas' => $active,
            'ratio_str' => "{$active} / {$total}",
            'types_str' => $typesStr,
            'status' => $status,
            'meta_configured' => $metaConfigured,
        ];
    }

    /**
     * Seeds essential schema objects for M/S Oishi Enterprise if table is currently empty.
     */
    public static function seedDefaults(): void
    {
        $count = (int) (Database::fetchOne('SELECT COUNT(*) AS total FROM page_schemas')['total'] ?? 0);
        if ($count > 0) {
            return;
        }

        $site = SiteSetting::allMap();
        $company = $site['company_name'] ?? 'M/S Oishi Enterprise';
        $phone = $site['phone'] ?? '+880 1712-942593';
        $email = $site['email'] ?? 'oishi.ent2014@gmail.com';
        $seo = SeoSetting::current();
        $baseUrl = !empty($seo['canonical_base_url']) ? rtrim($seo['canonical_base_url'], '/') : (Helper::baseUrl() ?: 'https://ms-oishi-enterprise.vercel.app');
        $logoUrl = $baseUrl . '/assets/images/logo-full.png';

        // 1. Homepage — Organization & General Contractor
        $orgJson = [
            '@context' => 'https://schema.org',
            '@type' => ['Organization', 'GeneralContractor'],
            'name' => $company,
            'alternateName' => 'Oishi Enterprise Bangladesh',
            'url' => $baseUrl,
            'logo' => $logoUrl,
            'description' => '1st Class Government contractor and supplier specializing in civil construction, electrical substations, solar power, and heavy equipment logistics in Bangladesh.',
            'foundingDate' => '2002',
            'telephone' => $phone,
            'email' => $email,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Wasi Tower, Flat 9-A, ECB Chattar, Dhaka Cantonment',
                'addressLocality' => 'Dhaka',
                'postalCode' => '1206',
                'addressCountry' => 'BD',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 23.82257,
                'longitude' => 90.39343,
            ],
            'sameAs' => [
                'https://www.facebook.com/oishienterprise',
                'https://www.linkedin.com/company/oishienterprise',
            ],
        ];

        self::create([
            'page_key' => 'home',
            'page_label' => 'Homepage (Index)',
            'name' => 'Homepage (Index) — Organization & Contractor',
            'schema_type' => 'GeneralContractor',
            'is_active' => 1,
            'sort_order' => 1,
            'structured_data' => json_encode($orgJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'meta_properties' => json_encode(['org_name' => $company, 'type' => 'GeneralContractor']),
        ]);

        // 2. Homepage — WebSite with SearchAction
        $websiteJson = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $company,
            'url' => $baseUrl . '/',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => $baseUrl . '/projects?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];

        self::create([
            'page_key' => 'home',
            'page_label' => 'Homepage (Index)',
            'name' => 'Homepage (Index) — WebSite Search',
            'schema_type' => 'WebSite',
            'is_active' => 1,
            'sort_order' => 2,
            'structured_data' => json_encode($websiteJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'meta_properties' => json_encode(['type' => 'WebSite']),
        ]);

        // 3. Contact Us — LocalBusiness & Head Office
        $contactJson = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => $company . ' — Corporate Head Office',
            'url' => $baseUrl . '/contact',
            'telephone' => $phone,
            'email' => $email,
            'image' => $baseUrl . '/assets/images/wasi-tower.jpg',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Wasi Tower, Flat 9-A, ECB Chattar, Dhaka Cantonment',
                'addressLocality' => 'Dhaka',
                'postalCode' => '1206',
                'addressCountry' => 'BD',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 23.82257,
                'longitude' => 90.39343,
            ],
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'],
                'opens' => '09:00',
                'closes' => '18:00',
            ],
        ];

        self::create([
            'page_key' => 'contact',
            'page_label' => 'Contact Us',
            'name' => 'Contact Us — LocalBusiness & Office',
            'schema_type' => 'LocalBusiness',
            'is_active' => 1,
            'sort_order' => 1,
            'structured_data' => json_encode($contactJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'meta_properties' => json_encode(['type' => 'LocalBusiness']),
        ]);
    }
}
