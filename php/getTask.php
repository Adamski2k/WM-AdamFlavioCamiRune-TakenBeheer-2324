<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Max-Age: 1000');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

define('INDEX', true);
require 'apicon/dbcon.php';
require 'apicon/base.php';

$groep_id = isset($postvars['groep_id']) ? intval($postvars['groep_id']) : 0;

if ($stmt = $conn->prepare("SELECT T.task_id, T.taskname, T.datetime, S.status_id, S.status FROM TKtask T JOIN TKstatus S ON T.status_id=S.status_id  WHERE T.groep_id = ?")) {
    $stmt->bind_param("i", $groep_id);

    if ($stmt->execute()) {
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $response['data'] = getJsonObjFromResult($result);
        } else {
            $response['code'] = 7;
            $response['data'] = "No rows found.";
        }

        $result->free();
    } else {
        $response['code'] = 7;
        $response['data'] = $stmt->error;
    }

    $stmt->close();
} else {
    $response['code'] = 7;
    $response['data'] = "Prepared Statement failed on prepare: " . $conn->error;
}


$conn->close();
deliver_JSONresponse($response);
?>
