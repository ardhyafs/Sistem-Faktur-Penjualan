<?php
include __DIR__ . '/../../koneksi.php';

// ======================================================
// 1️⃣ Ambil ID dari parameter URL untuk mengetahui data mana yang akan diubah
// ======================================================
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM customer WHERE id_customer='$id'");
$data = mysqli_fetch_array($query);

// ======================================================
// 2️⃣ Jika tombol Update ditekan, proses perubahan data
// ======================================================
if (isset($_POST['update'])) {
    $nama   = $_POST['nama_customer'];
    $perusahaan = $_POST['perusahaan_cust'];
    $alamat = $_POST['alamat'];

    $update = mysqli_query($koneksi, "UPDATE customer 
                                     SET nama_customer='$nama', perusahaan_cust='$perusahaan', alamat='$alamat' 
                                     WHERE id_customer='$id'");
    if ($update) {
        header("Location: /sistem_faktur_penjualan/index.php?page=customer");
    } else {
        echo "Gagal mengubah data.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-3">Edit Data Customer</h2>

    <!-- ======================================================
         3️⃣ Form untuk menampilkan dan mengubah data customer
         ====================================================== -->
    <form method="POST">
        <div class="mb-3">
            <label>Nama Customer</label>
            <input type="text" name="nama_customer" class="form-control" value="<?= $data['nama_customer']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Nama Perusahaan</label>
            <input type="text" name="perusahaan_cust" class="form-control" value="<?= $data['perusahaan_cust']; ?>">
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required><?= $data['alamat']; ?></textarea>
        </div>
        <button type="submit" name="update" class="btn btn-success">Update</button>
        <a href="/sistem_faktur_penjualan/index.php?page=customer" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
