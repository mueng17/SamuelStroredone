<?php
<?php
include 'db.php';

$kontak = mysqli_query($conn, "SELECT admin_telp, admin_email, admin_address FROM tb_admin WHERE admin_id = 1");
$a = mysqli_fetch_object($kontak);

// format nomor WhatsApp
$wa_number = preg_replace('/^0/', '62', $a->admin_telp);
$wa_number = preg_replace('/[^0-9]/', '', $wa_number);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Kontak — Bukawarung</title>
<link rel="stylesheet" href="css/style.css">
<style>
.container{max-width:800px;margin:20px auto;padding:18px}
.card{background:#fff;border:1px solid #eee;border-radius:8px;padding:16px}
.contact-item{margin-bottom:16px}
.contact-item a,.contact-item p{margin:0;color:#C70039}
.btn{background:#C70039;color:#fff;padding:10px 14px;border:0;border-radius:6px;cursor:pointer;text-decoration:none;display:inline-block}
</style>
</head>
<body>
<div class="container">
    <h1>Hubungi Kami</h1>
    <div class="card">
        <h3>Pilih Cara Menghubungi</h3>

        <div class="contact-item">
            <h4>WhatsApp</h4>
            <p><?php echo htmlspecialchars($a->admin_telp) ?></p>
            <a class="btn" href="https://api.whatsapp.com/send?phone=<?php echo $wa_number ?>&text=Halo, saya ingin menghubungi toko Anda.">
                Hubungi via WhatsApp
            </a>
        </div>

        <div class="contact-item">
            <h4>Email</h4>
            <p><?php echo htmlspecialchars($a->admin_email) ?></p>
            <a class="btn" href="mailto:<?php echo htmlspecialchars($a->admin_email) ?>" style="background:#333">
                Kirim Email
            </a>
        </div>

        <div class="contact-item">
            <h4>Alamat Toko</h4>
            <p><?php echo nl2br(htmlspecialchars($a->admin_address)) ?></p>
        </div>
    </div>
</div>
</body>
</html>