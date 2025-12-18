<?php
require 'db.php';

// Check current structure
echo "Checking database structure...<br>";

// Check if ar_content table exists and has correct structure
$result = $conn->query("DESCRIBE ar_content");
$columns = [];
while($row = $result->fetch_assoc()) {
    $columns[$row['Field']] = $row;
}

echo "Current columns in ar_content:<br>";
print_r($columns);

// Fix the structure based on what admin_dashboard expects
$alter_queries = [];

// Check and add missing columns
if (!isset($columns['title'])) {
    $alter_queries[] = "ADD title VARCHAR(255) NOT NULL AFTER id";
}

if (!isset($columns['category'])) {
    $alter_queries[] = "ADD category VARCHAR(100) AFTER description";
}

if (!isset($columns['image_marker'])) {
    $alter_queries[] = "ADD image_marker VARCHAR(500) AFTER category";
}

if (!isset($columns['model_3d'])) {
    $alter_queries[] = "ADD model_3d VARCHAR(500) AFTER image_marker";
}

if (!isset($columns['video'])) {
    $alter_queries[] = "ADD video VARCHAR(500) AFTER model_3d";
}

if (!isset($columns['audio'])) {
    $alter_queries[] = "ADD audio VARCHAR(500) AFTER video";
}

if (!isset($columns['active'])) {
    $alter_queries[] = "ADD active TINYINT DEFAULT 1 AFTER audio";
}

// Execute alter queries
if (!empty($alter_queries)) {
    $sql = "ALTER TABLE ar_content " . implode(", ", $alter_queries);
    if ($conn->query($sql) === TRUE) {
        echo "Database structure updated successfully!<br>";
    } else {
        echo "Error updating database: " . $conn->error . "<br>";
    }
} else {
    echo "Database structure is already correct.<br>";
}

// Update existing data to match new structure
$update_sql = "UPDATE ar_content SET 
               title = COALESCE(title_en, 'Untitled'),
               category = 'historical',
               image_marker = marker_pattern,
               model_3d = model_file,
               active = 1";

if ($conn->query($update_sql) === TRUE) {
    echo "Data migrated successfully!<br>";
} else {
    echo "Error migrating data: " . $conn->error . "<br>";
}

echo "Database fix completed!";
?>