<?php
/**
 * Fresh Laundry POS - Pelanggan Controller Bridge
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/controllers/PelangganController.php';

$controller = new PelangganController();
$action = $_GET['action'] ?? 'index';
if ($action !== 'index' && method_exists($controller, $action)) {
    $controller->$action();
} else {
    $controller->index();
}
