<?php
/**
 * Fresh Laundry POS - Model Pelanggan
 */

require_once __DIR__ . '/../core/Model.php';

class Pelanggan extends Model
{
    /**
     * Menghitung total data pelanggan (dengan filter pencarian)
     */
    public function countAll(string $keyword = ''): int
    {
        $search = '%' . $keyword . '%';

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) AS total
             FROM pelanggan
             WHERE nama LIKE ? OR nomor_telepon LIKE ?"
        );
        $stmt->bind_param('ss', $search, $search);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return (int) ($res['total'] ?? 0);
    }

    /**
     * Mengambil daftar pelanggan dengan pagination dan pencarian
     */
    public function getAll(string $keyword = '', int $limit = 10, int $offset = 0): array
    {
        $search = '%' . $keyword . '%';
        $limit  = max(1, min($limit, 100));
        $offset = max(0, $offset);

        $stmt = $this->db->prepare(
            "SELECT p.*, (SELECT COUNT(*) FROM transaksi t WHERE t.id_pelanggan = p.id_pelanggan) AS total_transaksi
             FROM pelanggan p
             WHERE p.nama LIKE ? OR p.nomor_telepon LIKE ?
             ORDER BY p.id_pelanggan DESC
             LIMIT ? OFFSET ?"
        );
        $stmt->bind_param('ssii', $search, $search, $limit, $offset);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $rows;
    }

    /**
     * Mengambil seluruh pelanggan untuk dropdown / autocomplete transaksi
     */
    public function getAllForSelect(): array
    {
        $res = $this->db->query("SELECT id_pelanggan, nama, nomor_telepon, alamat FROM pelanggan ORDER BY nama ASC");
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Cari pelanggan berdasarkan nama atau nomor telepon (untuk autocomplete)
     */
    public function search(string $keyword, int $limit = 8): array
    {
        $keyword = trim($keyword);
        if ($keyword === '') {
            return [];
        }
        $search = '%' . $keyword . '%';
        $stmt = $this->db->prepare(
            "SELECT id_pelanggan, nama, nomor_telepon, alamat 
             FROM pelanggan 
             WHERE nama LIKE ? OR nomor_telepon LIKE ? 
             ORDER BY nama ASC 
             LIMIT ?"
        );
        $stmt->bind_param('ssi', $search, $search, $limit);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $rows;
    }

    /**
     * Mengambil satu pelanggan berdasarkan ID
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM pelanggan WHERE id_pelanggan = ? LIMIT 1");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $data ?: null;
    }

    /**
     * Menyimpan data baru atau memperbarui pelanggan
     */
    public function save(int $id, string $nama, string $alamat, string $telepon): bool
    {
        if ($id > 0) {
            $stmt = $this->db->prepare(
                "UPDATE pelanggan SET nama = ?, alamat = ?, nomor_telepon = ? WHERE id_pelanggan = ?"
            );
            $stmt->bind_param('sssi', $nama, $alamat, $telepon, $id);
        } else {
            $stmt = $this->db->prepare(
                "INSERT INTO pelanggan (nama, alamat, nomor_telepon) VALUES (?, ?, ?)"
            );
            $stmt->bind_param('sss', $nama, $alamat, $telepon);
        }

        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    /**
     * Cek apakah pelanggan memiliki transaksi
     */
    public function hasTransactions(int $id): bool
    {
        $stmt = $this->db->prepare("SELECT 1 FROM transaksi WHERE id_pelanggan = ? LIMIT 1");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return !empty($res);
    }

    /**
     * Menghapus pelanggan yang belum memiliki transaksi
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM pelanggan
             WHERE id_pelanggan = ?
             AND NOT EXISTS (
                 SELECT 1 FROM transaksi WHERE transaksi.id_pelanggan = pelanggan.id_pelanggan
             )"
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $deleted = $stmt->affected_rows > 0;
        $stmt->close();

        return $deleted;
    }
}
