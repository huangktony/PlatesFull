<?php
require_once 'include-config.php'; // your DB connection

$postalCode = trim($_POST['postal_code'] ?? '');

$response = ['supported' => false];

if (preg_match('/^\d{5}$/', $postalCode)) {
  $stmt = $mysqli->prepare(
    "SELECT postalcodeID FROM sm_postal_code 
     WHERE postalcodeName = ? AND postalcodeFlag = 1 
     LIMIT 1"
  );
  $stmt->bind_param("s", $postalCode);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows > 0) {
    $response['supported'] = true;
  }

  $stmt->close();
}

echo json_encode($response);

