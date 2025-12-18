<?php
require 'db.php';
include 'phpqrcode/qrlib.php'; // 👈 make sure meron kang phpqrcode folder

$fullname   = $_POST['fullname'];
$contact    = $_POST['contact'];
$school     = $_POST['school'];
$visit_date = $_POST['visit_date'];
$visit_time = $_POST['visit_time'];
$purpose    = $_POST['purpose'];

// ✅ Generate unique visitor ID
$dateCode   = date("Ymd");
$randomCode = mt_rand(1000, 9999);
$unique_id  = "VISIT-$dateCode-$randomCode";

// ✅ Save to database
$sql = "INSERT INTO visitors (fullname, contact, school, visit_date, visit_time, purpose, unique_id)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $fullname, $contact, $school, $visit_date, $visit_time, $purpose, $unique_id);
$stmt->execute();

// ✅ Generate QR Code
$qrDir = "qrcodes/";
if (!is_dir($qrDir)) mkdir($qrDir); // create folder if not exists
$qrFile = $qrDir . $unique_id . ".png";

// You can encode JSON or plain text (scanner reads this)
$qrData = json_encode(["unique_id" => $unique_id]);
QRcode::png($qrData, $qrFile, QR_ECLEVEL_L, 6);

// ✅ Show success page
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration Success</title>
<style>
  body {
    background: #0a3d2f;
    color: white;
    font-family: 'Segoe UI', sans-serif;
    text-align: center;
    padding-top: 80px;
  }
  .card {
    background: #fff;
    color: #0a3d2f;
    padding: 30px;
    width: 90%;
    max-width: 400px;
    margin: auto;
    border-radius: 12px;
  }
  img { margin-top: 20px; width: 220px; height: auto; }
  .btn {
    display: inline-block;
    padding: 12px 25px;
    background-color: #0a3d2f;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: background 0.3s;
  }
  .btn:hover { background-color: #09735a; }
</style>
</head>

<div class="card">
  <h2>Thank you, <?php echo htmlspecialchars($fullname); ?>!</h2>
  <p><strong>Visitor ID:</strong> <?php echo $unique_id; ?></p>
  <p>Show this QR Code at the entrance:</p>
  <img src="<?php echo $qrFile; ?>" alt="QR Code">
  <p style="margin-top:15px;">✅ Successfully registered in the system.</p>

  <!-- Buttons -->
  <div style="margin-top:20px; display:flex; flex-direction: column; gap: 12px; align-items: center;">
    <!-- Start button -->
    <a href="https://auron19.github.io/ar_interface/" target="_blank" class="btn" 
       style="padding:12px 30px; width:auto; min-width:150px;">Start</a>

    <!-- Back to Homepage button -->
    <a href="home.php" class="btn" style="padding:12px 30px; width:auto; min-width:150px;">Back to Homepage</a>
  </div>
</div>



