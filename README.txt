INVENTARISKU - SISTEM INFORMASI MANAJEMEN INVENTARIS
====================================================

TEKNOLOGI
- PHP Native (disarankan PHP 8.0+)
- MySQL / MariaDB
- HTML, CSS, JavaScript
- Chart.js melalui CDN (grafik memerlukan internet)

CARA INSTALASI DI LARAGON
1. Ekstrak folder inventaris_pro ke:
   D:\laragon\www\inventaris_pro
2. Buka Laragon, klik Start All.
3. Buka browser:
   http://localhost/inventaris_pro/install.php
4. Tunggu sampai muncul "Instalasi berhasil".
5. Login melalui:
   http://localhost/inventaris_pro/
6. Akun awal:
   Email    : admin@inventaris.local
   Password : admin123
7. Setelah instalasi berhasil, hapus file install.php dari folder project.
8. Ganti password awal sebelum penggunaan nyata.

KONFIGURASI DATABASE
File: config/config.php
Default Laragon:
DB_HOST = localhost
DB_USER = root
DB_PASS = (kosong)
DB_NAME = db_inventaris

FITUR
- Login/logout admin dengan password hashing dan session.
- Dashboard statistik inventaris.
- CRUD data barang.
- CRUD kategori.
- Pencarian barang.
- Stok masuk dan stok keluar.
- Validasi agar stok tidak negatif.
- Riwayat transaksi stok.
- Layout responsif.

CATATAN
- Sistem ini merupakan starter project lengkap untuk kebutuhan pembelajaran/demonstrasi.
- Sebelum digunakan untuk operasional nyata, lakukan backup database, ganti kredensial awal, aktifkan HTTPS pada server publik, dan uji seluruh alur.
- Tombol Edit/Hapus kategori dan barang menggunakan validasi server-side.
- Penghapusan barang menghapus riwayat transaksi barang tersebut karena relasi ON DELETE CASCADE.

FITUR PROFIL & AKUN
- Buka menu Profil & Akun setelah login.
- Profil dapat mengubah nama, nomor telepon, email, dan password. Password saat ini diperlukan untuk menyimpan perubahan profil.
- Buat akun administrator baru dari panel Buat Akun Administrator. Password minimal 8 karakter.
- Untuk berpindah akun, masukkan password akun tujuan pada tabel Daftar Akun. Data inventaris dipakai bersama oleh semua akun.
- Jika database versi lama sudah ada, jalankan install.php sekali lagi untuk menambahkan kolom nomor_telepon. Instalasi tidak menghapus data yang sudah ada.

KEAMANAN
- Password disimpan menggunakan password_hash.
- Formulir menggunakan token CSRF.
- Hapus install.php setelah pembaruan berhasil.


FITUR VERSI 3
- Pendaftaran akun mandiri; akun langsung aktif dan pengguna otomatis login setelah daftar.
- Kategori awal dan katalog pilihan barang disiapkan otomatis oleh install.php.
- Form tambah barang memiliki pilihan isi cepat dari katalog.
- Stok awal barang otomatis masuk ke riwayat sebagai transaksi stok masuk.

PEMBARUAN DATABASE
1. Backup database db_inventaris terlebih dahulu.
2. Extract folder inventaris_pro ke D:\laragon\www (timpa file project, jangan hapus database).
3. Pastikan MySQL Laragon aktif.
4. Buka http://localhost/inventaris_pro/install.php untuk membuat tabel katalog dan mengisi kategori awal.
5. Setelah berhasil, hapus install.php demi keamanan.
6. Buka http://localhost/inventaris_pro/auth/login.php.

PENDAFTARAN
Klik tautan Daftar sekarang di halaman login. Akun yang dibuat langsung aktif.

KATALOG BARANG VERSI 4
- Katalog pilihan berisi lebih dari 90 contoh barang untuk ATK, elektronik, perabot, kebersihan, keselamatan, jaringan & IT, serta operasional.
- Pilih barang pada form Tambah Barang; nama, kategori, satuan, dan stok minimum terisi otomatis.
- Kode barang dibuat otomatis berdasarkan kategori (contoh ATK-001, ELK-001, IT-001) dan disimpan saat barang didaftarkan.
- Katalog hanya merupakan daftar pilihan/master barang; stok aktual tetap diisi pengguna agar tidak membuat data stok fiktif.
- Jalankan install.php lagi setelah menimpa file project. Script aman dijalankan berulang dan tidak menghapus data barang/akun yang sudah ada.


PERBAIKAN V4.1: Kategori dan katalog barang kini otomatis di-seed saat halaman Tambah Barang dibuka. Jika dropdown kategori kosong, refresh halaman setelah memastikan MySQL aktif. Data yang sudah ada tidak dihapus dan seed tidak membuat duplikat.
