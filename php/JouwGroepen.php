<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Max-Age: 1000');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

define ('INDEX', true);
require 'apicon/dbcon.php';
require 'apicon/base.php';

if (!$stmt = $conn->prepare("SELECT g.name, g.groep_id FROM TKgroepUser gu JOIN TKgroep g ON gu.groep_id = g.groep_id WHERE gu.username = ?")) {
    die('{"error":"Prepared Statement failed on prepare","errNo":"' . json_encode($conn -> errno) .'","mysqlError":"' . json_encode($conn -> error) .'","status":"fail"}');
}

if (!$stmt->bind_param("s", htmlentities($postvars['username']))) {
    die('{"error":"Prepared Statement bind failed on bind","errNo":"' . json_encode($conn -> errno) .'","mysqlError":"' . json_encode($conn -> error) .'","status":"fail"}');
}

if (!$stmt->execute()) {
    die('{"error":"Prepared Statement failed on execute","errNo":"' . json_encode($conn -> errno) .'","mysqlError":"' . json_encode($conn -> error) .'","status":"fail"}');
}

$result = $stmt->get_result();
if (!$result) {
    $response['code'] = 7;
    $response['status'] = $api_response_code[$response['code']]['HTTP Response'];
    $response['data'] = $conn->error;
    deliver_response($response);
}

$response['data'] = getJsonObjFromResult($result);
$result->free();
$stmt->close();
$conn->close();
deliver_JSONresponse($response);
?>