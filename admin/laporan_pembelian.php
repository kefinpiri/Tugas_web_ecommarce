<?php 
$semuadata = array(); 
$tgl_mulai="mm/ dd/ yy";
$tgl_selesai="mm/ dd/ yy";
$status = "";
if (isset($_POST["kirim"]))
{
	$tgl_mulai=$_POST["tglm"];
	$tgl_selesai=$_POST['tgls'];
	$status=$_POST["status"];
	$ambil = $koneksi->query("SELECT * FROM pembelian pm LEFT JOIN pelanggan pl ON pm.id_pelanggan=pl.id_pelanggan 
		WHERE status_pembelian ='$status' AND tanggal_pembelian BETWEEN	'$tgl_mulai' AND '$tgl_selesai'");
	while ($pecah=$ambil->fetch_assoc())
	{
		$semuadata[]=$pecah;
	}

	// echo "<pre>";
	// print_r($semuadata);
	// echo "</pre>";
}
?>

<h2>Laporan Pembelian dari <strong><?php echo $tgl_mulai ?></strong> hingga <strong><?php echo $tgl_selesai ?></strong></h2>
<hr>
<form action="" method="post">
	<div class="row">
		<div class="col-md-3">
			<div class="form-group">
				<label for="">Tanggal Mulai</label>
					<input type="date" class="form-control" name="tglm" value="<?php echo $tgl_mulai ?>">
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="">Tanggal Selesai</label>
					<input type="date" class="form-control" name="tgls" value="<?php echo $tgl_selesai ?>">
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="">Status</label>
				<select name="status" class="form-control" id="">
					<option value="">Pilih Status</option>
					<option value="lunas" <?php echo $status=="lunas"?"selected":"";?>>lunas</option>
					<option value="Barang dikirim" <?php echo $status=="Barang dikirim"?"selected":"";?>>Barang dikirim</option>
					<option value="Batal" <?php echo $status=="Batal"?"selected":"";?>>Batal</option>
				</select>
			</div>
		</div>
		<div class="col-md-2"><br>	
			<button class="btn btn-primary" name="kirim">Lihat</button>
		</div>
	</div>
</form>


<table class="table table-bordered">
	<thead>
		<tr>
			<th>No</th>
			<th>Pelanggan</th>
			<th>Tanggal</th>
			<th>Jumlah</th>
			<th>Status</th>
		</tr>
	</thead>
	<tbody>
		<?php $total=0; ?>
		<?php foreach ($semuadata as $key => $value): ?>
		<?php $total+=$value['total_pembelian'] ?>	
		<tr>
			<td><?php echo $key+1; ?></td>
			<td><?php echo $value["nama_pelanggan"] ?></td>
			<td><?php echo date("d F Y",strtotime($value["tanggal_pembelian"])) ?></td>
			<td>Rp. <?php echo number_format($value["total_pembelian"]) ?></td>
			<td><?php echo $value["status_pembelian"] ?></td>
		</tr>

		<?php endforeach ?>
	</tbody>
	<tfoot>
		<tr>
			<th colspan="3">Total</th>
			<th>Rp. <?php echo number_format($total) ?></th>
		</tr>
	</tfoot>
</table>