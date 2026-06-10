<?php
require_once __DIR__ . '/../config/functions.php';
require_login('admin', '../');

// Mode edit
$edit = null;
if (isset($_GET['edit'])) {
    $eid = (int) $_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM produk WHERE id=? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 'i', $eid);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}

$rows = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");

$page_title = 'Kelola Produk';
$active = 'produk';
include __DIR__ . '/partials/header.php';
?>
<div class="page-head">
  <h1>Kelola <em>Produk</em></h1>
  <p>Tambah, ubah, atau hapus produk percetakan.</p>
</div>

<div style="display:grid;grid-template-columns:340px 1fr;gap:1.4rem;align-items:start;">
  <!-- FORM -->
  <div class="card">
    <div class="card-title"><?= $edit ? 'Edit Produk' : 'Tambah Produk' ?></div>
    <form action="produk_simpan.php" method="POST" enctype="multipart/form-data">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"/><?php endif; ?>
      <div class="field">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" required value="<?= e($edit['nama_produk'] ?? '') ?>"/>
      </div>
      <div class="field">
        <label>Kategori</label>
        <input type="text" name="kategori" required value="<?= e($edit['kategori'] ?? '') ?>" placeholder="Mis. Digital Printing"/>
      </div>
      <div class="field">
        <label>Harga (Rp)</label>
        <input type="number" name="harga" min="0" step="any" required value="<?= e($edit['harga'] ?? '') ?>"/>
      </div>
      <div class="field">
        <label>Deskripsi</label>
        <textarea name="deskripsi"><?= e($edit['deskripsi'] ?? '') ?></textarea>
      </div>
      <div class="field">
        <label>Gambar Produk</label>
        <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp"/>
        <div class="hint">JPG/PNG/WEBP, maks 20 MB. <?= $edit ? 'Kosongkan bila tidak diganti.' : '' ?></div>
        <?php if ($edit && $edit['gambar']): ?>
          <img src="../<?= e($edit['gambar']) ?>" style="height:60px;margin-top:.5rem;border-radius:6px;"/>
        <?php endif; ?>
      </div>
      <div class="actions">
        <button type="submit" class="btn"><?= $edit ? 'Simpan Perubahan' : 'Tambah Produk' ?></button>
        <?php if ($edit): ?><a href="produk.php" class="btn btn-outline">Batal</a><?php endif; ?>
      </div>
    </form>
  </div>

  <!-- LIST -->
  <div class="card">
    <div class="card-title">Daftar Produk</div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th></th></tr></thead>
        <tbody>
        <?php if (mysqli_num_rows($rows) === 0): ?>
          <tr><td colspan="5" class="empty">Belum ada produk.</td></tr>
        <?php else: while ($p = mysqli_fetch_assoc($rows)): ?>
          <tr>
            <td><img src="../<?= e($p['gambar'] ?: 'assets/Images/logohd.jpeg') ?>" style="height:42px;width:42px;object-fit:contain;"/></td>
            <td><strong><?= e($p['nama_produk']) ?></strong></td>
            <td><?= e($p['kategori']) ?></td>
            <td><?= rupiah($p['harga']) ?></td>
            <td class="actions">
              <a href="produk.php?edit=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
              <a href="produk_hapus.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-danger"
                 onclick="return confirm('Hapus produk ini?')">Hapus</a>
            </td>
          </tr>
        <?php endwhile; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
