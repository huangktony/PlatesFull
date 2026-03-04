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
        $chefHourlyCharges   = $chefRow['chefHourlyCharges'];
        $chefMinimumSpend    = $chefRow['chefMinimumSpend'];
        $chefPincodeServed   = $chefRow['chefPincodeServed']; 
              $chefPincodeServedArr = array(); 
            if($chefPincodeServed != "") {
                $chefPincodeServedArr = json_decode($chefPincodeServed, TRUE);
            }

        $chefInterestedIn            = trim($chefRow['chefInterestedIn']); 
        $chefHourlyCharges           = $chefRow['chefHourlyCharges'];
        $chefFirstName               = trim($chefRow['chefFirstName']);
        $chefFirstNameUrl            = str_replace(' ', '-', strtolower($chefFirstName));
        $chefFirstNameUrl            = clean($chefFirstNameUrl);
        $chefLastName                = $chefRow['chefLastName'];
        $chefLastNameUrl             = str_replace(' ', '-', strtolower($chefLastName)); 
        $chefLastNameUrl             = clean($chefLastNameUrl);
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
        $_SESSION['redirectTo'] = $pgl_set_menu_summary."/".$chefLastNameUrl."/".$chefUniqueID; 
        $noSessDisabled = 'disabled'; 
       // $disabledLoginMsg = '<div class="alert alert-warning alert-container mb-3" role="alert"><span style="font-size: small;">You need to login to proceed with a booking.<br><a style="font-size: small;" href="'.$pgl_user_login.'/logintocontinue">Click here to Login</a></span></div>';
        $disabledLoginMsg = '<div class="alert alert-dark text-center my-5 p-5" role="alert"><h5 class="mb-3"><i class="fas fa-exclamation-triangle"></i> You need to login to proceed with a booking.</h5><a href="'.$pgl_user_login.'/logintocontinue"><h4>Click here to Login</h4></a></div>';
    }

    if(isset($_SESSION['pf-customerDetails'])) {
        unset($_SESSION['redirectTo']); 
        $noSessDisabled = '';
        $disabledLoginMsg = '';
    }


    if(!isset($_SESSION['slots']) && !isset($_POST['submit'])) {
        header("Location: ".$pgl_chef_idish."/".$chefLastNameUrl."/".$chefUniqueID); exit; 
    }


    if(isset($_POST['slotsubmit']) && isset($_SESSION['slots'])){
        $selecteddate      = $_SESSION['slots']['selecteddate'];
        $selectedtime      = $_POST['freeTimeSlots'];

        $selecteddate1     = $_SESSION['slots1']['selecteddate'];
        $selectedtime1     = $_POST['freeTimeSlots2'];

       $selectedtimeslot = [];

        if ($selecteddate == $selecteddate1 && $selectedtime1 != '' && $selectedtime == $selectedtime1) {
            $selectedtimeslot[$selecteddate] = [ 0 => $selectedtime];
        }
        else if ($selecteddate == $selecteddate1 && $selectedtime1 != '' && $selectedtime != $selectedtime1) {
            $selectedtimeslot[$selecteddate] = [ 0 => $selectedtime, 1 => $selectedtime1 ];
        }
         else if ($selecteddate != $selecteddate1 && $selectedtime == '') {
              $selectedtimeslot[$selecteddate] = [ 0 => $selectedtime];
        }
        else if ($selecteddate != $selecteddate1 && $selectedtime1 != '') {
              $selectedtimeslot[$selecteddate] = [ 0 => $selectedtime];
              $selectedtimeslot[$selecteddate1] = [ 0 => $selectedtime1];
        }
        else if (!isset($selecteddate1) || !isset($selectedtime1)) {
               $selectedtimeslot[$selecteddate] = [ 0 => $selectedtime];
        }

        if(isset($_POST['revisit']) && $_POST['revisit'] == 'no') {  $selectedtimeslot[$selecteddate] = [ 0 => $selectedtime]; }
        if(isset($_POST['revisit']) && $_POST['revisit'] == 'yes' && ($selecteddate1 == '' || $selectedtime1 == '')) {  $selectedtimeslot[$selecteddate] = [ 0 => $selectedtime]; }

        $_SESSION['slots']['selectedtimeslot'] = $selectedtimeslot;
        
    $arrayDays = array();
    if ($selecteddate == $selecteddate1 && $selectedtime1 != '' && $selectedtime == $selectedtime1) { $arrayDays[0] = $selecteddate; }
    if($selecteddate != $selecteddate1 && $selectedtime1 != '') { $arrayDays[0] = $selecteddate; $arrayDays[1] = $selecteddate1; }
    if ($selecteddate == $selecteddate1 && $selectedtime1 != '' && $selectedtime != $selectedtime1) { $arrayDays[0] = $selecteddate; $arrayDays[1] = $selecteddate1; }
     if ($selecteddate != '' && ($selecteddate1 == '' || $selectedtime == '')) { $arrayDays[0] = $selecteddate; }
      if(isset($_POST['revisit']) && $_POST['revisit'] == 'no') {  $arrayDays[0] = $selecteddate; }
      if(isset($_POST['revisit']) && $_POST['revisit'] == 'yes' && ($selecteddate1 == '' || $selectedtime1 == '')) {  $arrayDays[0] = $selecteddate; }

        $_SESSION['slots']['arrayDays'] = implode(",",$arrayDays); 
        //echo "<pre>";  print_r( $_POST); print_r( $_SESSION['slots']); exit;
        header("Location: ".$pgl_set_menu_summary."/".$chefLastNameUrl."/".$chefUniqueID); exit;
    }
    

    if(isset($_SESSION['slots'])){
       $selecteddate = $_SESSION['slots']['selecteddate'];
       $selectedtime = $_SESSION['slots']['selectedtimeslot'];
       $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$selectedtime'");
       $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
       $timeSlot     = $preferredtimeofworkRow['preferredtimeofworkName']; 
       $arrayDays    = array(); 
       //echo "<pre>"; print_r($_SESSION['slots']['arrayDays']);
       $arraydaysExp = explode(",",$_SESSION['slots']['arrayDays']);
       foreach($arraydaysExp as $arraydaysExpVal){
            $arrayDays[] = $arraydaysExpVal;
       }
        $arrayDays     = array_filter($arrayDays);
        $totalcostfrom = $totalcostto = 0;

        $days          = count($arrayDays);
        $hourcost      = $chefHourlyCharges;

    if(count($_SESSION['pf-cart']['setmenu']) > 0) {

        $totalDuration = 0; $sessServesupto = 0;
        $sessCart = $_SESSION['pf-cart']['setmenu'];

        $qytIncreasepercent = 10;
        $servingsIncreasepercent = 10;
        $totalAmount = 0;

        foreach($sessCart as $sessCartVal) {
            $sessType     = $sessCartVal['type'];
            $sessQty      = $sessCartVal['qty'];
            $sessMinQty   = $sessCartVal['minqty'];
            $sessDuration = $sessCartVal['duration'];
            $sessPrice    = $sessCartVal['price'];

            if($sessType == 'Quantity') {
                if($sessQty > $sessMinQty) { 
                    $calcBalQty = $sessQty-$sessMinQty; 
                    $calcBalQtyBy2 = ceil($calcBalQty/2);
                    $totalDishQtyMins = $sessDuration + ($sessDuration * ($calcBalQtyBy2*$qytIncreasepercent/100));
                }
                if($sessQty == $sessMinQty) {
                    $totalDishQtyMins = $sessDuration; 
                }
            }

            if($sessType == 'Servings') {

                // if($sessQty > $sessMinQty) { 
                //  $calcBalQty = $sessQty-$sessMinQty; 
                //  $totalDishQtyMins = $sessDuration + ($sessDuration * ($calcBalQty*$servingsIncreasepercent/100));
                // }
                // if($sessQty == $sessMinQty) {
                //      $totalDishQtyMins = $sessDuration; 
                // }

                // new logic start
                if($sessQty == 1) {
                    $totalDishQtyMins = $sessDuration; 
                }
                if($sessQty > 1) {
                    $calculateQty = $sessQty-1;
                    $calculateMins = $calculateQty*15;
                    $totalDishQtyMins = $sessDuration+$calculateMins; 
                }
                // new login ends
            }

            $totalAmount += $sessPrice*$sessQty;
            // $totalDuration += $sessCartVal['duration'];
            $totalDuration += $totalDishQtyMins;
            $sessServesupto += $sessQty*$sessCartVal['servingupto'];
        }

        $totalAmount = $totalAmount*$days;

        $amountPercent    = (20 / 100) * $totalAmount;
        $totalAmountFrom  = $totalAmount-$amountPercent;
        $totalAmountTo    = $totalAmount+$amountPercent;

        $totalDurationinMins = $totalDuration*$days;
        $totalDurationinHrs  = ceil($totalDurationinMins/60);
        
        $durationPercent     = (20 / 100) * $totalDurationinMins;
        $durationfrominMins  = $totalDurationinMins-$durationPercent; 
        $durationfrominHrs   = ceil($durationfrominMins/60);
        $durationtoinMins    = $totalDurationinMins+$durationPercent;
        $durationtoinHrs     = ceil($durationtoinMins/60);

        $_SESSION['pf-cart']['setmenudetails-summary']['totalDurationMins']  = $totalDurationinMins;
        $_SESSION['pf-cart']['setmenudetails-summary']['totalDuration20']    = $durationPercent;
        $_SESSION['pf-cart']['setmenudetails-summary']['durationFromMins']   = $durationfrominMins;
        $_SESSION['pf-cart']['setmenudetails-summary']['durationToMins']     = $durationtoinMins;

        $_SESSION['pf-cart']['setmenudetails-summary']['totalDurationHrs']   = $totalDurationinHrs;
        $_SESSION['pf-cart']['setmenudetails-summary']['durationfrom']       = ceil($durationfrominHrs);
        $_SESSION['pf-cart']['setmenudetails-summary']['durationto']         = ceil($durationtoinHrs);

        $_SESSION['pf-cart']['setmenudetails-summary']['totalCost']          = ceil($totalAmount); //$totalDurationinHrs*$hourcost;
        $_SESSION['pf-cart']['setmenudetails-summary']['costfrom']           = ceil($totalAmountFrom);  //ceil($durationfrominHrs*$hourcost);
        $_SESSION['pf-cart']['setmenudetails-summary']['costto']             = ceil($totalAmountTo); //ceil($durationtoinHrs*$hourcost);

        $_SESSION['pf-cart']['setmenudetails-summary']['servesupto']         = $sessServesupto;
        $totalcostfrom                                               = ceil($totalAmountFrom); //ceil($durationfrominHrs*$hourcost);
        $totalcostto                                                 = ceil($totalAmountTo); //ceil($durationtoinHrs*$hourcost);
        $_SESSION['pf-cart']['setmenudetails-summary']['servesuptoCostfrom'] = ceil($totalcostfrom/$sessServesupto);
        $_SESSION['pf-cart']['setmenudetails-summary']['servesuptoCostto']   = ceil($totalcostto/$sessServesupto);

        $_SESSION['pf-cart']['setmenudetails-summary']['chefID'] = $chefID;
         // echo "<pre>"; print_r($_SESSION['pf-cart']); exit;
    }
    // for total days
    }


    if(isset($_POST['submit'])){
         //  echo "<pre>"; print_r($_POST); exit;
        if(!isset($_SESSION['pf-customerDetails'])) {
            $_SESSION['redirectTo'] = $pgl_chef_idish."/".$chefFirstNameUrl."/".$chefUniqueID; 
            header("Location: ".$pgl_user_login."/logintocontinue"); exit; 
        }
        $customerID            = $_SESSION['pf-customerDetails']['customerID'];
        $reqEventMenuID        = json_encode($_SESSION['pf-cart']['setmenu'], TRUE);
        $reqEventMenuDetails   = json_encode($_SESSION['pf-cart'], TRUE);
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

        $reqEventType = 'Individual Menu';

        $reqEventHourlyCharge   = $_POST['reqEventHourlyCharge'];
        $reqEventActualDuration = $_POST['reqEventActualDuration'];
        $reqEventDurationFrom   = $_POST['reqEventDurationFrom'];
        $reqEventDurationTo     = $_POST['reqEventDurationTo'];

        $reqDietaryRequirement = json_encode($_POST['reqDietaryRequirement'], TRUE);
        $reqBurners            = $_POST['reqBurners'];
        $reqKitchenVessels     = json_encode($_POST['reqKitchenVessels'], TRUE);
        $reqCustomerNote       = $_POST['reqCustomerNote'];
        $reqCustomerNote = str_replace('"','\"',$reqCustomerNote);
        $reqCustomerNote = str_replace("'","\'",$reqCustomerNote);
        $reqCustomerNote = htmlspecialchars("$reqCustomerNote", ENT_QUOTES);

        $reqEventTime = $_POST['reqEventTime'];
        $reqEventHours = 0;

        $reqEventDays = $_POST['totalDays'];
        $reqEventDates = $_POST['selectedDates'];
        $reqEventTime= $_POST['selectedDateTime'];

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

        $requestiDishSql = $mysqli->query("INSERT INTO booking_request_temp (reqUniqueID, customerID, chefID, reqEventType, reqEventMenuID, reqEventMenuDetails, reqEventExperience, reqEventLocation, reqEventAddressline1, reqEventAddressline2, reqEventCityID, reqEventCityName, reqEventState , reqEventDates, reqEventTime, reqEventHours, reqEventDays, reqEventGuest, reqEventPerPersonCost, reqEventHourlyCharge, reqEventEstActual, reqEventEstFrom, reqEventEstTo, reqEventActualDuration, reqEventDurationFrom, reqEventDurationTo, reqDietaryRequirement, reqBurners, reqKitchenVessels, reqCustomerNote, reqChefStatus, reqOtherDetails, reqCreatedDate, reqModifiedDate, reqStatus, reqFlag) VALUES ('$reqUniqueID', '$customerID', '$chefID', '$reqEventType',  '$reqEventMenuID' , '$reqEventMenuDetails' , '$reqEventExperience', '$reqEventLocation', '$reqEventAddressline1', '$reqEventAddressline2', '$reqEventCityID', '$reqEventCityName' ,'$reqEventState' , '$reqEventDates', '$reqEventTime' , '$reqEventHours' , '$reqEventDays', '$reqEventGuest', '$reqEventPerPersonCost', '$reqEventHourlyCharge' , '$reqEventEstActual', '$reqEventEstFrom', '$reqEventEstTo', '$reqEventActualDuration', '$reqEventDurationFrom', '$reqEventDurationTo' , '$reqDietaryRequirement', '$reqBurners', '$reqKitchenVessels', '$reqCustomerNote', '$reqChefStatus', '$reqOtherDetails', '$reqCreatedDate', '$reqModifiedDate', '$reqStatus', '$reqFlag')");
        $requestiDishLastID =  $mysqli->insert_id;

        if($requestiDishSql == true) {
           
             //header("Location: ".$pgl_chef_idish."/".$chefLastNameUrl."/".$chefUniqueID."/reqsuccess"); exit;
            header("Location: ".$pgl_booking_confirmation."/".$reqUniqueID."/confirmation"); exit;
        }
        if($requestiDishSql == true) {
             header("Location: ".$pgl_chef_idish."/".$chefLastNameUrl."/".$chefUniqueID."/reqfailed"); exit;
        }

    }

if(!isset($_SESSION['slots']) && isset($_SESSION['pf-cart'])) {
    $slotPageLink = $pgl_chef_setmenu_slot."/set-menu/".$chefLastNameUrl."/".$chefUniqueID;
  header("Location: ".$slotPageLink); exit; 
}
if(isset($_SESSION['pf-cart']) && count($_SESSION['pf-cart']['setmenu']) == 0) {
    $slotPageLink = $pgl_chef_setmenu_slot."/set-menu/".$chefLastNameUrl."/".$chefUniqueID;
  header("Location: ".$slotPageLink); exit; 
}
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Book Individual Menus | Platesfull</title>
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
                                <h3>Individual Menus</h3>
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
                        <form id="smform" name="smform" action="<?php echo $pgl_set_menu_summary.'/'.$chefLastNameUrl.'/'.$chefUniqueID; ?>" method="POST" onsubmit="return setmenusummaryvalidation();">
                            <input id="reqEventHourlyCharge" name="reqEventHourlyCharge" type="hidden" value="<?php echo $chefHourlyCharges; ?>"/>
                            <input id="reqEventMinimumSpend" name="reqEventMinimumSpend" type="hidden" value="<?php echo $chefMinimumSpend; ?>"/>
                        
                            <div class="chef-menu-cart">
                                 <?php //echo $disabledLoginMsg; ?> 
                                <h3 class="mb-3">Booking Summary</h3>
                                <div class="mb-3"><?php echo $menuDetails1; ?></div>
    
                                <?php //echo "<pre>"; 
                               // print_r($_SESSION); 
                               // print_r($arrayDays); 
                                //print_r($_SESSION['slots']['selectedtimeslot']);
                                    $selectedDatesArr = $selectedDateTimeArr = array();  $totalDaysCount = 0; $showSlotTimings = '';
                                    // foreach($arrayDays as $arrayDaysVal) {
                                    $slotdaysall = $_SESSION['slots']['selectedtimeslot']; //datesloop  
                                    foreach($slotdaysall as $slotdaysEachKey=>$slotdaysEach) {
                                        //$slotDate = $_SESSION['slots']['selectedtimeslot'][$arrayDaysVal]; 
                                        //if(isset($slotDate)) {
                                            $selectedDateTimeArr[$slotdaysEachKey] = implode(",",$slotdaysEach);
                                            
                                            $timeSlot = array();
                                            foreach($slotdaysEach as $slotDateVal) { 
                                                $totalDaysCount = $totalDaysCount+1;
                                                $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$slotDateVal'");
                                                $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
                                                $timeSlot[] = substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4); 
                                                $selectedDatesArr[] = $slotdaysEachKey;
                                            }
                                            $slotDateShow   = date_create($slotdaysEachKey); 
                                            $slotDateShow   = date_format($slotDateShow, 'M d');
                                            $slotDateValDay = strtotime($slotdaysEachKey);
                                            $slotDateValDay = date('l', $slotDateValDay);

                                      $showSlotTimings .= $slotDateValDay.', '.$slotDateShow.' at '.implode(', ',$timeSlot).'<br>'; 
                                            
                                        }
                                        $selectedDates = implode(',',$selectedDatesArr); //implode(',',$selectedDatesArr);
                                        $selectedDateTime = json_encode($selectedDateTimeArr, TRUE);
                                    // }
                                 // }
                                ?>
                                        
                                <h5 style="font-weight: 500">Event Date & Time :</h5>
                                <h5 class="mb-4"><?php echo $showSlotTimings; ?></h6>
                                
                                <input type="hidden" value="<?php echo $totalDaysCount; ?>" id="totalDays" name="totalDays">
                                <input type="hidden" value="<?php echo $selectedDates; ?>" id="selectedDates" name="selectedDates">
                                <input type="hidden" value='<?php echo $selectedDateTime; ?>' id="selectedDateTime" name="selectedDateTime">
    
                                <input class="form-check-input" type="hidden" name="reqEventExperience" id="expOnetime" value="One Time">
    
                                <input class="input event-date" id="flatpickr-date11"  <?php echo $noSessDisabled; ?> name="reqEventDates1" type="hidden" placeholder="Select event date" readonly value="<?php echo $selecteddate; ?>"/>
    
                                <input class="input form-field" type="hidden" id="reqEventTime" name="reqEventTime" value="<?php echo $selectedtime; ?>" />
                                <input class="input form-field" type="hidden" readonly  <?php echo $noSessDisabled; ?> id="reqEventTime1" name="reqEventTime1" value="<?php echo $timeSlot; ?>"/>
    
                                <div id="eventAddress" style="display: block;">
                                <?php $customerAddressline1 = $customerAddressline2 = $customerCityName = ''; $customerState = 43;
                                if(isset($_SESSION['pf-customerDetails'])) {
                                    $customerAddressline1 = $_SESSION['pf-customerDetails']['customerAddressline1']; 
                                    $customerAddressline2 = $_SESSION['pf-customerDetails']['customerAddressline2'];
                                    $customerCityName     = $_SESSION['pf-customerDetails']['customerCityName'];
                                    $customerState        = $_SESSION['pf-customerDetails']['customerState'];
                                    $customerCityID       = $_SESSION['pf-customerDetails']['customerCityID'];
                                    $customerPincode      = $_SESSION['pf-customerDetails']['customerPincode'];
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
                                            <input class="input" type="text" <?php echo $noSessDisabled; ?> name="reqEventAddressline2" id="reqEventAddressline2" value="<?php echo $customerAddressline2; ?>" onkeyup="reqEventAddressline2ErrHide()">
                                        </div>
                                        <span style='color:var(--col-secondary);' id="reqEventAddressline2Err"></span>
                                    </div>
                                    
                                    <div class="form-input">
                                        <h5 style="font-weight: 500">Event City <sup>*</sup></h5>
                                        <div class="input-box">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <select type="text" class="input form-field" <?php echo $noSessDisabled; ?> id="reqEventCity" name="reqEventCity" onchange="reqEventCityErrHide(),reqEventLocationErrHide()">
                                            <option value="">Select</option>
                                            <?php
                                                $smDBNameCity    = 'sm_city'; $smFieldPrefix = 'city';
                                                $fieldID     = $smFieldPrefix.'ID';
                                                $fieldName   = $smFieldPrefix.'Name';
                                                $fieldFlag   = $smFieldPrefix.'Flag'; 
                                                $fieldStatus = $smFieldPrefix.'Status';
                                                $a = 1;
                                                $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBNameCity WHERE $fieldFlag=1 AND $fieldStatus=1 AND cityForBooking=1 order by cityName");
                                                while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                    $smFieldName = $erpsmEachTableRow[$fieldName];
                                                    $smFieldID = $erpsmEachTableRow[$fieldID];?>  
                                            <option value="<?php echo $smFieldID; ?>" data-state-id="<?php echo $erpsmEachTableRow['stateID']; ?>"<?php if($smFieldID == $customerCityID) { echo 'selected'; } ?>><?php echo $smFieldName; ?></option>
                                            <?php } ?>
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
                                            <select type="text" class="input form-field" <?php echo $noSessDisabled; ?> name="reqEventState" id="reqEventState" onchange="reqEventStateErrHide()">
                                            <option value="">Select</option>
                                            <?php $stateSql = $mysqli->query("SELECT * FROM sm_state WHERE stateFlag=1");
                                                while($stateRow   = mysqli_fetch_array($stateSql)) {
                                                    $stateIDVal   = $stateRow['stateID'];
                                                    $stateNameVal = $stateRow['stateName']; ?>
                                                <option value="<?php echo $stateIDVal; ?>" <?php if($stateIDVal == $customerState) { echo 'selected'; } ?>><?php echo $stateNameVal; ?></option>
                                              <?php } ?>
                                        </select>
                                        </div>
                                         <span style='color:var(--col-secondary);' id="reqEventStateErr"></span>
                                    </div>
                                </div>
    
                                
                                <div class="form-input" style="display:none;">
                                    <h5 style="font-weight: 500">No. of Hours <sup>*</sup></label>
                                    <div class="input-box">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <select type="text" class="input form-field"  <?php echo $noSessDisabled; ?> onchange="javascript:getCost();" id="reqEventHours" name="reqEventHours">
                                            <option value="">Select</option>
                                            <option value="1" selected>1</option>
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
                                        <h5 style="font-weight: 500">Guests <sup>*</sup></h5>
                                    </div>
                                    <div class="number-input-in">
                                        <button type="button" onclick="decrease('adult-count'), guestupdate(), calculation();">-</button>
                                        <input type="number" onkeyup="javascript: calculation();" class="adult-count" min="1" value="2" id="reqEventGuest" name="reqEventGuest">
                                        <button type="button" onclick="increase('adult-count'), guestupdate(),calculation();">+</button>
                                    </div>
                                </div>
                                
                                <div>
                                    <h5 style="font-weight: 500">Menu Items:</h5>
                                    <ul class="my-3">
                                    <?php
                                        $sessSetmennuCart = $_SESSION['pf-cart']['setmenu'];
                                        foreach($sessSetmennuCart as $sessSetmennuCartVal) {
                                    ?>
                                        <li class="d-flex justify-content-between">
                                            <span style="font-size: 14px;">* <?php echo $sessSetmennuCartVal['dishname']; ?></span>
                                            <span style="min-width: 60px; font-size: 14px; margin-left: 10px;"><?php echo $sessSetmennuCartVal['qty']; ?> nos</span>
                                        </li>
                                    <?php } ?>
                                    </ul>
                                </div>
                                
                                <?php 

                               // echo "<pre>"; print_r($_SESSION['pf-cart']['setmenudetails-summary']); 
                                    $totalDurationinHrs = $_SESSION['pf-cart']['setmenudetails-summary']['totalDurationHrs'];
                                    $totalCost          = ceil($_SESSION['pf-cart']['setmenudetails-summary']['totalCost']);
                                    $totalCost          =  number_format((float)$totalCost, 2, '.', '');
                                    
                                    $durationfrominHrs  = $_SESSION['pf-cart']['setmenudetails-summary']['durationfrom'];
                                    $durationtoinHrs    = $_SESSION['pf-cart']['setmenudetails-summary']['durationto'];
                                    
                                    $totalFromCost      = $_SESSION['pf-cart']['setmenudetails-summary']['costfrom'];
                                    $totalToCost        = $_SESSION['pf-cart']['setmenudetails-summary']['costto'];
                                    
                                    $servesuptoCostfrom = $_SESSION['pf-cart']['setmenudetails-summary']['servesuptoCostfrom'];
                                    $servesuptoCostto   = $_SESSION['pf-cart']['setmenudetails-summary']['servesuptoCostto'];

                                    $servesuptoSess     = $_SESSION['pf-cart']['setmenudetails-summary']['servesupto'];
                                    $showcostPP         = ceil($_SESSION['pf-cart']['setmenudetails-summary']['totalCost']/$servesuptoSess);
                                    $showcostPP         =  number_format((float)$showcostPP, 2, '.', '');
                                ?>
    
<input id="reqEventActualDuration" name="reqEventActualDuration" type="hidden" value="<?php echo $totalDurationinHrs; ?>"/>
<input id="reqEventEstActual" name="reqEventEstActual" type="hidden" value="<?php echo $totalCost; ?>"/>

<input id="reqEventDurationFrom" name="reqEventDurationFrom" type="hidden" value="<?php echo $durationfrominHrs; ?>"/>
<input id="reqEventDurationTo" name="reqEventDurationTo" type="hidden" value="<?php echo $durationtoinHrs; ?>"/>

<input id="reqEventEstFrom" name="reqEventEstFrom" type="hidden" value="<?php echo $totalFromCost; ?>"/>
<input id="reqEventEstTo" name="reqEventEstTo" type="hidden" value="<?php echo $totalToCost; ?>"/>

<input id="reqEventPerPersonCost" name="reqEventPerPersonCost" type="hidden" value="<?php echo $showcostPP; ?>"/>
    
    
                                <div class="chef-menu-cart-text">
                                    <ul class="mt-1"> 
                                         <li>
                                            <span style="font-size: 14px;">Estimated Duration: </span>
                                            <span style="font-size: 14px; font-weight: 600;">from <?php echo $durationfrominHrs; ?> hrs to <?php echo $durationtoinHrs; ?> hrs</span>
                                        </li>
                                        <li>
                                            <span style="font-size: 14px;">Estimated Cost: </span>
                                            <span style="font-size: 14px; font-weight: 600;">$<?php echo $totalCost; ?></span>
                                        </li>
                                        <li>
                                            <span style="font-size: 14px;">Est. Cost Per Serving: </span>
                                            <span style="font-size: 14px; font-weight: 600;">$<?php echo $showcostPP; ?></span>
                                        </li>
                                        <!-- <li>
                                            <span style="font-size: 14px;">Estimated Cost: </span>
                                            <span style="font-size: 14px; font-weight: 600;">from $<?php echo $totalFromCost; ?> to $<?php echo $totalToCost; ?></span>
                                        </li>
                                        <li>
                                            <span style="font-size: 14px;">Est. Cost Per Serving: </span>
                                            <span style="font-size: 14px; font-weight: 600;">from $<?php echo $servesuptoCostfrom; ?> to $<?php echo $servesuptoCostto; ?></span>
                                        </li> -->
                                    </ul>
                                </div>
                                <hr>
                                
                                <!-- Additional Details -->
    
                                <div class="form-input">
                                    <label>Dietary Requirement</label>
                                        <select id="reqDietaryRequirement" name="reqDietaryRequirement[]" class="selectpicker w-100 input" <?php echo $noSessDisabled; ?> data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" title=" --- "  onchange="reqDietaryRequirementErrHide()">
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
                                    <span style='color:var(--col-secondary);' id="reqDietaryRequirementErr"></span>
                                </div>
    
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
                                    <span style='color:var(--col-secondary);' id="reqKitchenVesselsErr"></span>
                                     <p class="mt-3"><i class="fas fas fa-circle-info"></i> <span style="font-size: small;">To help your chef plan and prepare effectively, please list the kitchen equipment available at your home (e.g., stove, oven, microwave, blender, food processor, pots and pans, knives, cutting boards, etc.). This ensures the chef can tailor the menu and bring any additional tools if needed.</span></p>
                                </div>
    
                                <div class="form-input mt-4">
                                    <label>Tell us more</label>
                                    <div class="number-input-in">
                                        <textarea class="textarea" name="reqCustomerNote" <?php echo $noSessDisabled; ?>  id="reqCustomerNote" rows="4" placeholder="Dietaries, vibe of event - causual, sharing etc, any equipment needed etc" onkeyup="reqCustomerNoteErrHide()"></textarea>
                                    </div>
                                    <span style='color:var(--col-secondary);' id="reqCustomerNoteErr"></span>
                                </div>
                                
                                <div class="chef-menu-cart-btn mt-4">
                                    <span id="minimumAmtErr" class="text-danger"></span>
                                    <span class="text-danger" id="submitMsgErr"></span>
                                    <button type="submit" id="submit" onclick="return confirm('Are you sure you didnt miss anything? You wont be able to modify the booking details once confirmed. Click OK to continue or Cancel to update the booking details.?');"  name="submit"  <?php echo $noSessDisabled; ?> class="btn btn-light" style="background: var(--col-secondary);">Proceed</button>
                                    
                                    <p class="mt-3" style="font-size: small;"><b>Note:</b><br>a. Please be aware that this is only an estimate. The Chef will provide the final price after review. You will not be charged until you and the Chef agree on the pricing and you receive a payment link from the Chef.<br>
                                    b. The estimate does NOT include the groceries.<br>c. 3% convenience fee will be applied by the payment aggregator at the time of payment.</p>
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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script> 
    $(function() {
         $('#reqEventCity').on('change', function (event) {
            var val = $(this).val();
            var sub = $('#reqEventLocation');

             //$('#reqEventLocation').val('').prop('selectedIndex', 0); 
           // $('#reqEventLocation').val(''); // Reset pincode value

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
                    $(this).wrap("<span>").parent().hide();
                  }
                }
            });
        });

        $('#reqEventCity').trigger('change');
    });
</script>

    <script>
        function calculation(){ 
            
            var totalGuest    = parseInt(document.getElementById('reqEventGuest').value);
            var perpersoncost = document.getElementById('reqEventPerPersonCost').value;

            var wscount       = document.getElementById('waitstaffRequired').value;
            var wsamt         = parseInt(document.getElementById('waitstaffCharge').value);

            if (isNaN(wsamt)) { wsamt = 0; }

            if(totalGuest == 0 || totalGuest < 0) {
                totalGuest = 1;
                document.getElementById('reqEventGuest').value = totalGuest;
            }
            if(totalGuest == '') {
                totalGuest = 1;
            }

            totalDays  = 1;
            var minimumMust       = parseInt(document.getElementById('barMinimumVal10Per').value);  
            var reqEventEstActual = perpersoncost*totalGuest*totalDays;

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
                 reqEventEstActual = reqEventEstActual+wsamt;
            }
            if(wscount == totalGuest){
                   document.getElementById("waitstaffli").style.display = "block"; 
                   document.getElementById("waitstaffli").className     = "d-flex";
                   document.getElementById("waitstaffIncluded").value   = 1; 
                 reqEventEstActual = reqEventEstActual+wsamt;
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
        }
        
    </script>
    <!---->

    <script type="text/javascript">
        function validation() {
            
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
              var actualcost = parseInt(document.getElementById('actualcostForValidation').value);   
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
        function setmenusummaryvalidation(){ 

          var reqEventAddressline1  = document.getElementById('reqEventAddressline1').value;
          var reqEventAddressline2  = document.getElementById('reqEventAddressline2').value;
          var reqEventCity          = document.getElementById('reqEventCity').value;
          var reqEventLocation      = document.getElementById('reqEventLocation').value;
          var reqEventState         = document.getElementById('reqEventState').value;

          var reqDietaryRequirement = document.getElementById('reqDietaryRequirement').value;
          var reqBurners            = document.getElementById('reqBurners').value;
          var reqKitchenVessels     = document.getElementById('reqKitchenVessels').value;
          var reqCustomerNote       = document.getElementById('reqCustomerNote').value;

        const regAddress = /<script\b[^>]*>([\s\S]*?)<\/script\b[^>]*>/gm;
        if (reqEventAddressline1 === "") {
            document.getElementById("reqEventAddressline1Err").innerHTML = "Please Enter Address Line 1...!";
            document.getElementById("reqEventAddressline1").focus();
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
            document.getElementById("reqEventCityErr").innerHTML = "Please Enter city...!";
            document.getElementById("reqEventCity").focus();
            return false;
        } 
        if(regAddress.test(reqEventCity)) {
            document.getElementById("reqEventCityErr").innerHTML = "Invalid city name...!";
            document.getElementById("reqEventCity").focus();
            return false;
        } 
        if(reqEventLocation == ''){ 
            document.getElementById('reqEventLocationErr').innerHTML = 'Please select event postal code...!';
            document.getElementById('reqEventLocation').focus();
            return false;
        }
        if (reqEventState == "" || reqEventState == 0) {
            document.getElementById("reqEventStateErr").innerHTML = "Please select state...!";
            document.getElementById("reqEventState").focus();
            return false;
        } 

        if (reqDietaryRequirement == "" || reqDietaryRequirement == 0) {
            document.getElementById("reqDietaryRequirementErr").innerHTML = "Please select Dietary requirement...!";
            document.getElementById("reqDietaryRequirement").focus();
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

            var finalAmt    = parseFloat(document.getElementById('reqEventEstFrom').value); 
            var minimumAmt    = parseFloat(document.getElementById('reqEventMinimumSpend').value);
            if(finalAmt == minimumAmt){ 
                 document.getElementById('minimumAmtErr').innerHTML = '';
            }
            if(finalAmt > minimumAmt){ 
                  document.getElementById('minimumAmtErr').innerHTML = '';
            }
            if(finalAmt < minimumAmt){ 
                  document.getElementById('minimumAmtErr').innerHTML = 'Minimum Value must be $'+minimumAmt;
                  return false;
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
document.getElementById("reqEventCity").addEventListener("change", function () {
    
    var selectedCity = this.options[this.selectedIndex];
    var stateID = selectedCity.getAttribute("data-state-id");

    if (stateID) {
        document.getElementById("reqEventState").value = stateID;
    }
});
</script>
</body>
</html>