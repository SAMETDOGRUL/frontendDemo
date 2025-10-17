<?php
session_start();

if(!isset($_SESSION['comments'])) $_SESSION['comments'] = [];

$_SESSION['comments'][] = [
  'hotel_id'=>$_POST['hotel_id'] ?? 1,
  'user'=>$_POST['user'] ?? 'Anonim',
  'text'=>$_POST['text'] ?? '',
  'rating'=>$_POST['rating'] ?? 5
];

header("Location: property.php?id=".$_POST['hotel_id']."&lang=".$_GET['lang'] ?? 'tr');
exit;
