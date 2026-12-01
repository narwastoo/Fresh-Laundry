<?php
/**
 * Fresh Laundry POS - Legacy Functions Bridge
 * Menjembatani fungsi-fungsi helper lama ke config/config.php dengan proteksi function_exists.
 */

require_once __DIR__ . '/config.php';

// Memeriksa apakah kasir sudah login
if (!function_exists('require_login')) {
    function require_login(): void
    {
        if (empty($_SESSION['id_kasir'])) {
            redirect('auth/login');
        }
    }
}

// Mengamankan output agar tidak menjalankan kode HTML berbahaya
if (!function_exists('e')) {
    function e(mixed $v): string
    {
        return htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

// Mengubah angka menjadi format Rupiah
if (!function_exists('rupiah')) {
    function rupiah(float|int|string|null $v): string
    {
        return "Rp" . number_format((float) ($v ?? 0), 0, ",", ".");
    }
}

// Mengarahkan pengguna ke halaman lain
if (!function_exists('go')) {
    function go(string $p): void
    {
        redirect($p);
    }
}
