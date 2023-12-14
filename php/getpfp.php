<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

define('INDEX', true);
require 'apicon/dbcon.php';
require 'apicon/base.php';

$username = isset($_GET['username']) ? htmlspecialchars($_GET['username']) : '';

if (empty($username)) {
    echo json_encode(['status' => 'fail', 'error' => 'Invalid username']);
    exit();
}

$stmt = $conn->prepare("SELECT pfp FROM TKusers WHERE username = ?");
$stmt->bind_param("s", $username);

if ($stmt->execute()) {
    $stmt->bind_result($profileImage);
    $stmt->fetch();

    if (!empty($profileImage)) {
        echo json_encode(['status' => 'success', 'image' => $profileImage]);
    } else {
        echo json_encode(['status' => 'fail', 'error' => 'Profile image not found']);
    }
} else {
    echo json_encode(['status' => 'fail', 'error' => $conn->error]);
}

$stmt->close();
$conn->close();
?>
