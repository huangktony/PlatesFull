<?php
include('include-config.php'); 

$cityID = intval($_GET['cityID']);

$sql = "
    SELECT DISTINCT EC.exp_id, EC.exp_Name
    FROM sm_experience_partners EP
    INNER JOIN sm_experience_category EC ON EP.exp_id = EC.exp_id
    WHERE EP.citySupported = $cityID
      AND EP.exppartner_status = 1
      AND EP.exppartner_flag = 1
";

$result = $mysqli->query($sql);

$experiences = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $experiences[] = $row;
    }
}

echo json_encode($experiences);
?>
