<?php
declare(strict_types=1);

class Helper
{
    public static function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    public static function basePath(): string
    {
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        if ($scriptDir === '/api' || $scriptDir === 'api' || str_ends_with($scriptDir, '/api')) {
            return '';
        }
        return $scriptDir === '/' ? '' : rtrim($scriptDir, '/');
    }

    public static function baseUrl(): string
    {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['SERVER_PORT'] ?? '') === '443');
        $scheme = $https ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return $scheme . '://' . $host . self::basePath();
    }

    public static function url(string $path = ''): string
    {
        $path = trim($path);
        if ($path === '' || $path === '/') {
            return self::basePath() . '/';
        }
        if (preg_match('~^(https?://|mailto:|tel:|#)~i', $path)) {
            return $path;
        }
        if (str_starts_with($path, '/#')) {
            return self::basePath() . $path;
        }
        return self::basePath() . '/' . ltrim($path, '/');
    }

    public static function asset(string $path): string
    {
        $clean = ltrim($path, '/');
        $fullPath = __DIR__ . '/../' . $clean;
        $ver = file_exists($fullPath) ? (string) filemtime($fullPath) : '1';
        $encoded = implode('/', array_map('rawurlencode', explode('/', $clean)));
        return self::basePath() . '/' . $encoded . '?v=' . $ver;
    }

    public static function redirect(string $path): never
    {
        header('Location: ' . self::url($path));
        exit;
    }

    public static function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9]+/i', '-', $text) ?? '';
        $text = trim($text, '-');
        return $text !== '' ? $text : 'item-' . time();
    }

    public static function flash(string $key, ?string $message = null): ?string
    {
        if ($message !== null) {
            $_SESSION['_flash'][$key] = $message;
            return null;
        }
        if (isset($_SESSION['_flash'][$key])) {
            $msg = $_SESSION['_flash'][$key];
            unset($_SESSION['_flash'][$key]);
            return $msg;
        }
        return null;
    }

    public static function currentRoute(): string
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $base = self::basePath();
        if ($base !== '' && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        $uri = '/' . trim($uri, '/');
        return $uri === '//' ? '/' : $uri;
    }

    public static function isActiveMenu(string $menuUrl): bool
    {
        $current = self::currentRoute();
        $target = '/' . trim((string) parse_url($menuUrl, PHP_URL_PATH), '/');
        if ($target === '/') {
            return $current === '/';
        }
        return $current === $target || str_starts_with($current, $target . '/');
    }

    public static function render(string $view, array $data = [], ?string $layout = 'layouts/frontend'): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(500);
            echo 'View not found: ' . self::e($view);
            exit;
        }
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout !== null) {
            $layoutFile = __DIR__ . '/../views/' . $layout . '.php';
            if (file_exists($layoutFile)) {
                require $layoutFile;
                return;
            }
        }
        echo $content;
    }
}
