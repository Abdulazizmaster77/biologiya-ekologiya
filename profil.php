
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Foydalanuvchi profili</title>
</head>
<body>

<h2>Xush kelibsiz, <?= htmlspecialchars($_SESSION['full_name']) ?>!</h2>

<p>Email: <?= htmlspecialchars($_SESSION['email']) ?></p>

<p>Foydalanuvchi roli: <?= htmlspecialchars($_SESSION['role']) ?></p>

<a href="logout.php">Tizimdan chiqish</a>

</body>
</html>
