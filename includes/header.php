<?php
$lang = $_SESSION['lang'] ?? 'en';
$direction = $lang === 'ar' ? 'rtl' : 'ltr';
$pageTitle = $pageTitle ?? t('app_name');
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>" dir="<?= $direction ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | <?= e(t('app_name')) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?= is_logged_in() ? 'dashboard.php' : 'index.php' ?>"><?= e(t('app_name')) ?></a>
    <nav class="nav-links">
        <form action="language.php" method="post" class="language-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="return_to" value="<?= e(basename($_SERVER['PHP_SELF'] ?? 'index.php')) ?>">
            <select name="lang" aria-label="<?= e(t('language')) ?>" onchange="this.form.submit()">
                <option value="en" <?= $lang === 'en' ? 'selected' : '' ?>>English</option>
                <option value="ar" <?= $lang === 'ar' ? 'selected' : '' ?>>العربية</option>
            </select>
        </form>
        <?php if (is_logged_in()): ?>
            <a class="nav-link" href="dashboard.php"><?= e(t('dashboard')) ?></a>
            <a class="nav-link" href="logout.php"><?= e(t('logout')) ?></a>
        <?php else: ?>
            <a class="nav-link" href="login.php"><?= e(t('login')) ?></a>
            <a class="button button-small" href="register.php"><?= e(t('register')) ?></a>
        <?php endif; ?>
    </nav>
</header>
<main class="main-container">
<?php if ($flash = get_flash()): ?>
    <div class="alert success"><?= e(t($flash)) ?></div>
<?php endif; ?>
