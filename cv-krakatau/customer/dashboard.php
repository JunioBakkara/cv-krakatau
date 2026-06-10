<?php
require_once __DIR__ . '/../config/functions.php';
require_login('customer', '../');
$uid = (int) current_user()['id'];

/* Statistik */
function scalar($conn, $sql, $types, ...$params) {
    $stmt = mysqli_prepare($conn, $sql);
    if ($types) mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
    $r = mysqli_fetch_row(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return $r[0] ?? 0;
}

$total_pesanan = scalar($conn, "SELECT COUNT(*) FROM pesanan WHERE user_id=?", 'i', $uid);
$pesanan_aktif = scalar($conn, "SELECT COUNT(*) FROM pesanan WHERE user_id=? AND status_pesanan<>'Selesai'", 'i', $uid);
$menunggu_bayar = scalar($conn, "SELECT COUNT(*) FROM pesanan WHERE user_id=? AND status_pembayaran IN ('Menunggu Pembayaran','Pembayaran Ditolak')", 'i', $uid);
$total_belanja = scalar($conn, "SELECT COALESCE(SUM(total_harga),0) FROM pesanan WHERE user_id=? AND status_pembayaran='Pembayaran Diterima'", 'i', $uid);

/* Pesanan terbaru */
$stmt = mysqli_prepare($conn, "SELECT * FROM pesanan WHERE user_id=? ORDER BY id DESC LIMIT 6");
mysqli_stmt_bind_param($stmt, 'i', $uid);
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);

$page_title = 'Dashboard';
$active = 'dashboard';
include __DIR__ . '/partials/header.php';
?>
<div class="page-head">
  <h1>Halo, <em><?= e(current_user()['nama']) ?></em> 👋</h1>
  <p>Berikut ringkasan aktivitas pesanan percetakan Anda.</p>
</div>

<div class="stat-grid">
  <div class="stat"><div class="ic">📦</div><div class="num"><?= (int)$total_pesanan ?></div><div class="lbl">Total Pesanan</div></div>
  <div class="stat"><div class="ic">⏳</div><div class="num"><?= (int)$pesanan_aktif ?></div><div class="lbl">Pesanan Aktif</div></div>
  <div class="stat"><div class="ic">💳</div><div class="num"><?= (int)$menunggu_bayar ?></div><div class="lbl">Menunggu Pembayaran</div></div>
  <div class="stat"><div class="ic">💰</div><div class="num" style="font-size:1.3rem;"><?= rupiah($total_belanja) ?></div><div class="lbl">Total Transaksi Lunas</div></div>
</div>

<div class="card">
  <div class="flex-between mb-1">
    <div class="card-title" style="margin:0;">Pesanan Terbaru</div>
    <a href="pesanan.php" class="btn btn-outline btn-sm">Lihat Semua</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Kode</th><th>Tanggal</th><th>Total</th><th>Status Pesanan</th><th>Pembayaran</th><th></th></tr></thead>
      <tbody>
      <?php if (mysqli_num_rows($orders) === 0): ?>
        <tr><td colspan="6" class="empty">Belum ada pesanan. <a href="produk.php" style="color:var(--gold);font-weight:600;">Pesan sekarang →</a></td></tr>
      <?php else: while ($o = mysqli_fetch_assoc($orders)): ?>
        <tr>
          <td><span class="kode"><?= e($o['kode_pesanan']) ?></span></td>
          <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
          <td><?= rupiah($o['total_harga']) ?></td>
          <td><span class="badge <?= badge_pesanan($o['status_pesanan']) ?>"><?= e($o['status_pesanan']) ?></span></td>
          <td><span class="badge <?= badge_pembayaran($o['status_pembayaran']) ?>"><?= e($o['status_pembayaran']) ?></span></td>
          <td><a href="detail_pesanan.php?id=<?= (int)$o['id'] ?>" class="btn btn-sm">Detail</a></td>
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
