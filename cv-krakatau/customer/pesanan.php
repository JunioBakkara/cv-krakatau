<?php
require_once __DIR__ . '/../config/functions.php';
require_login('customer', '../');
$uid = (int) current_user()['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM pesanan WHERE user_id=? ORDER BY id DESC");
mysqli_stmt_bind_param($stmt, 'i', $uid);
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);

$page_title = 'Pesanan Saya';
$active = 'pesanan';
include __DIR__ . '/partials/header.php';
?>
<div class="page-head">
  <h1>Pesanan <em>Saya</em></h1>
  <p>Riwayat seluruh pesanan beserta status pembayaran & progresnya.</p>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead><tr><th>Kode</th><th>Tanggal</th><th>Total</th><th>Status Pesanan</th><th>Pembayaran</th><th></th></tr></thead>
      <tbody>
      <?php if (mysqli_num_rows($orders) === 0): ?>
        <tr><td colspan="6" class="empty">Belum ada pesanan. <a href="produk.php" style="color:var(--gold);font-weight:600;">Pesan sekarang →</a></td></tr>
      <?php else: while ($o = mysqli_fetch_assoc($orders)): ?>
        <tr>
          <td><span class="kode"><?= e($o['kode_pesanan']) ?></span></td>
          <td><?= date('d M Y H:i', strtotime($o['created_at'])) ?></td>
          <td><?= rupiah($o['total_harga']) ?></td>
          <td><span class="badge <?= badge_pesanan($o['status_pesanan']) ?>"><?= e($o['status_pesanan']) ?></span></td>
          <td><span class="badge <?= badge_pembayaran($o['status_pembayaran']) ?>"><?= e($o['status_pembayaran']) ?></span></td>
          <td><a href="detail_pesanan.php?id=<?= (int)$o['id'] ?>" class="btn btn-sm">Detail & Tracking</a></td>
        </tr>
      <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php
mysqli_stmt_close($stmt);
include __DIR__ . '/partials/footer.php';
?>
