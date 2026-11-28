<?php
declare(strict_types=1);

class Upload
{
    public static function image(array $file, string $folder = 'general', ?string $oldPath = null): ?string
    {
        $cfg = require __DIR__ . '/../config/app.php';
        return self::handle(
            $file,
            $folder,
            $oldPath,
            (int) $cfg['max_upload_bytes'],
            $cfg['allowed_image_mimes'],
            'Invalid image format. Allowed: JPG, PNG, WEBP, SVG, ICO.'
        );
    }

    public static function video(array $file, string $folder = 'videos', ?string $oldPath = null): ?string
    {
        $cfg = require __DIR__ . '/../config/app.php';
        return self::handle(
            $file,
            $folder,
            $oldPath,
            (int) ($cfg['max_video_bytes'] ?? 52428800),
            $cfg['allowed_video_mimes'] ?? ['video/mp4' => 'mp4', 'video/webm' => 'webm'],
            'Invalid video format. Allowed: MP4, WEBM (max 50MB).'
        );
    }

    public static function document(array $file, string $folder = 'documents', ?string $oldPath = null): ?string
    {
        return self::handle(
            $file,
            $folder,
            $oldPath,
            31457280,
            ['application/pdf' => 'pdf'],
            'Invalid document format. Only PDF files up to 30MB are allowed.'
        );
    }

    public static function attachment(array $file, string $folder = 'inquiries', ?string $oldPath = null): ?string
    {
        return self::handle(
            $file,
            $folder,
            $oldPath,
            10485760,
            [
                'application/pdf' => 'pdf',
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'application/msword' => 'doc',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            ],
            'Invalid attachment. Allowed: PDF, JPG, PNG, DOC, DOCX (max 10MB).'
        );
    }

    private static function handle(
        array $file,
        string $folder,
        ?string $oldPath,
        int $maxBytes,
        array $allowedMimes,
        string $mimeError
    ): ?string {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return $oldPath;
        }
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('File upload failed with error code: ' . (int) $file['error']);
        }
        if (($file['size'] ?? 0) > $maxBytes) {
            $mb = round($maxBytes / (1024 * 1024));
            throw new RuntimeException("Uploaded file exceeds the {$mb}MB limit.");
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']) ?: '';
        if (!isset($allowedMimes[$mime])) {
            throw new RuntimeException($mimeError);
        }

        $ext = $allowedMimes[$mime];
        $safeFolder = preg_replace('/[^a-z0-9_-]/i', '', $folder) ?: 'general';
        $targetDir = __DIR__ . '/../uploads/' . $safeFolder;
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $filename = date('Ymd_His') . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
        $dest = $targetDir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            throw new RuntimeException('Could not save uploaded file.');
        }

        if ($oldPath && str_starts_with($oldPath, 'uploads/')) {
            $oldFull = __DIR__ . '/../' . $oldPath;
            if (is_file($oldFull)) {
                @unlink($oldFull);
            }
        }

        return 'uploads/' . $safeFolder . '/' . $filename;
    }
}
