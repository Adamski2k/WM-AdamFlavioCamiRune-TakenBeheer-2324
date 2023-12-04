<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Max-Age: 1000');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

define ('INDEX', true);
require 'apicon/dbcon.php';
require 'apicon/base.php';

$postvars = json_decode(file_get_contents("php://input"), true);

if (!$stmt = $conn->prepare("SELECT * FROM TKusers WHERE username = ? AND password = ?")) { // Aangepast 'passwoord' naar 'password'
    die('{"error":"Prepared Statement failed on prepare","errNo":"' . json_encode($conn -> errno) .'","mysqlError":"' . json_encode($conn -> error) .'","status":"fail"}');
}

if(!$stmt -> bind_param("ss", htmlentities($postvars['username']), $postvars['password'])){ // Aangepast 'passwoord' naar 'password'
    die('{"error":"Prepared Statement bind failed on bind","errNo":"' . json_encode($conn -> errno) .'","mysqlError":"' . json_encode($conn -> error) .'","status":"fail"}');
}

if (!$stmt->execute()) {
    die('{"error":"Execute failed","errNo":"' . json_encode($conn -> errno) .'","mysqlError":"' . json_encode($conn -> error) .'","status":"fail"}');
}

$result = $stmt->get_result();
if ($result->num_rows === 1) {
    // Gebruiker is geauthenticeerd
    $userData = $result->fetch_assoc();
    $response = [
        'authenticated' => true,
        'userData' => $userData
    ];
} else {
    // Gebruiker is niet geauthenticeerd
    $response = [
        'authenticated' => false,
        'error' => 'Fout wachtwoord of gebruikersnaam'
    ];
}

$result->free();
$stmt->close();
$conn->close();

header('Content-Type: application/json');
echo json_encode($response);
?>
