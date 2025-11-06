<?php
// pages/faktur/hapus.php

// 1. MEMULAI SESI
session_start();

// 2. KONEKSI (Sesuaikan path jika berbeda)
include __DIR__ . '/../../koneksi.php';

// Cek otentikasi
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: " . $baseURL . "/pages/auth/login.php");
    exit();
}

// Cek apakah nomor faktur (no) tersedia di URL
if (!isset($_GET['no']) || empty($_GET['no'])) {
    // Redirect kembali jika tidak ada nomor faktur
    header("Location: " . $baseURL . "/index.php?page=faktur");
    exit();
}

$no_faktur = $_GET['no'];

// Mulai MySQL Transaction untuk memastikan semua langkah berhasil atau gagal bersamaan
mysqli_begin_transaction($koneksi);

try {
    // --- 1. AMBIL DETAIL FAKTUR UNTUK MENGEMBALIKAN STOK ---
    $query_detail = "SELECT id_produk, qty FROM detail_faktur WHERE no_faktur = ?";
    $stmt_detail = mysqli_prepare($koneksi, $query_detail);
    mysqli_stmt_bind_param($stmt_detail, "s", $no_faktur);
    mysqli_stmt_execute($stmt_detail);
    $result_detail = mysqli_stmt_get_result($stmt_detail);
    
    if (mysqli_num_rows($result_detail) > 0) {
        
        // --- 2. KEMBALIKAN STOK PRODUK ---
        $query_stok_balik = "UPDATE produk SET stock = stock + ? WHERE id_produk = ?";
        $stmt_stok_balik = mysqli_prepare($koneksi, $query_stok_balik);

        while ($detail = mysqli_fetch_assoc($result_detail)) {
            $id_produk = (int)$detail['id_produk'];
            $qty = (int)$detail['qty'];

            mysqli_stmt_bind_param($stmt_stok_balik, "ii", $qty, $id_produk);
            
            if (!mysqli_stmt_execute($stmt_stok_balik)) {
                throw new Exception("Gagal mengembalikan stok untuk produk ID: " . $id_produk);
            }
        }
        mysqli_stmt_close($stmt_stok_balik);
    }
    mysqli_stmt_close($stmt_detail);

    // --- 3. HAPUS DETAIL FAKTUR ---
    $query_hapus_detail = "DELETE FROM detail_faktur WHERE no_faktur = ?";
    $stmt_hapus_detail = mysqli_prepare($koneksi, $query_hapus_detail);
    mysqli_stmt_bind_param($stmt_hapus_detail, "s", $no_faktur);

    if (!mysqli_stmt_execute($stmt_hapus_detail)) {
        throw new Exception("Gagal menghapus detail faktur.");
    }
    mysqli_stmt_close($stmt_hapus_detail);

    // --- 4. HAPUS HEADER FAKTUR ---
    $query_hapus_faktur = "DELETE FROM faktur WHERE no_faktur = ?";
    $stmt_hapus_faktur = mysqli_prepare($koneksi, $query_hapus_faktur);
    mysqli_stmt_bind_param($stmt_hapus_faktur, "s", $no_faktur);

    if (!mysqli_stmt_execute($stmt_hapus_faktur)) {
        throw new Exception("Gagal menghapus header faktur.");
    }
    mysqli_stmt_close($stmt_hapus_faktur);

    // --- 5. COMMIT TRANSACTION ---
    mysqli_commit($koneksi);
    
    // Sukses: Redirect ke halaman daftar faktur dengan pesan sukses (gunakan session flash)
    $_SESSION['pesan_sukses'] = "Faktur **{$no_faktur}** berhasil dihapus, dan stok produk telah dikembalikan.";
    header("Location: " . $baseURL . "/index.php?page=faktur");
    exit();

} catch (Exception $e) {
    // --- 6. ROLLBACK TRANSACTION JIKA ADA ERROR ---
    mysqli_rollback($koneksi);
    
    // Gagal: Redirect ke halaman daftar faktur dengan pesan error (gunakan session flash)
    $_SESSION['pesan_error'] = "Gagal menghapus faktur **{$no_faktur}**. Rincian: " . $e->getMessage();
    header("Location: " . $baseURL . "/index.php?page=faktur");
    exit();
}
?>