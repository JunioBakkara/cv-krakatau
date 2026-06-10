<?php
/** customer/partials/sidebar.php — gunakan $active untuk highlight */
$active = $active ?? '';
function csm($k, $a) { return $k === $a ? 'active' : ''; }
?>
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <img src="../assets/Images/logohd.jpeg" alt="Logo"/>
    <div>
      <div class="t">CV. Krakatau</div>
      <div class="s">Customer Area</div>
    </div>
  </div>
  <nav class="sidebar-nav">
    <a href="dashboard.php"      class="<?= csm('dashboard', $active) ?>"><span class="ic">🏠</span> Dashboard</a>
    <a href="produk.php"         class="<?= csm('produk', $active) ?>"><span class="ic">🛍️</span> Pesan Produk</a>
    <a href="keranjang.php"      class="<?= csm('keranjang', $active) ?>"><span class="ic">🧾</span> Keranjang</a>
    <a href="pesanan.php"        class="<?= csm('pesanan', $active) ?>"><span class="ic">📦</span> Pesanan Saya</a>
    <div class="grp">Akun</div>
    <a href="profil.php"         class="<?= csm('profil', $active) ?>"><span class="ic">👤</span> Edit Profil</a>
    <a href="../index.php"><span class="ic">🌐</span> Lihat Website</a>
  </nav>
  <div class="sidebar-foot">
    <a href="../logout.php" class="btn btn-outline btn-block" style="color:#cfe0f7;border-color:rgba(255,255,255,.25);">Logout</a>
  </div>
</aside>
