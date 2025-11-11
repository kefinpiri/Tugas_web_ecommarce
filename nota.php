<?php 
session_start();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Nota Pembelian</title>
	<link rel="stylesheet" href="admin/assets/css/style.css">
</head>
<body>
<?php include 'menu.php'; ?>
<section class="konten">
	<div class="container">
		

		<!--script nota diuser sama saja nota yg ada diadmin-->
		<h2>Detail Pembelian</h2>
<?php 
$ambil=$koneksi->query("SELECT * FROM pembelian JOIN pelanggan ON pembelian.id_pelanggan=pelanggan.id_pelanggan WHERE pembelian.id_pembelian='$_GET[id]' ");
$detail=$ambil->fetch_assoc();
?>
<!--<h1>data orang yang beli</h1>-->
 <!-- <pre> <?php #print_r($detail); ?> </pre> -->
<!--<h1>data orang yang login disession</h1>-->
 <!-- <pre> <?php #print_r($_SESSION); ?> </pre> -->

<!--jk pelanggan yg beli tidak sama dengan yg login maka dilarikan ke riwayat.php karean ia tdk berhak akses masuk kehalaman nota yg lain-->
<?php 
//mendapatkan id pelanggan yg beli 
$idpelangganyangbeli=$detail["id_pelanggan"];

//mendapatkan id pelanggan yg login disession
$idpelangganyanglogin = $_SESSION["pelanggan"]["id_pelanggan"];

if ($idpelangganyangbeli!==$idpelangganyanglogin)
{
	echo "<script>alert('Bukan Halaman nota anda!!!!');</script>";
	echo "<script>location='riwayat.php';</script>";
	exit();
}
 ?>
 <div class="row">
 	<div class="col-md-4">
 		<h3>Pembelian</h3>
 		<strong>No. Pembelian: <?php  echo $detail['id_pelanggan'];?> </strong><br>
 		  <p>
 			Tanggal : <?php echo $detail['tanggal_pembelian']; ?> <br>
 			Total : Rp. <?php echo number_format($detail['total_pembelian']); ?>
 		  </p>
 	</div>
 	<div class="col-md-4">
 		<h3>Pelanggan</h3>
 		<strong><?php  echo $detail['nama_pelanggan'];?> </strong><br>
 		 <p>
 			<?php echo $detail['telepon_pelanggan']; ?> <br>
 			<?php echo $detail['email_pelanggan']; ?>
 		</p>
 	</div>
 	<div class="col-md-4">
 		<h3>Pengiriman</h3>
 		<strong><?php  echo $detail['nama_kota'];?> </strong><br>
 		Ongkos Kirim Rp. <?php echo number_format($detail['tarif']); ?><br>
 		Alamat: <?php echo $detail['alamat_pengiriman']; ?>
 	</div>
 </div>


 <table class="table table-bordered">
 	<thead>
 		<tr>
 			<th>No</th>
 			<th>Nama Produk</th>
 			<th>Harga</th>
 			<th>Berat</th>
 			<th>Jumlah</th>
 			<th>SubBerat</th>
 			<th>Subtotal</th>
 		</tr>
 	</thead>
 	<tbody>
 		<?php $nomor=1; ?>
 		<?php $ambil=$koneksi->query("SELECT * FROM pembelian_produk WHERE id_pembelian='$_GET[id]'"); ?>
 		<?php while($pecah=$ambil->fetch_assoc()) { ?>
 		<tr>
 			<td><?php echo $nomor; ?></td>
 			<td><?php echo $pecah['nama']; ?></td>
 			<td>Rp. <?php echo number_format($pecah['harga']); ?></td>
 			<td><?php echo $pecah['berat']; ?> Gr.</td>
 			<td><?php echo $pecah['jumlah']; ?></td>
 			<td><?php echo $pecah['subberat']; ?> Gr.</td>
 			<td>Rp. <?php echo number_format($pecah['subharga']); ?></td>
 		</tr>
 		<?php $nomor++; ?>
 		<?php } ?>
 	</tbody>
 </table>

 <div class="row">
    <div class="col-md-7">
        <div class="alert alert-info">
            <p>
                Anda memilih metode pembayaran: 
                <strong><?= htmlspecialchars($detail['metode_pembayaran']); ?></strong><br>
                Silakan melakukan pembayaran sebesar 
                <strong>Rp. <?= number_format($detail['total_pembelian']); ?></strong> ke:
            </p>

            <?php if ($detail['metode_pembayaran'] == 'BCA'): ?>
                <strong>BANK BCA 7125252414 AN. TokoToko (Peruri)</strong>
            <?php elseif ($detail['metode_pembayaran'] == 'BRI'): ?>
                <strong>BANK BRI 9988776655 AN. TokoToko (Peruri)</strong>
            <?php elseif ($detail['metode_pembayaran'] == 'BTN'): ?>
                <strong>BANK BTN 1122334455 AN. TokoToko (Peruri)</strong>
            <?php elseif ($detail['metode_pembayaran'] == 'Mandiri'): ?>
                <strong>BANK Mandiri 6677889900 AN. TokoToko (Peruri)</strong>
            <?php elseif ($detail['metode_pembayaran'] == 'Dana'): ?>
                <strong>DANA 081234567890 (TokoToko)</strong>
            <?php elseif ($detail['metode_pembayaran'] == 'GoPay'): ?>
                <strong>GoPay 081234567890 (TokoToko)</strong>
            <?php endif; ?>
        </div>
    </div>
</div>


	</div>
</section>
</body>
</html>