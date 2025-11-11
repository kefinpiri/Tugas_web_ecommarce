<?php 
$datakategori = array();
$ambil=$koneksi->query("SELECT * FROM kategori");
while ($tiap=$ambil->fetch_assoc())
{
	$datakategori[]=$tiap;
};

// echo "<pre>";
// print_r($datakategori);
// echo "</pre>";

 ?>
<h2>Tambah Produk</h2>
<form method="post" enctype="multipart/form-data">
	<div class="form-grup">
		<label for="">Kategori</label>
		<select name="id_kategori" class="form-control">
			<option value="">Pilih Kategori</option>
			<?php foreach ($datakategori as $key => $value): ?>
			<option value="<?php echo $value['id_kategori'] ?>"><?php echo $value['nama_kategori'] ?></option>
			<?php endforeach ?>
		</select>
	</div>
	<div class="form-grup">
		<label for="">Nama</label>
		<input type="text" class="form-control" name="nama">
	</div>
	<div class="form-grup">
		<label for="">Harga (Rp)</label>
		<input type="number" class="form-control" name="harga">
	</div>
	<div class="form-grup">
		<label for="">Berat (Gr)</label>
		<input type="number" class="form-control" name="berat">
	</div>
	<div class="form-grup">
		<label for="">Deskripsi</label>
		<textarea name="deskripsi" class="form-control" rows="10"></textarea>
	</div>
	<div class="form-grup">
		<label for="">Foto (Max 2Mb)</label>
		<div class="letak-input" style="margin-bottom: 10px;">
			<input type="file" class="form-control" name="foto[]">	
		</div>
		<!--menambahkan jQuery disini-->
		<span class="btn btn-primary btn-tambah">
			<i class="fa fa-plus">+</i>
		</span>
	</div>
	<div class="form-grup">
		<label for="">Stok</label>
		<input type="number" class="form-control" name="stok">
	</div><br>
	<button class="btn btn-primary" name="save">Simpan</button>
</form>
<?php 
if (isset($_POST['save'])) 
{
	$namanamafoto = $_FILES['foto']['name'];
	$lokasilokasifoto = $_FILES['foto']['tmp_name'];
	move_uploaded_file($lokasilokasifoto[0],"../foto_produk/".$namanamafoto[0]);
	$koneksi->query("INSERT INTO produk (nama_produk,harga_produk,berat_produk,foto_produk,deskripsi_produk,stok_produk,id_kategori) 
		VALUES('$_POST[nama]','$_POST[harga]','$_POST[berat]','$namanamafoto[0]','$_POST[deskripsi]','$_POST[stok]','$_POST[id_kategori]')");

	// mendapat id terbaru

	$id_produk_barusan = $koneksi->insert_id;

	foreach ($namanamafoto as $key => $tiap_nama) 
	{
		$tiap_lokasi = $lokasilokasifoto[$key];

		move_uploaded_file($tiap_lokasi, "../foto_produk/".$tiap_nama);

		//simpan Ke my SQL
		$koneksi->query("INSERT INTO produk_foto (id_produk,nama_produk_foto)
			VALUES ('$id_produk_barusan','$tiap_nama')");
	}

	echo "<div class='alert alert-into'>Data tersimpan</div>";
	echo "<meta http-equiv='refresh' content='1;url=index.php?halaman=produk'>";
}
// echo "<pre>";
// print_r($_FILES(foto));
// echo "</pre>";

 ?>

<!--Membuat Jquery menambah-->

 <script>
 	$(document).ready(function(){
 		$(".btn-tambah").on("click",function(){
 			$(".letak-input").append("<input type='file' class='form-control' name='foto[]'>");
 		})
 	})
 </script>	