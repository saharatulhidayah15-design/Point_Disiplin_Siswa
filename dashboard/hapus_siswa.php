<?php
session_start();
// Menghubungkan koneksi, keluar folder dashboard dulu baru masuk config
include "../config/koneksi.php";
/** @var mysqli $koneksi */
// Ambil ID siswa dari URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query untuk menghapus data siswa berdasarkan id
    $query = "DELETE FROM siswa WHERE id = '$id'";
    $hapus = mysqli_query($koneksi, $query);

    if ($hapus) {
        // Jika berhasil, kembali ke halaman siswa.php dengan pesan sukses
        header("location:siswa.php?pesan=sukses_hapus");
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.location='siswa.php';</script>";
    }
} else {
    // Jika tidak ada ID di URL, kembalikan ke halaman siswa
    header("location:siswa.php");
}
?>