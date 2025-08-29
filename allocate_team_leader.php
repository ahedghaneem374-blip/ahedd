<?php
session_start();
require 'db.php.inc';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
    header('Location: login.php');
    exit();
}

try {
    $projectStmt = $pdo->prepare("
        SELECT p.id, p.title, p.description, 
               COALESCE(u.name, 'Not Assigned') AS leader_name
        FROM projects p
        LEFT JOIN team_leaders tl ON p.id = tl.project_id
        LEFT JOIN users u ON tl.user_id = u.id
    ");
    $projectStmt->execute();
    $projects = $projectStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

$selectedProject = null;
$leaders = [];
if (isset($_GET['project_id']) && is_numeric($_GET['project_id'])) {
    $projectId = $_GET['project_id'];

    try {
        $selectedStmt = $pdo->prepare("SELECT * FROM projects WHERE id = :project_id");
        $selectedStmt->execute([':project_id' => $projectId]);
        $selectedProject = $selectedStmt->fetch(PDO::FETCH_ASSOC);

        if (!$selectedProject) {
            die("Project not found.");
        }

        $leaderStmt = $pdo->prepare("SELECT id, name FROM users WHERE role = 'Project Leader'");
        $leaderStmt->execute();
        $leaders = $leaderStmt->fetchAll(PDO::FETCH_ASSOC);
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
    <title>Allocate Team Leader</title>
</head>
<body>
<?php include 'header.php'; ?>

<h1>Allocate Team Leader</h1>

<section>
    <h2>All Projects</h2>
    <table>
        <thead>
        <tr>
            <th>Project ID</th>
            <th>Title</th>
            <th>Description</th>
            <th>Current Leader</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($projects as $project): ?>
            <tr>
                <td><?= htmlspecialchars($project['id']) ?></td>
                <td><?= htmlspecialchars($project['title']) ?></td>
                <td><?= htmlspecialchars(substr($project['description'], 0, 50)) ?>...</td>
                <td>
                    <?= htmlspecialchars($project['leader_name']) ?>
                </td>
                <td>
                    <a href="allocate_team_leader.php?project_id=<?= $project['id'] ?>">Assign Leader</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php if ($selectedProject): ?>
    <section>
        <h2>Assign Leader to Project</h2>
        <form action="allocate_team_leader_process.php" method="POST">
            <input type="hidden" name="project_id" value="<?= $selectedProject['id'] ?>">

            <p><strong>Project:</strong> <?= htmlspecialchars($selectedProject['title']) ?></p>
            <p><strong>Description:</strong> <?= htmlspecialchars($selectedProject['description']) ?></p>

            <label for="team_leader">Select Team Leader:</label>
            <select name="team_leader" id="team_leader" required>
                <option value="">-- Choose a Leader --</option>
                <?php foreach ($leaders as $leader): ?>
                    <option value="<?= $leader['id'] ?>"><?= htmlspecialchars($leader['name']) ?></option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Assign Leader</button>
        </form>
    </section>
<?php endif; ?>

<?php include 'footer.php'; ?>
</body>
</html>
