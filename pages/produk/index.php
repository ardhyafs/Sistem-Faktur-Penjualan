<?php
// ======================================================
// 1️⃣ Koneksi ke database
// ======================================================
include __DIR__ . '/../../koneksi.php';

// ======================================================
// 2️⃣ Jalankan query untuk mengambil semua data produk
// ======================================================
$query = mysqli_query($koneksi, "SELECT * FROM produk");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-3 text-center">Data Produk</h2>
    <a href="index.php?page=produk&action=tambah" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Tambah Produk
</a>

    <!-- ======================================================
         3️⃣ Tabel menampilkan data produk
         ====================================================== -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Jenis</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        // ======================================================
        // 4️⃣ Looping data produk dari hasil query
        // ======================================================
        $no = 1;
        while ($data = mysqli_fetch_array($query)) {
        ?>
            <tr>
                <td><?= $no; ?></td>
                <td><?= $data['nama_produk']; ?></td>
                <td><?= number_format($data['price'], 2, ',', '.'); ?></td>
                <td><?= $data['jenis']; ?></td>
                <td><?= $data['stock']; ?></td>
                <td>
                    <a href="<?php echo $baseURL; ?>/pages/produk/edit.php?id=<?php echo $data['id_produk']; ?>" class="btn btn-warning btn-sm">
    Edit
</a>
                    <a href="<?php echo $baseURL; ?>/pages/produk/hapus.php?id=<?php echo $data['id_produk']; ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
    Hapus
</a>
                </td>
            </tr>
        <?php 
    $no++;} ?>
        </tbody>
    </table>
</div>
</body>
</html>
