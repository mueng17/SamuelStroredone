<?php 
	error_reporting(0);
	include 'db.php';
	$kontak = mysqli_query($conn, "SELECT admin_telp, admin_email, admin_address FROM tb_admin WHERE admin_id = 1");
	$a = mysqli_fetch_object($kontak);

	$produk = mysqli_query($conn, "SELECT * FROM tb_product WHERE product_id = '".$_GET['id']."' ");
	$p = mysqli_fetch_object($produk);
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>SamuelStore</title>
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
</head>
<body>
	<!-- header -->
	<header>
		<div class="container">
			<h1><a href="index.php">SamuelStore</a></h1>
			<ul>
				<li><a href="produk.php">Produk</a></li>
				<li><a href="keranjang.php">Keranjang</a></li>
			</ul>
		</div>
	</header>

	<!-- search -->
	<div class="search">
		<div class="container">
			<form action="produk.php">
				<input type="text" name="search" placeholder="Cari Produk" value="<?php echo $_GET['search'] ?>">
				<input type="hidden" name="kat" value="<?php echo $_GET['kat'] ?>">
				<input type="submit" name="cari" value="Cari Produk">
			</form>
		</div>
	</div>

	<!-- product detail -->
	<div class="section">
		<div class="container">
			<h3>Detail Produk</h3>
			<div class="box">
				<div class="col-2">
					<img src="produk/<?php echo $p->product_image ?>" width="100%">
				</div>
				<div class="col-2">
					<h3><?php echo $p->product_name ?></h3>
					<h4>Rp. <?php echo number_format($p->product_price) ?></h4>
					<p>Stok: <?php echo isset($p->product_stock) ? $p->product_stock : 'Tidak tersedia'; ?></p>

					<div style="margin-top:10px;display:flex;gap:8px">
						<form action="keranjang.php" method="post" style="margin:0">
							<input type="hidden" name="product_id" value="<?php echo $p->product_id ?>">
							<input type="hidden" name="qty" value="1">
							<button type="submit" name="add_to_cart" class="btn">Tambah ke Keranjang</button>
						</form>
						<form action="checkout.php" method="get" style="margin:0">
							<input type="hidden" name="id" value="<?php echo $p->product_id ?>">
							<button type="submit" class="btn-outline" onclick="event.stopPropagation();">Checkout</button>
						</form>
					</div>
                    
                    <p>Deskripsi :<br>
                        <?php echo $p->product_description ?>
                    </p>

                    <!-- pindahkan/ubah link WA supaya tidak menutupi tombol -->
                    <p style="margin-top:12px;">
                        
                            <img src="img/wa.png" width="50px" style="vertical-align:middle;">
                        </a>
                    </p>
				</div>
			</div>
		</div>
	</div>

	<!-- footer -->
	<div class="footer">
		<div class="container">
			<h4>Alamat</h4>
			<p><?php echo $a->admin_address ?></p>

			<h4>Email</h4>
			<p><?php echo $a->admin_email ?></p>

			<h4>No. Hp</h4>
			<p><?php echo $a->admin_telp ?></p>
			<small>Copyright &copy; 2026 - Bukawarung.</small>
		</div>
	</div>
</body>
</html>