<?php
session_start();

// Menghapus semua data session
session_unset();
session_destroy();

// Mengarahkan langsung ke halaman login di folder utama
header("location: ../index.php");
exit;