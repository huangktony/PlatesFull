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

        if($customerFirstName1 === $customerLastName1) {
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

// ── Page metadata ────────────────────────────────────────────
$pageTitle       = 'Sign Up | Platesfull';
$pageDescription = 'Create a Platesfull account to book personal chefs for your next event.';

$metaRefresh = '';
if (isset($_GET['msg']) && $_GET['msg'] == 'success') {
    $metaRefresh = '<meta http-equiv="refresh" content="15; url=' . $domainName . '">';
}

$extraHead = $metaRefresh . '
<link rel="stylesheet" href="' . $domainName . '/css/select2.min.css">
<link rel="stylesheet" href="' . $domainName . '/css/pass-validate.css">
<link rel="stylesheet" href="' . $domainName . '/css/auto-suggestion.css">
<style>
  /* ── Signup page layout ── */
  .signup-wrap {
    padding: var(--space-2xl) var(--space-lg);
    display: flex;
    align-items: flex-start;
    justify-content: center;
    min-height: calc(100vh - 200px);
  }
  .signup-container {
    width: 100%;
    max-width: 580px;
  }
  .signup-header {
    text-align: center;
    margin-bottom: var(--space-xl);
  }
  .signup-header .auth-title { margin-bottom: var(--space-xs); }

  /* ── Field error spans ── */
  .field-err {
    display: block;
    font-size: 0.82rem;
    color: var(--color-accent);
    margin-top: 0.3rem;
    min-height: 1em;
  }

  /* ── Phone prefix input ── */
  .form-phone-wrap { display: flex; gap: var(--space-sm); }
  .form-input-phone-prefix { width: 4.5rem; flex-shrink: 0; }
  .form-input-phone { flex: 1; }

  /* ── Select2 overrides for new design ── */
  .select2-container { width: 100% !important; }
  .select2-container--default .select2-selection--single {
    height: auto;
    padding: 0.75rem 1rem;
    border: 1px solid var(--color-border);
    border-radius: var(--radius);
    background: var(--color-bg);
    font-size: 1rem;
    font-family: var(--font-body);
    color: var(--color-text);
  }
  .select2-container--default .select2-selection--single .select2-selection__rendered {
    color: var(--color-text);
    padding: 0;
    line-height: 1.5;
  }
  .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 100%;
    top: 0;
    right: 0.75rem;
  }
  .select2-container--default .select2-selection--single .select2-selection__placeholder {
    color: var(--color-text-muted);
  }
  .select2-container--default.select2-container--open .select2-selection--single {
    border-color: var(--color-accent);
  }
  .select2-dropdown {
    border: 1px solid var(--color-border);
    border-radius: var(--radius);
    font-family: var(--font-body);
    font-size: 0.95rem;
  }
  .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
    background-color: var(--color-accent);
    color: #fff;
  }
  .select2-search--dropdown .select2-search__field {
    border: 1px solid var(--color-border);
    border-radius: var(--radius-sm);
    padding: 0.5rem 0.75rem;
    font-size: 0.9rem;
  }

  /* ── Password requirements box ── */
  #pwdmsg {
    background: var(--color-bg);
    border: 1px solid var(--color-border);
    border-radius: var(--radius);
    padding: 1rem 1.25rem;
    margin-bottom: var(--space-lg);
    font-size: 0.88rem;
    color: var(--color-text-muted);
  }
  #pwdmsg p { margin: 0.25rem 0; }
  #pwdmsg .invalid { color: var(--color-text-muted); }
  #pwdmsg .invalid::before { content: "✗  "; color: #c0392b; }
  #pwdmsg .valid { color: var(--color-success); }
  #pwdmsg .valid::before { content: "✓  "; }

  /* ── reCAPTCHA wrapper ── */
  .recaptcha-wrap { margin-bottom: var(--space-lg); }

  /* ── Success state ── */
  .signup-success {
    text-align: center;
    padding: var(--space-2xl);
  }
  .signup-success-icon {
    display: inline-flex; align-items: center; justify-content: center;
    width: 64px; height: 64px; border-radius: 50%;
    background: var(--color-success); color: #fff;
    font-size: 2rem; margin-bottom: var(--space-lg);
  }
  .signup-success h2 { font-family: var(--font-display); margin: 0 0 var(--space-sm); }
  .signup-success p { color: var(--color-text-muted); margin-bottom: var(--space-md); line-height: 1.6; }
</style>';

include('include-header-new.php');
?>

<div class="signup-wrap">
    <div class="signup-container">

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success') { ?>
        <!-- ── Success message ── -->
        <div class="card">
            <div class="signup-success">
                <div class="signup-success-icon">✓</div>
                <h2>Welcome to Platesfull!</h2>
                <p>Thank you for signing up. We've emailed you a link to verify your email address.</p>
                <p>Check your inbox (and spam/junk folder) and click the link to activate your account.</p>
                <small style="color:var(--color-text-muted)">You'll be redirected to the home page in <strong>15 seconds</strong>…</small>
            </div>
        </div>
        <?php } else { ?>

        <!-- ── Signup form ── -->
        <div class="signup-header">
            <h1 class="auth-title">Create New Account</h1>
            <p class="auth-subtitle">Please enter your details to register. All fields are mandatory.</p>
        </div>

        <div class="card auth-card">

            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'existing') { ?>
            <div class="auth-error" role="alert">This email is already registered. Please try a different email address.</div>
            <?php } ?>
            <?php if (isset($_GET['msg']) && ($_GET['msg'] == 'failed' || $_GET['msg'] == 'failedn')) { ?>
            <div class="auth-error" role="alert">Something went wrong. Please try again.</div>
            <?php } ?>

            <form class="auth-form" name="form-signup" id="form-signup" enctype="multipart/form-data"
                  action="<?php echo $pgl_user_signup; ?>" method="POST" onsubmit="return registerValidation()" novalidate>

                <!-- First Name / Last Name -->
                <div class="form-row form-row-split">
                    <div>
                        <label class="form-label" for="customerFirstName">First Name *</label>
                        <input class="form-input" type="text" name="customerFirstName" id="customerFirstName"
                               autocomplete="given-name" onkeyup="customerFirstNameErrHide()">
                        <span class="field-err" id="customerFirstNameErr"></span>
                    </div>
                    <div>
                        <label class="form-label" for="customerLastName">Last Name *</label>
                        <input class="form-input" type="text" name="customerLastName" id="customerLastName"
                               autocomplete="family-name" onkeyup="customerLastNameErrHide()">
                        <span class="field-err" id="customerLastNameErr"></span>
                    </div>
                </div>

                <!-- Email -->
                <div class="form-row">
                    <label class="form-label" for="customerEmail">Email Address *</label>
                    <input class="form-input" type="text" name="customerEmail" id="customerEmail"
                           autocomplete="email" onkeyup="customerEmailErrHide()">
                    <span class="field-err" id="customerEmailErr"></span>
                </div>

                <!-- Phone -->
                <div class="form-row">
                    <label class="form-label" for="customerPhone">Phone No *</label>
                    <div class="form-phone-wrap">
                        <input class="form-input form-input-phone-prefix" type="text" value="(+1)" readonly aria-label="Country code">
                        <input class="form-input form-input-phone" type="text" name="customerPhone" id="customerPhone"
                               placeholder="Phone number" autocomplete="tel-national" onkeyup="customerPhoneErrHide()">
                    </div>
                    <span class="field-err" id="customerPhoneErr"></span>
                </div>

                <!-- Address Line 1 -->
                <div class="form-row">
                    <label class="form-label" for="customerAddressline1">Address Line 1 *</label>
                    <input class="form-input" type="text" name="customerAddressline1" id="customerAddressline1"
                           placeholder="Apartment Name &amp; Unit No" autocomplete="address-line1"
                           onkeyup="customerAddressline1ErrHide()">
                    <span class="field-err" id="customerAddressline1Err"></span>
                </div>

                <!-- Address Line 2 -->
                <div class="form-row">
                    <label class="form-label" for="customerAddressline2">Address Line 2</label>
                    <input class="form-input" type="text" name="customerAddressline2" id="customerAddressline2"
                           autocomplete="address-line2" onkeyup="customerAddressline2ErrHide()">
                    <span class="field-err" id="customerAddressline2Err"></span>
                </div>

                <!-- City -->
                <div class="form-row">
                    <label class="form-label" for="customerCityID">City *</label>
                    <select class="form-input citySearch" id="customerCityID" name="customerCityID"
                            style="width:100%" onchange="customerCityNameErrHide()">
                        <option value=""></option>
                        <?php
                            $smDBNameCity = 'sm_city'; $smFieldPrefix = 'city';
                            $fieldID      = $smFieldPrefix.'ID';
                            $fieldName    = $smFieldPrefix.'Name';
                            $fieldFlag    = $smFieldPrefix.'Flag'; 
                            $fieldStatus  = $smFieldPrefix.'Status';
                            $erpsmSqlEachTable = $mysqli->query("SELECT C.*, S.statecode FROM $smDBNameCity C INNER JOIN sm_state S ON (C.stateID=S.stateID) WHERE $fieldFlag=1 AND $fieldStatus=1 AND cityForSignup=1 ORDER BY cityName");
                            while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                $smFieldName  = $erpsmEachTableRow[$fieldName];
                                $smFieldID    = $erpsmEachTableRow[$fieldID];
                                $statecode    = $erpsmEachTableRow['statecode'];
                                $displayText  = $smFieldName;
                                if (!empty($statecode)) { $displayText .= " - " . $statecode; }
                        ?>
                        <option value="<?php echo $smFieldID; ?>" data-state-id="<?php echo $erpsmEachTableRow['stateID']; ?>"><?php echo $displayText; ?></option>
                        <?php } ?>
                    </select>
                    <span class="field-err" id="customerCityNameErr"></span>
                </div>

                <!-- Postal Code -->
                <div class="form-row">
                    <label class="form-label" for="reqEventLocation">Postal Code *</label>
                    <select class="form-input" id="reqEventLocation" name="reqEventLocation"
                            onchange="customerPincodeErrHide()">
                        <option value="" data-group="SHOW">Select</option>
                        <?php
                        $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1");
                        while($postalcodeRow = mysqli_fetch_array($postalcodeSql)) {
                            $postalcodeIDVal   = $postalcodeRow['postalcodeID'];
                            $postalcodeNameVal = $postalcodeRow['postalcodeName'];
                            $pccityID          = $postalcodeRow['cityID']; ?>
                        <option data-group='<?php echo $pccityID; ?>' value="<?php echo $postalcodeIDVal; ?>"><?php echo $postalcodeNameVal; ?></option>
                        <?php } ?>
                    </select>
                    <span class="field-err" id="customerCityErr"></span>
                </div>

                <!-- State / Country -->
                <div class="form-row form-row-split">
                    <div>
                        <label class="form-label" for="customerState">State *</label>
                        <select class="form-input" name="customerState" id="customerState" onchange="customerStateErrHide()">
                            <option value="">Select</option>
                            <?php
                            $stateSql = $mysqli->query("SELECT * FROM sm_state WHERE stateFlag=1");
                            while($stateRow = mysqli_fetch_array($stateSql)) {
                                $stateIDVal   = $stateRow['stateID'];
                                $stateNameVal = $stateRow['stateName']; ?>
                            <option data-state-id='<?php echo $stateIDVal; ?>' value="<?php echo $stateIDVal; ?>"><?php echo $stateNameVal; ?></option>
                            <?php } ?>
                        </select>
                        <span class="field-err" id="customerStateErr"></span>
                    </div>
                    <div>
                        <label class="form-label" for="customerCountry">Country *</label>
                        <select class="form-input" id="customerCountry" name="customerCountry" onchange="customerCountryErrHide()">
                            <?php
                            $countrySql = $mysqli->query("SELECT * FROM sm_country WHERE countryFlag=1");
                            while($countryRow = mysqli_fetch_array($countrySql)) {
                                $countryIDVal   = $countryRow['countryID'];
                                $countryNameVal = $countryRow['countryName']; ?>
                            <option value="<?php echo $countryIDVal; ?>"><?php echo $countryNameVal; ?></option>
                            <?php } ?>
                        </select>
                        <span class="field-err" id="customerCountryErr"></span>
                    </div>
                </div>

                <!-- Password -->
                <div class="form-row">
                    <label class="form-label" for="customerPassword">Password *</label>
                    <input class="form-input" type="password" name="customerPassword" id="customerPassword"
                           autocomplete="new-password" onkeyup="customerPasswordErrHide()">
                    <span class="field-err" id="passwordErr"></span>
                </div>
                <div id="pwdmsg">
                    <p style="font-weight:600;color:var(--color-text);margin-bottom:0.5rem">Password must contain:</p>
                    <p id="letter" class="invalid">a <b>lowercase</b> letter</p>
                    <p id="capital" class="invalid">a <b>capital (uppercase)</b> letter</p>
                    <p id="number"  class="invalid">a <b>number</b></p>
                    <p id="length"  class="invalid">minimum <b>12 characters</b></p>
                </div>

                <!-- Re-type Password -->
                <div class="form-row">
                    <label class="form-label" for="customerRetypePassword">Re-type Password *</label>
                    <input class="form-input" type="password" name="customerRetypePassword" id="customerRetypePassword"
                           autocomplete="new-password" onkeyup="customerPassword1ErrHide()">
                    <span class="field-err" id="passwordErr1"></span>
                </div>

                <!-- Terms checkbox -->
                <div class="form-row form-row-checkbox">
                    <label class="form-option">
                        <input type="checkbox" id="iagree" onclick="iagreeErrHide()">
                        <span>I am at least 21 years old and accept the online
                            <a href="<?php echo $pgl_terms; ?>" target="_blank" rel="noopener noreferrer">Terms &amp; Conditions</a>.
                        </span>
                    </label>
                    <span class="field-err" id="iagreeErr"></span>
                </div>

                <!-- reCAPTCHA -->
                <div class="recaptcha-wrap">
                    <div class="g-recaptcha" id="g-recaptcha" data-sitekey="<?php echo SITE_KEY; ?>"></div>
                    <span class="field-err" id="errMsg"></span>
                </div>

                <!-- Submit -->
                <button type="submit" id="signupsubmit" name="signupsubmit" class="btn btn-primary btn-lg btn-block">
                    Sign Up
                </button>

                <p class="auth-footer">
                    Already have an account? <a href="<?php echo $pgl_user_login; ?>">Login</a>
                </p>

            </form>
        </div>
        <?php } ?>

    </div><!-- /.signup-container -->
</div><!-- /.signup-wrap -->

<?php
$extraScripts = '
<script src="' . $domainName . '/js/jquery-3.6.0.min.js"></script>
<script src="' . $domainName . '/js/select2.min.js"></script>
<script src="' . $domainName . '/js/pass-validate.js"></script>
<script src="https://www.google.com/recaptcha/api.js"></script>
<script src="' . $domainName . '/js/gcaptcha.js"></script>
<script>
/* ── City → Postal Code filter ── */
$(function() {
    $("#customerCityID").on("change", function() {
        var val = $(this).val();
        var sub = $("#reqEventLocation");
        $("option", sub).filter(function(){
            if ($(this).attr("data-group") === val || $(this).attr("data-group") === "SHOW") {
                if ($(this).parent("span").length) { $(this).unwrap(); }
            } else {
                if (!$(this).parent("span").length) { $(this).wrap("<span>").parent().hide(); }
            }
        });
    });
    $("#customerCityID").trigger("change");
});

/* ── Select2 init ── */
$(document).ready(function() {
    $(".citySearch").select2({ placeholder: "Select City", allowClear: true, width: "100%" });
});

/* ── City → State auto-fill ── */
function updateState() {
    var citySelect    = document.getElementById("customerCityID");
    var selectedOption = citySelect.options[citySelect.selectedIndex];
    if (!selectedOption) return;
    var stateID = selectedOption.getAttribute("data-state-id");
    if (stateID) { document.getElementById("customerState").value = stateID; }
}
document.getElementById("customerCityID").addEventListener("change", updateState);
$(document).on("select2:select", "#customerCityID", updateState);

/* ── Error hide helpers ── */
function customerFirstNameErrHide()   { document.getElementById("customerFirstNameErr").innerHTML = ""; }
function customerLastNameErrHide()    { document.getElementById("customerLastNameErr").innerHTML = ""; }
function customerEmailErrHide()       { document.getElementById("customerEmailErr").innerHTML = ""; }
function customerPhoneErrHide()       { document.getElementById("customerPhoneErr").innerHTML = ""; }
function customerAddressline1ErrHide(){ document.getElementById("customerAddressline1Err").innerHTML = ""; }
function customerAddressline2ErrHide(){ document.getElementById("customerAddressline2Err").innerHTML = ""; }
function customerCityNameErrHide()    { document.getElementById("customerCityNameErr").innerHTML = ""; }
function customerPincodeErrHide()     { document.getElementById("customerCityErr").innerHTML = ""; }
function customerStateErrHide()       { document.getElementById("customerStateErr").innerHTML = ""; }
function customerCityErrHide()        { document.getElementById("customerCityErr").innerHTML = ""; }
function customerCountryErrHide()     { document.getElementById("customerCountryErr").innerHTML = ""; }
function customerIDProofErrHide()     { document.getElementById("customerIDProofErr") && (document.getElementById("customerIDProofErr").innerHTML = ""); }
function customerPasswordErrHide()    { document.getElementById("passwordErr").innerHTML = ""; }
function customerPassword1ErrHide()   { document.getElementById("passwordErr1").innerHTML = ""; }
function iagreeErrHide()              { document.getElementById("iagreeErr").innerHTML = ""; }

/* ── Full form validation ── */
function registerValidation() {
    var regName = /^[a-zA-Z .]+$/;
    var customerFirstName = document.getElementById("customerFirstName").value;
    if (!customerFirstName) { document.getElementById("customerFirstNameErr").innerHTML = "Please enter your first name."; document.getElementById("customerFirstName").focus(); return false; }
    if (!regName.test(customerFirstName)) { document.getElementById("customerFirstNameErr").innerHTML = "Invalid first name."; document.getElementById("customerFirstName").focus(); return false; }
    var customerLastName = document.getElementById("customerLastName").value;
    if (!customerLastName) { document.getElementById("customerLastNameErr").innerHTML = "Please enter your last name."; document.getElementById("customerLastName").focus(); return false; }
    if (!regName.test(customerLastName)) { document.getElementById("customerLastNameErr").innerHTML = "Invalid last name."; document.getElementById("customerLastName").focus(); return false; }
    if (customerFirstName.trim().toLowerCase() === customerLastName.trim().toLowerCase()) { document.getElementById("customerLastNameErr").innerHTML = "First and last name cannot be the same."; document.getElementById("customerLastName").focus(); return false; }
    var regEmail = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    var customerEmail = document.getElementById("customerEmail").value;
    if (!customerEmail) { document.getElementById("customerEmailErr").innerHTML = "Please enter your email address."; document.getElementById("customerEmail").focus(); return false; }
    if (!regEmail.test(customerEmail)) { document.getElementById("customerEmailErr").innerHTML = "Please enter a valid email address."; document.getElementById("customerEmail").focus(); return false; }
    var regPhone = /^\d{10}$/;
    var customerPhone = document.getElementById("customerPhone").value;
    if (!customerPhone) { document.getElementById("customerPhoneErr").innerHTML = "Please enter your phone number."; document.getElementById("customerPhone").focus(); return false; }
    if (!regPhone.test(customerPhone)) { document.getElementById("customerPhoneErr").innerHTML = "Please enter a valid 10-digit phone number."; document.getElementById("customerPhone").focus(); return false; }
    var regAddress = /<script\b[^>]*>([\s\S]*?)<\/script\b[^>]*>/gm;
    var customerAddressline1 = document.getElementById("customerAddressline1").value;
    if (!customerAddressline1) { document.getElementById("customerAddressline1Err").innerHTML = "Please enter address line 1."; document.getElementById("customerAddressline1").focus(); return false; }
    if (regAddress.test(customerAddressline1)) { document.getElementById("customerAddressline1Err").innerHTML = "Invalid address."; document.getElementById("customerAddressline1").focus(); return false; }
    var customerAddressline2 = document.getElementById("customerAddressline2").value;
    if (regAddress.test(customerAddressline2)) { document.getElementById("customerAddressline2Err").innerHTML = "Invalid address."; document.getElementById("customerAddressline2").focus(); return false; }
    var customerCityID = document.getElementById("customerCityID").value;
    if (!customerCityID) { document.getElementById("customerCityNameErr").innerHTML = "Please select a city."; document.getElementById("customerCityID").focus(); return false; }
    var customerPincode = document.getElementById("reqEventLocation").value;
    if (!customerPincode) { document.getElementById("customerCityErr").innerHTML = "Please select a postal code."; document.getElementById("reqEventLocation").focus(); return false; }
    var customerState = document.getElementById("customerState").value;
    if (!customerState) { document.getElementById("customerStateErr").innerHTML = "Please select a state."; document.getElementById("customerState").focus(); return false; }
    var customerCountry = document.getElementById("customerCountry").value;
    if (!customerCountry) { document.getElementById("customerCountryErr").innerHTML = "Please select a country."; document.getElementById("customerCountry").focus(); return false; }
    var customerpass = document.getElementById("customerPassword").value;
    if (!customerpass)             { document.getElementById("passwordErr").innerHTML = "Please enter a password."; return false; }
    if (customerpass.length < 12) { document.getElementById("passwordErr").innerHTML = "Password must be at least 12 characters."; return false; }
    if (customerpass.search(/[a-z]/) < 0) { document.getElementById("passwordErr").innerHTML = "Password must contain at least one lowercase letter."; return false; }
    if (customerpass.search(/[A-Z]/) < 0) { document.getElementById("passwordErr").innerHTML = "Password must contain at least one uppercase letter."; return false; }
    if (customerpass.search(/[0-9]/) < 0) { document.getElementById("passwordErr").innerHTML = "Password must contain at least one number."; return false; }
    document.getElementById("passwordErr").innerHTML = "";
    var confirmpass = document.getElementById("customerRetypePassword").value;
    if (customerpass !== confirmpass) { document.getElementById("passwordErr1").innerHTML = "Passwords do not match."; return false; }
    document.getElementById("passwordErr1").innerHTML = "";
    var iagree = document.getElementById("iagree").checked;
    if (!iagree) { document.getElementById("iagreeErr").innerHTML = "Please check the checkbox to continue."; document.getElementById("iagree").focus(); return false; }
    var googleResponse = document.getElementById("g-recaptcha-response").value;
    if (!googleResponse) { document.getElementById("errMsg").innerHTML = "Please complete the CAPTCHA."; return false; }
    document.getElementById("errMsg").innerHTML = "";
}
</script>';

include('include-footer-new.php');
?>
