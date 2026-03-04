<?php
include('include-config.php'); 

if(isset($_GET['menuid'])) {
        $tcmIDVal    = $_GET['menuid'];
        $tcmSql      = $mysqli->query("SELECT * FROM three_course_meal WHERE tcmActive='Active' AND tcmID='$tcmIDVal'");
        $tcmSqlCount = mysqli_num_rows($tcmSql);
            if($tcmSqlCount == 0) {
                 header("Location:".$pgl_our_chefs); exit;
            }
            if($tcmSqlCount == 1) {
              $tcmRow                  = mysqli_fetch_array($tcmSql);
              $chefID                  = trim($tcmRow['chefID']); 
              $tcmNameVal              = trim($tcmRow['tcmName']);
              $tcmNameValUrl         = str_replace(' ', '-', strtolower($tcmNameVal));
              $tcmNameValUrl = clean($tcmNameValUrl);

              $tcmMenuDetailsVal       = trim($tcmRow['tcmMenuDetails']); 
              $tcmImageVal             = trim($tcmRow['tcmImage']); 
              $tcmPerPersonChargeVal   = trim($tcmRow['tcmPerPersonCharge']);
              $tcmMinimumSpendVal      = trim($tcmRow['tcmMinimumSpend']);
              $tcmMinimumSpendVal10Per = $tcmMinimumSpendVal; //$tcmMinimumSpendVal - ((10 / 100) * $tcmMinimumSpendVal);
              $tcmCuisineVal           = trim($tcmRow['tcmCuisine']);
              $tcmDurationVal          = trim($tcmRow['tcmDuration']);
              $tcmDietaryAttributesArr = json_decode($tcmRow['tcmDietaryAttributes'], TRUE);
              $tcmBestPracticesArr     = json_decode($tcmRow['tcmBestPractices'], TRUE);
              $tcmActive               = trim($tcmRow['tcmActive']);

              $chefSql                 = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
              $chefRow                 = mysqli_fetch_array($chefSql);
              $chefUniqueID            = $chefRow['chefUniqueID'];
              $chefUsername            = $chefRow['chefUsername'];
              $chefFirstName           = $chefRow['chefFirstName'];
              $chefFirstNameUrl        = str_replace(' ', '-', strtolower($chefFirstName));
              $chefFirstNameUrl = clean($chefFirstNameUrl);
              $chefLastName            = $chefRow['chefLastName'];
              $chefLastNameUrl = str_replace(' ', '-', strtolower($chefLastName)); 
                                $chefLastNameUrl = clean($chefLastNameUrl);
              $chefHourlyCharges       = $chefRow['chefHourlyCharges'];

              $chefPincodeServed     = $chefRow['chefPincodeServed'];
              $chefPincodeServedArr = array();
              if($chefPincodeServed != "") {
                $chefPincodeServedArr = json_decode($chefPincodeServed, TRUE);
              }
              //print_r($chefPincodeServedArr); exit;


              $chefProfilePhotoArr     = json_decode($chefRow['chefProfilePhoto'], TRUE);
              $chefProfilePhoto        = $chefProfilePhotoArr[1];
              $chefBanner1             = $chefProfilePhotoArr[2];

              $estPercentage    = 5;
              $estfor2          = $tcmPerPersonChargeVal*2;
              $estPercentageAmt = ($estPercentage / 100) * $estfor2;
              $estfor2From      = $estfor2-$estPercentageAmt;
              $estfor2To        = $estfor2+$estPercentageAmt;
              $estShow          = 'from $'.ceil($estfor2From).' to $'.ceil($estfor2To);
            }
        }

        if(!isset($_SESSION['pf-customerDetails'])) {
            $_SESSION['redirectTo'] = $pgl_chef_3course."/".$chefLastNameUrl."/".$tcmNameValUrl."/".$tcmIDVal; 
            $noSessDisabled = 'disabled'; 
            // $disabledLoginMsg = '<p class="text-danger">Kindly login to continue booking. <a href="'.$pgl_user_login.'"/logintocontinue">Login Here</a></p><br>';
            // $disabledLoginMsg = '<div class="alert alert-warning alert-container mb-3" role="alert"><span style="font-size: small;">You need to login to proceed with a booking.<br><a style="font-size: small;" href="'.$pgl_user_login.'/logintocontinue">Click here to Login</a></span></div>';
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
        header("Location: ".$pgl_chef_3course."/".$chefLastNameUrl."/".$chefUniqueID."/".$tcmIDVal); exit;
    }
     if(!isset($_POST['slotsubmit']) && isset($_SESSION['slots'])){
       $selecteddate           = $_SESSION['slots']['selecteddate'];
       $selectedtime           = $_SESSION['slots']['selectedtimeslot'];
       $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$selectedtime'");
       $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
       $timeSlot               = $preferredtimeofworkRow['preferredtimeofworkName']; 
       // unset($_SESSION['slots']);
    }

    if(isset($_POST['submit'])){
         //   echo "<pre>"; print_r($_POST); exit;
        if(!$_SESSION['pf-customerDetails']) {
            $_SESSION['redirectTo'] = $pgl_chef_3course."/".$chefLastNameUrl."/".$tcmNameValUrl."/".$tcmIDVal; 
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
        $reqEventPerPersonCost = $_POST['reqEventPerPersonCost'];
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

        $reqEventType            = 'Cooking Class';

        $reqEventHourlyCharge    = $chefHourlyCharges;

        $reqEventActualDuration1 = $tcmDurationVal*$reqEventDays;
        $reqEventActualDuration  = ceil($reqEventActualDuration1/60);

        $durationPercent         = (20 / 100) * $reqEventActualDuration1;

        $durationfrominMins      = ceil($reqEventActualDuration1-$durationPercent);
        $reqEventDurationFrom    = ceil($durationfrominMins/60);

        $durationtoinMins        = ceil($reqEventActualDuration1+$durationPercent);
        $reqEventDurationTo      = ceil($durationtoinMins/60);

        $reqDietaryRequirement = json_encode($_POST['reqDietaryRequirement'], TRUE);
        $reqBurners            = $_POST['reqBurners'];
        $reqKitchenVessels     = json_encode($_POST['reqKitchenVessels'], TRUE);
        $reqCustomerNote       = $_POST['reqCustomerNote'];
        $reqCustomerNote = str_replace('"','\"',$reqCustomerNote);
        $reqCustomerNote = str_replace("'","\'",$reqCustomerNote);
        $reqCustomerNote = htmlspecialchars("$reqCustomerNote", ENT_QUOTES);

        $reqEventTime = $_POST['reqEventTime'];
        $reqEventHours = 0;

        $reqEventAddressline1 = $_POST['reqEventAddressline1'];
        $reqEventAddressline1 = str_replace('"','\"',$reqEventAddressline1);
        $reqEventAddressline1 = str_replace("'","\'",$reqEventAddressline1);
        $reqEventAddressline2 = $_POST['reqEventAddressline2'];
        $reqEventAddressline2 = str_replace('"','\"',$reqEventAddressline2);
        $reqEventAddressline2 = str_replace("'","\'",$reqEventAddressline2);
        
         $reqEventCityID       = trim($_POST['reqEventCity']);
        $citySql              =  $mysqli->query("SELECT * FROM sm_city WHERE cityID=$reqEventCityID");
        $cityRow              = mysqli_fetch_array($citySql);
        $reqEventCityName     = $cityRow['cityName'];

        $reqEventState        = $_POST['reqEventState'];


        $request3CMSql = $mysqli->query("INSERT INTO booking_request_temp (reqUniqueID, customerID, chefID, reqEventType, reqEventMenuID, reqEventMenuDetails, reqEventExperience, reqEventLocation, reqEventAddressline1, reqEventAddressline2, reqEventCityID, reqEventCityName, reqEventState , reqEventDates, reqEventTime, reqEventHours, reqEventDays, reqEventGuest, reqEventPerPersonCost, reqEventHourlyCharge, reqEventEstActual, reqEventEstFrom, reqEventEstTo, reqEventActualDuration, reqEventDurationFrom, reqEventDurationTo, reqDietaryRequirement, reqBurners, reqKitchenVessels, reqCustomerNote, reqChefStatus, reqOtherDetails, reqCreatedDate, reqModifiedDate, reqStatus, reqFlag) VALUES ('$reqUniqueID', '$customerID', '$chefID', '$reqEventType',  '$reqEventMenuID' , '$reqEventMenuDetails' , '$reqEventExperience', '$reqEventLocation', '$reqEventAddressline1', '$reqEventAddressline2', '$reqEventCityID', '$reqEventCityName', '$reqEventState' , '$reqEventDates', '$reqEventTime' , '$reqEventHours' , '$reqEventDays', '$reqEventGuest', '$reqEventPerPersonCost', '$reqEventHourlyCharge' , '$reqEventEstActual', '$reqEventEstFrom', '$reqEventEstTo', '$reqEventActualDuration', '$reqEventDurationFrom', '$reqEventDurationTo' , '$reqDietaryRequirement', '$reqBurners', '$reqKitchenVessels', '$reqCustomerNote', '$reqChefStatus', '$reqOtherDetails', '$reqCreatedDate', '$reqModifiedDate', '$reqStatus', '$reqFlag')");
        $request3CMLastID =  $mysqli->insert_id;

        if($request3CMSql == true) {
             unset($_SESSION['pf-cart']); unset($_SESSION['slots']);
             // header("Location: ".$pgl_chef_3course."/".$chefLastNameUrl."/".$tcmNameValUrl."/".$tcmIDVal."/reqsuccess"); exit;
            header("Location: ".$pgl_booking_confirmation."/".$reqUniqueID."/confirmation"); exit;
        }
        if($request3CMSql == true) {
             header("Location: ".$pgl_chef_3course."/".$chefLastNameUrl."/".$tcmNameValUrl."/".$tcmIDVal."/reqfailed"); exit;
        }

    }

if(!isset($_SESSION['slots'])) {
  header("Location: ".$pgl_chef_1time_slot."/course-menu/".$chefLastNameUrl."/".$chefUniqueID); exit; 
}
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Personalise Cooking Classes | Platesfull</title>
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo $domainName; ?>/assets/img/logo/favicon.png">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/multi-select.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/assets/vendor/libs/bootstrap-select/bootstrap-select.css" />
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
                                <h3><?php echo $tcmNameVal; ?></h3>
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
                    <div class="col-lg-8">
                        <div class="chef-menu-items">
                            <div class="chef-menu-items-title mb-4">
                                <h4><?php echo $tcmNameVal; ?></h4>
                            </div>
                            <div class="chef-menu-item">
                                <ul>
                                    <li>Per Person Charge : $<?php echo $tcmPerPersonChargeVal; ?></li>
                                    <li>Minimum Spend : $<?php echo $tcmMinimumSpendVal; ?></li>
                                    <li>Duration : <?php echo $tcmDurationVal; ?> mins</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="chef-menu-items">
                            <label>Dietary Attributes:</label>
                            <p class="mb-2">Low Sugar, Soy Free, Egg Free, Gluten Free, Dairy Free</p>
                            <label>Cooking Class Details:</label>
                            <p class="mb-2"><?php echo $tcmMenuDetailsVal; ?></p>
                            
                            <img class="img-thumbnail w-100 h-100 rounded-1" src="<?php echo $urlDishImagesLink; ?>/<?php echo $tcmImageVal; ?>">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <form id="form3cm" name="form3cm" action="<?php echo $pgl_chef_3course; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $tcmNameValUrl; ?>/<?php echo $tcmIDVal; ?>" method="POST" onsubmit="return validation()">
                        <div class="chef-menu-cart">
                            <?php //echo $disabledLoginMsg; ?> 
          
                            <h4 class="mb-3">Booking Summary:</h4>
                            <div class="form-input" style="display: none;">
                                <label>Experience</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="reqEventExperience" id="expOnetime" value="One Time" checked onclick='javascript:datepickselect();'>
                                    <label class="form-check-label" for="expOnetime">One Time</label>
                                </div>
                                <!--
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" <?php echo $noSessDisabled; ?> name="reqEventExperience" id="expMultiday" value="Multi Day" onclick='javascript:datepickselect();'>
                                    <label class="form-check-label" for="expMultiday">Multi Day</label>
                                </div>
                                -->
                            </div>
                            
                            <label>Event Date : <small class="fw-normal"><?php echo $selecteddate; ?></small></label>
                            <label>Event Time : <small class="fw-normal"><?php echo substr($timeSlot, 0, 4); ?></small></label>
                            
                          
                            
                            <div id="eventAddress" style="display: block;">
                             <?php $customerAddressline1 = $customerAddressline2 = $customerCityName = ''; $customerState = 43;
                             if(isset($_SESSION['pf-customerDetails'])) {
                                        $customerAddressline1 = $_SESSION['pf-customerDetails']['customerAddressline1']; 
                                        $customerAddressline2 = $_SESSION['pf-customerDetails']['customerAddressline2'];
                                        $customerCityName = $_SESSION['pf-customerDetails']['customerCityName'];
                                         $customerCityID = $_SESSION['pf-customerDetails']['customerCityID'];
                                        $customerState = $_SESSION['pf-customerDetails']['customerState'];
                                          $customerPincode = $_SESSION['pf-customerDetails']['customerPincode'];
                                    }
                                ?>
                                <div class="form-input">
                                    <label>Address Line 1 <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box">
                                        <input class="input" type="text" name="reqEventAddressline1" id="reqEventAddressline1" required value="<?php echo $customerAddressline1; ?>">
                                    </div>
                                </div>
                                <div class="form-input">
                                    <label>Address Line 2</label>
                                    <div class="input-box">
                                        <input class="input" type="text" name="reqEventAddressline2" id="reqEventAddressline2" value="<?php echo $customerAddressline2; ?>">
                                    </div>
                                </div>
                               <!--  <div class="form-input"> 
                                    <label>City <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box">
                                        <input class="input" type="text" name="reqEventCity" id="reqEventCity" required value="<?php echo $customerCityName; ?>">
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
                                            <option value="<?php echo $smFieldID; ?>" ><?php echo $smFieldName; ?></option>
                                            <?php } ?>
                                  </select>
                                </div>
                                 <span style='color:var(--col-secondary);' id="reqEventCityErr"></span>
                                </div>
                            </div>


                            <div class="form-input">
                                <label>Event location <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <input type="text" class="input form-field" id="customerPincode" name="customerPincode" placeholder="Enter Pincode" autocomplete="off" disabled>
                                    <div id="suggestionsBox" class="suggestions-box"></div>
                                    <!-- Suggestions will be populated here -->
                                    <input type="hidden" id="reqEventLocation" required name="reqEventLocation">
                                    <!-- <select type="text" class="input form-field" id="reqEventLocation" name="reqEventLocation" required <?php echo $noSessDisabled; ?>>
                                        <option value="">Select</option>
                                        <?php $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1");
                                        while($postalcodeRow   = mysqli_fetch_array($postalcodeSql)) {
                                            $postalcodeIDVal   = $postalcodeRow['postalcodeID'];
                                            $postalcodeNameVal = $postalcodeRow['postalcodeName'];
                                            $postalcodeArea = $postalcodeRow['postalcodeArea'];
                                            $pccityID = $postalcodeRow['cityID']; 
                                            if(in_array($postalcodeIDVal, $chefPincodeServedArr)) { ?> 
                                        <option data-group='<?php echo $pccityID; ?>' value="<?php echo $postalcodeIDVal; ?>"><?php echo $postalcodeNameVal; ?></option>
                                      <?php } 
                                  } ?>
                                    </select> -->
                                </div>
                            </div>

                                <div class="form-input">
                                    <label>State <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box">
                                        <select type="text" class="input form-field" name="reqEventState" id="reqEventState" required>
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
                            <!-- </div> -->

                            <div class="form-input" id="eventdate1" style="display: none;">
                                <label>Event Date <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <i class="fas fa-calendar-day"></i>
                                    <input class="input event-date" <?php echo $noSessDisabled; ?> onchange="javascript:calculation();" id="flatpickr-date11" name="reqEventDates1" type="text" placeholder="Select event date" readonly value="<?php echo $selecteddate; ?>" required/>
                                </div>
                                <span class="text-danger" id="dateErrMsg1"></span>
                            </div>
                            <!--
                            <div class="form-input" id="eventdate2" style="display: none;">
                                <label>Event Date</label>
                                <div class="input-box">
                                    <i class="fas fa-calendar-day"></i>
                                    <input class="input event-date" <?php echo $noSessDisabled; ?> onchange="javascript:calculation();"  id="flatpickr-date2" name="reqEventDates2" type="text" placeholder="Select event date" required/>
                                </div>
                                <span class="text-danger" id="dateErrMsg2"></span>
                            </div>
                            -->
                            <div class="form-input" id="eventtime1" style="display: none;">
                                <label>Event Time <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <i class="fas fa-clock"></i>
                                    <!-- <input class="input event-date" <?php echo $noSessDisabled; ?> id="flatpickr-time1" name="reqEventTime" type="text" placeholder="Select event time" required/> -->
                                    <input class="input form-field" type="hidden" id="reqEventTime" name="reqEventTime" value="<?php echo $selectedtime; ?>" required/>
                                    <input class="input form-field" type="text" readonly  <?php echo $noSessDisabled; ?> id="reqEventTime1" name="reqEventTime1" value="<?php echo $timeSlot; ?>" required/>
                                </div>
                                <span class="text-danger" id="timeErrMsg1"></span>
                            </div>

                            <div class="number-input mt-2">
                                <div>
                                    <label class="mb-0">Guests <sup style="top: -1.25em;">*</sup></label>
                                </div>
                                <div class="number-input-in">
                                    <button type="button" onclick="decrease('adult-count'), guestupdate(), calculation();">-</button>
                                    <input type="number" class="adult-count" <?php echo $noSessDisabled; ?> min="1" max='10' value="2" id="reqEventGuest" name="reqEventGuest" readonly>
                                    <button type="button" onclick="increase('adult-count'), guestupdate(), calculation();">+</button>
                                </div>
                            </div>
                            <hr>
                            <input id="chefID" name="chefID" type="hidden" value="<?php echo $chefID; ?>"/>
                            <input id="reqEventMenuID" name="reqEventMenuID" type="hidden" value="<?php echo $tcmIDVal; ?>"/>
                            <input id="reqEventMenuDetails" name="reqEventMenuDetails" type="hidden" value="<?php echo $tcmNameVal; ?>"/>
                            <input id="reqEventPerPersonCost" name="reqEventPerPersonCost" type="hidden" value="<?php echo $tcmPerPersonChargeVal; ?>"/>
                            <input id="reqEventEstActual" name="reqEventEstActual" type="hidden" value="<?php echo $estfor2; ?>"/>
                            <input id="reqEventEstFrom" name="reqEventEstFrom" type="hidden" value="<?php echo $estfor2From; ?>"/>
                            <input id="reqEventEstTo" name="reqEventEstTo" type="hidden" value="<?php echo $estfor2To; ?>"/>

                            <input id="tcmMinimumSpend" name="tcmMinimumSpend" type="hidden" value="<?php echo $tcmMinimumSpendVal; ?>"/>
                            <input id="tcmMinimumSpendVal10Per" name="tcmMinimumSpendVal10Per" type="hidden" value="<?php echo $tcmMinimumSpendVal10Per; ?>"/>
                            <div class="chef-menu-cart-text">
                                <label>Estimated Cost: <span class="fs-5" id="estShow"><?php echo $estShow; ?></span></label>
                            </div>
                            <hr>
                            
                           <!-- Additional Details -->
                            <div class="form-input">
                                <label>Dietary Requirement <sup style="top: -1.25em;">*</sup></label>
                                <select id="reqDietaryRequirement" name="reqDietaryRequirement[]" class="selectpicker w-100 input" <?php echo $noSessDisabled; ?> data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" title=" --- " required>
                                <!--<select class="input" <?php echo $noSessDisabled; ?> id="reqDietaryRequirement" name="reqDietaryRequirement" multiple data-multi-select required>-->
                                  <?php
                                        $smDBName = 'sm_dietary_attributes'; $smFieldPrefix = 'dietaryattributes';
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
                            <div class="form-input">
                                <label>No. of Burners <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <select type="text" class="input form-field" <?php echo $noSessDisabled; ?> id="reqBurners" name="reqBurners" required>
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
                                <label>Equipments <sup style="top: -1.25em;">*</sup></label>
                                <select id="reqKitchenVessels" name="reqKitchenVessels[]" class="selectpicker w-100 input" <?php echo $noSessDisabled; ?> data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" title=" --- " required>
                                <!--<select class="input" <?php echo $noSessDisabled; ?> id="reqKitchenVessels" name="reqKitchenVessels" multiple data-multi-select required>-->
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
                                <label>Tell us more <sup style="top: -1.25em;">*</sup></label>
                                <div class="number-input-in">
                                    <textarea class="textarea" <?php echo $noSessDisabled; ?> name="reqCustomerNote" id="reqCustomerNote" rows="4" placeholder="Dietaries, vibe of event - causual, sharing etc, any equipment needed etc" required></textarea>
                                </div>
                            </div>
                            
                            <div class="chef-menu-cart-btn mt-4">
                                <span class="text-danger" id="submitMsgErr"></span>
                                <?php if($estfor2From < $tcmMinimumSpendVal10Per){ $booknowStyle = ''; } ?>
                                <button type="submit" id="submit" <?php echo $booknowStyle; ?> <?php echo $noSessDisabled; ?> name="submit" onclick="return confirm('Are you sure you didnt miss anything? You wont be able to modify the booking details once confirmed. Click YES to continue or NO to update the booking details.?');" class="btn btn-light" style="background: var(--col-secondary);">Proceed</button>
                                
                                <p class="mt-3" style="font-size: small;"><b>Note:</b><br>a. Please be aware that this is only an estimate. The Chef will provide the final price after review. You will not be charged until you and the Chef agree on the pricing and you receive a payment link from the Chef.<br>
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


            // if(exp == 'One Time') {
            //      var eventDates = document.getElementById('flatpickr-date1').value;  
            //      var totalDays  = 1;
            // }
            // if(exp == 'Multi Day') {
            //   var eventDates    = document.getElementById('flatpickr-date2').value;  
            //   var eventDatesArr = eventDates.split(",");
            //   var totalDays     = eventDatesArr.length;
            // }

            // if(eventDates == '') {
            //     totalDays  = 1;
            // }

            totalDays  = 1;

          var reqEventEstActual = perpersoncost*totalGuest*totalDays;
          var reqPercentAmt     =  (reqEventEstActual * 5 / 100); 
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
    function validation(){
          // var exp           = document.querySelector('input[name="reqEventExperience"]:checked').value;  
          // if(exp == 'One Time') {
          //        var eventDates = document.getElementById('flatpickr-date1').value;  
          //   }
          //   if(exp == 'Multi Day') {
          //     var eventDates    = document.getElementById('flatpickr-date2').value;  
          //   }
          //   if(exp == 'One Time' && eventDates == ''){
          //       document.getElementById('dateErrMsg1').innerHTML = 'Please select event date!';
          //       return false;
          //   }
          //   if(exp == 'One Time' && eventDates != ''){
          //       document.getElementById('dateErrMsg1').innerHTML = '';
          //   }
          //   if(exp == 'Multi Day' && eventDates == ''){
          //       document.getElementById('dateErrMsg2').innerHTML = 'Please select event dates!';
          //       return false;
          //   }
          //   if(exp == 'Multi Day' && eventDates != ''){
          //       document.getElementById('dateErrMsg2').innerHTML = '';
          //   }


             var evelocation = document.getElementById('reqEventLocation').value;  
            if(evelocation == ''){ 
                document.getElementById('submitMsgErr').innerHTML = 'Please select event location...!';
                return false;
            }
            
            var minimumMust = parseInt(document.getElementById('tcmMinimumSpendVal10Per').value);  
            var actualFrom = parseInt(document.getElementById('reqEventEstFrom').value);  
           // alert(actualFrom); alert(minimumMust);
            
            if(actualFrom < minimumMust){
                document.getElementById('submitMsgErr').innerHTML = 'Minimum spend must be $'+minimumMust;
                return false;
            }
            if(actualFrom >= minimumMust){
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