<?php
    include('include-config.php');
    $pageTitle = 'Admin Dashboard - Chef Profile'; 

if(isset($_GET['cuid'])){
    $chefUniqueID = $_GET['cuid']; 
    $chefSql      = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID LIKE '$chefUniqueID'");
    $chefCount    = mysqli_num_rows($chefSql);
     if($chefCount == 0) {
        header("location:adm-chef-active.php?msg=notfound"); exit;
     }
    $chefRow          = mysqli_fetch_array($chefSql);
    $chefUniqueID     = $chefRow['chefUniqueID'];
    $chefUsername     = $chefRow['chefUsername'];
    $chefPassword     = $chefRow['chefPassword'];
    $chefPasswordHash = $chefRow['chefPasswordHash'];
    $chefFirstName    = $chefRow['chefFirstName'];
    $chefLastName     = $chefRow['chefLastName'];
    $chefGender       = $chefRow['chefGender'];
    $chefEmail        = $chefRow['chefEmail'];
    $chefAltEmail     = $chefRow['chefAltEmail'];
    $chefPhone        = $chefRow['chefPhone'];
    $chefAltPhone     = $chefRow['chefAltPhone']; 
    $chefAddressline1 = $chefRow['chefAddressline1'];
    $chefAddressline2 = $chefRow['chefAddressline2'];
    $chefCityID   = trim($chefRow['chefCityID']);
    
    $citySql      =  $mysqli->query("SELECT * FROM sm_city WHERE cityID=$chefCityID");
    $cityRow      = mysqli_fetch_array($citySql);
    $chefCityName = $cityRow['cityName'];

    $chefState          = $chefRow['chefState'];
    $stateSql           = $mysqli->query("SELECT * FROM sm_state WHERE stateID='$chefState' AND stateFlag=1");
    $stateRow           = mysqli_fetch_array($stateSql); 
    $chefStateName      = $stateRow['stateName'];

    $chefAboutSummary   = $chefRow['chefAboutSummary'];
    $chefPincode        = $chefRow['chefPincode'];
    $pincodeSql         = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$chefPincode' AND postalcodeFlag=1");
    $pincodeRow         = mysqli_fetch_array($pincodeSql); 
    $chefpincodeName    = $pincodeRow['postalcodeName'];
    $postalcodeArea     = $pincodeRow['postalcodeArea']; 

    $chefCulinaryDegree = $chefRow['chefCulinaryDegree'];
    $chefExperience     = $chefRow['chefExperience'];
    $chefInterestedIn   = $chefRow['chefInterestedIn']; 

   $chefType           = $chefRow['chefType'];
   $cheftypeSql        = $mysqli->query("SELECT * FROM sm_chef_type WHERE cheftypeID='$chefType' AND cheftypeFlag=1");
   $cheftypeRow        = mysqli_fetch_array($cheftypeSql); 
   $cheftypeName       = $cheftypeRow['cheftypeName'];

   $chefDOB            = $chefRow['chefDOB'];
   $chefDOB            = date_create($chefDOB); 
   $chefDOB            = date_format($chefDOB, 'd M, Y');

   $chefNationality    = $chefRow['chefNationality'];
   $nationalitySql     = $mysqli->query("SELECT * FROM sm_nationality WHERE nationalityID='$chefNationality' AND nationalityFlag=1");
   $nationalityRow     = mysqli_fetch_array($nationalitySql); 
   $nationalityName    = $nationalityRow['nationalityName'];

   $chefLanguagesSpoken    = $chefRow['chefLanguagesSpoken'];
   $chefLanguagesSpokenAll = '';
   if($chefLanguagesSpoken != "") {
       $chefLanguagesSpokenArr = json_decode($chefLanguagesSpoken, TRUE);
       $languagesspokenName = array();
        foreach($chefLanguagesSpokenArr as $chefLanguagesSpokenArrVal) {
           $languagesspokenSql = $mysqli->query("SELECT * FROM sm_languages_spoken WHERE languagesspokenID='$chefLanguagesSpokenArrVal' AND languagesspokenFlag=1");
           $languagesspokenRow    = mysqli_fetch_array($languagesspokenSql); 
           $languagesspokenName[] = $languagesspokenRow['languagesspokenName'];
        } 
       $chefLanguagesSpokenAll = implode(",",$languagesspokenName);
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
       $chefUSPAll = implode(",",$chefUSPName);
    }

    $chefFeature    = $chefRow['chefFeature'];
   $chefFeatureAll = ''; $cheffeatureName = array();
   if($chefFeature != "") {
       $chefFeatureArr = json_decode($chefFeature, TRUE);
       $chefFeatureName = array();
        foreach($chefFeatureArr as $chefFeatureArrVal) {
           $cheffeatureSql = $mysqli->query("SELECT * FROM sm_chef_feature WHERE cheffeatureID='$chefFeatureArrVal' AND cheffeatureFlag=1");
           $cheffeatureRow    = mysqli_fetch_array($cheffeatureSql); 
           $cheffeatureName[] = $cheffeatureRow['cheffeatureName'];
        } 
       $chefFeatureAll = implode(",",$cheffeatureName);
    }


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
       $areasofexpertiseNameAll = implode(",",$areasofexpertiseName);
    }

    $chefAreasofexpertiseDetails = $chefRow['chefAreasofexpertiseDetails'];
$chefAreasofexpertiseDetailsArr = array();
if($chefAreasofexpertiseDetails  != ''){
    $chefAreasofexpertiseDetailsArr = json_decode($chefAreasofexpertiseDetails, TRUE);
}

    $chefProofImage           = $chefRow['chefProofImage'];
    $chefProofExpiryDate      = $chefRow['chefProofExpiryDate'];
    $chefWorkPermitImage      = $chefRow['chefWorkPermitImage'];
    $chefWorkPermitExpiryDate = $chefRow['chefWorkPermitExpiryDate'];
    $chefCulinaryDegreeImage  = $chefRow['chefCulinaryDegreeImage'];
    $chefAttendedPFTraining   = $chefRow['chefAttendedPFTraining'];
    $chefCookingExperience    = $chefRow['chefCookingExperience'];

   // $chefPreferredDays        = $chefRow['chefPreferredDays'];
   // $preferreddaysNameAll     = '';
   // if($chefPreferredDays != "") {
   //     $chefPreferredDaysArr = json_decode($chefPreferredDays, TRUE);
   //     $preferreddaysName = array();
   //     foreach($chefPreferredDaysArr as $chefPreferredDaysArrVal) {
   //          $preferreddaysSql  = $mysqli->query("SELECT * FROM sm_preferred_days WHERE preferreddaysID='$chefPreferredDaysArrVal' AND preferreddaysFlag=1");
   //          $preferreddaysRow  = mysqli_fetch_array($preferreddaysSql); 
   //          $preferreddaysName[] = $preferreddaysRow['preferreddaysName'];
   //      } 
   //     $preferreddaysNameAll = implode(",",$preferreddaysName);
   // }

   // $chefPreferredWorkTime             = $chefRow['chefPreferredWorkTime'];
   // $preferredtimeofworkNameAll = '';
   // if($chefPreferredWorkTime != "") {
   //     $chefPreferredWorkTimeArr = json_decode($chefPreferredWorkTime, TRUE);
   //     $preferredtimeofworkName = array();
   //      foreach($chefPreferredWorkTimeArr as $chefPreferredWorkTimeArrVal) {
   //          $preferredtimeofworkSql  = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$chefPreferredWorkTimeArrVal' AND preferredtimeofworkFlag=1");
   //          $preferredtimeofworkRow  = mysqli_fetch_array($preferredtimeofworkSql); 
   //          $preferredtimeofworkName[] = $preferredtimeofworkRow['preferredtimeofworkName'];
   //      } 
   //     $preferredtimeofworkNameAll = implode(",",$preferredtimeofworkName);
   //  }

    $eachDayTime = "";
    $chefPreferredDays    = $chefRow['chefPreferredDays'];
    $chefPreferredDaysArr = json_decode($chefPreferredDays, TRUE);
    foreach($chefPreferredDaysArr as $chefPreferredDaysArrKey=>$chefPreferredDaysArrVal) {

            $preferreddaysSql  = $mysqli->query("SELECT * FROM sm_preferred_days WHERE preferreddaysID='$chefPreferredDaysArrKey'");
            $preferreddaysRow  = mysqli_fetch_array($preferreddaysSql); 
            $preferreddaysName = $preferreddaysRow['preferreddaysName'];

            if($chefPreferredDaysArrVal == 'Not Available')  { $preferredtimeofworkName = 'Not Available'; 
                $eachDayTime .= '<b>'.$preferreddaysName.' : </b>'.$preferredtimeofworkName.'<br>';
            }

            if($chefPreferredDaysArrVal != 'Not Available')  { $timeArr = array();
                $chefPreferredDaysArrValArr = explode(",", $chefPreferredDaysArrVal);
                foreach($chefPreferredDaysArrValArr as $chefPreferredDaysArrValArrVal) {
                   $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$chefPreferredDaysArrValArrVal'");
                    $preferredtimeofworkSqlCount    = mysqli_num_rows($preferredtimeofworkSql);
                        if($preferredtimeofworkSqlCount != 0) {
                            $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
                            $timeArr[] = $preferredtimeofworkRow['preferredtimeofworkName']; 
                        }
                    }
                 $eachDayTime .= '<b>'.$preferreddaysName.' : </b>'.implode(", ", $timeArr).'<br>'; 
             }

        } 


    $chefPincodeServed  = $chefRow['chefPincodeServed'];
    $pincodeNameAll = '';
    if($chefPincodeServed != "") {
        $chefPincodeServedArr = json_decode($chefPincodeServed, TRUE);
        $pincodeName = array();
        foreach($chefPincodeServedArr as $chefPincodeServedArrVal) {
            $pincodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$chefPincodeServedArrVal' AND postalcodeFlag=1");
            $pincodeRow = mysqli_fetch_array($pincodeSql); 
            $pincodeName[] = $pincodeRow['postalcodeName'];
        } 
        $pincodeNameAll = implode("<br> ",$pincodeName);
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
       $dishesNameAll = implode(",",$dishesName);
    }

   $chefHourlyCharges                 = $chefRow['chefHourlyCharges'];
   $chefMinimumSpend  = $chefRow['chefMinimumSpend'];
   // $chefProfilePhoto               = $chefRow['chefProfilePhoto'];
   $chefProfilePhotoArr               = json_decode($chefRow['chefProfilePhoto'], TRUE);
   $chefProfilePhoto                  = $chefProfilePhotoArr[1];
   $chefBanner1                       = $chefProfilePhotoArr[2];

   $chefCookingVideo                  = $chefRow['chefCookingVideo'];
   $chefInsuranceProof                = $chefRow['chefInsuranceProof'];
   $chefInsuranceProofExpiryDate      = $chefRow['chefInsuranceProofExpiryDate'];
   $chefFoodHandlersLicenseImage      = $chefRow['chefFoodHandlersLicenseImage'];
   $chefFoodHandlersLicenseExpiryDate = $chefRow['chefFoodHandlersLicenseExpiryDate'];
   
   $chefSignupDone    = $chefRow['chefSignupDone'];
   $chefRegisterDone  = $chefRow['chefRegisterDone'];
   $chefEmailOTP      = $chefRow['chefEmailOTP'];
   $chefEmailVerified = $chefRow['chefEmailVerified'];
   $chefOtherDetails  = $chefRow['chefOtherDetails'];
   $chefAdminRemarks  = $chefRow['chefAdminRemarks'];
   $chefApprovedBy    = $chefRow['chefApprovedBy'];
   $chefActive        = $chefRow['chefActive'];
   $chefAddedBy       = $chefRow['chefAddedBy'];

   $chefCreatedDate   = $chefRow['chefCreatedDate'];
   $chefCreatedDate   = date_create($chefCreatedDate); 
   $chefCreatedDate   = date_format($chefCreatedDate, 'M Y');

   $chefModifiedDate  = $chefRow['chefModifiedDate'];

}

?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="horizontal-menu-template-no-customizer">
    
<?php include('include-header.php'); ?>

<body>

    <div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
        <div class="layout-container">

            <!-- Navbar -->
           <?php include('include-adm-navbar.php'); ?>
            <!---->

            <!-- Main Layout -->
            <main class="layout-page">
                <div class="content-wrapper">
                
                    <!-- Topbar Menu -->
                   <?php include('include-adm-sidebar.php'); ?>
                    <!---->
                
                    <!-- Admin - Chef Signup -->
                    <div class="container-xxl container-p-y">
                        <div class="row">
                            <div class="col-12">
                                <div class="card mb-4">
                                    <div class="user-profile-header-banner">
                                        <img src="<?php echo $chefDocumentsFolder; ?><?php echo $chefBanner1; ?>" alt="Banner image" class="rounded-top w-100" style="height: 250px;" />
                                    </div>
                                    <!--<a href="adm-chef-active.php"><h6 class="text-warning mt-3 ms-3">&lt;&lt; back to manage profiles</h6></a>-->
                                    <a href="javascript: history.back();"><h6 class="text-warning mt-3 ms-3">&lt;&lt; back to manage profiles</h6></a>
                                    <div class="user-profile-header d-flex flex-column align-items-center flex-sm-row text-sm-start text-center p-4">
                                        <div class="flex-shrink-0 mx-sm-0 mx-auto">
                                           <img src="<?php echo $chefDocumentsFolder; ?><?php echo $chefProfilePhoto; ?>" alt="<?php echo $chefFirstName; ?>" class="d-block rounded user-profile-img" style="width: 200px; height: 200px;" />
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-4 flex-md-row flex-column gap-4">
                                                <div class="user-profile-info">
                                                    <h2 class="fw-semibold"><?php echo $chefFirstName; ?> <?php echo $chefLastName; ?></h2>
                                                    <h6 class="mt-2 mb-4 fw-bold" style="color: var(--col-primary-light);"><?php echo $chefInterestedIn; ?></h6>
                                                    <ul class="list-inline mt-2 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-2">
                                                        <li class="list-inline-item d-flex gap-1"><i class="ti ti-map-pin"></i><?php echo $nationalityName; ?></li>
                                                        <li class="list-inline-item d-flex gap-1"><i class="ti ti-calendar"></i> Joined <?php echo $chefCreatedDate; ?></li>
                                                    </ul>
                                                </div>
                                                <!-- <a href="#" class="btn btn-primary"><i class="ti ti-edit me-2"></i>Edit Profile</a> -->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="tabs">
                                            <button class="tab-button active" onclick="openTab(event, 'tab-personal-info')">Personal Info</button>
                                            <button class="tab-button" onclick="openTab(event, 'tab-communication')">Communication</button>
                                            <button class="tab-button" onclick="openTab(event, 'tab-experience')">Experience</button>
                                            <button class="tab-button" onclick="openTab(event, 'tab-preference')">Preference</button>
                                            <button class="tab-button" onclick="openTab(event, 'tab-kyc')">KYC Documents</button>
                                        </div>
                                         <div id="tab-personal-info" class="tab-content active">
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-man"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Gender:</span>
                                                    <span><?php echo $chefGender; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-cake"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Date of Birth:</span>
                                                    <span><?php echo $chefDOB; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-flag"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Nationality:</span>
                                                    <span><?php echo $nationalityName; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-language"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Languages Spoken:</span>
                                                    <span><?php echo $chefLanguagesSpokenAll; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-message"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Summary:</span>
                                                    <span style="width: 800px;"><?php echo $chefAboutSummary; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-message"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Unique selling proposition (USP):</span>
                                                    <span style="width: 800px;"><?php echo $chefUSPAll; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-message"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Feature:</span>
                                                    <span style="width: 800px;"><?php echo $chefFeatureAll; ?></span>
                                                </li>
                                            </ul>
                                           
                                        </div>
                                        <div id="tab-communication" class="tab-content">
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <li class="d-flex align-items-center g-5 mb-3">
                                                    <i class="ti ti-mail"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">E-mail:</span>
                                                    <span><?php echo $chefEmail; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center g-5 mb-3">
                                                    <i class="ti ti-mail"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Alternate E-mail:</span>
                                                    <span><?php echo $chefAltEmail; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-phone-call"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Cell Number:</span>
                                                    <span>+1-<?php echo substr($chefPhone, 0, 3); ?>-<?php echo substr($chefPhone, 3, 3); ?>-<?php echo substr($chefPhone, -4); ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-phone-call"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Alternate Cell Number:</span>
                                                     <?php if($chefAltPhone != "") { ?>
                                                     <span>+1-<?php echo substr($chefAltPhone, 0, 3); ?>-<?php echo substr($chefAltPhone, 3, 3); ?>-<?php echo substr($chefAltPhone, -4); ?></span><?php } ?>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-map-pin"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Address Line 1:</span>
                                                    <span><?php echo $chefAddressline1; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-map-pin"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Address Line 2:</span>
                                                    <span><?php echo $chefAddressline2; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-map-pin"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">City:</span>
                                                    <span><?php echo $chefCityName; ?></span>
                                                </li>
                                                
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-map-pin"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Pincode:</span>
                                                    <span><?php echo $chefpincodeName; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-map-pin"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">State:</span>
                                                    <span><?php echo $chefStateName; ?></span>
                                                </li>
                                            </ul>
                                        </div>
                                        <div id="tab-experience" class="tab-content">
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Chef Type:</span>
                                                    <span><?php echo $cheftypeName; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-calendar-check"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Years of Experience:</span>
                                                    <span><?php echo $chefExperience; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Interested in:</span>
                                                    <span><?php echo $chefInterestedIn; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-briefcase"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Areas of Expertise:</span>
                                                    <span><?php echo $areasofexpertiseNameAll; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-certificate"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Culinary Degree:</span>
                                                    <span><?php if($chefCulinaryDegree == 'Yes') { echo 'Completed'; }
                                                    else { echo $chefCulinaryDegree; } ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-grill"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Cooking Experience:</span>
                                                    <span style="width: 800px;"><?php echo $chefCookingExperience; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-book-2"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Attended Platesfull Training:</span>
                                                    <span><?php echo $chefAttendedPFTraining;  ?></span>
                                                </li>
                                            </ul>
                                        </div>
                                        <div id="tab-preference" class="tab-content">
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Cities Served:</span>
                                                    <span><?php echo $cityNameAll;  ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Postal Codes Served:</span>
                                                    <span><?php echo $pincodeNameAll;  ?></span>
                                                </li>
                                                <li class="d-flex mb-3">
                                                    <i class="ti ti-hourglass"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">General Hourly Charges:</span>
                                                    <span>$<?php echo $chefHourlyCharges; ?></span>
                                                </li>
                                                <li class="d-flex mb-3">
                                                    <i class="ti ti-hourglass"></i>
                                                    <span class="fw-bold mx-2" style="width: 180px;">Dishes Minimum Spend:</span>
                                                    <span>$<?php echo $chefMinimumSpend; ?></span>
                                                </li>
                                                
                                                <li class="d-flex mb-3">
                                                    <i class="ti ti-glass"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Bartender:</span>
                                                    <span>from $<?php echo $chefAreasofexpertiseDetailsArr['bartenderHourlyCharges']; ?>/hour, minimum spend $<?php echo $chefAreasofexpertiseDetailsArr['bartenderMinimumSpend']; ?></span>
                                                </li>
                                                <li class="d-flex mb-3">
                                                    <i class="ti ti-salad"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Nutritionist/Dietician:</span>
                                                    <span>from $<?php echo $chefAreasofexpertiseDetailsArr['nutritionistHourlyCharges']; ?>/hour, minimum spend $<?php echo $chefAreasofexpertiseDetailsArr['nutritionistMinimumSpend']; ?></span>
                                                </li>
                                                <li class="d-flex mb-3">
                                                    <i class="ti ti-grill"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Cooking Help:</span>
                                                    <span>from $<?php echo $chefAreasofexpertiseDetailsArr['cookinghelpHourlyCharges']; ?>/hour, minimum spend $<?php echo $chefAreasofexpertiseDetailsArr['cookinghelpMinimumSpend']; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Dishes Supported:</span>
                                                    <span><?php echo $dishesNameAll;  ?></span>
                                                </li>


                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Work Preferrence::</span>
                                                    <span><?php echo $eachDayTime;  ?></span>
                                                </li>


                                                <!-- <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold mx-2">Preferred Time of Work:</span>
                                                    <span><?php echo $preferreddaysNameAll;  ?><?php echo $preferredtimeofworkNameAll;  ?></span>
                                                </li> -->
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold mx-2" style="width: 200px;">Cooking Video Link:</span>
                                                    <span><a class="text-warning" target="_blank" href="<?php echo $chefCookingVideo; ?>"><?php echo $chefCookingVideo; ?></a></span>
                                                </li>
                                            </ul>
                                        </div>

                                        <div id="tab-kyc" class="tab-content">
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold mx-2" style="width: 300px;">Driving License/Passport:</span>
                                                    <span><a class="text-warning" target="_blank" href="<?php echo $chefDocumentsFolder; ?><?php echo $chefProofImage; ?>"><?php echo $chefProofImage; ?></a></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold mx-2" style="width: 300px;">Driving License/Passport Expiry date:</span>
                                                    <span><?php echo $chefProofExpiryDate;  ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold mx-2" style="width: 300px;">Work Permit:</span>
                                                    <span><a class="text-warning" target="_blank" href="<?php echo $chefDocumentsFolder; ?><?php echo $chefWorkPermitImage; ?>"><?php echo $chefWorkPermitImage; ?></a></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold mx-2" style="width: 300px;">Work Permit Expiry date:</span>
                                                    <span><?php echo $chefWorkPermitExpiryDate;  ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold mx-2" style="width: 300px;">Liability Insurance Proof:</span>
                                                    <span><a class="text-warning" target="_blank" href="<?php echo $chefDocumentsFolder; ?><?php echo $chefInsuranceProof; ?>"><?php echo $chefInsuranceProof; ?></a></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold mx-2" style="width: 300px;">Liability Insurance Proof Expiry date:</span>
                                                    <span><?php echo $chefInsuranceProofExpiryDate; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold mx-2" style="width: 300px;">Food Handlers License:</span>
                                                    <span><a class="text-warning" target="_blank" href="<?php echo $chefDocumentsFolder; ?><?php echo $chefFoodHandlersLicenseImage; ?>"><?php echo $chefFoodHandlersLicenseImage; ?></a></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold mx-2" style="width: 300px;">Food Handlers License Expiry date:</span>
                                                    <span><?php echo $chefFoodHandlersLicenseExpiryDate; ?></span>
                                                </li>
                                            </ul>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!---->

                    <!-- Footer -->
                    <?php include('include-footer.php'); ?>
                    <!---->
                </div>
            </main>
            <!---->
        </div>
    </div>

    <?php include('include-scripts.php'); ?>

    <!-- Page JS -->
    <script src="../js/dashboard.js"></script>
    <!---->

</body>
</html>
