<?php
// registration.php
require 'config.php';

if ($_POST['register']) {
    $fullname = $_POST['fullname'];
    $contact = $_POST['contact'];
    $school = $_POST['school'];
    $purpose = $_POST['purpose'];
    
    // Generate unique ID
    $unique_id = "VIS" . date('Ymd') . rand(1000, 9999);
    
    // Save to database
    $sql = "INSERT INTO visitors (fullname, contact, school, purpose, unique_id) 
            VALUES ('$fullname', '$contact', '$school', '$purpose', '$unique_id')";
    
    if ($conn->query($sql)) {
        // Generate QR code data
        $qr_data = json_encode([
            'unique_id' => $unique_id,
            'fullname' => $fullname,
            'contact' => $contact,
            'school' => $school,
            'purpose' => $purpose
        ]);
        
        // I-display ang QR code at info
        echo "<h3>Registration Successful!</h3>";
        echo "<p><strong>Name:</strong> $fullname</p>";
        echo "<p><strong>Unique ID:</strong> $unique_id</p>";
        echo "<p><strong>QR Data:</strong> $qr_data</p>";
        
        // Instructions for staff
        echo "<div style='background:#e0ffe0; padding:15px; margin:10px 0;'>";
        echo "<h4>📋 Instructions for Staff:</h4>";
        echo "<p>1. I-scan ang QR code ng visitor sa Staff Log Management</p>";
        echo "<p>2. Automatic magdi-display ang info dito</p>";
        echo "<p>3. Makikita sa access logs ang check-in/check-out</p>";
        echo "</div>";
    }
}
?>