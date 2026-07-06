<?php
// add.php
// Shows a form to create a new task, and handles the INSERT when submitted.

require 'db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Grab and trim the submitted values.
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
            'INSERT INTO tasks (title, description, status, due_date, priority)
             VALUES (:title, :description, :status, :due_date, :priority)'
        );
        $stmt->execute([
            ':title'       => $title,
            ':description' => $description,
            ':status'      => $status,
            ':due_date'    => $due_date,
            ':priority'    => $priority,
        ]);

        header('Location: index.php?msg=' . urlencode('Task added.'));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="page-header">
            <h1>Add Task</h1>
            <a href="index.php" class="btn btn-small">&larr; Back to list</a>
        </header>

        <?php foreach ($errors as $error): ?>
            <p class="flash flash-error"><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>

        <form action="add.php" method="post" class="task-form">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" required
                   value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">

            <label for="description">Description</label>
            <textarea id="description" name="description"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>

            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="pending">Pending</option>
                <option value="in_progress">In Progress</option>
                <option value="done">Done</option>
            </select>

            <label for="due_date">Due Date</label>
            <input type="date" id="due_date" name="due_date"
                   value="<?= htmlspecialchars($_POST['due_date'] ?? '') ?>">

            <label for="priority">Priority</label>
            <select id="priority" name="priority">
                <option value="low">Low</option>
                <option value="medium" selected>Medium</option>
                <option value="high">High</option>
            </select>

            <button type="submit" class="btn btn-primary">Save Task</button>
        </form>
    </div>
</body>
</html>