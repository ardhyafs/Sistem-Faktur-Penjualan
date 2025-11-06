<?php
// ======================================================
// 1️⃣ Menghubungkan file ini dengan koneksi ke database
// ======================================================
include __DIR__ . '/../../koneksi.php';

// ======================================================
// 2️⃣ Menjalankan query untuk mengambil semua data perusahaan
// ======================================================
$query = mysqli_query($koneksi, "SELECT * FROM perusahaan");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Perusahaan</title>
    <!-- Menggunakan Bootstrap untuk tampilan  -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-3 text-center">Data Perusahaan</h2>
    <!-- Tombol untuk menambah data -->
    <a href="index.php?page=perusahaan&action=tambah" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Tambah Perusahaan
</a>

    <!-- ======================================================
         3️⃣ Tabel menampilkan seluruh data perusahaan
         ====================================================== -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Perusahaan</th>
                <th>Alamat</th>
                <th>No. Telp</th>
                <th>Fax</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        // ======================================================
        // 4️⃣ Melakukan iterasi (looping) untuk menampilkan data
        // ======================================================
        $no = 1;
        while ($data = mysqli_fetch_array($query)) {
        ?>
            <tr>
                <td><?= $no; ?></td>
                <td><?= $data['nama_perusahaan']; ?></td>
                <td><?= $data['alamat']; ?></td>
                <td><?= $data['no_telp']; ?></td>
                <td><?= $data['fax']; ?></td>
                <td>
                    <!-- Tombol Edit & Hapus -->
                    <a href="<?php echo $baseURL; ?>/pages/perusahaan/edit.php?id=<?php echo $data['id_perusahaan']; ?>" class="btn btn-warning btn-sm">
    Edit
</a>
                    <a href="<?php echo $baseURL; ?>/pages/perusahaan/hapus.php?id=<?php echo $data['id_perusahaan']; ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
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
