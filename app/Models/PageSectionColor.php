<?php
declare(strict_types=1);

class PageSectionColor
{
    private static ?array $cache = null;
    private static bool $tableChecked = false;

    public static function catalog(): array
    {
        return [
            'home' => [
                'label' => 'Home Page (/)',
                'sections' => [
                    'hero' => ['label' => 'Hero Banner & Slider', 'default' => '#122027'],
                    'stats' => ['label' => 'Key Metrics Bar', 'default' => '#18272e'],
                    'clients' => ['label' => "Organizations We've Worked With", 'default' => '#f6f5f2'],
                    'ceo' => ['label' => 'Founder & CEO Message', 'default' => '#ffffff'],
                    'capabilities' => ['label' => 'Our Capabilities', 'default' => '#f6f5f2'],
                    'objectives' => ['label' => 'Our Objectives', 'default' => '#ffffff'],
                    'scope' => ['label' => 'Scope of Works', 'default' => '#f5f7fa'],
                    'projects' => ['label' => 'Featured Projects', 'default' => '#ffffff'],
                ],
            ],
            'about' => [
                'label' => 'About Us (/about)',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'default' => '#122027'],
                    'ceo' => ['label' => 'Founder & CEO Message', 'default' => '#ffffff'],
                    'stats' => ['label' => 'Key Metrics Bar', 'default' => '#18272e'],
                    'overview' => ['label' => 'Company Overview', 'default' => '#ffffff'],
                    'history' => ['label' => 'Company History & Milestones', 'default' => '#f6f5f2'],
                    'vision_mission' => ['label' => 'Vision & Mission', 'default' => '#ffffff'],
                    'core_values' => ['label' => 'Core Values', 'default' => '#f6f5f2'],
                    'why_choose_us' => ['label' => 'Why Choose Us', 'default' => '#ffffff'],
                    'team' => ['label' => 'Leadership & Engineering Team', 'default' => '#f6f5f2'],
                ],
            ],
            'services' => [
                'label' => 'Services (/services)',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'default' => '#122027'],
                    'intro_grid' => ['label' => 'Core Service Divisions', 'default' => '#ffffff'],
                    'methodology' => ['label' => 'Execution Methodology', 'default' => '#f6f5f2'],
                    'equipment' => ['label' => 'Technical Fleet & Support', 'default' => '#ffffff'],
                ],
            ],
            'service_detail' => [
                'label' => 'Service Detail (/services/{slug})',
                'sections' => [
                    'banner' => ['label' => 'Service Banner', 'default' => '#122027'],
                    'overview' => ['label' => 'Service Details & Scope', 'default' => '#ffffff'],
                    'related_projects' => ['label' => 'Related Projects', 'default' => '#f6f5f2'],
                    'other_services' => ['label' => 'Other Services', 'default' => '#ffffff'],
                ],
            ],
            'projects' => [
                'label' => 'Projects (/projects)',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'default' => '#122027'],
                    'spotlight' => ['label' => 'Featured / Spotlight Project', 'default' => '#ffffff'],
                    'portfolio_grid' => ['label' => 'Project Portfolio Grid', 'default' => '#f6f5f2'],
                ],
            ],
            'project_detail' => [
                'label' => 'Project Detail (/projects/{slug})',
                'sections' => [
                    'banner' => ['label' => 'Project Banner', 'default' => '#122027'],
                    'overview' => ['label' => 'Project Overview & Specs', 'default' => '#ffffff'],
                    'gallery' => ['label' => 'Project Gallery', 'default' => '#f6f5f2'],
                    'related' => ['label' => 'Related Projects', 'default' => '#ffffff'],
                ],
            ],
            'gallery' => [
                'label' => 'Gallery (/gallery)',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'default' => '#122027'],
                    'grid' => ['label' => 'Photo Gallery Grid', 'default' => '#ffffff'],
                ],
            ],
            'news' => [
                'label' => 'News & Updates (/news)',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'default' => '#122027'],
                    'feed' => ['label' => 'News & Updates Feed', 'default' => '#ffffff'],
                ],
            ],
            'clients' => [
                'label' => 'Clients (/clients)',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'default' => '#122027'],
                    'grid' => ['label' => 'Client Organizations Grid', 'default' => '#ffffff'],
                ],
            ],
            'faq' => [
                'label' => 'FAQ (/faq)',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'default' => '#122027'],
                    'accordion' => ['label' => 'FAQ Accordion', 'default' => '#ffffff'],
                ],
            ],
            'contact' => [
                'label' => 'Contact (/contact)',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'default' => '#122027'],
                    'cards' => ['label' => 'Contact Info Cards', 'default' => '#ffffff'],
                    'form_map' => ['label' => 'Inquiry Form & Office Map', 'default' => '#ffffff'],
                    'hours_cta' => ['label' => 'Business Hours & Support', 'default' => '#f6f5f2'],
                ],
            ],
            'custom_page' => [
                'label' => 'Custom & Policy Pages (/{slug})',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'default' => '#122027'],
                    'content' => ['label' => 'Main Page Content', 'default' => '#ffffff'],
                ],
            ],
        ];
    }

    public static function ensureTable(): void
    {
        if (self::$tableChecked) {
            return;
        }
        self::$tableChecked = true;
        Database::query(
            "CREATE TABLE IF NOT EXISTS page_section_colors (
                id INT AUTO_INCREMENT PRIMARY KEY,
                page_key VARCHAR(64) NOT NULL,
                section_key VARCHAR(64) NOT NULL,
                bg_color VARCHAR(7) DEFAULT NULL,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                UNIQUE KEY uniq_page_section (page_key, section_key)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
    }

    public static function allMap(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }
        self::ensureTable();
        $rows = Database::fetchAll('SELECT page_key, section_key, bg_color FROM page_section_colors');
        $map = [];
        foreach ($rows as $row) {
            $p = (string) $row['page_key'];
            $s = (string) $row['section_key'];
            $bg = trim((string) ($row['bg_color'] ?? ''));
            if ($bg !== '' && preg_match('/^#[0-9a-fA-F]{6}$/', $bg)) {
                $map[$p][$s] = strtolower($bg);
            }
        }
        self::$cache = $map;
        return self::$cache;
    }

    public static function get(string $pageKey, string $sectionKey): ?string
    {
        $map = self::allMap();
        return $map[$pageKey][$sectionKey] ?? null;
    }

    public static function attr(string $pageKey, string $sectionKey): string
    {
        $bg = self::get($pageKey, $sectionKey);
        if ($bg === null) {
            return ' data-page-section="' . Helper::e($pageKey . '.' . $sectionKey) . '"';
        }
        $tone = self::isDark($bg) ? 'dark' : 'light';
        $safeBg = Helper::e($bg);
        return sprintf(
            ' data-page-section="%s" data-custom-bg="1" data-section-tone="%s" style="background-color:%s;--section-bg:%s;"',
            Helper::e($pageKey . '.' . $sectionKey),
            $tone,
            $safeBg,
            $safeBg
        );
    }

    public static function bannerAttr(string $pageKey, string $sectionKey = 'banner', string $bannerBg = ''): string
    {
        $bg = self::get($pageKey, $sectionKey);
        $styles = [];
        $extra = ' data-page-section="' . Helper::e($pageKey . '.' . $sectionKey) . '"';
        if ($bannerBg !== '') {
            $styles[] = "background-image:url('" . Helper::e($bannerBg) . "')";
        }
        if ($bg !== null) {
            $safeBg = Helper::e($bg);
            $tone = self::isDark($bg) ? 'dark' : 'light';
            $extra .= ' data-custom-bg="1" data-section-tone="' . $tone . '"';
            $styles[] = 'background-color:' . $safeBg;
            $styles[] = '--section-bg:' . $safeBg;
        }
        if ($styles) {
            $extra .= ' style="' . implode(';', $styles) . ';"';
        }
        return $extra;
    }

    public static function saveFromPost(array $post): void
    {
        self::ensureTable();
        $catalog = self::catalog();
        $postedColors = $post['section_bg'] ?? [];
        $postedEnabled = $post['section_enabled'] ?? [];
        if (!is_array($postedColors)) {
            $postedColors = [];
        }
        if (!is_array($postedEnabled)) {
            $postedEnabled = [];
        }

        $pdo = Database::connection();
        $upsert = $pdo->prepare(
            'INSERT INTO page_section_colors (page_key, section_key, bg_color)
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE bg_color = VALUES(bg_color)'
        );
        $delete = $pdo->prepare('DELETE FROM page_section_colors WHERE page_key = ? AND section_key = ?');

        foreach ($catalog as $pageKey => $pageData) {
            foreach ($pageData['sections'] as $sectionKey => $meta) {
                $enabled = !empty($postedEnabled[$pageKey][$sectionKey]);
                $rawColor = trim((string) ($postedColors[$pageKey][$sectionKey] ?? ''));
                if ($enabled && preg_match('/^#[0-9a-fA-F]{6}$/', $rawColor)) {
                    $upsert->execute([$pageKey, $sectionKey, strtolower($rawColor)]);
                } else {
                    $delete->execute([$pageKey, $sectionKey]);
                }
            }
        }
        self::$cache = null;
    }

    public static function resetPage(string $pageKey): void
    {
        self::ensureTable();
        Database::query('DELETE FROM page_section_colors WHERE page_key = ?', [$pageKey]);
        self::$cache = null;
    }

    public static function resetAll(): void
    {
        self::ensureTable();
        Database::query('DELETE FROM page_section_colors');
        self::$cache = null;
    }

    public static function isDark(string $hex): bool
    {
        $r = hexdec(substr($hex, 1, 2));
        $g = hexdec(substr($hex, 3, 2));
        $b = hexdec(substr($hex, 5, 2));
        $luminance = (0.299 * $r + 0.587 * $g + 0.114 * $b) / 255;
        return $luminance < 0.54;
    }
}
