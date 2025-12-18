<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: home.php");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title_en = $_POST['title_en'];
    $title_ph = $_POST['title_ph'];
    $title_zh = $_POST['title_zh'];
    $title_jp = $_POST['title_jp'];
    $marker_pattern = $_POST['marker_pattern'];
    $model_file = $_POST['model_file'];
    $scale = $_POST['scale'];
    $description_en = $_POST['description_en'];
    $description_ph = $_POST['description_ph'];
    $description_zh = $_POST['description_zh'];
    $description_jp = $_POST['description_jp'];
    
    $stmt = $conn->prepare("INSERT INTO ar_content (title_en, title_ph, title_zh, title_jp, marker_pattern, model_file, scale, description_en, description_ph, description_zh, description_jp) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssss", $title_en, $title_ph, $title_zh, $title_jp, $marker_pattern, $model_file, $scale, $description_en, $description_ph, $description_zh, $description_jp);
    
    if ($stmt->execute()) {
        $message = "Content added successfully!";
    } else {
        $message = "Error adding content: " . $conn->error;
    }
}

// Fetch existing content
$result = $conn->query("SELECT * FROM ar_content ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>AR Content Management</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #0a3d2f; color: white; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .form-section, .content-section { background: rgba(255,255,255,0.1); padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        input, textarea, select { width: 100%; padding: 10px; margin: 5px 0; border: 1px solid #09735a; border-radius: 5px; background: #fff; }
        button { background: #00ff66; color: #000; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #09735a; text-align: left; }
        th { background-color: #09735a; }
        .btn-logout { background: #fff; color: #0a3d2f; padding: 10px 15px; border-radius: 8px; text-decoration: none; font-weight: bold; margin-left: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>AR Content Management System</h1>
        <a href="admin_dashboard.php" class="btn-logout">Dashboard</a>
        <a href="admin_logout.php" class="btn-logout">Logout</a>

        <?php if (isset($message)): ?>
            <div style="background: #00ff66; color: #000; padding: 10px; border-radius: 5px; margin: 10px 0;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="form-section">
            <h2>Add New AR Content</h2>
            <form method="POST">
                <h3>Content Titles</h3>
                <input type="text" name="title_en" placeholder="Title (English)" required>
                <input type="text" name="title_ph" placeholder="Title (Filipino)">
                <input type="text" name="title_zh" placeholder="Title (Chinese)">
                <input type="text" name="title_jp" placeholder="Title (Japanese)">

                <h3>AR Configuration</h3>
                <input type="text" name="marker_pattern" placeholder="Marker Pattern URL (e.g., patterns/pattern-marker.patt)" required>
                <input type="text" name="model_file" placeholder="3D Model File (e.g., ancientSculpture, historicalPainting)">
                <input type="text" name="scale" placeholder="Scale (default: 0.5 0.5 0.5)" value="0.5 0.5 0.5">

                <h3>Content Descriptions</h3>
                <textarea name="description_en" placeholder="Description (English)" rows="3"></textarea>
                <textarea name="description_ph" placeholder="Description (Filipino)" rows="3"></textarea>
                <textarea name="description_zh" placeholder="Description (Chinese)" rows="3"></textarea>
                <textarea name="description_jp" placeholder="Description (Japanese)" rows="3"></textarea>

                <button type="submit">Add AR Content</button>
            </form>
        </div>

        <div class="content-section">
            <h2>Existing AR Content</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Title (EN)</th>
                    <th>Marker Pattern</th>
                    <th>3D Model</th>
                    <th>Scale</th>
                    <th>Created</th>
                </tr>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['title_en']); ?></td>
                    <td><?php echo htmlspecialchars($row['marker_pattern']); ?></td>
                    <td><?php echo htmlspecialchars($row['model_file']); ?></td>
                    <td><?php echo htmlspecialchars($row['scale']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>