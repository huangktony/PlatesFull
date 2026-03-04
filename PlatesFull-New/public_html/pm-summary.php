<?php
include('include-config.php'); 


if(isset($_GET['chefuid'])) {
    $chefUniqueID = $_GET['chefuid'];
    $chefSql = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID LIKE '$chefUniqueID' AND chefRegisterDone=1 AND chefActive='Active' AND chefFlag=1");
    $chefCount    = mysqli_num_rows($chefSql);
    if($chefCount == 0) {
        header("location:".$pgl_our_chefs); exit;
    }
    if($chefCount == 1) {
        $chefRow             = mysqli_fetch_array($chefSql);
        $chefID              = $chefRow['chefID'];
        $chefProfilePhotoArr = json_decode($chefRow['chefProfilePhoto'], TRUE);
        $chefProfilePhoto    = $chefProfilePhotoArr[1];
        $chefBanner1         = $chefProfilePhotoArr[2];

        $chefPincodeServed    = $chefRow['chefPincodeServed'];
        $chefPincodeServedArr = array();
        if($chefPincodeServed != "") {
             $chefPincodeServedArr = json_decode($chefPincodeServed, TRUE);
        }

        $chefInterestedIn  = trim($chefRow['chefInterestedIn']); 
        $chefHourlyCharges = $chefRow['chefHourlyCharges'];

        $chefFirstName     = trim($chefRow['chefFirstName']);
        $chefFirstNameUrl  = str_replace(' ', '-', strtolower($chefFirstName));
        $chefFirstNameUrl  = clean($chefFirstNameUrl);

        $chefLastName      = $chefRow['chefLastName'];
        $chefLastNameUrl   = str_replace(' ', '-', strtolower($chefLastName)); 
        $chefLastNameUrl   = clean($chefLastNameUrl);

        $chefAreasofexpertiseDetails = $chefRow['chefAreasofexpertiseDetails'];
        $chefAreasofexpertiseDetailsArr = array();
        if($chefAreasofexpertiseDetails != ''){
            $chefAreasofexpertiseDetailsArr = json_decode($chefAreasofexpertiseDetails, TRUE);
        }

        $barHC   = $chefAreasofexpertiseDetailsArr['bartenderHourlyCharges'];
        $barMS   = $chefAreasofexpertiseDetailsArr['bartenderMinimumSpend'];

        $nutriHC = $chefAreasofexpertiseDetailsArr['nutritionistHourlyCharges'];
        $nutriMS = $chefAreasofexpertiseDetailsArr['nutritionistMinimumSpend'];

        $chelpHC = $chefAreasofexpertiseDetailsArr['cookinghelpHourlyCharges'];
        $chelpMS = $chefAreasofexpertiseDetailsArr['cookinghelpMinimumSpend']; 

        $chelpMinimumVal10Per = $chelpMS - ((10 / 100) * $chelpMS);
        $actualCost           = 2*$chelpHC; //2 hours * hourly charge

        $estPercentage    = 20;
        $estfor2          = $actualCost;
        $estPercentageAmt = ($estPercentage / 100) * $estfor2;
        $estfor2From      = $estfor2-$estPercentageAmt;
        $estfor2To        = $estfor2+$estPercentageAmt;
        $estShow          = '';

    }
}

    $partymenuUniqueID = $_GET['menuid']; 
    $partymenuSql      = $mysqli->query("SELECT * FROM party_menu WHERE partymenuUniqueID LIKE '$partymenuUniqueID'");
    $pmSqlCount        = mysqli_num_rows($partymenuSql);
    if($pmSqlCount == 0 && !isset($_SESSION['partymenu'][$partymenuUniqueID])) {
        header("Location: ".$pgl_chef_profile."/".$chefLastNameUrl."/".$chefUniqueID); exit;
    }
     if($pmSqlCount == 1) {
        $menuDetails                    = ''; $menuDetails1 = '';
        $dishtotalcost                  = $_SESSION['partymenu'][$partymenuUniqueID]['dishtotalcost'];
        $partymenuSql = $mysqli->query("SELECT * FROM party_menu WHERE partymenuUniqueID LIKE '$partymenuUniqueID'");
        $pmRow                          = mysqli_fetch_array($partymenuSql);
        $partymenuName                  = trim($pmRow['partymenuName']);
        $partymenuDuration              = trim($pmRow['partymenuDuration']);
        $partymenuMinimumSpend          = trim($pmRow['partymenuMinimumSpend']);
        $partymenuPerPersonCharge       = trim($pmRow['partymenuPerPersonCharge']);
        $partymenuPerPersonStarting     = trim($pmRow['partymenuPerPersonStarting']);

        $partymenuWaitStaffCharge       = trim($pmRow['partymenuWaitStaffCharge']);
        $partymenuWaitStaffRequiredFrom = trim($pmRow['partymenuWaitStaffRequiredFrom']);

        $actualCost                     = $dishtotalcost;
        $estfor2                        = 2*$actualCost;
        $estPercentage                  = 5;
        
        if($estfor2 < $partymenuMinimumSpend) { $actualcostForValidation = $partymenuMinimumSpend; }
        if($estfor2 = $partymenuMinimumSpend) { $actualcostForValidation = $estfor2; }
        if($estfor2 > $partymenuMinimumSpend) { $actualcostForValidation = $estfor2; }

        if($partymenuMinimumSpend <= $estfor2) { $estfor2 = $estfor2; }
        if($partymenuMinimumSpend > $estfor2) { $estfor2  = $partymenuMinimumSpend; }

        $estPercentageAmt = ($estPercentage / 100) * $estfor2;
        $estfor2From      = $estfor2-$estPercentageAmt;
        $estfor2To        = $estfor2+$estPercentageAmt;
        $estShow          = 'from $'.ceil($estfor2From).' to $'.ceil($estfor2To);

        $menuDetails .= '<b>' . $partymenuName . '</b><br>';
        $menuDetails1 .= "<h4>Party Options : " . $partymenuName . "</h4>";

        $partymenyArr = $_SESSION['partymenu'][$partymenuUniqueID];

        foreach ($partymenyArr as $pmcid => $disharr) {
            if ($pmcid != 'dishtotalcost') {

                $pmcSql = $mysqli->query("SELECT * FROM party_menu_course WHERE pmcourseID=$pmcid");
                $pmcRow = mysqli_fetch_assoc($pmcSql);
                $pmcourseName = $pmcRow['pmcourseName'];

                $menuDetails .= '<u>' . $pmcourseName. '</u><br>';
                $menuDetails1 .= "<h5>" .(($chefInterestedIn === 'Chef') ? 'Course' : 'Option') ." : {$pmcourseName}</h5>";

                $d=1;
                foreach ($disharr as $pmdid => $dish) {
                    $pmdSql = $mysqli->query("SELECT * FROM party_menu_dish WHERE pmdishID=$pmdid");
                    $pmdRow = mysqli_fetch_assoc($pmdSql);
                    $pmdishName = $pmdRow['pmdishName'];

                    $menuDetails .= '<i>' . $pmdishName . '</i><br>';
                    $menuDetails1 .= $d.'. ' . $pmdishName . '<br>'; $d++;
                }
            }
        }
        $_SESSION['partymenumenudetails'] = str_replace('"','\"',$menuDetails1);
        $_SESSION['partymenumenudetails'] = str_replace("'","\'",$menuDetails1); 
    }
     

    if(!isset($_SESSION['pf-customerDetails'])) {
        $_SESSION['redirectTo'] = $pgl_party_menu_summary."/".$chefLastNameUrl."/".$chefUniqueID."/".$partymenuUniqueID; 
        $noSessDisabled         = 'disabled'; 
        // $disabledLoginMsg       = '<div class="alert alert-warning alert-container mb-3" role="alert"><span style="font-size: small;">You need to login to proceed with a booking.<br><a style="font-size: small;" href="'.$pgl_user_login.'/logintocontinue">Click here to Login</a></span></div>';
         $disabledLoginMsg = '<div class="alert alert-dark text-center my-5 p-5" role="alert"><h5 class="mb-3"><i class="fas fa-exclamation-triangle"></i> You need to login to proceed with a booking.</h5><a href="'.$pgl_user_login.'/logintocontinue"><h4>Click here to Login</h4></a></div>';
    }

    if(isset($_SESSION['pf-customerDetails'])) {
        unset($_SESSION['redirectTo']); 
        $noSessDisabled   = '';
        $disabledLoginMsg = '';
    }

    if(!isset($_SESSION['slots']) && !isset($_POST['submit'])) {
        header("Location: ".$pgl_chef_profile."/".$chefLastNameUrl."/".$chefUniqueID); exit; 
    }

    if(isset($_POST['slotsubmit']) && isset($_SESSION['slots'])){
        $selecteddate           = $_SESSION['slots']['selecteddate'];
        $selectedtime           = $_POST['freeTimeSlots'];
        $tbnworktime            = 'sm_preferred_time_of_work';
        $preferredtimeofworkSql = $mysqli->query("SELECT * FROM $tbnworktime WHERE preferredtimeofworkID='$selectedtime'");
        $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
        $timeSlot               = $preferredtimeofworkRow['preferredtimeofworkName']; 
        $_SESSION['slots']['selectedtimeslot'] = $selectedtime;
        header("Location: ".$pgl_party_menu_summary."/".$chefLastNameUrl."/".$chefUniqueID."/".$partymenuUniqueID); exit;
    }

     if(isset($_SESSION['slots'])){
        $selecteddate           = $_SESSION['slots']['selecteddate'];
        $selectedtime           = $_SESSION['slots']['selectedtimeslot'];
        $tbnworktime            = 'sm_preferred_time_of_work';
        $preferredtimeofworkSql = $mysqli->query("SELECT * FROM $tbnworktime WHERE preferredtimeofworkID='$selectedtime'");
        $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
        $timeSlot               = $preferredtimeofworkRow['preferredtimeofworkName']; 
    }


    if(isset($_POST['submit'])){
        if(!$_SESSION['pf-customerDetails']) {
            $_SESSION['redirectTo'] = $pgl_party_menu_summary."/".$chefLastNameUrl."/".$chefUniqueID."/".$partymenuUniqueID; 
            header("Location: ".$pgl_user_login."/logintocontinue"); exit; 
        }

        $customerID           = $_SESSION['pf-customerDetails']['customerID'];
        $chefID               = $_POST['chefID'];
        $reqEventMenuID       = json_encode($_SESSION['partymenu'], TRUE); 
        $reqEventMenuDetails1 = $_SESSION['partymenumenudetails']; 
        $reqEventExperience   = $_POST['reqEventExperience']; 
        $reqEventLocation     = $_POST['reqEventLocation'];
        $waitstaffIncluded    = $_POST['waitstaffIncluded']; 
        $waitstaffCharge      = $_POST['waitstaffCharge'];

        if($waitstaffIncluded == 1){
          $reqEventMenuDetails = array("menudetails"=>$reqEventMenuDetails1, "waitstaff"=>"1", "waitstaffamount"=>$waitstaffCharge);
        }
        if($waitstaffIncluded == 0){
          $reqEventMenuDetails = array("menudetails"=>$reqEventMenuDetails1, "waitstaff"=>"0", "waitstaffamount"=>"0");
        }
        $reqEventMenuDetails = json_encode($reqEventMenuDetails); 
        
        if($reqEventExperience == 'One Time') { 
            $reqEventDates         = $_POST['reqEventDates1'];
            $reqEventDays          = 1; 
        }
        if($reqEventExperience == 'Multi Day') { 
            $reqEventDates         = $_POST['reqEventDates2'];
            $reqEventDaysExp       = explode(',',$reqEventDates); 
            $reqEventDays          = count($reqEventDaysExp); 
        } 

         $reqEventGuest          = $_POST['reqEventGuest'];
         $reqEventPerPersonCost  = $_POST['reqEventPerPersonCost'];
         $reqEventEstActual      = $_POST['reqEventEstActual'];
         $reqEventEstFrom        = $_POST['reqEventEstFrom'];
         $reqEventEstTo          = $_POST['reqEventEstTo'];
         $reqChefStatus          = 'Pending';
         $reqOtherDetails        = '';
         $reqCreatedDate         = date('Y-m-d h:i:s');
         $reqModifiedDate        = date('Y-m-d h:i:s');
         $reqStatus              = 1;
         $reqFlag                = 1;

         $reqUniqueID            = substr(str_shuffle('0123456789'),1,6); 
         $reqUniqueID            = 'BK'.$customerID.$chefID.$reqUniqueID; 
         $reqEventType           = 'Party Menu';
         $reqEventHourlyCharge   = 0; 
         $reqEventActualDuration = $_POST['partymenuDuration'];
         $durationPercent        = (20 / 100) * $reqEventActualDuration;
         $reqEventDurationFrom   = $reqEventActualDuration-$durationPercent;
         $reqEventDurationTo     = $reqEventActualDuration+$durationPercent;

         $reqDietaryRequirement  = ''; 
         $reqBurners             = $_POST['reqBurners'];
         $reqKitchenVessels      = json_encode($_POST['reqKitchenVessels'], TRUE);
         $reqCustomerNote        = $_POST['reqCustomerNote'];
         $reqCustomerNote        = str_replace('"','\"',$reqCustomerNote);
         $reqCustomerNote        = str_replace("'","\'",$reqCustomerNote);
         $reqCustomerNote        = htmlspecialchars("$reqCustomerNote", ENT_QUOTES);

         $reqEventTime           = $_POST['reqEventTime'];
         $reqEventHours          = 0;
         $reqEventAddressline1   = $_POST['reqEventAddressline1'];
         $reqEventAddressline1   = str_replace('"','\"',$reqEventAddressline1);
         $reqEventAddressline1   = str_replace("'","\'",$reqEventAddressline1);
         $reqEventAddressline2   = $_POST['reqEventAddressline2'];
         $reqEventAddressline2   = str_replace('"','\"',$reqEventAddressline2);
         $reqEventAddressline2   = str_replace("'","\'",$reqEventAddressline2);
         
         $reqEventState          = $_POST['reqEventState'];
         $reqEventCityID         = trim($_POST['reqEventCity']);
         $citySql                = $mysqli->query("SELECT * FROM sm_city WHERE cityID=$reqEventCityID");
         $cityRow                = mysqli_fetch_array($citySql);
         $reqEventCityName       = $cityRow['cityName'];
         
         $expRequested = null;

            if (isset($_POST['expRadio']) && $_POST['expRadio'] === 'Yes') {
                if (!empty($_POST['expOptions']) && is_array($_POST['expOptions'])) {
                    // Convert selected IDs to comma-separated string
                    $expRequested = implode(',', $_POST['expOptions']);
                }
            }


        $request3CMSql = $mysqli->query("INSERT INTO booking_request_temp (reqUniqueID, customerID, chefID, reqEventType, reqEventMenuID, reqEventMenuDetails, reqEventExperience, reqEventLocation,  reqEventAddressline1, reqEventAddressline2, reqEventCityID, reqEventCityName, reqEventState , reqEventDates, reqEventTime, reqEventHours, reqEventDays, reqEventGuest, reqEventPerPersonCost, reqEventHourlyCharge, reqEventEstActual, reqEventEstFrom, reqEventEstTo, reqEventActualDuration, reqEventDurationFrom, reqEventDurationTo, reqDietaryRequirement, reqBurners, reqKitchenVessels, reqCustomerNote, reqChefStatus, reqOtherDetails, reqCreatedDate, reqModifiedDate, reqStatus, reqFlag, exp_id_requested) VALUES ('$reqUniqueID', '$customerID', '$chefID', '$reqEventType',  '$reqEventMenuID' , '$reqEventMenuDetails' , '$reqEventExperience', '$reqEventLocation', '$reqEventAddressline1', '$reqEventAddressline2', '$reqEventCityID', '$reqEventCityName' , '$reqEventState' , '$reqEventDates', '$reqEventTime' , '$reqEventHours' , '$reqEventDays', '$reqEventGuest', '$reqEventPerPersonCost', '$reqEventHourlyCharge' , '$reqEventEstActual', '$reqEventEstFrom', '$reqEventEstTo', '$reqEventActualDuration', '$reqEventDurationFrom', '$reqEventDurationTo' , '$reqDietaryRequirement', '$reqBurners', '$reqKitchenVessels', '$reqCustomerNote', '$reqChefStatus', '$reqOtherDetails', '$reqCreatedDate', '$reqModifiedDate', '$reqStatus', '$reqFlag','$expRequested')");
        $request3CMLastID =  $mysqli->insert_id;

        if($request3CMSql == true) {
         if(isset($_POST['optRadio']) && $_POST['optRadio'] == 'Yes') {
              if(isset($_POST['optsplit']) && $_POST['optsplit'] == 'on') {
                if(isset($_POST['memberEmail']) && count($_POST['memberEmail']) >= 2){
                    $memberNameArr = $_POST['memberName'];
                    $memberEmailArr = $_POST['memberEmail'];
                    $memberCountArr = $_POST['memberCount'];
                    for($mem=0;$mem<count($memberEmailArr);$mem++){
                       $splitName        = $memberNameArr[$mem];
                       $splitEmail       = $memberEmailArr[$mem];
                       $splitGuestCount  = $memberCountArr[$mem];
                       $bookingChefAmount = 0;

                       $splitUniqueID    = substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,10);
                       $bookingID        = $lastBookingID;
                       $bookingUniqueID  = $lastBookingUID;
                       $splitCreatedDate = date('Y-m-d h:i:s');
                        if($splitName != '' && $splitEmail != '') {
                          $splitSql = $mysqli->query("INSERT INTO split_payment (splitUniqueID, bookingID, bookingUniqueID, bookingType, bookingChefAmount, splitName, splitEmail, splitGuestCount, splitPerShare, splitAmount, splitPaymentStatus, stripeID, paymentDate, stripeTransactionID, splitCreatedDate, splitStatus, splitFlag) VALUES ('$splitUniqueID', '$request3CMLastID', '$reqUniqueID', 'temp' , '$bookingChefAmount', '$splitName', '$splitEmail', '$splitGuestCount' , '0', '0', 'Pending', '0', '0000-00-00', '', '$splitCreatedDate', '1', '0')");
                        }
                    }
                }
            }
        }

            //unset($_SESSION['pf-cart']); unset($_SESSION['slots']); unset($_SESSION['partymenu']);
            header("Location: ".$pgl_booking_confirmation."/".$reqUniqueID."/confirmation"); exit;
        }
        if($request3CMSql == true) {
            header("Location: ".$pgl_party_menu_summary."/".$chefLastNameUrl."/".$chefUniqueID."/".$partymenuUniqueID."/reqfailed");
            exit;
        }

    }

if(!isset($_SESSION['slots'])) {
  header("Location: ".$pgl_chef_1time_slot."/party-menu/".$chefLastNameUrl."/".$chefUniqueID."/".$partymenuUniqueID); exit; 
}
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Book Party Menu | Platesfull</title>
    <link rel="canonical" href="https://platesfull.com<?php echo $_SERVER['REQUEST_URI']; ?>" />
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo $domainName; ?>/assets/img/logo/favicon.png">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/auto-suggestion.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/multi-select.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/assets/vendor/libs/bootstrap-select/bootstrap-select.css" />
    
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container--default .select2-selection--single { line-height: 48px; border: none; transition: 0.5s ease; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { display: none; }
        .select2-container--default .select2-selection--single .select2-selection__rendered { color: var(--col-text); }
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable { background-color: var(--col-text); color: white; }
    </style>

    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/auto-suggestion.css">
    
    <style>
        .btn { border : var(--2px) solid var(--col-border); }
        .btn:hover { color: var(--col-primary); background: var(--col-white); border: var(--2px) solid var(--col-primary); }
        .dropdown-menu { --bs-dropdown-link-active-bg: var(--col-bg-primary-light) ; }
        .bootstrap-select .dropdown-toggle::after { display: none; }
        .filter-option-inner-inner { font-family: var(--font-heading); font-size: var(--font-normal); font-weight: var(--font-500); }
        .bootstrap-select .dropdown-menu.inner a[aria-selected="true"] { background: var(--col-bg-primary-light) !important; }
        .light-style .bootstrap-select .dropdown-toggle { height: var(--48px); color: var(--col-text); font-family: var(--font-heading); font-size: var(--font-normal); font-weight: var(--font-500); border: var(--2px) solid var(--col-border); }

        .form-check-input:checked { background-color: #220934; border-color: #ede2ff; }
        .chef-menu-cart h4 { font-weight: 600;}
        .chef-menu-cart h5 { font-weight: 600; margin: 10px 0; }
    </style>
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

        <!--Section Chef Menus -->
        <section class="section section-chef-menu">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-chef-menu-title">
                            <img src="<?php echo $urlChefDocumentsLink; ?>/<?php echo $chefProfilePhoto; ?>">
                            <div>
                                <h3>Party Menu</h3>
                                <span>by <?php echo $chefLastName; ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (isset($_GET['msg']) && $_GET['msg'] == 'reqsuccess') {?>
                <div class="alert alert-warning alert-container mb-3" role="alert"> Your booking request submitted successfully...!</div>
                <?php } ?>

                <?php if(isset($_GET['msg']) && $_GET['msg'] == 'reqfailed') {?>
                <div class="alert alert-danger alert-container mb-3" role="alert">Something went wrong. Try Again !  </div>
                <?php } ?> 

                 <?php if($noSessDisabled == 'disabled') { ?>
                <div class="row">
                    <div class="col-lg-6 offset-lg-3">
                        <?php echo $disabledLoginMsg; ?>
                    </div>
                </div>
                <?php } else if ($noSessDisabled == '') { ?>

                <div class="row">
                    <div class="col-lg-6 offset-lg-3">
                       <form id="form3cm" name="form3cm" action="<?php echo $pgl_party_menu_summary; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>/<?php echo $partymenuUniqueID; ?>" method="POST" onsubmit="return validation()">
                        <div class="chef-menu-cart">
                             <?php //echo $disabledLoginMsg; ?> 
                            <h3 class="mb-3">Booking Summary</h3>
                            <div class="mb-3"><?php echo $menuDetails1; ?></div>

                            <h5 class="mb-3" style="font-weight: 500">Event Date : <?php echo $selecteddate; ?></h5>
                            <h5 class="mb-3" style="font-weight: 500">Event Time : <?php echo substr($timeSlot, 0, 4); ?></h5>

                        <input class="form-check-input" type="hidden" name="reqEventExperience" id="expOnetime" value="One Time">
                        <input class="input event-date" id="flatpickr-date11"  <?php echo $noSessDisabled; ?> name="reqEventDates1" type="hidden" placeholder="Select event date" readonly value="<?php echo $selecteddate; ?>" required/>
                        <input class="input form-field" type="hidden" id="reqEventTime" name="reqEventTime" value="<?php echo $selectedtime; ?>" required/>
                        <input class="input form-field" type="hidden" readonly  <?php echo $noSessDisabled; ?> id="reqEventTime1" name="reqEventTime1" value="<?php echo $timeSlot; ?>" required/>

                            <div id="eventAddress" style="display: block;">
                             <?php $customerAddressline1 = $customerAddressline2 = $customerCityName = ''; $customerState = 43;
                            if(isset($_SESSION['pf-customerDetails'])) {
                                $customerAddressline1 = $_SESSION['pf-customerDetails']['customerAddressline1']; 
                                $customerAddressline2 = $_SESSION['pf-customerDetails']['customerAddressline2'];
                                $customerCityName     = $_SESSION['pf-customerDetails']['customerCityName'];
                                $customerState        = $_SESSION['pf-customerDetails']['customerState'];
                                $customerCityID       = $_SESSION['pf-customerDetails']['customerCityID'];
                                $cityID               = $customerCityID;
                                $customerPincode      = $_SESSION['pf-customerDetails']['customerPincode'];
                                $customerUsername     = $_SESSION['pf-customerDetails']['customerUsername'];
                                $customerFullName     = $_SESSION['pf-customerDetails']['customerFirstName'].' '.$_SESSION['pf-customerDetails']['customerLastName'];
                            }
                                ?>
                                <div class="form-input">
                                    <h5 style="font-weight: 500">Address Line 1 <sup>*</sup></h5>
                                    <div class="input-box">
                                        <input class="input" type="text" <?php echo $noSessDisabled; ?> name="reqEventAddressline1" id="reqEventAddressline1" value="<?php echo $customerAddressline1; ?>" onkeyup="reqEventAddressline1ErrHide()">
                                    </div>
                                      <span style='color:var(--col-secondary);' id="reqEventAddressline1Err"></span>
                                </div>
                                <div class="form-input">
                                    <h5 style="font-weight: 500">Address Line 2</h5>
                                    <div class="input-box">
                                        <input class="input" type="text" <?php echo $noSessDisabled; ?> name="reqEventAddressline2" id="reqEventAddressline2" value="<?php echo $customerAddressline2; ?>"  onkeyup="reqEventAddressline2ErrHide()">
                                    </div>
                                     <span style='color:var(--col-secondary);' id="reqEventAddressline2Err"></span>
                                </div>
                                <?php
                                    function hasExperience($cityID) {
                                        global $mysqli;
                                        $sqlExp = "SELECT 1 FROM sm_experience_partners 
                                                   WHERE citySupported = $cityID 
                                                   AND exppartner_status = 1 
                                                   AND exppartner_flag = 1 
                                                   LIMIT 1";
                                        $res = $mysqli->query($sqlExp);
                                        return ($res && $res->num_rows > 0);
                                    }
                                    
                                    // Fetch all cities for the dropdown
                                    $smDBNameCity = 'sm_city';
                                    $smFieldPrefix = 'city';
                                    $fieldID = $smFieldPrefix.'ID';
                                    $fieldName = $smFieldPrefix.'Name';
                                    $fieldFlag = $smFieldPrefix.'Flag';
                                    $fieldStatus = $smFieldPrefix.'Status';
                                    
                                    $cityOptions = $mysqli->query("SELECT * FROM $smDBNameCity 
                                                                   WHERE $fieldFlag=1 AND $fieldStatus=1 AND cityForBooking=1 
                                                                   ORDER BY cityName");
                                    ?>
                                    <div class="form-input">
                                        <h5 style="font-weight: 500">Event City <sup>*</sup></h5>
                                        <div class="input-box">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <select class="input form-field" id="reqEventCity" name="reqEventCity" <?php echo $noSessDisabled; ?> onchange="reqEventCityErrHide(),reqEventLocationErrHide()">
                                                <option value="">Select</option>
                                                <?php while ($row = $cityOptions->fetch_assoc()): 
                                                    $cityID = $row[$fieldID];
                                                    $cityName = $row[$fieldName];
                                                    $hasExp = hasExperience($cityID) ? 1 : 0;
                                                    $selected = ($cityID == $customerCityID) ? 'selected' : '';
                                                ?>
                                                <option value="<?php echo $cityID; ?>" 
                                                        data-state-id="<?php echo $row['stateID']; ?>" 
                                                        data-has-exp="<?php echo $hasExp; ?>" 
                                                        <?php echo $selected; ?>>
                                                    <?php echo $cityName; ?>
                                                </option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                        <span style='color:var(--col-secondary);' id="reqEventCityErr"></span>
                                    </div>
                                
                               

                            <div class="form-input">
                               <h5 style="font-weight: 500">Event Postal Code <sup>*</sup></h5>
                                <div class="input-box select">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <select type="text" class="input form-field postalcodeSearch" id="reqEventLocation" name="reqEventLocation" onchange="reqEventLocationErrHide()">
                                         <option value="" data-group="SHOW">Select</option>
                                        <?php $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1");
                                        while($postalcodeRow   = mysqli_fetch_array($postalcodeSql)) {
                                            $postalcodeIDVal   = $postalcodeRow['postalcodeID'];
                                            $postalcodeNameVal = $postalcodeRow['postalcodeName'];
                                            $postalcodeArea    = $postalcodeRow['postalcodeArea'];
                                            $pccityID          = $postalcodeRow['cityID'];
                                            if(in_array($postalcodeIDVal, $chefPincodeServedArr)) {  ?>
                                        <option data-group='<?php echo $pccityID; ?>' value="<?php echo $postalcodeIDVal; ?>" <?php if($postalcodeIDVal == $customerPincode) { echo 'selected'; } ?>><?php echo $postalcodeNameVal; ?></option>
                                      <?php } } ?>
                                    </select>
                                </div>
                                <span style='color:var(--col-secondary);' id="reqEventLocationErr"></span>
                            </div>

                               <div class="form-input">
                                <h5 style="font-weight: 500">State <sup>*</sup></h5>
                                    <div class="input-box">
                                        <select class="input form-field" name="reqEventState" id="reqEventState" <?php echo $noSessDisabled; ?> onchange="reqEventStateErrHide()">
                                            <option value="">Select</option>
                                            <?php 
                                            $stateSql = $mysqli->query("SELECT * FROM sm_state WHERE stateFlag=1");
                                            while ($stateRow = $stateSql->fetch_assoc()) {
                                                $stateID = $stateRow['stateID'];
                                                $selected = ($stateID == $customerState) ? 'selected' : '';
                                                echo "<option value='$stateID' $selected>{$stateRow['stateName']}</option>";
                                            } 
                                            ?>
                                        </select>
                                    </div>
                                <span style='color:var(--col-secondary);' id="reqEventStateErr"></span>
                                </div>
                            </div>
                           
                            <div class="number-input mt-3">
                               <div>
                                    <h5 style="font-weight: 500">Guests <sup>*</sup></h5>
                                </div>
                                <div class="number-input-in">
                                    <button type="button" onclick="decrease('adult-count'), guestupdate(), calculation();">-</button>
                                    <input type="number" onkeyup="javascript: calculation();" class="adult-count" min="1" value="2" id="reqEventGuest" name="reqEventGuest">
                                    <button type="button" onclick="increase('adult-count'), guestupdate(),calculation();">+</button>
                                </div>
                            </div>
                            <hr>
                            
                            <input id="chefID" name="chefID" type="hidden" value="<?php echo $chefID; ?>"/>
                            <input id="reqEventMenuID" name="reqEventMenuID" type="hidden" value="<?php echo json_encode($_SESSION['partymenu'], TRUE); ?>" />
                            <input id="reqEventPerPersonCost" name="reqEventPerPersonCost" type="hidden" value="<?php echo $dishtotalcost; ?>" />
                            <input id="waitstaffRequired" name="waitstaffRequired" type="hidden" value="<?php echo $partymenuWaitStaffRequiredFrom; ?>" />
                            <input id="waitstaffCharge" name="waitstaffCharge" type="hidden" value="<?php echo $partymenuWaitStaffCharge; ?>" /> 
                            <input id="waitstaffIncluded" name="waitstaffIncluded" type="hidden" value="0"/>
                            <input id="reqEventEstActual" name="reqEventEstActual" type="hidden" value="<?php echo $actualcostForValidation; ?>" />
                            <input id="reqEventEstFrom" name="reqEventEstFrom" type="hidden" value="<?php echo $estfor2From; ?>" />
                            <input id="reqEventEstTo" name="reqEventEstTo" type="hidden" value="<?php echo $estfor2To; ?>" />
                            <input id="actualcostForValidation" name="actualcostForValidation" type="hidden" value="<?php echo $actualcostForValidation; ?>" />
                            <input id="partymenuDuration" name="partymenuDuration" type="hidden" value="<?php echo $partymenuDuration; ?>" />
                            <input id="barMinimumSpend" name="barMinimumSpend" type="hidden" value="<?php echo $partymenuMinimumSpend; ?>" />
                            <input id="barHourlyCharge" name="barHourlyCharge" type="hidden" value="<?php echo $chelpHC; ?>" />
                            <input id="barMinimumVal10Per" name="barMinimumVal10Per" type="hidden" value="<?php echo $partymenuMinimumSpend; ?>" />

                            <div class="chef-menu-cart-text">
                                <ul class="mt-1"> 
                                  
                               <?php if ($chefInterestedIn === 'Chef') { ?>
                                          <li>
                                              <span> Cost Per Person:</span>
                                              <span class="fw-bold" id="">$<?php echo $dishtotalcost; ?></span>
                                          </li>
                                          <?php } ?> 
                                    

                                    <li id="waitstaffli" style="display:none;">
                                        <span>Cooking Assistant charges:<br><small>(<?php echo $partymenuWaitStaffRequiredFrom; ?>+ guests)</small></span>
                                        <span class="fw-bold" id="">$<?php echo number_format($partymenuWaitStaffCharge,2); ?></span>
                                    </li>
                                    <li>
                                        <span> Cost:</span>
                                         <span class="fw-bold" id="estActualShow">$<?php echo $estfor2; ?></span>
                                        <span style="display: none;" class="fw-bold" id="estShow"><?php echo $estShow; ?></span>
                                    </li>
                                    <li style="display:none;">
                                        <span> Convenience Fee (3%):</span>
                                       <?php $feeConvenience = ($estfor2 / 100) * 3;  ?>
                                         <span class="fw-bold" id="convenienceShow">$<?php echo number_format((float)$feeConvenience, 2, '.', ''); ?></span>
                                    </li>
                                    <li style="display:none;">
                                        <span> Total cost:</span>
                                         <?php $totalPlusTax = $estfor2+$feeConvenience;  ?>
                                         <span class="fw-bold" id="totalShow">$<?php echo number_format((float)$totalPlusTax, 2, '.', ''); ?> + sales tax (determined at the time of payment)</span>
                                    </li>
                                </ul>
                            </div>
                            <hr>
                            
                            <!-- Split Payment start -->
                            <div class="chef-details bg-white">
                                <small class="card-text text-uppercase">Opt for Split the bill</small><br>
                                <p class="mt-3">Would you like to split the bill with your guests? <i class="fas fa-question-circle" style="cursor: help;" data-bs-toggle="modal" data-bs-target="#splitbillModal"></i></p>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="optRadio" id="optRadio1" value="Yes" onclick="document.getElementById('optcheckdiv').style.display='block';">
                                        <label class="form-check-label" for="">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="optRadio" id="optRadio2" value="No" onclick="document.getElementById('optcheckdiv').style.display='none';document.getElementById('splitdiv').style.display='none';document.getElementById('optsplit').checked=false;">
                                        <label class="form-check-label" for="inlineRadio2">No</label>
                                    </div>
                                </div>
                               
                                <div class="form-checkbox mt-3 mb-4" id="optcheckdiv" style="display: none;">
                                    <input <?php echo $noSessDisabled; ?> type="checkbox" id="optsplit" name="optsplit" onclick="document.getElementById('splitdiv').style.display=this.checked?'block':'none'; document.getElementById('memberName2').toggleAttribute('required', this.checked); document.getElementById('memberEmail2').toggleAttribute('required', this.checked);document.getElementById('memberCount2').toggleAttribute('required', this.checked);document.getElementById('memberCount1').toggleAttribute('required', this.checked);" data-gtm-form-interact-field-id="0">
                                    <span style="font-size: small;">YES, I agree to opt for Split the bill <a href="<?php echo $pgl_terms; ?>" style="font-size: small;">[T&amp;C]</a>.</span>
                                </div>
                                
                                <div id="splitdiv" style="display: none;">
                                    <div class="form-input">
                                        <small class="card-text text-uppercase">Enter Guest Details</small>
                                    </div> 
                                    
                                    <div class="field_wrapper1">
                                        <div class="row row-cols-xl-2 align-items-center">
                                            <div class="form-input" style="width: 200px;">
                                                <label>Guest Name</label>
                                                <div class="input-box">
                                                    <input class="input" type="text" readonly id="memberName1" name="memberName[]" style="font-size: small;" value="<?php echo $customerFullName; ?>">
                                                </div>
                                            </div>
                                            <div class="form-input" style="width: 200px;">
                                                <label>Guest Email</label>
                                                <div class="input-box">
                                                    <input class="input" type="email" readonly id="memberEmail1" name="memberEmail[]" style="font-size: small;" value="<?php echo $customerUsername; ?>">
                                                </div>
                                            </div>
                                            <div class="form-input" style="width: 100px;">
                                                <label>Guests</label>
                                                <div class="input-box">
                                                    <input class="input" type="number" min='1' id="memberCount1" name="memberCount[]" style="font-size: small;"  placeholder="2" value="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="field_wrapper">
                                        <div class="row row-cols-xl-2 align-items-center">
                                            <div class="form-input" style="width: 200px;">
                                                <label>Guest Name</label>
                                                <div class="input-box">
                                                    <input class="input" type="text" id="memberName2" name="memberName[]" style="font-size: small;" value="">
                                                </div>
                                            </div>
                                            <div class="form-input" style="width: 200px;">
                                                <label>Guest Email</label>
                                                <div class="input-box">
                                                    <input class="input" type="email" id="memberEmail2" name="memberEmail[]" style="font-size: small;" value="">
                                                </div>
                                            </div>
                                             <div class="form-input" style="width: 100px;">
                                                <label>Guests</label>
                                                <div class="input-box">
                                                    <input class="input" type="number" min='1' id="memberCount2" name="memberCount[]" style="font-size: small;"  placeholder="2" value="">
                                                </div>
                                            </div>
                                        </div>
                                    </div> 
                                    <div class="form-input">
                                        <a href="javascript:void(0);" class="add_button text-end" title="Add new members" style="font-size: small;"><i class="fa-solid fa-user-plus"></i> Add Guests</a>
                                    </div>
                                </div>
                            </div>
                            <!-- split bill ends -->
                            <hr>
                            
                            <!-- Additional Details -->
                            <div class="form-input">
                                <label>No. of Burners</label>
                                <div class="input-box">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <select type="text" class="input form-field" id="reqBurners" <?php echo $noSessDisabled; ?> name="reqBurners" onchange="reqBurnersErrHide()">
                                     <option value="">Select</option>
                                     <option value="1">1</option>
                                     <option value="2">2</option>
                                     <option value="3">3</option>
                                     <option value="4">4</option>
                                     <option value="5">5</option>
                                     <option value="6">6</option>
                                  </select>
                                </div>
                                 <span style='color:var(--col-secondary);' id="reqBurnersErr"></span>
                            </div>
                            <div class="form-input">
                                <label>Equipments</label>
                                <select id="reqKitchenVessels" name="reqKitchenVessels[]" class="selectpicker w-100 input" <?php echo $noSessDisabled; ?> data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" title=" --- "  onchange="reqKitchenVesselsErrHide()">
                                   <?php
                                        $smDBName = 'sm_kitchen_appliances_and_cook'; $smFieldPrefix = 'kitchenappliancesandcookware';
                                        $fieldID  = $smFieldPrefix.'ID';
                                        $fieldName = $smFieldPrefix.'Name';
                                        $fieldFlag = $smFieldPrefix.'Flag'; 
                                        $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                        while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                        $smEqFieldName = $erpsmEachTableRow[$fieldName];
                                        $smEqFieldID = $erpsmEachTableRow[$fieldID]; ?>  
                                    <option value="<?php echo $smEqFieldID; ?>"><?php echo $smEqFieldName; ?></option>
                                <?php } ?>
                                </select>
                                <span style='color:var(--col-secondary);' id="reqKitchenVesselsErr"></span>
                                <p class="mt-3"><i class="fas fas fa-circle-info"></i> <span style="font-size: small;">To help your chef/party helper plan and prepare effectively, please list the kitchen equipment available at your home (e.g., stove, oven, microwave, blender, food processor, pots and pans, knives, cutting boards, etc.). This ensures the chef/parety helper can tailor the menu and bring any additional tools if needed.</span></p>
                            </div>
                            <div class="form-input mt-4">
                                <label>Tell us more</label>
                                <div class="number-input-in">
                                    <textarea class="textarea" name="reqCustomerNote" <?php echo $noSessDisabled; ?>  id="reqCustomerNote" rows="4" placeholder="Dietaries, vibe of event - causual, sharing etc, any equipment needed etc"  onkeyup="reqCustomerNoteErrHide()"></textarea>
                                </div>
                                 <span style='color:var(--col-secondary);' id="reqCustomerNoteErr"></span>
                            </div>
                            
                            
                         <?php   $sqlExp = "SELECT distinct EC.exp_id, EC.exp_Name FROM sm_experience_partners EP INNER JOIN sm_experience_category EC ON EP.exp_id = EC.exp_id WHERE EP.citySupported = $cityID AND EP.exppartner_status = 1 AND EP.exppartner_flag = 1";
                         

                         $resultExp = $mysqli->query($sqlExp);
                         $hasAdditionalExperience = ($resultExp && $resultExp->num_rows > 0);
                         ?> 
                 <!-- Additional Experience Section -->
                        <div id="additionalExpSection" style="display:none;">
                            <label>Additional Party Experiences (Magician/Nanny/Dancers etc.)</label>
                            <p class="mt-3">
                                Would you like to add some additional experience to your event?
                                <i class="fas fa-question-circle" style="cursor: help;" data-bs-toggle="modal" data-bs-target="#experiencemodal"></i>
                            </p>
                        
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="expRadio" id="expRadio1" value="Yes">
                                    <label class="form-check-label">Yes</label>
                                </div>
                        
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="expRadio" id="expRadio2" value="No">
                                    <label class="form-check-label">No</label>
                                </div>
                            </div>
                        
                           <div id="optexpdiv" class="mt-3" style="display: none;">
                            <label class="form-label">Select Additional Experiences</label>
                            <div id="experienceCheckboxes"></div> <!-- JS will populate checkboxes here -->
                            </div>

                        </div>


                        
                            <div class="chef-menu-cart-btn mt-4">
                                <span style='color:var(--col-secondary);' id="submitMsgErr"></span>
                                <button type="submit" id="submit" onclick="return confirm('Are you sure you didnt miss anything? You wont be able to modify the booking details once confirmed. Click OK to continue or Cancel to update the booking details.?');"  name="submit"  <?php echo $noSessDisabled; ?> class="btn btn-light" style="background: var(--col-secondary);">Proceed</button>
                                
                                <p class="mt-3" style="font-size: small;"><b>Note:</b><br>a. Please be aware that this is only an estimate. The Chef/Party Helper will provide the final price after review. You will not be charged until you and the Chef/Party Helper agree on the pricing and you receive a payment link from the Chef.<br>
                                b. The estimate includes the cost of groceries.<br>c. 3% convenience fee will be applied by the payment aggregator at the time of payment.</p>
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
                <?php } ?>
            </div>
        </section>
        <!---->
    </main>
    <!---->
    
    <!-- Split bill modal start -->
    <div class="modal fade" id="splitbillModal" aria-labelledby="splitbillModalLabel">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Split Bill - Cost Sharing Info</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- <p><b>Want to share the cost with your guests?</b><br>Enter their details now to enable bill splitting. Once your chef confirms the menu and pricing, you’ll be able to update the split—whether equally or customized—before we send individual payment links to each guest. As the organizer, you’ll have full control over how the bill is divided. Please note that you will NOT be able to add additional guests with whom the bill can be split once you book the Chef. Any additional payment link for this booking will be sent to the organizer.</p> -->
                   <p><b> Want to split the cost with your guests?</b><br>
Enter their details now to enable bill splitting. The bill will be divided based on the number of guests associated with each email address relative to the total guest count.</p><br>
<p>Once your chef confirms the menu and pricing, the split will be finalized accordingly.</p><br>
<p><b>Please note:</b> After booking the chef, you will not be able to add new guests for bill splitting. Any additional payments related to this booking will be sent directly to the organizer.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Split bill modal end -->
    
    
     <!-- Additional Experiences modal start -->
    <div class="modal fade" id="experiencemodal" aria-labelledby="experiencemodalLabel">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Additional Party Experiences</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- <p><b>Want to share the cost with your guests?</b><br>Enter their details now to enable bill splitting. Once your chef confirms the menu and pricing, you’ll be able to update the split—whether equally or customized—before we send individual payment links to each guest. As the organizer, you’ll have full control over how the bill is divided. Please note that you will NOT be able to add additional guests with whom the bill can be split once you book the Chef. Any additional payment link for this booking will be sent to the organizer.</p> -->
                   <p><b> Want to have chef experience and something else?</b><br>
Connect with our partners like magician, Nanny, Poet, Dancers and Singers who can make your party even more special</p><br>
<p>Once you make the booking, we will share partner information with you (based on your selection) and you can discuss with them directly to decide on next steps for these party experiences for your event</p><br>

                </div>
            </div>
        </div>
    </div>
    <!--  Additional Experiences modal end -->

    <!-- Footer -->
    <?php include('include-footer.php'); ?>
    <!---->

    <!-- Script -->
    <script src="<?php echo $domainName; ?>/js/jquery-3.6.0.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/bootstrap.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/mulit-select.js"></script>
    <script src="<?php echo $domainName; ?>/assets/vendor/libs/bootstrap-select/bootstrap-select.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <!-- <script src="<?php echo $domainName; ?>/js/select2.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
          
   <script> 
        $(function() {
            // var userInitiated = false;

            $('#reqEventCity').on('change', function (event) {
                var val = $(this).val();
                var sub = $('#reqEventLocation');

               // $('#reqEventLocation').val('').prop('selectedIndex', 0); 
               //   $('#reqEventLocation').val(''); // Reset pincode value

                 if (event.originalEvent) {
                    $('#reqEventLocation').val('');
                }   

        
                $('option', sub).filter(function(){
                    if (
                         $(this).attr('data-group') === val 
                      || $(this).attr('data-group') === 'SHOW'
                    ) {
                      if ($(this).parent('span').length) {
                        $(this).unwrap();
                      }
                    } else {
                      if (!$(this).parent('span').length) {
                        $(this).wrap( "<span>" ).parent().hide();
                      }
                    }
                });
                // var userInitiated = true;
            });
            $('#reqEventCity').trigger('change');
        });
    </script>
      
        <script>
        function calculation(){ 
            var totalGuest    = parseInt(document.getElementById('reqEventGuest').value);
            var perpersoncost = document.getElementById('reqEventPerPersonCost').value;

            var wscount    = document.getElementById('waitstaffRequired').value;
            var wsamt = parseInt(document.getElementById('waitstaffCharge').value);
            var chefInterestedIn = '<?php echo $chefInterestedIn; ?>';

            if (isNaN(wsamt)) { wsamt = 0; }

            if(totalGuest == 0 || totalGuest <= 0) {
                totalGuest = 1;
                document.getElementById('reqEventGuest').value = totalGuest;
            }

            totalDays  = 1;

            var minimumMust    = parseInt(document.getElementById('barMinimumVal10Per').value);  
             var reqEventEstActual =0;
            
                      if (chefInterestedIn === 'Chef') {
            reqEventEstActual = perpersoncost*totalGuest*totalDays;
            
           
                      }
            else{
                reqEventEstActual=perpersoncost*1;
                
                
                
            }
  
            
             if(minimumMust == reqEventEstActual) {
            reqEventEstActual = reqEventEstActual;
             }
            if(minimumMust < reqEventEstActual) {
             reqEventEstActual = reqEventEstActual;
            }
            if(minimumMust > reqEventEstActual) {
             reqEventEstActual = minimumMust;
            }
            
            
            
            if(wscount > 0 && wsamt > 0) {
            if(wscount < totalGuest){ 
                 document.getElementById("waitstaffli").style.display   = "block"; 
                 document.getElementById("waitstaffli").style.className = "d-flex";
                 document.getElementById("waitstaffIncluded").value     = 1; 
                 reqEventEstActual                                      = reqEventEstActual+wsamt;
            }
            if(wscount == totalGuest){
               document.getElementById("waitstaffli").style.display = "block"; 
               document.getElementById("waitstaffli").className     = "d-flex";
               document.getElementById("waitstaffIncluded").value   = 1; 
               reqEventEstActual                                    = reqEventEstActual+wsamt;
            }
            if(wscount > totalGuest){
                document.getElementById("waitstaffli").style.display = "none";
                var li = document.getElementById("waitstaffli");
                li.classList.remove("d-flex");
                document.getElementById("waitstaffIncluded").value = 0; 
            }
            }
            if(wscount == 0) {
                document.getElementById("waitstaffli").style.display = "none";
                var li = document.getElementById("waitstaffli");
                li.classList.remove("d-flex");
                document.getElementById("waitstaffIncluded").value = 0; 
            } 
            if(wsamt == 0) {
                document.getElementById("waitstaffli").style.display = "none";
                var li = document.getElementById("waitstaffli");
                li.classList.remove("d-flex");
                document.getElementById("waitstaffIncluded").value = 0; 
            } 
                
            var reqPercentAmt   =  (reqEventEstActual * 5 / 100); 
            var reqEventEstFrom = reqEventEstActual-reqPercentAmt;
            reqEventEstFrom     = Math.round(reqEventEstFrom);
            var reqEventEstTo   = reqEventEstActual+reqPercentAmt;
            reqEventEstTo       = Math.round(reqEventEstTo);

            document.getElementById("reqEventEstActual").value = reqEventEstActual;
            document.getElementById("reqEventEstFrom").value   = reqEventEstFrom;
            document.getElementById("reqEventEstTo").value     = reqEventEstTo;
            document.getElementById("estShow").innerHTML       = 'from $'+reqEventEstFrom+' to $'+reqEventEstTo;
            document.getElementById("estActualShow").innerHTML = '$'+reqEventEstActual.toFixed(2);

             var convenienceAmt   =  (reqEventEstActual * 3 / 100);
             var totalAmt   =  reqEventEstActual+convenienceAmt; 
             document.getElementById("convenienceShow").innerHTML = '$'+convenienceAmt.toFixed(2); 
             document.getElementById("totalShow").innerHTML = '$'+totalAmt.toFixed(2); 
        }
        </script>



<script type="text/javascript">
function reqEventAddressline1ErrHide(){
    document.getElementById("reqEventAddressline1Err").innerHTML = ""; 
}
function reqEventAddressline2ErrHide(){
    document.getElementById("reqEventAddressline2Err").innerHTML = ""; 
}
function reqEventCityErrHide(){
    document.getElementById("reqEventCityErr").innerHTML = ""; 
}
function reqEventLocationErrHide(){
    document.getElementById("reqEventLocationErr").innerHTML = ""; 
}

function reqEventStateErrHide(){
    document.getElementById("reqEventStateErr").innerHTML = "";
}
function reqDietaryRequirementErrHide(){
    document.getElementById("reqDietaryRequirementErr").innerHTML = "";
}
function reqBurnersErrHide(){
    document.getElementById("reqBurnersErr").innerHTML = "";
}
function reqKitchenVesselsErrHide(){
    document.getElementById("reqKitchenVesselsErr").innerHTML = "";
}
function reqCustomerNoteErrHide(){
    document.getElementById("reqCustomerNoteErr").innerHTML = "";
}
</script>

        <script type="text/javascript">
        function guestupdate() {
            if(document.getElementById('reqEventGuest').value == 0) { document.getElementById('reqEventGuest').value = 1; }
        }
        </script>


            <script>
    $(document).ready(function(){
        var maxField = 10; //Input fields increment limitation
        var addButton = $('.add_button'); //Add button selector
        var wrapper = $('.field_wrapper'); //Input field wrapper
       
        var fieldHTML = '<div class="row row-cols-xl-2 align-items-center"><div class="form-input" style="width: 200px;"><label>Guest Name</label><div class="input-box"><input class="input" type="text" name="memberName[]"></div></div><div class="form-input" style="width: 200px;"><label>Guest Email</label><div class="input-box"><input class="input" type="email" name="memberEmail[]" style="font-size: small;"></div></div><div class="form-input" style="width: 100px;"><label>Guests</label><div class="input-box"><input class="input" min="1" type="number" name="memberCount[]" style="font-size: small;" placeholder="2"></div></div><a href="javascript:void(0);" class="remove_button ms-1 p-0" style="width: 20px;"><i class="fa-solid fa-user-minus"></i></a></div>';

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

<script type="text/javascript">
  function validation() { 

     var reqEventAddressline1 = document.getElementById('reqEventAddressline1').value;
     var reqEventAddressline2 = document.getElementById('reqEventAddressline2').value;
     var reqEventCity         = document.getElementById('reqEventCity').value;
     var reqEventLocation     = document.getElementById('reqEventLocation').value;
     var reqEventState        = document.getElementById('reqEventState').value;
     var reqBurners           = document.getElementById('reqBurners').value;
     var reqKitchenVessels    = document.getElementById('reqKitchenVessels').value;
     var reqCustomerNote      = document.getElementById('reqCustomerNote').value;


    const regAddress = /<script\b[^>]*>([\s\S]*?)<\/script\b[^>]*>/gm;
    if (reqEventAddressline1 === "") {
        document.getElementById("reqEventAddressline1Err").innerHTML = "Please Enter Address Line 1...!";
       // document.getElementById("reqEventAddressline1").focus();
        return false;
    } 
    if(regAddress.test(reqEventAddressline1)) {
        document.getElementById("reqEventAddressline1Err").innerHTML = "Invalid Address Line 1...!";
        document.getElementById("reqEventAddressline1").focus();
        return false;
    } 
   
    if(regAddress.test(reqEventAddressline2)) {
        document.getElementById("reqEventAddressline2Err").innerHTML = "Invalid Address Line 2...!";
        document.getElementById("reqEventAddressline2").focus();
        return false;
    }  

    if (reqEventCity == "" || reqEventCity == 0) {
        document.getElementById("reqEventCityErr").innerHTML = "Please select city...!";
        document.getElementById("reqEventCity").focus();
        return false;
    } 
    if(reqEventLocation == '' || reqEventLocation == 0) {
        document.getElementById('reqEventLocationErr').innerHTML = 'Please select event postal code...!';
        document.getElementById('reqEventLocation').focus();
        return false;
    }
    if (reqEventState == "" || reqEventState == 0) {
        document.getElementById("reqEventStateErr").innerHTML = "Please select state...!";
        document.getElementById("reqEventState").focus();
        return false;
    } 


    if (reqBurners == "" || reqBurners == 0 || reqBurners == 'undefined') {
        document.getElementById("reqBurnersErr").innerHTML = "Please select No. of burners...!";
        document.getElementById("reqBurners").focus();
        return false;
    } 
   
    if (reqKitchenVessels == "" || reqKitchenVessels == 0) {
        document.getElementById("reqKitchenVesselsErr").innerHTML = "Please select Kitchen Equipments...!";
        document.getElementById("reqKitchenVessels").focus();
        return false;
    }

    if (reqCustomerNote == "" || reqCustomerNote == 0) {
        document.getElementById("reqCustomerNoteErr").innerHTML = "Please Enter Notes...!";
        document.getElementById("reqCustomerNote").focus();
        return false;
    } 
    if(regAddress.test(reqCustomerNote)) {
        document.getElementById("reqCustomerNoteErr").innerHTML = "Invalid Summary...!";
        document.getElementById("reqCustomerNote").focus();
        return false;
    } 
    

    var minimumMust = parseInt(document.getElementById('barMinimumVal10Per').value); 
    var actualcost  = parseInt(document.getElementById('actualcostForValidation').value);   
    if(actualcost < minimumMust){
        document.getElementById('submitMsgErr').innerHTML = 'Minimum spend must be $'+minimumMust;
        return false;
    }
    if(actualcost >= minimumMust){
        document.getElementById('submitMsgErr').innerHTML = '';
    }
}
</script> 

        <script>
            $(document).ready(function() {
                $('.postalcodeSearch').select2({
                    placeholder: 'Please enter your postal code'
                });
            });
        </script>
        
        
<script>
document.addEventListener('DOMContentLoaded', function() {
    const citySelect = document.getElementById('reqEventCity');
    const expSection = document.getElementById('additionalExpSection');
    const expDiv = document.getElementById('optexpdiv');
    const expCheckboxContainer = document.getElementById('experienceCheckboxes');
    const expRadioYes = document.getElementById('expRadio1');
    const expRadioNo = document.getElementById('expRadio2');

    function resetExperiences() {
        expCheckboxContainer.innerHTML = '';
        expDiv.style.display = 'none';
        expRadioYes.checked = false;
        expRadioNo.checked = false;
    }

    // Handle city change
    citySelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const cityID = this.value;
        const hasExp = selectedOption.dataset.hasExp === '1';


        var stateID = selectedOption.getAttribute("data-state-id");

            if (stateID) {
                // set the state dropdown
                document.getElementById("reqEventState").value = stateID;
            } 
            
        // Show or hide the section
        if (!cityID || !hasExp) {
            expSection.style.display = 'none';
            resetExperiences();
            return;
        }
           
        expSection.style.display = 'block';
        resetExperiences(); // reset radios and checkboxes

        // Fetch experiences
        fetch('/get-experiences-by-city.php?cityID=' + cityID)
            .then(res => res.json())
            .then(data => {
                if (!data || data.length === 0) return;

                // Populate checkboxes
                expCheckboxContainer.innerHTML = '';
                data.forEach(exp => {
                    const safeId = 'exp_' + exp.exp_id;
                
                    expCheckboxContainer.insertAdjacentHTML('beforeend', `
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="expOptions[]"
                                   value="${exp.exp_id}"
                                   id="${safeId}">
                            <label class="form-check-label" for="${safeId}">
                                ${exp.exp_Name}
                            </label>
                        </div>
                    `);
                });

                // If Yes is already selected, show checkboxes
                if (expRadioYes.checked) {
                    expDiv.style.display = 'block';
                }
            })
            .catch(err => console.error('Error loading experiences:', err));
    });

    // Show checkboxes when Yes clicked
    expRadioYes.addEventListener('click', () => {
        if (expCheckboxContainer.children.length > 0) {
            expDiv.style.display = 'block';
        }
    });

    // Hide checkboxes when No clicked
    expRadioNo.addEventListener('click', () => {
        expDiv.style.display = 'none';
    });

    // Trigger city change on page load to populate default city
    citySelect.dispatchEvent(new Event('change'));
});


</script>







    </body>
</html>