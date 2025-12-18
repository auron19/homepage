<?php
session_start();
require 'db.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: home.php");
    exit;
}

// Create uploads directory if it doesn't exist
$upload_dirs = [
    'markers' => 'uploads/markers/',
    'models' => 'uploads/models/',
    'videos' => 'uploads/videos/',
    'audio' => 'uploads/audio/'
];

foreach ($upload_dirs as $dir) {
    if (!is_dir($dir)) {
        if (!mkdir($dir, 0777, true)) {
            die("Failed to create directory: $dir");
        }
    }
}

// ⭐⭐ FIXED: Use your actual server URL ⭐⭐
// Palitan mo 'yourserver.com' ng actual domain mo kung meron
// Kung wala, gamitin ang local path muna for testing
$server_base_url = "http://" . $_SERVER['HTTP_HOST'] . "/MUSEUM_SYSTEM/";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $category = $_POST['category'] ?? '';
    
    if (empty($title) || empty($category)) {
        $_SESSION['error'] = "Title and Category are required!";
        header("Location: admin_dashboard.php");
        exit;
    }
    
    // File upload handling
    $uploaded_files = [
        'image_marker' => NULL,
        'model_3d' => NULL,
        'video' => NULL,
        'audio' => NULL
    ];
    $errors = [];
    
    // Upload image marker
    if (isset($_FILES['image_marker']) && $_FILES['image_marker']['error'] === UPLOAD_ERR_OK) {
        $marker_file = $_FILES['image_marker'];
        $allowed_image_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (in_array($marker_file['type'], $allowed_image_types)) {
            $marker_ext = strtolower(pathinfo($marker_file['name'], PATHINFO_EXTENSION));
            $marker_filename = 'marker_' . time() . '_' . uniqid() . '.' . $marker_ext;
            
            // ⭐⭐ CHANGED: Use relative path for now ⭐⭐
            $marker_relative_path = $upload_dirs['markers'] . $marker_filename;
            
            if (move_uploaded_file($marker_file['tmp_name'], $marker_relative_path)) {
                // Save relative path muna for testing
                $uploaded_files['image_marker'] = $marker_relative_path;
            } else {
                $errors[] = "Failed to upload image marker - move_uploaded_file failed";
            }
        } else {
            $errors[] = "Invalid image format. Allowed: JPEG, PNG, GIF, WebP";
        }
    } else {
        $errors[] = "Image marker is required or upload error: " . ($_FILES['image_marker']['error'] ?? 'No file');
    }
    
    // Upload 3D model (optional)
    if (isset($_FILES['model_3d']) && $_FILES['model_3d']['error'] === UPLOAD_ERR_OK) {
        $model_file = $_FILES['model_3d'];
        $allowed_extensions = ['glb', 'gltf', 'obj'];
        
        $model_ext = strtolower(pathinfo($model_file['name'], PATHINFO_EXTENSION));
        if (in_array($model_ext, $allowed_extensions)) {
            $model_filename = 'model_' . time() . '_' . uniqid() . '.' . $model_ext;
            
            $model_relative_path = $upload_dirs['models'] . $model_filename;
            
            if (move_uploaded_file($model_file['tmp_name'], $model_relative_path)) {
                $uploaded_files['model_3d'] = $model_relative_path;
            } else {
                $errors[] = "Failed to upload 3D model";
            }
        } else {
            $errors[] = "Invalid 3D model format. Allowed: GLB, GLTF, OBJ";
        }
    }
    
    // Insert into database
    if (empty($errors)) {
        $image_marker = $uploaded_files['image_marker'];
        $model_3d = $uploaded_files['model_3d'] ?? NULL;
        $video = $uploaded_files['video'] ?? NULL;
        $audio = $uploaded_files['audio'] ?? NULL;
        
        $stmt = $conn->prepare("INSERT INTO ar_content (title, description, category, image_marker, model_3d, video, audio) VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        if ($stmt) {
            $stmt->bind_param("sssssss", 
                $title, 
                $description, 
                $category,
                $image_marker,
                $model_3d,
                $video,
                $audio
            );
            
            if ($stmt->execute()) {
                $_SESSION['message'] = "AR content uploaded successfully!";
            } else {
                $_SESSION['error'] = "Database error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $_SESSION['error'] = "Database prepare error: " . $conn->error;
        }
    } else {
        $_SESSION['error'] = "Upload errors: " . implode(", ", $errors);
    }
    
    header("Location: admin_dashboard.php");
    exit;
}
?>