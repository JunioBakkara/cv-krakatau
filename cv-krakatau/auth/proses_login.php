<?php
require_once __DIR__ . '/../config/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../login.php');
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$_SESSION['old_email'] = $email;

if ($email === '' || $password === '') {
    set_flash('error', 'Email dan password wajib diisi.');
    redirect('../login.php');
}

$stmt = mysqli_prepare($conn, "SELECT id, nama, email, no_hp, password, role FROM users WHERE email = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$user || !password_verify($password, $user['password'])) {
    set_flash('error', 'Email atau password salah.');
    redirect('../login.php');
}

// Simpan sesi (tanpa hash password)
unset($user['password'], $_SESSION['old_email']);
$_SESSION['user'] = $user;
session_regenerate_id(true);

set_flash('success', 'Selamat datang kembali, ' . $user['nama'] . '!');
redirect($user['role'] === 'admin' ? '../admin/dashboard.php' : '../customer/dashboard.php');
?>
