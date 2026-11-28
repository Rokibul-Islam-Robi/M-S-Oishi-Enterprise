<?php
declare(strict_types=1);

class AuthController
{
    public function login(): void
    {
        if (Auth::check()) {
            Helper::redirect('/admin');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            if (Auth::attempt($email, $password)) {
                Helper::redirect('/admin');
            }
            Helper::flash('error', 'Invalid username or password.');
            Helper::redirect('/admin/login');
        }

        Helper::render('admin/login', [], null);
    }

    public function logout(): void
    {
        Csrf::verify();
        Auth::logout();
        Helper::flash('success', 'You have been logged out.');
        Helper::redirect('/admin/login');
    }
}
