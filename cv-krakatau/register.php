<?php
require_once __DIR__ . '/config/functions.php';
if (is_login()) {
    redirect(user_role() === 'admin' ? 'admin/dashboard.php' : 'customer/dashboard.php');
}
$old = $_SESSION['old_reg'] ?? [];
unset($_SESSION['old_reg']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Registrasi — CV. Krakatau</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="assets/css/app.css?v=2"/>
</head>
<body>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-logo">
      <img src="assets/Images/logohd.jpeg" alt="Logo"/>
      <div>
        <div class="t">CV. Krakatau</div>
        <div class="s">Percetakan Profesional</div>
      </div>
    </div>
    <h1 class="auth-title">Buat <em>Akun</em></h1>
    <p class="auth-sub">Daftar gratis untuk mulai memesan secara online.</p>

    <?= render_flash() ?>

    <form action="auth/proses_register.php" method="POST" autocomplete="off">
      <div class="field">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" placeholder="Nama Anda" required value="<?= e($old['nama'] ?? '') ?>"/>
      </div>
      <div class="field">
        <label>Email</label>
        <input type="email" name="email" placeholder="email@domain.com" required value="<?= e($old['email'] ?? '') ?>"/>
      </div>
      <div class="field">
        <label>Nomor HP / WhatsApp</label>
        <input type="text" name="no_hp" placeholder="08xxxxxxxxxx" required value="<?= e($old['no_hp'] ?? '') ?>"/>
      </div>
      <div class="form-row">
        <div class="field">
          <label>Password</label>
          <input type="password" name="password" placeholder="Min. 6 karakter" required/>
        </div>
        <div class="field">
          <label>Ulangi Password</label>
          <input type="password" name="password2" placeholder="Ulangi password" required/>
        </div>
      </div>
      <button type="submit" class="btn btn-block">Daftar Sekarang</button>
    </form>

    <div class="auth-foot">Sudah punya akun? <a href="login.php">Login di sini</a></div>
    <a href="index.php" class="back-home">← Kembali ke beranda</a>
  </div>
</div>
</body>
</html>
