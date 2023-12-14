<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: POST');
header('Content-Type: application/json');

define('INDEX', true);
require 'apicon/dbcon.php';
require 'apicon/base.php';

$postdata = json_decode(file_get_contents("php://input"));

$username = isset($postdata->username) ? htmlspecialchars($postdata->username) : '';
$imageData = isset($postdata->pfp) ? $postdata->pfp : '';

if (empty($username) || empty($imageData)) {
    echo json_encode(['status' => 'fail', 'error' => 'Invalid parameters']);
    exit();
}

$imageData = base64_decode($imageData);

$stmt = $conn->prepare("UPDATE TKusers SET pfp = ? WHERE username = ?");
if(!$stmt->bind_param("ss", $imageData, $username)){
    die('{"error":"Prepared Statement bind failed on bind","errNo":"' . json_encode($conn -> errno) .'","mysqlError":"' . json_encode($conn -> error) .'","status":"fail"}');
}

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'fail', 'error' => $conn->error]);
}

$stmt->close();
$conn->close();
?>
