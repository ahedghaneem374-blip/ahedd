<?php
session_start();
if ($_SESSION['role'] !== 'Manager') {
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
    <title>Manager Dashboard</title>
</head>
<body>
<?php include 'header.php'; ?>
<h1>Welcome, <?= htmlspecialchars($_SESSION['username']); ?>!</h1>
<?php include 'footer.php'; ?>
</body>
</html>
