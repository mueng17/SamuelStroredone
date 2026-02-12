<?php 
	session_start();
	if($_SESSION['status_login'] != true){
		echo '<script>window.location="login.php"</script>';
	}
	include 'db.php';

	// hitung total produk dan kategori
	$produk_count = 0;
	$kategori_count = 0;
	$res_produk = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_product");
	if($res_produk){
		$row_p = mysqli_fetch_assoc($res_produk);
		$produk_count = isset($row_p['total']) ? (int)$row_p['total'] : 0;
	}
	$res_kategori = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_category");
	if($res_kategori){
		$row_k = mysqli_fetch_assoc($res_kategori);
		$kategori_count = isset($row_k['total']) ? (int)$row_k['total'] : 0;
	}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Dashboard | SamuelStore</title>
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
	<style>
		.dashboard-container {
			max-width: 1000px;
			margin: 0 auto;
		}
		.welcome-section {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			color: white;
			padding: 40px;
			border-radius: 12px;
			margin-bottom: 30px;
			box-shadow: 0 8px 16px rgba(0,0,0,0.1);
		}
		.welcome-section h2 {
			margin: 0 0 10px 0;
			font-size: 32px;
			font-weight: 600;
		}
		.welcome-section p {
			margin: 0;
			font-size: 16px;
			opacity: 0.95;
		}
		.stats-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
			gap: 20px;
			margin-bottom: 30px;
		}
		.stat-card {
			background: white;
			padding: 25px;
			border-radius: 12px;
			box-shadow: 0 4px 6px rgba(0,0,0,0.08);
			border-left: 4px solid #C70039;
			transition: transform 0.3s ease, box-shadow 0.3s ease;
		}
		.stat-card:hover {
			transform: translateY(-5px);
			box-shadow: 0 8px 16px rgba(0,0,0,0.12);
		}
		.stat-card h4 {
			margin: 0 0 15px 0;
			color: #666;
			font-size: 14px;
			font-weight: 600;
			text-transform: uppercase;
			letter-spacing: 0.5px;
		}
		.stat-value {
			font-size: 28px;
			font-weight: 700;
			color: #333;
		}
		.menu-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
			gap: 20px;
			margin-bottom: 30px;
		}
		.menu-card {
			background: white;
			padding: 30px;
			border-radius: 12px;
			box-shadow: 0 4px 6px rgba(0,0,0,0.08);
			text-align: center;
			text-decoration: none;
			color: inherit;
			transition: all 0.3s ease;
			border-top: 3px solid #C70039;
		}
		.menu-card:hover {
			transform: translateY(-8px);
			box-shadow: 0 12px 24px rgba(0,0,0,0.15);
			color: #C70039;
		}
		.menu-icon {
			font-size: 40px;
			margin-bottom: 15px;
		}
		.menu-card h4 {
			margin: 0;
			font-size: 18px;
			font-weight: 600;
		}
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
		<div class="container dashboard-container">
			<!-- Welcome Section -->
			<div class="welcome-section">
				<h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['a_global']->admin_name) ?>! 👋</h2>
				<p>Kelola toko online Anda dengan mudah dan efisien</p>
			</div>

			<!-- Stats Grid -->
			<div class="stats-grid">
				<div class="stat-card">
					<h4>📦 Total Produk</h4>
					<div class="stat-value"><?php echo $produk_count; ?></div>
				</div>
				<div class="stat-card">
					<h4>📂 Kategori</h4>
					<div class="stat-value"><?php echo $kategori_count; ?></div>
				</div>
				<div class="stat-card">
					<h4>💼 Status</h4>
					<div class="stat-value">Aktif</div>
				</div>
			</div>

			<!-- Menu Grid -->
			<div style="margin-bottom: 30px;">
				<h3 style="margin-bottom: 20px; color: #333;">Menu Utama</h3>
				<div class="menu-grid">
					<a href="data-produk.php" class="menu-card">
						<div class="menu-icon">📦</div>
						<h4>Data Produk</h4>
					</a>
					<a href="data-kategori.php" class="menu-card">
						<div class="menu-icon">📂</div>
						<h4>Data Kategori</h4>
					</a>
					<a href="profil.php" class="menu-card">
						<div class="menu-icon">👤</div>
						<h4>Profil</h4>
					</a>
					<a href="keluar.php" class="menu-card" style="border-top: 3px solid #999;">
						<div class="menu-icon">🚪</div>
						<h4>Keluar</h4>
					</a>
				</div>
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