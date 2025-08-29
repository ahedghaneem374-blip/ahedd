<?php
session_start();
require 'db.php.inc';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $projectId = $_POST['project_id'];
    $teamLeaderId = $_POST['team_leader'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM team_leaders WHERE project_id = :project_id");
        $stmt->execute([':project_id' => $projectId]);
        if ($stmt->fetch()) {
            die("A team leader is already assigned to this project.");
        }

        $assignStmt = $pdo->prepare("
            INSERT INTO team_leaders (project_id, user_id, assigned_at)
            VALUES (:project_id, :user_id, NOW())
        ");
        $assignStmt->execute([':project_id' => $projectId, ':user_id' => $teamLeaderId]);

        echo "Team Leader successfully assigned!";
        echo '<br><a href="view_projects.php">Back to Projects</a>';
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    echo "Invalid request.";
}
?>
