<?php
declare(strict_types=1);

class ProjectController
{
    public function index(): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['section'] ?? '') === 'section_seo') {
            Csrf::verify();
            try {
                CorePageSeo::saveSectionSeo('projects');
                Helper::flash('success', 'Projects page SEO updated.');
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
            Helper::redirect('/admin/projects');
        }
        Helper::render('admin/projects/index', [
            'pageTitle' => 'Projects',
            'projects' => Project::all(false),
        ], 'layouts/admin');
    }

    public function create(): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            try {
                $title = trim((string) ($_POST['title'] ?? ''));
                $slug = Helper::slugify(trim((string) ($_POST['slug'] ?? '')) ?: $title);
                $thumb = Upload::image($_FILES['thumbnail'] ?? [], 'projects');
                $seoData = CorePageSeo::extractSeoFields();
                $projectId = Project::create(array_merge([
                    'status_type' => ($_POST['status_type'] ?? 'completed') === 'ongoing' ? 'ongoing' : 'completed',
                    'category' => trim((string) ($_POST['category'] ?? 'Building & Civil Construction')),
                    'title' => $title,
                    'slug' => $slug,
                    'thumbnail_path' => $thumb,
                    'short_description' => trim((string) ($_POST['short_description'] ?? '')),
                    'full_description' => trim((string) ($_POST['full_description'] ?? '')),
                    'highlights' => trim((string) ($_POST['highlights'] ?? '')),
                    'client_name' => trim((string) ($_POST['client_name'] ?? '')),
                    'location' => trim((string) ($_POST['location'] ?? '')),
                    'completion_year' => trim((string) ($_POST['completion_year'] ?? '')),
                    'contract_value' => trim((string) ($_POST['contract_value'] ?? '')),
                    'project_duration' => trim((string) ($_POST['project_duration'] ?? '')),
                    'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                    'is_active' => isset($_POST['is_active']) ? 1 : 0,
                ], $seoData));
                $this->handleGalleryUpload((int) $projectId);
                Helper::flash('success', 'Project created.');
                Helper::redirect('/admin/projects');
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
        }
        Helper::render('admin/projects/form', ['pageTitle' => 'Add Project', 'item' => null, 'gallery' => []], 'layouts/admin');
    }

    public function edit(string $id): void
    {
        Auth::requireAdmin();
        $item = Project::find((int) $id);
        if (!$item) {
            Helper::redirect('/admin/projects');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            try {
                $title = trim((string) ($_POST['title'] ?? ''));
                $slug = Helper::slugify(trim((string) ($_POST['slug'] ?? '')) ?: $title);
                $thumb = Upload::image($_FILES['thumbnail'] ?? [], 'projects', $item['thumbnail_path']);
                $seoData = CorePageSeo::extractSeoFields($item['og_image'] ?? null);
                Project::updateById((int) $id, array_merge([
                    'status_type' => ($_POST['status_type'] ?? 'completed') === 'ongoing' ? 'ongoing' : 'completed',
                    'category' => trim((string) ($_POST['category'] ?? 'Building & Civil Construction')),
                    'title' => $title,
                    'slug' => $slug,
                    'thumbnail_path' => $thumb,
                    'short_description' => trim((string) ($_POST['short_description'] ?? '')),
                    'full_description' => trim((string) ($_POST['full_description'] ?? '')),
                    'highlights' => trim((string) ($_POST['highlights'] ?? '')),
                    'client_name' => trim((string) ($_POST['client_name'] ?? '')),
                    'location' => trim((string) ($_POST['location'] ?? '')),
                    'completion_year' => trim((string) ($_POST['completion_year'] ?? '')),
                    'contract_value' => trim((string) ($_POST['contract_value'] ?? '')),
                    'project_duration' => trim((string) ($_POST['project_duration'] ?? '')),
                    'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                    'is_active' => isset($_POST['is_active']) ? 1 : 0,
                ], $seoData));
                $this->handleGalleryUpload((int) $id);
                Helper::flash('success', 'Project updated.');
                Helper::redirect('/admin/projects/edit/' . $id);
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
        }
        $gallery = ProjectImage::byProject((int) $id);
        Helper::render('admin/projects/form', ['pageTitle' => 'Edit Project', 'item' => $item, 'gallery' => $gallery], 'layouts/admin');
    }

    public function deleteImage(string $id): void
    {
        Auth::requireAdmin();
        Csrf::verify();
        $img = ProjectImage::find((int) $id);
        if ($img) {
            $pid = (int) $img['project_id'];
            ProjectImage::deleteById((int) $id);
            Helper::flash('success', 'Gallery photo removed.');
            Helper::redirect('/admin/projects/edit/' . $pid);
        }
        Helper::redirect('/admin/projects');
    }

    public function delete(string $id): void
    {
        Auth::requireAdmin();
        Csrf::verify();
        Project::deleteById((int) $id);
        Helper::flash('success', 'Project deleted.');
        Helper::redirect('/admin/projects');
    }

    private function handleGalleryUpload(int $projectId): void
    {
        if (empty($_FILES['gallery_image']['name'])) {
            return;
        }
        $path = Upload::image($_FILES['gallery_image'], 'projects');
        if ($path) {
            ProjectImage::create([
                'project_id' => $projectId,
                'image_path' => $path,
                'caption' => trim((string) ($_POST['gallery_caption'] ?? '')),
                'sort_order' => (int) ($_POST['gallery_order'] ?? 10),
            ]);
        }
    }
}
