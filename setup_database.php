<?php
// Database setup script
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS ar_museum";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db("ar_museum");

// Create tables
$sql = "CREATE TABLE IF NOT EXISTS ar_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_en VARCHAR(255) NOT NULL,
    title_ph VARCHAR(255),
    title_zh VARCHAR(255),
    title_jp VARCHAR(255),
    marker_pattern VARCHAR(500) NOT NULL,
    model_file VARCHAR(500),
    scale VARCHAR(50) DEFAULT '0.5 0.5 0.5',
    description_en TEXT,
    description_ph TEXT,
    description_zh TEXT,
    description_jp TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "AR content table created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

$sql = "CREATE TABLE IF NOT EXISTS visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(255) NOT NULL,
    contact VARCHAR(100) NOT NULL,
    school VARCHAR(255),
    visit_date DATE NOT NULL,
    visit_time TIME NOT NULL,
    purpose TEXT NOT NULL,
    unique_id VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Visitors table created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Insert sample AR content
$sql = "INSERT IGNORE INTO ar_content (title_en, title_ph, title_zh, title_jp, marker_pattern, model_file, scale, description_en, description_ph, description_zh, description_jp) VALUES 
('Ancient Sculpture', 'Sinaunang Iskultura', '古代雕塑', '古代彫刻', 'patterns/sculpture-marker.patt', 'ancientSculpture', '0.5 0.5 0.5', 'A beautiful ancient sculpture from the classical period.', 'Isang magandang sinaunang iskultura mula sa klasikal na panahon.', '来自古典时期的美丽古代雕塑。', '古典時代の美しい古代彫刻。'),
('Historical Painting', 'Makasaysayang Larawan', '历史绘画', '歴史的絵画', 'patterns/painting-marker.patt', 'historicalPainting', '0.4 0.4 0.4', 'A masterpiece painting depicting historical events.', 'Isang obra maestrang larawan na naglalarawan ng mga makasaysayang pangyayari.', '描绘历史事件的杰作绘画。', '歴史的な出来事を描いた傑作絵画。'),
('Artifacts Exhibit', 'Eksibit ng Artipakto', '文物展览', '遺物展示', 'patterns/artifact-marker.patt', 'artifactsExhibit', '0.6 0.6 0.6', 'Collection of ancient artifacts from different civilizations.', 'Koleksyon ng mga sinaunang artipakto mula sa iba\\'t ibang sibilisasyon.', '来自不同文明的古代文物收藏。', 'さまざまな文明からの古代遺物のコレクション。')
";

if ($conn->query($sql) === TRUE) {
    echo "Sample data inserted successfully<br>";
} else {
    echo "Error inserting sample data: " . $conn->error . "<br>";
}

echo "Database setup completed!";
$conn->close();
?>