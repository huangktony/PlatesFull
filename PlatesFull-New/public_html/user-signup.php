<?php
    include('include-config.php');
    
    if(isset($_SESSION['pf-customerDetails']) && !isset($_GET['action'])) { 
        header("Location: $pgl_myaccount"); exit;
    }

    if(isset($_POST['signupsubmit'])) {
        $customerTitle        = "";
        $customerUsername     = trim($_REQUEST['customerEmail']);
        $customerPassword     = trim($_REQUEST['customerPassword']);
        $customerFirstName    = trim($_REQUEST['customerFirstName']); 
        $customerLastName     = trim($_REQUEST['customerLastName']);

        $customerFirstName1 = strtolower(preg_replace('/\s+/', '', $_REQUEST['customerFirstName']));
        $customerLastName1  = strtolower(preg_replace('/\s+/', '', $_REQUEST['customerLastName']));

        if($customerFirstName1 === $customerLastName1) { //if($customerFirstName == $customerLastName){
            header("Location: ".$pgl_user_signup."/failed"); exit;
        }

        $customerEmail        = trim($_REQUEST['customerEmail']);
        $customerPhone        = trim($_REQUEST['customerPhone']);

        $customerAddressline1 = trim($_REQUEST['customerAddressline1']); 
        $customerAddressline1 = str_replace('"','\"',$customerAddressline1);
        $customerAddressline1 = str_replace("'","\'",$customerAddressline1);

        $customerAddressline2 = trim($_REQUEST['customerAddressline2']); 
        $customerAddressline2 = str_replace('"','\"',$customerAddressline2);
        $customerAddressline2 = str_replace("'","\'",$customerAddressline2);

        $customerCityID     = trim($_REQUEST['customerCityID']);

        $citySql       =  $mysqli->query("SELECT * FROM sm_city WHERE cityID=$customerCityID");
        $cityRow       = mysqli_fetch_array($citySql);
        $cityNameVal   = $cityRow['cityName'];
        

        $customerCityName    = $cityNameVal;
        $customerState       = trim($_REQUEST['customerState']);
        $customerPincode     = trim($_REQUEST['reqEventLocation']);
        $customerCountry     = trim($_REQUEST['customerCountry']);
        $customerCreatedDate = date('Y-m-d h:i:s');
      
        $customerPasswordHash = password_hash($customerPassword, PASSWORD_DEFAULT); 
    
        $customerUniqueID     = substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,5);
        $customerUniqueID     = strtolower($customerUniqueID);
    
        $customerReferralCode = substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,10);
        $customerReferralCode = strtoupper($customerReferralCode);
     
        $otpNumber            = rand('1000','9999'); 
        $customerEmailOTP     = rand('1000','9999');
        
        $customerAltEmail = $customerProfilePic = "";
        $customerWishlist = $customerCart = "";

        $customerProofImage = '';
        $customerDocumentsFolder = 'customer-documents/';
        if(isset($_FILES["customerIDProof"]["name"]) && $_FILES["customerIDProof"]["name"] != "") {
            $customerIDProofImageEpx = explode(".", $_FILES["customerIDProof"]["name"]);
            $customerProofImage = 'customerproof-'.$customerUniqueID.'-'.rand('1000','9999').'.'.end($customerIDProofImageEpx);
            move_uploaded_file($_FILES["customerIDProof"]["tmp_name"], $customerDocumentsFolder . $customerProofImage);
        }
    
        $customerSql   = $mysqli->query("SELECT * FROM ppl_customer WHERE customerUsername LIKE '$customerUsername' AND customerFlag=1");
        $customerCount = mysqli_num_rows($customerSql); 
        if($customerCount == 1) {
            header("Location: ".$pgl_user_signup."/existing"); exit; 
        }  

        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $customerFirstName, $fname);
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $customerLastName, $lname);
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $customerAddressline1, $addr1);
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $customerAddressline2, $addr2);
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $customerCityName, $cityname);

        if(count($fname[0]) != 0 || count($lname[0]) != 0 || count($addr1[0]) != 0 || count($addr2[0]) != 0 || count($cityname[0]) != 0) {
            header("Location: ".$pgl_user_signup."/failed"); exit;
        }

       if($customerPincode == 0 || $customerPincode == '') {
           header("Location: ".$pgl_user_signup."/failed"); exit;
       }

        if(count($fname[0]) == 0 && count($lname[0]) == 0 && count($addr1[0]) == 0 && count($addr2[0]) == 0 && count($cityname[0]) == 0) {
            
            $customerSql = $mysqli->query("INSERT INTO ppl_customer (customerUsername, customerPassword, customerPasswordHash, customerTitle, customerFirstName, customerLastName, customerEmail, customerAltEmail, customerPhone, customerAddressline1, customerAddressline2, customerCityID, customerCityName, customerState, customerPincode, customerCountry, customerProfilePic, customerProofImage, customerSignupDate, customerUniqueID, customerMobileOTP, customerMobileVerified, customerEmailOTP, customerEmailVerified, customerSignupVerified, customerReferralCode, customerWishlist, customerCart, customerActive, customerCreatedDate, customerStatus, customerFlag) VALUES ('$customerUsername', '$customerPassword', '$customerPasswordHash' , '$customerTitle', '$customerFirstName', '$customerLastName', '$customerEmail', '$customerAltEmail', '$customerPhone', '$customerAddressline1', '$customerAddressline2', '$customerCityID' , '$customerCityName', '$customerState', '$customerPincode', '$customerCountry', '$customerProfilePic',   '$customerProofImage' , '$customerCreatedDate', '$customerUniqueID', '$otpNumber', 'No', '$customerEmailOTP', 'No', 'No',  '$customerReferralCode', '$customerWishlist', '$customerCart' , 'Active', '$customerCreatedDate', '1', '1')");
            $customerLastID =  $mysqli->insert_id;
    
            if($customerSql == true) {
                $customerSql = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID=$customerLastID AND customerFlag=1 AND customerActive='Active'");
                $customerRow = mysqli_fetch_assoc($customerSql);
    
                // Login history start
                $loginhistoryIP         = $_SERVER['REMOTE_ADDR'];
                $loginhistoryDateTime   = date("Y-m-d H:i:s");
                $loginhistoryDetails    = $_SERVER['HTTP_USER_AGENT'];
                $loginBy                = 'Customer';
                $isMob     = is_numeric(strpos(strtolower($_SERVER["HTTP_USER_AGENT"]), "mobile")); 
                $isTab     = is_numeric(strpos(strtolower($_SERVER["HTTP_USER_AGENT"]), "tablet")); 
                if($isMob) {  if($isTab) {  $loginhistoryDevice  = 'Tablet'; } else { $loginhistoryDevice = 'Mobile';  } }
                else { $loginhistoryDevice = 'Desktop'; }
                $loginhistoryBrowser    = getBrowser();
                $loginhistoryOS         = getOS();
                $loginhistoryAction     = 'Login';
                // Login history end
             
                $verifyLink   = '<a href="'.$pgl_verify_email.'/'.$customerLastID.'/'.$customerUniqueID.'">Click here To Verify</a>';
            
                $from       = "Platesfull <webmaster@platesfull.com>";
                $to         = $customerUsername;
                $subject    = "Verify your Email - Platesfull";
                $headers    = "MIME-Version: 1.0" . "\r\n";
                $headers    .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                $headers    .= 'From: Platesfull <webmaster@platesfull.com>' . "\r\n";
                $headers    .= 'Cc: info@platesfull.com' . "\r\n";

                $stateSql        = $mysqli->query("SELECT * FROM sm_state WHERE stateID=$customerState");
                $stateRow        = mysqli_fetch_array($stateSql);
                $stateNameVal    = $stateRow['stateName'];

                $customerCountry = $customerRow['customerCountry'];
                $countrySql      = $mysqli->query("SELECT * FROM sm_country WHERE countryID='$customerCountry' AND countryFlag=1");
                $countryRow      = mysqli_fetch_array($countrySql); 
                $countryName     = $countryRow['countryName'];

                $postalcodeName = '';
                if($customerPincode > 0) {
                    $postalcodeSql   = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID=$customerPincode");
                    $postalcodeRow   = mysqli_fetch_array($postalcodeSql);
                    $postalcodeName  = $postalcodeRow['postalcodeName']; 
                }
                
                $fullAddress = '';
                $fullAddress .= $customerAddressline1.'<br>';
                if($customerAddressline2 != '') { $fullAddress .= $customerAddressline2.'<br>'; }
                $fullAddress .= $customerCityName.' - '.$postalcodeName.'<br>';
                $fullAddress .= $stateNameVal.'<br>';
                $fullAddress .= $countryName.'<br>';
                
               include('mc-welcome-to-platesfull.php');
                header("Location: ".$pgl_user_signup."/success"); exit;
            }

            if($customerSql == false) {
              header("Location: ".$pgl_user_signup."/failed"); exit;
            }
        }
    }
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Sign Up | Platesfull</title>
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'success') {?>
    <meta http-equiv = "refresh" content = "15; url = <?php echo $domainName; ?>" />
    <?php } ?>

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo FAVICON; ?>">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/select2.min.css"/>
    <style>
        .select2-container--default .select2-selection--single { line-height: 48px; border: none; transition: 0.5s ease; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { display: none; }
        .select2-container--default .select2-selection--single .select2-selection__rendered { color: var(--col-text); }
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable { background-color: var(--col-text); color: white; }
    </style>
    
    <!-- Password Validation -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/pass-validate.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/auto-suggestion.css">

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
                <div class="auth-page">
                    <div class="auth-img">
                        <img src="<?php echo $domainName; ?>/assets/img/others/chef2.png">
                    </div>
                    <div class="form-content">
                            
                        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'success') { ?>
                        <div class="col-lg-12">
                            <div class="banner-text">
                                <h2 class="mb-3">Welcome to Platesfull!!</h2>
                                <h6 class="mb-3">Thank you for signing up with us.</h6>
                                <p class="mb-2">We've e-mailed you instructions to verify your email id. You should be receiving it shortly.</p>
                                <p class="mb-2">Check your registered mail inbox and click the link to verify your email id.</p>
                                <p class="mb-2">If you don't receive an email, please make sure you've entered your email address correctly, and check your spam/junk folder.</p>
                                <small>You'll be re-directed to home page in <b>15 seconds</b>...</small>
                            </div>
                        </div>
                        <?php } ?>

                        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'existing') { ?>
                        <div class="alert alert-warning alert-container mb-3" role="alert">Email-ID already registered with us. Try again with another Email-ID !!</div>
                        <?php } ?>

                        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'failed') { ?>
                        <div class="alert alert-danger alert-container mb-3" role="alert">Something went wrong. Try Again !!</div>
                        <?php } ?>

                        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'failedn') { ?>
                        <div class="alert alert-danger alert-container mb-3" role="alert">Something went wrong. Try Again !!</div>
                        <?php } ?>

                        <?php if( (!isset($_GET['msg'])) || (isset($_GET['msg']) && $_GET['msg'] != 'success') ) { ?>
                        <form class="form-signup" name="form-signup" id="form-signup" enctype="multipart/form-data" action="<?php echo $pgl_user_signup; ?>" method="POST" onsubmit="return registerValidation()">
                            
                            <div class="form-title">
                                <h1>Create New Account</h1>
                                <p>Please enter below details to register</p>
                                <p class="text-end fst-italic">* all fields are mandatory</p>
                            </div>

                            <div class="row row-cols-xl-2 align-items-center">
                                <div class="form-input">
                                    <label for="firstname">First Name <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box">
                                        <input class="input" type="text" name="customerFirstName" id="customerFirstName" onkeyup="customerFirstNameErrHide()">
                                    </div>
                                     <span style='color:var(--col-secondary);' id="customerFirstNameErr"></span>
                                </div>
                                <div class="form-input">
                                    <label for="lastname">Last Name <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box">
                                        <input class="input" type="text" name="customerLastName" id="customerLastName" onkeyup="customerLastNameErrHide()">
                                    </div>
                                     <span style='color:var(--col-secondary);' id="customerLastNameErr"></span>
                                </div>
                            </div>
                            <div class="form-input">
                                <label for="email">Email Address <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input class="input" type="text" name="customerEmail" id="customerEmail" onkeyup="customerEmailErrHide()">
                                </div>
                                 <span style='color:var(--col-secondary);' id="customerEmailErr"></span>
                            </div>
                            <div class="form-input">
                                <label for="phone">Phone No <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-group input-group-merge input-box">
                                    <span class="input-group-text">(+1)</span>
                                    <input class="form-control" type="text"  name="customerPhone" id="customerPhone" onkeyup="customerPhoneErrHide()">
                                </div>
                                 <span style='color:var(--col-secondary);' id="customerPhoneErr"></span>
                            </div>
                            <div class="form-input">
                                <label>Address Line 1 <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input type="text" class="input" name="customerAddressline1" id="customerAddressline1" placeholder="Ex: Apartment Name & Unit No" onkeyup="customerAddressline1ErrHide()">
                                </div>
                                 <span style='color:var(--col-secondary);' id="customerAddressline1Err"></span>
                            </div>
                            <div class="form-input">
                                <label>Address Line 2</label>
                                <div class="input-box">
                                    <input type="text" class="input" name="customerAddressline2" id="customerAddressline2" placeholder="" onkeyup="customerAddressline2ErrHide()">
                                </div>
                                 <span style='color:var(--col-secondary);' id="customerAddressline2Err"></span>
                            </div>
                            <div class="form-input">
                                <label>City <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <select type="text" class="input form-field citySearch" style="width: 100%;"  id="customerCityID" name="customerCityID" onchange="customerCityNameErrHide()">
                                        <option value=""></option>
                                        <?php
                                            $smDBNameCity    = 'sm_city'; $smFieldPrefix = 'city';
                                            $fieldID     = $smFieldPrefix.'ID';
                                            $fieldName   = $smFieldPrefix.'Name';
                                            $fieldFlag   = $smFieldPrefix.'Flag'; 
                                            $fieldStatus = $smFieldPrefix.'Status';
                                            $a = 1;
                                            $erpsmSqlEachTable = $mysqli->query("SELECT C.*, S.statecode  FROM $smDBNameCity C inner join sm_state S on (C.stateID=S.stateID) WHERE $fieldFlag=1 AND $fieldStatus=1 AND cityForSignup=1 order by cityName");
                                            while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                $smFieldName = $erpsmEachTableRow[$fieldName];
                                                $smFieldID = $erpsmEachTableRow[$fieldID];
                                                $statecode=$erpsmEachTableRow['statecode'];
                                                    $displayText = $smFieldName;
                                                            if (!empty($statecode)) {
                                                            $displayText .= " - " . $statecode;}
                                        ?>  
                                      <option value="<?php echo $smFieldID; ?>" data-state-id="<?php echo $erpsmEachTableRow['stateID']; ?>"> <?php echo $displayText; ?></option>
                                        <?php echo "<!-- stateID = " . $erpsmEachTableRow['stateID'] . " -->"; ?><?php } ?>
                                    </select>
                                </div>
                                <span style='color:var(--col-secondary);' id="customerCityNameErr"></span>
                            </div>
                            <div class="form-input">
                                <label for="city">Postal Code <sup style="top: -1.25em;">*</sup></label>
                                <!--
                                <div class="input-box select">
                                    <input type="text" class="input form-field" id="customerPincode" name="customerPincode" placeholder="Enter Postal Code" autocomplete="off" disabled onkeyup="customerCityErrHide()">
                                    <div id="suggestionsBox" class="suggestions-box"></div>
                                    <input type="hidden" id="reqEventLocation" name="reqEventLocation">
                                </div>
                                -->
                                <div class="input-box select">
                                    <select type="text" class="input form-field" id="reqEventLocation" name="reqEventLocation" onchange="customerPincodeErrHide()">
                                        <option value="" data-group="SHOW">Select</option>
                                        <?php $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1");
                                        while($postalcodeRow   = mysqli_fetch_array($postalcodeSql)) {
                                            $postalcodeIDVal   = $postalcodeRow['postalcodeID'];
                                            $postalcodeNameVal = $postalcodeRow['postalcodeName'];
                                            $postalcodeArea = $postalcodeRow['postalcodeArea'];
                                            $pccityID = $postalcodeRow['cityID']; ?>
                                        <option data-group='<?php echo $pccityID; ?>' value="<?php echo $postalcodeIDVal; ?>"><?php echo $postalcodeNameVal; ?></option>
                                      <?php } ?>
                                    </select>
                                </div>
                                <span style='color:var(--col-secondary);' id="customerCityErr"></span>
                            </div>
                            
                            <div class="row row-cols-xl-2 align-items-center">
                                <div class="form-input">
                                    <label>State <sup style="top: -1.25em;">*</sup></label> 
                                    <div class="input-box select">
                                        <select type="text" class="input form-field" name="customerState" id="customerState" onchange="customerStateErrHide()">
                                            <option value="">Select</option>
                                            <?php $stateSql = $mysqli->query("SELECT * FROM sm_state WHERE stateFlag=1");
                                                while($stateRow   = mysqli_fetch_array($stateSql)) {
                                                    $stateIDVal   = $stateRow['stateID'];
                                                    $stateNameVal = $stateRow['stateName']; ?>
                                            <option data-state-id='<?php echo $stateIDVal; ?>' value="<?php echo $stateIDVal; ?>" ><?php echo $stateNameVal; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <span style='color:var(--col-secondary);' id="customerStateErr"></span>
                                </div>
                                <div class="form-input">
                                    <label for="country">Country <sup style="top: -1.25em;">*</sup></label>
                                    <div class="input-box select">
                                        <select class="input form-field fs-6" aria-label="addr-country"  id="customerCountry" name="customerCountry" onchange="customerCountryErrHide()">
                                        <?php
                                            $countrySql = $mysqli->query("SELECT * FROM sm_country WHERE countryFlag=1");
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
                            
                            <div class="form-input" style="display: none;">
                                <label>ID Proof <p>(Accept -.pdf, .jpg, .jpeg, .png only)</p><span>Max - 2MB</span></label>
                                <div class="input-box">
                                    <input type="file" class="input" name="customerIDProof" id="customerIDProof" accept=".jpg, .png, .jpeg, .pdf" onchange="customerIDProofErrHide()">
                                </div>
                                <label><p>note: any govt. issued like driver's license</p></label>
                                <span style='color:var(--col-secondary);' id="customerIDProofErr"></span>
                            </div>
                        
                            <div class="form-input">
                                <label for="phone">Password <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input class="input" type="password" name="customerPassword" id="customerPassword"  onkeyup="customerPasswordErrHide()">
                                </div>
                                <span style='color:var(--col-secondary);' id="passwordErr"></span>
                            </div>
                            <div id="pwdmsg" class="p-3 mb-3">
                                <p class="text-start mb-2">Password must contain the following:</p>
                                <p id="letter" class="invalid text-start ms-5 mb-1">a <b>lowercase</b> letter</p>
                                <p id="capital" class="invalid text-start ms-5 mb-1">a <b>capital (uppercase)</b> letter</p>
                                <p id="number" class="invalid text-start ms-5 mb-1">a <b>number</b></p>
                                <p id="length" class="invalid text-start ms-5 mb-1">minimum <b>12 characters</b></p>
                            </div>
                            <div class="form-input">
                                <label for="phone">Re-type Password <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input class="input" type="password" name="customerRetypePassword" id="customerRetypePassword"  onkeyup="customerPassword1ErrHide()">
                                </div>
                                <span style='color:var(--col-secondary);' id="passwordErr1"></span>
                            </div>
                            <div class="form-checkbox">
                                <input type="checkbox" id='iagree' onclick="iagreeErrHide()">
                                <span>I am at least 21 years old and accept the online <a target="_blank" href="<?php echo $pgl_terms; ?>">Terms & Conditions</a>. <sup style="top: -1.25em;">*</sup></span>
                            </div>
                            <span style='color:var(--col-secondary);' id="iagreeErr"></span>
                            
                            <div class="row row-cols-xl-2">
                                <div class="d-flex flex-column gap-2 mt-lg-0 mt-3">
                                    <label for="recaptcha"></label>
                                    <div class="g-recaptcha" id="g-recaptcha" data-sitekey="<?php echo SITE_KEY; ?>"></div>
                                    <span class="text-center text-danger text-center text-left help-block" id="errMsg"></span>
                                </div>
                            </div>
                            
                            <div class="form-link">
                                <button type="submit" id="signupsubmit"  name="signupsubmit" class="btn btn-dark">Sign Up</button>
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
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <script src="<?php echo $domainName; ?>/js/select2.min.js"></script>
    <!---->
    
    <!-- Password Validation -->
    <script src="<?php echo $domainName; ?>/js/pass-validate.js"></script>
    
    <script src='https://www.google.com/recaptcha/api.js'></script>
    <script src="<?php echo $domainName; ?>/js/gcaptcha.js"></script>

    <script> 
        $(function() {
            $('#customerCityID').on('change', function() {
                var val = $(this).val();
                var sub = $('#reqEventLocation');
        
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
            $('#customerCityID').trigger('change');
        });
    </script>
    
    <script type="text/javascript">
        function customerFirstNameErrHide(){
            document.getElementById("customerFirstNameErr").innerHTML = "";
        }
        function customerLastNameErrHide(){ 
            document.getElementById("customerLastNameErr").innerHTML = "";
        }
        function customerEmailErrHide(){
            document.getElementById("customerEmailErr").innerHTML = "";
        }
        function customerPhoneErrHide(){
            document.getElementById("customerPhoneErr").innerHTML = "";
        }
        function customerAddressline1ErrHide(){
            document.getElementById("customerAddressline1Err").innerHTML = ""; 
        }
        function customerAddressline2ErrHide(){
            document.getElementById("customerAddressline2Err").innerHTML = ""; 
        }
        function customerCityNameErrHide(){
            document.getElementById("customerCityNameErr").innerHTML = ""; 
        }
        function customerPincodeErrHide(){
            document.getElementById("customerCityErr").innerHTML = ""; 
        }
        function customerStateErrHide(){
            document.getElementById("customerStateErr").innerHTML = "";
        }
        function customerCityErrHide(){
            document.getElementById("customerCityErr").innerHTML = "";
        }
        function customerCountryErrHide(){
            document.getElementById("customerCountryErr").innerHTML = "";
        }
        function customerIDProofErrHide(){
            document.getElementById("customerIDProofErr").innerHTML = "";
        }
        function customerPasswordErrHide(){
         document.getElementById("passwordErr").innerHTML = "";
        }
        function customerPassword1ErrHide(){
         document.getElementById("passwordErr1").innerHTML = "";
         }
        function iagreeErrHide(){
             document.getElementById("iagreeErr").innerHTML = "";
        }

        function registerValidation(){

            var regName = /^[a-zA-Z .]+$/;
            var customerFirstName = document.getElementById("customerFirstName").value;
            if (customerFirstName == "" || customerFirstName == 0) {
            document.getElementById("customerFirstNameErr").innerHTML = "Please Enter First Name...!";
            document.getElementById("customerFirstName").focus();
            return false; 
            } 
            if(!regName.test(customerFirstName)) {
            document.getElementById("customerFirstNameErr").innerHTML = "Invalid First Name...!";
            document.getElementById("customerFirstName").focus();
            return false; 
            } 
            var customerLastName = document.getElementById("customerLastName").value;
            if (customerLastName == "" || customerLastName == 0) {
            document.getElementById("customerLastNameErr").innerHTML = "Please Enter Last Name...!";
            document.getElementById("customerLastName").focus();
            return false;
            } 
            if(!regName.test(customerLastName)) {
            document.getElementById("customerLastNameErr").innerHTML = "Invalid Last Name...!";
            document.getElementById("customerLastName").focus();
            return false;
            }
            
            if (customerFirstName.trim().toLowerCase() === customerLastName.trim().toLowerCase()) {
                document.getElementById("customerLastNameErr").innerHTML = "First and Last should not be the same ...!";
                document.getElementById("customerLastName").focus();
                return false;
            }
            
            var regEmail = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
            var customerEmail = document.getElementById("customerEmail").value;
            if (customerEmail == "" || customerEmail == 0) {
            document.getElementById("customerEmailErr").innerHTML = "Please Enter Email ID...!";
            document.getElementById("customerEmail").focus();
            return false;
            }
            if(!regEmail.test(customerEmail)) {
            document.getElementById("customerEmailErr").innerHTML = "Invalid Email ID...!";
            document.getElementById("customerEmail").focus();
            return false;
            } 
            var regPhone = /^\d{10}$/;
            var customerPhone = document.getElementById("customerPhone").value;
            if (customerPhone == "" || customerPhone == 0) {
            document.getElementById("customerPhoneErr").innerHTML = "Please Enter Phone Number...!";
            document.getElementById("customerPhone").focus();
            return false;
            }
            if(!regPhone.test(customerPhone)) {
            document.getElementById("customerPhoneErr").innerHTML = "Invalid Phone Number...!";
            document.getElementById("customerPhone").focus();
            return false;
            }  
            
            const regAddress = /<script\b[^>]*>([\s\S]*?)<\/script\b[^>]*>/gm;
            var customerAddressline1 = document.getElementById("customerAddressline1").value;
            if (customerAddressline1 == "" || customerAddressline1 == 0) {
            document.getElementById("customerAddressline1Err").innerHTML = "Please Enter Address Line 1...!";
            document.getElementById("customerAddressline1").focus();
            return false;
            } 
            if(regAddress.test(customerAddressline1)) {
            document.getElementById("customerAddressline1Err").innerHTML = "Invalid Address Line 1...!";
            document.getElementById("customerAddressline1").focus();
            return false;
            } 
            
            var customerAddressline2 = document.getElementById("customerAddressline2").value;
            if(regAddress.test(customerAddressline2)) {
            document.getElementById("customerAddressline2Err").innerHTML = "Invalid Address Line 2...!";
            document.getElementById("customerAddressline2").focus();
            return false;
            }
            
            var customerCityID = document.getElementById("customerCityID").value;
            if (customerCityID == "" || customerCityID == 0) {
            document.getElementById("customerCityNameErr").innerHTML = "Please Select City...!";
            document.getElementById("customerCityID").focus();
            return false;
            } 
            if(regAddress.test(customerCityID)) {
            document.getElementById("customerCityNameErr").innerHTML = "Invalid City...!";
            document.getElementById("customerCityID").focus();
            return false;
            }
            
            var customerPincode = document.getElementById("reqEventLocation").value;
            if (customerPincode == "" || customerPincode == 0) {
            document.getElementById("customerCityErr").innerHTML = "Please Select Postal Code...!";
            document.getElementById("reqEventLocation").focus();
            return false;
            } 
            
            var customerState = document.getElementById("customerState").value;
            if (customerState == "" || customerState == 0) {
            document.getElementById("customerStateErr").innerHTML = "Please Select state...!";
            document.getElementById("customerState").focus();
            return false;
            } 
            
            var customerCountry = document.getElementById("customerCountry").value;
            if (customerCountry == "" || customerCountry == 0) {
            document.getElementById("customerCountryErr").innerHTML = "Please Select country...!";
            document.getElementById("customerCountry").focus();
            return false;
            } 
            var re = /(\.jpg|\.pdf|\.png|\.jpeg)$/i;
            
            var customerIDProof = document.getElementById("customerIDProof").value;
            var customerpass = document.getElementById("customerPassword").value;
            
            if (customerpass == '' || customerpass == 0) {
            document.getElementById("passwordErr").innerHTML = "Please Enter Password...!!!";
            return false;
            } 
            else if (customerpass.length < 12) {
            document.getElementById("passwordErr").innerHTML = "Password must contain minimum of 12 characters...!!!";
            return false;
            } 
            else if (customerpass.search(/[a-z]/) < 0) {
            document.getElementById("passwordErr").innerHTML = "Password must contain atleast one lower case letter...!!!";
            return false;
            } 
            else if(customerpass.search(/[A-Z]/) < 0) {
            document.getElementById("passwordErr").innerHTML = "Password must contain atleast one upper case letter...!!!";
            return false;
            } 
            else if (customerpass.search(/[0-9]/) < 0) {
            document.getElementById("passwordErr").innerHTML = "Password must contain atleast one number...!!!";
            return false;
            }
            else {
             document.getElementById("passwordErr").innerHTML = "";
            }
            
            var password = document.getElementById("customerPassword").value;
            var confirmPassword = document.getElementById("customerRetypePassword").value;
            if (password != confirmPassword) {
            document.getElementById("passwordErr1").innerHTML = "Passwords do not match...!";
            return false;
            }
            if (password == confirmPassword) {
            document.getElementById("passwordErr1").innerHTML = "";
            }
            
            var iagree = document.getElementById("iagree").checked;
            if (iagree == false) {
            document.getElementById("iagreeErr").innerHTML = "Please select checkbox...!";
            document.getElementById("iagree").focus();
            return false;
            } 
            
            var googleResponse = document.getElementById('g-recaptcha-response').value;
            if (!googleResponse || googleResponse == '' || empty(googleResponse)) {
            document.getElementById('errMsg').innerHTML = 'Please Check Captcha...!';
            return false;
            } else if (googleResponse != '' || !empty(googleResponse)) {
            document.getElementById('errMsg').innerHTML = '';
            }
        }
    </script>
    
    <script>
        function redirect () {
            setTimeout(myURL, 5000);
            var result = document.getElementById("result");
            result.innerHTML = "<b> The page will redirect after delay of 5 seconds";
        }

        function myURL() {
            document.location.href = '<?php echo $domainName; ?>';
        }
    </script>

    <script>
        window.onload = function() {
            const chefCity1             = document.getElementById('customerCityID');
            const reqEventLocationInput = document.getElementById('customerPincode');
            const suggestionsBox        = document.getElementById('suggestionsBox');
            const hiddenPincodeID       = document.getElementById('reqEventLocation');
            
            const postalCodes = [];
            
            <?php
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
    
    <script>
       $(document).ready(function() {
    $('.citySearch').select2({
        placeholder: "Select City",
        allowClear: true,
        width: '100%'
    });
});
    </script>
    
 <script>
        function updateState() {
            var citySelect = document.getElementById("customerCityID");
        
            // Get the actual selected <option>
            var selectedOption = citySelect.options[citySelect.selectedIndex];
            if (!selectedOption) {
                console.log("No selected option found.");
                return;
            }
        
            var stateID = selectedOption.getAttribute("data-state-id");
            console.log("stateID:", stateID);
        
            if (stateID) {
                document.getElementById("customerState").value = stateID;
            }
        }

// Normal HTML select
document.getElementById("customerCityID").addEventListener("change", updateState);

// Select2 support (THIS is what you were missing)
$(document).on("select2:select", "#customerCityID", updateState);

</script>
</body>
</html>