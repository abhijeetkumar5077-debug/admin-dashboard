<!-- register-email: abhijeetkumar5077@gmail.com -->
<?php
// index.php
// Lists every row in the tasks table.

require 'db.php';

// Plain SELECT, no user input involved, so no need for a prepared statement here.
$stmt = $pdo->query('SELECT * FROM tasks ORDER BY due_date ASC');
$tasks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="page-header">
            <h1>Task Dashboard</h1>
            <a href="add.php" class="btn btn-primary">+ Add Task</a>
        </header>

        <?php if (isset($_GET['msg'])): ?>
            <p class="flash"><?= htmlspecialchars($_GET['msg']) ?></p>
        <?php endif; ?>

        <table class="task-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Due Date</th>
                    <th>Priority</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tasks)): ?>
                    <tr>
                        <td colspan="6" class="empty-row">No tasks yet. Add your first one!</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td><?= htmlspecialchars($task['title']) ?></td>
                        <td><?= htmlspecialchars($task['description']) ?></td>
                        <td>
                            <span class="badge badge-<?= htmlspecialchars($task['status']) ?>">
                                <?= htmlspecialchars($task['status']) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($task['due_date']) ?></td>
                        <td>
                            <span class="badge badge-<?= htmlspecialchars($task['priority']) ?>">
                                <?= htmlspecialchars($task['priority']) ?>
                            </span>
                        </td>
                        <td class="actions">
                            <a href="edit.php?id=<?= htmlspecialchars($task['id']) ?>" class="btn btn-small">Edit</a>
                            <form action="delete.php" method="post" class="inline-form"
                                  onsubmit="return confirm('Delete this task?');">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($task['id']) ?>">
                                <button type="submit" class="btn btn-small btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>