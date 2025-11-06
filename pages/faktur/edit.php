<?php
// ======================================================
// BAGIAN 1: PHP BACK-END (Koneksi, Query Data, dan Logika Edit/Update)
// ======================================================
include __DIR__ . '/../../koneksi.php'; 

// Pastikan nomor faktur diterima
if (!isset($_GET['no']) || empty($_GET['no'])) {
    header("Location: " . $baseURL . "/index.php?page=faktur");
    exit();
}

$no_faktur_lama = $_GET['no'];

// --- A. Query Data Pendukung (Customer dan Produk) ---
$query_customer = "SELECT id_customer, nama_customer FROM customer ORDER BY nama_customer";
$result_customer = mysqli_query($koneksi, $query_customer);

$query_produk = "SELECT id_produk, nama_produk, price FROM produk ORDER BY nama_produk";
$result_produk = mysqli_query($koneksi, $query_produk);

// --- B. Ambil Data Faktur Lama ---
$query_faktur_lama = "SELECT * FROM faktur WHERE no_faktur = ?";
$stmt_lama = mysqli_prepare($koneksi, $query_faktur_lama);
mysqli_stmt_bind_param($stmt_lama, "s", $no_faktur_lama);
mysqli_stmt_execute($stmt_lama);
$result_faktur_lama = mysqli_stmt_get_result($stmt_lama);
$faktur_lama = mysqli_fetch_assoc($result_faktur_lama);

if (!$faktur_lama) {
    echo "<div class='alert alert-danger'>Faktur tidak ditemukan!</div>";
    exit();
}

// Ambil Detail Faktur Lama
$query_detail_lama = "SELECT df.*, p.nama_produk 
                      FROM detail_faktur df 
                      JOIN produk p ON df.id_produk = p.id_produk
                      WHERE df.no_faktur = ?";
$stmt_detail_lama = mysqli_prepare($koneksi, $query_detail_lama);
mysqli_stmt_bind_param($stmt_detail_lama, "s", $no_faktur_lama);
mysqli_stmt_execute($stmt_detail_lama);
$result_detail_lama = mysqli_stmt_get_result($stmt_detail_lama);


// --- C. Logika Update Faktur (MySQL Transaction) ---
if (isset($_POST['update_faktur'])) {
    
    // 1. Ambil Data Baru
    $tgl_faktur     = $_POST['tgl_faktur'];
    $due_date       = $_POST['due_date'];
    $metode_bayar   = $_POST['metode_bayar'];
    $id_customer    = $_POST['id_customer'];
    
    $ppn_val        = $_POST['ppn'];
    $dp_val         = $_POST['dp'];
    $grand_total    = $_POST['grand_total']; 

    $produk_ids     = $_POST['id_produk'];
    $qtys           = $_POST['qty'];
    $prices         = $_POST['price_satuan']; 

    // 2. Mulai MySQL Transaction
    mysqli_begin_transaction($koneksi);

    try {
        // --- A. UPDATE KE TABEL FAKTUR (Header) ---
        $query_update_faktur = "UPDATE faktur SET tgl_faktur=?, due_date=?, metode_bayar=?, ppn=?, dp=?, grand_total=?, id_customer=?
                                WHERE no_faktur = ?";
        
        $stmt_update_faktur = mysqli_prepare($koneksi, $query_update_faktur);
        // Tipe: sssddsiis (String, String, String, Decimal, Decimal, Decimal, Int, Int, String)
        mysqli_stmt_bind_param($stmt_update_faktur, "sssdddis", 
            $tgl_faktur, $due_date, $metode_bayar, $ppn_val, $dp_val, $grand_total, $id_customer, $no_faktur_lama
        );

        if (!mysqli_stmt_execute($stmt_update_faktur)) {
            throw new Exception("Gagal mengupdate header faktur.");
        }
        mysqli_stmt_close($stmt_update_faktur);

        // --- B. HAPUS SEMUA DETAIL LAMA ---
        $query_delete_detail = "DELETE FROM detail_faktur WHERE no_faktur = ?";
        $stmt_delete_detail = mysqli_prepare($koneksi, $query_delete_detail);
        mysqli_stmt_bind_param($stmt_delete_detail, "s", $no_faktur_lama);
        if (!mysqli_stmt_execute($stmt_delete_detail)) {
             throw new Exception("Gagal menghapus detail faktur lama.");
        }
        mysqli_stmt_close($stmt_delete_detail);
        
        // --- C. SIMPAN DETAIL BARU (Sama seperti tambah.php) ---
        $query_detail = "INSERT INTO detail_faktur (no_faktur, id_produk, qty, price)
                         VALUES (?, ?, ?, ?)";
        
        $stmt_detail = mysqli_prepare($koneksi, $query_detail);

        for ($i = 0; $i < count($produk_ids); $i++) {
            $id_produk  = $produk_ids[$i];
            $qty        = $qtys[$i];
            $price_satuan = $prices[$i];

            mysqli_stmt_bind_param($stmt_detail, "siid", 
                $no_faktur_lama, $id_produk, $qty, $price_satuan
            );

            if (!mysqli_stmt_execute($stmt_detail)) {
                throw new Exception("Gagal menyimpan detail faktur baru untuk produk ID: " . $id_produk);
            }
        }
        mysqli_stmt_close($stmt_detail);
        
        // --- D. COMMIT TRANSACTION ---
        mysqli_commit($koneksi);

        // Redirect ke halaman daftar faktur jika semua berhasil
        header("Location: " . $baseURL . "/index.php?page=faktur");
        exit();

    } catch (Exception $e) {
        // --- E. ROLLBACK TRANSACTION JIKA ADA ERROR ---
        mysqli_rollback($koneksi);
        echo "<div class='alert alert-danger'>Update Faktur GAGAL! Rincian: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Faktur <?php echo $no_faktur_lama; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2 class="mb-4">Edit Faktur Penjualan #<?php echo htmlspecialchars($no_faktur_lama); ?></h2>

    <form method="POST">
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-warning text-white">Data Faktur</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">No. Faktur</label>
                            <input type="text" name="no_faktur" class="form-control" readonly value="<?php echo htmlspecialchars($faktur_lama['no_faktur']); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Faktur</label>
                            <input type="date" name="tgl_faktur" class="form-control" required value="<?php echo htmlspecialchars($faktur_lama['tgl_faktur']); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Due Date (Jatuh Tempo)</label>
                            <input type="date" name="due_date" class="form-control" value="<?php echo htmlspecialchars($faktur_lama['due_date']); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Customer</label>
                            <select name="id_customer" class="form-control" required>
                                <option value="">-- Pilih Customer --</option>
                                <?php mysqli_data_seek($result_customer, 0); // Reset pointer ?>
                                <?php while ($cust = mysqli_fetch_assoc($result_customer)): ?>
                                    <option value="<?php echo $cust['id_customer']; ?>" <?php echo ($cust['id_customer'] == $faktur_lama['id_customer']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cust['nama_customer']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Metode Bayar</label>
                            <input type="text" name="metode_bayar" class="form-control" value="<?php echo htmlspecialchars($faktur_lama['metode_bayar']); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">User (Pencatat)</label>
                            <input type="text" name="user" class="form-control" value="<?php echo htmlspecialchars($faktur_lama['user']); ?>" readonly>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-success text-white">Detail Produk</div>
            <div class="card-body">
                <table class="table table-bordered table-sm" id="detail_table">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th style="width: 10%;">QTY</th>
                            <th style="width: 15%;">Harga Satuan</th>
                            <th style="width: 20%;">Sub Total</th>
                            <th style="width: 5%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $has_details = false;
                        mysqli_data_seek($result_detail_lama, 0); // Reset pointer detail
                        while ($detail = mysqli_fetch_assoc($result_detail_lama)): 
                            $has_details = true;
                            $sub_total_row = $detail['qty'] * $detail['price'];
                        ?>
                            <tr>
                                <td>
                                    <select name="id_produk[]" class="form-control form-control-sm product-select" required>
                                        <option value="<?php echo $detail['id_produk']; ?>" data-price="<?php echo $detail['price']; ?>" selected><?php echo htmlspecialchars($detail['nama_produk']); ?></option>
                                    </select>
                                </td>
                                <td><input type="number" name="qty[]" class="form-control form-control-sm input-qty" value="<?php echo $detail['qty']; ?>" min="1" required></td>
                                <td><input type="text" name="price_satuan[]" class="form-control form-control-sm input-price" readonly value="<?php echo $detail['price']; ?>"></td>
                                <td><input type="text" name="sub_total_row[]" class="form-control form-control-sm sub-total-row" readonly value="<?php echo number_format($sub_total_row, 2, '.', ''); ?>"></td>
                                <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button></td>
                            </tr>
                        <?php endwhile; 
                        if (!$has_details): ?>
                            <tr><td colspan="5" class="text-center text-muted">Silahkan tambahkan produk menggunakan tombol di bawah.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <button type="button" class="btn btn-outline-success btn-sm" id="add_row">
                    <i class="fas fa-plus"></i> Tambah Produk
                </button>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row justify-content-end">
                    <div class="col-md-5">
                        <div class="mb-3">
                            <label class="form-label">Sub Total</label>
                            <input type="text" name="sub_total" id="sub_total" class="form-control text-end" readonly value="<?php echo number_format($faktur_lama['grand_total'] / (1 + 0.11), 2, '.', ''); // Ini perhitungan reverse engineered dari grand_total yang disimpan, jika grand_total adalah total kotor. ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">PPN</label>
                            <input type="text" name="ppn" id="ppn" class="form-control text-end" readonly value="<?php echo htmlspecialchars($faktur_lama['ppn']); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">DP (Uang Muka)</label> 
                            <input type="number" name="dp" id="dp" class="form-control text-end" value="<?php echo htmlspecialchars($faktur_lama['dp']); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Grand Total</label>
                            <input type="text" name="grand_total" id="grand_total" class="form-control text-end fw-bold bg-warning bg-opacity-50" readonly value="<?php echo htmlspecialchars($faktur_lama['grand_total']); ?>">
                        </div>
                    </div>
                </div>
                
                <button type="submit" name="update_faktur" class="btn btn-warning mt-3">
                    <i class="fas fa-edit"></i> Update Faktur
                </button>
                <a href="<?php echo $baseURL; ?>/index.php?page=faktur" class="btn btn-secondary mt-3">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Logic JavaScript sama persis dengan tambah.php, tetapi harus mengatasi nilai awal.

$(document).ready(function() {
    var daftarProduk = [];
    
    // 1. BLOK PHP UNTUK TRANSFER DATA PRODUK KE JAVASCRIPT
    <?php
    if (isset($result_produk) && $result_produk) {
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

    // 2. FUNGSI UNTUK MEMBUAT DROPDOWN PRODUK
    function createProductSelect(selectedId = null, selectedPrice = 0) {
        var options = '<option value="">-- Pilih Produk --</option>';
        $.each(daftarProduk, function(i, produk) {
            var selected = (produk.id == selectedId) ? 'selected' : '';
            options += '<option value="' + produk.id + '" data-price="' + produk.harga + '" ' + selected + '>' + produk.nama + '</option>';
        });
        return '<select name="id_produk[]" class="form-control form-control-sm product-select" required>' + options + '</select>';
    }

    // 3. FUNGSI UNTUK MENAMBAH BARIS DETAIL BARU
    function addNewRow() {
        var newRow = '<tr>' +
            '<td>' + createProductSelect() + '</td>' +
            '<td><input type="number" name="qty[]" class="form-control form-control-sm input-qty" value="1" min="1" required></td>' +
            '<td><input type="text" name="price_satuan[]" class="form-control form-control-sm input-price" readonly value="0"></td>' +
            '<td><input type="text" name="sub_total_row[]" class="form-control form-control-sm sub-total-row" readonly value="0"></td>' +
            '<td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button></td>' +
            '</tr>';
        
        $('#detail_table tbody tr:contains("Silahkan tambahkan produk...")').remove();
        $('#detail_table tbody').append(newRow);
    }
    
    // 4. MENGGANTI DROPDOWN PRODUK LAMA DENGAN DROPDOWN PENUH
    $('#detail_table tbody tr').each(function() {
        var $row = $(this);
        var oldSelect = $row.find('.product-select');
        var selectedId = oldSelect.val();
        var selectedPrice = oldSelect.find('option:selected').data('price');

        // Ganti elemen select lama dengan select baru yang berisi semua opsi
        oldSelect.replaceWith(createProductSelect(selectedId, selectedPrice));
        calculateRowTotal($row); // Hitung ulang untuk memastikan total awal benar
    });

    // 5. EVENT LISTENERS
    $('#add_row').on('click', function() {
        addNewRow();
    });

    $(document).on('click', '.remove-row', function() {
        $(this).closest('tr').remove();
        calculateGrandTotal(); 
    });

    $(document).on('change', '.product-select', function() {
        var $row = $(this).closest('tr');
        var selectedOption = $(this).find('option:selected');
        var price = parseFloat(selectedOption.data('price')) || 0; 
        
        $row.find('.input-price').val(price.toFixed(2));
        calculateRowTotal($row);
    });

    $(document).on('input', '.input-qty', function() {
        var $row = $(this).closest('tr');
        calculateRowTotal($row);
    });
    
    $(document).on('input', '#dp', function() {
        calculateGrandTotal(); 
    });

    // 6. FUNGSI PERHITUNGAN
    function calculateRowTotal($row) {
        var qty = parseFloat($row.find('.input-qty').val()) || 0;
        var price = parseFloat($row.find('.input-price').val()) || 0;
        var subTotal = qty * price;
        
        $row.find('.sub-total-row').val(subTotal.toFixed(2));
        calculateGrandTotal();
    }

    function calculateGrandTotal() {
        var totalSubTotal = 0;
        $('.sub-total-row').each(function() {
            totalSubTotal += parseFloat($(this).val()) || 0;
        });

        var ppnRate = 0.11; 
        var ppnValue = totalSubTotal * ppnRate;
        var totalKotor = totalSubTotal + ppnValue;
        var dp = parseFloat($('#dp').val()) || 0;
        
        $('#sub_total').val(totalSubTotal.toFixed(2));
        $('#ppn').val(ppnValue.toFixed(2));
        
        // Grand Total yang ditampilkan: Total Kotor - DP
        $('#grand_total').val((totalKotor - dp).toFixed(2)); 
    }
    
    // Panggil saat dokumen siap untuk memastikan total awal benar
    calculateGrandTotal(); 
});
</script>
</body>
</html>