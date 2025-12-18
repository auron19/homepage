<?php
require 'config.php';

if ($_POST['register']) {
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $school = $conn->real_escape_string($_POST['school']);
    $purpose = $conn->real_escape_string($_POST['purpose']);
    $visit_date = $conn->real_escape_string($_POST['visit_date']);
    
    // Generate unique ID
    $unique_id = "VIS" . date('Ymd') . rand(1000, 9999);
    
    // Save to database
    $sql = "INSERT INTO visitors (fullname, contact, school, purpose, visit_date, unique_id) 
            VALUES ('$fullname', '$contact', '$school', '$purpose', '$visit_date', '$unique_id')";
    
    if ($conn->query($sql)) {
        // Generate QR code data
        $qr_data = json_encode([
            'unique_id' => $unique_id,
            'fullname' => $fullname,
            'contact' => $contact,
            'school' => $school
        ]);
        
        // Generate QR code (using QR code library)
        include 'phpqrcode/qrlib.php';
        QRcode::png($qr_data, "qrcodes/$unique_id.png");
        
        echo "<h3>Registration Successful!</h3>";
        echo "<p>Name: $fullname</p>";
        echo "<p>Unique ID: $unique_id</p>";
        echo "<img src='qrcodes/$unique_id.png' alt='QR Code'>";
        echo "<p><a href='register.php'>Register Another</a></p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Visitor Registration</title>
</head>
<body>
    <h2>Visitor Registration</h2>
    <form method="POST">
        <input type="text" name="fullname" placeholder="Full Name" required><br>
        <input type="text" name="contact" placeholder="Contact Number" required><br>
        <input type="text" name="school" placeholder="School/Company" required><br>
        <input type="date" name="visit_date" required><br>
        <textarea name="purpose" placeholder="Purpose of Visit" required></textarea><br>
        <button type="submit" name="register">Generate QR Code</button>
    </form>
</body>
</html>