<?php
require_once __DIR__ . '/../config/functions.php';
require_login('admin', '../');

$id = (int) ($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = mysqli_prepare($conn, "DELETE FROM produk WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    set_flash('success', 'Produk berhasil dihapus.');
}
redirect('produk.php');
