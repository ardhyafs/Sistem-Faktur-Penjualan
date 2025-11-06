<?php
// pages/faktur/index.php

// Pastikan file koneksi.php sudah di-include di index.php utama
// Asumsi variabel $baseURL sudah didefinisikan di koneksi.php
// Asumsi variabel $koneksi sudah didefinisikan dan terkoneksi

// Query untuk mengambil daftar faktur beserta nama customernya
$query_faktur = "
    SELECT 
        f.no_faktur, 
        f.tgl_faktur, 
        f.grand_total, 
        c.nama_customer
    FROM faktur f
    JOIN customer c ON f.id_customer = c.id_customer
    ORDER BY f.tgl_faktur DESC
";

$result_faktur = mysqli_query($koneksi, $query_faktur);

// --- Pastikan CSS untuk ikon Font Awesome sudah di-load di halaman utama (index.php) ---
?>

<div class="container mt-4">
    <h2>Daftar Faktur Penjualan</h2>
    <?php
// ... kode PHP di atas ...
// $result_faktur = mysqli_query($koneksi, $query_faktur);

// --- Pastikan session_start() sudah ada di router utama atau di sini ---
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="container mt-4">
    

    <?php if (isset($_SESSION['pesan_sukses'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['pesan_sukses']; unset($_SESSION['pesan_sukses']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['pesan_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['pesan_error']; unset($_SESSION['pesan_error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <a href="index.php?page=faktur&action=tambah" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Buat Faktur Baru
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No. Faktur</th>
                <th>Tanggal</th>
                <th>Customer</th>
                <th>Grand Total</th>
                <th style="width: 20%;">Aksi</th> </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result_faktur) > 0): ?>
                <?php while ($faktur = mysqli_fetch_assoc($result_faktur)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($faktur['no_faktur']); ?></td>
                        <td><?php echo date('d M Y', strtotime($faktur['tgl_faktur'])); ?></td>
                        <td><?php echo htmlspecialchars($faktur['nama_customer']); ?></td>
                        <td>Rp <?php echo number_format($faktur['grand_total'], 0, ',', '.'); ?></td>
                        
                        <td class="text-nowrap">
                            
                            <a href="<?php echo $baseURL; ?>/pages/faktur/print.php?no=<?php echo urlencode($faktur['no_faktur']); ?>" 
                               target="_blank" 
                               class="btn btn-info btn-sm me-1" 
                               title="Cetak Faktur">
                                <i class="fas fa-print"></i>
                            </a>

                            <a href="index.php?page=faktur&action=edit&no=<?php echo urlencode($faktur['no_faktur']); ?>" 
                               class="btn btn-warning btn-sm me-1" 
                               title="Edit Faktur">
                                <i class="fas fa-edit"></i>
                            </a>
                            
                            <a href="index.php?page=faktur&action=hapus&no=<?php echo urlencode($faktur['no_faktur']); ?>" 
                               class="btn btn-danger btn-sm" 
                               title="Hapus Faktur"
                               onclick="return confirm('Apakah Anda yakin ingin menghapus Faktur <?php echo $faktur['no_faktur']; ?>? Tindakan ini akan menghapus detail faktur juga.');">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">Belum ada data faktur.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>