<?php
session_start();
require 'db.php.inc';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Team Member') {
    header('Location: login.php');
    exit();
}

try {
    $stmt = $pdo->prepare("
        SELECT t.task_id, t.name, t.start_date, t.end_date, t.priority, p.title AS project_title
        FROM tasks t
        JOIN projects p ON t.project_id = p.id
        WHERE t.created_by = :member_id
    ");
    $stmt->execute([':member_id' => $_SESSION['user_id']]);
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
    <title>Member Dashboard</title>
</head>
<body>
<?php include 'header.php'; ?>
<h1>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
<h2>My Assigned Tasks</h2>

<?php if (!empty($tasks)): ?>
    <table>
        <thead>
        <tr>
            <th>Task ID</th>
            <th>Task Name</th>
            <th>Project</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Priority</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($tasks as $task): ?>
            <tr>
                <td><?= htmlspecialchars($task['task_id']) ?></td>
                <td><?= htmlspecialchars($task['name']) ?></td>
                <td><?= htmlspecialchars($task['project_title']) ?></td>
                <td><?= htmlspecialchars($task['start_date']) ?></td>
                <td><?= htmlspecialchars($task['end_date']) ?></td>
                <td><?= htmlspecialchars($task['priority']) ?></td>
                <td>
                    <a href="view_task.php?task_id=<?= $task['task_id'] ?>">View Task</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No tasks have been assigned to you yet.</p>
<?php endif; ?>

<p><a href="logout.php">Logout</a></p>
<?php include 'footer.php'; ?>
</body>
</html>
