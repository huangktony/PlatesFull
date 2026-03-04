<?php
include('include-config.php');

if(isset($_POST['csignupsubmit'])) { 
   // echo "<pre>"; print_r($_POST); exit;
    $chefUniqueID         = substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,5);
    $chefUniqueID         = strtolower($chefUniqueID);

    $chefReferralCode     = substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,10);
    $chefReferralCode     = strtoupper($chefReferralCode);

    $chefPassword         = substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,10);
    $chefPassword         = strtoupper($chefPassword);
    
    $chefUsername         = trim($_POST['chefEmail']);
    $chefPassword         = trim($chefPassword);
    $chefPasswordHash     = password_hash($chefPassword, PASSWORD_DEFAULT); 
    $chefFirstName        = trim($_POST['chefFirstName']); 
    $chefLastName         = trim($_POST['chefLastName']);
    $chefGender           = trim($_POST['chefGender']);
    $chefEmail            = trim($_POST['chefEmail']);
    $chefAltEmail         = '';
    $chefPhone            = trim($_POST['chefPhone']);
    $chefAltPhone         = '';
    $chefAddressline1     = '';
    $chefAddressline2     = '';

    $chefCityID   = trim($_POST['chefCityID']);
    
    $citySql      =  $mysqli->query("SELECT * FROM sm_city WHERE cityID=$chefCityID");
    $cityRow      = mysqli_fetch_array($citySql);
    $chefCityName = $cityRow['cityName'];

    $chefPincode  = trim($_POST['reqEventLocation']);  //trim($_POST['chefPincode']);

    $chefState    = trim($_POST['chefState']);
    $chefCountry  = trim($_POST['chefCountry']);
    
    $chefCulinaryDegree   = trim($_POST['chefCulinaryDegree']);
    $chefExperience       = trim($_POST['chefExperience']);
    $chefInterestedIn     = trim($_POST['chefInterestedIn']);
    $chefType             = trim($_POST['chefType']);
    $chefDOB              = '0000-00-00';
    $chefNationality      = '0';
    $chefLanguagesSpoken  = '';
    $chefAreasofexpertise = json_encode($_POST['chefAreaExpertise'], TRUE);

    $chefAreasofexpertiseArr = array("bartenderHourlyCharges"=>"0" , "nutritionistHourlyCharges"=>"0" , "cookinghelpHourlyCharges"=>"0" , "bartenderMinimumSpend"=>"0" , "nutritionistMinimumSpend"=>"0" , "cookinghelpMinimumSpend"=>"0");
    $chefAreasofexpertiseDetails = json_encode($chefAreasofexpertiseArr,TRUE);

  $chefUSP                           = '';
  $chefFeature                       = '';

  $chefProofImage                    = '';
  $chefProofExpiryDate               = '0000-00-00';
  $chefWorkPermitImage               = '';
  $chefWorkPermitExpiryDate          = '0000-00-00';
  $chefCulinaryDegreeImage           = '';
  $chefAttendedPFTraining            = '';
  $chefCookingExperience             = '';
  $chefPreferredDays                 = '';
  $chefPreferredWorkTime             = '';

  $chefCityServed                    = '';
  $chefPincodeServed                 = '';
  $chefHourlyCharges                 = '0';
  $chefMinimumSpend                  = '0';
  $chefDishesSupported               = '';
  $chefProfilePhoto                  = '';
  $chefCookingVideo                  = '';
  $chefInsuranceProof                = '';
  $chefInsuranceProofExpiryDate      = '0000-00-00';
  $chefFoodHandlersLicenseImage      = '';
  $chefFoodHandlersLicenseExpiryDate = '0000-00-00';
  $chefSignupDone                    = 0; //set 1 - if mail sent by admin
  $chefRegisterDone                  = 0;
  $chefEmailOTP                      = '';
  $chefEmailVerified                 = 'No';
  $chefOtherDetails                  = '';
  $chefAdminRemarks                  = '';
  $chefApprovedBy                    = 0;
  $chefActive                        = 'Pending';
  $chefShowInWeb                     = 'Yes';
  $chefAddedBy                       = 0; 
  $chefCreatedDate                   = date('Y-m-d h:i:s');  
  $chefModifiedDate                  = date('Y-m-d h:i:s'); 
  $chefStatus                        = 1;
  $chefFlag                          = 1; 
  $chefAboutSummary = '';

    $chefSql   = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUsername LIKE '$chefUsername' AND chefFlag=1");
    $chefCount = mysqli_num_rows($chefSql); 
    if($chefCount == 1) { 
        header("Location: ".$pgl_chef_signup."/existing"); exit; 
    }  

    $chefSql = $mysqli->query("INSERT INTO ppl_chef (chefUniqueID, chefUsername, chefPassword, chefPasswordHash, chefFirstName, chefLastName, chefGender, chefEmail, chefAltEmail, chefPhone, chefAltPhone, chefAddressline1, chefAddressline2, chefCityID, chefCityName, chefPincode, chefState, chefCountry, chefCulinaryDegree, chefExperience, chefInterestedIn, chefType, chefDOB, chefNationality, chefLanguagesSpoken, chefAreasofexpertise, chefAreasofexpertiseDetails, chefUSP, chefFeature, chefProofImage, chefProofExpiryDate, chefWorkPermitImage, chefWorkPermitExpiryDate, chefCulinaryDegreeImage, chefAttendedPFTraining, chefCookingExperience, chefPreferredDays, chefPreferredWorkTime, chefCityServed, chefPincodeServed, chefHourlyCharges, chefMinimumSpend, chefDishesSupported, chefProfilePhoto, chefCookingVideo, chefInsuranceProof, chefInsuranceProofExpiryDate, chefFoodHandlersLicenseImage, chefFoodHandlersLicenseExpiryDate, chefAboutSummary, chefSignupDone, chefRegisterDone, chefEmailOTP, chefEmailVerified, chefOtherDetails, chefAdminRemarks, chefApprovedBy, chefActive, chefShowInWeb, chefAddedBy, chefCreatedDate, chefModifiedDate, chefStatus, chefFlag) VALUES ('$chefUniqueID', '$chefUsername', '$chefPassword', '$chefPasswordHash', '$chefFirstName', '$chefLastName', '$chefGender', '$chefEmail', '$chefAltEmail', '$chefPhone', '$chefAltPhone', '$chefAddressline1', '$chefAddressline2', '$chefCityID', '$chefCityName', '$chefPincode', '$chefState', '$chefCountry', '$chefCulinaryDegree', '$chefExperience', '$chefInterestedIn', '$chefType', '$chefDOB', '$chefNationality', '$chefLanguagesSpoken', '$chefAreasofexpertise', '$chefAreasofexpertiseDetails' , '$chefUSP', '$chefFeature', '$chefProofImage', '$chefProofExpiryDate', '$chefWorkPermitImage', '$chefWorkPermitExpiryDate', '$chefCulinaryDegreeImage', '$chefAttendedPFTraining', '$chefCookingExperience', '$chefPreferredDays', '$chefPreferredWorkTime', '$chefCityServed' , '$chefPincodeServed' , '$chefHourlyCharges', '$chefMinimumSpend', '$chefDishesSupported', '$chefProfilePhoto', '$chefCookingVideo', '$chefInsuranceProof', '$chefInsuranceProofExpiryDate', '$chefFoodHandlersLicenseImage', '$chefFoodHandlersLicenseExpiryDate', '$chefAboutSummary',  '$chefSignupDone', '$chefRegisterDone', '$chefEmailOTP', '$chefEmailVerified', '$chefOtherDetails', '$chefAdminRemarks', '$chefApprovedBy', '$chefActive', '$chefShowInWeb' , '$chefAddedBy', '$chefCreatedDate', '$chefModifiedDate', '$chefStatus', '$chefFlag')");
     $chefLastID =  $mysqli->insert_id;

    if($chefSql == true) {
         $chefSql = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefLastID AND chefFlag=1");
         $chefRow = mysqli_fetch_assoc($chefSql);
         $_SESSION['pf-chefDetails'] = $chefRow;

        // Login history start
        $loginhistoryIP         = $_SERVER['REMOTE_ADDR'];
        $loginhistoryDateTime   = date("Y-m-d H:i:s");
        $loginhistoryDetails    = $_SERVER['HTTP_USER_AGENT'];
        $isMob     = is_numeric(strpos(strtolower($_SERVER["HTTP_USER_AGENT"]), "mobile")); 
        $isTab     = is_numeric(strpos(strtolower($_SERVER["HTTP_USER_AGENT"]), "tablet")); 
        if($isMob){  if($isTab) {  $loginhistoryDevice  = 'Tablet'; } else { $loginhistoryDevice = 'Mobile';  } }
        else {  $loginhistoryDevice = 'Desktop'; }  
            $loginhistoryBrowser    = getBrowser();
            $loginhistoryOS         = getOS();
            $loginhistoryCustomerID = $_SESSION['pf-chefDetails']['chefID'];
            $loginhistoryAction     = 'Login';
            $loginBy                = 'Chef';
            $insertLoginHistory     = $mysqli->query("INSERT INTO history_login (loginhistoryCustomerID, loginhistoryIP, loginhistoryAction, loginhistoryDateTime, loginhistoryBrowser, loginhistoryOS, loginhistoryDevice, loginhistoryDetails, loginBy, loginhistoryFlag) VALUES ('$loginhistoryCustomerID', '$loginhistoryIP', '$loginhistoryAction', '$loginhistoryDateTime', '$loginhistoryBrowser', '$loginhistoryOS', '$loginhistoryDevice', '$loginhistoryDetails', '$loginBy', '1')");
        // Login history end

            $emailBody = "<html>
                                <head>
                                    <style>
                                        body { font-family: Arial, Helvetica, sans-serif;}
                                        .formbor { border: 3px solid #f1f1f1; font-family: Arial; }
                                        .container { padding: 20px 20px; }
                                        table {
                                            border-collapse: collapse;
                                            border-spacing: 0;
                                            width: 100%;
                                            border: 1px solid #001D4C;
                                            padding: 20px 20px 20px 20px;
                                        } 
                                        th, td { text-align: center; padding: 16px; }
                                        tr:nth-child(even) { background-color: #f2f2f2; }
                                    </style>
                                </head>
                                <body>
                                    <div class='formbor'>
                                        <div class='container' style='background-color:#f1f1f1;'>
                                            <h2 align='center'> Platesfull <br> Connecting chefs & home cooks to consumers </h2>
                                        </div>
                                        <p>Hi,</p>
                                        <p>New Chef signup done at Platesfull.com</p>
                                        <p>Below are the details.</p>
                                        <p>Username : $chefUsername</p>
                                        <p>Full Name : $chefFirstName $chefLastName</p>
                                        <p>Mobile : $chefPhone</p>
                                        <p>Created Date : $chefCreatedDate</p>
                                    </div>
                                </body>
                            </html>";
                            $from       = "Platesfull <webmaster@platesfull.com>";
                            $to         = 'info@platesfull.com';
                            $subject    = "New Chef Signup - Platesfull";
                            $headers    = "MIME-Version: 1.0" . "\r\n";
                            $headers    .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                            $headers    .= 'From: Platesfull <webmaster@platesfull.com>' . "\r\n";
                           // $headers    .= 'Cc: sainarmatha26@gmail.com' . "\r\n";
                            //mail($to, $subject, $emailBody, $headers);
                            $chefFullName = $chefFirstName;
                            include('mc-thanks-for-signing-up.php');
                            include('mc-thanks-for-signing-up-platesfull.php');


         header("Location: ".$pgl_chef_signup."/success");  exit;
    }
    if($chefSql == false) {
        header("Location: ".$pgl_chef_signup."/failed");  exit;
    }
}

$videoLinkArr = array();
$l = 1;
$linkSql = $mysqli->query("SELECT * FROM videos");
While($linkRow = mysqli_fetch_array($linkSql)) {
    $videoID        = $linkRow['videoID'];
    $videoLinkArr[$l]      = $linkRow['videoLink'];
    $l++;
}
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Chef Signup | Platesfull</title>
    <link rel="canonical" href="https://platesfull.com<?php echo $_SERVER['REQUEST_URI']; ?>" />
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success') {?>
    <meta http-equiv = "refresh" content = "15; url = <?php echo $domainName; ?>" />
    <?php } ?>

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo FAVICON; ?>">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/multi-select.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/assets/vendor/libs/bootstrap-select/bootstrap-select.css" />
     <link rel="stylesheet" href="<?php echo $domainName; ?>/css/auto-suggestion.css">
    <style>
        .btn { border : var(--2px) solid var(--col-border);}
        .btn:hover { color: var(--col-primary); background: var(--col-white); border: var(--2px) solid var(--col-primary); }
        .dropdown-menu { --bs-dropdown-link-active-bg: var(--col-bg-primary-light) ; }
        .bootstrap-select .dropdown-toggle::after { display: none; }
        .filter-option-inner-inner { font-family: var(--font-heading); font-size: var(--font-normal); font-weight: var(--font-500); }
        .bootstrap-select .dropdown-menu.inner a[aria-selected="true"] { background: var(--col-bg-primary-light) !important; }
        .light-style .bootstrap-select .dropdown-toggle { height: var(--48px); color: var(--col-text); font-family: var(--font-heading); font-size: var(--font-normal); font-weight: var(--font-500); border: var(--2px) solid var(--col-border); }
    </style>
    
<link rel="stylesheet" href="<?php echo $domainName; ?>/css/select2.min.css"/>
    <style>
        .select2-container--default .select2-selection--single { line-height: 48px; border: none; transition: 0.5s ease; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { display: none; }
        .select2-container--default .select2-selection--single .select2-selection__rendered { color: var(--col-text); }
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable { background-color: var(--col-text); color: white; }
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

        <!--Section Authentication -->
        <section class="section section-auth">
            <div class="container">
                <div class="chef-register-page">
                    <div class="adverdise-content mb-5">
                        <div class="main-video">
                            <video src="<?php echo $videoLinkArr[1]; ?>" controls muted autoplay></video>
                        </div>
                        <div class="videos">
                            <div class="video active">
                                <video src="<?php echo $videoLinkArr[1]; ?>" muted></video>
                            </div>
                            <div class="video">
                                <video src="<?php echo $videoLinkArr[2]; ?>" muted></video>
                            </div>
                            <div class="video">
                                <video src="<?php echo $videoLinkArr[3]; ?>" muted></video>
                            </div>
                            <div class="video">
                                <video src="<?php echo $videoLinkArr[4]; ?>" muted></video>
                            </div>
                        </div>
                    </div>
                    <div class="form-content">
                    
                        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'existing') {?>
                        <div class="alert alert-danger alert-container mb-3" role="alert">Email-ID already registered with us. Try again with another Email-ID !!</div>
                        <?php } ?>

                        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success') {?>
                        <!--<div class="alert alert-success alert-container mb-3" role="alert">Thank you for signing up. Kindly await for your confirmation mail from Platesfull !!</div>-->
                        <div class="col-lg-12">
                            <div class="banner-text">
                                <h2 class="mb-3">Welcome to Platesfull!!</h2>
                                <h6 class="mb-3">Thank you for signing up with us and your request is under review.</h6>
                                <p class="mb-2">Kindly await for your confirmation mail with a link to a registration form from Platesfull.</p>
                                <small>You'll be re-directed to home page in <b>15 seconds</b>...</small>
                            </div>
                        </div>
                        <?php } ?>

                        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'failed') { ?>
                        <div class="alert alert-danger alert-container mb-3" role="alert">Something went wrong. Try Again !!</div>
                        <?php } ?>

                        <?php if( (!isset($_GET['msg'])) || (isset($_GET['msg']) && $_GET['msg'] != 'success') ) {?>

                        <form class="form-chef-signup" name="form-signup" id="form-signup" action="<?php echo $pgl_chef_signup; ?>" method="POST" onsubmit="return checkPassword()">
                            
                            <div class="form-title">
                                <h1>Want to join our team!</h1>
                                <p>Please fill the below details to register</p>
                                <p class="text-end fst-italic">* all fields are mandatory</p>
                            </div>

                            <div class="row row-cols-xl-2 align-items-center">
                                <div class="form-input">
                                    <label>First Name <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box">
                                        <input class="input" type="text" id="chefFirstName" name="chefFirstName" pattern="[a-zA-Z ]*" required>
                                    </div>
                                </div>
                                <div class="form-input">
                                    <label>Last Name <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box">
                                        <input class="input" type="text" id="chefLastName" name="chefLastName" pattern="[a-zA-Z ]*" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-input">
                                <label>Gender <sup style="top: -1.25em;">*</sup></label>
                                <div class="radio-input grid-3">
                                    <label>
                                        <input type="radio" name="chefGender" id="chefGenderM" value="Male" required checked>
                                        <p>Male</p>
                                    </label>
                                    <label>
                                        <input type="radio" name="chefGender" id="chefGenderF" value="Female">
                                        <p>Female</p>
                                    </label>
                                    <label>
                                        <input type="radio" name="chefGender" id="chefGenderO" value="Other">
                                        <p>Other</p>
                                    </label>
                                </div> 
                            </div>
                            <div class="form-input">
                                <label>Email Address <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input class="input" type="text" name="chefEmail" id="chefEmail" required>
                                </div>
                                <span class="text-center text-danger text-center text-left help-block" id="chefEmailErr"></span>
                            </div>
                            <!-- <div class="row row-cols-xl-2 align-items-center">
                             -->    <div class="form-input">
                                    <label>Cell Number <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-group input-group-merge input-box">
                                        <span class="input-group-text">(+1)</span>
                                        <input type="tel" class="form-control" pattern="\d{10}" id="chefPhone" name="chefPhone" required>
                                    </div>
                                </div>
                            <!-- </div> -->

                            <div class="row row-cols-xl-2 align-items-center">

                                <div class="form-input">
                                    <label>City <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box select">
                                         <select type="text" class="input form-field"  id="chefCityID" name="chefCityID" style="appearance: none; -webkit-appearance: none; -moz-appearance: none;" required>
                                            <option value=""></option>
                                                <?php
                                                $smDBNameCity    = 'sm_city'; $smFieldPrefix = 'city';
                                                $fieldID     = $smFieldPrefix.'ID';
                                                $fieldName   = $smFieldPrefix.'Name';
                                                $fieldFlag   = $smFieldPrefix.'Flag'; 
                                                $fieldStatus = $smFieldPrefix.'Status';
                                                $a = 1;
                                                $erpsmSqlEachTable = $mysqli->query("SELECT C.*, S.statecode FROM $smDBNameCity C inner join sm_state S on (C.stateID=S.stateID) WHERE $fieldFlag=1 AND $fieldStatus=1 AND cityForSignup=1  order by cityName" );
                                                while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                    $smFieldName = $erpsmEachTableRow[$fieldName];
                                                    $smFieldID = $erpsmEachTableRow[$fieldID];
                                                       $statecode=$erpsmEachTableRow['statecode'];
                                                    $displayText = $smFieldName;
                                                            if (!empty($statecode)) {
                                                            $displayText .= " - " . $statecode;}?>  
                                            <option value="<?php echo $smFieldID; ?>"><?php echo $displayText; ?></option>
                                            <?php } ?>
                                            </select>
                                    </div>
                                </div>
                                
                                <div class="form-input">
                                    <label>Postal Code <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box select">
                                          <input type="text" class="input form-field" id="chefPincode" name="chefPincode" placeholder="Enter Postal Code" autocomplete="off"  disabled required>
                                        <div id="suggestionsBox" class="suggestions-box"></div>
                                        <!-- Suggestions will be populated here -->
                                        <input type="hidden" id="reqEventLocation" name="reqEventLocation">
                                        <!-- <select type="text" class="input form-field" id="chefPincode" name="chefPincode" style="appearance: none; -webkit-appearance: none; -moz-appearance: none;" required>
                                            <option value="" data-group="SHOW">---</option>
                                            <?php $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1");
                                            while($postalcodeRow   = mysqli_fetch_array($postalcodeSql)) {
                                                $postalcodeIDVal   = $postalcodeRow['postalcodeID'];
                                                $postalcodeNameVal = $postalcodeRow['postalcodeName'];
                                                $postalcodeArea = $postalcodeRow['postalcodeArea'];
                                                $pccityID = $postalcodeRow['cityID']; ?>
                                            <option data-group='<?php echo $pccityID; ?>' value="<?php echo $postalcodeIDVal; ?>"><?php echo $postalcodeNameVal; ?></option>
                                          <?php } ?>
                                        </select> -->
                                    </div>
                                </div>
                            </div>

                            <div class="row row-cols-xl-2 align-items-center" style="display: none;">
                                <div class="form-input">
                                <label>State <sup style="top: -1.25em;">*</sup></label> 
                                <div class="input-box select">
                                    <select type="text" class="input form-field" name="chefState" id="chefState">
                                        <!-- <option value="">Select</option> -->
                                        <?php $stateSql = $mysqli->query("SELECT * FROM sm_state WHERE stateFlag=1");
                                            while($stateRow   = mysqli_fetch_array($stateSql)) {
                                                $stateIDVal   = $stateRow['stateID'];
                                                $stateNameVal = $stateRow['stateName']; ?>
                                            <option value="<?php echo $stateIDVal; ?>" <?php if($stateIDVal == 43) { echo 'selected'; } ?>><?php echo $stateNameVal; ?></option>
                                          <?php } ?>
                                    </select>
                                </div>
                                 <span style='color:var(--col-secondary);' id="customerStateErr"></span>
                            </div>
                                <div class="form-input">
                                    <label for="country">Country <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box">
                                        <select class="input form-field fs-6" aria-label="addr-country"  id="chefCountry" name="chefCountry" >
                                            <?php $countrySql = $mysqli->query("SELECT * FROM sm_country WHERE countryFlag=1");
                                            while($countryRow   = mysqli_fetch_array($countrySql)) {
                                                $countryIDVal   = $countryRow['countryID'];
                                                $countryNameVal = $countryRow['countryName']; ?>
                                            <option value="<?php echo $countryIDVal; ?>"><?php echo $countryNameVal; ?></option>
                                          <?php } ?>
                                        </select>
                                    </div>
                                     <span style='color:var(--col-secondary);' id="customerCountryErr"></span>
                                </div>
                            </div>

                            <div class="row row-cols-xl-2 align-items-center">
                                <div class="form-input">
                                    <label>Culinary Degree <sup style="top: -1.25em;">*</sup></label>
                                    <div class="radio-input grid-2">
                                        <label>
                                            <input type="radio" name="chefCulinaryDegree" id="chefCulinaryDegree" value="Yes" checked required>
                                            <p>Yes</p>
                                        </label>
                                        <label>
                                            <input type="radio" name="chefCulinaryDegree" id="chefCulinaryDegree" value="No">
                                            <p>No</p>
                                        </label>
                                    </div>
                                </div>
                                <div class="form-input">
                                    <label>Years of Experience <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box">
                                        <input class="input" type="number" name="chefExperience" id="chefExperience" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-input">
                                <label>Interested in <sup style="top: -1.25em;">*</sup></label>
                                <div class="radio-input grid-2">
                                    <label>
                                        <input type="radio" name="chefInterestedIn" id="chefInterestedIn" value="Chef" checked required>
                                        <p data-bs-toggle="tooltip" data-bs-placement="top" title="Someone who has culinary degree/restaurant experience">Chef</p>
                                    </label>
                                    <label>
                                        <input type="radio" name="chefInterestedIn" id="chefInterestedIn" value="Party Helper">
                                        <p data-bs-toggle="tooltip" title="Someone who has home party experience">Party Helper</p>
                                    </label>
                                </div>
                            </div>
                             <div class="form-input">
                                <label>Service Type <sup style="top: -1.25em;">*</sup></label>
                                <select id="chefAreaExpertise" name="chefAreaExpertise[]" class="selectpicker w-100 input" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" title=" --- " required>
                                    <?php
                                    $smDBName = 'sm_areas_of_expertise'; $smFieldPrefix = 'areasofexpertise';
                                    $fieldID  = $smFieldPrefix.'ID';
                                    $fieldName = $smFieldPrefix.'Name';
                                    $fieldFlag = $smFieldPrefix.'Flag'; 
                                    $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1 order by areasofexpertiseName");
                                    while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                        $smFieldName = $erpsmEachTableRow[$fieldName];
                                        $smFieldID = $erpsmEachTableRow[$fieldID]; ?>  
                                    <option value="<?php echo $smFieldID; ?>"><?php echo $smFieldName; ?></option>
                                    <?php } ?>
                                </select>
                            </div> 

                            <div class="form-input">
                                <label>Service Setup <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box select">
                                    <select type="text" class="input form-field" id="chefType" name="chefType" style="appearance: none; -webkit-appearance: none; -moz-appearance: none;" required>
                                        <option value="">---</option>
                                            <?php $cheftypeSql = $mysqli->query("SELECT * FROM sm_chef_type WHERE cheftypeFlag=1");
                                            while($cheftypeRow   = mysqli_fetch_array($cheftypeSql)) {
                                                $cheftypeIDVal   = $cheftypeRow['cheftypeID'];
                                                $cheftypeNameVal = $cheftypeRow['cheftypeName']; ?>
                                            <option value="<?php echo $cheftypeIDVal; ?>"><?php echo $cheftypeNameVal; ?></option>
                                          <?php } ?>
                                    </select>
                                </div>
                            </div>
                          
                            <div class="form-checkbox">
                                <input type="checkbox" required>
                                <span>I agree to online <a href="terms.php">Terms & Condition</a>. <sup style="top: -0.6em;">*</sup></span>
                            </div>
                            
                            <div class="row row-cols-xl-2">
                                <div class="d-flex flex-column gap-2 mt-lg-0 mt-3">
                                    <label for="recaptcha"></label>
                                    <div class="g-recaptcha" id="g-recaptcha" data-sitekey="<?php echo SITE_KEY; ?>"></div>
                                    <span class="text-center text-danger text-center text-left help-block" id="errMsg"></span>
                                </div>
                            </div>
                            
                            <div class="form-input">
                                <!--<div></div>-->
                                <button type="submit" id="csignupsubmit" name="csignupsubmit" class="btn btn-dark">Signup</button>
                            </div>
                        </form>
                        <?php } ?>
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
    <script src="<?php echo $domainName; ?>/js/mulit-select.js"></script>
    <script src="<?php echo $domainName; ?>/assets/vendor/libs/bootstrap-select/bootstrap-select.js"></script>
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <script src="<?php echo $domainName; ?>/js/select2.min.js"></script>
    <!---->

        <script> 
 $(function(){
    $('#chefCityID').on('change', function(){
        var val = $(this).val();
        var sub = $('#chefPincode');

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

    });
    $('#chefCityID').trigger('change');
});
</script>

    <script type="text/javascript">
        function checkPassword() {
             var regEmail = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
             var chefEmail = document.getElementById("chefEmail").value;
             if(!regEmail.test(chefEmail)) {
                document.getElementById("chefEmailErr").innerHTML = "Invalid Email ID...!";
                document.getElementById("chefEmail").focus();
                return false;
            } 
            if(regEmail.test(chefEmail)) {
                document.getElementById("chefEmailErr").innerHTML = "";
            }

            var googleResponse = document.getElementById('g-recaptcha-response').value;
            if (!googleResponse || googleResponse == '' || empty(googleResponse)) {
                document.getElementById('errMsg').innerHTML = 'Please Check Captcha...!';
                return false;
            } else if (googleResponse != '' || !empty(googleResponse)) {
                document.getElementById('errMsg').innerHTML = '';
               // return true;
            }
        }
    </script>
    
    <script>
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    </script>


       <script>
        window.onload = function() {
            const chefCity1             = document.getElementById('chefCityID');
            const reqEventLocationInput = document.getElementById('chefPincode');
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
                        hiddenPincodeID.value = postalCode.id; // Set the hidden field with Postal Code ID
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
        
            // Enable or disable Postal Code input based on city selection
            chefCity1.addEventListener('change', function() {
                if (chefCity1.value) {
                    reqEventLocationInput.disabled = false; // Enable Postal Code input
                    reqEventLocationInput.value = ''; // Reset Postal Code value
                    suggestionsBox.innerHTML = '';
                    suggestionsBox.style.display = 'none';
                    hiddenPincodeID.value = ''; // Clear the hidden Postal Code ID field
                } else {
                    reqEventLocationInput.disabled = true; // Disable Postal Code input
                    reqEventLocationInput.value = ''; // Reset Postal Code value
                    suggestionsBox.innerHTML = '';
                    suggestionsBox.style.display = 'none';
                    hiddenPincodeID.value = ''; // Clear the hidden Postal Code ID field
                }
            });
        
            // Trigger the city change event on page load to initialize state
            chefCity1.dispatchEvent(new Event('change'));
        };
    </script>


    <script src='https://www.google.com/recaptcha/api.js'></script>
    <script src="<?php echo $domainName; ?>/js/gcaptcha.js"></script>


</body>
</html>