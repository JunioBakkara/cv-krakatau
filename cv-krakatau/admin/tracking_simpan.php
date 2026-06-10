<?php
require_once __DIR__ . '/../config/functions.php';
require_login('admin', '../');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('pesanan.php');
}

$pesanan_id = (int) ($_POST['pesanan_id'] ?? 0);
$status     = trim($_POST['status'] ?? '');
$keterangan = trim($_POST['keterangan'] ?? '');

// Validasi status harus dari daftar resmi
if ($pesanan_id <= 0 || !in_array($status, status_tracking_list(), true)) {
    set_flash('error', 'Data tracking tidak valid.');
    redirect('pesanan.php');
}

// Pastikan pesanan ada
$stmt = mysqli_prepare($conn, "SELECT id FROM pesanan WHERE id=? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $pesanan_id);
mysqli_stmt_execute($stmt);
$ada = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$ada) {
    set_flash('error', 'Pesanan tidak ditemukan.');
    redirect('pesanan.php');
}

mysqli_begin_transaction($conn);
try {
    // 1. Insert riwayat tracking
    $stmt = mysqli_prepare($conn,
        "INSERT INTO tracking_pesanan (pesanan_id, status, keterangan, waktu) VALUES (?,?,?,NOW())");
    mysqli_stmt_bind_param($stmt, 'iss', $pesanan_id, $status, $keterangan);
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception('Gagal menyimpan tracking.');
    }
    mysqli_stmt_close($stmt);

    // 2. Update status pesanan
    $stmt = mysqli_prepare($conn, "UPDATE pesanan SET status_pesanan=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'si', $status, $pesanan_id);
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception('Gagal memperbarui status pesanan.');
    }
    mysqli_stmt_close($stmt);

    mysqli_commit($conn);
    set_flash('success', 'Tracking diperbarui menjadi: ' . $status);
} catch (Exception $ex) {
    mysqli_rollback($conn);
    set_flash('error', $ex->getMessage());
}

redirect('pesanan_detail.php?id=' . $pesanan_id);
