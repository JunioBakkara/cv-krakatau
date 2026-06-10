<?php
require_once __DIR__ . '/../config/functions.php';
require_login('admin', '../');

// Aksi toggle status / hapus
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $tid  = (int) ($_POST['id'] ?? 0);

    if ($tid > 0 && $aksi === 'toggle') {
        $stmt = mysqli_prepare($conn,
            "UPDATE testimoni SET status = IF(status='tampil','sembunyi','tampil') WHERE id=?");
        mysqli_stmt_bind_param($stmt, 'i', $tid);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        set_flash('success', 'Status testimoni diperbarui.');
    } elseif ($tid > 0 && $aksi === 'hapus') {
        $stmt = mysqli_prepare($conn, "DELETE FROM testimoni WHERE id=?");
        mysqli_stmt_bind_param($stmt, 'i', $tid);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        set_flash('success', 'Testimoni dihapus.');
    }
    redirect('testimoni.php');
}

$rows = mysqli_query($conn, "SELECT * FROM testimoni ORDER BY id DESC");

$page_title = 'Kelola Testimoni';
$active = 'testimoni';
include __DIR__ . '/partials/header.php';
?>
<div class="page-head">
  <h1>Kelola <em>Testimoni</em></h1>
  <p>Tampilkan atau sembunyikan testimoni yang muncul di halaman utama.</p>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead><tr><th>Nama</th><th>Komentar</th><th>Rating</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php if (mysqli_num_rows($rows) === 0): ?>
        <tr><td colspan="6" class="empty">Belum ada testimoni.</td></tr>
      <?php else: while ($t = mysqli_fetch_assoc($rows)): ?>
        <tr>
          <td><strong><?= e($t['nama']) ?></strong></td>
          <td style="max-width:340px;"><?= e($t['komentar']) ?></td>
          <td><?= str_repeat('★', (int)$t['rating']) ?></td>
          <td><?= date('d M Y', strtotime($t['created_at'])) ?></td>
          <td>
            <?php if ($t['status'] === 'tampil'): ?>
              <span class="badge badge-success">Tampil</span>
            <?php else: ?>
              <span class="badge badge-wait">Sembunyi</span>
            <?php endif; ?>
          </td>
          <td>
            <div class="actions">
              <form method="POST">
                <input type="hidden" name="aksi" value="toggle"/>
                <input type="hidden" name="id" value="<?= (int)$t['id'] ?>"/>
                <button class="btn btn-sm btn-outline" type="submit">
                  <?= $t['status'] === 'tampil' ? 'Sembunyikan' : 'Tampilkan' ?>
                </button>
              </form>
              <form method="POST" onsubmit="return confirm('Hapus testimoni ini?');">
                <input type="hidden" name="aksi" value="hapus"/>
                <input type="hidden" name="id" value="<?= (int)$t['id'] ?>"/>
                <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
