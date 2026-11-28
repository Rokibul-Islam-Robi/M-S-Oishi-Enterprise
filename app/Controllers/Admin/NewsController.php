<?php
declare(strict_types=1);

class NewsController
{
    public function index(): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            $action = $_POST['action'] ?? '';
            try {
                if (($_POST['section'] ?? '') === 'section_seo') {
                    CorePageSeo::saveSectionSeo('news');
                    Helper::flash('success', 'News page SEO updated.');
                } elseif ($action === 'add') {
                    $title = trim((string) ($_POST['title'] ?? ''));
                    if ($title === '') {
                        throw new RuntimeException('News title is required.');
                    }
                    $img = null;
                    if (!empty($_FILES['image']['name'])) {
                        $img = Upload::image($_FILES['image'], 'news');
                    } elseif (trim((string) ($_POST['image_path'] ?? '')) !== '') {
                        $img = trim((string) $_POST['image_path']);
                    }
                    NewsPost::create([
                        'title' => $title,
                        'slug' => Helper::slugify($title) . '-' . time(),
                        'category' => trim((string) ($_POST['category'] ?? 'Company Update')),
                        'published_date' => trim((string) ($_POST['published_date'] ?? date('Y-m-d'))),
                        'summary' => trim((string) ($_POST['summary'] ?? '')),
                        'content' => trim((string) ($_POST['content'] ?? '')),
                        'image_path' => $img,
                        'related_project_slug' => trim((string) ($_POST['related_project_slug'] ?? '')) ?: null,
                        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                        'is_active' => 1,
                    ]);
                    Helper::flash('success', 'News update published.');
                } elseif ($action === 'delete') {
                    NewsPost::deleteById((int) ($_POST['id'] ?? 0));
                    Helper::flash('success', 'News update deleted.');
                }
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
            Helper::redirect('/admin/news');
        }

        Helper::render('admin/news/index', [
            'pageTitle' => 'News & Updates',
            'posts' => NewsPost::all(false),
        ], 'layouts/admin');
    }
}
