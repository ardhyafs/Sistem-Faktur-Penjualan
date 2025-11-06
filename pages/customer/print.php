<?php
// pages/customer/print.php

session_start();
// Akses koneksi.php dari root folder
include __DIR__ . '/../../koneksi.php'; 

// Cek autentikasi (disarankan)
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: " . $baseURL . "/pages/auth/login.php");
    exit();
}

// Ambil semua data customer
$query_customer = "SELECT id_customer, nama_customer, perusahaan_cust, alamat FROM customer ORDER BY id_customer ASC";
$result_customer = mysqli_query($koneksi, $query_customer);
$customers = mysqli_fetch_all($result_customer, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Data Customer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* CSS khusus untuk cetak */
        @media print {
            .btn-print {
                display: none; 
            }
        }
        body { font-size: 10pt; }
        .print-area {
            max-width: 800px;
            margin: auto;
            padding: 20px;
        }
    </style>
</head>
<body onload="window.print()">
<div class="print-area">
    <div class="text-center mb-4">
        <h2>LAPORAN DATA CUSTOMER</h2>
        <p>Dicetak pada: <?php echo date('d M Y H:i:s'); ?></p>
    </div>

    <table class="table table-bordered table-sm">
        <thead class="table-dark">
            <tr>
                <th style="width: 50px;">No</th> 
                <th>Nama Customer</th>
                <th>Perusahaan</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($customers)): ?>
                <?php 
                // INISIALISASI COUNTER
                $i = 1; 
                foreach ($customers as $customer): 
                ?>
                    <tr>
                        <td><?php echo $i; ?></td> 
                        <td><?php echo htmlspecialchars($customer['nama_customer']); ?></td>
                        <td><?php echo htmlspecialchars($customer['perusahaan_cust']); ?></td>
                        <td><?php echo htmlspecialchars($customer['alamat']); ?></td>
                    </tr>
                <?php 
                // NAIKKAN COUNTER
                $i++;
                endforeach; 
                ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">Tidak ada data customer.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="mt-5 text-center btn-print">
        <button onclick="window.print()" class="btn btn-primary me-2">Cetak Sekarang</button>
        <button onclick="window.close()" class="btn btn-secondary">Tutup</button>
    </div>
</div>
</body>
</html>