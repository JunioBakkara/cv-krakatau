<?php
/** admin/partials/sidebar.php */
$active = $active ?? '';
function asm($k, $a) { return $k === $a ? 'active' : ''; }
?>
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <img src="../assets/Images/logohd.jpeg" alt="Logo"/>
    <div>
      <div class="t">CV. Krakatau</div>
      <div class="s">Panel Admin</div>
    </div>
  </div>
  <nav class="sidebar-nav">
    <a href="dashboard.php"  class="<?= asm('dashboard', $active) ?>"><span class="ic">📊</span> Dashboard</a>
    <div class="grp">Manajemen</div>
    <a href="pesanan.php"    class="<?= asm('pesanan', $active) ?>"><span class="ic">📦</span> Kelola Pesanan</a>
    <a href="pembayaran.php" class="<?= asm('pembayaran', $active) ?>"><span class="ic">💳</span> Kelola Pembayaran</a>
    <a href="produk.php"     class="<?= asm('produk', $active) ?>"><span class="ic">🛍️</span> Kelola Produk</a>
    <a href="customer.php"   class="<?= asm('customer', $active) ?>"><span class="ic">👥</span> Kelola Customer</a>
    <a href="testimoni.php"  class="<?= asm('testimoni', $active) ?>"><span class="ic">⭐</span> Kelola Testimoni</a>
    <a href="rekening.php"   class="<?= asm('rekening', $active) ?>"><span class="ic">🏦</span> Rekening Bank</a>
    <div class="grp">Akun</div>
    <a href="../index.php"><span class="ic">🌐</span> Lihat Website</a>
  </nav>
  <div class="sidebar-foot">
    <a href="../logout.php" class="btn btn-outline btn-block" style="color:#cfe0f7;border-color:rgba(255,255,255,.25);">Logout</a>
  </div>
</aside>
