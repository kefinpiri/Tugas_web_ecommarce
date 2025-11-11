<?php 
session_start();
include 'koneksi.php';
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login Pelanggan</title>
	<link rel="stylesheet" href="admin/assets/css/style.css">
</head>
<body>
<!--Navbar-->
<?php include 'menu.php'; ?>
	<div class="container">
		<div class="row">
			<div class="col-md-4">
				<div class="panel panel-default">
					<div class="panel-heading">
						<h3 class="panel-title">Login Pelanggan</h3>
					</div>
					<div class="panel-body">
						<form action="" method="post">
							<div class="form-groub">
							    <label for="">Email</label>
							    <input type="email" class="form-control" name="email">
							</div>
							<div class="form-groub">
								<label for="">Password</label>
								<input type="password" class="form-control" name="password">
							</div><br>
							<button class="btn btn-primary" name="simpan">Login</button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	
<?php 
//jk ada tombol simpan(tombol simpan ditekan)
if (isset($_POST['simpan'])) 
{
	$email = $_POST["email"];
	$password = $_POST["password"];
	//lakukan queri ngecek akun ditabel pelanggan di db
	$ambil = $koneksi->query("SELECT * FROM pelanggan WHERE email_pelanggan='$email' AND password_pelanggan='$password'");
	// hitung akun yang terambil
	$akunyangcocok = $ambil->num_rows;

	//jika 1 akun yang cocok, maka diloginkan
	if ($akunyangcocok==1) 
	{
	 	//anda Sukses Login
	 	//mendapatkan akun dalam bentuk array
	 	$akun = $ambil->fetch_assoc();
	 	//disimpan disession pelanggan
		$_SESSION["pelanggan"] = $akun;
		echo "<script>alert('Anda sukses login');</script>";

		//jk sudah belanja
		if (isset($_SESSION["keranjang"]) OR !empty($_SESSION["keranjang"]))
		{
			echo "<script>location='checkout.php';</script>";
		}
		else
		{
			echo "<script>location='riwayat.php';</script>";
		}

		
	} 
	else
	{
		//anda gagal Login
		echo "<script>alert('Anda gagal login, silakan periksa akun kembali');</script>";
		echo "<script>location='login.php';</script>";
	}

}

 ?>

</body>
</html>