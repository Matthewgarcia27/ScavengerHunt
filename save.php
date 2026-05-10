<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "simple_form";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connection Error</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="menu">
        <div class="game-title">Error</div>
        <h1>Connection failed: ' . $conn->connect_error . '</h1>
        <div class="input-group">
            <button onclick="window.history.back()">Go Back</button>
        </div>
    </div>
</body>
</html>';
    exit();
}

$name = $_POST['name'];
$mobile = $_POST['mobile'];

// Using prepared statements to prevent SQL injection
$stmt = $conn->prepare("INSERT INTO users (name, mobile) VALUES (?, ?)");
$stmt->bind_param("ss", $name, $mobile);

echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submission Status</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="menu">
        <div class="game-title">Status</div>';

if ($stmt->execute()) {
    echo '<h1>Saved successfully!</h1>';
} else {
    echo '<h1>Error: ' . $stmt->error . '</h1>';
}

$stmt->close();

echo '    <div class="input-group">
        <button onclick="window.history.back()">Go Back</button>
        <button onclick="window.location.href=\'index.html\'">Home</button>
    </div>
    </div>
</body>
</html>';

$conn->close();
?>