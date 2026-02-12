<?php 
    include 'db.php';
    $kontak = mysqli_query($conn, "SELECT admin_telp, admin_email, admin_address FROM tb_admin WHERE admin_id = 1");
    $a = mysqli_fetch_object($kontak);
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
        /* Inline enhancements — tidak ubah css/style.css */
        :root{
            --primary:#C70039;
            --accent1:#6a0dad; /* ungu utama */
            --accent2:#8e49c8;
            --accent3:#c99df0;
            --text:#222;
        }

        /* background with animated soft glow shapes */
        html,body{height:100%}
        body{
            margin:0;
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(180deg, var(--accent1) 0%, var(--accent2) 50%, var(--accent3) 100%);
            color:var(--text);
            overflow-x:hidden;
            position:relative;
        }
        /* floating soft lights using pseudo elements */
        body::before,
        body::after{
            content: "";
            position: fixed;
            top: -20%;
            width: 40vw;
            height: 40vw;
            pointer-events: none;
            z-index:0;
            filter: blur(80px);
            opacity: 0.35;
            transform: translate3d(0,0,0);
        }
        body::before{
            left: -10%;
            background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.22), rgba(255,255,255,0) 40%);
            animation: floatA 14s ease-in-out infinite;
        }
        body::after{
            right: -10%;
            top: 40%;
            width: 50vw;
            height: 50vw;
            background: radial-gradient(circle at 70% 70%, rgba(255,255,255,0.18), rgba(255,255,255,0) 35%);
            filter: blur(100px);
            opacity: 0.28;
            animation: floatB 18s ease-in-out infinite;
        }
        @keyframes floatA{
            0%{ transform: translateY(0) rotate(0deg) scale(1); }
            50%{ transform: translateY(18px) rotate(8deg) scale(1.02); }
            100%{ transform: translateY(0) rotate(0deg) scale(1); }
        }
        @keyframes floatB{
            0%{ transform: translateY(0) rotate(0deg) scale(1); }
            50%{ transform: translateY(-24px) rotate(-6deg) scale(1.03); }
            100%{ transform: translateY(0) rotate(0deg) scale(1); }
        }

        /* ensure page content sits above effects */
        .container { position: relative; z-index: 1; }

        .hero{
            background: linear-gradient(90deg,var(--primary),#ff6b6b);
            color:#fff;
            padding:30px 0;
            margin-bottom:18px;
            position: relative;
            z-index: 2;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        }
        .hero .container{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}
        .hero h2{margin:0;font-size:22px}
        .search-inline{display:flex;gap:8px}
        .search-inline input[type="text"]{padding:10px;border-radius:6px;border:0;width:240px;box-sizing:border-box}
        .search-inline input[type="submit"]{padding:10px 14px;border-radius:6px;border:0;background:#fff;color:var(--primary);cursor:pointer}
        .section h3{margin-bottom:12px;color:#fff}
        .grid-cat{display:flex;gap:12px;flex-wrap:wrap}
        .cat{width:110px;text-align:center;padding:12px;background:rgba(255,255,255,0.95);border-radius:8px;border:1px solid rgba(0,0,0,0.05);box-shadow:0 6px 18px rgba(0,0,0,0.06)}
        .cat img{display:block;margin:0 auto 6px}
        .products{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
        /* Responsive adjustments: 2 columns on medium, 1 column on small screens */
        @media (max-width:900px){
            .products{grid-template-columns:repeat(2,1fr)}
        }
        @media (max-width:480px){
            .products{grid-template-columns:1fr}
        }
        .card{background:#fff;border:1px solid #eee;border-radius:8px;padding:10px;display:flex;flex-direction:column;align-items:stretch;box-shadow:0 8px 16px rgba(0,0,0,0.06)}
        .card .thumb{background:#fafafa;padding:8px;text-align:center;border-radius:6px;overflow:hidden}
        .card .thumb img{max-width:100%;height:auto;display:inline-block} /* tampil sesuai ukuran foto */
        .card .info{padding:8px 4px;flex:1;display:flex;flex-direction:column}
        .card .title{font-weight:700;color:#333;margin:0 0 6px;font-size:15px}
        .card .price{color:var(--primary);font-weight:700;margin-bottom:6px}
        .card .stock{font-size:13px;color:#666;margin-bottom:8px}
        .card .actions{display:flex;gap:8px;margin-top:auto}
        .btn-outline{padding:8px 10px;border:1px solid var(--primary);background:transparent;color:var(--primary);border-radius:6px;text-decoration:none;display:inline-block}
        .btn-primary{padding:8px 10px;background:var(--primary);color:#fff;border:0;border-radius:6px;cursor:pointer}
        @media (max-width:600px){ .hero h2{font-size:18px} .search-inline input[type="text"]{width:140px} }
    </style>
</head>
<body>
    <!-- header -->
    <header>
        <div class="container">
            <h1><a href="index.php">SamuelStore</a></h1>
            <ul>
                <li><a href="produk.php">Produk</a></li>
            </ul>
            <a class="btn-outline" href="keranjang.php" style="float:right;margin-top:-36px">Keranjang</a>
        </div>
    </header>

    <!-- hero + search -->
    <section class="hero">
        <div class="container">
            <div>
                <h2>SamuelStore — Kebutuhan Harian, Harga Terjangkau</h2>
                <p style="margin-top:6px;opacity:.95">Pilih produk, cek stok, lalu lanjut ke checkout. Pengiriman cepat & aman.</p>
            </div>
            <div class="search-inline">
                <form action="produk.php" method="get" style="display:flex;align-items:center">
                    <input type="text" name="search" placeholder="Cari produk, misal: sabun, kopi" value="<?php echo isset($_GET['search'])?htmlspecialchars($_GET['search']):'' ?>">
                    <input type="submit" name="cari" value="Cari Produk">
                </form>
            </div>
        </div>
    </section>

    <!-- category -->
    <div class="section">
        <div class="container">
            <h3>Kategori</h3>
            <div class="grid-cat">
                <?php 
                    $kategori = mysqli_query($conn, "SELECT * FROM tb_category ORDER BY category_id DESC");
                    if(mysqli_num_rows($kategori) > 0){
                        while($k = mysqli_fetch_array($kategori)){
                ?>
                    <a class="cat" href="produk.php?kat=<?php echo $k['category_id'] ?>">
                        <img src="img/icon-kategori.png" width="48" alt="<?php echo htmlspecialchars($k['category_name']) ?>">
                        <p><?php echo htmlspecialchars($k['category_name']) ?></p>
                    </a>
                <?php }}else{ ?>
                    <p>Kategori tidak ada</p>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- new product -->
    <div class="section">
        <div class="container">
            <h3>Produk Terbaru</h3>
            <div class="products">
                <?php 
                    $produk = mysqli_query($conn, "SELECT * FROM tb_product WHERE product_status = 1 ORDER BY product_id DESC LIMIT 8");
                    if(mysqli_num_rows($produk) > 0){
                        while($p = mysqli_fetch_array($produk)){
                ?>	
                    <div class="card">
                        <a class="thumb" href="detail-produk.php?id=<?php echo $p['product_id'] ?>">
                            <img src="produk/<?php echo htmlspecialchars($p['product_image']) ?>" alt="<?php echo htmlspecialchars($p['product_name']) ?>">
                        </a>
                        <div class="info">
                            <p class="title"><a href="detail-produk.php?id=<?php echo $p['product_id'] ?>"><?php echo htmlspecialchars(substr($p['product_name'],0,60)) ?></a></p>
                            <p class="price">Rp. <?php echo number_format($p['product_price'],0,',','.') ?></p>
                            <p class="stock">Stok: <?php echo isset($p['product_stock']) ? intval($p['product_stock']) : 'Tidak tersedia' ?></p>

                            <div class="actions">
                                <a class="btn-outline" href="detail-produk.php?id=<?php echo $p['product_id'] ?>">Detail</a>

                                <form action="keranjang.php" method="post" style="margin:0">
                                    <input type="hidden" name="product_id" value="<?php echo $p['product_id'] ?>">
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit" name="add_to_cart" class="btn-primary">Tambah ke Keranjang</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php }}else{ ?>
                    <p>Produk tidak ada</p>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- footer -->
    <div class="footer">
        <div class="container">
            <h4>Alamat</h4>
            <p><?php echo htmlspecialchars($a->admin_address) ?></p>

            <h4>Email</h4>
            <p><?php echo htmlspecialchars($a->admin_email) ?></p>

            <h4>No. Hp</h4>
            <p><?php echo htmlspecialchars($a->admin_telp) ?></p>
            <small>Copyright &copy; 2026 - SamuelStore.</small>
        </div>
    </div>
</body>
</html>