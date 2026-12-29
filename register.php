
<?php
session_start();

require_once __DIR__ . '/config/database.php';

$xabar = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($full_name === '' || $email === '' || $password === '') {
        $xabar = "Barcha maydonlarni to'ldiring!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $xabar = "Email manzili noto'g'ri!";
    } elseif (strlen($password) < 8) {
        $xabar = "Parol kamida 8 ta belgidan iborat bo'lishi kerak!";
    } else {
        try {
            $sql = "INSERT INTO users (full_name, email, password)
                    VALUES (:full_name, :email, :password)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':full_name' => $full_name,
                ':email' => $email,
                ':password' => password_hash($password, PASSWORD_DEFAULT)
            ]);

            $xabar = "Ro'yxatdan muvaffaqiyatli o'tdingiz!";
        } catch (PDOException $e) {
            $xabar = "Bu email avval ro'yxatdan o'tgan yoki xatolik yuz berdi.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Ro'yxatdan o'tish</title>
</head>
<body>

<h2>Ro'yxatdan o'tish</h2>

<?php if ($xabar !== ''): ?>
    <p><?= htmlspecialchars($xabar) ?></p>
<?php endif; ?>

<form method="POST">
    <input type="text" name="full_name"
           placeholder="Ism va familiya" required>

    <br><br>

    <input type="email" name="email"
           placeholder="Email" required>

    <br><br>

    <input type="password" name="password"
           placeholder="Parol (kamida 8 belgi)" required>

    <br><br>

    <button type="submit">Ro'yxatdan o'tish</button>
</form>

</body>
</html>
