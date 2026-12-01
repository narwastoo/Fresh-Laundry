<?php
/**
 * Fresh Laundry POS - Front Controller Entry Point
 * Berjalan langsung di Apache XAMPP tanpa Composer dan tanpa Laravel.
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Auth.php';
require_once __DIR__ . '/app/core/Model.php';
require_once __DIR__ . '/app/core/Controller.php';
require_once __DIR__ . '/app/core/App.php';

// Inisialisasi router aplikasi MVC
$app = new App();
