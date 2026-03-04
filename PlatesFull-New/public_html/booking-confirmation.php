<?php
    include('include-config.php');

    if(isset($_GET['buid']) && $_GET['msg'] == 'confirmation') {
    $reqUniqueID  = $_GET['buid'];
    $bookingSql   = $mysqli->query("SELECT * FROM booking_request_temp WHERE reqFlag=1 AND reqUniqueID LIKE '$reqUniqueID'");
    $bookingCount = mysqli_num_rows($bookingSql);
    if($bookingCount == 0) {
      header("Location: ".$pgl_booking_confirmation."/".$reqUniqueID."/reqinvalid"); exit;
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
            $stateSql             = $mysqli->query("SELECT * FROM sm_state WHERE stateID=$customerState");
            $stateRow             = mysqli_fetch_array($stateSql);
            $stateNameVal         = $stateRow['stateName'];

           $customerCountry      = $customerRow['customerCountry'];
           $countrySql           = $mysqli->query("SELECT * FROM sm_country WHERE countryID='$customerCountry' AND countryFlag=1");
           $countryRow           = mysqli_fetch_array($countrySql); 
           $countryName          = $countryRow['countryName'];

           $customerCityName         = $customerRow['customerCityName'];

            $customerPincode         = $customerRow['customerPincode'];
           $pincodeSql1          = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$customerPincode'");
           $pincodeRow1          = mysqli_fetch_array($pincodeSql1); 
           $customerpincodeName1 = $pincodeRow1['postalcodeName'];

           $fullAddress = '';
           $fullAddress .= $customerAddressline1.'<br>';
          if($customerAddressline2 != '') { $fullAddress .= $customerAddressline2.'<br>'; }
           $fullAddress .= $customerCityName.'- '.$customerpincodeName1.'<br>';
           $fullAddress .= $stateNameVal.'<br>';
           $fullAddress .= $countryName.'<br>';
           // $fullAddress .= $customerpincodeName1;

            $chefID              = $bookingRow['chefID'];
            $chefSql             = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
            $chefRow             = mysqli_fetch_array($chefSql);
            $chefUniqueID        = $chefRow['chefUniqueID'];
            $chefUsername        = $chefRow['chefUsername'];
            $chefFirstName       = $chefRow['chefFirstName'];
            $chefLastName        = $chefRow['chefLastName'];
            $chefGender          = $chefRow['chefGender'];
            $chefEmail           = $chefRow['chefEmail'];
            $chefPhone           = $chefRow['chefPhone'];
            $chefInterestedIn  = trim($chefRow['chefInterestedIn']); 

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
           $reqEventCityName     = trim($bookingRow['reqEventCityName']);
           $reqEventState        = trim($bookingRow['reqEventState']);
           $eventstateSql        = $mysqli->query("SELECT * FROM sm_state WHERE stateID=$reqEventState");
           $eventstateRow        = mysqli_fetch_array($eventstateSql);
           $eventstateNameVal    = $eventstateRow['stateName'];
           $reqEventAddress = '';
          if($reqEventAddressline1 != '') { $reqEventAddress .= $reqEventAddressline1.'<br>'; }
          if($reqEventAddressline2 != '') { $reqEventAddress .= $reqEventAddressline2.'<br>'; }
          if($reqEventCityName != '') {  $reqEventAddress .= $reqEventCityName.' - '.$pincodeName.'<br>'; }
          if($eventstateNameVal != '') {  $reqEventAddress .= $eventstateNameVal; }

            
            $reqEventDates       = $bookingRow['reqEventDates'];

            $reqEventTimeShow = '';

            if($reqEventType != 'Individual Menu') { 
            $reqEventTime           = $bookingRow['reqEventTime'];
            $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$reqEventTime'");
            $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
            $reqEventTimeShow       = substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4); //$preferredtimeofworkRow['preferredtimeofworkName']; 
            }

            
            if($reqEventType == 'Individual Menu') { 
                $reqEventTimeArr = json_decode($bookingRow['reqEventTime'], TRUE);
                foreach($reqEventTimeArr as $reqEventTimeK=>$reqEventTimeV){
                    $timeExp = explode(",", $reqEventTimeV);
                    $reqEventTimeShowArr = array();
                    foreach($timeExp as $timeExpVal) {
                        $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$timeExpVal'");
                        $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
                        $reqEventTimeShowArr[]       = substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4); //$preferredtimeofworkRow['preferredtimeofworkName']; 
                    } 
                    $slotDateValDay  = strtotime($reqEventTimeK);
                    $slotDateValDay  = date('l', $slotDateValDay);
                    $reqEventTimeShow .= $slotDateValDay.' ('.$reqEventTimeK.') : '.implode(', ',$reqEventTimeShowArr).'<br>'; 
                }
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
         $reqEventHours = $bookingRow['reqEventHours'];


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


    }
}

if(isset($_POST['submit'])){

// echo "<pre>"; print_r($_POST); exit;
     $reqUniqueID   = $_POST['reqUniqueID'];
     $insertBooking = mysqli_query($mysqli, "INSERT INTO booking_request (reqUniqueID, customerID, chefID, reqEventType, reqEventMenuID, reqEventMenuDetails, reqEventExperience, reqEventLocation,  reqEventAddressline1, reqEventAddressline2, reqEventCityID, reqEventCityName, reqEventState , reqEventDates, reqEventTime, reqEventHours, reqEventDays, reqEventGuest, reqEventPerPersonCost, reqEventHourlyCharge, reqEventEstActual, reqEventEstFrom, reqEventEstTo, reqEventActualDuration, reqEventDurationFrom, reqEventDurationTo, reqDietaryRequirement, reqBurners, reqKitchenVessels, reqCustomerNote, reqChefStatus, reqOtherDetails, reqCreatedDate, reqModifiedDate, reqStatus, reqFlag,exp_id_requested) SELECT reqUniqueID, customerID, chefID, reqEventType, reqEventMenuID, reqEventMenuDetails, reqEventExperience, reqEventLocation,  reqEventAddressline1, reqEventAddressline2, reqEventCityID, reqEventCityName, reqEventState , reqEventDates, reqEventTime, reqEventHours, reqEventDays, reqEventGuest, reqEventPerPersonCost, reqEventHourlyCharge, reqEventEstActual, reqEventEstFrom, reqEventEstTo, reqEventActualDuration, reqEventDurationFrom, reqEventDurationTo, reqDietaryRequirement, reqBurners, reqKitchenVessels, reqCustomerNote, reqChefStatus, reqOtherDetails, reqCreatedDate, reqModifiedDate, reqStatus, reqFlag,exp_id_requested FROM booking_request_temp WHERE reqUniqueID LIKE '$reqUniqueID'");
     if($insertBooking == true) {

            $lastBookingID = $mysqli->insert_id;
            $lastBookingUID = $reqUniqueID;

        $splitSearchSql = $mysqli->query("SELECT * FROM split_payment WHERE bookingUniqueID='$reqUniqueID' AND splitFlag=0");
        $splitSearchCount = mysqli_num_rows($splitSearchSql);
            if($splitSearchCount > 0) {
               $bookingID        = $lastBookingID;
               $bookingUniqueID  = $lastBookingUID;
                  $splitupdateSql = $mysqli->query("UPDATE split_payment SET bookingID='$bookingID', bookingUniqueID='$bookingUniqueID' , bookingType='live', splitFlag='1' WHERE bookingUniqueID='$bookingUniqueID' AND splitFlag=0");
               // include('mc-action-needed-finalize-bill-split-for-your-booking.php');
            }

            include('booking-mail.php'); // getting values from booking ID - Important file!


           


            if($splitSearchCount > 0) {
                include('mc-important-details-about-your-split-bill-booking.php');
               // include('mc-action-needed-finalize-bill-split-for-your-booking.php');
            }

            include('mc-thanks-for-booking-with-us.php');
            include('mc-new-booking-for-you.php');
            
      

            if (!empty($experiences)) { include('mc-additional-experience.php'); }

            if(isset($_SESSION['pf-customerDetails-hijack']) && ($_SESSION['pf-customerDetails-hijack'] == 1) ) {
                  $trackCustHijackCreatedDate = date('Y-m-d h:i:s');
                $trackInsertSql = $mysqli->query("INSERT INTO track_customer_hijack (trackCustHijackCustomerID, trackCustHijackCreatedDate, trackCustHijackAction, trackCustHijackFlag) VALUES ('$customerID', '$trackCustHijackCreatedDate', '$lastBookingUID', '1')");
            }

             unset($_SESSION['pf-cart']); unset($_SESSION['slots']); unset($_SESSION['slots1']); //sm summary
             unset($_SESSION['pf-cart']); unset($_SESSION['slots']); unset($_SESSION['partymenu']); //pm summary
            $formSubmittedSuccessfully = true;
            header("Location: ".$pgl_booking_confirmation."/".$reqUniqueID."/reqsuccess"); exit;
        }
        if($insertBooking == true) {
             header("Location: ".$pgl_booking_confirmation."/".$reqUniqueID."/reqfailed"); exit;
        }
}

?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Booking Confirmation | Platesfull</title>
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'reqsuccess') { ?>
    <meta http-equiv = "refresh" content = "15; url = <?php echo $domainName; ?>" />
    <?php } ?>

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo $domainName; ?>/assets/img/logo/favicon.png">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    <style>
        .list-unstyled li span { font-size: 1rem; }
        .list-unstyled li span h4 { font-size: 1.15rem; }
        .list-unstyled li span h5 { font-size: 1rem; margin: 10px 0; }
        
        .ing-info h3, h4, h5, h6 { font-size: 16px; font-weight: 500; margin: 10px 0;}
        .ing-info ul li { font-size: 14px; }
    </style>
            <?php if ($formSubmittedSuccessfully): ?>
        <script>
          gtag('event', 'conversion', {
            'send_to': 'AW-11520184239/SLDHCPqnyuobEK-foPUq',
            'value': 1.0,
            'currency': 'USD'
          });
        </script>
        <?php endif; ?>

        <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-MZMV5WDJ');</script>
<!-- End Google Tag Manager -->



</head>

<body>

    <!--Preloader-->
    <?php include('include-preloader.php'); ?>
    <!---->

    <!-- Scroll Top -->
    <div class="scroll-top" data-target="html">
        <i class="fas fa-chevron-up"></i>
    </div>
    <!---->

    <!-- Header -->
     <?php include('include-header.php'); ?>
    <!---->

    <!-- Main -->
    <main class="main">

        <!--Section Authentication -->
        <section class="section section-auth">
            <div class="container">
                <!-- Chef My Account -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        
                        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'reqsuccess') { ?>
                        <h4 class="text-muted mb-2">Booking Summary</h4>
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 mb-5" style="min-height: 300px;">
                                <div class="chef-details bg-white text-center" style="min-height: 300px;">
                                    <!-- <h3 style="margin-top: 100px;">Your booking request submitted successfully...!</h3> -->
                                    <h5 style="margin-top: 70px;">Booking details submitted. You can now chat, customize & even negotiate with the Chef.</h5>
                                    <span>You'll be redirected to home page in 15 seconds....</span>
                                </div>
                            </div>
                        </div>
                                            
                        <!--<div class="alert alert-warning alert-container mb-3" role="alert"> Your booking request submitted successfully...!</div>-->
                        <?php } ?>

                        <?php if(isset($_GET['msg'])&& $_GET['msg'] == 'reqfailed') { ?><div class="alert alert-danger alert-container mb-3" role="alert">Something went wrong. Try Again !  </div><?php } ?>
                        <?php if(isset($_GET['msg'])&& $_GET['msg'] == 'reqinvalid') { ?><div class="alert alert-danger alert-container mb-3" role="alert">Something went wrong. Try Again !  </div><?php } ?>

                        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'confirmation') { ?>
                        <h4 class="text-muted mb-2">Booking Summary</h4>
                        <form id="bookingConfirmationForm" name="bookingConfirmationForm" action="<?php echo $pgl_booking_confirmation;?>/<?php echo $reqUniqueID;?>" method="POST">
                        <input  type="hidden" name="reqUniqueID" id="reqUniqueID" value="<?php echo $reqUniqueID;?>" />
                         <input  type="hidden" name="bookingID" id="bookingID" value="<?php echo $reqID;?>" />
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-12">
                                <div class="row">
                                    <div class="col-lg-12 mb-3">
                                        <!-- Booking Details -->
                                        <div class="chef-details bg-white">
                                            <h4 class="mb-3">Booking Details</h4>

                                            <small class="card-text text-uppercase">Chef Details</small>
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-user"></i>
                                                   <span class="fw-bold col-4 mx-2">
                                                        <?php echo ($chefInterestedIn === 'Chef') ? 'Chef Name:' : 'Party Helper Name:'; ?>
                                                    </span>

                                                    <span class="col-8"><?php echo $chefLastName; ?></span>
                                                </li> 
                                            </ul>

                                            <small class="card-text text-uppercase">Customer Details</small>
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <!-- <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-id"></i>
                                                    <span class="fw-bold col-4 mx-2">Booking ID:</span> 
                                                    <span class="col-8"><?php echo $reqUniqueID; ?></span>
                                                </li> -->
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-user"></i>
                                                    <span class="fw-bold col-4 mx-2">Full Name:</span> 
                                                    <span class="col-8"><?php echo $customerFirstName; ?> <?php echo $customerLastName; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-user"></i>
                                                    <span class="fw-bold col-4 mx-2">Address:</span> 
                                                    <span class="col-8"><?php echo $fullAddress; ?></span>
                                                </li>
                                            </ul>
                                            <small class="card-text text-uppercase">Event Details</small>
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <!--
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-map-pin"></i>
                                                    <span class="fw-bold col-4 mx-2">Location:</span>
                                                    <span class="col-8"><?php echo $reqEventCityName; ?><br><?php echo $pincodeName; ?></span>
                                                </li>
                                                -->
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-map-pin"></i>
                                                    <span class="fw-bold col-4 mx-2">Address:</span>
                                                    <span class="col-8"><?php echo $reqEventAddress; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-users-group"></i>
                                                    <span class="fw-bold col-4 mx-2">Guests:</span>
                                                    <span class="col-8"><?php echo $reqEventGuest; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-calendar-event"></i>
                                                    <span class="fw-bold col-4 mx-2">Event Type:</span>
                                                    <span class="col-8"><?php echo $reqEventType; ?></span>
                                                </li>
                                                <?php  if($reqEventType == 'Cooking Class' || $reqEventType == 'Individual Menu' || $reqEventType == 'Party Menu') { ?>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-tools-kitchen-2"></i>
                                                    <span class="fw-bold col-4 mx-2">  <?php echo ($chefInterestedIn === 'Chef') ? 'Menu Preferences:' : 'Package Preferences:'; ?></span>
                                                    
                                                    <span class="col-8"><?php echo $menuPreference; ?></span>
                                                </li>
                                                <?php } ?>
                                                <!-- <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold col-4 mx-2">Experience:</span>
                                                    <span class="col-8"><?php echo $reqEventExperience; ?></span>
                                                </li> -->
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-calendar"></i>
                                                    <span class="fw-bold col-4 mx-2">Date(s) Required:</span>
                                                    <span class="col-8"><?php $reqEventDatesArr = explode(",",$reqEventDates); foreach($reqEventDatesArr as $reqEventDatesArrVal) { echo $reqEventDatesArrVal.'<br>'; } ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold col-4 mx-2">Event Time:</span>
                                                    <span class="col-8"><?php echo $reqEventTimeShow; ?></span>
                                                </li>
                                            </ul>
                                        </div>
                                        <!---->
                                        
                                        <!-- Ingredients List -->
                                        <?php  if($reqEventType == 'Cooking Class' || $reqEventType == 'Individual Menu') { ?>
                                        <div class="chef-details bg-white">
                                            <h4 class="mb-3">Ingredients List</h4>
                                            <?php
                                                if($reqEventType == 'Cooking Class') { 
                                                    $reqEventMenuID = $bookingRow['reqEventMenuID'];
                                                    $tcmSql         = $mysqli->query("SELECT * FROM three_course_meal WHERE tcmID='$reqEventMenuID'");
                                                    $tcmRow         = mysqli_fetch_array($tcmSql);
                                                    $tcmName        = trim($tcmRow['tcmName']);
                                                    $tcmIngredients = trim($tcmRow['tcmIngredients']);
                                            ?>
                                            <!-- ingredient #1-->
                                            <h6>For "<?php echo $tcmName; ?>"</h6>
                                            <div class="ing-info"><?php if($tcmIngredients != '') { echo $tcmIngredients; } if($tcmIngredients == '') { echo 'Not Available'; } ?></div>
                                            <hr>
                                            <?php } ?>
                                            <?php
                                            if($reqEventType == 'Individual Menu') { 
                                                foreach($idishIDArr as $idishIDArrVal){ 
                                                    $idishSql = $mysqli->query("SELECT * FROM individual_dish WHERE idishID='$idishIDArrVal'");
                                                    $idishRow = mysqli_fetch_array($idishSql);
                                                    $idishIngredients = trim($idishRow['idishIngredients']);
                                                    $idishName = trim($idishRow['idishName']); 
                                            ?>
                                            <!-- ingredient #2-->
                                            <h6>For "<?php echo $idishName; ?>"</h6>
                                            <div class="ing-info"><?php if($idishIngredients != '') { echo $idishIngredients; } if($idishIngredients == '') { echo 'Not Available'; } ?></div>
                                            <hr>
                                            <?php } } ?>
                                        </div>
                                    <?php } ?>
                                        <!---->
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-12">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="chef-details bg-white">
                                            <small class="card-text text-uppercase">Additional Details</small>
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <?php  if($reqEventType == 'Cooking Class' || $reqEventType == 'Individual Menu') { ?>
                                                <li class="d-flex align-items-center mb-3">
                                                    <span class="fw-bold col-4" style="min-width: 110px;">Dietary Requirement :</span>
                                                    <span class="col-8"><?php echo $reqDietaryRequirementAll; ?></span>
                                                </li>
                                                 <?php } ?>
                                                <li class="d-flex align-items-center mb-3">
                                                    <span class="fw-bold col-4" style="min-width: 110px;">Customer Note :</span>
                                                    <span class="col-8"><?php echo $reqCustomerNote; ?></span>
                                                </li>
                                                <?php  if($reqEventType == 'Cooking Class' || $reqEventType == 'Individual Menu' || $reqEventType == 'Cooking Help' || $reqEventType == 'Party Menu') { ?>
                                                <li class="d-flex align-items-center mb-3">
                                                    <span class="fw-bold col-4" style="min-width: 110px;">Equipments:</span>
                                                    <span class="col-8">No of Burners : <?php echo $reqBurners; ?> <br> 
                                                        <?php echo $reqKitchenVesselsAll; ?> </span>
                                                </li>
                                            <?php } ?>
                                             <?php if ($reqEventType === 'Party Menu') { ?>
                                                <li class="d-flex align-items-center mb-3">
                                                    <span class="fw-bold col-4" style="min-width: 110px;">
                                                        Additional Experiences:
                                                    </span>
                                                    <span class="col-8">
                                                        <?php echo !empty($expNames) ? implode(', ', $expNames) : 'None'; ?>
                                                    </span>
                                                </li>
                                            <?php } ?>

                                            </ul>
                                        </div>
                                        
                                        <!-- Estimate Summary -->
                                        <div class="chef-details bg-white">
                                            <small class="card-text text-uppercase">Duration & Estimates</small>
                                            <ul class="list-unstyled mb-4 mt-3">
                                                
                                                <?php  if($reqEventType == 'Cooking Class' || $reqEventType == 'Individual Menu' || $reqEventType == 'Party Menu') { ?>
                                                <?php  if($reqEventType == 'Party Menu') { ?>
                                               
                                                <?php if ($chefInterestedIn === 'Chef') { ?> 
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-coin"></i>
                                                        <span class="fw-bold col-4 mx-2">Cost Per Person :</span>
                                                        <span class="col-8">$<?php echo $reqEventPerPersonCost; ?></span>
                                                    </li>
                                                    <?php } ?>
                                                  

                                                <?php } ?> 
                                                 <?php  if($reqEventType == 'Party Menu' && $waitstaff == 1 && $waitstaffamount > 0) { ?>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-coin"></i>
                                                    <span class="fw-bold col-4 mx-2">Cooking Assistant Charge :</span>
                                                    <span class="col-8">$<?php echo $waitstaffamount; ?></span>
                                                </li>
                                                <?php } ?>

                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-coin"></i>
                                                    <span class="fw-bold col-4 mx-2">Cost Estimate :</span>
                                                    <span class="col-8">$<?php echo $reqEventEstActual; ?></span>
                                                </li>
                                               <!--  <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-coin"></i>
                                                    <span class="fw-bold col-4 mx-2">Cost Estimate:</span>
                                                    <span class="col-8">$<?php echo $reqEventEstFrom; ?> to $<?php echo $reqEventEstTo; ?></span>
                                                </li> -->

                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-clock"></i>
                                                    <span class="fw-bold col-4 mx-2">Duration Estimate :</span>
                                                    <span class="col-8"><?php if($reqEventType == 'Individual Menu'  || $reqEventType == 'Cooking Class') { echo $reqEventDurationFrom.' to '.$reqEventDurationTo.' hours'; } else if($reqEventType == 'Party Menu') { echo $reqEventActualDuration.' mins'; } else { echo '-'; } ?></span>
                                                </li>
                                                <?php } ?>

                                                <?php  if($reqEventType != 'Cooking Class' && $reqEventType != 'Individual Menu' && $reqEventType != 'Party Menu') { ?>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-coin"></i>
                                                    <span class="fw-bold col-4 mx-2">Cost Estimate :</span>
                                                    <span class="col-8">$<?php echo $reqEventEstActual; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-clock"></i>
                                                    <span class="fw-bold col-4 mx-2">Duration :</span>
                                                    <span class="col-8"><?php if($reqEventHours > 6) { echo '6+'; } else if($reqEventHours <= 6) { echo $reqEventHours; } ?> hour(s)</span>
                                                </li>
                                                <?php } ?>


                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-coin"></i>
                                                    <span class="fw-bold col-4 mx-2"> Convenience Fee (3%) :</span>
                                                    <span class="col-8">$<?php $feeConvenience = ($reqEventEstActual / 100) * 3; 
                                                    echo number_format((float)$feeConvenience, 2, '.', ''); ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-coin"></i>
                                                    <span class="fw-bold col-4 mx-2">Total cost Estimate :</span>
                                                    <span class="col-8">$<?php $totalPlusTax = $reqEventEstActual+$feeConvenience; 
                                                    echo number_format((float)$totalPlusTax, 2, '.', ''); ?> + sales tax (determined at the time of payment)</span>
                                                </li>

                                            </ul>
                                        </div>



                                        <!-- Split the Bill Details -->
                                <?php  $splitSql  = $mysqli->query("SELECT * FROM split_payment WHERE splitFlag=0 AND bookingUniqueID LIKE '$reqUniqueID'");
                                        $splitCount = mysqli_num_rows($splitSql); 
                                        if($splitCount > 0) { 
                                            $totalGuestCount = 0;
                                            $splitGCSql  = $mysqli->query("SELECT * FROM split_payment WHERE splitFlag=0 AND bookingUniqueID LIKE '$reqUniqueID'");
                                            while($splitGCRow = mysqli_fetch_array($splitGCSql)){
                                             $totalGuestCount += $splitGCRow['splitGuestCount'];
                                            }

                                            ?>
                                        <div class="chef-details bg-white">
                                            <small class="card-text text-uppercase">Split the Bill Details</small>
                                             <ul class="list-unstyled mb-4 mt-3">
                                            <li class="d-flex align-items-center mb-3">
                                                    <!-- <span class="fw-bold col-4 mx-2">Per Person Share Amount </span> -->
                                                    <!-- <span class="col-6">$<?php echo number_format($reqEventEstActual/$totalGuestCount, 2); ?></span> -->
                                                    <!-- <span class="fw-bold col-2 mx-2">No. of Guest(s) </span> -->
                                                </li>
                                           
                                                 <?php 
                                                while($splitTransRow = mysqli_fetch_array($splitSql)) { ?>
                                                <li class="d-flex align-items-center mb-3">
                                                    <span class="fw-bold col-9 mx-2"><?php echo $splitTransRow['splitName'].'<br>'.$splitTransRow['splitEmail'];; ?></span>
                                                    <span class="col-3">Guest(s): <?php echo $splitTransRow['splitGuestCount'];?> </span>
                                                </li>
                                                <?php } ?>
                                            </ul>
                                        </div>
                                    <?php } ?>
                                        <!-- >Split the Bill Details ends -->

                                        
                                        <!-- Split Payment start -->
                                        <div class="chef-details bg-white" style="display:none;">
                                            <small class="card-text text-uppercase">Opt for Split the bill</small><br>
                                             <p class="mt-3">Would you like to split the bill with your guests?</p>
                                            <p class="mt-3">Invite guests by name and email. Each person will receive a secure link to pay their share.</p>
                                            <div class="form-checkbox mt-3 mb-4">
                                                <!-- <input type="checkbox" id="optsplit" name="optsplit" onclick="javascript:document.getElementById('splitdiv').style.display=this.checked ? 'block' : 'none';" data-gtm-form-interact-field-id="0"> -->
                                                 <input type="checkbox" id="optsplit" name="optsplit" onclick="document.getElementById('splitdiv').style.display=this.checked?'block':'none'; document.getElementById('memberName2').toggleAttribute('required', this.checked); document.getElementById('memberEmail2').toggleAttribute('required', this.checked);" data-gtm-form-interact-field-id="0">
                                                <p style="font-size: small;">I agree to opt for Split the bill <a href="<?php echo $pgl_terms; ?>" style="font-size: small;">[T&amp;C]</a>.</p>
                                            </div>

                                            <div id="splitdiv" style="display: none;">
                                            <div class="form-input">
                                                <small class="card-text text-uppercase">Enter Guest Details</small><br>
                                                <a href="javascript:void(0);" class="add_button text-end" title="Add new members" style="font-size: small;"><i class="fa-solid fa-user-plus"></i> Add Guests</a>
                                            </div>
                                            
                                            <div class="field_wrapper1">
                                                <div class="row row-cols-xl-2 align-items-center">
                                                    <div class="form-input" style="width: 275px;">
                                                        <label>Guest Name</label>
                                                        <div class="input-box">
                                                            <input class="input" type="text" readonly id="memberName1" name="memberName[]" value="<?php echo $customerFirstName; ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-input" style="width: 275px;">
                                                        <label>Guest Email</label>
                                                        <div class="input-box">
                                                            <input class="input" type="email" readonly id="memberEmail1" name="memberEmail[]" value="<?php echo $customerUsername; ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="field_wrapper">
                                                <div class="row row-cols-xl-2 align-items-center">
                                                    <div class="form-input" style="width: 275px;">
                                                        <label>Guest Name</label>
                                                        <div class="input-box">
                                                            <input class="input" type="text" id="memberName2" name="memberName[]" value="">
                                                        </div>
                                                    </div>
                                                    <div class="form-input" style="width: 275px;">
                                                        <label>Guest Email</label>
                                                        <div class="input-box">
                                                            <input class="input" type="email" id="memberEmail2" name="memberEmail[]" value="">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> 
                                        </div>
                                        <!-- split bill ends -->

                                        <!-- i agree checkbox-->
                                        <div class="chef-details bg-white">
                                            <div class="form-checkbox">
                                                <input type="checkbox" id='iagree' required>
                                                <span>I agree to online <a target="_blank" href="<?php echo $pgl_terms; ?>">Terms & Condition</a>.</span>
                                            </div>
                                        </div>
                                        <!-- i agree checkbox-->

                                            
                                        <div class="chef-menu-cart-btn mt-3 mb-5">
                                        <?php $gtagurl =  $pgl_booking_confirmation.'/'.$reqUniqueID.'/confirmation'; ?>
                                            <button type="submit" id="submit" name="submit" class="btn" style="background: var(--col-secondary);">Confirm Booking</button>
                                            <p class="mt-3" style="font-size: small;"><em>Note:</em> Please note that this is just an estimate and Chefs/Party Helpers will share the actual price upon review. You will not be charged till the Chef/Party Helper sends the payment link to you.</p>
                                        </div>
                                    </div>
                                    </form>
                                <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!---->

    </main>
    <!---->

    <!-- Footer -->
    <?php include('include-footer.php'); ?>
    <!---->

    <!-- Script -->
    <script src="<?php echo $domainName; ?>/js/jquery-3.6.0.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/bootstrap.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <script src="<?php echo $domainName; ?>/js/main.js"></script>
    
    <script>
    $(document).ready(function(){
        var maxField = 10; //Input fields increment limitation
        var addButton = $('.add_button'); //Add button selector
        var wrapper = $('.field_wrapper'); //Input field wrapper
       
        var fieldHTML = '<div class="row row-cols-xl-2 align-items-center"><div class="form-input" style="width: 275px;"><label>Guest Name</label><div class="input-box"><input class="input" type="text" name="memberName[]"></div></div><div class="form-input" style="width: 275px;"><label>Guest Email</label><div class="input-box"><input class="input" type="email" name="memberEmail[]"></div></div><a href="javascript:void(0);" class="remove_button" style="width: 30px;"><i class="fa-solid fa-user-minus"></i></a></div>';

        var x = 1; //Initial field counter is 1
        
        // Once add button is clicked
        $(addButton).click(function(){
            //Check maximum number of input fields
            if(x < maxField){ 
                x++; //Increase field counter
                $(wrapper).append(fieldHTML); //Add field html
            }else{
                alert('A maximum of '+maxField+' members are allowed to be added. ');
            }
        });
        
        // Once remove button is clicked
        $(wrapper).on('click', '.remove_button', function(e){
            e.preventDefault();
            $(this).parent('div').remove(); //Remove field html
            x--; //Decrease field counter
        });
    });
    </script>
    <!---->

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MZMV5WDJ"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->



</body>
</html>