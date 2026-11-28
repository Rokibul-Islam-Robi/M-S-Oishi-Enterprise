<?php
declare(strict_types=1);

class ThemeController
{
    public function index(): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            $action = $_POST['action'] ?? '';
            if ($action === 'palette_add') {
                $name = trim((string) ($_POST['palette_name'] ?? ''));
                $primary = trim((string) ($_POST['palette_primary'] ?? '#82132d'));
                $accent = trim((string) ($_POST['palette_accent'] ?? '#db912d'));
                if ($name !== '' && preg_match('/^#[0-9a-fA-F]{6}$/', $primary)) {
                    ThemePalette::create([
                        'name' => $name,
                        'primary_color' => strtolower($primary),
                        'accent_color' => preg_match('/^#[0-9a-fA-F]{6}$/', $accent) ? strtolower($accent) : '#db912d',
                        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                        'is_active' => 1,
                    ]);
                    Helper::flash('success', "Color swatch \"{$name}\" added to the live palette.");
                } else {
                    Helper::flash('error', 'Please enter a valid swatch name and hex color.');
                }
            } elseif ($action === 'palette_delete') {
                ThemePalette::deleteById((int) ($_POST['palette_id'] ?? 0));
                Helper::flash('success', 'Color swatch removed.');
            } elseif ($action === 'palette_apply') {
                $pal = ThemePalette::find((int) ($_POST['palette_id'] ?? 0));
                if ($pal) {
                    ThemeSetting::applyHex($pal['primary_color'], $pal['accent_color'] ?? '#db912d');
                    Helper::flash('success', "Applied \"{$pal['name']}\" as the site-wide default theme.");
                }
            } elseif ($action === 'toggle_widget') {
                $site = SiteSetting::allMap();
                $next = ($site['show_palette_widget'] ?? '1') === '1' ? '0' : '1';
                SiteSetting::setMany(['show_palette_widget' => $next]);
                Helper::flash('success', $next === '1' ? 'Frontend floating color palette enabled.' : 'Frontend floating color palette hidden.');
            } elseif ($action === 'save_section_colors') {
                PageSectionColor::saveFromPost($_POST);
                Helper::flash('success', 'Per-page & per-section background colors saved and applied live.');
            } elseif ($action === 'reset_page_section_colors') {
                $pageKey = preg_replace('/[^a-z0-9_]/i', '', (string) ($_POST['page_key'] ?? ''));
                if ($pageKey !== '') {
                    PageSectionColor::resetPage($pageKey);
                    Helper::flash('success', 'Section colors for the selected page reset to theme defaults.');
                }
            } elseif ($action === 'reset_all_section_colors') {
                PageSectionColor::resetAll();
                Helper::flash('success', 'All per-page section background overrides cleared.');
            } elseif (isset($_POST['reset_defaults'])) {
                ThemeSetting::reset();
                Helper::flash('success', 'Theme colors reset to Oishi Classic Wine palette.');
            } elseif (!empty($_POST['apply_preset'])) {
                $preset = (string) $_POST['apply_preset'];
                if (ThemeSetting::applyPreset($preset)) {
                    Helper::flash('success', 'Preset color palette applied across the entire website.');
                }
            } else {
                ThemeSetting::save($_POST);
                Helper::flash('success', 'Custom component colors saved and applied live.');
            }
            Helper::redirect('/admin/theme');
        }

        $site = SiteSetting::allMap();
        Helper::render('admin/theme/index', [
            'pageTitle' => 'Theme & Color Palette',
            'theme' => ThemeSetting::current(),
            'defaults' => ThemeSetting::defaults(),
            'presets' => ThemeSetting::presets(),
            'palettes' => ThemePalette::all(false),
            'showWidget' => ($site['show_palette_widget'] ?? '1') === '1',
            'sectionCatalog' => PageSectionColor::catalog(),
            'sectionColors' => PageSectionColor::allMap(),
        ], 'layouts/admin');
    }
}
