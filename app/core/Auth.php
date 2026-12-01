<?php
/**
 * Fresh Laundry POS - Authentication & Session Helper
 */

class Auth
{
    /**
     * Cek apakah kasir sedang login
     */
    public static function check(): bool
    {
        return !empty($_SESSION['id_kasir']);
    }

    /**
     * Ambil data sesi kasir yang sedang login
     */
    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        return [
            'id_kasir' => $_SESSION['id_kasir'],
            'username' => $_SESSION['username'] ?? 'Kasir',
        ];
    }

    /**
     * Wajibkan login sebelum mengakses halaman
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            redirect('auth/login');
        }
    }

    /**
     * Simpan sesi login kasir
     */
    public static function login(array $kasir): void
    {
        session_regenerate_id(true);
        $_SESSION['id_kasir'] = $kasir['id_kasir'];
        $_SESSION['username'] = $kasir['username'];
    }

    /**
     * Hapus sesi kasir (logout)
     */
    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }

    /**
     * Set flash message notifikasi
     */
    public static function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type'    => $type, // 'success', 'danger', 'warning', 'info'
            'message' => $message
        ];
    }

    /**
     * Ambil dan bersihkan flash message
     */
    public static function getFlash(): ?array
    {
        if (!empty($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
}
