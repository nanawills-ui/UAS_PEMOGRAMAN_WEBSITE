<?php

// Pastikan koneksi database tersedia
if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Koneksi database tidak tersedia. Periksa file koneksi database.");
}

// ==========================================
// 1. DATA KATEGORI DEFAULT
// ==========================================

$defaultCategories = [
    ['Alat Tulis Kantor', 'Pulpen, kertas, buku, map, dan perlengkapan tulis.'],
    ['Elektronik', 'Komputer, printer, monitor, dan perangkat elektronik.'],
    ['Perabot Kantor', 'Meja, kursi, lemari, dan perlengkapan ruangan.'],
    ['Perlengkapan Kebersihan', 'Alat kebersihan dan kebutuhan sanitasi.'],
    ['Peralatan Keselamatan', 'Perlengkapan keselamatan dan pelindung kerja.'],
    ['Perlengkapan Operasional', 'Barang pendukung kegiatan operasional harian.'],
    ['Jaringan & IT', 'Kabel, router, switch, dan aksesori jaringan.']
];

// ==========================================
// 2. INSERT KATEGORI
// ==========================================

$sqlKategori = "INSERT IGNORE INTO kategori
                (nama_kategori, deskripsi)
                VALUES (?, ?)";

$stmtKategori = $conn->prepare($sqlKategori);

if (!$stmtKategori) {
    die("Gagal prepare kategori: " . $conn->error);
}

foreach ($defaultCategories as $category) {

    $categoryName = $category[0];
    $description  = $category[1];

    $stmtKategori->bind_param(
        "ss",
        $categoryName,
        $description
    );

    if (!$stmtKategori->execute()) {
        die("Gagal insert kategori: " . $stmtKategori->error);
    }
}

$stmtKategori->close();

// ==========================================
// 3. DATA KATALOG BARANG
// ==========================================

$catalog = [

    // ALAT TULIS KANTOR
    ['Pulpen', 'Alat Tulis Kantor', 'pcs', 10, 'ATK'],
    ['Pulpen Gel', 'Alat Tulis Kantor', 'pcs', 10, 'ATK'],
    ['Pensil 2B', 'Alat Tulis Kantor', 'pcs', 10, 'ATK'],
    ['Penghapus', 'Alat Tulis Kantor', 'pcs', 10, 'ATK'],
    ['Penggaris 30 cm', 'Alat Tulis Kantor', 'pcs', 5, 'ATK'],
    ['Buku Tulis', 'Alat Tulis Kantor', 'buku', 10, 'ATK'],
    ['Buku Agenda', 'Alat Tulis Kantor', 'buku', 5, 'ATK'],
    ['Kertas A4', 'Alat Tulis Kantor', 'rim', 5, 'ATK'],
    ['Kertas F4', 'Alat Tulis Kantor', 'rim', 5, 'ATK'],
    ['Spidol Whiteboard', 'Alat Tulis Kantor', 'pcs', 5, 'ATK'],
    ['Spidol Permanen', 'Alat Tulis Kantor', 'pcs', 5, 'ATK'],
    ['Stabilo', 'Alat Tulis Kantor', 'pcs', 5, 'ATK'],
    ['Map Folder', 'Alat Tulis Kantor', 'pcs', 10, 'ATK'],
    ['Ordner', 'Alat Tulis Kantor', 'pcs', 5, 'ATK'],
    ['Stapler', 'Alat Tulis Kantor', 'pcs', 2, 'ATK'],
    ['Isi Staples', 'Alat Tulis Kantor', 'box', 5, 'ATK'],
    ['Gunting', 'Alat Tulis Kantor', 'pcs', 3, 'ATK'],
    ['Lakban', 'Alat Tulis Kantor', 'roll', 5, 'ATK'],
    ['Lem Kertas', 'Alat Tulis Kantor', 'pcs', 5, 'ATK'],
    ['Amplop', 'Alat Tulis Kantor', 'pack', 5, 'ATK'],
    ['Tinta Stempel', 'Alat Tulis Kantor', 'botol', 2, 'ATK'],
    ['Klip Kertas', 'Alat Tulis Kantor', 'box', 5, 'ATK'],
    ['Binder Clip', 'Alat Tulis Kantor', 'box', 5, 'ATK'],
    ['Sticky Notes', 'Alat Tulis Kantor', 'pack', 5, 'ATK'],

    // ELEKTRONIK
    ['Laptop', 'Elektronik', 'unit', 2, 'ELK'],
    ['Komputer Desktop', 'Elektronik', 'unit', 2, 'ELK'],
    ['Monitor', 'Elektronik', 'unit', 2, 'ELK'],
    ['Keyboard', 'Elektronik', 'pcs', 3, 'ELK'],
    ['Mouse', 'Elektronik', 'pcs', 3, 'ELK'],
    ['Printer', 'Elektronik', 'unit', 1, 'ELK'],
    ['Scanner', 'Elektronik', 'unit', 1, 'ELK'],
    ['Proyektor', 'Elektronik', 'unit', 1, 'ELK'],
    ['Layar Proyektor', 'Elektronik', 'unit', 1, 'ELK'],
    ['Speaker', 'Elektronik', 'unit', 1, 'ELK'],
    ['Webcam', 'Elektronik', 'pcs', 2, 'ELK'],
    ['Headset', 'Elektronik', 'pcs', 2, 'ELK'],
    ['Kalkulator', 'Elektronik', 'pcs', 2, 'ELK'],
    ['Telepon Kantor', 'Elektronik', 'unit', 1, 'ELK'],
    ['Mesin Fotokopi', 'Elektronik', 'unit', 1, 'ELK'],
    ['AC', 'Elektronik', 'unit', 1, 'ELK'],
    ['Kipas Angin', 'Elektronik', 'unit', 1, 'ELK'],
    ['Televisi', 'Elektronik', 'unit', 1, 'ELK'],
    ['Kamera CCTV', 'Elektronik', 'unit', 2, 'ELK'],

    // PERABOT KANTOR
    ['Meja Kerja', 'Perabot Kantor', 'unit', 1, 'PRB'],
    ['Kursi Kerja', 'Perabot Kantor', 'unit', 2, 'PRB'],
    ['Kursi Tamu', 'Perabot Kantor', 'unit', 2, 'PRB'],
    ['Lemari Arsip', 'Perabot Kantor', 'unit', 1, 'PRB'],
    ['Rak Penyimpanan', 'Perabot Kantor', 'unit', 1, 'PRB'],
    ['Papan Tulis', 'Perabot Kantor', 'unit', 1, 'PRB'],
    ['Papan Pengumuman', 'Perabot Kantor', 'unit', 1, 'PRB'],
    ['Meja Rapat', 'Perabot Kantor', 'unit', 1, 'PRB'],
    ['Laci Dokumen', 'Perabot Kantor', 'unit', 1, 'PRB'],

    // PERLENGKAPAN KEBERSIHAN
    ['Sapu', 'Perlengkapan Kebersihan', 'pcs', 2, 'KBR'],
    ['Pengki', 'Perlengkapan Kebersihan', 'pcs', 2, 'KBR'],
    ['Pel Lantai', 'Perlengkapan Kebersihan', 'pcs', 2, 'KBR'],
    ['Ember', 'Perlengkapan Kebersihan', 'pcs', 2, 'KBR'],
    ['Tempat Sampah', 'Perlengkapan Kebersihan', 'unit', 2, 'KBR'],
    ['Cairan Pembersih', 'Perlengkapan Kebersihan', 'botol', 3, 'KBR'],
    ['Tisu', 'Perlengkapan Kebersihan', 'pack', 5, 'KBR'],
    ['Sabun Cuci Tangan', 'Perlengkapan Kebersihan', 'botol', 3, 'KBR'],
    ['Disinfektan', 'Perlengkapan Kebersihan', 'botol', 3, 'KBR'],
    ['Kantong Sampah', 'Perlengkapan Kebersihan', 'pack', 5, 'KBR'],

    // PERALATAN KESELAMATAN
    ['Helm Safety', 'Peralatan Keselamatan', 'pcs', 2, 'K3'],
    ['Sarung Tangan Safety', 'Peralatan Keselamatan', 'pasang', 5, 'K3'],
    ['Rompi Safety', 'Peralatan Keselamatan', 'pcs', 2, 'K3'],
    ['Masker', 'Peralatan Keselamatan', 'box', 5, 'K3'],
    ['Kacamata Safety', 'Peralatan Keselamatan', 'pcs', 2, 'K3'],
    ['Sepatu Safety', 'Peralatan Keselamatan', 'pasang', 2, 'K3'],
    ['Kotak P3K', 'Peralatan Keselamatan', 'unit', 1, 'K3'],
    ['APAR', 'Peralatan Keselamatan', 'unit', 1, 'K3'],
    ['Rambu Peringatan', 'Peralatan Keselamatan', 'pcs', 2, 'K3'],

    // JARINGAN & IT
    ['Router', 'Jaringan & IT', 'unit', 1, 'IT'],
    ['Switch 8 Port', 'Jaringan & IT', 'unit', 1, 'IT'],
    ['Switch 24 Port', 'Jaringan & IT', 'unit', 1, 'IT'],
    ['Kabel LAN', 'Jaringan & IT', 'meter', 10, 'IT'],
    ['Konektor RJ45', 'Jaringan & IT', 'pcs', 10, 'IT'],
    ['Access Point', 'Jaringan & IT', 'unit', 1, 'IT'],
    ['Flashdisk 32GB', 'Jaringan & IT', 'pcs', 3, 'IT'],
    ['Hard Disk Eksternal', 'Jaringan & IT', 'unit', 1, 'IT'],
    ['SSD Eksternal', 'Jaringan & IT', 'unit', 1, 'IT'],
    ['UPS', 'Jaringan & IT', 'unit', 1, 'IT'],
    ['Modem', 'Jaringan & IT', 'unit', 1, 'IT'],
    ['Kabel HDMI', 'Jaringan & IT', 'pcs', 2, 'IT'],
    ['Kabel VGA', 'Jaringan & IT', 'pcs', 2, 'IT'],
    ['Adaptor Laptop', 'Jaringan & IT', 'unit', 2, 'IT'],

    // PERLENGKAPAN OPERASIONAL
    ['Dispenser', 'Perlengkapan Operasional', 'unit', 1, 'OPS'],
    ['Galon Air', 'Perlengkapan Operasional', 'galon', 2, 'OPS'],
    ['Kabel Ekstensi', 'Perlengkapan Operasional', 'pcs', 3, 'OPS'],
    ['Baterai AA', 'Perlengkapan Operasional', 'pack', 3, 'OPS'],
    ['Baterai AAA', 'Perlengkapan Operasional', 'pack', 3, 'OPS'],
    ['Jam Dinding', 'Perlengkapan Operasional', 'unit', 1, 'OPS'],
    ['Kotak Penyimpanan', 'Perlengkapan Operasional', 'unit', 2, 'OPS'],
    ['Kunci Gembok', 'Perlengkapan Operasional', 'pcs', 2, 'OPS'],
    ['Label Barang', 'Perlengkapan Operasional', 'pack', 3, 'OPS']
];

// ==========================================
// 4. AMBIL ID KATEGORI
// ==========================================

$categoryIds = [];

$res = $conn->query(
    "SELECT id, nama_kategori FROM kategori"
);

if (!$res) {
    die("Gagal mengambil ID kategori: " . $conn->error);
}

while ($row = $res->fetch_assoc()) {
    $categoryIds[$row['nama_kategori']] = (int)$row['id'];
}

// ==========================================
// 5. INSERT KATALOG BARANG
// ==========================================

$sqlBarang = "INSERT IGNORE INTO katalog_barang
              (nama_barang, kategori_id, satuan, stok_minimum, kode_awalan)
              VALUES (?, ?, ?, ?, ?)";

$stmtBarang = $conn->prepare($sqlBarang);

if (!$stmtBarang) {
    die("Prepare katalog_barang gagal: " . $conn->error);
}

foreach ($catalog as $item) {

    $itemName = $item[0];
    $catName  = $item[1];
    $unit     = $item[2];
    $minimum  = $item[3];
    $prefix   = $item[4];

    if (!isset($categoryIds[$catName])) {
        die("Kategori tidak ditemukan: " . $catName);
    }

    $catId = $categoryIds[$catName];

    $stmtBarang->bind_param(
        "sisis",
        $itemName,
        $catId,
        $unit,
        $minimum,
        $prefix
    );

    if (!$stmtBarang->execute()) {
        die("Gagal insert barang " . $itemName . ": " . $stmtBarang->error);
    }
}

$stmtBarang->close();

?>
