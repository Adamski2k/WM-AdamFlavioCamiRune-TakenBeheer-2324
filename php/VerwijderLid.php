<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Max-Age: 1000');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

define('INDEX', true);
require 'apicon/dbcon.php';
require 'apicon/base.php';

$postvars = json_decode(file_get_contents("php://input"), true);

$username = htmlentities($postvars['username']);
$groep_id = $postvars['groep_id'];

if (!$stmt = $conn->prepare("DELETE FROM TKGroepUser WHERE username = ? AND groep_id = ?")) {
    die('{"error":"Prepared Statement failed on prepare","errNo":"' . json_encode($conn->errno) .'","mysqlError":"' . json_encode($conn->error) .'","status":"fail"}');
}

if (!$stmt->bind_param("si", $username, $groep_id)) {
    die('{"error":"Prepared Statement bind failed on bind","errNo":"' . json_encode($conn->errno) .'","mysqlError":"' . json_encode($conn->error) .'","status":"fail"}');
}

if (!$stmt->execute()) {
    die('{"error":"Prepared Statement failed on execute","errNo":"' . json_encode($conn->errno) .'","mysqlError":"' . json_encode($conn->error) .'","status":"fail"}');
}

$response['status'] = 'success';
$response['data'] = 'Lid succesvol verwijderd uit de groep.';
$stmt->close();
$conn->close();

deliver_JSONresponse($response);
?>
