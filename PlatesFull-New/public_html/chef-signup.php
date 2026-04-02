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

if (!function_exists('pf_resolve_local_asset_url')) {
    function pf_resolve_local_asset_url($url) {
        $url = trim((string) $url);
        if ($url === '') {
            return '';
        }

        $parsed = @parse_url($url);
        if (!empty($parsed['path'])) {
            $localPath = __DIR__ . $parsed['path'];
            if (is_file($localPath)) {
                return $parsed['path'];
            }
        }

        return $url;
    }
}

if (!function_exists('pf_decode_stored_entities')) {
    function pf_decode_stored_entities($value) {
        return html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

$defaultMediaThumb = '/assets/img/others/chef1.png';
$promoVideoPoster = is_file(__DIR__ . '/assets/videos/sample-poster.jpg')
    ? '/assets/videos/sample-poster.jpg'
    : $defaultMediaThumb;

$primaryVideoSource = '';
$linkSql = $mysqli->query("SELECT videoLink FROM videos WHERE videoID=1 LIMIT 1");
if ($linkSql && ($linkRow = mysqli_fetch_array($linkSql))) {
    $primaryVideoSource = pf_resolve_local_asset_url($linkRow['videoLink']);
}

$cityOptions = array();
$citySql = $mysqli->query("SELECT C.cityID, C.cityName, C.stateID, S.statecode FROM sm_city C INNER JOIN sm_state S ON C.stateID = S.stateID WHERE C.cityFlag=1 AND C.cityStatus=1 AND C.cityForSignup=1 ORDER BY C.cityName");
while ($cityRow = mysqli_fetch_array($citySql)) {
    $displayText = $cityRow['cityName'];
    if (!empty($cityRow['statecode'])) {
        $displayText .= ' - ' . $cityRow['statecode'];
    }

    $cityOptions[] = array(
        'id' => (string) $cityRow['cityID'],
        'name' => $cityRow['cityName'],
        'stateID' => (string) $cityRow['stateID'],
        'displayText' => $displayText,
    );
}

$stateOptions = array();
$defaultStateID = '43';
$hasDefaultState = false;
$stateSql = $mysqli->query("SELECT * FROM sm_state WHERE stateFlag=1 ORDER BY stateName");
while ($stateRow = mysqli_fetch_array($stateSql)) {
    $stateIDVal = (string) $stateRow['stateID'];
    if ($stateIDVal === $defaultStateID) {
        $hasDefaultState = true;
    }

    $stateOptions[] = array(
        'id' => $stateIDVal,
        'name' => $stateRow['stateName'],
    );
}
if (!$hasDefaultState && !empty($stateOptions)) {
    $defaultStateID = $stateOptions[0]['id'];
}

$countryOptions = array();
$defaultCountryID = '';
$countrySql = $mysqli->query("SELECT * FROM sm_country WHERE countryFlag=1 ORDER BY countryName");
while ($countryRow = mysqli_fetch_array($countrySql)) {
    $countryIDVal = (string) $countryRow['countryID'];
    $countryNameVal = $countryRow['countryName'];

    if ($defaultCountryID === '' && preg_match('/united states|usa/i', $countryNameVal)) {
        $defaultCountryID = $countryIDVal;
    }

    $countryOptions[] = array(
        'id' => $countryIDVal,
        'name' => $countryNameVal,
    );
}
if ($defaultCountryID === '' && !empty($countryOptions)) {
    $defaultCountryID = $countryOptions[0]['id'];
}

$expertiseOptions = array();
$expertiseSql = $mysqli->query("SELECT * FROM sm_areas_of_expertise WHERE areasofexpertiseFlag=1 ORDER BY areasofexpertiseName");
while ($expertiseRow = mysqli_fetch_array($expertiseSql)) {
    $expertiseOptions[] = array(
        'id' => (string) $expertiseRow['areasofexpertiseID'],
        'name' => pf_decode_stored_entities($expertiseRow['areasofexpertiseName']),
    );
}

$chefTypeOptions = array();
$chefTypeSql = $mysqli->query("SELECT * FROM sm_chef_type WHERE cheftypeFlag=1 ORDER BY cheftypeName");
while ($chefTypeRow = mysqli_fetch_array($chefTypeSql)) {
    $chefTypeOptions[] = array(
        'id' => (string) $chefTypeRow['cheftypeID'],
        'name' => $chefTypeRow['cheftypeName'],
    );
}

$postalOptions = array();
$postalcodeSql = $mysqli->query("SELECT postalcodeID, postalcodeName, cityID FROM sm_postal_code WHERE postalcodeFlag=1 ORDER BY postalcodeName");
while ($postalcodeRow = mysqli_fetch_array($postalcodeSql)) {
    $postalOptions[] = array(
        'id' => (string) $postalcodeRow['postalcodeID'],
        'name' => $postalcodeRow['postalcodeName'],
        'cityID' => (string) $postalcodeRow['cityID'],
    );
}

$pageTitle = 'Become a Chef | Platesfull';
$pageDescription = 'Apply to join the Platesfull chef network and start receiving Platesfull opportunities in your city.';
$statusMessage = isset($_GET['msg']) ? $_GET['msg'] : '';

ob_start();
include('include-gtag.php');
?>
<link rel="canonical" href="https://platesfull.com<?php echo htmlspecialchars($_SERVER['REQUEST_URI'] ?? '/', ENT_QUOTES); ?>">
<?php if ($statusMessage === 'success') { ?>
<meta http-equiv="refresh" content="15; url=<?php echo htmlspecialchars($domainName, ENT_QUOTES); ?>">
<?php } ?>
<style>
  .chef-signup-layout {
    display: grid;
    gap: var(--space-xl);
    align-items: start;
  }
  @media (min-width: 980px) {
    .chef-signup-layout {
      grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
    }
  }
  .chef-signup-media,
  .chef-signup-form-card {
    padding: clamp(1.25rem, 2vw, 2rem);
  }
  @media (min-width: 980px) {
    .chef-signup-media {
      position: sticky;
      top: 6.5rem;
    }
  }
  .chef-signup-kicker {
    display: inline-flex;
    align-items: center;
    padding: 0.35rem 0.75rem;
    border-radius: 999px;
    background: rgba(196, 92, 62, 0.12);
    color: var(--color-accent);
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.02em;
    text-transform: uppercase;
  }
  .chef-signup-heading {
    font-family: var(--font-display);
    font-size: clamp(2rem, 4vw, 2.7rem);
    line-height: 1.15;
    margin: 1rem 0 0.75rem;
  }
  .chef-signup-copy {
    color: var(--color-text-muted);
    margin: 0 0 1.25rem;
    max-width: 42rem;
  }
  .chef-signup-points {
    display: grid;
    gap: 0.75rem;
    margin: 1.5rem 0;
  }
  .chef-signup-point {
    display: flex;
    gap: 0.75rem;
    align-items: flex-start;
    color: var(--color-text-muted);
  }
  .chef-signup-point strong {
    color: var(--color-text);
    display: block;
    margin-bottom: 0.15rem;
  }
  .chef-signup-point-badge {
    width: 2rem;
    height: 2rem;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(196, 92, 62, 0.12);
    color: var(--color-accent);
    font-weight: 700;
    flex-shrink: 0;
  }
  .chef-video-frame {
    border-radius: 18px;
    overflow: hidden;
    background: #14110f;
    aspect-ratio: 16 / 10;
    margin-top: 1.5rem;
    position: relative;
  }
  .chef-video-frame video,
  .chef-video-frame iframe,
  .chef-video-thumb img,
  .chef-video-thumb video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .chef-video-frame iframe {
    border: 0;
    background: #14110f;
  }
  .chef-media-hidden {
    display: none !important;
  }
  .chef-video-placeholder {
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 2rem;
    color: rgba(255, 255, 255, 0.82);
  }
  .chef-video-grid {
    display: grid;
    gap: 0.85rem;
    grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
    margin-top: 1rem;
  }
  .chef-video-thumb {
    border: 1px solid var(--color-border);
    border-radius: 14px;
    padding: 0;
    overflow: hidden;
    background: var(--color-surface);
    aspect-ratio: 16 / 10;
    transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
  }
  .chef-video-thumb:hover {
    transform: translateY(-1px);
    border-color: var(--color-accent);
  }
  .chef-video-thumb.active {
    border-color: var(--color-accent);
    box-shadow: 0 10px 24px rgba(196, 92, 62, 0.16);
  }
  .chef-video-thumb-label {
    position: absolute;
    left: 0.55rem;
    right: 0.55rem;
    bottom: 0.55rem;
    z-index: 1;
    padding: 0.3rem 0.45rem;
    border-radius: 8px;
    background: rgba(20, 17, 15, 0.78);
    color: #fff;
    font-size: 0.68rem;
    font-weight: 600;
    line-height: 1.25;
    text-align: left;
  }
  .chef-video-note {
    color: var(--color-text-muted);
    font-size: 0.92rem;
    margin: 0.85rem 0 0;
  }
  .chef-form-header {
    margin-bottom: 1.5rem;
  }
  .chef-form-title {
    font-family: var(--font-display);
    font-size: clamp(1.7rem, 3vw, 2.2rem);
    margin: 0 0 0.5rem;
  }
  .chef-form-subtitle,
  .form-help {
    color: var(--color-text-muted);
  }
  .chef-form-required {
    font-size: 0.86rem;
    color: var(--color-text-muted);
    margin-top: 0.35rem;
  }
  .chef-alert {
    margin-bottom: 1rem;
    border-radius: var(--radius);
    padding: 0.9rem 1rem;
    font-size: 0.95rem;
    border: 1px solid transparent;
  }
  .chef-alert-error {
    background: rgba(194, 34, 34, 0.08);
    border-color: rgba(194, 34, 34, 0.2);
    color: #a12a2a;
  }
  .chef-success {
    padding: 0.5rem 0;
  }
  .chef-success h2 {
    font-family: var(--font-display);
    font-size: clamp(1.8rem, 3vw, 2.35rem);
    margin: 0 0 0.75rem;
  }
  .chef-success p {
    color: var(--color-text-muted);
    margin: 0 0 0.85rem;
  }
  .chef-success small {
    display: block;
    color: var(--color-text-muted);
    margin-top: 1rem;
  }
  .form-grid-2 {
    display: grid;
    gap: var(--space-md);
    grid-template-columns: 1fr;
  }
  @media (min-width: 680px) {
    .form-grid-2 {
      grid-template-columns: 1fr 1fr;
    }
  }
  .choice-grid {
    display: grid;
    gap: 0.75rem;
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
  .choice-grid-3 {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }
  .choice-card {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    padding: 0.85rem 1rem;
    border: 1px solid var(--color-border);
    border-radius: var(--radius);
    background: var(--color-bg);
    transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
    cursor: pointer;
  }
  .choice-card:has(input:checked) {
    border-color: var(--color-accent);
    background: rgba(196, 92, 62, 0.08);
    box-shadow: inset 0 0 0 1px rgba(196, 92, 62, 0.08);
  }
  .choice-card input {
    margin: 0;
    accent-color: var(--color-accent);
  }
  .choice-card strong {
    display: block;
    font-size: 0.95rem;
    color: var(--color-text);
  }
  .choice-card small {
    display: block;
    margin-top: 0.15rem;
    color: var(--color-text-muted);
  }
  .form-phone-wrap {
    display: flex;
    gap: var(--space-sm);
  }
  .form-phone-prefix {
    width: 4.5rem;
    flex-shrink: 0;
  }
  .postal-field {
    position: relative;
  }
  .postal-field .form-input[disabled] {
    cursor: not-allowed;
    opacity: 0.75;
  }
  .suggestions-box {
    position: absolute;
    top: calc(100% + 0.4rem);
    left: 0;
    right: 0;
    display: none;
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    max-height: 220px;
    overflow-y: auto;
    z-index: 30;
  }
  .suggestion-item {
    padding: 0.75rem 1rem;
    cursor: pointer;
    color: var(--color-text);
    transition: background 0.15s, color 0.15s;
  }
  .suggestion-item:hover,
  .suggestion-item.is-active {
    background: rgba(196, 92, 62, 0.08);
    color: var(--color-accent);
  }
  .suggestion-item.no-result {
    cursor: default;
    color: var(--color-text-muted);
  }
  .field-err {
    display: block;
    min-height: 1.15rem;
    color: #b23b30;
    font-size: 0.82rem;
    margin-top: 0.35rem;
  }
  .service-chip-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
  }
  .service-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.55rem;
    padding: 0.75rem 0.95rem;
    border: 1px solid var(--color-border);
    border-radius: 999px;
    background: var(--color-surface);
    cursor: pointer;
    transition: border-color 0.2s, background 0.2s;
  }
  .service-chip:has(input:checked) {
    border-color: var(--color-accent);
    background: rgba(196, 92, 62, 0.08);
    color: var(--color-accent);
  }
  .service-chip input {
    margin: 0;
    accent-color: var(--color-accent);
  }
  .form-checkbox-row {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    margin-top: 1rem;
  }
  .form-checkbox-row input {
    margin-top: 0.25rem;
    accent-color: var(--color-accent);
  }
  .recaptcha-wrap {
    margin-top: 1.25rem;
  }
  .submit-row {
    margin-top: 1.5rem;
  }
  .btn-block-mobile {
    width: 100%;
  }
  @media (min-width: 640px) {
    .btn-block-mobile {
      width: auto;
      min-width: 180px;
    }
  }
  .visually-hidden-panel {
    display: none;
  }
</style>
<?php
$extraHead = ob_get_clean();

ob_start();
?>
<script>
window.chefSignupConfig = <?php echo json_encode(array(
    'postalCodes' => $postalOptions,
    'defaultStateId' => $defaultStateID,
    'defaultCountryId' => $defaultCountryID,
), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
</script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script>
(function() {
  var config = window.chefSignupConfig || {};
  var mainVideo = document.getElementById('chef-signup-main-video');
  var form = document.getElementById('chef-signup-form');
  var citySelect = document.getElementById('chefCityID');
  var stateSelect = document.getElementById('chefState');
  var countrySelect = document.getElementById('chefCountry');
  var postalInput = document.getElementById('chefPincode');
  var postalHidden = document.getElementById('reqEventLocation');
  var suggestionsBox = document.getElementById('suggestionsBox');
  var phoneInput = document.getElementById('chefPhone');

  function setError(id, message) {
    var node = document.getElementById(id);
    if (node) {
      node.textContent = message || '';
    }
  }

  function clearErrors() {
    ['chefEmailErr', 'chefPhoneErr', 'postalErr', 'expertiseErr', 'errMsg'].forEach(function(id) {
      setError(id, '');
    });
  }

  function hideSuggestions() {
    if (!suggestionsBox) return;
    suggestionsBox.innerHTML = '';
    suggestionsBox.style.display = 'none';
  }

  function resetPostal() {
    if (!postalInput || !postalHidden) return;
    postalInput.value = '';
    postalHidden.value = '';
    hideSuggestions();
  }

  function syncStateWithCity() {
    if (!citySelect || !stateSelect) return;
    var selected = citySelect.options[citySelect.selectedIndex];
    var stateId = selected ? selected.getAttribute('data-state-id') : '';
    if (stateId) {
      stateSelect.value = stateId;
    } else if (config.defaultStateId) {
      stateSelect.value = config.defaultStateId;
    }
  }

  function togglePostalField() {
    if (!citySelect || !postalInput) return;
    var hasCity = citySelect.value !== '';
    postalInput.disabled = !hasCity;
    postalInput.placeholder = hasCity ? 'Start typing a postal code' : 'Select a city first';
    resetPostal();
  }

  function renderSuggestions() {
    if (!citySelect || !postalInput || !suggestionsBox) return;

    var searchTerm = postalInput.value.trim().toLowerCase();
    var selectedCity = citySelect.value;

    hideSuggestions();
    if (!searchTerm || !selectedCity) {
      return;
    }

    var matches = (config.postalCodes || []).filter(function(postal) {
      return postal.cityID === selectedCity && postal.name.toLowerCase().indexOf(searchTerm) !== -1;
    }).slice(0, 8);

    suggestionsBox.style.display = 'block';

    if (!matches.length) {
      var noResult = document.createElement('div');
      noResult.className = 'suggestion-item no-result';
      noResult.textContent = 'No postal code found';
      suggestionsBox.appendChild(noResult);
      postalHidden.value = '';
      return;
    }

    matches.forEach(function(postal) {
      var option = document.createElement('div');
      option.className = 'suggestion-item';
      option.textContent = postal.name;
      option.addEventListener('click', function() {
        postalInput.value = postal.name;
        postalHidden.value = postal.id;
        hideSuggestions();
        setError('postalErr', '');
      });
      suggestionsBox.appendChild(option);
    });
  }

  function validateForm() {
    clearErrors();
    if (!form) return true;

    var valid = true;
    var emailInput = document.getElementById('chefEmail');
    var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    var phoneDigits = phoneInput ? phoneInput.value.replace(/\D+/g, '') : '';
    var expertiseChecked = document.querySelectorAll('input[name="chefAreaExpertise[]"]:checked');
    var captchaValue = document.getElementById('g-recaptcha-response');

    if (emailInput && !emailPattern.test(emailInput.value.trim())) {
      setError('chefEmailErr', 'Enter a valid email address.');
      emailInput.focus();
      valid = false;
    }

    if (phoneInput && phoneDigits.length !== 10) {
      setError('chefPhoneErr', 'Enter a 10-digit phone number.');
      if (valid) {
        phoneInput.focus();
      }
      valid = false;
    }

    if (citySelect && citySelect.value && postalHidden && !postalHidden.value) {
      setError('postalErr', 'Select a postal code from the suggestions.');
      if (valid) {
        postalInput.focus();
      }
      valid = false;
    }

    if (!expertiseChecked.length) {
      setError('expertiseErr', 'Choose at least one service type.');
      valid = false;
    }

    if (!captchaValue || !captchaValue.value) {
      setError('errMsg', 'Please complete the captcha.');
      valid = false;
    }

    if (valid) {
      syncStateWithCity();
    }

    return valid;
  }

  window.checkPassword = validateForm;

  if (citySelect) {
    citySelect.addEventListener('change', function() {
      syncStateWithCity();
      togglePostalField();
      setError('postalErr', '');
    });
  }

  if (postalInput) {
    postalInput.addEventListener('input', function() {
      if (postalHidden) {
        postalHidden.value = '';
      }
      renderSuggestions();
    });
  }

  if (phoneInput) {
    phoneInput.addEventListener('input', function() {
      phoneInput.value = phoneInput.value.replace(/\D+/g, '').slice(0, 10);
      setError('chefPhoneErr', '');
    });
  }

  document.addEventListener('click', function(event) {
    if (!suggestionsBox || !postalInput) return;
    if (!suggestionsBox.contains(event.target) && event.target !== postalInput) {
      hideSuggestions();
    }
  });

  if (countrySelect && config.defaultCountryId && !countrySelect.value) {
    countrySelect.value = config.defaultCountryId;
  }

  syncStateWithCity();
  togglePostalField();
})();
</script>
<?php
$extraScripts = ob_get_clean();

include('include-header-new.php');
?>

<section class="page-header">
  <div class="container">
    <h1 class="page-title">Become a Chef</h1>
    <p class="page-subtitle">Join the Platesfull network and get matched with families looking for trusted chefs and party helpers.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="chef-signup-layout">
      <aside class="card chef-signup-media">
        <span class="chef-signup-kicker">Chef Community</span>
        <h2 class="chef-signup-heading">Cook for real people, on your schedule, with Platesfull behind you.</h2>
        <p class="chef-signup-copy">We help chefs and party helpers connect with local bookings, clearer expectations, and a polished client experience from the very first match.</p>

        <div class="chef-signup-points">
          <div class="chef-signup-point">
            <span class="chef-signup-point-badge">1</span>
            <div>
              <strong>Tell us how you work</strong>
              Share your city, experience, and service strengths so we can route the right opportunities your way.
            </div>
          </div>
          <div class="chef-signup-point">
            <span class="chef-signup-point-badge">2</span>
            <div>
              <strong>Our team reviews every signup</strong>
              We manually review each application before sending the next registration step.
            </div>
          </div>
          <div class="chef-signup-point">
            <span class="chef-signup-point-badge">3</span>
            <div>
              <strong>Move into active opportunities</strong>
              Once approved, you can continue onboarding and start receiving Platesfull requests.
            </div>
          </div>
        </div>

        <div class="chef-video-frame">
          <?php if ($primaryVideoSource !== '') { ?>
          <video
            id="chef-signup-main-video"
            src="<?php echo htmlspecialchars($primaryVideoSource, ENT_QUOTES); ?>"
            poster="<?php echo htmlspecialchars($promoVideoPoster, ENT_QUOTES); ?>"
            controls
            muted
            autoplay
            playsinline
            preload="metadata"></video>
          <?php } else { ?>
          <div class="chef-video-placeholder">
            <div>
              <strong>Chef stories coming soon</strong>
              <p>We are refreshing this page with new signup videos.</p>
            </div>
          </div>
          <?php } ?>
        </div>

        <p class="chef-video-note">Questions before you apply? Email <a href="mailto:info@platesfull.com">info@platesfull.com</a> and our team will help you out.</p>
      </aside>

      <div class="card chef-signup-form-card">
        <?php if ($statusMessage === 'existing') { ?>
        <div class="chef-alert chef-alert-error">That email address is already registered with us. Try again with a different email.</div>
        <?php } ?>

        <?php if ($statusMessage === 'failed') { ?>
        <div class="chef-alert chef-alert-error">Something went wrong while submitting your application. Please try again.</div>
        <?php } ?>

        <?php if ($statusMessage === 'success') { ?>
        <div class="chef-success">
          <span class="chef-signup-kicker">Application Received</span>
          <h2>Welcome to Platesfull.</h2>
          <p>Thank you for signing up. Your request is under review and our team will follow up with the next registration step by email.</p>
          <p>You will be redirected to the homepage in about <strong>15 seconds</strong>.</p>
          <a class="btn btn-primary" href="/">Back to Home</a>
          <small>Keep an eye on your inbox for a confirmation email from Platesfull.</small>
        </div>
        <?php } else { ?>
        <div class="chef-form-header">
          <h2 class="chef-form-title">Apply to join our team</h2>
          <p class="chef-form-subtitle">Fill out the details below and we will review your profile for onboarding.</p>
          <div class="chef-form-required">All fields are required unless noted otherwise.</div>
        </div>

        <form name="form-signup" id="chef-signup-form" action="<?php echo htmlspecialchars($pgl_chef_signup, ENT_QUOTES); ?>" method="POST" onsubmit="return checkPassword()">
          <div class="form-row">
            <div class="form-grid-2">
              <div>
                <label class="form-label" for="chefFirstName">First Name</label>
                <input class="form-input" type="text" id="chefFirstName" name="chefFirstName" pattern="[A-Za-z ]*" required>
              </div>
              <div>
                <label class="form-label" for="chefLastName">Last Name</label>
                <input class="form-input" type="text" id="chefLastName" name="chefLastName" pattern="[A-Za-z ]*" required>
              </div>
            </div>
          </div>

          <div class="form-row">
            <label class="form-label">Gender</label>
            <div class="choice-grid choice-grid-3">
              <label class="choice-card">
                <input type="radio" name="chefGender" value="Male" required checked>
                <span>Male</span>
              </label>
              <label class="choice-card">
                <input type="radio" name="chefGender" value="Female">
                <span>Female</span>
              </label>
              <label class="choice-card">
                <input type="radio" name="chefGender" value="Other">
                <span>Other</span>
              </label>
            </div>
          </div>

          <div class="form-row">
            <label class="form-label" for="chefEmail">Email Address</label>
            <input class="form-input" type="email" id="chefEmail" name="chefEmail" required>
            <span class="field-err" id="chefEmailErr"></span>
          </div>

          <div class="form-row">
            <label class="form-label" for="chefPhone">Cell Number</label>
            <div class="form-phone-wrap">
              <input class="form-input form-phone-prefix" type="text" value="+1" aria-label="Country code" readonly>
              <input class="form-input" type="tel" id="chefPhone" name="chefPhone" inputmode="numeric" maxlength="10" pattern="[0-9]{10}" required>
            </div>
            <span class="field-err" id="chefPhoneErr"></span>
          </div>

          <div class="form-row">
            <div class="form-grid-2">
              <div>
                <label class="form-label" for="chefCityID">City</label>
                <select class="form-select" id="chefCityID" name="chefCityID" required>
                  <option value="">Select a city</option>
                  <?php foreach ($cityOptions as $cityOption) { ?>
                  <option value="<?php echo htmlspecialchars($cityOption['id'], ENT_QUOTES); ?>" data-state-id="<?php echo htmlspecialchars($cityOption['stateID'], ENT_QUOTES); ?>">
                    <?php echo htmlspecialchars($cityOption['displayText'], ENT_QUOTES); ?>
                  </option>
                  <?php } ?>
                </select>
              </div>
              <div>
                <label class="form-label" for="chefPincode">Postal Code</label>
                <div class="postal-field">
                  <input class="form-input" type="text" id="chefPincode" name="chefPincode" placeholder="Select a city first" autocomplete="off" disabled required>
                  <div id="suggestionsBox" class="suggestions-box"></div>
                  <input type="hidden" id="reqEventLocation" name="reqEventLocation">
                </div>
                <div class="form-help">Choose a city first, then select a postal code from the list.</div>
                <span class="field-err" id="postalErr"></span>
              </div>
            </div>
          </div>

          <div class="visually-hidden-panel">
            <select id="chefState" name="chefState">
              <?php foreach ($stateOptions as $stateOption) { ?>
              <option value="<?php echo htmlspecialchars($stateOption['id'], ENT_QUOTES); ?>"<?php echo $stateOption['id'] === $defaultStateID ? ' selected' : ''; ?>>
                <?php echo htmlspecialchars($stateOption['name'], ENT_QUOTES); ?>
              </option>
              <?php } ?>
            </select>
            <select id="chefCountry" name="chefCountry">
              <?php foreach ($countryOptions as $countryOption) { ?>
              <option value="<?php echo htmlspecialchars($countryOption['id'], ENT_QUOTES); ?>"<?php echo $countryOption['id'] === $defaultCountryID ? ' selected' : ''; ?>>
                <?php echo htmlspecialchars($countryOption['name'], ENT_QUOTES); ?>
              </option>
              <?php } ?>
            </select>
          </div>

          <div class="form-row">
            <div class="form-grid-2">
              <div>
                <label class="form-label">Culinary Degree</label>
                <div class="choice-grid">
                  <label class="choice-card">
                    <input type="radio" name="chefCulinaryDegree" value="Yes" required checked>
                    <span>Yes</span>
                  </label>
                  <label class="choice-card">
                    <input type="radio" name="chefCulinaryDegree" value="No">
                    <span>No</span>
                  </label>
                </div>
              </div>
              <div>
                <label class="form-label" for="chefExperience">Years of Experience</label>
                <input class="form-input" type="number" id="chefExperience" name="chefExperience" min="0" step="1" required>
              </div>
            </div>
          </div>

          <div class="form-row">
            <label class="form-label">Interested In</label>
            <div class="choice-grid">
              <label class="choice-card">
                <input type="radio" name="chefInterestedIn" value="Chef" required checked>
                <span>
                  <strong>Chef</strong>
                  <small>Culinary degree or restaurant experience</small>
                </span>
              </label>
              <label class="choice-card">
                <input type="radio" name="chefInterestedIn" value="Party Helper">
                <span>
                  <strong>Party Helper</strong>
                  <small>Home event and party support experience</small>
                </span>
              </label>
            </div>
          </div>

          <div class="form-row">
            <label class="form-label">Service Type</label>
            <div class="service-chip-grid">
              <?php foreach ($expertiseOptions as $expertiseOption) { ?>
              <label class="service-chip" for="chefAreaExpertise-<?php echo htmlspecialchars($expertiseOption['id'], ENT_QUOTES); ?>">
                <input type="checkbox" id="chefAreaExpertise-<?php echo htmlspecialchars($expertiseOption['id'], ENT_QUOTES); ?>" name="chefAreaExpertise[]" value="<?php echo htmlspecialchars($expertiseOption['id'], ENT_QUOTES); ?>">
                <span><?php echo htmlspecialchars($expertiseOption['name'], ENT_QUOTES); ?></span>
              </label>
              <?php } ?>
            </div>
            <span class="field-err" id="expertiseErr"></span>
          </div>

          <div class="form-row">
            <label class="form-label" for="chefType">Service Setup</label>
            <select class="form-select" id="chefType" name="chefType" required>
              <option value="">Select a service setup</option>
              <?php foreach ($chefTypeOptions as $chefTypeOption) { ?>
              <option value="<?php echo htmlspecialchars($chefTypeOption['id'], ENT_QUOTES); ?>">
                <?php echo htmlspecialchars($chefTypeOption['name'], ENT_QUOTES); ?>
              </option>
              <?php } ?>
            </select>
          </div>

          <div class="form-checkbox-row">
            <input type="checkbox" id="chefTermsAgree" required>
            <label for="chefTermsAgree">I agree to the online <a href="/terms">Terms &amp; Conditions</a>.</label>
          </div>

          <div class="recaptcha-wrap">
            <div class="g-recaptcha" id="g-recaptcha" data-sitekey="<?php echo SITE_KEY; ?>"></div>
            <span class="field-err" id="errMsg"></span>
          </div>

          <div class="submit-row">
            <button type="submit" id="csignupsubmit" name="csignupsubmit" class="btn btn-primary btn-block-mobile">Submit Application</button>
          </div>
        </form>
        <?php } ?>
      </div>
    </div>
  </div>
</section>

<?php include('include-footer-new.php'); ?>
