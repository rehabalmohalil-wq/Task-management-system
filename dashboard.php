<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';
require_login();

$userId = (int)$_SESSION['user_id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $dueDate = trim($_POST['due_date'] ?? '');
    if ($title === '') {
        $error = 'required_fields';
    } else {
        $dueDate = $dueDate !== '' ? $dueDate : null;
        $stmt = $pdo->prepare('INSERT INTO tasks (user_id, title, description, due_date) VALUES (?, ?, ?, ?)');
        $stmt->execute([$userId, $title, $description, $dueDate]);
        set_flash('task_added');
        redirect('dashboard.php');
    }
}

$stmt = $pdo->prepare('SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$userId]);
$tasks = $stmt->fetchAll();

$statusKeys = ['new' => 'new', 'in_progress' => 'in_progress', 'completed' => 'completed'];
$pageTitle = t('dashboard');
require __DIR__ . '/includes/header.php';
?>
<div class="dashboard-heading">
    <div>
        <h2><?= e(t('dashboard')) ?></h2>
        <p class="muted"><?= e(t('hello')) ?>, <?= e($_SESSION['user_name'] ?? '') ?></p>
    </div>
</div>

<section class="card task-form">
    <h2><?= e(t('add_task')) ?></h2>
    <?php if ($error): ?><div class="alert error"><?= e(t($error)) ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="task-form-grid">
            <div class="wide">
                <label for="title"><?= e(t('task_title')) ?></label>
                <input id="title" name="title" type="text" maxlength="180" required>
            </div>
            <div class="wide">
                <label for="description"><?= e(t('description')) ?> (<?= e(t('optional')) ?>)</label>
                <textarea id="description" name="description"></textarea>
            </div>
            <div>
                <label for="due_date"><?= e(t('due_date')) ?> (<?= e(t('optional')) ?>)</label>
                <input id="due_date" name="due_date" type="date">
            </div>
        </div>
        <button class="button full-width" type="submit"><?= e(t('save')) ?></button>
    </form>
</section>

<section class="task-list">
    <?php if (!$tasks): ?>
        <div class="card empty-state"><?= e(t('no_tasks')) ?></div>
    <?php endif; ?>

    <?php foreach ($tasks as $task): ?>
        <article class="card task-item">
            <div>
                <h3><?= e($task['title']) ?></h3>
                <?php if ($task['description']): ?><p class="task-description"><?= e($task['description']) ?></p><?php endif; ?>
                <div class="task-meta">
                    <?php if ($task['due_date']): ?><?= e(t('due')) ?>: <?= e($task['due_date']) ?> · <?php endif; ?>
                    <span class="status status-<?= e($task['status']) ?>"><?= e(t($statusKeys[$task['status']] ?? 'new')) ?></span>
                </div>
            </div>
            <div class="task-actions">
                <form action="update_status.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="task_id" value="<?= (int)$task['id'] ?>">
                    <select class="inline-select" name="status" aria-label="<?= e(t('status')) ?>" onchange="this.form.submit()">
                        <?php foreach ($statusKeys as $value => $label): ?>
                            <option value="<?= e($value) ?>" <?= $task['status'] === $value ? 'selected' : '' ?>><?= e(t($label)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
                <a class="button button-small button-secondary" href="edit_task.php?id=<?= (int)$task['id'] ?>"><?= e(t('edit')) ?></a>
                <form action="delete_task.php" method="post" onsubmit="return confirm(<?= json_encode(t('confirm_delete')) ?>);">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="task_id" value="<?= (int)$task['id'] ?>">
                    <button class="button button-small button-danger" type="submit"><?= e(t('delete')) ?></button>
                </form>
            </div>
        </article>
    <?php endforeach; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
