<?php
// pages/faktur/print.php

// 1. SETUP
session_start();
// Path keluar 2 tingkat untuk mencapai koneksi.php di root
include __DIR__ . '/../../koneksi.php'; 

// Cek autentikasi (opsional)
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: " . $baseURL . "/pages/auth/login.php");
    exit();
}

// 2. AMBIL DATA FAKTUR
$no_faktur = $_GET['no'] ?? ''; // Ambil nomor faktur dari URL

if (empty($no_faktur)) {
    die("Nomor faktur tidak ditemukan.");
}

// Ambil data Faktur (Header)
$query_faktur = "SELECT f.*, c.nama_customer, p.nama_perusahaan 
                 FROM faktur f
                 JOIN customer c ON f.id_customer = c.id_customer
                 LEFT JOIN perusahaan p ON f.id_perusahaan = p.id_perusahaan
                 WHERE f.no_faktur = ?";
$stmt_faktur = mysqli_prepare($koneksi, $query_faktur);
mysqli_stmt_bind_param($stmt_faktur, "s", $no_faktur);
mysqli_stmt_execute($stmt_faktur);
$result_faktur = mysqli_stmt_get_result($stmt_faktur);
$faktur = mysqli_fetch_assoc($result_faktur);
mysqli_stmt_close($stmt_faktur);

if (!$faktur) {
    die("Data faktur tidak ditemukan untuk nomor: " . htmlspecialchars($no_faktur));
}

// Ambil data Detail Faktur (Item Baris)
$query_detail = "SELECT df.*, pr.nama_produk 
                 FROM detail_faktur df
                 JOIN produk pr ON df.id_produk = pr.id_produk
                 WHERE df.no_faktur = ?";
$stmt_detail = mysqli_prepare($koneksi, $query_detail);
mysqli_stmt_bind_param($stmt_detail, "s", $no_faktur);
mysqli_stmt_execute($stmt_detail);
$result_detail = mysqli_stmt_get_result($stmt_detail);
// Simpan hasil ke array untuk ditampilkan
$details = mysqli_fetch_all($result_detail, MYSQLI_ASSOC);
mysqli_stmt_close($stmt_detail);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Faktur #<?php echo htmlspecialchars($no_faktur); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* CSS khusus untuk cetak */
        @media print {
            .btn-print {
                display: none; /* Sembunyikan tombol cetak saat mencetak */
            }
        }
        body { font-size: 11pt; }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, .15);
        }
        .invoice-box table { width: 100%; line-height: inherit; text-align: left; }
    </style>
</head>
<body onload="window.print()"> <div class="invoice-box">
    <div class="row mb-4">
        <div class="col-6">
            <h1 class="text-primary">FAKTUR PENJUALAN</h1>
            <h5 class="text-muted">No. <?php echo htmlspecialchars($faktur['no_faktur']); ?></h5>
        </div>
        <div class="col-6 text-end">
            <strong><?php echo htmlspecialchars($faktur['nama_perusahaan'] ?? 'Nama Perusahaan Anda'); ?></strong><br>
            Dicatat oleh: <?php echo htmlspecialchars($faktur['user']); ?><br>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-6">
            <strong>Kepada:</strong><br>
            <?php echo htmlspecialchars($faktur['nama_customer']); ?><br>
            </div>
        <div class="col-6 text-end">
            Tanggal Faktur: <?php echo date('d M Y', strtotime($faktur['tgl_faktur'])); ?><br>
            Jatuh Tempo: <?php echo date('d M Y', strtotime($faktur['due_date'])); ?><br>
            Metode Bayar: <?php echo htmlspecialchars($faktur['metode_bayar']); ?>
        </div>
    </div>

    <table class="table table-bordered table-sm">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th class="text-end">QTY</th>
                <th class="text-end">Harga Satuan</th>
                <th class="text-end">Sub Total</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $sub_total_keseluruhan = 0;
            $i = 1;
            foreach ($details as $item): 
                $sub_total_item = $item['qty'] * $item['price'];
                $sub_total_keseluruhan += $sub_total_item;
            ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo htmlspecialchars($item['nama_produk']); ?></td>
                    <td class="text-end"><?php echo number_format($item['qty']); ?></td>
                    <td class="text-end">Rp <?php echo number_format($item['price'], 2, ',', '.'); ?></td>
                    <td class="text-end">Rp <?php echo number_format($sub_total_item, 2, ',', '.'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="row justify-content-end">
        <div class="col-md-5">
            <table class="table table-sm table-borderless">
                <tr>
                    <th>Sub Total:</th>
                    <td class="text-end">Rp <?php echo number_format($sub_total_keseluruhan, 2, ',', '.'); ?></td>
                </tr>
                <tr>
                    <th>PPN:</th>
                    <td class="text-end">Rp <?php echo number_format($faktur['ppn'], 2, ',', '.'); ?></td>
                </tr>
                <tr>
                    <th>Total Kotor:</th>
                    <td class="text-end">Rp <?php echo number_format($sub_total_keseluruhan + $faktur['ppn'], 2, ',', '.'); ?></td>
                </tr>
                <tr>
                    <th>DP (Uang Muka):</th>
                    <td class="text-end text-danger">Rp (<?php echo number_format($faktur['dp'], 2, ',', '.'); ?>)</td>
                </tr>
                <tr class="bg-light fw-bold">
                    <th>GRAND TOTAL:</th>
                    <td class="text-end">Rp <?php echo number_format($faktur['grand_total'], 2, ',', '.'); ?></td>
                </tr>
            </table>
        </div>
    </div>

    <div class="mt-5 text-center btn-print">
        <button onclick="window.print()" class="btn btn-primary me-2">Cetak Sekarang</button>
        <button onclick="window.close()" class="btn btn-secondary">Tutup</button>
    </div>
</div>
</body>
</html>