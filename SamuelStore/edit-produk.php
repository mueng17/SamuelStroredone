<?php 
	session_start();
	include 'db.php';
	if($_SESSION['status_login'] != true){
		echo '<script>window.location="login.php"</script>';
	}

	$produk = mysqli_query($conn, "SELECT * FROM tb_product WHERE product_id = '".$_GET['id']."' ");
	if(mysqli_num_rows($produk) == 0){
		echo '<script>window.location="data-produk.php"</script>';
	}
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
	<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
</head>
<body>
	<!-- header -->
	<header>
		<div class="container">
			<h1><a href="dashboard.php">SamuelStore</a></h1>
			<ul>
				<li><a href="dashboard.php">Dashboard</a></li>
				<li><a href="profil.php">Profil</a></li>
				<li><a href="data-kategori.php">Data Kategori</a></li>
				<li><a href="data-produk.php">Data Produk</a></li>
				<li><a href="keluar.php">Keluar</a></li>
			</ul>
		</div>
	</header>

	<!-- content -->
	<div class="section">
		<div class="container">
			<h3>Edit Data Produk</h3>
			<div class="box">
				<form action="" method="POST" enctype="multipart/form-data">
					<select class="input-control" name="kategori" required>
						<option value="">--Pilih--</option>
						<?php 
							$kategori = mysqli_query($conn, "SELECT * FROM tb_category ORDER BY category_id DESC");
							while($r = mysqli_fetch_array($kategori)){
						?>
						<option value="<?php echo $r['category_id'] ?>" <?php echo ($r['category_id'] == $p->category_id)? 'selected':''; ?>><?php echo $r['category_name'] ?></option>
						<?php } ?>
					</select>

					<input type="text" name="nama" class="input-control" placeholder="Nama Produk" value="<?php echo $p->product_name ?>" required>
					<input type="text" name="harga" class="input-control" placeholder="Harga" value="<?php echo $p->product_price ?>" required>
					
					<img src="produk/<?php echo $p->product_image ?>" width="100px">
					<input type="hidden" name="foto" value="<?php echo $p->product_image ?>">
					<input type="file" name="gambar" class="input-control">
					<textarea class="input-control" name="deskripsi" placeholder="Deskripsi"><?php echo isset($p->product_description) ? htmlspecialchars($p->product_description) : '' ?></textarea><br>
					<select class="input-control" name="status">
						<option value="">--Pilih--</option>
						<option value="1" <?php echo ($p->product_status == 1)? 'selected':''; ?>>Aktif</option>
						<option value="0" <?php echo ($p->product_status == 0)? 'selected':''; ?>>Tidak Aktif</option>
					</select>

					<!-- Stok: tampilkan stok sekarang dan input untuk menambah stok -->
					<div style="display:flex;gap:8px">
						<input type="number" name="stok_sekarang" class="input-control" value="<?php echo isset($p->product_stock) ? intval($p->product_stock) : 0 ?>" readonly>
						<input type="number" name="tambah_stok" class="input-control" placeholder="Tambah stok (mis. 5)" min="0" value="0">
					</div>

					<input type="submit" name="submit" value="Submit" class="btn">
				</form>
				<?php 
					if(isset($_POST['submit'])){
						// data inputan dari form (sanitasi)
						$kategori 	= mysqli_real_escape_string($conn, $_POST['kategori']);
						$nama 		= mysqli_real_escape_string($conn, $_POST['nama']);
						$harga 		= floatval($_POST['harga']);
						$deskripsi 	= mysqli_real_escape_string($conn, $_POST['deskripsi']);
						$status 	= mysqli_real_escape_string($conn, $_POST['status']);
						$foto 	 	= mysqli_real_escape_string($conn, $_POST['foto']);

						// stok sekarang dan tambahan stok (aman jika kolom belum ada)
						$current_stock = isset($p->product_stock) ? intval($p->product_stock) : 0;
						$tambah_stok = isset($_POST['tambah_stok']) ? intval($_POST['tambah_stok']) : 0;
						$final_stock = $current_stock + $tambah_stok;

						// data gambar yang baru
						$filename = isset($_FILES['gambar']['name']) ? $_FILES['gambar']['name'] : '';
						$tmp_name = isset($_FILES['gambar']['tmp_name']) ? $_FILES['gambar']['tmp_name'] : '';

						// jika admin ganti gambar
						if($filename != ''){
							$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
							$newname = 'produk'.time().'.'.$ext;
							$tipe_diizinkan = array('jpg', 'jpeg', 'png', 'gif');
							if(!in_array($ext, $tipe_diizinkan)){
								echo '<script>alert("Format file tidak diizinkan")</script>';
								$namagambar = $foto;
							}else{
								// hapus file lama jika ada
								$oldpath = './produk/'.$foto;
								if($foto && file_exists($oldpath)){
									@unlink($oldpath);
								}
								if(move_uploaded_file($tmp_name, './produk/'.$newname)){
									$namagambar = $newname;
								}else{
									$namagambar = $foto; // fallback
								}
							}
						}else{
							$namagambar = $foto;
						}

						// query update data produk (escape values sudah dilakukan)
						$sql = "UPDATE tb_product SET 
									category_id = '".$kategori."',
									product_name = '".$nama."',
									product_price = '".$harga."',
									product_image = '".$namagambar."',
									product_status = '".$status."',
									product_stock = '".$final_stock."'
								WHERE product_id = '".$p->product_id."'";
						$update = mysqli_query($conn, $sql);

                        if($update){
                            echo '<script>alert("Ubah data berhasil")</script>';
                            echo '<script>window.location="data-produk.php"</script>';
                        }else{
                            echo 'gagal '.mysqli_error($conn);
                        }
                    }
                 ?>
			</div>
		</div>
	</div>

	<!-- footer -->
	<footer>
		<div class="container">
			<small>Copyright &copy; 2026 - Bukawarung.</small>
		</div>
	</footer>
	<script>
        CKEDITOR.replace( 'deskripsi' );
    </script>
</body>
</html>