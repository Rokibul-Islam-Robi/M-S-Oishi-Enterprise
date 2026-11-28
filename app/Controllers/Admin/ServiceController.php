<?php
declare(strict_types=1);

class ServiceController
{
    public function index(): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['section'] ?? '') === 'section_seo') {
            Csrf::verify();
            try {
                CorePageSeo::saveSectionSeo('services');
                Helper::flash('success', 'Services page SEO updated.');
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
            Helper::redirect('/admin/services');
        }
        Helper::render('admin/services/index', [
            'pageTitle' => 'Services (Scope of Works)',
            'services' => Service::all(false),
        ], 'layouts/admin');
    }

    public function create(): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            $title = trim((string) ($_POST['title'] ?? ''));
            $slug = trim((string) ($_POST['slug'] ?? '')) ?: Helper::slugify($title);
            $imagePath = null;
            if (!empty($_FILES['image']['name'])) {
                $imagePath = Upload::image($_FILES['image'], 'services');
            } elseif (trim((string) ($_POST['image_path'] ?? '')) !== '') {
                $imagePath = trim((string) $_POST['image_path']);
            }

            $seoData = CorePageSeo::extractSeoFields();
            Service::create(array_merge([
                'icon_key' => trim((string) ($_POST['icon_key'] ?? 'office')),
                'title' => $title,
                'slug' => Helper::slugify($slug),
                'category_group' => trim((string) ($_POST['category_group'] ?? 'Civil & Infrastructure')),
                'short_description' => trim((string) ($_POST['short_description'] ?? '')),
                'full_description' => trim((string) ($_POST['full_description'] ?? '')),
                'deliverables' => trim((string) ($_POST['deliverables'] ?? '')),
                'image_path' => $imagePath,
                'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
            ], $seoData));
            Helper::flash('success', 'Service added.');
            Helper::redirect('/admin/services');
        }
        Helper::render('admin/services/form', ['pageTitle' => 'Add Service', 'item' => null], 'layouts/admin');
    }

    public function edit(string $id): void
    {
        Auth::requireAdmin();
        $item = Service::find((int) $id);
        if (!$item) {
            Helper::redirect('/admin/services');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            $title = trim((string) ($_POST['title'] ?? ''));
            $slug = trim((string) ($_POST['slug'] ?? '')) ?: Helper::slugify($title);
            $imagePath = $item['image_path'] ?? null;
            if (!empty($_FILES['image']['name'])) {
                $imagePath = Upload::image($_FILES['image'], 'services', $imagePath);
            } elseif (trim((string) ($_POST['image_path'] ?? '')) !== '') {
                $imagePath = trim((string) $_POST['image_path']);
            }

            $seoData = CorePageSeo::extractSeoFields($item['og_image'] ?? null);
            Service::updateById((int) $id, array_merge([
                'icon_key' => trim((string) ($_POST['icon_key'] ?? 'office')),
                'title' => $title,
                'slug' => Helper::slugify($slug),
                'category_group' => trim((string) ($_POST['category_group'] ?? 'Civil & Infrastructure')),
                'short_description' => trim((string) ($_POST['short_description'] ?? '')),
                'full_description' => trim((string) ($_POST['full_description'] ?? '')),
                'deliverables' => trim((string) ($_POST['deliverables'] ?? '')),
                'image_path' => $imagePath,
                'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
            ], $seoData));
            Helper::flash('success', 'Service updated.');
            Helper::redirect('/admin/services');
        }
        Helper::render('admin/services/form', ['pageTitle' => 'Edit Service', 'item' => $item], 'layouts/admin');
    }

    public function delete(string $id): void
    {
        Auth::requireAdmin();
        Csrf::verify();
        Service::deleteById((int) $id);
        Helper::flash('success', 'Service deleted.');
        Helper::redirect('/admin/services');
    }
}
