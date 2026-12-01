<?php
/**
 * Fresh Laundry POS - Rekap Konfirmasi Controller Bridge
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/controllers/RekapController.php';

$controller = new RekapController();
$controller->konfirmasi();
