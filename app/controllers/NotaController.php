<?php
/**
 * Fresh Laundry POS - Nota Controller
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';

class NotaController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        Auth::requireLogin();
    }

    public function index(string $id = ''): void
    {
        $this->cetak($id);
    }

    public function cetak(string $id = ''): void
    {
        $trxId = (int) ($id ?: ($_GET['id'] ?? 0));

        if ($trxId <= 0) {
            redirect('transaksi/riwayat');
        }

        /** @var Transaksi $transaksiModel */
        $transaksiModel = $this->model('Transaksi');
        $transaksi = $transaksiModel->findById($trxId);

        if (!$transaksi) {
            die('Nota transaksi tidak ditemukan.');
        }

        $this->view('nota/cetak', [
            'transaksi' => $transaksi
        ]);
    }
}
