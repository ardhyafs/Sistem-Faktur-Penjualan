<?php
include __DIR__ . '/../../koneksi.php';

// ======================================================
// 1️⃣ Ambil data berdasarkan ID dari URL
// ======================================================
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM perusahaan WHERE id_perusahaan='$id'");
$data = mysqli_fetch_array($query);

// ======================================================
// 2️⃣ Jika tombol "Update" ditekan, lakukan update data
// ======================================================
if (isset($_POST['update'])) {
    $nama   = $_POST['nama_perusahaan'];
    $alamat = $_POST['alamat'];
    $telp   = $_POST['no_telp'];
    $fax    = $_POST['fax'];

    // Query Update
    $update = mysqli_query($koneksi, "UPDATE perusahaan 
                                     SET nama_perusahaan='$nama', alamat='$alamat', no_telp='$telp', fax='$fax' 
                                     WHERE id_perusahaan='$id'");
    if ($update) {
        header("Location: /sistem_faktur_penjualan/index.php?page=perusahaan");
    } else {
        echo "Gagal update data!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Perusahaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>Edit Data Perusahaan</h2>

    <!-- ======================================================
         3️⃣ Form untuk edit data perusahaan
         ====================================================== -->
    <form method="POST">
        <div class="mb-3">
            <label>Nama Perusahaan</label>
            <input type="text" name="nama_perusahaan" class="form-control" value="<?= $data['nama_perusahaan']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required><?= $data['alamat']; ?></textarea>
        </div>
        <div class="mb-3">
            <label>No. Telepon</label>
            <input type="text" name="no_telp" class="form-control" value="<?= $data['no_telp']; ?>">
        </div>
        <div class="mb-3">
            <label>Fax</label>
            <input type="text" name="fax" class="form-control" value="<?= $data['fax']; ?>">
        </div>
        <button type="submit" name="update" class="btn btn-success">Update</button>
        <a href="/sistem_faktur_penjualan/index.php?page=perusahaan" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
