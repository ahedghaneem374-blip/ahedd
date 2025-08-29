<?php
session_start();
require 'db.php.inc';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :user_id");
    $stmt->execute([':user_id' => $_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        die("User not found.");
    }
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
    <title>User Profile</title>
</head>
<body>
<?php include 'header.php'; ?>
<main>
    <h2>User Profile</h2>
    <div class="profile-photo">
        <img src="<?= htmlspecialchars($user['photo'] ?? 'default-avatar.png') ?>" alt="Profile Photo">
    </div>
    <h3><a href="#user-details"><?= htmlspecialchars($user['username']) ?></a></h3>

    <div id="user-details" class="user-details">
        <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <p><strong>Role:</strong> <?= htmlspecialchars($user['role']) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($user['telephone']) ?></p>
        <p><strong>Skills:</strong> <?= htmlspecialchars($user['skills']) ?></p>
    </div>
</main>

<?php include 'footer.php'; ?>
</body>
</html>
