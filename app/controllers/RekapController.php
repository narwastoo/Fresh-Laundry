<?php
/**
 * Fresh Laundry POS - Rekap Controller (Rekapitulasi Harian, Bulanan, Tahunan & Export Excel)
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/XlsxExporter.php';

class RekapController extends Controller
{
    private array $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    public function __construct()
    {
        Auth::requireLogin();
    }

    /**
     * Cek apakah kasir telah mengonfirmasi identitas untuk sesi rekapitulasi saat ini.
     * Tidak ada batasan waktu timer (tanpa batas waktu).
     */
    private function isConfirmed(): bool
    {
        return !empty($_SESSION['rekap_authenticated']);
    }

    /**
     * Wajibkan konfirmasi identitas kasir sebelum mengakses rekapitulasi atau export
     */
    private function requireConfirmation(): void
    {
        if (!$this->isConfirmed()) {
            $intended = $_SERVER['REQUEST_URI'] ?? '';
            if ($intended !== '' && !str_contains($intended, 'konfirmasi') && !str_contains($intended, 'verifikasi')) {
                $_SESSION['rekap_intended_url'] = $intended;
            }
            redirect('rekap/konfirmasi');
        }
    }

    /**
     * Halaman & Proses Konfirmasi Identitas Kasir untuk Rekapitulasi
     */
    public function konfirmasi(): void
    {
        // Setiap kali kasir membuka form konfirmasi melalui GET (misal dari menu sidebar),
        // otentikasi rekapitulasi di-reset agar kasir wajib mengisi username & password secara manual
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            unset($_SESSION['rekap_authenticated']);
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '') ?: ($_SESSION['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($password === '') {
                $error = 'Password kasir wajib diisi.';
            } elseif ($username === '') {
                $error = 'Sesi kasir tidak valid. Silakan login kembali.';
            } else {
                /** @var Kasir $kasirModel */
                $kasirModel = $this->model('Kasir');
                $kasir = $kasirModel->login($username, $password);

                if ($kasir) {
                    // Konfirmasi berhasil: aktifkan akses rekapitulasi (tanpa batas waktu)
                    $_SESSION['rekap_authenticated'] = true;

                    $intended = $_SESSION['rekap_intended_url'] ?? '';
                    unset($_SESSION['rekap_intended_url']);

                    if (!empty($intended) && !str_contains($intended, 'konfirmasi') && !str_contains($intended, 'verifikasi')) {
                        header('Location: ' . $intended);
                        exit;
                    }

                    redirect('rekap/harian');
                } else {
                    $error = 'Password kasir tidak sesuai.';
                }
            }
        }

        $this->view('rekap/konfirmasi', [
            'pageTitle'  => 'Rekapitulasi',
            'activeMenu' => 'rekap',
            'error'      => $error,
            'flash'      => Auth::getFlash()
        ]);
    }

    /**
     * Alias verifikasi untuk kompatibilitas ke belakang
     */
    public function verifikasi(): void
    {
        $this->konfirmasi();
    }

    public function index(): void
    {
        $this->requireConfirmation();

        // Deteksi parameter jika filter dikirim ke /rekap
        if (isset($_GET['bulan'])) {
            $this->bulanan();
        } elseif (isset($_GET['tahun']) && !isset($_GET['bulan'])) {
            $this->tahunan();
        } elseif (isset($_GET['tanggal'])) {
            $this->harian();
        } else {
            $this->harian();
        }
    }

    /**
     * Rekapitulasi Hari Ini / Harian
     */
    public function harian(): void
    {
        $this->requireConfirmation();
        $tanggal = $_GET['tanggal'] ?? date('Y-m-d');
        $date = DateTime::createFromFormat('!Y-m-d', $tanggal);
        if (!$date || $date->format('Y-m-d') !== $tanggal) {
            $tanggal = date('Y-m-d');
            $date = new DateTime($tanggal);
        }

        $awal  = $date->format('Y-m-d') . ' 00:00:00';
        $akhir = $date->format('Y-m-d') . ' 23:59:59';

        /** @var Transaksi $transaksiModel */
        $transaksiModel = $this->model('Transaksi');
        $report = $transaksiModel->getReport($awal, $akhir);

        $d = (int) $date->format('j');
        $m = (int) $date->format('n');
        $y = (int) $date->format('Y');
        $periodeLabel = "{$d} {$this->namaBulan[$m]} {$y}";

        $this->view('rekap/harian', [
            'pageTitle'    => 'Rekapitulasi',
            'activeMenu'   => 'rekap',
            'currentTab'   => 'hari_ini',
            'tanggal'      => $tanggal,
            'bulan'        => (int) date('n'),
            'tahun'        => (int) date('Y'),
            'namaBulan'    => $this->namaBulan,
            'periodeLabel' => $periodeLabel,
            'jumlah'       => $report['jumlah'],
            'total'        => $report['total'],
            'methods'      => $report['methods'],
            'flash'        => Auth::getFlash()
        ]);
    }

    /**
     * Rekapitulasi Bulan Ini / Bulanan
     */
    public function bulanan(): void
    {
        $this->requireConfirmation();
        $bulan = isset($_GET['bulan']) && $_GET['bulan'] !== '' ? (int) $_GET['bulan'] : (int) date('n');
        $tahun = isset($_GET['tahun']) && $_GET['tahun'] !== '' ? (int) $_GET['tahun'] : (int) date('Y');

        if ($bulan < 1 || $bulan > 12) $bulan = (int) date('n');
        if ($tahun < 2020 || $tahun > 2035) $tahun = (int) date('Y');

        $awal  = sprintf('%04d-%02d-01 00:00:00', $tahun, $bulan);
        $akhir = date('Y-m-t 23:59:59', strtotime($awal));

        /** @var Transaksi $transaksiModel */
        $transaksiModel = $this->model('Transaksi');
        $report = $transaksiModel->getReport($awal, $akhir);

        $periodeLabel = "{$this->namaBulan[$bulan]} {$tahun}";

        $this->view('rekap/bulanan', [
            'pageTitle'    => 'Rekapitulasi',
            'activeMenu'   => 'rekap',
            'currentTab'   => 'bulan_ini',
            'tanggal'      => date('Y-m-d'),
            'bulan'        => $bulan,
            'tahun'        => $tahun,
            'namaBulan'    => $this->namaBulan,
            'periodeLabel' => $periodeLabel,
            'jumlah'       => $report['jumlah'],
            'total'        => $report['total'],
            'methods'      => $report['methods'],
            'flash'        => Auth::getFlash()
        ]);
    }

    /**
     * Rekapitulasi Tahun Ini / Tahunan
     */
    public function tahunan(): void
    {
        $this->requireConfirmation();
        $tahun = isset($_GET['tahun']) && $_GET['tahun'] !== '' ? (int) $_GET['tahun'] : (int) date('Y');
        if ($tahun < 2020 || $tahun > 2035) $tahun = (int) date('Y');

        $awal  = sprintf('%04d-01-01 00:00:00', $tahun);
        $akhir = sprintf('%04d-12-31 23:59:59', $tahun);

        /** @var Transaksi $transaksiModel */
        $transaksiModel = $this->model('Transaksi');
        $report = $transaksiModel->getReport($awal, $akhir);

        $periodeLabel = "Tahun {$tahun}";

        $this->view('rekap/tahunan', [
            'pageTitle'    => 'Rekapitulasi',
            'activeMenu'   => 'rekap',
            'currentTab'   => 'tahun_ini',
            'tanggal'      => date('Y-m-d'),
            'bulan'        => (int) date('n'),
            'tahun'        => $tahun,
            'namaBulan'    => $this->namaBulan,
            'periodeLabel' => $periodeLabel,
            'jumlah'       => $report['jumlah'],
            'total'        => $report['total'],
            'methods'      => $report['methods'],
            'flash'        => Auth::getFlash()
        ]);
    }

    /**
     * Export Rekapitulasi Bulanan dan Tahunan ke Excel (.xlsx)
     * Terlindungi dengan konfirmasi identitas kasir
     */
    public function export(): void
    {
        $this->requireConfirmation();

        $type = strtolower(trim($_GET['type'] ?? ''));
        if ($type !== 'bulanan' && $type !== 'tahunan') {
            redirect('rekap/harian');
        }

        /** @var Transaksi $transaksiModel */
        $transaksiModel = $this->model('Transaksi');

        if ($type === 'bulanan') {
            $bulan = isset($_GET['bulan']) && $_GET['bulan'] !== '' ? (int) $_GET['bulan'] : (int) date('n');
            $tahun = isset($_GET['tahun']) && $_GET['tahun'] !== '' ? (int) $_GET['tahun'] : (int) date('Y');

            if ($bulan < 1 || $bulan > 12) $bulan = (int) date('n');
            if ($tahun < 2020 || $tahun > 2035) $tahun = (int) date('Y');

            $awal  = sprintf('%04d-%02d-01 00:00:00', $tahun, $bulan);
            $akhir = date('Y-m-t 23:59:59', strtotime($awal));

            $namaBulanText = $this->namaBulan[$bulan] ?? date('F');
            $periodeLabel  = "Rekapitulasi Bulanan - {$namaBulanText} {$tahun}";
            $filename      = "FreshLaundry_Rekap_Bulanan_{$namaBulanText}_{$tahun}.xlsx";

            $summary      = $transaksiModel->getReport($awal, $akhir);
            $transactions = $transaksiModel->getReportTransactions($awal, $akhir);

            XlsxExporter::exportRekap($periodeLabel, $summary, $transactions, $filename);
        } else {
            $tahun = isset($_GET['tahun']) && $_GET['tahun'] !== '' ? (int) $_GET['tahun'] : (int) date('Y');
            if ($tahun < 2020 || $tahun > 2035) $tahun = (int) date('Y');

            $awal  = sprintf('%04d-01-01 00:00:00', $tahun);
            $akhir = sprintf('%04d-12-31 23:59:59', $tahun);

            $periodeLabel  = "Rekapitulasi Tahunan - {$tahun}";
            $filename      = "FreshLaundry_Rekap_Tahunan_{$tahun}.xlsx";

            $summary      = $transaksiModel->getReport($awal, $akhir);
            $transactions = $transaksiModel->getReportTransactions($awal, $akhir);

            XlsxExporter::exportRekap($periodeLabel, $summary, $transactions, $filename);
        }
    }
}
