<?php
declare(strict_types=1);

class Auth
{
    public static function check(): bool
    {
        return !empty($_SESSION['admin_user_id']);
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }
        return Database::fetchOne('SELECT id, name, email, role FROM users WHERE id = ?', [(int) $_SESSION['admin_user_id']]);
    }

    public static function attempt(string $identifier, string $password): bool
    {
        $clean = trim($identifier);
        $user = Database::fetchOne(
            'SELECT * FROM users WHERE LOWER(email) = LOWER(?) OR LOWER(name) = LOWER(?) LIMIT 1',
            [$clean, $clean]
        );
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }
        session_regenerate_id(true);
        $_SESSION['admin_user_id'] = (int) $user['id'];
        $_SESSION['admin_user_name'] = $user['name'];
        Database::query('UPDATE users SET last_login_at = NOW() WHERE id = ?', [(int) $user['id']]);
        return true;
    }

    public static function requireAdmin(): void
    {
        if (!self::check()) {
            Helper::flash('error', 'Please sign in to access the admin panel.');
            Helper::redirect('/admin/login');
        }
    }

    public static function logout(): void
    {
        unset($_SESSION['admin_user_id'], $_SESSION['admin_user_name']);
        session_regenerate_id(true);
    }
}
