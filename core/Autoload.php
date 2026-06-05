<?php

/**
 * Laramu Framework - PSR-4 Style Autoloader
 * 
 * Autoloader sederhana tanpa Composer.
 * Mengkonversi namespace menjadi path file secara otomatis.
 * Contoh: App\Controllers\HomeController -> App/Controllers/HomeController.php
 */

spl_autoload_register(function ($class) {
    $prefix = '';

    // Base directory for the namespace prefix
    $base_dir = __DIR__ . '/../';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    // Get the relative class name
    $relative_class = substr($class, $len);

    // Replace namespace separators with directory separators, append .php
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    // If the file exists, require it
    if (file_exists($file)) {
        require $file;
    }
});
