<?php
session_start();
include "../../config/koneksi.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

if ($_SESSION['role'] != 'petugas') {
    header("Location: ../../auth/login.php");
    exit;
}

if (isset($_POST['bayar'])) {

    $produk_id   = $_POST['produk_id'];
    $qty         = $_POST['qty'];
    $customer_id = $_POST['customer_id']; // user yang membeli
    $petugas_id  = $_SESSION['user_id'];  // kasir

    // Ambil data produk
    $data = mysqli_query($conn, "SELECT * FROM produk WHERE produk_id='$produk_id'");
    $p = mysqli_fetch_assoc($data);

    if (!$p) {
        die("Produk tidak ditemukan");
    }

    if ($qty > $p['stok']) {
        die("Stok tidak cukup");
    }

    $harga    = $p['harga'];
    $subtotal = $harga * $qty;

    // SIMPAN TRANSAKSI (PENTING)
    $insert = mysqli_query($conn, "
        INSERT INTO transaksi (user_id, customer_id, total, tanggal)
        VALUES ('$petugas_id', '$customer_id', '$subtotal', NOW())
    ");

    if (!$insert) {
        die("Gagal simpan transaksi: " . mysqli_error($conn));
    }

    $transaksi_id = mysqli_insert_id($conn);

    // SIMPAN DETAIL TRANSAKSI
    $detail = mysqli_query($conn, "
        INSERT INTO transaksi_detail 
        (transaksi_id, produk_id, qty, harga, subtotal)
        VALUES 
        ('$transaksi_id', '$produk_id', '$qty', '$harga', '$subtotal')
    ");

    if (!$detail) {
        die("Gagal simpan detail: " . mysqli_error($conn));
    }

    // UPDATE STOK
    mysqli_query($conn, "
        UPDATE produk 
        SET stok = stok - $qty 
        WHERE produk_id='$produk_id'
    ");

    header("Location: index.php?status=sukses");
    exit;
}
