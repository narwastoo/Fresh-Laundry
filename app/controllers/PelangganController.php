<?php
/**
 * Fresh Laundry POS - Pelanggan Controller
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';

class PelangganController extends Controller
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

        // Parameter pencarian & pagination
        $keyword = trim($_GET['q'] ?? '');
        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $limit   = 10;
        $offset  = ($page - 1) * $limit;

        $totalRows    = $pelangganModel->countAll($keyword);
        $totalPages   = (int) ceil($totalRows / $limit);
        $pelanggans   = $pelangganModel->getAll($keyword, $limit, $offset);
        $allCustomers = $pelangganModel->getAllForSelect();

        // Cek jika membuka modal edit
        $editData = null;
        if (!empty($_GET['edit'])) {
            $editData = $pelangganModel->findById((int) $_GET['edit']);
        }

        $this->view('pelanggan/index', [
            'pageTitle'    => 'Manajemen Pelanggan',
            'activeMenu'   => 'pelanggan',
            'pelanggans'   => $pelanggans,
            'allCustomers' => $allCustomers,
            'keyword'      => $keyword,
            'page'         => $page,
            'limit'        => $limit,
            'totalRows'    => $totalRows,
            'totalPages'   => $totalPages,
            'editData'     => $editData,
            'flash'        => Auth::getFlash()
        ]);
    }

    /**
     * Endpoint AJAX Autocomplete Rekomendasi Pelanggan
     */
    public function cari(): void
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
            ];
        }, $results);
        echo json_encode($data);
        exit;
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('pelanggan');
        }

        $id      = (int) ($_POST['id_pelanggan'] ?? 0);
        $nama    = trim($_POST['nama'] ?? '');
        $alamat  = trim($_POST['alamat'] ?? '');
        $telepon = trim($_POST['nomor_telepon'] ?? '');

        if ($nama === '' || $telepon === '') {
            Auth::setFlash('danger', 'Nama dan nomor telepon wajib diisi.');
            redirect('pelanggan');
        }

        /** @var Pelanggan $pelangganModel */
        $pelangganModel = $this->model('Pelanggan');
        $saved = $pelangganModel->save($id, $nama, $alamat, $telepon);

        if ($saved) {
            $msg = $id > 0 ? 'Data pelanggan berhasil diperbarui.' : 'Pelanggan baru berhasil ditambahkan.';
            Auth::setFlash('success', $msg);
        } else {
            Auth::setFlash('danger', 'Gagal menyimpan data pelanggan.');
        }

        // Redirect kembali ke pemanggil (misal dari transaksi baru)
        if (!empty($_POST['redirect_to'])) {
            redirect($_POST['redirect_to']);
        }

        redirect('pelanggan');
    }

    public function delete(string $id = ''): void
    {
        $id = (int) ($id ?: ($_POST['id_pelanggan'] ?? 0));

        if ($id <= 0) {
            redirect('pelanggan');
        }

        /** @var Pelanggan $pelangganModel */
        $pelangganModel = $this->model('Pelanggan');

        // Validasi sisi server: larang penghapusan jika pelanggan memiliki transaksi
        if ($pelangganModel->hasTransactions($id)) {
            Auth::setFlash('danger', 'Pelanggan tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
            redirect('pelanggan');
        }

        $deleted = $pelangganModel->delete($id);

        if ($deleted) {
            Auth::setFlash('success', 'Pelanggan berhasil dihapus.');
        } else {
            Auth::setFlash('danger', 'Pelanggan tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        redirect('pelanggan');
    }
}
