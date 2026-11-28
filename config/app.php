<?php
declare(strict_types=1);

return [
    'app_name' => 'M/S Oishi Enterprise',
    'timezone' => 'Asia/Dhaka',
    'debug' => true,
    'max_upload_bytes' => 5 * 1024 * 1024, // 5MB images
    'max_video_bytes' => 50 * 1024 * 1024, // 50MB videos
    'allowed_image_mimes' => [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/svg+xml' => 'svg',
        'image/x-icon' => 'ico',
        'image/vnd.microsoft.icon' => 'ico',
    ],
    'allowed_video_mimes' => [
        'video/mp4' => 'mp4',
        'video/webm' => 'webm',
    ],
];
