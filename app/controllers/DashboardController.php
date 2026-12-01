<?php
/**
 * Fresh Laundry POS - Dashboard Controller
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';

class DashboardController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        Auth::requireLogin();
    }

    public function index(): void
    {
        /** @var Pelanggan $pelangganModel */
        $pelangganModel = $this->model('Pelanggan');
        /** @var Transaksi $transaksiModel */
        $transaksiModel = $this->model('Transaksi');
        /** @var Layanan $layananModel */
        $layananModel   = $this->model('Layanan');

        $totalPelanggan   = $pelangganModel->countAll();
        $summaryTransaksi = $transaksiModel->getDashboardSummary();
        $recentTransaksi  = $transaksiModel->getRecent(5);
        $daftarLayanan    = $layananModel->getAll();

        // Sapaan otomatis berdasarkan waktu WIB (Asia/Jakarta)
        $wib = new DateTime('now', new DateTimeZone('Asia/Jakarta'));
        $jam = (int) $wib->format('H');

        if ($jam >= 5 && $jam < 11) {
            $sapaan = 'Selamat Pagi!';
        } elseif ($jam >= 11 && $jam < 15) {
            $sapaan = 'Selamat Siang!';
        } elseif ($jam >= 15 && $jam < 18) {
            $sapaan = 'Selamat Sore!';
        } else {
            $sapaan = 'Selamat Malam!';
        }

        $this->view('dashboard/index', [
            'pageTitle'        => 'Beranda',
            'activeMenu'       => 'dashboard',
            'sapaan'           => $sapaan,
            'totalPelanggan'   => $totalPelanggan,
            'summaryTransaksi' => $summaryTransaksi,
            'recentTransaksi'  => $recentTransaksi,
            'daftarLayanan'    => $daftarLayanan,
            'flash'            => Auth::getFlash()
        ]);
    }
}
