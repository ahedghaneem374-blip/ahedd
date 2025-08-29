<?php
session_start();
require 'db.php.inc';

if (!isset($_SESSION['role'])) {
    header('Location: login.php');
    exit();
}

$tasks = [];
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET)) {
    $conditions = [];
    $params = [];

    if (!empty($_GET['task_id'])) {
        $conditions[] = "t.task_id = :task_id";
        $params[':task_id'] = $_GET['task_id'];
    }
    if (!empty($_GET['task_name'])) {
        $conditions[] = "t.name LIKE :task_name";
        $params[':task_name'] = '%' . $_GET['task_name'] . '%';
    }
    if (!empty($_GET['status'])) {
        $conditions[] = "t.status = :status";
        $params[':status'] = $_GET['status'];
    }
    if (!empty($_GET['priority'])) {
        $conditions[] = "t.priority = :priority";
        $params[':priority'] = $_GET['priority'];
    }
    if (!empty($_GET['start_date']) && !empty($_GET['end_date'])) {
        $conditions[] = "t.end_date BETWEEN :start_date AND :end_date";
        $params[':start_date'] = $_GET['start_date'];
        $params[':end_date'] = $_GET['end_date'];
    }

    try {
        $query = "
            SELECT t.task_id, t.name, t.status, t.priority, t.end_date, p.title AS project_name
            FROM tasks t
            JOIN projects p ON t.project_id = p.id
        ";
        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }

        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
    <title>Search Tasks</title>
</head>
<body>
<?php include 'header.php'; ?>
<h1>Search Tasks</h1>
<form method="GET" action="search_tasks.php">
    <label for="task_id">Task ID:</label>
    <input type="text" id="task_id" name="task_id">

    <label for="task_name">Task Name:</label>
    <input type="text" id="task_name" name="task_name">

    <label for="status">Status:</label>
    <select id="status" name="status">
        <option value="">-- All --</option>
        <option value="Pending">Pending</option>
        <option value="In Progress">In Progress</option>
        <option value="Completed">Completed</option>
    </select>

    <label for="priority">Priority:</label>
    <select id="priority" name="priority">
        <option value="">-- All --</option>
        <option value="Low">Low</option>
        <option value="Medium">Medium</option>
        <option value="High">High</option>
    </select>

    <label for="start_date">Due Date From:</label>
    <input type="date" id="start_date" name="start_date">

    <label for="end_date">Due Date To:</label>
    <input type="date" id="end_date" name="end_date">

    <button type="submit">Search</button>
</form>

<?php if (!empty($tasks)): ?>
    <h2>Search Results</h2>
    <table>
        <thead>
        <tr>
            <th>Task ID</th>
            <th>Task Name</th>
            <th>Status</th>
            <th>Priority</th>
            <th>Due Date</th>
            <th>Project</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($tasks as $task): ?>
            <tr>
                <td><?= htmlspecialchars($task['task_id']) ?></td>
                <td><?= htmlspecialchars($task['name']) ?></td>
                <td><?= htmlspecialchars($task['status']) ?></td>
                <td><?= htmlspecialchars($task['priority']) ?></td>
                <td><?= htmlspecialchars($task['end_date']) ?></td>
                <td><?= htmlspecialchars($task['project_name']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php elseif ($_SERVER['REQUEST_METHOD'] === 'GET'): ?>
    <p>No tasks found matching your criteria.</p>
<?php endif; ?>
<?php include 'footer.php'; ?>
</body>
</html>
