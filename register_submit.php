<?php
session_start();
require 'db.php.inc';

if (!isset($_SESSION['registration'])) {
    die("No registration data found. Please start from Step 1.");
}

$userData = $_SESSION['registration'];

try {
    $stmt = $pdo->prepare("
        INSERT INTO users (
            name, address_flat_no, address_street, address_city, address_country,
            dob, id_number, email, telephone, role, qualification, skills, username, password
        ) VALUES (
            :name, :address_flat_no, :address_street, :address_city, :address_country,
            :dob, :id_number, :email, :telephone, :role, :qualification, :skills, :username, :password
        )
    ");

    $stmt->execute([
        ':name' => $userData['name'],
        ':address_flat_no' => $userData['address_flat_no'],
        ':address_street' => $userData['address_street'],
        ':address_city' => $userData['address_city'],
        ':address_country' => $userData['address_country'],
        ':dob' => $userData['dob'],
        ':id_number' => $userData['id_number'],
        ':email' => $userData['email'],
        ':telephone' => $userData['telephone'],
        ':role' => $userData['role'],
        ':qualification' => $userData['qualification'],
        ':skills' => $userData['skills'],
        ':username' => $userData['username'],
        ':password' => $userData['password'],
    ]);

    $userId = $pdo->lastInsertId();

    session_unset();
    session_destroy();

    echo "<h1>Registration Successful</h1>";
    echo "<p>Your User ID is: <strong>{$userId}</strong></p>";
    echo "<p><a href='login.php'>Go to Login Page</a></p>";
} catch (PDOException $e) {
    die("Error during registration: " . $e->getMessage());
}
?>
