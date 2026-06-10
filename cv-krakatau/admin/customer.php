<?php
require_once __DIR__ . '/../config/functions.php';
require_login('admin', '../');

// Hapus customer
if (isset($_GET['hapus'])) {
    $cid = (int) $_GET['hapus'];
    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id=? AND role='customer'");
    mysqli_stmt_bind_param($stmt, 'i', $cid);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    set_flash('success', 'Customer berhasil dihapus.');
    redirect('customer.php');
}

$rows = mysqli_query($conn,
  "SELECT u.*, (SELECT COUNT(*) FROM pesanan p WHERE p.user_id=u.id) AS jml_pesanan
   FROM users u WHERE u.role='customer' ORDER BY u.id DESC");

$page_title = 'Kelola Customer';
$active = 'customer';
include __DIR__ . '/partials/header.php';
?>
<div class="page-head">
  <h1>Kelola <em>Customer</em></h1>
  <p>Daftar seluruh pelanggan terdaftar.</p>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead><tr><th>#</th><th>Nama</th><th>Email</th><th>No. HP</th><th>Pesanan</th><th>Terdaftar</th><th></th></tr></thead>
      <tbody>
      <?php if (mysqli_num_rows($rows) === 0): ?>
        <tr><td colspan="7" class="empty">Belum ada customer.</td></tr>
      <?php else: $no = 1; while ($c = mysqli_fetch_assoc($rows)): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><strong><?= e($c['nama']) ?></strong></td>
          <td><?= e($c['email']) ?></td>
          <td><?= e($c['no_hp']) ?></td>
          <td><?= (int)$c['jml_pesanan'] ?></td>
          <td><?= date('d M Y', strtotime($c['created_at'])) ?></td>
          <td><a href="customer.php?hapus=<?= (int)$c['id'] ?>" class="btn btn-sm btn-danger"
                 onclick="return confirm('Hapus customer ini beserta semua pesanannya?')">Hapus</a></td>
        </tr>
      <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
