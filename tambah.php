<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: auth/login.php"); exit; }
include 'includes/db.php';

if (isset($_POST['submit'])) {
    $nidn   = $_POST['nidn'];
    $nama   = $_POST['nama'];
    $email  = $_POST['email'];
    $jurusan = $_POST['jurusan'];

    $query = "INSERT INTO dosen (nidn, nama_dosen, email, jurusan) VALUES ('$nidn', '$nama', '$email', '$jurusan')";
    
    if (mysqli_query($koneksi, $query)) {
        // Redirect ke index dengan pesan sukses (Warna Hijau)
        header("Location: index.php?status=sukses");
    } else {
        // Redirect ke index dengan pesan gagal (Warna Merah)
        header("Location: index.php?status=gagal");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Form Tambah Dosen</h5>
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label>NIDN</label>
                            <input type="text" name="nidn" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Nama Dosen</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Jurusan</label>
                            <select name="jurusan" class="form-select" required>
                                <option value="">-- Pilih Jurusan Mengajar --</option>
                                <option value="Teknik Informatika">Teknik Informatika</option>
                                <option value="Teknologi Informasi">Teknologi Informasi</option>
                                <option value="Desain Komunikasi Visual">Desain Komunikasi Visual</option>
                                <option value="Kedokteran">Kedokteran</option>
                                <option value="Ilmu Hukum">Ilmu Hukum</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" name="submit" class="btn btn-success">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>