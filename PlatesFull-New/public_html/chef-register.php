<?php
include('include-config.php'); 

$showForm = 0;
if(isset($_GET['msg']) && ($_GET['msg'] != 'submitted') && ($_GET['msg'] != 'failed') && ($_GET['msg'] != 'invalid')) {
$chefUniqueID = $_GET['msg'];
$chefSql      = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID LIKE '$chefUniqueID' AND chefFlag=1");
$chefCount    = mysqli_num_rows($chefSql); 
if($chefCount == 0) { 
    header("Location: ".$pgl_chef_signup."/invalid"); exit;  
} 
if($chefCount == 1) { 
    $chefRow                 = mysqli_fetch_array($chefSql);  
    $chefID                  = trim($chefRow['chefID']);
    $chefUsername            = trim($chefRow['chefUsername']);
    $chefUsername            = trim($chefRow['chefEmail']); 
    $chefFirstName           = trim($chefRow['chefFirstName']);  
    $chefLastName            = trim($chefRow['chefLastName']); 
    $chefGender              = trim($chefRow['chefGender']); 
    $chefEmail               = trim($chefRow['chefEmail']); 
    $chefPhone               = trim($chefRow['chefPhone']);  
    $chefCityID              = trim($chefRow['chefCityID']);
    $chefPincode             = trim($chefRow['chefPincode']);
    $chefState               = trim($chefRow['chefState']);
    $chefCountry             = trim($chefRow['chefCountry']);

    $chefNationality         = trim($chefRow['chefNationality']);

    $chefCulinaryDegree      = trim($chefRow['chefCulinaryDegree']); 
    $chefExperience          = trim($chefRow['chefExperience']); 
    $chefInterestedIn        = trim($chefRow['chefInterestedIn']); 
    $chefType                = trim($chefRow['chefType']);
    $chefAreasofexpertise    = trim($chefRow['chefAreasofexpertise']);
    $chefAreasofexpertiseArr = json_decode($chefRow['chefAreasofexpertise']);
    $chefRegisterDone        = trim($chefRow['chefRegisterDone']);
    $chefActive              = trim($chefRow['chefActive']);

    $showForm             = 1;
    if($chefRegisterDone == 1) {
        header("Location: ".$pgl_chef_register."/submitted"); exit; 
    }
}  
} 

if(isset($_POST['regsubmit'])) {
 // echo "<pre>"; print_r($_POST); 
   //exit;

 $chefDocumentsFolder    = 'chef-documents/';
 $chefUniqueID           = trim($_POST['chefUniqueID']);
 $chefID                 = $_POST['chefID'];
 $chefUsername           = $_POST['chefUsername'];
 $chefPassword           = $_POST['chefPassword'];
 $chefPasswordHash       = $_POST['chefPasswordHash'];
 $chefFirstName          = $_POST['chefFirstName'];
 $chefLastName           = $_POST['chefLastName'];
 $chefGender             = $_POST['chefGender'];
 $chefEmail              = $_POST['chefEmail'];
 $chefAltEmail           = $_POST['chefAltEmail'];
 $chefPhone              = $_POST['chefPhone'];
 $chefAltPhone           = $_POST['chefAltPhone'];

  $chefAddressline1 = $_POST['chefAddressline1'];
  $chefAddressline1 = str_replace('"','\"',$chefAddressline1);
  $chefAddressline1 = str_replace("'","\'",$chefAddressline1);

  $chefAddressline2 = $_POST['chefAddressline2'];
  $chefAddressline2 = str_replace('"','\"',$chefAddressline2);
  $chefAddressline2 = str_replace("'","\'",$chefAddressline2);

  $chefCityID   = trim($_POST['chefCity']);

    $citySql      =  $mysqli->query("SELECT * FROM sm_city WHERE cityID=$chefCityID");
    $cityRow      = mysqli_fetch_array($citySql);
    $chefCityName = $cityRow['cityName'];

  $chefState            = $_POST['chefState'];
 $chefPincode            = $_POST['chefPincode'];
 $chefCulinaryDegree     = $_POST['chefCulinaryDegree'];
 $chefExperience         = $_POST['chefExperience'];
 $chefInterestedIn       = $_POST['chefInterestedIn'];  
 $chefType               = $_POST['chefType'];
 $chefDOB                = $_POST['chefDOB'];
 $chefDOB                = date_create($chefDOB); 
 $chefDOB                = date_format($chefDOB, 'Y-m-d');
 $chefNationality        = $_POST['chefNationality'];
 $chefLanguagesSpokenArr = $_POST['chefLanguagesSpoken']; 

$chefLanguagesSpoken = '';
if(isset($_POST['chefLanguagesSpoken'])) {
    $chefLanguagesSpokenArr    = $_POST['chefLanguagesSpoken']; 
    $chefLanguagesSpoken       = json_encode($chefLanguagesSpokenArr, TRUE); 
}

$chefAreasofexpertise = '';
if(isset($_POST['chefAreasofexpertise'])) {
    $chefAreasofexpertiseArr = $_POST['chefAreasofexpertise']; 
    $chefAreasofexpertise    = json_encode($chefAreasofexpertiseArr, TRUE); 
}

    $chefAboutSummary   = $_POST['chefAboutSummary'];
    $chefAboutSummary   = str_replace('"','\"',$chefAboutSummary);
    $chefAboutSummary   = str_replace("'","\'",$chefAboutSummary);

if(isset($_FILES["chefProofImage"]["name"]) && $_FILES["chefProofImage"]["name"] != "") {
 $chefProofImageEpx                 = explode(".", $_FILES["chefProofImage"]["name"]);
 $chefProofImage                    = 'proof-'.$chefID.'-'.rand('1000','9999').'.'.end($chefProofImageEpx);
 move_uploaded_file($_FILES["chefProofImage"]["tmp_name"], $chefDocumentsFolder . $chefProofImage);  
}
 $chefProofExpiryDate               = $_POST['chefProofExpiryDate'];
 $chefProofExpiryDate               = date_create($chefProofExpiryDate); 
 $chefProofExpiryDate               = date_format($chefProofExpiryDate, 'Y-m-d');

if(isset($_FILES["chefWorkPermitImage"]["name"]) && $_FILES["chefWorkPermitImage"]["name"] != "") {
 $chefWorkPermitImageEpx            = explode(".", $_FILES["chefWorkPermitImage"]["name"]);
 $chefWorkPermitImage               = 'workpermit-'.$chefID.'-'.rand('1000','9999').'.'.end($chefWorkPermitImageEpx);
 move_uploaded_file($_FILES["chefWorkPermitImage"]["tmp_name"], $chefDocumentsFolder . $chefWorkPermitImage); 
}

 $chefWorkPermitExpiryDate          = $_POST['chefWorkPermitExpiryDate'];
 $chefWorkPermitExpiryDate          = date_create($chefWorkPermitExpiryDate); 
 $chefWorkPermitExpiryDate          = date_format($chefWorkPermitExpiryDate, 'Y-m-d');

if(isset($_FILES["chefCulinaryDegreeImage"]["name"]) && $_FILES["chefCulinaryDegreeImage"]["name"] != "") {
 $chefCulinaryDegreeImageEpx        = explode(".", $_FILES["chefCulinaryDegreeImage"]["name"]);
 $chefCulinaryDegreeImage           = 'culinarydegree-'.$chefID.'-'.rand('1000','9999').'.'.end($chefCulinaryDegreeImageEpx);
 move_uploaded_file($_FILES["chefCulinaryDegreeImage"]["tmp_name"], $chefDocumentsFolder . $chefCulinaryDegreeImage);
}

 $chefAttendedPFTraining            = $_POST['chefAttendedPFTraining'];
 $chefCookingExperience             = $_POST['chefCookingExperience'];
 $chefCookingExperience             = str_replace('"','\"',$chefCookingExperience);
 $chefCookingExperience             = str_replace("'","\'",$chefCookingExperience);

// $chefPreferredDays = '';
// if(isset($_POST['chefPreferredDays'])) {
//     $chefPreferredDaysArr    = $_POST['chefPreferredDays']; 
//     $chefPreferredDays = json_encode($chefPreferredDaysArr, TRUE); 
// }

// $chefPreferredWorkTime = '';
// if(isset($_POST['chefPreferredWorkTime'])) {
//     $chefPreferredWorkTimeArr    = $_POST['chefPreferredWorkTime'];
//     $chefPreferredWorkTime       = json_encode($chefPreferredWorkTimeArr, TRUE); 
// }
$chefPreferredDaysArr = array();

if(isset($_POST['chefPreferredDays1'])) { $cpd1 = implode(',',$_POST['chefPreferredDays1']); }
if(!isset($_POST['chefPreferredDays1'])) { $cpd1 = 'Not Available';  }
$chefPreferredDaysArr[1] = $cpd1;

if(isset($_POST['chefPreferredDays2'])) { $cpd2 = implode(',',$_POST['chefPreferredDays2']); }
if(!isset($_POST['chefPreferredDays2'])) { $cpd2 = 'Not Available';  }
$chefPreferredDaysArr[2] = $cpd2;

if(isset($_POST['chefPreferredDays3'])) { $cpd3 = implode(',',$_POST['chefPreferredDays3']); }
if(!isset($_POST['chefPreferredDays3'])) { $cpd3 = 'Not Available'; }
$chefPreferredDaysArr[3] = $cpd3;

if(isset($_POST['chefPreferredDays4'])) { $cpd4 = implode(',',$_POST['chefPreferredDays4']);  }
if(!isset($_POST['chefPreferredDays4'])) { $cpd4 = 'Not Available';  }
$chefPreferredDaysArr[4] = $cpd4;

if(isset($_POST['chefPreferredDays5'])) { $cpd5 = implode(',',$_POST['chefPreferredDays5']);  }
if(!isset($_POST['chefPreferredDays5'])) { $cpd5 = 'Not Available'; }
$chefPreferredDaysArr[5] = $cpd5;

if(isset($_POST['chefPreferredDays6'])) { $cpd6 = implode(',',$_POST['chefPreferredDays6']); }
if(!isset($_POST['chefPreferredDays6'])) { $cpd6 = 'Not Available'; }
$chefPreferredDaysArr[6] = $cpd6;

if(isset($_POST['chefPreferredDays7'])) { $cpd7 = implode(',',$_POST['chefPreferredDays7']); }
if(!isset($_POST['chefPreferredDays7'])) { $cpd7 = 'Not Available'; }
$chefPreferredDaysArr[7] = $cpd7; 

$chefPreferredDays = json_encode($chefPreferredDaysArr,TRUE);
$chefPreferredWorkTime = json_encode($chefPreferredDaysArr,TRUE);
 
$chefPincodeServed     = '';
$chefHourlyCharges     = $_POST['chefHourlyCharges'];

$chefDishesSupported = '';
if(isset($_POST['chefDishesSupported'])) {
    $chefDishesSupportedArr      = $_POST['chefDishesSupported'];
    $chefDishesSupported         = json_encode($chefDishesSupportedArr, TRUE); 
}

$chefProfilePhoto = '';
if(isset($_FILES["chefProfilePhoto"]["name"]) && $_FILES["chefProfilePhoto"]["name"] != "") {
 $chefProfilePhotoEpx               = explode(".", $_FILES["chefProfilePhoto"]["name"]);
 $chefProfilePhoto                  = 'profilephoto-'.$chefID.'-'.rand('1000','9999').'.'.end($chefProfilePhotoEpx);
 move_uploaded_file($_FILES["chefProfilePhoto"]["tmp_name"], $chefDocumentsFolder . $chefProfilePhoto);
 $chefProfilePhotoArr = array("1" => "$chefProfilePhoto" , "2" => "no-img-banner.jpg" , "3" => "", "4" => "");
 $chefProfilePhoto = json_encode($chefProfilePhotoArr, TRUE);
}


$chefCookingVideo      = $_POST['chefCookingVideo'];
// if(isset($_FILES["chefCookingVideo"]["name"]) && $_FILES["chefCookingVideo"]["name"] != "") {
//  $chefCookingVideoEpx               = explode(".", $_FILES["chefCookingVideo"]["name"]);
//  $chefCookingVideo                  = 'cookingvideo-'.$chefID.'-'.rand('1000','9999').'.'.end($chefCookingVideoEpx);
//  move_uploaded_file($_FILES["chefCookingVideo"]["tmp_name"], $chefDocumentsFolder . $chefCookingVideo);
// }

if(isset($_FILES["chefInsuranceProof"]["name"]) && $_FILES["chefInsuranceProof"]["name"] != "") {
 $chefInsuranceProofEpx             = explode(".", $_FILES["chefInsuranceProof"]["name"]);
 $chefInsuranceProof                = 'insurance-'.$chefID.'-'.rand('1000','9999').'.'.end($chefInsuranceProofEpx);
 move_uploaded_file($_FILES["chefInsuranceProof"]["tmp_name"], $chefDocumentsFolder . $chefInsuranceProof);
}

 $chefInsuranceProofExpiryDate      = $_POST['chefInsuranceProofExpiryDate'];
 $chefInsuranceProofExpiryDate      = date_create($chefInsuranceProofExpiryDate); 
 $chefInsuranceProofExpiryDate      = date_format($chefInsuranceProofExpiryDate, 'Y-m-d');

if(isset($_FILES["chefFoodHandlersLicenseImage"]["name"]) && $_FILES["chefFoodHandlersLicenseImage"]["name"] != "") {
 $chefFoodHandlersLicenseImageEpx   = explode(".", $_FILES["chefFoodHandlersLicenseImage"]["name"]);
 $chefFoodHandlersLicenseImage      = 'foodhandlerslicense-'.$chefID.'-'.rand('1000','9999').'.'.end($chefFoodHandlersLicenseImageEpx);
 move_uploaded_file($_FILES["chefFoodHandlersLicenseImage"]["tmp_name"], $chefDocumentsFolder . $chefFoodHandlersLicenseImage);
}

 $chefFoodHandlersLicenseExpiryDate = $_POST['chefFoodHandlersLicenseExpiryDate'];
 $chefFoodHandlersLicenseExpiryDate = date_create($chefFoodHandlersLicenseExpiryDate); 
 $chefFoodHandlersLicenseExpiryDate = date_format($chefFoodHandlersLicenseExpiryDate, 'Y-m-d');

$chefRegisterDone = 1;

$availabilityModifiedDate = date('Y-m-d h:i:s'); 
$availabilityUpdate = $mysqli->query("INSERT INTO chef_availability (chefID, availabilitySunday, availabilityMonday, availabilityTuesday, availabilityWednesday, availabilityThursday, availabilityFriday, availabilitySaturday, availabilityDetails, availabilityUpdatedIn, availabilityModifiedDate, availabilityFlag) VALUES ('$chefID', '$cpd1', '$cpd2', '$cpd3', '$cpd4', '$cpd5', '$cpd6', '$cpd7', '$chefPreferredDays', 'chef-register', '$availabilityModifiedDate', '1')");

$updateChef = $mysqli->query("UPDATE ppl_chef SET chefFirstName='$chefFirstName' , chefLastName='$chefLastName' , chefGender='$chefGender' , chefAltEmail='$chefAltEmail' , chefPhone='$chefPhone' , chefAltPhone='$chefAltPhone' , chefAddressline1='$chefAddressline1' , chefAddressline2='$chefAddressline2', chefCityID='$chefCityID', chefCityName='$chefCityName', chefPincode='$chefPincode' , chefState='$chefState', chefDOB='$chefDOB' , chefNationality='$chefNationality' , chefLanguagesSpoken='$chefLanguagesSpoken' , chefAreasofexpertise='$chefAreasofexpertise' , chefAboutSummary='$chefAboutSummary', chefProofImage='$chefProofImage' , chefProofExpiryDate='$chefProofExpiryDate' , chefWorkPermitImage='$chefWorkPermitImage' , chefWorkPermitExpiryDate='$chefWorkPermitExpiryDate' , chefCulinaryDegreeImage='$chefCulinaryDegreeImage' , chefAttendedPFTraining='$chefAttendedPFTraining' , chefCookingExperience='$chefCookingExperience' , chefPreferredDays='$chefPreferredDays' , chefPreferredWorkTime='$chefPreferredWorkTime' , chefHourlyCharges='$chefHourlyCharges' , chefDishesSupported='$chefDishesSupported' , chefProfilePhoto='$chefProfilePhoto' , chefCookingVideo='$chefCookingVideo' , chefInsuranceProof='$chefInsuranceProof' , chefInsuranceProofExpiryDate='$chefInsuranceProofExpiryDate' , chefFoodHandlersLicenseImage='$chefFoodHandlersLicenseImage' , chefFoodHandlersLicenseExpiryDate='$chefFoodHandlersLicenseExpiryDate' , chefRegisterDone='1' WHERE chefUniqueID='$chefUniqueID'");



    if($updateChef == true) {
        $chefFullName = $chefFirstName.' '.$chefLastName;
        include('mc-thanks-for-regsitering-with-platesfull.php');
        header("Location: ".$pgl_chef_register."/submitted"); exit; 
    }
    if($updateChef == false) {
            header("Location: ".$pgl_chef_register."/failed"); exit; 
    }

}
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Chef Registration | Platesfull</title>
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'submitted') {?>
    <meta http-equiv = "refresh" content = "15; url = <?php echo $domainName; ?>" />
    <?php } ?>
    
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo FAVICON; ?>">
    
    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/multi-select.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/assets/vendor/libs/bootstrap-select/bootstrap-select.css" />
    <script src="https://cdn.tiny.cloud/1/6lmtyequatk8fxj4fbm86qas30gejl9tdo41ul1th0wudagn/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
    
    <style>
        .chef-registration-form .btn { margin-top: 0; }
        .btn { border : var(--2px) solid var(--col-border);}
        .btn:hover { color: var(--col-primary); background: var(--col-white); border: var(--2px) solid var(--col-primary); }
        .dropdown-menu { --bs-dropdown-link-active-bg: var(--col-bg-primary-light) ; }
        .bootstrap-select .dropdown-toggle::after { display: none; }
        .filter-option-inner-inner { font-family: var(--font-heading); font-size: var(--font-normal); font-weight: var(--font-500); }
        .bootstrap-select .dropdown-menu.inner a[aria-selected="true"] { background: var(--col-bg-primary-light) !important; }
        .light-style .bootstrap-select .dropdown-toggle { height: var(--48px); color: var(--col-text); font-family: var(--font-heading); font-size: var(--font-normal); font-weight: var(--font-500); border: var(--2px) solid var(--col-border); }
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

    <!--Section Chef Registration -->
    <section class="section section-chef-Register">
        <div class="container">
            <div class="row">
                <div class="col-xl-10 m-auto">

                <?php if (isset($_GET['msg']) && $_GET['msg'] == 'submitted') {?>
                <!--<div class="alert alert-warning alert-container mb-3" role="alert"> Your Registration details submitted successfully!! </div>-->
                <div class="banner-text">
                    <h2 class="mb-3">Your Registration details submitted successfully!!</h2>
                    <h6 class="mb-3">Thank you for registering with us.</h6>
                    <p class="mb-2">Be patient as Platesfull will process your registration details and intimate the approval status to your registered email id.</p>
                    <small>You'll be re-directed to home page in <b>15 seconds</b>...</small>
                </div>
                <?php } ?>

                <?php if(isset($_GET['msg']) && $_GET['msg'] == 'failed') {?>
                <div class="alert alert-danger alert-container mb-3" role="alert">Something went wrong. Try Again !  </div>
                <?php } ?>

                    
                    <?php if($showForm == 1) { ?>
                    <form class="chef-registration-form" id="chef-registration-form" name="chef-registration-form" action="<?php echo $pgl_chef_register; ?>" method="POST" enctype="multipart/form-data" onsubmit="return registerValidation()">
                        <input type="hidden" name="chefUniqueID" id="chefUniqueID" value="<?php echo $chefUniqueID; ?>">
                         <input type="hidden" name="chefID" id="chefID" value="<?php echo $chefID; ?>">
                          <input type="hidden" name="chefUsername" id="chefUsername" value="<?php echo $chefUsername; ?>">
                        <div class="mb-5">
                            <h1>Chef Registration Form</h1>
                            <p class="text-end fst-italic">* marked fields are mandatory</p>
                        </div>
                        <div class="row row-cols-xl-2 align-items-center">
                            <div class="form-input">
                                <label>First Name <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box"> 
                                    <input type="text" class="input" name="chefFirstName" id="chefFirstName" pattern="[a-zA-Z ]*" value="<?php echo $chefFirstName; ?>" onkeyup="chefFirstNameErrHide()" required>
                                </div> 
                                <span style='color:var(--col-secondary);' id="chefFirstNameErr"></span>
                            </div>
                            <div class="form-input">
                                <label>Last Name <sup style="top: -1.25em;">*</sup></label> 
                                <div class="input-box">
                                    <input type="text" class="input" name="chefLastName" id="chefLastName" pattern="[a-zA-Z ]*" value="<?php echo $chefLastName; ?>" onkeyup="chefLastNameErrHide()">
                                </div>
                                <span style='color:var(--col-secondary);' id="chefLastNameErr"></span>
                            </div>
                        </div>
                        <div class="row row-cols-xl-2 align-items-center">
                            <div class="form-input">
                                <label>Email Address <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input type="email" class="input" name="chefEmail" id="chefEmail" value="<?php echo $chefEmail; ?>" style="background: var(--col-bg-light); cursor: not-allowed;" readonly>
                                </div>
                            </div>
                            <div class="form-input">
                                <label>Secondary Email Address</label>
                                <div class="input-box">
                                    <input type="email" class="input" name="chefAltEmail" id="chefAltEmail" onkeyup="chefAltEmailErrHide()" placeholder="ex: yourid@domainname.com">
                                </div>
                                <span style='color:var(--col-secondary);' id="chefAltEmailErr"></span>
                            </div>
                        </div>
                        <div class="row row-cols-xl-2 align-items-center">
                            <div class="form-input">
                                <label>Cell Number <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-group input-group-merge input-box">
                                     <span class="input-group-text">(+1)</span>
                                    <input type="tel" class="form-control" name="chefPhone" id="chefPhone" value="<?php echo $chefPhone; ?>" onkeyup="chefPhoneErrHide()" placeholder="ex; xxx-xxx-xxxx">
                                </div>
                                 <span style='color:var(--col-secondary);' id="chefPhoneErr"></span>
                            </div>
                            <div class="form-input">
                                <label>Secondary Cell Number</label>
                                <div class="input-group input-group-merge input-box">
                                     <span class="input-group-text">(+1)</span>
                                    <input type="tel" class="form-control" name="chefAltPhone" id="chefAltPhone" onkeyup="chefAltPhoneErrHide()" placeholder="ex: xxx-xxx-xxxx">
                                </div>
                                <span style='color:var(--col-secondary);' id="chefAltPhoneErr"></span>
                            </div>
                        </div>
                        <div class="row row-cols-xl-2 align-items-center">
                            <div class="form-input">
                                <label>Gender <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box select">
                                    <select type="text" class="input" id="chefGender" name="chefGender" style="appearance: none; -webkit-appearance: none; -moz-appearance: none;" readonly>
                                       <option value="Male" <?php if($chefGender == 'Male') { echo 'selected'; } ?>>Male</option>
                                       <option value="Female" <?php if($chefGender == 'Female') { echo 'selected'; } ?>>Female</option>
                                       <option value="Other" <?php if($chefGender == 'Other') { echo 'selected'; } ?>>Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-input">
                                <label>Date of Birth <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input type="text" class="input dob flatpickr-input" name="chefDOB" id="chefDOB" onchange="chefDOBErrHide()" placeholder="yyyy-mm-dd" >
                                </div>
                                <span style='color:var(--col-secondary);' id="chefDOBErr"></span>
                            </div>
                        </div>
                        <div class="row row-cols-xl-2 align-items-center">
                            <div class="form-input">
                                <label>Address Line 1 <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input type="text" class="input" name="chefAddressline1" id="chefAddressline1" onkeyup="chefAddressline1ErrHide()" placeholder="Ex: Apartment Name & Unit No" >
                                </div>
                                <span style='color:var(--col-secondary);' id="chefAddressline1Err"></span>
                            </div>

                            <div class="form-input">
                                <label>Address Line 2</label>
                                <div class="input-box">
                                    <input type="text" class="input" name="chefAddressline2" id="chefAddressline2" onkeyup="chefAddressline2ErrHide()" placeholder="">
                                </div>
                                <span style='color:var(--col-secondary);' id="chefAddressline2Err"></span>
                            </div>
                        </div>
                        <div class="row row-cols-xl-2 align-items-center">
                            <div class="form-input">
                                <label>City <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box"> 
                                    <!-- <input type="text" class="input" name="chefCity" id="chefCity" onkeyup="chefCityErrHide()" > -->
                                    <select type="text" class="input form-field"  id="chefCity" name="chefCity" style="appearance: none; -webkit-appearance: none; -moz-appearance: none;" onchange="chefCityErrHide()"/>
                                        <option value=""></option>
                                            <?php
                                            $smDBNameCity    = 'sm_city'; $smFieldPrefix = 'city';
                                            $fieldID     = $smFieldPrefix.'ID';
                                            $fieldName   = $smFieldPrefix.'Name';
                                            $fieldFlag   = $smFieldPrefix.'Flag'; 
                                            $fieldStatus = $smFieldPrefix.'Status';
                                            $a = 1;
                                            $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBNameCity WHERE $fieldFlag=1 AND $fieldStatus=1 AND cityForSignup=1");
                                            while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                $smFieldName = $erpsmEachTableRow[$fieldName];
                                                $smFieldID = $erpsmEachTableRow[$fieldID];?>  
                                        <option value="<?php echo $smFieldID; ?>" <?php if($smFieldID == $chefCityID) { echo 'selected'; } ?>><?php echo $smFieldName; ?></option>
                                        <?php } ?>
                                    </select>
                                </div> 
                                <span style='color:var(--col-secondary);' id="chefCityErr"></span>
                            </div>

                            <div class="form-input">
                                <label>Postal Code <?php echo $chefPincode; ?><sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box select">
                                 <select type="text" class="input form-field" id="chefPincode" name="chefPincode" style="appearance: none; -webkit-appearance: none; -moz-appearance: none;" onchange="chefPincodeErrHide()" >
                                     <option value="" data-group="SHOW">Select</option>
                                        <?php $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1");
                                        while($postalcodeRow   = mysqli_fetch_array($postalcodeSql)) {
                                            $postalcodeIDVal   = $postalcodeRow['postalcodeID'];
                                            $postalcodeNameVal = $postalcodeRow['postalcodeName'];
                                             $postalcodeArea = $postalcodeRow['postalcodeArea'];
                                             $pccityID = $postalcodeRow['cityID']; ?>
                                        <option data-group='<?php echo $pccityID; ?>' value="<?php echo $postalcodeIDVal; ?>" <?php if($chefPincode == $postalcodeIDVal) { echo 'selected'; } ?>><?php echo $postalcodeNameVal; ?></option>
                                      <?php } ?>
                                  </select>
                                </div>
                                 <span style='color:var(--col-secondary);' id="chefPincodeErr"></span>
                            </div>
                        </div>
                        
                        <div class="row row-cols-xl-2 align-items-center">
                             <div class="form-input">
                                <label>State <sup style="top: -1.25em;">*</sup></label> 
                                <div class="input-box select">
                                    <select type="text" class="input form-field" name="chefState" id="chefState" style="appearance: none; -webkit-appearance: none; -moz-appearance: none;" onchange="chefStateErrHide()" >
                                        <option value="">Select</option>
                                        <?php $stateSql = $mysqli->query("SELECT * FROM sm_state WHERE stateFlag=1");
                                            while($stateRow   = mysqli_fetch_array($stateSql)) {
                                                $stateIDVal   = $stateRow['stateID'];
                                                $stateNameVal = $stateRow['stateName']; ?>
                                            <option value="<?php echo $stateIDVal; ?>" <?php if($stateIDVal == $chefState) { echo 'selected'; } ?>><?php echo $stateNameVal; ?></option>
                                          <?php } ?>
                                    </select>
                                </div>
                                <span style='color:var(--col-secondary);' id="chefStateErr"></span>
                            </div>
                            <div class="form-input">
                                <label>Nationality <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box select">
                                    <select type="text" class="input form-field" name="chefNationality" id="chefNationality" style="appearance: none; -webkit-appearance: none; -moz-appearance: none;" onchange="chefNationalityErrHide()" >
                                     <option value="">Select</option>
                                        <?php $nationalitySql = $mysqli->query("SELECT * FROM sm_nationality WHERE nationalityFlag=1");
                                        while($nationalityRow   = mysqli_fetch_array($nationalitySql)) {
                                            $nationalityIDVal   = $nationalityRow['nationalityID'];
                                            $nationalityNameVal = $nationalityRow['nationalityName']; ?>
                                        <option value="<?php echo $nationalityIDVal; ?>" <?php if($nationalityIDVal == $chefNationality) { echo 'selected'; } ?>><?php echo $nationalityNameVal; ?></option>
                                      <?php } ?>
                                  </select>
                                </div>
                                <span style='color:var(--col-secondary);' id="chefNationalityErr"></span>
                            </div>
                        </div>

                        <div class="row row-cols-xl-2 align-items-center">
                            <div class="form-input"> 
                                <label>Languages Spoken <sup style="top: -1.25em;">*</sup></label>
                                <div class="select">
                                    <!--<select type="text" class="input form-field" multiple data-multi-select name="chefLanguagesSpoken" id="chefLanguagesSpoken" onchange="chefLanguagesSpokenErrHide()">-->
                                    <select id="chefLanguagesSpoken" name="chefLanguagesSpoken[]" class="selectpicker w-100 input form-field" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" title=" --- " onchange="chefLanguagesSpokenErrHide()">
                                    <?php  $smDBName = 'sm_languages_spoken'; $smFieldPrefix = 'languagesspoken';
                                    $fieldID  = $smFieldPrefix.'ID';
                                    $fieldName = $smFieldPrefix.'Name';
                                    $fieldFlag = $smFieldPrefix.'Flag'; 
                                    $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE languagesspokenStatus=1 AND $fieldFlag=1");
                              while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                  $smFieldName = $erpsmEachTableRow[$fieldName];
                                  $smFieldID = $erpsmEachTableRow[$fieldID]; ?>  
                            <option value="<?php echo $smFieldID; ?>"><?php echo $smFieldName; ?></option>
                            <?php } ?>
                                </select>
                                </div>
                                <span style='color:var(--col-secondary);' id="chefLanguagesSpokenErr"></span>
                            </div>
                            <div class="form-input">
                                <label>Areas of Expertise <sup style="top: -1.25em;">*</sup></label>
                                <div class="select">
                                    <!--<select type="text" class="input form-field" multiple data-multi-select id="chefAreasofexpertise" name="chefAreasofexpertise" onchange="chefAreasofexpertiseErrHide()">-->
                                    <select id="chefAreasofexpertise" name="chefAreasofexpertise[]" class="selectpicker w-100 input form-field" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" title=" --- " onchange="chefAreasofexpertiseErrHide()">
                                    <?php  $smDBName = 'sm_areas_of_expertise'; $smFieldPrefix = 'areasofexpertise';
                                    $fieldID  = $smFieldPrefix.'ID';
                                    $fieldName = $smFieldPrefix.'Name';
                                    $fieldFlag = $smFieldPrefix.'Flag'; 
                                    $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                              while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                  $smFieldName = $erpsmEachTableRow[$fieldName];
                                  $smFieldID = $erpsmEachTableRow[$fieldID]; ?>  
                            <option value="<?php echo $smFieldID; ?>" <?php if(in_array($smFieldID,$chefAreasofexpertiseArr)) { echo "Selected"; } ?>><?php echo $smFieldName; ?></option>
                            <?php } ?>
                                    </select>
                                </div>
                                <span style='color:var(--col-secondary);' id="chefAreasofexpertiseErr"></span>
                            </div>
                        </div>
                        
                        
                        <div class="form-input">
                            <label>Summary <sup style="top: -1.25em;">*</sup></label>
                            <textarea type="text" class="form-control" id="chefSummary" name="chefAboutSummary" rows="7" onkeyup="chefAboutSummaryErrHide()"></textarea>
                        </div>
                        <span style='color:var(--col-secondary);' id="chefAboutSummaryErr"></span>
                        
                        <div class="row row-cols-xl-2 align-items-center">
                            <div class="form-input">
                                <label>Driving License/Passport <sup style="top: -1.25em;">*</sup><p>(Accept -.pdf, .jpg, .jpeg, .png only)</p><span>Max - 2MB</span></label>
                                <div class="input-box">
                                    <input type="file"  class="input" name="chefProofImage" id="chefProofImage" accept=".jpg,.jpeg,.png,.pdf" onchange="chefProofImageErrHide()">

                                </div>
                                <span style='color:var(--col-secondary);' id="chefProofImageErr"></span>
                            </div>
                            <div class="form-input">
                                <label>Driving License/Passport Expiry Date <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input type="text" class="input date flatpickr-input" name="chefProofExpiryDate" id="chefProofExpiryDate"  onchange="chefProofExpiryDateErrHide()" placeholder="yyyy-mm-dd" >
                                </div>
                                <span style='color:var(--col-secondary);' id="chefProofExpiryDateErr"></span>
                            </div>
                        </div>
                        <div class="row row-cols-xl-2 align-items-center">
                            <div class="form-input">
                                <label>Work Permit <sup style="top: -1.25em;">*</sup><p>(Accept -.pdf, .jpg, .jpeg, .png only)</p><p class="subtext">If you are a US citizen, you can upload your Drivers license</p><span>Max - 2MB</span></label>
                                <div class="input-box">
                                    <input type="file" class="input" name="chefWorkPermitImage" id="chefWorkPermitImage" accept=".jpg,.jpeg,.png,.pdf"  onchange="chefWorkPermitImageErrHide()" >
                                </div>
                                <span style='color:var(--col-secondary);' id="chefWorkPermitImageErr"></span>
                            </div>
                            <div class="form-input">
                                <label>Work Permit Expiry date <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input type="text" class="input date flatpickr-input" name="chefWorkPermitExpiryDate" id="chefWorkPermitExpiryDate"  onchange="chefWorkPermitExpiryDateErrHide()" placeholder="yyyy-mm-dd" >
                                </div>
                                <span style='color:var(--col-secondary);' id="chefWorkPermitExpiryDateErr"></span>
                            </div>
                        </div>
                        <div class="row row-cols-xl-2 align-items-center">
                            <div class="form-input">
                                <label>Culinary Degree <p>(Accept -.pdf, .jpg, .jpeg, .png only)</p><span>Max - 2MB</span></label>
                                <div class="input-box">
                                    <input type="file" class="input" name="chefCulinaryDegreeImage" id="chefCulinaryDegreeImage" accept=".jpg,.jpeg,.png,.pdf" onchange="chefCulinaryDegreeImageErrHide()">
                                </div>
                                <span style='color:var(--col-secondary);' id="chefCulinaryDegreeImageErr"></span>
                            </div>
                            <div class="form-input">
                                <label>Attended Platesfull Training <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box select">
                                    <select type="text" class="input" name="chefAttendedPFTraining" id="chefAttendedPFTraining" style="appearance: none; -webkit-appearance: none; -moz-appearance: none;" onchange="chefAttendedPFTrainingErrHide()" >
                                        <option value="">Select</option>
                                        <option value="Yes" <?php if($chefAttendedPFTraining == 'Yes') { echo 'selected'; } ?>>Yes</option>
                                        <option value="No" <?php if($chefAttendedPFTraining == 'No') { echo 'selected'; } ?>>No</option>
                                    </select>
                                </div>
                                <span style='color:var(--col-secondary);' id="chefAttendedPFTrainingErr"></span>
                            </div>
                        </div>
                        <div class="form-input">
                            <label>Cooking Experience <sup style="top: -1.25em;">*</sup></label>
                            <textarea class="textarea" name="chefCookingExperience" id="chefCookingExperience" rows="2" value="<?php echo $chefExperience; ?>" onkeyup="chefCookingExperienceErrHide()" placeholder="a brief note on your experience" ></textarea>
                        </div>
                        <span style='color:var(--col-secondary);' id="chefCookingExperienceErr"></span>

                        <div class="row row-cols-xl-2 align-items-center">
                            <div class="col-xl-4 form-input">
                                <label>Sunday Preferred Slots</label>
                                <div class="select"> 
                                    <!--<select type="text" class="input form-field" name="chefPreferredDays1" id="chefPreferredDays1" multiple data-multi-select>-->
                                    <select id="chefPreferredDays1" name="chefPreferredDays1[]" class="selectpicker w-100 input form-field" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" title=" --- ">
                                        <!-- <option value="none">None</option> -->
                                        <?php  $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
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
                                <span style='color:var(--col-secondary);' id="chefPreferredDays1Err"></span>
                            </div>

                            <div class="col-xl-4 form-input">
                                <label>Monday Preferred Slots</label>
                                <div class="select">
                                    <select id="chefPreferredDays2" name="chefPreferredDays2[]" class="selectpicker w-100 input form-field" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" title=" --- ">
                                    <!--<select type="text" class="input form-field" name="chefPreferredDays2" id="chefPreferredDays2" multiple data-multi-select>-->
                                        <!-- <option value="none">None</option> -->
                                         <?php  $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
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
                            </div>
                            
                            <div class="col-xl-4 form-input">
                                <label>Tuesday Preferred Slots</label>
                                <div class="select">
                                    <select id="chefPreferredDays3" name="chefPreferredDays3[]" class="selectpicker w-100 input form-field" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" title=" --- ">
                                    <!--<select type="text" class="input form-field" name="chefPreferredDays3" id="chefPreferredDays3" multiple data-multi-select>-->
                                        <!-- <option value="none">None</option> -->
                                         <?php  $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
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
                            </div>
                            
                            <div class="col-xl-4 form-input">
                                <label>Wednesday Preferred Slots</label>
                                <div class="select"> 
                                    <select id="chefPreferredDays4" name="chefPreferredDays4[]" class="selectpicker w-100 input form-field" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" title=" --- ">
                                    <!--<select type="text" class="input form-field" name="chefPreferredDays4" id="chefPreferredDays4" multiple data-multi-select>-->
                                        <!-- <option value="none">None</option> -->
                                         <?php  $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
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
                            </div>

                            <div class="col-xl-4 form-input">
                                <label>Thursday Preferred Slots</label>
                                <div class="select"> 
                                    <select id="chefPreferredDays5" name="chefPreferredDays5[]" class="selectpicker w-100 input form-field" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" title=" --- ">
                                    <!--<select type="text" class="input form-field" name="chefPreferredDays5" id="chefPreferredDays5" multiple data-multi-select>-->
                                        <!-- <option value="none">None</option> -->
                                         <?php  $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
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
                            </div>
                            
                            <div class="col-xl-4 form-input">
                                <label>Friday Preferred Slots</label>
                                <div class="select">
                                    <select id="chefPreferredDays6" name="chefPreferredDays6[]" class="selectpicker w-100 input form-field" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" title=" --- ">
                                    <!--<select type="text" class="input form-field" name="chefPreferredDays6" id="chefPreferredDays6" multiple data-multi-select>-->
                                        <!-- <option value="none">None</option> -->
                                         <?php  $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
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
                            </div>
                            
                            <div class="col-xl-4 form-input">
                                <label>Saturday Preferred Slots</label>
                                <div class="select">
                                    <select id="chefPreferredDays7" name="chefPreferredDays7[]" class="selectpicker w-100 input form-field" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" title=" --- ">
                                    <!--<select type="text" class="input form-field" name="chefPreferredDays7" id="chefPreferredDays7" multiple data-multi-select>-->
                                        <!-- <option value="none">None</option> -->
                                         <?php  $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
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
                            </div>
                        <!--</div>-->
                        <!--    
                        <div class="row row-cols-xl-2 align-items-center">
                            <div class="form-input">
                                <label>Preferred Days</label>
                                <div class="select"> 
                                <select type="text" class="input form-field" name="chefPreferredDays[]" id="chefPreferredDays" multiple data-multi-select onchange="chefPreferredDaysErrHide()">
                                    <?php  $smDBName = 'sm_preferred_days'; $smFieldPrefix = 'preferreddays';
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
                            <span style='color:var(--col-secondary);' id="chefPreferredDaysErr"></span>
                            </div>
                            <div class="form-input">
                                <label>Preferred Time of Work</label>
                                <div class="select">
                                    <select type="text" class="input form-field" name="chefPreferredWorkTime[]" id="chefPreferredWorkTime" multiple data-multi-select onchange="chefPreferredWorkTimeErrHide()">
                                    <?php
                                        $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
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
                                <span style='color:var(--col-secondary);' id="chefPreferredWorkTimeErr"></span>
                            </div>
                        </div>
                        -->
                        
                        <!--<div class="row row-cols-xl-2 align-items-center">-->
                            <div class="col-xl-4 form-input">
                                <label>Hourly Charges (in $) <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input type="number" class="input" name="chefHourlyCharges" id="chefHourlyCharges" onkeyup="chefHourlyChargesErrHide()" placeholder="50" >
                                </div>
                                <span style='color:var(--col-secondary);' id="chefHourlyChargesErr"></span>
                            </div>
                            <div class="col-xl-4 form-input">
                                <label>Dishes Supported <sup style="top: -1.25em;">*</sup></label>
                                <!--<select class="input" name="chefDishesSupported" id="chefDishesSupported" multiple data-multi-select onselect="chefDishesSupportedErrHide()">-->
                                <select id="chefDishesSupported" name="chefDishesSupported[]" class="selectpicker w-100 input form-field" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" title=" --- " onchange="chefDishesSupportedErrHide()">
                                <?php
                                    $smDBName = 'sm_cuisines'; $smFieldPrefix = 'cuisines';
                                    $fieldID  = $smFieldPrefix.'ID';
                                    $fieldName = $smFieldPrefix.'Name';
                                    $fieldFlag = $smFieldPrefix.'Flag'; 
                                    $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                    while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                    $smFieldName = $erpsmEachTableRow[$fieldName];
                                    $smFieldID = $erpsmEachTableRow[$fieldID]; ?>  
                                    <option value="<?php echo $smFieldID; ?>" <?php if($smFieldID == $userRoleValSelected) { echo "Selected"; } ?>><?php echo $smFieldName; ?></option>
                                <?php } ?>
                                </select>
                            </div>
                            <span style='color:var(--col-secondary);' id="chefDishesSupportedErr"></span>
                        </div>
                        <div class="row row-cols-xl-2 align-items-center">
                            <div class="form-input">
                                <label>Latest Photo <sup style="top: -1.25em;">*</sup><p>(Accept -.pdf, .jpg, .jpeg, .png only)</p><span>Max - 2MB</span></label>
                                <div class="input-box">
                                    <input type="file" class="input" name="chefProfilePhoto" id="chefProfilePhoto" accept=".jpg, .jpeg, .png, .pdf" onchange="chefProfilePhotoErrHide()" >
                                </div>
                                <span style='color:var(--col-secondary);' id="chefProfilePhotoErr"></span>
                            </div>
                            <div class="form-input">
                                <label>Cooking Video Link <p>(Accept only embed video link)</p></label>
                                <div class="input-box">
                                    <input type="text" class="input" name="chefCookingVideo" id="chefCookingVideo" onkeyup="chefCookingVideoErrHide()" placeholder="Ex: https://www.youtube.com/embed/vyXpa_5h0Yk?si=HgQsiJiV3ANxFQkA">
                                </div>
                                <span style='color:var(--col-secondary);' id="chefCookingVideoErr"></span>
                            </div>
                        </div>
                        <div class="row row-cols-xl-2 align-items-center">
                            <div class="form-input">
                                <label>Liability Insurance Proof <sup style="top: -1.25em;">*</sup><p>(Accept -.pdf, .jpg, .jpeg, .png only)</p><span>Max - 2MB</span></label>
                                <div class="input-box">
                                    <input type="file" class="input" name="chefInsuranceProof" id="chefInsuranceProof" accept=".jpg, .jpeg, .png, .pdf" onchange="chefInsuranceProofErrHide()" >
                                </div>
                                <span style='color:var(--col-secondary);' id="chefInsuranceProofErr"></span>
                            </div>
                            <div class="form-input">
                                <label>Liability Insurance Proof Expiry date <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input type="text" class="input date flatpickr-input" name="chefInsuranceProofExpiryDate" id="chefInsuranceProofExpiryDate" onchange="chefInsuranceProofExpiryDateErrHide()" placeholder="yyyy-mm-dd" >
                                </div>
                                <span style='color:var(--col-secondary);' id="chefInsuranceProofExpiryDateErr"></span>
                            </div>
                        </div>
                        <div class="row row-cols-xl-2 align-items-center">
                            <div class="form-input">
                                <label>Food Handlers License <sup style="top: -1.25em;">*</sup><p>(Accept -.pdf, .jpg, .jpeg, .png only)</p><span>Max - 2MB</span></label>
                                <div class="input-box">
                                    <input type="file" class="input" name="chefFoodHandlersLicenseImage" id="chefFoodHandlersLicenseImage" accept=".jpg, .jpeg, .png, .pdf" onchange="chefFoodHandlersLicenseImageErrHide()" >
                                </div>
                                <span style='color:var(--col-secondary);' id="chefFoodHandlersLicenseImageErr"></span>
                            </div>
                            <div class="form-input">
                                <label>Food Handlers License Expiry date <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input type="text" class="input date flatpickr-input" name="chefFoodHandlersLicenseExpiryDate" id="chefFoodHandlersLicenseExpiryDate" onchange="chefFoodHandlersLicenseExpiryDateErrHide()" placeholder="yyyy-mm-dd" >
                                </div>
                                <span style='color:var(--col-secondary);' id="chefFoodHandlersLicenseExpiryDateErr"></span>
                            </div>
                        </div>
                        <div class="form-input">
                            <label for="food-handlers-certificate">Link to Complete Food Handlers Certificate</label>
                            <a href="https://www.statefoodsafety.com/food-handler/texas/state-of-texas" target="_blank">https://www.statefoodsafety.com/food-handler/texas/state-of-texas</a>
                        </div>
                        <div class="form-checkbox">
                            <input type="checkbox" id='iagree' onclick="iagreeErrHide()" >
                            <span>I agree to online <a href="<?php echo $pgl_terms; ?>">Terms & Condition</a>. <sup style="top: -0.5em;">*</sup></span>
                        </div>
                        <span style='color:var(--col-secondary);' id="iagreeErr"></span>
                        <div>
                            <button class="btn btn-dark" type="submit"  name="regsubmit"  id="regsubmit">Submit to Register</button>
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
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="<?php echo $domainName; ?>/js/mulit-select.js"></script>
    <script src="<?php echo $domainName; ?>/assets/vendor/libs/bootstrap-select/bootstrap-select.js"></script>
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <!---->

    <?php  include('include-validation.php'); ?>

<script> 
//  $(function(){
//     $('#chefCity').on('change', function(){
//         var val = $(this).val();
//         var sub = $('#chefPincode');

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
document.addEventListener("DOMContentLoaded", function () {
    const citySelect = document.getElementById("chefCity");
    const pincodeSelect = document.getElementById("chefPincode");

    function filterPincodes() {
        const selectedCityID = citySelect.value;
        let selectedPincodeID = pincodeSelect.value;
        let isSelectedValid = false;

        Array.from(pincodeSelect.options).forEach(option => {
            const group = option.getAttribute("data-group");

            if (!selectedCityID || group === "SHOW") {
                option.style.display = "";
            } else if (group === selectedCityID) {
                option.style.display = "";
                if (option.value === selectedPincodeID) {
                    isSelectedValid = true;
                }
            } else {
                option.style.display = "none";
            }
        });

        // If the currently selected pincode doesn't belong to selected city, reset it
        if (!isSelectedValid) {
            pincodeSelect.value = "";
        }
    }

    citySelect.addEventListener("change", filterPincodes);

    // Run once on page load
    filterPincodes();
});
</script>


    
    <script>
        // for DoB, date range from 1950 to 2008
        $("#chefDOB").flatpickr({
            onReady: function () {
                this.jumpToDate("1980-01")
            },
            dateFormat: "Y-m-d",
            enable: [
                {
                    from: "1950-01-01",
                    to: "2008-12-31"
                }
            ],
            allowInput: true
        });
        
        // for expiry (future) date
        $("#chefProofExpiryDate").flatpickr({
            dateFormat: "Y-m-d",
            enable: [
                {
                    from: "today",
                    to: "2050-12-31"
                }
            ],
            allowInput: true
        });
        
        $("#chefWorkPermitExpiryDate").flatpickr({
            dateFormat: "Y-m-d",
            enable: [
                {
                    from: "today",
                    to: "2050-12-31"
                }
            ],
            allowInput: true
        });
        
        $("#chefInsuranceProofExpiryDate").flatpickr({
            dateFormat: "Y-m-d",
            enable: [
                {
                    from: "today",
                    to: "2050-12-31"
                }
            ],
            allowInput: true
        });
        
        $("#chefFoodHandlersLicenseExpiryDate").flatpickr({
            dateFormat: "Y-m-d",
            enable: [
                {
                    from: "today",
                    to: "2050-12-31"
                }
            ],
            allowInput: true
        });
    </script>

    <script>
            tinymce.init({
          selector: 'textarea#chefSummary',
          menubar: 'edit view format',
          plugins: 'lists',
          toolbar: 'undo redo | blocks | bold italic | bullist numlist',
          setup: function (editor) {
            editor.on('keyup change input', function () {
              document.getElementById("chefAboutSummaryErr").innerHTML = "";
            });
          }
        });

    </script>
    
</body>
</html>