<?php
require_once __DIR__ . '/inc/sozlamalar.php';
require_once __DIR__ . '/config/database.php';

session_start();

$faol = 'test';
$sarlavha = 'Biologiya va ekologiya testi';
$tavsif = 'Bilimingizni sinab ko‘ring.';
$asos = '';

$savollar = [
    [
        'savol' => 'Fotosintez jarayoni qaysi organizmlarda sodir bo‘ladi?',
        'javoblar' => ['Hayvonlarda', 'Yashil o‘simliklarda', 'Zamburug‘larda', 'Barcha bakteriyalarda'],
        'togri' => 1
    ],
    [
        'savol' => 'Ekologiya nimani o‘rganadi?',
        'javoblar' => ['Tirik organizmlar va muhit munosabatini', 'Faqat hayvonlarni', 'Faqat o‘simliklarni', 'Faqat inson tanasini'],
        'togri' => 0
    ],
    [
        'savol' => 'O‘simliklar fotosintezda qaysi gazni yutadi?',
        'javoblar' => ['Kislorod', 'Azot', 'Karbonat angidrid', 'Vodorod'],
        'togri' => 2
    ],
    [
        'savol' => 'Inson nafas olishi uchun zarur gaz qaysi?',
        'javoblar' => ['Kislorod', 'Karbonat angidrid', 'Azot', 'Metan'],
        'togri' => 0
    ],
    [
        'savol' => 'Suvning tabiatdagi aylanishi qanday ataladi?',
        'javoblar' => ['Fotosintez', 'Suv aylanishi', 'Oziqlanish', 'Changlanish'],
        'togri' => 1
    ],
    [
        'savol' => 'Qaysi biri qayta tiklanadigan tabiiy resurs?',
        'javoblar' => ['Neft', 'Ko‘mir', 'Quyosh energiyasi', 'Tabiiy gaz'],
        'togri' => 2
    ],
    [
        'savol' => 'O‘simlikning suv va mineral moddalarni shimuvchi qismi qaysi?',
        'javoblar' => ['Gul', 'Barg', 'Ildiz', 'Meva'],
        'togri' => 2
    ],
    [
        'savol' => 'Bioxilma-xillik nimani anglatadi?',
        'javoblar' => ['Faqat hayvonlar sonini', 'Tirik organizmlar xilma-xilligini', 'Havo haroratini', 'Suv miqdorini'],
        'togri' => 1
    ],
    [
        'savol' => 'Atrof-muhitni muhofaza qilish uchun nima qilish kerak?',
        'javoblar' => ['Chiqindilarni tabiatga tashlash', 'Suvni isrof qilish', 'Daraxtlarni kesish', 'Chiqindilarni saralash'],
        'togri' => 3
    ],
    [
        'savol' => 'Oziq zanjirida energiyaning asosiy manbai nima?',
        'javoblar' => ['Quyosh', 'Tuproq', 'Shamol', 'Oy'],
        'togri' => 0
    ]
];

$natija = null;
$ball = 0;
$baho = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $javoblar = $_POST['javoblar'] ?? [];

    foreach ($savollar as $i => $savol) {

        if (
            isset($javoblar[$i]) &&
            (string)$javoblar[$i] === (string)$savol['togri']
        ) {
            $ball += 10;
        }
    }

    if ($ball >= 86) {
        $baho = 5;
    } elseif ($ball >= 71) {
        $baho = 4;
    } elseif ($ball >= 56) {
        $baho = 3;
    } else {
        $baho = 2;
    }

    $natija = true;
}

include __DIR__ . '/inc/header.php';
?>

<main class="container content-section">

    <h1>Biologiya va ekologiya testi</h1>

    <p>
        10 ta savol. Har bir to‘g‘ri javob uchun 10 ball.
        Bilimingizni sinab ko‘ring!
    </p>

    <?php if ($natija !== null): ?>

        <section class="lesson5-panel" aria-live="polite">
            <h2>Test natijasi</h2>

            <p>To‘plagan ballingiz:
                <strong><?= $ball ?> / 100</strong>
            </p>

            <p>Yakuniy baho:
                <strong><?= $baho ?></strong>
            </p>

            <p>
                <?php if ($baho === 5): ?>
                    Ajoyib! Bilimingiz juda yaxshi!
                <?php elseif ($baho === 4): ?>
                    Yaxshi natija! Yana biroz mashq qiling.
                <?php elseif ($baho === 3): ?>
                    Qoniqarli. Mavzularni takrorlang.
                <?php else: ?>
                    Mavzularni qayta o‘rganib, yana urinib ko‘ring.
                <?php endif; ?>
            </p>

            <a class="button button-primary" href="test.php">
                Qayta test ishlash
            </a>
        </section>

    <?php else: ?>

        <form method="POST" action="test.php">

            <?php foreach ($savollar as $i => $savol): ?>

                <section class="lesson5-panel">
                    <h3>
                        <?= $i + 1 ?>.
                        <?= htmlspecialchars($savol['savol'], ENT_QUOTES, 'UTF-8') ?>
                    </h3>

                    <?php foreach ($savol['javoblar'] as $j => $javob): ?>

                        <label>
                            <input
                                type="radio"
                                name="javoblar[<?= $i ?>]"
                                value="<?= $j ?>"
                                required
                            >

                            <?= htmlspecialchars($javob, ENT_QUOTES, 'UTF-8') ?>
                        </label>

                        <br>

                    <?php endforeach; ?>
                </section>

            <?php endforeach; ?>

            <button class="button button-primary" type="submit">
                Natijani hisoblash
            </button>

        </form>

    <?php endif; ?>

</main>

<?php include __DIR__ . '/inc/footer.php'; ?>