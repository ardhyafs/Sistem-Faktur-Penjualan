<?php
// ======================================================
// 1. AUTENTIKASI DAN SETUP
// ======================================================

// Mulai Sesi di baris paling atas
session_start();

// Include koneksi.php (terletak di root folder)
include 'koneksi.php'; 

// Cek Autentikasi
// Jika pengguna BELUM login, paksa redirect ke halaman login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // Pastikan path ke login.php benar: pages/auth/login.php
    header("Location: " . $baseURL . "/pages/auth/login.php");
    exit();
}

// ======================================================
// 2. LOGIKA PENENTUAN HALAMAN
// ======================================================

// Default ke 'dashboard' jika tidak ada parameter 'page'
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Tentukan jalur file yang akan di-include
$file_to_include = '';

// Penanganan khusus untuk dashboard (karena file berada di root)
if ($page === 'dashboard') {
    $file_to_include = 'dashboard.php';
} else {
    // Untuk modul seperti customer, faktur, produk, dll.
    // Contoh: pages/faktur/index.php
    $file_to_include = 'pages/' . $page . '/index.php'; 
    
    // Jika ada parameter 'action' (misal: edit, tambah), arahkan ke file tersebut
    $action = isset($_GET['action']) ? $_GET['action'] : '';
    if (!empty($action) && file_exists('pages/' . $page . '/' . $action . '.php')) {
        $file_to_include = 'pages/' . $page . '/' . $action . '.php';
    }
}

// Cek apakah file yang diminta benar-benar ada
if (!file_exists($file_to_include)) {
    // Fallback ke dashboard jika file tidak ditemukan
    $file_to_include = 'dashboard.php'; 
    // Tambahkan notifikasi jika Anda mau: echo "Halaman tidak ditemukan!";
}

// ======================================================
// 3. TAMPILAN (HTML & LAYOUT)
// ======================================================
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Faktur Penjualan - <?php echo ucfirst($page); ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* Sederhana: layout menggunakan Flexbox */
        body { display: flex; min-height: 100vh; margin: 0; background-color: #f8f9fa; }
        #sidebar { width: 250px; background-color: #343a40; color: white; padding: 15px; flex-shrink: 0; }
        .main-content { flex-grow: 1; padding: 20px; }
    </style>
</head>
<body>
    
    <div id="sidebar">
        <?php include 'sidebar.php'; ?>
    </div>
    
    <div class="main-content">
        <?php 
        // Muat konten halaman yang diminta. Konten ini berisi HTML lengkap (seperti pages/faktur/index.php)
        include $file_to_include; 
        ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>