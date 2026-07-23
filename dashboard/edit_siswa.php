<?php
session_start();
// Menghubungkan koneksi database
include "../config/koneksi.php";
/** @var mysqli $koneksi */
// 1. Ambil data siswa yang mau diedit berdasarkan ID dari URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id = '$id'");
    $data  = mysqli_fetch_assoc($query);

    // Jika data tidak ditemukan, kembalikan ke halaman utama
    if (mysqli_num_rows($query) < 1) {
        header("location:siswa.php");
        exit;
    }
} else {
    header("location:siswa.php");
    exit;
}

// 2. Proses update ketika tombol "Simpan Perubahan" diklik
if (isset($_POST['update'])) {
    $nis        = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $nama_siswa = mysqli_real_escape_string($koneksi, $_POST['nama_siswa']);
    $kelas      = mysqli_real_escape_string($koneksi, $_POST['kelas']);

    // Query update data siswa
    $sql = "UPDATE siswa SET nis='$nis', nama_siswa='$nama_siswa', kelas='$kelas' WHERE id='$id'";
    $update = mysqli_query($koneksi, $sql);

    if ($update) {
        // Jika sukses, kembali ke siswa.php
        header("location:siswa.php?pesan=sukses_edit");
    } else {
        echo "<script>alert('Gagal mengubah data siswa!'); window.location='edit_siswa.php?id=$id';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Siswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-title mb-0">Edit Data Siswa</h5>
                </div>
                <div class="card-body">
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">NIS (Nomor Induk Siswa)</label>
                            <input type="text" name="nis" class="form-control" value="<?= $data['nis']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap Siswa</label>
                            <input type="text" name="nama_siswa" class="form-control" value="<?= $data['nama_siswa']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kelas</label>
                            <input type="text" name="kelas" class="form-control" value="<?= $data['kelas']; ?>" required>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <a href="siswa.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" name="update" class="btn btn-warning text-dark fw-bold">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>