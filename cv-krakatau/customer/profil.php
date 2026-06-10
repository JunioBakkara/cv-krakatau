<?php
require_once __DIR__ . '/../config/functions.php';
require_login('customer', '../');
$uid = (int) current_user()['id'];

// Ambil data terbaru
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id=? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $uid);
mysqli_stmt_execute($stmt);
$u = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

$page_title = 'Edit Profil';
$active = 'profil';
include __DIR__ . '/partials/header.php';
?>
<div class="page-head">
  <h1>Edit <em>Profil</em></h1>
  <p>Perbarui data diri dan password akun Anda.</p>
</div>

<div style="max-width:560px;">
  <div class="card">
    <form action="../auth/proses_profil.php" method="POST" autocomplete="off">
      <div class="field">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" value="<?= e($u['nama']) ?>" required/>
      </div>
      <div class="field">
        <label>Email (tidak dapat diubah)</label>
        <input type="email" value="<?= e($u['email']) ?>" disabled/>
      </div>
      <div class="field">
        <label>Nomor HP / WhatsApp</label>
        <input type="text" name="no_hp" value="<?= e($u['no_hp']) ?>" required/>
      </div>
      <div class="divline"></div>
      <p class="muted mb-1">Isi hanya bila ingin mengganti password.</p>
      <div class="form-row">
        <div class="field">
          <label>Password Baru</label>
          <input type="password" name="password" placeholder="Min. 6 karakter"/>
        </div>
        <div class="field">
          <label>Ulangi Password</label>
          <input type="password" name="password2" placeholder="Ulangi"/>
        </div>
      </div>
      <button type="submit" class="btn">Simpan Perubahan</button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
