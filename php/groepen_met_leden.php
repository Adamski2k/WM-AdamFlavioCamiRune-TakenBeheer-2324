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

// Aangepaste query met de juiste tabelnaam
$query = "SELECT g.groep_id, g.name, GROUP_CONCAT(u.username) AS leden
          FROM TKgroepUser gu
          JOIN TKgroep g ON gu.groep_id = g.groep_id
          LEFT JOIN TKgroepUser gu2 ON g.groep_id = gu2.groep_id
          LEFT JOIN gebruikers u ON gu2.username = u.username
          WHERE gu.username = ?
          GROUP BY g.groep_id, g.name";

if (!$stmt = $conn->prepare($query)) {
    die('{"error":"Prepared Statement failed on prepare","errNo":"' . json_encode($conn->errno) .'","mysqlError":"' . json_encode($conn->error) .'","status":"fail"}');
}

if (!$stmt->bind_param("s", $username)) {
    die('{"error":"Prepared Statement bind failed on bind","errNo":"' . json_encode($conn->errno) .'","mysqlError":"' . json_encode($conn->error) .'","status":"fail"}');
}

if (!$stmt->execute()) {
    die('{"error":"Prepared Statement failed on execute","errNo":"' . json_encode($conn->errno) .'","mysqlError":"' . json_encode($conn->error) .'","status":"fail"}');
}

$result = $stmt->get_result();
if (!$result) {
    $response['code'] = 7;
    $response['status'] = $api_response_code[$response['code']]['HTTP Response'];
    $response['data'] = $conn->error;
    deliver_response($response);
}

$groepen = [];
while($row = $result->fetch_assoc()) {
    $row['leden'] = $row['leden'] ? explode(',', $row['leden']) : []; // Zet de gecombineerde string om in een array, of lege array als er geen leden zijn
    $groepen[] = $row;
}

$response['data'] = $groepen;
$result->free();
$stmt->close();
$conn->close();

deliver_JSONresponse($response);
?>
