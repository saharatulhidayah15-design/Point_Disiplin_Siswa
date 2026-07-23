<?php
session_start();
include "../config/koneksi.php";
/** @var mysqli $koneksi */

// Proteksi halaman login
if (!isset($_SESSION['level'])) {
    header("location:../index.php");
    exit;
}

// Proses Tambah Jenis Pelanggaran Baru
if (isset($_POST['tambah_pelanggaran'])) {
    $nama_pelanggaran = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggaran']);
    $poin             = mysqli_real_escape_string($koneksi, $_POST['poin']);

    $query = "INSERT INTO pelanggaran (nama_pelanggaran, poin) VALUES ('$nama_pelanggaran', '$poin')";
    $simpan = mysqli_query($koneksi, $query);

    if ($simpan) {
        header("location:master_pelanggaran.php?pesan=sukses_tambah");
    } else {
        echo "<script>alert('Gagal menambah pelanggaran!');</script>";
    }
}

// Proses Hapus Jenis Pelanggaran
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $hapus = mysqli_query($koneksi, "DELETE FROM pelanggaran WHERE id_pelanggaran = '$id'");
    if ($hapus) {
        header("location:master_pelanggaran.php?pesan=sukses_hapus");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Pelanggaran - SI Disiplin</title>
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
        .form-control, .btn {
            border-radius: 10px;
        }
        .badge-poin {
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
            background-color: #fee2e2;
            color: #dc2626;
        }
    </style>
</head>
<body>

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
                <li class="nav-item"><a class="nav-link active" href="master_pelanggaran.php">Master Pelanggaran</a></li>
                <?php if ($_SESSION['level'] != 'kepsek') : ?>
                    <li class="nav-item"><a class="nav-link" href="input_pelanggaran.php">Input Pelanggaran</a></li>
                <?php endif; ?>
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

<div class="container mt-4 mb-5">
    
    <div class="mb-4">
        <h3 class="fw-bold text-dark mb-1">Master Pelanggaran</h3>
        <p class="text-muted mb-0 small">Atur bobot poin tindakan dan jenis aturan kedisiplinan sekolah.</p>
    </div>

    <?php if (isset($_GET['pesan'])) : ?>
        <?php if ($_GET['pesan'] == 'sukses_tambah') : ?>
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">🎉 Aturan pelanggaran baru berhasil disimpan!</div>
        <?php elseif ($_GET['pesan'] == 'sukses_hapus') : ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">🗑️ Aturan pelanggaran berhasil dihapus.</div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card card-custom shadow-sm p-3">
                <div class="card-body">
                    <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-plus text-primary me-2"></i>Tambah Aturan</h5>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Bentuk Pelanggaran</label>
                            <input type="text" name="nama_pelanggaran" class="form-control py-2 shadow-sm border-light-subtle" placeholder="Contoh: Terlambat Masuk" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-muted">Bobot Poin</label>
                            <input type="number" name="poin" class="form-control py-2 shadow-sm border-light-subtle" placeholder="Contoh: 10" required>
                        </div>
                        <button type="submit" name="tambah_pelanggaran" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm">Simpan Aturan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card card-custom shadow-sm overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-muted small">
                            <tr>
                                <th class="ps-4" width="10%">No</th>
                                <th width="60%">Bentuk Pelanggaran</th>
                                <th width="20%">Bobot Poin</th>
                                <th class="text-center" width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $query = mysqli_query($koneksi, "SELECT * FROM pelanggaran ORDER BY poin ASC");
                            if (mysqli_num_rows($query) > 0) {
                                while ($row = mysqli_fetch_assoc($query)) {
                            ?>
                                <tr>
                                    <td class="ps-4 fw-medium text-secondary"><?= $no++; ?></td>
                                    <td class="fw-bold text-dark"><?= $row['nama_pelanggaran']; ?></td>
                                    <td>
                                        <span class="badge-poin d-inline-block small">
                                            <i class="fa-solid fa-triangle-exclamation me-1"></i> +<?= $row['poin']; ?> Poin
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="master_pelanggaran.php?hapus=<?= $row['id_pelanggaran']; ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Hapus jenis pelanggaran ini?')" style="border-radius: 8px;">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php 
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center text-muted p-4'>Belum ada data pelanggaran.</td></tr>";
                            }
                            ?>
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