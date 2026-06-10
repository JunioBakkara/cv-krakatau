<?php
require_once __DIR__ . '/../config/functions.php';
require_login('admin', '../');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('rekening.php');
}

$id          = (int) ($_POST['id'] ?? 0);
$bank        = trim($_POST['bank'] ?? '');
$no_rekening = trim($_POST['no_rekening'] ?? '');
$atas_nama   = trim($_POST['atas_nama'] ?? '');
$aktif       = isset($_POST['aktif']) ? 1 : 0;

if ($bank === '' || $no_rekening === '' || $atas_nama === '') {
    set_flash('error', 'Semua field rekening wajib diisi.');
    redirect($id > 0 ? 'rekening.php?edit=' . $id : 'rekening.php');
}

if ($id > 0) {
    $stmt = mysqli_prepare($conn,
        "UPDATE rekening SET bank=?, no_rekening=?, atas_nama=?, aktif=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'sssii', $bank, $no_rekening, $atas_nama, $aktif, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    set_flash($ok ? 'success' : 'error', $ok ? 'Rekening diperbarui.' : 'Gagal memperbarui rekening.');
} else {
    $stmt = mysqli_prepare($conn,
        "INSERT INTO rekening (bank, no_rekening, atas_nama, aktif) VALUES (?,?,?,?)");
    mysqli_stmt_bind_param($stmt, 'sssi', $bank, $no_rekening, $atas_nama, $aktif);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    set_flash($ok ? 'success' : 'error', $ok ? 'Rekening ditambahkan.' : 'Gagal menambah rekening.');
}

redirect('rekening.php');
