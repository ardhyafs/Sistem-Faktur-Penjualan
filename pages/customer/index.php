<?php
// pages/customer/index.php

// ======================================================
// 1️⃣ Koneksi ke database
// Pastikan file koneksi.php sudah di-include di index.php utama
// Asumsi variabel $baseURL sudah didefinisikan di koneksi.php
// Asumsi variabel $koneksi sudah didefinisikan dan terkoneksi
// ======================================================

// Query untuk mengambil semua data customer dari tabel
$query_customer = mysqli_query($koneksi, "SELECT * FROM customer");

// NOTE: Karena file ini akan di-include ke index.php utama, 
// kita tidak perlu session_start() di sini.
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Customer</title>
    </head>
<body class="bg-light">
<div class="container mt-4">
    <h2 class="mb-3">Daftar Customer</h2>
    
    <div class="d-flex justify-content-between mb-3">
        <a href="index.php?page=customer&action=tambah" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Customer
        </a>
        
        <a href="<?php echo $baseURL; ?>/pages/customer/print.php" 
           target="_blank" 
           class="btn btn-info">
            <i class="fas fa-print"></i> Cetak Data Customer
        </a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Customer</th>
                <th>Perusahaan</th>
                <th>Alamat</th>
                <th style="width: 15%;">Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        // ======================================================
        // 4️⃣ Looping data customer
        // ======================================================
        $no = 1;
        if (mysqli_num_rows($query_customer) > 0) {
            while ($data = mysqli_fetch_assoc($query_customer)) {
            ?>
                <tr>
                    <td><?= $no; ?></td>
                    <td><?= htmlspecialchars($data['nama_customer']); ?></td>
                    <td><?= htmlspecialchars($data['perusahaan_cust']); ?></td>
                    <td><?= htmlspecialchars($data['alamat']); ?></td>
                    <td class="text-nowrap">
                        
                        <a href="index.php?page=customer&action=edit&id=<?php echo $data['id_customer']; ?>" 
                           class="btn btn-warning btn-sm me-1"
                           title="Edit">
                           <i class="fas fa-edit"></i> Edit
                        </a>
                        
                        <a href="index.php?page=customer&action=hapus&id=<?php echo $data['id_customer']; ?>" 
                           class="btn btn-danger btn-sm" 
                           title="Hapus"
                           onclick="return confirm('Apakah Anda yakin ingin menghapus data customer <?= htmlspecialchars($data['nama_customer']); ?>?');">
                           <i class="fas fa-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
            <?php 
            $no++;}
        } else {
            ?>
            <tr>
                <td colspan="5" class="text-center">Tidak ada data customer.</td>
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>