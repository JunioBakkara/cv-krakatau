<?php
/**
 * Koneksi database MySQL (MySQLi)
 * Sesuaikan kredensial bila berbeda di server Anda.
 */

$host = "localhost";
$user = "root";
$pass = "";
$db   = "cv_krakatau";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>
