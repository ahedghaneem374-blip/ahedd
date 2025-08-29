<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>User Registration - Step 2</title>
</head>
<body>
<?php include 'header.php'; ?>
<h1>User Registration - Step 2</h1>
<form action="register_step2_process.php" method="POST">
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" pattern="[a-zA-Z0-9]{6,13}" required>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" minlength="8" maxlength="12" required>

    <label for="confirm_password">Confirm Password:</label>
    <input type="password" id="confirm_password" name="confirm_password" required>

    <button type="submit">Proceed to Confirmation</button>
</form>
<?php include 'footer.php'; ?>
</body>
</html>
