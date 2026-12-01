# 🧺 Fresh Laundry POS — Sistem Kasir Laundry Kiloan

Aplikasi kasir laundry kiloan berbasis web modern yang dibangun menggunakan **PHP 8.5 Native** dengan pendekatan **Object-Oriented Programming (OOP)** dan arsitektur **Model-View-Controller (MVC)** murni tanpa dependensi framework eksternal, sehingga dapat langsung dijalankan pada **XAMPP (Apache + MySQL)** secara mandiri.

---

## 🚀 Fitur Utama

1. **Autentikasi Kasir:**
   - Single-role kasir yang aman.
   - Mendukung verifikasi password lama dan auto-upgrade otomatis ke hashing bcrypt (`password_hash`).
   - Session guard dan proteksi halaman.
2. **Beranda & Statistik:**
   - Sapaan kontekstual waktu (Pagi/Siang/Sore/Malam).
   - 3 Kartu statistik ringkas: **Total Pelanggan**, **Transaksi Hari Ini**, dan **Pendapatan Hari Ini**.
   - Tabel 5 transaksi terbaru dengan tombol cetak nota cepat.
   - Daftar tarif dan durasi layanan laundry kiloan.
3. **Manajemen Pelanggan:**
   - Tambah, edit, dan hapus pelanggan melalui modal interaktif.
   - Pencarian real-time berdasarkan nama atau nomor telepon.
   - Pagination tabel data pelanggan.
   - Proteksi integritas data: pelanggan yang memiliki riwayat transaksi tidak dapat dihapus sembarangan.
4. **Transaksi Baru:**
   - Autocomplete pencarian nama/telepon pelanggan dengan tombol cepat tambah pelanggan baru.
   - Pemilihan kartu jenis layanan laundry kiloan.
   - Input berat pakaian (desimal) dengan kalkulasi total otomatis secara real-time.
   - Estimasi selesai dihitung otomatis berdasarkan durasi layanan (0 jam = cuci langsung, 24 jam / 48 jam = estimasi tanggal).
   - Pemilihan metode pembayaran (Tunai / QRIS).
   - Penomoran nota otomatis berformat `FLDDMMYY-NNN`.
5. **Riwayat Transaksi:**
   - Daftar seluruh riwayat transaksi kiloan.
   - Pencarian berdasarkan nomor nota atau nama pelanggan.
   - Tombol aksi sejajar horizontal: **Nota** (cetak) dan **Hapus** (dengan dialog konfirmasi).
   - Pagination data transaksi.
6. **Manajemen Layanan:**
   - Pengaturan tarif harga per kg dan durasi pengerjaan.
   - Edit tarif langsung dari modal.
7. **Rekapitulasi (Laporan Pendapatan):**
   - 3 periode laporan: **Harian**, **Bulanan**, dan **Tahunan**.
   - Rincian jumlah transaksi dan total pendapatan per metode pembayaran (**QRIS** dan **Tunai**).
   - Tabel detail transaksi lunas pada periode terpilih.
   - Tombol cetak laporan ramah printer (`window.print()`).
8. **Cetak Nota:**
   - Desain nota pembayaran thermal 80mm yang bersih dan siap cetak langsung ke printer kasir.

---

## 📁 Struktur Direktori MVC

```
laundrypos/
│
├── app/
│   ├── core/                  ← Komponen Inti Arsitektur MVC
│   │   ├── App.php            ← Front Controller & URL Router
│   │   ├── Controller.php     ← Base Controller (view & model loader)
│   │   ├── Model.php          ← Base Model (koneksi MySQLi)
│   │   ├── Database.php       ← Singleton Connection Wrapper
│   │   └── Auth.php           ← Session & Authentication Guard
│   │
│   ├── models/                ← Layer Model (OOP & Query MySQLi)
│   │   ├── Kasir.php          ← Autentikasi kasir & hashing password
│   │   ├── Pelanggan.php      ← CRUD & pagination pelanggan
│   │   ├── Layanan.php        ← CRUD tarif layanan laundry
│   │   └── Transaksi.php      ← Transaksi, nota, rekapitulasi
│   │
│   ├── controllers/           ← Layer Controller (Alur Request)
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── PelangganController.php
│   │   ├── TransaksiController.php
│   │   ├── LayananController.php
│   │   ├── RekapController.php
│   │   └── NotaController.php
│   │
│   └── views/                 ← Layer View (Tampilan HTML / Bootstrap 5)
│       ├── templates/         ← Header, Sidebar, Footer layout
│       ├── auth/              ← Form login kasir
│       ├── dashboard/         ← Dashboard & stat cards
│       ├── pelanggan/         ← Tabel CRUD pelanggan & modal
│       ├── transaksi/         ← Form transaksi baru & riwayat
│       ├── layanan/           ← Pengaturan layanan & tarif
│       ├── rekap/             ← Rekap harian, bulanan, tahunan
│       └── nota/              ← Template cetak nota pembayaran
│
├── assets/                    ← CSS Custom & JavaScript
│   ├── css/style.css          ← Tema warna Royal Blue Fresh Laundry
│   └── js/script.js           ← Interaktivitas UI
│
├── config/                    ← Konfigurasi Sistem
│   ├── config.php             ← BASE_URL, DB constant, Autoloader, helper
│   ├── database.php           ← Bridge koneksi DB
│   └── functions.php          ← Helper fungsi kompatibilitas
│
├── public/                    ← Public Web Root
│   ├── index.php              ← Front Controller Public
│   └── .htaccess              ← Clean URL Rewrite
│
├── legacy_native/             ← Cadangan kode native asli
├── _archive_laravel/          ← Arsip eksplorasi dependensi
├── index.php                  ← Front Controller Root (XAMPP Direct)
├── .htaccess                  ← Clean URL Rewrite Root
└── README.md
```

---

## ⚙️ Cara Menjalankan Aplikasi di XAMPP

1. **Pastikan Apache dan MySQL Berjalan di XAMPP:**
   - Buka XAMPP Control Panel.
   - Klik **Start** pada modul **Apache** dan **MySQL**.

2. **Database:**
   - Gunakan database `laundrypos` yang sudah ada di MySQL.
   - Konfigurasi default (pada `config/config.php`):
     - Host: `127.0.0.1` (atau `localhost`)
     - Port: `3306`
     - Username: `root`
     - Password: *(kosong)*
     - Database: `laundrypos`

3. **Buka Aplikasi Melalui Browser:**
   Anda dapat mengakses aplikasi melalui salah satu URL berikut:
   - Akses langsung root:  
     `http://localhost/laundrypos/`
   - Akses via folder public:  
     `http://localhost/laundrypos/public/`

4. **Login Kasir:**
   - Gunakan username dan password kasir yang tersimpan pada tabel `kasir` (misalnya: `kasir01`).
   - Sistem secara otomatis akan memverifikasi password dan mengamankan akun kasir.
