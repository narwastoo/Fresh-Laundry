<?php
/**
 * Fresh Laundry POS - Transaksi Controller
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';

class TransaksiController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        Auth::requireLogin();
    }

    /**
     * Halaman form transaksi baru
     */
    public function index(): void
    {
        /** @var Pelanggan $pelangganModel */
        $pelangganModel = $this->model('Pelanggan');
        /** @var Layanan $layananModel */
        $layananModel   = $this->model('Layanan');

        $pelanggans = $pelangganModel->getAllForSelect();
        $layanans   = $layananModel->getAll();

        $this->view('transaksi/index', [
            'pageTitle'  => 'Transaksi Baru',
            'activeMenu' => 'transaksi',
            'pelanggans' => $pelanggans,
            'layanans'   => $layanans,
            'flash'      => Auth::getFlash()
        ]);
    }

    /**
     * Menyimpan transaksi baru
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('transaksi');
        }

        $idP    = (int) ($_POST['id_pelanggan'] ?? 0);
        $idL    = (int) ($_POST['id_layanan'] ?? 0);
        $kg     = (float) ($_POST['berat_pakaian'] ?? 0);
        $method = trim($_POST['metode_pembayaran'] ?? '');

        if ($idP < 1 || $idL < 1 || $kg <= 0 || !in_array($method, ['Tunai', 'QRIS', 'QRISS'], true)) {
            Auth::setFlash('danger', 'Data transaksi tidak valid. Pastikan semua field terisi dengan benar.');
            redirect('transaksi');
        }

        /** @var Pelanggan $pelangganModel */
        $pelangganModel = $this->model('Pelanggan');
        $customer = $pelangganModel->findById($idP);
        if (!$customer) {
            Auth::setFlash('danger', 'Pelanggan tidak ditemukan.');
            redirect('transaksi');
        }

        /** @var Layanan $layananModel */
        $layananModel = $this->model('Layanan');
        $service = $layananModel->findById($idL);
        if (!$service) {
            Auth::setFlash('danger', 'Layanan tidak ditemukan.');
            redirect('transaksi');
        }

        $price = (float) $service['harga_per_kg'];
        $total = $kg * $price;

        // Estimasi selesai
        $durasiJam = (int) ($service['durasi_jam'] ?? 0);
        $finishSql = null;
        if ($durasiJam > 0) {
            $now = new DateTime();
            $now->modify("+{$durasiJam} hours");
            $finishSql = $now->format('Y-m-d H:i:s');
        }

        /** @var Transaksi $transaksiModel */
        $transaksiModel = $this->model('Transaksi');
        $nomorNota = $transaksiModel->generateNomorNota();
        $userKasir = Auth::user();

        $insertId = $transaksiModel->create([
            'nomor_nota'        => $nomorNota,
            'id_kasir'          => $userKasir['id_kasir'],
            'id_pelanggan'      => $idP,
            'id_layanan'        => $idL,
            'berat_pakaian'     => $kg,
            'harga_per_kg'      => $price,
            'total_pembayaran'  => $total,
            'metode_pembayaran' => $method,
            'status_pembayaran' => 'Lunas',
            'status_pengerjaan' => 'Dalam Proses',
            'tanggal_transaksi' => date('Y-m-d H:i:s'),
            'estimasi_selesai'  => $finishSql
        ]);

        if ($insertId) {
            redirect('nota/cetak/' . $insertId);
        } else {
            Auth::setFlash('danger', 'Gagal menyimpan transaksi ke database.');
            redirect('transaksi');
        }
    }

    /**
     * Riwayat transaksi
     */
    public function riwayat(): void
    {
        /** @var Transaksi $transaksiModel */
        $transaksiModel = $this->model('Transaksi');

        $keyword   = trim($_GET['q'] ?? '');
        $page      = max(1, (int) ($_GET['page'] ?? 1));
        $limit     = 15;
        $offset    = ($page - 1) * $limit;

        $totalRows  = $transaksiModel->countAll($keyword);
        $totalPages = (int) ceil($totalRows / $limit);
        $transaksis = $transaksiModel->getAll($keyword, $limit, $offset);

        /** @var Pelanggan $pelangganModel */
        $pelangganModel = $this->model('Pelanggan');
        $pelanggans     = $pelangganModel->getAllForSelect();

        $this->view('transaksi/riwayat', [
            'pageTitle'  => 'Riwayat Transaksi',
            'activeMenu' => 'riwayat',
            'transaksis' => $transaksis,
            'pelanggans' => $pelanggans,
            'keyword'    => $keyword,
            'page'       => $page,
            'limit'      => $limit,
            'totalRows'  => $totalRows,
            'totalPages' => $totalPages,
            'flash'      => Auth::getFlash()
        ]);
    }

    /**
     * Endpoint AJAX Autocomplete Rekomendasi Pelanggan
     */
    public function cariPelanggan(): void
    {
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
        }
        $q = trim($_GET['q'] ?? '');
        /** @var Pelanggan $pelangganModel */
        $pelangganModel = $this->model('Pelanggan');
        $results = $pelangganModel->search($q, 8);
        $data = array_map(function ($c) {
            $telp = (string) ($c['nomor_telepon'] ?? '');
            return [
                'id_pelanggan'  => (int) $c['id_pelanggan'],
                'id'            => (int) $c['id_pelanggan'],
                'nama'          => (string) $c['nama'],
                'nomor_telepon' => $telp,
                'telepon'       => $telp,
                'alamat'        => (string) ($c['alamat'] ?? ''),
            ];
        }, $results);
        echo json_encode($data);
        exit;
    }

    /**
     * Endpoint JSON Detail Transaksi untuk Popup Modal
     */
    public function detail(int|string $id = 0): void
    {
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
        }

        $id = (int) ($id ?: ($_GET['id'] ?? 0));
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID Transaksi tidak valid']);
            exit;
        }

        /** @var Transaksi $transaksiModel */
        $transaksiModel = $this->model('Transaksi');
        $trx = $transaksiModel->findById($id);

        if (!$trx) {
            echo json_encode(['success' => false, 'message' => 'Transaksi tidak ditemukan']);
            exit;
        }

        $metode = strtoupper(trim($trx['metode_pembayaran'] ?? ''));
        $metodeTeks = ($metode === 'QRIS' || $metode === 'QRISS') ? 'QRISS' : (($metode === 'TUNAI') ? 'Tunai' : $trx['metode_pembayaran']);

        echo json_encode([
            'success' => true,
            'data'    => [
                'id_transaksi'      => (int) $trx['id_transaksi'],
                'nomor_nota'        => (string) $trx['nomor_nota'],
                'tanggal'           => date('d/m/Y H:i', strtotime($trx['tanggal_transaksi'])),
                'nama'              => (string) $trx['nama'],
                'nomor_telepon'     => (string) ($trx['nomor_telepon'] ?: '-'),
                'alamat'            => (string) ($trx['alamat'] ?: '-'),
                'nama_layanan'      => (string) $trx['nama_layanan'],
                'berat'             => ((float) $trx['berat_pakaian']) . ' kg',
                'harga_per_kg'      => rupiah((float) $trx['harga_per_kg']),
                'total_pembayaran'  => rupiah((float) $trx['total_pembayaran']),
                'metode_pembayaran' => $metodeTeks,
            ]
        ]);
        exit;
    }

    /**
     * Hapus transaksi
     */
    public function delete(string $id = ''): void
    {
        $id = (int) ($id ?: ($_POST['id_transaksi'] ?? 0));

        if ($id <= 0) {
            redirect('transaksi/riwayat');
        }

        /** @var Transaksi $transaksiModel */
        $transaksiModel = $this->model('Transaksi');
        $deleted = $transaksiModel->delete($id);

        if ($deleted) {
            Auth::setFlash('success', 'Transaksi berhasil dihapus.');
        } else {
            Auth::setFlash('danger', 'Gagal menghapus transaksi.');
        }

        redirect('transaksi/riwayat');
    }
}
