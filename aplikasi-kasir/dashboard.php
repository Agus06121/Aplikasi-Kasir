<?php require 'includes/auth.php'; require 'config/database.php'; $page_title='Dashboard';
$total_barang=$conn->query('SELECT COUNT(*) c FROM barang')->fetch_assoc()['c'];
$total_transaksi=$conn->query('SELECT COUNT(*) c FROM transaksi')->fetch_assoc()['c'];
$total_penjualan=$conn->query('SELECT COALESCE(SUM(total),0) c FROM transaksi')->fetch_assoc()['c'];
$stok_menipis=$conn->query('SELECT COUNT(*) c FROM barang WHERE stok <= 5')->fetch_assoc()['c'];
$recent=$conn->query('SELECT kode_transaksi,tanggal,total FROM transaksi ORDER BY id DESC LIMIT 5');
include 'includes/header.php'; ?>
<div class="cards"><div class="card blue"><div class="muted">Total Barang</div><div class="metric"><?=$total_barang?></div></div><div class="card green"><div class="muted">Total Transaksi</div><div class="metric"><?=$total_transaksi?></div></div><div class="card orange"><div class="muted">Total Penjualan</div><div class="metric">Rp <?=number_format($total_penjualan,0,',','.')?></div></div><div class="card purple"><div class="muted">Stok Menipis</div><div class="metric"><?=$stok_menipis?></div></div></div>
<div class="panel"><h2>Penjualan Terbaru</h2><div class="table-wrap"><table class="table"><tr><th>Kode Transaksi</th><th>Tanggal</th><th>Total</th></tr><?php while($r=$recent->fetch_assoc()):?><tr><td><?=htmlspecialchars($r['kode_transaksi'])?></td><td><?=$r['tanggal']?></td><td>Rp <?=number_format($r['total'],0,',','.')?></td></tr><?php endwhile;?></table></div></div>
<?php include 'includes/footer.php'; ?>
