<?php
require_once __DIR__ . '/../config/functions.php';
require_login('customer', '../');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('keranjang.php');
}

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    set_flash('error', 'Keranjang kosong.');
    redirect('keranjang.php');
}

$uid     = (int) current_user()['id'];
$catatan = trim($_POST['catatan'] ?? '');
$total   = 0;
foreach ($cart as $c) {
    $total += $c['harga'] * $c['qty'];
}

mysqli_begin_transaction($conn);
try {
    // 1) Insert pesanan (kode sementara, diperbarui dgn id)
    $tmp = 'TMP';
    $status_p = 'Pesanan Masuk';
    $status_b = 'Menunggu Pembayaran';
    $stmt = mysqli_prepare($conn,
        "INSERT INTO pesanan (kode_pesanan, user_id, total_harga, catatan, status_pesanan, status_pembayaran)
         VALUES (?,?,?,?,?,?)");
    mysqli_stmt_bind_param($stmt, 'sidsss', $tmp, $uid, $total, $catatan, $status_p, $status_b);
    if (!mysqli_stmt_execute($stmt)) throw new Exception('Gagal menyimpan pesanan.');
    $pesanan_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    // 2) Set kode pesanan final (KRT-YYYY-00001)
    $kode = buat_kode_pesanan($pesanan_id);
    $stmt = mysqli_prepare($conn, "UPDATE pesanan SET kode_pesanan=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'si', $kode, $pesanan_id);
    if (!mysqli_stmt_execute($stmt)) throw new Exception('Gagal menetapkan kode pesanan.');
    mysqli_stmt_close($stmt);

    // 3) Insert detail pesanan
    $stmt = mysqli_prepare($conn,
        "INSERT INTO detail_pesanan (pesanan_id, produk_id, nama_produk, qty, harga, spesifikasi, file_desain)
         VALUES (?,?,?,?,?,?,?)");
    foreach ($cart as $c) {
        mysqli_stmt_bind_param($stmt, 'iisidss',
            $pesanan_id, $c['produk_id'], $c['nama_produk'], $c['qty'], $c['harga'],
            $c['spesifikasi'], $c['file_desain']);
        if (!mysqli_stmt_execute($stmt)) throw new Exception('Gagal menyimpan detail pesanan.');
    }
    mysqli_stmt_close($stmt);

    // 4) Tracking awal
    $ket = 'Pesanan Anda telah diterima dan menunggu pembayaran.';
    $st  = 'Pesanan Masuk';
    $stmt = mysqli_prepare($conn,
        "INSERT INTO tracking_pesanan (pesanan_id, status, keterangan) VALUES (?,?,?)");
    mysqli_stmt_bind_param($stmt, 'iss', $pesanan_id, $st, $ket);
    if (!mysqli_stmt_execute($stmt)) throw new Exception('Gagal membuat tracking.');
    mysqli_stmt_close($stmt);

    mysqli_commit($conn);
    unset($_SESSION['cart']);

    set_flash('success', 'Pesanan berhasil dibuat dengan kode ' . $kode . '. Silakan lakukan pembayaran.');
    redirect('detail_pesanan.php?id=' . $pesanan_id);

} catch (Exception $ex) {
    mysqli_rollback($conn);
    set_flash('error', $ex->getMessage());
    redirect('keranjang.php');
}
