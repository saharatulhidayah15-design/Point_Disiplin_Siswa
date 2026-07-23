<?php
session_start();
// Menghubungkan koneksi, keluar folder dashboard dulu baru masuk config
include "../config/koneksi.php";
/** @var mysqli $koneksi */
// Proses ketika tombol simpan diklik
if (isset($_POST['simpan'])) {
    $nis        = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $nama_siswa = mysqli_real_escape_string($koneksi, $_POST['nama_siswa']);
    $kelas      = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $total_poin = 0; // Poin awal siswa baru diset 0

    // Query insert ke tabel siswa
    $query = "INSERT INTO siswa (nis, nama_siswa, kelas, total_poin) VALUES ('$nis', '$nama_siswa', '$kelas', '$total_poin')";
    $simpan = mysqli_query($koneksi, $query);

    if ($simpan) {
        // Jika berhasil, kembali ke halaman siswa.php
        header("location:siswa.php?pesan=sukses_tambah");
    } else {
        echo "<script>alert('Gagal menambah data siswa!'); window.location='tambah_siswa.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Siswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-title mb-0">Tambah Data Siswa Baru</h5>
                </div>
                <div class="card-body">
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">NIS (Nomor Induk Siswa)</label>
                            <input type="text" name="nis" class="form-control" placeholder="Masukkan NIS" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap Siswa</label>
                            <input type="text" name="nama_siswa" class="form-control" placeholder="Masukkan Nama Siswa" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kelas</label>
                            <input type="text" name="kelas" class="form-control" placeholder="Contoh: XI-RPL" required>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <a href="siswa.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>