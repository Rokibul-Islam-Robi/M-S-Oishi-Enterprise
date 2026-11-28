<?php
declare(strict_types=1);

class ContactController
{
    public function index(): void
    {
        Auth::requireAdmin();
        $site = SiteSetting::allMap();
        $corePage = CorePageSeo::findByKey('contact') ?: [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            $section = $_POST['section'] ?? 'contact_details';
            try {
                if ($section === 'section_seo') {
                    CorePageSeo::saveSectionSeo('contact');
                    Helper::flash('success', 'Contact page SEO & Social Tags updated.');
                } else {
                    $bannerImage = Upload::image($_FILES['banner_image'] ?? [], 'banners', $corePage['banner_image'] ?? null);
                    CorePageSeo::updateByKey('contact', [
                        'banner_title' => trim((string) ($_POST['banner_title'] ?? '')),
                        'banner_subtitle' => trim((string) ($_POST['banner_subtitle'] ?? '')),
                        'banner_image' => $bannerImage,
                    ]);
                    SiteSetting::setMany([
                        'office_address' => trim((string) ($_POST['office_address'] ?? '')),
                        'registered_office' => trim((string) ($_POST['registered_office'] ?? '')),
                        'phone' => trim((string) ($_POST['phone'] ?? '')),
                        'email' => trim((string) ($_POST['email'] ?? '')),
                    ]);
                    Helper::flash('success', 'Contact page details & banner updated.');
                }
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
            Helper::redirect('/admin/contact');
        }

        Helper::render('admin/contact/index', [
            'pageTitle' => 'Contact Page Manager',
            'site' => $site,
            'corePage' => $corePage,
        ], 'layouts/admin');
    }
}
