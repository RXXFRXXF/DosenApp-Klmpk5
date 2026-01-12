<?php
session_start();
// Proteksi Halaman: Jika belum login, tendang ke folder auth/login.php
if (!isset($_SESSION['login'])) { 
    header("Location: auth/login.php"); 
    exit; 
}

include 'includes/db.php';
include 'includes/functions.php';

// Fitur Pencarian (Syarat g)
$keyword = "";
if (isset($_POST['cari'])) {
    $keyword = $_POST['keyword'];
    $query = "SELECT * FROM dosen WHERE nama_dosen LIKE '%$keyword%' OR nidn LIKE '%$keyword%' OR jurusan LIKE '%$keyword%'";
} else {
    $query = "SELECT * FROM dosen";
}
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Data Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar p-4 shadow">
            <h4 class="fw-bold mb-4" style="color: #10b981;">DosenApp</h4>
            <hr>
            <a href="index.php" class="btn btn-outline-light w-100 mb-3 text-start">Dashboard</a>
            <a href="tambah.php" class="btn btn-outline-light w-100 mb-5 text-start">Tambah Dosen</a>
            <hr>
            <a href="auth/logout.php" class="btn btn-danger w-100 mt-5">Logout</a>
        </div>
        
        <div class="col-md-10 p-5 bg-light" style="min-height: 100vh;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">Informasi Data Dosen</h2>
                <div class="text-secondary">Admin Administrator</div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card card-custom p-4 shadow-sm border-0">
                        <h6 class="text-secondary">Total Dosen Terdaftar</h6>
                        <h2 class="fw-bold" style="color: #10b981;"><?php echo hitungTotalDosen(); ?></h2>
                        <small class="text-muted small">Update otomatis setiap ada perubahan</small>
                    </div>
                </div>
            </div>

            <?php if(isset($_GET['status'])): ?>
                <?php if($_GET['status'] == 'sukses'): ?>
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <strong>Berhasil!</strong> Data telah diperbarui dalam sistem.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php elseif($_GET['status'] == 'gagal'): ?>
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <strong>Gagal!</strong> Terjadi kesalahan saat memproses data ke database.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="card p-4 shadow-sm border-0 rounded-4">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <form action="" method="POST" class="d-flex">
                            <input type="text" name="keyword" class="form-control me-2" placeholder="Cari NIDN, Nama, atau Jurusan..." value="<?= $keyword; ?>">
                            <button type="submit" name="cari" class="btn btn-primary px-4">Cari</button>
                        </form>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="tambah.php" class="btn btn-success px-4">+ Tambah Dosen</a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>NO</th>
                                <th>NIDN</th>
                                <th>NAMA DOSEN</th>
                                <th>JURUSAN</th>
                                <th>EMAIL</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1; 
                            while($row = mysqli_fetch_assoc($result)) : 
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td class="fw-bold"><?= $row['nidn']; ?></td>
                                <td><?= $row['nama_dosen']; ?></td>
                                <td><span class="badge bg-info text-dark"><?= $row['jurusan']; ?></span></td>
                                <td><?= $row['email']; ?></td>
                                <td class="text-center">
                                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning px-3">Edit</a>
                                    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger px-3" onclick="return confirm('Yakin ingin menghapus data?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            
                            <?php if(mysqli_num_rows($result) == 0) : ?>
                                <tr><td colspan="6" class="text-center p-4">Data tidak ditemukan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>