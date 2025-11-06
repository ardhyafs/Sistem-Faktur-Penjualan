<?php
// pages/faktur/tambah.php

 // Jalankan sesi (hapus jika sudah diindex.php)
include __DIR__ . '/../../koneksi.php';

// Cek login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: " . $baseURL . "/pages/auth/login.php");
    exit();
}

$current_user = $_SESSION['username'] ?? 'User Tidak Dikenal';

// --- A. Ambil data Customer & Produk ---
$query_customer = "SELECT id_customer, nama_customer FROM customer ORDER BY nama_customer";
$result_customer = mysqli_query($koneksi, $query_customer);

$query_produk = "SELECT id_produk, nama_produk, price FROM produk ORDER BY nama_produk";
$result_produk = mysqli_query($koneksi, $query_produk);

// --- B. Generate Nomor Faktur ---
function generate_no_faktur() {
    return 'INV' . date('Ymd') . '/' . substr(time(), -4);
}

// --- C. Logika Simpan Faktur ---
if (isset($_POST['simpan_faktur'])) {
    $no_faktur     = $_POST['no_faktur'];
    $tgl_faktur    = $_POST['tgl_faktur'];
    $due_date      = $_POST['due_date'];
    $metode_bayar  = $_POST['metode_bayar'];
    $id_customer   = $_POST['id_customer'];
    $user          = $current_user;
    $id_perusahaan = 1;
    $ppn_val       = $_POST['ppn'];
    $dp_val        = $_POST['dp'];
    $grand_total   = $_POST['grand_total'];

    $produk_ids = $_POST['id_produk'] ?? [];
    $qtys       = $_POST['qty'] ?? [];
    $prices     = $_POST['price_satuan'] ?? [];

    if (empty($produk_ids) || empty($metode_bayar)) {
        echo "<div class='alert alert-warning'>GAGAL! Pastikan metode bayar dan minimal 1 produk telah dipilih.</div>";
    } else {
        mysqli_begin_transaction($koneksi);
        try {
            // --- Simpan Faktur Header ---
            $query_faktur = "INSERT INTO faktur 
                (no_faktur, tgl_faktur, due_date, metode_bayar, ppn, dp, grand_total, user, id_customer, id_perusahaan)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt_faktur = mysqli_prepare($koneksi, $query_faktur);
            mysqli_stmt_bind_param(
                $stmt_faktur,
                "sssdddsiii",
                $no_faktur,
                $tgl_faktur,
                $due_date,
                $metode_bayar,
                $ppn_val,
                $dp_val,
                $grand_total,
                $user,
                $id_customer,
                $id_perusahaan
            );
            if (!mysqli_stmt_execute($stmt_faktur)) {
                throw new Exception("Gagal menyimpan header faktur: " . mysqli_error($koneksi));
            }
            mysqli_stmt_close($stmt_faktur);

            // --- Simpan Detail & Update Stok ---
            $query_detail = "INSERT INTO detail_faktur (no_faktur, id_produk, qty, price) VALUES (?, ?, ?, ?)";
            $stmt_detail = mysqli_prepare($koneksi, $query_detail);

            $query_stok = "UPDATE produk SET stock = stock - ? WHERE id_produk = ?";
            $stmt_stok = mysqli_prepare($koneksi, $query_stok);

            for ($i = 0; $i < count($produk_ids); $i++) {
                $id_produk    = (int)$produk_ids[$i];
                $qty          = (int)$qtys[$i];
                $price_satuan = (float)$prices[$i];

                mysqli_stmt_bind_param($stmt_detail, "siid", $no_faktur, $id_produk, $qty, $price_satuan);
                if (!mysqli_stmt_execute($stmt_detail)) {
                    throw new Exception("Gagal menyimpan detail faktur untuk produk ID: " . $id_produk);
                }

                mysqli_stmt_bind_param($stmt_stok, "ii", $qty, $id_produk);
                if (!mysqli_stmt_execute($stmt_stok)) {
                    throw new Exception("Gagal mengurangi stok produk ID: " . $id_produk);
                }
            }

            mysqli_stmt_close($stmt_detail);
            mysqli_stmt_close($stmt_stok);

            // Commit
            mysqli_commit($koneksi);
            header("Location: " . $baseURL . "/index.php?page=faktur");
            exit();
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<div class='alert alert-danger'>Transaksi GAGAL! Rincian: " . $e->getMessage() . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Buat Faktur Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2 class="mb-4">Buat Faktur Penjualan Baru</h2>

    <form method="POST">
        <!-- DATA FAKTUR -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">Data Faktur</div>
            <div class="card-body">
                <div class="row">
                    <!-- Kolom Kiri -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">No. Faktur</label>
                            <input type="text" name="no_faktur" class="form-control" readonly value="<?php echo generate_no_faktur(); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Faktur</label>
                            <input type="date" name="tgl_faktur" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Due Date (Jatuh Tempo)</label>
                            <input type="date" name="due_date" class="form-control">
                        </div>
                    </div>

                    <!-- Kolom Kanan -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Customer</label>
                            <select name="id_customer" class="form-control" required>
                                <option value="">-- Pilih Customer --</option>
                                <?php mysqli_data_seek($result_customer, 0); ?>
                                <?php while ($cust = mysqli_fetch_assoc($result_customer)): ?>
                                    <option value="<?php echo $cust['id_customer']; ?>">
                                        <?php echo htmlspecialchars($cust['nama_customer']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Metode Bayar</label>
                            <select name="metode_bayar" class="form-control" required>
                                <option value="">-- Pilih Metode --</option>
                                <option value="Tunai">Tunai</option>
                                <option value="NonTunai">NonTunai</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">User (Pencatat)</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($current_user); ?>" readonly>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- DETAIL PRODUK -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-success text-white">Detail Produk</div>
            <div class="card-body">
                <table class="table table-bordered table-sm" id="detail_table">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th width="10%">QTY</th>
                            <th width="15%">Harga Satuan</th>
                            <th width="20%">Sub Total</th>
                            <th width="5%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td colspan="5" class="text-center text-muted">Silahkan tambahkan produk menggunakan tombol di bawah.</td></tr>
                    </tbody>
                </table>
                <button type="button" class="btn btn-outline-success btn-sm" id="add_row">
                    <i class="fas fa-plus"></i> Tambah Produk
                </button>
            </div>
        </div>

        <!-- TOTAL -->
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row justify-content-end">
                    <div class="col-md-5">
                        <div class="mb-3">
                            <label class="form-label">Sub Total</label>
                            <input type="text" name="sub_total" id="sub_total" class="form-control text-end" readonly value="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">PPN</label>
                            <input type="text" name="ppn" id="ppn" class="form-control text-end" readonly value="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">DP (Uang Muka)</label>
                            <input type="number" name="dp" id="dp" class="form-control text-end" value="0" min="0" step="any">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Grand Total</label>
                            <input type="text" name="grand_total" id="grand_total" class="form-control text-end fw-bold bg-warning bg-opacity-50" readonly value="0">
                        </div>
                    </div>
                </div>

                <button type="submit" name="simpan_faktur" class="btn btn-primary mt-3">
                    <i class="fas fa-save"></i> Simpan Faktur
                </button>
                <a href="<?php echo $baseURL; ?>/index.php?page=faktur" class="btn btn-secondary mt-3">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </div>
    </form>
</div>

<!-- SCRIPT -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function() {
    let daftarProduk = [];

    <?php
    if ($result_produk) {
        mysqli_data_seek($result_produk, 0);
        $produk_data = [];
        while ($p = mysqli_fetch_assoc($result_produk)) {
            $produk_data[] = [
                'id' => $p['id_produk'],
                'nama' => htmlspecialchars($p['nama_produk']),
                'harga' => $p['price']
            ];
        }
        echo "daftarProduk = " . json_encode($produk_data) . ";\n";
    }
    ?>

    function createProductSelect() {
        let options = '<option value="">-- Pilih Produk --</option>';
        $.each(daftarProduk, function(i, produk) {
            options += `<option value="${produk.id}" data-price="${produk.harga}">${produk.nama}</option>`;
        });
        return `<select name="id_produk[]" class="form-control form-control-sm product-select" required>${options}</select>`;
    }

    function addNewRow() {
        const newRow = `
        <tr>
            <td>${createProductSelect()}</td>
            <td><input type="number" name="qty[]" class="form-control form-control-sm input-qty" value="1" min="1" required></td>
            <td><input type="text" name="price_satuan[]" class="form-control form-control-sm input-price" readonly value="0"></td>
            <td><input type="text" name="sub_total_row[]" class="form-control form-control-sm sub-total-row" readonly value="0"></td>
            <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button></td>
        </tr>`;
        $('#detail_table tbody tr:contains("Silahkan tambahkan produk")').remove();
        $('#detail_table tbody').append(newRow);
    }

    $('#add_row').click(addNewRow);
    $(document).on('click', '.remove-row', function() {
        $(this).closest('tr').remove();
        calculateGrandTotal();
    });

    $(document).on('change', '.product-select', function() {
        const $row = $(this).closest('tr');
        const price = parseFloat($(this).find('option:selected').data('price')) || 0;
        $row.find('.input-price').val(price.toFixed(2));
        calculateRowTotal($row);
    });

    $(document).on('input', '.input-qty, #dp', function() {
        calculateGrandTotal();
    });

    function calculateRowTotal($row) {
        const qty = parseFloat($row.find('.input-qty').val()) || 0;
        const price = parseFloat($row.find('.input-price').val()) || 0;
        const subTotal = qty * price;
        $row.find('.sub-total-row').val(subTotal.toFixed(2));
        calculateGrandTotal();
    }

    function calculateGrandTotal() {
        let totalSubTotal = 0;
        $('.sub-total-row').each(function() {
            totalSubTotal += parseFloat($(this).val()) || 0;
        });
        const ppnRate = 0.11;
        const ppnValue = totalSubTotal * ppnRate;
        const dp = parseFloat($('#dp').val()) || 0;
        const total = totalSubTotal + ppnValue - dp;

        $('#sub_total').val(totalSubTotal.toFixed(2));
        $('#ppn').val(ppnValue.toFixed(2));
        $('#grand_total').val(total.toFixed(2));
    }

    calculateGrandTotal();
});
</script>
</body>
</html>
