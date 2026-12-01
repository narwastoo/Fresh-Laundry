<?php
/**
 * Fresh Laundry POS - System Configuration & Autoloader
 */

// Memulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

// Zona waktu default Indonesia
date_default_timezone_set('Asia/Jakarta');

// Jam Operasional Fresh Laundry (WIB, Format 24 Jam)
// Buka: 08.00 WIB, Tutup: 00.00 WIB (tengah malam).
// Toko beroperasi dari pukul 08.00 sampai sebelum pukul 00.00 pada hari berikutnya.
if (!defined('STORE_OPEN_TIME'))        define('STORE_OPEN_TIME', '08:00');
if (!defined('STORE_CLOSE_TIME'))       define('STORE_CLOSE_TIME', '00:00');
if (!defined('STORE_OPERATIONAL_HOURS')) define('STORE_OPERATIONAL_HOURS', '08.00 - 00.00 WIB');

// Konfigurasi Database MySQL (XAMPP default)
$dbname = 'laundry_fresh';
if (!defined('DB_HOST')) define('DB_HOST', '127.0.0.1');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_NAME')) define('DB_NAME', 'laundry_fresh');
if (!defined('DB_PORT')) define('DB_PORT', 3306);
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');

// Deteksi BASE_URL secara dinamis
if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || ($_SERVER['SERVER_PORT'] ?? 80) == 443) ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    $docRoot = !empty($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']) ?: '') : '';
    $projRoot = str_replace('\\', '/', realpath(dirname(__DIR__)) ?: '');

    if ($docRoot !== '' && str_starts_with($projRoot, $docRoot)) {
        $baseDir = substr($projRoot, strlen($docRoot));
    } else {
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $baseDir = preg_replace('#/(app|config|assets|auth|classes|includes|laporan|layanan|nota|pelanggan|public|transaksi)(/.*)?$#i', '', $scriptDir);
    }

    if ($baseDir === '/' || $baseDir === '' || $baseDir === '\\') {
        $baseUrl = $protocol . $host;
    } else {
        $baseUrl = $protocol . $host . '/' . trim($baseDir, '/');
    }
    define('BASE_URL', $baseUrl);
}

/**
 * Autoloader otomatis untuk Core, Models, dan Controllers
 */
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../app/core/' . $class . '.php',
        __DIR__ . '/../app/models/' . $class . '.php',
        __DIR__ . '/../app/controllers/' . $class . '.php',
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

/**
 * Helper: URL generator
 */
if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $path = ltrim($path, '/');
        return BASE_URL . ($path !== '' ? '/' . $path : '');
    }
}

/**
 * Helper: Asset URL generator
 */
if (!function_exists('asset')) {
    function asset(string $path = ''): string
    {
        $path = ltrim($path, '/');
        return BASE_URL . '/assets/' . $path;
    }
}

/**
 * Helper: Escape output HTML (XSS prevention)
 */
if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

/**
 * Helper: Format Rupiah
 */
if (!function_exists('rupiah')) {
    function rupiah(float|int|string|null $value): string
    {
        return 'Rp' . number_format((float) ($value ?? 0), 0, ',', '.');
    }
}

/**
 * Helper: Redirect HTTP
 */
if (!function_exists('redirect')) {
    function redirect(string $path): void
    {
        if (!str_starts_with($path, 'http://') && !str_starts_with($path, 'https://')) {
            $path = url($path);
        }
        header('Location: ' . $path);
        exit;
    }
}

/**
 * Helper: Kompatibilitas fungsi go() untuk kode lama
 */
if (!function_exists('go')) {
    function go(string $path): void
    {
        redirect($path);
    }
}

/**
 * Helper: Kompatibilitas fungsi require_login() untuk kode lama
 */
if (!function_exists('require_login')) {
    function require_login(): void
    {
        if (empty($_SESSION['id_kasir'])) {
            redirect('auth/login');
        }
    }
}

/**
 * Helper: Cek status jam operasional toko Fresh Laundry
 * Buka: 08.00 WIB s/d sebelum 00.00 WIB (08:00 - 23:59:59 WIB).
 * Tutup: 00.00 WIB s/d sebelum 08.00 WIB (00:00 - 07:59:59 WIB).
 */
if (!function_exists('is_store_open')) {
    function is_store_open(): bool
    {
        $wib = new DateTime('now', new DateTimeZone('Asia/Jakarta'));
        $hour = (int) $wib->format('H');
        return $hour >= 8; // Buka dari pukul 08.00 sampai sebelum 00.00 tengah malam
    }
}

/**
 * Helper: Ambil informasi teks jam operasional
 */
if (!function_exists('get_store_hours')) {
    function get_store_hours(): string
    {
        return STORE_OPERATIONAL_HOURS;
    }
}
