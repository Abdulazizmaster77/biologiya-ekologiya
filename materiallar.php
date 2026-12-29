
<?php
// Umumiy sozlamalarni ulash
require_once __DIR__ . '/inc/sozlamalar.php';

// Sahifa ma'lumotlari
$sarlavha = 'O‘quv materiallari';
$tavsif = 'Biologiya va ekologiya fanlariga oid qo‘shimcha o‘quv materiallari.';
$asos = '';

// Umumiy yuqori qismini ulash
require __DIR__ . '/inc/header.php';
?>

<main class="container reading-page">

  <h1>O‘quv materiallari</h1>
  <p>Biologiya va ekologiya fanlariga oid qo‘shimcha o‘quv materiallari.</p>

  <section id="maqolalar">
    <h2>Maqolalar</h2>
    <ul>
      <li><a href="#html">Biologiya fanining asoslari</a></li>
      <li><a href="#javascript">Tabiat va tirik organizmlar</a></li>
      <li><a href="#figma">Ekologik muammolar</a></li>
    </ul>
  </section>

  <section id="html">
    <h2>Biologiya fanining asoslari</h2>
    <p>Biologiya — tirik organizmlar, ularning tuzilishi, hayot faoliyati, rivojlanishi va o‘zaro munosabatlarini o‘rganuvchi fan.</p>
    <p>O‘simliklar, hayvonlar, zamburug‘lar va mikroorganizmlar biologiyaning asosiy o‘rganish obyektlaridir.</p>
    <p>
      <a href="https://uz.wikipedia.org/wiki/Biologiya" target="_blank" rel="noopener noreferrer">
        Biologiya haqida qo‘shimcha ma’lumot
      </a>
    </p>
  </section>

  <section id="javascript">
    <h2>Tabiat va tirik organizmlar</h2>
    <p>Tabiat jonli va jonsiz qismlardan tashkil topgan. O‘simliklar, hayvonlar va insonlar jonli tabiat vakillaridir.</p>
    <p>Tirik organizmlar nafas oladi, oziqlanadi, o‘sadi, rivojlanadi va ko‘payadi.</p>
    <p>
      <a href="https://uz.wikipedia.org/wiki/Ekologiya" target="_blank" rel="noopener noreferrer">
        Ekologiya haqida ma’lumot
      </a>
    </p>
  </section>

  <section id="figma">
    <h2>Ekologik muammolar</h2>
    <p>Atrof-muhit ifloslanishi, o‘rmonlarning kesilishi, suv tanqisligi va iqlim o‘zgarishi dolzarb ekologik muammolardir.</p>
    <p>Tabiatni asrash uchun suv va elektr energiyasini tejash, chiqindilarni saralash va daraxt ekish muhimdir.</p>
    <p>
      <a href="https://lex.uz/uz/acts/-107115" target="_blank" rel="noopener noreferrer">
        O‘zbekiston Respublikasining «Tabiatni muhofaza qilish to‘g‘risida»gi qonuni
      </a>
    </p>
  </section>

  <section id="yangiliklar">
    <h2>Ekologik yangiliklar</h2>
    <p>Quyidagi materiallar tabiatni muhofaza qilishga oid o‘quv ma’lumotlaridir.</p>

    <h3 id="ai">Iqlim o‘zgarishi</h3>
    <p>Iqlim o‘zgarishi harorat, yog‘ingarchilik va tabiiy jarayonlarga ta’sir ko‘rsatadi.</p>

    <h3 id="standart">Bioxilma-xillikni saqlash</h3>
    <p>O‘simlik va hayvon turlarini muhofaza qilish tabiat muvozanatini saqlashda muhim ahamiyatga ega.</p>

    <h3 id="portfolio">Tabiatni asrash</h3>
    <p>Har bir inson kundalik hayotida ekologik toza odatlarga amal qilishi mumkin.</p>
  </section>

  <section id="videolar">
    <h2>Videodarslar</h2>
    <p>Quyidagi mavzular biologiya va ekologiyani o‘rganish uchun tavsiya etiladi.</p>

    <h3 id="video-html">O‘simliklar dunyosi</h3>
    <ol>
      <li>O‘simliklarning tuzilishini o‘rganing.</li>
      <li>Ildiz, poya va barg vazifalarini tushuning.</li>
      <li>Fotosintez jarayoni bilan tanishing.</li>
      <li>O‘simliklarning tabiatdagi ahamiyatini o‘rganing.</li>
    </ol>

    <h3 id="video-git">Ekologiya va atrof-muhit</h3>
    <p>Ekotizim, oziq zanjiri va tabiatdagi o‘zaro bog‘liqlikni o‘rganing.</p>
  </section>

  <section id="oquv-yoli">
    <h2>O‘quv yo‘li</h2>
    <ol>
      <li>Biologiyaning asosiy tushunchalarini o‘rganing.</li>
      <li>Tirik organizmlar bilan tanishing.</li>
      <li>Ekologik muammolarni tahlil qiling.</li>
      <li>Tabiatni muhofaza qilish usullarini o‘rganing.</li>
    </ol>
  </section>

  <section id="lugat">
    <h2>Biologik lug‘at</h2>
    <dl>
      <dt><strong>Fotosintez</strong></dt>
      <dd>O‘simliklarning quyosh nuri yordamida organik modda hosil qilish jarayoni.</dd>

      <dt><strong>Ekotizim</strong></dt>
      <dd>Tirik organizmlar va ularning yashash muhiti o‘rtasidagi o‘zaro bog‘liq tizim.</dd>

      <dt><strong>Bioxilma-xillik</strong></dt>
      <dd>Tabiatdagi tirik organizmlar turlarining xilma-xilligi.</dd>

      <dt><strong>Habitat</strong></dt>
      <dd>Organizm yashaydigan tabiiy muhit.</dd>

      <dt><strong>Ekologiya</strong></dt>
      <dd>Tirik organizmlarning bir-biri va atrof-muhit bilan munosabatlarini o‘rganuvchi fan.</dd>
    </dl>
  </section>

  <section id="kirish">
    <h2>Kirish</h2>
    <p>Ushbu loyiha biologiya va ekologiya fanlarini o‘rganish uchun yaratilgan o‘quv sayti hisoblanadi.</p>
    <a class="button button-primary" href="index.php">Bosh sahifaga o‘tish</a>
  </section>

  <section id="chat">
    <h2>Hamjamiyat chati haqida</h2>
    <p>Bosh sahifadagi chat namunaviy ko‘rinishda ishlaydi. Xabarlar serverda saqlanmaydi.</p>
    <a class="button button-primary" href="index.php#chat">Chatga qaytish</a>
  </section>

  <section id="loyiha">
    <h2>Loyiha haqida</h2>
    <p>Biologiya va ekologiya — tabiat, tirik organizmlar va atrof-muhit haqidagi bilimlarni o‘rganishga mo‘ljallangan ta’limiy veb-sayt.</p>
  </section>

  <section id="aloqa">
    <h2>Bog‘lanish</h2>
    <p>Loyiha bo‘yicha murojaat qilish uchun bosh sahifadagi aloqa ma’lumotlaridan foydalaning.</p>

    <h3 id="telegram">Telegram</h3>
    <p>Telegram manzili loyiha egasi tomonidan qo‘shilishi mumkin.</p>
  </section>

  <p><a href="index.php">Bosh sahifaga qaytish</a></p>

</main>

<?php
// Umumiy pastki qismini ulash
require __DIR__ . '/inc/footer.php';
?>
