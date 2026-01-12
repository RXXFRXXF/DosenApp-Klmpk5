<?php
session_start();
include 'includes/db.php';

$id = $_GET['id'];
$query = "DELETE FROM dosen WHERE id = $id";

if (mysqli_query($koneksi, $query)) {
    header("Location: index.php?status=sukses");
} else {
    header("Location: index.php?status=gagal");
}
?>