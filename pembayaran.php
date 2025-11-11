<?php 
session_start();
include 'koneksi.php';
//jk tidak ada sesion pelanggan(blm login)
if (!isset($_SESSION["pelanggan"]) OR empty($_SESSION['pelanggan'])) 
{
	echo "<script>alert('Silakan login');</script>";
	echo "<script>location='login.php';</script>";
	exit();
}


//mendapatkan id dari url
$idpem=$_GET["id"];
$ambil = $koneksi->query("SELECT * FROM pembelian WHERE id_pembelian='$idpem'");
$detpen = $ambil->fetch_assoc();

// echo "<pre>";

// print_r($detpen);
// print_r($_SESSION);

// echo "</pre>";

//mendapatkan id_pelanggan yg beli
$id_pelanggan_beli = $detpen["id_pelanggan"];
//mendapatkan id_pelanggan yg login
$id_pelanggan_login = $_SESSION["pelanggan"]["id_pelanggan"];

if ($id_pelanggan_login !== $id_pelanggan_beli) 
{
	echo "<script>alert('Bukan Halaman pembayaran anda!!!!');</script>";
	echo "<script>location='riwayat.php';</script>";
	exit();
}

 ?>
 <!DOCTYPE html>
 <html lang="en">
 <head>
 	<meta charset="UTF-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1.0">
 	<title>Pembayaran</title>
 	<link rel="stylesheet" href="admin/assets/css/style.css">
 </head>
 <body>
 <?php include 'menu.php'; ?>
 <div class="container">
 	<h2>Konfirmasi Pembayaran</h2>
 	<p>Kirim bukti pembayaran Anda disini</p>
 	<div class="alert alert-info">total tagihan Anda<strong>Rp. <?php echo number_format($detpen["total_pembelian"]) ?></strong></div>

 	<form action="" method="post" enctype="multipart/form-data">
 		<div class="form-group">
 			<label for="">Nama Penyetor</label>
 			<input type="text" class="form-control" name="nama" required>
 		</div>
 		<div class="form-group">
 			<label for="">Bank</label>
 			<input type="text" class="form-control" name="bank" required>
 		</div>
 		<div class="form-group">
 			<label for="">Jumlah</label>
 			<input type="number" class="form-control" name="jumlah" min="1" required>
 		</div>
 		<div class="form-group">
 			<label for="">Foto Bukti</label>
 			<input type="file" class="form-control" name="bukti">
 			<p class="text-danger">foto Bukti harus .JPG maksimal 2MB </p>
 		</div>
 		<button class="btn btn-primary" name="kirim">kirim</button>
 	</form>
 </div>

 <?php 
//jk ada tombol yg dikirim
 if (isset($_POST["kirim"]))
 {
 	//upload bukti
 	$namabukti = $_FILES["bukti"]["name"];
	$lokasibukti = $_FILES["bukti"]["tmp_name"];
 	$namafiks = date("YmdHis").$namabukti;
 	move_uploaded_file($lokasibukti, "bukti_pembayaran/$namafiks");

 	$nama=$_POST["nama"];
 	$bank=$_POST["bank"];
 	$jumlah=$_POST["jumlah"];
 	$tanggal = date("Y-m-d");

 	$koneksi->query("INSERT INTO pembayaran(id_pembelian,nama,bank,jumlah,tanggal,bukti)
 	 	VALUES ('$idpem','$nama','$bank','$jumlah','$tanggal','$namafiks')");

 	//update
 	$koneksi->query("UPDATE pembelian SET status_pembelian='sudah kirim pembayaran' WHERE id_pembelian='$idpem'");
 	echo "<script>alert('terima kasih telah mengirimkan bukti pembayaran anda');</script>";
	echo "<script>location='riwayat.php';</script>";
 }


  ?>
 </body>
 </html>