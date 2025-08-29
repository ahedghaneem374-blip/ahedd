<?php
session_start();
require 'db.php.inc';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Project Leader') {
    header('Location: login.php');
    exit();
}

try {
    $stmt = $pdo->prepare("
        SELECT p.id, p.title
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
    <title>Add Task</title>
</head>
<body>
<?php include 'header.php'; ?>
<h1>Add Task</h1>
<form action="add_task_process.php" method="POST">
    <label for="project_id">Project:</label>
    <select name="project_id" id="project_id" required>
        <option value="">-- Select a Project --</option>
        <?php foreach ($projects as $project): ?>
            <option value="<?= $project['id'] ?>"><?= htmlspecialchars($project['title']) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="task_name">Task Name:</label>
    <input type="text" id="task_name" name="task_name" required>

    <label for="description">Task Description:</label>
    <textarea id="description" name="description" required></textarea>

    <label for="start_date">Start Date:</label>
    <input type="date" id="start_date" name="start_date" required>

    <label for="end_date">End Date:</label>
    <input type="date" id="end_date" name="end_date" required>

    <label for="effort">Effort (Man-Months):</label>
    <input type="number" id="effort" name="effort" min="0.1" step="0.1" required>

    <label for="priority">Priority:</label>
    <select name="priority" id="priority" required>
        <option value="Low">Low</option>
        <option value="Medium">Medium</option>
        <option value="High">High</option>
    </select>

    <button type="submit">Add Task</button>
</form>
<?php include 'footer.php'; ?>
</body>
</html>
