<?php

namespace App\Controllers\Admin;

use Core\Controller;
use App\Models\UserTestModel;

class DashboardController extends Controller
{
    private $userTestModel;

    public function __construct()
    {
        parent::__construct();
        $this->userTestModel = new UserTestModel();
    }

    public function index()
    {
        // Misal kita ambil statis atau dari DB jika mau
        $this->view('admin/dashboard/index', [
            'title' => 'Admin Dashboard'
        ]);
    }
}
