<?php
require_once __DIR__ . '/../config/functions.php';
require_login('customer', '../');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('produk.php');
}

$produk_id   = (int) ($_POST['produk_id'] ?? 0);
$qty         = max(1, (int) ($_POST['qty'] ?? 1));
$spesifikasi = trim($_POST['spesifikasi'] ?? '');

if ($spesifikasi === '') {
    set_flash('error', 'Spesifikasi wajib diisi.');
    redirect('pesan.php?id=' . $produk_id);
}

// Ambil produk (harga dari DB, jangan percaya input)
$stmt = mysqli_prepare($conn, "SELECT nama_produk, harga FROM produk WHERE id=? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $produk_id);
mysqli_stmt_execute($stmt);
$p = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$p) {
    set_flash('error', 'Produk tidak ditemukan.');
    redirect('produk.php');
}

// Upload desain (opsional)
$file_path = null;
try {
    $file_path = upload_file($_FILES['file_desain'] ?? [], 'desain',
        ['pdf', 'ai', 'psd', 'jpg', 'jpeg', 'png'], 20);
} catch (RuntimeException $ex) {
    set_flash('error', $ex->getMessage());
    redirect('pesan.php?id=' . $produk_id);
}

// Tambah ke keranjang (session)
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
$_SESSION['cart'][] = [
    'produk_id'   => $produk_id,
    'nama_produk' => $p['nama_produk'],
    'harga'       => (float) $p['harga'],
    'qty'         => $qty,
    'spesifikasi' => $spesifikasi,
    'file_desain' => $file_path,
];

set_flash('success', $p['nama_produk'] . ' ditambahkan ke keranjang.');
redirect('keranjang.php');
?>
