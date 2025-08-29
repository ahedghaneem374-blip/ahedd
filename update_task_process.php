<?php
session_start();
require 'db.php.inc';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Team Member') {
    header('Location: login.php');
    exit();
}

try {
    $stmt = $pdo->prepare("
    SELECT t.task_id, t.name, t.description, t.start_date, t.end_date, t.status, tp.progress_percentage
    FROM tasks t
    LEFT JOIN task_progress tp ON t.task_id = tp.task_id
    JOIN team_members tm ON t.task_id = tm.task_id
    WHERE tm.user_id = :user_id
    ORDER BY t.start_date ASC
");

    $stmt->execute([':user_id' => $_SESSION['user_id']]);
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$tasks) {
        $message = "No tasks found for you.";
    }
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
    <title>Update Task Progress</title>
</head>
<body>
<?php include 'header.php'; ?>
<h1>Update Task Progress</h1>

<?php if (isset($message)) echo "<p>$message</p>"; ?>

<table>
    <thead>
    <tr>
        <th>Task ID</th>
        <th>Task Name</th>
        <th>Description</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Status</th>
        <th>Progress (%)</th>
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
                <td>
                    <!-- Show the current progress percentage -->
                    <span><?= $task['progress_percentage'] ?? '0' ?>%</span>
                </td>
                <td>
                    <!-- Link to the page for updating progress -->
                    <a href="update_task_progress_form.php?task_id=<?= $task['task_id'] ?>">Update Progress</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="8">No tasks found for you.</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>

<p><a href="member_dashboard.php">Back to Dashboard</a></p>

<?php include 'footer.php'; ?>
</body>
</html>
