<?php
declare(strict_types=1);

class MenuController
{
    public function index(): void
    {
        Auth::requireAdmin();
        $menus = Database::fetchAll('SELECT * FROM menus ORDER BY location ASC, sort_order ASC, id ASC');
        Helper::render('admin/menus/index', [
            'pageTitle' => 'Dynamic Menus',
            'menus' => $menus,
        ], 'layouts/admin');
    }

    public function create(): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            Menu::create([
                'location' => ($_POST['location'] ?? 'header') === 'footer' ? 'footer' : 'header',
                'label' => trim((string) ($_POST['label'] ?? '')),
                'url' => trim((string) ($_POST['url'] ?? '/')),
                'target' => ($_POST['target'] ?? '_self') === '_blank' ? '_blank' : '_self',
                'is_button' => isset($_POST['is_button']) ? 1 : 0,
                'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
            ]);
            Helper::flash('success', 'Menu item created.');
            Helper::redirect('/admin/menus');
        }
        Helper::render('admin/menus/form', ['pageTitle' => 'Add Menu Item', 'item' => null], 'layouts/admin');
    }

    public function edit(string $id): void
    {
        Auth::requireAdmin();
        $item = Menu::find((int) $id);
        if (!$item) {
            Helper::flash('error', 'Menu item not found.');
            Helper::redirect('/admin/menus');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            Menu::updateById((int) $id, [
                'location' => ($_POST['location'] ?? 'header') === 'footer' ? 'footer' : 'header',
                'label' => trim((string) ($_POST['label'] ?? '')),
                'url' => trim((string) ($_POST['url'] ?? '/')),
                'target' => ($_POST['target'] ?? '_self') === '_blank' ? '_blank' : '_self',
                'is_button' => isset($_POST['is_button']) ? 1 : 0,
                'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
            ]);
            Helper::flash('success', 'Menu item updated.');
            Helper::redirect('/admin/menus');
        }
        Helper::render('admin/menus/form', ['pageTitle' => 'Edit Menu Item', 'item' => $item], 'layouts/admin');
    }

    public function delete(string $id): void
    {
        Auth::requireAdmin();
        Csrf::verify();
        Menu::deleteById((int) $id);
        Helper::flash('success', 'Menu item deleted.');
        Helper::redirect('/admin/menus');
    }
}
