
<?php
// Umumiy sarlavha: barcha sahifalar uchun

$asos = $asos ?? '';
$tavsif = $tavsif ?? $siteTavsifi;
$sarlavha = $sarlavha ?? SAYT_NOMI;

// Bosh sahifa va ichki sahifalar manzili
$bosh = $asos ?: './';
$sahifa = $asos . 'pages/';
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($sarlavha . ' — ' . SAYT_NOMI, ENT_QUOTES, 'UTF-8') ?></title>

    <meta name="description" content="<?= htmlspecialchars($tavsif, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="author" content="<?= htmlspecialchars(MUALLIF, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="theme-color" content="#2357d7">

    <!-- Ijtimoiy tarmoqlarda ko'rinish -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= htmlspecialchars($sarlavha, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($tavsif, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image" content="<?= $asos ?>assets/images/logo.svg">

    <!-- Sayt belgisi -->
    <link rel="icon" href="<?= $asos ?>assets/images/logo.svg" type="image/svg+xml">

    <!-- CSS fayllari -->
    <link rel="stylesheet" href="<?= $asos ?>assets/css/style.css">
    <link rel="stylesheet" href="<?= $asos ?>assets/css/lesson5.css">
    <link rel="stylesheet" href="<?= $asos ?>assets/css/lesson6.css">

    <!-- JavaScript fayllari -->
    <script src="<?= $asos ?>assets/js/app.js" defer></script>
    <script src="<?= $asos ?>assets/js/lesson5.js" defer></script>
    <script src="<?= $asos ?>assets/vendor/jquery-3.7.1.min.js"></script>
    <script src="<?= $asos ?>assets/js/lesson6.js" defer></script>
</head>

<body>

<a class="skip-link" href="#asosiy">Asosiy mazmunga o‘tish</a>

<!-- 01 Header -->
<header class="site-header">
  <div class="container header-inner">

    <a class="logo" href="<?= $bosh ?>">
      <img src="<?= $asos ?>assets/images/logo.svg" alt="" width="32" height="32">
      <span><?= SAYT_NOMI ?></span>
    </a>

    <nav class="main-nav" aria-label="Asosiy menyu">
      <a href="<?= $bosh ?>#maqolalar">Maqolalar</a>
      <a href="<?= $bosh ?>#yangiliklar">Yangiliklar</a>
      <a href="<?= $bosh ?>#videolar">Videolar</a>
      <a href="<?= $bosh ?>#wiki">Bilimlar</a>
      <a href="<?= $bosh ?>#chat">Chat</a>
    </nav>

    <div class="header-actions">

      <form class="desktop-search search-form" role="search">
        <label class="sr-only" for="qidiruv">Material qidirish</label>
        <span aria-hidden="true">⌕</span>
        <input id="qidiruv" type="search" name="q" placeholder="Qidirish...">
      </form>

      <a class="button button-soft login-link" href="<?= $sahifa ?>kirish.php">Kirish</a>

      <button class="icon-button mobile-search" type="button"
              data-search-open aria-label="Qidiruvni ochish">⌕</button>

      <details class="mobile-menu">
        <summary class="icon-button" aria-label="Menyuni ochish">☰</summary>
        <nav aria-label="Mobil menyu">
          <a href="<?= $bosh ?>#maqolalar">Maqolalar</a>
          <a href="<?= $bosh ?>#yangiliklar">Yangiliklar</a>
          <a href="<?= $bosh ?>#videolar">Videolar</a>
          <a href="<?= $bosh ?>#wiki">Bilimlar</a>
          <a href="<?= $bosh ?>#chat">Chat</a>
          <a href="<?= $sahifa ?>kirish.php">Kirish</a>
        </nav>
      </details>

    </div>
  </div>
</header>
