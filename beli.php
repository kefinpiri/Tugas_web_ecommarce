<?php
session_start();

$id_produk = $_GET['id'];

// Jika keranjang sudah ada, tambah jumlahnya
if (isset($_SESSION['keranjang'][$id_produk])) {
    $_SESSION['keranjang'][$id_produk] += 1;
} else {
    $_SESSION['keranjang'][$id_produk] = 1;
}

// Beri notifikasi dan alihkan ke halaman keranjang
echo "<script>alert('Produk telah dimasukkan ke keranjang belanja!');</script>";
echo "<script>location='keranjang.php';</script>";
?>
