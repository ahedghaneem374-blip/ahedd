<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        die("Passwords do not match!");
    }

    $_SESSION['registration']['username'] = $username;
    $_SESSION['registration']['password'] = password_hash($password, PASSWORD_BCRYPT);

    header('Location: register_confirm.php');
    exit();
} else {
    echo "Invalid request.";
}
?>
