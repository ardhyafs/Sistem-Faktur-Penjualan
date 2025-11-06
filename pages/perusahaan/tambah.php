<?php
include __DIR__ . '/../../koneksi.php';

// ======================================================
// 1️⃣ Cek apakah tombol "Simpan" ditekan
// ======================================================
if (isset($_POST['simpan'])) {
    // Menyimpan data dari form ke dalam variabel
    $nama   = $_POST['nama_perusahaan'];
    $alamat = $_POST['alamat'];
    $telp   = $_POST['no_telp'];
    $fax    = $_POST['fax'];

    // ======================================================
    // 2️⃣ Query untuk menyimpan data ke tabel `perusahaan`
    // ======================================================
    $query = "INSERT INTO perusahaan (nama_perusahaan, alamat, no_telp, fax)
              VALUES ('$nama', '$alamat', '$telp', '$fax')";
    
    // ======================================================
    // 3️⃣ Jalankan query dan cek apakah berhasil
    // ======================================================
    if (mysqli_query($koneksi, $query)) {
        header("Location: /sistem_faktur_penjualan/index.php?page=perusahaan"); // Redirect ke halaman utama
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Perusahaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-3">Tambah Data Perusahaan</h2>

    <!-- ======================================================
         4️⃣ Form input data perusahaan baru
         ====================================================== -->
    <form method="POST">
        <div class="mb-3">
            <label>Nama Perusahaan</label>
            <input type="text" name="nama_perusahaan" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>No. Telepon</label>
            <input type="text" name="no_telp" class="form-control">
        </div>
        <div class="mb-3">
            <label>Fax</label>
            <input type="text" name="fax" class="form-control">
        </div>
        <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
        <a href="/sistem_faktur_penjualan/index.php?page=perusahaan" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
