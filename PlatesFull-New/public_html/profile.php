<?php
include('include-config.php');

if(isset($_GET['chefuid'])) {
    $chefUniqueID = $_GET['chefuid'];
     $chefSql = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID LIKE '$chefUniqueID' AND chefRegisterDone=1 AND chefActive='Active' AND (chefShowInWeb='Yes') AND chefFlag=1");
   // $chefSql = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID LIKE '$chefUniqueID' AND chefRegisterDone=1 AND chefActive='Active' AND chefFlag=1");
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
        $chefBanner2         = $chefProfilePhotoArr[3];
        $chefBanner3         = $chefProfilePhotoArr[4];
        if($chefProfilePhoto == '') {  $chefProfilePhoto = 'no-img-chef.png'; }
        if($chefBanner1 == '') {  $chefBanner1 = 'no-img-banner.jpg'; }
        $chefCookingVideo  = $chefRow['chefCookingVideo'];

        $chefFullName = trim($chefRow['chefFirstName']).' '.trim($chefRow['chefLastName']);

         $chefFirstName     = trim($chefRow['chefFirstName']);
        $chefFirstNameUrl  = str_replace(' ', '-', strtolower($chefFirstName));
        $chefFirstNameUrl  = clean($chefFirstNameUrl);

        $chefLastName      = trim($chefRow['chefLastName']); 
        $chefLastNameUrl   = str_replace(' ', '-', strtolower($chefLastName)); 
        $chefLastNameUrl   = clean($chefLastNameUrl);

        $chefAboutSummary = $chefRow['chefAboutSummary'];
        $chefCity      = $chefRow['chefCityID'];
        $chefPincode      = $chefRow['chefPincode'];
        $chefpincodeName  = '';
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

        $chefAreasofexpertise    = $chefRow['chefAreasofexpertise'];
        $areasofexpertiseNameAll = '';
        if($chefAreasofexpertise != "") {
           $chefAreasofexpertiseArr = json_decode($chefAreasofexpertise, TRUE);
           $areasofexpertiseName = array();
            foreach($chefAreasofexpertiseArr as $chefAreasofexpertiseArrVal) {
                $areasofexpertiseSql      = $mysqli->query("SELECT * FROM sm_areas_of_expertise WHERE areasofexpertiseID='$chefAreasofexpertiseArrVal' AND areasofexpertiseFlag=1");
                $areasofexpertiseRow      = mysqli_fetch_array($areasofexpertiseSql); 
                $areasofexpertiseName[]     = $areasofexpertiseRow['areasofexpertiseName'];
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


          $chefUSP    = $chefRow['chefUSP'];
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


        $chefDishesSupported               = $chefRow['chefDishesSupported'];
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
        if($chefAreasofexpertiseDetails  != ''){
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


if(isset($_POST['enquirysubmit'])) {
   
   if(isset($_SESSION['pf-customerDetails']['customerID'])) { $customerID = $_SESSION['pf-customerDetails']['customerID']; }
   if(!isset($_SESSION['pf-customerDetails']['customerID'])) { $customerID = 0; }
        $chefLastNameUrl     = $_POST['chefLastNameUrl'];
        $enquiryUniqueID     = substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 1, 8);
        $chefID              = trim($_POST['chefID']);
        $chefUniqueID        = trim($_POST['chefUniqueID']);
        $chefSql             = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID LIKE '$chefUniqueID' AND chefRegisterDone=1 AND chefActive='Active' AND (chefShowInWeb='Yes') AND chefFlag=1");
        $chefRow             = mysqli_fetch_array($chefSql);
        $chefUsername        = trim($chefRow['chefUsername']);
        
        $chefFullName        = trim($_POST['chefFullName']);
        $customerName        = trim($_POST['customerName']);
        $customerEmail       = trim($_POST['customerEmail']);

        $customerMobile      = trim($_POST['customerMobile']);
        $customerEventDate   = trim($_POST['customerEventDate']);
 
        
        $customerPostalCode    = trim($_REQUEST['customerPostalCode']); 
        $customerPostalCode    = str_replace('"','\"',$customerPostalCode);
        $customerPostalCode    = str_replace("'","\'",$customerPostalCode);
        $customerPostalCode    = str_replace(",","\,",$customerPostalCode); 


        $enquiryCity = trim($_REQUEST['enquiryCity']); 
        $enquiryCity = str_replace('"','\"',$enquiryCity);
        $enquiryCity = str_replace("'","\'",$enquiryCity);
        $enquiryCity = str_replace(",","\,",$enquiryCity);



        if(isset($_POST['cuisinetype']) && is_array($_POST['cuisinetype'])) {
        // Trim each selected value
        $selectedCuisines = array_map('trim', $_POST['cuisinetype']);

        // Convert array to comma-separated string
        $cuisinetype = implode(', ', $selectedCuisines);

        echo $cuisinetype;
        }
        $enquiryGuests   = trim($_REQUEST['enquiryGuests']); 
        $enquiryGuests   = str_replace('"','\"',$enquiryGuests);
        $enquiryGuests   = str_replace("'","\'",$enquiryGuests);
        $enquiryGuests   = str_replace(",","\,",$enquiryGuests);

        $customerBudget      = trim($_POST['customerBudget']);

        $enquiryDetails      = trim($_POST['enquiryDetails']);
        $enquiryDetails      = str_replace('"','\"',$enquiryDetails);
        $enquiryDetails      = str_replace("'","\'",$enquiryDetails);
        $enquiryDetails      = str_replace(",","",$enquiryDetails);

        $enquiryType         = trim($_POST['enquiryType']);
        $enquiryChoice       = trim($_POST['enquiryChoice']);

        $enquiryActiveStatus = 'Pending';
        $enquiryCreatedDate  = date('Y-m-d H:i:s');
        $enquiryModifiedDate = date('Y-m-d H:i:s');
        $enquiryStatus       = 1;
        $enquiryFlag         = 1;

    // Validate : if any field contains URL/script
    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $customerName, $fname);
    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $customerEmail, $email);
    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $customerMobile, $phone);
    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $customerEventDate, $edate);
    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryCity, $city);
    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $customerPostalCode, $pincode);
    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryGuests, $guests);
    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $customerBudget, $budget);
    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryDetails, $details);

     if( count($fname[0]) != 0 || count($email[0]) != 0 || count($phone[0]) != 0 || count($edate[0]) != 0 || count($city[0]) != 0 || count($pincode[0]) != 0 || count($guests[0]) || count($budget[0]) != 0 || count($details[0]) != 0) {
        header("location:".$pgl_chef_profile.'/'.$chefLastNameUrl.'/'.$chefUniqueID.'/failed#request');
    }

     // 1. Validate Event Date is not in the past
    $eventTimestamp = strtotime($customerEventDate);
    $todayTimestamp = strtotime(date('Y-m-d'));
    if ($eventTimestamp === false || $eventTimestamp < $todayTimestamp) {
        header("location:".$pgl_chef_profile.'/'.$chefLastNameUrl.'/'.$chefUniqueID.'/failed#request');
        exit;
    }

    // 2. Budget should be numeric and less than 10000
    if (!is_numeric($customerBudget) || floatval($customerBudget) >= 10000) {
         header("location:".$pgl_chef_profile.'/'.$chefLastNameUrl.'/'.$chefUniqueID.'/failed#request');
        exit;
    }

    // 3. Phone number must be exactly 10 digits
    $cleanPhone = preg_replace('/\D/', '', $customerMobile); // Remove non-digit characters
    if (strlen($cleanPhone) !== 10) {
         header("location:".$pgl_chef_profile.'/'.$chefLastNameUrl.'/'.$chefUniqueID.'/failed#request');
        exit;
    }

    $enquirySql = $mysqli->query("INSERT INTO chef_enquiry (enquiryUniqueID, chefID, chefUniqueID, customerID, customerName, customerEmail, customerMobile, customerEventDate, customerPostalCode, customerBudget, enquiryDetails, enquiryType, enquiryChoice, enquiryActiveStatus, enquiryCreatedDate, enquiryModifiedDate, enquiryStatus, enquiryFlag) VALUES ('$enquiryUniqueID', '$chefID', '$chefUniqueID', '$customerID', '$customerName', '$customerEmail', '$customerMobile' ,  '$customerEventDate' , '$customerPostalCode' , '$customerBudget', '$enquiryDetails', '$enquiryType', '$enquiryChoice', '$enquiryActiveStatus', '$enquiryCreatedDate', '$enquiryModifiedDate', '$enquiryStatus', '$enquiryFlag')");

    if($enquirySql == true) {
        include('mc-new-enquiry-message-chef-template.php');
        header("location:".$pgl_chef_profile.'/'.$chefLastNameUrl.'/'.$chefUniqueID.'/success#request');
    }
    if($enquirySql == false) {
        header("location:".$pgl_chef_profile.'/'.$chefLastNameUrl.'/'.$chefUniqueID.'/failed#request');
    }

}

$seoSql             = $mysqli->query("SELECT * FROM website_seo WHERE seoPage='Chef Details' AND seoDetailsID='$chefID' AND seoFlag=1");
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
   <title><?php echo ($chefInterestedIn === 'Chef' ? 'Chef '  : 'Party Helper ') . $chefLastName . ' | Profile | Platesfull'; ?></title>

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
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/slick.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/slick-theme.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
        <link rel="stylesheet" href="<?php echo $domainName; ?>/css/checkbox.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/platesfull-app.css">
     <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container--default .select2-selection--single { line-height: 48px; border: none; transition: 0.5s ease; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { display: none; }
        .select2-container--default .select2-selection--single .select2-selection__rendered { color: var(--col-text); }
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable { background-color: var(--col-text); color: white; }
    </style>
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
    </style>
    <style>
        .profile-theme-v2 {
            background: var(--color-bg);
            color: var(--color-text);
        }
        .profile-theme-v2 .main.profile-page-modern {
            padding-top: 1.25rem;
        }
        .profile-theme-v2 .modular-about-card {
            border: 1px solid var(--color-border);
            background: #fff;
            padding: 0.75rem 0 0;
            border-radius: 14px;
        }
        .profile-theme-v2 .chef-profile,
        .profile-theme-v2 .chef-profile *,
        .profile-theme-v2 .chef-about,
        .profile-theme-v2 .chef-about * {
            font-family: 'DM Sans', sans-serif;
        }
        .profile-theme-v2 .chef-profile-text h3 {
            margin-bottom: 0.4rem;
            font-size: 1.7rem;
            font-weight: 700;
            color: var(--color-text);
        }
        .profile-theme-v2 .about-copy-wrap {
            background: #fff;
            border: 1px solid #e9dfc8;
            border-radius: 10px;
            padding: 0.8rem;
            margin-bottom: 0;
            line-height: 1.65;
            color: var(--color-text-muted);
            font-family: inherit;
        }
        .profile-theme-v2 .about-copy-wrap a {
            color: var(--color-accent);
            font-size: var(--font-small);
            text-decoration: none;
            font-weight: 600;
        }
        .profile-theme-v2 .about-copy-wrap a:hover {
            text-decoration: underline;
        }
        .profile-theme-v2 .about-quote {
            margin: 0;
            color: var(--color-text);
            font-size: 0.97rem;
            line-height: 1.68;
            font-style: italic;
            font-weight: 500;
        }
        .profile-theme-v2 .about-read-link {
            display: inline-block;
            margin-top: 0.35rem;
        }
        .profile-theme-v2 #request.chef-details {
            padding: 1rem;
        }
        .profile-theme-v2 #request .form-login {
            margin-bottom: 0;
        }
        .profile-theme-v2 #request .form-title {
            margin-bottom: 0.9rem;
            padding: 0.85rem 0.9rem;
            border: 1px solid #e7dfca;
            border-radius: 12px;
            background: #fff;
        }
        .profile-theme-v2 #request .form-title h1,
        .profile-theme-v2 #request .form-title h4 {
            margin-bottom: 0.25rem;
            font-size: 1.1rem;
            font-family: 'Playfair Display', serif;
            color: var(--color-text);
        }
        .profile-theme-v2 #request .form-title p {
            margin-bottom: 0;
            color: var(--color-text-muted);
            font-size: 0.9rem;
            font-family: inherit;
        }
        .profile-theme-v2 #request .form-input,
        .profile-theme-v2 #request .pricing-field {
            margin-bottom: 0.75rem;
        }
        .profile-theme-v2 #request .form-input label,
        .profile-theme-v2 #request .pricing-field h4,
        .profile-theme-v2 #request .form-input .single-input {
            color: var(--color-text);
            font-size: 0.92rem;
            font-weight: 600;
            font-family: inherit;
        }
        .profile-theme-v2 #request .input-box {
            border: none;
            padding: 0;
        }
        .profile-theme-v2 #request .input-box input,
        .profile-theme-v2 #request textarea,
        .profile-theme-v2 #request .pricing-field-input select {
            width: 100%;
            border: 1px solid var(--color-border);
            border-radius: var(--radius);
            background: #fff;
            color: var(--color-text);
            padding: 0.7rem 0.75rem;
            font-family: inherit;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .profile-theme-v2 #request .input-box input:focus,
        .profile-theme-v2 #request textarea:focus,
        .profile-theme-v2 #request .pricing-field-input select:focus {
            border-color: rgba(199, 145, 0, 0.45);
            box-shadow: 0 0 0 3px rgba(255, 183, 3, 0.15);
            outline: none;
        }
        .profile-theme-v2 #request .pricing-field-input.booking-item-select {
            display: grid;
            gap: 0.45rem;
        }
        .profile-theme-v2 #request .pricing-field-input.booking-item-select label {
            margin-bottom: 0;
            border: 1px solid var(--color-border);
            border-radius: 10px;
            background: #fff;
            padding: 0.45rem 0.55rem;
        }
        .profile-theme-v2 #request .pricing-field-input.booking-item-select label input:checked + p {
            color: var(--color-accent);
            font-weight: 700;
        }
        .profile-theme-v2 #request .cuisine-checkbox-group {
            gap: 0.5rem;
        }
        .profile-theme-v2 #request .cuisine-checkbox-group .custom-checkbox {
            border: 1px solid var(--color-border);
            border-radius: 999px;
            padding: 0.38rem 0.65rem 0.38rem 2rem;
            background: #fff;
            font-size: 0.86rem;
        }
        .profile-theme-v2 #request .btn.btn-dark.btn-lg {
            width: 100%;
            min-height: 46px;
            border-radius: 10px;
            font-size: 0.97rem;
        }
        .profile-theme-v2 .chef-menus-item,
        .profile-theme-v2 .chef-team-item,
        .profile-theme-v2 .review-item {
            border: 1px solid var(--color-border);
            border-radius: 14px;
            overflow: hidden;
            background: #fff;
        }
        .profile-theme-v2 .chef-rating.rating-theme {
            border: 1px solid #e4dcc6;
            border-radius: 14px;
            background: #fff;
            padding: 0.95rem;
        }
        .profile-theme-v2 .chef-rating.rating-theme .chef-details-title {
            margin-bottom: 0.75rem;
        }
        .profile-theme-v2 .chef-rating.rating-theme .rating-summary {
            margin: 0 0 0.7rem;
            color: var(--color-text-muted);
            font-size: 0.88rem;
            font-family: inherit;
        }
        .profile-theme-v2 .chef-rating.rating-theme ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 0.6rem;
        }
        .profile-theme-v2 .chef-rating.rating-theme ul li {
            display: grid;
            grid-template-columns: 130px 1fr auto;
            gap: 0.6rem;
            align-items: center;
        }
        .profile-theme-v2 .chef-rating.rating-theme ul li p {
            margin: 0;
            color: var(--color-text);
            font-weight: 600;
            font-size: 0.9rem;
        }
        .profile-theme-v2 .chef-rating.rating-theme .rating-track {
            height: 8px;
            border-radius: 999px;
            background: #efe8d6;
            overflow: hidden;
        }
        .profile-theme-v2 .chef-rating.rating-theme .rating-track span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: #d89a12;
        }
        .profile-theme-v2 .chef-rating.rating-theme ul li > span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.6rem;
            padding: 0.16rem 0.45rem;
            border-radius: 999px;
            background: #fff;
            border: 1px solid #e4dcc6;
            color: var(--color-text);
            font-size: 0.82rem;
            font-weight: 700;
        }
        .profile-theme-v2 #chef-reviews {
            border: 1px solid #e4dcc6;
            background: #fff;
        }
        .profile-theme-v2 .chef-details-title h4 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            letter-spacing: 0.01em;
            color: var(--color-text);
        }
        .profile-theme-v2 .chef-reviews.review-theme .chef-details-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
            margin-bottom: 0.85rem;
        }
        .profile-theme-v2 .chef-reviews.review-theme .chef-details-title span {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            border: 1px solid #e8dfc8;
            background: #fff;
            color: var(--color-text-muted);
            font-size: 0.8rem;
            font-weight: 600;
        }
        .profile-theme-v2 .chef-reviews.review-theme .review-items {
            display: grid;
            gap: 0.75rem;
        }
        .profile-theme-v2 .chef-reviews.review-theme .review-item {
            border: 1px solid #eee3c9;
            border-radius: 12px;
            padding: 0.85rem;
            background: #fff;
            box-shadow: 0 6px 16px rgba(14, 25, 35, 0.04);
        }
        .profile-theme-v2 .chef-reviews.review-theme .review-item-title {
            margin-bottom: 0.35rem;
        }
        .profile-theme-v2 .chef-reviews.review-theme .review-item-title:first-child {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.6rem;
            padding-bottom: 0.45rem;
            border-bottom: 1px solid #f1e9d4;
        }
        .profile-theme-v2 .chef-reviews.review-theme .review-item-title:first-child h5 {
            margin: 0;
            font-size: 0.97rem;
            color: var(--color-text);
            line-height: 1.3;
        }
        .profile-theme-v2 .chef-reviews.review-theme .review-item-title:first-child small {
            color: var(--color-text-muted);
            font-size: 0.77rem;
            white-space: nowrap;
        }
        .profile-theme-v2 .chef-reviews.review-theme .review-item-title:not(:first-child) {
            display: grid;
            grid-template-columns: 120px 1fr;
            align-items: center;
            gap: 0.5rem;
        }
        .profile-theme-v2 .chef-reviews.review-theme .review-item-title p,
        .profile-theme-v2 .chef-reviews.review-theme .review-item-title small {
            margin: 0;
            color: var(--color-text-muted);
            font-size: 0.82rem;
            font-weight: 600;
        }
        .profile-theme-v2 .chef-reviews.review-theme .review-item-title ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            gap: 0.18rem;
        }
        .profile-theme-v2 .chef-reviews.review-theme .review-item-title ul li i {
            color: #eca400;
            font-size: 0.74rem;
        }
        .profile-theme-v2 .chef-reviews.review-theme .review-item-text {
            margin-top: 0.6rem;
            background: #faf8f3;
            border: 1px solid #efe7d3;
            border-radius: 10px;
            padding: 0.58rem 0.65rem;
        }
        .profile-theme-v2 .chef-reviews.review-theme .review-item-text p {
            margin: 0;
            color: var(--color-text);
            line-height: 1.55;
            font-size: 0.9rem;
        }
        .profile-theme-v2 .chef-reviews.review-theme .toggleBtn {
            margin-top: 0.4rem;
            border: none;
            padding: 0;
            background: transparent;
            color: var(--color-accent);
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.01em;
        }
        .profile-theme-v2 .chef-reviews.review-theme #reviewtoggle {
            margin-top: 0.8rem;
        }
        .profile-theme-v2 .chef-reviews.review-theme #carouselReview {
            border-radius: 12px;
            overflow: hidden;
        }
        .profile-theme-v2 .chef-reviews.review-theme #carouselReview .carousel-control-prev,
        .profile-theme-v2 .chef-reviews.review-theme #carouselReview .carousel-control-next {
            width: 10%;
        }
        .profile-theme-v2 .chef-reviews.review-theme #carouselReview .carousel-control-prev-icon,
        .profile-theme-v2 .chef-reviews.review-theme #carouselReview .carousel-control-next-icon {
            width: 2rem;
            height: 2rem;
            border-radius: 999px;
            background-color: rgba(35, 35, 35, 0.55);
            background-size: 52% 52%;
        }
        .profile-theme-v2 .chef-menus-item .p-2 {
            background: rgba(44, 40, 37, 0.72);
        }
        .profile-theme-v2 .chef-menus-item .text-white {
            color: #fff !important;
        }
        .profile-theme-v2 .chef-rating-number h4 {
            color: var(--color-text);
            font-family: var(--font-display);
        }
        .profile-theme-v2 .btn {
            border-radius: var(--radius);
            font-weight: 600;
        }
        .profile-theme-v2 .btn-dark {
            background: var(--color-accent);
            border-color: var(--color-accent);
        }
        .profile-theme-v2 .btn-dark:hover {
            background: var(--color-accent-hover);
            border-color: var(--color-accent-hover);
        }
        .profile-theme-v2 .pricing-field-input input,
        .profile-theme-v2 .pricing-field-input textarea,
        .profile-theme-v2 .pricing-field-input select {
            border-radius: var(--radius);
            border: 1px solid var(--color-border);
            background: var(--color-bg);
            color: var(--color-text);
        }
        .profile-theme-v2 .carousel-item img,
        .profile-theme-v2 .chef-intro iframe {
            border-radius: 14px;
            border: 1px solid var(--color-border);
            width: 100%;
            object-fit: cover;
        }
        @media (max-width: 767px) {
            .profile-theme-v2 .chef-details {
                padding: 0.9rem;
            }
            .profile-theme-v2 .chef-details-title h4 {
                font-size: 1.2rem;
            }
            .profile-theme-v2 .chef-rating.rating-theme ul li {
                grid-template-columns: 1fr;
                gap: 0.35rem;
            }
            .profile-theme-v2 .chef-reviews.review-theme .review-item-title:not(:first-child) {
                grid-template-columns: 1fr;
                gap: 0.3rem;
            }
            .profile-theme-v2 .chef-reviews.review-theme .review-item-title:first-child {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body class="profile-theme-v2">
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
    <main class="main profile-page-modern">
        <!-- Section Chef Details -->
        <section class="section section-chef-details">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-6 col-md-6 col-sm-12">
                        <div class="carousel slide chef-details-carousel" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img loading="lazy" style="height: 300px;" src="<?php echo $urlChefDocumentsLink; ?>/<?php echo $chefBanner1; ?>">
                                </div>
                                <?php if($chefBanner2 != "") { ?>
                                <div class="carousel-item">
                                    <img loading="lazy" style="height: 300px;" src="<?php echo $urlChefDocumentsLink; ?>/<?php echo $chefBanner2; ?>">
                                </div>
                                <?php } ?>
                                <?php if($chefBanner3 != "" ) { ?>
                                <div class="carousel-item">
                                    <img loading="lazy" style="height: 300px;" src="<?php echo $urlChefDocumentsLink; ?>/<?php echo $chefBanner3; ?>">
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 d-none d-lg-block">
                        <div class="chef-intro order-md-2">
                            <!--<video src="<?php echo $chefCookingVideo; ?>" controls autoplay muted></video>-->
                            <iframe width="416" height="300" src="<?php echo $chefCookingVideo; ?>" title="Profile Video" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>

                <?php $hidechefMenu = "style='display:block'";

                $pmSqlHide = $mysqli->query("SELECT * FROM party_menu WHERE chefID='$chefID' AND partymenuActiveStatus='Active' AND partymenuFlag=1 AND partymenuCustomizable=0");
                $pmSqlHideCount = mysqli_num_rows($pmSqlHide); if($pmSqlHideCount == 0) { $hidechefMenu = "style='display:none'"; }

                $tcmSqlHide = $mysqli->query("SELECT * FROM three_course_meal WHERE chefID='$chefID' AND tcmActive='Active' AND tcmFlag=1");
                $tcmSqlHideCount = mysqli_num_rows($tcmSqlHide); if($tcmSqlHideCount == 0) { $hidechefMenu = "style='display:none'"; }

                $idishSqlHide = $mysqli->query("SELECT * FROM individual_dish WHERE chefID='$chefID' AND idishActive='Active' AND idishFlag=1");
                $idishSqlHideCount = mysqli_num_rows($idishSqlHide); if($idishSqlHideCount == 0) { $hidechefMenu = "style='display:none'"; }

                $samplemenuSqlHide = $mysqli->query("SELECT * FROM sample_menu WHERE chefID='$chefID' AND samplemenuShow='Active' AND samplemenuFlag=1");
                $samplemenuSqlHideCount= mysqli_num_rows($samplemenuSqlHide); if($samplemenuSqlHideCount == 0){ $hidechefMenu = "style='display:none'"; }
                ?>

                <div class="row">
                    <div class="col-xl-8">
                        <div class="chef-details">
                            <div class="chef-profile">
                                <div class="chef-profile-img">
                                    <img loading="lazy" src="<?php echo $urlChefDocumentsLink; ?>/<?php echo $chefProfilePhoto; ?>" alt="<?php echo $chefLastName; ?>">
                                      <?php if($chefUSPAll != '') { ?>
                                    <span class="btn"><i class="fa-solid fa-crown"></i> <?php echo $chefUSPAll; ?></span><?php } ?>
                                </div>
                                <div class="chef-profile-text">
                                    <h3>
                                        <?php echo $chefLastName; ?>
                                        <?php if($ratingPointsAvg > 0) { ?>
                                        <span>
                                            <i class="fas fa-star"></i>
                                            <?php echo number_format((float)$ratingPointsAvg, 1, '.', ''); ?>
                                            <a href="#chef-reviews">(<?php echo $ratingCheckCount; ?> reviews)</a>
                                        </span>
                                        <?php } ?>
                                    </h3>
                                    
                                    <span class="mb-2"><?php echo $chefInterestedIn; ?></span>
                                    <?php
                                    $chefFeature    = $chefRow['chefFeature'];
                                    $chefFeatureAll = ''; $cheffeatureName = array();
                                    if($chefFeature != "") {
                                        $chefFeatureArr = json_decode($chefFeature, TRUE);
                                        $chefFeatureName = array();
                                        foreach($chefFeatureArr as $chefFeatureArrVal) {
                                            $cheffeatureSql = $mysqli->query("SELECT * FROM sm_chef_feature WHERE cheffeatureID='$chefFeatureArrVal' AND cheffeatureFlag=1");
                                            $cheffeatureRow    = mysqli_fetch_array($cheffeatureSql); 
                                            //$cheffeatureName[] = $cheffeatureRow['cheffeatureName'];
                                            echo "<span class='mb-2 me-1'>".$cheffeatureRow['cheffeatureName']."</span>";
                                        } 
                                    }
                                    ?>

                                    <!-- <span>Perfectionist</span> 
                                    <span>Chatty</span> -->
                                    <ul class="mt-1">
                                        <li><i class="fa-solid fa-money-bill"></i> Min. Order: $<?php echo $chefMinimumSpend; ?>
                                        </li>
                                        <?php if($barHC > 0 && $barMS > 0) { ?>
                                        <li><i class="fa-solid fa-martini-glass-citrus"></i> Mixologist:
                                            Starts at $<?php echo $barHC; ?>/hour, Min. spend $<?php echo $barMS; ?>
                                            <!-- <span class="badge text-bg-warning"><a href="<?php echo $pgl_bartender_booking; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" style="font-size: small;">Book Now</a></span> -->
                                            <span class="badge text-bg-warning"><a href="<?php echo $pgl_chef_1time_slot; ?>/mixologist/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" style="font-size: smaller;">Book Now</a></span>
                                        </li>
                                        <?php } ?>
                                        <?php if($nutriHC > 0 && $nutriMS > 0) { ?>
                                        <li><i class="fa-solid fa-user-nurse"></i> Nutritionist/Dietician:
                                            Starts at $<?php echo $nutriHC; ?>/hour, Min. spend $<?php echo $nutriMS; ?>
                                            <!-- <span class="badge text-bg-warning"><a href="<?php echo $pgl_nutri_diet_booking; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" style="font-size: small;">Book Now</a></span> -->
                                            <span class="badge text-bg-warning"><a href="<?php echo $pgl_chef_1time_slot; ?>/nutritionist-dietician/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" style="font-size: smaller;">Book Now</a></span>
                                        </li>
                                        <?php } ?>
                                        <?php if($chelpHC > 0 && $chelpMS > 0) { ?>
                                        <li>
                                            <i class="fa-solid fa-people-carry-box"></i> Cooking Help:
                                            Starts at $<?php echo $chelpHC; ?>/hour, Min. spend $<?php echo $chelpMS; ?>
                                            <!-- <span class="badge text-bg-warning"><a href="<?php echo $pgl_cooking_help_booking; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" style="font-size: small;">Book Now</a></span> -->
                                            <span class="badge text-bg-warning"><a href="<?php echo $pgl_chef_1time_slot; ?>/cooking-help/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" style="font-size: smaller;">Book Now</a></span>
                                        </li>
                                        <?php } ?>
                                        <li><i class="fa-solid fa-user-ninja"></i> Cuisines & Categories: <?php echo $dishesNameAll; ?> </li>
                                        <li><i class="fa-solid fa-city"></i> Cities Supported: <?php echo $cityNameAll; ?> </li>
                                        <li><i class="fa-solid fa-people-group"></i><a href="#chef-team" style="font-weight: normal;"> View Team</a></li>
                                        <!--<li><i class="fas fa-map-marker-alt"></i>Chef Location: <?php echo $chefpincodeName; ?></li>-->
                                    </ul>
                                </div>
                            </div>
                            <div class="chef-about modular-about-card">
                                <?php
                                $wordLimit            = 60;
                                $chefAboutSummaryPlain = trim(strip_tags($chefAboutSummary));
                                $aboutQuoteText = $chefAboutSummaryPlain !== '' ? $chefAboutSummaryPlain : 'Chef profile summary will be updated soon.';
                                $chefAboutSummarycount = preg_split('/\s+/', $aboutQuoteText);
                                $totalWords = count($chefAboutSummarycount);
                                $first10Words         = array_slice($chefAboutSummarycount, 0, $wordLimit);
                                $first10WordsStr      = implode(' ', $first10Words);

                                ?>

                                <div class="about-copy-wrap">
                                    <div id="text-content-full" style="display:none;">
                                        <p class="about-quote">"<?php echo htmlspecialchars($aboutQuoteText, ENT_QUOTES, 'UTF-8'); ?>"</p>
                                        <a class="about-read-link" style="cursor: pointer;" onclick="javascript:document.getElementById('text-content-full').style.display='none';document.getElementById('text-content-limit').style.display='block';">Read less</a>
                                    </div>
                                    <div id="text-content-limit">
                                        <?php if($totalWords < $wordLimit) { ?>
                                        <p class="about-quote">"<?php echo htmlspecialchars($aboutQuoteText, ENT_QUOTES, 'UTF-8'); ?>"</p>
                                        <?php } ?>
                                        <?php if($totalWords > $wordLimit) { ?>
                                        <p class="about-quote">"<?php echo htmlspecialchars($first10WordsStr, ENT_QUOTES, 'UTF-8'); ?>"</p>
                                        <a class="about-read-link" style="cursor: pointer;" onclick="javascript:document.getElementById('text-content-full').style.display='block';document.getElementById('text-content-limit').style.display='none';">Read more</a>
                                        <?php } ?>
                                    </div>
                                </div>

                            </div>
                        </div>
                      <?php
                        $partyLabel = (strtolower(trim($chefInterestedIn)) === 'chef')
                            ? 'Choose from Party Menu'
                            : 'Choose from Party Packages';
                        ?>


                        <?php $pmIDArr = array();
                                    $pmSql = $mysqli->query("SELECT * FROM party_menu WHERE chefID='$chefID' AND partymenuActiveStatus='Active' AND partymenuFlag=1 AND partymenuCustomizable=0 ORDER BY partymenuID DESC LIMIT 0,3");
                                    $pmSqlCount = mysqli_num_rows($pmSql);
                                        if($pmSqlCount > 0) { ?>
                        <div class="chef-details">
                            <div class="chef-menus d-none d-lg-block">
                                <div class="chef-details-title d-flex">
                                    <h4><?php echo $partyLabel; ?> <i class="fas fa-question-circle" style="cursor: help;" data-bs-toggle="modal" data-bs-target="#helperModal"></i></h4>


                                </div>
                                <div class="chef-menus-list">
                                    <?php 
                                            $bookNowHref = '';
                                            while($pmRow              = mysqli_fetch_array($pmSql)) {
                                                $partymenuID                = trim($pmRow['partymenuID']);
                                                $partymenuUniqueID          = trim($pmRow['partymenuUniqueID']);
                                                $partymenuName              = trim($pmRow['partymenuName']);
                                                $partymenuMinimumSpend      = trim($pmRow['partymenuMinimumSpend']);
                                                $partymenuPerPersonStarting = trim($pmRow['partymenuPerPersonStarting']);
                                                $partymenuDetails           = trim($pmRow['partymenuDetails']);
                                                $partymenuImagesVal         = json_decode($pmRow['partymenuImages'], TRUE);
                                                $partymenuImageVal1         =  $partymenuImagesVal[1];
                                                $pmIDArr[]                  = $partymenuID; 
                                                $partyBillingType           = trim($pmRow['party_billing_type']);
                                                $partymenuNameUrl           = str_replace(' ', '-', strtolower($partymenuName));
                                                $pmPageBooking              = $pgl_party_menu_booking.'/'.$chefLastNameUrl.'/'.$partymenuNameUrl.'/'.$chefUniqueID.'/'.$partymenuUniqueID;
                                                if($bookNowHref == '') {
                                                    $bookNowHref = $pmPageBooking;
                                                }
                                                
                                                 ?>
                                    <div class="chef-menus-item">
                                        <a href="<?php echo $pmPageBooking; ?>">
                                            <img loading="lazy" class="img-thumbnail" style="height: 300px;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal1; ?>">
                                        </a>
                                        <div class="p-2" style="height: 30%;">
                                            <a href="<?php echo $pmPageBooking; ?>">
                                                <h5 class="text-white">
                                                    <?php echo $partymenuName; ?>
                                                </h5>
                                                <?php $priceText = ($partyBillingType === 'Per Person') 
                                                    ? (int)$partymenuPerPersonStarting . ' per person' 
                                                    : (int)$partymenuMinimumSpend . ' per event'; 
                                                ?>
                                                
                                                <p class="text-white">
                                                    <?php echo '$'.$priceText; ?> 
                                                </p>

                                            </a>
                                        </div>
                                    </div>
                                    <?php }  ?>
                                </div>
                                <div class="collapse chef-menus mt-3" id="collapsePMenu">
                                    <div class="chef-menus-list">
                                        <?php
                                        $pmSql = $mysqli->query("SELECT * FROM party_menu WHERE chefID='$chefID' AND partymenuActiveStatus='Active' AND partymenuFlag=1 AND partymenuCustomizable=0 ORDER BY partymenuID DESC");
                                    $pmSqlCount = mysqli_num_rows($pmSql);
                                        if($pmSqlCount > 0) {
                                            while($pmRow              = mysqli_fetch_array($pmSql)) {
                                               $partymenuID                = trim($pmRow['partymenuID']);
                                               $partymenuUniqueID          = trim($pmRow['partymenuUniqueID']);
                                               $partymenuName              = trim($pmRow['partymenuName']);
                                               $partymenuMinimumSpend      = trim($pmRow['partymenuMinimumSpend']);
                                               $partymenuPerPersonStarting = trim($pmRow['partymenuPerPersonStarting']);
                                               $partymenuDetails           = trim($pmRow['partymenuDetails']);
                                               $partymenuImagesVal         = json_decode($pmRow['partymenuImages'], TRUE);
                                               $partymenuImageVal1         =  $partymenuImagesVal[1];
                                                $partyBillingType           = trim($pmRow['party_billing_type']);
                                               $partymenuNameUrl           = str_replace(' ', '-', strtolower($partymenuName));
                                               $pmPageBooking              = $pgl_party_menu_booking.'/'.$chefLastNameUrl.'/'.$partymenuNameUrl.'/'.$chefUniqueID.'/'.$partymenuUniqueID; 
                                                if(!in_array($partymenuID, $pmIDArr)) { ?>
                                        <div class="chef-menus-item">
                                            <a href="<?php echo $pmPageBooking; ?>">
                                                <img class="img-thumbnail" loading="lazy" style="height: 300px;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal1; ?>">
                                            </a>
                                            <div class="p-2" style="height: 30%;">
                                                <a href="<?php echo $pmPageBooking; ?>">
                                                    <h5 class="text-white">
                                                        <?php echo $partymenuName; ?>
                                                    </h5>
                                                   <?php $priceText = ($partyBillingType === 'Per Person') 
                                                    ? (int)$partymenuPerPersonStarting . ' per person' 
                                                    : (int)$partymenuMinimumSpend . ' per event'; 
                                                ?>
                                                
                                                <p class="text-white">
                                                    <?php echo '$'.$priceText; ?> 
                                                </p>
                                                </a>
                                            </div>
                                        </div>
                                        <?php } } } ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <a class="btn me-4" id="pmtoggle" data-bs-toggle="collapse" href="#collapsePMenu" role="button" aria-expanded="false" aria-controls="collapsePMenu" onclick="togglepmText()">View all menu</a>
                                    <a class="btn btn-dark" href="<?php echo $bookNowHref; ?>">Book Now</a>
                                </div>
                            </div>
                            
                            <div class="chef-menus d-block d-lg-none">
                                <div class="chef-details-title d-flex">
                                    <h4><?php echo $partyLabel; ?> <i class="fas fa-question-circle" style="cursor: help;" data-bs-toggle="modal" data-bs-target="#helperModal"></i></h4>

                                </div>
                                <div class="sspm">
                                    <?php $pmIDArr = array();
                                    $pmSql = $mysqli->query("SELECT * FROM party_menu WHERE chefID='$chefID' AND partymenuActiveStatus='Active' AND partymenuFlag=1 AND partymenuCustomizable=0 ORDER BY partymenuID DESC");
                                    $pmSqlCount = mysqli_num_rows($pmSql);
                                        if($pmSqlCount > 0) {
                                            $bookNowHrefMb = '';
                                            while($pmRow              = mysqli_fetch_array($pmSql)) {
                                                $partymenuID                = trim($pmRow['partymenuID']);
                                                $partymenuUniqueID          = trim($pmRow['partymenuUniqueID']);
                                                $partymenuName              = trim($pmRow['partymenuName']);
                                                $partymenuMinimumSpend      = trim($pmRow['partymenuMinimumSpend']);
                                                $partymenuPerPersonStarting = trim($pmRow['partymenuPerPersonStarting']);
                                                $partymenuDetails           = trim($pmRow['partymenuDetails']);
                                                $partymenuImagesVal         = json_decode($pmRow['partymenuImages'], TRUE);
                                                $partymenuImageVal1         =  $partymenuImagesVal[1];
                                                 $partyBillingType           = trim($pmRow['party_billing_type']);
                                                $pmIDArr[]                  = $partymenuID; 
                                                $partymenuNameUrl           = str_replace(' ', '-', strtolower($partymenuName));
                                                $pmPageBooking              = $pgl_party_menu_booking.'/'.$chefLastNameUrl.'/'.$partymenuNameUrl.'/'.$chefUniqueID.'/'.$partymenuUniqueID;
                                                if($bookNowHrefMb == '') { $bookNowHrefMb = $pmPageBooking; } ?>

                                    <div class="col p-1" style="position: relative;">
                                        <a href="<?php echo $pmPageBooking; ?>">
                                            <img class="img-thumbnail" loading="lazy" style="height: 300px;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal1; ?>">
                                        </a>
                                        <div class="p-2" style="position: absolute; z-index: 2; left: 3%; bottom: 3%; width: 94%; height: 30%; display: flex; flex-direction: column; background: rgba(0, 0, 0, 0.4);">
                                            <a href="<?php echo $pmPageBooking; ?>">
                                                <h5 class="text-white">
                                                    <?php echo $partymenuName; ?>
                                                </h5>
                                              <?php $priceText = ($partyBillingType === 'Per Person') 
                                                    ? (int)$partymenuPerPersonStarting . ' per person' 
                                                    : (int)$partymenuMinimumSpend . ' per event'; 
                                                ?>
                                                <p class="text-white">
                                                    <?php echo '$'.$priceText; ?> 
                                                </p>
                                            </a>
                                        </div>
                                    </div>
                                    <?php } } ?>
                                </div>
                                <div class="row">
                                    <a class="btn btn-dark" href="<?php echo $bookNowHrefMb; ?>">Book Now</a>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                        
                        <!-- Custom Party Menu - Start -->
                        <?php
                        $pmIDArr = array();
                        $pmSql = $mysqli->query("SELECT * FROM party_menu WHERE chefID='$chefID' AND partymenuActiveStatus='Active' AND partymenuFlag=1 AND partymenuCustomizable=1 ORDER BY partymenuID DESC LIMIT 0,3");
                        $pmSqlCount = mysqli_num_rows($pmSql);
                            if($pmSqlCount > 0) { ?>
                         <div class="chef-details">
                            <!-- for desktop -->
                            <div class="chef-menus d-none d-lg-block">
                                <div class="chef-details-title d-flex">
                                    <h4>Customize Party Menus <i class="fas fa-question-circle" style="cursor: help;" data-bs-toggle="modal" data-bs-target="#helperCPMModal"></i></h4>
                                </div>
                                <div class="chef-menus-list">
                                    <?php 
                                            $bookNowHref = '';
                                            while($pmRow              = mysqli_fetch_array($pmSql)) {
                                                $partymenuID                = trim($pmRow['partymenuID']);
                                                $partymenuUniqueID          = trim($pmRow['partymenuUniqueID']);
                                                $partymenuName              = trim($pmRow['partymenuName']);
                                                $partymenuMinimumSpend      = trim($pmRow['partymenuMinimumSpend']);
                                                $partymenuPerPersonStarting = trim($pmRow['partymenuPerPersonStarting']);
                                                $partymenuDetails           = trim($pmRow['partymenuDetails']);
                                                $partymenuImagesVal         = json_decode($pmRow['partymenuImages'], TRUE);
                                                 $partyBillingType           = trim($pmRow['party_billing_type']);
                                                $partymenuImageVal1         =  $partymenuImagesVal[1];
                                                $pmIDArr[]                  = $partymenuID; 
                                                $partymenuNameUrl           = str_replace(' ', '-', strtolower($partymenuName));
                                                $pmPageBooking              = $pgl_party_menu_booking.'/'.$chefLastNameUrl.'/'.$partymenuNameUrl.'/'.$chefUniqueID.'/'.$partymenuUniqueID;
                                                if($bookNowHref == '') {
                                                    $bookNowHref = $pmPageBooking;
                                                }
                                                
                                                 ?>
                                    <div class="chef-menus-item">
                                        <a href="<?php echo $pmPageBooking; ?>">
                                            <img loading="lazy" class="img-thumbnail" style="height: 300px;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal1; ?>">
                                        </a>
                                        <div class="p-2" style="height: 30%;">
                                            <a href="<?php echo $pmPageBooking; ?>">
                                                <h5 class="text-white">
                                                    <?php echo $partymenuName; ?>
                                                </h5>
                                                <?php $priceText = ($partyBillingType === 'Per Person') 
                                                    ? (int)$partymenuPerPersonStarting . ' per person' 
                                                    : (int)$partymenuMinimumSpend . ' per event'; 
                                                ?>
                                                
                                                <p class="text-white">
                                                    <?php echo '$'.$priceText; ?> 
                                                </p>
                                            </a>
                                        </div>
                                    </div>
                                    <?php }  ?>
                                </div>
                                <div class="row">
                                    <a class="btn btn-dark" href="<?php echo $bookNowHref; ?>">Book Now</a>
                                </div>
                            </div>
                             <?php //}  ?>

                            <!-- for mobile -->
                            <?php $pmIDArr = array();
                                    $pmSql = $mysqli->query("SELECT * FROM party_menu WHERE chefID='$chefID' AND partymenuActiveStatus='Active' AND partymenuFlag=1 AND partymenuCustomizable=1 ORDER BY partymenuID DESC");
                                    $pmSqlCount = mysqli_num_rows($pmSql);
                                        if($pmSqlCount > 0) { ?>
                            <div class="chef-menus d-block d-lg-none">
                                <div class="chef-details-title d-flex">
                                    <h4>Customize Party Menus <i class="fas fa-question-circle" style="cursor: help;" data-bs-toggle="modal" data-bs-target="#helperCPMModal"></i></h4>
                                </div>
                                <div class="sspm">
                                    <?php 
                                            $bookNowHrefMb = '';
                                            while($pmRow              = mysqli_fetch_array($pmSql)) {
                                                $partymenuID                = trim($pmRow['partymenuID']);
                                                $partymenuUniqueID          = trim($pmRow['partymenuUniqueID']);
                                                $partymenuName              = trim($pmRow['partymenuName']);
                                                $partymenuMinimumSpend      = trim($pmRow['partymenuMinimumSpend']);
                                                $partymenuPerPersonStarting = trim($pmRow['partymenuPerPersonStarting']);
                                                $partymenuDetails           = trim($pmRow['partymenuDetails']);
                                                $partymenuImagesVal         = json_decode($pmRow['partymenuImages'], TRUE);
                                                 $partyBillingType           = trim($pmRow['party_billing_type']);
                                                $partymenuImageVal1         =  $partymenuImagesVal[1];
                                                $pmIDArr[]                  = $partymenuID; 
                                                $partymenuNameUrl           = str_replace(' ', '-', strtolower($partymenuName));
                                                $pmPageBooking              = $pgl_party_menu_booking.'/'.$chefLastNameUrl.'/'.$partymenuNameUrl.'/'.$chefUniqueID.'/'.$partymenuUniqueID;
                                                if($bookNowHrefMb == '') { $bookNowHrefMb = $pmPageBooking; } ?>

                                    <div class="col p-1" style="position: relative;">
                                        <a href="<?php echo $pmPageBooking; ?>">
                                            <img class="img-thumbnail" loading="lazy" style="height: 300px;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal1; ?>">
                                        </a>
                                        <div class="p-2" style="position: absolute; z-index: 2; left: 3%; bottom: 3%; width: 94%; height: 30%; display: flex; flex-direction: column; background: rgba(0, 0, 0, 0.4);">
                                            <a href="<?php echo $pmPageBooking; ?>">
                                                <h5 class="text-white">
                                                    <?php echo $partymenuName; ?>
                                                </h5>
                                                <?php $priceText = ($partyBillingType === 'Per Person') 
                                                    ? (int)$partymenuPerPersonStarting . ' per person' 
                                                    : (int)$partymenuMinimumSpend . ' per event'; 
                                                ?>
                                                
                                                <p class="text-white">
                                                    <?php echo '$'.$priceText; ?> 
                                                </p>
                                            </a>
                                        </div>
                                    </div>
                                    <?php } } ?>
                                </div>
                                <div class="row">
                                    <a class="btn btn-dark" href="<?php echo $bookNowHrefMb; ?>">Book Now</a>
                                </div>
                            </div>
                       
                        </div>
                         <?php } ?>
                        <!-- Custom Party Menu - End -->

                        <?php if($tcmSqlHideCount > 0) { ?>
                        <div class="chef-details">
                            <div class="chef-menus d-none d-lg-block">
                                <div class="chef-details-title">
                                    <h4>Cooking Class Options</h4>
                                </div>
                                <div class="chef-menus-list">
                                    <?php $tcmIDArr = array();
                                    $tcmSql = $mysqli->query("SELECT * FROM three_course_meal WHERE chefID='$chefID' AND tcmActive='Active' AND tcmFlag=1 ORDER BY tcmID ASC LIMIT 0,3");
                                    $tcmSqlCount = mysqli_num_rows($tcmSql);
                                        if($tcmSqlCount > 0) {
                                            while($tcmRow              = mysqli_fetch_array($tcmSql)) {
                                                $tcmIDVal              = trim($tcmRow['tcmID']);
                                                $tcmNameVal            = trim($tcmRow['tcmName']);
                                                $tcmNameValUrl         = str_replace(' ', '-', strtolower($tcmNameVal));
                                                $tcmMenuDetailsVal     = trim($tcmRow['tcmMenuDetails']);
                                                $tcmImageVal           = trim($tcmRow['tcmImage']); 
                                                $tcmPerPersonChargeVal = trim($tcmRow['tcmPerPersonCharge']); 
                                                $ckngclssBooking    =   $pgl_chef_1time_slot.'/course-menu/'.$chefLastNameUrl.'/'.$chefUniqueID.'/'.$tcmIDVal;
                                                $tcmIDArr[] = $tcmIDVal; ?>
                                     <div class="chef-menus-item">
                                        <a href="<?php echo $ckngclssBooking; ?>">
                                            <img loading="lazy" class="img-thumbnail" style="height: 300px;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $tcmImageVal; ?>">
                                        </a>
                                     </div>
                                    <?php } } ?>
                                </div>
                                <div class="collapse chef-menus mt-3" id="collapse3CMenu">
                                    <div class="chef-menus-list">
                                        <?php
                                        $tcmSql = $mysqli->query("SELECT * FROM three_course_meal WHERE chefID='$chefID' AND tcmActive='Active' AND tcmFlag=1 ORDER BY tcmID ASC");
                                        $tcmSqlCount = mysqli_num_rows($tcmSql);
                                            if($tcmSqlCount > 0) {
                                                while($tcmRow              = mysqli_fetch_array($tcmSql)) {
                                                    $tcmIDVal              = trim($tcmRow['tcmID']);
                                                    $tcmNameVal            = trim($tcmRow['tcmName']);
                                                    $tcmNameValUrl         = str_replace(' ', '-', strtolower($tcmNameVal));
                                                    $tcmMenuDetailsVal     = trim($tcmRow['tcmMenuDetails']);
                                                    $tcmImageVal           = trim($tcmRow['tcmImage']); 
                                                     $ckngclssBooking    =   $pgl_chef_1time_slot.'/course-menu/'.$chefLastNameUrl.'/'.$chefUniqueID.'/'.$tcmIDVal;
                                                    $tcmPerPersonChargeVal = trim($tcmRow['tcmPerPersonCharge']); 
                                                    if(!in_array($tcmIDVal, $tcmIDArr)) { ?>
                                        <div class="chef-menus-item">
                                        <a href="<?php echo $ckngclssBooking; ?>">
                                            <img loading="lazy" class="img-thumbnail" style="height: 300px;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $tcmImageVal; ?>">
                                        </a>
                                     </div>
                                        <?php } } } ?>
                                    </div>
                                </div>
                                <a class="btn" id="3cmtoggle" data-bs-toggle="collapse" href="#collapse3CMenu" role="button" aria-expanded="false" aria-controls="collapse3CMenu" onclick="toggle3cmText()">View all menu</a>
                            </div>
                            
                            <div class="chef-menus d-block d-lg-none">
                                <div class="chef-details-title">
                                    <h4>Cooking Class Options</h4>
                                </div>
                                <div class="ss3cm">
                                    <?php $tcmIDArr = array();
                                    $tcmSql = $mysqli->query("SELECT * FROM three_course_meal WHERE chefID='$chefID' AND tcmActive='Active' AND tcmFlag=1 ORDER BY tcmID ASC");
                                    $tcmSqlCount = mysqli_num_rows($tcmSql);
                                        if($tcmSqlCount > 0) {
                                            while($tcmRow              = mysqli_fetch_array($tcmSql)) {
                                                $tcmIDVal              = trim($tcmRow['tcmID']);
                                                $tcmNameVal            = trim($tcmRow['tcmName']);
                                                $tcmNameValUrl         = str_replace(' ', '-', strtolower($tcmNameVal));
                                                $tcmMenuDetailsVal     = trim($tcmRow['tcmMenuDetails']);
                                                $tcmImageVal           = trim($tcmRow['tcmImage']); 
                                                $tcmPerPersonChargeVal = trim($tcmRow['tcmPerPersonCharge']); 
                                                $ckngclssBooking    =   $pgl_chef_1time_slot.'/course-menu/'.$chefLastNameUrl.'/'.$chefUniqueID.'/'.$tcmIDVal;
                                                $tcmIDArr[] = $tcmIDVal; ?>
                                    
                                    <div class="col p-1" style="position: relative;">
                                        <a href="<?php echo $ckngclssBooking; ?>">
                                            <img class="img-thumbnail" loading="lazy" style="height: 300px;" title="click to see preview" src="<?php echo $urlDishImagesLink; ?>/<?php echo $tcmImageVal; ?>">
                                        </a>
                                      
                                    </div>
                                    <?php } } ?>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                        
                        <?php if($idishSqlHideCount > 0) { ?>
                        <div class="chef-details">
                            <div class="chef-menus d-none d-lg-block">
                                <div class="chef-details-title d-flex">
                                    <h4 class="me-3">Choose from Meal Prep Options <i class="fas fa-question-circle" style="cursor: help;" data-bs-toggle="modal" data-bs-target="#helperMPModal"></i></h4>
                                </div>
                                <div class="chef-menus-list">
                                    <?php
                                    $modelID = 1;
                                    $idishIDArr = array();
                                    $idishSql = $mysqli->query("SELECT * FROM individual_dish WHERE chefID='$chefID' AND idishActive='Active' AND idishFlag=1 ORDER BY idishID ASC LIMIT 0,3");
                                    $idishSqlCount = mysqli_num_rows($idishSql);
                                    if($idishSqlCount > 0) {
                                        while($idishRow = mysqli_fetch_array($idishSql)) {
                                        $idishIDVal              = trim($idishRow['idishID']);
                                        $idishNameVal              = trim($idishRow['idishName']);
                                        $idishMenuDetailsVal       = trim($idishRow['idishMenuDetails']);
                                        $idishImageVal             = trim($idishRow['idishImage']);
                                        $idishDurationVal          = trim($idishRow['idishDuration']);
                                        $idishIDArr[] = $idishIDVal;
                                    ?>
                                    <div class="chef-menus-item">
                                        <a href="<?php echo $urlDishImagesLink; ?>/<?php echo $idishImageVal; ?>" data-toggle="lightbox" data-gallery="menu-gallery" data-caption="<?php echo $idishNameVal; ?>">
                                            <img class="img-thumbnail" loading="lazy" style="height: 300px; cursor: zoom-in;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $idishImageVal; ?>">
                                        </a>
                                        <div class="p-2 h-25">
                                            <h6 class="text-white" style="font-size: large;">
                                                <?php echo $idishNameVal; ?>
                                            </h6>
                                        </div>
                                    </div>
                                    <?php } } ?>
                                </div>
                                <div class="collapse chef-menus mt-3" id="collapseIndMenu">
                                    <div class="chef-menus-list">
                                        <?php
                                            $idishSql = $mysqli->query("SELECT * FROM individual_dish WHERE chefID='$chefID' AND idishActive='Active' AND idishFlag=1");
                                            $idishSqlCount = mysqli_num_rows($idishSql);
                                            if($idishSqlCount > 0) {
                                                while($idishRow = mysqli_fetch_array($idishSql)) {
                                                $idishIDVal              = trim($idishRow['idishID']);
                                                $idishNameVal              = trim($idishRow['idishName']);
                                                $idishMenuDetailsVal       = trim($idishRow['idishMenuDetails']);
                                                $idishImageVal             = trim($idishRow['idishImage']);
                                                $idishDurationVal          = trim($idishRow['idishDuration']);
                                                if(!in_array($idishIDVal, $idishIDArr)) { ?>
                                        <div class="chef-menus-item">
                                            <a href="<?php echo $urlDishImagesLink; ?>/<?php echo $idishImageVal; ?>" data-toggle="lightbox" data-gallery="menu-gallery" data-caption="<?php echo $idishNameVal; ?>">
                                                <img class="img-thumbnail" loading="lazy" style="height: 300px; cursor: zoom-in;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $idishImageVal; ?>">
                                            </a>
                                            <div class="p-2 h-25">
                                                <h6 class="text-white" style="font-size: large;">
                                                    <?php echo $idishNameVal; ?>
                                                </h6>
                                            </div>
                                        </div>
                                        <?php } } } ?>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <a class="btn me-4" id="toggle" data-bs-toggle="collapse" href="#collapseIndMenu" role="button" aria-expanded="false" aria-controls="collapseIndMenu" onclick="toggleText()">View all menu</a>
                                    <a class="btn btn-dark" href="<?php echo $pgl_chef_idish; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" role="button">Book Now</a>
                                </div>
                            </div>
                            
                            <div class="chef-menus d-block d-lg-none">
                                <div class="chef-details-title d-flex">
                                    <h4 class="me-5">Choose from Meal Prep Options <i class="fas fa-question-circle" style="cursor: help;" data-bs-toggle="modal" data-bs-target="#helperMPModal"></i></h4>
                                </div>
                                <div class="ssid">
                                    <?php
                                    $modelID = 1;
                                    $idishIDArr = array();
                                    $idishSql = $mysqli->query("SELECT * FROM individual_dish WHERE chefID='$chefID' AND idishActive='Active' AND idishFlag=1 ORDER BY idishID ASC");
                                    $idishSqlCount = mysqli_num_rows($idishSql);
                                    if($idishSqlCount > 0) {
                                        while($idishRow = mysqli_fetch_array($idishSql)) {
                                        $idishIDVal              = trim($idishRow['idishID']);
                                        $idishNameVal              = trim($idishRow['idishName']);
                                        $idishMenuDetailsVal       = trim($idishRow['idishMenuDetails']);
                                        $idishImageVal             = trim($idishRow['idishImage']);
                                        $idishDurationVal          = trim($idishRow['idishDuration']);
                                        $idishDishCategoryVal       = trim($idishRow['idishDishCategory']);
                                        $idishIDArr[] = $idishIDVal;

                                         // $checkidishDishCat = $mysqli->query("SELECT * FROM sm_dish_category WHERE dishcategoryFlag=1 AND dishcategoryStatus=1");
                                         // $checkidishDishCatCount = mysqli_num_rows($checkidishDishCat);
                                         // if($checkidishDishCatCount == 1) {
                                    ?>
                                    <div class="col p-1" style="position: relative;">
                                        <a href="<?php echo $urlDishImagesLink; ?>/<?php echo $idishImageVal; ?>" data-toggle="lightbox" data-gallery="menu-gallery" data-caption="<?php echo $idishNameVal; ?>">
                                            <img class="img-thumbnail" loading="lazy" style="height: 300px; cursor: zoom-in;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $idishImageVal; ?>">
                                        </a>
                                        <div class="px-2 py-3" style="position: absolute; z-index: 2; left: 3%; bottom: 3%; width: 94%; display: flex; flex-direction: column; background: rgba(0, 0, 0, 0.4); height: 20%;">
                                            <h6 class="text-white">
                                                <?php echo $idishNameVal; ?>
                                            </h6>
                                        </div>
                                    </div>
                                    <?php } } 
                                    //} ?>
                                </div>
                                <div class="row">
                                     <a class="btn btn-dark" href="<?php echo $pgl_chef_idish; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" role="button">Book Now</a>
                                </div>
                            </div>
                            
                        </div>
                        <?php } ?>
                        <?php if($samplemenuSqlHideCount > 0) { ?>
                        <!-- Modal #1 -->
                        <div class="chef-details">
                            <div class="chef-menus">
                                <div class="chef-details-title">
                                    <h4>Sample Menus</h4>
                                </div>
                                <?php
                                    $samplemenuSql = $mysqli->query("SELECT * FROM sample_menu WHERE chefID='$chefID' AND samplemenuShow='Active' AND samplemenuFlag=1");
                                    $samplemenuSqlCount = mysqli_num_rows($samplemenuSql);
                                    if($samplemenuSqlCount > 0) {
                                        while($samplemenuRow  = mysqli_fetch_array($samplemenuSql)) {
                                        $samplemenuIDVal      = $samplemenuRow['samplemenuID'];
                                        $samplemenuNameVal    = $samplemenuRow['samplemenuName'];
                                        $samplemenuCategoryVal = $samplemenuRow['samplemenuCategory'];
                                        $samplemenuDetailsVal = trim($samplemenuRow['samplemenuDetails']); ?>
                                <div class="chef-menu-item">
                                    <div class="menu-item" data-bs-toggle="modal" data-bs-target="#menuModal<?php echo $samplemenuIDVal; ?>">
                                        <p>
                                            <?php echo $samplemenuNameVal; ?>
                                        </p>
                                        <i class="fas fa-arrow-right"></i>
                                    </div>
                                    <div class="modal fade" id="menuModal<?php echo $samplemenuIDVal; ?>" tabindex="-1" aria-labelledby="menuModalLabel<?php echo $samplemenuIDVal; ?>" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h1 class="modal-title fs-5" id="menuModalLabel<?php echo $samplemenuIDVal; ?>">
                                                        <?php echo $samplemenuNameVal; ?>
                                                    </h1>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <?php echo $samplemenuDetailsVal; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php } } ?>
                            </div>
                        </div>
                        <?php } ?>
                        
                        <div class="chef-details">
                            <div class="chef-rating rating-theme">
                                <div class="chef-details-title d-flex align-items-center justify-content-between gap-1">
                                    <h4>Overall Rating</h4>
                                    <div class="chef-rating-number d-flex align-items-center gap-2">
                                        <i class="fas fa-star"></i>
                                        <span>
                                            <?php echo number_format((float)$ratingPointsAvg, 1, '.', ''); ?></span>
                                    </div>
                                </div>
                                <p class="rating-summary">Based on <?php echo $ratingCheckCount; ?> verified reviews</p>
                                <ul>
                                    <li>
                                        <p>Professionalism</p>
                                        <div class="rating-track"><span style="width: <?php echo max(0, min(100, round(((float)$ratingCleanlinessAvg / 5) * 100))); ?>%;"></span></div>
                                        <span>
                                            <?php echo number_format((float)$ratingCleanlinessAvg, 1, '.', ''); ?></span>
                                    </li>
                                    <li>
                                        <p>Taste</p>
                                        <div class="rating-track"><span style="width: <?php echo max(0, min(100, round(((float)$ratingCommunicationAvg / 5) * 100))); ?>%;"></span></div>
                                        <span>
                                            <?php echo number_format((float)$ratingCommunicationAvg, 1, '.', ''); ?></span>
                                    </li>
                                    <li>
                                        <p>Quality of Service</p>
                                        <div class="rating-track"><span style="width: <?php echo max(0, min(100, round(((float)$ratingStorytellingAvg / 5) * 100))); ?>%;"></span></div>
                                        <span>
                                            <?php echo number_format((float)$ratingStorytellingAvg, 1, '.', ''); ?></span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <?php if($ratingCheckCount > 0) { ?>
                        <div class="chef-details" id="chef-reviews">
                            <div class="chef-reviews review-theme d-none d-lg-block">
                                <div class="chef-details-title d-flex flex-row gap-2">
                                    <h4>Overall review</h4>
                                    <span>(
                                        <?php echo $ratingCheckCount; ?> reviews)</span>
                                </div>
                                <div class="review-items">
                                    <!-- first 2 reviews here -->
                                    <!-- review #1 start -->
                                    <?php $ratingIDArr = array();

                                        $ratingSqlCheck  = $mysqli->query("SELECT * FROM customer_ratings WHERE chefID='$chefID' ORDER BY ratingCreatedDate DESC LIMIT 0,2");
                                        $ratingCheckCount = mysqli_num_rows($ratingSqlCheck);
                                        if($ratingCheckCount > 0) {
                                        while($ratingRow = mysqli_fetch_array($ratingSqlCheck)) {
                                             $ratingID            = $ratingRow['ratingID'];
                                             $bookingUniqueID     = $ratingRow['bookingUniqueID'];
                                             $ratingPoints        = ceil($ratingRow['ratingPoints']);
                                             $ratingCleanliness   = $ratingRow['ratingCleanliness'];
                                             $ratingCommunication = $ratingRow['ratingCommunication'];
                                             $ratingStorytelling  = $ratingRow['ratingStorytelling'];
                                             $ratingFeedback      = $ratingRow['ratingFeedback']; 
                                             $ratingCreatedDate   = $ratingRow['ratingCreatedDate']; 
                                             $ratingCreatedDate   = date_create($ratingCreatedDate); 
                                             $ratingCreatedDate   = date_format($ratingCreatedDate, 'M Y');

                                              $customerID          = $ratingRow['customerID'];
                                             if($customerID > 0) {
                                                $customerSql         = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
                                             $customerRow         = mysqli_fetch_array($customerSql);
                                             $customerUsername    = $customerRow['customerUsername'];
                                             $customerFirstName   = $customerRow['customerFirstName'];
                                             $customerLastName    = $customerRow['customerLastName'];
                                             $customerNameShow = $customerFirstName.' '.$customerLastName;
                                            }
                                            if($customerID == 0) {
                                                 $customerTitle      = $ratingRow['customerTitle']; 
                                             $customerName   = $ratingRow['customerName'];
                                              $customerNameShow = $customerName.'<br> <small>'.$customerTitle.'</small>';
                                            }

                                             $ratingIDArr[] = $ratingID;
                                    ?>
                                    <div class="review-item">
                                        <div class="review-item-title">
                                            <h5 class="mb-3">
                                                <?php echo $customerNameShow; ?> <i class="fas fa-check-circle"></i></h5>
                                            <small>
                                                <?php echo $ratingCreatedDate; ?></small>
                                        </div>
                                        <div class="review-item-title">
                                            <p><strong>Overall Rating</strong></p>
                                            <ul>
                                                <?php for($i=1; $i<=$ratingPoints; $i++) { ?>
                                                <li><i class="fas fa-star"></i></li>
                                                <?php } ?>
                                            </ul>
                                        </div>
                                        <div class="review-item-title">
                                            <small>Professionalism</small>
                                            <ul>
                                                <?php for($i=1; $i<=$ratingCleanliness; $i++) { ?>
                                                <li><i class="fas fa-star"></i></li>
                                                <?php } ?>
                                            </ul>
                                        </div>
                                        <div class="review-item-title">
                                            <small>Taste</small>
                                            <ul>
                                                <?php for($i=1; $i<=$ratingCommunication; $i++) { ?>
                                                <li><i class="fas fa-star"></i></li>
                                                <?php } ?>
                                            </ul>
                                        </div>
                                        <div class="review-item-title">
                                            <small>Quality of Service</small>
                                            <ul>
                                                <?php for($i=1; $i<=$ratingStorytelling; $i++) { ?>
                                                <li><i class="fas fa-star"></i></li>
                                                <?php } ?>
                                            </ul>
                                        </div>
                                        <div class="review-item-text">
                                            <p class="content truncate">
                                                <?php echo $ratingFeedback; ?>
                                            </p>
                                            <button class="toggleBtn" onclick="toggleLines()">...show more</button>
                                        </div>
                                    </div>
                                    <?php } } ?>
                                    <!-- review #1 end -->
                                </div>
                                <div class="collapse mt-3" id="collapseReview">
                                    <div class="review-items">
                                        <!-- Reviews from 3 and more need to be shown here -->
                                        <!-- review #1 start -->
                                        <?php
                                        $ratingSqlCheck  = $mysqli->query("SELECT * FROM customer_ratings WHERE chefID='$chefID' ORDER BY ratingCreatedDate DESC");
                                        $ratingCheckCount = mysqli_num_rows($ratingSqlCheck);
                                        if($ratingCheckCount > 0) {
                                        while($ratingRow = mysqli_fetch_array($ratingSqlCheck)) {
                                             $ratingID            = $ratingRow['ratingID'];
                                             $bookingUniqueID     = $ratingRow['bookingUniqueID'];
                                             $ratingPoints        = ceil($ratingRow['ratingPoints']);
                                             $ratingCleanliness   = $ratingRow['ratingCleanliness'];
                                             $ratingCommunication = $ratingRow['ratingCommunication'];
                                             $ratingStorytelling  = $ratingRow['ratingStorytelling'];
                                             $ratingFeedback      = $ratingRow['ratingFeedback']; 
                                             $ratingCreatedDate   = $ratingRow['ratingCreatedDate']; 
                                             $ratingCreatedDate   = date_create($ratingCreatedDate); 
                                             $ratingCreatedDate   = date_format($ratingCreatedDate, 'M Y');

                                             $customerID          = $ratingRow['customerID'];
                                             if($customerID > 0) {
                                                $customerSql         = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
                                             $customerRow         = mysqli_fetch_array($customerSql);
                                             $customerUsername    = $customerRow['customerUsername'];
                                             $customerFirstName   = $customerRow['customerFirstName'];
                                             $customerLastName    = $customerRow['customerLastName'];
                                             $customerNameShow = $customerFirstName.' '.$customerLastName;
                                            }
                                            if($customerID == 0) {
                                                 $customerTitle      = $ratingRow['customerTitle']; 
                                             $customerName   = $ratingRow['customerName'];
                                              $customerNameShow = $customerName.'<br> <small>'.$customerTitle.'</small>';
                                            }
                                             if(!in_array($ratingID,$ratingIDArr)) {
                                    ?>
                                        <div class="review-item">
                                            <div class="review-item-title">
                                                <h5 class="mb-3">
                                                    <?php echo $customerNameShow; ?> <i class="fas fa-check-circle"></i></h5>
                                                <small>
                                                    <?php echo $ratingCreatedDate; ?></small>
                                            </div>
                                            <div class="review-item-title">
                                                <p><strong>Overall Rating</strong></p>
                                                <ul>
                                                    <?php for($i=1; $i<=$ratingPoints; $i++) { ?>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <?php } ?>
                                                </ul>
                                            </div>
                                            <div class="review-item-title">
                                                <small>Professionalism</small>
                                                <ul>
                                                    <?php for($i=1; $i<=$ratingCleanliness; $i++) { ?>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <?php } ?>
                                                </ul>
                                            </div>
                                            <div class="review-item-title">
                                                <small>Taste</small>
                                                <ul>
                                                    <?php for($i=1; $i<=$ratingCommunication; $i++) { ?>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <?php } ?>
                                                </ul>
                                            </div>
                                            <div class="review-item-title">
                                                <small>Quality of Service</small>
                                                <ul>
                                                    <?php for($i=1; $i<=$ratingStorytelling; $i++) { ?>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <?php } ?>
                                                </ul>
                                            </div>
                                            <div class="review-item-text">
                                                <p class="content truncate">
                                                    <?php echo $ratingFeedback; ?>
                                                </p>
                                                <button class="toggleBtn" onclick="toggleLines()">...show more</button>
                                            </div>
                                        </div>
                                        <?php } } } ?>
                                        <!-- review #1 end -->
                                    </div>
                                </div>
                                <!--<a class="btn" data-bs-toggle="collapse" href="#collapseReview" role="button" aria-expanded="false" aria-controls="collapseReview">View all reviews</a>-->
                                <?php if($ratingCheckCount > 2) { ?>
                                <a class="btn" id="reviewtoggle" data-bs-toggle="collapse" href="#collapseReview" role="button" aria-expanded="false" aria-controls="collapseReview" onclick="toggleReviewText()">View all reviews</a>
                                <?php } ?>
                            </div>
                            
                            <div class="chef-reviews review-theme d-block d-lg-none">
                                <div class="chef-details-title d-flex flex-row gap-2">
                                    <h4>Overall review</h4>
                                    <span>(
                                        <?php echo $ratingCheckCount; ?> reviews)</span>
                                </div>
                                <div class="review-items">
                                    <!-- show only mobile devices -->
                                    <div id="carouselReview" class="carousel slide" data-bs-ride="carousel">
                                        <div class="carousel-inner">
                                            <?php
                                            $i = 0;
                                                $ratingIDArr = array();
                                                $ratingSqlCheck  = $mysqli->query("SELECT * FROM customer_ratings WHERE chefID='$chefID' ORDER BY ratingCreatedDate DESC");
                                                $ratingCheckCount = mysqli_num_rows($ratingSqlCheck);
                                                if($ratingCheckCount > 0) {
                                                while($ratingRow = mysqli_fetch_array($ratingSqlCheck)) {
                                                     $ratingID            = $ratingRow['ratingID'];
                                                     $bookingUniqueID     = $ratingRow['bookingUniqueID'];
                                                     $ratingPoints        = ceil($ratingRow['ratingPoints']);
                                                     $ratingCleanliness   = $ratingRow['ratingCleanliness'];
                                                     $ratingCommunication = $ratingRow['ratingCommunication'];
                                                     $ratingStorytelling  = $ratingRow['ratingStorytelling'];
                                                     $ratingFeedback      = $ratingRow['ratingFeedback']; 
                                                     $ratingCreatedDate   = $ratingRow['ratingCreatedDate']; 
                                                     $ratingCreatedDate   = date_create($ratingCreatedDate); 
                                                     $ratingCreatedDate   = date_format($ratingCreatedDate, 'M Y');
        
                                                      $customerID          = $ratingRow['customerID'];
                                                     if($customerID > 0) {
                                                        $customerSql         = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
                                                     $customerRow         = mysqli_fetch_array($customerSql);
                                                     $customerUsername    = $customerRow['customerUsername'];
                                                     $customerFirstName   = $customerRow['customerFirstName'];
                                                     $customerLastName    = $customerRow['customerLastName'];
                                                     $customerNameShow = $customerFirstName.' '.$customerLastName;
                                                    }
                                                    if($customerID == 0) {
                                                         $customerTitle      = $ratingRow['customerTitle']; 
                                                     $customerName   = $ratingRow['customerName'];
                                                      $customerNameShow = $customerName.'<br> <small>'.$customerTitle.'</small>';
                                                    }
        
                                                     $ratingIDArr[] = $ratingID;
                                            ?>
                                            <div class="carousel-item <?php echo ($i == 0) ? 'active' : ''; ?>">
                                                <div class="review-item">
                                                    <div class="review-item-title">
                                                        <h5 class="mb-3">
                                                            <?php echo $customerNameShow; ?> <i class="fas fa-check-circle"></i></h5>
                                                        <small>
                                                            <?php echo $ratingCreatedDate; ?></small>
                                                    </div>
                                                    <div class="review-item-title">
                                                        <p><strong>Overall Rating</strong></p>
                                                        <ul>
                                                            <?php for($i=1; $i<=$ratingPoints; $i++) { ?>
                                                            <li><i class="fas fa-star"></i></li>
                                                            <?php } ?>
                                                        </ul>
                                                    </div>
                                                    <div class="review-item-title">
                                                        <small>Professionalism</small>
                                                        <ul>
                                                            <?php for($i=1; $i<=$ratingCleanliness; $i++) { ?>
                                                            <li><i class="fas fa-star"></i></li>
                                                            <?php } ?>
                                                        </ul>
                                                    </div>
                                                    <div class="review-item-title">
                                                        <small>Taste</small>
                                                        <ul>
                                                            <?php for($i=1; $i<=$ratingCommunication; $i++) { ?>
                                                            <li><i class="fas fa-star"></i></li>
                                                            <?php } ?>
                                                        </ul>
                                                    </div>
                                                    <div class="review-item-title">
                                                        <small>Quality of Service</small>
                                                        <ul>
                                                            <?php for($i=1; $i<=$ratingStorytelling; $i++) { ?>
                                                            <li><i class="fas fa-star"></i></li>
                                                            <?php } ?>
                                                        </ul>
                                                    </div>
                                                    <div class="review-item-text">
                                                        <p class="content">
                                                            <?php echo $ratingFeedback; ?>
                                                        </p>
                                                        <!--<button class="toggleBtn" onclick="toggleLines()">...show more</button>-->
                                                    </div>
                                                </div>
                                            </div>
                                            <?php $i++; } } ?>
                                        </div>
                                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselReview" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Previous</span>
                                        </button>
                                        <button class="carousel-control-next" type="button" data-bs-target="#carouselReview" data-bs-slide="next">
                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Next</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                        
                            
                        <div class="d-block d-lg-none">
                            <div class="chef-intro order-md-2">
                                <iframe width="416" height="300" src="<?php echo $chefCookingVideo; ?>" title="Profile Video" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            </div>
                        </div>

                    </div>
                    <div class="col-xl-4">
                        
                        <?php if ($chefInterestedIn === 'Chef') { ?>
                            <div class="chef-details">
                                <div class="chef-speciality">
                                    <div class="chef-details-title">
                                        <h4>Chef's Speciality</h4>
                                    </div>
                        
                                    <?php
                                    $chefDishesSupported = $chefRow['chefDishesSupported'];
                        
                                    if ($chefDishesSupported != "") {
                                        $chefDishesSupportedArr = json_decode($chefDishesSupported, true);
                                    ?>
                                        <ul>
                                            <?php
                                            foreach ($chefDishesSupportedArr as $chefDishesSupportedArrVal) {
                                                $dishesSql = $mysqli->query(
                                                    "SELECT * FROM sm_cuisines 
                                                     WHERE cuisinesID='$chefDishesSupportedArrVal' 
                                                     AND cuisinesFlag=1"
                                                );
                                                $dishesRow  = mysqli_fetch_array($dishesSql);
                                                $dishesName = $dishesRow['cuisinesName'];
                                            ?>
                                                <li><?php echo $dishesName; ?></li>
                                            <?php } ?>
                                        </ul>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>


                        <?php
                        $chefTeamID = array();
                        $teamSql = $mysqli->query("SELECT * FROM chef_team WHERE headChefID='$chefID' AND teamRequestStatus='Accepted' AND teamFlag=1 ORDER BY teamID ASC LIMIT 0,3");
                        $teamSqlCount = mysqli_num_rows($teamSql); ?>
                        <?php if($teamSqlCount > 0) { ?>
                        <div class="chef-details" id="chef-team">
                            <div class="chef-teams">
                                <div class="chef-details-title">
                                    <h4>
                                        <?php echo $chefLastName; ?>'s Team Members</h4>
                                </div>
                                <?php if($teamSqlCount == 0) { ?> No Team Members!!!
                                <?php } ?>
                                <div>
                                    <?php
                                    if($teamSqlCount > 0) {
                                        while($teamRow      = mysqli_fetch_array($teamSql)) { 
                                         $teamIDVal   = trim($teamRow['teamID']);
                                         $teamChefID  = trim($teamRow['teamChefID']);
                                         $chefTeamSql = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$teamChefID");
                                         $chefTeamRow = mysqli_fetch_array($chefTeamSql);
                                         $chefUniqueIDTeam        = $chefTeamRow['chefUniqueID'];
                                        
                                         $chefFirstNameTeam       = $chefTeamRow['chefFirstName'];
                                         $chefFirstNameUrlTeam    = str_replace(' ', '-', strtolower($chefFirstNameTeam));
                                         $chefFirstNameUrlTeam    = clean($chefFirstNameUrlTeam);

                                         $chefProfilePhotoTeamArr = json_decode($chefTeamRow['chefProfilePhoto'], TRUE);

                                         $chefLastNameTeam       = $chefTeamRow['chefLastName'];
                                         $chefLastNameUrlTeam    = str_replace(' ', '-', strtolower($chefLastNameTeam));
                                         $chefLastNameUrlTeam    = clean($chefLastNameUrlTeam);

                                         $chefProfilePhotoTeam    = $chefProfilePhotoTeamArr[1];

                                         $teamRoleInterested    = trim($teamRow['teamRoleInterested']);
                                         $chefTeamID[] = $teamChefID;  ?>
                                    <a class="chef-team-item" target="_blank" href="<?php echo $pgl_chef_profile; ?>/<?php echo $chefLastNameUrlTeam; ?>/<?php echo $chefUniqueIDTeam; ?>">
                                        <img loading="lazy" src="<?php echo $urlChefDocumentsLink; ?>/<?php echo $chefProfilePhotoTeam; ?>" alt="<?php echo $chefLastName; ?>">
                                        <h6>
                                            <?php echo $chefLastNameTeam; ?>
                                        </h6>
                                        <span>
                                            <?php echo $teamRoleInterested; ?></span>
                                    </a>
                                    <?php } } ?>
                                </div>
                                <div class="collapse mt-3" id="collapseTeam">
                                    <?php 
                                    $teamSql = $mysqli->query("SELECT * FROM chef_team WHERE headChefID='$chefID' AND teamRequestStatus='Accepted' AND teamFlag=1 ORDER BY teamID ASC");
                                    $teamSqlCount = mysqli_num_rows($teamSql);
                                    if($teamSqlCount > 0) {
                                        while($teamRow      = mysqli_fetch_array($teamSql)) { 
                                         $teamIDVal               = trim($teamRow['teamID']);
                                         $teamChefID              = trim($teamRow['teamChefID']);
                                         $chefTeamSql             = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$teamChefID");
                                         $chefTeamRow             = mysqli_fetch_array($chefTeamSql);
                                         $chefUniqueIDTeam        = $chefTeamRow['chefUniqueID'];
                                         $chefFirstNameTeam       = $chefTeamRow['chefFirstName'];
                                         $chefFirstNameUrlTeam    = str_replace(' ', '-', strtolower($chefFirstNameTeam));
                                         $chefFirstNameUrlTeam    = clean($chefFirstNameUrlTeam);

                                         $chefLastNameTeam       = $chefTeamRow['chefLastName'];
                                         $chefLastNameUrlTeam    = str_replace(' ', '-', strtolower($chefLastNameTeam));
                                         $chefLastNameUrlTeam    = clean($chefLastNameUrlTeam);

                                         $chefProfilePhotoTeamArr = json_decode($chefTeamRow['chefProfilePhoto'], TRUE);
                                         $chefProfilePhotoTeam    = $chefProfilePhotoTeamArr[1];

                                         $teamRoleInterested      = trim($teamRow['teamRoleInterested']);
                                         if(!in_array($teamChefID, $chefTeamID)) {  ?>
                                    <a class="chef-team-item" target="_blank" href="<?php echo $pgl_chef_profile; ?>/<?php echo $chefLastNameUrlTeam; ?>/<?php echo $chefUniqueIDTeam; ?>">
                                        <img loading="lazy" src="<?php echo $urlChefDocumentsLink; ?>/<?php echo $chefProfilePhotoTeam; ?>" alt="<?php echo $chefLastNameTeam; ?>">
                                        <h6>
                                            <?php echo $chefLastNameTeam; ?>
                                        </h6>
                                        <span>
                                            <?php echo $teamRoleInterested; ?></span>
                                    </a>
                                    <?php } } } ?>
                                </div>
                                <?php if($teamSqlCount > 0) { ?>
                                <a class="btn" data-bs-toggle="collapse" href="#collapseTeam" role="button" aria-expanded="false" aria-controls="collapseTeam">View all members</a>
                                <?php } ?>
                            </div>
                        </div>
                        <?php } ?>
                        
                        <div class="chef-details" id="request">
                            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success') {?>
                            <div class="alert alert-success alert-container mb-3" role="alert">Chef has been messaged and they will respond to you in 24-48 hours !!</div>
                            <?php } ?>
                            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'failed') {?>
                            <div class="alert alert-danger alert-container mb-3" role="alert">Something went wrong. Try again!!</div>
                            <?php } ?>
                            <form class="form-login" id="form-msg-chef" name="form-msg-chef" action="<?php echo $pgl_chef_profile; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" method="POST"  onsubmit="return validation();">
                                <input type="hidden" id="chefFullName" name="chefFullName" value="<?php echo $chefFullName; ?>">
                                  <input type="hidden" id="chefLastNameUrl" name="chefLastNameUrl" value="<?php echo $chefLastNameUrl; ?>">
                                      <input type="hidden" id="chefID" name="chefID" value="<?php echo $chefID; ?>">
                                <input type="hidden" id="chefUniqueID" name="chefUniqueID" value="<?php echo $chefUniqueID; ?>">
                                <div class="form-title">
                                    <h4>
                                        Message <?php echo ($chefInterestedIn === 'Chef') ? 'Chef' : 'Party Helper'; ?>
                                    </h4>
                                    <p>Please enter below details</p>
                                </div>

                                <div class="form-input">
                                    <label for="customerName">Name <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box">
                                        <input class="input" type="text" name="customerName" id="customerName" onkeyup="enquiryFullnameErrHide()">
                                    </div>
                                      <span style='color:var(--col-secondary);' id="enquiryFullnameErr"></span>
                                </div>
                                <div class="form-input">
                                    <label for="customerEmail">Email Address <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box">
                                        <input class="input" type="email" name="customerEmail" id="customerEmail"  onkeyup="enquiryEmailErrHide()">
                                    </div>
                                 <span style='color:var(--col-secondary);' id="enquiryEmailErr"></span>
                             </div>
                                <div class="form-input">
                                    <label for="customerMobile">Cell Number <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box">
                                        <input class="input" type="text" name="customerMobile" id="customerMobile" onkeyup="enquiryPhoneErrHide()">
                                    </div>
                                 <span style='color:var(--col-secondary);' id="enquiryPhoneErr"></span>
                                </div>
                                <!-- event type/choice -->
                                 <div class="pricing-field">
                                <h4>Event Type <sup style="top: -1.25em;">*</sup></h4>
                                <div class="pricing-field-input booking-item-select">
                                    <label><input type="radio" id="eventtype1" name="enquiryType" onchange="javascript:changeChoice(this.value);document.getElementById('eventTypeErr').innerHTML = '';" value="Meal Prep"><p>Meal Prep</p></label>
                                    <label><input type="radio" id="eventtype2" name="enquiryType" onchange="javascript:changeChoice(this.value);document.getElementById('eventTypeErr').innerHTML = '';" value="Party"><p>Party</p></label>
                                </div>
                                 <span style='color:var(--col-secondary);' id="eventTypeErr"></span>
                            </div>
                            
                            <div class="pricing-field" id="mpDiv" style="display:none;">
                                <h4>Meal Prep Choice <sup style="top: -1.25em;">*</sup></h4>
                                <div class="pricing-field-input booking-item-select">
                                    <label><input type="radio" id="mealPrepChoice1" name="enquiryChoice" value="3 meals" onchange="javascript:document.getElementById('eventChoiceErr1').innerHTML = '';document.getElementById('eventChoiceErr2').innerHTML = '';"><p>3 Meals</p></label>
                                    <label><input type="radio" id="mealPrepChoice2" name="enquiryChoice" value="4 meals"onchange="javascript:document.getElementById('eventChoiceErr1').innerHTML = '';document.getElementById('eventChoiceErr2').innerHTML = '';"><p>4 Meals</p></label>
                                    <label><input type="radio" id="mealPrepChoice3" name="enquiryChoice" value="5+ meals"onchange="javascript:document.getElementById('eventChoiceErr1').innerHTML = '';document.getElementById('eventChoiceErr2').innerHTML = '';"><p>5+ Meals</p></label>
                                </div>
                                 <span style='color:var(--col-secondary);' id="eventChoiceErr1"></span>
                                <p class="mt-3" style="font-size: small;"><b><i class="fas fa-circle-info"></i> Note:</b><br>
                                <b>3 Meals:</b> Ideal for lighter prep — choose 3 lunches or 3 dinners.<br>
                                <b>4 Meals:</b> Great for weekday coverage — choose 4 lunches or 4 dinners.<br>
                                <b>5+ Meals:</b> Full flexibility — mix and match lunches, dinners, or more.<br>
                                Each meal includes a <b>protein, carb, and veggie</b>.<br>
                                Want to add <b>breakfast, snacks, or a custom number of meals</b>? Go for our <b>Custom Meal Prep</b> option!<br>
                                </p>
                            </div>
                            
                            <div class="pricing-field" id="pmDiv" style="display:none;">
                                <h4>Party Choice <sup style="top: -1.25em;">*</sup></h4>
                                <div class="pricing-field-input booking-item-select">
                                    <label><input type="radio" id="partyChoice1" name="enquiryChoice" onchange="javascript:document.getElementById('eventChoiceErr1').innerHTML = '';document.getElementById('eventChoiceErr2').innerHTML = '';" value="Buffet Style"><p>Buffet Style</p></label>
                                    <label><input type="radio" id="partyChoice2" name="enquiryChoice" onchange="javascript:document.getElementById('eventChoiceErr1').innerHTML = '';document.getElementById('eventChoiceErr2').innerHTML = '';" value="Plated Style"><p>Plated Style</p></label>
                                    <label><input type="radio" id="partyChoice3" name="enquiryChoice" onchange="javascript:document.getElementById('eventChoiceErr1').innerHTML = '';document.getElementById('eventChoiceErr2').innerHTML = '';" value="Hybrid Style"><p>Hybrid Style</p></label>
                                </div>
                                 <span style='color:var(--col-secondary);' id="eventChoiceErr2"></span>
                                 <p class="mt-3" style="font-size: small;"><b><i class="fas fa-circle-info"></i> Note:</b><br>
                                 <b>Plated Style:</b> Each course is individually plated and served to guests at the table — elegant and restaurant-style.<br>
                                 <b>Family Style:</b> Dishes are placed on the table for guests to serve themselves — casual and interactive.<br>
                                 <b>Hybrid Style:</b> A mix of both — e.g., appetizers served family-style, main course plated.</p>
                            </div>
                                                             <!-- cuisine type --> 
                            <div class="form-input">
                               <!-- Heading -->
                            <label for="cuisinetype" style="font-weight:700; font-size:18px;">Cuisine <sup style="top: -1.25em;">*</sup></label>

                           <div class="cuisine-checkbox-group">
                              <?php
                                $cuisinetypeSql = $mysqli->query("SELECT * FROM sm_cuisines WHERE cuisinesName IN ('American','Italian','Mexican','Mediterranean','Asian','French','Other') AND cuisinesFlag=1");
                                while($cuisinetypeRow = mysqli_fetch_array($cuisinetypeSql)) {
                                    $cuisinesID = $cuisinetypeRow['cuisinesID'];
                                    $cuisinesName = trim($cuisinetypeRow['cuisinesName']);
                              ?>
                              <label class="custom-checkbox"><?php echo $cuisinesName; ?>
                                <input type="checkbox" name="cuisinetype[]" value="<?php echo $cuisinesName; ?>" >
                                <span class="checkmark"></span>
                              </label>
                              <?php } ?>
                            </div>

                        </div>

                             <div class="form-input">
                                <label for="enquiryGuests">Number of Guests <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input class="input" type="number" name="enquiryGuests" id="enquiryGuests" onkeyup="enquiryGuestsErrHide()">
                                </div>
                                 <span style='color:var(--col-secondary);' id="enquiryGuestsErr"></span>
                            </div>
                                <!-- event type/choice -->
                                <div class="form-input">
                                    <label for="customerBudget">Total Budget <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box">
                                        <input class="input" type="text" name="customerBudget" id="customerBudget"  onkeyup="enquiryBudgetErrHide()">
                                    </div>
                                    <span style='color:var(--col-secondary);' id="enquiryBudgetErr"></span>
                                </div>
                                <div class="form-input">
                                    <label for="customerEventDate">Event Date <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box">
                                        <input type="text" class="input dob flatpickr-input" name="customerEventDate" id="customerEventDate" placeholder="yyyy-mm-dd" onchange="enquiryEventDateErrHide()">
                                    </div>
                                <span style='color:var(--col-secondary);' id="enquiryEventDateErr"></span>
                                </div>
                               <!-- <div class="form-input">
                                    <label for="customerPostalCode">Postal Code <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box">
                                       
                                        <select type="text" class="input form-field postalcodeSearch" id="customerPostalCode" name="customerPostalCode" onchange="enquiryPostalCodeErrHide()">
                                        <option value="" data-group="SHOW">Select</option>
                                        <?php $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1");
                                        while($postalcodeRow   = mysqli_fetch_array($postalcodeSql)) {
                                            $postalcodeIDVal   = $postalcodeRow['postalcodeID'];
                                            $postalcodeNameVal = $postalcodeRow['postalcodeName'];
                                            $postalcodeArea = $postalcodeRow['postalcodeArea'];
                                            $pccityID = $postalcodeRow['cityID']; ?>
                                        <option data-group='<?php echo $pccityID; ?>' value="<?php echo $postalcodeNameVal; ?>"><?php echo $postalcodeNameVal; ?></option>
                                      <?php } ?>
                                    </select>
                                    </div>
                                     <span style='color:var(--col-secondary);' id="enquiryPostalCodeErr"></span>
                                </div>-->
                                 <div class="form-input">
                                <label for="enquiryCity">Enter City <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input class="input" type="text" name="enquiryCity" id="enquiryCity" onkeyup="enquiryCityErrHide()">
                                </div>
                                 <span style='color:var(--col-secondary);' id="enquiryCityErr"></span>
                                 </div>
                                 <div class="form-input">
                                    <label for="customerPostalCode">Enter Postal Code <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box">
                                        <input class="input" type="number" name="customerPostalCode" id="customerPostalCode" onkeyup="enquiryPostalCodeErrHide()">
                                    </div>
                                     <span style='color:var(--col-secondary);' id="enquiryPostalCodeErr"></span>
                                </div>
                                <div class="form-input">
                                    <label for="enquiry-description">Short Description of your Requirement <sup style="top: -1.25em;">*</sup></label>
                                    <textarea class="form-control" style="border: var(--2px) solid var(--col-border); border-radius: var(--6px);" name="enquiryDetails" id="enquiryDetails" rows="3" onkeyup="enquiryDetailsErrHide()"></textarea>
                                    <span style='color:var(--col-secondary);' id="enquiryDetailsErr"></span>
                                </div>
                                <div class="form-input">
                                  <div class="single-input">
                                         <div class="g-recaptcha" id="g-recaptcha" data-sitekey="<?php echo SITE_KEY; ?>">
                                         </div>
                                     </div>
                                  <span style='color:var(--col-secondary);' id="errMsg"></span>
                                </div>
                                <div class="form-input">
                                    <button type="submit" id="enquirysubmit" name="enquirysubmit" class="btn btn-dark btn-lg">Submit</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <!---->
    </main>
    <!---->
    
    <!-- Party Menu modal start -->
    <div class="modal fade" id="helperModal" aria-labelledby="helperModalLabel">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Party Menu Info</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Please select from our curated party menus/packages.<br>These menus have been specially created by the Chef/Party Helper for a variety of occasions.</p>
                    <p>During the booking process, you'll be able to share any dietary preferences, budget considerations, or custom requests.</p>
                    <p>Once you submit your booking, the Chef/Party Helper will review the details and send you a secure payment link.<br>Your event will be confirmed once payment is received. Thank you!</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Party Menu modal end -->
    
    <!-- Customize Party Menu modal start -->
    <div class="modal fade" id="helperCPMModal" aria-labelledby="helperCPMModalLabel">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Customize Party Menu Info</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h5>Customize party menu by working with our chefs.</h5>
                    <p>Book the Chef for a custom party menu and share any dietary preferences, budget considerations, cuisine preferences, courses needed, event details or custom requests.</p>
                    <p>Once you submit your booking, the Chef will review the details & share custom menu options with you along with pricing. Once you align with the menu & pricing, Chef will send you a secure payment link. Your event will be confirmed once payment is received. Thank you!</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Party Menu modal end -->
    
    <!-- Meal Prep modal start -->
    <div class="modal fade" id="helperMPModal" aria-labelledby="helperMPModalLabel">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Meal Prep Info</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Our chefs have various packages like 3 dish combo package vs 4 dish combo package & more. </p>
                    <p>During the booking process, you'll be able to share any dietary preferences, budget considerations, or custom requests.</p>
                    <p>Once you submit your booking, the Chef will review the details and send you a secure payment link with actual payment amount.</p>
                    <p>Your event will be confirmed once payment is received. Thank you!</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Meal Prep modal end -->
    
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
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/bs5-lightbox@1.8.3/dist/index.bundle.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <script src="<?php echo $domainName; ?>/js/platesfull-app.js"></script>
    <script src="<?php echo $domainName; ?>/js/slick.min.js"></script>
    <script src='https://www.google.com/recaptcha/api.js'></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
    // Calculate today's date and the date 8 months from today
    const today = new Date();
    const eightMonthsLater = new Date();
    eightMonthsLater.setMonth(eightMonthsLater.getMonth() + 8);

    // Format dates to Y-m-d
    function formatDate(date) {
        return date.toISOString().split('T')[0]; // "YYYY-MM-DD"
    }

    $("#customerEventDate").flatpickr({
        dateFormat: "Y-m-d",
        enable: [
            {
                from: formatDate(today),
                to: formatDate(eightMonthsLater)
            }
        ],
        allowInput: true
    });

    $(document).ready(function() {
        $('.postalcodeSearch').select2();
    });
</script>

    <script>
    function toggleText() {
        var x = document.getElementById("toggle");
        if (x.innerHTML === "View all menu") {
            x.innerHTML = "Collapse menu";
        } else {
            x.innerHTML = "View all menu";
        }
    }

    function toggle3cmText() {
        var x = document.getElementById("3cmtoggle");
        if (x.innerHTML === "View all menu") {
            x.innerHTML = "Collapse menu";
        } else {
            x.innerHTML = "View all menu";
        }
    }

    function togglepmText() {
        var x = document.getElementById("pmtoggle");
        if (x.innerHTML === "View all menu") {
            x.innerHTML = "Collapse menu";
        } else {
            x.innerHTML = "View all menu";
        }
    }

    function toggleReviewText() {
        var x = document.getElementById("reviewtoggle");
        if (x.innerHTML === "View all reviews") {
            x.innerHTML = "Collapse reviews";
        } else {
            x.innerHTML = "View all reviews";
        }
    }
    </script>
    <!---->
    
    <script>
        // PM
        $(document).ready(function() {
            $('.sspm').slick({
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
        
        // Individual Dish
        $(document).ready(function() {
            $('.ssid').slick({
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
        
        // 3CM
        $(document).ready(function() {
            $('.ss3cm').slick({
              centerMode: true,
              centerPadding: '50px',
              slidesToShow: 1,
              autoplay: true,
              autoplaySpeed: 5000
            });
        });
        
        // Review
        $(document).ready(function() {
            $('.ssreview').slick({
              centerMode: true,
              centerPadding: '50px',
              slidesToShow: 1,
              autoplay: true,
              autoplaySpeed: 5000
            });
        });
    </script>

<script type="text/javascript">
function changeChoice(value) {
    document.getElementById('mpDiv').style.display = 'none';
    document.getElementById('pmDiv').style.display = 'none';
    document.getElementById('eventChoiceErr1').innerHTML = "";
    document.getElementById('eventChoiceErr2').innerHTML = "";
    const eventChoiceRadios = document.getElementsByName('enquiryChoice');
    for (let i = 0; i < eventChoiceRadios.length; i++) {
        eventChoiceRadios[i].checked = false;
    }
    if (value === "Meal Prep") {
        document.getElementById('mpDiv').style.display = 'block';
    } else if (value === "Party") {
        document.getElementById('pmDiv').style.display = 'block';
    }
}
</script>

    <script type="text/javascript">
    function enquiryFullnameErrHide() {
        document.getElementById("enquiryFullnameErr").innerHTML = "";
    }

    function enquiryEmailErrHide() {
        document.getElementById("enquiryEmailErr").innerHTML = "";
    }

    function enquiryPhoneErrHide() {
        document.getElementById("enquiryPhoneErr").innerHTML = "";
    }

    function enquiryEventDateErrHide() {
        document.getElementById("enquiryEventDateErr").innerHTML = "";
    }
    function enquiryCityErrHide() {
        document.getElementById("enquiryCityErr").innerHTML = "";
    }


    function enquiryPostalCodeErrHide() {
        document.getElementById("enquiryPostalCodeErr").innerHTML = "";
    }

function enquiryCuisineTypeErrHide() {
        document.getElementById("enquiryCuisineTypeErr").innerHTML = "";
    }
    
     function enquiryGuestsErrHide() {
        document.getElementById("enquiryGuestsErr").innerHTML = "";
    }
    
    function enquiryBudgetErrHide() {
        document.getElementById("enquiryBudgetErr").innerHTML = "";
    }

    function enquiryDetailsErrHide() {
        document.getElementById("enquiryDetailsErr").innerHTML = "";
    }
</script>

<script type="text/javascript">
  function validation() {
    const enquiryFullname   = document.getElementById('customerName').value.trim();
    const enquiryEmail      = document.getElementById('customerEmail').value.trim();
    const enquiryPhone      = document.getElementById('customerMobile').value.trim();
    const enquiryEventDate  = document.getElementById('customerEventDate').value.trim();
    const enquiryCity = document.getElementById('enquiryCity').value.trim();

    const enquiryPostalCode = document.getElementById('customerPostalCode').value.trim();
  //  const enquiryCuisineType = document.getElementById('cuisinetype').value.trim();
    const enquiryGuests     = document.getElementById('enquiryGuests').value.trim();
    const enquiryBudget     = document.getElementById('customerBudget').value.trim();
    const enquiryDetails    = document.getElementById('enquiryDetails').value.trim();

    const nameRegex  = /<script\b[^>]*>([\s\S]*?)<\/script\b[^>]*>/gm;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phoneRegex = /^[0-9]{10}$/;
    const postalCodeRegex = /^[0-9]{5}$/;
    
    if (enquiryFullname === "") {
      document.getElementById("enquiryFullnameErr").innerHTML = "Please enter your full name.";
      document.getElementById("customerName").focus();
      return false;
    }
    if(nameRegex.test(enquiryFullname)) {
        document.getElementById("enquiryFullnameErr").innerHTML = "Please enter valid full name.";
        document.getElementById("customerName").focus();
        return false;
    } 

    if (!emailRegex.test(enquiryEmail)) {
      document.getElementById("enquiryEmailErr").innerHTML = "Please enter a valid email.";
      document.getElementById("customerEmail").focus();
      return false;
    }

    if (!phoneRegex.test(enquiryPhone)) {
      document.getElementById("enquiryPhoneErr").innerHTML = "Phone number must be exactly 10 digits.";
      document.getElementById("customerMobile").focus();
      return false;
    }


     //  Validate Event type/Choice starts
    const eventTypeRadios = document.getElementsByName('enquiryType');
    let selectedEventType = '';
    for (let i = 0; i < eventTypeRadios.length; i++) {
        if (eventTypeRadios[i].checked) { selectedEventType = eventTypeRadios[i].value; break; }
    }
    if (!selectedEventType) {
        document.getElementById("eventTypeErr").innerHTML = "Please select an event type.";
        return false;
    } else {
        document.getElementById("eventTypeErr").innerHTML = "";
    }

    
    const eventChoiceRadios = document.getElementsByName('enquiryChoice');
    let selectedEventChoice = '';
    for (let i = 0; i < eventChoiceRadios.length; i++) {
        if (eventChoiceRadios[i].checked) {
            selectedEventChoice = eventChoiceRadios[i].value;
            break;
        }
    }
    if (!selectedEventChoice) {
        if (selectedEventType === "Meal Prep") {
            document.getElementById("eventChoiceErr1").innerHTML = "Please select a meal prep choice.";
        } else if (selectedEventType === "Party") {
            document.getElementById("eventChoiceErr2").innerHTML = "Please select a party choice.";
        }
        return false;
    } else {
        document.getElementById("eventChoiceErr1").innerHTML = "";
        document.getElementById("eventChoiceErr2").innerHTML = "";
    }
    // Validate Event type/Choice ends

    if (enquiryGuests === "" || isNaN(enquiryGuests) || Number(enquiryGuests) > 200) {
      document.getElementById("enquiryGuestsErr").innerHTML = "Guests must be a number less than 200.";
      document.getElementById("enquiryGuests").focus();
      return false;
    }

    if (enquiryBudget === "" || isNaN(enquiryBudget) || Number(enquiryBudget) >= 10000) {
      document.getElementById("enquiryBudgetErr").innerHTML = "Budget must be less than $10,000.";
      document.getElementById("customerBudget").focus();
      return false;
    }

    if (enquiryEventDate === "") {
      document.getElementById("enquiryEventDateErr").innerHTML = "Please select an event date.";
      document.getElementById("customerEventDate").focus();
      return false;
    }

    const selectedDate = new Date(enquiryEventDate);
    const today = new Date();
    today.setHours(0, 0, 0, 0); // ignore time

    if (selectedDate < today) {
      document.getElementById("enquiryEventDateErr").innerHTML = "Event date cannot be in the past.";
      document.getElementById("customerEventDate").focus();
      return false;
    }
    if (enquiryCity === "" ) {
      document.getElementById("enquiryCityErr").innerHTML = "Please enter a City.";
      document.getElementById("enquiryCity").focus();
      return false;
    }

  if (enquiryPostalCode === "" || !postalCodeRegex.test(enquiryPostalCode) ) {
      document.getElementById("enquiryPostalCodeErr").innerHTML = "Please enter a postal code and it should be 5 digits.";
      document.getElementById("customerPostalCode").focus();
      return false;
    }
   /* if (enquiryCuisineType === "") {
      document.getElementById("enquiryCuisineTypeErr").innerHTML = "Please select a cuisine type.";
      document.getElementById("cuisinetype").focus();
      return false;
    }*/
    
    if (enquiryDetails === "") {
      document.getElementById("enquiryDetailsErr").innerHTML = "Please provide additional details.";
      document.getElementById("enquiryDetails").focus();
      return false;
    }
    var googleResponse = document.getElementById('g-recaptcha-response').value;
    if (!googleResponse || googleResponse == '' || empty(googleResponse)) {
        document.getElementById('errMsg').innerHTML = 'Please Check Captcha...!';
        return false;
    } else if (googleResponse != '' || !empty(googleResponse)) {
        document.getElementById('errMsg').innerHTML = '';
    }

    return true; // All validations passed
  }
</script>

</body>

</html>