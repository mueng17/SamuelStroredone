<?php
include 'db.php';

// ambil kontak admin
$kontak = mysqli_query($conn, "SELECT admin_telp, admin_email, admin_address FROM tb_admin WHERE admin_id = 1");
$a = mysqli_fetch_object($kontak);

// ambil data dari checkout (POST)
$buyer_name = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$buyer_email = isset($_POST['email']) ? trim($_POST['email']) : '';
$buyer_telp = isset($_POST['telp']) ? trim($_POST['telp']) : '';
$buyer_address = isset($_POST['alamat']) ? trim($_POST['alamat']) : '';
$payment_method = isset($_POST['pembayaran']) ? trim($_POST['pembayaran']) : '';
$shipping_method = isset($_POST['pengiriman']) ? trim($_POST['pengiriman']) : '';
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
$qty = isset($_POST['qty']) ? intval($_POST['qty']) : 1;

// ambil detail produk jika ada
$product = null;
if($product_id){
    $pid = mysqli_real_escape_string($conn, $product_id);
    $q = mysqli_query($conn, "SELECT * FROM tb_product WHERE product_id = '$pid' LIMIT 1");
    if(mysqli_num_rows($q) > 0){
        $product = mysqli_fetch_object($q);
    }
}

// hitung total sederhana (tanpa ongkir)
$total = $price * max(1, $qty);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pembayaran — SamuelStore</title>
<link rel="stylesheet" href="css/style.css">
<style>
.container{max-width:1000px;margin:20px auto;padding:18px}
.grid{display:grid;grid-template-columns:1fr;gap:18px}
.card{background:#fff;border:1px solid #eee;border-radius:8px;padding:16px}
.small{font-size:14px;color:#666}
.btn{background:#C70039;color:#fff;padding:10px 12px;border:0;border-radius:6px;cursor:pointer;text-decoration:none;display:inline-block}
@media (max-width:880px){ .grid{grid-template-columns:1fr} }
</style>
</head>
<body>
<div class="container">
    <h1>Pembayaran</h1>

    <div class="grid">
        <main class="card">
            <h3>Ringkasan Pesanan</h3>
            <?php if($product): ?>
                <p><strong><?php echo htmlspecialchars($product->product_name) ?></strong></p>
                <p class="small">Harga satuan: Rp. <?php echo number_format($price,0,',','.') ?></p>
                <p class="small">Jumlah: <?php echo $qty ?></p>
                <p class="small">Subtotal: <strong>Rp. <?php echo number_format($total,0,',','.') ?></strong></p>
                <hr>
            <?php else: ?>
                <p class="small">Produk tidak ditemukan. Anda dapat melanjutkan mengisi data pembayaran tanpa produk.</p>
            <?php endif; ?>

            <h4>Data Pembeli</h4>
            <p class="small">Nama: <?php echo htmlspecialchars($buyer_name) ?></p>
            <p class="small">Email: <?php echo htmlspecialchars($buyer_email) ?></p>
            <p class="small">Telp: <?php echo htmlspecialchars($buyer_telp) ?></p>
            <p class="small">Alamat: <?php echo nl2br(htmlspecialchars($buyer_address)) ?></p>
            <p class="small">Metode Pembayaran: <?php echo htmlspecialchars($payment_method ?: '-') ?></p>
            <p class="small">Metode Pengiriman: <?php echo htmlspecialchars($shipping_method ?: '-') ?></p>

            <hr>
            <h4>Total Bayar</h4>
            <p style="font-size:18px;font-weight:700">Rp. <?php echo number_format($total,0,',','.') ?></p>

            <p class="small">Form konfirmasi pembayaran telah dihapus. Untuk menyelesaikan pembayaran, silakan lakukan salah satu tindakan di bawah:</p>
            <ul class="small">
                <li>Transfer ke rekening toko dan konfirmasi via email: <strong><?php echo htmlspecialchars($a->admin_email) ?></strong></li>
                <li>Hubungi nomor toko untuk instruksi pembayaran: <strong><?php echo htmlspecialchars($a->admin_telp) ?></strong></li>
                <li>Atau kembali ke halaman produk untuk membuat pesanan baru.</li>
            </ul>

            <div style="margin-top:12px">
                <a class="btn" href="index.php">Kembali ke Beranda</a>
                <a class="btn" href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $a->admin_telp); ?>?text=Saya%20ingin%20menanyakan%20tentang%20pesanan%20saya" style="background:#25D366;margin-left:8px" target="_blank">WhatsApp</a>
            </div>
        </main>
    </div>
</div>
</body>
</html>