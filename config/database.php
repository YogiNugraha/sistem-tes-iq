<?php

/**
 * Laramu Framework - Database Configuration
 * 
 * Konfigurasi ini mengambil nilai dari variabel lingkungan (.env).
 * Pastikan file .env sudah ada dan berisi kredensial database Anda.
 */

return [
    'host'    => $_ENV['DB_HOST'] ?? 'localhost',
    'user'    => $_ENV['DB_USERNAME'] ?? 'root',
    'pass'    => $_ENV['DB_PASSWORD'] ?? '',
    'dbname'  => $_ENV['DB_DATABASE'] ?? 'laramu_db',
    'charset' => 'utf8mb4'
];
