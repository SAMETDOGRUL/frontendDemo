<?php include 'header.php'; ?>

<input type="hidden" name="lang" value="<?php echo $lang; ?>">

<div class="container mt-4">
  <h1 class="text-center mb-4"><?php echo $t['welcome']; ?></h1>

  <!-- Filtreleme -->
  <form class="row g-3 mb-4" action="search.php" method="GET">
    <div class="col-md-3">
      <input type="text" name="city" class="form-control" placeholder="<?php echo $t['city']; ?>">
    </div>
    <div class="col-md-2">
      <input type="date" name="checkin" class="form-control">
    </div>
    <div class="col-md-2">
      <input type="date" name="checkout" class="form-control">
    </div>
    <div class="col-md-2">
      <input type="number" name="guests" class="form-control" placeholder="<?php echo $t['guests']; ?>">
    </div>
    <div class="col-md-3">
      <button class="btn btn-primary w-100"><?php echo $t['search']; ?></button>
    </div>
  </form>

  <!-- Otel Kartları -->
  <div class="row">
    <?php
    $hotels = [
      ['id'=>1,'name'=>'Deniz Manzaralı Hotel','city'=>'Antalya','price'=>'1800 TL','stars'=>5,'image'=>'assets/images/otel1.jpg'],
      ['id'=>2,'name'=>'Lüks Dağ Evi','city'=>'Bursa','price'=>'2200 TL','stars'=>4,'image'=>'assets/images/otel2.jpg'],
      ['id'=>3,'name'=>'Şehir Merkezinde Otel','city'=>'İstanbul','price'=>'1500 TL','stars'=>3,'image'=>'assets/images/otel3.jpg']
    ];

    foreach ($hotels as $hotel) {
      echo "
      <div class='col-md-4 mb-4'>
        <div class='card h-100 shadow-sm'>
          <img src='{$hotel['image']}' class='card-img-top' alt='{$hotel['name']}'>
          <div class='card-body'>
            <h5 class='card-title'>{$hotel['name']}</h5>
            <p class='text-muted'>{$hotel['city']}</p>
            <p class='fw-bold'>{$hotel['price']}</p>
            <p>";
            for ($i=0; $i<$hotel['stars']; $i++) echo "⭐";
      echo "</p>
            <a href='property.php?id={$hotel['id']}&lang={$lang}' class='btn btn-outline-primary w-100'>{$t['details']}</a>
          </div>
        </div>
      </div>";
    }
    ?>
  </div>
</div>

<?php include 'footer.php'; ?>
