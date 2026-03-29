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

        $chefPincodeServed  = $chefRow['chefPincodeServed'];
              $chefPincodeServedArr = array();
            if($chefPincodeServed != "") {
                $chefPincodeServedArr = json_decode($chefPincodeServed, TRUE);
            }

        $chefInterestedIn    = trim($chefRow['chefInterestedIn']); 
        $chefHourlyCharges   = $chefRow['chefHourlyCharges'];

        $chefFirstName       = trim($chefRow['chefFirstName']);
        $chefFirstNameUrl    = str_replace(' ', '-', strtolower($chefFirstName));
        $chefFirstNameUrl = clean($chefFirstNameUrl);

        $chefLastName            = $chefRow['chefLastName'];
              $chefLastNameUrl = str_replace(' ', '-', strtolower($chefLastName)); 
                                $chefLastNameUrl = clean($chefLastNameUrl);

        $chefAreasofexpertiseDetails = $chefRow['chefAreasofexpertiseDetails'];
        $chefAreasofexpertiseDetailsArr = array();
        if($chefAreasofexpertiseDetails  != ''){
            $chefAreasofexpertiseDetailsArr = json_decode($chefAreasofexpertiseDetails, TRUE);
        }

        $barHC               = $chefAreasofexpertiseDetailsArr['bartenderHourlyCharges'];
        $barMS               = $chefAreasofexpertiseDetailsArr['bartenderMinimumSpend'];

        $nutriHC             = $chefAreasofexpertiseDetailsArr['nutritionistHourlyCharges'];
        $nutriMS             = $chefAreasofexpertiseDetailsArr['nutritionistMinimumSpend'];

        $chelpHC             = $chefAreasofexpertiseDetailsArr['cookinghelpHourlyCharges'];
        $chelpMS             = $chefAreasofexpertiseDetailsArr['cookinghelpMinimumSpend']; 

        $chelpMinimumVal10Per  = $chelpMS - ((10 / 100) * $chelpMS);
        $actualCost          = 2*$chelpHC; //2 hours * hourly charge

        $estPercentage       = 20;
        $estfor2             = $actualCost;
        $estPercentageAmt    = ($estPercentage / 100) * $estfor2;
        $estfor2From         = $estfor2-$estPercentageAmt;
        $estfor2To           = $estfor2+$estPercentageAmt;
        $estShow             = '';

    }
}


    if(!isset($_SESSION['pf-customerDetails'])) {
        $_SESSION['redirectTo'] = $pgl_cooking_help_booking."/".$chefLastNameUrl."/".$chefUniqueID; 
        $noSessDisabled = 'disabled'; 
        // $disabledLoginMsg = '<p class="text-danger">Kindly login to continue booking. <a href="'.$pgl_user_login.'"/logintocontinue">Login Here</a></p><br>';
        //$disabledLoginMsg = '<div class="alert alert-warning alert-container mb-3" role="alert"><span style="font-size: small;">You need to login to proceed with a booking.<br><a style="font-size: small;" href="'.$pgl_user_login.'/logintocontinue">Click here to Login</a></span></div>';
        $disabledLoginMsg = '<div class="alert alert-dark text-center my-5 p-5" role="alert"><h5 class="mb-3"><i class="fas fa-exclamation-triangle"></i> You need to login to proceed with a booking.</h5><a href="'.$pgl_user_login.'/logintocontinue"><h4>Click here to Login</h4></a></div>';
    }
     if(isset($_SESSION['pf-customerDetails'])) {
        unset($_SESSION['redirectTo']); 
        $noSessDisabled = '';
        $disabledLoginMsg = '';
    }

    if(!isset($_SESSION['slots']) && !isset($_POST['submit'])) {
        header("Location: ".$pgl_chef_profile."/".$chefLastNameUrl."/".$chefUniqueID); exit; 
    }
    if(isset($_POST['slotsubmit']) && isset($_SESSION['slots'])){
       $selecteddate           = $_SESSION['slots']['selecteddate'];
       $selectedtime           = $_POST['freeTimeSlots'];
       $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$selectedtime'");
       $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
       $timeSlot               = $preferredtimeofworkRow['preferredtimeofworkName']; 
      // unset($_SESSION['slots']);
        $_SESSION['slots']['selectedtimeslot'] = $selectedtime;
        header("Location: ".$pgl_cooking_help_booking."/".$chefLastNameUrl."/".$chefUniqueID); exit;
    }
     if(isset($_SESSION['slots'])){
       $selecteddate           = $_SESSION['slots']['selecteddate'];
       $selectedtime           = $_SESSION['slots']['selectedtimeslot'];
       $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$selectedtime'");
       $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
       $timeSlot               = $preferredtimeofworkRow['preferredtimeofworkName']; 
       // unset($_SESSION['slots']);
    }


    if(isset($_POST['submit'])){
            //echo "<pre>"; print_r($_POST); exit;
        if(!$_SESSION['pf-customerDetails']) {
            $_SESSION['redirectTo'] = $pgl_cooking_help_booking."/".$chefLastNameUrl."/".$chefUniqueID; 
            header("Location: ".$pgl_user_login."/logintocontinue"); exit; 
        }
        $customerID            = $_SESSION['pf-customerDetails']['customerID'];
        $chefID                = $_POST['chefID'];
        $reqEventMenuID        = $_POST['reqEventMenuID'];
        $reqEventMenuDetails   = $_POST['reqEventMenuDetails'];
        $reqEventExperience    = $_POST['reqEventExperience']; 
        $reqEventLocation      = $_POST['reqEventLocation'];
        
        if($reqEventExperience == 'One Time') { 
            $reqEventDates         = $_POST['reqEventDates1'];
            $reqEventDays          = 1; 
        }
        if($reqEventExperience == 'Multi Day') { 
            $reqEventDates         = $_POST['reqEventDates2'];
            $reqEventDaysExp       = explode(',',$reqEventDates); 
            $reqEventDays          = count($reqEventDaysExp); 
        } 
        $reqEventGuest         = $_POST['reqEventGuest'];
        $reqEventPerPersonCost = 0;
        $reqEventEstActual     = $_POST['reqEventEstActual'];
        $reqEventEstFrom       = $_POST['reqEventEstFrom'];
        $reqEventEstTo         = $_POST['reqEventEstTo'];
        $reqChefStatus         = 'Pending';
        $reqOtherDetails       = '';
        $reqCreatedDate        = date('Y-m-d h:i:s');
        $reqModifiedDate       = date('Y-m-d h:i:s');
        $reqStatus             = 1;
        $reqFlag               = 1;

        $reqUniqueID             = substr(str_shuffle('0123456789'),1,6); //substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,10);
        $reqUniqueID             = 'BK'.$customerID.$chefID.$reqUniqueID; //strtoupper($reqUniqueID);

        $reqEventType            = 'Cooking Help';
        $reqEventHourlyCharge    = $_POST['barHourlyCharge'];
        $reqEventActualDuration  = $_POST['reqTotalHours'];
        $durationPercent         = (20 / 100) * $reqEventActualDuration1;
        $reqEventDurationFrom    = 0;
        $reqEventDurationTo      = 0;

        $reqDietaryRequirement = ''; //json_encode($_POST['reqDietaryRequirement'], TRUE);
        $reqBurners            = $_POST['reqBurners'];
        $reqKitchenVessels     = json_encode($_POST['reqKitchenVessels'], TRUE);
        $reqCustomerNote       = $_POST['reqCustomerNote'];
        $reqCustomerNote = str_replace('"','\"',$reqCustomerNote);
        $reqCustomerNote = str_replace("'","\'",$reqCustomerNote);
        $reqCustomerNote = htmlspecialchars("$reqCustomerNote", ENT_QUOTES);

        $reqEventTime = $_POST['reqEventTime'];
        $reqEventHours = $_POST['reqEventHours'];

        $reqEventAddressline1 = $_POST['reqEventAddressline1'];
        $reqEventAddressline1 = str_replace('"','\"',$reqEventAddressline1);
        $reqEventAddressline1 = str_replace("'","\'",$reqEventAddressline1);
        $reqEventAddressline2 = $_POST['reqEventAddressline2'];
        $reqEventAddressline2 = str_replace('"','\"',$reqEventAddressline2);
        $reqEventAddressline2 = str_replace("'","\'",$reqEventAddressline2);
        
        $reqEventState        = $_POST['reqEventState'];

         $reqEventCityID       = trim($_POST['reqEventCity']);
        $citySql              =  $mysqli->query("SELECT * FROM sm_city WHERE cityID=$reqEventCityID");
        $cityRow              = mysqli_fetch_array($citySql);
        $reqEventCityName     = $cityRow['cityName'];

        $request3CMSql = $mysqli->query("INSERT INTO booking_request_temp (reqUniqueID, customerID, chefID, reqEventType, reqEventMenuID, reqEventMenuDetails, reqEventExperience, reqEventLocation,  reqEventAddressline1, reqEventAddressline2, reqEventCityID, reqEventCityName, reqEventState , reqEventDates, reqEventTime, reqEventHours, reqEventDays, reqEventGuest, reqEventPerPersonCost, reqEventHourlyCharge, reqEventEstActual, reqEventEstFrom, reqEventEstTo, reqEventActualDuration, reqEventDurationFrom, reqEventDurationTo, reqDietaryRequirement, reqBurners, reqKitchenVessels, reqCustomerNote, reqChefStatus, reqOtherDetails, reqCreatedDate, reqModifiedDate, reqStatus, reqFlag) VALUES ('$reqUniqueID', '$customerID', '$chefID', '$reqEventType',  '$reqEventMenuID' , '$reqEventMenuDetails' , '$reqEventExperience', '$reqEventLocation', '$reqEventAddressline1', '$reqEventAddressline2', '$reqEventCityID', '$reqEventCityName' , '$reqEventState' , '$reqEventDates', '$reqEventTime' , '$reqEventHours' , '$reqEventDays', '$reqEventGuest', '$reqEventPerPersonCost', '$reqEventHourlyCharge' , '$reqEventEstActual', '$reqEventEstFrom', '$reqEventEstTo', '$reqEventActualDuration', '$reqEventDurationFrom', '$reqEventDurationTo' , '$reqDietaryRequirement', '$reqBurners', '$reqKitchenVessels', '$reqCustomerNote', '$reqChefStatus', '$reqOtherDetails', '$reqCreatedDate', '$reqModifiedDate', '$reqStatus', '$reqFlag')");
        $request3CMLastID =  $mysqli->insert_id;

        if($request3CMSql == true) {
             unset($_SESSION['pf-cart']); unset($_SESSION['slots']);
             // header("Location: ".$pgl_chef_3course."/".$chefLastNameUrl."/".$tcmNameValUrl."/".$tcmIDVal."/reqsuccess"); exit;
            header("Location: ".$pgl_booking_confirmation."/".$reqUniqueID."/confirmation"); exit;
        }
        if($request3CMSql == true) {
             header("Location: ".$pgl_cooking_help_booking."/".$chefLastNameUrl."/".$chefUniqueID."/reqfailed"); exit;
        }

    }

if(!isset($_SESSION['slots'])) {
  header("Location: ".$pgl_chef_1time_slot."/cooking-help/".$chefLastNameUrl."/".$chefUniqueID); exit; 
}
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Book Cooking Help | Platesfull</title>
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
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/auto-suggestion.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/platesfull-app.css">
    <style>
        .btn { border : var(--2px) solid var(--col-border); }
        .btn:hover { color: var(--col-primary); background: var(--col-white); border: var(--2px) solid var(--col-primary); }
        .dropdown-menu { --bs-dropdown-link-active-bg: var(--col-bg-primary-light) ; }
        .bootstrap-select .dropdown-toggle::after { display: none; }
        .filter-option-inner-inner { font-family: var(--font-heading); font-size: var(--font-normal); font-weight: var(--font-500); }
        .bootstrap-select .dropdown-menu.inner a[aria-selected="true"] { background: var(--col-bg-primary-light) !important; }
        .light-style .bootstrap-select .dropdown-toggle { height: var(--48px); color: var(--col-text); font-family: var(--font-heading); font-size: var(--font-normal); font-weight: var(--font-500); border: var(--2px) solid var(--col-border); }

        .form-check-input:checked { background-color: #220934; border-color: #ede2ff; }

        body.booking-theme {
            font-family: 'DM Sans', sans-serif;
            background: radial-gradient(circle at top right, #f3efe8 0%, #fbfaf7 38%, #ffffff 100%);
        }

        body.booking-theme .main {
            padding-top: 8px;
        }

        body.booking-theme .section-chef-menu .container {
            background: #fff;
            border: 1px solid rgba(24, 44, 77, 0.12);
            border-radius: 18px;
            box-shadow: 0 14px 30px rgba(24, 44, 77, 0.08);
            padding: 18px;
        }

        body.booking-theme .section-chef-menu-title h3 {
            font-family: 'Playfair Display', serif;
            color: #ffffff;
        }
    </style>
</head>

<body class="booking-theme">

       <!--Preloader-->
    <?php include('include-preloader.php'); ?>
    <!---->

    <!-- Scroll Top -->
    <div class="scroll-top" data-target="html">
        <i class="fas fa-chevron-up"></i>
    </div>
    <!---->

    <!-- Header -->
    <header class="site-header">
        <div class="site-header-inner">
            <a href="/" class="logo">
                <span class="logo-text">Platesfull</span>
            </a>
            <nav id="main-nav" class="nav">
                <a href="/" class="nav-link">Home</a>
                <a href="/our-chefs" class="nav-link">Our Chefs</a>
                <a href="/our-menus" class="nav-link">Our Menus</a>
                <a href="/customer-enquiry" class="nav-link">Book Now</a>
                <a href="/pricing" class="nav-link">Pricing</a>
                <a href="/faq" class="nav-link">FAQ</a>
                <div class="nav-mobile-actions">
                    <?php if (isset($_SESSION['pf-customerDetails'])): ?>
                        <a href="/my-account" class="nav-link">
                            Welcome, <?php echo htmlspecialchars($_SESSION['pf-customerDetails']['customerFirstName']); ?>
                        </a>
                        <a href="/user-login/logout/clear" class="btn btn-primary btn-sm">Logout</a>
                    <?php else: ?>
                        <a href="/user-login" class="nav-link">Login</a>
                        <a href="/user-signup" class="btn btn-primary btn-sm">Sign Up</a>
                    <?php endif; ?>
                </div>
            </nav>
            <div class="header-actions">
                <?php if (isset($_SESSION['pf-customerDetails'])): ?>
                    <a href="/my-account" class="nav-link">
                        Welcome, <?php echo htmlspecialchars($_SESSION['pf-customerDetails']['customerFirstName']); ?>
                    </a>
                    <a href="/user-login/logout/clear" class="btn btn-primary btn-sm">Logout</a>
                <?php else: ?>
                    <a href="/user-login" class="nav-link">Login</a>
                    <a href="/user-signup" class="btn btn-primary btn-sm">Sign Up</a>
                <?php endif; ?>
            </div>
            <button type="button" class="header-menu-btn" aria-label="Toggle menu" aria-expanded="false" onclick="toggleMobileMenu()">
                <span class="header-menu-icon"></span>
            </button>
        </div>
    </header>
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
                                <h3>Cooking Help</h3>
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
                       <form id="form3cm" name="form3cm" action="<?php echo $pgl_cooking_help_booking; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" method="POST" onsubmit="return validation()">
                        <div class="chef-menu-cart">
                             <?php // echo $disabledLoginMsg; ?> 
                            <h4 class="mb-3">Cooking Help Booking Summary:</h4>
                           <!--  <div class="form-input">
                                <label>Experience</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" <?php echo $noSessDisabled; ?> name="reqEventExperience" id="expOnetime" value="One Time" checked onclick='javascript:datepickselect();'>
                                    <label class="form-check-label" for="expOnetime">One Time</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio"  <?php echo $noSessDisabled; ?> name="reqEventExperience" id="expMultiday" value="Multi Day" onclick='javascript:datepickselect();'>
                                    <label class="form-check-label" for="expMultiday">Multi Day</label>
                                </div>
                            </div> -->

                             <label>Event Date : <small class="fw-normal"><?php echo $selecteddate; ?></small></label>
                            <label>Event Time : <small class="fw-normal"><?php echo substr($timeSlot, 0, 4); ?></small></label>

                             <input class="form-check-input" type="hidden" name="reqEventExperience" id="expOnetime" value="One Time">

                            <input class="input event-date" id="flatpickr-date11"  <?php echo $noSessDisabled; ?> name="reqEventDates1" type="hidden" placeholder="Select event date" readonly value="<?php echo $selecteddate; ?>" required/>

                            <input class="input form-field" type="hidden" id="reqEventTime" name="reqEventTime" value="<?php echo $selectedtime; ?>" required/>
                            <input class="input form-field" type="hidden" readonly  <?php echo $noSessDisabled; ?> id="reqEventTime1" name="reqEventTime1" value="<?php echo $timeSlot; ?>" required/>

                           

                            <div id="eventAddress" style="display: block;">
                             <?php $customerAddressline1 = $customerAddressline2 = $customerCityName = ''; $customerState = 43;
                             if(isset($_SESSION['pf-customerDetails'])) {
                                        $customerAddressline1 = $_SESSION['pf-customerDetails']['customerAddressline1']; 
                                        $customerAddressline2 = $_SESSION['pf-customerDetails']['customerAddressline2'];
                                        $customerCityName = $_SESSION['pf-customerDetails']['customerCityName'];
                                        $customerState = $_SESSION['pf-customerDetails']['customerState'];
                                        $customerCityID = $_SESSION['pf-customerDetails']['customerCityID'];
                                        $customerPincode = $_SESSION['pf-customerDetails']['customerPincode'];
                                    }
                                ?>
                                <div class="form-input">
                                    <label>Address Line 1 <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box">
                                        <input class="input" type="text" <?php echo $noSessDisabled; ?> name="reqEventAddressline1" id="reqEventAddressline1" required value="<?php echo $customerAddressline1; ?>">
                                    </div>
                                </div>
                                <div class="form-input">
                                    <label>Address Line 2</label>
                                    <div class="input-box">
                                        <input class="input" type="text" <?php echo $noSessDisabled; ?> name="reqEventAddressline2" id="reqEventAddressline2" value="<?php echo $customerAddressline2; ?>">
                                    </div>
                                </div>
                                <!-- <div class="form-input"> 
                                    <label>City <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box">
                                        <input class="input" type="text" <?php echo $noSessDisabled; ?> name="reqEventCity" id="reqEventCity" required value="<?php echo $customerCityName; ?>">
                                    </div>
                                </div> -->

                                  <div class="form-input">
                                <label>Event City <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <select type="text" class="input form-field" <?php echo $noSessDisabled; ?> id="reqEventCity" name="reqEventCity" required>
                                     <option value="">Select</option>
                                         <?php
                                                $smDBNameCity    = 'sm_city'; $smFieldPrefix = 'city';
                                                $fieldID     = $smFieldPrefix.'ID';
                                                $fieldName   = $smFieldPrefix.'Name';
                                                $fieldFlag   = $smFieldPrefix.'Flag'; 
                                                $fieldStatus = $smFieldPrefix.'Status';
                                                $a = 1;
                                                $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBNameCity WHERE $fieldFlag=1 AND $fieldStatus=1 AND cityForBooking=1");
                                                while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                    $smFieldName = $erpsmEachTableRow[$fieldName];
                                                    $smFieldID = $erpsmEachTableRow[$fieldID];?>  
                                            <option value="<?php echo $smFieldID; ?>" <?php if($smFieldID == $customerCityID) { echo 'selected'; } ?>><?php echo $smFieldName; ?></option>
                                            <?php } ?>
                                  </select>
                                </div>
                            </div>

                            <div class="form-input">
                                <label>Event Postal Code <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <input type="text" class="input form-field" id="customerPincode" name="customerPincode" placeholder="Enter Postal code" autocomplete="off" disabled>
                                    <div id="suggestionsBox" class="suggestions-box"></div>
                                    <!-- Suggestions will be populated here -->
                                    <input type="hidden" id="reqEventLocation" name="reqEventLocation">
                                    <!-- <select type="text" class="input form-field" <?php echo $noSessDisabled; ?> id="reqEventLocation" name="reqEventLocation" required>
                                     <option value="" data-group="SHOW">Select</option>
                                        <?php $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1");
                                        while($postalcodeRow   = mysqli_fetch_array($postalcodeSql)) {
                                            $postalcodeIDVal   = $postalcodeRow['postalcodeID'];
                                            $postalcodeNameVal = $postalcodeRow['postalcodeName'];
                                             $postalcodeArea = $postalcodeRow['postalcodeArea'];
                                             $pccityID = $postalcodeRow['cityID']; 
                                            if(in_array($postalcodeIDVal, $chefPincodeServedArr)) { ?> 
                                        <option data-group='<?php echo $pccityID; ?>' value="<?php echo $postalcodeIDVal; ?>" <?php if($postalcodeIDVal == $customerPincode) { echo 'selected'; } ?>><?php echo $postalcodeNameVal; ?></option>
                                      <?php } } ?>
                                  </select> -->
                                </div>
                            </div>

                                <div class="form-input">
                                    <label>State <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box">
                                        <select type="text" class="input form-field" <?php echo $noSessDisabled; ?> name="reqEventState" id="reqEventState" required>
                                        <option value="">Select</option>
                                        <?php $stateSql = $mysqli->query("SELECT * FROM sm_state WHERE stateFlag=1");
                                            while($stateRow   = mysqli_fetch_array($stateSql)) {
                                                $stateIDVal   = $stateRow['stateID'];
                                                $stateNameVal = $stateRow['stateName']; ?>
                                            <option value="<?php echo $stateIDVal; ?>" <?php if($stateIDVal == $customerState) { echo 'selected'; } ?>><?php echo $stateNameVal; ?></option>
                                          <?php } ?>
                                    </select>
                                    </div>
                                </div>
                            </div>

                           <!--  <div class="form-input" id="eventdate1" style="display: block;">
                                <label>Event Date</label>
                                <div class="input-box">
                                    <i class="fas fa-calendar-day"></i>
                                    <input class="input event-date" id="flatpickr-date11"  <?php echo $noSessDisabled; ?> name="reqEventDates1" type="text" placeholder="Select event date" readonly value="<?php echo $selecteddate; ?>" required/>
                                </div>
                                <span class="text-danger" id="dateErrMsg1"></span>
                            </div> -->
                            <!--
                            <div class="form-input" id="eventdate2" style="display: none;">
                                <label>Event Date</label>
                                <div class="input-box">
                                    <i class="fas fa-calendar-day"></i>
                                    <input class="input event-date"  id="flatpickr-date2"  <?php echo $noSessDisabled; ?> name="reqEventDates2" type="text" placeholder="Select event date" required/>
                                </div>
                                <span class="text-danger" id="dateErrMsg2"></span>
                            </div>
                            -->
                            
                           <!--  <div class="form-input" id="eventdate2">
                                <label>Event Time</label>
                                <div class="input-box">
                                    <i class="fas fa-clock"></i>
                                     <input class="input event-date"  <?php echo $noSessDisabled; ?> id="flatpickr-time1" name="reqEventTime" type="hidden" placeholder="Select event time" value="<?php echo $selectedtime; ?>" required/>
                                     <input class="input form-field" type="hidden" id="reqEventTime" name="reqEventTime" value="<?php echo $selectedtime; ?>" required/>
                                      <input class="input form-field" type="text" readonly  <?php echo $noSessDisabled; ?> id="reqEventTime1" name="reqEventTime1" value="<?php echo $timeSlot; ?>" required/>
                                </div>
                                <span class="text-danger" id="timeErrMsg"></span>
                            </div> -->
                            
                            <div class="form-input">
                                <label>No. of Hours <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <select type="text" class="input form-field"  <?php echo $noSessDisabled; ?> onchange="javascript:getCost();" id="reqEventHours" name="reqEventHours" required>
                                        <option value="">Select</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                        <option value="6">6</option>
                                        <option value="7">> 6</option>
                                  </select>
                                </div>
                                <span class="text-danger" id="hourErrMsg"></span>
                            </div>

                            <div class="number-input mt-3">
                               <div>
                                    <label class="mb-0">Guests <sup style="top: -1.25em;">*</sup></label>
                                </div>
                                <div class="number-input-in">
                                    <button type="button" onclick="decrease('adult-count'), guestupdate();">-</button>
                                    <input type="number" class="adult-count" min="1" value="2" id="reqEventGuest" name="reqEventGuest">
                                    <button type="button" onclick="increase('adult-count'), guestupdate();">+</button>
                                </div>
                            </div>
                            <hr>
                            
                            <input id="chefID" name="chefID" type="hidden" value="<?php echo $chefID; ?>"/>
                                <input id="reqEventMenuID" name="reqEventMenuID" type="hidden" value=""/>
                                <input id="reqEventMenuDetails" name="reqEventMenuDetails" type="hidden" value=""/>

                                <input id="reqEventPerPersonCost" name="reqEventPerPersonCost" type="hidden" value=""/>

                                <input id="reqEventEstActual" name="reqEventEstActual" type="hidden" value="<?php echo $actualCost; ?>"/>
                                <input id="reqEventEstFrom" name="reqEventEstFrom" type="hidden" value="<?php echo $estfor2From; ?>"/>
                                <input id="reqEventEstTo" name="reqEventEstTo" type="hidden" value="<?php echo $estfor2To; ?>"/>

                                <input id="barMinimumSpend" name="barMinimumSpend" type="hidden" value="<?php echo $chelpMS; ?>">
                                <input id="barHourlyCharge" name="barHourlyCharge" type="hidden" value="<?php echo $chelpHC; ?>">
                                <input id="barMinimumVal10Per" name="barMinimumVal10Per" type="hidden" value="<?php echo $chelpMinimumVal10Per; ?>">

                            <div class="chef-menu-cart-text">
                                <ul class="mt-1"> 
                                    <li>
                                        <span>Estimated Cost:</span>
                                        <span id="estShow"><?php echo $estShow; ?></span>
                                    </li>
                                </ul>
                            </div>
                            <hr>
                            
                            <!-- Additional Details -->
                            <div class="form-input">
                                <label>No. of Burners</label>
                                <div class="input-box">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <select type="text" class="input form-field" id="reqBurners" <?php echo $noSessDisabled; ?> name="reqBurners">
                                     <option value="">Select</option>
                                     <option value="1">1</option>
                                     <option value="2">2</option>
                                     <option value="3">3</option>
                                     <option value="4">4</option>
                                     <option value="5">5</option>
                                     <option value="6">6</option>
                                  </select>
                                </div>
                            </div>
                            <div class="form-input">
                                <label>Equipments</label>
                                <select id="reqKitchenVessels" name="reqKitchenVessels[]" class="selectpicker w-100 input" <?php echo $noSessDisabled; ?> data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" title=" --- " required>
                                <!--<select class="input" id="reqKitchenVessels" name="reqKitchenVessels" <?php echo $noSessDisabled; ?> multiple data-multi-select>-->
                                   <?php
                                        $smDBName = 'sm_kitchen_appliances_and_cook'; $smFieldPrefix = 'kitchenappliancesandcookware';
                                        $fieldID  = $smFieldPrefix.'ID';
                                        $fieldName = $smFieldPrefix.'Name';
                                        $fieldFlag = $smFieldPrefix.'Flag'; 
                                        $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                        while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                        $smFieldName = $erpsmEachTableRow[$fieldName];
                                        $smFieldID = $erpsmEachTableRow[$fieldID]; ?>  
                                    <option value="<?php echo $smFieldID; ?>"><?php echo $smFieldName; ?></option>
                                <?php } ?>
                                </select>
                            </div>
                            <div class="form-input mt-4">
                                <label>Tell us more</label>
                                <div class="number-input-in">
                                    <textarea class="textarea" name="reqCustomerNote" <?php echo $noSessDisabled; ?>  id="reqCustomerNote" rows="4" placeholder="Dietaries, vibe of event - causual, sharing etc, any equipment needed etc"></textarea>
                                </div>
                            </div>
                            
                            <div class="chef-menu-cart-btn mt-4">
                                <span class="text-danger" id="submitMsgErr"></span>
                                <button type="submit" id="submit" onclick="return confirm('Are you sure you didnt miss anything? You wont be able to modify the booking details once confirmed. Click OK to continue or Cancel to update the booking details.?');"  name="submit"  <?php echo $noSessDisabled; ?> class="btn btn-light" style="background: var(--col-secondary);">Proceed</button>
                                
                                <p class="mt-3" style="font-size: small;"><em>Note:</em> Please note that this is just an estimate and Chefs will share the actual price upon review. You will not be charged till the Chef sends the payment link to you.</p>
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

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="site-footer-grid">
                <div class="site-footer-brand">
                    <a href="/" class="logo-text-footer">Platesfull</a>
                    <p class="site-footer-tagline">Connecting chefs &amp; home cooks to consumers.</p>
                    <div class="site-footer-contact">
                        <a href="mailto:info@platesfull.com">info@platesfull.com</a>
                        <a href="sms:+15122560732">+1 (512) 256-0732</a>
                    </div>
                </div>
                <div class="site-footer-links">
                    <p class="site-footer-heading">Explore</p>
                    <a href="/">Home</a>
                    <a href="/our-chefs">Our Chefs</a>
                    <a href="/our-menus">Our Menus</a>
                    <a href="/customer-enquiry">Book Now</a>
                </div>
                <div class="site-footer-links">
                    <p class="site-footer-heading">Support</p>
                    <a href="/faq">FAQ</a>
                    <a href="/chef-signup">Become a Chef</a>
                    <a href="/privacy">Privacy Policy</a>
                    <a href="/terms">Terms of Use</a>
                    <a href="/our-story">Our Story</a>
                    <a href="https://giftup.app/place-order/985af9ca-623e-45dd-3a05-08dd210f130d?platform=hosted" target="_blank" rel="noopener noreferrer">Gift Card</a>
                </div>
                <div class="site-footer-cities">
                    <p class="site-footer-heading">We're In</p>
                    <p class="site-footer-cities-list">Austin, Cedar Park, Dripping Springs, Elgin, Georgetown, Leander, Liberty Hill, Pflugerville, Round Rock, Dallas, Houston, San Antonio, San Diego, New York</p>
                    <div class="site-footer-social" aria-label="Social links">
                        <a href="https://www.facebook.com/profile.php?id=61561139441687" target="_blank" rel="noopener noreferrer" aria-label="Facebook">FB</a>
                        <a href="https://www.instagram.com/the.platesfull/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">IG</a>
                        <a href="https://www.linkedin.com/company/platesfull/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">LI</a>
                    </div>
                </div>
            </div>
            <p class="site-footer-copy">
                &copy; <?php echo date('Y'); ?> Platesfull.com. All rights reserved.
            </p>
        </div>
    </footer>
    <!---->

    <!-- Script -->
    <script src="<?php echo $domainName; ?>/js/jquery-3.6.0.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/bootstrap.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/mulit-select.js"></script>
    <script src="<?php echo $domainName; ?>/assets/vendor/libs/bootstrap-select/bootstrap-select.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <script src="<?php echo $domainName; ?>/js/platesfull-app.js"></script>
        
     <script>
        // for multi day experience
        $("#flatpickr-date2").flatpickr({
            mode: "multiple",
            dateFormat: "Y-m-d",
            minDate: new Date().fp_incr(5),
            maxDate: new Date().fp_incr(65),
            disableMobile: "true"
        });
        
       // for one time experience, uncomment below and comment above block
        $("#flatpickr-date1").flatpickr({
            dateFormat: "Y-m-d",
            minDate: new Date().fp_incr(5),
            maxDate: new Date().fp_incr(65),
            disableMobile: "true"
        });
        
        // for time picker
        $("#flatpickr-time1").flatpickr({
            enableTime: true,
            noCalendar: true,
            dateFormat: "H:i"
        });

        function datepickselect(){
            var exp = document.querySelector('input[name="reqEventExperience"]:checked').value;  
            if(exp == 'One Time') {
                document.getElementById("eventdate1").style.display = "block";
                document.getElementById("eventdate2").style.display = "none";
            }
            if(exp == 'Multi Day') {
                document.getElementById("eventdate1").style.display = "none";
                document.getElementById("eventdate2").style.display = "block";
            }
        }


        function calculation(){ 
            
            var exp           = document.querySelector('input[name="reqEventExperience"]:checked').value;  
            var totalGuest    = document.getElementById('reqEventGuest').value;
            var perpersoncost = document.getElementById('reqEventPerPersonCost').value;

            if(totalGuest == 0 || totalGuest <= 0) {
                totalGuest = 1;
                document.getElementById('reqEventGuest').value = totalGuest;
            }


            if(exp == 'One Time') {
                 var eventDates = document.getElementById('flatpickr-date1').value;  
                 var totalDays  = 1;
            }
            if(exp == 'Multi Day') {
              var eventDates    = document.getElementById('flatpickr-date2').value;  
              var eventDatesArr = eventDates.split(",");
              var totalDays     = eventDatesArr.length;
            }

            if(eventDates == '') {
                totalDays  = 1;
            }

          var reqEventEstActual = perpersoncost*totalGuest*totalDays;
          var reqPercentAmt     =  (reqEventEstActual * 20 / 100); 
          var reqEventEstFrom   = reqEventEstActual-reqPercentAmt;
          reqEventEstFrom       = Math.round(reqEventEstFrom);
          var reqEventEstTo     = reqEventEstActual+reqPercentAmt;
          reqEventEstTo         = Math.round(reqEventEstTo);

            document.getElementById("reqEventEstActual").value = reqEventEstActual;
            document.getElementById("reqEventEstFrom").value   = reqEventEstFrom;
            document.getElementById("reqEventEstTo").value     = reqEventEstTo;
            document.getElementById("estShow").innerHTML       = 'from $'+reqEventEstFrom+' to $'+reqEventEstTo;

        }
        
    </script>
    <!---->

    <script type="text/javascript">
        function validation() {
            
            // var exp = document.querySelector('input[name="reqEventExperience"]:checked').value;  
            // if(exp == 'One Time') {
            //      var eventDates = document.getElementById('flatpickr-date1').value;  
            // }
            // if(exp == 'Multi Day') {
            //   var eventDates    = document.getElementById('flatpickr-date2').value;  
            // }
            // if(exp == 'One Time' && eventDates == ''){
            //     document.getElementById('dateErrMsg1').innerHTML = 'Please select event date!';
            //     return false;
            // }
            // if(exp == 'One Time' && eventDates != ''){
            //     document.getElementById('dateErrMsg1').innerHTML = '';
            // }
            // if(exp == 'Multi Day' && eventDates == ''){
            //     document.getElementById('dateErrMsg2').innerHTML = 'Please select event dates!';
            //     return false;
            // }
            // if(exp == 'Multi Day' && eventDates != ''){
            //     document.getElementById('dateErrMsg2').innerHTML = '';
            // }

            // var eventTime = document.getElementById('flatpickr-time1').value;
            // if(eventTime == ''){
            //     document.getElementById('timeErrMsg').innerHTML = 'Please select event time!';
            //     return false;
            // }
            // if(eventTime != ''){
            //     document.getElementById('timeErrMsg').innerHTML = '';
            // }

            
             var evelocation = document.getElementById('reqEventLocation').value;  
            if(evelocation == ''){ 
                document.getElementById('submitMsgErr').innerHTML = 'Please select event postal code...!';
                return false;
            }

            var hours = document.getElementById('reqEventHours').value;
            if(hours == 0){
                document.getElementById('hourErrMsg').innerHTML = 'Please select total hours!';
                return false;
            }
            if(hours > 0){
                document.getElementById('hourErrMsg').innerHTML = '';
            } 

            var minimumMust    = parseInt(document.getElementById('barMinimumVal10Per').value);  
            var actualcost = parseInt(document.getElementById('reqEventEstActual').value);  
            // alert(minimumMust); alert(actualcost);
            if(actualcost < minimumMust){
                document.getElementById('submitMsgErr').innerHTML = 'Minimum spend must be $'+minimumMust;
                return false;
            }
            if(actualcost >= minimumMust){
                document.getElementById('submitMsgErr').innerHTML = '';
            }
        }
    </script> 

    <script type="text/javascript">
        function getCost() { 
            var hours = document.getElementById('reqEventHours').value;  
            var barhc = document.getElementById('barHourlyCharge').value;  
            if(hours == '' || hours == 0 || barhc == 0) {
                document.getElementById('reqEventEstActual').value = 0;
                document.getElementById("estShow").innerHTML       = '';
            }
            if(hours != '' && barhc > 0) {
                var actualcost = hours*barhc;
                document.getElementById('reqEventEstActual').value = actualcost;
                document.getElementById("estShow").innerHTML       = '$'+actualcost;
            }
            var minimumMust    = parseInt(document.getElementById('barMinimumVal10Per').value);  
            var actualcost = parseInt(document.getElementById('reqEventEstActual').value);  
            // alert(minimumMust); alert(actualcost);
            if(actualcost < minimumMust){
                document.getElementById('submitMsgErr').innerHTML = 'Minimum spend must be $'+minimumMust;
                return false;
            }
            if(actualcost >= minimumMust){
                document.getElementById('submitMsgErr').innerHTML = '';
            }
        }
    </script> 

 <script type="text/javascript">
    function guestupdate() {
        if(document.getElementById('reqEventGuest').value == 0) { document.getElementById('reqEventGuest').value = 1; }
        // if(document.getElementById('reqEventGuest').value > 10) {  document.getElementById('reqEventGuest').value = 10; }
    }
</script>

<script> 
//  $(function(){
//     $('#reqEventCity').on('change', function(){
//         var val = $(this).val();
//         var sub = $('#reqEventLocation');

//         $('option', sub).filter(function(){
//             if (
//                  $(this).attr('data-group') === val 
//               || $(this).attr('data-group') === 'SHOW'
//             ) {
//               if ($(this).parent('span').length) {
//                 $(this).unwrap();
//               }
//             } else {
//               if (!$(this).parent('span').length) {
//                 $(this).wrap( "<span>" ).parent().hide();
//               }
//             }
//         });

//     });
//     $('#reqEventCity').trigger('change');
// });
</script>

    <script>
        window.onload = function() {
            const chefCity1             = document.getElementById('reqEventCity');
            const reqEventLocationInput = document.getElementById('customerPincode');
            const suggestionsBox        = document.getElementById('suggestionsBox');
            const hiddenPincodeID       = document.getElementById('reqEventLocation');
            
            // Fetch all postal codes and store them for later use
            const postalCodes = [];
            
            <?php 
            // PHP to fetch all pin codes with cityID data
            $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1");
            while($postalcodeRow = mysqli_fetch_array($postalcodeSql)) {
                $postalcodeIDVal = $postalcodeRow['postalcodeID'];
                $postalcodeNameVal = $postalcodeRow['postalcodeName'];
                $pccityID = $postalcodeRow['cityID'];
                if(in_array($postalcodeIDVal, $chefPincodeServedArr)) { 
                echo "postalCodes.push({ id: '$postalcodeIDVal', name: '$postalcodeNameVal', cityID: '$pccityID' });"; }
            }
            ?>
        
            // Function to handle filtering and displaying auto-suggestions
            function filterSuggestions() {
                const searchTerm = reqEventLocationInput.value.toLowerCase();
                const selectedCity = chefCity1.value;
        
                // Clear current suggestions
                suggestionsBox.innerHTML = '';
                suggestionsBox.style.display = 'none';
        
                if (searchTerm === '') return;
        
                // Filter postal codes based on search term and selected city
                const filteredPostalCodes = postalCodes.filter(postalCode => 
                    postalCode.name.toLowerCase().includes(searchTerm) && 
                    (selectedCity === '' || postalCode.cityID === selectedCity)
                );
        
            
                // Show the suggestions box 
                suggestionsBox.style.display = 'block';

                 if (filteredPostalCodes.length === 0) {
                    const noResult = document.createElement('div');
                    noResult.classList.add('suggestion-item', 'no-result');
                    noResult.textContent = 'No location found';
                    suggestionsBox.appendChild(noResult);
                    // Clear hidden and dataset value
                    hiddenPincodeID.value = '';
                    reqEventLocationInput.value = '';
                    reqEventLocationInput.dataset.value = '';
                    return;
                }
        
                // Populate the suggestions box
                filteredPostalCodes.forEach(postalCode => {
                    const option = document.createElement('div');
                    option.classList.add('suggestion-item');
                    option.textContent = postalCode.name;
                    option.dataset.value = postalCode.id;
                    option.dataset.cityid = postalCode.cityID;
        
                    // When clicked, populate the input field and hide the suggestions box
                    option.addEventListener('click', function() {
                        reqEventLocationInput.value = postalCode.name;
                        reqEventLocationInput.dataset.value = postalCode.id;
                        hiddenPincodeID.value = postalCode.id; // Set the hidden field with pincode ID
                        suggestionsBox.innerHTML = '';
                        suggestionsBox.style.display = 'none';
                    });
        
                    suggestionsBox.appendChild(option);
                });
            }
        
            // Trigger the filter function on input
            reqEventLocationInput.addEventListener('input', filterSuggestions);
        
            // Clear suggestions when clicking outside the suggestions box
            document.addEventListener('click', function(event) {
                if (!suggestionsBox.contains(event.target) && event.target !== reqEventLocationInput) {
                    suggestionsBox.innerHTML = '';
                    suggestionsBox.style.display = 'none';
                }
            });
        
            // Enable or disable pincode input based on city selection
            chefCity1.addEventListener('change', function() {
                if (chefCity1.value) {
                    reqEventLocationInput.disabled = false; // Enable pincode input
                    reqEventLocationInput.value = ''; // Reset pincode value
                    suggestionsBox.innerHTML = '';
                    suggestionsBox.style.display = 'none';
                    hiddenPincodeID.value = ''; // Clear the hidden pincode ID field
                } else {
                    reqEventLocationInput.disabled = true; // Disable pincode input
                    reqEventLocationInput.value = ''; // Reset pincode value
                    suggestionsBox.innerHTML = '';
                    suggestionsBox.style.display = 'none';
                    hiddenPincodeID.value = ''; // Clear the hidden pincode ID field
                }
            });
        
            // Trigger the city change event on page load to initialize state
            chefCity1.dispatchEvent(new Event('change'));
        };
    </script>
    

</body>
</html>