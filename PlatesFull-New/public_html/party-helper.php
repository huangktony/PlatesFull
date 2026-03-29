<?php
include('include-config.php');

$chefIDSearch = array(); $chefIDSearchDate = array(); $chefIDAll = array();
$chefSearchCount = 0; $pincodeSqlCount = 0; $chefResultIDIN = '';  $pincodeSearchSql = '';
$cuisinesSearchName = ''; $cuisineIDSearchQuery = ''; $chefNameSearchSql = ''; $chefResultIDIN = '';
$citySearchName='';$cityIDSearchQuery = '';  

if(isset($_POST['cgSearch'])){
   $chefNameSearch = trim($_POST['cgSearch']);

    if(isset($_POST['homesearchSubmit'])) { 
        $pincodeSql         = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeName LIKE '$chefNameSearch' AND postalcodeFlag=1");
        $pincodeSqlCount    = mysqli_num_rows($pincodeSql); 
        if($pincodeSqlCount == 1) {  
            $pincodeRow         = mysqli_fetch_array($pincodeSql);  
            $chefpincodeName    = $pincodeRow['postalcodeName'];
            $postalcodeID       = $pincodeRow['postalcodeID']; 
            $chefNameSearchSql  .= '(chefPincodeServed LIKE'."'%". '"' .$postalcodeID. '"' ."%') OR"; //" (chefPincode=$postalcodeID) OR ";
        }
    }
    $chefNameSearchSql .= " (chefLastName LIKE '%$chefNameSearch%') AND ";

   $chefSearchSql = $mysqli->query("SELECT * FROM ppl_chef WHERE $chefNameSearchSql chefRegisterDone=1 AND chefActive='Active' AND chefShowInWeb='Yes' AND chefFlag=1  AND chefInterestedIn='Party Helper'");
    $chefSearchCount    = mysqli_num_rows($chefSearchSql); 
    if($chefSearchCount > 0) { 
        while($chefSearchRow = mysqli_fetch_array($chefSearchSql)) {
            $chefIDSearch[]  = trim($chefSearchRow['chefID']);
         }
    $chefResultID = implode("," , $chefIDSearch);
    $chefResultIDIN = ' chefID IN ('.$chefResultID.') AND ';
    }
}



if(isset($_POST['citySearch']) || (isset($_GET['cityname']) && isset($_GET['cityid'])) ){
   
   if(isset($_POST['citySearch'])) { $cityIDSearch = $_POST['citySearch']; }
   if(isset($_GET['cityid'])) { $cityIDSearch = $_GET['cityid']; }

   if($cityIDSearch == 999) { $cityIDSearchQuery = ''; } 

   if($cityIDSearch != 999) { 

    $cityIDSearchQuery = '(chefCityServed LIKE'."'%". '"' .$cityIDSearch. '"' ."%') AND"; 
   
   $chefSearchSql = $mysqli->query("SELECT * FROM ppl_chef WHERE $cityIDSearchQuery  chefRegisterDone=1 AND chefActive='Active' AND chefShowInWeb='Yes' AND chefFlag=1  AND chefInterestedIn='Party Helper'");
    $chefSearchCount    = mysqli_num_rows($chefSearchSql); 
    if($chefSearchCount > 0) { 
        while($chefSearchRow = mysqli_fetch_array($chefSearchSql)) {
            $chefIDSearch[]  = trim($chefSearchRow['chefID']);
         }
    $chefResultID = implode("," , $chefIDSearch);
    $chefResultIDIN = ' chefID IN ('.$chefResultID.') AND ';
    }

    $cityNameSql = $mysqli->query("SELECT * FROM sm_city WHERE cityID=$cityIDSearch");
    $cityNameRow = mysqli_fetch_array($cityNameSql);
    $citySearchName = $cityNameRow['cityName'];

    }
}




if(isset($_POST['popuplocation'])){
  // echo "<pre>"; print_r($_POST);  exit;
    $reqEventLocation = $_POST['popuplocation'];
   
    if($reqEventLocation > 0) {  $chefResultID = ''; //echo 2; 
        $pincodeSql      = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$reqEventLocation'");
        $pincodeRow      = mysqli_fetch_array($pincodeSql); 
        $chefpincodeName = $pincodeRow['postalcodeName'];
        $postalcodeID    = $pincodeRow['postalcodeID'];
        $pincodeSearchSql  .= '(chefPincodeServed LIKE'."'%". '"' .$postalcodeID. '"' ."%') AND";
        
            $chefSearchSql = $mysqli->query("SELECT * FROM ppl_chef WHERE $pincodeSearchSql chefRegisterDone=1 AND chefActive='Active' AND chefShowInWeb='Yes' AND chefFlag=1 $budgetQuery  AND chefInterestedIn='Party Helper'");
            $chefSearchCount    = mysqli_num_rows($chefSearchSql); 
            if($chefSearchCount > 0) { 
                while($chefSearchRow = mysqli_fetch_array($chefSearchSql)) {
                    $chefIDSearch[]  = trim($chefSearchRow['chefID']);
                 }
                 $chefResultID = implode("," , $chefIDSearch);
            }
             $resultMsg = ' at <b>'.$chefpincodeName.'</b> '.$resultMsgBudget;
     }
    
     if($chefResultID != '') {  $chefResultIDIN = ' chefID IN ('.$chefResultID.') AND '; }

     if($chefResultID == '') {  $chefResultIDIN = ''; }

}

$seoSql             = $mysqli->query("SELECT * FROM website_seo WHERE seoPage='Our Party Helpers'");
$seoRow             =  mysqli_fetch_assoc($seoSql);
$seoTitle           = $seoRow['seoTitle'];  //html_entity_decode($seoTitle);
$seoDescription     = $seoRow['seoDescription'];
$seoKeywords        = $seoRow['seoKeywords'];
$seoRobots          = $seoRow['seoRobots'];
$seoPageContentType = $seoRow['seoPageContentType'];
$seoImageURL        = $seoRow['seoImageURL'];   
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8"> 
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?php echo $seoTitle; ?></title>
    <link rel="canonical" href="https://platesfull.com<?php echo $_SERVER['REQUEST_URI']; ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="title" content="<?php echo $seoTitle; ?>">
    <meta name="description" content="<?php echo $seoDescription; ?>">
    <meta name="keywords" content="<?php echo $seoKeywords; ?>">
    <meta name="robots" content="<?php echo $seoRobots; ?>">
    <meta property="og:title" content="<?php echo $seoTitle; ?>">
    <meta property="og:site_name" content="Platesfull">
    <meta property="og:url" content="<?php echo $domainName; ?>">
    <meta property="og:description" content="<?php echo $seoDescription; ?>">
    <meta property="og:type" content="<?php echo $seoPageContentType; ?>">
    <meta property="og:image" content="<?php echo $seoImageURL; ?>">
    
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo $domainName; ?>/assets/img/logo/favicon.png">
 
    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/slick.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/slick-theme.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/ion.rangeSlider.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css?v=1.23">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/auto-suggestion.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/platesfull-app.css">
    
    <style>
        .slick-prev { left: -40px; }
        .slick-prev:before { content: "\f060"; font-family: "Font Awesome 6 Free"; color: var(--col-secondary); font-weight: bold; font-size: 21px; background: var(--col-primary); padding: 5px; border-radius: 6px; z-index: 99; }
        .slick-next:before { content: "\f061"; font-family: "Font Awesome 6 Free"; color: var(--col-secondary); font-weight: bold; font-size: 21px; background: var(--col-primary); padding: 5px; border-radius: 6px; z-index: 99; }
        @media (max-width: 576px) {
            .slick-next { right: 10px; z-index: 99; }
            .slick-prev { left: 2px; z-index: 99; }
        }
    </style>
    
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FoodEstablishment",
  "name": "Platesfull",
  "url": "https://www.platesfull.com/party-helper.php",
  "headline": "Check out our chefs for an elevated in-home dining experience",
  "datePublished": "2025-01-24",
  "dateModified": "2026-02-02",
  "description": "Platesfull offers premium private chef and personal chef services, curated multi-course menus, and personalized dining experiences for homes, events, and small gatherings.",
  "image": "",
  "logo": "",
  "priceRange": "$$",
  "servesCuisine": [
    "American",
    "Continental",
    "Italian",
    "Mediterranean",
    "Asian",
    "Steak Menus",
    "Fusion",
    "Custom Menus"
  ],
  "sameAs": [
    "https://www.instagram.com/the.platesfull",
    "https://www.facebook.com/profile.php?id=61561139441687",
    "https://www.linkedin.com/company/platesfull/"
  ],
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+1 512 256 0732",
    "contactType": "customer support",
    "areaServed": "United States of America"
  },
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "",
    "addressLocality": "",
    "addressRegion": "",
    "postalCode": "",
    "addressCountry": "US"
  }
}
</script>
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

        <!-- Section Chef List -->
        
        <!---->

        <!-- Section Category -->
        <section class="section-category">
            <div class="container">
                <div class="chef-category">
                    <i class="fas fa-chevron-left arrow left-arrow"></i>
                    <ul class="category-list">
                       
                        <li class="list-item <?php if((!isset($_GET['cityid'])) && (!isset($_POST['citySearch']) || $_POST['citySearch'] == 999)){ echo 'checked'; } ?>" onclick="location.href = '<?php echo $pgl_party_helper; ?>';">All</li>
                        <?php
                        $smDBName = 'sm_city'; $smFieldPrefix = 'city';
                        $fieldID  = $smFieldPrefix.'ID';
                        $fieldName = $smFieldPrefix.'Name';
                        $fieldFlag = $smFieldPrefix.'Flag'; 
                        $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1 and cityForFooter=1 order by $fieldName");
                        while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                        $smFieldName = $erpsmEachTableRow[$fieldName];
                        $smFieldID = $erpsmEachTableRow[$fieldID]; ?>  
                        <li class="list-item <?php if(isset($_POST['citySearch']) && $_POST['citySearch'] == $smFieldID){ echo 'checked'; } ?> <?php if(isset($_GET['cityid']) && $_GET['cityid'] == $smFieldID){ echo 'checked'; } ?>" onclick='javacript: document.getElementById("citySearch").value = <?php echo $smFieldID; ?>; document.getElementById("searchByCity").submit();'><?php echo $smFieldName; ?></li><?php } ?>
                    </ul>
                    <i class="fas fa-chevron-right arrow right-arrow active"></i>
                </div>
                <!-- Search by cuisine Form -->
                <form name="searchByCity" id="searchByCity" action="<?php echo $pgl_party_helper; ?>" method="POST">
                    <input type="hidden" name="citySearch" id="citySearch" value="All">
                </form>
            </div>
        </section>
        <!---->
        
        <!-- Section top cities -->
       <!-- <section class="section-category">
            <div class="container">
                <div class="chef-category">
                    <i class="fas fa-chevron-left arrow left-arrow-city"></i>
                    <ul class="city-category-list">
                        <li class="city-list-item <?php if((!isset($_GET['chefCity'])) && (!isset($_POST['chefCity']) || $_POST['chefCity'] == 999)){ echo 'checked'; } ?>" onclick="location.href = '<?php echo $pgl_party_helper; ?>';">All</li>
                        <?php
                        $smDBNameCity    = 'sm_city'; $smFieldPrefix = 'city';
                        $fieldID     = $smFieldPrefix.'ID';
                        $fieldName   = $smFieldPrefix.'Name';
                        $fieldFlag   = $smFieldPrefix.'Flag'; 
                        $fieldStatus = $smFieldPrefix.'Status';
                        $a = 1;
                        $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBNameCity WHERE $fieldFlag=1 AND $fieldStatus=1 AND cityForFooter=1");
                        while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                            $smFieldName = $erpsmEachTableRow[$fieldName];
                            $smFieldID = $erpsmEachTableRow[$fieldID];
                        ?>
                        <li class="city-list-item <?php if(isset($_POST['chefCity']) && $_POST['chefCity'] == $smFieldID){ echo 'checked'; } ?>" onclick="document.getElementById('cityForm<?php echo $smFieldID; ?>').querySelector('button').click();"><?php echo $smFieldName; ?></li>
                        <?php } ?>
                    </ul>
                    <i class="fas fa-chevron-right arrow right-arrow-city active"></i>
                </div>
                
                <form name="searchByCuisines" id="searchByCuisines" action="<?php echo $pgl_party_helper; ?>" method="POST">
                    <input type="hidden" name="cuisineSearch" id="cuisineSearch" value="All">
                </form>
            </div>
        </section> -->
        <!---->

        <!-- Result texts section -->
        <?php if(isset($_POST['cgSearch'])) { ?>
        <p class="alert fs-6 text-dark text-center">Total <b><?php echo $chefSearchCount; ?></b> Chef / Cook Genie(s) found for <b><?php echo $chefNameSearch; ?></b> !!<br>
        <span style="font-size: 14px; cursor: pointer;" onclick="location.href = '<?php echo $pgl_party_helper; ?>';"><i class="fas fa-trash"></i> <u>Clear Filter</u></span>
        </p>
        <?php } ?>
    
        <?php if((isset($_POST['citySearch']) && ($_POST['citySearch'] != 999)) || (isset($_GET['cityid'])) ) { ?>
        <p class="alert fs-6 text-dark text-center">Total <b><?php echo $chefSearchCount; ?></b> Chef / Cook Genie(s) found for <b><?php echo $cuisinesSearchName; ?></b> !!<br>
        <span style="font-size: 14px; cursor: pointer;" onclick="location.href = '<?php echo $pgl_party_helper; ?>';"><i class="fas fa-trash"></i> <u>Clear Filter</u></span>
        </p>
        <?php } ?> 
    
        <?php if(isset($_POST['formsearchSubmit'])) { ?>
        <p class="alert fs-6 text-dark text-center">Total <b><?php echo $chefSearchCount; ?></b> Chef / Cook Genie(s) found  <?php echo $resultMsg; ?> !!<br>
        <span style="font-size: 14px; cursor: pointer;" onclick="location.href = '<?php echo $pgl_party_helper; ?>';"><i class="fas fa-trash"></i> <u>Clear Filter</u></span>
        </p>
        <?php } ?> 


         <?php if(isset($_POST['popuplocation'])) { ?>
        <p class="alert fs-6 text-dark text-center">Total <b><?php echo $chefSearchCount; ?></b> Chef / Cook Genie(s) found  <?php echo $resultMsg; ?> !!<br>
        <span style="font-size: 14px; cursor: pointer;" onclick="location.href = '<?php echo $pgl_party_helper; ?>';"><i class="fas fa-trash"></i> <u>Clear Filter</u></span>
        </p>
        <?php } ?> 
        
    
        <?php if((isset($_POST['cgSearch']) || isset($_POST['citySearch']) || isset($_POST['formsearchSubmit'])) && $chefSearchCount == 0) { ?>
        <p class="alert fs-6 text-dark text-center my-2">Suggestions you may be interested</p>
        <?php } ?> 


        <!-- Section Chef List -->
        <section class="section-chef-list">
            <div class="container">
                <div class="chef-cards">
                    <div class="row row-cols-1 row-cols-xl-3 row-cols-lg-2 row-cols-md-2 row-cols-sm-1 g-4">
                        <?php
                        $chefSql = $mysqli->query("SELECT * FROM ppl_chef WHERE $chefResultIDIN chefRegisterDone=1 AND chefActive='Active' AND chefShowInWeb='Yes' AND chefFlag=1  AND chefInterestedIn='Party Helper' order by chefCreatedDate asc");
                        $chefCount = mysqli_num_rows($chefSql);
                        if ($chefCount > 0)
                        {
                            while ($chefRow = mysqli_fetch_array($chefSql))
                            {
                                $chefID = trim($chefRow['chefID']);
                                $chefUniqueID = trim($chefRow['chefUniqueID']);
                                $chefUsername = trim($chefRow['chefUsername']);
                                $chefUsername = trim($chefRow['chefEmail']);
                                $chefFirstName = trim($chefRow['chefFirstName']);
                                $chefFirstNameUrl = str_replace(' ', '-', strtolower($chefFirstName));
                                $chefFirstNameUrl = clean($chefFirstNameUrl);
                                $chefLastName = trim($chefRow['chefLastName']);
                                $chefLastNameUrl = str_replace(' ', '-', strtolower($chefLastName));
                                $chefLastNameUrl = clean($chefLastNameUrl);
                                $chefGender = trim($chefRow['chefGender']);
                                $chefEmail = trim($chefRow['chefEmail']);
                                $chefPhone = trim($chefRow['chefPhone']);
                        
                                $chefPincode = trim($chefRow['chefPincode']);
                                $pincodeName = "";
                                if ($chefPincode > 0)
                                {
                                    $pincodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$chefPincode' AND postalcodeFlag=1");
                                    $pincodeRow = mysqli_fetch_array($pincodeSql);
                                    $pincodeName = $pincodeRow['postalcodeName'];
                                    $postalcodeArea = $pincodeRow['postalcodeArea'];
                                }
                        
                                $ratingPoints = $ratingPointsAvg = 0;
                                $ratingSqlCheck = $mysqli->query("SELECT * FROM customer_ratings WHERE chefID='$chefID'");
                                $ratingCheckCount = mysqli_num_rows($ratingSqlCheck);
                                if ($ratingCheckCount > 0)
                                {
                                    while ($ratingRow = mysqli_fetch_array($ratingSqlCheck))
                                    {
                                        $ratingPoints += $ratingRow['ratingPoints'];
                                    }
                                    $ratingPointsAvg = $ratingPoints / $ratingCheckCount;
                                }
                        
                                $chefAreasofexpertise = $chefRow['chefAreasofexpertise'];
                                $areasofexpertiseNameAll = '';
                                if ($chefAreasofexpertise != "")
                                {
                                    $chefAreasofexpertiseArr = json_decode($chefAreasofexpertise, true);
                                    $areasofexpertiseName = array();
                                    foreach ($chefAreasofexpertiseArr as $chefAreasofexpertiseArrVal)
                                    {
                                        $areasofexpertiseSql = $mysqli->query("SELECT * FROM sm_areas_of_expertise WHERE areasofexpertiseID='$chefAreasofexpertiseArrVal' AND areasofexpertiseFlag=1");
                                        $areasofexpertiseRow = mysqli_fetch_array($areasofexpertiseSql);
                                        $areasofexpertiseName[] = $areasofexpertiseRow['areasofexpertiseName'];
                                    }
                                    $areasofexpertiseNameAll = implode(", ", $areasofexpertiseName);
                                }
                        
                                $chefDishesSupported = $chefRow['chefDishesSupported'];
                                $dishesNameAll = '';
                                if ($chefDishesSupported != "")
                                {
                                    $chefDishesSupportedArr = json_decode($chefDishesSupported, true);
                                    $chefDishesSupportedArr = array_filter($chefDishesSupportedArr);
                                    $dishesName = array();
                                    foreach ($chefDishesSupportedArr as $chefDishesSupportedArrVal)
                                    {
                                        $dishesSql = $mysqli->query("SELECT * FROM sm_cuisines WHERE cuisinesID='$chefDishesSupportedArrVal' AND cuisinesFlag=1");
                                        $dishesRow = mysqli_fetch_array($dishesSql);
                                        $dishesName[] = $dishesRow['cuisinesName'];
                                    }
                                    $dishesName = array_filter($dishesName);
                                    if (count($dishesName) <= 6)
                                    {
                                        $dishesNameAll = implode(", ", $dishesName);
                                    }
                                    if (count($dishesName) > 6)
                                    {
                                        $dishesName = array_slice($dishesName, 0, 6);
                                        $dishesNameAll = implode(", ", $dishesName) . ' & more';
                                    }
                                }
                        
                                $chefCityServed = $chefRow['chefCityServed'];
                                $cityNameAll = '';
                                 $firstFive = '';
                                $cityList = '';
                                if ($chefCityServed != "")
                                {
                                    $chefCityServedArr = json_decode($chefCityServed, true);
                                    $cityName = array();
                                    foreach ($chefCityServedArr as $chefCityServedArrVal)
                                    {
                                        $citySql = $mysqli->query("SELECT * FROM sm_city WHERE cityID='$chefCityServedArrVal' AND cityFlag=1");
                                        $cityRow = mysqli_fetch_array($citySql);
                                        $cityName[] = $cityRow['cityName'];
                                    }
                                     $cityNameAll = implode(", ", $cityName);
                                    $firstFive = array_slice($cityName, 0, 5);    // take first 5
                                    $cityList = implode(', ', $firstFive);
                                    if (count($cityName) > 5) {
                                        $cityList .= " & more...";
                                    }
                                }
                        
                                $chefUSP = $chefRow['chefUSP'];
                                $chefUSPAll = '';
                                if ($chefUSP != "")
                                {
                                    $chefUSPArr = json_decode($chefUSP, true);
                                    $chefUSPName = array();
                                    foreach ($chefUSPArr as $chefUSPArrVal)
                                    {
                                        $chefuspSql = $mysqli->query("SELECT * FROM sm_chef_usp WHERE chefuspID='$chefUSPArrVal' AND chefuspFlag=1");
                                        $chefuspRow = mysqli_fetch_array($chefuspSql);
                                        $chefUSPName[] = $chefuspRow['chefuspName'];
                                    }
                                    $chefUSPAll = $chefUSPName[0]; //implode(",",$chefUSPName);
                                    
                                }
                        
                                $chefFeature = $chefRow['chefFeature'];
                                $chefFeatureAll = '';
                                $cheffeatureName = array();
                                if ($chefFeature != "")
                                {
                                    $chefFeatureArr = json_decode($chefFeature, true);
                                    $chefFeatureName = array();
                                    foreach ($chefFeatureArr as $chefFeatureArrVal)
                                    {
                                        $cheffeatureSql = $mysqli->query("SELECT * FROM sm_chef_feature WHERE cheffeatureID='$chefFeatureArrVal' AND cheffeatureFlag=1");
                                        $cheffeatureRow = mysqli_fetch_array($cheffeatureSql);
                                        $cheffeatureName[] = $cheffeatureRow['cheffeatureName'];
                                    }
                                    $chefFeatureAll = implode(", ", $cheffeatureName);
                                }
                        
                                $chefInterestedIn = trim($chefRow['chefInterestedIn']);
                                $chefHourlyCharges = $chefRow['chefHourlyCharges'];
                                $chefMinimumSpend = $chefRow['chefMinimumSpend'];
                        
                                $chefProfilePhotoArr = json_decode($chefRow['chefProfilePhoto'], true);
                                $chefProfilePhoto = $chefProfilePhotoArr[1];
                                $chefBanner1 = $chefProfilePhotoArr[2];
                                if ($chefProfilePhoto == '')
                                {
                                    $chefProfilePhoto = 'no-img-chef.png';
                                }
                                if ($chefBanner1 == '')
                                {
                                    $chefBanner1 = 'no-img-banner.jpg';
                                }
                        ?>
                        <!-- larger device -->
                        <div class="col d-none d-lg-block"> 
                            <div class="chef-card" style="height: 620px;">
                                <div class="chef-card-cover" style="position: relative;">
                                    <a href="<?php echo $pgl_chef_profile; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>">
                                        <img loading="lazy" style="height: 300px;" src="<?php echo $urlChefDocumentsLink; ?>/<?php echo $chefBanner1; ?>">
                                        <div style="position: absolute; top: 4%; padding-left: 12px;">
                                             <?php if($chefUSPAll != '') { ?>
                                            <ul>
                                                <li style="padding: 8px; color: var(--col-primary); background: var(--col-white); border-radius: var(--6px); font-size: 10px;"><?php echo $chefUSPAll; ?></li>
                                            </ul>
                                             <?php } ?>

                                        </div>
                                    </a>
                                </div>
                                <a class="chef-card-content" href="<?php echo $pgl_chef_profile; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>">
                                    <div class="chef-card-img">
                                        <img loading="lazy" class="img-thumbnail" style="position: absolute; bottom: 90%; max-width: 6rem; right: 5%;" src="<?php echo $urlChefDocumentsLink; ?>/<?php echo $chefProfilePhoto; ?>">
                                    </div>
                                    <div class="chef-card-text w-100">
                                        <h4 class="my-1"><?php echo $chefLastName; ?></h4>
                                        <?php // if($chefFeatureAll != '') { ?>
                                        <p class="fs-6" style="line-height: 1.5rem;"><?php echo $chefFeatureAll; ?>&nbsp;</p>
                                         <?php // } ?>
                                        <?php if($ratingPointsAvg > 0) { ?><span><i class="fas fa-star"></i><?php echo number_format((float)$ratingPointsAvg, 1, '.', ''); ?></span><?php } ?>
                                        
                                        <p style="font-size: small; line-height: 1.5rem;"><i class="fas fa-coins"></i> <b>Min. Order :</b> $<?php echo $chefMinimumSpend; ?>+</p>
                                        <p style="font-size: small; line-height: 1.5rem;"><i class="fas fa-map-marker-alt"></i> <b>Locations Supported :</b> <?php echo $cityList; ?></p>
                                        <?php if($dishesNameAll != "") { ?>
                                        <p style="font-size: small; line-height: 1.5rem; min-height: 75px;"><i class="fas fa-user-ninja"></i> <b>Cuisines & Categories:</b> <?php echo $dishesNameAll; ?></p>
                                        <?php } ?>
                                        <button class="btn float-end mb-3 me-3" style="width: 7rem;">Book Now</button>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <?php } } ?>
                    </div>
                    
                    <div class="d-block d-lg-none">
                        <div class="sschefs">
                        <?php
                        $chefSql = $mysqli->query("SELECT * FROM ppl_chef WHERE $chefResultIDIN chefRegisterDone=1 AND chefActive='Active' AND chefShowInWeb='Yes' AND chefFlag=1  AND chefInterestedIn='Party Helper' order by chefCreatedDate asc");
                        $chefCount = mysqli_num_rows($chefSql);
                        if ($chefCount > 0)
                        {
                            while ($chefRow = mysqli_fetch_array($chefSql))
                            {
                                $chefID = trim($chefRow['chefID']);
                                $chefUniqueID = trim($chefRow['chefUniqueID']);
                                $chefUsername = trim($chefRow['chefUsername']);
                                $chefUsername = trim($chefRow['chefEmail']);
                                $chefFirstName = trim($chefRow['chefFirstName']);
                                $chefFirstNameUrl = str_replace(' ', '-', strtolower($chefFirstName));
                                $chefFirstNameUrl = clean($chefFirstNameUrl);
                                $chefLastName = trim($chefRow['chefLastName']);
                                $chefLastNameUrl = str_replace(' ', '-', strtolower($chefLastName));
                                $chefLastNameUrl = clean($chefLastNameUrl);
                                $chefGender = trim($chefRow['chefGender']);
                                $chefEmail = trim($chefRow['chefEmail']);
                                $chefPhone = trim($chefRow['chefPhone']);
                        
                                $chefPincode = trim($chefRow['chefPincode']);
                                $pincodeName = "";
                                if ($chefPincode > 0)
                                {
                                    $pincodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$chefPincode' AND postalcodeFlag=1");
                                    $pincodeRow = mysqli_fetch_array($pincodeSql);
                                    $pincodeName = $pincodeRow['postalcodeName'];
                                    $postalcodeArea = $pincodeRow['postalcodeArea'];
                                }
                        
                                $ratingPoints = $ratingPointsAvg = 0;
                                $ratingSqlCheck = $mysqli->query("SELECT * FROM customer_ratings WHERE chefID='$chefID'");
                                $ratingCheckCount = mysqli_num_rows($ratingSqlCheck);
                                if ($ratingCheckCount > 0)
                                {
                                    while ($ratingRow = mysqli_fetch_array($ratingSqlCheck))
                                    {
                                        $ratingPoints += $ratingRow['ratingPoints'];
                                    }
                                    $ratingPointsAvg = $ratingPoints / $ratingCheckCount;
                                }
                        
                                $chefAreasofexpertise = $chefRow['chefAreasofexpertise'];
                                $areasofexpertiseNameAll = '';
                                if ($chefAreasofexpertise != "")
                                {
                                    $chefAreasofexpertiseArr = json_decode($chefAreasofexpertise, true);
                                    $areasofexpertiseName = array();
                                    foreach ($chefAreasofexpertiseArr as $chefAreasofexpertiseArrVal)
                                    {
                                        $areasofexpertiseSql = $mysqli->query("SELECT * FROM sm_areas_of_expertise WHERE areasofexpertiseID='$chefAreasofexpertiseArrVal' AND areasofexpertiseFlag=1");
                                        $areasofexpertiseRow = mysqli_fetch_array($areasofexpertiseSql);
                                        $areasofexpertiseName[] = $areasofexpertiseRow['areasofexpertiseName'];
                                    }
                                    $areasofexpertiseNameAll = implode(", ", $areasofexpertiseName);
                                }
                        
                                $chefDishesSupported = $chefRow['chefDishesSupported'];
                                $dishesNameAll = '';
                                if ($chefDishesSupported != "")
                                {
                                    $chefDishesSupportedArr = json_decode($chefDishesSupported, true);
                                    $chefDishesSupportedArr = array_filter($chefDishesSupportedArr);
                                    $dishesName = array();
                                    foreach ($chefDishesSupportedArr as $chefDishesSupportedArrVal)
                                    {
                                        $dishesSql = $mysqli->query("SELECT * FROM sm_cuisines WHERE cuisinesID='$chefDishesSupportedArrVal' AND cuisinesFlag=1");
                                        $dishesRow = mysqli_fetch_array($dishesSql);
                                        $dishesName[] = $dishesRow['cuisinesName'];
                                    }
                                    $dishesName = array_filter($dishesName);
                                    if (count($dishesName) <= 6)
                                    {
                                        $dishesNameAll = implode(", ", $dishesName);
                                    }
                                    if (count($dishesName) > 6)
                                    {
                                        $dishesName = array_slice($dishesName, 0, 6);
                                        $dishesNameAll = implode(", ", $dishesName) . ' & more';
                                    }
                                }
                        
                                $chefCityServed = $chefRow['chefCityServed'];
                                $cityNameAll = '';
                                 $firstFive = '';
                                $cityList = '';
                                if ($chefCityServed != "")
                                {
                                    $chefCityServedArr = json_decode($chefCityServed, true);
                                    $cityName = array();
                                    foreach ($chefCityServedArr as $chefCityServedArrVal)
                                    {
                                        $citySql = $mysqli->query("SELECT * FROM sm_city WHERE cityID='$chefCityServedArrVal' AND cityFlag=1");
                                        $cityRow = mysqli_fetch_array($citySql);
                                        $cityName[] = $cityRow['cityName'];
                                    }
                                    $cityNameAll = implode(", ", $cityName);
                                    $firstFive = array_slice($cityName, 0, 5);    // take first 5
                                    $cityList = implode(', ', $firstFive);
                                    if (count($cityName) > 5) {
                                        $cityList .= " & more...";
                                    }
                                }
                        
                                $chefUSP = $chefRow['chefUSP'];
                                $chefUSPAll = '';
                                if ($chefUSP != "")
                                {
                                    $chefUSPArr = json_decode($chefUSP, true);
                                    $chefUSPName = array();
                                    foreach ($chefUSPArr as $chefUSPArrVal)
                                    {
                                        $chefuspSql = $mysqli->query("SELECT * FROM sm_chef_usp WHERE chefuspID='$chefUSPArrVal' AND chefuspFlag=1");
                                        $chefuspRow = mysqli_fetch_array($chefuspSql);
                                        $chefUSPName[] = $chefuspRow['chefuspName'];
                                    }
                                    $chefUSPAll = $chefUSPName[0]; //implode(",",$chefUSPName);
                                    
                                }
                        
                                $chefFeature = $chefRow['chefFeature'];
                                $chefFeatureAll = '';
                                $cheffeatureName = array();
                                if ($chefFeature != "")
                                {
                                    $chefFeatureArr = json_decode($chefFeature, true);
                                    $chefFeatureName = array();
                                    foreach ($chefFeatureArr as $chefFeatureArrVal)
                                    {
                                        $cheffeatureSql = $mysqli->query("SELECT * FROM sm_chef_feature WHERE cheffeatureID='$chefFeatureArrVal' AND cheffeatureFlag=1");
                                        $cheffeatureRow = mysqli_fetch_array($cheffeatureSql);
                                        $cheffeatureName[] = $cheffeatureRow['cheffeatureName'];
                                    }
                                    $chefFeatureAll = implode(", ", $cheffeatureName);
                                }
                        
                                $chefInterestedIn = trim($chefRow['chefInterestedIn']);
                                $chefHourlyCharges = $chefRow['chefHourlyCharges'];
                                $chefMinimumSpend = $chefRow['chefMinimumSpend'];
                        
                                $chefProfilePhotoArr = json_decode($chefRow['chefProfilePhoto'], true);
                                $chefProfilePhoto = $chefProfilePhotoArr[1];
                                $chefBanner1 = $chefProfilePhotoArr[2];
                                if ($chefProfilePhoto == '')
                                {
                                    $chefProfilePhoto = 'no-img-chef.png';
                                }
                                if ($chefBanner1 == '')
                                {
                                    $chefBanner1 = 'no-img-banner.jpg';
                                }
                        ?>
                            <div class="p-1">
                                <div class="chef-card" style="height: 640px;">
                                    <div class="chef-card-cover" style="position: relative;">
                                        <a href="<?php echo $pgl_chef_profile; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>">
                                            <img loading="lazy" style="height: 300px;" src="<?php echo $urlChefDocumentsLink; ?>/<?php echo $chefBanner1; ?>">
                                            <div style="position: absolute; top: 4%; padding-left: 12px;">
                                                 <?php if($chefUSPAll != '') { ?>
                                                <ul>
                                                    <li style="padding: 8px; color: var(--col-primary); background: var(--col-white); border-radius: var(--6px); font-size: 10px;"><?php echo $chefUSPAll; ?></li>
                                                </ul>
                                                 <?php } ?>
    
                                            </div>
                                        </a>
                                    </div>
                                    <a class="chef-card-content" href="<?php echo $pgl_chef_profile; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>">
                                        <div class="chef-card-img">
                                            <img loading="lazy" class="img-thumbnail" style="position: absolute; bottom: 90%; max-width: 6rem; right: 5%;" src="<?php echo $urlChefDocumentsLink; ?>/<?php echo $chefProfilePhoto; ?>">
                                        </div>
                                        <div class="chef-card-text w-100">
                                            <h4 class="my-1"><?php echo $chefLastName; ?></h4>
                                            <?php // if($chefFeatureAll != '') { ?>
                                            <p class="fs-6" style="line-height: 1.5rem;"><?php echo $chefFeatureAll; ?>&nbsp;</p>
                                             <?php // } ?>
                                            <?php if($ratingPointsAvg > 0) { ?><span><i class="fas fa-star"></i><?php echo number_format((float)$ratingPointsAvg, 1, '.', ''); ?></span><?php } ?>
                                            
                                            <p style="font-size: small; line-height: 1.5rem;"><i class="fas fa-coins"></i> <b>Min. Order :</b> $<?php echo $chefMinimumSpend; ?>+</p>
                                            <p style="font-size: small; line-height: 1.5rem;"><i class="fas fa-map-marker-alt"></i> <b>Locations Supported :</b> <?php echo $cityList; ?></p>
                                            <?php if($dishesNameAll != "") { ?>
                                            <p style="font-size: small; line-height: 1.5rem; min-height: 75px;"><i class="fas fa-user-ninja"></i> <b>Cuisines & Categories:</b> <?php echo $dishesNameAll; ?></p>
                                            <?php } ?>
                                            <button class="btn float-end mb-3 me-3" style="width: 7rem;">Book Now</button>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            
                        <?php } } ?>
                        </div>
                    </div>
                    
                </div>
            </div>
        </section>

    </main>
    <!---->

    <!-- Footer -->
    <?php include('include-footer.php'); ?>
    <!---->

    <!-- Script -->
    <script src="<?php echo $domainName; ?>/js/jquery-3.6.0.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <script src="<?php echo $domainName; ?>/js/platesfull-app.js"></script>
    <script src="<?php echo $domainName; ?>/js/slick.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/ion.rangeSlider.min.js"></script>
    
    <script>
        // for multi day experience
        $("#flatpickr-date2").flatpickr({
            mode: "multiple",
            dateFormat: "Y-m-d",
            minDate: new Date().fp_incr(3),
            maxDate: new Date().fp_incr(30)
        });
        
       // for one time experience, uncomment below and comment above block
        $("#flatpickr-date1").flatpickr({
            dateFormat: "Y-m-d",
            minDate: new Date().fp_incr(3),
            maxDate: new Date().fp_incr(30)
        });
        
        function sbnFrmSubmit() {
            document.getElementById("searchByName").submit();
        }
    </script>
    <!---->


    
    <script>
        // chefs
        $(document).ready(function() {
            $('.sschefs').slick({
              centerMode: true,
              centerPadding: '50px',
              slidesToShow: 4,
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
    
    <script>
    $(".js-range-slider").ionRangeSlider({
        skin: "square",
        type: "double",
        min: 0,
        max: 5000,
        from: 0,
        to: 0,
        grid: true
    });
    </script>


    <script> 
    //  $(function(){
    //     $('#chefCity').on('change', function(){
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
    //     $('#chefCity').trigger('change');
    // });
    </script>
    <script>
        window.onload = function() {
            const chefCity1             = document.getElementById('chefCity');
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
                echo "postalCodes.push({ id: '$postalcodeIDVal', name: '$postalcodeNameVal', cityID: '$pccityID' });";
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
    
    <!-- Chat -->
    <?php  include('include-chat.php'); ?>
    <!---->
</body>
</html>