<?php
/**
 * Fresh Laundry POS - Model Kasir
 */

require_once __DIR__ . '/../core/Model.php';

class Kasir extends Model
{
    /**
     * Autentikasi kasir berdasarkan username dan password
     * Mendukung upgrade otomatis dari plaintext password ke bcrypt hash
     */
    public function login(string $username, string $password): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT id_kasir, username, password FROM kasir WHERE username = ? LIMIT 1"
        );
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $kasir = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$kasir) {
            return null;
        }

        $storedPassword = $kasir['password'];
        $isValid = false;

        // 1. Cek apakah password tersimpan sudah berbentuk hash bcrypt
        if (str_starts_with($storedPassword, '$2y$') || str_starts_with($storedPassword, '$2a$')) {
            $isValid = password_verify($password, $storedPassword);
        } else {
            // 2. Jika password masih plaintext
            if ($password === $storedPassword) {
                $isValid = true;
                // Upgrade otomatis ke hash bcrypt agar database lebih aman
                $newHash = password_hash($password, PASSWORD_BCRYPT);
                $upStmt = $this->db->prepare("UPDATE kasir SET password = ? WHERE id_kasir = ?");
                $upStmt->bind_param("si", $newHash, $kasir['id_kasir']);
                $upStmt->execute();
                $upStmt->close();
            }
        }

        if ($isValid) {
            return [
                'id_kasir' => (int) $kasir['id_kasir'],
                'username' => $kasir['username'],
            ];
        }

        return null;
    }

    /**
     * Mengambil data kasir berdasarkan ID
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT id_kasir, username FROM kasir WHERE id_kasir = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $res ?: null;
    }
}
