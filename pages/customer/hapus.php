<?php
include __DIR__ . '/../../koneksi.php';

// ======================================================
// 1️⃣ Ambil ID dari URL
// ======================================================
$id = $_GET['id'];

// ======================================================
// 2️⃣ Jalankan query DELETE
// ======================================================
$query = mysqli_query($koneksi, "DELETE FROM customer WHERE id_customer='$id'");

// ======================================================
// 3️⃣ Kembali ke halaman index
// ======================================================
header("Location: /sistem_faktur_penjualan/index.php?page=customer");
?>
