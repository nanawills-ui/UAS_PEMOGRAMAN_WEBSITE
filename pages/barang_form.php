<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
$conn = db();
// Pastikan kategori dan pilihan barang tersedia meskipun installer belum dijalankan ulang.
require_once __DIR__ . '/../includes/ensure_catalog.php';
$id = (int)($_GET['id'] ?? 0);
$edit = $id > 0;
$item = ['kode_barang'=>'','nama_barang'=>'','kategori_id'=>'','satuan'=>'pcs','stok'=>0,'stok_minimum'=>5,'harga'=>0,'lokasi'=>'','keterangan'=>''];
if ($edit) {
    $stmt = stmt_execute($conn, "SELECT * FROM barang WHERE id=?", "i", [$id]);
    $found = $stmt->get_result()->fetch_assoc();
    if (!$found) { set_flash('danger','Barang tidak ditemukan.'); redirect('pages/barang.php'); }
    $item = $found;
}
$categories = $conn->query("SELECT id,nama_kategori FROM kategori ORDER BY nama_kategori");
$catalogRows = $conn->query("SELECT kb.*,k.nama_kategori FROM katalog_barang kb LEFT JOIN kategori k ON k.id=kb.kategori_id ORDER BY k.nama_kategori,kb.nama_barang");
$catalogData = [];
if ($catalogRows) while ($cr = $catalogRows->fetch_assoc()) $catalogData[] = $cr;
$categoryCount = $categories ? $categories->num_rows : 0;
if ($categories) $categories->data_seek(0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $catalogId = (int)($_POST['catalog_id'] ?? 0);
    $kode = trim($_POST['kode_barang'] ?? '');
    $nama = trim($_POST['nama_barang'] ?? '');
    $kategori = (int)($_POST['kategori_id'] ?? 0); $kategori = $kategori ?: null;
    $satuan = trim($_POST['satuan'] ?? 'pcs');
    $stok = max(0,(int)($_POST['stok'] ?? 0));
    $min = max(0,(int)($_POST['stok_minimum'] ?? 5));
    $harga = max(0,(float)($_POST['harga'] ?? 0));
    $lokasi = trim($_POST['lokasi'] ?? '');
    $ket = trim($_POST['keterangan'] ?? '');
    if (!$edit && $kode === '') {
        $prefix = 'INV';
        if ($catalogId > 0) {
            $p = stmt_execute($conn,"SELECT kode_awalan FROM katalog_barang WHERE id=?","i",[$catalogId])->get_result()->fetch_assoc();
            if ($p) $prefix = preg_replace('/[^A-Z0-9]/','',strtoupper($p['kode_awalan']));
        } elseif ($kategori) {
            $p = stmt_execute($conn,"SELECT nama_kategori FROM kategori WHERE id=?","i",[$kategori])->get_result()->fetch_assoc();
            if ($p) {
                $map = ['Alat Tulis Kantor'=>'ATK','Elektronik'=>'ELK','Perabot Kantor'=>'PRB','Perlengkapan Kebersihan'=>'KBR','Peralatan Keselamatan'=>'K3','Jaringan & IT'=>'IT','Perlengkapan Operasional'=>'OPS'];
                $prefix = $map[$p['nama_kategori']] ?? 'INV';
            }
        }
        $like = $prefix . '-%';
        $stmt = stmt_execute($conn,"SELECT kode_barang FROM barang WHERE kode_barang LIKE ? ORDER BY id DESC","s",[$like]);
        $result = $stmt->get_result();
        $max = 0;
        while ($r = $result->fetch_assoc()) { if (preg_match('/^'.preg_quote($prefix,'/').'\-(\d+)$/',$r['kode_barang'],$m)) $max=max($max,(int)$m[1]); }
        $kode = $prefix . '-' . str_pad((string)($max+1),3,'0',STR_PAD_LEFT);
    }
    if ($kode === '' || $nama === '' || $satuan === '') {
        set_flash('danger','Kode, nama barang, dan satuan wajib diisi.');
        redirect('pages/barang_form.php'.($edit?'?id='.$id:''));
    }
    try {
        if ($edit) {
            stmt_execute($conn,"UPDATE barang SET kode_barang=?,nama_barang=?,kategori_id=?,satuan=?,stok_minimum=?,harga=?,lokasi=?,keterangan=? WHERE id=?","ssisidssi",[$kode,$nama,$kategori,$satuan,$min,$harga,$lokasi,$ket,$id]);
        } else {
            stmt_execute($conn,"INSERT INTO barang(kode_barang,nama_barang,kategori_id,satuan,stok,stok_minimum,harga,lokasi,keterangan) VALUES(?,?,?,?,?,?,?,?,?)","ssisiidss",[$kode,$nama,$kategori,$satuan,$stok,$min,$harga,$lokasi,$ket]);
            $newId=(int)$conn->insert_id;
            if ($stok > 0) stmt_execute($conn,"INSERT INTO transaksi_stok(barang_id,jenis,jumlah,stok_sebelum,stok_sesudah,catatan,user_id) VALUES(?,'masuk',?,0,?,'Stok awal saat barang didaftarkan',?)","iiii",[$newId,$stok,$stok,(int)$_SESSION['user_id']]);
        }
        set_flash('success',$edit?'Data barang berhasil diperbarui.':'Barang berhasil ditambahkan dengan kode '.$kode.'.');
        redirect('pages/barang.php');
    } catch (Throwable $ex) {
        set_flash('danger','Gagal menyimpan. Kode barang mungkin sudah digunakan. Silakan coba lagi.');
        redirect('pages/barang_form.php'.($edit?'?id='.$id:''));
    }
}
$page_title=$edit?'Edit Barang':'Tambah Barang';
require_once __DIR__.'/../includes/header.php';
?>
<div class="panel">
 <div class="panel-head"><div><h3><?= e($page_title) ?></h3><p>Pilih barang dari katalog lengkap. Kode inventaris dibuat otomatis.</p></div><a class="btn btn-light" href="<?= e(url('pages/barang.php')) ?>">← Kembali</a></div>
 <form method="post">
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
  <?php if (!$edit && count($catalogData)): ?>
  <div class="field catalog-picker">
   <label for="catalogPicker">Pilih barang dari katalog</label>
   <select id="catalogPicker" name="catalog_id">
    <option value="">-- Pilih barang yang ingin didaftarkan --</option>
    <?php foreach ($catalogData as $template): ?>
    <option value="<?= (int)$template['id'] ?>" data-name="<?= e($template['nama_barang']) ?>" data-category="<?= (int)$template['kategori_id'] ?>" data-unit="<?= e($template['satuan']) ?>" data-min="<?= (int)$template['stok_minimum'] ?>" data-prefix="<?= e($template['kode_awalan']) ?>">
      <?= e($template['nama_kategori'].' — '.$template['nama_barang']) ?>
    </option>
    <?php endforeach; ?>
   </select>
   <small>Pilihan akan mengisi nama, kategori, satuan, batas minimum, dan awalan kode secara otomatis. Kamu tidak perlu mengetik nama barang.</small>
  </div>
  <?php endif; ?>
  <div class="form-grid">
   <div class="field"><label>Kode Barang</label><input id="kodeBarang" name="kode_barang" value="<?= e($item['kode_barang']) ?>" placeholder="Dibuat otomatis saat disimpan" <?= $edit?'':'readonly' ?>><small><?= $edit?'Kode barang dapat dipertahankan saat mengedit.':'Contoh kode: ATK-001, ELK-001, IT-001. Nomor berikutnya dibuat otomatis.' ?></small></div>
   <div class="field"><label>Nama Barang *</label><input id="namaBarang" name="nama_barang" value="<?= e($item['nama_barang']) ?>" placeholder="Pilih dari katalog atau ketik manual" required></div>
   <div class="field"><label>Kategori</label><select id="kategoriBarang" name="kategori_id"><option value="">Pilih kategori</option><?php if($categories): while($c=$categories->fetch_assoc()): ?><option value="<?= (int)$c['id'] ?>" <?= (string)$item['kategori_id']===(string)$c['id']?'selected':'' ?>><?= e($c['nama_kategori']) ?></option><?php endwhile; endif; ?></select></div>
   <div class="field"><label>Satuan *</label><input id="satuanBarang" name="satuan" value="<?= e($item['satuan']) ?>" required></div>
   <div class="field"><label>Stok awal</label><input type="number" name="stok" min="0" value="<?= (int)$item['stok'] ?>"><small>Stok awal otomatis dicatat ke riwayat.</small></div>
   <div class="field"><label>Batas minimum stok</label><input id="minimumBarang" type="number" name="stok_minimum" min="0" value="<?= (int)$item['stok_minimum'] ?>"></div>
   <div class="field"><label>Harga satuan (Rp)</label><input type="number" name="harga" min="0" step="0.01" value="<?= e($item['harga']) ?>"></div>
   <div class="field"><label>Lokasi penyimpanan</label><input name="lokasi" value="<?= e($item['lokasi']) ?>" placeholder="Contoh: Gudang A / Rak 02"></div>
  </div>
  <div class="field"><label>Keterangan</label><textarea name="keterangan" rows="3" placeholder="Catatan tambahan (opsional)"><?= e($item['keterangan']) ?></textarea></div>
  <div class="form-actions"><button class="btn" type="submit">Simpan Barang</button><a class="btn btn-light" href="<?= e(url('pages/barang.php')) ?>">Batal</a></div>
 </form>
</div>
<script>
(function(){
 const picker=document.getElementById('catalogPicker'); if(!picker)return;
 picker.addEventListener('change',function(){
  const o=this.options[this.selectedIndex]; if(!o.value)return;
  document.getElementById('namaBarang').value=o.dataset.name;
  document.getElementById('kategoriBarang').value=o.dataset.category;
  document.getElementById('satuanBarang').value=o.dataset.unit;
  document.getElementById('minimumBarang').value=o.dataset.min;
  document.getElementById('kodeBarang').value=''; document.getElementById('kodeBarang').placeholder=o.dataset.prefix+'-### (dibuat otomatis saat disimpan)';
 });
})();
</script>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
