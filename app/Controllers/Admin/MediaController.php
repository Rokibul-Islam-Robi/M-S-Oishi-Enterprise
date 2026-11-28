<?php
declare(strict_types=1);

class MediaController
{
    public function index(): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['section'] ?? '') === 'section_seo') {
            Csrf::verify();
            try {
                CorePageSeo::saveSectionSeo('gallery');
                Helper::flash('success', 'Gallery page SEO updated.');
            } catch (Throwable $e) {
                Helper::flash('error', $e->getMessage());
            }
            Helper::redirect('/admin/media');
        }
        $root = realpath(__DIR__ . '/../../../');
        $items = [];

        $scanDirs = [
            'assets/images' => 'image',
            'assets/videos' => 'video',
            'uploads' => 'upload',
        ];

        foreach ($scanDirs as $relDir => $group) {
            $absDir = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relDir);
            if (!is_dir($absDir)) {
                continue;
            }
            $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($absDir, FilesystemIterator::SKIP_DOTS));
            foreach ($it as $file) {
                if (!$file->isFile()) {
                    continue;
                }
                $ext = strtolower($file->getExtension());
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'svg', 'ico', 'mp4', 'webm'], true)) {
                    continue;
                }
                $relPath = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
                $isVideo = in_array($ext, ['mp4', 'webm'], true);
                $items[] = [
                    'name' => $file->getFilename(),
                    'path' => $relPath,
                    'type' => $isVideo ? 'video' : 'image',
                    'source' => $group === 'upload' ? 'upload' : 'asset',
                    'size_kb' => round($file->getSize() / 1024, 1),
                    'mtime' => $file->getMTime(),
                ];
            }
        }

        usort($items, static fn($a, $b) => $b['mtime'] <=> $a['mtime']);

        Helper::render('admin/media/index', [
            'pageTitle' => 'Media Library',
            'items' => $items,
        ], 'layouts/admin');
    }

    public function upload(): void
    {
        Auth::requireAdmin();
        Csrf::verify();
        try {
            $file = $_FILES['media_file'] ?? [];
            if (empty($file['tmp_name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                throw new RuntimeException('Please select an image or video file to upload.');
            }
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']) ?: '';
            if (str_starts_with($mime, 'video/')) {
                Upload::video($file, 'videos');
            } else {
                Upload::image($file, 'library');
            }
            Helper::flash('success', 'Media file uploaded to library.');
        } catch (Throwable $e) {
            Helper::flash('error', $e->getMessage());
        }
        Helper::redirect('/admin/media');
    }

    public function delete(): void
    {
        Auth::requireAdmin();
        Csrf::verify();
        $path = trim((string) ($_POST['path'] ?? ''));
        $uploadsRoot = realpath(__DIR__ . '/../../../uploads');
        $targetReal = $uploadsRoot ? realpath(__DIR__ . '/../../../' . ltrim($path, '/\\')) : false;
        if (
            $uploadsRoot
            && $targetReal
            && str_starts_with($path, 'uploads/')
            && str_starts_with($targetReal, $uploadsRoot . DIRECTORY_SEPARATOR)
            && is_file($targetReal)
        ) {
            @unlink($targetReal);
            Helper::flash('success', 'Uploaded media deleted.');
        } else {
            Helper::flash('error', 'Only existing files inside uploads/ can be deleted.');
        }
        Helper::redirect('/admin/media');
    }
}
