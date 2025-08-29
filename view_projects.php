<?php
session_start();
require 'db.php.inc';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
    header('Location: login.php');
    exit();
}

try {
    // Modified the query to join with the users table to get the leader's name
    $stmt = $pdo->prepare("
        SELECT p.id, p.project_id, p.title, p.start_date, p.end_date, u.name AS team_leader_name
        FROM projects p
        LEFT JOIN team_leaders tl ON p.id = tl.project_id
        LEFT JOIN users u ON tl.user_id = u.id
        WHERE p.created_by = :manager_id
    ");
    $stmt->execute([':manager_id' => $_SESSION['user_id']]);
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
    <title>View Projects</title>
</head>
<body>
<?php include 'header.php'; ?>
<h1>My Projects</h1>
<table>
    <thead>
    <tr>
        <th>Project ID</th>
        <th>Title</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Team Leader</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($projects as $project): ?>
        <tr>
            <td><?= htmlspecialchars($project['project_id']) ?></td>
            <td><?= htmlspecialchars($project['title']) ?></td>
            <td><?= htmlspecialchars($project['start_date']) ?></td>
            <td><?= htmlspecialchars($project['end_date']) ?></td>
            <td>
                <?= $project['team_leader_name']
                    ? htmlspecialchars($project['team_leader_name'])
                    : "Not Assigned" ?>
            </td>
            <td>
                <?php if (!$project['team_leader_name']): ?>
                    <a href="allocate_team_leader.php?project_id=<?= $project['id'] ?>">Assign Team Leader</a>
                <?php else: ?>
                    <span>Team Leader Assigned</span>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php include 'footer.php'; ?>
</body>
</html>
