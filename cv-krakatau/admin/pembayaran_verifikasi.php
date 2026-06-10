<?php
require_once __DIR__ . '/../config/functions.php';
require_login('admin', '../');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('pembayaran.php');
}

$pesanan_id    = (int) ($_POST['pesanan_id'] ?? 0);
$pembayaran_id = (int) ($_POST['pembayaran_id'] ?? 0);
$aksi          = $_POST['aksi'] ?? '';
$catatan_admin = trim($_POST['catatan_admin'] ?? '');

if ($pesanan_id <= 0 || $pembayaran_id <= 0 || !in_array($aksi, ['terima', 'tolak'], true)) {
    set_flash('error', 'Permintaan verifikasi tidak valid.');
    redirect('pembayaran.php');
}

if ($aksi === 'tolak' && $catatan_admin === '') {
    set_flash('error', 'Alasan penolakan wajib diisi.');
    redirect('pesanan_detail.php?id=' . $pesanan_id);
}

// Tentukan nilai status sesuai aksi
if ($aksi === 'terima') {
    $status_verif  = 'Diterima';
    $status_bayar  = 'Pembayaran Diterima';
    $catatan_admin = null;
} else {
    $status_verif  = 'Ditolak';
    $status_bayar  = 'Pembayaran Ditolak';
}

mysqli_begin_transaction($conn);
try {
    // 1. Update record pembayaran
    $stmt = mysqli_prepare($conn,
        "UPDATE pembayaran SET status_verifikasi=?, catatan_admin=? WHERE id=? AND pesanan_id=?");
    mysqli_stmt_bind_param($stmt, 'ssii', $status_verif, $catatan_admin, $pembayaran_id, $pesanan_id);
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception('Gagal memperbarui pembayaran.');
    }
    if (mysqli_stmt_affected_rows($stmt) === 0) {
        throw new Exception('Data pembayaran tidak ditemukan.');
    }
    mysqli_stmt_close($stmt);

    // 2. Update status pembayaran pada pesanan
    $stmt = mysqli_prepare($conn, "UPDATE pesanan SET status_pembayaran=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'si', $status_bayar, $pesanan_id);
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception('Gagal memperbarui status pesanan.');
    }
    mysqli_stmt_close($stmt);

    mysqli_commit($conn);
    set_flash('success', $aksi === 'terima'
        ? 'Pembayaran berhasil diterima.'
        : 'Pembayaran ditolak. Customer dapat mengunggah ulang bukti.');
} catch (Exception $ex) {
    mysqli_rollback($conn);
    set_flash('error', $ex->getMessage());
}

redirect('pesanan_detail.php?id=' . $pesanan_id);
