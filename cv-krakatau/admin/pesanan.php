<?php
require_once __DIR__ . '/../config/functions.php';
require_login('admin', '../');

$filter = trim($_GET['status'] ?? '');
$sql = "SELECT p.*, u.nama AS nama_user FROM pesanan p JOIN users u ON u.id=p.user_id";
if ($filter !== '') {
    $sql .= " WHERE p.status_pesanan=?";
}
$sql .= " ORDER BY p.id DESC";
$stmt = mysqli_prepare($conn, $sql);
if ($filter !== '') {
    mysqli_stmt_bind_param($stmt, 's', $filter);
}
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);

$page_title = 'Kelola Pesanan';
$active = 'pesanan';
include __DIR__ . '/partials/header.php';
?>
<div class="page-head">
  <h1>Kelola <em>Pesanan</em></h1>
  <p>Seluruh pesanan masuk. Klik "Kelola" untuk memperbarui tracking & memverifikasi pembayaran.</p>
</div>

<div class="card mb-1">
  <div class="actions">
    <a href="pesanan.php" class="btn btn-sm <?= $filter==='' ? '' : 'btn-outline' ?>">Semua</a>
    <?php foreach (status_tracking_list() as $s): ?>
      <a href="pesanan.php?status=<?= urlencode($s) ?>"
         class="btn btn-sm <?= $filter===$s ? '' : 'btn-outline' ?>"><?= e($s) ?></a>
    <?php endforeach; ?>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead><tr><th>Kode</th><th>Customer</th><th>Tanggal</th><th>Total</th><th>Status Pesanan</th><th>Pembayaran</th><th></th></tr></thead>
      <tbody>
      <?php if (mysqli_num_rows($orders) === 0): ?>
        <tr><td colspan="7" class="empty">Tidak ada pesanan.</td></tr>
      <?php else: while ($o = mysqli_fetch_assoc($orders)): ?>
        <tr>
          <td><span class="kode"><?= e($o['kode_pesanan']) ?></span></td>
          <td><?= e($o['nama_user']) ?></td>
          <td><?= date('d M Y H:i', strtotime($o['created_at'])) ?></td>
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
<?php
mysqli_stmt_close($stmt);
include __DIR__ . '/partials/footer.php';
?>
