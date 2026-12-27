<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
$conn = db();
$totalBarang = (int)$conn->query("SELECT COUNT(*) n FROM barang")->fetch_assoc()['n'];
$totalKategori = (int)$conn->query("SELECT COUNT(*) n FROM kategori")->fetch_assoc()['n'];
$totalStok = (int)$conn->query("SELECT COALESCE(SUM(stok),0) n FROM barang")->fetch_assoc()['n'];
$stokRendah = (int)$conn->query("SELECT COUNT(*) n FROM barang WHERE stok <= stok_minimum")->fetch_assoc()['n'];
$recent = $conn->query("SELECT b.*,k.nama_kategori FROM barang b LEFT JOIN kategori k ON k.id=b.kategori_id ORDER BY b.created_at DESC LIMIT 6");
$chart = $conn->query("SELECT k.nama_kategori, COUNT(b.id) jumlah FROM kategori k LEFT JOIN barang b ON b.kategori_id=k.id GROUP BY k.id,k.nama_kategori ORDER BY jumlah DESC LIMIT 7");
$labels=[];$values=[];while($r=$chart->fetch_assoc()){$labels[]=$r['nama_kategori'];$values[]=(int)$r['jumlah'];}
$page_title='Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="welcome"><div><h2>Halo, <?= e($_SESSION['nama']) ?> 👋</h2><p>Berikut ringkasan kondisi inventaris saat ini.</p></div><a class="btn" href="<?= e(url('pages/barang_form.php')) ?>">＋ Tambah Barang</a></div>
<div class="stats">
<div class="stat-card"><div class="stat-top">Total Barang <span class="stat-icon">▣</span></div><div class="stat-number"><?= number_format($totalBarang) ?></div><div class="stat-foot">Jenis barang terdaftar</div></div>
<div class="stat-card"><div class="stat-top">Total Kategori <span class="stat-icon">◫</span></div><div class="stat-number"><?= number_format($totalKategori) ?></div><div class="stat-foot">Kelompok inventaris</div></div>
<div class="stat-card"><div class="stat-top">Total Stok <span class="stat-icon">▤</span></div><div class="stat-number"><?= number_format($totalStok) ?></div><div class="stat-foot">Unit seluruh barang</div></div>
<div class="stat-card"><div class="stat-top">Stok Menipis <span class="stat-icon">!</span></div><div class="stat-number"><?= number_format($stokRendah) ?></div><div class="stat-foot">Barang pada/bawah batas minimum</div></div>
</div>
<div class="two-col">
<div class="panel"><div class="panel-head"><div><h3>Barang Terbaru</h3><p>Enam barang yang terakhir ditambahkan.</p></div><a href="<?= e(url('pages/barang.php')) ?>">Lihat semua →</a></div>
<div class="table-wrap"><table><thead><tr><th>Barang</th><th>Kategori</th><th>Stok</th><th>Status</th></tr></thead><tbody>
<?php if ($recent && $recent->num_rows): while($b=$recent->fetch_assoc()): ?>
<tr><td><div class="item-name"><?= e($b['nama_barang']) ?></div><small class="muted"><?= e($b['kode_barang']) ?></small></td><td><?= e($b['nama_kategori'] ?? 'Tanpa kategori') ?></td><td><?= number_format((int)$b['stok']) ?> <?= e($b['satuan']) ?></td><td><?php if((int)$b['stok'] <= (int)$b['stok_minimum']): ?><span class="badge badge-amber">Menipis</span><?php else: ?><span class="badge badge-green">Aman</span><?php endif; ?></td></tr>
<?php endwhile; else: ?><tr><td colspan="4" class="empty">Belum ada barang. Tambahkan barang pertama Anda.</td></tr><?php endif; ?>
</tbody></table></div></div>
<div class="panel"><div class="panel-head"><div><h3>Barang per Kategori</h3><p>Distribusi jumlah jenis barang.</p></div></div><div class="chart-box"><?php if(count($labels)): ?><canvas id="categoryChart"></canvas><?php else: ?><div class="empty">Data kategori akan tampil setelah barang ditambahkan.</div><?php endif; ?></div></div>
</div>
<?php if ($stokRendah > 0): ?><div class="alert alert-warning">Perhatian: terdapat <?= $stokRendah ?> jenis barang dengan stok pada atau di bawah batas minimum. Periksa menu Data Barang.</div><?php endif; ?>
<script>
const categoryLabels = <?= json_encode($labels, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) ?>;
const categoryValues = <?= json_encode($values) ?>;
if (document.getElementById('categoryChart')) new Chart(document.getElementById('categoryChart'), {
 type:'doughnut', data:{labels:categoryLabels,datasets:[{data:categoryValues,backgroundColor:['#315ee8','#6f8ff4','#91a9f8','#a9baf7','#5277df','#b9c8fb','#d5defc'],borderWidth:0}]},
 options:{maintainAspectRatio:false,plugins:{legend:{position:'bottom',labels:{boxWidth:10,padding:14,font:{size:10}}}}}
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
