<?php
session_start();
require 'db.php.inc';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $password == $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['username'];

            switch ($user['role']) {
                case 'Manager':
                    header('Location: manager_dashboard.php');
                    break;
                case 'Project Leader':
                    header('Location: leader_dashboard.php');
                    break;
                case 'Team Member':
                    header('Location: member_dashboard.php');
                    break;
            }
            exit();
        } else {
            echo "Invalid username or password.";
        }
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
?>
