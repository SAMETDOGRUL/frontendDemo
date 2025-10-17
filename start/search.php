<?php include 'header.php'; ?>

<div class="container mt-4">
  <h2 class="mb-4"><?php echo $t['filter']; ?></h2>

  <form class="row g-3 mb-4">
    <div class="col-md-3">
      <select class="form-select">
        <option><?php echo $t['price']; ?></option>
        <option>1000-1500 TL</option>
        <option>1500-2000 TL</option>
        <option>2000+ TL</option>
      </select>
    </div>
    <div class="col-md-3">
      <select class="form-select">
        <option><?php echo $t['stars']; ?></option>
        <option>⭐</option>
        <option>⭐⭐</option>
        <option>⭐⭐⭐</option>
        <option>⭐⭐⭐⭐</option>
        <option>⭐⭐⭐⭐⭐</option>
      </select>
    </div>
    <div class="col-md-3">
      <button class="btn btn-success w-100"><?php echo $t['filter']; ?></button>
    </div>
  </form>

  <p><?php echo $t['notfound']; ?> (örnek sayfa)</p>
  <a href="index.php?lang=<?php echo $lang; ?>" class="btn btn-secondary mt-3"><?php echo $t['back']; ?></a>
</div>

<?php include 'footer.php'; ?>
