<?php
session_start();
include "../config/koneksi.php";
/** @var mysqli $koneksi */

// Proteksi halaman login
if (!isset($_SESSION['level'])) {
    header("location:../index.php");
    exit;
}

// Mengambil data untuk ringkasan statistik
$hitung_siswa   = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM siswa"));
$hitung_pel     = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pelanggaran"));
$hitung_kasus   = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM input_pelanggaran"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Modern - SI Disiplin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        
    body {
        background: radial-gradient(circle at top right, #38bdf8, #38bdf8);
        min-height: 100vh;
        background-attachment: fixed;
    }
        body {
            background-color: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #334155;
        }
        .navbar {
            background: #ffffff !important;
            border-bottom: 1px solid #e2e8f0;
        }
        .navbar-brand {
            color: #0f172a !important;
            font-tracking: -0.05em;
        }
        .nav-link {
            color: #64748b !important;
            font-weight: 500;
        }
        .nav-link.active {
            color: #4f46e5 !important;
            font-weight: 600;
        }
        .welcome-box {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            border-radius: 20px;
            position: relative;
            overflow: hidden;
        }
        .welcome-box::before {
            content: '';
            position: absolute;
            width: 250px;
            height: 250px;
            background: rgba(99, 102, 241, 0.15);
            border-radius: 50%;
            top: -70px;
            right: -50px;
        }
        .stat-card {
            border: 1px solid #f1f5f9;
            border-radius: 20px;
            background: #ffffff;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -10px rgba(0,0,0,0.08);
        }
        .icon-box-primary { background: #e0e7ff; color: #4f46e5; }
        .icon-box-warning { background: #fef3c7; color: #d97706; }
        .icon-box-danger { background: #fee2e2; color: #dc2626; }
        
        .icon-circle {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }
        .table-card {
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            overflow: hidden;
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
                <li class="nav-item"><a class="nav-link active" href="index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="siswa.php">Data Siswa</a></li>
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
                    <span class="badge bg-dark-subtle text-dark px-2 py-1 ms-1 small" style="font-size: 10px;"><?= strtoupper($_SESSION['level']); ?></span>
                </div>
                <a href="logout.php" class="btn btn-outline-danger btn-sm px-3 rounded-pill fw-medium">Keluar</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <div class="welcome-box shadow-sm text-white p-5 mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-glass bg-opacity-10 text-white border border-white border-opacity-25 rounded-pill px-3 py-2 mb-3"><i class="fa-regular fa-calendar me-2"></i><span id="liveClock"></span></span>
                <h1 class="fw-bold tracking-tight mb-2">Halo, <?= $_SESSION['username']; ?> 👋</h1>
                <p class="text-white-50 mb-0 fs-5">Pantau tingkat kedisiplinan dan akumulasi poin pelanggaran siswa hari ini secara terpusat.</p>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card stat-card shadow-sm p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-medium d-block mb-1">Total Siswa</span>
                        <h2 class="fw-bold text-dark mb-0"><?= $hitung_siswa; ?> <sub class="fs-6 text-muted fw-normal">Siswa</sub></h2>
                    </div>
                    <div class="icon-circle icon-box-primary">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                </div>
                <a href="siswa.php" class="text-decoration-none small fw-semibold text-primary d-block mt-3">Kelola Siswa <i class="fa-solid fa-chevron-right ms-1 style='font-size: 10px;'"></i></a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card shadow-sm p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-medium d-block mb-1">Kategori Pelanggaran</span>
                        <h2 class="fw-bold text-dark mb-0"><?= $hitung_pel; ?> <sub class="fs-6 text-muted fw-normal">Aturan</sub></h2>
                    </div>
                    <div class="icon-circle icon-box-warning">
                        <i class="fa-solid fa-gavel"></i>
                    </div>
                </div>
                <a href="master_pelanggaran.php" class="text-decoration-none small fw-semibold text-warning d-block mt-3">Atur Poin Aturan <i class="fa-solid fa-chevron-right ms-1"></i></a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card shadow-sm p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-medium d-block mb-1">Kasus Tercatat</span>
                        <h2 class="fw-bold text-dark mb-0"><?= $hitung_kasus; ?> <sub class="fs-6 text-muted fw-normal">Insiden</sub></h2>
                    </div>
                    <div class="icon-circle icon-box-danger">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                </div>
                <a href="input_pelanggaran.php" class="text-decoration-none small fw-semibold text-danger d-block mt-3">Input Kasus Baru <i class="fa-solid fa-chevron-right ms-1"></i></a>
            </div>
        </div>
    </div>

    <div class="card table-card shadow-sm">
        <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-clock-rotate-left me-2 text-muted"></i>Riwayat Input Pelanggaran Terakhir</h5>
            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">Live Log</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-muted small uppercase">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Siswa</th>
                        <th>Bentuk Pelanggaran</th>
                        <th>Tanggal Kejadian</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    // INNER JOIN untuk mengambil nama siswa dan nama pelanggaran sekaligus
                    $query_log = mysqli_query($koneksi, "SELECT s.nama_siswa, s.kelas, p.nama_pelanggaran, i.tanggal_input 
                                                         FROM input_pelanggaran i
                                                         JOIN siswa s ON i.nis = s.nis
                                                         JOIN pelanggaran p ON i.id_pelanggaran = p.id_pelanggaran
                                                         ORDER BY i.id_input DESC LIMIT 5");
                    if (mysqli_num_rows($query_log) > 0) {
                        while ($log = mysqli_fetch_assoc($query_log)) {
                    ?>
                        <tr>
                            <td class="ps-4 text-muted fw-medium"><?= $no++; ?></td>
                            <td>
                                <span class="fw-bold text-dark d-block"><?= $log['nama_siswa']; ?></span>
                                <small class="text-muted"><?= $log['kelas']; ?></small>
                            </td>
                            <td><span class="badge bg-danger-subtle text-danger px-2 py-1 fw-medium"><?= $log['nama_pelanggaran']; ?></span></td>
                            <td class="text-muted small"><?= date('d M Y', strtotime($log['tanggal_input'])); ?></td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-center text-muted p-4'>Belum ada riwayat pelanggaran hari ini.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="card p-4 shadow-sm" style="border-radius: 24px; border: 1px solid #e2e8f0; background: #ffffff;">
    <h5 class="mb-4 fw-bold text-dark">Ringkasan Statistik Disiplin</h5>
    <div style="max-width: 300px; margin: auto;">
        <canvas id="doughnutChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('doughnutChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Total Siswa', 'Kategori Pelanggaran', 'Kasus Tercatat'],
            datasets: [{
                data: [<?= $hitung_siswa; ?>, <?= $hitung_pel; ?>, <?= $hitung_kasus; ?>],
                backgroundColor: ['#0ea5e9', '#10b981', '#f59e0b'],
                hoverOffset: 15,
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
            },
            cutout: '75%' // Membuat bentuk donat lebih ramping dan modern
        }
    });
</script>

<script>
    function updateClock() {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
        document.getElementById('liveClock').innerText = now.toLocaleDateString('id-ID', options);
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>