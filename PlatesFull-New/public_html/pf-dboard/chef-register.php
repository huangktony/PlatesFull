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
        $chefRow            = mysqli_fetch_array($chefSql);
        $chefUsername       = trim($chefRow['chefUsername']);
        $chefUsername       = trim($chefRow['chefEmail']); 
        $chefFirstName      = trim($chefRow['chefFirstName']);  
        $chefLastName       = trim($chefRow['chefLastName']);
        $chefGender         = trim($chefRow['chefGender']);
        $chefEmail          = trim($chefRow['chefEmail']);
        $chefPhone          = trim($chefRow['chefPhone']);  
        $chefPincode        = trim($chefRow['chefPincode']);
        $chefCulinaryDegree = trim($chefRow['chefCulinaryDegree']);
        $chefExperience     = trim($chefRow['chefExperience']); 
        $chefInterstedIn    = trim($chefRow['chefInterstedIn']); 
        $chefType           = trim($chefRow['chefType']);
        $chefRegisterDone   = trim($chefRow['chefRegisterDone']);
        $chefActive         = trim($chefRow['chefActive']);
        $showForm           = 1;
        if($chefRegisterDone == 1) {
          //  header("Location: ".$pgl_chef_register."/submitted"); exit; 
        }
    }  
}

if(isset($_POST['regsubmit'])) {
   // echo "<pre>"; print_r($_POST); 
    exit;
   $chefUniqueID                      = 'hcsvz'; //trim($chefRow['chefUniqueID']);
   $chefUsername                      = $_POST['chefUsername'];
   $chefPassword                      = $_POST['chefPassword'];
   $chefPasswordHash                  = $_POST['chefPasswordHash'];
   $chefFirstName                     = $_POST['chefFirstName'];
   $chefLastName                      = $_POST['chefLastName'];
   $chefGender                        = $_POST['chefGender'];
   $chefEmail                         = $_POST['chefEmail'];
   $chefAltEmail                      = $_POST['chefAltEmail'];
   $chefPhone                         = $_POST['chefPhone'];
   $chefAltPhone                      = $_POST['chefAltPhone'];
   $chefAddress                       = $_POST['chefAddress'];
       $chefAddress  = str_replace('"','\"',$chefAddress);
    $chefAddress  = str_replace("'","\'",$chefAddress);

   $chefPincode                       = $_POST['chefPincode'];
   $chefCulinaryDegree                = $_POST['chefCulinaryDegree'];
   $chefExperience                    = $_POST['chefExperience'];
   $chefInterstedIn                   = $_POST['chefInterstedIn'];  
   $chefType                          = $_POST['chefType'];
   $chefDOB                           = $_POST['chefDOB'];
   $chefNationality                   = $_POST['chefNationality'];
   $chefLanguagesSpoken               = $_POST['chefLanguagesSpoken'];
   $chefAreasofexpertise              = $_POST['chefAreasofexpertise'];
   $chefProofImage                    = $_POST['chefProofImage'];
   $chefProofExpiryDate               = $_POST['chefProofExpiryDate'];
   $chefWorkPermitImage               = $_POST['chefWorkPermitImage'];
   $chefWorkPermitExpiryDate          = $_POST['chefWorkPermitExpiryDate'];
   $chefCulinaryDegreeImage           = $_POST['chefCulinaryDegreeImage'];
   $chefAttendedPFTraining            = $_POST['chefAttendedPFTraining'];
   $chefCookingExperience             = $_POST['chefCookingExperience'];
   $chefPreferredDays                 = $_POST['chefPreferredDays'];
   $chefPreferredWorkTime             = $_POST['chefPreferredWorkTime'];
   $chefHourlyCharges                 = $_POST['chefHourlyCharges'];
   $chefDishesSupported               = $_POST['chefDishesSupported'];
   $chefProfilePhoto                  = $_POST['chefProfilePhoto'];
   $chefCookingVideo                  = $_POST['chefCookingVideo'];
   $chefInsuranceProof                = $_POST['chefInsuranceProof'];
   $chefInsuranceProofExpiryDate      = $_POST['chefInsuranceProofExpiryDate'];
   $chefFoodHandlersLicenseImage      = $_POST['chefFoodHandlersLicenseImage'];
   $chefFoodHandlersLicenseExpiryDate = $_POST['chefFoodHandlersLicenseExpiryDate'];
   $chefSignupDone                    = $_POST['chefSignupDone'];
   $chefRegisterDone                  = $_POST['chefRegisterDone'];
   $chefEmailOTP                      = $_POST['chefEmailOTP'];
   $chefEmailVerified                 = $_POST['chefEmailVerified'];
   $chefOtherDetails                  = $_POST['chefOtherDetails'];
   $chefAdminRemarks                  = $_POST['chefAdminRemarks'];
   $chefApprovedBy                    = $_POST['chefApprovedBy'];
   $chefActive                        = $_POST['chefActive'];
   $chefAddedBy                       = $_POST['chefAddedBy'];
   $chefCreatedDate                   = $_POST['chefCreatedDate'];
   $chefModifiedDate                  = $_POST['chefModifiedDate'];


   $updateChef = $mysqli->query("UPDATE ppl_chef SET chefFirstName='$chefFirstName' , chefLastName='$chefLastName' , chefGender='$chefGender' , chefAltEmail='$chefAltEmail' , chefPhone='$chefPhone' , chefAltPhone='$chefAltPhone' , chefAddress='$chefAddress' , chefPincode='$chefPincode' ,  chefDOB='$chefDOB' , chefNationality='$chefNationality' , chefLanguagesSpoken='$chefLanguagesSpoken' , chefAreasofexpertise='$chefAreasofexpertise' , chefProofImage='$chefProofImage' , chefProofExpiryDate='$chefProofExpiryDate' , chefWorkPermitImage='$chefWorkPermitImage' , chefWorkPermitExpiryDate='$chefWorkPermitExpiryDate' , chefCulinaryDegreeImage='$chefCulinaryDegreeImage' , chefAttendedPFTraining='$chefAttendedPFTraining' , chefCookingExperience='$chefCookingExperience' , chefPreferredDays='$chefPreferredDays' , chefPreferredWorkTime='$chefPreferredWorkTime' , chefHourlyCharges='$chefHourlyCharges' , chefDishesSupported='$chefDishesSupported' , chefProfilePhoto='$chefProfilePhoto' , chefCookingVideo='$chefCookingVideo' , chefInsuranceProof='$chefInsuranceProof' , chefInsuranceProofExpiryDate='$chefInsuranceProofExpiryDate' , chefFoodHandlersLicenseImage='$chefFoodHandlersLicenseImage' , chefFoodHandlersLicenseExpiryDate='$chefFoodHandlersLicenseExpiryDate' , chefSignupDone='$chefSignupDone' , chefRegisterDone='1' , chefModifiedDate='$chefModifiedDate' WHERE chefUniqueID='$chefUniqueID'");


    if($updateChef == true) {
            header("Location: ".$pgl_chef_register."/submitted"); exit; 
    }
}
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Chef Registration | Platesfull</title>
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo FAVICON; ?>">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/multi-select.css">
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

                         <?php if(isset($_GET['msg']) && $_GET['msg'] == 'submitted') { ?>
                            <p>Details submitted successfully...!!!</p>
                         <?php } ?>
                        <?php if($showForm == 1) { ?>
                        <form class="chef-registration-form" id="chef-registration-form" name="chef-registration-form" action="<?php echo $pgl_chef_register; ?>" method="POST" onsubmit="return registerValidation()">
                            <input type="hidden" name="chefUniqueID" id="chefUniqueID" value="<?php echo $chefUniqueID; ?>">
                            <div class="mb-5">
                                <h1>Chef Registration Form</h1>
                            </div>
                            <div class="row row-cols-xl-2 align-items-center">
                                <div class="form-input">
                                    <label>First Name</label>
                                    <div class="input-box"> 
                                        <input type="text" class="input" name="chefFirstName" id="chefFirstName" value="<?php echo $chefFirstName; ?>" onkeyup="chefFirstNameErrHide()">
                                    </div> 
                                    <span style='color:red;' id="chefFirstNameErr"></span>
                                </div>
                                <div class="form-input">
                                    <label>Last Name</label> 
                                    <div class="input-box">
                                        <input type="text" class="input" name="chefLastName" id="chefLastName" value="<?php echo $chefLastName; ?>" onkeyup="chefLastNameErrHide()">
                                    </div>
                                    <span style='color:red;' id="chefLastNameErr"></span>
                                </div>
                            </div>
                            <div class="form-input">
                                <label>Address</label>
                                <textarea class="textarea" name="chefAddress" id="chefAddress" rows="2" onkeyup="chefAddressErrHide()"></textarea>
                                <span style='color:red;' id="chefAddressErr"></span>
                            </div>
                            <div class="row row-cols-xl-2 align-items-center">
                                <div class="form-input">
                                    <label>Email Address</label>
                                    <div class="input-box">
                                        <input type="email" readonly class="input" name="chefEmail" id="chefEmail" value="<?php echo $chefEmail; ?>">
                                    </div>
                                </div>
                                <div class="form-input">
                                    <label>Secondary Email Address</label>
                                    <div class="input-box">
                                        <input type="email" class="input" name="chefAltEmail" id="chefAltEmail" onkeyup="chefAltEmailErrHide()">
                                    </div>
                                    <span style='color:red;' id="chefAltEmailErr"></span>
                                </div>
                            </div>
                            <div class="row row-cols-xl-2 align-items-center">
                                <div class="form-input">
                                    <label>Cell Number</label>
                                    <div class="input-box">
                                        <input type="tel" class="input" name="chefPhone" id="chefPhone" value="<?php echo $chefPhone; ?>" onkeyup="chefPhoneErrHide()">
                                    </div>
                                     <span style='color:red;' id="chefPhoneErr"></span>
                                </div>
                                <div class="form-input">
                                    <label>Secondary Cell Number</label>
                                    <div class="input-box">
                                        <input type="tel" class="input" name="chefAltPhone" id="chefAltPhone" onkeyup="chefAltPhoneErrHide()">
                                    </div>
                                    <span style='color:red;' id="chefAltPhoneErr"></span>
                                </div>
                            </div>
                            <div class="row row-cols-xl-2 align-items-center">
                                <div class="form-input">
                                    <label>Gender</label>
                                    <div class="input-box select">
                                        <select type="text" class="input" id="chefGender" name="chefGender" readonly>
                                           <option value="Male" <?php if($chefGender == 'Male') { echo 'selected'; } ?>>Male</option>
                                           <option value="Female" <?php if($chefGender == 'Female') { echo 'selected'; } ?>>Female</option>
                                           <option value="Other" <?php if($chefGender == 'Other') { echo 'selected'; } ?>>Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-input">
                                    <label>Date of Birth</label>
                                    <div class="input-box">
                                        <input type="text" class="input dob" name="chefDOB" id="chefDOB" onselect="chefDOBErrHide()">
                                    </div>
                                    <span style='color:red;' id="chefDOBErr"></span>
                                </div>
                            </div>
                            <div class="row row-cols-xl-2 align-items-center">
                                <div class="form-input">
                                    <label>Nationality</label>
                                    <div class="input-box">
                                        <select type="text" class="input" name="chefNationality" id="chefNationality" onselect="chefNationalityErrHide()">
                                         <option value="">---</option>
                                            <?php $nationalitySql = $mysqli->query("SELECT * FROM sm_nationality WHERE nationalityFlag=1");
                                            while($nationalityRow   = mysqli_fetch_array($nationalitySql)) {
                                                $nationalityIDVal   = $nationalityRow['nationalityID'];
                                                $nationalityNameVal = $nationalityRow['nationalityName']; ?>
                                            <option value="<?php echo $nationalityIDVal; ?>"><?php echo $nationalityNameVal; ?></option>
                                          <?php } ?>
                                      </select>
                                    </div>
                                    <span style='color:red;' id="chefNationalityErr"></span>
                                </div>
                                <div class="form-input">
                                    <label>Postal Code</label>
                                    <div class="input-box select">
                                     <select type="text" class="input form-field" id="chefPincode" name="chefPincode" readonly>
                                         <option value="">---</option>
                                            <?php $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1");
                                            while($postalcodeRow   = mysqli_fetch_array($postalcodeSql)) {
                                                $postalcodeIDVal   = $postalcodeRow['postalcodeID'];
                                                $postalcodeNameVal = $postalcodeRow['postalcodeName']; ?>
                                            <option value="<?php echo $postalcodeIDVal; ?>" <?php if($chefPincode == $postalcodeIDVal) { echo 'selected'; } ?>><?php echo $postalcodeNameVal; ?></option>
                                          <?php } ?>
                                      </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row row-cols-xl-2 align-items-center">
                                <div class="form-input"> 
                                    <label>Languages Spoken</label>
                                    <div class="input-box">
                                        <select type="text" class="input" name="chefLanguagesSpoken" id="chefLanguagesSpoken">
                                         <option value="">---</option>
                                        <?php  $smDBName = 'sm_languages_spoken'; $smFieldPrefix = 'languagesspoken';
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
                                <div class="form-input">
                                    <label>Areas of Expertise</label>
                                    <div class="input-box select">
                                         <select type="text" class="input form-field" id="chefAreasofexpertise" name="chefAreasofexpertise">
                                         <option value="">---</option>
                                        <?php  $smDBName = 'sm_areas_of_expertise'; $smFieldPrefix = 'areasofexpertise';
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
                                </div>
                            </div>
                            <div class="row row-cols-xl-2 align-items-center">
                                <div class="form-input">
                                    <label>Driving License/Passport<p>(Accept -.pdf, .jpg, .png only)</p><span>Max - 2MB</span></label>
                                    <div class="input-box">
                                        <input type="file" class="input" name="chefProofImage" id="chefProofImage" accept=".jpg, .png, .pdf">
                                    </div>
                                </div>
                                <div class="form-input">
                                    <label>Driving License/Passport Expiry Date</label>
                                    <div class="input-box">
                                        <input type="text" class="input date" name="chefProofExpiryDate" id="chefProofExpiryDate">
                                    </div>
                                </div>
                            </div>
                            <div class="row row-cols-xl-2 align-items-center">
                                <div class="form-input">
                                    <label>Work Permit<p>(Accept -.pdf, .jpg, .png only)</p><span>Max - 2MB</span></label>
                                    <div class="input-box">
                                        <input type="file" class="input" name="chefWorkPermitImage" id="chefWorkPermitImage" accept=".jpg, .png, .pdf">
                                    </div>
                                </div>
                                <div class="form-input">
                                    <label>Work Permit Expiry date</label>
                                    <div class="input-box">
                                        <input type="text" class="input date" name="chefWorkPermitExpiryDate" id="chefWorkPermitExpiryDate">
                                    </div>
                                </div>
                            </div>
                            <div class="row row-cols-xl-2 align-items-center">
                                <div class="form-input">
                                    <label>Culinary Degree<p>(Accept -.pdf, .jpg, .png only)</p><span>Max - 2MB</span></label>
                                    <div class="input-box">
                                        <input type="file" class="input" name="chefCulinaryDegreeImage" id="chefCulinaryDegreeImage" accept=".jpg, .png, .pdf">
                                    </div>
                                </div>
                                <div class="form-input">
                                    <label>Attended Platesfull Training</label>
                                    <div class="input-box select">
                                        <input type="text" class="input select-input" name="chefAttendedPFTraining" id="chefAttendedPFTraining" readonly></input>
                                        <ul class="select-dropdown">
                                            <li class="select-option">Yes</li>
                                            <li class="select-option">No</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="form-input">
                                <label>Cooking Experience</label>
                                <textarea class="textarea" name="chefCookingExperience" id="chefCookingExperience" rows="2" value="<?php echo $chefExperience; ?>"></textarea>
                            </div>
                            <div class="row row-cols-xl-2 align-items-center">
                                <div class="form-input">
                                    <label>Preferred Days</label>
                                    <select class="input" name="chefPreferredDays" id="chefPreferredDays" multiple data-multi-select>
                                        <option value="">---</option>
                                        <?php  $smDBName = 'sm_preferred_days'; $smFieldPrefix = 'preferreddays';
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
                                <div class="form-input">
                                    <label>Preferred Time of Work</label>
                                    <select class="input" name="chefPreferredWorkTime" id="chefPreferredWorkTime" multiple data-multi-select>
                                        <option value="">---</option>
                                        <?php  $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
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
                            </div>
                            <div class="row row-cols-xl-2 align-items-center">
                                <div class="form-input">
                                    <label>Hourly Charges</label>
                                    <div class="input-box">
                                        <input type="text" class="input" name="chefHourlyCharges" id="chefHourlyCharges">
                                    </div>
                                </div>
                                <div class="form-input">
                                    <label>Dishes Supported</label>
                                    <select class="input" name="chefDishesSupported" id="chefDishesSupported" multiple data-multi-select>
                                         <option value="">---</option>
                                        <?php  $smDBName = 'sm_dishes'; $smFieldPrefix = 'dishes';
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
                            </div>
                            <div class="row row-cols-xl-2 align-items-center">
                                <div class="form-input">
                                    <label>Latest Photo<p>(Accept -.pdf, .jpg, .png only)</p><span>Max - 2MB</span></label>
                                    <div class="input-box">
                                        <input type="file" class="input" name="chefProfilePhoto" id="chefProfilePhoto" accept=".jpg, .png, .pdf">
                                    </div>
                                </div>
                                <div class="form-input">
                                    <label>Cooking Video<p>(Accept - .mp4 only)</p><span>Max - 10MB</span></label>
                                    <div class="input-box">
                                        <input type="file" class="input" name="chefCookingVideo" id="chefCookingVideo" accept=".mp4">
                                    </div>
                                </div>
                            </div>
                            <div class="row row-cols-xl-2 align-items-center">
                                <div class="form-input">
                                    <label>Liability Insurance Proof<p>(Accept -.pdf, .jpg, .png only)</p><span>Max - 2MB</span></label>
                                    <div class="input-box">
                                        <input type="file" class="input" name="chefInsuranceProof" id="chefInsuranceProof" accept=".jpg, .png, .pdf">
                                    </div>
                                </div>
                                <div class="form-input">
                                    <label>Liability Insurance Proof Expiry date</label>
                                    <div class="input-box">
                                        <input type="text" class="input date" name="chefInsuranceProofExpiryDate" id="chefInsuranceProofExpiryDate">
                                    </div>
                                </div>
                            </div>
                            <div class="row row-cols-xl-2 align-items-center">
                                <div class="form-input">
                                    <label>Food Handlers License<p>(Accept -.pdf, .jpg, .png only)</p><span>Max - 2MB</span></label>
                                    <div class="input-box">
                                        <input type="file" class="input" name="chefFoodHandlersLicenseImage" id="chefFoodHandlersLicenseImage" accept=".jpg, .png, .pdf">
                                    </div>
                                </div>
                                <div class="form-input">
                                    <label>Food Handlers License Expiry date</label>
                                    <div class="input-box">
                                        <input type="text" class="input date" name="chefFoodHandlersLicenseExpiryDate" id="chefFoodHandlersLicenseExpiryDate">
                                    </div>
                                </div>
                            </div>
                            <div class="form-input">
                                <label for="food-handlers-certificate">Link to Complete Food Handlers Certificate</label>
                                <a href="https://www.platesfull.com/link-to-fhc">https://www.platesfull.com/link-to-fhc</a>
                            </div>
                            <div class="form-checkbox">
                                <input type="checkbox">
                                <span>I agree to online <a href="terms.html">Terms & Condition</a>.</span>
                            </div>
                            <div>
                                <button class="btn btn-dark" type="submit"  name="regsubmit"  id="regsubmit">Register & Pay</button>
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
    <script src="<?php echo $domainName; ?>/js/date-picker.js"></script>
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <!---->

    <?php include('include-validation.php'); ?>

</body>
</html>