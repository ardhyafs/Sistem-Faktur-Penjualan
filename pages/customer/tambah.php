<?php
include __DIR__ . '/../../koneksi.php';

// ======================================================
// 1️⃣ Saat tombol simpan ditekan, ambil data dari form
// ======================================================
if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama_customer'];
    $perusahaan = $_POST['perusahaan_cust'];
    $alamat = $_POST['alamat'];

    // ======================================================
    // 2️⃣ Query untuk memasukkan data ke tabel customer
    // ======================================================
    $query = "INSERT INTO customer (nama_customer, perusahaan_cust, alamat)
              VALUES ('$nama', '$perusahaan', '$alamat')";

    // ======================================================
    // 3️⃣ Jalankan query dan cek keberhasilan
    // ======================================================
    if (mysqli_query($koneksi, $query)) {
        header("Location: /sistem_faktur_penjualan/index.php?page=customer");
        exit();
    } else {
        echo "Gagal menambah data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Customer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-3">Tambah Data Customer</h2>

    <!-- ======================================================
         4️⃣ Form input data customer
         ====================================================== -->
    <form method="POST">
        <div class="mb-3">
            <label>Nama Customer</label>
            <input type="text" name="nama_customer" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Nama Perusahaan</label>
            <input type="text" name="perusahaan_cust" class="form-control">
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required></textarea>
        </div>
        <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
        <a href="/sistem_faktur_penjualan/index.php?page=customer" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
