<?php
declare(strict_types=1);

class ClientController
{
    public function index(): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['section'] ?? '') === 'section_seo') {
            Csrf::verify();
            try {
                CorePageSeo::saveSectionSeo('clients');
                Helper::flash('success', 'Clients page SEO updated.');
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
            Helper::redirect('/admin/clients');
        }
        Helper::render('admin/clients/index', [
            'pageTitle' => 'Clients',
            'clients' => Client::all(false),
        ], 'layouts/admin');
    }

    public function create(): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            try {
                $logo = Upload::image($_FILES['logo'] ?? [], 'clients');
                if (!$logo) {
                    throw new RuntimeException('Client logo image is required.');
                }
                Client::create([
                    'name' => trim((string) ($_POST['name'] ?? '')),
                    'logo_path' => $logo,
                    'website_url' => trim((string) ($_POST['website_url'] ?? '')),
                    'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                    'is_active' => isset($_POST['is_active']) ? 1 : 0,
                ]);
                Helper::flash('success', 'Client added.');
                Helper::redirect('/admin/clients');
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
        }
        Helper::render('admin/clients/form', ['pageTitle' => 'Add Client', 'item' => null], 'layouts/admin');
    }

    public function edit(string $id): void
    {
        Auth::requireAdmin();
        $item = Client::find((int) $id);
        if (!$item) {
            Helper::redirect('/admin/clients');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            try {
                $logo = Upload::image($_FILES['logo'] ?? [], 'clients', $item['logo_path']);
                Client::updateById((int) $id, [
                    'name' => trim((string) ($_POST['name'] ?? '')),
                    'logo_path' => $logo,
                    'website_url' => trim((string) ($_POST['website_url'] ?? '')),
                    'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                    'is_active' => isset($_POST['is_active']) ? 1 : 0,
                ]);
                Helper::flash('success', 'Client updated.');
                Helper::redirect('/admin/clients');
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
        }
        Helper::render('admin/clients/form', ['pageTitle' => 'Edit Client', 'item' => $item], 'layouts/admin');
    }

    public function delete(string $id): void
    {
        Auth::requireAdmin();
        Csrf::verify();
        Client::deleteById((int) $id);
        Helper::flash('success', 'Client deleted.');
        Helper::redirect('/admin/clients');
    }
}
