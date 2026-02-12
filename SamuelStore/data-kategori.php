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
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Data Kategori |SamuelStore</title>
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
	<style>
		.page-header{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:#fff;padding:20px 0;margin-bottom:25px;border-radius:8px}
		.page-header h2{margin:0;font-size:28px;font-weight:600}
		.msg{padding:12px;border-radius:6px;margin-bottom:15px}
		.msg-success{background:#e6ffef;color:#065f46;border:1px solid #a7f3d0}
		.msg-error{background:#fff1f2;color:#7f1d1d;border:1px solid #fecaca}
		.btn-add{background:#C70039;color:#fff;padding:10px 16px;border-radius:6px;text-decoration:none;display:inline-block;margin-bottom:15px;font-weight:600;transition:all 0.3s}
		.btn-add:hover{background:#a00;transform:translateY(-2px);box-shadow:0 4px 12px rgba(199,0,57,0.3)}
		.table-container{background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 4px 6px rgba(0,0,0,0.08)}
		.table{width:100%;border-collapse:collapse;margin:0}
		.table thead{background:#f8f9fa;border-bottom:2px solid #e9ecef}
		.table th{padding:14px;text-align:left;font-weight:600;color:#495057}
		.table td{padding:14px;border-bottom:1px solid #e9ecef;color:#212529}
		.table tr:hover{background:#f8f9fa}
		.table-actions{display:flex;gap:8px}
		.btn-edit{background:#0066cc;color:#fff;padding:6px 12px;border-radius:4px;text-decoration:none;font-size:13px;display:inline-block;transition:all 0.3s}
		.btn-edit:hover{background:#0052a3;transform:translateY(-1px);box-shadow:0 2px 6px rgba(0,102,204,0.25)}
		.btn-delete{background:#dc3545;color:#fff;padding:6px 12px;border-radius:4px;text-decoration:none;font-size:13px;display:inline-block;transition:all 0.3s;cursor:pointer;border:0}
		.btn-delete:hover{background:#c82333;transform:translateY(-1px);box-shadow:0 2px 6px rgba(220,53,69,0.25)}
		.empty-state{text-align:center;padding:40px;color:#6c757d}
		.empty-state p{margin:0;font-size:16px}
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
			<div class="page-header">
				<h2>📂 Data Kategori</h2>
			</div>

			<?php if($flash){ echo '<div class="msg msg-success">'.htmlspecialchars($flash).'</div>'; } ?>

			<div class="box">
				<a href="tambah-kategori.php" class="btn-add">+ Tambah Kategori</a>

				<div class="table-container">
					<table class="table">
						<thead>
							<tr>
								<th width="60px">No</th>
								<th>Kategori</th>
								<th width="200px">Aksi</th>
							</tr>
						</thead>
						<tbody>
							<?php
								$no = 1;
								$kategori = mysqli_query($conn, "SELECT * FROM tb_category ORDER BY category_id DESC");
								if(mysqli_num_rows($kategori) > 0){
									while($row = mysqli_fetch_array($kategori)){
							?>
							<tr>
								<td><?php echo $no++ ?></td>
								<td><?php echo htmlspecialchars($row['category_name']) ?></td>
								<td>
									<div class="table-actions">
										<a href="edit-kategori.php?id=<?php echo (int)$row['category_id'] ?>" class="btn-edit">✏️ Edit</a>
										<button onclick="hapusKategori(<?php echo (int)$row['category_id'] ?>)" class="btn-delete">🗑️ Hapus</button>
									</div>
								</td>
							</tr>
							<?php }}else{ ?>
								<tr>
									<td colspan="3">
										<div class="empty-state">
											<p>Belum ada kategori. <a href="tambah-kategori.php" style="color:#0066cc">Buat yang pertama</a></p>
										</div>
									</td>
								</tr>
							<?php } ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<script>
		function hapusKategori(id){
			if(confirm('Yakin ingin menghapus kategori ini?')){
				window.location = 'proses-hapus.php?idk=' + id;
			}
		}
	</script>

	<!-- footer -->
	<footer>
		<div class="container">
			<small>Copyright &copy; 2026 - SamuelStore.</small>
		</div>
	</footer>
</body>
</html>