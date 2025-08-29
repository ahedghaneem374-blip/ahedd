<?php
session_start();
require 'db.php.inc';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Team Member') {
    header('Location: login.php');
    exit();
}

if (isset($_GET['task_id'])) {
    $task_id = $_GET['task_id'];
} else {
    header('Location: task_list.php');
    exit();
}

try {
    $stmt = $pdo->prepare("
        SELECT * FROM task_progress
        WHERE task_id = :task_id AND user_id = :user_id
    ");
    $stmt->execute([':task_id' => $task_id, ':user_id' => $_SESSION['user_id']]);
    $existing_progress = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $progress_percentage = $_POST['progress_percentage'];

        if ($existing_progress) {
            $update_stmt = $pdo->prepare("
                UPDATE task_progress
                SET progress_percentage = :progress_percentage
                WHERE task_id = :task_id AND user_id = :user_id
            ");
            $update_stmt->execute([
                ':progress_percentage' => $progress_percentage,
                ':task_id' => $task_id,
                ':user_id' => $_SESSION['user_id']
            ]);
        } else {
            $insert_stmt = $pdo->prepare("
                INSERT INTO task_progress (task_id, user_id, progress_percentage, status)
                VALUES (:task_id, :user_id, :progress_percentage, 'In Progress')
            ");
            $insert_stmt->execute([
                ':task_id' => $task_id,
                ':user_id' => $_SESSION['user_id'],
                ':progress_percentage' => $progress_percentage
            ]);
        }

        header("Location: task_list.php");
        exit();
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

<form action="update_task.php?task_id=<?= $task_id ?>" method="POST">
    <label for="progress_percentage">Progress Percentage:</label>
    <input type="number" id="progress_percentage" name="progress_percentage" min="0" max="100" required>
    <br>
    <button type="submit">Update Progress</button>
</form>

<p><a href="task_list.php">Back to Task List</a></p>

<?php include 'footer.php'; ?>
</body>
</html>
