<?php
session_start();
require 'db.php.inc';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Team Member') {
    header('Location: login.php');
    exit();
}

if (isset($_GET['task_id'])) {
    $taskId = $_GET['task_id'];

    try {
        // Fetch the task details and current progress
        $stmt = $pdo->prepare("
            SELECT t.task_id, t.name, t.description, t.start_date, t.end_date, t.status, tp.progress_percentage
            FROM tasks t
            LEFT JOIN task_progress tp ON t.task_id = tp.task_id
            WHERE t.task_id = :task_id
        ");
        $stmt->execute([':task_id' => $taskId]);
        $task = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$task) {
            die("Task not found.");
        }
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    die("Invalid task ID.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $progressPercentage = $_POST['progress_percentage'];

    try {
        // Update or insert progress in task_progress
        $stmt = $pdo->prepare("
            SELECT id FROM task_progress
            WHERE task_id = :task_id AND user_id = :user_id
        ");
        $stmt->execute([':task_id' => $taskId, ':user_id' => $_SESSION['user_id']]);
        $taskProgress = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($taskProgress) {
            // Update existing progress
            $updateStmt = $pdo->prepare("
                UPDATE task_progress
                SET progress_percentage = :progress_percentage
                WHERE id = :id
            ");
            $updateStmt->execute([
                ':progress_percentage' => $progressPercentage,
                ':id' => $taskProgress['id']
            ]);
        } else {
            // Insert new progress record
            $insertStmt = $pdo->prepare("
                INSERT INTO task_progress (task_id, user_id, progress_percentage, status)
                VALUES (:task_id, :user_id, :progress_percentage, 'In Progress')
            ");
            $insertStmt->execute([
                ':task_id' => $taskId,
                ':user_id' => $_SESSION['user_id'],
                ':progress_percentage' => $progressPercentage
            ]);
        }

        echo "Progress updated successfully!<br><a href='update_task_progress.php'>Back to Task List</a>";
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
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
<h1>Update Progress for Task: <?= htmlspecialchars($task['name']) ?></h1>

<form action="" method="POST">
    <label for="progress_percentage">Progress (%)</label>
    <input type="number" id="progress_percentage" name="progress_percentage" min="0" max="100" value="<?= htmlspecialchars($task['progress_percentage'] ?? 0) ?>" required>
    <button type="submit">Update Progress</button>
</form>

<p><a href="update_task_progress.php">Back to Task List</a></p>

<?php include 'footer.php'; ?>
</body>
</html>
