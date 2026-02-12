<?php
session_start();
include 'db.php';

// ambil kontak admin
$kontak = mysqli_query($conn, "SELECT admin_telp, admin_email, admin_address FROM tb_admin WHERE admin_id = 1");
$a = mysqli_fetch_object($kontak);

// ambil produk jika ada id di query string
$product = null;
if(isset($_GET['id']) && is_numeric($_GET['id'])){
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $q = mysqli_query($conn, "SELECT * FROM tb_product WHERE product_id = '$id' AND product_status = 1");
    if(mysqli_num_rows($q) > 0){
        $product = mysqli_fetch_object($q);
    }
}

// helper aman untuk membaca properti objek
function get_prop($obj, $prop, $default = null){
    if(!is_object($obj)) return $default;
    return isset($obj->$prop) ? $obj->$prop : $default;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Checkout | SamuelStore</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <style>
        .checkout { display: flex; gap: 20px; flex-wrap: wrap; }
        .checkout .left { flex: 1 1 320px; }
        .checkout .right { flex: 1 1 320px; }
        .summary { border:1px solid #ccc; padding:15px; background:#fff; }
        .summary img { max-width:100%; height:auto; display:block; margin-bottom:10px; }
        .field { margin-bottom:12px; }
        .field label { display:block; margin-bottom:6px; font-weight:600; }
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
        <div class="container">
            <h3>Checkout</h3>
            <div class="box checkout">
                <div class="left">
                    <form action="pembayaran.php" method="post" class="box">
                        <h4>Data Pembeli</h4>
                        <div class="field">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" name="nama" id="nama" class="input-control" required>
                        </div>
                        <div class="field">
                            <label for="email">Email</label>
                            <input type="email" name="email" id="email" class="input-control" required>
                        </div>
                        <div class="field">
                            <label for="telp">No. Telepon</label>
                            <input type="text" name="telp" id="telp" class="input-control" required>
                        </div>
                        <div class="field">
                            <label for="alamat">Alamat Pengiriman</label>
                            <textarea name="alamat" id="alamat" class="input-control" rows="3" required></textarea>
                        </div>

                        <div class="field">
                            <label for="pembayaran">Metode Pembayaran</label>
                            <select name="pembayaran" id="pembayaran" class="input-control" required>
                                <option value="">-- Pilih Pembayaran --</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="cod">Bayar di Tempat (COD)</option>
                                <option value="ewallet">E-Wallet</option>
                            </select>
                        </div>

                        <div class="field">
                            <label for="pengiriman">Metode Pengiriman</label>
                            <select name="pengiriman" id="pengiriman" class="input-control" required>
                                <option value="jne">JNE (Reg)</option>
                                <option value="tiki">TIKI</option>
                                <option value="pos">POS Indonesia</option>
                                <option value="cod_local">COD (lokal)</option>
                            </select>
                        </div>

                        <input type="hidden" name="product_id" value="<?php echo htmlspecialchars(get_prop($product,'product_id','')) ?>">
                        <input type="hidden" name="price" id="price" value="<?php echo htmlspecialchars(get_prop($product,'product_price',0)) ?>">
                        <div class="field">
                            <label for="qty">Jumlah</label>
                            <?php $stock = intval(get_prop($product,'product_stock',1)); ?>
                            <input type="number" name="qty" id="qty" class="input-control" value="1" min="1" max="<?php echo $stock > 0 ? $stock : 1 ?>" <?php echo ($stock===0) ? 'disabled' : '' ?>>
                        </div>
                        <div class="field">
                            <label>Total</label>
                            <div id="total" style="font-weight:700; font-size:18px;">
                                Rp. <?php echo number_format(get_prop($product,'product_price',0),0,',','.') ?>
                            </div>
                        </div>

                        <button type="submit" class="btn" <?php echo ($stock===0) ? 'disabled' : '' ?>>Lanjut ke Pembayaran</button>
                    </form>
                </div>

                <div class="right">
                    <div class="summary">
                        <h4>Ringkasan Pesanan</h4>
                        <?php if($product): ?>
                            <img src="produk/<?php echo htmlspecialchars(get_prop($product,'product_image','no-image.png')) ?>" alt="<?php echo htmlspecialchars(get_prop($product,'product_name','')) ?>">
                            <p style="margin:6px 0;"><strong><?php echo htmlspecialchars(get_prop($product,'product_name','')) ?></strong></p>
                            <p>Harga: Rp. <?php echo number_format(get_prop($product,'product_price',0),0,',','.') ?></p>
                            <p>Stok: <?php echo $stock ?></p>
                            <p style="margin-top:10px; color:#555;"><small><?php echo nl2br(htmlspecialchars(get_prop($product,'product_description','-'))); ?></small></p>
                        <?php else: ?>
                            <p>Produk tidak ditemukan. Pilih produk dari halaman produk untuk checkout.</p>
                        <?php endif; ?>

                        <hr style="margin:12px 0;">
                        <h5>Kontak Toko</h5>
                        <p><?php echo htmlspecialchars(get_prop($a,'admin_address','-')) ?><br>
                        Email: <?php echo htmlspecialchars(get_prop($a,'admin_email','-')) ?><br>
                        Telp: <?php echo htmlspecialchars(get_prop($a,'admin_telp','-')) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="container">
            <small>Copyright &copy; 2026 - Bukawarung.</small>
        </div>
    </div>

    <script>
        // update total ketika qty berubah
        (function(){
            const priceEl = document.getElementById('price');
            const qtyEl = document.getElementById('qty');
            const totalEl = document.getElementById('total');

            function formatRupiah(num){
                return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            function updateTotal(){
                const price = Number(priceEl.value) || 0;
                const qty = Number(qtyEl.value) || 1;
                const total = price * qty;
                totalEl.textContent = 'Rp. ' + formatRupiah(total);
            }

            if(qtyEl){
                qtyEl.addEventListener('input', updateTotal);
            }
        })();
    </script>
</body>
</html>