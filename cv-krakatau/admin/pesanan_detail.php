<?php
require_once __DIR__ . '/../config/functions.php';
require_login('admin', '../');

$id = (int) ($_GET['id'] ?? 0);

// Ambil pesanan + data customer
$stmt = mysqli_prepare($conn,
    "SELECT p.*, u.nama AS nama_user, u.email, u.no_hp
     FROM pesanan p JOIN users u ON u.id = p.user_id
     WHERE p.id=? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$o = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$o) {
    set_flash('error', 'Pesanan tidak ditemukan.');
    redirect('pesanan.php');
}

// Item pesanan
$stmt = mysqli_prepare($conn, "SELECT * FROM detail_pesanan WHERE pesanan_id=?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$items = mysqli_stmt_get_result($stmt);

// Tracking
$stmt2 = mysqli_prepare($conn, "SELECT * FROM tracking_pesanan WHERE pesanan_id=? ORDER BY waktu ASC, id ASC");
mysqli_stmt_bind_param($stmt2, 'i', $id);
mysqli_stmt_execute($stmt2);
$tracks = mysqli_stmt_get_result($stmt2);
$track_rows = [];
while ($t = mysqli_fetch_assoc($tracks)) $track_rows[] = $t;
mysqli_stmt_close($stmt2);

// Pembayaran terakhir
$stmt3 = mysqli_prepare($conn, "SELECT * FROM pembayaran WHERE pesanan_id=? ORDER BY id DESC LIMIT 1");
mysqli_stmt_bind_param($stmt3, 'i', $id);
mysqli_stmt_execute($stmt3);
$bayar = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt3));
mysqli_stmt_close($stmt3);

$all_status   = status_tracking_list();
$current_status = $o['status_pesanan'];

$page_title = 'Detail Pesanan';
$active = 'pesanan';
include __DIR__ . '/partials/header.php';
?>
<div class="page-head">
  <div class="flex-between">
    <div>
      <h1>Pesanan <span class="kode"><?= e($o['kode_pesanan']) ?></span></h1>
      <p>Dibuat <?= date('d M Y H:i', strtotime($o['created_at'])) ?> WIB</p>
    </div>
    <a href="pesanan.php" class="btn btn-outline btn-sm">← Kembali</a>
  </div>
</div>

<div style="display:grid;grid-template-columns:1.4fr 1fr;gap:1.4rem;align-items:start;">
  <!-- KIRI -->
  <div>
    <!-- Customer -->
    <div class="card">
      <div class="card-title">Data Customer</div>
      <div class="kv"><span>Nama</span><strong><?= e($o['nama_user']) ?></strong></div>
      <div class="kv"><span>Email</span><strong><?= e($o['email']) ?></strong></div>
      <div class="kv"><span>No. HP</span><strong><?= e($o['no_hp'] ?: '—') ?></strong></div>
    </div>

    <!-- Item -->
    <div class="card">
      <div class="card-title">Item Pesanan</div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Produk</th><th>Spesifikasi</th><th>Desain</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
          <tbody>
          <?php while ($it = mysqli_fetch_assoc($items)): ?>
            <tr>
              <td><strong><?= e($it['nama_produk']) ?></strong></td>
              <td style="max-width:220px;"><div class="spec-box"><?= e($it['spesifikasi']) ?></div></td>
              <td><?php if ($it['file_desain']): ?>
                <a href="../<?= e($it['file_desain']) ?>" target="_blank" class="btn btn-sm btn-outline">Unduh</a>
              <?php else: ?><span class="muted">—</span><?php endif; ?></td>
              <td><?= rupiah($it['harga']) ?></td>
              <td><?= (int)$it['qty'] ?></td>
              <td><strong><?= rupiah($it['harga'] * $it['qty']) ?></strong></td>
            </tr>
          <?php endwhile; ?>
          </tbody>
          <tfoot>
            <tr><td colspan="5" class="text-right"><strong>Total</strong></td>
                <td><strong style="color:var(--gold);"><?= rupiah($o['total_harga']) ?></strong></td></tr>
          </tfoot>
        </table>
      </div>
      <?php if ($o['catatan']): ?>
        <div class="mt-1"><strong>Catatan customer:</strong> <span class="muted"><?= e($o['catatan']) ?></span></div>
      <?php endif; ?>
    </div>

    <!-- Verifikasi Pembayaran -->
    <div class="card">
      <div class="card-title">Verifikasi Pembayaran</div>
      <p>Status: <span class="badge <?= badge_pembayaran($o['status_pembayaran']) ?>"><?= e($o['status_pembayaran']) ?></span></p>

      <?php if ($bayar): ?>
        <div class="divline"></div>
        <div class="kv"><span>Metode / Pengirim</span><strong><?= e($bayar['metode']) ?></strong></div>
        <div class="kv"><span>Jumlah</span><strong><?= rupiah($bayar['jumlah']) ?></strong></div>
        <div class="kv"><span>Dikirim</span><strong><?= date('d M Y H:i', strtotime($bayar['created_at'])) ?> WIB</strong></div>
        <?php if ($bayar['bukti']): ?>
          <div class="mt-1"><a href="../<?= e($bayar['bukti']) ?>" target="_blank" class="btn btn-sm btn-outline">Lihat Bukti Transfer</a></div>
        <?php endif; ?>

        <?php if ($o['status_pembayaran'] === 'Menunggu Verifikasi'): ?>
          <div class="divline"></div>
          <div class="actions">
            <form action="pembayaran_verifikasi.php" method="POST" onsubmit="return confirm('Terima pembayaran ini?');">
              <input type="hidden" name="pesanan_id" value="<?= (int)$o['id'] ?>"/>
              <input type="hidden" name="pembayaran_id" value="<?= (int)$bayar['id'] ?>"/>
              <input type="hidden" name="aksi" value="terima"/>
              <button class="btn btn-success btn-sm" type="submit">✓ Terima Pembayaran</button>
            </form>
            <button type="button" class="btn btn-danger btn-sm" onclick="document.getElementById('tolakBox').style.display='block';">✕ Tolak</button>
          </div>
          <div id="tolakBox" style="display:none;" class="mt-1">
            <form action="pembayaran_verifikasi.php" method="POST">
              <input type="hidden" name="pesanan_id" value="<?= (int)$o['id'] ?>"/>
              <input type="hidden" name="pembayaran_id" value="<?= (int)$bayar['id'] ?>"/>
              <input type="hidden" name="aksi" value="tolak"/>
              <div class="field">
                <label>Alasan Penolakan</label>
                <input type="text" name="catatan_admin" placeholder="Contoh: Nominal tidak sesuai" required/>
              </div>
              <button class="btn btn-danger btn-sm" type="submit">Konfirmasi Tolak</button>
            </form>
          </div>
        <?php elseif ($o['status_pembayaran'] === 'Pembayaran Diterima'): ?>
          <div class="alert alert-success mt-1">✓ Pembayaran sudah diterima.</div>
        <?php elseif ($o['status_pembayaran'] === 'Pembayaran Ditolak'): ?>
          <div class="alert alert-error mt-1">Pembayaran ditolak<?= $bayar['catatan_admin'] ? ': ' . e($bayar['catatan_admin']) : '' ?>. Menunggu customer mengunggah ulang.</div>
        <?php endif; ?>
      <?php else: ?>
        <div class="alert alert-info mt-1">Customer belum mengunggah bukti pembayaran.</div>
      <?php endif; ?>
    </div>
  </div>

  <!-- KANAN: Kelola Tracking -->
  <div class="card">
    <div class="card-title">Perbarui Tracking</div>
    <p class="muted mb-1">Status saat ini:
      <span class="badge <?= badge_pesanan($current_status) ?>"><?= e($current_status) ?></span></p>

    <form action="tracking_simpan.php" method="POST">
      <input type="hidden" name="pesanan_id" value="<?= (int)$o['id'] ?>"/>
      <div class="field">
        <label>Status Baru</label>
        <select name="status" required>
          <?php foreach ($all_status as $s): ?>
            <option value="<?= e($s) ?>" <?= $s === $current_status ? 'selected' : '' ?>><?= e($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label>Keterangan (opsional)</label>
        <input type="text" name="keterangan" placeholder="Contoh: Sedang dicetak di mesin offset"/>
      </div>
      <button type="submit" class="btn btn-block">Tambah Update Tracking</button>
    </form>

    <div class="divline"></div>
    <div class="card-title" style="font-size:1rem;">Riwayat Tracking</div>
    <?php if (empty($track_rows)): ?>
      <p class="muted">Belum ada riwayat.</p>
    <?php else: ?>
      <div class="timeline">
        <?php foreach ($track_rows as $k => $t):
          $cls = ($k === count($track_rows) - 1) ? 'current' : 'done';
        ?>
          <div class="tl-item <?= $cls ?>">
            <div class="tl-status"><?= e($t['status']) ?></div>
            <?php if ($t['keterangan']): ?><div class="tl-note"><?= e($t['keterangan']) ?></div><?php endif; ?>
            <div class="tl-time"><?= date('d M Y · H:i', strtotime($t['waktu'])) ?> WIB</div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php
mysqli_stmt_close($stmt);
include __DIR__ . '/partials/footer.php';
?>
