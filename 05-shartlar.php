
<?php

header('Content-Type: text/plain; charset=utf-8');

$ball = 85;

echo "--- IF / ELSEIF / ELSE ---\n";

if ($ball >= 90) {
    echo "A'lo baho\n";
} elseif ($ball >= 70) {
    echo "Yaxshi baho\n";
} elseif ($ball >= 60) {
    echo "Qoniqarli baho\n";
} else {
    echo "Qoniqarsiz baho\n";
}

$foydalanuvchi = true;
$admin = true;

echo "\n--- ICHMA-ICH SHART ---\n";

if ($foydalanuvchi) {
    if ($admin) {
        echo "Administrator paneliga xush kelibsiz!\n";
    } else {
        echo "Foydalanuvchi kabinetiga xush kelibsiz!\n";
    }
} else {
    echo "Avval tizimga kiring.\n";
}

$yosh = 20;
$royxatdanOtgan = true;

echo "\n--- MANTIQIY OPERATORLAR ---\n";

if ($yosh >= 18 && $royxatdanOtgan) {
    echo "Shartlar bajarildi.\n";
}

if ($yosh < 18 || !$royxatdanOtgan) {
    echo "Shartlar bajarilmadi.\n";
}

echo "\n--- DE MORGAN QONUNI ---\n";

$a = true;
$b = false;

var_dump(!($a && $b));
var_dump((!$a || !$b));

var_dump(!($a || $b));
var_dump((!$a && !$b));


echo "\n--- SWITCH ---\n";

$kun = 3;

switch ($kun) {
    case 1:
        echo "Dushanba\n";
        break;
    case 2:
        echo "Seshanba\n";
        break;
    case 3:
        echo "Chorshanba\n";
        break;
    default:
        echo "Boshqa kun\n";
}

echo "\n--- MATCH ---\n";

$kategoriya = 'biologiya';

$natija = match ($kategoriya) {
    'biologiya' => 'Biologiya maqolalari',
    'ekologiya' => 'Ekologiya maqolalari',
    'yangiliklar' => 'So‘nggi yangiliklar',
    default => 'Kategoriya topilmadi'
};

echo $natija . "\n";

echo "\n--- BREAK ---\n";

for ($i = 1; $i <= 10; $i++) {
    if ($i == 6) {
        break;
    }

    echo $i . " ";
}

echo "\n\n--- CONTINUE ---\n";

for ($i = 1; $i <= 5; $i++) {
    if ($i == 3) {
        continue;
    }

    echo $i . " ";
}

echo "\n";
?>
