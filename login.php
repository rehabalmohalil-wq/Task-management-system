<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';

if (is_logged_in()) redirect('dashboard.php');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, name, password FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_name'] = $user['name'];
        redirect('dashboard.php');
    }
    $error = 'invalid_login';
}

$pageTitle = t('login');
require __DIR__ . '/includes/header.php';
?>
<section class="card form-card">
    <h2><?= e(t('login_title')) ?></h2>
    <?php if ($error): ?><div class="alert error"><?= e(t($error)) ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label for="email"><?= e(t('email')) ?></label>
        <input id="email" name="email" type="email" required value="<?= e($_POST['email'] ?? '') ?>">
        <label for="password"><?= e(t('password')) ?></label>
        <input id="password" name="password" type="password" required>
        <button class="button full-width" type="submit"><?= e(t('login')) ?></button>
    </form>
    <p class="form-note"><?= e(t('no_account')) ?> <a href="register.php"><?= e(t('register')) ?></a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
