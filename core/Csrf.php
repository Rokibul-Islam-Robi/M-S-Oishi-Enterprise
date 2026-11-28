<?php
declare(strict_types=1);

class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . Helper::e(self::token()) . '">';
    }

    public static function verify(): void
    {
        $submitted = $_POST['_csrf_token'] ?? '';
        $stored = $_SESSION['_csrf_token'] ?? '';
        if ($submitted === '' || $stored === '' || !hash_equals($stored, $submitted)) {
            http_response_code(403);
            die('Invalid or expired security token. Please go back and refresh the page.');
        }
    }
}
