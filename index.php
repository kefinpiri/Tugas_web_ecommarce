<?php 
session_start();
include 'koneksi.php';
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>TokoToko</title>
	<link rel="stylesheet" href="admin/assets/css/style.css">
</head>
<body>
<?php include 'menu.php'; ?>
<!--Konten-->
<header>    
    <!-- <div class="ctiner">
        <div class="wraper">
            <img src="slide/slide1.png" class="gmb">
            <img src="slide/slide2.png" class="gmb">
            <img src="slide/slide3.png" class="gmb">
	    </div> -->
    </div>
</header>
<section class="konten">
	<div class="container">
		<h1 style="font-size: 30px; margin-top:2%;">Produk Terbaru</h1>
		
		<div class="row">
			
			<?php $ambil = $koneksi->query("SELECT * FROM produk"); ?>
			<?php while($perproduk = $ambil->fetch_assoc()) { ?>
			<div class="col-md-3">

				<div class="thumbnail">
					<img src="foto_produk/<?php echo $perproduk['foto_produk']; ?>" alt="">
					<div class="caption">
						<h3><?php echo $perproduk['nama_produk']; ?></h3>
						<h5>Rp. <?php echo number_format($perproduk['harga_produk']); ?></h5>
						<a href="beli.php?id=<?php echo $perproduk['id_produk']; ?>" class="btn btn-primary">Beli</a>
						<a href="detail.php?id=<?php echo $perproduk["id_produk"]; ?>" class="btn btn-default">Detail</a>
					</div>
				</div>
			</div>
			<?php } ?>

		</div>
	</div>
</section>
</body>
</html>