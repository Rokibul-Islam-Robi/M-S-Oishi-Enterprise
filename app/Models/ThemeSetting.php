<?php
declare(strict_types=1);

class ThemeSetting
{
    public static function presets(): array
    {
        return [
            'oishi-classic' => [
                'label' => 'Oishi Classic Wine',
                'description' => 'Signature deep wine, charcoal slate & warm gold',
                'colors' => self::defaults(),
            ],
            'royal-navy' => [
                'label' => 'Royal Navy & Gold',
                'description' => 'Executive navy blue, crisp slate & amber gold',
                'colors' => [
                    'active_preset' => 'royal-navy',
                    'primary_color' => '#1e3a8a',
                    'primary_hover' => '#172554',
                    'primary_dark' => '#1e293b',
                    'accent_color' => '#d97706',
                    'theme_meta_color' => '#1e3a8a',
                    'header_bg_color' => '#ffffff',
                    'nav_text_color' => '#0f172a',
                    'nav_active_color' => '#1e3a8a',
                    'hero_bg_color' => '#0f172a',
                    'hero_text_color' => '#ffffff',
                    'stats_bg_color' => '#1e293b',
                    'body_bg_color' => '#ffffff',
                    'paper_bg_color' => '#f8fafc',
                    'card_bg_color' => '#ffffff',
                    'line_color' => '#e2e8f0',
                    'dark_color' => '#0f172a',
                    'muted_text_color' => '#475569',
                    'objectives_hover_start' => '#eff6ff',
                    'objectives_hover_end' => '#fef3c7',
                    'scope_hover_start' => '#1e3a8a',
                    'scope_hover_end' => '#0f172a',
                    'cta_gradient_start' => '#1e3a8a',
                    'cta_gradient_end' => '#172554',
                    'footer_bg_color' => '#0f172a',
                    'footer_text_color' => '#94a3b8',
                ],
            ],
            'emerald-infra' => [
                'label' => 'Emerald Infrastructure',
                'description' => 'Modern sustainable emerald, deep forest & gold',
                'colors' => [
                    'active_preset' => 'emerald-infra',
                    'primary_color' => '#065f46',
                    'primary_hover' => '#064e3b',
                    'primary_dark' => '#047857',
                    'accent_color' => '#f59e0b',
                    'theme_meta_color' => '#065f46',
                    'header_bg_color' => '#ffffff',
                    'nav_text_color' => '#111827',
                    'nav_active_color' => '#065f46',
                    'hero_bg_color' => '#0b1f1a',
                    'hero_text_color' => '#ffffff',
                    'stats_bg_color' => '#112a24',
                    'body_bg_color' => '#ffffff',
                    'paper_bg_color' => '#f4f7f5',
                    'card_bg_color' => '#ffffff',
                    'line_color' => '#d1dfd8',
                    'dark_color' => '#111827',
                    'muted_text_color' => '#4b5563',
                    'objectives_hover_start' => '#ecfdf5',
                    'objectives_hover_end' => '#fef3c7',
                    'scope_hover_start' => '#065f46',
                    'scope_hover_end' => '#022c22',
                    'cta_gradient_start' => '#065f46',
                    'cta_gradient_end' => '#022c22',
                    'footer_bg_color' => '#0d1917',
                    'footer_text_color' => '#9ca3af',
                ],
            ],
            'executive-crimson' => [
                'label' => 'Executive Crimson',
                'description' => 'Bold architectural crimson, jet charcoal & brass',
                'colors' => [
                    'active_preset' => 'executive-crimson',
                    'primary_color' => '#991b1b',
                    'primary_hover' => '#7f1d1d',
                    'primary_dark' => '#450a0a',
                    'accent_color' => '#ca8a04',
                    'theme_meta_color' => '#991b1b',
                    'header_bg_color' => '#ffffff',
                    'nav_text_color' => '#18181b',
                    'nav_active_color' => '#991b1b',
                    'hero_bg_color' => '#18181b',
                    'hero_text_color' => '#ffffff',
                    'stats_bg_color' => '#27272a',
                    'body_bg_color' => '#ffffff',
                    'paper_bg_color' => '#f4f4f5',
                    'card_bg_color' => '#ffffff',
                    'line_color' => '#e4e4e7',
                    'dark_color' => '#18181b',
                    'muted_text_color' => '#52525b',
                    'objectives_hover_start' => '#fef2f2',
                    'objectives_hover_end' => '#fefce8',
                    'scope_hover_start' => '#991b1b',
                    'scope_hover_end' => '#450a0a',
                    'cta_gradient_start' => '#991b1b',
                    'cta_gradient_end' => '#450a0a',
                    'footer_bg_color' => '#18181b',
                    'footer_text_color' => '#a1a1aa',
                ],
            ],
        ];
    }

    public static function defaults(): array
    {
        return [
            'active_preset' => 'oishi-classic',
            'primary_color' => '#82132d',
            'primary_hover' => '#680e24',
            'primary_dark' => '#690f23',
            'accent_color' => '#db912d',
            'theme_meta_color' => '#770f29',
            'header_bg_color' => '#ffffff',
            'nav_text_color' => '#181f24',
            'nav_active_color' => '#82132d',
            'hero_bg_color' => '#122027',
            'hero_text_color' => '#ffffff',
            'stats_bg_color' => '#18272e',
            'body_bg_color' => '#ffffff',
            'paper_bg_color' => '#f6f5f2',
            'card_bg_color' => '#ffffff',
            'line_color' => '#dcdcd8',
            'dark_color' => '#181f24',
            'muted_text_color' => '#556067',
            'objectives_hover_start' => '#fff3f5',
            'objectives_hover_end' => '#fef5e7',
            'scope_hover_start' => '#82132d',
            'scope_hover_end' => '#3d0614',
            'cta_gradient_start' => '#82132d',
            'cta_gradient_end' => '#590e21',
            'footer_bg_color' => '#131d24',
            'footer_text_color' => '#9fb0bc',
        ];
    }

    public static function current(): array
    {
        return Cache::remember('theme_settings_current', 600, function () {
            $row = Database::fetchOne('SELECT * FROM theme_settings WHERE id = 1 LIMIT 1');
            return array_merge(self::defaults(), $row ?: []);
        });
    }

    public static function save(array $data): void
    {
        Cache::forget('theme_settings_current');
        $defaults = self::defaults();
        $clean = [];
        foreach ($defaults as $key => $defaultVal) {
            if ($key === 'active_preset') {
                $clean[$key] = preg_replace('/[^a-z0-9_-]/i', '', (string) ($data[$key] ?? 'custom')) ?: 'custom';
                continue;
            }
            $val = trim((string) ($data[$key] ?? ''));
            if (preg_match('/^#[0-9a-fA-F]{6}$/', $val)) {
                $clean[$key] = strtolower($val);
            }
        }
        if (!empty($clean)) {
            Database::update('theme_settings', 1, $clean);
        }
    }

    public static function applyPreset(string $presetKey): bool
    {
        Cache::forget('theme_settings_current');
        $presets = self::presets();
        if (!isset($presets[$presetKey])) {
            return false;
        }
        Database::update('theme_settings', 1, $presets[$presetKey]['colors']);
        return true;
    }

    public static function reset(): void
    {
        Cache::forget('theme_settings_current');
        Database::update('theme_settings', 1, self::defaults());
    }

    public static function applyHex(string $primaryHex, string $accentHex = '#db912d'): void
    {
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $primaryHex)) {
            return;
        }
        $accent = preg_match('/^#[0-9a-fA-F]{6}$/', $accentHex) ? strtolower($accentHex) : '#db912d';
        $p = strtolower($primaryHex);
        $dark1 = self::shadeHex($p, -0.20);
        $dark2 = self::shadeHex($p, -0.34);
        $deep = self::shadeHex($p, -0.58);
        $tint1 = self::tintHex($p, 0.92);
        $tint2 = self::tintHex($accent, 0.88);

        self::save([
            'active_preset' => 'palette-swatch',
            'primary_color' => $p,
            'primary_hover' => $dark1,
            'primary_dark' => $dark2,
            'accent_color' => $accent,
            'theme_meta_color' => $p,
            'nav_active_color' => $p,
            'hero_bg_color' => $deep,
            'stats_bg_color' => self::shadeHex($p, -0.50),
            'objectives_hover_start' => $tint1,
            'objectives_hover_end' => $tint2,
            'scope_hover_start' => $p,
            'scope_hover_end' => $dark2,
            'cta_gradient_start' => $p,
            'cta_gradient_end' => $dark2,
            'footer_bg_color' => $deep,
        ]);
    }

    private static function shadeHex(string $hex, float $factor): string
    {
        $r = hexdec(substr($hex, 1, 2));
        $g = hexdec(substr($hex, 3, 2));
        $b = hexdec(substr($hex, 5, 2));
        $mult = max(0.0, 1.0 + $factor);
        return sprintf('#%02x%02x%02x', (int) round($r * $mult), (int) round($g * $mult), (int) round($b * $mult));
    }

    private static function tintHex(string $hex, float $amount): string
    {
        $r = hexdec(substr($hex, 1, 2));
        $g = hexdec(substr($hex, 3, 2));
        $b = hexdec(substr($hex, 5, 2));
        return sprintf(
            '#%02x%02x%02x',
            (int) round($r + (255 - $r) * $amount),
            (int) round($g + (255 - $g) * $amount),
            (int) round($b + (255 - $b) * $amount)
        );
    }
}
