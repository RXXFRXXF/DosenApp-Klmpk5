<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: auth/login.php"); exit; }
include 'includes/db.php';
include 'includes/functions.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ringkasan Sistem - DosenApp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar p-4 shadow">
            <h4 class="fw-bold mb-4" style="color: #10b981;">DosenApp</h4>
            <hr>
            <a href="dashboard.php" class="btn btn-light w-100 mb-2 text-start">Dashboard</a>
            <a href="index.php" class="btn btn-outline-light w-100 mb-3 text-start">Data Dosen</a>
            <hr>
            <a href="auth/logout.php" class="btn btn-danger w-100 mt-5">Logout</a>
        </div>

        <div class="col-md-10 p-5 bg-light">
            <h2 class="fw-bold mb-4">Selamat Datang, Admin!</h2>
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm p-4" style="border-left: 5px solid #10b981 !important;">
                        <h6 class="text-secondary uppercase">Total Dosen Saat Ini</h6>
                        <h1 class="display-4 fw-bold" style="color: #10b981;"><?php echo hitungTotalDosen(); ?></h1>
                        <p class="text-muted mb-0">Data terverifikasi dalam sistem</p>
                    </div>
                </div>

                <div class="col-md-8 mb-4">
                    <div class="card border-0 shadow-sm p-4">
                        <h5 class="fw-bold">Petunjuk Penggunaan</h5>
                        <ul class="text-secondary">
                            <li>Gunakan menu <b>Data Dosen</b> untuk melihat, menambah, atau mengubah informasi.</li>
                            <li>Fitur <b>Pencarian</b> tersedia di halaman utama data dosen.</li>
                            <li>Sistem ini mendukung tampilan desktop dan perangkat seluler (Responsif).</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>