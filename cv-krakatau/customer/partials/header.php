<?php
/**
 * customer/partials/header.php
 * Variabel sebelum include: $page_title, $active (slug menu aktif)
 * Wajib sudah require functions.php & require_login('customer','../') di pemanggil.
 */
$u = current_user();
$active = $active ?? '';
$page_title = $page_title ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= e($page_title) ?> — CV. Krakatau</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="../assets/css/app.css?v=2"/>
</head>
<body>
<div class="app">
  <?php include __DIR__ . '/sidebar.php'; ?>
  <div class="overlay" id="overlay" onclick="toggleMenu()"></div>
  <div class="main">
    <div class="topbar">
      <div style="display:flex;align-items:center;gap:.8rem;">
        <button class="menu-toggle" onclick="toggleMenu()">☰</button>
        <div class="hi"><?= e($page_title) ?></div>
      </div>
      <div class="topbar-user">
        <div class="avatar"><?= strtoupper(substr($u['nama'], 0, 1)) ?></div>
        <div>
          <div style="font-weight:600;font-size:.9rem;"><?= e($u['nama']) ?></div>
          <div style="font-size:.75rem;" class="muted">Customer</div>
        </div>
      </div>
    </div>
    <div class="content">
      <?= render_flash() ?>
