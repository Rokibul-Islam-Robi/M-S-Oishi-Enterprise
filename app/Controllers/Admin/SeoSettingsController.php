<?php
declare(strict_types=1);

class SeoSettingsController
{
    public function index(): void
    {
        Auth::requireAdmin();
        $seo = SeoSetting::current();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            try {
                $ogImage = Upload::image($_FILES['og_image'] ?? [], 'seo', $seo['og_image'] ?? null);
                SeoSetting::save([
                    'site_title_suffix' => trim((string) ($_POST['site_title_suffix'] ?? '')),
                    'default_meta_title' => trim((string) ($_POST['default_meta_title'] ?? '')),
                    'default_meta_description' => trim((string) ($_POST['default_meta_description'] ?? '')),
                    'default_meta_keywords' => trim((string) ($_POST['default_meta_keywords'] ?? '')),
                    'canonical_base_url' => rtrim(trim((string) ($_POST['canonical_base_url'] ?? '')), '/'),
                    'og_image' => $ogImage,
                    'twitter_card' => trim((string) ($_POST['twitter_card'] ?? 'summary_large_image')),
                    'robots_directive' => trim((string) ($_POST['robots_directive'] ?? 'index, follow')),
                    'robots_txt_content' => (string) ($_POST['robots_txt_content'] ?? ''),
                    'google_verification' => trim((string) ($_POST['google_verification'] ?? '')),
                    'google_analytics_id' => trim((string) ($_POST['google_analytics_id'] ?? '')),
                    'schema_org_type' => trim((string) ($_POST['schema_org_type'] ?? 'Organization')),
                ]);
                Helper::flash('success', 'SEO settings updated successfully.');
                Helper::redirect('/admin/seo');
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
        }

        Helper::render('admin/seo/index', [
            'pageTitle' => 'SEO Settings',
            'seo' => $seo,
        ], 'layouts/admin');
    }
}
