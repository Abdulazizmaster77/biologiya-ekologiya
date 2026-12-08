
<?php
// Umumiy sozlamalarni ulash
require_once __DIR__ . '/inc/sozlamalar.php';

// Sahifa ma'lumotlari
$sarlavha = 'Biologiya va ekologiya';
$tavsif = 'Biologiya va ekologiya bo‘yicha qiziqarli bilimlar.';
$asos = '';

// 1. Maqolalar so'zlari va o'qish vaqti
$soz1 = 1420;
$soz2 = 1050;
$soz3 = 1600;

$vaqt1 = (int) ceil($soz1 / OQISH_TEZLIGI);
$vaqt2 = (int) ceil($soz2 / OQISH_TEZLIGI);
$vaqt3 = (int) ceil($soz3 / OQISH_TEZLIGI);

// 2. Videolar davomiyligi (soniyalarda)
$video1 = 755;
$video2 = 1120;

$jamiVideo = $video1 + $video2;

// Videolarni daqiqa:soniya ko'rinishiga o'tkazish
$matn1 = intdiv($video1, 60) . ':' .
    str_pad($video1 % 60, 2, '0', STR_PAD_LEFT);

$matn2 = intdiv($video2, 60) . ':' .
    str_pad($video2 % 60, 2, '0', STR_PAD_LEFT);

// HTML uchun davomiylik
$iso1 = 'PT' . intdiv($video1, 60) . 'M' .
    ($video1 % 60) . 'S';

$iso2 = 'PT' . intdiv($video2, 60) . 'M' .
    ($video2 % 60) . 'S';

// 3. Umumiy statistika
$maqolaSoni = 3;
$jamiSoz = $soz1 + $soz2 + $soz3;
$jamiVaqt = $vaqt1 + $vaqt2 + $vaqt3;

$ortachaVaqt = round($jamiVaqt / $maqolaSoni, 1);

$videoDaqiqa = intdiv($jamiVideo, 60);
$videoSoniya = $jamiVideo % 60;

// Sayt ish boshlaganidan beri o'tgan kunlar
$kunlar = intdiv(
    time() - strtotime(BOSHLANGAN_SANA),
    86400
);

$yangiPortal = $kunlar < 100;

// Umumiy sarlavhani ulash
include __DIR__ . '/inc/header.php';
?>

<main id="asosiy">

<!-- 02 Kirish bloki -->
<section class="hero" aria-labelledby="hero-title">
  <div class="container hero-grid">

    <div class="hero-copy">
      <p class="eyebrow">O‘zbek tilida · Biologiya va ekologiya</p>

      <h1 id="hero-title">Tabiatni anglang,<br>kelajakni asrang.</h1>

      <p class="hero-description">
        Biologiya, tirik organizmlar va atrof-muhit haqida
        qiziqarli bilimlar hamda foydali ma’lumotlarni o‘rganing.
      </p>

      <div class="hero-actions">
        <a class="button button-primary" href="#maqolalar">Maqolalarni o‘qish</a>
        <a class="button button-soft" href="#videolar">Videodarslar</a>
      </div>

      <p class="hero-topics">Biologiya <span>Ekologiya</span> Tabiat</p>
    </div>

    <div class="code-illustration">
      <div class="code-panel">

        <p class="editor-bar">
          <i></i><i></i><i></i>
          <span>tabiat.html</span>
        </p>

        <pre class="desktop-code"><code>&lt;main class="tabiat"&gt;
  &lt;h1&gt;Tabiatni asraylik!&lt;/h1&gt;
  &lt;p&gt;Hayot. Tabiat. Kelajak.&lt;/p&gt;
  &lt;button&gt;O‘rganishni boshlash&lt;/button&gt;
&lt;/main&gt;</code></pre>

        <pre class="mobile-code"><code>&lt;main&gt;
  &lt;h1&gt;Tabiatni asraylik!&lt;/h1&gt;
  &lt;p&gt;Tabiat va hayot&lt;/p&gt;
  &lt;button&gt;Boshlash&lt;/button&gt;
&lt;/main&gt;</code></pre>

      </div>

      <div class="success-note">
        <span class="check" aria-hidden="true">✓</span>
        <div>
          <strong>Bilimdan — tabiatni asrashgacha</strong>
          <p>Har kuni yangi bilim sari bir qadam.</p>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- 02b Portal raqamlarda (A9) -->
<section class="stats" aria-labelledby="stat-title">

  <h2 id="stat-title" class="sr-only">
    Portal raqamlarda
  </h2>

  <dl class="stats-list">

    <div>
      <dt>Maqolalar</dt>
      <dd>
        <?= $maqolaSoni ?> ta ·
        <?= number_format($jamiSoz, 0, ',', ' ') ?> so‘z
      </dd>
    </div>

    <div>
      <dt>O‘rtacha o‘qish vaqti</dt>
      <dd>
        <?= number_format($ortachaVaqt, 1, ',', '') ?> daqiqa
      </dd>
    </div>

    <div>
      <dt>Videodarslar</dt>
      <dd>
        <?= $videoDaqiqa ?> daqiqa
        <?= $videoSoniya ?> soniya
      </dd>
    </div>

    <div>
      <dt>Portal ishlamoqda</dt>
      <dd>
        <?= $kunlar ?> kun
        <?= $yangiPortal ? '· yangi' : '' ?>
      </dd>
    </div>

  </dl>
</section>

<!-- 03 Kategoriyalar va maqolalar -->
<div class="container category-bar" role="group" aria-label="Maqola kategoriyalari">

  <button class="category is-selected" data-category="all" aria-pressed="true">Barchasi</button>
  <button class="category" data-category="biology" aria-pressed="false">Biologiya</button>
  <span class="category-break" aria-hidden="true"></span>
  <button class="category" data-category="ecology" aria-pressed="false">Ekologiya</button>
  <button class="category" data-category="nature" aria-pressed="false">Tabiat</button>

</div>

<section class="content-section container" id="maqolalar" aria-labelledby="articles-title">

  <div class="section-heading">
    <div>
      <h2 id="articles-title">Tabiatni o‘rganing va asrang</h2>
      <p class="section-description">Biologiya va ekologiya bo‘yicha qiziqarli maqolalar.</p>
    </div>
    <a class="section-link" href="materiallar.html#maqolalar">Barchasi <span aria-hidden="true">→</span></a>
  </div>

  <aside class="lesson5-panel" aria-labelledby="sozlama-sarlavha">

    <h3 id="sozlama-sarlavha">O‘qish sozlamalari</h3>

    <div class="lesson5-actions">
      <button class="button button-soft" id="rejim-tugmasi"
              type="button" aria-pressed="false">Tungi ko‘rinish</button>
      <p id="saqlash-holati" role="status">Hali maqola belgilanmagan.</p>
    </div>

    <div class="lesson5-note">
      <label for="qisqa-qayd">Qisqa qayd (80 belgigacha)</label>
      <input id="qisqa-qayd" type="text" maxlength="80"
             aria-describedby="belgi-hisobi" autocomplete="off">
      <p class="meta" id="belgi-hisobi">0 / 80 belgi</p>
    </div>

    <p class="meta">Belgilash va qayd serverga yuborilmaydi.</p>

  </aside>

  <p class="filter-status sr-only" role="status"></p>

  <div class="card-grid">

    <article class="card" data-topics="biology">

      <a class="cover-link" href="materiallar.html#biologiya" aria-label="Biologiya maqolasini o‘qish">
        <img class="card-cover" src="assets/images/download (1).jpg" alt="Biologiya" width="384" height="188">
      </a>

      <div class="card-body">
        <span class="tag tag-blue">Biologiya</span>

        <h3 class="card-title"><a href="materiallar.html#biologiya">Tirik organizmlar olami</a></h3>

        <p class="card-text">O‘simliklar, hayvonlar va boshqa tirik organizmlarning hayoti bilan tanishing.</p>

        <div class="author">
          <span class="avatar">BK</span>
          <div>
            <strong>Biologiya bilimlari</strong>
            <p>12-noyabr · <?= $vaqt1 ?> daqiqa</p>
          </div>
        </div>

        <button class="save-button" type="button" aria-pressed="false"
                aria-label="Tirik organizmlar olami maqolasini belgilash">Belgilash</button>
      </div>

    </article>

    <article class="card" data-topics="ecology">

      <a class="cover-link" href="materiallar.html#ekologiya" aria-label="Ekologiya maqolasini o‘qish">
        <img class="card-cover" src="assets/images/download.jpg" alt="Ekologiya" width="384" height="188">
      </a>

      <div class="card-body">
        <span class="tag tag-amber">Ekologiya</span>

        <h3 class="card-title"><a href="materiallar.html#ekologiya">Atrof-muhitni asrash</a></h3>

        <p class="card-text">Tabiatni ifloslanishdan himoya qilish va ekologik muammolarni o‘rganamiz.</p>

        <div class="author">
          <span class="avatar">EK</span>
          <div>
            <strong>Ekologiya bilimlari</strong>
            <p>11-noyabr · <?= $vaqt2 ?> daqiqa</p>
          </div>
        </div>

        <button class="save-button" type="button" aria-pressed="false"
                aria-label="Atrof-muhitni asrash maqolasini belgilash">Belgilash</button>
      </div>

    </article>

    <article class="card" data-topics="nature">

      <a class="cover-link" href="materiallar.html#tabiat" aria-label="Tabiat maqolasini o‘qish">
        <img class="card-cover" src="assets/images/images.jpg" alt="Tabiat" width="384" height="188">
      </a>

      <div class="card-body">
        <span class="tag tag-purple">Tabiat</span>

        <h3 class="card-title"><a href="materiallar.html#tabiat">Tabiat — hayot manbai</a></h3>

        <p class="card-text">Suv, havo, tuproq va quyoshning hayotimizdagi ahamiyatini bilib oling.</p>

        <div class="author">
          <span class="avatar">TB</span>
          <div>
            <strong>Tabiat bilimlari</strong>
            <p>10-noyabr · <?= $vaqt3 ?> daqiqa</p>
          </div>
        </div>

        <button class="save-button" type="button" aria-pressed="false"
                aria-label="Tabiat — hayot manbai maqolasini belgilash">Belgilash</button>
      </div>

    </article>

  </div>
</section>

<!-- 6-amaliy ish: jQuery va AJAX orqali qo‘shimcha materiallar -->
<section class="container ajax-section" id="ajax-materiallar"
         aria-labelledby="ajax-sarlavha" aria-busy="false">

  <h2 id="ajax-sarlavha">Qo‘shimcha o‘quv materiallari</h2>

  <p>Biologiya va ekologiyaga oid qo‘shimcha materiallarni JSON fayldan yuklang va batafsil izohni oching.</p>

  <div class="ajax-controls">

    <button class="button button-soft" id="yordam-tugmasi" type="button"
            aria-expanded="false" aria-controls="jquery-yordam">
      Yuklash qanday ishlaydi?
    </button>

    <button class="button button-primary" id="material-yuklash" type="button">
      Materiallarni yuklash
    </button>

  </div>

  <div class="jquery-help" id="jquery-yordam">

    <p>
      Tugma brauzerdan data/materiallar.json manziliga GET so‘rovi yuboradi.
      Javob shu bo‘limda ko‘rsatiladi. Sayt lokal server orqali ochilishi kerak.
    </p>

  </div>

  <p id="ajax-holat" role="status">Materiallar hali yuklanmagan.</p>

  <div class="ajax-list" id="ajax-royxat"></div>

</section>

<!-- 04 Yangiliklar -->
<section class="news-section" id="yangiliklar" aria-labelledby="news-title">

  <div class="container">

    <div class="section-heading">
      <div>
        <h2 id="news-title">Tabiat olamida qanday yangiliklar?</h2>
        <p class="section-description">Biologiya va ekologiya sohasidagi qiziqarli ma’lumotlar.</p>
      </div>
      <a class="section-link" href="materiallar.html#yangiliklar">Barchasi <span aria-hidden="true">→</span></a>
    </div>

    <div class="news-grid">

      <article class="news-item">
        <span class="news-number">01</span>
        <div>
          <span class="tag tag-purple">Biologiya</span>
          <h3><a href="materiallar.html#hayvonlar">Hayvonot dunyosining ajoyib xususiyatlari</a></h3>
          <p class="meta">Qiziqarli ma’lumot · 5 daqiqa</p>
        </div>
      </article>

      <article class="news-item">
        <span class="news-number">02</span>
        <div>
          <span class="tag tag-blue">Ekologiya</span>
          <h3><a href="materiallar.html#iqlim">Iqlim o‘zgarishi va uning tabiatga ta’siri</a></h3>
          <p class="meta">Ekologik sharh · 4 daqiqa</p>
        </div>
      </article>

      <article class="news-item">
        <span class="news-number">03</span>
        <div>
          <span class="tag tag-green">Tabiat</span>
          <h3><a href="materiallar.html#usimliklar">O‘simliklarning hayotimizdagi muhim o‘rni</a></h3>
          <p class="meta">Tabiat haqida · 6 daqiqa</p>
        </div>
      </article>

    </div>
  </div>
</section>

<!-- 05 Videolar va o‘quv yo‘li -->
<section class="video-section container" id="videolar" aria-labelledby="videos-title">

  <div class="section-heading">
    <h2 id="videos-title">Ko‘ring. Takrorlang. O‘rganing.</h2>

    <a class="section-link" href="materiallar.html#videolar">
      <span class="desktop-label">Barcha videolar</span>
      <span class="mobile-label">Barchasi</span>
      <span aria-hidden="true">→</span>
    </a>
  </div>

  <div class="video-grid">

    <article class="video-card">

      <a class="video-cover" href="materiallar.html#video-biologiya" aria-label="Biologiya videodarsi tafsiloti">
        <span class="play" aria-hidden="true">▶</span>
        <span><small>01 / BIOLOGIYA</small><strong>Tirik organizmlar</strong></span>
      </a>

      <div class="video-meta">
        <span class="tag tag-blue">Boshlang‘ich</span>
        <time datetime="<?= $iso1 ?>"><?= $matn1 ?></time>
      </div>

      <h3><a href="materiallar.html#video-biologiya">Tirik organizmlar dunyosi</a></h3>
      <p class="card-text">O‘simliklar, hayvonlar va ularning yashash xususiyatlari.</p>

    </article>

    <article class="video-card">

      <a class="video-cover video-cover-git" href="materiallar.html#video-ekologiya" aria-label="Ekologiya videodarsi tafsiloti">
        <span class="play" aria-hidden="true">▶</span>
        <span><small>02 / EKOLOGIYA</small><strong>Tabiatni asraylik</strong></span>
      </a>

      <div class="video-meta">
        <span class="tag tag-cyan">Amaliy dars</span>
        <time datetime="<?= $iso2 ?>"><?= $matn2 ?></time>
      </div>

      <h3><a href="materiallar.html#video-ekologiya">Atrof-muhitni muhofaza qilish</a></h3>
      <p class="card-text">Tabiatni ifloslanishdan saqlash yo‘llari.</p>

    </article>

    <aside class="learning-path" id="oquv-yoli" aria-labelledby="path-title">

      <span class="book-icon" aria-hidden="true">▥</span>
      <h3 id="path-title">O‘quv yo‘lingizni shu yerdan boshlang</h3>

      <ol>
        <li>Biologiya asoslari</li>
        <li>Tirik organizmlar</li>
        <li>Ekologiya va tabiat</li>
        <li>Bilimlarni mustahkamlash</li>
      </ol>

      <a class="button button-primary button-small" href="materiallar.html#oquv-yoli">O‘rganishni boshlash</a>

    </aside>

  </div>
</section>

<!-- 06 Biologiya wiki va chat -->
<div class="container community-grid">

  <section class="wiki-panel" id="wiki" aria-labelledby="wiki-title">

    <h2 id="wiki-title">
      <span class="book-icon" aria-hidden="true">▥</span>
      Biologiya va ekologiya wiki
    </h2>

    <p class="card-text">Ilmiy atamalar — sodda izohlar.</p>

    <dl>
      <dt>Fotosintez</dt>
      <dd>O‘simliklarning quyosh nuri yordamida oziqa moddalar hosil qilish jarayoni.</dd>

      <dt>Ekotizim</dt>
      <dd>Tirik organizmlar va ularning yashash muhiti o‘rtasidagi o‘zaro bog‘liqlik.</dd>

      <dt>Bioxilma-xillik</dt>
      <dd>Tabiatdagi o‘simliklar, hayvonlar va boshqa tirik organizmlarning xilma-xilligi.</dd>
    </dl>

    <a class="section-link" href="materiallar.html#lugat">Lug‘atni ochish <span aria-hidden="true">→</span></a>

  </section>

  <section class="chat-panel" id="chat" aria-labelledby="chat-title">

    <h2 id="chat-title"><span aria-hidden="true">♧</span> Birga bilim olamiz</h2>

    <p class="chat-description">Savol bering, bilim va tajriba ulashing.</p>

    <div class="messages" aria-live="polite" aria-relevant="additions">

      <div class="message">
        <strong>Madina</strong>
        <p>O‘simliklar qanday oziqlanadi?</p>
      </div>

      <div class="message message-light">
        <strong>Aziz</strong>
        <p>Ular fotosintez jarayoni orqali oziqa moddalarini hosil qiladi.</p>
      </div>

    </div>

    <form class="chat-form">
      <label class="sr-only" for="xabar">Suhbatga xabar yozish</label>
      <input id="xabar" name="xabar" placeholder="Suhbatga qo‘shiling..." required maxlength="300">
      <button type="submit" aria-label="Xabarni namuna chatga qo‘shish">➜</button>
    </form>

    <a class="button button-white button-small" href="materiallar.html#chat">Chatga kirish</a>

  </section>

</div>

<?php
// Umumiy pastki qismini ulash
include __DIR__ . '/inc/footer.php';
?>
