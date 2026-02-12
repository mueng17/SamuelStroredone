<?php
session_start();
include 'db.php';

// inisialisasi keranjang jika belum ada
if(!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])){
    $_SESSION['cart'] = array();
}

// Hapus item dari keranjang via query string
if(isset($_GET['remove']) && is_numeric($_GET['remove'])){
    $rid = (int)$_GET['remove'];
    if(isset($_SESSION['cart'][$rid])) unset($_SESSION['cart'][$rid]);
    header('Location: keranjang.php'); exit;
}

// Update kuantitas dari form
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['qty']) && is_array($_POST['qty'])){
    foreach($_POST['qty'] as $pid => $q){
        $pid = (int)$pid;
        $q = (int)$q;
        if($q <= 0){
            if(isset($_SESSION['cart'][$pid])) unset($_SESSION['cart'][$pid]);
        } else {
            $_SESSION['cart'][$pid] = $q;
        }
    }
    header('Location: keranjang.php'); exit;
}

// Tambah item ke keranjang
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart']) && isset($_POST['product_id'])){
    $pid = (int)$_POST['product_id'];
    $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
    if($qty > 0){
        if(!isset($_SESSION['cart'][$pid])){
            $_SESSION['cart'][$pid] = 0;
        }
        $_SESSION['cart'][$pid] += $qty;
    }
    header('Location: keranjang.php'); exit;
}

// ambil detail produk untuk item di keranjang
$products = array();
$total = 0;
if(count($_SESSION['cart'])>0){
    $ids = array_map('intval', array_keys($_SESSION['cart']));
    $in = implode(',', $ids);
    $q = mysqli_query($conn, "SELECT * FROM tb_product WHERE product_id IN ($in)");
    while($r = mysqli_fetch_assoc($q)){
        $pid = (int)$r['product_id'];
        $qty = isset($_SESSION['cart'][$pid]) ? (int)$_SESSION['cart'][$pid] : 0;
        $r['qty'] = $qty;
        $r['subtotal'] = $r['product_price'] * $qty;
        $total += $r['subtotal'];
        $products[$pid] = $r;
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keranjang | SamuelStore</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <style>
        .cart{max-width:1000px;margin:20px auto;padding:16px}
        .cart table{width:100%;border-collapse:collapse;background:#fff}
        .cart th, .cart td{padding:10px;border-bottom:1px solid #eee;text-align:left}
        .thumb img{max-width:80px;height:auto;border-radius:6px}
        .actions{display:flex;gap:8px;align-items:center}
        .btn{padding:8px 10px;border-radius:6px;border:0;background:#C70039;color:#fff;text-decoration:none;cursor:pointer;display:inline-block}
        .btn-outline{padding:8px 10px;border-radius:6px;border:1px solid #C70039;background:transparent;color:#C70039;text-decoration:none;cursor:pointer;display:inline-block}
        .right{margin-top:12px;text-align:right}
        .empty{
            padding:60px 20px;
            background:linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius:12px;
            text-align:center;
            box-shadow:0 4px 6px rgba(0,0,0,0.1)
        }
        .empty-icon{
            font-size:80px;
            margin-bottom:20px;
            animation: float 3s ease-in-out infinite;
        }
        .empty h2{
            color:#333;
            margin:0 0 10px 0;
            font-size:28px;
        }
        .empty p{
            color:#666;
            margin:0 0 30px 0;
            font-size:16px;
        }
        .empty .btn{
            padding:12px 30px;
            font-size:16px;
            margin-top:15px;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="index.php">Bukawarung</a></h1>
            <ul>
                <li><a href="produk.php">Produk</a></li>
            </ul>
        </div>
    </header>

    <div class="section">
        <div class="container cart">
            <h3>Keranjang Belanja</h3>

            <?php if(empty($products)): ?>
                <div class="empty">
                    <div class="empty-icon">🛒</div>
                    <h2>Keranjang Anda Kosong</h2>
                    <p>Belum ada produk di keranjang. Silakan mulai berbelanja untuk menambahkan produk.</p>
                    <a class="btn" href="produk.php">Mulai Berbelanja</a>
                </div>
            <?php else: ?>
                <form id="cartForm" method="post" action="keranjang.php">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($products as $p): ?>
                        <tr data-product-id="<?php echo (int)$p['product_id'] ?>" data-price="<?php echo (int)$p['product_price'] ?>">
                            <td>
                                <div style="display:flex;gap:12px;align-items:center">
                                    <div class="thumb"><img src="produk/<?php echo htmlspecialchars($p['product_image']) ?>" alt=""></div>
                                    <div>
                                        <strong><?php echo htmlspecialchars($p['product_name']) ?></strong>
                                        <div style="font-size:13px;color:#666;margin-top:6px">Stok: <?php echo intval($p['product_stock']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>Rp. <?php echo number_format($p['product_price'],0,',','.') ?></td>
                            <td style="width:120px"><input type="number" name="qty[<?php echo (int)$p['product_id'] ?>]" value="<?php echo (int)$p['qty'] ?>" min="1" max="<?php echo intval($p['product_stock']) ?>" class="input-control qty-input"></td>
                            <td class="subtotal-cell">Rp. <?php echo number_format($p['subtotal'],0,',','.') ?></td>
                            <td>
                                <div class="actions">
                                    <a class="btn" href="keranjang.php?remove=<?php echo (int)$p['product_id'] ?>" onclick="return confirm('Hapus item dari keranjang?')">Hapus</a>
                                    <a class="btn-outline" href="checkout.php?id=<?php echo (int)$p['product_id'] ?>">Checkout</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </form>

                <div class="right">
                    <p style="font-weight:700">Total: Rp. <span id="totalAmount"><?php echo number_format($total,0,',','.') ?></span></p>
                    <p style="margin-top:20px;">
                        <a class="btn" href="produk.php">Lanjut Berbelanja</a>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="footer">
        <div class="container">
            <small>Copyright &copy; 2026 - Bukawarung.</small>
        </div>
    </div>

    <script>
        let updateTimeout;
        
        document.querySelectorAll('.qty-input').forEach(input => {
            input.addEventListener('change', function() {
                updateSubtotal();
                autoSaveCart();
            });
        });

        function updateSubtotal() {
            let totalAmount = 0;
            
            document.querySelectorAll('tbody tr').forEach(row => {
                const price = parseInt(row.getAttribute('data-price'));
                const input = row.querySelector('.qty-input');
                const qty = parseInt(input.value) || 0;
                const subtotal = price * qty;
                
                const subtotalCell = row.querySelector('.subtotal-cell');
                subtotalCell.textContent = 'Rp. ' + formatCurrency(subtotal);
                
                totalAmount += subtotal;
            });
            
            document.getElementById('totalAmount').textContent = formatCurrency(totalAmount);
        }

        function formatCurrency(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function autoSaveCart() {
            clearTimeout(updateTimeout);
            updateTimeout = setTimeout(() => {
                document.getElementById('cartForm').submit();
            }, 500);
        }
    </script>
</body>
</html>
