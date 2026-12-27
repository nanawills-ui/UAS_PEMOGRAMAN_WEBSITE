<?php
require_once __DIR__ . '/../includes/bootstrap.php'; require_login();
$conn=db(); $q=trim($_GET['q'] ?? '');
$sql="SELECT b.*,k.nama_kategori FROM barang b LEFT JOIN kategori k ON k.id=b.kategori_id";
if($q!==''){ $like='%'.$q.'%'; $stmt=stmt_execute($conn,$sql." WHERE b.nama_barang LIKE ? OR b.kode_barang LIKE ? OR k.nama_kategori LIKE ? ORDER BY b.id DESC","sss",[$like,$like,$like]); $items=$stmt->get_result(); }
else { $items=$conn->query($sql." ORDER BY b.id DESC"); }
$page_title='Data Barang'; require_once __DIR__.'/../includes/header.php';
?>
<div class="panel"><div class="panel-head"><div><h3>Daftar Inventaris</h3><p>Kelola seluruh barang yang tercatat dalam sistem.</p></div><a class="btn" href="<?= e(url('pages/barang_form.php')) ?>">＋ Tambah Barang</a></div>
<form class="toolbar" method="get"><div class="search"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari nama, kode, atau kategori barang..."><button class="btn btn-light" type="submit">Cari</button></div><?php if($q!==''): ?><a class="btn btn-light" href="<?= e(url('pages/barang.php')) ?>">Reset</a><?php endif; ?></form>
<div class="table-wrap"><table><thead><tr><th>No.</th><th>Kode / Nama Barang</th><th>Kategori</th><th>Stok</th><th>Harga</th><th>Lokasi</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php $no=1; if($items && $items->num_rows): while($b=$items->fetch_assoc()): ?>
<tr><td><?= $no++ ?></td><td><div class="item-name"><?= e($b['nama_barang']) ?></div><small class="muted"><?= e($b['kode_barang']) ?></small></td><td><?= e($b['nama_kategori'] ?? 'Tanpa kategori') ?></td><td><?= number_format((int)$b['stok']) ?> <?= e($b['satuan']) ?></td><td><?= money($b['harga']) ?></td><td><?= e($b['lokasi'] ?: '-') ?></td><td><?php if((int)$b['stok'] <= (int)$b['stok_minimum']): ?><span class="badge badge-amber">Menipis</span><?php else: ?><span class="badge badge-green">Aman</span><?php endif; ?></td><td><div style="display:flex;gap:6px"><a class="btn btn-light btn-sm" href="<?= e(url('pages/barang_form.php?id='.$b['id'])) ?>">Edit</a><form method="post" action="<?= e(url('pages/barang_hapus.php')) ?>" onsubmit="return confirm('Hapus barang ini? Riwayat stoknya juga akan terhapus.')" style="display:inline"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$b['id'] ?>"><button class="btn btn-danger btn-sm" type="submit">Hapus</button></form></div></td></tr>
<?php endwhile; else: ?><tr><td colspan="8" class="empty">Data barang tidak ditemukan.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
