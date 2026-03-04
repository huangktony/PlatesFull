<?php 
    include('include-config.php');
    $pageTitle = 'Admin Dashboard - Edit Chef Profile';
    

    $msg = $fmsg = '';
if(isset($_GET['upmsg']) && $_GET['upmsg'] == 'success') { $msg = 'Chef profile details updated successfully!'; }

    if(isset($_GET['cuid']) && $_GET['cuid'] != '') {
        $chefUniqueID       = $_GET['cuid'];
        $chefSql            = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID='$chefUniqueID'");
        $chefRow            = mysqli_fetch_array($chefSql);
        $chefUniqueID       = $chefRow['chefUniqueID'];
        $chefID             = $chefRow['chefID'];
        $chefUsername       = $chefRow['chefUsername'];
        $chefPassword       = $chefRow['chefPassword']; 
        $chefPasswordHash   = $chefRow['chefPasswordHash'];
        $chefFirstName      = $chefRow['chefFirstName'];
        $chefLastName       = $chefRow['chefLastName'];
        $chefGender         = $chefRow['chefGender'];
        $chefEmail          = $chefRow['chefEmail'];
        $chefAltEmail       = $chefRow['chefAltEmail'];
        $chefPhone          = $chefRow['chefPhone'];
        $chefAltPhone       = $chefRow['chefAltPhone'];
        
        $chefAddressline1   = $chefRow['chefAddressline1'];
        $chefAddressline2   = $chefRow['chefAddressline2']; 
        $chefCityID         = $chefRow['chefCityID']; 
        $chefState          = $chefRow['chefState']; 
        
        $chefAboutSummary   = $chefRow['chefAboutSummary'];
        $chefPincode        = $chefRow['chefPincode'];
        $chefCulinaryDegree = $chefRow['chefCulinaryDegree'];
        $chefExperience     = $chefRow['chefExperience'];
        $chefInterestedIn   = $chefRow['chefInterestedIn']; 
        
        $chefType           = $chefRow['chefType'];
        $cheftypeSql        = $mysqli->query("SELECT * FROM sm_chef_type WHERE cheftypeID='$chefType' AND cheftypeFlag=1");
        $cheftypeRow        = mysqli_fetch_array($cheftypeSql); 
        $cheftypeName       = $cheftypeRow['cheftypeName'];
        
        $chefDOB            = $chefRow['chefDOB'];
        // $chefDOB            = date_create($chefDOB); 
        // $chefDOB            = date_format($chefDOB, 'd M, Y');
        
        $chefNationality = $chefRow['chefNationality'];
        $nationalitySql  = $mysqli->query("SELECT * FROM sm_nationality WHERE nationalityID='$chefNationality' AND nationalityFlag=1");
        $nationalityRow  = mysqli_fetch_array($nationalitySql); 
        $nationalityName = $nationalityRow['nationalityName'];
        
        $chefLanguagesSpoken    = $chefRow['chefLanguagesSpoken'];
        $chefLanguagesSpokenArr = array();
        if($chefLanguagesSpoken != "") { 
            $chefLanguagesSpokenArr = json_decode($chefLanguagesSpoken, TRUE);
        }

        $chefUSP    = $chefRow['chefUSP'];
        $chefUSPArr = array();
        if($chefUSP != "") { 
            $chefUSPArr = json_decode($chefUSP, TRUE);
        }

        $chefFeature    = $chefRow['chefFeature'];
        $chefFeatureArr = array();
        if($chefFeature != "") { 
            $chefFeatureArr = json_decode($chefFeature, TRUE);
        }

        
        $chefAreasofexpertise = $chefRow['chefAreasofexpertise'];
        $chefAreasofexpertiseArr = array();
        if($chefAreasofexpertise  != ''){
            $chefAreasofexpertiseArr = json_decode($chefAreasofexpertise, TRUE);
        }
        $chefAreasofexpertiseDetails = $chefRow['chefAreasofexpertiseDetails'];
        $chefAreasofexpertiseDetailsArr = array();
        if($chefAreasofexpertiseDetails  != ''){
            $chefAreasofexpertiseDetailsArr = json_decode($chefAreasofexpertiseDetails, TRUE);
        }
        
        $chefProofImage                    = $chefRow['chefProofImage'];
        $chefProofExpiryDate               = $chefRow['chefProofExpiryDate'];
        $chefWorkPermitImage               = $chefRow['chefWorkPermitImage'];
        $chefWorkPermitExpiryDate          = $chefRow['chefWorkPermitExpiryDate'];
        $chefCulinaryDegreeImage           = $chefRow['chefCulinaryDegreeImage'];
        $chefAttendedPFTraining            = $chefRow['chefAttendedPFTraining'];
        $chefCookingExperience             = $chefRow['chefCookingExperience'];
        
        $chefPreferredDays                 = $chefRow['chefPreferredDays'];
        $chefPreferredDaysArr = array();
        if($chefPreferredDays  != ''){
            $chefPreferredDaysArr = json_decode($chefPreferredDays, TRUE);
        }
        $chefPreferredWorkTime             = $chefRow['chefPreferredWorkTime'];
        $chefPreferredWorkTimeArr = array();
        if($chefPreferredWorkTime  != ''){
            $chefPreferredWorkTimeArr = json_decode($chefPreferredWorkTime, TRUE);
        }
        
        //echo "<pre>"; print_r($chefPreferredWorkTimeArr);
        
        $chefPincodeServed                 = $chefRow['chefPincodeServed'];
        $chefPincodeServedArr = array();
        if($chefPincodeServed  != ''){
            $chefPincodeServedArr = json_decode($chefPincodeServed, TRUE);
        }

        $chefCityServed = $chefRow['chefCityServed'];
        $chefCityServedArr = array();
        if($chefCityServed  != ''){
            $chefCityServedArr = json_decode($chefCityServed, TRUE);
        }
        
        $chefHourlyCharges = $chefRow['chefHourlyCharges'];
        $chefMinimumSpend  = $chefRow['chefMinimumSpend'];
        
        $chefDishesSupported               = $chefRow['chefDishesSupported'];
        $chefDishesSupportedArr = array();
        if($chefDishesSupported  != ''){
            $chefDishesSupportedArr = json_decode($chefDishesSupported, TRUE);
        }
        
        $chefProfilePhoto                  = $chefRow['chefProfilePhoto'];
        $chefCookingVideo                  = $chefRow['chefCookingVideo'];
        $chefDocumentsFolder               = '../chef-documents/';
    }
    
    if(isset($_POST['submit'])) {
    //echo "<pre>"; print_r($_POST);  exit;
    
    $chefUniqueID       = trim($_POST['chefUniqueID']);
    $chefID             = $_POST['chefID'];
    $chefUsername       = $_POST['chefUsername'];
    $chefPassword       = $_POST['chefPassword'];
    $chefPasswordHash   = $_POST['chefPasswordHash'];
    $chefFirstName      = $_POST['chefFirstName'];
    $chefLastName       = $_POST['chefLastName'];
    $chefGender         = $_POST['chefGender'];
    $chefEmail          = $_POST['chefEmail'];
    $chefAltEmail       = $_POST['chefAltEmail'];
    $chefPhone          = $_POST['chefPhone'];
    $chefAltPhone       = $_POST['chefAltPhone'];
    
    $chefAddressline1 = $_POST['chefAddressline1'];
    $chefAddressline1 = str_replace('"','\"',$chefAddressline1);
    $chefAddressline1 = str_replace("'","\'",$chefAddressline1);
    
    $chefAddressline2 = $_POST['chefAddressline2'];
    $chefAddressline2 = str_replace('"','\"',$chefAddressline2);
    $chefAddressline2 = str_replace("'","\'",$chefAddressline2);
    
    $chefCityID         = $_POST['chefCity'];
    
    $citySql      =  $mysqli->query("SELECT * FROM sm_city WHERE cityID=$chefCityID");
    $cityRow      = mysqli_fetch_array($citySql);
    $chefCityName = $cityRow['cityName'];

    $chefPincode        = $_POST['chefPincode'];
    
    $chefState            = $_POST['chefState'];
    
    $chefAboutSummary   = $_POST['chefAboutSummary'];
    $chefAboutSummary   = str_replace('"','\"',$chefAboutSummary);
    $chefAboutSummary   = str_replace("'","\'",$chefAboutSummary);
    
    
    $chefCulinaryDegree = $_POST['chefCulinaryDegree'];
    $chefExperience     = $_POST['chefExperience'];
    $chefInterestedIn   = $_POST['chefInterestedIn'];  
    $chefType           = $_POST['chefType'];
    
    $chefDOB            = $_POST['chefDOB'];
    $chefDOB            = date_create($chefDOB); 
    $chefDOB            = date_format($chefDOB, 'Y-m-d');
    
    $chefNationality    = $_POST['chefNationality'];
    
    $chefLanguagesSpoken = '';
    if(isset($_POST['chefLanguagesSpoken'])) {
        $chefLanguagesSpokenArr    = $_POST['chefLanguagesSpoken']; 
        $chefLanguagesSpoken       = json_encode($chefLanguagesSpokenArr, TRUE); 
    }

    $chefUSP = '';
    if(isset($_POST['chefUSP'])) {
        $chefUSPArr    = $_POST['chefUSP']; 
        if(count($chefUSPArr) > 0 && $chefUSPArr[0] != '') { $chefUSP  = json_encode($chefUSPArr, TRUE);  }
         if(count($chefUSPArr) == 0 ||  $chefUSPArr[0] == '') { $chefUSP = '';  }
    }

    $chefFeature = '';
    if(isset($_POST['chefFeature'])) {
        $chefFeatureArr    = $_POST['chefFeature']; 
        if(count($chefFeatureArr) > 0) { $chefFeature       = json_encode($chefFeatureArr, TRUE);   }
         if(count($chefFeatureArr) == 0) { $chefFeature = '';  }
    }

    // echo "<pre>"; print_r($_POST); exit;

    
    $chefAreasofexpertise = '';
    if(isset($_POST['chefAreasofexpertise'])) {
        $chefAreasofexpertiseArr = $_POST['chefAreasofexpertise']; 
        $chefAreasofexpertise    = json_encode($chefAreasofexpertiseArr, TRUE); 
    }
    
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
    
    
    $chefPincodeServed           = '';
    if(isset($_POST['chefPincodeServed'])) {
        $chefPincodeServedArr      = $_POST['chefPincodeServed'];
        $chefPincodeServed         = json_encode($chefPincodeServedArr, TRUE); 
    }

    $chefCityServed = '';
    if(isset($_POST['chefCityServed'])) {
        $chefCityServedArr      = $_POST['chefCityServed'];
        $chefCityServed         = json_encode($chefCityServedArr, TRUE); 
    }
    
    $chefHourlyCharges           = $_POST['chefHourlyCharges'];
    $chefMinimumSpend            = $_POST['chefMinimumSpend'];
    
    $chefDishesSupported = '';
    if(isset($_POST['chefDishesSupported'])) {
        $chefDishesSupportedArr      = $_POST['chefDishesSupported'];
        $chefDishesSupported         = json_encode($chefDishesSupportedArr, TRUE); 
    }
    
    $chefCookingVideo = $_POST['chefCookingVideo'];
    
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
    $chefExperience                    = $_POST['chefExperience'];
    $chefInterestedIn                  = $_POST['chefInterestedIn'];  
    $chefType                          = $_POST['chefType'];
    
    $bartenderHourlyCharges            = $_POST['bartenderHourlyCharges'];
    $nutritionistHourlyCharges         = $_POST['nutritionistHourlyCharges'];  
    $cookinghelpHourlyCharges          = $_POST['cookinghelpHourlyCharges'];
    
    $bartenderMinimumSpend             = $_POST['bartenderMinimumSpend'];
    $nutritionistMinimumSpend          = $_POST['nutritionistMinimumSpend'];  
    $cookinghelpMinimumSpend           = $_POST['cookinghelpMinimumSpend'];
    
    $chefAreasofexpertiseArr = array("bartenderHourlyCharges"=>"$bartenderHourlyCharges" , "nutritionistHourlyCharges"=>"$nutritionistHourlyCharges" , "cookinghelpHourlyCharges"=>"$cookinghelpHourlyCharges" , "bartenderMinimumSpend"=>"$bartenderMinimumSpend" , "nutritionistMinimumSpend"=>"$nutritionistMinimumSpend" , "cookinghelpMinimumSpend"=>"$cookinghelpMinimumSpend");
    $chefAreasofexpertiseDetails = json_encode($chefAreasofexpertiseArr,TRUE);
    
    $updateChef1 = $mysqli->query("UPDATE ppl_chef SET chefFirstName='$chefFirstName' , chefLastName='$chefLastName' , chefGender='$chefGender' , chefDOB='$chefDOB' , chefNationality='$chefNationality' , chefLanguagesSpoken='$chefLanguagesSpoken', chefAboutSummary='$chefAboutSummary', chefUSP='$chefUSP', chefFeature='$chefFeature' WHERE chefID='$chefID'");
    
    $updateChef2 = $mysqli->query("UPDATE ppl_chef SET  chefAltEmail='$chefAltEmail' , chefPhone='$chefPhone' , chefAltPhone='$chefAltPhone' , chefAddressline1='$chefAddressline1' , chefAddressline2='$chefAddressline2', chefCityID='$chefCityID', chefCityName='$chefCityName', chefPincode='$chefPincode', chefState='$chefState' WHERE chefID='$chefID'");
    
    $updateChef3 = $mysqli->query("UPDATE ppl_chef SET  chefType='$chefType', chefExperience='$chefExperience', chefInterestedIn='$chefInterestedIn', chefAreasofexpertise='$chefAreasofexpertise', chefAreasofexpertiseDetails='$chefAreasofexpertiseDetails' , chefCulinaryDegree='$chefCulinaryDegree' , chefAttendedPFTraining='$chefAttendedPFTraining' , chefCookingExperience='$chefCookingExperience'  WHERE chefID='$chefID'");
    
    $updateChef4 = $mysqli->query("UPDATE ppl_chef SET chefCityServed='$chefCityServed', chefPincodeServed='$chefPincodeServed', chefPreferredDays='$chefPreferredDays' , chefPreferredWorkTime='$chefPreferredWorkTime' , chefHourlyCharges='$chefHourlyCharges' , chefMinimumSpend='$chefMinimumSpend', chefDishesSupported='$chefDishesSupported' ,  chefCookingVideo='$chefCookingVideo' WHERE chefID='$chefID'");

    $availabilityModifiedDate = date('Y-m-d h:i:s'); 


    $availabilityDelete = $mysqli->query("UPDATE chef_availability SET  availabilityFlag='0' WHERE chefID='$chefID'");

    $availabilityUpdate = $mysqli->query("INSERT INTO chef_availability (chefID, availabilitySunday, availabilityMonday, availabilityTuesday, availabilityWednesday, availabilityThursday, availabilityFriday, availabilitySaturday, availabilityDetails, availabilityUpdatedIn, availabilityModifiedDate, availabilityFlag) VALUES ('$chefID', '$cpd1', '$cpd2', '$cpd3', '$cpd4', '$cpd5', '$cpd6', '$cpd7', '$chefPreferredDays', 'adm-edit-chef-profile', '$availabilityModifiedDate', '1')");


    if($updateChef1 == true && $updateChef2 == true && $updateChef3 == true && $updateChef4 == true) {
        header("Location: adm-edit-chef-profile.php?cuid=$chefUniqueID&upmsg=success"); exit; 
    }
    else {
        header("Location: adm-edit-chef-profile.php?cuid=$chefUniqueID&fmsg=failed"); exit;  }
    }
    
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="horizontal-menu-template-no-customizer">

<?php include('include-header.php'); ?>
<style>
    .light-style .select2-container--default .select2-selection--multiple .select2-selection__choice { color: white; background-color: var(--col-primary); }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove { color: #fff; opacity: unset; }
    .select2-results__option[role="option"][aria-selected="true"] { background-color: var(--col-primary); color: #fff; }
</style>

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
                    
                    <!-- Chef Edit Profile -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-12">
                                <a href="adm-chef-active.php"><h6 class="text-warning mb-3">&lt;&lt; back to manage profiles</h6></a>
                                <!--<a href="adm-chef-active.php"><h6 class="text-warning mb-3">&lt;&lt; back to manage profiles</h6></a>-->
                                <div class="card p-xl-4 p-2 mb-4">
                                    <div class="card-body">
                                        <h1 class="mb-4">Editing Chef <span class="h1 text-warning"><?php echo $chefFirstName."'s"; ?></span> Profile</h1>
                                        <h5 class="mb-4">Personal Info</h5>

                                        <?php if($msg != '') { ?>
                                   <!--<p class="text-success" style="text-align: center;"><?php echo $msg; ?></p>-->
                                   <div role="alert" class="alert alert-success mb-3 text-center"><?php echo $msg; ?></div>
                                   <?php } ?>
                                   <?php if($fmsg != '') { ?>
                                   <!--<p class="text-danger" style="text-align: center;"><?php echo $fmsg; ?></p>-->
                                   <div role="alert" class="alert alert-danger mb-3 text-center"><?php echo $fmsg; ?></div>
                                   <?php } ?>

                                         <form id="formAccountSettings" method="POST" name="editform" action="adm-edit-chef-profile.php" enctype="multipart/form-data" onsubmit="return registerValidation()">
                                       <input type="hidden" id="chefUniqueID" name="chefUniqueID" value="<?php echo $chefUniqueID; ?>" required/>
                                       <input type="hidden" id="chefID" name="chefID" value="<?php echo $chefID; ?>" required/>
                                            <div class="row">
                                                <div class="mb-3 col-md-6">
                                                    <label for="firstName" class="form-label">First Name</label>
                                                    <input class="form-control" type="text" id="chefFirstName" name="chefFirstName" value="<?php echo $chefFirstName; ?>" required/>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="lastName" class="form-label">Last Name</label>
                                                    <input class="form-control" type="text" name="chefLastName" id="chefLastName" value="<?php echo $chefLastName; ?>" required/>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label" for="gender">Gender</label>
                                                    <select id="chefGender" class="select2 form-select" name="chefGender" required>
                                                        <option value="">Select</option>
                                                        <option value="Male" <?php if($chefGender == 'Male') { echo 'selected'; } ?>>Male</option>
                                                        <option value="Female" <?php if($chefGender == 'Female') { echo 'selected'; } ?>>Female</option>
                                                        <option value="Other" <?php if($chefGender == 'Other') { echo 'selected'; } ?>>Other</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="dob" class="form-label">Date of Birth</label>
                                                    <input type="text" class="form-control" placeholder="YYYY-MM-DD" id="flatpickr-date" name="chefDOB" value="<?php echo $chefDOB; ?>" required/>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="nationality" class="form-label">Nationality</label>
                                                    <select id="chefNationality" name="chefNationality" class="select2 form-select" required>
                                                        <option value="">Select</option>
                                                         <?php $nationalitySql = $mysqli->query("SELECT * FROM sm_nationality WHERE nationalityStatus=1 AND nationalityFlag=1");
                                                            while($nationalityRow   = mysqli_fetch_array($nationalitySql)) {
                                                                $nationalityIDVal   = $nationalityRow['nationalityID'];
                                                                $nationalityNameVal = $nationalityRow['nationalityName']; ?>
                                                            <option value="<?php echo $nationalityIDVal; ?>" <?php if($nationalityIDVal == $chefNationality) { echo 'selected'; } ?>><?php echo $nationalityNameVal; ?></option>
                                                          <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="chefLanguagesSpoken" class="form-label">Language Spoken</label>
                                                    <select id="chefLanguagesSpoken" name="chefLanguagesSpoken[]" class="selectpicker w-100" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" required>
                                                        <?php
                                                        $smDBName = 'sm_languages_spoken'; $smFieldPrefix = 'languagesspoken';
                                                        $fieldID  = $smFieldPrefix.'ID';
                                                        $fieldName = $smFieldPrefix.'Name';
                                                        $fieldFlag = $smFieldPrefix.'Flag';
                                                        $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                        while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                            $smFieldName = $erpsmEachTableRow[$fieldName];
                                                            $smFieldID = $erpsmEachTableRow[$fieldID]; ?>
                                                        <option value="<?php echo $smFieldID; ?>" <?php if(in_array($smFieldID, $chefLanguagesSpokenArr)) { echo 'selected'; } ?>><?php echo $smFieldName; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="mb-3 col-md-12">
                                                    <label for="chefSummary" class="form-label">Summary</label>
                                                    <textarea class="form-control" name="chefAboutSummary" id="chefAboutSummary" rows="7" required><?php echo $chefAboutSummary; ?></textarea>
                                                </div>

                                                <div class="mb-3 col-md-6">
                                                    <label for="chefUSP" class="form-label">Unique selling proposition (USP) </label>
                                                    <select id="chefUSP" name="chefUSP[]" class="selectpicker w-100" data-style="btn-default" data-icon-base="ti" data-tick-icon="ti-check text-primary">
                                                          <option value="">Select USP</option>
                                                        <?php
                                                        $smDBName = 'sm_chef_usp'; $smFieldPrefix = 'chefusp';
                                                        $fieldID  = $smFieldPrefix.'ID';
                                                        $fieldName = $smFieldPrefix.'Name';
                                                        $fieldFlag = $smFieldPrefix.'Flag';
                                                        $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                        while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                            $smFieldName = $erpsmEachTableRow[$fieldName];
                                                            $smFieldID = $erpsmEachTableRow[$fieldID]; ?>
                                                        <option value="<?php echo $smFieldID; ?>" <?php if(in_array($smFieldID, $chefUSPArr)) { echo 'selected'; } ?>><?php echo $smFieldName; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>

                                                <div class="mb-3 col-md-6">
                                                    <label for="chefFeature" class="form-label">Feature</label>
                                                    <select id="chefFeature" name="chefFeature[]" class="selectpicker w-100" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary">
                                                        <!-- <option value="">Select Feature</option> -->
                                                        <?php
                                                        $smDBName = 'sm_chef_feature'; $smFieldPrefix = 'cheffeature';
                                                        $fieldID  = $smFieldPrefix.'ID';
                                                        $fieldName = $smFieldPrefix.'Name';
                                                        $fieldFlag = $smFieldPrefix.'Flag';
                                                        $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                        while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                            $smFieldName = $erpsmEachTableRow[$fieldName];
                                                            $smFieldID = $erpsmEachTableRow[$fieldID]; ?>
                                                        <option value="<?php echo $smFieldID; ?>" <?php if(in_array($smFieldID, $chefFeatureArr)) { echo 'selected'; } ?>><?php echo $smFieldName; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>

                                                <hr class="mt-3 mb-0" />
                                                <h5 class="mt-4 mb-3">Communication</h5>
                                                <div class="mb-3 col-md-6">
                                                    <label for="email" class="form-label">Email Address</label>
                                                    <input class="form-control" readonly type="email" id="chefEmail" name="chefEmail" value="<?php echo $chefEmail; ?>"/>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label" for="phoneNumber">Cell Number</label>
                                                    <div class="input-group input-group-merge">
                                                        <span class="input-group-text">(+1)</span>
                                                        <input type="text"  id="chefPhone" name="chefPhone" pattern="\d{10}" class="form-control" value="<?php echo $chefPhone; ?>" required title="Error: 10 digits are required."/>
                                                    </div>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="email" class="form-label">Secondary Email Address</label>
                                                    <input class="form-control" type="text" id="chefAltEmail"  name="chefAltEmail" onkeyup="chefAltEmailErrHide()" value="<?php echo $chefAltEmail; ?>"/>
                                                    <span style='color:var(--col-secondary);' id="chefAltEmailErr"></span>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label" for="phoneNumber">Secondary Cell Number</label>
                                                    <div class="input-group input-group-merge">
                                                        <span class="input-group-text">(+1)</span>
                                                        <input type="text" id="chefAltPhone" name="chefAltPhone" pattern="\d{10}" onkeyup="chefAltPhoneErrHide()" class="form-control" value="<?php echo $chefAltPhone; ?>"/>
                                                    </div>
                                                     <span style='color:var(--col-secondary);' id="chefAltPhoneErr"></span>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="chefAddressLine1" class="form-label">Address Line 1</label>
                                                    <input type="text" required class="form-control" id="chefAddressline1" name="chefAddressline1" value="<?php echo $chefAddressline1; ?>"/>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="chefAddressLine2" class="form-label">Address Line 2</label>
                                                    <input type="text" class="form-control" id="chefAddressline2" name="chefAddressline2" value="<?php echo $chefAddressline2; ?>"/>
                                                </div>
                                                <div class="mb-3 col-md-4">
                                                    <label for="chefCity" class="form-label">City</label>
                                                    <select type="text"  required class="select2 form-select"  id="chefCity" name="chefCity"/>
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
                                                
                                                <div class="mb-3 col-md-4">
                                                    <label for="chefPincode" class="form-label">Zip Code</label>
                                                    <select type="text" required class="select2 form-select" id="chefPincode" name="chefPincode" onchange="chefPincodeErrHide()">
                                                     <option value="" data-group="SHOW">---</option>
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

                                                <div class="mb-3 col-md-4">
                                                    <label for="chefState" class="form-label">State</label>
                                                    <select type="text" required class="select2 form-select" name="chefState" id="chefState">
                                                         <?php $stateSql = $mysqli->query("SELECT * FROM sm_state WHERE stateFlag=1");
                                                            while($stateRow   = mysqli_fetch_array($stateSql)) {
                                                                $stateIDVal   = $stateRow['stateID'];
                                                                $stateNameVal = $stateRow['stateName']; ?>
                                                            <option value="<?php echo $stateIDVal; ?>" <?php if($stateIDVal == $chefState) { echo 'selected'; } ?>><?php echo $stateNameVal; ?></option>
                                                          <?php } ?>
                                                    </select>
                                                </div>

                                                <hr class="mt-3 mb-0" />
                                                <h5 class="mt-4 mb-3">Experience</h5>
                                                <div class="mb-3 col-md-3">
                                                    <label for="chef-type" class="form-label">Service Setup</label>
                                                    <select id="chefType" name="chefType" required class="select2 form-select">
                                                        <option value="">Select</option>
                                                            <?php  $smDBName = 'sm_chef_type'; $smFieldPrefix = 'cheftype';
                                                            $fieldID  = $smFieldPrefix.'ID';
                                                            $fieldName = $smFieldPrefix.'Name';
                                                            $fieldFlag = $smFieldPrefix.'Flag'; 
                                                            $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                      while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                          $smFieldName = $erpsmEachTableRow[$fieldName];
                                                          $smFieldID = $erpsmEachTableRow[$fieldID]; ?>  
                                                    <option value="<?php echo $smFieldID; ?>" <?php if($smFieldID == $chefType) { echo "Selected"; } ?>><?php echo $smFieldName; ?></option>
                                                    <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="mb-3 col-md-2">
                                                    <label for="interested-in" class="form-label">Interested in</label>
                                                    <select id="chefInterestedIn" name="chefInterestedIn" required class="select2 form-select">
                                                        <option value="">Select</option>
                                                        <option value="Chef" <?php if($chefInterestedIn == 'Chef') { echo "Selected"; } ?>>Chef</option>
                                                        <option value="Party Helper" <?php if($chefInterestedIn == 'Party Helper') { echo "Selected"; } ?>>Party Helper</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3 col-md-2">
                                                    <label for="hourly-charges" class="form-label">Hourly Charges (in $)</label>
                                                    <input type="number" class="form-control" required id="chefHourlyCharges" name="chefHourlyCharges" value="<?php echo $chefHourlyCharges; ?>"/>
                                                </div>
                                                <div class="mb-3 col-md-3">
                                                    <label for="hourly-charges" class="form-label">Dishes Minimum Spend (in $)</label>
                                                    <input type="number" class="form-control" required id="chefMinimumSpend" name="chefMinimumSpend" value="<?php echo $chefMinimumSpend; ?>"/>
                                                </div>
                                                <div class="mb-3 col-md-2">
                                                    <label for="experience" class="form-label">Years of Experience</label>
                                                    <input type="text" required class="form-control" id="chefExperience" name="chefExperience" value="<?php echo $chefExperience; ?>" />
                                                </div>
                                                
                                                <div class="mb-3 col-md-4">
                                                    <label for="culinary-degree" class="form-label">Culinary Degree</label>
                                                    <select id="chefCulinaryDegree" name="chefCulinaryDegree" required class="select2 form-select">
                                                        <option value="">Select</option>
                                                        <option value="Yes" <?php if($chefCulinaryDegree == 'Yes') { echo "Selected"; } ?>>Yes</option>
                                                        <option value="No" <?php if($chefCulinaryDegree == 'No') { echo "Selected"; } ?>>No</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3 col-md-4">
                                                    <label for="platesfull-training" class="form-label">Attended Platesfull Training</label>
                                                    <select id="chefAttendedPFTraining" name="chefAttendedPFTraining" required class="select2 form-select">
                                                        <option value="">Select</option>
                                                        <option value="Yes" <?php if($chefAttendedPFTraining == 'Yes') { echo "Selected"; } ?>>Yes</option>
                                                        <option value="No" <?php if($chefAttendedPFTraining == 'No') { echo "Selected"; } ?>>No</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3 col-md-4">
                                                    <label for="chefAreasofexpertise" class="form-label">Service Type</label>
                                                    <select id="chefAreasofexpertise" name="chefAreasofexpertise[]" class="selectpicker w-100" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" required>
                                                    <?php
                                                    $smDBName = 'sm_areas_of_expertise'; $smFieldPrefix = 'areasofexpertise';
                                                    $fieldID  = $smFieldPrefix.'ID';
                                                    $fieldName = $smFieldPrefix.'Name';
                                                    $fieldFlag = $smFieldPrefix.'Flag';
                                                    $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                    while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                        $smFieldName = $erpsmEachTableRow[$fieldName];
                                                        $smFieldID = $erpsmEachTableRow[$fieldID]; ?>
                                                        <option value="<?php echo $smFieldID; ?>" <?php if(in_array($smFieldID,$chefAreasofexpertiseArr)) { echo "selected"; } ?>><?php echo $smFieldName; ?></option>
                                                    <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="mb-3 col-md-12">
                                                    <label for="cooking-experience" class="form-label">Cooking Experience</label>
                                                     <textarea type="text" rows="5" class="form-control" required id="chefCookingExperience" name="chefCookingExperience"/><?php echo $chefCookingExperience; ?></textarea>
                                                </div>
                                                <hr class="mt-3 mb-0" />
                                                <h5 class="mt-4 mb-3">Preference</h5>
                                                <div class="mb-3 col-md-6">
                                                    <label for="chefCityServed" class="form-label">Cities Served</label>
                                                    <select id="chefCityServed" name="chefCityServed[]" class="selectpicker w-100" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" required>
                                                        <?php
                                                        $citySql = $mysqli->query("SELECT * FROM sm_city WHERE cityFlag=1 AND cityStatus=1 AND cityForBooking=1");
                                                        while($cityRow   = mysqli_fetch_array($citySql)) {
                                                            $cityIDVal   = $cityRow['cityID'];
                                                            $cityNameVal = $cityRow['cityName']; ?>
                                                        <option value="<?php echo $cityIDVal; ?>" <?php if(in_array($cityIDVal,$chefCityServedArr)) { echo 'selected'; } ?>><?php echo $cityNameVal; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3 col-md-6">
                                                    <label for="chefPincodeServed" class="form-label">Postal Codes Served</label>
                                                    <select id="chefPincodeServed" name="chefPincodeServed[]" class="postal-code-multiple" multiple="multiple" required>
                                                        <?php
                                                        $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1 order by cityID");
                                                        while($postalcodeRow   = mysqli_fetch_array($postalcodeSql)) {
                                                            $postalcodeIDVal   = $postalcodeRow['postalcodeID'];
                                                            $postalcodeNameVal = trim($postalcodeRow['postalcodeName']);
                                                            $postalcodeArea = $postalcodeRow['postalcodeArea'];
                                                             $displayText = $postalcodeNameVal;
                                                            if (!empty($postalcodeArea)) {
                                                                $displayText .= " - " . $postalcodeArea;
                                                            } ?>
                                                        <option value="<?php echo $postalcodeIDVal; ?>"<?php if(in_array($postalcodeIDVal,$chefPincodeServedArr)) { echo ' selected'; } ?>><?php echo $displayText; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3 col-md-12">
                                                    <label for="chefDishesSupported" class="form-label">Dishes Supported</label>
                                                    <select name="chefDishesSupported[]" id="chefDishesSupported" class="selectpicker w-100" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" required>
                                                    <?php
                                                        $smDBName = 'sm_cuisines'; $smFieldPrefix = 'cuisines';
                                                        $fieldID  = $smFieldPrefix.'ID';
                                                        $fieldName = $smFieldPrefix.'Name';
                                                        $fieldFlag = $smFieldPrefix.'Flag'; 
                                                        $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                        while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                            $smFieldName = $erpsmEachTableRow[$fieldName];
                                                            $smFieldID = $erpsmEachTableRow[$fieldID]; ?>
                                                        <option value="<?php echo $smFieldID; ?>" <?php if(in_array($smFieldID, $chefDishesSupportedArr)) { echo "Selected"; } ?>><?php echo $smFieldName; ?></option>
                                                    <?php } ?>
                                                 </select>
                                                </div>
                                                
                                                <div class="mb-3 col-md-4">
                                                    <label for="chefPreferredDays1" class="form-label">Sunday Preferred Slots</label>
                                                    <select name="chefPreferredDays1[]" id="chefPreferredDays1" class="selectpicker w-100" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary">
                                                        <?php
                                                        $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
                                                        $fieldID  = $smFieldPrefix.'ID';
                                                        $fieldName = $smFieldPrefix.'Name';
                                                        $fieldFlag = $smFieldPrefix.'Flag';
                                                        $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                        while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                            $smFieldName = $erpsmEachTableRow[$fieldName];
                                                            $smFieldID = $erpsmEachTableRow[$fieldID];
                                                            $chefPreferredDays1Arr = explode(',', $chefPreferredDaysArr[1]); ?>
                                                        <option value="<?php echo $smFieldID; ?>" <?php if($chefPreferredDaysArr[1] != 'Not Available') { if(in_array($smFieldID, $chefPreferredDays1Arr)) { echo "Selected"; } } ?>><?php echo $smFieldName; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3 col-md-4">
                                                    <label for="chefPreferredDays2" class="form-label">Monday Preferred Slots</label>
                                                    <select name="chefPreferredDays2[]" id="chefPreferredDays2" class="selectpicker w-100" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary">
                                                    <?php
                                                    $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
                                                    $fieldID  = $smFieldPrefix.'ID';
                                                    $fieldName = $smFieldPrefix.'Name';
                                                    $fieldFlag = $smFieldPrefix.'Flag';
                                                    $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                    while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                        $smFieldName = $erpsmEachTableRow[$fieldName];
                                                        $smFieldID = $erpsmEachTableRow[$fieldID];
                                                        $chefPreferredDays2Arr = explode(',', $chefPreferredDaysArr[2]); ?>
                                                        <option value="<?php echo $smFieldID; ?>" <?php if($chefPreferredDaysArr[2] != 'Not Available') { if(in_array($smFieldID, $chefPreferredDays2Arr)) { echo "Selected"; } } ?>><?php echo $smFieldName; ?></option>
                                                    <?php } ?>
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3 col-md-4">
                                                    <label for="chefPreferredDays3" class="form-label">Tuesday Preferred Slots</label>
                                                    <select name="chefPreferredDays3[]" id="chefPreferredDays3" class="selectpicker w-100" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary">
                                                    <?php
                                                    $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
                                                    $fieldID  = $smFieldPrefix.'ID';
                                                    $fieldName = $smFieldPrefix.'Name';
                                                    $fieldFlag = $smFieldPrefix.'Flag';
                                                    $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                    while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                        $smFieldName = $erpsmEachTableRow[$fieldName];
                                                        $smFieldID = $erpsmEachTableRow[$fieldID];
                                                        $chefPreferredDays3Arr = explode(',', $chefPreferredDaysArr[3]); ?>
                                                        <option value="<?php echo $smFieldID; ?>" <?php if($chefPreferredDaysArr[3] != 'Not Available') { if(in_array($smFieldID, $chefPreferredDays3Arr)) { echo "Selected"; } } ?>><?php echo $smFieldName; ?></option>
                                                    <?php } ?>
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3 col-md-4">
                                                    <label for="chefPreferredDays4" class="form-label">Wednesday Preferred Slots</label>
                                                    <select name="chefPreferredDays4[]" id="chefPreferredDays4" class="selectpicker w-100" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary">
                                                    <?php
                                                    $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
                                                    $fieldID  = $smFieldPrefix.'ID';
                                                    $fieldName = $smFieldPrefix.'Name';
                                                    $fieldFlag = $smFieldPrefix.'Flag';
                                                    $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                    while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                        $smFieldName = $erpsmEachTableRow[$fieldName];
                                                        $smFieldID = $erpsmEachTableRow[$fieldID];
                                                        $chefPreferredDays4Arr = explode(',', $chefPreferredDaysArr[4]); ?>
                                                        <option value="<?php echo $smFieldID; ?>" <?php if($chefPreferredDaysArr[4] != 'Not Available') { if(in_array($smFieldID, $chefPreferredDays4Arr)) { echo "Selected"; } } ?>><?php echo $smFieldName; ?></option>
                                                    <?php } ?>
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3 col-md-4">
                                                    <label for="chefPreferredDays5" class="form-label">Thursday Preferred Slots</label>
                                                    <select name="chefPreferredDays5[]" id="chefPreferredDays5" class="selectpicker w-100" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary">
                                                    <?php
                                                    $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
                                                    $fieldID  = $smFieldPrefix.'ID';
                                                    $fieldName = $smFieldPrefix.'Name';
                                                    $fieldFlag = $smFieldPrefix.'Flag';
                                                    $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                    while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                        $smFieldName = $erpsmEachTableRow[$fieldName];
                                                        $smFieldID = $erpsmEachTableRow[$fieldID];
                                                        $chefPreferredDays5Arr = explode(',', $chefPreferredDaysArr[5]); ?>
                                                        <option value="<?php echo $smFieldID; ?>" <?php if($chefPreferredDaysArr[5] != 'Not Available') { if(in_array($smFieldID, $chefPreferredDays5Arr)) { echo "Selected"; } } ?>><?php echo $smFieldName; ?></option>
                                                    <?php } ?>
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3 col-md-4">
                                                    <label for="chefPreferredDays6" class="form-label">Friday Preferred Slots</label>
                                                    <select name="chefPreferredDays6[]" id="chefPreferredDays6" class="selectpicker w-100" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary">
                                                    <?php
                                                    $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
                                                    $fieldID  = $smFieldPrefix.'ID';
                                                    $fieldName = $smFieldPrefix.'Name';
                                                    $fieldFlag = $smFieldPrefix.'Flag';
                                                    $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                    while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                        $smFieldName = $erpsmEachTableRow[$fieldName];
                                                        $smFieldID = $erpsmEachTableRow[$fieldID];
                                                        $chefPreferredDays6Arr = explode(',', $chefPreferredDaysArr[6]); ?>
                                                        <option value="<?php echo $smFieldID; ?>" <?php if($chefPreferredDaysArr[6] != 'Not Available') { if(in_array($smFieldID, $chefPreferredDays6Arr)) { echo "Selected"; } } ?>><?php echo $smFieldName; ?></option>
                                                    <?php } ?>
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3 col-md-4">
                                                    <label for="chefPreferredDays7" class="form-label">Saturday Preferred Slots</label>
                                                    <select name="chefPreferredDays7[]" id="chefPreferredDays7" class="selectpicker w-100" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary">
                                                    <?php
                                                    $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
                                                    $fieldID  = $smFieldPrefix.'ID';
                                                    $fieldName = $smFieldPrefix.'Name';
                                                    $fieldFlag = $smFieldPrefix.'Flag';
                                                    $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                    while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                        $smFieldName = $erpsmEachTableRow[$fieldName];
                                                        $smFieldID = $erpsmEachTableRow[$fieldID];
                                                        $chefPreferredDays7Arr = explode(',', $chefPreferredDaysArr[7]); ?>
                                                        <option value="<?php echo $smFieldID; ?>" <?php if($chefPreferredDaysArr[7] != 'Not Available') { if(in_array($smFieldID, $chefPreferredDays7Arr)) { echo "Selected"; } } ?>><?php echo $smFieldName; ?></option>
                                                    <?php } ?>
                                                    </select>
                                                </div>
                                                
                                                <!--
                                                <div class="mb-3 col-md-6">
                                                    <label for="preferred-days" class="form-label">Preferred Days</label>
                                                         <select type="text" required class="select2 form-select" name="chefPreferredDays[]" id="chefPreferredDays" multiple data-multi-select>
                                                                <?php  $smDBName = 'sm_preferred_days'; $smFieldPrefix = 'preferreddays';
                                                                $fieldID  = $smFieldPrefix.'ID';
                                                                $fieldName = $smFieldPrefix.'Name';
                                                                $fieldFlag = $smFieldPrefix.'Flag'; 
                                                                $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                          while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                              $smFieldName = $erpsmEachTableRow[$fieldName];
                                                              $smFieldID = $erpsmEachTableRow[$fieldID]; ?>  
                                                        <option value="<?php echo $smFieldID; ?>" <?php if(in_array($smFieldID, $chefPreferredDaysArr)) { echo "Selected"; } ?>><?php echo $smFieldName; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="preferred-time-of-work" class="form-label">Preferred Time of Work</label>
                                                    <select type="text" required class="select2 form-select" name="chefPreferredWorkTime[]" id="chefPreferredWorkTime" multiple data-multi-select onchange="chefPreferredWorkTimeErrHide()">
                                                            <?php  $smDBName = 'sm_preferred_time_of_work'; $smFieldPrefix = 'preferredtimeofwork';
                                                            $fieldID  = $smFieldPrefix.'ID';
                                                            $fieldName = $smFieldPrefix.'Name';
                                                            $fieldFlag = $smFieldPrefix.'Flag'; 
                                                            $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                      while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                          $smFieldName = $erpsmEachTableRow[$fieldName];
                                                          $smFieldID = $erpsmEachTableRow[$fieldID]; ?>  
                                                    <option value="<?php echo $smFieldID; ?>" <?php if(in_array($smFieldID, $chefPreferredWorkTimeArr)) { echo "Selected"; } ?>><?php echo $smFieldName; ?></option>
                                                    <?php } ?>
                                                        </select>
                                                </div>
                                                -->
                                                <div class="mb-3 col-md-8">
                                                    <label for="cooking-video" class="form-label">Cooking Video Link</label>
                                                    <input class="form-control" type="text" id="chefCookingVideo" name="chefCookingVideo" value="<?php echo $chefCookingVideo; ?>"/>
                                                    <!-- <a class="text-warning" target="_blank" href="<?php echo $chefDocumentsFolder; ?><?php echo $chefCookingVideo; ?>"><?php echo $chefCookingVideo; ?></a> -->
                                                </div>
                                            
                                                <hr class="mt-3 mb-0" />
                                                <h5 class="mt-4 mb-3">Charges & Minimum Spends</h5>
                                                <?php //echo "<pre>"; print_r($chefAreasofexpertiseDetailsArr); ?>
                                                <div class="mb-3 col-md-4">
                                                    <label for="bartender-hourly-charges" class="form-label">Bartender Hourly Charges (in $)</label>
                                                    <input type="number" class="form-control" min="0"  required id="bartenderHourlyCharges" name="bartenderHourlyCharges" value="<?php echo $chefAreasofexpertiseDetailsArr['bartenderHourlyCharges']; ?>"/>
                                                </div>
                                                <div class="mb-3 col-md-4">
                                                    <label for="nutritionist-hourly-charges" class="form-label">Nutritionist/Dietician Hourly Charges (in $)</label>
                                                    <input type="number" class="form-control"  min="0" required id="nutritionistHourlyCharges" name="nutritionistHourlyCharges" value="<?php echo $chefAreasofexpertiseDetailsArr['nutritionistHourlyCharges']; ?>"/>
                                                </div>
                                                <div class="mb-3 col-md-4">
                                                    <label for="cooking-help-hourly-charges" class="form-label">Cooking Help Hourly Charges (in $)</label>
                                                    <input type="number" class="form-control" min="0" required id="cookinghelpHourlyCharges" name="cookinghelpHourlyCharges" value="<?php echo $chefAreasofexpertiseDetailsArr['cookinghelpHourlyCharges']; ?>"/>
                                                </div>
                                                <div class="mb-3 col-md-4">
                                                    <label for="bartender-minimum-spend" class="form-label">Bartender Minimum Spend (in $)</label>
                                                    <input type="number" class="form-control" min="0" required id="bartenderMinimumSpend" name="bartenderMinimumSpend" value="<?php echo $chefAreasofexpertiseDetailsArr['bartenderMinimumSpend']; ?>"/>
                                                </div>
                                                <div class="mb-3 col-md-4">
                                                    <label for="nutritionist-minimum-spend" class="form-label">Nutritionist/Dietician Minimum Spend (in $)</label>
                                                    <input type="number" class="form-control" min="0" required id="nutritionistMinimumSpend" name="nutritionistMinimumSpend" value="<?php echo $chefAreasofexpertiseDetailsArr['nutritionistMinimumSpend']; ?>"/>
                                                </div>
                                                <div class="mb-3 col-md-4">
                                                    <label for="cooking-help-minimum-spend" class="form-label">Cooking Help Minimum Spend (in $)</label>
                                                    <input type="number" class="form-control" min="0" required id="cookinghelpMinimumSpend" name="cookinghelpMinimumSpend" value="<?php echo $chefAreasofexpertiseDetailsArr['cookinghelpMinimumSpend']; ?>"/>
                                                </div>
                                            </div>
                                            
                                            <div class="mt-2 d-flex justify-content-end">
                                                <button class="btn btn-label-secondary me-2" onclick="history.back()">Cancel</button>
                                                <button type="submit" id="submit" name="submit" class="btn btn-primary">Save changes</button>
                                            </div>
                                        </form>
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


    <script type="text/javascript">
        function chefAltEmailErrHide(){
            document.getElementById("chefAltEmailErr").innerHTML = "";
        }
        function chefAltPhoneErrHide(){
            document.getElementById("chefAltPhoneErr").innerHTML = "";
        }
        
        function registerValidation() {
            var regEmail = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
            var chefEmail = document.getElementById("chefEmail").value;
            var chefAltEmail = document.getElementById("chefAltEmail").value;
            // if (chefAltEmail == "" || chefAltEmail == 0) {
            //     document.getElementById("chefAltEmailErr").innerHTML = "Please Enter Alternate Email ID...!";
            //     document.getElementById("chefAltEmail").focus();
            //     return false;
            // } 
            if (chefAltEmail != "" && chefEmail == chefAltEmail) {
                document.getElementById("chefAltEmailErr").innerHTML = "Please Enter Different Email ID...!";
                document.getElementById("chefAltEmail").focus();
                return false;
            } 
            if(chefAltEmail != "" && !regEmail.test(chefAltEmail)) {
                document.getElementById("chefAltEmailErr").innerHTML = "Invalid Email ID...!";
                document.getElementById("chefAltEmail").focus();
                return false;
            } 
        
            var regPhone = /^\d{10}$/;
            var chefPhone = document.getElementById("chefPhone").value;
            if (chefPhone == "" || chefPhone == 0) {
                document.getElementById("chefPhoneErr").innerHTML = "Please Enter Phone Number...!";
                document.getElementById("chefPhone").focus();
                return false;
            }
             if(chefPhone != "" && !regPhone.test(chefPhone)) {
                document.getElementById("chefPhoneErr").innerHTML = "Invalid Phone Number...!";
                document.getElementById("chefPhone").focus();
                return false;
            }  
            var chefAltPhone = document.getElementById("chefAltPhone").value;
            // if (chefAltPhone == "" || chefAltPhone == 0) {
            //     document.getElementById("chefAltPhoneErr").innerHTML = "Please Enter Alternate Phone Number...!";
            //     document.getElementById("chefAltPhone").focus();
            //     return false;
            // }
            if (chefAltPhone != "" && chefPhone == chefAltPhone) {
                document.getElementById("chefAltPhoneErr").innerHTML = "Please Enter Different Phone Number...!";
                document.getElementById("chefAltPhone").focus();
                return false;
            }
            if(chefAltPhone != "" && !regPhone.test(chefAltPhone)) {
                document.getElementById("chefAltPhoneErr").innerHTML = "Invalid Phone Number...!";
                document.getElementById("chefAltPhone").focus();
                return false;
            }
            
            return true;
        } 
    </script>

    <script> 
        $(function(){
            $('#chefCity').on('change', function(){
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
            $('#chefCity').trigger('change');
        });
    </script>

    <script>
      // tinymce.init({ 
      //   selector: 'textarea#chefAboutSummary',
      //   menubar: 'edit view format'
      // });
      
    $(document).ready(function() {
        $('.postal-code-multiple').select2({
            closeOnSelect: false
        });
    });
    </script>
</body>
</html>
