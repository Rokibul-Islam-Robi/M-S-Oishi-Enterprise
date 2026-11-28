<?php
declare(strict_types=1);

class EquipmentController
{
    public function index(): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            $action = $_POST['action'] ?? '';
            try {
                if ($action === 'add') {
                    $name = trim((string) ($_POST['name'] ?? ''));
                    if ($name === '') {
                        throw new RuntimeException('Equipment name is required.');
                    }
                    $img = null;
                    if (!empty($_FILES['image']['name'])) {
                        $img = Upload::image($_FILES['image'], 'equipment');
                    } elseif (trim((string) ($_POST['image_path'] ?? '')) !== '') {
                        $img = trim((string) $_POST['image_path']);
                    }
                    Equipment::create([
                        'category' => trim((string) ($_POST['category'] ?? 'Construction Equipment')),
                        'name' => $name,
                        'specs' => trim((string) ($_POST['specs'] ?? '')),
                        'description' => trim((string) ($_POST['description'] ?? '')),
                        'image_path' => $img,
                        'quantity_note' => trim((string) ($_POST['quantity_note'] ?? '')),
                        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                        'is_active' => 1,
                    ]);
                    Helper::flash('success', 'Equipment item added.');
                } elseif ($action === 'delete') {
                    Equipment::deleteById((int) ($_POST['id'] ?? 0));
                    Helper::flash('success', 'Equipment item deleted.');
                }
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
            Helper::redirect('/admin/equipment');
        }

        Helper::render('admin/equipment/index', [
            'pageTitle' => 'Equipment & Machinery',
            'items' => Equipment::all(false),
        ], 'layouts/admin');
    }
}
