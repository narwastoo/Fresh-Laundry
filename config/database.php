<?php
/**
 * Database configuration bridge
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../app/core/Database.php';

// Kompatibilitas untuk kode yang membutuhkan $conn global
$conn = Database::getConnection();
