<?php
require_once __DIR__ . '/../config/functions.php';
require_login('customer', '../');
$uid = (int) current_user()['id'];
$id  = (int) ($_GET['id'] ?? 0);

// Ambil pesanan milik user ini saja
$stmt = mysqli_prepare($conn, "SELECT * FROM pesanan WHERE id=? AND user_id=? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'ii', $id, $uid);
mysqli_stmt_execute($stmt);
$o = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$o) {
    set_flash('error', 'Pesanan tidak ditemukan.');
    redirect('pesanan.php');
}

// Detail item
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

// Pembayaran terakhir
$stmt3 = mysqli_prepare($conn, "SELECT * FROM pembayaran WHERE pesanan_id=? ORDER BY id DESC LIMIT 1");
mysqli_stmt_bind_param($stmt3, 'i', $id);
mysqli_stmt_execute($stmt3);
$bayar = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt3));
mysqli_stmt_close($stmt3);

// Rekening aktif
$rekening = mysqli_query($conn, "SELECT * FROM rekening WHERE aktif=1 ORDER BY bank");

$all_status = status_tracking_list();
$current_status = $o['status_pesanan'];
$current_idx = array_search($current_status, $all_status, true);
$boleh_bayar = in_array($o['status_pembayaran'], ['Menunggu Pembayaran', 'Pembayaran Ditolak'], true);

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
        <div class="mt-1"><strong>Catatan:</strong> <span class="muted"><?= e($o['catatan']) ?></span></div>
      <?php endif; ?>
    </div>

    <!-- PEMBAYARAN -->
    <div class="card">
      <div class="card-title">Pembayaran</div>
      <p>Status: <span class="badge <?= badge_pembayaran($o['status_pembayaran']) ?>"><?= e($o['status_pembayaran']) ?></span></p>

      <?php if ($bayar && $bayar['catatan_admin'] && $o['status_pembayaran'] === 'Pembayaran Ditolak'): ?>
        <div class="alert alert-error mt-1">Ditolak: <?= e($bayar['catatan_admin']) ?></div>
      <?php endif; ?>

      <?php if ($boleh_bayar): ?>
        <div class="divline"></div>
        <p class="mb-1"><strong>Transfer ke salah satu rekening berikut sejumlah <?= rupiah($o['total_harga']) ?>:</strong></p>
        <?php while ($r = mysqli_fetch_assoc($rekening)): ?>
          <div class="bank-card">
            <div>
              <div class="bank"><?= e($r['bank']) ?></div>
              <div class="muted" style="font-size:.8rem;">a.n. <?= e($r['atas_nama']) ?></div>
            </div>
            <div class="no"><?= e($r['no_rekening']) ?></div>
          </div>
        <?php endwhile; ?>

        <div class="divline"></div>
        <form action="proses_pembayaran.php" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="pesanan_id" value="<?= (int)$o['id'] ?>"/>
          <div class="field">
            <label>Metode / Bank Pengirim</label>
            <input type="text" name="metode" placeholder="Contoh: BCA - Budi" required/>
          </div>
          <div class="field">
            <label>Upload Bukti Transfer</label>
            <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf" required/>
            <div class="hint">Format JPG, PNG, atau PDF. Maks 20 MB.</div>
          </div>
          <button type="submit" class="btn btn-success btn-block">Kirim Bukti Pembayaran</button>
        </form>
      <?php elseif ($o['status_pembayaran'] === 'Menunggu Verifikasi'): ?>
        <div class="alert alert-info mt-1">Bukti pembayaran sedang diverifikasi admin. Mohon menunggu.</div>
        <?php if ($bayar && $bayar['bukti']): ?>
          <a href="../<?= e($bayar['bukti']) ?>" target="_blank" class="btn btn-sm btn-outline">Lihat Bukti Terkirim</a>
        <?php endif; ?>
      <?php elseif ($o['status_pembayaran'] === 'Pembayaran Diterima'): ?>
        <div class="alert alert-success mt-1">✓ Pembayaran telah diterima. Pesanan Anda diproses.</div>
      <?php endif; ?>
    </div>
  </div>

  <!-- KANAN: TRACKING -->
  <div class="card">
    <div class="card-title">Tracking Pesanan</div>
    <p class="muted mb-1">Status saat ini:
      <span class="badge <?= badge_pesanan($current_status) ?>"><?= e($current_status) ?></span></p>
    <div class="divline"></div>

    <?php if (empty($track_rows)): ?>
      <p class="muted">Belum ada riwayat tracking.</p>
    <?php else: ?>
      <div class="timeline">
        <?php foreach ($track_rows as $k => $t):
          $idx = array_search($t['status'], $all_status, true);
          $cls = 'done';
          if ($k === count($track_rows) - 1) $cls = 'current';
        ?>
          <div class="tl-item <?= $cls ?>">
            <div class="tl-status"><?= e($t['status']) ?></div>
            <?php if ($t['keterangan']): ?><div class="tl-note"><?= e($t['keterangan']) ?></div><?php endif; ?>
            <div class="tl-time"><?= date('d M Y · H:i', strtotime($t['waktu'])) ?> WIB</div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="divline"></div>
    <div class="muted" style="font-size:.82rem;">Tahapan: <?= implode(' → ', $all_status) ?></div>
  </div>
</div>
<?php
mysqli_stmt_close($stmt);
mysqli_stmt_close($stmt2);
include __DIR__ . '/partials/footer.php';
?>
