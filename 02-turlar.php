<?php

header('Content-Type: text/plain; charset=utf-8');

// 1. Ma'lumot turlari
$ism = "Abdulaziz";
$yosh = 20;
$reyting = 4.8;
$faol = true;
$fanlar = ["Biologiya", "Ekologiya"];

echo "ISM: $ism\n";
echo "YOSH: $yosh\n";
echo "REYTING: $reyting\n";

echo "\n--- TURLAR ---\n";

var_dump($ism);
var_dump($yosh);
var_dump($reyting);
var_dump($faol);
var_dump($fanlar);

echo "\n--- GETTYPE ---\n";

echo gettype($ism) . "\n";
echo gettype($yosh) . "\n";
echo gettype($reyting) . "\n";

// 2. Tur o'zgartirish
$son = "25";
$son2 = (int)$son;

echo "\n--- TUR O'ZGARTIRISH ---\n";
var_dump($son);
var_dump($son2);

?>