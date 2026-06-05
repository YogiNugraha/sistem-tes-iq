<?php

namespace App\Controllers;

use Core\Controller;

/**
 * HomeController
 * 
 * Controller untuk halaman utama (landing page).
 */
class HomeController extends Controller
{
    public function index()
    {
        $this->view('home/index', [
            'title' => 'Selamat Datang'
        ]);
    }
}
