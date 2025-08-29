<?php
session_start();
require 'db.php.inc';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $projectId = $_POST['project_id'];
    $taskName = $_POST['task_name'];
    $description = $_POST['description'];
    $startDate = $_POST['start_date'];
    $endDate = $_POST['end_date'];
    $effort = $_POST['effort'];
    $priority = $_POST['priority'];
    $leaderId = $_SESSION['user_id'];

    if ($endDate <= $startDate) {
        die("Error: End Date must be later than Start Date.");
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO tasks (name, description, project_id, start_date, end_date, effort, priority, created_by)
            VALUES (:name, :description, :project_id, :start_date, :end_date, :effort, :priority, :created_by)
        ");
        $stmt->execute([
            ':name' => $taskName,
            ':description' => $description,
            ':project_id' => $projectId,
            ':start_date' => $startDate,
            ':end_date' => $endDate,
            ':effort' => $effort,
            ':priority' => $priority,
            ':created_by' => $leaderId,
        ]);

        echo "Task added successfully!";
        echo '<br><a href="leader_dashboard.php">Back to Dashboard</a>';
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    echo "Invalid request.";
}
?>
