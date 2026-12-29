
<?php

header('Content-Type: text/plain; charset=utf-8');

echo "--- FOR SIKLI ---\n";

for ($i = 1; $i <= 5; $i++) {
    echo $i . " ";
}

echo "\n";

echo "\n--- WHILE SIKLI ---\n";

$i = 1;

while ($i <= 5) {
    echo $i . " ";
    $i++;
}

echo "\n";

echo "\n--- DO-WHILE SIKLI ---\n";

$i = 1;

do {
    echo $i . " ";
    $i++;
} while ($i <= 5);

echo "\n";

echo "\n--- BREAK ---\n";

for ($i = 1; $i <= 10; $i++) {
    if ($i == 6) {
        break;
    }

    echo $i . " ";
}

echo "\n";

echo "\n--- CONTINUE ---\n";

for ($i = 1; $i <= 10; $i++) {
    if ($i % 2 == 0) {
        continue;
    }

    echo $i . " ";
}

echo "\n";

echo "\n--- ICHMA-ICH SIKL ---\n";

for ($i = 1; $i <= 3; $i++) {
    for ($j = 1; $j <= 3; $j++) {
        echo "($i,$j) ";
    }

    echo "\n";
}

?>
