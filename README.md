# SIMA (Sistem Informasi Kegiatan Mahasiswa)

## 1. Deskripsi Aplikasi
SIMA merupakan aplikasi berbasis web yang digunakan untuk mengelola dan menampilkan informasi kegiatan mahasiswa. Aplikasi ini memudahkan admin dalam mengelola data kegiatan serta membantu pengunjung memperoleh informasi kegiatan mahasiswa.

## 2. Fitur Aplikasi
- Login dan Logout Admin.
- Dashboard Admin.
- Menampilkan data kegiatan mahasiswa.
- Menambahkan kegiatan.
- Mengedit data kegiatan.
- Menghapus data kegiatan.
- Upload foto kegiatan.
- Halaman pengunjung untuk melihat informasi kegiatan tanpa login.

## 3. Teknologi yang Digunakan
- PHP
- CodeIgniter 3
- MySQL
- HTML
- CSS
- Bootstrap 5
- XAMPP

## 4. Cara Menjalankan Aplikasi
1. Install dan jalankan XAMPP.
2. Aktifkan Apache dan MySQL.
3. Letakkan folder SIMA di dalam `htdocs`.
4. Import database `sima_db.sql` melalui phpMyAdmin atau CMD.
5. Sesuaikan konfigurasi database pada `application/config/database.php`.
6. Buka aplikasi melalui browser.

## 5. Alamat Aplikasi
Halaman Admin: http://localhost/sima/index.php/auth/login

Halaman Pengunjung: http://localhost/sima/index.php/pengunjung

## 6. Database
Nama database: `sima_db`

Tabel utama:
- admin
- kegiatan

## 7. Pengembang
Nama Aplikasi: SIMA  
Sistem Informasi Kegiatan Mahasiswa
