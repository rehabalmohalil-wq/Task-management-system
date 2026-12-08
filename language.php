<?php
require_once __DIR__ . '/includes/functions.php';

$allowedPages = [
    'index.php',
    'login.php',
    'register.php',
    'dashboard.php',
    'edit_task.php',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $lang = $_POST['lang'] ?? 'en';
    if (is_string($lang) && in_array($lang, ['en', 'ar'], true)) {
        $_SESSION['lang'] = $lang;
    }

    $returnTo = $_POST['return_to'] ?? 'index.php';
    if (!is_string($returnTo) || !in_array($returnTo, $allowedPages, true)) {
        $returnTo = 'index.php';
    }

    redirect($returnTo);
}

redirect('index.php');
