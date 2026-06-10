<?php
require_once __DIR__ . '/../config/functions.php';
require_login('customer', '../');

$kategori = trim($_GET['kategori'] ?? '');
if ($kategori !== '') {
    $stmt = mysqli_prepare($conn, "SELECT * FROM produk WHERE kategori=? ORDER BY nama_produk");
    mysqli_stmt_bind_param($stmt, 's', $kategori);
} else {
    $stmt = mysqli_prepare($conn, "SELECT * FROM produk ORDER BY nama_produk");
}
mysqli_stmt_execute($stmt);
$produk = mysqli_stmt_get_result($stmt);

// daftar kategori
$kats = mysqli_query($conn, "SELECT DISTINCT kategori FROM produk ORDER BY kategori");

$page_title = 'Pesan Produk';
$active = 'produk';
include __DIR__ . '/partials/header.php';
?>
<div class="page-head">
  <h1>Katalog <em>Produk</em></h1>
  <p>Pilih produk percetakan, isi spesifikasi, lalu unggah file desain Anda.</p>
</div>

<div class="card mb-1">
  <div class="actions">
    <a href="produk.php" class="btn btn-sm <?= $kategori==='' ? '' : 'btn-outline' ?>">Semua</a>
    <?php while ($k = mysqli_fetch_assoc($kats)): ?>
      <a href="produk.php?kategori=<?= urlencode($k['kategori']) ?>"
         class="btn btn-sm <?= $kategori===$k['kategori'] ? '' : 'btn-outline' ?>"><?= e($k['kategori']) ?></a>
    <?php endwhile; ?>
  </div>
</div>

<div class="prod-grid">
  <?php if (mysqli_num_rows($produk) === 0): ?>
    <div class="empty">Produk tidak ditemukan.</div>
  <?php else: while ($p = mysqli_fetch_assoc($produk)): ?>
    <div class="prod-card">
      <div class="prod-thumb">
        <img src="../<?= e($p['gambar'] ?: 'assets/Images/logohd.jpeg') ?>" alt="<?= e($p['nama_produk']) ?>"/>
      </div>
      <div class="prod-body">
        <div class="prod-cat"><?= e($p['kategori']) ?></div>
        <div class="prod-name"><?= e($p['nama_produk']) ?></div>
        <div class="prod-desc"><?= e($p['deskripsi']) ?></div>
        <div class="prod-price"><?= rupiah($p['harga']) ?> <span class="muted" style="font-size:.7rem;font-weight:400;">/ unit</span></div>
        <a href="pesan.php?id=<?= (int)$p['id'] ?>" class="btn btn-block">Pesan Produk Ini</a>
      </div>
    </div>
  <?php endwhile; endif; ?>
</div>
<?php
mysqli_stmt_close($stmt);
include __DIR__ . '/partials/footer.php';
?>
