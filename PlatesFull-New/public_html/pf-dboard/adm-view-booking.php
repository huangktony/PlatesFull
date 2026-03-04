<?php
    include('include-config.php');
    $pageTitle = 'Admin Dashboard - Booking Details';

$msg = $fmsg = "";
if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }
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
        $track = $mysqli->query("INSERT INTO track_payment (trackpayBy, trackpayFor, trackpayBKORUniqueID, trackpayStripeID, trackpayAmount, trackpayAction, trackpayAddedBy, trackpayCreatedDate, trackpayFlag) VALUES ('Admin', 'Booking', '$reqUniqueID' ,'$paycancel', '$trackpayAmount', 'Cancelled' , '$chefID', '$date', '1')");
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
            header("location:adm-view-booking.php?brequid=$reqUniqueID&paycancelmsg=success"); exit;
        }
        if($paycancelupdate == false) {
            header("location:adm-view-booking.php?brequid=$reqUniqueID&msg=failed"); exit;
        }
    } 

 
    if(isset($_GET['brequid'])) {
        $reqUniqueID    = $_GET['brequid'];
        $bookingSql     = $mysqli->query("SELECT * FROM booking_request WHERE reqFlag=1 AND reqUniqueID LIKE '$reqUniqueID'");
        $bookingCount   = mysqli_num_rows($bookingSql);
        if($bookingCount == 0) {
             header("location:adm-view-booking.php?msg=noedit");
        }
        if($bookingCount == 1) {
                $bookingRow = mysqli_fetch_array($bookingSql);
                $reqID                  = $bookingRow['reqID']; 
                $reqUniqueID            = $bookingRow['reqUniqueID'];
                $customerID             = $bookingRow['customerID'];
                $customerSql            = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
                $customerRow            = mysqli_fetch_array($customerSql);
                $customerUsername       = $customerRow['customerUsername'];
                $customerFirstName      = $customerRow['customerFirstName'];
                $customerLastName       = $customerRow['customerLastName'];
                $customerPhone          = $customerRow['customerPhone'];
                 $customerAddressline1 = trim($customerRow['customerAddressline1']);
           $customerAddressline2 = trim($customerRow['customerAddressline2']);
           $customerCityName     = trim($customerRow['customerCityName']);
           $customerState        = trim($customerRow['customerState']);
           $stateSql     = $mysqli->query("SELECT * FROM sm_state WHERE stateID=$customerState");
           $stateRow     = mysqli_fetch_array($stateSql);
           $stateNameVal = $stateRow['stateName'];

           $customerCountry = $customerRow['customerCountry'];
           $countrySql    = $mysqli->query("SELECT * FROM sm_country WHERE countryID='$customerCountry' AND countryFlag=1");
           $countryRow    = mysqli_fetch_array($countrySql); 
           $countryName   = $countryRow['countryName'];

           $customerCity    = $customerRow['customerPincode'];
           $pincodeSql1      = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$customerCity'");
           $pincodeRow1      = mysqli_fetch_array($pincodeSql1); 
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
                $pincodeName     = $pincodeRow['postalcodeName'];
                $postalcodeArea      = $pincodeRow['postalcodeArea'];

                  $reqEventAddressline1 = trim($bookingRow['reqEventAddressline1']);
           $reqEventAddressline2 = trim($bookingRow['reqEventAddressline2']);
           $reqEventCityName     = trim($bookingRow['reqEventCityName']);
           $reqEventState        = trim($bookingRow['reqEventState']);
           $eventstateSql        = $mysqli->query("SELECT * FROM sm_state WHERE stateID=$reqEventState");
           $eventstateRow        = mysqli_fetch_array($eventstateSql);
           $eventstateNameVal    = $eventstateRow['stateName'];
          $reqEventAddress      = '';
        $reqEventAddress      .= $reqEventAddressline1.'<br>';
        $reqEventAddress      .= $reqEventAddressline2.'<br>';
        $reqEventAddress      .= $reqEventCityName.' - '.$pincodeName.'<br>';
        $reqEventAddress      .= $eventstateNameVal;
    
                $reqEventDates          = $bookingRow['reqEventDates'];
                
                $reqEventTimeShow = '';

                // if($reqEventType != 'Individual Menu') { 
                // $reqEventTime           = $bookingRow['reqEventTime'];
                // $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$reqEventTime'");
                // $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
                // $reqEventTimeShow       = $reqEventDates.' : '.substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4); 
                // }

                
                // if($reqEventType == 'Individual Menu') { 
                //     $reqEventTimeArr = json_decode($bookingRow['reqEventTime'], TRUE);
                //     foreach($reqEventTimeArr as $reqEventTimeK=>$reqEventTimeV){
                //         $timeExp = explode(",", $reqEventTimeV);
                //         $reqEventTimeShowArr = array();
                //         foreach($timeExp as $timeExpVal) {
                //             $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$timeExpVal'");
                //             $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
                //             $reqEventTimeShowArr[]       = substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4); //$preferredtimeofworkRow['preferredtimeofworkName'];
                //         } 
                //         $slotDateValDay  = strtotime($reqEventTimeK);
                //         $slotDateValDay  = date('l', $slotDateValDay);
                //         // $reqEventTimeShow .= $slotDateValDay.' ('.$reqEventTimeK.') : '.implode(', ',$reqEventTimeShowArr).'<br>'; 
                //          $reqEventTimeShow .= $reqEventTimeK.' : '.implode(', ',$reqEventTimeShowArr).'<br>'; 
                //     }
                // }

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
                $reqEventHours = $bookingRow['reqEventHours'];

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

            if($reqEventType == 'Party Menu') { 
             
             $expNames = [];

                    if ($reqEventType === 'Party Menu' && !empty($bookingRow['exp_id_requested'])) {
                    
                        // Convert "2,5,9" → [2,5,9]
                        $expIds = array_filter(
                            explode(',', $bookingRow['exp_id_requested']),
                            'is_numeric'
                        );
                    
                        if (!empty($expIds)) {
                    
                            // ?,?,?
                            $placeholders = implode(',', array_fill(0, count($expIds), '?'));
                    
                            $sql = "SELECT exp_Name 
                                    FROM sm_experience_category 
                                    WHERE exp_id IN ($placeholders)";
                    
                            $stmt = $mysqli->prepare($sql);
                    
                            // Bind params dynamically
                            $types = str_repeat('i', count($expIds));
                            $stmt->bind_param($types, ...$expIds);
                    
                            $stmt->execute();
                            $result = $stmt->get_result();
                    
                            while ($row = $result->fetch_assoc()) {
                                $expNames[] = $row['exp_Name'];
                            }
                    
                            $stmt->close();
                        }
                    }
        }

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

        }
    }

?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="horizontal-menu-template-no-customizer">
    
<?php include('include-header.php'); ?>
<style>
    .list-unstyled li span { font-size: 0.9rem; }
    .list-unstyled li span h3 { font-size: 1rem; }
    .list-unstyled li span h4 { font-size: 1rem; }
    .list-unstyled li span h5 { font-size: 0.9rem; margin: 10px 0; }
</style>

<body>

    <div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
        <div class="layout-container">

            <!-- Navbar -->
           <?php include('include-adm-navbar.php'); ?>
            <!---->

            <!-- Main Layout -->
            <main class="layout-page">
                <div class="content-wrapper">
                
                    <!-- Topbar Menu -->
                   <?php include('include-adm-sidebar.php'); ?>
                    <!---->
                
                    <!-- Admin - View Booking -->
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
                                        <a href="adm-bookings.php"><h6 class="text-warning mb-3"><< back to all bookings</h6></a>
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
                                                        <span class="fw-bold col-4 mx-2">Chef Full Name:</span> 
                                                        <span class="col-8"><a href='<?php echo $pgl_chef_profile; ?>/<?php echo $chefFirstNameUrl; ?>/<?php echo $chefUniqueID; ?>' target="_blank"><?php echo $chefFirstName; ?> <?php echo $chefLastName; ?></a></span>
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
                                                     <?php if($reqEventHours > 0) { ?>
                                                     <!-- <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-clock"></i>
                                                        <span class="fw-bold col-4 mx-2">No. of Hours:</span>
                                                        <span class="col-8"><?php echo $reqEventHours; ?></span>
                                                    </li> -->
                                                    <?php } ?>

                                                   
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
                                                         <span class="col-8"><?php if($reqEventType == 'Individual Menu' || $reqEventType == 'Cooking Class' ) { echo $reqEventDurationFrom.' to '.$reqEventDurationTo.' hours'; } else if($reqEventType == 'Party Menu') { echo $reqEventActualDuration.' mins'; } else { echo '-'; } ?></span>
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
                                                  <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold col-4 mx-2">Additional Experiences</span>
                                                    <span class="col-8"> <?php echo !empty($expNames) ? implode(', ', $expNames) : 'None'; ?></span>
                                                </li>
                                                <?php } ?>
                                                    </ul>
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
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <h4 class="mb-3">Booking Status</h4>
                                               
                                                    <p class="mb-2"><b>Current Booking Status : </b><?php echo $reqChefStatus;?></p>
                                                
                                                <?php $cancelledStatusupdateBy  = $cancelledStatusupdateDate = $cancelledStatusupdateShow = '';
                                                    if($reqChefStatus == 'Cancelled') {
                                                        $cancelledSql = $mysqli->query("SELECT * FROM booking_status_track WHERE statusupdateBookingID='$reqUniqueID' AND statusupdateStatus='Cancelled'");
                                                        $cancelledRow = mysqli_fetch_array($cancelledSql); 
                                                        $cancelledStatusupdateBy  = $cancelledRow['statusupdateBy'];
                                                        $cancelledStatusupdateDate = $cancelledRow['statusupdateDate'];
                                                        $cancelledStatusupdateShow = $cancelledStatusupdateDate.'<br> By '.$cancelledStatusupdateBy;
                                                      ?>
                                                        <p class="mb-2"><b>Cancelled Date : </b><?php echo $cancelledStatusupdateDate;?></p>
                                                        <p class="mb-2"><b>Cancelled By :</b> <?php echo $cancelledStatusupdateBy;?></p>
                                                     <?php  } ?>
                                                
                                                <?php //if($reqChefStatus != 'Pending' || $reqChefStatus != 'Cancelled' || $reqChefStatus != 'Cancelled') { ?>
                                                   
                                               <p class="mb-2"><b>Response Message :</b> <?php echo $reqOtherDetails;?></p>

                                                <?php if($reqChefStatus == 'Accepted') { ?>
                                                     <?php $paySql   = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND orderUniqueID LIKE '$reqUniqueID' AND actualOrderID=0");
                                                                $payCount = mysqli_num_rows($paySql); ?>
                                                        <?php if($payCount == 0) { ?>
                                                        <p>Payment : <a class="text-warning" href="adm-generate-payment-link.php?type=booking&brequid=<?php echo $reqUniqueID; ?>">Generate Link</a></p> 
                                                         <?php  } ?>
                                                         <?php  if($payCount > 0) { 
                                                                    $allPaid = true; $anypaid = 0;
                                                                  while($payRow = mysqli_fetch_array($paySql)) {
                                                                      $chefAmount             = $payRow['chefAmount'];
                                                                      $stripTransactionID     = $payRow['stripTransactionID'];
                                                                      $paymentAmount          = $payRow['paymentAmount']; 
                                                                      $chefNotes              = $payRow['chefNotes'];
                                                                      $chefAmountNoSplit      = $payRow['chefAmountNoSplit'];
                                                                      $transactionCreatedDate = $payRow['transactionCreatedDate'];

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
                                                       <p><b>Payment Cancellation:</b> <a class="text-warning"  onclick="return confirm('Are you sure you want to cancel this payment?');"  href="adm-view-booking.php?paycancel=<?php echo $stripTransactionID; ?>&reqUniqueID=<?php echo $reqUniqueID; ?>&amt=<?php echo $chefAmountNoSplit; ?>">Click here to Cancel Payment Link</a></p>  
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
                                        <!---->
                                    </div>

                                   

                                     <?php  $splitSql  = $mysqli->query("SELECT * FROM split_payment WHERE splitFlag=1 AND bookingUniqueID LIKE '$reqUniqueID'");
                                        $splitCount = mysqli_num_rows($splitSql); 
                                        if($splitCount > 0) { ?>
                                   <div class="col-lg-12 mb-4">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="chef-details bg-white">
                                                     <h4>Split the bill details</h4>
                                            <?php $chefAmountShow = $chefAmountNoSplit = $perMemberShare = '--';  $chefAmount = 0;
                                           
                                            if($reqChefStatus == 'Accepted') { 
                                                $paySql  = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND orderUniqueID LIKE '$reqUniqueID'");
                                                $payCount = mysqli_num_rows($paySql);
                                                if($payCount > 0) { 
                                                    $payRow              = mysqli_fetch_array($paySql);
                                                    $stripeTransactionID = $payRow['stripeTransactionID']; 
                                                    $chefAmountShow      = $payRow['chefAmount']; 
                                                    $chefAmount          = $payRow['chefAmount']; 
                                                    $chefAmountNoSplit   = $payRow['chefAmountNoSplit'];
                                                      $chefAmountPerPerson = $payRow['chefAmountPerPerson'];
                                                } 
                                                if($payCount == 0) { 
                                                     $statusShow = '<span class="col-4 text-warning">NA</span>';
                                                } 
                                            } ?>
                                            <p>Total Amount : <b>$<?php echo $chefAmountNoSplit; ?></b></p>
                                            <p>Per Guest Share : <b>$<?php echo $chefAmountPerPerson; ?></b></p>
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <?php 
                                                while($splitTransRow = mysqli_fetch_array($splitSql)) {
                                                     $splitPaymentStatus = $splitTransRow['splitPaymentStatus'];
                                                     $payDate            = $splitTransRow['paymentDate'];
                                                     $splitAmount        = $splitTransRow['splitAmount'];
                                                     $splitID            = $splitTransRow['splitID'];
                                                     $splitGuestCount    = $splitTransRow['splitGuestCount'];
                                                     $showCancel = 0;
                                                    if($splitPaymentStatus == 'Success') { 
                                                        $statusShow = '<span class="col-4 text-success"> Paid on '.$payDate.'</span>';
                                                        $showCancel = 1;
                                                    }
                                                    if($chefAmount > 0 && $splitPaymentStatus == 'Pending') { 
                                                        $statusShow = '<span class="col-4 text-danger"> Not Paid</span>';
                                                    }
                                                    if($chefAmount <= 0 && $splitPaymentStatus == 'Pending') { 
                                                        $statusShow = '<span class="col-4 text-warning"> NA</span>';
                                                    }
                                                     if($chefAmount == 0) { 
                                                     $statusShow = '<span class="col-4 text-warning"> NA</span>';
                                                } 
                                                ?>  
                                                <li class="d-flex align-items-center mb-3">
                                                    <span class="fw-bold col-8" style="min-width: 150px;">
                                                    <?php if($splitPaymentStatus != 'Success' && $customerUsername != $splitTransRow['splitEmail']) { ?>   
                                                        <!-- <a href="#" data-bs-toggle="modal" data-bs-target="#memberEditModal<?php echo $splitID; ?>"><i class="ti ti-edit me-2"></i></a>  -->
                                                    <?php } ?>
                                                         <?php echo $splitTransRow['splitName']; ?> <br>
                                                          <?php echo $splitTransRow['splitEmail']; ?> <br>
                                                          (No.of Guests <?php echo $splitGuestCount; ?>) <br>
                                                    </span>
                                                     
                                                   <span class="">$<?php echo number_format($splitGuestCount*$chefAmountPerPerson, 2); ?> </span>
                                                     <span class=""> &nbsp; <?php echo $statusShow; ?></span>
                                                </li>
                                            <?php } ?>
                                             
                                            </ul>
                                        </div>
                                    </div>
                                      </div>
                                    </div>
                                <?php } ?>
                                
                                    
                                    <div class="col-lg-12 mb-4" id="chathistoryDiv">
                                        <!-- Message History -->
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <h4>Conversation History</h4>
                                                <small class="card-text text-uppercase">Past messages</small>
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
                                                                <p><?php echo $chatMessage;?></p>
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
                    <!---->

                    <!-- Footer -->
                    <?php include('include-footer.php'); ?>
                    <!---->
                </div>
            </main>
            <!---->
        </div>
    </div>

    <?php include('include-scripts.php'); ?>

        <script type="text/javascript">
        $(document).ready(function () {
            setInterval(function () {
               $('#chathistoryDiv').load(location.href + ' #chathistoryDiv');
            }, 10000);
        });
    </script>

</body>
</html>
