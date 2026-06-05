<?php

namespace App\Middleware;

class ApplicantMiddleware
{
    public function handle()
    {
        if (empty($_SESSION['ses_user']) || $_SESSION['ses_user']['role'] !== 'applicant') {
            http_response_code(403);
            echo "403 Forbidden - Applicant Access Only";
            exit;
        }
    }
}
