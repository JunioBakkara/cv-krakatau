<?php
require_once __DIR__ . '/../config/functions.php';
require_login('admin', '../');

// Mode edit
$edit = null;
$eid  = (int) ($_GET['edit'] ?? 0);
if ($eid > 0) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM rekening WHERE id=? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 'i', $eid);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}

$rows = mysqli_query($conn, "SELECT * FROM rekening ORDER BY bank ASC");

$page_title = 'Rekening Bank';
$active = 'rekening';
include __DIR__ . '/partials/header.php';
?>
<div class="page-head">
  <h1>Rekening <em>Bank</em></h1>
  <p>Kelola rekening tujuan transfer yang ditampilkan ke customer saat pembayaran.</p>
</div>

<div style="display:grid;grid-template-columns:1fr 1.6fr;gap:1.4rem;align-items:start;">
  <!-- Form -->
  <div class="card">
    <div class="card-title"><?= $edit ? 'Edit Rekening' : 'Tambah Rekening' ?></div>
    <form action="rekening_simpan.php" method="POST">
      <?php if ($edit): ?>
        <input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"/>
      <?php endif; ?>
      <div class="field">
        <label>Nama Bank</label>
        <input type="text" name="bank" value="<?= e($edit['bank'] ?? '') ?>" placeholder="Contoh: BCA" required/>
      </div>
      <div class="field">
        <label>Nomor Rekening</label>
        <input type="text" name="no_rekening" value="<?= e($edit['no_rekening'] ?? '') ?>" placeholder="1234567890" required/>
      </div>
      <div class="field">
        <label>Atas Nama</label>
        <input type="text" name="atas_nama" value="<?= e($edit['atas_nama'] ?? 'CV. Krakatau') ?>" required/>
      </div>
      <div class="field">
        <label class="check">
          <input type="checkbox" name="aktif" value="1" <?= (!$edit || $edit['aktif']) ? 'checked' : '' ?>/>
          Aktif (tampilkan ke customer)
        </label>
      </div>
      <div class="actions">
        <button type="submit" class="btn"><?= $edit ? 'Simpan Perubahan' : 'Tambah Rekening' ?></button>
        <?php if ($edit): ?><a href="rekening.php" class="btn btn-outline">Batal</a><?php endif; ?>
      </div>
    </form>
  </div>

  <!-- List -->
  <div class="card">
    <div class="card-title">Daftar Rekening</div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Bank</th><th>No. Rekening</th><th>Atas Nama</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php if (mysqli_num_rows($rows) === 0): ?>
          <tr><td colspan="5" class="empty">Belum ada rekening.</td></tr>
        <?php else: while ($r = mysqli_fetch_assoc($rows)): ?>
          <tr>
            <td><strong><?= e($r['bank']) ?></strong></td>
            <td><span class="kode"><?= e($r['no_rekening']) ?></span></td>
            <td><?= e($r['atas_nama']) ?></td>
            <td><?= $r['aktif']
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-wait">Nonaktif</span>' ?></td>
            <td>
              <div class="actions">
                <a href="rekening.php?edit=<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
                <a href="rekening_hapus.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-danger"
                   onclick="return confirm('Hapus rekening ini?');">Hapus</a>
              </div>
            </td>
          </tr>
        <?php endwhile; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
