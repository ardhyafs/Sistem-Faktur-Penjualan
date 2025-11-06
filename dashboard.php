<?php
// Pastikan koneksi.php sudah di-include di index.php
// Jika Anda mengakses file ini langsung (tidak disarankan),
// Anda perlu menambahkan include 'koneksi.php'; di sini.

// 1. Query untuk menghitung jumlah data
$count_customer_query = "SELECT COUNT(id_customer) AS total_customer FROM customer";
$result_customer = mysqli_query($koneksi, $count_customer_query);
$data_customer = mysqli_fetch_assoc($result_customer);
$total_customer = $data_customer['total_customer'];

$count_produk_query = "SELECT COUNT(id_produk) AS total_produk FROM produk";
$result_produk = mysqli_query($koneksi, $count_produk_query);
$data_produk = mysqli_fetch_assoc($result_produk);
$total_produk = $data_produk['total_produk'];

$count_perusahaan_query = "SELECT COUNT(id_perusahaan) AS total_perusahaan FROM perusahaan";
$result_perusahaan = mysqli_query($koneksi, $count_perusahaan_query);
$data_perusahaan = mysqli_fetch_assoc($result_perusahaan);
$total_perusahaan = $data_perusahaan['total_perusahaan'];

$count_faktur_query = "SELECT COUNT(no_faktur) AS total_faktur FROM faktur";
$result_faktur = mysqli_query($koneksi, $count_faktur_query);
$data_faktur = mysqli_fetch_assoc($result_faktur);
$total_faktur = $data_faktur['total_faktur'];

// Tambahan: Total Grand Total dari semua faktur
$sum_faktur_query = "SELECT SUM(grand_total) AS total_penjualan FROM faktur";
$result_sum = mysqli_query($koneksi, $sum_faktur_query);
$data_sum = mysqli_fetch_assoc($result_sum);
$total_penjualan = $data_sum['total_penjualan'] ?? 0;
?>

<div class="container-fluid">
    <div class="alert alert-success mt-3" role="alert">
        Selamat datang, **<?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?>**! Anda berhasil login.
    </div>
    
    <h2 class="mb-4">Dashboard Utama</h2>
    <p class="text-muted">Ini adalah area ringkasan sistem faktur penjualan Anda.</p>
    
    <div class="row">
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Customer
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php echo number_format($total_customer); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Produk
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php echo number_format($total_produk); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box-open fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Perusahaan
                            </div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                        <?php echo number_format($total_perusahaan); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-building fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Faktur Dibuat
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php echo number_format($total_faktur); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-invoice fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-xl-6 col-md-12 mb-4">
             <div class="card bg-dark text-white shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-light text-uppercase mb-1">
                                Total Nilai Penjualan (Grand Total)
                            </div>
                            <div class="h4 mb-0 font-weight-bold">
                                Rp <?php echo number_format($total_penjualan, 2, ',', '.'); ?>
                            </div>
                        </div>
                        <div class="col-auto">  
                            <i class="fas fa-dollar-sign fa-2x text-light"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</div>