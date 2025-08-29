<?php
session_start();
require 'db.php.inc';

if (!isset($_SESSION['role'])) {
    header('Location: login.php');
    exit();
}

$projects = [];
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET)) {
    $conditions = [];
    $params = [];

    if (!empty($_GET['project_id'])) {
        $conditions[] = "p.project_id = :project_id";
        $params[':project_id'] = $_GET['project_id'];
    }
    if (!empty($_GET['title'])) {
        $conditions[] = "p.title LIKE :title";
        $params[':title'] = '%' . $_GET['title'] . '%';
    }
    if (!empty($_GET['customer_name'])) {
        $conditions[] = "p.customer_name LIKE :customer_name";
        $params[':customer_name'] = '%' . $_GET['customer_name'] . '%';
    }
    if (!empty($_GET['start_date']) && !empty($_GET['end_date'])) {
        $conditions[] = "p.start_date BETWEEN :start_date AND :end_date";
        $params[':start_date'] = $_GET['start_date'];
        $params[':end_date'] = $_GET['end_date'];
    }

    try {
        $query = "
            SELECT p.project_id, p.title, p.customer_name, p.start_date, p.end_date, p.budget
            FROM projects p
        ";
        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }

        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
    <title>Search Projects</title>
</head>
<body>
<?php include 'header.php'; ?>
<h1>Search Projects</h1>
<form method="GET" action="search_projects.php">
    <label for="project_id">Project ID:</label>
    <input type="text" id="project_id" name="project_id">

    <label for="title">Project Title:</label>
    <input type="text" id="title" name="title">

    <label for="customer_name">Customer Name:</label>
    <input type="text" id="customer_name" name="customer_name">

    <label for="start_date">Start Date From:</label>
    <input type="date" id="start_date" name="start_date">

    <label for="end_date">Start Date To:</label>
    <input type="date" id="end_date" name="end_date">

    <button type="submit">Search</button>
</form>

<?php if (!empty($projects)): ?>
    <h2>Search Results</h2>
    <table>
        <thead>
        <tr>
            <th>Project ID</th>
            <th>Title</th>
            <th>Customer</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Budget</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($projects as $project): ?>
            <tr>
                <td><?= htmlspecialchars($project['project_id']) ?></td>
                <td><?= htmlspecialchars($project['title']) ?></td>
                <td><?= htmlspecialchars($project['customer_name']) ?></td>
                <td><?= htmlspecialchars($project['start_date']) ?></td>
                <td><?= htmlspecialchars($project['end_date']) ?></td>
                <td><?= htmlspecialchars($project['budget']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php elseif ($_SERVER['REQUEST_METHOD'] === 'GET'): ?>
    <p>No projects found matching your criteria.</p>
<?php endif; ?>
<?php include 'footer.php'; ?>
</body>
</html>
