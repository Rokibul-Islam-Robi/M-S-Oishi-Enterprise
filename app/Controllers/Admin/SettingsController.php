<?php
declare(strict_types=1);

class SettingsController
{
    public function index(): void
    {
        Auth::requireAdmin();
        $site = SiteSetting::allMap();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            try {
                $logo = Upload::image($_FILES['logo'] ?? [], 'branding', $site['logo_path'] ?? null);
                $footerLogo = Upload::image($_FILES['footer_logo'] ?? [], 'branding', $site['footer_logo_path'] ?? null);
                $favicon = Upload::image($_FILES['favicon'] ?? [], 'branding', $site['favicon_path'] ?? null);

                SiteSetting::setMany([
                    'company_name' => trim((string) ($_POST['company_name'] ?? '')),
                    'tagline' => trim((string) ($_POST['tagline'] ?? '')),
                    'founding_year' => (string) max(1950, (int) ($_POST['founding_year'] ?? 2002)),
                    'office_address' => trim((string) ($_POST['office_address'] ?? '')),
                    'phone' => trim((string) ($_POST['phone'] ?? '')),
                    'email' => trim((string) ($_POST['email'] ?? '')),
                    'footer_about' => trim((string) ($_POST['footer_about'] ?? '')),
                    'copyright_text' => trim((string) ($_POST['copyright_text'] ?? 'All rights reserved.')),
                    'developed_by_text' => trim((string) ($_POST['developed_by_text'] ?? 'COGNOVA IT')),
                    'facebook_url' => trim((string) ($_POST['facebook_url'] ?? '')),
                    'linkedin_url' => trim((string) ($_POST['linkedin_url'] ?? '')),
                    'twitter_url' => trim((string) ($_POST['twitter_url'] ?? '')),
                    'instagram_url' => trim((string) ($_POST['instagram_url'] ?? '')),
                    'logo_path' => $logo,
                    'footer_logo_path' => $footerLogo,
                    'favicon_path' => $favicon,
                ]);

                Helper::flash('success', 'Company & branding settings updated.');
                Helper::redirect('/admin/settings');
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
        }

        Helper::render('admin/settings/index', [
            'pageTitle' => 'Company & Branding',
            'site' => $site,
        ], 'layouts/admin');
    }

    public function profile(): void
    {
        Auth::requireAdmin();
        $user = Auth::user();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            try {
                $name = trim((string) ($_POST['name'] ?? ''));
                $email = trim((string) ($_POST['email'] ?? ''));
                if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    throw new RuntimeException('Please enter a valid name and email address.');
                }

                $update = ['name' => $name, 'email' => $email];
                $newPass = (string) ($_POST['new_password'] ?? '');
                if ($newPass !== '') {
                    if (strlen($newPass) < 6) {
                        throw new RuntimeException('New password must be at least 6 characters.');
                    }
                    $update['password_hash'] = password_hash($newPass, PASSWORD_DEFAULT);
                }

                Database::update('users', (int) $user['id'], $update);
                $_SESSION['admin_user_name'] = $name;
                Helper::flash('success', 'Admin profile updated.');
                Helper::redirect('/admin/profile');
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
        }

        Helper::render('admin/settings/profile', [
            'pageTitle' => 'Admin Profile',
            'user' => $user,
        ], 'layouts/admin');
    }
}
