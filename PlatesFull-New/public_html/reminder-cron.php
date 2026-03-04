<?php
include('include-config.php');

require_once('mailchimp/vendor/autoload.php');
include('mc-reminder-cron.php');

$reminderDate = date('Y-m-d', strtotime('+2 days'));

$dates = [
    date('Y-m-d'), // today
    date('Y-m-d', strtotime('+1 day')), // tomorrow
    date('Y-m-d', strtotime('+2 days')), // day after tomorrow
];
$dateString = "'" . implode("','", $dates) . "'";

$bookingSql = $mysqli->query("SELECT * FROM booking_orders WHERE reqEventDates IN ($dateString) AND reqFlag=1 AND reqMailSent=0 ORDER BY orderID ASC");

	// $bookingSql = $mysqli->query("SELECT * FROM booking_orders WHERE reqEventDates='$reminderDate' AND reqFlag=1 AND reqMailSent=0");
	// $bookingSql = $mysqli->query("SELECT * FROM booking_orders WHERE orderID=28 AND reqMailSent=0");
	while($bookingRow = mysqli_fetch_array($bookingSql)) {
	    
		$orderID           = $bookingRow['orderID'];
		$orderUniqueID     = $bookingRow['orderUniqueID'];
		$reqID             = $bookingRow['reqID'];
		$reqUniqueID       = $bookingRow['reqUniqueID'];

		$customerID        = $bookingRow['customerID'];
		$customerSql       = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
		$customerRow       = mysqli_fetch_array($customerSql);
		$customerUsername  = $customerRow['customerUsername'];
		$customerFirstName = $customerRow['customerFirstName'];
		$customerLastName  = $customerRow['customerLastName'];
		$customerFullName  = $customerRow['customerFirstName'].' '.$customerRow['customerLastName'];
		$customerPhone     = $customerRow['customerPhone'];

		$chefID            = $bookingRow['chefID'];
		$chefSql           = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
		$chefRow           = mysqli_fetch_array($chefSql);
		$chefUniqueID      = $chefRow['chefUniqueID'];
		$chefUsername      = $chefRow['chefUsername'];
		$chefFirstName     = $chefRow['chefFirstName'];
		$chefLastName      = $chefRow['chefLastName'];
		$chefFullName      = $chefRow['chefFirstName'].' '.$chefRow['chefLastName'];
		$chefGender        = $chefRow['chefGender'];
		$chefEmail         = $chefRow['chefEmail'];
		$chefPhone         = $chefRow['chefPhone'];

		$reqEventDates        = $bookingRow['reqEventDates'];
		$reqEventTime         = $bookingRow['reqEventTime'];
        $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$reqEventTime'");
        $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
        $reqEventTimeShow       = $reqEventDates.' : '.substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4);

		
		$reqEventLocation     = $bookingRow['reqEventLocation'];
		$pincodeSql           = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$reqEventLocation'");
		$pincodeRow           = mysqli_fetch_array($pincodeSql); 
		$pincodeName          = $pincodeRow['postalcodeName'];
		$postalcodeArea       = $pincodeRow['postalcodeArea'];

		$reqEventAddressline1 = trim($bookingRow['reqEventAddressline1']);
		$reqEventAddressline2 = trim($bookingRow['reqEventAddressline2']);
		$reqEventCityName     = trim($bookingRow['reqEventCityName']);

		$reqEventState        = trim($bookingRow['reqEventState']);
		$eventstateSql        = $mysqli->query("SELECT * FROM sm_state WHERE stateID=$reqEventState");
		$eventstateRow        = mysqli_fetch_array($eventstateSql);
		$eventstateNameVal    = $eventstateRow['stateName'];

		$reqEventAddress      = '';
		$reqEventAddress      .= $reqEventAddressline1.', ';
		$reqEventAddress      .= $reqEventAddressline2.', ';
		$reqEventAddress      .= $reqEventCityName.' - '.$pincodeName.', ';
		$reqEventAddress      .= $eventstateNameVal;

		$customerStatus = $chefStatus = ''; $currentTime = date('d-M-Y h:i A');

		$runchefFn = runChef($chefUsername,$chefFullName,$orderUniqueID,$customerFullName,$reqEventTimeShow,$reqEventAddress,$customerPhone);

		$runCustomerFn = runCustomer($customerUsername,$customerFullName,$orderUniqueID,$reqEventTimeShow,$reqEventAddress,$chefPhone);

		$logMessage =  "On $currentTime Reminder emails have been triggered to the Chef $chefFullName [$chefUsername - $runchefFn] and Customer $customerFullName [$customerUsername - $runCustomerFn] for $orderID - $orderUniqueID - $reqEventTimeShow". PHP_EOL;

		$logFilePath = __DIR__ . '/reminder-cron-log.txt'; // log file in same directory as script

		file_put_contents($logFilePath, $logMessage, FILE_APPEND);

		$bookingUpdateSql = $mysqli->query("UPDATE booking_orders SET reqMailSent='1' WHERE orderID=$orderID");

	}


?>