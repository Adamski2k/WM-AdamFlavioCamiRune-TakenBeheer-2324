<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Max-Age: 1000');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

define('INDEX', true);
require 'apicon/dbcon.php';
require 'apicon/base.php';

// Assuming $postvars is an associative array containing 'name' and 'username'
if (!$stmt = $conn->prepare("INSERT INTO TKgroep (name) VALUES (?)")) {
    die('{"error":"Prepared Statement failed on prepare","errNo":"' . json_encode($conn->errno) . '","mysqlError":"' . json_encode($conn->error) . '","status":"fail"}');
}

if (!$stmt->bind_param("s", $postvars['name'])) {
    die('{"error":"Prepared Statement bind failed on bind","errNo":"' . json_encode($conn->errno) . '","mysqlError":"' . json_encode($conn->error) . '","status":"fail"}');
}

$stmt->execute();

if ($conn->affected_rows == 0) {
    $stmt->close();
    die('{"error":"Prepared Statement failed on execute: no rows affected","errNo":"' . json_encode($conn->errno) . '","mysqlError":"' . json_encode($conn->error) . '","status":"fail"}');
}

// Retrieve the last inserted ID
$newGroepID = $conn->insert_id;

// Close the first statement
$stmt->close();

// Prepare and execute the second query
if (!$stmt = $conn->prepare("INSERT INTO TKgroepUser (groep_id, username) VALUES (?, ?)")) {
    die('{"error":"Prepared Statement failed on prepare","errNo":"' . json_encode($conn->errno) . '","mysqlError":"' . json_encode($conn->error) . '","status":"fail"}');
}

if (!$stmt->bind_param("ss", $newGroepID, $postvars['username'])) {
    die('{"error":"Prepared Statement bind failed on bind","errNo":"' . json_encode($conn->errno) . '","mysqlError":"' . json_encode($conn->error) . '","status":"fail"}');
}

$stmt->execute();

if ($conn->affected_rows == 0) {
    $stmt->close();
    die('{"error":"Prepared Statement failed on execute: no rows affected","errNo":"' . json_encode($conn->errno) . '","mysqlError":"' . json_encode($conn->error) . '","status":"fail"}');
}

$stmt->close();
die('{"data":"ok","message":"Record added successfully","status":"ok"}');
?>
