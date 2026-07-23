<?php
session_start();
include "../config/koneksi.php";
/** @var mysqli $koneksi */

// Proteksi halaman login (kepsek tidak boleh input, hanya admin/guru)
if (!isset($_SESSION['level']) || $_SESSION['level'] == 'kepsek') {
    header("location:siswa.php");
    exit;
}

// Proses Simpan Input Pelanggaran Siswa
if (isset($_POST['simpan_input'])) {
    $nis            = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $id_pelanggaran = mysqli_real_escape_string($koneksi, $_POST['id_pelanggaran']);
    $tanggal        = date('Y-m-d'); // Mengambil tanggal hari ini secara otomatis

    // 1. Masukkan data ke tabel input_pelanggaran
    $query_insert = "INSERT INTO input_pelanggaran (nis, id_pelanggaran, tanggal_input) VALUES ('$nis', '$id_pelanggaran', '$tanggal')";
    $simpan = mysqli_query($koneksi, $query_insert);

    if ($simpan) {
        // 2. Ambil bobot poin dari pelanggaran yang dipilih
        $query_poin = mysqli_query($koneksi, "SELECT poin FROM pelanggaran WHERE id_pelanggaran = '$id_pelanggaran'");
        $data_poin  = mysqli_fetch_assoc($query_poin);
        $poin_baru  = $data_poin['poin'];

        // 3. Update total_poin milik siswa yang bersangkutan (ditambah dengan poin baru)
        mysqli_query($koneksi, "UPDATE siswa SET total_poin = total_poin + '$poin_baru' WHERE nis = '$nis'");

        header("location:siswa.php?pesan=sukses_input_pelanggaran");
    } else {
        echo "<script>alert('Gagal menginput pelanggaran!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Pelanggaran - SI Disiplin</title>
    <!-- Bootstrap 5 & Google Fonts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            
            background-color: #38bdf8;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #334155;
        }
        .navbar {
            background: #ffffff !important;
            border-bottom: 1px solid #e2e8f0;
        }
        .navbar-brand {
            color: #0f172a !important;
        }
        .nav-link {
            color: #64748b !important;
            font-weight: 500;
        }
        .nav-link.active {
            color: #4f46e5 !important;
            font-weight: 600;
        }
        .card-custom {
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
        }
        .form-select, .btn {
            border-radius: 12px;
            padding: 10px 15px;
        }
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>

<!-- Navbar Minimalis Elegan -->
<nav class="navbar navbar-expand-lg py-3 sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="#"><i class="fa-solid fa-shapes text-primary me-2"></i>SI DISIPLIN</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-4">
                <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="siswa.php">Data Siswa</a></li>
                <li class="nav-item"><a class="nav-link" href="master_pelanggaran.php">Master Pelanggaran</a></li>
                <li class="nav-item"><a class="nav-link active" href="input_pelanggaran.php">Input Pelanggaran</a></li>
            </ul>
            <div class="d-flex align-items-center">
                <div class="text-end me-3">
                    <small class="text-muted d-block">Masuk sebagai</small>
                    <span class="fw-bold text-dark"><?= $_SESSION['username']; ?></span>
                    <span class="badge bg-dark-subtle text-dark px-2 py-1 ms-1" style="font-size: 10px;"><?= strtoupper($_SESSION['level']); ?></span>
                </div>
                <a href="logout.php" class="btn btn-outline-danger btn-sm px-3 rounded-pill fw-medium">Keluar</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <!-- Card Form Elegan -->
            <div class="card card-custom shadow-sm p-4">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="bg-danger-subtle text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; font-size: 24px;">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-1">Input Pelanggaran</h4>
                        <p class="text-muted small mb-0">Pilih siswa dan jenis pelanggaran yang dilakukan.</p>
                    </div>
                    
                    <form action="" method="POST">
                        <!-- Pilihan Dropdown Siswa -->
                        <div class="mb-3">
                            <label class="form-label">Nama Siswa</label>
                            <select name="nis" class="form-select shadow-sm border-light-subtle" required>
                                <option value="">-- Pilih Murid --</option>
                                <?php
                                $query_siswa = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY nama_siswa ASC");
                                while($s = mysqli_fetch_assoc($query_siswa)) {
                                    echo "<option value='".$s['nis']."'>".$s['nama_siswa']." (".$s['kelas'].")</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Pilihan Dropdown Pelanggaran -->
                        <div class="mb-4">
                            <label class="form-label">Bentuk Tindakan / Pelanggaran</label>
                            <select name="id_pelanggaran" class="form-select shadow-sm border-light-subtle" required>
                                <option value="">-- Pilih Pelanggaran --</option>
                                <?php
                                $query_pel = mysqli_query($koneksi, "SELECT * FROM pelanggaran ORDER BY nama_pelanggaran ASC");
                                while($p = mysqli_fetch_assoc($query_pel)) {
                                    echo "<option value='".$p['id_pelanggaran']."'>".$p['nama_pelanggaran']." (+".$p['poin']." Poin)</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="row g-2">
                            <div class="col-6">
                                <a href="siswa.php" class="btn btn-light w-100 fw-semibold text-muted py-2">Batal</a>
                            </div>
                            <div class="col-6">
                                <button type="submit" name="simpan_input" class="btn btn-danger w-100 fw-semibold py-2 shadow-sm">Simpan Data</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>