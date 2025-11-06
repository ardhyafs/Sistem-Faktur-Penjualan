<?php
include __DIR__ . '/../../koneksi.php';

// ======================================================
// 1️⃣ Ambil ID produk dari URL
// ======================================================
$id = $_GET['id'];

// Ambil data produk berdasarkan ID
$query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id'");
$data = mysqli_fetch_array($query);

// ======================================================
// 2️⃣ Jika tombol update ditekan, lakukan update data
// ======================================================
if (isset($_POST['update'])) {
    $nama  = $_POST['nama_produk'];
    $harga = $_POST['price'];
    $jenis = $_POST['jenis'];
    $stok  = $_POST['stock'];

    // Jalankan query UPDATE
    $update = mysqli_query($koneksi, "UPDATE produk 
                                     SET nama_produk='$nama', price='$harga', jenis='$jenis', stock='$stok'
                                     WHERE id_produk='$id'");
    if ($update) {
        header("Location: /sistem_faktur_penjualan/index.php?page=produk");
    } else {
        echo "Gagal update data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-3">Edit Data Produk</h2>

    <!-- ======================================================
         3️⃣ Form untuk edit data produk
         ====================================================== -->
    <form method="POST">
        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" value="<?= $data['nama_produk']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price" class="form-control" value="<?= $data['price']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Jenis</label>
            <input type="text" name="jenis" class="form-control" value="<?= $data['jenis']; ?>">
        </div>
        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock" class="form-control" value="<?= $data['stock']; ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-success">Update</button>
        <a href="/sistem_faktur_penjualan/index.php?page=produk" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
