<?php
require_once __DIR__ . '/config/functions.php';
// Sudah login? arahkan ke dashboard sesuai role.
if (is_login()) {
    redirect(user_role() === 'admin' ? 'admin/dashboard.php' : 'customer/dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login — CV. Krakatau</title>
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
    <h1 class="auth-title">Selamat <em>Datang</em></h1>
    <p class="auth-sub">Masuk untuk memesan & melacak pesanan Anda.</p>

    <?= render_flash() ?>

    <form action="auth/proses_login.php" method="POST" autocomplete="off">
      <div class="field">
        <label>Email</label>
        <input type="email" name="email" placeholder="email@domain.com" required
               value="<?= e($_SESSION['old_email'] ?? '') ?>"/>
      </div>
      <div class="field">
        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••" required/>
      </div>
      <button type="submit" class="btn btn-block">Login</button>
    </form>

    <div class="auth-foot">Belum punya akun? <a href="register.php">Daftar di sini</a></div>
    <a href="index.php" class="back-home">← Kembali ke beranda</a>
  </div>
</div>
<?php unset($_SESSION['old_email']); ?>
</body>
</html>
