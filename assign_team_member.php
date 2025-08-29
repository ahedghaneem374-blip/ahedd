<?php
session_start();
require 'db.php.inc';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Project Leader') {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['task_id']) || !is_numeric($_GET['task_id'])) {
    die("Invalid task ID.");
}

$taskId = $_GET['task_id'];

try {
    $taskStmt = $pdo->prepare("SELECT * FROM tasks WHERE task_id = :task_id");
    $taskStmt->execute([':task_id' => $taskId]);
    $task = $taskStmt->fetch(PDO::FETCH_ASSOC);

    if (!$task) {
        die("Task not found.");
    }

    $membersStmt = $pdo->prepare("SELECT id, name FROM users WHERE role = 'Team Member'");
    $membersStmt->execute();
    $members = $membersStmt->fetchAll(PDO::FETCH_ASSOC);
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
    <title>Assign Team Member</title>
</head>
<body>
<?php include 'header.php'; ?>
<h1>Assign Team Member</h1>
<form action="assign_team_member_process.php" method="POST">
    <input type="hidden" name="task_id" value="<?= $task['task_id'] ?>">

    <p><strong>Task:</strong> <?= htmlspecialchars($task['name']) ?></p>
    <p><strong>Description:</strong> <?= htmlspecialchars($task['description']) ?></p>

    <label for="team_member">Select Team Member:</label>
    <select name="team_member" id="team_member" required>
        <option value="">-- Choose a Member --</option>
        <?php foreach ($members as $member): ?>
            <option value="<?= $member['id'] ?>"><?= htmlspecialchars($member['name']) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="role">Role:</label>
    <select name="role" id="role" required>
        <option value="Developer">Developer</option>
        <option value="Designer">Designer</option>
        <option value="Tester">Tester</option>
        <option value="Analyst">Analyst</option>
        <option value="Support">Support</option>
    </select>

    <label for="contribution_percentage">Contribution (%):</label>
    <input type="number" id="contribution_percentage" name="contribution_percentage" min="1" max="100" required>

    <button type="submit">Assign Member</button>
</form>
<?php include 'footer.php'; ?>
</body>
</html>
