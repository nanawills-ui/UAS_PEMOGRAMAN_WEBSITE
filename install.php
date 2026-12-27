<?php
require_once __DIR__ . '/config/config.php';
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($conn->connect_errno) {
    die('Tidak dapat terhubung ke MySQL: ' . htmlspecialchars($conn->connect_error));
}
$conn->set_charset('utf8mb4');
$db = str_replace('`', '``', DB_NAME);
if (!$conn->query("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
    die('Gagal membuat database: ' . htmlspecialchars($conn->error));
}
$conn->select_db(DB_NAME);

$queries = [];
$queries[] = "CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(100) NOT NULL,
 nomor_telepon VARCHAR(30) DEFAULT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB";
$queries[] = "CREATE TABLE IF NOT EXISTS kategori (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama_kategori VARCHAR(100) NOT NULL UNIQUE,
 deskripsi VARCHAR(255) DEFAULT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB";
$queries[] = "CREATE TABLE IF NOT EXISTS barang (
 id INT AUTO_INCREMENT PRIMARY KEY,
 kode_barang VARCHAR(40) NOT NULL UNIQUE,
 nama_barang VARCHAR(150) NOT NULL,
 kategori_id INT DEFAULT NULL,
 satuan VARCHAR(30) NOT NULL DEFAULT 'pcs',
 stok INT NOT NULL DEFAULT 0,
 stok_minimum INT NOT NULL DEFAULT 5,
 harga DECIMAL(15,2) NOT NULL DEFAULT 0,
 lokasi VARCHAR(100) DEFAULT NULL,
 keterangan TEXT DEFAULT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_barang_kategori FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
) ENGINE=InnoDB";
$queries[] = "CREATE TABLE IF NOT EXISTS transaksi_stok (
 id INT AUTO_INCREMENT PRIMARY KEY,
 barang_id INT NOT NULL,
 jenis ENUM('masuk','keluar') NOT NULL,
 jumlah INT NOT NULL,
 stok_sebelum INT NOT NULL,
 stok_sesudah INT NOT NULL,
 catatan VARCHAR(255) DEFAULT NULL,
 user_id INT DEFAULT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_transaksi_barang FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE CASCADE,
 CONSTRAINT fk_transaksi_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB";
$queries[] = "CREATE TABLE IF NOT EXISTS katalog_barang (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama_barang VARCHAR(150) NOT NULL UNIQUE,
 kategori_id INT DEFAULT NULL,
 satuan VARCHAR(30) NOT NULL DEFAULT 'pcs',
 stok_minimum INT NOT NULL DEFAULT 5,
 kode_awalan VARCHAR(10) NOT NULL DEFAULT 'INV',
 keterangan VARCHAR(255) DEFAULT NULL,
 CONSTRAINT fk_katalog_kategori FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
) ENGINE=InnoDB";

foreach ($queries as $sql) {
    if (!$conn->query($sql)) {
        die('Gagal membuat tabel: ' . htmlspecialchars($conn->error));
    }
}
// Migrasi ringan agar instalasi lama mendapat kolom nomor telepon tanpa menghapus data.
$phoneColumn = $conn->query("SHOW COLUMNS FROM users LIKE 'nomor_telepon'");
if ($phoneColumn && $phoneColumn->num_rows === 0) {
    if (!$conn->query("ALTER TABLE users ADD nomor_telepon VARCHAR(30) DEFAULT NULL AFTER nama")) {
        die('Gagal memperbarui tabel users: ' . htmlspecialchars($conn->error));
    }
}
// Migrasi katalog lama: tambahkan awalan kode barang bila belum tersedia.
$prefixColumn = $conn->query("SHOW COLUMNS FROM katalog_barang LIKE 'kode_awalan'");
if ($prefixColumn && $prefixColumn->num_rows === 0) {
    if (!$conn->query("ALTER TABLE katalog_barang ADD kode_awalan VARCHAR(10) NOT NULL DEFAULT 'INV' AFTER stok_minimum")) {
        die('Gagal memperbarui katalog barang: ' . htmlspecialchars($conn->error));
    }
}
// Kategori dan katalog awal: aman dijalankan berulang tanpa membuat duplikat.
$defaultCategories = [
 ['Alat Tulis Kantor','Pulpen, kertas, buku, map, dan perlengkapan tulis.'],
 ['Elektronik','Komputer, printer, monitor, dan perangkat elektronik.'],
 ['Perabot Kantor','Meja, kursi, lemari, dan perlengkapan ruangan.'],
 ['Perlengkapan Kebersihan','Alat kebersihan dan kebutuhan sanitasi.'],
 ['Peralatan Keselamatan','Perlengkapan keselamatan dan pelindung kerja.'],
 ['Perlengkapan Operasional','Barang pendukung kegiatan operasional harian.'],
 ['Jaringan & IT','Kabel, router, switch, dan aksesori jaringan.']
];
foreach ($defaultCategories as [$categoryName,$description]) {
    $stmt = $conn->prepare("INSERT IGNORE INTO kategori(nama_kategori,deskripsi) VALUES(?,?)");
    $stmt->bind_param('ss',$categoryName,$description); $stmt->execute(); $stmt->close();
}
$categoryIds = [];
$res = $conn->query("SELECT id,nama_kategori FROM kategori");
while ($row = $res->fetch_assoc()) $categoryIds[$row['nama_kategori']] = (int)$row['id'];
$catalog = [
 ['Pulpen','Alat Tulis Kantor','pcs',10,'ATK'],
 ['Pulpen Gel','Alat Tulis Kantor','pcs',10,'ATK'],
 ['Pensil 2B','Alat Tulis Kantor','pcs',10,'ATK'],
 ['Penghapus','Alat Tulis Kantor','pcs',10,'ATK'],
 ['Penggaris 30 cm','Alat Tulis Kantor','pcs',5,'ATK'],
 ['Buku Tulis','Alat Tulis Kantor','buku',10,'ATK'],
 ['Buku Agenda','Alat Tulis Kantor','buku',5,'ATK'],
 ['Kertas A4','Alat Tulis Kantor','rim',5,'ATK'],
 ['Kertas F4','Alat Tulis Kantor','rim',5,'ATK'],
 ['Spidol Whiteboard','Alat Tulis Kantor','pcs',5,'ATK'],
 ['Spidol Permanen','Alat Tulis Kantor','pcs',5,'ATK'],
 ['Stabilo','Alat Tulis Kantor','pcs',5,'ATK'],
 ['Map Folder','Alat Tulis Kantor','pcs',10,'ATK'],
 ['Ordner','Alat Tulis Kantor','pcs',5,'ATK'],
 ['Stapler','Alat Tulis Kantor','pcs',2,'ATK'],
 ['Isi Staples','Alat Tulis Kantor','box',5,'ATK'],
 ['Gunting','Alat Tulis Kantor','pcs',3,'ATK'],
 ['Lakban','Alat Tulis Kantor','roll',5,'ATK'],
 ['Lem Kertas','Alat Tulis Kantor','pcs',5,'ATK'],
 ['Amplop','Alat Tulis Kantor','pack',5,'ATK'],
 ['Tinta Stempel','Alat Tulis Kantor','botol',2,'ATK'],
 ['Klip Kertas','Alat Tulis Kantor','box',5,'ATK'],
 ['Binder Clip','Alat Tulis Kantor','box',5,'ATK'],
 ['Sticky Notes','Alat Tulis Kantor','pack',5,'ATK'],
 ['Laptop','Elektronik','unit',2,'ELK'],
 ['Komputer Desktop','Elektronik','unit',2,'ELK'],
 ['Monitor','Elektronik','unit',2,'ELK'],
 ['Keyboard','Elektronik','pcs',3,'ELK'],
 ['Mouse','Elektronik','pcs',3,'ELK'],
 ['Printer','Elektronik','unit',1,'ELK'],
 ['Scanner','Elektronik','unit',1,'ELK'],
 ['Proyektor','Elektronik','unit',1,'ELK'],
 ['Layar Proyektor','Elektronik','unit',1,'ELK'],
 ['Speaker','Elektronik','unit',1,'ELK'],
 ['Webcam','Elektronik','pcs',2,'ELK'],
 ['Headset','Elektronik','pcs',2,'ELK'],
 ['Kalkulator','Elektronik','pcs',2,'ELK'],
 ['Telepon Kantor','Elektronik','unit',1,'ELK'],
 ['Mesin Fotokopi','Elektronik','unit',1,'ELK'],
 ['AC','Elektronik','unit',1,'ELK'],
 ['Kipas Angin','Elektronik','unit',1,'ELK'],
 ['Televisi','Elektronik','unit',1,'ELK'],
 ['Kamera CCTV','Elektronik','unit',2,'ELK'],
 ['Meja Kerja','Perabot Kantor','unit',1,'PRB'],
 ['Kursi Kerja','Perabot Kantor','unit',2,'PRB'],
 ['Kursi Tamu','Perabot Kantor','unit',2,'PRB'],
 ['Lemari Arsip','Perabot Kantor','unit',1,'PRB'],
 ['Rak Penyimpanan','Perabot Kantor','unit',1,'PRB'],
 ['Papan Tulis','Perabot Kantor','unit',1,'PRB'],
 ['Papan Pengumuman','Perabot Kantor','unit',1,'PRB'],
 ['Meja Rapat','Perabot Kantor','unit',1,'PRB'],
 ['Laci Dokumen','Perabot Kantor','unit',1,'PRB'],
 ['Sapu','Perlengkapan Kebersihan','pcs',2,'KBR'],
 ['Pengki','Perlengkapan Kebersihan','pcs',2,'KBR'],
 ['Pel Lantai','Perlengkapan Kebersihan','pcs',2,'KBR'],
 ['Ember','Perlengkapan Kebersihan','pcs',2,'KBR'],
 ['Tempat Sampah','Perlengkapan Kebersihan','unit',2,'KBR'],
 ['Cairan Pembersih','Perlengkapan Kebersihan','botol',3,'KBR'],
 ['Tisu','Perlengkapan Kebersihan','pack',5,'KBR'],
 ['Sabun Cuci Tangan','Perlengkapan Kebersihan','botol',3,'KBR'],
 ['Disinfektan','Perlengkapan Kebersihan','botol',3,'KBR'],
 ['Kantong Sampah','Perlengkapan Kebersihan','pack',5,'KBR'],
 ['Helm Safety','Peralatan Keselamatan','pcs',2,'K3'],
 ['Sarung Tangan Safety','Peralatan Keselamatan','pasang',5,'K3'],
 ['Rompi Safety','Peralatan Keselamatan','pcs',2,'K3'],
 ['Masker','Peralatan Keselamatan','box',5,'K3'],
 ['Kacamata Safety','Peralatan Keselamatan','pcs',2,'K3'],
 ['Sepatu Safety','Peralatan Keselamatan','pasang',2,'K3'],
 ['Kotak P3K','Peralatan Keselamatan','unit',1,'K3'],
 ['APAR','Peralatan Keselamatan','unit',1,'K3'],
 ['Rambu Peringatan','Peralatan Keselamatan','pcs',2,'K3'],
 ['Router','Jaringan & IT','unit',1,'IT'],
 ['Switch 8 Port','Jaringan & IT','unit',1,'IT'],
 ['Switch 24 Port','Jaringan & IT','unit',1,'IT'],
 ['Kabel LAN','Jaringan & IT','meter',10,'IT'],
 ['Konektor RJ45','Jaringan & IT','pcs',10,'IT'],
 ['Access Point','Jaringan & IT','unit',1,'IT'],
 ['Flashdisk 32GB','Jaringan & IT','pcs',3,'IT'],
 ['Hard Disk Eksternal','Jaringan & IT','unit',1,'IT'],
 ['SSD Eksternal','Jaringan & IT','unit',1,'IT'],
 ['UPS','Jaringan & IT','unit',1,'IT'],
 ['Modem','Jaringan & IT','unit',1,'IT'],
 ['Kabel HDMI','Jaringan & IT','pcs',2,'IT'],
 ['Kabel VGA','Jaringan & IT','pcs',2,'IT'],
 ['Adaptor Laptop','Jaringan & IT','unit',2,'IT'],
 ['Dispenser','Perlengkapan Operasional','unit',1,'OPS'],
 ['Galon Air','Perlengkapan Operasional','galon',2,'OPS'],
 ['Kabel Ekstensi','Perlengkapan Operasional','pcs',3,'OPS'],
 ['Baterai AA','Perlengkapan Operasional','pack',3,'OPS'],
 ['Baterai AAA','Perlengkapan Operasional','pack',3,'OPS'],
 ['Jam Dinding','Perlengkapan Operasional','unit',1,'OPS'],
 ['Kotak Penyimpanan','Perlengkapan Operasional','unit',2,'OPS'],
 ['Kunci Gembok','Perlengkapan Operasional','pcs',2,'OPS'],
 ['Label Barang','Perlengkapan Operasional','pack',3,'OPS']
];
// Pastikan item katalog dari versi sebelumnya juga mendapat awalan kode sesuai kategorinya.
$conn->query("UPDATE katalog_barang kb JOIN kategori k ON k.id=kb.kategori_id SET kb.kode_awalan = CASE k.nama_kategori
 WHEN 'Alat Tulis Kantor' THEN 'ATK' WHEN 'Elektronik' THEN 'ELK' WHEN 'Perabot Kantor' THEN 'PRB'
 WHEN 'Perlengkapan Kebersihan' THEN 'KBR' WHEN 'Peralatan Keselamatan' THEN 'K3'
 WHEN 'Jaringan & IT' THEN 'IT' WHEN 'Perlengkapan Operasional' THEN 'OPS' ELSE 'INV' END");
foreach ($catalog as [$itemName,$catName,$unit,$minimum,$prefix]) {
    $catId = $categoryIds[$catName] ?? null;
    $stmt = $conn->prepare("INSERT IGNORE INTO katalog_barang(nama_barang,kategori_id,satuan,stok_minimum,kode_awalan) VALUES(?,?,?,?,?)");
    $stmt->bind_param('sisis',$itemName,$catId,$unit,$minimum,$prefix); $stmt->execute(); $stmt->close();
}

$check = $conn->query("SELECT id FROM users LIMIT 1");
if ($check && $check->num_rows === 0) {
    $nama = 'Administrator';
    $email = 'admin@inventaris.local';
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (nama,email,password) VALUES (?,?,?)");
    $stmt->bind_param('sss', $nama, $email, $hash);
    $stmt->execute();
}
// Catat saldo awal barang lama ke riwayat jika barang belum pernah memiliki transaksi.
$firstUser = $conn->query("SELECT id FROM users ORDER BY id ASC LIMIT 1");
$firstUserId = ($firstUser && ($fu = $firstUser->fetch_assoc())) ? (int)$fu['id'] : null;
if ($firstUserId !== null) {
    $stmt = $conn->prepare("INSERT INTO transaksi_stok(barang_id,jenis,jumlah,stok_sebelum,stok_sesudah,catatan,user_id)
        SELECT b.id,'masuk',b.stok,0,b.stok,'Saldo awal saat pembaruan InventarisKu',?
        FROM barang b WHERE b.stok>0 AND NOT EXISTS (SELECT 1 FROM transaksi_stok t WHERE t.barang_id=b.id)");
    $stmt->bind_param('i',$firstUserId); $stmt->execute(); $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Instalasi InventarisKu</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="login-page"><div class="login-card"><div class="login-brand"><div class="brand-mark">✓</div><h1>Instalasi berhasil!</h1><p>Database, kategori awal, dan katalog pilihan barang sudah disiapkan atau diperbarui.</p></div><div class="alert alert-success">Struktur akun, kategori awal, katalog barang, dan riwayat saldo awal sudah disiapkan. Data lama tetap dipertahankan.</div><p><strong>Email:</strong> admin@inventaris.local<br><strong>Password:</strong> admin123</p><p class="muted">Demi keamanan, hapus file install.php setelah instalasi dan ganti password awal setelah login.</p><a class="btn" href="auth/login.php">Buka halaman login</a></div></body></html>
