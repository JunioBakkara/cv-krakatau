<?php
require_once __DIR__ . '/../config/functions.php';
require_login('customer', '../');

// Hapus item
if (isset($_GET['hapus'])) {
    $i = (int) $_GET['hapus'];
    if (isset($_SESSION['cart'][$i])) {
        unset($_SESSION['cart'][$i]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
        set_flash('info', 'Item dihapus dari keranjang.');
    }
    redirect('keranjang.php');
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $c) {
    $total += $c['harga'] * $c['qty'];
}

$page_title = 'Keranjang';
$active = 'keranjang';
include __DIR__ . '/partials/header.php';
?>
<div class="page-head">
  <h1>Keranjang <em>Pesanan</em></h1>
  <p>Periksa kembali pesanan Anda sebelum checkout.</p>
</div>

<?php if (empty($cart)): ?>
  <div class="card empty">
    Keranjang masih kosong.<br><br>
    <a href="produk.php" class="btn">Mulai Pesan</a>
  </div>
<?php else: ?>
  <div class="card">
    <div class="table-wrap">
      <table>
        <thead><tr><th>Produk</th><th>Spesifikasi</th><th>Desain</th><th>Harga</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($cart as $i => $c): ?>
          <tr>
            <td><strong><?= e($c['nama_produk']) ?></strong></td>
            <td style="max-width:260px;"><div class="spec-box"><?= e($c['spesifikasi']) ?></div></td>
            <td>
              <?php if ($c['file_desain']): ?>
                <a href="../<?= e($c['file_desain']) ?>" target="_blank" class="btn btn-sm btn-outline">Lihat</a>
              <?php else: ?><span class="muted">—</span><?php endif; ?>
            </td>
            <td><?= rupiah($c['harga']) ?></td>
            <td><?= (int)$c['qty'] ?></td>
            <td><strong><?= rupiah($c['harga'] * $c['qty']) ?></strong></td>
            <td><a href="keranjang.php?hapus=<?= $i ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus item ini?')">Hapus</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr><td colspan="5" class="text-right"><strong>Total</strong></td>
              <td colspan="2"><strong style="color:var(--gold);font-size:1.1rem;"><?= rupiah($total) ?></strong></td></tr>
        </tfoot>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-title">Selesaikan Pesanan</div>
    <form action="proses_checkout.php" method="POST">
      <div class="field">
        <label>Catatan Tambahan (opsional)</label>
        <textarea name="catatan" placeholder="Catatan pengiriman / permintaan khusus..."></textarea>
      </div>
      <div class="flex-between">
        <a href="produk.php" class="btn btn-outline">+ Tambah Produk Lain</a>
        <button type="submit" class="btn btn-success">Checkout & Buat Pesanan →</button>
      </div>
    </form>
  </div>
<?php endif; ?>
<?php include __DIR__ . '/partials/footer.php'; ?>
