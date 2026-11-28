<?php
declare(strict_types=1);

class PageManagerController
{
    public function index(): void
    {
        Auth::requireAdmin();
        Helper::render('admin/pages/index', [
            'pageTitle' => 'Pages Content Manager',
            'corePages' => CorePageSeo::all(),
            'pages' => Page::all(false),
        ], 'layouts/admin');
    }

    public function editCore(string $key): void
    {
        Auth::requireAdmin();
        $item = CorePageSeo::findByKey($key);
        if (!$item) {
            Helper::flash('error', 'Core page not found.');
            Helper::redirect('/admin/pages');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            try {
                $bannerImage = Upload::image($_FILES['banner_image'] ?? [], 'banners', $item['banner_image']);
                $seoData = CorePageSeo::extractSeoFields($item['og_image'] ?? null);

                CorePageSeo::updateByKey($key, array_merge([
                    'banner_image' => $bannerImage,
                    'banner_title' => trim((string) ($_POST['banner_title'] ?? '')),
                    'banner_subtitle' => trim((string) ($_POST['banner_subtitle'] ?? '')),
                ], $seoData));
                Helper::flash('success', $item['page_label'] . ' banner and SEO settings updated.');
                Helper::redirect('/admin/pages/core/' . $key);
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
        }

        Helper::render('admin/pages/core_form', [
            'pageTitle' => 'Edit ' . $item['page_label'],
            'item' => $item,
        ], 'layouts/admin');
    }

    public function create(): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            $title = trim((string) ($_POST['title'] ?? ''));
            $slug = Helper::slugify(trim((string) ($_POST['slug'] ?? '')) ?: $title);
            $seoData = CorePageSeo::extractSeoFields();
            Page::create(array_merge([
                'title' => $title,
                'slug' => $slug,
                'hero_subtitle' => trim((string) ($_POST['hero_subtitle'] ?? '')),
                'content' => (string) ($_POST['content'] ?? ''),
                'no_index' => isset($_POST['no_index']) ? 1 : 0,
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
            ], $seoData));
            Helper::flash('success', 'Custom page created.');
            Helper::redirect('/admin/pages');
        }
        Helper::render('admin/pages/form', ['pageTitle' => 'Add Custom Page', 'item' => null], 'layouts/admin');
    }

    public function edit(string $id): void
    {
        Auth::requireAdmin();
        $item = Page::find((int) $id);
        if (!$item) {
            Helper::redirect('/admin/pages');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            $title = trim((string) ($_POST['title'] ?? ''));
            $slug = Helper::slugify(trim((string) ($_POST['slug'] ?? '')) ?: $title);
            $seoData = CorePageSeo::extractSeoFields($item['og_image'] ?? null);
            Page::updateById((int) $id, array_merge([
                'title' => $title,
                'slug' => $slug,
                'hero_subtitle' => trim((string) ($_POST['hero_subtitle'] ?? '')),
                'content' => (string) ($_POST['content'] ?? ''),
                'no_index' => isset($_POST['no_index']) ? 1 : 0,
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
            ], $seoData));
            Helper::flash('success', 'Page updated.');
            Helper::redirect('/admin/pages');
        }
        Helper::render('admin/pages/form', ['pageTitle' => 'Edit Custom Page', 'item' => $item], 'layouts/admin');
    }

    public function delete(string $id): void
    {
        Auth::requireAdmin();
        Csrf::verify();
        Page::deleteById((int) $id);
        Helper::flash('success', 'Page deleted.');
        Helper::redirect('/admin/pages');
    }
}
