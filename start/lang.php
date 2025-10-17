<?php
$lang = $_GET['lang'] ?? 'tr';

$texts = [
  'tr' => [
    'home' => 'Ana Sayfa',
    'search' => 'Ara',
    'contact' => 'İletişim',
    'about' => 'Hakkımızda',
    'footer' => '© 2025 StartBooking — Tüm hakları saklıdır.',
    'notfound' => 'Hiç otel bulunamadı.',
    'welcome' => 'Hayalinizdeki konaklamayı bulun!',
    'filter' => 'Filtrele',
    'city' => 'Şehir',
    'checkin' => 'Giriş Tarihi',
    'checkout' => 'Çıkış Tarihi',
    'guests' => 'Kişi Sayısı',
    'price' => 'Fiyat Aralığı',
    'stars' => 'Yıldız',
    'details' => 'Detaylar',
    'back' => 'Geri Dön'
  ],
  'en' => [
    'home' => 'Home',
    'search' => 'Search',
    'contact' => 'Contact',
    'about' => 'About Us',
    'footer' => '© 2025 StartBooking — All rights reserved.',
    'notfound' => 'No hotels found.',
    'welcome' => 'Find your dream stay!',
    'filter' => 'Filter',
    'city' => 'City',
    'checkin' => 'Check-in',
    'checkout' => 'Check-out',
    'guests' => 'Guests',
    'price' => 'Price Range',
    'stars' => 'Stars',
    'details' => 'Details',
    'back' => 'Go Back'
  ],
  'ru' => [
    'home' => 'Главная',
    'search' => 'Поиск',
    'contact' => 'Контакт',
    'about' => 'О нас',
    'footer' => '© 2025 StartBooking — Все права защищены.',
    'notfound' => 'Отели не найдены.',
    'welcome' => 'Найдите идеальное место для отдыха!',
    'filter' => 'Фильтр',
    'city' => 'Город',
    'checkin' => 'Заезд',
    'checkout' => 'Выезд',
    'guests' => 'Гости',
    'price' => 'Ценовой диапазон',
    'stars' => 'Звезды',
    'details' => 'Подробнее',
    'back' => 'Назад'
  ]
];

$t = $texts[$lang] ?? $texts['tr'];
?>
