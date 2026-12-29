<?php

header('Content-Type: text/plain; charset=utf-8');

// 1. Arifmetik operatorlar
$a = 10;
$b = 3;

echo "--- ARIFMETIK OPERATORLAR ---\n";
echo "Yig'indi: " . ($a + $b) . "\n";
echo "Ayirma: " . ($a - $b) . "\n";
echo "Ko'paytma: " . ($a * $b) . "\n";
echo "Bo'linma: " . ($a / $b) . "\n";
echo "Qoldiq: " . ($a % $b) . "\n";
echo "Daraja: " . ($a ** $b) . "\n";

// 2. Qiymat berish operatorlari
$jami = 10;

$jami += 5;
$jami -= 5;
$jami *= 0;

echo "\n--- QO'SHIMCHA MASHQ ---\n";
echo "Jami: " . $jami . "\n";

echo "\n--- QIYMAT BERISH ---\n";
echo "Jami: " . $jami . "\n";

// 3. Taqqoslash operatorlari
echo "\n--- TAQQOSLASH ---\n";
var_dump(5 == "5");
var_dump(5 === "5");
var_dump(10 > 5);
var_dump(10 < 5);
var_dump(10 <=> 5);

// 4. Mantiqiy operatorlar
// 4. Mantiqiy operatorlar
$kirgan = false;
$admin = true;

echo "\n--- MANTIQIY OPERATORLAR JADVALI ---\n";

var_dump($kirgan && true);
var_dump($kirgan || true);
var_dump(!$kirgan);

// 5. Shartli operator
$ball = 85;

echo "\n--- SHARTLI OPERATOR ---\n";
echo ($ball >= 60) ? "Imtihondan o'tdi" : "Imtihondan o'tmadi";

// 6. Null birlashtirish operatori
$ism = null;

echo "\n\n--- NULL OPERATORI ---\n";
echo $ism ?? "Noma'lum foydalanuvchi";

?>