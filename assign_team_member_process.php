<?php
session_start();
require 'db.php.inc';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Project Leader') {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $taskId = $_POST['task_id'];
    $teamMemberId = $_POST['team_member'];
    $role = $_POST['role'];
    $contributionPercentage = $_POST['contribution_percentage'];

    try {
        // Check if the task exists
        $taskStmt = $pdo->prepare("SELECT * FROM tasks WHERE task_id = :task_id");
        $taskStmt->execute([':task_id' => $taskId]);
        $task = $taskStmt->fetch(PDO::FETCH_ASSOC);

        if (!$task) {
            die("Task not found.");
        }

        // Assign team member to task
        $assignStmt = $pdo->prepare("
            INSERT INTO task_assignments (task_id, user_id, role, contribution_percentage)
            VALUES (:task_id, :user_id, :role, :contribution_percentage)
        ");
        $assignStmt->execute([
            ':task_id' => $taskId,
            ':user_id' => $teamMemberId,
            ':role' => $role,
            ':contribution_percentage' => $contributionPercentage
        ]);

        header("Location: task_list.php?success=1");
        exit();
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
