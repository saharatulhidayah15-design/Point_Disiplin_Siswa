<?php 
session_start();
include 'config/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];
$level    = $_POST['level'];

// Query mencari data
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password' AND level='$level'");
$cek = mysqli_num_rows($query);

if($cek > 0){
    $data = mysqli_fetch_assoc($query);
    
    $_SESSION['username'] = $username;
    $_SESSION['level'] = $level;
    $_SESSION['status'] = "login";
    
    // Redirect ke dashboard
    header("location:dashboard/index.php");
} else {
    // Jika gagal, berikan peringatan di URL agar Anda tahu
    header("location:index.php?pesan=gagal&debug=user_atau_level_salah");
}
?>