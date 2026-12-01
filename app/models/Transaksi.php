<?php
/**
 * Fresh Laundry POS - Model Transaksi
 */

require_once __DIR__ . '/../core/Model.php';

class Transaksi extends Model
{
    /**
     * Mengambil ringkasan dashboard (transaksi hari ini & pendapatan lunas hari ini)
     */
    public function getDashboardSummary(): array
    {
        $today = date("Y-m-d");

        // 1. Total transaksi hari ini
        $stmt = $this->db->prepare("SELECT COUNT(*) AS jumlah FROM transaksi WHERE DATE(tanggal_transaksi) = ?");
        $stmt->bind_param("s", $today);
        $stmt->execute();
        $count = (int) ($stmt->get_result()->fetch_assoc()["jumlah"] ?? 0);
        $stmt->close();

        // 2. Total pendapatan transaksi lunas hari ini
        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(total_pembayaran), 0) AS total
             FROM transaksi
             WHERE DATE(tanggal_transaksi) = ?
               AND status_pembayaran = 'Lunas'"
        );
        $stmt->bind_param("s", $today);
        $stmt->execute();
        $income = (float) ($stmt->get_result()->fetch_assoc()["total"] ?? 0);
        $stmt->close();

        return [
            "jumlah" => $count,
            "total"  => $income
        ];
    }

    /**
     * Mengambil transaksi terbaru (default: 5)
     */
    public function getRecent(int $limit = 5): array
    {
        $limit = max(1, min($limit, 50));

        $sql = "SELECT t.*, p.nama, l.nama_layanan
                FROM transaksi t
                JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
                JOIN layanan l ON t.id_layanan = l.id_layanan
                ORDER BY t.tanggal_transaksi DESC, t.id_transaksi DESC
                LIMIT {$limit}";

        $res = $this->db->query($sql);
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    /**
     * Generate nomor nota unik dengan format FLDDMMYY-NNN
     */
    public function generateNomorNota(): string
    {
        $prefix  = 'FL' . date('dmy');
        $pattern = $prefix . '-%';

        $stmt = $this->db->prepare(
            "SELECT MAX(CAST(SUBSTRING_INDEX(nomor_nota, '-', -1) AS UNSIGNED)) AS urutan
             FROM transaksi
             WHERE nomor_nota LIKE ?"
        );
        $stmt->bind_param('s', $pattern);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $urutan = (int) ($res['urutan'] ?? 0) + 1;
        return $prefix . '-' . str_pad((string) $urutan, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Menyimpan transaksi baru ke database
     */
    public function create(array $data): int|false
    {
        $stmt = $this->db->prepare(
            "INSERT INTO transaksi (
                nomor_nota, id_kasir, id_pelanggan, id_layanan,
                berat_pakaian, harga_per_kg, total_pembayaran,
                metode_pembayaran, status_pembayaran, status_pengerjaan,
                tanggal_transaksi, estimasi_selesai
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "siiidddsssss",
            $data['nomor_nota'],
            $data['id_kasir'],
            $data['id_pelanggan'],
            $data['id_layanan'],
            $data['berat_pakaian'],
            $data['harga_per_kg'],
            $data['total_pembayaran'],
            $data['metode_pembayaran'],
            $data['status_pembayaran'],
            $data['status_pengerjaan'],
            $data['tanggal_transaksi'],
            $data['estimasi_selesai']
        );

        $success = $stmt->execute();
        $insertId = $success ? $this->db->insert_id : false;
        $stmt->close();

        return $insertId;
    }

    /**
     * Menghitung total data riwayat transaksi berdasarkan pencarian
     */
    public function countAll(string $keyword = ''): int
    {
        $q = '%' . trim($keyword) . '%';
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) AS total
             FROM transaksi t
             JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
             WHERE t.nomor_nota LIKE ? OR p.nama LIKE ? OR p.nomor_telepon LIKE ?"
        );
        $stmt->bind_param('sss', $q, $q, $q);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return (int) ($res['total'] ?? 0);
    }

    /**
     * Mengambil daftar riwayat transaksi dengan search & pagination
     */
    public function getAll(string $keyword = '', int $limit = 15, int $offset = 0): array
    {
        $q = '%' . trim($keyword) . '%';
        $limit  = max(1, min($limit, 100));
        $offset = max(0, $offset);

        $stmt = $this->db->prepare(
            "SELECT t.*, p.nama, p.nomor_telepon, l.nama_layanan
             FROM transaksi t
             JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
             JOIN layanan l ON t.id_layanan = l.id_layanan
             WHERE t.nomor_nota LIKE ? OR p.nama LIKE ? OR p.nomor_telepon LIKE ?
             ORDER BY t.tanggal_transaksi DESC, t.id_transaksi DESC
             LIMIT ? OFFSET ?"
        );
        $stmt->bind_param('sssii', $q, $q, $q, $limit, $offset);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $rows;
    }

    /**
     * Mengambil satu data transaksi lengkap untuk cetak nota
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT t.*, p.nama, p.alamat, p.nomor_telepon, l.nama_layanan, k.username
             FROM transaksi t
             JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
             JOIN layanan l ON t.id_layanan = l.id_layanan
             JOIN kasir k ON t.id_kasir = k.id_kasir
             WHERE t.id_transaksi = ? LIMIT 1"
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $data ?: null;
    }

    /**
     * Menghapus transaksi
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM transaksi WHERE id_transaksi = ?");
        $stmt->bind_param('i', $id);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    /**
     * Mengambil laporan pendapatan berdasarkan rentang waktu
     */
    public function getReport(string $startDateTime, string $endDateTime): array
    {
        $stmt = $this->db->prepare(
            "SELECT 
                COUNT(*) AS total_trx,
                COALESCE(SUM(total_pembayaran), 0) AS total_pendapatan,
                COUNT(CASE WHEN UPPER(TRIM(metode_pembayaran)) IN ('QRIS', 'QRISS') THEN 1 END) AS qris_count,
                COALESCE(SUM(CASE WHEN UPPER(TRIM(metode_pembayaran)) IN ('QRIS', 'QRISS') THEN total_pembayaran ELSE 0 END), 0) AS qris_total,
                COUNT(CASE WHEN UPPER(TRIM(metode_pembayaran)) = 'TUNAI' THEN 1 END) AS tunai_count,
                COALESCE(SUM(CASE WHEN UPPER(TRIM(metode_pembayaran)) = 'TUNAI' THEN total_pembayaran ELSE 0 END), 0) AS tunai_total
            FROM transaksi
            WHERE tanggal_transaksi >= ?
              AND tanggal_transaksi <= ?
              AND LOWER(TRIM(status_pembayaran)) = 'lunas'"
        );
        $stmt->bind_param("ss", $startDateTime, $endDateTime);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $qrisCount  = (int) ($row['qris_count'] ?? 0);
        $qrisTotal  = (float) ($row['qris_total'] ?? 0.0);
        $tunaiCount = (int) ($row['tunai_count'] ?? 0);
        $tunaiTotal = (float) ($row['tunai_total'] ?? 0.0);

        // Jumlah dan total merupakan penjumlahan eksak dari kedua metode
        $totalTrx   = $qrisCount + $tunaiCount;
        $totalUang  = $qrisTotal + $tunaiTotal;

        return [
            'total_trx'        => $totalTrx,
            'total_pendapatan' => $totalUang,
            'qris_count'       => $qrisCount,
            'qris_total'       => $qrisTotal,
            'tunai_count'      => $tunaiCount,
            'tunai_total'      => $tunaiTotal,
            'jumlah'           => $totalTrx,
            'total'            => $totalUang,
            'methods'          => [
                'QRIS'  => ['jumlah' => $qrisCount, 'total' => $qrisTotal],
                'QRISS' => ['jumlah' => $qrisCount, 'total' => $qrisTotal],
                'Tunai' => ['jumlah' => $tunaiCount, 'total' => $tunaiTotal]
            ],
            'details'          => []
        ];
    }

    /**
     * Mengambil daftar rincian transaksi untuk laporan rekapitulasi / export Excel
     */
    public function getReportTransactions(string $startDateTime, string $endDateTime): array
    {
        $stmt = $this->db->prepare(
            "SELECT 
                t.id_transaksi,
                t.nomor_nota,
                t.tanggal_transaksi,
                p.nama AS nama_pelanggan,
                l.nama_layanan AS jenis_layanan,
                t.berat_pakaian,
                t.harga_per_kg,
                t.total_pembayaran,
                t.metode_pembayaran
             FROM transaksi t
             JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
             JOIN layanan l ON t.id_layanan = l.id_layanan
             WHERE t.tanggal_transaksi >= ?
               AND t.tanggal_transaksi <= ?
               AND LOWER(TRIM(t.status_pembayaran)) = 'lunas'
             ORDER BY t.tanggal_transaksi ASC, t.id_transaksi ASC"
        );
        $stmt->bind_param("ss", $startDateTime, $endDateTime);
        $stmt->execute();
        $res = $stmt->get_result();
        $data = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();

        return $data;
    }

    /**
     * Mengambil rekap breakdown bulanan untuk laporan tahunan
     */
    public function getMonthlyBreakdown(int $year): array
    {
        $stmt = $this->db->prepare(
            "SELECT MONTH(tanggal_transaksi) as bulan, COUNT(*) as jumlah, COALESCE(SUM(total_pembayaran), 0) as total
             FROM transaksi
             WHERE YEAR(tanggal_transaksi) = ?
               AND status_pembayaran = 'Lunas'
             GROUP BY MONTH(tanggal_transaksi)
             ORDER BY MONTH(tanggal_transaksi) ASC"
        );
        $stmt->bind_param("i", $year);
        $stmt->execute();
        $res = $stmt->get_result();

        $breakdown = [];
        while ($row = $res->fetch_assoc()) {
            $breakdown[(int) $row['bulan']] = [
                'jumlah' => (int) $row['jumlah'],
                'total'  => (float) $row['total']
            ];
        }
        $stmt->close();

        return $breakdown;
    }
}
