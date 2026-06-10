<?php
require_once __DIR__ . '/../config/functions.php';
require_login('admin', '../');

function aval($conn, $sql) {
    $r = mysqli_fetch_row(mysqli_query($conn, $sql));
    return $r[0] ?? 0;
}

$total_customer  = aval($conn, "SELECT COUNT(*) FROM users WHERE role='customer'");
$total_pesanan   = aval($conn, "SELECT COUNT(*) FROM pesanan");
$pesanan_baru    = aval($conn, "SELECT COUNT(*) FROM pesanan WHERE status_pesanan='Pesanan Masuk'");
$pendapatan      = aval($conn, "SELECT COALESCE(SUM(total_harga),0) FROM pesanan WHERE status_pembayaran='Pembayaran Diterima'");
$perlu_verif     = aval($conn, "SELECT COUNT(*) FROM pesanan WHERE status_pembayaran='Menunggu Verifikasi'");

$orders = mysqli_query($conn,
  "SELECT p.*, u.nama AS nama_user FROM pesanan p
   JOIN users u ON u.id=p.user_id ORDER BY p.id DESC LIMIT 8");

$page_title = 'Dashboard';
$active = 'dashboard';
include __DIR__ . '/partials/header.php';
?>
<div class="page-head">
  <h1>Dashboard <em>Admin</em></h1>
  <p>Ringkasan operasional percetakan CV. Krakatau.</p>
</div>

<div class="stat-grid">
  <div class="stat"><div class="ic">👥</div><div class="num"><?= (int)$total_customer ?></div><div class="lbl">Total Customer</div></div>
  <div class="stat"><div class="ic">📦</div><div class="num"><?= (int)$total_pesanan ?></div><div class="lbl">Total Pesanan</div></div>
  <div class="stat"><div class="ic">🆕</div><div class="num"><?= (int)$pesanan_baru ?></div><div class="lbl">Pesanan Baru</div></div>
  <div class="stat"><div class="ic">💰</div><div class="num" style="font-size:1.3rem;"><?= rupiah($pendapatan) ?></div><div class="lbl">Total Pendapatan</div></div>
</div>

<?php if ($perlu_verif > 0): ?>
  <div class="alert alert-info">💳 Ada <strong><?= (int)$perlu_verif ?></strong> pembayaran menunggu verifikasi.
    <a href="pembayaran.php" style="color:var(--gold);font-weight:600;">Verifikasi sekarang →</a></div>
<?php endif; ?>

<div class="card">
  <div class="flex-between mb-1">
    <div class="card-title" style="margin:0;">Pesanan Terbaru</div>
    <a href="pesanan.php" class="btn btn-outline btn-sm">Lihat Semua</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Kode</th><th>Customer</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Pembayaran</th><th></th></tr></thead>
      <tbody>
      <?php if (mysqli_num_rows($orders) === 0): ?>
        <tr><td colspan="7" class="empty">Belum ada pesanan.</td></tr>
      <?php else: while ($o = mysqli_fetch_assoc($orders)): ?>
        <tr>
          <td><span class="kode"><?= e($o['kode_pesanan']) ?></span></td>
          <td><?= e($o['nama_user']) ?></td>
          <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
          <td><?= rupiah($o['total_harga']) ?></td>
          <td><span class="badge <?= badge_pesanan($o['status_pesanan']) ?>"><?= e($o['status_pesanan']) ?></span></td>
          <td><span class="badge <?= badge_pembayaran($o['status_pembayaran']) ?>"><?= e($o['status_pembayaran']) ?></span></td>
          <td><a href="pesanan_detail.php?id=<?= (int)$o['id'] ?>" class="btn btn-sm">Kelola</a></td>
        </tr>
      <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
