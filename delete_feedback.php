<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: home.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $conn->real_escape_string($_GET['id']);
    $conn->query("DELETE FROM feedback WHERE id = $id");
    $_SESSION['message'] = "Feedback deleted successfully!";
}

header("Location: admin_dashboard.php");
exit;
?>