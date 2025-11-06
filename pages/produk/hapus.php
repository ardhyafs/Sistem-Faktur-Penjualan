<?php
include __DIR__ . '/../../koneksi.php';

// ======================================================
// 1️⃣ Ambil ID produk dari parameter URL
// ======================================================
$id = $_GET['id'];

// ======================================================
// 2️⃣ Jalankan query DELETE berdasarkan ID
// ======================================================
$query = mysqli_query($koneksi, "DELETE FROM produk WHERE id_produk='$id'");

// ======================================================
// 3️⃣ Setelah berhasil, kembali ke halaman utama
// ======================================================
header("Location: /sistem_faktur_penjualan/index.php?page=produk");
?>
