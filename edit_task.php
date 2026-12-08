<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';
require_login();

$userId = (int)$_SESSION['user_id'];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) redirect('dashboard.php');

$stmt = $pdo->prepare('SELECT * FROM tasks WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $userId]);
$task = $stmt->fetch();
if (!$task) redirect('dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $dueDate = trim($_POST['due_date'] ?? '');
    $status = $_POST['status'] ?? 'new';

    if ($title === '' || !in_array($status, ['new', 'in_progress', 'completed'], true)) {
        $error = 'required_fields';
    } else {
        $dueDate = $dueDate !== '' ? $dueDate : null;
        $update = $pdo->prepare('UPDATE tasks SET title = ?, description = ?, due_date = ?, status = ? WHERE id = ? AND user_id = ?');
        $update->execute([$title, $description, $dueDate, $status, $id, $userId]);
        set_flash('task_updated');
        redirect('dashboard.php');
    }
}

$pageTitle = t('edit_task');
require __DIR__ . '/includes/header.php';
?>
<section class="card form-card">
    <h2><?= e(t('edit_task')) ?></h2>
    <?php if ($error): ?><div class="alert error"><?= e(t($error)) ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label for="title"><?= e(t('task_title')) ?></label>
        <input id="title" name="title" maxlength="180" required value="<?= e($_POST['title'] ?? $task['title']) ?>">
        <label for="description"><?= e(t('description')) ?></label>
        <textarea id="description" name="description"><?= e($_POST['description'] ?? $task['description']) ?></textarea>
        <label for="due_date"><?= e(t('due_date')) ?></label>
        <input id="due_date" name="due_date" type="date" value="<?= e($_POST['due_date'] ?? $task['due_date']) ?>">
        <label for="status"><?= e(t('status')) ?></label>
        <select id="status" name="status">
            <option value="new" <?= $task['status'] === 'new' ? 'selected' : '' ?>><?= e(t('new')) ?></option>
            <option value="in_progress" <?= $task['status'] === 'in_progress' ? 'selected' : '' ?>><?= e(t('in_progress')) ?></option>
            <option value="completed" <?= $task['status'] === 'completed' ? 'selected' : '' ?>><?= e(t('completed')) ?></option>
        </select>
        <button class="button full-width" type="submit"><?= e(t('update')) ?></button>
        <a class="button button-secondary full-width" href="dashboard.php"><?= e(t('cancel')) ?></a>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
