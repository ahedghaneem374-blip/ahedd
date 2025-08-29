<?php
session_start();

if (!isset($_SESSION['registration'])) {
    die("No registration data found. Please start from Step 1.");
}

$userData = $_SESSION['registration'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Registration Confirmation</title>
</head>
<body>
<?php include 'header.php'; ?>
<h1>Confirm Your Details</h1>
<form action="register_submit.php" method="POST">
    <p><strong>Name:</strong> <?= htmlspecialchars($userData['name']); ?></p>
    <p><strong>Address:</strong>
        <?= htmlspecialchars($userData['address_flat_no']); ?>,
        <?= htmlspecialchars($userData['address_street']); ?>,
        <?= htmlspecialchars($userData['address_city']); ?>,
        <?= htmlspecialchars($userData['address_country']); ?>
    </p>
    <p><strong>Date of Birth:</strong> <?= htmlspecialchars($userData['dob']); ?></p>
    <p><strong>ID Number:</strong> <?= htmlspecialchars($userData['id_number']); ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($userData['email']); ?></p>
    <p><strong>Telephone:</strong> <?= htmlspecialchars($userData['telephone']); ?></p>
    <p><strong>Role:</strong> <?= htmlspecialchars($userData['role']); ?></p>
    <p><strong>Qualification:</strong> <?= htmlspecialchars($userData['qualification']); ?></p>
    <p><strong>Skills:</strong> <?= htmlspecialchars($userData['skills']); ?></p>
    <p><strong>Username:</strong> <?= htmlspecialchars($userData['username']); ?></p>
    <button type="submit">Confirm and Register</button>
</form>
<?php include 'footer.php'; ?>
</body>
</html>
