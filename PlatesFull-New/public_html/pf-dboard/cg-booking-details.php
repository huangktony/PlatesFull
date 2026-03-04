<?php
    include('include-config.php');
    $pageTitle = 'Chef Dashboard - Booking Details';

    $msg = $fmsg = "";
    if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }
    if(isset($_GET['msg']) && $_GET['msg'] == 'statusupdated') { $msg = 'Booking status updated successfully!'; }
    if(isset($_GET['msg']) && $_GET['msg'] == 'chatsent') { $msg = 'Message sent to customer successfully!'; }
    if(isset($_GET['msg']) && $_GET['msg'] == 'slotsuccess') { $msg = 'Booking rescheduled successfully!'; }
    if(isset($_GET['msg']) && $_GET['msg'] == 'paysent') { $msg = 'Payment link generated successfully!'; }
    if(isset($_GET['paycancelmsg']) && $_GET['paycancelmsg'] == 'success') { $msg = 'Payment link Cancelled successfully!'; }

  require_once('../mailchimp/vendor/autoload.php');
    function runCancel($customerFullName,$customerUsername,$reqUniqueID) {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "payment-link-cancellation-booking-number",
                            "template_content" => [
                                ["name" => "FNAME", "content" => $customerFullName],
                                ["name" => "Booking_Number", "content" => $reqUniqueID],
                            ],
                            "message" => [
                                "subject" => "Payment Link Cancellation",
                                "from_email" => MCFROMID,
                                "to" => [
                                    [
                                        "email" => $customerUsername,
                                        "type" => "to"
                                    ]
                                ],
                                "merge_vars" => [
                                    [
                                        "rcpt" => $customerUsername,
                                        "vars" => [
                                            [
                                                "name" => "subject",
                                                "content" => "Payment Link Cancellation"
                                            ],
                                            [
                                                "name" => "FNAME",
                                                "content" => $customerFullName
                                            ],
                                            [
                                                "name" => "Booking_Number",
                                                "content" => $reqUniqueID
                                            ]
                                        ]
                                    ]
                                ],
                            ],
                        ]);
           //echo "<pre>"; print_r($response); 
        }
        catch (Error $e) {
           // echo 'Error: ', $e->getMessage(), "\n"; 
        }
    }


    if(isset($_GET['paycancel'])) {
        $paycancel       = $_GET['paycancel'];
        $reqUniqueID     = $_GET['reqUniqueID'];
        $paycancelupdate = $mysqli->query("UPDATE stripe_transaction SET transactionFlag=0 WHERE orderUniqueID='$reqUniqueID' AND paymentFor='booking'");
        $date            = date('Y-m-d h:i:s');
        $chefID          = $_SESSION['pfd-details']['userID'];
        $trackpayAmount = $_GET['amt'];
        $track = $mysqli->query("INSERT INTO track_payment (trackpayBy, trackpayFor, trackpayBKORUniqueID, trackpayStripeID, trackpayAmount, trackpayAction, trackpayAddedBy, trackpayCreatedDate, trackpayFlag) VALUES ('Chef', 'Booking', '$reqUniqueID' ,'$paycancel', '$trackpayAmount', 'Cancelled' , '$chefID', '$date', '1')");
        if($paycancelupdate == true) {
            $bookingSql       = $mysqli->query("SELECT * FROM booking_request WHERE reqFlag=1 AND reqUniqueID LIKE '$reqUniqueID'");
            $bookingRow       = mysqli_fetch_array($bookingSql);
            $reqID            = $bookingRow['reqID']; 
            $reqUniqueID      = $bookingRow['reqUniqueID'];
            $customerID       = $bookingRow['customerID'];
            $customerSql      = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
            $customerRow      = mysqli_fetch_array($customerSql);
            $customerUsername = $customerRow['customerUsername'];
            $customerFullName = $customerRow['customerFirstName'].' '.$customerRow['customerLastName'];
           
            $splitSql  = $mysqli->query("SELECT * FROM split_payment WHERE splitFlag=1 AND bookingUniqueID LIKE '$reqUniqueID'");
            $splitCount = mysqli_num_rows($splitSql); 
            if($splitCount > 0) {
                 while($splitTransRow = mysqli_fetch_array($splitSql)) {
                    $customerFullName = $splitTransRow['splitName'];
                    $customerUsername = $splitTransRow['splitEmail'];
                    runCancel($customerFullName,$customerUsername,$reqUniqueID);
                    // include('mc-payment-link-cancellation-booking-number.php');
                }
            }
            if($splitCount == 0) {
                include('mc-payment-link-cancellation-booking-number.php');
            }
            
            header("location:cg-booking-details.php?brequid=$reqUniqueID&paycancelmsg=success"); exit;
        }
        if($paycancelupdate == false) {
            header("location:cg-booking-details.php?brequid=$reqUniqueID&msg=failed"); exit;
        } 
    }

    if(isset($_POST['statusSubmit'])) {
        $reqChefStatus   = $_POST['reqChefStatus'];
        $reqOtherDetails = $_POST['reqOtherDetails']; 
        $reqOtherDetails = str_replace('"','\"',$reqOtherDetails);
        $reqOtherDetails = str_replace("'","\'",$reqOtherDetails); 
        $reqOtherDetails = htmlspecialchars("$reqOtherDetails", ENT_QUOTES);
        
        $reqUniqueID  = $_POST['reqUniqueID']; 
        $statusupdate = $mysqli->query("UPDATE booking_request SET reqChefStatus='$reqChefStatus', reqOtherDetails='$reqOtherDetails' WHERE reqUniqueID LIKE '$reqUniqueID'");

        $date  = date('Y-m-d h:i:s');
        $track = $mysqli->query("INSERT INTO booking_status_track (statusupdateBookingID, statusupdateStatus, statusupdateBy, statusupdateDate) VALUES ('$reqUniqueID', '$reqChefStatus', 'Chef', '$date')");

        if($statusupdate == true) {
            $bookingSql       = $mysqli->query("SELECT * FROM booking_request WHERE reqUniqueID LIKE '$reqUniqueID'");
            $bookingRow       = mysqli_fetch_array($bookingSql);
            $reqUniqueID      = $bookingRow['reqUniqueID'];
            $customerID       = $bookingRow['customerID'];
            $customerSql      = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
            $customerRow      = mysqli_fetch_array($customerSql);
            $customerUsername = $customerRow['customerUsername'];
            $customerFullName = $customerRow['customerFirstName'].' '.$customerRow['customerLastName'];
            $chefID           = $bookingRow['chefID'];
            $chefSql          = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
            $chefRow          = mysqli_fetch_array($chefSql);
            $chefUsername     = $chefRow['chefUsername'];
            $chefFirstName    = $chefRow['chefFirstName'];

            $emailBody = "<html>
            <head>
                <style>
                    body { font-family: Arial, Helvetica, sans-serif;}
                    .formbor { border: 3px solid #f1f1f1; font-family: Arial; }
                    .container { padding: 20px 20px; }
                    table {
                        border-collapse: collapse;
                        border-spacing: 0;
                        width: 100%;
                        border: 1px solid #001D4C;
                        padding: 20px 20px 20px 20px;
                    } 
                    th, td { text-align: center; padding: 16px; }
                    tr:nth-child(even) { background-color: #f2f2f2; }
                </style>
            </head>
            <body>
                <div class='formbor'>
                    <div class='container' style='background-color:#f1f1f1;'>
                        <h2 align='center'> Platesfull <br> Connecting chefs & home cooks to consumers </h2>
                    </div>
                    <p>Hi $customerFullName,</p>
                    <p> Your Booking $reqUniqueID was $reqChefStatus by Chef $chefFirstName</p>
                    <p>Response Message : $reqOtherDetails</p>
                </div>
            </body>
        </html>";
            $from       = "Platesfull <webmaster@platesfull.com>";
            $to         = $customerUsername;
            $subject    = "Booking $reqUniqueID was $reqChefStatus - Platesfull";
            $headers    = "MIME-Version: 1.0" . "\r\n";
            $headers    .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers    .= 'From: Platesfull <webmaster@platesfull.com>' . "\r\n";
            $headers    .= 'Cc: info@platesfull.com' . "\r\n";
            // mail($to, $subject, $emailBody, $headers);
            include('mc-update-to-your-booking-booking-number.php');

            header("location:cg-booking-details.php?brequid=$reqUniqueID&msg=statusupdated"); exit;
        }
        if($chatInsert == false) {
            header("location:cg-booking-details.php?brequid=$reqUniqueID&msg=failed"); exit;
        }
    }
    
    if(isset($_POST['msgSubmit'])) {
        $chatReqID        = $_POST['reqID'];
        $chatReqUniqueID  = $_POST['reqUniqueID']; 
        $chatChefID       = $_POST['chefID'];
        $chatCustomerID   = $_POST['customerID'];
        $chatAddedBy      = 'Chef';
        $chatMessage      = trim($_POST['chatMessage']);
        $chatMessage        = str_replace('"','\"',$chatMessage);
        $chatMessage        = str_replace("'","\'",$chatMessage);
        // $chatMessage        = htmlspecialchars("$chatMessage", ENT_QUOTES);
    
        $chatOtherDetails = ''; 
        $chatActiveStatus = 'Active';
        $chatCreatedDate  = date("Y-m-d H:i:s");
        $chatModifiedDate = date("Y-m-d H:i:s");
        $chatStatus       = 1;
        $chatFlag         = 1;
        $chatInsert  = $mysqli->query("INSERT INTO booking_chat (chatReqID, chatReqUniqueID, chatChefID, chatCustomerID, chatAddedBy, chatMessage, chatOtherDetails, chatActiveStatus, chatCreatedDate, chatModifiedDate, chatStatus, chatFlag) VALUES ('$chatReqID', '$chatReqUniqueID', '$chatChefID', '$chatCustomerID', '$chatAddedBy', '$chatMessage', '$chatOtherDetails', '$chatActiveStatus', '$chatCreatedDate', '$chatModifiedDate', '$chatStatus', '$chatFlag')");
        if($chatInsert == true) {

    $customerID             = $chatCustomerID;
    $customerSql            = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
    $customerRow            = mysqli_fetch_array($customerSql);
    $customerUsername       = $customerRow['customerUsername'];
    $customerFullName      = $customerRow['customerFirstName'].' '.$customerRow['customerLastName'];
    $chefID                 = $chatChefID;
    $chefSql                = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
    $chefRow                = mysqli_fetch_array($chefSql);
    $chefUsername           = $chefRow['chefUsername'];
    $chefFirstName          = $chefRow['chefFirstName'];

            $emailBody = "<html>
            <head>
                <style>
                    body { font-family: Arial, Helvetica, sans-serif;}
                    .formbor { border: 3px solid #f1f1f1; font-family: Arial; }
                    .container { padding: 20px 20px; }
                    table {
                        border-collapse: collapse;
                        border-spacing: 0;
                        width: 100%;
                        border: 1px solid #001D4C;
                        padding: 20px 20px 20px 20px;
                    } 
                    th, td { text-align: center; padding: 16px; }
                    tr:nth-child(even) { background-color: #f2f2f2; }
                </style>
            </head>
            <body>
                <div class='formbor'>
                    <div class='container' style='background-color:#f1f1f1;'>
                        <h2 align='center'> Platesfull <br> Connecting chefs & home cooks to consumers </h2>
                    </div>
                    <p>Hi $customerFullName,</p>
                    <p> New Message from Chef $chefFirstName for Booking ID #$chatReqUniqueID</p>
                    <p>$chatMessage</p>
                </div>
            </body>
        </html>";
            $from       = "Platesfull <webmaster@platesfull.com>";
            $to         = $customerUsername; 
            $subject    = "New Message from Chef $chefFirstName (#$chatReqUniqueID) - Platesfull";
            $headers    = "MIME-Version: 1.0" . "\r\n";
            $headers    .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers    .= 'From: Platesfull <webmaster@platesfull.com>' . "\r\n";
            $headers    .= 'Cc: info@platesfull.com' . "\r\n";
            // mail($to, $subject, $emailBody, $headers);
            include('mc-message-from-platesfull.php');

            header("location:cg-booking-details.php?brequid=$chatReqUniqueID&msg=chatsent"); exit;
        }
        if($chatInsert == false) {
            header("location:cg-booking-details.php?brequid=$chatReqUniqueID&msg=failed"); exit;
        }
    }


      if(isset($_POST['slotSubmit'])) {
        //echo "<pre>"; print_r($_POST); exit;
        $slotDate   = $_POST['slotDate']; 
        $slotTime   = $_POST['slotTime']; 
        $reqID      = $_POST['reqID']; 
        $brequid    = $_POST['reqUniqueID']; 
        $updateSlot = $mysqli->query("UPDATE booking_request SET reqEventDates='$slotDate', reqEventTime='$slotTime' WHERE reqID=$reqID");
         
        if($updateSlot == true) {
            header("location:cg-booking-details.php?brequid=$brequid&msg=slotsuccess"); exit;
        }
        if($updateSlot == false) {
            header("location:cg-booking-details.php?brequid=$brequid&msg=failed"); exit;
        }
    }


    if(isset($_POST['imSlotSubmit'])) {
       // echo "<pre>"; print_r($_POST);
        $reqID      = $_POST['reqID']; 
        $brequid    = $_POST['reqUniqueID']; 

        $slotDate   = implode(",",$_POST['idDate']);
        $totalDates = count($_POST['idDate']);
        $slotTime   = '';
        $timeslots  = array();

        for($i=0; $i<$totalDates; $i++){
            $eachDate = $_POST['idDate'][$i];
            $timeslots[$eachDate][] = $_POST['idTime'][$i];
        }
        foreach($timeslots as $timeslotsKey=>$timeslotsVal){
            $timeslotsNew[$timeslotsKey] = implode(",",$timeslotsVal);
        }
       //print_r($timeslotsNew);
        $slotTime = json_encode($timeslotsNew, TRUE);

        $updateSlot = $mysqli->query("UPDATE booking_request SET reqEventDates='$slotDate', reqEventTime='$slotTime' WHERE reqID=$reqID");
         
        if($updateSlot == true) {
            header("location:cg-booking-details.php?brequid=$brequid&msg=slotsuccess"); exit;
        }
        if($updateSlot == false) {
            header("location:cg-booking-details.php?brequid=$brequid&msg=failed"); exit;
        }
    }


    

    
    if(isset($_GET['brequid'])) {
         $chefID      = $_SESSION['pfd-details']['userID'];
         $reqUniqueID = $_GET['brequid'];
         $bookingSql  = $mysqli->query("SELECT * FROM booking_request WHERE reqFlag=1 AND reqUniqueID LIKE '$reqUniqueID' AND chefID='$chefID'");
        $bookingCount = mysqli_num_rows($bookingSql);
        if($bookingCount == 0) {
             header("location:cg-manage-bookings.php?msg=noedit");
        }
        if($bookingCount == 1) {
            $bookingRow           = mysqli_fetch_array($bookingSql);
            $reqID                = $bookingRow['reqID']; 
            $reqUniqueID          = $bookingRow['reqUniqueID'];
            $customerID           = $bookingRow['customerID'];
            $customerSql          = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
            $customerRow          = mysqli_fetch_array($customerSql);
            $customerUsername     = $customerRow['customerUsername'];
            $customerFirstName    = $customerRow['customerFirstName'];
            $customerLastName     = $customerRow['customerLastName'];
            $customerPhone        = $customerRow['customerPhone'];
            $customerAddressline1 = trim($customerRow['customerAddressline1']);
            $customerAddressline2 = trim($customerRow['customerAddressline2']);
            $customerCityName     = trim($customerRow['customerCityName']);
            $customerState        = trim($customerRow['customerState']);
            $stateSql             = $mysqli->query("SELECT * FROM sm_state WHERE stateID='$customerState'");
            $stateRow             = mysqli_fetch_array($stateSql);
            $stateNameVal         = $stateRow['stateName'];

            $customerCountry      = $customerRow['customerCountry'];
            $countrySql           = $mysqli->query("SELECT * FROM sm_country WHERE countryID='$customerCountry' AND countryFlag=1");
            $countryRow           = mysqli_fetch_array($countrySql); 
            $countryName          = $countryRow['countryName'];

            $customerCity         = $customerRow['customerPincode'];
            $pincodeSql1          = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$customerCity'");
            $pincodeRow1          = mysqli_fetch_array($pincodeSql1); 
            $customerpincodeName1 = $pincodeRow1['postalcodeName'];

              $fullAddress = '';
           $fullAddress .= $customerAddressline1.'<br>';
          if($customerAddressline2 != '') { $fullAddress .= $customerAddressline2.'<br>'; }
           $fullAddress .= $customerCityName.'- '.$customerpincodeName1.'<br>';
           $fullAddress .= $stateNameVal.'<br>';
           $fullAddress .= $countryName.'<br>';
           // $fullAddress .= $customerpincodeName1;
    
                $chefID                 = $bookingRow['chefID'];
                $chefSql                = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
                $chefRow                = mysqli_fetch_array($chefSql);
                $chefUniqueID           = $chefRow['chefUniqueID'];
                $chefUsername           = $chefRow['chefUsername'];
                $chefFirstName          = $chefRow['chefFirstName'];
                $chefFirstNameUrl       = str_replace(' ', '-', strtolower($chefFirstName));
                $chefLastName           = $chefRow['chefLastName'];
                $chefGender             = $chefRow['chefGender'];
                $chefEmail              = $chefRow['chefEmail'];
                $chefPhone              = $chefRow['chefPhone'];
    
                $reqEventExperience  = $bookingRow['reqEventExperience'];
                $reqEventType        = $bookingRow['reqEventType'];
                $reqEventMenuID      = $bookingRow['reqEventMenuID'];
                $reqEventMenuDetails = $bookingRow['reqEventMenuDetails']; 
                
                $reqEventLocation    = $bookingRow['reqEventLocation'];
                $pincodeSql          = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$reqEventLocation' AND postalcodeFlag=1");
                $pincodeRow          = mysqli_fetch_array($pincodeSql); 
                $pincodeName         = $pincodeRow['postalcodeName'];
                $postalcodeArea      = $pincodeRow['postalcodeArea'];

                  $reqEventAddressline1 = trim($bookingRow['reqEventAddressline1']);
           $reqEventAddressline2 = trim($bookingRow['reqEventAddressline2']);
           $reqEventCityName         = trim($bookingRow['reqEventCityName']);
           $reqEventState        = trim($bookingRow['reqEventState']);
           $eventstateSql        = $mysqli->query("SELECT * FROM sm_state WHERE stateID=$reqEventState");
           $eventstateRow        = mysqli_fetch_array($eventstateSql);
           $eventstateNameVal    = $eventstateRow['stateName'];
            $reqEventAddress      = '';
        $reqEventAddress      .= $reqEventAddressline1.'<br>';
        $reqEventAddress      .= $reqEventAddressline2.'<br>';
        $reqEventAddress      .= $reqEventCityName.' - '.$pincodeName.'<br>';
        $reqEventAddress      .= $eventstateNameVal;
                
                $reqEventDates       = $bookingRow['reqEventDates'];
                
                 $reqEventTimeShow = '';

                 $slotDateOld = $bookingRow['reqEventDates'];
                 $slotTimeOld = $bookingRow['reqEventTime'];
                 $reqEventHours = $bookingRow['reqEventHours'];

                if($reqEventType != 'Individual Menu') { 
                    $reqEventTime           = $bookingRow['reqEventTime'];
                    $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$reqEventTime'");
                    $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
                    $reqEventTimeShow       = $reqEventDates.' : '.substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4); 
                    $firstTime = substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4);
                }

                $firstTimeArr = array();
                if($reqEventType == 'Individual Menu') { 
                    $reqEventTimeArr = json_decode($bookingRow['reqEventTime'], TRUE);
                    foreach($reqEventTimeArr as $reqEventTimeK=>$reqEventTimeV){
                        $timeExp = explode(",", $reqEventTimeV);
                        $reqEventTimeShowArr = array();
                        foreach($timeExp as $timeExpVal) {
                            $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$timeExpVal'");
                            $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
                            $reqEventTimeShowArr[]  = substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4); //$preferredtimeofworkRow['preferredtimeofworkName'];
                            $firstTimeArr[] = substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4);
                        } 
                        $slotDateValDay  = strtotime($reqEventTimeK);
                        $slotDateValDay  = date('l', $slotDateValDay);
                        // $reqEventTimeShow .= $slotDateValDay.' ('.$reqEventTimeK.') : '.implode(', ',$reqEventTimeShowArr).'<br>'; 
                        $reqEventTimeShow .= $reqEventTimeK.' : '.implode(', ',$reqEventTimeShowArr).'<br>'; 
                    }
                    $firstTime = $firstTimeArr[0];
                }

                if($reqEventType == 'Individual Menu' || $reqEventType == 'Cooking Class') {
                    $reqEventActualDuration = $bookingRow['reqEventActualDuration'];
                    $startTime = date('h:i a', strtotime($firstTime)); //$firstTime;
                    $endTime = date('h:i a', strtotime($startTime. ' + '.$reqEventActualDuration.' hours'));
                }
                if($reqEventType == 'Party Menu') {
                    $reqEventActualDuration = $bookingRow['reqEventActualDuration'];
                    $startTime = date('h:i a', strtotime($firstTime)); //$firstTime;
                    $endTime = date('h:i a', strtotime($startTime. ' + '.$reqEventActualDuration.' minutes'));
                } 

                if($reqEventType == 'Mixologist' || $reqEventType == 'Nutritionist/Dietician' || $reqEventType == 'Cooking Help') {
                    $reqEventHours = $bookingRow['reqEventHours'];
                    $startTime = date('h:i a', strtotime($firstTime)); //$firstTime;
                    $endTime = date('h:i a', strtotime($startTime. ' + '.$reqEventHours.' hours'));
                }



                

                $reqEventDays           = $bookingRow['reqEventDays'];
    
                $reqEventGuest          = $bookingRow['reqEventGuest'];
                $reqEventPerPersonCost  = $bookingRow['reqEventPerPersonCost'];
                $reqEventHourlyCharge   = $bookingRow['reqEventHourlyCharge'];
    
                $reqEventEstActual      = $bookingRow['reqEventEstActual'];
                $reqEventEstFrom        = $bookingRow['reqEventEstFrom'];
                $reqEventEstTo          = $bookingRow['reqEventEstTo'];
                $reqEventActualDuration = $bookingRow['reqEventActualDuration'];
                $reqEventDurationFrom   = $bookingRow['reqEventDurationFrom'];
                $reqEventDurationTo     = $bookingRow['reqEventDurationTo'];
                $reqChefStatus          = $bookingRow['reqChefStatus'];
                $reqOtherDetails        = $bookingRow['reqOtherDetails'];
    
                $reqCreatedDate         = $bookingRow['reqCreatedDate'];
                $reqCreatedDate         = date_create($reqCreatedDate); 
                $reqCreatedDate         = date_format($reqCreatedDate, 'd-M-Y h:i A');
    
                $reqModifiedDate        = $bookingRow['reqModifiedDate'];
                $reqStatus              = $bookingRow['reqStatus'];
                $reqFlag                = $bookingRow['reqFlag'];
                

                                $reqDietaryRequirement     = $bookingRow['reqDietaryRequirement'];
            $reqDietaryRequirementAll  = '';
           if($reqDietaryRequirement != "") {
               $reqDietaryRequirementArr = json_decode($reqDietaryRequirement, TRUE);
               $reqDietaryRequirementName = array();
                foreach($reqDietaryRequirementArr as $reqDietaryRequirementArrVal) {
                   $dietreqSql = $mysqli->query("SELECT * FROM sm_dietary_attributes WHERE dietaryattributesID='$reqDietaryRequirementArrVal' AND dietaryattributesFlag=1");
                   $dietreqRow    = mysqli_fetch_array($dietreqSql); 
                   $reqDietaryRequirementName[] = $dietreqRow['dietaryattributesName'];
                } 
               $reqDietaryRequirementAll = implode(", ",$reqDietaryRequirementName);
            }


        $reqKitchenVessels     = $bookingRow['reqKitchenVessels'];
            $reqKitchenVesselsAll  = '';
           if($reqKitchenVessels != "") {
               $reqKitchenVesselsArr = json_decode($reqKitchenVessels, TRUE);
               $reqKitchenVesselsName = array();
                foreach($reqKitchenVesselsArr as $reqKitchenVesselsArrVal) {
                   $kitchenvesselSql = $mysqli->query("SELECT * FROM sm_kitchen_appliances_and_cook WHERE kitchenappliancesandcookwareID='$reqKitchenVesselsArrVal' AND kitchenappliancesandcookwareFlag=1");
                   $kitchenvesselRow    = mysqli_fetch_array($kitchenvesselSql); 
                   $reqKitchenVesselsName[] = $kitchenvesselRow['kitchenappliancesandcookwareName'];
                } 
               $reqKitchenVesselsAll = implode(", ",$reqKitchenVesselsName);
            }


        $reqBurners            = $bookingRow['reqBurners'];
        $reqCustomerNote       = $bookingRow['reqCustomerNote'];
    
            $menuPreferenceArr = $setmenuArr = array(); $menuPreference = '';
            if($reqEventType == 'Cooking Class') { 
                $menuPreference = $reqEventMenuDetails;
            }
            if($reqEventType == 'Individual Menu') { 
                $reqEventMenuDetailsArr = json_decode($reqEventMenuDetails, TRUE);
                $setmenuArr             = $reqEventMenuDetailsArr['setmenu'];
                foreach($setmenuArr as $setmenuArrVal){
                    $menuPreferenceArr[] = $setmenuArrVal['dishname'].' ('.$setmenuArrVal['qty'].')';
                    $idishIDArr[] = $setmenuArrVal['idishid'];
                }
                $menuPreference = implode(',<br>',$menuPreferenceArr);
            } 
            if($reqEventType == 'Party Menu') { 
             $reqEventMenuDetailsArr = json_decode($reqEventMenuDetails,TRUE); 
             $menuPreference         = $reqEventMenuDetailsArr['menudetails'];
             $waitstaff         = $reqEventMenuDetailsArr['waitstaff'];
             $waitstaffamount         = $reqEventMenuDetailsArr['waitstaffamount'];
            }
        }
    }

?>
<!doctype html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact layout-menu-collapsed" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template">

<?php include('include-header.php'); ?>
<style>
    .list-unstyled li span { font-size: 0.9rem; }
    .list-unstyled li span h4 { font-size: 1rem; }
    .list-unstyled li span h5 { font-size: 0.9rem; margin: 10px 0; }
</style>

<body>

    <!-- Chef Dashboard -->
    <section class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            <!-- Sidebar Menu -->
            <?php include('include-cg-sidebar.php'); ?>
            <!-- -->

            <!-- Main Layout -->
            <main class="layout-page">

                <!-- Navbar -->
                <?php include('include-cg-navbar.php'); ?>
                <!-- -->

                <!-- Chef My Account -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                         <?php if($msg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                        <?php echo $msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div><?php } ?>

                        <?php if($fmsg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                        <?php echo $fmsg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div><?php } ?>
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-5">
                                <div class="row">
                                    <div class="col-lg-12 mb-4">
                                        <!-- Booking Details -->
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <h4 class="mb-3">Booking Details</h4>
                                                <small class="card-text text-uppercase">Customer Details</small>
                                                <ul class="list-unstyled mb-4 mt-3">
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-id"></i>
                                                        <span class="fw-bold col-4 mx-2">Booking ID:</span> 
                                                        <span class="col-8"><?php echo $reqUniqueID; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-user"></i>
                                                        <span class="fw-bold col-4 mx-2">Full Name:</span> 
                                                        <span class="col-8"><?php echo $customerFirstName; ?> <?php echo $customerLastName; ?></span>
                                                    </li>
                                                   <?php if ($reqChefStatus == 'Accepted'): ?>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-user"></i>
                                                        <span class="fw-bold col-4 mx-2">Cell#:</span> 
                                                        <span class="col-8">
                                                            <?php echo htmlspecialchars($customerPhone, ENT_QUOTES, 'UTF-8'); ?>
                                                        </span>
                                                    </li>
                                                <?php endif; ?>
                                                     <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-user"></i>
                                                    <span class="fw-bold col-4 mx-2">Address:</span> 
                                                    <span class="col-8"><?php echo $fullAddress; ?></span>
                                                </li>
                                            </ul>
                                            <small class="card-text text-uppercase">Event Details</small>
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-map-pin"></i>
                                                    <span class="fw-bold col-4 mx-2">Location:</span>
                                                    <span class="col-8"><?php echo $pincodeName; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-map-pin"></i>
                                                    <span class="fw-bold col-4 mx-2">Address:</span>
                                                    <span class="col-8"><?php echo $reqEventAddress; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-user"></i>
                                                        <span class="fw-bold col-4 mx-2">Chef Name:</span> 
                                                        <span class="col-8"><a href='<?php echo $pgl_chef_profile; ?>/<?php echo $chefFirstNameUrl; ?>/<?php echo $chefUniqueID; ?>' target="_blank"><?php echo $chefFirstName; ?></a></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-users-group"></i>
                                                        <span class="fw-bold col-4 mx-2">Total Guests:</span>
                                                        <span class="col-8"><?php echo $reqEventGuest; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-calendar-event"></i>
                                                        <span class="fw-bold col-4 mx-2">Event Type:</span>
                                                        <span class="col-8"><?php echo $reqEventType; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-tools-kitchen-2"></i>
                                                        <span class="fw-bold col-4 mx-2">Menu Preference:</span>
                                                        <span class="col-8"><?php if($reqEventType == 'Cooking Class' || $reqEventType == 'Individual Menu' || $reqEventType == 'Party Menu') { echo $menuPreference; } else { echo '-'; } ?></span>
                                                    </li>
                                                    <!-- <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-chef-hat"></i>
                                                        <span class="fw-bold col-4 mx-2">Experience:</span>
                                                        <span class="col-8"><?php echo $reqEventExperience; ?></span>
                                                    </li> -->
                                                    <!-- <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-calendar"></i>
                                                        <span class="fw-bold col-4 mx-2">Date(s) Required:</span>
                                                        <span class="col-8"><?php $reqEventDatesArr = explode(",",$reqEventDates); foreach($reqEventDatesArr as $reqEventDatesArrVal) { echo $reqEventDatesArrVal.'<br>'; } ?></span>
                                                    </li> -->
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-clock"></i>
                                                        <span class="fw-bold col-4 mx-2">Event Date/Time:</span>
                                                        <span class="col-8"><?php echo $reqEventTimeShow; ?></span>
                                                    </li>

                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-clock"></i>
                                                        <span class="fw-bold col-4 mx-2">Start Time:</span>
                                                        <span class="col-8"><?php echo $startTime; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-clock"></i>
                                                        <span class="fw-bold col-4 mx-2">End Time:</span>
                                                        <span class="col-8"><?php echo $endTime; ?></span>
                                                    </li>


                                                    <?php if($reqEventType != 'Individual Menu') { ?>
                                                    <!-- <li class="d-flex align-items-center mb-3" style="display: none;">
                                                        <i class="ti ti-clock"></i>
                                                        <span class="fw-bold col-4 mx-2">Start Time:</span>
                                                        <span class="col-8">
                                                        <?php
                                                        $timeExp = explode('to',$reqEventTimeShow);
                                                        if($reqEventType != 'Cooking Class') { 
                                                            echo date('H:i', strtotime($timeExp[0])); //$timeExp[0]; //$reqEventTime; 
                                                        } 
                                                        if($reqEventType == 'Cooking Class') { 
                                                           echo date('H:i', strtotime($timeExp[0])); //$timeExp[0]; //$reqEventTime; $reqEventTime; // echo '-'; 
                                                        }
                                                        ?> 
                                                        </span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3" style="display: none;">
                                                        <i class="ti ti-clock"></i>
                                                        <span class="fw-bold col-4 mx-2">End Time:</span>
                                                        <span class="col-8">
                                                        <?php  
                                                        if($reqEventType != 'Cooking Class') { 
                                                            $reqEventTime = $timeExp[0];
                                                            if($reqEventType == 'Individual Menu') { 
                                                               echo date('H:i', strtotime($reqEventTime. ' + '.$reqEventDurationTo.' hours'));
                                                            }
                                                            if($reqEventType != 'Individual Menu') { 
                                                               echo date('H:i', strtotime($reqEventTime. ' + '.$reqEventHours.' hours'));
                                                            }
                                                        }
                                                        if($reqEventType == 'Cooking Class') { 
                                                                echo date('H:i', strtotime($reqEventTime. ' + '.$reqEventDurationTo.' hours')); // echo '-'; 
                                                        }
                                                        ?> 
                                                        </span>
                                                    </li> -->
                                                    <?php } ?>

                                                    
                                                </ul>
                                               <small class="card-text text-uppercase">Recommeded Estimates</small>
                                                <ul class="list-unstyled mb-4 mt-3">
                                                    <?php  if($reqEventType == 'Cooking Class' || $reqEventType == 'Individual Menu' || $reqEventType == 'Party Menu') { ?>
                                                    <?php  if($reqEventType == 'Party Menu') { ?>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-coin"></i>
                                                        <span class="fw-bold col-4 mx-2">Cost Per Person:</span>
                                                        <span class="col-8">$<?php echo $reqEventPerPersonCost; ?></span>
                                                    </li>
                                                    <?php } ?>

                                                    
                                                   <?php  if($reqEventType == 'Cooking Class') { ?>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-coin"></i>
                                                        <span class="fw-bold col-4 mx-2">Cost Estimate:</span>
                                                        <span class="col-8">$<?php echo $reqEventEstFrom; ?> to $<?php echo $reqEventEstTo; ?></span>
                                                    </li>
                                                    <?php } ?>

                                                    <?php  if($reqEventType == 'Individual Menu' || $reqEventType == 'Party Menu') { ?>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-coin"></i>
                                                        <span class="fw-bold col-4 mx-2">Cost Estimate:</span>
                                                        <span class="col-8">$<?php echo $reqEventEstActual; ?></span>
                                                    </li>
                                                    <?php } ?>


                                                      <?php  if($reqEventType == 'Party Menu' && $waitstaff == 1 && $waitstaffamount > 0) { ?>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-coin"></i>
                                                    <span class="fw-bold col-4 mx-2">Cooking Assistant Charge:</span>
                                                    <span class="col-8">$<?php echo $waitstaffamount; ?></span>
                                                </li>
                                                <?php } ?>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-clock"></i>
                                                        <span class="fw-bold col-4 mx-2">Duration Estimate:</span>
                                                         <span class="col-8"><?php if($reqEventType == 'Individual Menu' || $reqEventType == 'Cooking Class') { echo $reqEventDurationFrom.' to '.$reqEventDurationTo.' hours'; } else if($reqEventType == 'Party Menu') { echo $reqEventActualDuration.' mins'; } else { echo '-'; } ?></span>
                                                    </li>
                                                    <?php } ?>
                                                 <?php  if($reqEventType != 'Cooking Class' && $reqEventType != 'Individual Menu'&& $reqEventType != 'Party Menu') { ?>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-coin"></i>
                                                        <span class="fw-bold col-4 mx-2">Cost Estimate:</span>
                                                        <span class="col-8">$<?php echo $reqEventEstActual; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-clock"></i>
                                                        <span class="fw-bold col-4 mx-2">Duration :</span>
                                                        <span class="col-8"><?php if($reqEventHours > 6) { echo '6+'; } else if($reqEventHours <= 6) { echo $reqEventHours; } ?> hour(s)</span>
                                                    </li>
                                                <?php } ?>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-calendar"></i>
                                                        <span class="fw-bold col-4 mx-2">Booked on:</span>
                                                        <span class="col-8"><?php echo $reqCreatedDate; ?></span>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!---->
                                    </div>
                                    
                                     <div class="col-lg-12 mb-4">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="chef-details bg-white">
                                                    <small class="card-text text-uppercase">Additional Details</small>
                                                    <ul class="list-unstyled mb-4 mt-3">
                                                        <?php  if($reqEventType == 'Cooking Class' || $reqEventType == 'Individual Menu') { ?>
                                                        <li class="d-flex align-items-center mb-3">
                                                            <i class="ti ti-coin"></i>
                                                            <span class="fw-bold col-4 mx-2">Dietary Requirement:</span>
                                                            <span class="col-8 pe-4"><?php echo $reqDietaryRequirementAll; ?></span>
                                                        </li>
                                                         <?php } ?>
                                                        <li class="d-flex align-items-center mb-3">
                                                            <i class="ti ti-clock"></i>
                                                            <span class="fw-bold col-4 mx-2">Customer Note:</span>
                                                            <span class="col-8 pe-4"><?php echo $reqCustomerNote; ?></span>
                                                        </li>
                                                        <?php  if($reqEventType == 'Cooking Class' || $reqEventType == 'Individual Menu' || $reqEventType == 'Party Menu' || $reqEventType == 'Cooking Help') { ?>
                                                        <li class="d-flex align-items-center mb-3">
                                                            <i class="ti ti-calendar"></i>
                                                            <span class="fw-bold col-4 mx-2">Equipments:</span>
                                                            <span class="col-8 pe-4">No of Burners : <?php echo $reqBurners; ?> <br> 
                                                                <?php echo $reqKitchenVesselsAll; ?> </span>
                                                        </li>
                                                        <?php } ?>
                                                    </ul>

                                            <?php   
                                            $kitchenimgSql   = $mysqli->query("SELECT * FROM booking_request_image WHERE bookingUniqueID='$reqUniqueID' ORDER BY bookingimgID DESC");
                                            $kitchenimgRow   = mysqli_fetch_array($kitchenimgSql);
                                            $kitchenImageArr = json_decode($kitchenimgRow['kitchenImage'], TRUE);
                                            $kitchenImageVal =  $kitchenImageArr[1];

                                            if($kitchenImageVal != '') {
                                            ?>
                                                    <label><b>Kitchen Image</b></label>
                                                    <img class="img-thumbnail my-3" src="<?php echo $orderImagesFolder; ?>/<?php echo $kitchenImageVal; ?>" style="width: 600px;" />
                                                <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <?php  if($reqEventType == 'Cooking Class' || $reqEventType == 'Individual Menu') { ?>
                                    <div class="col-lg-12 mb-4">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="chef-details bg-white">
                                                    <small class="card-text text-uppercase">Ingredients List</small>
                                                    <ul class="list-unstyled mb-4 mt-3">
                                                         <?php   if($reqEventType == 'Cooking Class') { 
                                                     $reqEventMenuID = $bookingRow['reqEventMenuID'];
                                                     $tcmSql         = $mysqli->query("SELECT * FROM three_course_meal WHERE tcmID='$reqEventMenuID'");
                                                     $tcmRow         = mysqli_fetch_array($tcmSql);
                                                     $tcmName        = trim($tcmRow['tcmName']);
                                                     $tcmIngredients = trim($tcmRow['tcmIngredients']);
                                                    ?>
                                                        <!-- ingredient #1-->
                                                        <li class="d-flex align-items-center mb-3">
                                                                        <i class="ti ti-salad"></i>
                                                                        <span class="fw-bold col-4 mx-2">For "<?php echo $tcmName; ?>"</span>
                                                        <span class="col-8 pe-4"><?php if($tcmIngredients != '') { echo htmlspecialchars_decode($tcmIngredients); } if($tcmIngredients == '') { echo 'Not Available'; } ?></span>
                                                        </li>
                                                    <?php } ?>

                                                       <?php   if($reqEventType == 'Individual Menu') { 
                                                                foreach($idishIDArr as $idishIDArrVal){ 
                                                                     $idishSql         = $mysqli->query("SELECT * FROM individual_dish WHERE idishID='$idishIDArrVal'");
                                                                     $idishRow         = mysqli_fetch_array($idishSql);
                                                                     $idishIngredients = trim($idishRow['idishIngredients']);
                                                                     $idishName        = trim($idishRow['idishName']); 
                                                                    ?>
                                                        <!-- ingredient #2-->
                                                         <li class="d-flex align-items-center mb-3">
                                                            <i class="ti ti-salad"></i>
                                                            <span class="fw-bold col-4 mx-2">For "<?php echo $idishName; ?>"</span>
                                                         <span class="col-8 pe-4"><?php if($idishIngredients != '') { echo htmlspecialchars_decode($idishIngredients); } if($idishIngredients == '') { echo 'Not Available'; } ?></span>
                                                        </li>
                                                         <?php } } ?>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>


                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-5">
                                <div class="row">
                                    <div class="col-lg-12 mb-4">
                                        <!-- Booking Status -->
                                        <form id="bookingResponseForm" name="bookingResponseForm" action="cg-booking-details.php" method="POST">
                                        <input  type="hidden" name="reqUniqueID" id="reqUniqueID" value="<?php echo $reqUniqueID;?>" />
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <h4 class="mb-3">Booking Status</h4>
                                                <?php if($reqChefStatus == 'Pending') { ?>
                                                <div class="col-12 mb-3">
                                                    <label class="form-label me-3">Accept Booking</label>
                                                    <div class="form-check form-check-inline mt-3">
                                                      <input class="form-check-input" type="radio" required='required' name="reqChefStatus" id="reqChefStatusAccept" value="Accepted" />
                                                      <label class="form-check-label" for="inlineRadio1">Accept</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                      <input class="form-check-input" type="radio" name="reqChefStatus" id="reqChefStatusDecline" value="Declined" onclick="javascript:document.getElementById('statusSubmit').disabled = false;"/>
                                                      <label class="form-check-label" for="inlineRadio2">Decline</label>
                                                    </div>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Response Message</label>
                                                    <input type="text" class="form-control" id="reqOtherDetails" name="reqOtherDetails" value="" required>
                                                </div>
                                                
                                                <div class="mt-2 d-flex justify-content-end">
                                                    <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                                    <button type="submit" id="statusSubmit" disabled name="statusSubmit" class="btn btn-primary">Submit</button>
                                                </div>
                                            <?php } ?>

                                            <?php if($reqChefStatus != 'Pending') { ?>
                                                 <p class="mb-2"><b>Current Booking Status :</b> <?php echo $reqChefStatus;?></p>
                                                 

                                                <?php $cancelledStatusupdateBy  = $cancelledStatusupdateDate = $cancelledStatusupdateShow = '';
                                                    if($reqChefStatus == 'Cancelled') {
                                                        $cancelledSql = $mysqli->query("SELECT * FROM booking_status_track WHERE statusupdateBookingID='$reqUniqueID' AND statusupdateStatus='Cancelled'");
                                                        $cancelledRow = mysqli_fetch_array($cancelledSql); 
                                                        $cancelledStatusupdateBy  = $cancelledRow['statusupdateBy'];
                                                        $cancelledStatusupdateDate = $cancelledRow['statusupdateDate'];
                                                        $cancelledStatusupdateShow = $cancelledStatusupdateDate.'<br> By '.$cancelledStatusupdateBy;
                                                      ?>
                                                       <p class="mb-2"><b>Cancelled Date :</b> <?php echo $cancelledStatusupdateDate;?></p>
                                                       <p class="mb-2"><b>Cancelled By :</b> <?php echo $cancelledStatusupdateBy;?></p>
                                                     <?php  } ?>

                                                     <p class="mb-2"><b>Response Message :</b> <?php echo $reqOtherDetails;?></p>

                                                 <?php if($reqChefStatus == 'Accepted') { ?>
                                                     <?php $paySql   = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND orderUniqueID LIKE '$reqUniqueID' AND actualOrderID=0");
                                                                $payCount = mysqli_num_rows($paySql); ?>
                                                        <?php if($payCount == 0) { ?>
                                                        <p>Payment : <a class="text-warning" href="cg-generate-payment-link.php?type=booking&brequid=<?php echo $reqUniqueID; ?>">Generate Link</a></p> 
                                                         <?php  } ?>
                                                         <?php  if($payCount > 0) { 
                                                                    $allPaid = true; $anypaid = 0;
                                                                  while($payRow = mysqli_fetch_array($paySql)) {
                                                                      $chefAmount               = $payRow['chefAmount'];
                                                                      $stripTransactionID       = $payRow['stripTransactionID'];
                                                                      $paymentAmount            = $payRow['paymentAmount']; 
                                                                      $chefNotes                = $payRow['chefNotes'];
                                                                      $chefAmountNoSplit        = $payRow['chefAmountNoSplit'];
                                                                      $transactionCreatedDate   = $payRow['transactionCreatedDate'];

                                                                      $transactionPaymentStatus = $payRow['transactionPaymentStatus'];

                                                                     
                                                                       if($payRow['transactionPaymentStatus'] !== 'Success') {
                                                                            $allPaid = false; //break;
                                                                        }
                                                                        if($payRow['transactionPaymentStatus'] === 'Success') {
                                                                            $anypaid = 1;
                                                                        }

                                                                     }
                                                                $transactionPaymentStatus = $allPaid ? 'Paid' : 'Pending';
                                                                
                                                                ?>
                                                     <p class="mb-2"><b>Payment link :</b> created for $<?php echo $chefAmountNoSplit;?> on <?php echo $transactionCreatedDate;?></p> 
                                                     <p class="mb-2"><b>Notes : </b><?php if($chefNotes != '') { echo $chefNotes; } else { echo '-'; } ?></p>
                                                    <p class="mb-2"><b>Payment Status : </b><?php echo $transactionPaymentStatus; ?></p>

                                                     <?php if($anypaid == 0) { ?>
                                                       <p><b>Payment Cancellation:</b> <a class="text-warning" onclick="return confirm('Are you sure you want to cancel this payment?');"  href="cg-booking-details.php?paycancel=<?php echo $stripTransactionID; ?>&reqUniqueID=<?php echo $reqUniqueID; ?>&amt=<?php echo $chefAmountNoSplit; ?>">Click here to Cancel Payment Link</a></p>  
                                                   <?php } ?>


                                                     <?php } ?>


                                                 <?php } ?>

                                                  <?php
                                                      $trackpaySql = $mysqli->query("SELECT * FROM track_payment WHERE trackpayBKORUniqueID='$reqUniqueID' AND trackpayFor='Booking' AND trackpayAction='Cancelled' ORDER BY trackpayID DESC");
                                                       $trackpayCount = mysqli_num_rows($trackpaySql);
                                                      if($trackpayCount > 0) {
                                                          $trackpayRow         = mysqli_fetch_array($trackpaySql); 
                                                          $trackpayBy          = $trackpayRow['trackpayBy'];
                                                          $trackpayAmount      = $trackpayRow['trackpayAmount'];
                                                          $trackpayCreatedDate = $trackpayRow['trackpayCreatedDate'];
                                                          $trackpayCreatedDate = date_create($trackpayCreatedDate); 
                                                          $trackpayCreatedDate = date_format($trackpayCreatedDate, 'd-m-Y h:i A');

                                                        $trackShow = 'Payment link for $'.$trackpayAmount.' was cancelled by '.$trackpayBy.' on '.$trackpayCreatedDate;

                                                     ?>
                                                      <p class="mb-2"><?php echo $trackShow; ?></p>
                                                  <?php } ?>
                                                  

                                            <?php } ?>
                                            </div>
                                        </div>
                                        </form>
                                        <!---->
                                        
                                        <!-- booking accept modal -->
                                        <div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="bookingModalLabel">Booking Terms & Conditions</h5>
                                                        <button type="button" onclick="javascript:document.getElementById('statusSubmit').disabled = true;"  class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <h6 class="mb-3">Before you accept this booking, please review and acknowledge the following:</h6>
                                                        <p class="mb-3">By proceeding, you agree not to engage or solicit with this client outside of the Platesfull platform for services initiated through Platesfull. This includes direct bookings, payment transactions, or any service arrangements made independently with the client.</p>
                                                        <p class="mb-3">🔒 <b>Why this matters:</b><br>Platesfull works hard to bring opportunities to our chefs and ensure a safe, trusted experience for both clients and service providers. Circumventing the platform not only undermines that trust but also violates our Terms of Use.</p>
                                                        <p><b>❗ Breach of this policy may lead to:</b></p>
                                                        <p>Immediate removal from the platform.<br>
                                                        Loss of future booking opportunities.<br>
                                                        Potential legal action for violation of service terms.<br>
                                                        By clicking "Accept Booking", you confirm your understanding and agreement to comply with these term.</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" onclick="javascript:document.getElementById('statusSubmit').disabled = true;" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="button" onclick="javascript:document.getElementById('statusSubmit').disabled = false;" data-bs-dismiss="modal" class="btn btn-primary">I accept</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- modal end -->
                                    </div>

                             <?php  $splitSql  = $mysqli->query("SELECT * FROM split_payment WHERE splitFlag=1 AND bookingUniqueID LIKE '$reqUniqueID'");
                                        $splitCount = mysqli_num_rows($splitSql); 
                                        if($splitCount > 0) { ?>
                                   <div class="col-lg-12 mb-4">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="chef-details bg-white">
                                                     <h4 class="mb-3">Split the bill Details</h4>
                                                   
                                            <?php $chefAmountShow = $chefAmountNoSplit = $perMemberShare = '--';  $chefAmount = 0;
                                           
                                            if($reqChefStatus == 'Accepted') { 
                                                $paySql  = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND orderUniqueID LIKE '$reqUniqueID'");
                                                $payCount = mysqli_num_rows($paySql);
                                                if($payCount > 0) { 
                                                      $payRow              = mysqli_fetch_array($paySql);
                                                      $stripeTransactionID = $payRow['stripeTransactionID']; 
                                                      $chefAmountShow      = $payRow['chefAmount']; 
                                                      $chefAmount      = $payRow['chefAmount']; 
                                                        $chefAmountNoSplit = $payRow['chefAmountNoSplit'];
                                                        $chefAmountPerPerson = $payRow['chefAmountPerPerson'];
                                                } 
                                                if($payCount == 0) { 
                                                     $statusShow = '<span class="col-4 text-warning">NA</span>';
                                                } 
                                            } ?>
                                            <p>Total Amount : <b>$<?php echo $chefAmountNoSplit; ?></b></p>
                                             <!-- <p>Per Person Share : <b>$<?php echo $chefAmountPerPerson; ?></b></p> -->
                                            <ul class="list-unstyled mb-4 mt-3">
                                            <?php 
                                                while($splitTransRow = mysqli_fetch_array($splitSql)) {
                                                    $splitPaymentStatus = $splitTransRow['splitPaymentStatus'];
                                                    $payDate           = $splitTransRow['paymentDate'];
                                                    $splitAmount       = $splitTransRow['splitAmount'];
                                                if($splitPaymentStatus == 'Success') { 
                                                    // $statusShow = '<span class="col-4 text-success">Paid on '.$payDate.'</span>';
                                                    $statusShow = '<span class="col-4 text-success">Paid</span>';
                                                }
                                                if($chefAmount > 0 && $splitPaymentStatus == 'Pending') { 
                                                    $statusShow = '<span class="col-4 text-danger">Not Paid</span>';
                                                }
                                                if($chefAmount <= 0 && $splitPaymentStatus == 'Pending') { 
                                                    $statusShow = '<span class="col-4 text-warning">NA</span>';
                                                }
                                            ?>  
                                                  <li class="d-flex align-items-center mb-3">
                                                    <span class="fw-bold col-6" style="min-width: 200px;"> <?php echo $splitTransRow['splitName']; ?> </span>
                                                    <?php echo $statusShow; ?>
                                                </li>
                                            <?php } ?>
                                             
                                            </ul>
                                        </div>
                                    </div>
                                      </div>
                                    </div>
                                <?php } ?>


                                    
                                    <?php if($reqEventType != 'Individual Menu') { ?>
                                    <div class="col-lg-12 mb-4">
                                        <!-- Reschedule Booking -->
                                        <form id="bookingRescheduleForm" name="bookingRescheduleForm" action="cg-booking-details.php" method="POST">
                                            <input  type="hidden" name="reqID" id="reqID" value="<?php echo $reqID;?>" />
                                            <input  type="hidden" name="reqUniqueID" id="reqUniqueID" value="<?php echo $reqUniqueID;?>" />
                                            <div class="card h-100">
                                                <div class="card-body">
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Reschedule Booking to</label>
                                                        <input class="form-control" type="text" name="slotDate" id="flatpickr-date" value="<?php echo $slotDateOld;?>" required />
                                                    </div>
                                                    
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Reschedule Time to</label>
                                                        <select type="text" class="select2 form-select" name="slotTime" id="rescheduledTimeSlot" required>
                                                            <option values=''>Select new time slot</option>
                                                            <?php  $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
                                                                    $fieldID  = $smFieldPrefix.'ID';
                                                                    $fieldName = $smFieldPrefix.'Name';
                                                                    $fieldFlag = $smFieldPrefix.'Flag'; 
                                                                    $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                              while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                                  $smFieldName = substr($erpsmEachTableRow[$fieldName], 0, 4); //$erpsmEachTableRow[$fieldName];
                                                                  $smFieldID = $erpsmEachTableRow[$fieldID];?>  
                                                            <option value="<?php echo $smFieldID; ?>" <?php if($slotTimeOld == $smFieldID) { echo "Selected"; } ?>><?php echo $smFieldName; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                    
                                                    <div class="mt-2 d-flex justify-content-end">
                                                        <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                                        <button type="submit" id="slotSubmit" name="slotSubmit" class="btn btn-primary">Submit</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        <!---->
                                    </div>
                                    <?php } ?>
                                    
                                    <?php if($reqEventType == 'Individual Menu') { ?>
                                    <div class="col-lg-12 mb-4" style="display: block;">
                                        <!-- Reschedule Booking -->
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <h4 class="mb-3">Re-schedule Date or Time</h4>

                                               <form id="imBookingRescheduleForm1" name="imBookingRescheduleForm1" action="cg-booking-details.php" method="POST">
                                               <input  type="hidden" name="reqID" id="reqID" value="<?php echo $reqID;?>" />
                                            <input  type="hidden" name="reqUniqueID" id="reqUniqueID" value="<?php echo $reqUniqueID;?>" />
                                             <div class="row row-cols-auto">
                                                    <!-- <div class="col mb-3">
                                                        <label class="mt-2">Day #1</label>
                                                    </div> -->
                                                <?php
                                                $reqEventTimeArr = json_decode($bookingRow['reqEventTime'], TRUE);
                                                $count = 1;
                                                foreach($reqEventTimeArr as $reqEventTimeK=>$reqEventTimeV) {
                                                    $timeExp = explode(",", $reqEventTimeV);
                                                    $reqEventTimeShowArr = array();
                                                    foreach($timeExp as $timeExpVal) { ?>
                                                    <div class="col-5 mb-3">
                                                        <input class="form-control" type="text" name="idDate[]" id="im-flatpickr-date-<?php echo $count; ?>" value="<?php echo $reqEventTimeK;?>" />
                                                    </div>
                                                    <div class="col mb-3">
                                                        <select type="text" class="select2 form-select" name="idTime[]" id="idTime<?php echo $timeExpVal;?>">
                                                            <?php
                                                                $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
                                                                $fieldID  = $smFieldPrefix.'ID';
                                                                $fieldName = $smFieldPrefix.'Name';
                                                                $fieldFlag = $smFieldPrefix.'Flag'; 
                                                                $a = 1;
                                                                $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                                while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                                    $smFieldName = substr($erpsmEachTableRow[$fieldName], 0, 4);
                                                                    $smFieldID = $erpsmEachTableRow[$fieldID];?>  
                                                            <option value="<?php echo $smFieldID; ?>" <?php if($timeExpVal == $smFieldID) { echo "Selected"; } ?>><?php echo $smFieldName; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                <?php $count++; } } ?>
                                                    <div class="col mb-3">
                                                        <button type="submit" id="imSlotSubmit" name="imSlotSubmit" class="btn btn-primary">Update</button>
                                                    </div>
                                                </div>
                                                </form>
                                                
                                              <!--   <form id="imBookingRescheduleForm2" name="imBookingRescheduleForm2" action="cg-booking-details.php" method="POST">
                                                <div class="row row-cols-auto">
                                                    <div class="col mb-3">
                                                        <label class="mt-2">Day #2</label>
                                                    </div>
                                                    <div class="col-5 mb-3">
                                                        <input class="form-control" type="text" name="imSlotDate2" id="im-flatpickr-date-2" value="<?php echo $slotDateOld;?>" />
                                                    </div>
                                                    <div class="col mb-3">
                                                        <select type="text" class="select2 form-select" name="imSlotTime2" id="imRescheduledTimeSlot2">
                                                            <?php
                                                                $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
                                                                $fieldID  = $smFieldPrefix.'ID';
                                                                $fieldName = $smFieldPrefix.'Name';
                                                                $fieldFlag = $smFieldPrefix.'Flag'; 
                                                                $a = 1;
                                                                $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                                while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                                    $smFieldName = substr($erpsmEachTableRow[$fieldName], 0, 4);
                                                                    $smFieldID = $erpsmEachTableRow[$fieldID];?>  
                                                            <option value="<?php echo $smFieldID; ?>" <?php if($slotTimeOld == $smFieldID) { echo "Selected"; } ?>><?php echo $smFieldName; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                    <div class="col mb-3">
                                                        <button type="submit" id="imSlotSubmit2" name="imSlotSubmit2" class="btn btn-primary">Update</button>
                                                    </div>
                                                </div>
                                                </form> -->
                                                
                                            </div>
                                        </div>
                                        <!---->
                                    </div>
                                    <?php } ?>
                                    
                                    <div class="col-lg-12 mb-4">
                                        <!-- Send Message -->
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <h4>Contact Customer</h4>
                                                 <?php
                                                 $loginhistorySql = $mysqli->query("SELECT * FROM history_login WHERE loginhistoryCustomerID='$customerID' ORDER BY  loginhistoryID DESC");
                                                     $loginhistoryRow    = mysqli_fetch_array($loginhistorySql);
                                                     $loginhistoryAction = trim($loginhistoryRow['loginhistoryAction']); ?>
                                                <small class="card-text">Current Status : 
                                                    <?php if($loginhistoryAction == 'Login') { ?><span class="badge text-bg-warning">Online</span> <?php } ?>
                                                    <?php if($loginhistoryAction == 'Logout') { ?><span class="badge text-bg-secondary">Offline</span><?php } ?>
                                                </small>
                                                
                                                 <form id="directMessageForm" name="directMessageForm" action="cg-booking-details.php" method="POST">
                                                    <input  type="hidden" name="reqID" id="reqID" value="<?php echo $reqID;?>" />
                                                    <input  type="hidden" name="reqUniqueID" id="reqUniqueID" value="<?php echo $reqUniqueID;?>" />
                                                    <input  type="hidden" name="customerID" id="customerID" value="<?php echo $customerID;?>" />
                                                    <input  type="hidden" name="chefID" id="chefID" value="<?php echo $chefID;?>" />
                                                    <div class="row my-3">
                                                        <div class="col-12 mb-3">
                                                            <label class="form-label">Send message to customer:</label>
                                                            <textarea type="text" class="form-control" rows="7" id="chatMessage" name="chatMessage"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="mt-2 d-flex justify-content-end">
                                                        <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                                        <button type="submit" id="msgSubmit" name="msgSubmit" class="btn btn-primary">Send</button>
                                                    </div>
                                                </form>
                                                
                                            </div>
                                        </div>
                                        <!---->
                                    </div>
                                    
                                    <div class="col-lg-12 mb-4" id="chathistoryDiv">
                                        <!-- Message History -->
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <h4>Conversation History</h4>  
                                                <small class="card-text text-uppercase">Past messages</small>
                                                <?php //if($reqID == '5') { echo rand(); } ?>
                                                <ul class="timeline pt-5">
                                            <?php 
                                            $chatSql  = $mysqli->query("SELECT * FROM booking_chat WHERE chatReqID='$reqID' AND chatReqUniqueID='$reqUniqueID' AND chatChefID='$chefID' AND chatCustomerID='$customerID' AND chatFlag=1 ORDER BY chatCreatedDate ASC");
                                            $chatCount = mysqli_num_rows($chatSql);
                                            if($chatCount > 0) {
                                                while($chatRow   = mysqli_fetch_array($chatSql)) {
                                                $chatAddedBy     = $chatRow['chatAddedBy'];
                                                $chatMessage     = htmlspecialchars_decode($chatRow['chatMessage']);
                                                $chatCreatedDate = $chatRow['chatCreatedDate'];
                                                $chatCreatedDate = date_create($chatCreatedDate); 
                                                $chatCreatedDate = date_format($chatCreatedDate, 'd-M-Y h:i A');

                                                if($chatAddedBy == 'Chef') { $chatColor = 'primary'; $nameShow = $chefFirstName.' '.$chefLastName; }
                                                if($chatAddedBy == 'Customer') { $chatColor = 'success'; $nameShow = $customerFirstName.' '.$customerLastName; }
                                                ?>
                                                    <li class="timeline-item pb-4 timeline-item-<?php echo $chatColor; ?> border-left-dashed">
                                                        <span class="timeline-indicator-advanced timeline-indicator-primary">
                                                            <i class="ti ti-send rounded-circle scaleX-n1-rtl"></i>
                                                        </span>
                                                        <div class="timeline-event">
                                                            <div class="timeline-header border-bottom mb-3">
                                                                <h6 class="mb-0">by <?php echo $chatAddedBy; ?> <?php echo $nameShow; ?></h6>
                                                                <small class="text-muted">posted on <?php echo $chatCreatedDate;?></small>
                                                            </div>
                                                            <div class="d-flex justify-content-between flex-wrap mb-2">
                                                                <?php echo $chatMessage;?>
                                                            </div>
                                                        </div>
                                                    </li>
                                                <?php } } ?>
                                                <?php if($chatCount == 0) { ?>
                                                    <li class="timeline-item pb-4 timeline-item-primary border-left-dashed">
                                                        <span class="timeline-indicator-advanced timeline-indicator-primary">
                                                            <i class="ti ti-send rounded-circle scaleX-n1-rtl"></i>
                                                        </span>
                                                        <div class="timeline-event">
                                                            <div class="timeline-header border-bottom mb-3">
                                                                <h6 class="mb-0">No Past messages</h6>
                                                            </div>
                                                            <div class="d-flex justify-content-between flex-wrap mb-2">
                                                                <p></p>
                                                            </div>
                                                        </div>
                                                    </li>
                                                <?php } ?>
                                                </ul>
                                                
                                            </div>
                                        </div>
                                        <!---->
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!---->

                <!-- Footer -->
                <?php include('include-footer.php'); ?>
                <!---->

            </main>
        </div>
        <!---->

    </section>
    <!---->

    <?php include('include-scripts.php'); ?>
    
    <script>
      tinymce.init({
        selector: 'textarea#chatMessage',
        menubar: 'edit view format',
        plugins: 'lists',
        toolbar: 'undo redo | blocks | ' + 'bold italic | alignleft aligncenter ' + 'alignright alignjustify | bullist numlist outdent indent | ' + 'removeformat'
      });
    </script>

    <script type="text/javascript">
        $(document).ready(function () {
            setInterval(function () {
               $('#chathistoryDiv').load(location.href + ' #chathistoryDiv');
            }, 10000);
        });
    </script>
    
    <script>
        $(document).ready(function() {
             $('#reqChefStatusAccept').on('click', function() {
                $('#bookingModal').modal('show');
            });
        });
    </script>
    
    
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        // start one time
        $("#flatpickr-date").flatpickr({
            dateFormat: "Y-m-d",
            minDate: new Date().fp_incr(1),
            maxDate: new Date().fp_incr(300)
        });
        // end one time
        
        // start weekly
        $("#im-flatpickr-date-1").flatpickr({
            dateFormat: "Y-m-d",
            minDate: new Date().fp_incr(1),
            maxDate: new Date().fp_incr(300)
        });
        $("#im-flatpickr-date-2").flatpickr({
            dateFormat: "Y-m-d",
            minDate: new Date().fp_incr(1),
            maxDate: new Date().fp_incr(300)
        });
        $("#im-flatpickr-date-3").flatpickr({
            dateFormat: "Y-m-d",
            minDate: new Date().fp_incr(1),
            maxDate: new Date().fp_incr(300)
        });
        $("#im-flatpickr-date-4").flatpickr({
            dateFormat: "Y-m-d",
            minDate: new Date().fp_incr(1),
            maxDate: new Date().fp_incr(300)
        });
        $("#im-flatpickr-date-5").flatpickr({
            dateFormat: "Y-m-d",
            minDate: new Date().fp_incr(1),
            maxDate: new Date().fp_incr(300)
        });
        $("#im-flatpickr-date-6").flatpickr({
            dateFormat: "Y-m-d",
            minDate: new Date().fp_incr(1),
            maxDate: new Date().fp_incr(300)
        });
        $("#im-flatpickr-date-7").flatpickr({
            dateFormat: "Y-m-d",
            minDate: new Date().fp_incr(1),
            maxDate: new Date().fp_incr(300)
        });
        // end weekly
    </script>
    <!---->

</body>
</html>
