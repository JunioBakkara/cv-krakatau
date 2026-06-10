<?php
require_once __DIR__ . '/../config/functions.php';
require_login('customer', '../');

$id = (int) ($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT * FROM produk WHERE id=? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$p = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$p) {
    set_flash('error', 'Produk tidak ditemukan.');
    redirect('produk.php');
}

$page_title = 'Form Pemesanan';
$active = 'produk';
include __DIR__ . '/partials/header.php';
?>
<div class="page-head">
  <h1>Pesan: <em><?= e($p['nama_produk']) ?></em></h1>
  <p>Lengkapi spesifikasi dan unggah file desain Anda.</p>
</div>

<div style="display:grid;grid-template-columns:280px 1fr;gap:1.4rem;align-items:start;">
  <div class="card">
    <div class="prod-thumb" style="border-radius:10px;">
      <img src="../<?= e($p['gambar'] ?: 'assets/Images/logohd.jpeg') ?>" alt=""/>
    </div>
    <div class="prod-cat mt-1"><?= e($p['kategori']) ?></div>
    <div class="prod-name"><?= e($p['nama_produk']) ?></div>
    <div class="prod-desc"><?= e($p['deskripsi']) ?></div>
    <div class="prod-price"><?= rupiah($p['harga']) ?> <span class="muted" style="font-size:.7rem;font-weight:400;">/ unit</span></div>
  </div>

  <div class="card">
    <div class="card-title">Spesifikasi Pesanan</div>
    <form action="proses_pesan.php" method="POST" enctype="multipart/form-data" autocomplete="off">
      <input type="hidden" name="produk_id" value="<?= (int)$p['id'] ?>"/>
      <div class="field">
        <label>Jumlah (Qty)</label>
        <input type="number" name="qty" min="1" value="1" required/>
        <div class="hint">Harga satuan <?= rupiah($p['harga']) ?>.</div>
      </div>
      <div class="field">
        <label>Spesifikasi / Catatan</label>
        <textarea name="spesifikasi" placeholder="Contoh: Ukuran A5, bahan art paper 150gsm, full color 2 sisi, laminasi doff..." required></textarea>
      </div>
      <div class="field">
        <label>Upload File Desain</label>
        <input type="file" name="file_desain" accept=".pdf,.ai,.psd,.jpg,.jpeg,.png"/>
        <div class="hint">Format: PDF, AI, PSD, JPG, PNG. Maksimal 20 MB. (Boleh dikosongkan bila desain menyusul.)</div>
      </div>
      <div class="actions">
        <button type="submit" class="btn">+ Tambah ke Keranjang</button>
        <a href="produk.php" class="btn btn-outline">Kembali</a>
      </div>
    </form>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
