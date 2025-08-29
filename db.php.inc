<?php
$host = '127.0.0.1';
$dbname = 'web1200609_task_allocator_pro';
$user = 'web1200609_dbuser';
$password = 'wAYvzY*3Df';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
