<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sistem_disiplin_siswa";

$koneksi = mysqli_connect("localhost", "root", "", "sistem_disiplin_siswa");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>