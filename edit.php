<?php
// edit.php
// Loads one task by id, shows it in a pre-filled form, and handles the UPDATE when submitted.

require 'db.php';

$id = $_GET['id'] ?? $_POST['id'] ?? null;

if (!$id) {
    header('Location: index.php?msg=' . urlencode('No task id given.'));
    exit;
}

// Fetch the existing row so the form can be pre-filled.
$stmt = $pdo->prepare('SELECT * FROM tasks WHERE id = :id');
$stmt->execute([':id' => $id]);
$task = $stmt->fetch();

if (!$task) {
    header('Location: index.php?msg=' . urlencode('Task not found.'));
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status      = $_POST['status'] ?? 'pending';
    $due_date    = $_POST['due_date'] ?? null;
    $priority    = $_POST['priority'] ?? 'medium';

    if ($title === '') {
        $errors[] = 'Title is required.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'UPDATE tasks
             SET title = :title, description = :description, status = :status,
                 due_date = :due_date, priority = :priority
             WHERE id = :id'
        );
        $stmt->execute([
            ':title'       => $title,
            ':description' => $description,
            ':status'      => $status,
            ':due_date'    => $due_date,
            ':priority'    => $priority,
            ':id'          => $id,
        ]);

        header('Location: index.php?msg=' . urlencode('Task updated.'));
        exit;
    }

    // If validation failed, keep showing what the user typed instead of the original row.
    $task = array_merge($task, $_POST);
}

// Small helper so the right <option> stays selected after the page renders.
function selected_if($value, $current) {
    return $value === $current ? 'selected' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="page-header">
            <h1>Edit Task</h1>
            <a href="index.php" class="btn btn-small">&larr; Back to list</a>
        </header>

        <?php foreach ($errors as $error): ?>
            <p class="flash flash-error"><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>

        <form action="edit.php" method="post" class="task-form">
            <input type="hidden" name="id" value="<?= htmlspecialchars($task['id']) ?>">

            <label for="title">Title</label>
            <input type="text" id="title" name="title" required
                   value="<?= htmlspecialchars($task['title']) ?>">

            <label for="description">Description</label>
            <textarea id="description" name="description"><?= htmlspecialchars($task['description']) ?></textarea>

            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="pending" <?= selected_if('pending', $task['status']) ?>>Pending</option>
                <option value="in_progress" <?= selected_if('in_progress', $task['status']) ?>>In Progress</option>
                <option value="done" <?= selected_if('done', $task['status']) ?>>Done</option>
            </select>

            <label for="due_date">Due Date</label>
            <input type="date" id="due_date" name="due_date"
                   value="<?= htmlspecialchars($task['due_date']) ?>">

            <label for="priority">Priority</label>
            <select id="priority" name="priority">
                <option value="low" <?= selected_if('low', $task['priority']) ?>>Low</option>
                <option value="medium" <?= selected_if('medium', $task['priority']) ?>>Medium</option>
                <option value="high" <?= selected_if('high', $task['priority']) ?>>High</option>
            </select>

            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
    </div>
</body>
</html>