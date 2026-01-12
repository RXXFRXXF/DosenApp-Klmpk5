<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: auth/login.php"); exit; }
include 'includes/db.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data dosen berdasarkan ID tersebut
$query_tampil = "SELECT * FROM dosen WHERE id = $id";
$result = mysqli_query($koneksi, $query_tampil);
$data = mysqli_fetch_assoc($result);

// Jika tombol Simpan Perubahan ditekan
if (isset($_POST['update'])) {
    $nidn   = $_POST['nidn'];
    $nama   = $_POST['nama'];
    $email  = $_POST['email'];
    $jurusan = $_POST['jurusan'];

    $query_update = "UPDATE dosen SET 
                    nidn = '$nidn', 
                    nama_dosen = '$nama', 
                    email = '$email', 
                    jurusan = '$jurusan' 
                    WHERE id = $id";
    
    if (mysqli_query($koneksi, $query_update)) {
        header("Location: index.php?status=sukses");
    } else {
        header("Location: index.php?status=gagal");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-warning text-dark fw-bold">
                    Edit Data Dosen
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">NIDN</label>
                            <input type="text" name="nidn" class="form-control" value="<?= $data['nidn']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Dosen</label>
                            <input type="text" name="nama" class="form-control" value="<?= $data['nama_dosen']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= $data['email']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jurusan</label>
                            <select name="jurusan" class="form-select" required>
                                <option value="Teknik Informatika" <?= ($data['jurusan'] == 'Teknik Informatika') ? 'selected' : ''; ?>>Teknik Informatika</option>
                                <option value="Teknologi Informasi" <?= ($data['jurusan'] == 'Teknologi Informasi') ? 'selected' : ''; ?>>Teknologi Informasi</option>
                                <option value="Desain Komunikasi Visual" <?= ($data['jurusan'] == 'Desain Komunikasi Visual') ? 'selected' : ''; ?>>Desain Komunikasi Visual</option>
                                <option value="Kedokteran" <?= ($data['jurusan'] == 'Kedokteran') ? 'selected' : ''; ?>>Kedokteran</option>
                                <option value="Ilmu Hukum" <?= ($data['jurusan'] == 'Ilmu Hukum') ? 'selected' : ''; ?>>Ilmu Hukum</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">Batal</a>
                            <button type="submit" name="update" class="btn btn-warning fw-bold">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>