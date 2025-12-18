<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: home.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Get file paths before deleting
    $result = $conn->query("SELECT image_marker, model_3d, video, audio FROM ar_content WHERE id = $id");
    if ($result && $row = $result->fetch_assoc()) {
        // Delete files from server
        $files_to_delete = [
            $row['image_marker'],
            $row['model_3d'], 
            $row['video'],
            $row['audio']
        ];
        
        foreach ($files_to_delete as $file) {
            if ($file && file_exists($file)) {
                unlink($file);
            }
        }
    }
    
    // Delete from database
    if ($conn->query("DELETE FROM ar_content WHERE id = $id")) {
        $_SESSION['message'] = "Content deleted successfully!";
    } else {
        $_SESSION['error'] = "Failed to delete content: " . $conn->error;
    }
}

header("Location: admin_dashboard.php");
exit;
?>