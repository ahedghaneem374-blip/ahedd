<?php
session_start();
require 'db.php.inc';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $projectId = $_POST['project_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $customerName = $_POST['customer_name'];
    $budget = $_POST['budget'];
    $startDate = $_POST['start_date'];
    $endDate = $_POST['end_date'];
    $managerId = $_SESSION['user_id'];

    if ($endDate <= $startDate) {
        die("Error: End Date must be later than Start Date.");
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO projects (project_id, title, description, customer_name, budget, start_date, end_date, created_by)
            VALUES (:project_id, :title, :description, :customer_name, :budget, :start_date, :end_date, :created_by)
        ");
        $stmt->execute([
            ':project_id' => $projectId,
            ':title' => $title,
            ':description' => $description,
            ':customer_name' => $customerName,
            ':budget' => $budget,
            ':start_date' => $startDate,
            ':end_date' => $endDate,
            ':created_by' => $managerId,
        ]);

        if (!empty($_FILES['documents']['name'][0])) {
            $projectId = $pdo->lastInsertId();
            $uploadDir = 'uploads/';
            foreach ($_FILES['documents']['tmp_name'] as $key => $tmpName) {
                $fileName = basename($_FILES['documents']['name'][$key]);
                $filePath = $uploadDir . uniqid() . "_" . $fileName;

                if (move_uploaded_file($tmpName, $filePath)) {
                    $fileStmt = $pdo->prepare("
                        INSERT INTO files (project_id, file_name, file_path)
                        VALUES (:project_id, :file_name, :file_path)
                    ");
                    $fileStmt->execute([
                        ':project_id' => $projectId,
                        ':file_name' => $fileName,
                        ':file_path' => $filePath,
                    ]);
                }
            }
        }

        echo "Project added successfully!";
        echo '<br><a href="manager_dashboard.php">Back to Dashboard</a>';
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    echo "Invalid request.";
}
?>
