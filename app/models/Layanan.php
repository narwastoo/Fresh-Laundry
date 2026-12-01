<?php
/**
 * Fresh Laundry POS - Model Layanan
 */

require_once __DIR__ . '/../core/Model.php';

class Layanan extends Model
{
    /**
     * Mengambil seluruh data layanan
     */
    public function getAll(): array
    {
        $res = $this->db->query("SELECT * FROM layanan ORDER BY id_layanan ASC");
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Mengambil data layanan berdasarkan ID
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM layanan WHERE id_layanan = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $data ?: null;
    }

    /**
     * Menyimpan perubahan atau menambah layanan baru
     */
    public function save(int $id, string $nama, float $harga, int $durasi): bool
    {
        if ($id > 0) {
            $stmt = $this->db->prepare(
                "UPDATE layanan SET nama_layanan = ?, harga_per_kg = ?, durasi_jam = ? WHERE id_layanan = ?"
            );
            $stmt->bind_param("sdii", $nama, $harga, $durasi, $id);
        } else {
            $stmt = $this->db->prepare(
                "INSERT INTO layanan (nama_layanan, harga_per_kg, durasi_jam) VALUES (?, ?, ?)"
            );
            $stmt->bind_param("sdi", $nama, $harga, $durasi);
        }

        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    /**
     * Menghapus layanan (hanya jika belum ada transaksi)
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM layanan WHERE id_layanan = ? AND NOT EXISTS (
                SELECT 1 FROM transaksi WHERE transaksi.id_layanan = layanan.id_layanan
            )"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $deleted = $stmt->affected_rows > 0;
        $stmt->close();

        return $deleted;
    }

    /**
     * Format label durasi layanan
     */
    public static function formatDurasi(int $jam): string
    {
        if ($jam <= 0) {
            return 'Cuci & kering sendiri (0 jam)';
        }
        if ($jam % 24 === 0) {
            $hari = $jam / 24;
            return "Selesai ± {$hari} hari ({$jam} jam)";
        }
        return "Selesai ± {$jam} jam";
    }
}
