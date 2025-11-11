<?php 
session_start();
include 'koneksi.php';

// Jika belum login
if (!isset($_SESSION["pelanggan"])) {
    echo "<script>alert('Silakan login terlebih dahulu');</script>";
    echo "<script>location='login.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout TokoToko</title>
    <link rel="stylesheet" href="admin/assets/css/style.css">
</head>
<body>

<?php include 'menu.php'; ?>

<section class="konten">
    <div class="container">
        <h1>Keranjang Belanja</h1>
        <hr>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subharga</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $nomor = 1; 
                $totalbelanja = 0;
                foreach ($_SESSION["keranjang"] as $id_produk => $jumlah):
                    $ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
                    $pecah = $ambil->fetch_assoc();
                    $subharga = (int)$pecah["harga_produk"] * (int)$jumlah;
                ?>
                <tr>
                    <td><?= $nomor; ?></td>
                    <td><?= htmlspecialchars($pecah["nama_produk"]); ?></td>
                    <td>Rp. <?= number_format($pecah["harga_produk"]); ?></td>
                    <td><?= $jumlah; ?></td>
                    <td>Rp. <?= number_format($subharga); ?></td>
                </tr>
                <?php 
                    $nomor++;
                    $totalbelanja += $subharga;
                endforeach;
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4">Total Belanja</th>
                    <th>Rp. <?= number_format($totalbelanja); ?></th>
                </tr>
            </tfoot>
        </table>

        <form action="" method="post">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" readonly value="<?= $_SESSION["pelanggan"]['nama_pelanggan'] ?>" class="form-control">
                </div>
                <div class="col-md-4">
                    <input type="text" readonly value="<?= $_SESSION["pelanggan"]['telepon_pelanggan'] ?>" class="form-control">
                </div>
                <div class="col-md-4">
                    <select class="form-control" name="id_ongkir" required>
                        <option value="">Pilih Ongkos Kirim</option>
                        <?php 
                        $ambil = $koneksi->query("SELECT * FROM ongkir");
                        while($perongkir = $ambil->fetch_assoc()){
                            echo "<option value='{$perongkir['id_ongkir']}'>
                                    {$perongkir['nama_kota']} - Rp. ".number_format($perongkir['tarif'])."
                                  </option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <br>

            <div class="form-group">
                <label>Alamat Lengkap Pengiriman</label>
                <textarea name="alamat_pengiriman" class="form-control" placeholder="Masukan alamat pengiriman lengkap (termasuk kode pos)" required></textarea>
            </div>

            <!-- ✅ Tambahan: Pilihan Metode Pembayaran -->
            <div class="form-group">
                <label for="metode_pembayaran">Pilih Metode Pembayaran</label>
                <select name="metode_pembayaran" id="metode_pembayaran" class="form-control" required>
                    <option value="">-- Pilih Metode Pembayaran --</option>
                    <option value="BCA">Bank BCA</option>
                    <option value="BRI">Bank BRI</option>
                    <option value="BTN">Bank BTN</option>
                    <option value="Mandiri">Bank Mandiri</option>
                    <option value="Dana">Dana</option>
                    <option value="GoPay">GoPay</option>
                </select>
            </div>

            <button class="btn btn-primary" name="checkout">Checkout</button>
        </form>

        <?php 
        if (isset($_POST["checkout"])) {
            $id_pelanggan = $_SESSION["pelanggan"]["id_pelanggan"];
            $id_ongkir = $_POST["id_ongkir"];
            $alamat_pengiriman = $koneksi->real_escape_string($_POST["alamat_pengiriman"]);
            $metode_pembayaran = $_POST["metode_pembayaran"];
            $tanggal_pembelian = date("Y-m-d");

            // Ambil ongkir
            $ambil = $koneksi->query("SELECT * FROM ongkir WHERE id_ongkir='$id_ongkir'");
            $arrayongkir = $ambil->fetch_assoc();
            $nama_kota = $arrayongkir['nama_kota'];
            $tarif = $arrayongkir['tarif'];

            $total_pembelian = $totalbelanja + $tarif;

            // Simpan ke tabel pembelian
            $queryInsert = "INSERT INTO pembelian 
                (id_pelanggan,id_ongkir,tanggal_pembelian,total_pembelian,nama_kota,tarif,alamat_pengiriman,metode_pembayaran,status_pembelian,resi_pengiriman)
                VALUES 
                ('$id_pelanggan','$id_ongkir','$tanggal_pembelian','$total_pembelian',
                '$nama_kota','$tarif','$alamat_pengiriman','$metode_pembayaran','pending','')";
            $koneksi->query($queryInsert);

            $id_pembelian_barusan = $koneksi->insert_id;

            // Simpan ke tabel pembelian_produk
            foreach ($_SESSION["keranjang"] as $id_produk => $jumlah) {
                $ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
                $perproduk = $ambil->fetch_assoc();

                $nama = $perproduk['nama_produk'];
                $harga = $perproduk['harga_produk'];
                $berat = $perproduk['berat_produk'];
                $subberat = $berat * $jumlah;
                $subharga = $harga * $jumlah;

                $koneksi->query("INSERT INTO pembelian_produk 
                    (id_pembelian,id_produk,nama,harga,berat,subberat,subharga,jumlah)
                    VALUES ('$id_pembelian_barusan','$id_produk','$nama','$harga','$berat','$subberat','$subharga','$jumlah')");

                // Update stok
                $koneksi->query("UPDATE produk SET stok_produk = stok_produk - $jumlah WHERE id_produk='$id_produk'");
            }

            // Kosongkan keranjang
            unset($_SESSION["keranjang"]);

            echo "<script>alert('Pembelian sukses!');</script>";
            echo "<script>location='nota.php?id=$id_pembelian_barusan';</script>";
        }
        ?>
    </div>
</section>
</body>
</html>
