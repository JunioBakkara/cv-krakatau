<?php
require_once __DIR__ . '/../config/functions.php';
require_login(null, '../');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../customer/profil.php');
}

$uid   = (int) current_user()['id'];
$role  = user_role();
$back  = $role === 'admin' ? '../admin/dashboard.php' : '../customer/profil.php';

$nama  = trim($_POST['nama'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$pass  = $_POST['password'] ?? '';
$pass2 = $_POST['password2'] ?? '';

if ($nama === '' || $no_hp === '') {
    set_flash('error', 'Nama dan nomor HP wajib diisi.');
    redirect($back);
}

// Update data dasar
$stmt = mysqli_prepare($conn, "UPDATE users SET nama = ?, no_hp = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'ssi', $nama, $no_hp, $uid);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// Update password bila diisi
if ($pass !== '') {
    if (strlen($pass) < 6) {
        set_flash('error', 'Password baru minimal 6 karakter.');
        redirect($back);
    }
    if ($pass !== $pass2) {
        set_flash('error', 'Konfirmasi password tidak cocok.');
        redirect($back);
    }
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'si', $hash, $uid);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// Sinkron sesi
$_SESSION['user']['nama']  = $nama;
$_SESSION['user']['no_hp'] = $no_hp;

set_flash('success', 'Profil berhasil diperbarui.');
redirect($back);
?>
