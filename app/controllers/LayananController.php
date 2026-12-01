<?php
/**
 * Fresh Laundry POS - Layanan Controller
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';

class LayananController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        Auth::requireLogin();
    }

    public function index(): void
    {
        /** @var Layanan $layananModel */
        $layananModel = $this->model('Layanan');
        $layanans     = $layananModel->getAll();

        $editData = null;
        if (!empty($_GET['edit'])) {
            $editData = $layananModel->findById((int) $_GET['edit']);
        }

        $this->view('layanan/index', [
            'pageTitle'  => 'Layanan Laundry',
            'activeMenu' => 'layanan',
            'layanans'   => $layanans,
            'editData'   => $editData,
            'flash'      => Auth::getFlash()
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('layanan');
        }

        $id     = (int) ($_POST['id_layanan'] ?? 0);
        $nama   = trim($_POST['nama_layanan'] ?? '');
        $harga  = (float) ($_POST['harga_per_kg'] ?? 0);
        $durasi = (int) ($_POST['durasi_jam'] ?? 0);

        if ($nama === '' || $harga <= 0) {
            Auth::setFlash('danger', 'Nama layanan dan tarif per kg wajib diisi dengan benar.');
            redirect('layanan');
        }

        /** @var Layanan $layananModel */
        $layananModel = $this->model('Layanan');
        $saved = $layananModel->save($id, $nama, $harga, $durasi);

        if ($saved) {
            $msg = $id > 0 ? 'Data layanan berhasil diperbarui.' : 'Layanan baru berhasil ditambahkan.';
            Auth::setFlash('success', $msg);
        } else {
            Auth::setFlash('danger', 'Gagal menyimpan data layanan.');
        }

        redirect('layanan');
    }

    public function delete(string $id = ''): void
    {
        $id = (int) ($id ?: ($_POST['id_layanan'] ?? 0));

        if ($id <= 0) {
            redirect('layanan');
        }

        /** @var Layanan $layananModel */
        $layananModel = $this->model('Layanan');
        $deleted = $layananModel->delete($id);

        if ($deleted) {
            Auth::setFlash('success', 'Layanan berhasil dihapus.');
        } else {
            Auth::setFlash('danger', 'Layanan tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        redirect('layanan');
    }
}
