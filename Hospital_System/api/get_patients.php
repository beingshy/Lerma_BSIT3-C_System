<?php
header('Content-Type: application/json');

include "../db.php";

$result = $conn->query("SELECT * FROM patients ORDER BY id ASC");

$patients = array();

while($row = $result->fetch_assoc()){
    $patients[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $patients
], JSON_PRETTY_PRINT);
// test commit update
?>