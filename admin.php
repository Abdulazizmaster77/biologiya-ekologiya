
<?php
session_start();

// Foydalanuvchi tizimga kirmagan bo‘lsa
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Faqat administratorga ruxsat beriladi
if ($_SESSION['role'] !== 'admin') {
    die("Kechirasiz! Sizda administrator huquqi yo‘q.");
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Administrator paneli</title>
</head>
<body>
    <h1>Administrator paneliga xush kelibsiz!</h1>
    <p>Bu sahifaga faqat administrator kira oladi.</p>
    <a href="logout.php">Tizimdan chiqish</a>
</body>
</html>
