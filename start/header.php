<?php include 'lang.php'; ?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Start Booking</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php"><?php echo $t['home']; ?></a>
    <div class="ms-auto">
      <?php 
      $current_page = basename($_SERVER['PHP_SELF']); 
      ?>
      <a href="<?php echo $current_page; ?>?lang=tr" class="text-light me-2">TR</a>
      <a href="<?php echo $current_page; ?>?lang=en" class="text-light me-2">EN</a>
      <a href="<?php echo $current_page; ?>?lang=ru" class="text-light">RU</a>
    </div>
  </div>
</nav>
