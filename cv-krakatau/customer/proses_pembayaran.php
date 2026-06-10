<?php
require_once __DIR__ . '/../config/functions.php';
require_login('customer', '../');
$uid = (int) current_user()['id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('pesanan.php');
}

$pesanan_id = (int) ($_POST['pesanan_id'] ?? 0);
$metode     = trim($_POST['metode'] ?? '');

// Pastikan pesanan milik user
$stmt = mysqli_prepare($conn, "SELECT id, total_harga, status_pembayaran FROM pesanan WHERE id=? AND user_id=? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'ii', $pesanan_id, $uid);
mysqli_stmt_execute($stmt);
$o = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$o) {
    set_flash('error', 'Pesanan tidak ditemukan.');
    redirect('pesanan.php');
}
if (!in_array($o['status_pembayaran'], ['Menunggu Pembayaran', 'Pembayaran Ditolak'], true)) {
    set_flash('error', 'Pesanan ini tidak dapat dibayar lagi.');
    redirect('detail_pesanan.php?id=' . $pesanan_id);
}
if ($metode === '') {
    set_flash('error', 'Metode pembayaran wajib diisi.');
    redirect('detail_pesanan.php?id=' . $pesanan_id);
}

// Upload bukti
try {
    $bukti = upload_file($_FILES['bukti'] ?? [], 'bukti', ['jpg', 'jpeg', 'png', 'pdf'], 20);
} catch (RuntimeException $ex) {
    set_flash('error', $ex->getMessage());
    redirect('detail_pesanan.php?id=' . $pesanan_id);
}
if (!$bukti) {
    set_flash('error', 'Bukti pembayaran wajib diunggah.');
    redirect('detail_pesanan.php?id=' . $pesanan_id);
}

mysqli_begin_transaction($conn);
try {
    $jumlah = (float) $o['total_harga'];
    $stmt = mysqli_prepare($conn,
        "INSERT INTO pembayaran (pesanan_id, metode, jumlah, bukti, status_verifikasi)
         VALUES (?,?,?,?, 'Menunggu Verifikasi')");
    mysqli_stmt_bind_param($stmt, 'isds', $pesanan_id, $metode, $jumlah, $bukti);
    if (!mysqli_stmt_execute($stmt)) throw new Exception('Gagal menyimpan pembayaran.');
    mysqli_stmt_close($stmt);

    $stmt = mysqli_prepare($conn,
        "UPDATE pesanan SET status_pembayaran='Menunggu Verifikasi', bukti_pembayaran=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'si', $bukti, $pesanan_id);
    if (!mysqli_stmt_execute($stmt)) throw new Exception('Gagal memperbarui status.');
    mysqli_stmt_close($stmt);

    mysqli_commit($conn);
    set_flash('success', 'Bukti pembayaran terkirim. Menunggu verifikasi admin.');
} catch (Exception $ex) {
    mysqli_rollback($conn);
    set_flash('error', $ex->getMessage());
}
redirect('detail_pesanan.php?id=' . $pesanan_id);
?>
