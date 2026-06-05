<?php

/**
 * Laramu Framework - Route Definitions
 * 
 * Daftarkan semua rute aplikasi Anda di sini.
 * 
 * Format:
 *   $router->get('/url', [Controller::class, 'method']);
 *   $router->post('/url', [Controller::class, 'method'], ['auth']);
 * 
 * Parameter dinamis:
 *   $router->get('/user/{id}', [UserController::class, 'show']);
 * 
 * Middleware:
 *   Tambahkan array middleware sebagai parameter ke-3.
 *   Contoh: ['auth'] akan menjalankan App\Middleware\AuthMiddleware
 */

use Core\Router;
use App\Controllers\HomeController;

$router = new Router();

// =====================================================
// Halaman Publik (tanpa login)
// =====================================================
$router->get('/', [HomeController::class, 'index']);

// =====================================================
// Contoh rute dengan middleware auth:
// =====================================================
// use App\Controllers\DashboardController;
// $router->get('/dashboard', [DashboardController::class, 'index'], ['auth']);

// =====================================================
// Contoh CRUD (buka komentar dan sesuaikan):
// =====================================================
// use App\Controllers\ProdukController;
// $router->get('/produk',              [ProdukController::class, 'index'],  ['auth']);
// $router->get('/produk/create',       [ProdukController::class, 'create'], ['auth']);
// $router->post('/produk/store',       [ProdukController::class, 'store'],  ['auth']);
// $router->get('/produk/edit/{id}',    [ProdukController::class, 'edit'],   ['auth']);
// $router->post('/produk/update/{id}', [ProdukController::class, 'update'], ['auth']);
// $router->get('/produk/delete/{id}',  [ProdukController::class, 'delete'], ['auth']);

return $router;
