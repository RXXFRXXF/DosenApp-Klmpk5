<?php
include 'db.php';

// Fungsi untuk menghitung total dosen secara dinamis
function hitungTotalDosen() {
    global $koneksi;
    $query = "SELECT COUNT(*) as total FROM dosen";
    $result = mysqli_query($koneksi, $query);
    $data = mysqli_fetch_assoc($result);
    return $data['total'];
}
?>