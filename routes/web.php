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
use App\Controllers\AuthController;

$router = new Router();

// =====================================================
// Halaman Publik (tanpa login)
// =====================================================
$router->get('/', [HomeController::class, 'index']);

// =====================================================
// Auth
// =====================================================
$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'processLogin']);
$router->get('/register', [AuthController::class, 'register']);
$router->post('/register', [AuthController::class, 'processRegister']);
$router->get('/logout', [AuthController::class, 'logout']);

// =====================================================
// Admin Routes
// =====================================================
use App\Controllers\Admin\DashboardController as AdminDashboard;
use App\Controllers\Admin\TestTypeController;
use App\Controllers\Admin\TestController;
use App\Controllers\Admin\QuestionController;
use App\Controllers\Admin\ResultController;

$router->get('/admin', [AdminDashboard::class, 'index'], ['auth', 'admin']);

// Test Types
$router->get('/admin/test-types', [TestTypeController::class, 'index'], ['auth', 'admin']);
$router->get('/admin/test-types/create', [TestTypeController::class, 'create'], ['auth', 'admin']);
$router->post('/admin/test-types/store', [TestTypeController::class, 'store'], ['auth', 'admin']);
$router->get('/admin/test-types/edit/{id}', [TestTypeController::class, 'edit'], ['auth', 'admin']);
$router->post('/admin/test-types/update/{id}', [TestTypeController::class, 'update'], ['auth', 'admin']);
$router->get('/admin/test-types/delete/{id}', [TestTypeController::class, 'delete'], ['auth', 'admin']);

// Tests
$router->get('/admin/tests', [TestController::class, 'index'], ['auth', 'admin']);
$router->get('/admin/tests/create', [TestController::class, 'create'], ['auth', 'admin']);
$router->post('/admin/tests/store', [TestController::class, 'store'], ['auth', 'admin']);
$router->get('/admin/tests/edit/{id}', [TestController::class, 'edit'], ['auth', 'admin']);
$router->post('/admin/tests/update/{id}', [TestController::class, 'update'], ['auth', 'admin']);
$router->get('/admin/tests/delete/{id}', [TestController::class, 'delete'], ['auth', 'admin']);

// Questions
$router->get('/admin/questions/{test_id}', [QuestionController::class, 'index'], ['auth', 'admin']);
$router->get('/admin/questions/{test_id}/create', [QuestionController::class, 'create'], ['auth', 'admin']);
$router->post('/admin/questions/{test_id}/store', [QuestionController::class, 'store'], ['auth', 'admin']);
$router->get('/admin/questions/{test_id}/edit/{id}', [QuestionController::class, 'edit'], ['auth', 'admin']);
$router->post('/admin/questions/{test_id}/update/{id}', [QuestionController::class, 'update'], ['auth', 'admin']);
$router->get('/admin/questions/{test_id}/delete/{id}', [QuestionController::class, 'delete'], ['auth', 'admin']);

// Results
$router->get('/admin/results', [ResultController::class, 'index'], ['auth', 'admin']);
$router->get('/admin/results/view/{user_test_id}', [ResultController::class, 'view'], ['auth', 'admin']);

// =====================================================
// Applicant Routes
// =====================================================
use App\Controllers\Applicant\DashboardController as ApplicantDashboard;
use App\Controllers\Applicant\TakeTestController;

$router->get('/applicant', [ApplicantDashboard::class, 'index'], ['auth', 'applicant']);
$router->get('/applicant/test/{id}', [TakeTestController::class, 'start'], ['auth', 'applicant']);
$router->get('/applicant/test/{id}/take', [TakeTestController::class, 'take'], ['auth', 'applicant']);
$router->post('/applicant/test/{id}/submit', [TakeTestController::class, 'submit'], ['auth', 'applicant']);
$router->post('/applicant/test/{id}/autosubmit', [TakeTestController::class, 'autosubmit'], ['auth', 'applicant']);
$router->get('/applicant/results', [TakeTestController::class, 'results'], ['auth', 'applicant']);
$router->get('/applicant/result/{id}', [TakeTestController::class, 'viewResult'], ['auth', 'applicant']);

return $router;
