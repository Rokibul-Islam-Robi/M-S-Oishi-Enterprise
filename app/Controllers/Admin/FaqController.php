<?php
declare(strict_types=1);

class FaqController
{
    public function index(): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            $action = $_POST['action'] ?? '';
            try {
                if (($_POST['section'] ?? '') === 'section_seo') {
                    CorePageSeo::saveSectionSeo('faq');
                    Helper::flash('success', 'FAQ page SEO updated.');
                } elseif ($action === 'add') {
                    $q = trim((string) ($_POST['question'] ?? ''));
                    $a = trim((string) ($_POST['answer'] ?? ''));
                    if ($q === '' || $a === '') {
                        throw new RuntimeException('Question and answer are required.');
                    }
                    Faq::create([
                        'category' => trim((string) ($_POST['category'] ?? 'General')),
                        'question' => $q,
                        'answer' => $a,
                        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                        'is_active' => 1,
                    ]);
                    Helper::flash('success', 'FAQ added.');
                } elseif ($action === 'delete') {
                    Faq::deleteById((int) ($_POST['id'] ?? 0));
                    Helper::flash('success', 'FAQ deleted.');
                }
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
            Helper::redirect('/admin/faqs');
        }

        Helper::render('admin/faqs/index', [
            'pageTitle' => 'FAQ Manager',
            'faqs' => Faq::all(false),
        ], 'layouts/admin');
    }
}
