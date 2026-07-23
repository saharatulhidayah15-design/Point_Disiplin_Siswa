<?php
session_start();
include "../config/koneksi.php";
/** @var mysqli $koneksi */

// Proteksi halaman login
if (!isset($_SESSION['level'])) {
    header("location:../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - SI Disiplin</title>
    <!-- Bootstrap 5 & Google Fonts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        
    body {
        background: radial-gradient(circle at top right, #38bdf8, #38bdf8);
        min-height: 100vh;
        background-attachment: fixed;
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
        .table-card {
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            overflow: hidden;
        }
        .btn-action {
            border-radius: 8px;
            padding: 5px 12px;
            font-weight: 500;
            font-size: 13px;
        }
        .badge-poin {
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<!-- Navbar Minimalis Elegan (Sama dengan Dashboard) -->
<nav class="navbar navbar-expand-lg py-3 sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="#"><i class="fa-solid fa-shapes text-primary me-2"></i>SI DISIPLIN</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-4">
                <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link active" href="siswa.php">Data Siswa</a></li>
                <?php if ($_SESSION['level'] == 'admin') : ?>
                    <li class="nav-item"><a class="nav-link" href="master_pelanggaran.php">Master Pelanggaran</a></li>
                <?php endif; ?>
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
    
    <!-- Header Halaman -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Poin Disiplin Siswa</h3>
            <p class="text-muted mb-0 small">Kelola data murid beserta akumulasi poin pelanggarannya.</p>
        </div>
        <!-- Tombol Tambah hanya muncul untuk Admin/Guru -->
        <?php if ($_SESSION['level'] != 'kepsek') : ?>
            <a href="tambah_siswa.php" class="btn btn-primary px-4 rounded-pill fw-semibold shadow-sm">
                <i class="fa-solid fa-plus me-2"></i>Tambah Siswa
            </a>
        <?php endif; ?>
    </div>

    <!-- Alert Notifikasi Sukses -->
    <?php if (isset($_GET['pesan'])) : ?>
        <?php if ($_GET['pesan'] == 'sukses_tambah') : ?>
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">🎉 Data siswa berhasil ditambahkan!</div>
        <?php elseif ($_GET['pesan'] == 'sukses_edit') : ?>
            <div class="alert alert-primary border-0 shadow-sm rounded-4 mb-4">✏️ Perubahan data siswa berhasil disimpan!</div>
        <?php elseif ($_GET['pesan'] == 'sukses_hapus') : ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">🗑️ Data siswa telah berhasil dihapus.</div>
        <?php elseif ($_GET['pesan'] == 'sukses_input_pelanggaran') : ?>
            <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 text-dark">⚠️ Pelanggaran baru berhasil diinput, poin siswa telah bertambah!</div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Tabel Data Siswa Modern -->
    <div class="card table-card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-muted small">
                    <tr>
                        <th class="ps-4" width="15%">NIS</th>
                        <th width="35%">Nama Siswa</th>
                        <th width="15%">Kelas</th>
                        <th width="20%">Total Akumulasi Poin</th>
                        <?php if ($_SESSION['level'] != 'kepsek') : ?>
                            <th class="text-center" width="15%">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY nama_siswa ASC");
                    if (mysqli_num_rows($query) > 0) {
                        while ($row = mysqli_fetch_assoc($query)) {
                            // Mewarnai badge poin berdasarkan tingkatan keparahan
                            $poin = $row['total_poin'];
                            if ($poin >= 50) {
                                $badge_class = "bg-danger text-white";
                            } elseif ($poin >= 20) {
                                $badge_class = "bg-warning text-dark";
                            } else {
                                $badge_class = "bg-light text-secondary border";
                            }
                    ?>
                        <tr>
                            <td class="ps-4 fw-medium text-secondary"><?= $row['nis']; ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-3 fw-bold" style="width: 38px; height: 38px;">
                                        <?= strtoupper(substr($row['nama_siswa'], 0, 1)); ?>
                                    </div>
                                    <span class="fw-bold text-dark"><?= $row['nama_siswa']; ?></span>
                                </div>
                            </td>
                            <td class="text-dark fw-medium"><?= $row['kelas']; ?></td>
                            <td>
                                <span class="badge-poin d-inline-block <?= $badge_class; ?>">
                                    <i class="fa-solid fa-circle-exclamation me-1"></i> <?= $poin; ?> Poin
                                </span>
                            </td>
                            <?php if ($_SESSION['level'] != 'kepsek') : ?>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="edit_siswa.php?id=<?= $row['id']; ?>" class="btn btn-action btn-outline-warning text-dark"><i class="fa-solid fa-pen-to-square"></i></a>
                                        <a href="hapus_siswa.php?id=<?= $row['id']; ?>" class="btn btn-action btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data <?= $row['nama_siswa']; ?>?')"><i class="fa-solid fa-trash-can"></i></a>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center text-muted p-4'>Belum ada data siswa.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>