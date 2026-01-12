<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_universitas"; // Sesuaikan dengan nama database yang buat di phpMyAdmin

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>