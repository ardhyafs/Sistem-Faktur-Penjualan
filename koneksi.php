<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_faktur");
$baseURL = "http://localhost:8080/sistem_faktur_penjualan";

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
