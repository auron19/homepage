<?php
require 'db.php';

// Update the ar_content table structure to match what interface.html expects
$sql = "ALTER TABLE ar_content 
        CHANGE title title_en VARCHAR(255) NOT NULL,
        ADD title_ph VARCHAR(255) AFTER title_en,
        ADD title_zh VARCHAR(255) AFTER title_ph,
        ADD title_jp VARCHAR(255) AFTER title_zh,
        CHANGE image_marker marker_pattern VARCHAR(500) NOT NULL,
        CHANGE model_3d model_file VARCHAR(500),
        CHANGE description description_en TEXT,
        ADD description_ph TEXT AFTER description_en,
        ADD description_zh TEXT AFTER description_ph,
        ADD description_jp TEXT AFTER description_zh";

if ($conn->query($sql) === TRUE) {
    echo "Database structure updated successfully!<br>";
} else {
    echo "Error updating database: " . $conn->error . "<br>";
}

// If you want to keep the existing data, update the fields
$update_sql = "UPDATE ar_content SET 
               marker_pattern = image_marker,
               model_file = model_3d,
               description_en = description";

if ($conn->query($update_sql) === TRUE) {
    echo "Data migrated successfully!<br>";
} else {
    echo "Error migrating data: " . $conn->error . "<br>";
}

echo "Database update completed!";
?>