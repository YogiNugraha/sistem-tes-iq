<?php

namespace App\Controllers\Applicant;

use Core\Controller;
use App\Models\TestModel;

class DashboardController extends Controller
{
    private $testModel;

    public function __construct()
    {
        parent::__construct();
        $this->testModel = new TestModel();
    }

    public function index()
    {
        // Tampilkan daftar tes yang tersedia
        $tests = $this->testModel->getAll();
        
        $this->view('applicant/dashboard/index', [
            'title' => 'Daftar Tes Tersedia',
            'tests' => $tests
        ]);
    }
}
