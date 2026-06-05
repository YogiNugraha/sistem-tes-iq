<?php

namespace App\Middleware;

/**
 * Auth Middleware
 * 
 * Memeriksa apakah user sudah login (session aktif).
 * Jika belum, redirect ke halaman login.
 */
class AuthMiddleware
{
    public function handle()
    {
        if (empty($_SESSION['ses_user'])) {
            header("Location: /login");
            exit;
        }
    }
}
