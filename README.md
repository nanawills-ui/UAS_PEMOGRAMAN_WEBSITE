# UAS Pemrograman Website — Inventaris Pro

Aplikasi web **manajemen inventaris barang** yang dibuat dengan **PHP** sebagai Tugas UAS mata kuliah Pemrograman Website. Aplikasi ini membantu mencatat data barang, mengelompokkannya ke dalam kategori, memantau stok, dan melihat riwayat perubahan, dengan akses yang dibatasi lewat sistem login.

---

## Daftar Isi

1. [Fitur Utama](#fitur-utama)
2. [Teknologi yang Digunakan](#teknologi-yang-digunakan)
3. [Struktur Project](#struktur-project)
4. [Penjelasan Folder dan File](#penjelasan-folder-dan-file)
5. [Alur Aplikasi](#alur-aplikasi)
6. [Cara Instalasi dan Menjalankan](#cara-instalasi-dan-menjalankan)
7. [Catatan Keamanan](#catatan-keamanan)
8. [Tim Pengembang](#tim-pengembang)

---

## Fitur Utama

| Fitur | Keterangan | Halaman |
|---|---|---|
| Autentikasi | Registrasi akun, login, dan logout pengguna | `auth/` |
| Dashboard | Ringkasan data inventaris setelah login | `pages/dashboard.php` |
| Manajemen Barang | Menampilkan, menambah, mengubah, dan menghapus data barang | `pages/barang.php`, `barang_form.php`, `barang_hapus.php` |
| Manajemen Kategori | Mengelompokkan barang berdasarkan kategori | `pages/kategori.php` |
| Manajemen Stok | Memantau dan memperbarui jumlah stok barang | `pages/stok.php` |
| Riwayat | Catatan riwayat aktivitas atau perubahan inventaris | `pages/riwayat.php` |
| Profil | Melihat dan mengelola data akun pengguna | `pages/profil.php` |

---

## Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| Bahasa pemrograman | PHP |
| Basis data | MySQL / MariaDB |
| Tampilan | HTML, CSS (`assets/css/style.css`) |
| Interaksi sisi klien | JavaScript (`assets/js/app.js`) |
| Server lokal | [Laragon](https://laragon.org/) (Apache + MySQL + PHP) |
| Version control | Git dan GitHub |

---

## Struktur Project

```
inventaris_pro/
│
├── index.php                  # Titik masuk aplikasi
├── install.php                # Penyiapan awal aplikasi (database)
├── README.md                  # Dokumentasi project (file ini)
├── README.txt                 # Catatan singkat project
│
├── assets/                    # Berkas statis (tampilan)
│   ├── css/
│   │   └── style.css          # Gaya tampilan seluruh halaman
│   └── js/
│       └── app.js             # Skrip JavaScript aplikasi
│
├── auth/                      # Modul autentikasi pengguna
│   ├── login.php              # Halaman form login
│   ├── proses_login.php       # Proses verifikasi login
│   ├── register.php           # Halaman registrasi akun
│   └── logout.php             # Proses keluar (logout)
│
├── config/                    # Konfigurasi aplikasi
│   ├── config.php             # Pengaturan umum aplikasi
│   └── database.php           # Pengaturan koneksi database
│
├── includes/                  # Komponen yang dipakai bersama
│   ├── bootstrap.php          # Inisialisasi awal yang dimuat tiap halaman
│   ├── ensure_catalog.php     # Memastikan data katalog/kategori dasar tersedia
│   ├── header.php             # Bagian atas halaman (navigasi)
│   └── footer.php             # Bagian bawah halaman
│
└── pages/                     # Halaman utama setelah login
    ├── dashboard.php          # Dashboard ringkasan
    ├── barang.php             # Daftar barang
    ├── barang_form.php        # Form tambah / ubah barang
    ├── barang_hapus.php       # Proses hapus barang
    ├── kategori.php           # Pengelolaan kategori
    ├── stok.php               # Pengelolaan stok
    ├── riwayat.php            # Riwayat aktivitas
    └── profil.php             # Profil pengguna
```

---

## Penjelasan Folder dan File

### Root

| File | Fungsi |
|---|---|
| `index.php` | Pintu masuk aplikasi. Mengarahkan pengguna ke halaman login atau dashboard. |
| `install.php` | Menyiapkan kebutuhan awal aplikasi, seperti pembuatan database dan tabel, dijalankan sekali saat pertama kali instalasi. |

### `assets/` — Berkas Statis

| File | Fungsi |
|---|---|
| `css/style.css` | Mengatur warna, tata letak, dan gaya komponen di seluruh halaman. |
| `js/app.js` | Menangani interaksi di sisi pengguna, misalnya konfirmasi dan perilaku elemen halaman. |

### `auth/` — Autentikasi

| File | Fungsi |
|---|---|
| `register.php` | Form pendaftaran akun baru. |
| `login.php` | Form masuk ke aplikasi. |
| `proses_login.php` | Memeriksa data login dan memulai sesi pengguna. |
| `logout.php` | Mengakhiri sesi dan mengembalikan pengguna ke halaman login. |

### `config/` — Konfigurasi

| File | Fungsi |
|---|---|
| `config.php` | Pengaturan umum aplikasi. |
| `database.php` | Parameter koneksi ke database (host, user, password, nama database). **Sesuaikan dengan lingkungan masing-masing.** |

### `includes/` — Komponen Bersama

| File | Fungsi |
|---|---|
| `bootstrap.php` | Dimuat di awal halaman untuk menyiapkan hal-hal dasar yang dibutuhkan aplikasi. |
| `ensure_catalog.php` | Memastikan data katalog atau kategori dasar sudah tersedia. |
| `header.php` | Template bagian atas halaman, termasuk navigasi. |
| `footer.php` | Template bagian bawah halaman. |

### `pages/` — Halaman Aplikasi

| File | Fungsi |
|---|---|
| `dashboard.php` | Ringkasan inventaris. |
| `barang.php` | Tabel daftar barang. |
| `barang_form.php` | Form untuk menambah barang baru atau mengubah barang yang ada. |
| `barang_hapus.php` | Menghapus barang yang dipilih. |
| `kategori.php` | Mengelola kategori barang. |
| `stok.php` | Memantau dan memperbarui stok. |
| `riwayat.php` | Menampilkan riwayat aktivitas. |
| `profil.php` | Halaman profil akun pengguna. |

---

## Alur Aplikasi

```
Buka aplikasi (index.php)
        │
        ▼
  Sudah login? ── Belum ──► Login (auth/login.php) ──► proses_login.php
        │                         │
        │                         └──► Belum punya akun? register.php
        ▼ Sudah
   Dashboard (pages/dashboard.php)
        │
        ├──► Barang    (barang.php → barang_form.php / barang_hapus.php)
        ├──► Kategori  (kategori.php)
        ├──► Stok      (stok.php)
        ├──► Riwayat   (riwayat.php)
        └──► Profil    (profil.php)
                │
                ▼
        Logout (auth/logout.php)
```

---

## Cara Instalasi dan Menjalankan

### Prasyarat

- [Laragon](https://laragon.org/download/) (sudah termasuk Apache, MySQL, dan PHP)
- [Git](https://git-scm.com/downloads)

### Langkah-langkah

1. **Jalankan Laragon**, lalu klik **Start All** sampai Apache dan MySQL aktif.

2. **Clone repository** ke folder `www` milik Laragon:

   ```bash
   cd D:\laragon\www
   git clone https://github.com/nanawills-ui/UAS_PEMOGRAMAN_WEBSITE.git inventaris_pro
   ```

3. **Sesuaikan konfigurasi database** di `config/database.php` (host, user, password, dan nama database). Pengaturan bawaan Laragon biasanya memakai user `root` dengan password kosong.

4. **Siapkan database** dengan membuka halaman instalasi di browser:

   ```
   http://localhost/inventaris_pro/install.php
   ```

5. **Buka aplikasi**:

   ```
   http://localhost/inventaris_pro/
   ```

   Laragon juga dapat membuat alamat otomatis `http://inventaris_pro.test` setelah Apache di-reload.

6. **Daftar akun** lewat halaman registrasi, lalu **login** untuk masuk ke dashboard.

---

## Catatan Keamanan

- Jangan membagikan password database yang sebenarnya di repository publik. Kalau memakai password selain bawaan Laragon, simpan di file yang tidak ikut di-commit (masukkan ke `.gitignore`).
- Setelah instalasi selesai, sebaiknya `install.php` dihapus atau dibatasi aksesnya agar tidak dijalankan ulang oleh pihak lain.
- Gunakan password yang kuat untuk akun yang dibuat di aplikasi.

---