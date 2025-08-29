<?php
session_start();
require 'db.php.inc';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Team Member') {
    header('Location: login.php');
    exit();
}

try {
    $stmt = $pdo->prepare("
        SELECT t.task_id , t.name AS task_name, p.title AS project_title, t.start_date, t.end_date, tm.contribution_percentage, t.status
        FROM tasks t
        JOIN team_members tm ON t.task_id = tm.task_id
        JOIN projects p ON t.project_id = p.id
        WHERE tm.user_id = :user_id
    ");
    $stmt->execute([':user_id' => $_SESSION['user_id']]);
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>My Tasks</title>
</head>
<body>
<?php include 'header.php'; ?>
<h1>My Assigned Tasks</h1>
<table>
    <thead>
    <tr>
        <th>Task</th>
        <th>Project</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Contribution (%)</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($tasks as $task): ?>
        <tr>
            <td><?= htmlspecialchars($task['task_name']) ?></td>
            <td><?= htmlspecialchars($task['project_title']) ?></td>
            <td><?= htmlspecialchars($task['start_date']) ?></td>
            <td><?= htmlspecialchars($task['end_date']) ?></td>
            <td><?= htmlspecialchars($task['contribution_percentage']) ?></td>
            <td><?= htmlspecialchars($task['status']) ?></td>
            <td><a href="update_task.php?task_id=<?= $task['task_id'] ?>">Update Progress</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php include 'footer.php'; ?>
</body>
</html>
