<?php

/**
 * Laramu Framework - Front Controller
 * 
 * Semua request HTTP masuk melalui file ini.
 * File ini bertugas:
 * 1. Memulai sesi
 * 2. Memuat Autoloader
 * 3. Memuat variabel lingkungan (.env)
 * 4. Memuat fungsi helper global
 * 5. Mendaftarkan rute dan mendispatch request
 */

session_start();

// Load the custom autoloader
require_once __DIR__ . '/../core/Autoload.php';

// Load Environment Variables
$dotenv = new \Core\DotEnv(__DIR__ . '/../.env');
$dotenv->load();

// Load Global Helpers
require_once __DIR__ . '/../App/Helpers/func.php';

// Get the router instance with registered routes
$router = require_once __DIR__ . '/../routes/web.php';

// Dispatch the request
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
