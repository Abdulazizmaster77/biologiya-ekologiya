
<?php
// 4-mashq: matematik funksiyalar
header('Content-Type: text/plain; charset=utf-8');

echo abs(-7), ' ', round(7.45, 1), ' ',
    round(7.5), "\n";

echo ceil(7.1), ' ', floor(7.9), ' ',
    sqrt(144), "\n";

echo pow(2, 10), ' ', max(3, 9, 4), ' ',
    min(3, 9, 4), "\n";

echo round(M_PI, 4), "\n";

echo number_format(1234567.891, 2, ',', ' '), "\n";

echo random_int(1, 6), " (tasodifiy son)\n";

// Masala: maqolani o'qish vaqtini hisoblash
$sozlar = 1420;
$tezlik = 180;

$aniq = $sozlar / $tezlik;

echo 'Aniq: ', round($aniq, 2), " daqiqa\n";
echo 'Saytda: ', ceil($aniq), " daqiqa\n";
?>
