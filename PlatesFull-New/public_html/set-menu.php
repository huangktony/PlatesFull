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
        $chefRow           = mysqli_fetch_array($chefSql);
        $chefID            = $chefRow['chefID'];
        $chefFirstName     = $chefRow['chefFirstName'];
        $chefFirstNameUrl  = str_replace(' ', '-', strtolower($chefFirstName));
        $chefFirstNameUrl  = clean($chefFirstNameUrl);
        $chefLastName      = trim($chefRow['chefLastName']); 
        $chefLastNameUrl   = str_replace(' ', '-', strtolower($chefLastName)); 
        $chefLastNameUrl   = clean($chefLastNameUrl);
        $chefHourlyCharges = $chefRow['chefHourlyCharges'];
        $chefMinimumSpend  = $chefRow['chefMinimumSpend'];

        $chefPincodeServed  = $chefRow['chefPincodeServed'];
              $chefPincodeServedArr = array(); 
            if($chefPincodeServed != "") {
                $chefPincodeServedArr = json_decode($chefPincodeServed, TRUE);
            }

        $chefProfilePhotoArr = json_decode($chefRow['chefProfilePhoto'], TRUE);
        $chefProfilePhoto    = $chefProfilePhotoArr[1];
        $chefBanner1         = $chefProfilePhotoArr[2];
        if($chefProfilePhoto == '') {  $chefProfilePhoto = 'no-img-chef.png'; }
        if($chefBanner1      == '') {  $chefBanner1 = 'no-img-banner.jpg'; }
    }
}

   // if(!isset($_SESSION['pf-customerDetails'])) {
   //      $_SESSION['redirectTo'] = $pgl_chef_idish."/".$chefLastNameUrl."/".$chefUniqueID; 
   //      $noSessDisabled = 'disabled'; 
   //      $disabledLoginMsg = '<div class="alert alert-warning alert-container mb-3" role="alert"><span style="font-size: small;">You need to login to proceed with a booking.<br><a style="font-size: small;" href="'.$pgl_user_login.'/logintocontinue">Click here to Login</a></span></div>';
   //  }


   //  if(isset($_SESSION['pf-customerDetails'])) {
   //      unset($_SESSION['redirectTo']); 
   //      $noSessDisabled = '';
   //      $disabledLoginMsg = '';
   //  }



    // if(!isset($_SESSION['slots']) && !isset($_POST['submit'])) {
    //     header("Location: ".$pgl_chef_weekly_slot."/set-menu/".$chefLastNameUrl."/".$chefUniqueID); exit; 
    // }


    if(isset($_POST['slotsubmit']) && isset($_SESSION['slots'])){
       //  echo "<pre>"; print_r($_POST); //exit;
       //  $selecteddate = $_SESSION['slots']['selecteddate'];
       //  $selectedtime = $_POST['freeTimeSlots'];
       
       // $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$selectedtime'");
       // $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
       // $timeSlot               = $preferredtimeofworkRow['preferredtimeofworkName']; 

       //  $arrayDays =  array(); $showSlotTimings = '';
       //  $Variable1 = strtotime($_SESSION['slots']['selectedDateFrom']);
       //  $Variable2 = strtotime($_SESSION['slots']['selectedDateTo']);
       //  for ($currentDate = $Variable1; $currentDate <= $Variable2; $currentDate += (86400)){
       //      $store = date('Y-m-d', $currentDate);
       //      $arrayDays[] = $store;
       //      $_SESSION['slots']['selectedtimeslot'][$store] = $_POST[$store];
       //  }
       //  header("Location: ".$pgl_chef_idish."/".$chefLastNameUrl."/".$chefUniqueID); exit;
       // echo "<pre>"; print_r($_POST); print_r($_SESSION['slots']); exit;
       //unset($_SESSION['slots']); 
    }


    if(isset($_SESSION['slots'])){
         // echo "<pre>"; print_r($_SESSION['slots']); exit;
        
        // $selecteddate = $_SESSION['slots']['selecteddate'];
        // $selectedtime = $_SESSION['slots']['selectedtimeslot'];

        // $arrayDays =  array(); $showSlotTimings = '';
        // $Variable1 = strtotime($_SESSION['slots']['selectedDateFrom']);
        // $Variable2 = strtotime($_SESSION['slots']['selectedDateTo']);
        // for ($currentDate = $Variable1; $currentDate <= $Variable2; $currentDate += (86400)){
        //     $store = date('Y-m-d', $currentDate);
        //     $arrayDays[] = $store;
        // }
    }


  if(isset($_POST['submit'])){
          //  echo "<pre>"; print_r($_POST); exit;
        if(!isset($_SESSION['pf-customerDetails'])) {
            $_SESSION['redirectTo'] = $pgl_chef_idish."/".$chefFirstNameUrl."/".$chefUniqueID; 
            header("Location: ".$pgl_user_login."/logintocontinue"); exit; exit;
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
            unset($_SESSION['pf-cart']); unset($_SESSION['slots']);
             //header("Location: ".$pgl_chef_idish."/".$chefLastNameUrl."/".$chefUniqueID."/reqsuccess"); exit;
            header("Location: ".$pgl_booking_confirmation."/".$reqUniqueID."/confirmation"); exit;
        }
        if($requestiDishSql == true) {
             header("Location: ".$pgl_chef_idish."/".$chefLastNameUrl."/".$chefUniqueID."/reqfailed"); exit;
        }

    }

if(isset($_SESSION['pf-cart']['setmenudetails']['chefID']) && $_SESSION['pf-cart']['setmenudetails']['chefID'] != $chefID) {
  unset($_SESSION['pf-cart']);
}
// if(!isset($_SESSION['slots'])) {
//   header("Location: ".$pgl_chef_weekly_slot."/set-menu/".$chefLastNameUrl."/".$chefUniqueID); exit;
// }

?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Personalise Individual Menus | Platesfull</title>
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo $domainName; ?>/assets/img/logo/favicon.png">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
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

        @media screen and (min-width: 601px) {
            div.menu-item {
                font-size: 16px;
            }
        }

        @media screen and (max-width: 600px) {
            div.menu-item {
                font-size: 12px;
            }
        }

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
                            <img loading="lazy" src="<?php echo $urlChefDocumentsLink; ?>/<?php echo $chefProfilePhoto; ?>">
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

                <input id="reqEventHourlyCharge" name="reqEventHourlyCharge" type="hidden" value="<?php echo $chefHourlyCharges; ?>"/>
                <input id="reqEventMinimumSpend" name="reqEventMinimumSpend" type="hidden" value="<?php echo $chefMinimumSpend; ?>"/>

                <?php $slotPageLink = $pgl_chef_setmenu_slot."/set-menu/".$chefLastNameUrl."/".$chefUniqueID; ?>
                <input type="hidden" id="slotPageLink" name="slotPageLink" value="<?php echo $slotPageLink; ?>">

                <div class="row chef-menu-container">
                    <div class="col-12">
                    <?php
                    $modelID = 1;
                    $dishecategorySql = $mysqli->query("SELECT * FROM sm_dish_category WHERE dishcategoryFlag=1");
                    while($dishecategoryRow     = mysqli_fetch_array($dishecategorySql)) {
                    $dishcategoryName = $dishecategoryRow['dishcategoryName'];
                    $dishcategoryID   = $dishecategoryRow['dishcategoryID']; 
    
                    $idishSql = $mysqli->query("SELECT * FROM individual_dish WHERE chefID='$chefID' AND idishDishCategory=$dishcategoryID AND idishFlag=1");
                    $idishSqlCount = mysqli_num_rows($idishSql);
                    if($idishSqlCount > 0) {
                    ?>

                        <div class="chef-menu-items">
                            <div class="chef-menu-items-title">
                                <h4><?php echo $dishcategoryName; ?></h4>
                            </div>
                            <div class="chef-menu-item">
                            <?php
                            while($idishRow = mysqli_fetch_array($idishSql)) {
                                $idishIDVal             = trim($idishRow['idishID']);
                                $idishNameVal           = trim($idishRow['idishName']); 

                                $idishTypeVal           = trim($idishRow['idishType']);
                                $idishServingDetailsVal = trim($idishRow['idishServingDetails']);
                                $idishPriceVal          = trim($idishRow['idishPrice']);
                                $idishMinQtyVal         = trim($idishRow['idishMinQty']);
                                $idishMaxQtyVal         = trim($idishRow['idishMaxQty']);

                                $idishMenuDetailsVal    = trim($idishRow['idishMenuDetails']);
                                $idishDietaryAttributes = $idishRow['idishDietaryAttributes'];
                                $dietaryattributesNameAll = '';
                                if($idishDietaryAttributes != "") {
                                    $idishDietaryAttributesArr = json_decode($idishDietaryAttributes, TRUE);
                                    $dietaryattributesName     = $dietaryattributesIcon = array();
                                   
                                    foreach($idishDietaryAttributesArr as $idishDietaryAttributesArrVal) {
                                        $daSql = $mysqli->query("SELECT * FROM sm_dietary_attributes WHERE dietaryattributesID='$idishDietaryAttributesArrVal'");
                                        $daRow                   = mysqli_fetch_array($daSql); 
                                        $dietaryattributesIcon1  = $daRow['dietaryattributesIcon'];
                                        $dietIconPath            = $urlDietaryIconsLink.'/'.$dietaryattributesIcon1;
                                        $dietaryattributesName1  = $daRow['dietaryattributesName'];
                                        $dietaryattributesName[] = '<li>'.$daRow['dietaryattributesName'].'</li>';

                                    if($dietaryattributesIcon1 != '') {
                                    $dietaryattributesIcon[] = '<img src="'.$dietIconPath.'" style="width: 75px; height: 75px;" alt="'.$dietaryattributesName1.'" title="'.$dietaryattributesName1.'">'; }
                                    } 

                                    $dietaryattributesNameAll = implode("",$dietaryattributesName);
                                    $dietaryattributesIconAll = implode("",$dietaryattributesIcon);
                                }


                            $idishImageVal = trim($idishRow['idishImage']);
                            $sessQty = 0;
                            if(isset($_SESSION['pf-cart']['setmenu'][$idishIDVal])) { $sessQty = $_SESSION['pf-cart']['setmenu'][$idishIDVal]['qty']; }

                            ?>
                                <div class="menu-item">
                                    
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <img class="img-thumbnail" loading="lazy" data-bs-toggle="modal" data-bs-target="#imageModal<?php echo $modelID; ?>" src="<?php echo $urlDishImagesLink; ?>/<?php echo $idishImageVal; ?>" style="border-radius: unset; width: 60px; height: 60px; cursor: zoom-in;">
                                        </div>
                                        <div class="flex-grow-1 ms-1 mb-1">
                                            <?php echo $idishNameVal; ?>  
                                            <?php if($idishServingDetailsVal != '') { ?>
                                                <small class="fw-normal">[Serves Upto <?php echo $idishServingDetailsVal; ?>]</small>
                                            <?php } ?>
                                            <?php echo ' [$'.$idishPriceVal.']'; ?>
                                        </div>
                                    </div>

                                    <div class="menu-item-count" style="min-width: 106px;">
                                        <button type="button" onclick="decrease('<?php echo $dishcategoryID.$idishIDVal; ?>'), addToSetMenuCart(<?php echo $idishIDVal; ?>, 'dec');">-</button>

                                        <input type="number" id="dishqty<?php echo $idishIDVal; ?>" name="dishqty<?php echo $idishIDVal; ?>" class="<?php echo $dishcategoryID.$idishIDVal; ?>" value="<?php echo $sessQty; ?>" readonly>

                                        <input type="hidden" id="dishqtyMin<?php echo $idishIDVal; ?>" name="dishqtyMin<?php echo $idishIDVal; ?>" value="<?php echo $idishMinQtyVal; ?>">
                                        <input type="hidden" id="dishqtyMax<?php echo $idishIDVal; ?>" name="dishqtyMax<?php echo $idishIDVal; ?>" value="<?php echo $idishMaxQtyVal; ?>">

                                        <input type="hidden" id="dishid<?php echo $idishIDVal; ?>" name="dishid<?php echo $idishIDVal; ?>" class="<?php echo $dishcategoryID.$idishIDVal; ?>" value="<?php echo $idishIDVal; ?>">

                                        <button type="button" onclick="increase('<?php echo $dishcategoryID.$idishIDVal; ?>'), addToSetMenuCart(<?php echo $idishIDVal; ?>, 'inc');">+</button>
                                    </div>
                                </div>
                        
                                <!-- Modal -->
                                <div class="modal fade" id="imageModal<?php echo $modelID; ?>" tabindex="-1" aria-labelledby="imageModalLabel<?php echo $modelID; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-xl">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4><?php echo $idishNameVal; ?> <span>by <?php echo $chefLastName; ?></span></h4>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="container-fluid" style="text-align: center;">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <img class="img-thumbnail w-100 h-100" loading="lazy" style="border-radius: unset;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $idishImageVal; ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h5 class="text-start mb-3">Dietary attributes</h5>
                                                            
                                                            <ul style="list-style: inside;" class="text-start fs-6 mb-4">
                                                                <?php if($dietaryattributesNameAll != '') { 
                                                                    echo $dietaryattributesIconAll; //echo $dietaryattributesNameAll; 
                                                                } 
                                                                    else { echo 'Not Available'; } ?>
                                                            </ul>
                                                            <h5 class="text-start mb-3">Menu Details</h5>
                                                            <p class="text-start mb-3"><?php if($idishMenuDetailsVal != '') { echo $idishMenuDetailsVal; } else { echo 'Not Available'; } ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php $modelID++; } ?>
                            <!-- modal ends -->
                            </div>
                        </div>

                    <?php } } ?>
                    </div>
                    
                    <div class="d-none d-lg-block my-4">
                        <div class="d-flex justify-content-end">
                        <?php //print_r($_SESSION['pf-cart']['setmenudetails']);
                            $fromsess = $_SESSION['pf-cart']['setmenudetails']['servesuptoCostfrom'];
                            $tosess = $_SESSION['pf-cart']['setmenudetails']['servesuptoCostto'];

                            $fromTimesess = $_SESSION['pf-cart']['setmenudetails']['durationfrom'];
                            $toTimesess = $_SESSION['pf-cart']['setmenudetails']['durationto'];

                            $fromcostsess = $_SESSION['pf-cart']['setmenudetails']['costfrom'];
                            $tocostsess = $_SESSION['pf-cart']['setmenudetails']['costto'];

                             $actualcostSess = $_SESSION['pf-cart']['setmenudetails']['totalCost'];
                            $servesuptoSess = $_SESSION['pf-cart']['setmenudetails']['servesupto'];

                             if($fromsess > 0 && $tosess > 0) { 
                                 $showfromto     = 'from $'.$fromsess.' to $'.$tosess;
                                 $showcostfromto = 'from $'.$fromcostsess.' to $'.$tocostsess;
                                 $showTimefromto = ceil($fromTimesess).' hrs to '.ceil($toTimesess).' hrs'; 
                                 $showcostPP     = ceil($actualcostSess/$servesuptoSess);
                                
                                 $showcostPP     = '$'.number_format($showcostPP,2);
                                 $showcost       = '$'.number_format($actualcostSess,2);

                            }
                            if($fromsess == 0 || $tosess == 0) { $showfromto = '$--'; $showcostfromto =  '$--';  $showTimefromto = '--hrs';  $showcostPP = '$--';  $showcost = '$--';}
                        ?>
                            <button class="btn btn-dark me-3" style="width: 8rem;" onclick="javascript:bookingvalidation();">Book Now</button>
                            <!--<p style="font-size: 20px; font-weight: 700; line-height: 28px; margin-top: 10px;">-->
                            <!--    Price :  <span id="dishtotalspandesk" style="font-size: 20px; font-weight: 700; line-height: 28px; margin-top: 10px;"><?php echo $showfromto; ?></span> per person-->
                            <!--</p>-->
                            <!-- <p style="font-size: 16px; font-weight: 600; line-height: 24px;">
                                Estimated Duration: <span id="timeMsgDesk"><?php echo $showTimefromto; ?></span><br>
                                Estimated Cost: <span id="costMsgDesk"><?php echo $showcostfromto; ?></span><br>
                                Estimated Cost Per Serving: <span id="dishtotalspandesk" style="font-size: 16px; font-weight: 700;"><?php echo $showfromto; ?></span>
                            </p> -->

                            <p style="font-size: 16px; font-weight: 600; line-height: 24px; display: none;">
                              
                                Estimated Cost: <span id="costMsgDesk"><?php echo $showcostfromto; ?></span><br>
                                Estimated Cost Per Serving: <span id="dishtotalspandesk" style="font-size: 16px; font-weight: 700;"><?php echo $showfromto; ?></span>
                            </p>

                            <p style="font-size: 16px; font-weight: 600; line-height: 24px;">
                                Estimated Duration: <span id="timeMsgDesk"><?php echo $showTimefromto; ?></span><br>
                                Estimated Cost: <span id="actualcostdesk"><?php echo $showcost; ?></span><br>
                                Estimated Cost Per Serving: <span id="actualcostppdesk" style="font-size: 16px; font-weight: 700;"><?php echo $showcostPP; ?></span>
                            </p>

                        </div>
                        <p id="errorMsg1" class="text-end text-danger" style="font-size: 12px;"></p>
                    </div>
                    
                    <!-- Mobile Summary -->
                    <div class="d-block d-lg-none" style="left: 0; width: 100%; z-index: 99; padding: 12px; bottom: -1px; position: fixed; background: var(--col-primary); border-top: 1px solid #E6E9F0;">
                        <div style="display: flex; align-items: center; justify-content: space-between;" class="">
                            <div class="">
                                <p class="text-white" style="font-size: 15px; font-weight: 600; line-height: 28px;display: none;">
                                    Est. Cost Per Serving : <span class="text-white" id="dishtotalspanmobile" style="font-size: 15px; font-weight: 600; line-height: 28px;"><?php echo $showfromto; ?></span>
                                </p>
                                <p class="text-white" style="font-size: 15px; font-weight: 600; line-height: 28px;">
                                    Est. Cost Per Serving : <span class="text-white" id="actualcostppmobile" style="font-size: 15px; font-weight: 600; line-height: 28px;"><?php echo $showcostPP; ?></span>
                                </p>
                                <p class="text-white" style="font-size: 14px; font-weight: 500; line-height: 20px; color: #40495c;display: none;">
                                    Est. Cost: <span class="text-white" id="costMsgMob" style="font-size: 14px;"><?php echo $showcostfromto; ?></span>
                                </p>
                                <p class="text-white" style="font-size: 14px; font-weight: 500; line-height: 20px; color: #40495c;">
                                    Est. Duration: <span class="text-white" id="timeMsgMob" style="font-size: 14px;"><?php echo $showTimefromto; ?></span><br>
                                    Est. Cost: <span class="text-white" id="actualcostmobile" style="font-size: 14px;"><?php echo $showcost; ?></span>
                                </p>
                            </div>
                            <div class="">
                                <span id="errorMsg2" class="text-end text-danger" style="font-size: 11px;"></span>
                                <button class="btn btn-light" onclick="javascript:bookingvalidation();">Book Now</button>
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
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <script src="<?php echo $domainName; ?>/js/platesfull-app.js"></script>

<script type="text/javascript">
    function bookingvalidation(){
        if (window.XMLHttpRequest) { // Mozilla & other compliant browsers
            request = new XMLHttpRequest();
          }
          else if (window.ActiveXObject) { // Internet Explorer
            request = new ActiveXObject("Microsoft.XMLHTTP");
          }
          request.onreadystatechange = function ajaxResponse() {
            if (request.readyState == 4) {
              var returnFlag = request.responseText;
              if (returnFlag == 1) {
                document.getElementById('errorMsg1').innerHTML = 'Please select any dish!';
                document.getElementById('errorMsg2').innerHTML = 'Please select any dish!';
            }
            if(returnFlag != 1) {
                document.getElementById('errorMsg1').innerHTML = '';
                document.getElementById('errorMsg2').innerHTML = '';
                var slotlink = document.getElementById('slotPageLink').value; 
                window.location.href = slotlink;
           } 
         }
       }

        url  = '<?php echo $urlRewriteSiteLink; ?>/include-ajax.php?check=booking';
      //alert(url);
      request.open("GET", url,true);
      request.send(null);
  }
</script>

<script type="text/javascript">
    function addToSetMenuCart(did, incdec){
       
        if (window.XMLHttpRequest) { // Mozilla & other compliant browsers
            request = new XMLHttpRequest();
          }
          else if (window.ActiveXObject) { // Internet Explorer
            request = new ActiveXObject("Microsoft.XMLHTTP");
          }
          request.onreadystatechange = function ajaxResponse() {
            if (request.readyState == 4) {
              var returnFlag = request.responseText;
               var a = returnFlag.split("/");
              if (returnFlag == 1) {
                 document.getElementById('timeMsgDesk').innerHTML         = a[0];
                 document.getElementById('costMsgDesk').innerHTML         = a[1];
                 document.getElementById('timeMsgMob').innerHTML          = a[0];
                 document.getElementById('costMsgMob').innerHTML          = a[1];
                 document.getElementById('dishtotalspandesk').innerHTML   = a[2];
                 document.getElementById('dishtotalspanmobile').innerHTML = a[2];

                  document.getElementById('actualcostdesk').innerHTML   = a[3];
                 document.getElementById('actualcostppdesk').innerHTML   = a[4];


                 document.getElementById('actualcostmobile').innerHTML = a[3];
                 document.getElementById('actualcostppmobile').innerHTML = a[4];

                    // $("#setmenucart").load(" #setmenucart");
            }
            if(returnFlag != 1) {
                  document.getElementById('timeMsgDesk').innerHTML         = a[0];
                 document.getElementById('costMsgDesk').innerHTML         = a[1];
                 document.getElementById('timeMsgMob').innerHTML          = a[0];
                 document.getElementById('costMsgMob').innerHTML          = a[1];
                 document.getElementById('dishtotalspandesk').innerHTML   = a[2];
                 document.getElementById('dishtotalspanmobile').innerHTML = a[2];

                  document.getElementById('actualcostdesk').innerHTML   = a[3];
                 document.getElementById('actualcostppdesk').innerHTML   = a[4];

                 
                 document.getElementById('actualcostmobile').innerHTML = a[3];
                 document.getElementById('actualcostppmobile').innerHTML = a[4];

                // $("#setmenucart").load(" #setmenucart");
           } 
         }
       }

        var dishqtymin = parseInt(document.getElementById('dishqtyMin'+did).value);
        var dishqtymax = parseInt(document.getElementById('dishqtyMax'+did).value);
        var dishqty    = parseInt(document.getElementById('dishqty'+did).value);

        var incdectype = incdec;

        if(incdectype == 'inc') {
            if(dishqty > 0 && dishqty <= dishqtymin) { document.getElementById('dishqty'+did).value = dishqtymin; }
            if(dishqty >= dishqtymin && dishqty <= dishqtymax) { document.getElementById('dishqty'+did).value = dishqty;  }
            if(dishqty > dishqtymax) { document.getElementById('dishqty'+did).value = dishqtymax;  }
        }
        if(incdectype == 'dec') {
            // alert(dishqtymin+'-'+dishqtymax+'-'+incdectype+'-'+dishqty);
            if(dishqty < dishqtymin) { document.getElementById('dishqty'+did).value = 0; }
            if(dishqty >= dishqtymin && dishqty <= dishqtymax) { document.getElementById('dishqty'+did).value = dishqty; }
            if(dishqty > dishqtymax) { document.getElementById('dishqty'+did).value = dishqtymax; }
        }

        document.getElementById('errorMsg1').innerHTML = '';
        document.getElementById('errorMsg2').innerHTML = '';

        var dishqty = document.getElementById('dishqty'+did).value;

        // var exp      = document.querySelector('input[name="reqEventExperience"]:checked').value;
        var hourcost = document.getElementById('reqEventHourlyCharge').value;

        var totalDays = 1; //document.getElementById('totalDays').value;

        url  = '<?php echo $urlRewriteSiteLink; ?>/include-ajax.php?did='+did+'&qty='+dishqty+'&days='+totalDays+'&hcost='+hourcost+'&new=yes';
      //alert(url);
      request.open("GET", url,true);
      request.send(null);
    }
</script> 

</body>
</html>