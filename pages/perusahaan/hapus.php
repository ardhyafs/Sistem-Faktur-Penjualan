<?php
include __DIR__ . '/../../koneksi.php';

// ======================================================
// 1️⃣ Ambil ID dari parameter URL
// ======================================================
$id = $_GET['id'];

// ======================================================
// 2️⃣ Jalankan query DELETE untuk menghapus data
// ======================================================
$query = mysqli_query($koneksi, "DELETE FROM perusahaan WHERE id_perusahaan='$id'");

// ======================================================
// 3️⃣ Setelah berhasil, kembali ke halaman utama
// ======================================================
header("Location: /sistem_faktur_penjualan/index.php?page=perusahaan");
?>
