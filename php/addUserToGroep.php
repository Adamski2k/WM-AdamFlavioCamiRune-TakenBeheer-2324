<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Max-Age: 1000');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

define ('INDEX', true);
require 'apicon/dbcon.php';
require 'apicon/base.php';

$groep_id = htmlentities($postvars['groep_id']); 
$username = htmlentities($postvars['username']); 

if (!$stmt = $conn->prepare("INSERT INTO TKgroepUser (groep_id, username) VALUES (?, ?)")) {
    die('{"error":"Prepared Statement failed on prepare","errNo":"' . json_encode($conn->errno) . '","mysqlError":"' . json_encode($conn->error) . '","status":"fail"}');
}

if (!$stmt->bind_param("is", $groep_id, $username)) {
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
