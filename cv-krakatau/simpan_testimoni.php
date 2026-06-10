<?php
require_once __DIR__ . '/config/functions.php';

// Hanya customer yang login yang boleh mengirim testimoni.
if (!is_login() || user_role() !== 'customer') {
    echo "<script>alert('Silakan login sebagai customer terlebih dahulu untuk mengirim testimoni.');window.location='login.php';</script>";
    exit;
}

$uid = (int) current_user()['id'];

// Wajib memiliki minimal satu pesanan dengan pembayaran sudah diterima.
$stmt = mysqli_prepare($conn,
    "SELECT COUNT(*) AS n FROM pesanan WHERE user_id=? AND status_pembayaran='Pembayaran Diterima'");
mysqli_stmt_bind_param($stmt, 'i', $uid);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (((int) $row['n']) === 0) {
    echo "<script>alert('Anda hanya dapat mengirim testimoni setelah memiliki pesanan yang pembayarannya telah diterima.');window.location='index.php#testimonials';</script>";
    exit;
}

// Nama diambil dari akun yang login (tidak mempercayai input nama dari form).
$nama     = current_user()['nama'];
$komentar = trim($_POST['komentar'] ?? '');
$rating   = (int) ($_POST['rating'] ?? 0);

if ($komentar === '' || $rating < 1 || $rating > 5) {
    echo "<script>alert('Komentar dan rating wajib diisi dengan benar.');window.location='index.php#testimonials';</script>";
    exit;
}

// Simpan dengan prepared statement (status default 'tampil' dari skema DB).
$stmt = mysqli_prepare($conn, "INSERT INTO testimoni (nama, komentar, rating) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, 'ssi', $nama, $komentar, $rating);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($ok) {
    echo "<script>alert('Terima kasih! Testimoni Anda berhasil dikirim.');window.location='index.php#testimonials';</script>";
} else {
    echo "<script>alert('Maaf, gagal menyimpan testimoni. Silakan coba lagi.');window.location='index.php#testimonials';</script>";
}
