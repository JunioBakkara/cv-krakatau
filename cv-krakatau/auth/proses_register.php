<?php
require_once __DIR__ . '/../config/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../register.php');
}

$nama  = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$pass  = $_POST['password'] ?? '';
$pass2 = $_POST['password2'] ?? '';

$_SESSION['old_reg'] = ['nama' => $nama, 'email' => $email, 'no_hp' => $no_hp];

// Validasi
if ($nama === '' || $email === '' || $no_hp === '' || $pass === '') {
    set_flash('error', 'Semua kolom wajib diisi.');
    redirect('../register.php');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('error', 'Format email tidak valid.');
    redirect('../register.php');
}
if (strlen($pass) < 6) {
    set_flash('error', 'Password minimal 6 karakter.');
    redirect('../register.php');
}
if ($pass !== $pass2) {
    set_flash('error', 'Konfirmasi password tidak cocok.');
    redirect('../register.php');
}

// Cek email sudah terpakai
$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
if (mysqli_stmt_num_rows($stmt) > 0) {
    mysqli_stmt_close($stmt);
    set_flash('error', 'Email sudah terdaftar. Silakan login.');
    redirect('../register.php');
}
mysqli_stmt_close($stmt);

// Simpan
$hash = password_hash($pass, PASSWORD_DEFAULT);
$role = 'customer';
$stmt = mysqli_prepare($conn, "INSERT INTO users (nama, email, no_hp, password, role) VALUES (?,?,?,?,?)");
mysqli_stmt_bind_param($stmt, 'sssss', $nama, $email, $no_hp, $hash, $role);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    unset($_SESSION['old_reg']);
    set_flash('success', 'Registrasi berhasil! Silakan login.');
    redirect('../login.php');
}

mysqli_stmt_close($stmt);
set_flash('error', 'Terjadi kesalahan, coba lagi.');
redirect('../register.php');
?>
