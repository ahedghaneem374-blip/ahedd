<?php
session_start();
require 'db.php.inc';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Add Project</title>
</head>
<body>
<?php include 'header.php'; ?>
<h1>Add New Project</h1>
<form action="add_project_process.php" method="POST" enctype="multipart/form-data">
    <label for="project_id">Project ID:</label>
    <input type="text" id="project_id" name="project_id" pattern="[A-Z]{4}-\d{5}" placeholder="ABCD-12345" required>

    <label for="title">Project Title:</label>
    <input type="text" id="title" name="title" required>

    <label for="description">Description:</label>
    <textarea id="description" name="description" required></textarea>

    <label for="customer_name">Customer Name:</label>
    <input type="text" id="customer_name" name="customer_name" required>

    <label for="budget">Budget:</label>
    <input type="number" id="budget" name="budget" min="1" required>

    <label for="start_date">Start Date:</label>
    <input type="date" id="start_date" name="start_date" required>

    <label for="end_date">End Date:</label>
    <input type="date" id="end_date" name="end_date" required>

    <label for="documents">Supporting Documents (Max: 3 files):</label>
    <input type="file" id="documents" name="documents[]" multiple accept=".pdf,.docx,.png,.jpg">

    <button type="submit">Add Project</button>
</form>
<?php include 'footer.php'; ?>
</body>
</html>
