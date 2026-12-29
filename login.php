<?php
session_start();

// Sayt sozlamalari
require_once __DIR__ . '/inc/sozlamalar.php';

// Ma'lumotlar bazasi
require_once __DIR__ . '/config/database.php';

// Joriy sahifa
$faol = 'kirish';
$sarlavha = 'Tizimga kirish';
$tavsif = 'Biologiya va ekologiya saytiga kirish';

$xabar = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $xabar = "Email va parolni kiriting!";
    } else {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email]);

        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            $xabar = "Xush kelibsiz, " . $user['full_name'];
        } else {
            $xabar = "Email yoki parol noto'g'ri!";
        }
    }
}

// Sayt header qismini chiqarish
require_once __DIR__ . '/inc/header.php';
?>

<main id="asosiy" class="container">

    <section class="section">
        <h1>Tizimga kirish</h1>

        <?php if ($xabar !== ''): ?>
            <p class="meta">
                <?= htmlspecialchars($xabar, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <?php if (!$foydalanuvchiKirdi): ?>

            <form method="POST" class="search-form">

                <label for="email">Email manzilingiz</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Email manzilingiz"
                    required
                >

                <br><br>

                <label for="password">Parolingiz</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Parolingiz"
                    required
                >

                <br><br>

                <button type="submit" class="button button-primary">
                    Kirish
                </button>

            </form>

        <?php else: ?>

            <p>Saytga muvaffaqiyatli kirdingiz!</p>
            <a class="button button-primary" href="./">
                Bosh sahifaga qaytish
            </a>

        <?php endif; ?>

    </section>

</main>

<?php
// Sayt footer qismini chiqarish
require_once __DIR__ . '/inc/footer.php';
?>