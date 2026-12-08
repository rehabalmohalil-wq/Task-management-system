<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';

if (is_logged_in()) redirect('dashboard.php');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'required_fields';
    } else {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = 'email_exists';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $insert->execute([$name, $email, $hash]);
            set_flash('account_created');
            redirect('login.php');
        }
    }
}

$pageTitle = t('register');
require __DIR__ . '/includes/header.php';
?>
<section class="card form-card">
    <h2><?= e(t('register_title')) ?></h2>
    <?php if ($error): ?><div class="alert error"><?= e(t($error)) ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label for="name"><?= e(t('name')) ?></label>
        <input id="name" name="name" type="text" maxlength="100" required value="<?= e($_POST['name'] ?? '') ?>">
        <label for="email"><?= e(t('email')) ?></label>
        <input id="email" name="email" type="email" maxlength="190" required value="<?= e($_POST['email'] ?? '') ?>">
        <label for="password"><?= e(t('password')) ?></label>
        <input id="password" name="password" type="password" minlength="8" required>
        <small class="muted"><?= e(t('password_hint')) ?></small>
        <button class="button full-width" type="submit"><?= e(t('register')) ?></button>
    </form>
    <p class="form-note"><?= e(t('have_account')) ?> <a href="login.php"><?= e(t('login')) ?></a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
