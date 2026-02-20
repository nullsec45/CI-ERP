# Inventaris Barang App - CodeIgniter 3

Aplikasi manajemen inventaris barang sederhana yang dibangun menggunakan **CodeIgniter 3**, **MySQL**, dan **SB Admin 2 Dashboard Template**. Fitur utama meliputi login sistem, CRUD produk dengan relasi kategori, integrasi DataTables, dan konfirmasi aksi menggunakan SweetAlert2.

## 🚀 Fitur Utama
* **Authentication**: Login dan Logout sistem yang aman.
* **Dashboard**: Ringkasan data (Total harga barang per kategori).
* **CRUD Produk**: Tambah, Lihat, Edit, dan Hapus data produk.
* **Relasi Database**: Produk terhubung secara dinamis dengan tabel kategori.
* **AJAX Delete**: Penghapusan data tanpa reload halaman.
* **UI/UX**: Menggunakan Bootstrap 4 (SB Admin 2) dan SweetAlert2 untuk notifikasi yang modern.

## 🛠️ Prasyarat (Prerequisites)
Pastikan lingkungan pengembangan Anda memenuhi kriteria berikut:
* PHP versi 7.4 atau lebih baru.
* MySQL / MariaDB.
* Web Server (XAMPP / Laragon / Apache).

## 📥 Instalasi

1.  **Clone atau Download Project**
    Simpan folder project di direktori `htdocs` (XAMPP) atau `www` (WampServer).

2.  **Konfigurasi Database**
    * Buka phpMyAdmin.
    * Buat database baru dengan nama (misal: `db_inventaris`).
    * Import file SQL yang berada di:
        > ⚠️ **NOTE:** File database (`.sql`) terletak di folder: `public/assets/db/`

3.  **Pengaturan Koneksi Database**
    Buka file `application/config/database.php` dan sesuaikan dengan pengaturan server Anda:
    ```php
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'db_inventaris',
    ```

4.  **Pengaturan Base URL**
    Buka file `application/config/config.php` dan sesuaikan `base_url`:
    ```php
    $config['base_url'] = 'http://localhost/nama_folder_project_kamu/';
    ```

## 🔐 Informasi Login
Gunakan kredensial berikut untuk masuk ke sistem:

| Level | Username | Password |
| :--- | :--- | :--- |
| **Administrator** | `admin` | `admin1234` |

## 📁 Struktur Folder Penting
* `application/controllers/` - Logika kontroler (Auth, Product, Home).
* `application/models/` - Logika database (M_Auth, M_Product).
* `application/views/` - Tampilan antarmuka (Login, Dashboard, Form).
* `public/assets/` - Asset statis (CSS, JS, Images, & Database).

## 📜 Lisensi
Project ini dibuat untuk tujuan pembelajaran. Silakan dikembangkan lebih lanjut sesuai kebutuhan.