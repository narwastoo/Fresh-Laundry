<?php
/**
 * Fresh Laundry POS - Transaksi Riwayat Controller Bridge
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/controllers/TransaksiController.php';

$controller = new TransaksiController();
$controller->riwayat();
