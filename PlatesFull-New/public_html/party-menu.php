<?php
    include('include-config.php');

    if(!isset($_GET['chefuid'])) { header("location:".$pgl_our_chefs); exit; }
    if(!isset($_GET['menuid'])) { header("location:".$pgl_our_chefs); exit; }
        
    if(isset($_GET['chefuid'])) {
        
        $chefUniqueID = $_GET['chefuid'];
        $chefSql = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID LIKE '$chefUniqueID' AND chefRegisterDone=1 AND chefActive='Active' AND (chefShowInWeb='Yes') AND chefFlag=1");
        $chefCount = mysqli_num_rows($chefSql);
        
        if($chefCount == 0) {
              header("location:".$pgl_our_chefs); exit;
        }
        
        if($chefCount == 1) {
            $chefRow             = mysqli_fetch_array($chefSql);
            $chefID              = $chefRow['chefID'];
            $chefProfilePhotoArr = json_decode($chefRow['chefProfilePhoto'], TRUE);
            $chefProfilePhoto    = $chefProfilePhotoArr[1];
            $chefBanner1         = $chefProfilePhotoArr[2];
            $chefBanner2         = $chefProfilePhotoArr[3];
            $chefBanner3         = $chefProfilePhotoArr[4];
            
            if($chefProfilePhoto == '') { $chefProfilePhoto = 'no-img-chef.png'; }
            
            if($chefBanner1 == '') { $chefBanner1 = 'no-img-banner.jpg'; }
            $chefCookingVideo  = $chefRow['chefCookingVideo'];
            
            $chefFullName = trim($chefRow['chefFirstName']).' '.trim($chefRow['chefLastName']);
            
            $chefFirstName     = trim($chefRow['chefFirstName']);
            $chefFirstNameUrl  = str_replace(' ', '-', strtolower($chefFirstName));
            $chefFirstNameUrl  = clean($chefFirstNameUrl);
            
            $chefLastName      = trim($chefRow['chefLastName']); 
            $chefLastNameUrl   = str_replace(' ', '-', strtolower($chefLastName)); 
            $chefLastNameUrl   = clean($chefLastNameUrl);

             $chefPage = $pgl_chef_profile.'/'.$chefLastNameUrl.'/'.$chefUniqueID;
            
            $chefAboutSummary   = $chefRow['chefAboutSummary'];
            $chefCity           = $chefRow['chefCityID'];
            $chefPincode        = $chefRow['chefPincode'];
            $chefpincodeName    = '';
            
            if($chefPincode > 0) {
                $pincodeSql       = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$chefPincode' AND postalcodeFlag=1");
                $pincodeRow       = mysqli_fetch_array($pincodeSql); 
                $chefpincodeName  = $pincodeRow['postalcodeName'];
                $postalcodeArea = $pincodeRow['postalcodeArea'];
            }
            
            if($chefCity > 0) {
                $citySql       = $mysqli->query("SELECT * FROM sm_city WHERE cityID='$chefCity' AND cityFlag=1");
                $cityRow       = mysqli_fetch_array($citySql); 
                $chefCityName  = $cityRow['cityName'];
            }
            
            $chefInterestedIn  = trim($chefRow['chefInterestedIn']); 
            $chefHourlyCharges = $chefRow['chefHourlyCharges'];
            $chefMinimumSpend  = $chefRow['chefMinimumSpend'];
            
            $chefAreasofexpertise = $chefRow['chefAreasofexpertise'];
            $areasofexpertiseNameAll = '';
            if($chefAreasofexpertise != "") {
                $chefAreasofexpertiseArr = json_decode($chefAreasofexpertise, TRUE);
                $areasofexpertiseName = array();
                foreach($chefAreasofexpertiseArr as $chefAreasofexpertiseArrVal) {
                    $areasofexpertiseSql = $mysqli->query("SELECT * FROM sm_areas_of_expertise WHERE areasofexpertiseID='$chefAreasofexpertiseArrVal' AND areasofexpertiseFlag=1");
                    $areasofexpertiseRow = mysqli_fetch_array($areasofexpertiseSql); 
                    $areasofexpertiseName[] = $areasofexpertiseRow['areasofexpertiseName'];
                }
                $areasofexpertiseNameAll = implode(", ",$areasofexpertiseName);
            }
            
            $chefCityServed  = $chefRow['chefCityServed'];
            $cityNameAll = '';
            if($chefCityServed != "") {
                $chefCityServedArr = json_decode($chefCityServed, TRUE);
                $cityName = array();
                foreach($chefCityServedArr as $chefCityServedArrVal) {
                    $citySql = $mysqli->query("SELECT * FROM sm_city WHERE cityID='$chefCityServedArrVal' AND cityFlag=1");
                    $cityRow = mysqli_fetch_array($citySql); 
                    $cityName[] = $cityRow['cityName'];
                } 
                $cityNameAll = implode(", ", $cityName);
            }
            
            
            $chefUSP = $chefRow['chefUSP'];
            $chefUSPAll = '';
            if($chefUSP != "") {
                $chefUSPArr = json_decode($chefUSP, TRUE);
                $chefUSPName = array();
                foreach($chefUSPArr as $chefUSPArrVal) {
                    $chefuspSql = $mysqli->query("SELECT * FROM sm_chef_usp WHERE chefuspID='$chefUSPArrVal' AND chefuspFlag=1");
                    $chefuspRow    = mysqli_fetch_array($chefuspSql); 
                    $chefUSPName[] = $chefuspRow['chefuspName'];
                } 
                $chefUSPAll = $chefUSPName[0]; //implode(",",$chefUSPName);
            }
            
            $chefDishesSupported = $chefRow['chefDishesSupported'];
            $dishesNameAll = '';
            if($chefDishesSupported != "") {
                $chefDishesSupportedArr = json_decode($chefDishesSupported, TRUE);
                $dishesName = array();
                foreach($chefDishesSupportedArr as $chefDishesSupportedArrVal) {
                    $dishesSql  = $mysqli->query("SELECT * FROM sm_cuisines WHERE cuisinesID='$chefDishesSupportedArrVal' AND cuisinesFlag=1");
                    $dishesRow  = mysqli_fetch_array($dishesSql); 
                    $dishesName[] = $dishesRow['cuisinesName'];
                } 
                $dishesNameAll = implode(", ",$dishesName);
            }
            
            $chefAreasofexpertiseDetails = $chefRow['chefAreasofexpertiseDetails'];
            $chefAreasofexpertiseDetailsArr = array();
            if($chefAreasofexpertiseDetails  != '') {
                $chefAreasofexpertiseDetailsArr = json_decode($chefAreasofexpertiseDetails, TRUE);
            }

            $ratingPoints = $ratingPointsAvg = $ratingCleanlinessAvg = $ratingCommunicationAvg = $ratingStorytellingAvg = $ratingCheckCount = 0;
            $ratingSqlCheck   = $mysqli->query("SELECT * FROM customer_ratings WHERE chefID='$chefID'");
            $ratingCheckCount = mysqli_num_rows($ratingSqlCheck);
            if($ratingCheckCount > 0) {
                while($ratingRow = mysqli_fetch_array($ratingSqlCheck)) {
                    $ratingPoints        += $ratingRow['ratingPoints'];
                    $ratingCleanliness   += $ratingRow['ratingCleanliness'];
                    $ratingCommunication += $ratingRow['ratingCommunication'];
                    $ratingStorytelling  += $ratingRow['ratingStorytelling'];
                }
                $ratingPointsAvg        = $ratingPoints/$ratingCheckCount;
    
                $ratingCleanlinessAvg   = $ratingCleanliness/$ratingCheckCount;
                $ratingCommunicationAvg = $ratingCommunication/$ratingCheckCount;
                $ratingStorytellingAvg  = $ratingStorytelling/$ratingCheckCount;
            }
            
            $barHC = $chefAreasofexpertiseDetailsArr['bartenderHourlyCharges'];
            $barMS = $chefAreasofexpertiseDetailsArr['bartenderMinimumSpend'];
            
            $nutriHC = $chefAreasofexpertiseDetailsArr['nutritionistHourlyCharges'];
            $nutriMS = $chefAreasofexpertiseDetailsArr['nutritionistMinimumSpend'];
            
            $chelpHC = $chefAreasofexpertiseDetailsArr['cookinghelpHourlyCharges'];
            $chelpMS = $chefAreasofexpertiseDetailsArr['cookinghelpMinimumSpend']; 
            
        }
    }


if(isset($_GET['menuid'])){
    $partymenuUniqueID = $_GET['menuid'];
    $partymenuSql         = $mysqli->query("SELECT * FROM party_menu WHERE partymenuUniqueID LIKE '$partymenuUniqueID' AND partymenuActiveStatus='Active' AND partymenuFlag=1");
    $pmSqlCount           = mysqli_num_rows($partymenuSql);
    if($pmSqlCount == 0) {
        header("location:".$chefPage); exit;
    }
    if ($pmSqlCount == 1) {
            $pmRow = mysqli_fetch_array($partymenuSql);

            $partymenuID              = trim($pmRow['partymenuID']);
            $partymenuUniqueID        = trim($pmRow['partymenuUniqueID']);
            $partymenuName            = trim($pmRow['partymenuName']);
            $partymenuDetails         = trim($pmRow['partymenuDetails']);
           $partyBillingType   = trim($pmRow['party_billing_type']);
              $partymenuImagesVal  = json_decode($pmRow['partymenuImages'], TRUE);
              $partymenuImageVal1  =  $partymenuImagesVal[1];
              $partymenuImageVal2  =  $partymenuImagesVal[2];
              $partymenuImageVal3  =  $partymenuImagesVal[3];
              $partymenuImageVal4  =  $partymenuImagesVal[4];
              $partymenuImageVal5  =  $partymenuImagesVal[5];

            $partymenuCuisine         = trim($pmRow['partymenuCuisine']);
            $dishesSql    = $mysqli->query("SELECT * FROM sm_cuisines WHERE cuisinesID='$partymenuCuisine' AND cuisinesFlag=1");
            $dishesRow    = mysqli_fetch_array($dishesSql); 
            $cuisinesName = $dishesRow['cuisinesName'];

             $partymenuPerPersonCharge   = trim($pmRow['partymenuPerPersonCharge']);
              $partymenuMinimumSpend      = trim($pmRow['partymenuMinimumSpend']);
              $partymenuPerPersonStarting = trim($pmRow['partymenuPerPersonStarting']);
              $partymenuDuration          = trim($pmRow['partymenuDuration']);
            
            $partymenuDuration = trim($pmRow['partymenuDuration']);
            $partymenuDietaryAttributes = $pmRow['partymenuDietaryAttributes'];
            $dietaryAttributesNameAll = '';
            if ($partymenuDietaryAttributes != "") {
                $partymenuDietaryAttributesArr = json_decode($partymenuDietaryAttributes, TRUE);
                $dietaryAttributesName = array();
                foreach ($partymenuDietaryAttributesArr as $attribute) {
                    $daSql = $mysqli->query("SELECT * FROM sm_dietary_attributes WHERE dietaryattributesID='$attribute'");
                    $daRow = mysqli_fetch_array($daSql); 
                    $dietaryAttributesName[] = $daRow['dietaryattributesName'];
                }
                $dietaryAttributesNameAll = implode(", ", $dietaryAttributesName);
            }

            $partymenuBestPractices = $pmRow['partymenuBestPractices'];
            $bestPracticesNameAll = '';
            if ($partymenuBestPractices != "") {
                $partymenuBestPracticesArr = json_decode($partymenuBestPractices, TRUE);
                $bestPracticesName = array();
                foreach ($partymenuBestPracticesArr as $practice) {
                    $bpSql = $mysqli->query("SELECT * FROM sm_best_practices WHERE bestpracticeID='$practice'");
                    $bpRow = mysqli_fetch_array($bpSql); 
                    $bestPracticesName[] = $bpRow['bestpracticeName'];
                }
                $bestPracticesNameAll = implode(", ", $bestPracticesName);
            }

            $partymenuStatus = trim($pmRow['partymenuStatus']);
            $partymenuActiveStatus = trim($pmRow['partymenuActiveStatus']);
    }
}

if(!isset($_SESSION['partymenu'][$partymenuUniqueID])) { $_SESSION['partymenu'][$partymenuUniqueID]['dishtotalcost'] = 0.00; }

$slotPageLink = $pgl_chef_1time_slot.'/party-menu/'.$chefLastNameUrl.'/'.$chefUniqueID.'/'.$partymenuUniqueID;

?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Chef <?php echo $chefLastName; ?> | Party Menu | Platesfull</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo $domainName; ?>/assets/img/logo/favicon.png">
    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
     <link rel="stylesheet" href="<?php echo $domainName; ?>/css/slick.css"> 
     <link rel="stylesheet" href="<?php echo $domainName; ?>/css/slick-theme.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/platesfull-app.css">
    <style>
        .lbImage { position: absolute; bottom: 30px; left: 16px; --bs-text-opacity: 1; color: rgba(var(--bs-white-rgb),var(--bs-text-opacity)) !important; }
        .lightbox-caption { background: var(--col-secondary); }
    </style>
    
    <style>
        .slick-prev { left: -40px; }
        .slick-prev:before { content: "\f060"; font-family: "Font Awesome 6 Free"; color: var(--col-secondary); font-weight: bold; font-size: 21px; background: var(--col-primary); padding: 5px; border-radius: 6px; z-index: 99; }
        .slick-next:before { content: "\f061"; font-family: "Font Awesome 6 Free"; color: var(--col-secondary); font-weight: bold; font-size: 21px; background: var(--col-primary); padding: 5px; border-radius: 6px; z-index: 99; }
        @media (max-width: 576px) {
            .slick-next { right: 10px; z-index: 99; }
            .slick-prev { left: 2px; z-index: 99; }
        }
        .accordion {
        	--bs-accordion-active-color: var(--col-white);
        	--bs-accordion-active-bg: var(--col-primary);
        }

        body.party-menu-theme {
            font-family: 'DM Sans', sans-serif;
            background: radial-gradient(circle at top right, #f3efe8 0%, #fbfaf7 38%, #ffffff 100%);
        }

        .party-menu-main {
            padding-top: 8px;
        }

        .party-menu-shell {
            border-top: 0 !important;
        }

        .party-menu-shell > .container {
            max-width: 1140px;
            background: #ffffff;
            border: 1px solid rgba(24, 44, 77, 0.12);
            border-radius: 22px;
            box-shadow: 0 16px 36px rgba(24, 44, 77, 0.08);
            padding: 14px 22px 44px;
        }

        .party-menu-shell .display-5 {
            font-family: 'Playfair Display', serif;
            color: #172843;
            font-size: clamp(2rem, 3.4vw, 2.9rem);
        }

        .party-menu-shell .chef-menu-items {
            border: 1px solid rgba(24, 44, 77, 0.14);
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 16px;
            background: #fff;
        }

        .party-menu-shell .chef-menu-items-title {
            background: linear-gradient(135deg, #182c4d 0%, #2a4d75 100%);
            height: auto !important;
            min-height: 64px;
            display: flex;
            align-items: center;
            padding: 12px 14px;
        }

        .party-menu-shell .chef-menu-items-title h4 {
            color: #fff;
            margin: 0;
        }

        .party-menu-shell .chef-menu-item {
            padding: 8px 12px;
        }

        .party-menu-shell .menu-item {
            border-bottom: 1px solid #e8edf5;
            padding: 8px 0;
        }

        .party-menu-shell .menu-item:last-child {
            border-bottom: 0;
        }

        .party-menu-shell .menu-item-count button {
            border-radius: 999px;
            width: 28px;
            height: 28px;
            border: 0;
        }

        .party-menu-shell .party-menu-tip {
            background: #f8fbff !important;
            border-left-color: #c79100 !important;
            border-radius: 10px !important;
        }

        .party-menu-shell .pm-carousel-img {
            border-radius: 14px;
        }

        .party-menu-shell .chef-details,
        .party-menu-shell .alert.alert-light {
            border: 1px solid rgba(24, 44, 77, 0.12);
            border-radius: 14px;
            background: #fff;
        }

        .party-menu-shell .btn.btn-dark {
            background: #182c4d;
            border-color: #182c4d;
            color: #fff;
            border-radius: 999px;
            font-weight: 600;
        }

        .party-menu-shell .btn.btn-dark:hover {
            background: #0f1f37;
            border-color: #0f1f37;
        }

        @media (max-width: 768px) {
            .party-menu-shell > .container {
                border-radius: 14px;
                padding: 10px 12px 92px;
            }
        }
    </style>
</head>

<body class="party-menu-theme">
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
    <main class="main party-menu-main">
        <!-- Section Chef Details -->
        <section class="section pt-3 party-menu-shell">
            <div class="container">
                
                <div class="row my-3">
                    <div class="col-12">
                        <p class="display-5 mb-2"><?php echo $partymenuName; ?></p>
                        <?php
                        $pmdCountSql = $mysqli->query("SELECT COUNT(*) AS total FROM party_menu_dish d INNER JOIN party_menu_course c ON d.pmcourseID = c.pmcourseID WHERE d.pmdishActiveStatus='Active' AND d.pmdishFlag=1 AND d.partymenuUniqueID='$partymenuUniqueID' AND c.pmcourseActiveStatus='Active' AND c.pmcourseFlag=1");
                        $pmdCountRow = mysqli_fetch_assoc($pmdCountSql);
                        ?>
                        <h4 class="fw-medium mb-2"> <?php echo $pmdCountRow['total']; ?> <?php echo ($chefInterestedIn === 'Chef') ? 'dishes to choose' : 'options to choose'; ?></h4>

                        
                        <!--<p>Per Person Service Charge : $<?php echo (int)$partymenuPerPersonCharge; ?></p>-->
                        <!--<p>Course Duration : <?php echo $partymenuDuration; ?> Mins</p>-->
                    </div>
                </div>
                <!-- Menu Image Sliders -->
                <div class="row mb-3">
                    <div class="col-12">
                         <div class="carousel slide chef-details-carousel" id="pmCarousel" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <!--<img loading="lazy" style="height: 300px;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal1; ?>">-->
                                    <img loading="lazy" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal1; ?>" class="d-block w-100 pm-carousel-img" alt="Party menu dish prepared by personal chef">

                                </div>
                                <?php if($partymenuImageVal2 != "") { ?>
                                <div class="carousel-item">
                                   <!-- <img loading="lazy" style="height: 300px;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal2; ?>">-->
                                    <img loading="lazy" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal2; ?>" class="d-block w-100 pm-carousel-img" alt="Party menu dish prepared by personal chef">
                                </div>
                                <?php } ?>
                                <?php if($partymenuImageVal3 != "" ) { ?>
                                <div class="carousel-item">
                                    <!--<img loading="lazy" style="height: 300px;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal3; ?>">-->
                                    <img loading="lazy" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal3; ?>" class="d-block w-100 pm-carousel-img" alt="Party menu dish prepared by personal chef">
                                </div>
                                <?php } ?>
                                <?php if($partymenuImageVal4 != "" ) { ?>
                                <div class="carousel-item">
                                    <!--<img loading="lazy" style="height: 300px;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal4; ?>">-->
                                    <img loading="lazy" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal4; ?>" class="d-block w-100 pm-carousel-img" alt="Party menu dish prepared by personal chef">
                                </div>
                                <?php } ?>
                                <?php if($partymenuImageVal5 != "" ) { ?>
                                <div class="carousel-item">
                                    <!--<img loading="lazy" style="height: 300px;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal5; ?>">-->
                                    <img loading="lazy" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal5; ?>" class="d-block w-100 pm-carousel-img" alt="Party menu dish prepared by personal chef">
                                </div>
                                <?php } ?>
                            </div>
                            
                            <button class="carousel-control-prev" type="button" data-bs-target="#pmCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#pmCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Part Menu -->
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="d-flex align-items-center justify-content-between" style="padding: 12px 0; border-top: 1px solid #E6E9F0; border-bottom: 1px solid #E6E9F0;">
                            <?php
                                if ($partyBillingType === 'Per Person') {
                                    $titleText = 'Chef ' . $chefLastName . ' - Menu starts @$' . (int)$partymenuPerPersonStarting . ' pp';
                                    $minSpendLabel = 'Minimum Spend for the dish';
                                } else {
                                    $titleText = 'Party Helper ' . $chefLastName ;
                                    $minSpendLabel = 'Minimum Spend for the service';
                                }
                                ?>
                                
                                <h5><?php echo $titleText; ?></h5>
                                <span class="d-block d-lg-none fw-normal">
                                    <br><?php echo $minSpendLabel; ?> :
                                    <b>$<?php echo (int)$partymenuMinimumSpend; ?></b>
                                </span>

                            </h5>
                            <a class="text-decoration-none" href="<?php echo $chefPage; ?>">
                                <img class="img-fluid rounded-circle" style="width: 80px;" src="<?php echo $urlChefDocumentsLink; ?>/<?php echo $chefProfilePhoto; ?>" alt="Chef <?php echo $chefLastName; ?>'s profile image" loading="lazy">
                            </a>
                            <p class="d-none d-lg-block" style="font-size: 18px; font-weight: 700; line-height: 28px;"><?php echo $minSpendLabel; ?> : $<?php echo (int)$partymenuMinimumSpend; ?></p>
                            
                        </div>
                         <div class="party-menu-tip mb-3" style="background: #f8f9fa; border-left: 4px solid #0d6efd; padding: 10px 12px; border-radius: 4px; font-size: 0.875rem; color: #495057;">
                                <i class="fa-solid fa-lightbulb me-1"></i>
                                Note:  If you’d like different guests to have different appetizers, entrees, or desserts, you can select one dish per category here and mention additional choices in the <strong>Comments</strong> section on the next page. Price will be confirmed by Chef. 
                            </div>
                        
                        <div>
                            <!-- Dish Category #1 -->
                        <?php
                            $i=1;
                            $pmcSql = $mysqli->query("SELECT * FROM party_menu_course WHERE pmcourseActiveStatus='Active' AND pmcourseFlag=1 AND partymenuUniqueID='$partymenuUniqueID' ORDER BY pmcourseID ASC");
                            while ($pmcRow = mysqli_fetch_assoc($pmcSql)) {
                                $pmcourseID           = $pmcRow['pmcourseID'];
                                $pmcourseUniqueID     = $pmcRow['pmcourseUniqueID'];
                                $pmcourseName         = $pmcRow['pmcourseName'];
                                $pmcourseDetails      = $pmcRow['pmcourseDetails'];
                                $pmcourseType         = $pmcRow['pmcourseType'];
                                $pmcourseMaxDishPick  = $pmcRow['pmcourseMaxDishPick'];
                                $pmcourseActiveStatus = $pmcRow['pmcourseActiveStatus'];

                               $pickedCount = isset($_SESSION['partymenu'][$partymenuUniqueID][$pmcourseID]) ? count($_SESSION['partymenu'][$partymenuUniqueID][$pmcourseID]) : 0;
                        ?>
                            <div class="chef-menu-items">
                                <div class="chef-menu-items-title" style="height: 64px;">
                                    <?php
                                    $isChef = ($partyBillingType === 'Per Person');
                                    
                                    $courseLabel = $isChef ? 'Course' : 'Option';
                                    $itemLabel   = $isChef ? 'dishes' : 'options';
                                    ?>

                                    <h4 style="line-height: 1.25rem;">
                                        <?php echo $courseLabel . ' ' . $i; ?> - <?php echo $pmcourseName; ?>
                                        <span style="color: white; font-size: small;">
                                            (<?php echo $pmcourseType; ?>)
                                            <?php if ($pmcourseType === 'Mandatory') { ?>
                                                - Please select <?php echo $pmcourseMaxDishPick; ?> or more <?php echo $itemLabel; ?>
                                            <?php } ?>
                                        </span>
                                    </h4>

                                </div>

                                <input type="hidden" id="slotPageLink" name="slotPageLink" value="<?php echo $slotPageLink; ?>">
                                <input type="hidden" id="type<?php echo $pmcourseID; ?>" name="type<?php echo $pmcourseID; ?>" value="<?php echo $pmcourseType; ?>">
                                <input type="hidden" id="maxpick<?php echo $pmcourseID; ?>" name="maxpick<?php echo $pmcourseID; ?>" value="<?php echo $pmcourseMaxDishPick; ?>">
                                <input type="hidden" id="picked<?php echo $pmcourseID; ?>" name="picked<?php echo $pmcourseID; ?>" value="<?php echo $pickedCount; ?>">

                                <?php if($pickedCount == 0 || $pickedCount <= $pmcourseMaxDishPick) { $coststyle = "display:none"; } ?>
                                <?php if($pickedCount > $pmcourseMaxDishPick) { $coststyle = "display:block"; } ?>

                                <div class="chef-menu-item">
                                    <?php
                                    $pmdSql = $mysqli->query("SELECT * FROM party_menu_dish WHERE pmdishActiveStatus='Active' AND pmdishFlag=1 AND partymenuUniqueID='$partymenuUniqueID' AND pmcourseID='$pmcourseID' ORDER BY pmdishID ASC");
                                    while ($pmdRow = mysqli_fetch_assoc($pmdSql)) {
                                         $pmdishID      = $pmdRow['pmdishID'];
                                         $pmdishName    = $pmdRow['pmdishName'];
                                         $pmdishCost    = $pmdRow['pmdishCost'];
                                         $pmdishDetails = $pmdRow['pmdishDetails'];
                                    ?>
                                    <input type="hidden" id="cost<?php echo $pmdishID; ?>" name="cost<?php echo $pmdishID; ?>" value="<?php echo $pmdishCost; ?>">
                                    <div class="menu-item">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 ms-1 mb-1">
                                                <p>
                                                    <span><?php echo $pmdishName; ?></span><br>
                                                    <?php if($pmdishDetails != '') { ?><span style="font-size: 12px;"><?php echo $pmdishDetails; ?></span><?php } ?>
                                                </p>
                                                <span class="costdiv<?php echo $pmcourseID; ?>" style="color: var(--col-secondary); <?php echo $coststyle; ?>;">$<?php echo $pmdishCost; ?></span>
                                            </div>
                                        </div>
                                    
                                        <?php 
                                        if(isset($_SESSION['partymenu'][$partymenuUniqueID][$pmcourseID][$pmdishID]['dishid'])) { 
                                            $removestyle = "style='display:block;'"; $addstyle = "style='display:none;'"; }
                                        if(!isset($_SESSION['partymenu'][$partymenuUniqueID][$pmcourseID][$pmdishID]['dishid'])) { 
                                            $removestyle = "style='display:none;'"; $addstyle = "style='display:block;'"; }  ?>
                                        <div class="menu-item-count" id="remove<?php echo $pmdishID; ?>" <?php echo $removestyle; ?>>
                                            <button  onclick="partymenuUpdate('Remove', '<?php echo $partymenuUniqueID; ?>', '<?php echo $pmcourseID; ?>', '<?php echo $pmdishID; ?>')" type="button" style="color: var(--col-white); background: var(--col-primary);"><i class="fa-solid fa-check fa-xs"></i></button>
                                        </div> 
                                        
                                        <div class="menu-item-count" id="add<?php echo $pmdishID; ?>" <?php echo $addstyle; ?>>
                                            <button onclick="partymenuUpdate('Add', '<?php echo $partymenuUniqueID; ?>', '<?php echo $pmcourseID; ?>', '<?php echo $pmdishID; ?>')" type="button" style="color: var(--col-white); background: var(--col-primary-light);"><i class="fa-solid fa-plus fa-xs"></i></button>
                                        </div>
                                    </div>
                                     <?php } ?>
                                </div>
                            </div>
                            <?php $i++; } ?>
                            
                        </div>
                    </div>
                </div>
                <?php $dishTotalCost = $_SESSION['partymenu'][$partymenuUniqueID]['dishtotalcost']; ?>
                <div class="d-none d-lg-block">
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-dark me-3" style="width: 8rem;" onclick="javascript:bookingvalidation('<?php echo $partymenuUniqueID; ?>');">Book Now</button>
                        <!-- <p style="font-size: 20px; font-weight: 700; line-height: 28px; margin-top: 10px;">Price : $ <span id="dishtotalspandesk" style="font-size: 20px; font-weight: 700; line-height: 28px; margin-top: 10px;"><?php if($dishTotalCost > 0) { echo $dishTotalCost; } else { echo '--'; } ?></span> per person</p> -->

                       <?php
                        $priceLabel = ($chefInterestedIn === 'Chef') ? 'per person' : 'per event';
                        $displayPrice = ($dishTotalCost > 0) ? $dishTotalCost : '--';
                        ?>
                        
                        <p style="font-size: 20px; font-weight: 700; line-height: 28px; margin-top: 10px;">
                            Price : $ 
                            <span id="dishtotalspandesk" style="font-size: 20px; font-weight: 700; line-height: 28px; margin-top: 10px;">
                                <?php echo $displayPrice; ?>
                            </span> <?php echo $priceLabel; ?>
                        </p>


                    </div>
                    <p id="errorMsg1" class="text-end text-danger" style="font-size: 12px;"></p>
                </div>
                
                <!-- Mobile Summary -->
                <div class="d-block d-lg-none" 
                     style="left: 0; width: 100%; z-index: 99; padding: 12px; bottom: -1px; position: fixed; background-color: #FFF4E6; border-top: 1px solid #E6E9F0; box-shadow: 0 -2px 6px rgba(0,0,0,0.1);">
                    
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        
                        <div>
                            <?php
                            // Determine labels based on Chef or Party Helper
                            $priceLabel = ($chefInterestedIn === 'Chef') ? 'per person' : 'per event';
                            $itemLabel  = ($chefInterestedIn === 'Chef') ? 'dishes' : 'options';
                            $displayPrice = ($dishTotalCost > 0) ? $dishTotalCost : '--';
                            ?>
                            
                            <p style="font-size: 20px; font-weight: 700; line-height: 28px; color: #333;">
                                $ <span id="dishtotalspanmobile" style="font-size: 20px; font-weight: 700; line-height: 28px;"><?php echo $displayPrice; ?></span> <?php echo $priceLabel; ?>
                            </p>
                            
                            <p style="font-size: 14px; font-weight: 400; line-height: 20px; color: #666;">
                                Add <?php echo $itemLabel; ?> to view actual price
                            </p>
                        </div>
                        
                        <div>
                            <span id="errorMsg2" class="text-end text-danger" style="font-size: 11px;"></span>
                            <button 
                                class="btn" 
                                style="background-color: #FFA94D; color: white; font-weight: 600; min-width: 100px; border-radius: 6px;" 
                                onclick="javascript:bookingvalidation('<?php echo $partymenuUniqueID; ?>');">
                                Book Now
                            </button>
                        </div>
                        
                    </div>
                </div>


                <?php
                $pmotherSql = $mysqli->query("SELECT * FROM party_menu WHERE chefID='$chefID' AND partymenuActiveStatus='Active' AND partymenuFlag=1 AND partymenuID != '$partymenuID' ORDER BY partymenuID DESC");
                $pmSqlCount = mysqli_num_rows($pmotherSql);
                if($pmSqlCount > 0) { ?>
                <div class="chef-details mt-5">
                    <div class="chef-menus">
                        <div class="chef-details-title">
                            <h4>Other Party Menus</h4>
                        </div>
                        <div class="sspm">
                            <?php
                            $pmotherSql = $mysqli->query("SELECT * FROM party_menu WHERE chefID='$chefID' AND partymenuActiveStatus='Active' AND partymenuFlag=1 AND partymenuID != '$partymenuID' ORDER BY partymenuID DESC");
                             $pmSqlCount = mysqli_num_rows($pmotherSql);
                            if($pmSqlCount > 0) {
                                while($pmotherRow              = mysqli_fetch_array($pmotherSql)) {
                                $partymenuID                = trim($pmotherRow['partymenuID']);
                                $partymenuUniqueID          = trim($pmotherRow['partymenuUniqueID']);
                                $partymenuName              = trim($pmotherRow['partymenuName']);
                                $partymenuMinimumSpend      = trim($pmotherRow['partymenuMinimumSpend']);
                                $partymenuPerPersonStarting = trim($pmotherRow['partymenuPerPersonStarting']);
                                $partymenuDetails           = trim($pmotherRow['partymenuDetails']);
                                $partymenuImagesVal         = json_decode($pmotherRow['partymenuImages'], TRUE);
                                $partymenuImageVal1         =  $partymenuImagesVal[1];
                                $pmIDArr[]                  = $partymenuID; 
                                $partymenuNameUrl           = str_replace(' ', '-', strtolower($partymenuName));
                                $pmPageBooking              = $pgl_party_menu_booking.'/'.$chefLastNameUrl.'/'.$partymenuNameUrl.'/'.$chefUniqueID.'/'.$partymenuUniqueID;
                            ?>
                            <div class="col p-1" style="position: relative;">
                                <a href="<?php echo $pmPageBooking; ?>" data-caption="<?php echo $partymenuName; ?>">
                                    <img loading="lazy" style="height: 300px; cursor: pointer; border-radius: 20px;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal1; ?>">
                                    <h6 class="lbImage" style="font-size: large;">
                                        <?php echo $partymenuName; ?>
                                        <br><span class="text-white">$<?php echo (int)$partymenuPerPersonStarting; ?>+ per person </span>
                                    </h6>
                                </a>
                            </div>
                            <?php } } ?>
                        </div>
                    </div>
                </div>
                <?php } ?>
                
                <div class="alert alert-light d-flex mt-3">
                  <?php
                    $roleLabel = ($chefInterestedIn === 'Chef') ? 'Chef' : 'Party Helper';
                    ?>
                    
                    <h5 class="fw-normal align-self-center">
                        Would you like to message the <?php echo $roleLabel; ?> and ask any questions regarding the menu
                    </h5>
                    <a type="button" class="btn btn-dark mx-3" style="width: 10rem;" href="<?php echo $chefPage; ?>#request">
                        Message Now
                    </a>

                </div>
                
                <div class="row">
                    
                    <div class="col-12 mb-4">
                        <div class="chef-details" id="request">
                            <h1>FAQs</h1>
                            <div class="accordion accordion-flush" id="accordionFAQ">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                                    What’s Included in a party menu?
                                    </button>
                                    </h2>
                                    <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                        <div class="accordion-body">Our chefs are committed to providing an exceptional culinary experience. The pricing includes groceries, cooking, serving, and cleanup. Some chefs may bring additional wait staff depending on the type of service they offer—any additional cost will be reflected in the invoice. In certain cases, if the chef is traveling from out of town, travel-related charges may be included during the pricing discussion.</div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                                    Can I customize the menu?
                                    </button>
                                    </h2>
                                    <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                        <div class="accordion-body">
                                            Absolutely! You can choose a menu that suits your preferences and share any customization requests with the chef during the booking process.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                    Can I request groceries to be picked from a specific store?
                                    </button>
                                    </h2>
                                    <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                        <div class="accordion-body">
                                            Our chefs usually prefer sourcing ingredients from their trusted suppliers to maintain quality. However, if you have a specific store in mind, please mention it during the booking process. Most chefs will be happy to accommodate your request.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">
                                    What if I have dietary restrictions?
                                    </button>
                                    </h2>
                                    <div id="flush-collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                        <div class="accordion-body">
                                            Please share any dietary restrictions or allergies as part of the booking process. Our chefs will make sure your needs are fully accommodated.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFive" aria-expanded="false" aria-controls="flush-collapseFive">
                                    What if one of my guests has dietary restrictions?
                                    </button>
                                    </h2>
                                    <div id="flush-collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                        <div class="accordion-body">
                                            No problem! Just let the chef know during the booking process, and they will customize the menu to suit your guest’s dietary requirements.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseSix" aria-expanded="false" aria-controls="flush-collapseSix">
                                    How do I know if a chef or a party helper is available?
                                    </button>
                                    </h2>
                                    <div id="flush-collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                        <div class="accordion-body">
                                            Each chef and party helper's availability is displayed on their calendar. However, availability may occasionally change. If the chef becomes unavailable, they’ll suggest alternatives or help reschedule to a date that works for you.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseSeven" aria-expanded="false" aria-controls="flush-collapseSeven">
                                    Can I chat with the chef/party helper?
                                    </button>
                                    </h2>
                                    <div id="flush-collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                        <div class="accordion-body">
                                            Yes! You can chat with the chef & party helper after booking your event. If you haven’t booked yet, use the “Message Chef/Party Helper” option to ask questions or share event details.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseEight" aria-expanded="false" aria-controls="flush-collapseEight">
                                    Can I negotiate with the chef?
                                    </button>
                                    </h2>
                                    <div id="flush-collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                        <div class="accordion-body">
                                            Our chefs and party helpers offer competitive pricing, but yes—negotiation is welcome. Chefs and Party helpers can often adjust services or menu options to align with your budget.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseNine" aria-expanded="false" aria-controls="flush-collapseNine">
                                    When is payment due?
                                    </button>
                                    </h2>
                                    <div id="flush-collapseNine" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                        <div class="accordion-body">
                                            Payment is made in advance through our platform once both you and the chef/party helper have finalized the menu and event details.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTen" aria-expanded="false" aria-controls="flush-collapseTen">
                                    Can I book a chef or party helper less than 5 days before the event?
                                    </button>
                                    </h2>
                                    <div id="flush-collapseTen" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                        <div class="accordion-body">
                                            Yes. You can book up to 48 hours in advance. Please note that additional rush charges may apply.
                                        </div>
                                    </div>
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
    <script src="<?php echo $domainName; ?>/js/slick.min.js"></script>

    <script>
        // Party Menu
        $(document).ready(function() {
            $('.sspm').slick({
              centerMode: true,
              centerPadding: '50px',
              slidesToShow: 3,
              autoplay: true,
              autoplaySpeed: 5000,
              responsive: [
                {
                  breakpoint: 1100,
                  settings: {
                    arrows: true,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 3
                  }
                },
                {
                  breakpoint: 900,
                  settings: {
                    arrows: true,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 2
                  }
                },
                {
                  breakpoint: 800,
                  settings: {
                    arrows: true,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 2
                  }
                },
                {
                  breakpoint: 480,
                  settings: {
                    arrows: true,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 1
                  }
                }
              ]
            });
        });

    </script>

    <script type="text/javascript">
      function partymenuUpdate(action, menuID, courseID, dishID){
        if (window.XMLHttpRequest) { // Mozilla & other compliant browsers
            request = new XMLHttpRequest();
          }
          else if (window.ActiveXObject) { // Internet Explorer
            request = new ActiveXObject("Microsoft.XMLHTTP");
          }
          request.onreadystatechange = function ajaxResponse() {
            if (request.readyState == 4) {
              var returnFlag = request.responseText; //alert(returnFlag);
             // if (returnFlag == 1) {
               var a = returnFlag.split("/"); 
            var picked = parseInt(a[0]);
                document.getElementById('picked' + courseID).value = picked;
                
                // Show helper popup if more than 1 dish selected
                if (picked > 1) {
                    showDishHelperPopup();
                }

              
             var spans = document.getElementsByClassName('costdiv' + courseID);
                if(action == 'Add'){
                    document.getElementById('add'+dishID).style.display    = 'none';
                    document.getElementById('remove'+dishID).style.display = 'block';
                    document.getElementById('dishtotalspandesk').innerHTML = a[1];
                    document.getElementById('dishtotalspanmobile').innerHTML = a[1];
                    // $("#dishtotalspandesk").load(" #dishtotalspandesk");
                     // $("#dishaddremovediv").load(" #dishaddremovediv");
                    // $("#dishtotalspanmobile").load(" #dishtotalspanmobile");
                    
                    if(picked > maxpick){ 
                       for (let i = 0; i < spans.length; i++) { spans[i].style.display = 'block'; }
                       //  document.querySelectorAll('.costdiv'+courseID).style.display = 'block';
                    }
                    if(picked < maxpick || picked == 0 || picked == maxpick){ 
                         for (let i = 0; i < spans.length; i++) { spans[i].style.display = 'none'; }
                         //document.querySelectorAll('.costdiv'+courseID).style.display = 'none';
                    }
                    
                   
                }  
                if(action == 'Remove'){
                    document.getElementById('add'+dishID).style.display    = 'block';
                    document.getElementById('remove'+dishID).style.display = 'none';
                     document.getElementById('dishtotalspandesk').innerHTML = a[1];
                      document.getElementById('dishtotalspanmobile').innerHTML = a[1];
                    // $("#dishtotalspandesk").load(" #dishtotalspandesk");
                     // $("#dishaddremovediv").load(" #dishaddremovediv");
                    // $("#dishtotalspanmobile").load(" #dishtotalspanmobile");
                    
                    if(picked > maxpick){
                        for (let i = 0; i < spans.length; i++) { spans[i].style.display = 'block'; }
                       // document.querySelectorAll('.costdiv'+courseID).style.display = 'block';
                    }
                     if(picked < maxpick || picked == 0 || picked == maxpick){ 
                         for (let i = 0; i < spans.length; i++) { spans[i].style.display = 'none'; }
                         //document.querySelectorAll('.costdiv'+courseID).style.display = 'none';
                    }
                    
                }       
           //} 
         }
       }

       // var amt = document.getElementById('cost'+dishID).value;
       
       var type = document.getElementById('type'+courseID).value;
       var maxpick = document.getElementById('maxpick'+courseID).value;
       // var picked = document.getElementById('picked'+courseID).value;

     // url  = '<?php echo $urlRewriteSiteLink; ?>/include-ajax-party-menu.php?pmid='+menuID+'&pmcid='+courseID+'&pmdid='+dishID+'&cost='+amt+'&action='+action;

      url  = '<?php echo $urlRewriteSiteLink; ?>/include-ajax-party-menu.php?pmid='+menuID+'&pmcid='+courseID+'&pmdid='+dishID+'&action='+action;
    // alert(url);
      request.open("GET", url,true);
      request.send(null);
    }
    </script>

    <script type="text/javascript">
      function bookingvalidation(menuID){
        if (window.XMLHttpRequest) { // Mozilla & other compliant browsers
            request = new XMLHttpRequest();
          }
          else if (window.ActiveXObject) { // Internet Explorer
            request = new ActiveXObject("Microsoft.XMLHTTP");
          }
          request.onreadystatechange = function ajaxResponse() {
            if (request.readyState == 4) {
              var returnFlag = request.responseText;
             var a = returnFlag.split("-");
             if (a[0] > 0) {  
               document.getElementById('errorMsg1').innerHTML  = a[1];
                document.getElementById('errorMsg2').innerHTML  = a[1]; 
           } 
           if (a[0] == 0) {  
               document.getElementById('errorMsg1').innerHTML  = '';
                document.getElementById('errorMsg2').innerHTML  = ''; 
                var slotlink = document.getElementById('slotPageLink').value; 
                window.location.href = slotlink;
           }  
         }
       }

      url  = '<?php echo $urlRewriteSiteLink; ?>/include-ajax-party-menu.php?validatepmid='+menuID;
      //alert(url);
      request.open("GET", url,true);
      request.send(null);
    }
    
    
   let dishPopupTimer;

function showDishHelperPopup() {
    const popup = document.getElementById('dishHelperPopup');

    // Reset popup state
    popup.style.display = 'block';

    setTimeout(() => {
        popup.style.opacity = '1';
        popup.style.transform = 'translateY(0)';
    }, 50);

    // Clear previous timer if exists
    clearTimeout(dishPopupTimer);

    // Auto hide after 6 seconds
    dishPopupTimer = setTimeout(() => {
        closeDishHelperPopup();
    }, 6000);
}

function closeDishHelperPopup() {
    const popup = document.getElementById('dishHelperPopup');

    popup.style.opacity = '0';
    popup.style.transform = 'translateY(20px)';

    setTimeout(() => {
        popup.style.display = 'none';
    }, 400);

    clearTimeout(dishPopupTimer);
}



    </script>

<!-- Dish Helper Popup -->
<!-- Dish Helper Popup -->
<div id="dishHelperPopup" style="
    display:none;
    position:fixed;
    bottom:20px;
    right:20px;
    max-width:320px;
    background:#FFF8E1;
    border:1px solid #E6E9F0;
    padding:16px 18px 16px 16px;
    box-shadow:0 6px 18px rgba(0,0,0,0.15);
    border-radius:10px;
    font-size:14px;
    color:#333;
    z-index:9999;
    opacity:0;
    transform:translateY(20px);
    transition:all 0.4s ease;
">

    <!-- Close Button -->
    <span onclick="closeDishHelperPopup()" style="
        position:absolute;
        top:6px;
        right:10px;
        cursor:pointer;
        font-size:18px;
        font-weight:bold;
        color:#999;
    ">&times;</span>

    If you’d like different guests to have different appetizers, entrees, or desserts, you can select one dish per category here and mention additional choices in the comments section on the next page. Price will be confirmed by Chef. 
</div>



</body>

</html>