<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userData = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

    $_SESSION['registration'] = $userData;

    header('Location: register_step2.php');
    exit();
} else {
    echo "Invalid request.";
}
?>
