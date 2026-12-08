
<?php
// Footer uchun dinamik ma'lumotlar

$joriyYil = (int) date('Y');

if ($joriyYil > BOSHLANGAN_YIL) {
    $yillar = BOSHLANGAN_YIL . '–' . $joriyYil;
} else {
    $yillar = (string) BOSHLANGAN_YIL;
}

$tayyorlanganVaqt = date('d.m.Y H:i');
?>

</main>

<!-- 07 Footer -->
<footer class="site-footer">

  <div class="container">

    <div class="footer-top">

      <div>
        <a class="logo" href="<?= $bosh ?>">
          <img src="<?= $asos ?>assets/images/logo.svg" alt="" width="32" height="32">
          <span><?= SAYT_NOMI ?></span>
        </a>

        <p class="meta"><?= SAYT_SHIORI ?></p>
      </div>

      <nav class="footer-nav" aria-label="Loyiha havolalari">
        <a href="<?= $bosh ?>#wiki">Loyiha haqida</a>
        <a href="<?= $bosh ?>#chat">Bog‘lanish</a>
        <a href="<?= $bosh ?>#maqolalar">Maqolalar</a>
      </nav>

    </div>

    <p class="copyright">
      &copy; <?= htmlspecialchars($yillar, ENT_QUOTES, 'UTF-8') ?>
      <?= SAYT_NOMI ?> · O‘quv-ta’lim portali
    </p>

    <p class="meta">
      Muallif: <?= MUALLIF ?> |
      Sahifa tayyorlangan vaqt: <?= $tayyorlanganVaqt ?>
    </p>

  </div>
</footer>

<!-- 08 Qidiruv oynasi -->
<dialog class="search-dialog" aria-labelledby="search-title">

  <form method="dialog" class="dialog-top">
    <h2 id="search-title">Material qidirish</h2>
    <button aria-label="Oynani yopish">×</button>
  </form>

  <form class="search-form dialog-search" role="search">
    <label for="mobil-qidiruv">Sarlavha yoki mavzu</label>

    <div>
      <input id="mobil-qidiruv" type="search" name="q" required>
      <button class="button button-primary">Qidirish</button>
    </div>
  </form>

</dialog>

<noscript>
  <p class="container">
    Menyu va havolalar ishlaydi. Qidiruv, kategoriya filtri va namuna chat uchun JavaScript yoqilgan bo‘lishi kerak.
  </p>
</noscript>

</body>
</html>
