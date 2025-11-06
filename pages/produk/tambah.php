<?php
include __DIR__ . '/../../koneksi.php';

// ======================================================
// 1️⃣ Jika tombol simpan ditekan, ambil data dari form
// ======================================================
if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama_produk'];
    $harga = $_POST['price'];
    $jenis = $_POST['jenis'];
    $stok  = $_POST['stock'];

    // ======================================================
    // 2️⃣ Query untuk menambahkan data ke tabel produk
    // ======================================================
    $query = "INSERT INTO produk (nama_produk, price, jenis, stock)
              VALUES ('$nama', '$harga', '$jenis', '$stok')";

    // ======================================================
    // 3️⃣ Jalankan query dan cek hasilnya
    // ======================================================
    if (mysqli_query($koneksi, $query)) {
        header("Location: /sistem_faktur_penjualan/index.php?page=produk");
    } else {
        echo "Gagal menambah produk: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-3">Tambah Data Produk</h2>

    <!-- ======================================================
         4️⃣ Form input data produk baru
         ====================================================== -->
    <form method="POST">
        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Jenis Produk</label>
            <input type="text" name="jenis" class="form-control">
        </div>
        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock" class="form-control" required>
        </div>
        <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
        <a href="/sistem_faktur_penjualan/index.php?page=produk" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
