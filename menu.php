<!--Navbar-->
<nav style="text-align: right;">
	<div class="heding">
		<ul>
			<li><a href="index.php">Home</a></li>
			<li><a href="keranjang.php">Keranjang</a></li>
			<!--jk blm llogin(ada session panggilan)-->
			<?php if (isset($_SESSION["pelanggan"])): ?>
			<li><a href="riwayat.php">Riwayat Belanja</a></li>	
			<li><a href="logout.php">Logout</a></li>	
			<!--selain itu (blm login||blm ada session panggilan)-->
			<?php else:?>
			<li><a href="login.php">Login</a></li>
			<li><a href="daftar.php">Daftar</a></li>
			<?php endif ?>
			<li><a href="checkout.php">Checkout</a></li>
			<li>
				<form action="pencarian.php" method="get" class="navbar-form navbar-right">
						<input type="text" class="form-control" name="keyword" placeholder="Serch" value="">
				</form>
			</li>
			<li>

				<button class="btn btn-primary">Cari</button>
			</li>	
		</ul>

	</div>
</nav>