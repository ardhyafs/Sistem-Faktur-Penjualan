<?php
// Mulai sesi
session_start();

// Hapus semua variabel sesi
$_SESSION = array();

// Hancurkan sesi. Ini akan menghapus data sesi di server.
session_destroy();

// Redirect ke halaman login
// Asumsi Anda mendefinisikan $baseURL di koneksi.php
include 'koneksi.php'; 
header("Location: " . $baseURL . "/pages/auth/login.php");
exit();
?>