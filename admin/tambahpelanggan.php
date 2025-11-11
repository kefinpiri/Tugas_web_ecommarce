<h2>Tambah Pelanggan</h2>
<form method="post" enctype="multipart/form-data">
	<div class="form-grup">
		<label for="">Email</label>
		<input type="email" class="form-control" name="email">
	</div>
	<div class="form-grup">
		<label for="">Password</label>
		<input type="password" class="form-control" name="password">
	</div>
	<div class="form-grup">
		<label for="">Nama Lengkap</label>
		<input type="text" class="form-control" name="namalengkap">
	</div>
	<div class="form-grup">
		<label for="">Telepon</label>
		<input type="text" class="form-control" name="telepon">
	</div>
	<div class="form-grup">
		<label for="">Foto</label>
		<input type="file" class="form-control" name="foto">
	</div><br>
	<button class="btn btn-primary" name="save">Simpan</button>
</form>
<?php 
if (isset($_POST['save'])) 
{
	$nama = $_FILES['foto']['name'];
	$lokasi = $_FILES['foto']['tmp_name'];
	move_uploaded_file($lokasi,"../foto_pelanggan/".$nama);
	$koneksi->query("INSERT INTO pelanggan (email_pelanggan,password_pelanggan,nama_pelanggan,telepon_pelanggan,foto_pelanggan) 
		VALUES('$_POST[email]','$_POST[password]','$_POST[namalengkap]','$_POST[telepon]','$nama')");

	echo "<div class='alert alert-into'>Data tersimpan</div>";
	echo "<meta http-equiv='refresh' content='1;url=index.php?halaman=pelanggan'>";
}

 ?>