<?php
session_start();
require 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

// Fetch user by username
$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {
    // ✅ Set session based on role
    if ($user['role'] === 'admin') {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_dashboard.php");
        exit;
    } elseif ($user['role'] === 'staff') {
        $_SESSION['staff_logged_in'] = true;
        header("Location: log.php");
        exit;
    }
} else {
    // Wrong login
    echo "<script>alert('Invalid username or password'); window.location='home.php';</script>";
}
?>
