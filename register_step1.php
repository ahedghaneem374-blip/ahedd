<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>User Registration - Step 1</title>
</head>
<body>
<?php include 'header.php'; ?>
<h1>User Registration - Step 1</h1>
<form action="register_step1_process.php" method="POST">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" required>

    <label for="address_flat_no">Flat/House No:</label>
    <input type="text" id="address_flat_no" name="address_flat_no" required>

    <label for="address_street">Street:</label>
    <input type="text" id="address_street" name="address_street" required>

    <label for="address_city">City:</label>
    <input type="text" id="address_city" name="address_city" required>

    <label for="address_country">Country:</label>
    <input type="text" id="address_country" name="address_country" required>

    <label for="dob">Date of Birth:</label>
    <input type="date" id="dob" name="dob" required>

    <label for="id_number">ID Number:</label>
    <input type="text" id="id_number" name="id_number" required>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>

    <label for="telephone">Telephone:</label>
    <input type="text" id="telephone" name="telephone" required>

    <label for="role">Role:</label>
    <select id="role" name="role" required>
        <option value="Manager">Manager</option>
        <option value="Project Leader">Project Leader</option>
        <option value="Team Member">Team Member</option>
    </select>

    <label for="qualification">Qualification:</label>
    <input type="text" id="qualification" name="qualification" required>

    <label for="skills">Skills:</label>
    <textarea id="skills" name="skills" required></textarea>

    <button type="submit">Proceed</button>
</form>
<?php include 'footer.php'; ?>
</body>
</html>
