<?php
// delete.php
// Deletes one task by id. Only accepts POST so a task can't be deleted
// just by someone clicking a plain link or a crawler following it.

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_POST['id'];

$stmt = $pdo->prepare('DELETE FROM tasks WHERE id = :id');
$stmt->execute([':id' => $id]);

header('Location: index.php?msg=' . urlencode('Task deleted.'));
exit;