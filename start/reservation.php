
<input type="hidden" name="lang" value="<?php echo $lang; ?>">
<?php

// Basit demo rezervasyon sistemi
$hotel_id = $_POST['hotel_id'] ?? 1;
$checkin = $_POST['checkin'] ?? '';
$checkout = $_POST['checkout'] ?? '';
$guests = $_POST['guests'] ?? 1;

// Demo fiyat hesaplama (basit)
$price_per_night = 1000; 
$days = (strtotime($checkout) - strtotime($checkin))/86400;
$total = $price_per_night * max($days,1) * $guests;

?>
<?php include 'header.php'; ?>

<div class="container mt-4">
  <h2>Ödeme Sayfası (Demo)</h2>
  <p>Otel ID: <?php echo $hotel_id; ?></p>
  <p>Giriş: <?php echo $checkin; ?> | Çıkış: <?php echo $checkout; ?> | Kişi: <?php echo $guests; ?></p>
  <p class="fw-bold">Toplam Tutar: <?php echo $total; ?> TL</p>

  <!-- iyzico demo link -->
  <a href="#" class="btn btn-primary w-100 mt-3">iyzico Demo Ödeme Yap</a>
  <a href="index.php?lang=<?php echo $_GET['lang'] ?? 'tr'; ?>" class="btn btn-secondary w-100 mt-2">Geri Dön</a>
</div>

<?php include 'footer.php'; ?>

