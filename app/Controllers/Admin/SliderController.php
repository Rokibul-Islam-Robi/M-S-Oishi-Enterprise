<?php
declare(strict_types=1);

class SliderController
{
    public function index(): void
    {
        Auth::requireAdmin();
        $sliders = Slider::all(false);
        $site = SiteSetting::allMap();
        Helper::render('admin/sliders/index', [
            'pageTitle' => 'Hero Sliders',
            'sliders' => $sliders,
            'interval' => $site['slider_interval_ms'] ?? '6500',
        ], 'layouts/admin');
    }

    public function create(): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            try {
                $imagePath = Upload::image($_FILES['image'] ?? [], 'sliders');
                if (!$imagePath) {
                    throw new RuntimeException('Please select a slider image.');
                }
                Slider::create([
                    'title' => trim((string) ($_POST['title'] ?? '')),
                    'subtitle' => trim((string) ($_POST['subtitle'] ?? '')),
                    'hero_kicker' => trim((string) ($_POST['hero_kicker'] ?? '')),
                    'hero_headline' => trim((string) ($_POST['hero_headline'] ?? '')),
                    'hero_accent' => trim((string) ($_POST['hero_accent'] ?? '')),
                    'hero_intro' => trim((string) ($_POST['hero_intro'] ?? '')),
                    'image_path' => $imagePath,
                    'link_url' => trim((string) ($_POST['link_url'] ?? '/services')),
                    'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                    'is_active' => isset($_POST['is_active']) ? 1 : 0,
                ]);
                Helper::flash('success', 'Slider item added.');
                Helper::redirect('/admin/sliders');
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
        }
        Helper::render('admin/sliders/form', ['pageTitle' => 'Add Slider', 'item' => null], 'layouts/admin');
    }

    public function edit(string $id): void
    {
        Auth::requireAdmin();
        $item = Slider::find((int) $id);
        if (!$item) {
            Helper::flash('error', 'Slider not found.');
            Helper::redirect('/admin/sliders');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            try {
                $imagePath = Upload::image($_FILES['image'] ?? [], 'sliders', $item['image_path']);
                Slider::updateById((int) $id, [
                    'title' => trim((string) ($_POST['title'] ?? '')),
                    'subtitle' => trim((string) ($_POST['subtitle'] ?? '')),
                    'hero_kicker' => trim((string) ($_POST['hero_kicker'] ?? '')),
                    'hero_headline' => trim((string) ($_POST['hero_headline'] ?? '')),
                    'hero_accent' => trim((string) ($_POST['hero_accent'] ?? '')),
                    'hero_intro' => trim((string) ($_POST['hero_intro'] ?? '')),
                    'image_path' => $imagePath,
                    'link_url' => trim((string) ($_POST['link_url'] ?? '/services')),
                    'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                    'is_active' => isset($_POST['is_active']) ? 1 : 0,
                ]);
                Helper::flash('success', 'Slider updated.');
                Helper::redirect('/admin/sliders');
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
        }
        Helper::render('admin/sliders/form', ['pageTitle' => 'Edit Slider', 'item' => $item], 'layouts/admin');
    }

    public function delete(string $id): void
    {
        Auth::requireAdmin();
        Csrf::verify();
        Slider::deleteById((int) $id);
        Helper::flash('success', 'Slider deleted.');
        Helper::redirect('/admin/sliders');
    }
}
