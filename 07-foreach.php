
<?php

header('Content-Type: text/html; charset=utf-8');

$fanlar = [
    "Biologiya",
    "Ekologiya",
    "Botanika",
    "Zoologiya"
];

echo "<h2>1. Oddiy massiv</h2>";

foreach ($fanlar as $fan) {
    echo $fan . "<br>";
}

echo "<h2>2. Indeks va qiymatlar</h2>";

foreach ($fanlar as $indeks => $fan) {
    echo ($indeks + 1) . ". " . $fan . "<br>";
}

$maqolalar = [
    "Biologiya" => 5,
    "Ekologiya" => 8,
    "Botanika" => 3,
    "Zoologiya" => 4
];

echo "<h2>3. Assotsiativ massiv</h2>";

foreach ($maqolalar as $kategoriya => $soni) {
    echo $kategoriya . ": " . $soni . " ta maqola<br>";
}

echo "<h2>4. Jami maqolalar</h2>";

$jami = 0;

foreach ($maqolalar as $soni) {
    $jami += $soni;
}

echo "Jami: " . $jami . " ta maqola";

?>

<h2>5. HTML ichida foreach muqobil sintaksisi</h2>

<ul>
    <?php foreach ($fanlar as $fan): ?>
        <li><?= htmlspecialchars($fan, ENT_QUOTES, 'UTF-8') ?></li>
    <?php endforeach; ?>
</ul>

<h2>6. Muqobil if sintaksisi</h2>

<?php if ($jami > 0): ?>
    <p>Maqolalar mavjud.</p>
<?php else: ?>
    <p>Hozircha maqolalar yo‘q.</p>
<?php endif; ?>
</body>
</html>
