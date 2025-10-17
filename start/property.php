<?php include 'header.php'; ?>

<div class="container mt-4">
  <div class="row">
    <div class="col-md-6">
      <img src="assets/images/otel1.jpg" class="img-fluid rounded shadow">
    </div>
    <div class="col-md-6">
      <h2>Deniz Manzaralı Hotel</h2>
      <p>Antalya - ⭐⭐⭐⭐⭐</p>
      <p>Bu otel, muhteşem deniz manzarası ve açık büfe kahvaltısıyla misafirlerine eşsiz bir tatil deneyimi sunar.</p>
      <p class="fw-bold text-primary">1800 TL / gece</p>
      <button class="btn btn-success w-100">Rezervasyon Yap</button>
      <a href="index.php?lang=<?php echo $lang; ?>" class="btn btn-outline-secondary w-100 mt-2"><?php echo $t['back']; ?></a>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
<hr class="my-4">

<h4>Rezervasyon Yap</h4>
<form method="POST" action="reservation.php">
  <div class="row g-3">
    <div class="col-md-4">
      <label>Giriş Tarihi</label>
      <input type="date" name="checkin" class="form-control" required>
    </div>
    <div class="col-md-4">
      <label>Çıkış Tarihi</label>
      <input type="date" name="checkout" class="form-control" required>
    </div>
    <div class="col-md-4">
      <label>Kişi Sayısı</label>
      <input type="number" name="guests" class="form-control" min="1" value="1" required>
    </div>
  </div>
  <input type="hidden" name="hotel_id" value="<?php echo $_GET['id'] ?? 1; ?>">
  <button type="submit" class="btn btn-success mt-3 w-100">Rezervasyonu Başlat</button>
</form>
<hr class="my-4">

<h4>Yorumlar</h4>

<?php
// Örnek yorumlar (gerçek sistemde DB ile çekilecek)
$comments = [
  ['user'=>'Ali','text'=>'Harika otel, manzara müthiş!','rating'=>5],
  ['user'=>'Ayşe','text'=>'Konumu çok iyi, kahvaltısı güzel.','rating'=>4]
];

foreach($comments as $c){
  echo "<div class='mb-3 border p-2 rounded'>
    <strong>{$c['user']}</strong> ";
    for($i=0;$i<$c['rating'];$i++) echo "⭐";
    echo "<p>{$c['text']}</p>
  </div>";
}
?>

<h5>Yorum Yaz</h5>
<form method="POST" action="comment.php">
  <div class="mb-2">
    <input type="text" name="user" class="form-control" placeholder="İsminiz" required>
  </div>
  <div class="mb-2">
    <textarea name="text" class="form-control" placeholder="Yorumunuz" required></textarea>
  </div>
  <div class="mb-2">
    <label>Puan:</label>
    <select name="rating" class="form-select">
      <option value="1">⭐</option>
      <option value="2">⭐⭐</option>
      <option value="3">⭐⭐⭐</option>
      <option value="4">⭐⭐⭐⭐</option>
      <option value="5" selected>⭐⭐⭐⭐⭐</option>
    </select>
  </div>
  <input type="hidden" name="hotel_id" value="<?php echo $_GET['id'] ?? 1; ?>">
  <button type="submit" class="btn btn-primary w-100">Yorumu Gönder</button>
</form>
