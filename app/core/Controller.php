<?php
/**
 * Fresh Laundry POS - Base Controller
 */

abstract class Controller
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_ACTIVE && static::class !== 'RekapController') {
            unset($_SESSION['rekap_authenticated']);
        }
    }

    /**
     * Render view template
     * 
     * @param string $viewPath e.g. 'dashboard/index' atau 'pelanggan/index'
     * @param array $data Data yang dikirim ke view
     */
    public function view(string $viewPath, array $data = []): void
    {
        // Ekstrak data menjadi variabel lokal di view
        extract($data);

        $file = __DIR__ . '/../views/' . $viewPath . '.php';

        if (file_exists($file)) {
            require $file;
        } else {
            die("View template tidak ditemukan: {$viewPath}");
        }
    }

    /**
     * Instansiasi Model
     * 
     * @param string $modelName e.g. 'Pelanggan', 'Transaksi'
     */
    public function model(string $modelName): object
    {
        $file = __DIR__ . '/../models/' . $modelName . '.php';

        if (file_exists($file)) {
            require_once $file;
            return new $modelName();
        }

        die("Model tidak ditemukan: {$modelName}");
    }

    /**
     * Redirect helper
     */
    public function redirect(string $path): void
    {
        redirect($path);
    }
}
