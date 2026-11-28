<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;

final class AuthController
{
    public function showLogin(): void
    {
        render('auth/login', [
            'title' => 'Log in',
            'styles' => ['pages/auth.css'],
            'guest' => true,
            'error' => null,
            'username' => '',
        ]);
    }

    public function login(): void
    {
        verify_csrf();

        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '' || $password === '' || !Auth::attempt($username, $password)) {
            http_response_code(422);
            render('auth/login', [
                'title' => 'Log in',
                'styles' => ['pages/auth.css'],
                'guest' => true,
                'error' => 'Invalid username or password.',
                'username' => $username,
            ]);

            return;
        }

        flash('success', 'Welcome back.');
        redirect('/');
    }

    public function logout(): void
    {
        verify_csrf();
        Auth::logout();
        redirect('login');
    }
}
