<?php

/**
 * Laramu Framework - Global Helper Functions
 * 
 * Fungsi-fungsi utilitas yang tersedia secara global di seluruh aplikasi.
 */

/**
 * Menghasilkan URL absolut berdasarkan path relatif.
 * Contoh: base_url('/dashboard') => http://laramu.test/dashboard
 */
function base_url($path = '')
{
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $baseDir = dirname(dirname($scriptName));
    $baseDir = str_replace('\\', '/', $baseDir);
    if ($baseDir === '/' || $baseDir === '/public') {
        $baseDir = '';
    } else {
        $baseDir = rtrim($baseDir, '/');
    }

    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    $baseUrl = $protocol . '://' . $host . $baseDir;

    if ($path) {
        return $baseUrl . '/' . ltrim($path, '/');
    }
    return $baseUrl;
}

/**
 * Menghasilkan URL untuk file aset statis (CSS, JS, gambar).
 * Otomatis mendeteksi apakah DocumentRoot mengarah ke /public atau root project.
 * Contoh: asset('dist/css/style.css') => http://laramu.test/public/dist/css/style.css
 */
function asset($path)
{
    $baseUrl = base_url();
    $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
    $docRoot = rtrim(str_replace('\\', '/', $docRoot), '/');

    // Jika DocumentRoot BUKAN folder public (seperti pada Laragon default),
    // maka tambahkan /public/ ke URL aset agar server menemukannya.
    if (basename($docRoot) !== 'public') {
        return rtrim($baseUrl, '/') . '/public/' . ltrim($path, '/');
    }

    return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
}

/**
 * Escape output HTML untuk mencegah XSS.
 * Shorthand untuk htmlspecialchars().
 */
function e($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Dapatkan nilai dari $_SESSION dengan default fallback.
 */
function session($key, $default = null)
{
    return $_SESSION[$key] ?? $default;
}

/**
 * Set flash message ke session.
 * Gunakan bersama flash_get() untuk menampilkan pesan sekali pakai.
 */
function flash_set($key, $message)
{
    $_SESSION['_flash'][$key] = $message;
}

/**
 * Ambil dan hapus flash message dari session.
 */
function flash_get($key)
{
    $message = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $message;
}

/**
 * Cek apakah request saat ini adalah POST.
 */
function is_post()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}
