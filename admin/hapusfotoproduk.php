<?php 

$id_foto = $_GET["idfoto"];
$id_produk = $_GET["idproduk"];


//ambil data dari device
$ambilfoto = $koneksi->query("SELECT * FROM produk_foto WHERE id_produk_foto='$id_foto' ");
$detailfoto = $ambilfoto->fetch_assoc(); 

$namafilefoto = $detailfoto["nama_produk_foto"];
// echo "<pre>";
// print_r($namafilefoto);
// echo "</pre>";

//hapus file foto dari folder device
unlink("../foto_produk/".$namafilefoto);


//menghapus dari database
$koneksi->query("DELETE FROM produk_foto WHERE id_produk_foto ='$id_foto' ");


echo "<script>alert('Foto Produk Talah Dihapus');</script>";
echo "<script>location='index.php?halaman=detailproduk&id=$id_produk';</script>";


 ?>

