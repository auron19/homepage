<?php
// save_feedback.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ar_museum";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $conn->connect_error]);
    exit;
}

// Get JSON data from request
$input = json_decode(file_get_contents('php://input'), true);

// If JSON decode fails, try form data
if (!$input) {
    $input = $_POST;
}

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'No data received']);
    exit;
}

// Get data with fallbacks
$name = isset($input['name']) ? trim($input['name']) : '';
$email = isset($input['email']) ? trim($input['email']) : '';
$rating = isset($input['rating']) ? intval($input['rating']) : 0;
$comment = isset($input['comment']) ? trim($input['comment']) : '';

// Validate input
if (empty($name) || empty($comment) || $rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'message' => 'All fields are required and rating must be between 1-5']);
    exit;
}

// Create feedback table if not exists
$createTable = "CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visitor_name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    rating INT NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (!$conn->query($createTable)) {
    echo json_encode(['success' => false, 'message' => 'Error creating table: ' . $conn->error]);
    exit;
}

// Insert into database
$stmt = $conn->prepare("INSERT INTO feedback (visitor_name, email, rating, comment) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssis", $name, $email, $rating, $comment);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Feedback submitted successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error saving feedback: ' . $conn->error]);
}

$stmt->close();
$conn->close();
?>