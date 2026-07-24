<?php
// ==========================================
// KONFIGURASI DATABASE KAMPUS UMRI
// ==========================================
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_hamzah";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>