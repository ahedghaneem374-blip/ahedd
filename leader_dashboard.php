<?php
session_start();
require 'db.php.inc';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Project Leader') {
    header('Location: login.php');
    exit();
}

try {
    $stmt = $pdo->prepare("
        SELECT p.id, p.project_id, p.title, p.start_date, p.end_date
        FROM projects p
        JOIN team_leaders tl ON p.id = tl.project_id
        WHERE tl.user_id = :leader_id
    ");
    $stmt->execute([':leader_id' => $_SESSION['user_id']]);
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
    <title>Project Leader Dashboard</title>
</head>
<body>
<?php include 'header.php'; ?>
<h1>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
<h2>My Assigned Projects</h2>

<?php if (!empty($projects)): ?>
    <table>
        <thead>
        <tr>
            <th>Project ID</th>
            <th>Title</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($projects as $project): ?>
            <tr>
                <td><?= htmlspecialchars($project['project_id']) ?></td>
                <td><?= htmlspecialchars($project['title']) ?></td>
                <td><?= htmlspecialchars($project['start_date']) ?></td>
                <td><?= htmlspecialchars($project['end_date']) ?></td>
                <td>
                    <a href="view_tasks.php?project_id=<?= $project['id'] ?>">View Tasks</a> |
                    <a href="add_task.php?project_id=<?= $project['id'] ?>">Add Task</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No projects have been assigned to you yet.</p>
<?php endif; ?>

<p><a href="logout.php">Logout</a></p>
<?php include 'footer.php'; ?>
</body>
</html>
