<?php 
	session_start();
	include 'db.php';
	if($_SESSION['status_login'] != true){
		echo '<script>window.location="login.php"</script>';
		exit;
	}

	$flash = '';
	if(isset($_SESSION['flash'])){
		$flash = $_SESSION['flash'];
		unset($_SESSION['flash']);
	}

	$admin_id = isset($_SESSION['id']) ? (int)$_SESSION['id'] : 0;
	$d = null;
	if($admin_id){
		$stmt = mysqli_prepare($conn, "SELECT admin_id, admin_name, username, admin_telp, admin_email, admin_address FROM tb_admin WHERE admin_id = ?");
		mysqli_stmt_bind_param($stmt, 'i', $admin_id);
		mysqli_stmt_execute($stmt);
		$res = mysqli_stmt_get_result($stmt);
		$d = mysqli_fetch_object($res);
		mysqli_stmt_close($stmt);
	}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>SamuelStore</title>
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
	<style>
		.msg {padding:12px;border-radius:6px;margin-bottom:12px}
		.msg-success{background:#e6ffef;color:#065f46;border:1px solid #a7f3d0}
		.msg-error{background:#fff1f2;color:#7f1d1d;border:1px solid #fecaca}
		.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
		.form-grid .input-control{width:100%;box-sizing:border-box}
	</style>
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
			<h3>Profil</h3>
			<div class="box">
				<?php if($flash){ echo '<div class="msg msg-success">'.htmlspecialchars($flash).'</div>'; } ?>
				<form action="" method="POST">
					<div class="form-grid">
						<input type="text" name="nama" placeholder="Nama Lengkap" class="input-control" value="<?php echo isset($d->admin_name)?htmlspecialchars($d->admin_name):'' ?>" required>
						<input type="text" name="user" placeholder="Username" class="input-control" value="<?php echo isset($d->username)?htmlspecialchars($d->username):'' ?>" required>
						<input type="text" name="hp" placeholder="No Hp" class="input-control" value="<?php echo isset($d->admin_telp)?htmlspecialchars($d->admin_telp):'' ?>" required>
						<input type="email" name="email" placeholder="Email" class="input-control" value="<?php echo isset($d->admin_email)?htmlspecialchars($d->admin_email):'' ?>" required>
						<input type="text" name="alamat" placeholder="Alamat" class="input-control" value="<?php echo isset($d->admin_address)?htmlspecialchars($d->admin_address):'' ?>" required>
					</div>
					<input type="submit" name="submit" value="Ubah Profil" class="btn">
				</form>
				<?php 
					if(isset($_POST['submit'])){

						$nama 	= ucwords(trim($_POST['nama']));
						$user 	= trim($_POST['user']);
						$hp 	= trim($_POST['hp']);
						$email 	= trim($_POST['email']);
						$alamat = ucwords(trim($_POST['alamat']));

						$stmt = mysqli_prepare($conn, "UPDATE tb_admin SET admin_name = ?, username = ?, admin_telp = ?, admin_email = ?, admin_address = ? WHERE admin_id = ?");
						mysqli_stmt_bind_param($stmt, 'sssssi', $nama, $user, $hp, $email, $alamat, $admin_id);
						$ok = mysqli_stmt_execute($stmt);
						mysqli_stmt_close($stmt);
						if($ok){
							$_SESSION['flash'] = 'Ubah data berhasil';
							header('Location: profil.php');
							exit;
						}else{
							echo '<div class="msg msg-error">gagal '.htmlspecialchars(mysqli_error($conn)).'</div>';
						}

					}
				?>
			</div>

			<h3>Ubah Password</h3>
			<div class="box">
				<form action="" method="POST">
					<input type="password" name="pass1" placeholder="Password Baru" class="input-control" required>
					<input type="password" name="pass2" placeholder="Konfirmasi Password Baru" class="input-control" required>
					<input type="submit" name="ubah_password" value="Ubah Password" class="btn">
				</form>
				<?php 
					if(isset($_POST['ubah_password'])){

						$pass1 	= $_POST['pass1'];
						$pass2 	= $_POST['pass2'];

						if($pass2 != $pass1){
							echo '<div class="msg msg-error">Konfirmasi Password Baru tidak sesuai</div>';
						}else{

							$stmtp = mysqli_prepare($conn, "UPDATE tb_admin SET password = MD5(?) WHERE admin_id = ?");
							mysqli_stmt_bind_param($stmtp, 'si', $pass1, $admin_id);
							$okp = mysqli_stmt_execute($stmtp);
							mysqli_stmt_close($stmtp);
							if($okp){
								$_SESSION['flash'] = 'Ubah password berhasil';
								header('Location: profil.php');
								exit;
							}else{
								echo '<div class="msg msg-error">gagal '.htmlspecialchars(mysqli_error($conn)).'</div>';
							}
						}

					}
				?>
			</div>
		</div>
	</div>

	<!-- footer -->
	<footer>
		<div class="container">
			<small>Copyright &copy; 2026 - SamuelStore.</small>
		</div>
	</footer>
</body>
</html>