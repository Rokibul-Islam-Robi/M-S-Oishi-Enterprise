<?php
declare(strict_types=1);

class ResourceController
{
    public function index(): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            $action = $_POST['action'] ?? '';
            try {
                if ($action === 'add') {
                    $title = trim((string) ($_POST['title'] ?? ''));
                    if ($title === '') {
                        throw new RuntimeException('Title is required.');
                    }
                    $filePath = trim((string) ($_POST['file_path'] ?? '')) ?: null;
                    if (!empty($_FILES['pdf_file']['name'])) {
                        $filePath = Upload::document($_FILES['pdf_file'], 'documents');
                    }
                    $expiry = trim((string) ($_POST['expiry_date'] ?? ''));
                    ResourceItem::create([
                        'doc_type' => trim((string) ($_POST['doc_type'] ?? 'license')),
                        'title' => $title,
                        'authority' => trim((string) ($_POST['authority'] ?? '')),
                        'reference_no' => trim((string) ($_POST['reference_no'] ?? '')),
                        'issue_date' => trim((string) ($_POST['issue_date'] ?? '')) ?: null,
                        'expiry_date' => $expiry ?: null,
                        'valid_until' => $expiry ?: 'Active',
                        'summary' => trim((string) ($_POST['summary'] ?? '')),
                        'file_path' => $filePath,
                        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                        'is_active' => 1,
                        'is_public' => isset($_POST['is_public']) ? 1 : 0,
                    ]);
                    Helper::flash('success', 'Resource document added.');
                } elseif ($action === 'toggle_public') {
                    $id = (int) ($_POST['id'] ?? 0);
                    $row = ResourceItem::find($id);
                    if ($row) {
                        $next = empty($row['is_public']) ? 1 : 0;
                        ResourceItem::updateById($id, ['is_public' => $next]);
                        Helper::flash('success', $next ? 'Document set to Public.' : 'Document kept Private in CMS.');
                    }
                } elseif ($action === 'delete') {
                    ResourceItem::deleteById((int) ($_POST['id'] ?? 0));
                    Helper::flash('success', 'Resource deleted.');
                }
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
            Helper::redirect('/admin/resources');
        }

        Helper::render('admin/resources/index', [
            'pageTitle' => 'Resources & Credentials',
            'resources' => ResourceItem::all(false),
        ], 'layouts/admin');
    }
}
