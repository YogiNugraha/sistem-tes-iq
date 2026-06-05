<?php

namespace App\Middleware;

class AdminMiddleware
{
    public function handle()
    {
        if (empty($_SESSION['ses_user']) || $_SESSION['ses_user']['role'] !== 'admin') {
            http_response_code(403);
            echo "403 Forbidden - Admin Access Only";
            exit;
        }
    }
}
