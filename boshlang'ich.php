
<?php
// Umumiy sozlamalarni ulash
require_once __DIR__ . '/inc/sozlamalar.php';

// Sahifa ma'lumotlari
$sarlavha = 'Boshlang‘ich sahifa';
$tavsif = 'Biologiya va ekologiya bo‘yicha boshlang‘ich o‘quv bo‘limlari.';
$asos = '';

// Umumiy yuqori qismini ulash
require __DIR__ . '/inc/header.php';
?>

<main id="asosiy">

    <!-- Biologiya, ekologiya va test bo‘limlari -->
    <section id="maqolalar" class="content-section">
        <div class="container">

            <h1 class="section-title">
                Tabiatni anglang, kelajakni asrang!
            </h1>

            <div class="card-grid">

                <!-- Biologiya -->
                <article class="card">
                    <img
                        class="card-cover"
                        src="assets/images/download (1).jpg"
                        alt="Biologiya"
                    >

                    <div class="card-body">
                        <span class="card-tag">Biologiya</span>

                        <h2 class="card-title">
                            Biologiya olamiga sayohat
                        </h2>

                        <p class="card-text">
                            Tirik organizmlar, o‘simliklar va hayvonlar
                            dunyosi haqida bilim oling.
                        </p>

                        <a class="card-link" href="materiallar.php#html">
                            Biologiya bo‘limini ochish
                        </a>
                    </div>
                </article>

                <!-- Ekologiya -->
                <article class="card">
                    <img
                        class="card-cover"
                        src="assets/images/download.jpg"
                        alt="Ekologiya"
                    >

                    <div class="card-body">
                        <span class="card-tag">Ekologiya</span>

                        <h2 class="card-title">
                            Ekologiya va atrof-muhit
                        </h2>

                        <p class="card-text">
                            Tabiatni muhofaza qilish va ekologik
                            muammolar haqida o‘rganing.
                        </p>

                        <a class="card-link" href="materiallar.php#figma">
                            Ekologiya bo‘limini ochish
                        </a>
                    </div>
                </article>

                <!-- Test -->
                <article class="card">
                    <img
                        class="card-cover"
                        src="assets/images/images.jpg"
                        alt="Bilim va test"
                    >

                    <div class="card-body">
                        <span class="card-tag">Bilimingizni sinang</span>

                        <h2 class="card-title">
                            Bilimlarni mustahkamlash
                        </h2>

                        <p class="card-text">
                            Biologiya va ekologiya bo‘yicha
                            bilimlaringizni tekshiring.
                        </p>

                        <a class="card-link" href="index.php#maqolalar">
                            Maqolalarni ko‘rish
                        </a>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <!-- Yangiliklar -->
    <section id="yangiliklar" class="container">
        <h2>Yangiliklar</h2>
        <p>
            Biologiya va ekologiya sohasidagi qiziqarli
            yangiliklar bilan tanishing.
        </p>
        <a href="materiallar.php#yangiliklar">Yangiliklarni o‘qish</a>
    </section>

    <!-- Videolar -->
    <section id="videolar" class="container">
        <h2>Videolar</h2>
        <p>
            Tabiat, hayvonot va o‘simliklar olamiga oid
            o‘quv materiallari.
        </p>
        <a href="materiallar.php#videolar">Videodarslarni ko‘rish</a>
    </section>

    <!-- Bilimlar -->
    <section id="wiki" class="container">
        <h2>Bilimlar</h2>
        <p>
            Biologiya va ekologiyaga oid foydali ma’lumotlar.
        </p>
        <a href="materiallar.php#lugat">Biologik lug‘atni ochish</a>
    </section>

    <!-- Chat -->
    <section id="chat" class="container">
        <h2>Chat</h2>
        <p>
            O‘z fikrlaringiz va savollaringiz bilan bo‘lishing.
        </p>
        <a href="index.php#chat">Chatga o‘tish</a>
    </section>

</main>

<?php
// Umumiy pastki qismini ulash
require __DIR__ . '/inc/footer.php';
?>
