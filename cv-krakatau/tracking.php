<?php
require_once __DIR__ . '/config/functions.php';

$kode    = trim($_GET['kode'] ?? '');
$pesanan = null;
$tracks  = [];
$dicari  = ($kode !== '');

if ($dicari) {
    $stmt = mysqli_prepare($conn,
        "SELECT p.*, u.nama AS nama_user
         FROM pesanan p JOIN users u ON u.id = p.user_id
         WHERE p.kode_pesanan = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $kode);
    mysqli_stmt_execute($stmt);
    $pesanan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if ($pesanan) {
        $stmt = mysqli_prepare($conn,
            "SELECT * FROM tracking_pesanan WHERE pesanan_id = ? ORDER BY waktu ASC, id ASC");
        mysqli_stmt_bind_param($stmt, 'i', $pesanan['id']);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        while ($t = mysqli_fetch_assoc($res)) $tracks[] = $t;
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Lacak Pesanan — CV. Krakatau</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="assets/css/style.css"/>
  <link rel="stylesheet" href="assets/css/app.css?v=2"/>
  <style>
    .trk-wrap{max-width:760px;margin:0 auto;padding:7rem 1.4rem 4rem;}
    .trk-head{text-align:center;margin-bottom:2rem;}
    .trk-head h1{font-family:'Playfair Display',serif;font-size:2.2rem;color:var(--ink);margin:0 0 .5rem;}
    .trk-head h1 em{color:var(--gold);font-style:italic;}
    .trk-head p{color:var(--gray);}
    .trk-form{display:flex;gap:.6rem;max-width:520px;margin:0 auto 2rem;}
    .trk-form input{flex:1;padding:.85rem 1rem;border:1px solid var(--border);border-radius:8px;font-family:'DM Sans',sans-serif;font-size:.95rem;}
    .trk-back{display:inline-block;margin-top:2rem;color:var(--gray);text-decoration:none;font-weight:600;}
    .trk-back:hover{color:var(--gold);}
  </style>
</head>
<body style="background:var(--paper);">
  <div class="trk-wrap">
    <div class="trk-head">
      <h1>Lacak <em>Pesanan</em></h1>
      <p>Masukkan kode pesanan Anda (contoh: KRT-2026-00001) untuk melihat status terkini.</p>
    </div>

    <form method="GET" class="trk-form">
      <input type="text" name="kode" value="<?= e($kode) ?>" placeholder="KRT-2026-00001" required/>
      <button type="submit" class="btn">Lacak</button>
    </form>

    <?php if ($dicari && !$pesanan): ?>
      <div class="alert alert-error">Pesanan dengan kode <strong><?= e($kode) ?></strong> tidak ditemukan. Periksa kembali kode Anda.</div>
    <?php elseif ($pesanan): ?>
      <div class="card">
        <div class="flex-between">
          <div>
            <div class="card-title" style="margin-bottom:.3rem;">Pesanan <span class="kode"><?= e($pesanan['kode_pesanan']) ?></span></div>
            <p class="muted" style="margin:0;">Atas nama <?= e($pesanan['nama_user']) ?> · <?= date('d M Y', strtotime($pesanan['created_at'])) ?></p>
          </div>
          <span class="badge <?= badge_pesanan($pesanan['status_pesanan']) ?>"><?= e($pesanan['status_pesanan']) ?></span>
        </div>

        <div class="divline"></div>
        <div class="kv"><span>Status Pembayaran</span>
          <strong><span class="badge <?= badge_pembayaran($pesanan['status_pembayaran']) ?>"><?= e($pesanan['status_pembayaran']) ?></span></strong></div>
        <div class="kv"><span>Total</span><strong><?= rupiah($pesanan['total_harga']) ?></strong></div>

        <div class="divline"></div>
        <div class="card-title" style="font-size:1rem;">Riwayat Tracking</div>
        <?php if (empty($tracks)): ?>
          <p class="muted">Belum ada riwayat tracking.</p>
        <?php else: ?>
          <div class="timeline">
            <?php foreach ($tracks as $k => $t):
              $cls = ($k === count($tracks) - 1) ? 'current' : 'done';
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
    <?php endif; ?>

    <div style="text-align:center;">
      <a href="index.php" class="trk-back">← Kembali ke Beranda</a>
    </div>
  </div>
</body>
</html>
