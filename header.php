<?php
$isLoggedIn = isset($_SESSION['user_id']);
$role = $isLoggedIn ? $_SESSION['role'] : null;

$roleLinks = [
    'Manager' => [
        'Dashboard' => 'manager_dashboard.php',
        'Add Project' => 'add_project.php',
        'Allocate Team Leader' => 'allocate_team_leader.php',
        'Search Projects' => 'search_projects.php',
    ],
    'Project Leader' => [
        'Dashboard' => 'leader_dashboard.php',
        'Task Creation' => 'add_task.php',
        'Assign Team Members' => 'assign_team_member.php',
        'Search Tasks' => 'search_tasks.php',
    ],
    'Team Member' => [
        'Accept Tasks' => 'view_assigned_tasks.php',
        'Update Progress' => 'update_task.php',
        'Search Tasks' => 'search_tasks.php',
    ],
];
?>

<header>
    <h1>Task Allocator Pro</h1>
    <div class="header-links">
        <?php if ($isLoggedIn): ?>
            <a href="profile.php"><?= htmlspecialchars($_SESSION['username']) ?></a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register_step1.php">Register</a>
        <?php endif; ?>
    </div>
</header>
<div class="div-nav">
    <?php if ($isLoggedIn && isset($roleLinks[$role])): ?>
        <nav>
            <ul>

                <?php foreach ($roleLinks[$role] as $label => $link): ?>
                    <li><a href="<?= $link ?>"><?= $label ?></a></li>
                <?php endforeach; ?>
                <li><a href="profile.php">Profile</a></li>
            </ul>
        </nav>
    <?php endif; ?>
    <hr>
</div>
