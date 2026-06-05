<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\UserModel;

class AuthController extends Controller
{
    private $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new UserModel();
    }

    public function login()
    {
        // Jika sudah login, arahkan ke dashboard masing-masing
        if (!empty($_SESSION['ses_user'])) {
            if ($_SESSION['ses_user']['role'] === 'admin') {
                $this->redirect('/admin');
            } else {
                $this->redirect('/applicant');
            }
        }

        $this->view('auth/login', ['title' => 'Login']);
    }

    public function processLogin()
    {
        if (is_post()) {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['ses_user'] = [
                    'id' => $user['id'],
                    'nama' => $user['nama'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ];

                if ($user['role'] === 'admin') {
                    $this->redirect('/admin');
                } else {
                    $this->redirect('/applicant');
                }
            } else {
                flash_set('error', 'Email atau password salah!');
                $this->redirect('/login');
            }
        }
    }

    public function register()
    {
        if (!empty($_SESSION['ses_user'])) {
            $this->redirect('/');
        }
        $this->view('auth/register', ['title' => 'Register']);
    }

    public function processRegister()
    {
        if (is_post()) {
            $nama = $_POST['nama'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($nama) || empty($email) || empty($password)) {
                flash_set('error', 'Semua field harus diisi!');
                $this->redirect('/register');
            }

            $existing = $this->userModel->findByEmail($email);
            if ($existing) {
                flash_set('error', 'Email sudah terdaftar!');
                $this->redirect('/register');
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            $this->userModel->create([
                'nama' => $nama,
                'email' => $email,
                'password' => $hashedPassword,
                'role' => 'applicant'
            ]);

            flash_set('success', 'Registrasi berhasil! Silakan login.');
            $this->redirect('/login');
        }
    }

    public function logout()
    {
        session_destroy();
        header("Location: /login");
        exit;
    }
}
