<?php
session_start();
require 'db.php.inc';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Project Leader') {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['project_id']) || !is_numeric($_GET['project_id'])) {
    die("Invalid project ID.");
}

$projectId = $_GET['project_id'];

try {
    $projectStmt = $pdo->prepare("SELECT title FROM projects WHERE id = :project_id");
    $projectStmt->execute([':project_id' => $projectId]);
    $project = $projectStmt->fetch(PDO::FETCH_ASSOC);

    if (!$project) {
        die("Project not found.");
    }

    $tasksStmt = $pdo->prepare("
        SELECT task_id, name, description, start_date, end_date, status, priority
        FROM tasks
        WHERE project_id = :project_id
        ORDER BY start_date ASC
    ");
    $tasksStmt->execute([':project_id' => $projectId]);
    $tasks = $tasksStmt->fetchAll(PDO::FETCH_ASSOC);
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
    <title>View Tasks - <?= htmlspecialchars($project['title']) ?></title>
</head>
<body>
<?php include 'header.php'; ?>
<h1>Tasks for Project: <?= htmlspecialchars($project['title']) ?></h1>

<table>
    <thead>
    <tr>
        <th>Task ID</th>
        <th>Task Name</th>
        <th>Description</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Status</th>
        <th>Priority</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php if (!empty($tasks)): ?>
        <?php foreach ($tasks as $task): ?>
            <tr>
                <td><?= htmlspecialchars($task['task_id']) ?></td>
                <td><?= htmlspecialchars($task['name']) ?></td>
                <td><?= htmlspecialchars(substr($task['description'], 0, 50)) ?>...</td>
                <td><?= htmlspecialchars($task['start_date']) ?></td>
                <td><?= htmlspecialchars($task['end_date']) ?></td>
                <td><?= htmlspecialchars($task['status']) ?></td>
                <td><?= htmlspecialchars($task['priority']) ?></td>
                <td>
                    <a href="assign_team_member.php?task_id=<?= $task['task_id'] ?>">Assign Team Members</a> |
                    <a href="update_task.php?task_id=<?= $task['task_id'] ?>">Update Progress</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="8">No tasks found for this project.</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>

<p><a href="leader_dashboard.php">Back to Dashboard</a></p>
<?php include 'footer.php'; ?>
</body>
</html>
