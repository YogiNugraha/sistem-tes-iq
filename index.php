<?php

/**
 * Laramu Framework
 * Root Entry Point
 * 
 * Meneruskan semua request ke Front Controller di folder public/
 * Ini dilakukan agar aplikasi tetap berjalan baik di Nginx maupun Apache.
 */

require __DIR__ . '/public/index.php';
