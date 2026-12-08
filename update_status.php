<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('dashboard.php');
verify_csrf();

$id = filter_input(INPUT_POST, 'task_id', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';
if ($id && in_array($status, ['new', 'in_progress', 'completed'], true)) {
    $stmt = $pdo->prepare('UPDATE tasks SET status = ? WHERE id = ? AND user_id = ?');
    $stmt->execute([$status, $id, (int)$_SESSION['user_id']]);
}
redirect('dashboard.php');
