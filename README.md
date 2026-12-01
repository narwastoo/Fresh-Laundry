# Fresh Laundry POS - Sistem Kasir Laundry

Fresh Laundry POS dirancang untuk membantu proses operasional usaha laundry, mulai dari pengelolaan pelanggan, pencatatan transaksi, pengaturan layanan, hingga rekapitulasi pendapatan. Aplikasi dapat dijalankan secara lokal menggunakan **XAMPP (Apache dan MySQL)**.

---


## Fitur Utama

### 1. Autentikasi Kasir
- Sistem autentikasi dengan satu role, yaitu kasir.
- Mendukung verifikasi password lama dan auto-upgrade ke hashing bcrypt menggunakan password_hash.
- Session guard dan proteksi halaman.

### 2. Beranda dan Statistik
- Sapaan kontekstual berdasarkan waktu (Pagi, Siang, Sore, dan Malam).
- Tiga kartu statistik: Total Pelanggan, Transaksi Hari Ini, dan Pendapatan Hari Ini.
- Tabel lima transaksi terbaru dengan tombol cetak nota.
- Informasi tarif dan durasi layanan laundry kiloan.

### 3. Manajemen Pelanggan
- Tambah, edit, dan hapus data pelanggan melalui modal interaktif.
- Pencarian berdasarkan nama atau nomor telepon.
- Pagination tabel data pelanggan.
- Proteksi integritas data agar pelanggan yang memiliki riwayat transaksi tidak dihapus sembarangan.

### 4. Transaksi Baru
- Autocomplete pencarian pelanggan berdasarkan nama atau nomor telepon.
- Tombol cepat untuk menambahkan pelanggan baru.
- Pemilihan jenis layanan laundry kiloan.
- Input berat pakaian dalam satuan kilogram, termasuk nilai desimal.
- Kalkulasi total pembayaran secara otomatis dan real-time.
- Estimasi penyelesaian berdasarkan durasi layanan (0 jam untuk cuci langsung, 24 jam / 48 jam untuk estimasi tanggal).
- Pemilihan metode pembayaran Tunai atau QRIS.
- Penomoran nota otomatis dengan format FLDDMMYY-NNN.

### 5. Riwayat Transaksi
- Menampilkan seluruh riwayat transaksi laundry kiloan.
- Pencarian berdasarkan nomor nota atau nama pelanggan.
- Fitur cetak nota dan hapus transaksi dengan dialog konfirmasi.
- Pagination data transaksi.

### 6. Manajemen Layanan
- Pengaturan tarif harga per kilogram.
- Pengaturan durasi pengerjaan layanan.
- Edit tarif dan durasi melalui modal interaktif.

### 7. Rekapitulasi Pendapatan
- Tiga periode laporan: Harian, Bulanan, dan Tahunan.
- Informasi jumlah transaksi dan total pendapatan.
- Rincian pembayaran berdasarkan metode QRIS dan Tunai.
- Tabel detail transaksi lunas pada periode terpilih.
- Fitur cetak laporan menggunakan window.print().

### 8. Cetak Nota
- Desain nota pembayaran thermal 80 mm.
- Tampilan sederhana dan siap dicetak menggunakan printer kasir.

---

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.5 Native | Backend aplikasi |
| MySQL | Database |
| HTML5 | Struktur halaman |
| CSS3 | Tampilan dan desain antarmuka |
| JavaScript | Interaktivitas aplikasi |
| Bootstrap 5 | Komponen antarmuka |
| MySQLi | Koneksi dan pengelolaan database |
| Apache | Web server melalui XAMPP |
| Git & GitHub | Version control dan kolaborasi |

---

## Struktur Direktori MVC

```text
laundrypos/
├── app/
│   ├── core/                  : Komponen Inti Arsitektur MVC
│   │   ├── App.php            : Front Controller & URL Router
│   │   ├── Controller.php     : Base Controller (view & model loader)
│   │   ├── Model.php          : Base Model (koneksi MySQLi)
│   │   ├── Database.php       : Singleton Connection Wrapper
│   │   └── Auth.php           : Session & Authentication Guard
│   ├── models/                : Layer Model (OOP & Query MySQLi)
│   │   ├── Kasir.php          : Autentikasi kasir & hashing password
│   │   ├── Pelanggan.php      : CRUD & pagination pelanggan
│   │   ├── Layanan.php        : CRUD tarif layanan laundry
│   │   └── Transaksi.php      : Transaksi, nota, rekapitulasi
│   ├── controllers/           : Layer Controller (Alur Request)
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── PelangganController.php
│   │   ├── TransaksiController.php
│   │   ├── LayananController.php
│   │   ├── RekapController.php
│   │   └── NotaController.php
│   └── views/                 : Layer View (Tampilan HTML / Bootstrap 5)
│       ├── templates/         : Header, Sidebar, Footer layout
│       ├── auth/              : Form login kasir
│       ├── dashboard/         : Dashboard & stat cards
│       ├── pelanggan/         : Tabel CRUD pelanggan & modal
│       ├── transaksi/         : Form transaksi baru & riwayat
│       ├── layanan/           : Pengaturan layanan & tarif
│       ├── rekap/             : Rekap harian, bulanan, tahunan
│       └── nota/              : Template cetak nota pembayaran
├── assets/                    : CSS Custom & JavaScript
│   ├── css/style.css          : Tema warna Royal Blue Fresh Laundry
│   └── js/script.js           : Interaktivitas UI
├── config/                    : Konfigurasi Sistem
│   ├── config.php             : BASE_URL, DB constant, Autoloader, helper
│   ├── database.php           : Bridge koneksi DB
│   └── functions.php          : Helper fungsi kompatibilitas
├── public/                    : Public Web Root
│   ├── index.php              : Front Controller Public
│   └── .htaccess              : Clean URL Rewrite
├── legacy_native/             : Cadangan kode native asli
├── _archive_laravel/          : Arsip eksplorasi dependensi
├── index.php                  : Front Controller Root (XAMPP Direct)
├── .htaccess                  : Clean URL Rewrite Root
└── README.md
```

---

## Persyaratan Sistem

- XAMPP (Apache dengan mod_rewrite aktif, MySQL, dan PHP 8.5 Native)
- Browser modern (Chrome, Edge, Firefox, atau lainnya)
- Git (opsional, jika mengunduh menggunakan git clone)

---

## Cara Download Project

### Cara 1: Download ZIP (Langsung dari GitHub)
1. Buka halaman repository **Fresh Laundry POS** di GitHub.
2. Klik tombol **Code** di bagian kanan atas daftar file, lalu pilih **Download ZIP**.
3. Ekstrak file ZIP hasil unduhan.
4. Jika nama folder hasil ekstrak masih memiliki akhiran nama branch (misalnya **laundrypos-main**), ubah nama folder tersebut menjadi **laundrypos**.
5. Pindahkan folder **laundrypos** ke dalam folder **htdocs** di direktori XAMPP kamu, sehingga lokasinya menjadi:
   C:\xampp\htdocs\laundrypos

### Cara 2: Download via Terminal (Git Clone)
1. Buka Command Prompt, PowerShell, atau Git Bash.
2. Masuk ke folder **htdocs** XAMPP lalu jalankan perintah berikut:
   ```bash
   cd C:\xampp\htdocs
   git clone <url-repository> laundrypos
   ```
3. Pastikan folder proyek berada di C:\xampp\htdocs\laundrypos.

---

## Cara Menjalankan Aplikasi di XAMPP

1. Buka **XAMPP Control Panel**, lalu klik **Start** pada modul **Apache** dan **MySQL**.
2. Pastikan database **laundrypos** sudah tersedia di MySQL (lihat bagian [Konfigurasi Database](#konfigurasi-database)).
3. Buka browser dan akses aplikasi melalui salah satu URL berikut:
   - Akses langsung root: http://localhost/laundrypos/
   - Akses via folder public: http://localhost/laundrypos/public/

---

## Konfigurasi Database

1. Buka http://localhost/phpmyadmin/ melalui browser.
2. Buat database baru dengan nama **laundrypos** (jika belum ada), lalu impor file SQL proyek apabila tersedia di repository.
3. Sesuaikan pengaturan koneksi pada file config/config.php bila diperlukan. Pengaturan default-nya adalah:

| Parameter | Nilai Default |
|---|---|
| Host | 127.0.0.1 (atau localhost) |
| Port | 3306 |
| Username | root |
| Password | *(kosong)* |
| Database | laundrypos |

---

## Login Aplikasi

1. Buka halaman login melalui http://localhost/laundrypos/.
2. Masuk menggunakan akun kasir default yang tersimpan pada tabel kasir:
   - Username: **kasir01**
   - Password: **password**
3. Sistem secara otomatis memverifikasi password serta menjaga akses halaman menggunakan session guard.
