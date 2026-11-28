<?php
declare(strict_types=1);

class InquiryController
{
    public function index(): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['section'] ?? '') === 'section_seo') {
            Csrf::verify();
            try {
                CorePageSeo::saveSectionSeo('contact');
                Helper::flash('success', 'Contact page SEO updated.');
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
            Helper::redirect('/admin/inquiries');
        }
        Helper::render('admin/inquiries/index', [
            'pageTitle' => 'Contact Inquiries',
            'inquiries' => Inquiry::all(false),
        ], 'layouts/admin');
    }

    public function show(string $id): void
    {
        Auth::requireAdmin();
        $item = Inquiry::find((int) $id);
        if (!$item) {
            Helper::redirect('/admin/inquiries');
        }
        if (empty($item['is_read'])) {
            Inquiry::updateById((int) $id, ['is_read' => 1]);
            $item['is_read'] = 1;
        }
        Helper::render('admin/inquiries/show', [
            'pageTitle' => 'View Inquiry',
            'item' => $item,
        ], 'layouts/admin');
    }

    public function delete(string $id): void
    {
        Auth::requireAdmin();
        Csrf::verify();
        Inquiry::deleteById((int) $id);
        Helper::flash('success', 'Inquiry deleted.');
        Helper::redirect('/admin/inquiries');
    }
}
