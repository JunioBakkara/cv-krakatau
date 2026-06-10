<?php
require_once __DIR__ . '/../config/functions.php';
require_login('admin', '../');

// Filter berdasarkan status pembayaran pesanan
$filter = trim($_GET['status'] ?? 'Menunggu Verifikasi');

$sql = "SELECT p.*, u.nama AS nama_user,
               b.metode, b.jumlah, b.bukti, b.created_at AS waktu_bayar
        FROM pesanan p
        JOIN users u ON u.id = p.user_id
        LEFT JOIN pembayaran b ON b.id = (
            SELECT id FROM pembayaran WHERE pesanan_id = p.id ORDER BY id DESC LIMIT 1
        )";
$params = [];
$types  = '';
if ($filter !== 'Semua') {
    $sql .= " WHERE p.status_pembayaran = ?";
    $types = 's';
    $params[] = $filter;
}
$sql .= " ORDER BY p.id DESC";

$stmt = mysqli_prepare($conn, $sql);
if ($types !== '') {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$rows = mysqli_stmt_get_result($stmt);

$tabs = ['Menunggu Verifikasi', 'Pembayaran Diterima', 'Pembayaran Ditolak', 'Menunggu Pembayaran', 'Semua'];

$page_title = 'Kelola Pembayaran';
$active = 'pembayaran';
include __DIR__ . '/partials/header.php';
?>
<div class="page-head">
  <h1>Kelola <em>Pembayaran</em></h1>
  <p>Verifikasi bukti transfer yang dikirim customer.</p>
</div>

<div class="card mb-1">
  <div class="actions">
    <?php foreach ($tabs as $t): ?>
      <a href="pembayaran.php?status=<?= urlencode($t) ?>"
         class="btn btn-sm <?= $filter === $t ? '' : 'btn-outline' ?>"><?= e($t) ?></a>
    <?php endforeach; ?>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead><tr><th>Kode</th><th>Customer</th><th>Total</th><th>Metode</th><th>Bukti</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php if (mysqli_num_rows($rows) === 0): ?>
        <tr><td colspan="7" class="empty">Tidak ada data pembayaran.</td></tr>
      <?php else: while ($r = mysqli_fetch_assoc($rows)): ?>
        <tr>
          <td><span class="kode"><?= e($r['kode_pesanan']) ?></span></td>
          <td><?= e($r['nama_user']) ?></td>
          <td><?= rupiah($r['total_harga']) ?></td>
          <td><?= $r['metode'] ? e($r['metode']) : '<span class="muted">—</span>' ?></td>
          <td><?php if ($r['bukti']): ?>
            <a href="../<?= e($r['bukti']) ?>" target="_blank" class="btn btn-sm btn-outline">Lihat</a>
          <?php else: ?><span class="muted">—</span><?php endif; ?></td>
          <td><span class="badge <?= badge_pembayaran($r['status_pembayaran']) ?>"><?= e($r['status_pembayaran']) ?></span></td>
          <td><a href="pesanan_detail.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm">Proses</a></td>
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
