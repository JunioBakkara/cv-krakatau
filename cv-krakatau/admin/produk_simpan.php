<?php
require_once __DIR__ . '/../config/functions.php';
require_login('admin', '../');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('produk.php');
}

$id        = (int) ($_POST['id'] ?? 0);
$nama      = trim($_POST['nama_produk'] ?? '');
$kategori  = trim($_POST['kategori'] ?? '');
$harga     = (float) ($_POST['harga'] ?? 0);
$deskripsi = trim($_POST['deskripsi'] ?? '');

if ($nama === '' || $kategori === '') {
    set_flash('error', 'Nama dan kategori wajib diisi.');
    redirect($id ? "produk.php?edit=$id" : 'produk.php');
}

// Upload gambar (opsional)
try {
    $gambar = upload_file($_FILES['gambar'] ?? [], 'produk', ['jpg', 'jpeg', 'png', 'webp'], 20);
} catch (RuntimeException $ex) {
    set_flash('error', $ex->getMessage());
    redirect($id ? "produk.php?edit=$id" : 'produk.php');
}

if ($id > 0) {
    // Update
    if ($gambar) {
        $stmt = mysqli_prepare($conn,
            "UPDATE produk SET nama_produk=?, kategori=?, harga=?, deskripsi=?, gambar=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, 'ssdssi', $nama, $kategori, $harga, $deskripsi, $gambar, $id);
    } else {
        $stmt = mysqli_prepare($conn,
            "UPDATE produk SET nama_produk=?, kategori=?, harga=?, deskripsi=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, 'ssdsi', $nama, $kategori, $harga, $deskripsi, $id);
    }
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    set_flash('success', 'Produk berhasil diperbarui.');
} else {
    // Insert
    $stmt = mysqli_prepare($conn,
        "INSERT INTO produk (nama_produk, kategori, harga, deskripsi, gambar) VALUES (?,?,?,?,?)");
    mysqli_stmt_bind_param($stmt, 'ssdss', $nama, $kategori, $harga, $deskripsi, $gambar);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    set_flash('success', 'Produk baru berhasil ditambahkan.');
}

redirect('produk.php');
?>
