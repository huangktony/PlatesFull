<?php 
include('include-config.php');
$pageTitle = 'Chef Profile';

date_default_timezone_set('America/Chicago');

$msg = $fmsg = '';
if(isset($_GET['upmsg'])) { $msg = 'Profile details updated successfully!'; }

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// If you have a chef-side booking detail page, set it here.
// If you don't have one, you can keep it as '#' or remove the link in the table.
function chefBookingViewUrl($reqUniqueID) {
  return 'cg-booking-details.php?brequid=' . urlencode((string)$reqUniqueID);
}

// -----------------------------
// Logged in chef
// -----------------------------
$chefID = $_SESSION['pfd-details']['userID'];

// -----------------------------
// Load chef profile data (your existing code)
// -----------------------------
$chefSql            = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
$chefRow            = mysqli_fetch_array($chefSql);
$chefUniqueID       = $chefRow['chefUniqueID'];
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

$chefAddressline1 = $chefRow['chefAddressline1']; 
$chefAddressline2 = $chefRow['chefAddressline2'];

$chefCityID   = trim($chefRow['chefCityID']);
$citySql      = $mysqli->query("SELECT * FROM sm_city WHERE cityID=$chefCityID");
$cityRow      = mysqli_fetch_array($citySql);
$chefCityName = $cityRow['cityName'];

$chefState          = $chefRow['chefState'];
$stateSql           = $mysqli->query("SELECT * FROM sm_state WHERE stateID='$chefState' AND stateFlag=1");
$stateRow           = mysqli_fetch_array($stateSql); 
$chefStateName      = $stateRow['stateName'];

$chefAboutSummary   = htmlspecialchars_decode($chefRow['chefAboutSummary']);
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
    $languagesspokenRow = mysqli_fetch_array($languagesspokenSql); 
    $languagesspokenName[] = $languagesspokenRow['languagesspokenName'];
  }
  $chefLanguagesSpokenAll = implode(", ", $languagesspokenName);
}

$chefUSP    = $chefRow['chefUSP'];
$chefUSPAll = '';
if($chefUSP != "") {
  $chefUSPArr = json_decode($chefUSP, TRUE);
  $chefUSPName = array();
  foreach($chefUSPArr as $chefUSPArrVal) {
    $chefuspSql = $mysqli->query("SELECT * FROM sm_chef_usp WHERE chefuspID='$chefUSPArrVal' AND chefuspFlag=1");
    $chefuspRow = mysqli_fetch_array($chefuspSql); 
    $chefUSPName[] = $chefuspRow['chefuspName'];
  }
  $chefUSPAll = implode(",", $chefUSPName);
}

$chefFeature    = $chefRow['chefFeature'];
$chefFeatureAll = '';
if($chefFeature != "") {
  $chefFeatureArr = json_decode($chefFeature, TRUE);
  $chefFeatureName = array();
  foreach($chefFeatureArr as $chefFeatureArrVal) {
    $cheffeatureSql = $mysqli->query("SELECT * FROM sm_chef_feature WHERE cheffeatureID='$chefFeatureArrVal' AND cheffeatureFlag=1");
    $cheffeatureRow = mysqli_fetch_array($cheffeatureSql); 
    $chefFeatureName[] = $cheffeatureRow['cheffeatureName'];
  }
  $chefFeatureAll = implode(",", $chefFeatureName);
}

$chefAreasofexpertise    = $chefRow['chefAreasofexpertise'];
$areasofexpertiseNameAll = '';
if($chefAreasofexpertise != "") {
  $chefAreasofexpertiseArr = json_decode($chefAreasofexpertise, TRUE);
  $areasofexpertiseName = array();
  foreach($chefAreasofexpertiseArr as $chefAreasofexpertiseArrVal) {
    $areasofexpertiseSql = $mysqli->query("SELECT * FROM sm_areas_of_expertise WHERE areasofexpertiseID='$chefAreasofexpertiseArrVal' AND areasofexpertiseFlag=1");
    $areasofexpertiseRow = mysqli_fetch_array($areasofexpertiseSql); 
    $areasofexpertiseName[] = $areasofexpertiseRow['areasofexpertiseName'];
  }
  $areasofexpertiseNameAll = implode(", ", $areasofexpertiseName);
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

$eachDayTime = "";
$chefPreferredDays    = $chefRow['chefPreferredDays'];
$chefPreferredDaysArr = json_decode($chefPreferredDays, TRUE);
if (is_array($chefPreferredDaysArr)) {
  foreach($chefPreferredDaysArr as $chefPreferredDaysArrKey=>$chefPreferredDaysArrVal) {
    $preferreddaysSql  = $mysqli->query("SELECT * FROM sm_preferred_days WHERE preferreddaysID='$chefPreferredDaysArrKey'");
    $preferreddaysRow  = mysqli_fetch_array($preferreddaysSql); 
    $preferreddaysName = $preferreddaysRow['preferreddaysName'];

    if($chefPreferredDaysArrVal == 'Not Available')  {
      $eachDayTime .= '<b>'.$preferreddaysName.' : </b>Not Available<br>';
    } else {
      $timeArr = array();
      $chefPreferredDaysArrValArr = explode(",", $chefPreferredDaysArrVal);
      foreach($chefPreferredDaysArrValArr as $chefPreferredDaysArrValArrVal) {
        $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID=".(int)$chefPreferredDaysArrValArrVal);
        $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
        $timeArr[] = $preferredtimeofworkRow['preferredtimeofworkName']; 
      }
      $eachDayTime .= '<b>'.$preferreddaysName.' : </b>'.implode(", ", $timeArr).'<br>'; 
    }
  }
}

$chefPincodeServed  = $chefRow['chefPincodeServed'];
$pincodeNameAll = '';
if($chefPincodeServed != "") {
  $chefPincodeServedArr = json_decode($chefPincodeServed, TRUE);
  $pincodeName = array();
  foreach($chefPincodeServedArr as $chefPincodeServedArrVal) {
    $pincodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$chefPincodeServedArrVal' AND postalcodeFlag=1 order by cityID");
    $pincodeRow = mysqli_fetch_array($pincodeSql); 
    $pincodeName[] = $pincodeRow['postalcodeName'];
  }
  $pincodeNameAll = implode(", ", $pincodeName);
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

$chefDishesSupported = $chefRow['chefDishesSupported'];
$dishesNameAll = '';
if($chefDishesSupported != "") {
  $chefDishesSupportedArr = json_decode($chefDishesSupported, TRUE);
  $dishesName = array();
  foreach($chefDishesSupportedArr as $chefDishesSupportedArrVal) {
    $dishesSql  = $mysqli->query("SELECT * FROM sm_cuisines WHERE cuisinesID='$chefDishesSupportedArrVal' AND cuisinesFlag=1");
    $dishesRow  = mysqli_fetch_array($dishesSql); 
    $dishesName[] = $dishesRow['cuisinesName'];
  }
  $dishesNameAll = implode(", ", $dishesName);
}

$chefHourlyCharges = $chefRow['chefHourlyCharges'];
$chefMinimumSpend  = $chefRow['chefMinimumSpend'];

$chefProfilePhotoArr = json_decode($chefRow['chefProfilePhoto'], TRUE);
$chefProfilePhoto    = $chefProfilePhotoArr[1];
$chefBanner1         = $chefProfilePhotoArr[2];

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

$bannerFilenameArr = array();
$bannerSql = $mysqli->query("SELECT * FROM banners");
While($bannerRow =  mysqli_fetch_array($bannerSql)) {
  $bannerID                     = $bannerRow['bannerID'];
  $bannerFilenameArr[$bannerID] = $bannerRow['bannerFilename'];
}
$profilePageBanner1 = $bannerImagesFolder.'/'.$bannerFilenameArr[5];
$profilePageBanner2 = $bannerImagesFolder.'/'.$bannerFilenameArr[6];

// ======================================================================
// BOOKINGS TAB (Chef-specific) - Accepted bookings next 7/30 days + filter
// ======================================================================
$today = date('Y-m-d');
$next7  = date('Y-m-d', strtotime('+7 days'));
$next30 = date('Y-m-d', strtotime('+30 days'));

$date_from = isset($_GET['b_date_from']) ? trim($_GET['b_date_from']) : $today;
$date_to   = isset($_GET['b_date_to']) ? trim($_GET['b_date_to']) : $next7;

// validate dates
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_from)) $date_from = $today;
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_to))   $date_to   = $next7;
if (strtotime($date_from) > strtotime($date_to)) { $tmp=$date_from; $date_from=$date_to; $date_to=$tmp; }

// build date list (inclusive)
$dates = [];
$cursor = strtotime($date_from);
$end    = strtotime($date_to);
while ($cursor <= $end) {
  $dates[] = date('Y-m-d', $cursor);
  $cursor = strtotime('+1 day', $cursor);
}
if (empty($dates)) $dates = [$today];

// clean CSV expr (strip spaces/CR/LF/tabs)
$cleanDatesExpr = "REPLACE(REPLACE(REPLACE(REPLACE(b.reqEventDates,' ',''), CHAR(13), ''), CHAR(10), ''), CHAR(9), '')";

// WHERE date in CSV
$dateConditions = [];
foreach ($dates as $d) {
  $dEsc = $mysqli->real_escape_string($d);
  $dateConditions[] = "FIND_IN_SET('{$dEsc}', {$cleanDatesExpr}) > 0";
}
$dateWhere = '(' . implode(' OR ', $dateConditions) . ')';

// nextEventDate computed from same logic
$sentinel = '9999-12-31';
$parts = [];
foreach ($dates as $d) {
  $dEsc = $mysqli->real_escape_string($d);
  $parts[] = "IF(FIND_IN_SET('{$dEsc}', {$cleanDatesExpr}) > 0, '{$dEsc}', '{$sentinel}')";
}
if (count($parts) === 1) {
  $nextEventSelect = "NULLIF({$parts[0]}, '{$sentinel}') AS nextEventDate";
} else {
  $leastExpr = "LEAST(" . implode(", ", $parts) . ")";
  $nextEventSelect = "NULLIF({$leastExpr}, '{$sentinel}') AS nextEventDate";
}

// fetch bookings for this chef
$bookingRows = [];
$bookingSql = "
  SELECT
    b.reqID,
    b.reqUniqueID,
    b.customerID,
    CONCAT(cu.customerFirstName,' ',cu.customerLastName) AS customerName,
    b.reqEventCityID,
    b.reqEventCityName,
    b.reqEventType,
    b.reqEventDates,
    b.reqEventTime,
    b.reqEventGuest,
    b.reqCreatedDate,

    {$nextEventSelect},

    CASE
      WHEN st.stripTransactionID IS NOT NULL THEN 'PAID'
      ELSE 'UNPAID'
    END AS paymentStatus

  FROM booking_request b
  LEFT JOIN ppl_customer cu ON cu.customerID = b.customerID

  LEFT JOIN (
    SELECT chefID, orderUniqueID, MIN(stripTransactionID) AS stripTransactionID
    FROM stripe_transaction
    WHERE transactionFlag = 1
    GROUP BY chefID, orderUniqueID
  ) st
    ON st.chefID = b.chefID
   AND st.orderUniqueID = b.reqUniqueID

  WHERE b.reqStatus = 1
    AND b.reqFlag = 1
    AND b.reqChefStatus = 'Accepted'
    AND b.chefID = " . (int)$chefID . "
    AND {$dateWhere}

  ORDER BY (nextEventDate IS NULL) ASC, nextEventDate ASC, b.reqEventTime ASC, b.reqID DESC
";

$bres = $mysqli->query($bookingSql);
if (!$bres) {
  $fmsg = "Booking SQL error: " . $mysqli->error;
} else {
  while ($r = $bres->fetch_assoc()) $bookingRows[] = $r;
}
?>
<!doctype html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact layout-menu-collapsed" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template">

<?php include('include-header.php'); ?>
<style>
  /* Make sure tabs are clickable (no invisible overlay blocks pointer events) */
  .tabs, .tab-button { position: relative; z-index: 5; }
  .user-profile-header-banner,
  .user-profile-header-banner img { position: relative; z-index: 1; }
  .user-profile-header { position: relative; z-index: 2; }

  /* If any banner/cover overlay exists in theme, prevent it from eating clicks */
  .user-profile-header-banner::before,
  .user-profile-header-banner::after,
  .user-profile-header::before,
  .user-profile-header::after {
    pointer-events: none !important;
  }
</style>
<style>
  .tab-content { display: none; }
  .tab-content.active { display: block; }
</style>

<style>
  /* Base tab style improvement */
  .tab-button {
    padding: 10px 18px;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.25s ease;
  }

  /* Active tab styling */
  .tab-button.active {
    background: linear-gradient(135deg, #5f2eea, #8a63ff);
    color: #fff !important;
    box-shadow: 0 4px 12px rgba(95, 46, 234, 0.3);
  }

  /* Special highlight for Bookings */
  .tab-bookings-highlight {
    border: 2px solid #5f2eea;
  }

  .tab-bookings-highlight.active {
    background: linear-gradient(135deg, #ff7a18, #ffb347);
    border-color: #ff7a18;
    box-shadow: 0 6px 16px rgba(255, 122, 24, 0.35);
  }
</style>
<style>
  /* Make table usable on mobile */
  .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }

  /* Stop DataTables controls from overflowing */
  .dt-container, .dt-layout-row { width: 100%; }
  .dt-layout-row { flex-wrap: wrap !important; gap: .5rem; }
  .dt-search, .dt-length { width: 100%; }
  .dt-search input { width: 100% !important; }

  /* Reduce padding on small screens */
  @media (max-width: 768px) {
    .card-datatable { padding-left: 0 !important; padding-right: 0 !important; }
    table.dataTable td, table.dataTable th { padding: .5rem .5rem; white-space: nowrap; }
  }
</style>

<body>
  <!-- Chef Dashboard -->
  <section class="layout-wrapper layout-content-navbar">
    <div class="layout-container">

      <!-- Sidebar Menu -->
      <?php include('include-cg-sidebar.php'); ?>

      <!-- Main Layout -->
      <main class="layout-page">

        <!-- Navbar -->
        <?php include('include-cg-navbar.php'); ?>

        <!-- Chef Profile -->
        <div class="content-wrapper">
          <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
              <div class="col-12">

                <div class="card mb-4">
                  <div class="row user-profile-header-banner m-3">
                    <img src="<?php echo $profilePageBanner1; ?>" alt="Banner image" class="img-thumbnail rounded-top col-md-6 col-sm-12 mb-2" />
                    <img src="<?php echo $profilePageBanner2; ?>" alt="Banner image" class="img-thumbnail rounded-top col-md-6 col-sm-12 mb-2" />
                  </div>

                  <div class="user-profile-header d-flex flex-column align-items-center flex-sm-row text-sm-start text-center p-4">
                    <div class="flex-shrink-0 mx-sm-0 mx-auto">
                      <img src="<?php echo $chefDocumentsFolder; ?><?php echo $chefProfilePhoto; ?>" alt="<?php echo h($chefFirstName); ?>" class="d-block rounded user-profile-img" style="width: 200px; height: 200px;" />
                    </div>

                    <div class="flex-grow-1">
                      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-4 flex-md-row flex-column gap-4">
                        <div class="user-profile-info">
                          <h2 class="fw-semibold"><?php echo h($chefFirstName); ?> <?php echo h($chefLastName); ?></h2>
                          <h6 class="mt-2 mb-4 fw-bold" style="color: var(--col-primary-light);"><?php echo h($chefInterestedIn); ?></h6>
                          <ul class="list-inline mt-2 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-2">
                            <li class="list-inline-item d-flex gap-1"><i class="ti ti-map-pin"></i><?php echo h($nationalityName); ?></li>
                            <li class="list-inline-item d-flex gap-1"><i class="ti ti-calendar"></i> Joined <?php echo h($chefCreatedDate); ?></li>
                          </ul>
                        </div>
                        <a href="cg-edit-profile.php" class="btn btn-primary"><i class="ti ti-edit me-2"></i>Edit Profile</a>
                      </div>
                    </div>
                  </div>

                  <div class="card-body">
                    <?php if($msg != '') { ?>
                      <div class="alert alert-primary alert-dismissible" role="alert">
                        <?php echo $msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>
                    <?php } ?>

                    <?php if($fmsg != '') { ?>
                      <div class="alert alert-danger alert-dismissible" role="alert">
                        <?php echo $fmsg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>
                    <?php } ?>

                    <!-- Tabs -->
                    <div class="tabs">
                     <button class="tab-button" onclick="openTab(event, 'tab-personal-info')">Personal Info</button>
                      <button class="tab-button" onclick="openTab(event, 'tab-communication')">Communication</button>
                      <button class="tab-button" onclick="openTab(event, 'tab-experience')">Experience</button>
                      <button class="tab-button" onclick="openTab(event, 'tab-preference')">Preference</button>
                      <button class="tab-button active tab-bookings-highlight" onclick="openTab(event, 'tab-bookings')">Bookings</button>
                    </div>

                    <!-- Personal Info -->
                    <div id="tab-personal-info" class="tab-content">
                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2">
                          <i class="ti ti-man"></i>
                          <span class="fw-bold mx-2">Gender:</span>
                        </div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2">
                          <span><?php echo h($chefGender); ?></span>
                        </div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2">
                          <i class="ti ti-cake"></i>
                          <span class="fw-bold mx-2">Date of Birth:</span>
                        </div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2">
                          <span><?php echo h($chefDOB); ?></span>
                        </div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2">
                          <i class="ti ti-flag"></i>
                          <span class="fw-bold mx-2">Nationality:</span>
                        </div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2">
                          <span><?php echo h($nationalityName); ?></span>
                        </div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2">
                          <i class="ti ti-language"></i>
                          <span class="fw-bold mx-2">Languages Spoken:</span>
                        </div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2">
                          <span><?php echo h($chefLanguagesSpokenAll); ?></span>
                        </div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2">
                          <i class="ti ti-message"></i>
                          <span class="fw-bold mx-2">Summary:</span>
                        </div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2">
                          <span><?php echo $chefAboutSummary; ?></span>
                        </div>
                      </div>
                    </div>

                    <!-- Communication -->
                    <div id="tab-communication" class="tab-content">
                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-mail"></i><span class="fw-bold mx-2">E-mail:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($chefEmail); ?></span></div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-mail"></i><span class="fw-bold mx-2">Alternate E-mail:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($chefAltEmail); ?></span></div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-phone-call"></i><span class="fw-bold mx-2">Cell Number:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2">
                          <span>+1-<?php echo h(substr($chefPhone, 0, 3)); ?>-<?php echo h(substr($chefPhone, 3, 3)); ?>-<?php echo h(substr($chefPhone, -4)); ?></span>
                        </div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-phone-call"></i><span class="fw-bold mx-2">Alternate Cell Number:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2">
                          <?php if($chefAltPhone != "") { ?>
                            <span>+1-<?php echo h(substr($chefAltPhone, 0, 3)); ?>-<?php echo h(substr($chefAltPhone, 3, 3)); ?>-<?php echo h(substr($chefAltPhone, -4)); ?></span>
                          <?php } ?>
                        </div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-map-pin"></i><span class="fw-bold mx-2">Address Line 1:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($chefAddressline1); ?></span></div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-map-pin"></i><span class="fw-bold mx-2">Address Line 2:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($chefAddressline2); ?></span></div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-map-pin"></i><span class="fw-bold mx-2">City:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($chefCityName); ?></span></div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-map-pin"></i><span class="fw-bold mx-2">Pincode:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($chefpincodeName); ?></span></div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-map-pin"></i><span class="fw-bold mx-2">State:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($chefStateName); ?></span></div>
                      </div>
                    </div>

                    <!-- Experience -->
                    <div id="tab-experience" class="tab-content">
                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-chef-hat"></i><span class="fw-bold mx-2">Chef Type:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($cheftypeName); ?></span></div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-calendar-check"></i><span class="fw-bold mx-2">Years of Experience:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($chefExperience); ?></span></div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-chef-hat"></i><span class="fw-bold mx-2">Interested in:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($chefInterestedIn); ?></span></div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-briefcase"></i><span class="fw-bold mx-2">Areas of Expertise:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($areasofexpertiseNameAll); ?></span></div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-certificate"></i><span class="fw-bold mx-2">Culinary Degree:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo ($chefCulinaryDegree == 'Yes') ? 'Completed' : h($chefCulinaryDegree); ?></span></div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-grill"></i><span class="fw-bold mx-2">Cooking Experience:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($chefCookingExperience); ?></span></div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-book-2"></i><span class="fw-bold mx-2">Attended Platesfull Training:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($chefAttendedPFTraining); ?></span></div>
                      </div>
                    </div>

                    <!-- Preference -->
                    <div id="tab-preference" class="tab-content">
                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-map-pin"></i><span class="fw-bold mx-2">Cities Served:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($cityNameAll); ?></span></div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-map-pin"></i><span class="fw-bold mx-2">Postal Codes Served:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($pincodeNameAll); ?></span></div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-hourglass"></i><span class="fw-bold mx-2">General Hourly Charges:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span>$<?php echo h($chefHourlyCharges); ?></span></div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-hourglass"></i><span class="fw-bold mx-2">Dishes Minimum Spend:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span>$<?php echo h($chefMinimumSpend); ?></span></div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-glass"></i><span class="fw-bold mx-2">Bartender:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2">
                          <span>
                            from $<?php echo h($chefAreasofexpertiseDetailsArr['bartenderHourlyCharges'] ?? ''); ?>/hour,
                            minimum spend $<?php echo h($chefAreasofexpertiseDetailsArr['bartenderMinimumSpend'] ?? ''); ?>
                          </span>
                        </div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-salad"></i><span class="fw-bold mx-2">Nutritionist/Dietician:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2">
                          <span>
                            from $<?php echo h($chefAreasofexpertiseDetailsArr['nutritionistHourlyCharges'] ?? ''); ?>/hour,
                            minimum spend $<?php echo h($chefAreasofexpertiseDetailsArr['nutritionistMinimumSpend'] ?? ''); ?>
                          </span>
                        </div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-grill"></i><span class="fw-bold mx-2">Cooking Help:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2">
                          <span>
                            from $<?php echo h($chefAreasofexpertiseDetailsArr['cookinghelpHourlyCharges'] ?? ''); ?>/hour,
                            minimum spend $<?php echo h($chefAreasofexpertiseDetailsArr['cookinghelpMinimumSpend'] ?? ''); ?>
                          </span>
                        </div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-chef-hat"></i><span class="fw-bold mx-2">Dishes Supported:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($dishesNameAll); ?></span></div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-briefcase"></i><span class="fw-bold mx-2">Work Time Preference:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo $eachDayTime; ?></span></div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-video"></i><span class="fw-bold mx-2">Cooking Video Link:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2">
                          <span><a class="text-warning" target="_blank" href="<?php echo h($chefCookingVideo); ?>"><?php echo h($chefCookingVideo); ?></a></span>
                        </div>
                      </div>
                    </div>

                    <!-- BOOKINGS TAB -->
                    <div id="tab-bookings" class="tab-content active">
                      <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-3">
                        <div>
                          <h5 class="mb-1">Your Accepted Bookings</h5>
                          <div class="text-muted small">Sorted by <strong>Next Event Date</strong> (ascending).</div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                          <a class="btn btn-outline-primary btn-sm"
                             href="?b_date_from=<?php echo h($today); ?>&b_date_to=<?php echo h($next7); ?>#tab-bookings">Next 7 Days</a>
                          <a class="btn btn-outline-primary btn-sm"
                             href="?b_date_from=<?php echo h($today); ?>&b_date_to=<?php echo h($next30); ?>#tab-bookings">Next 30 Days</a>
                        </div>
                      </div>

                      <form method="get" class="row g-3 align-items-end mb-3">
                        <div class="col-md-4">
                          <label class="form-label">Date From</label>
                          <input type="date" class="form-control" name="b_date_from" value="<?php echo h($date_from); ?>" required>
                        </div>
                        <div class="col-md-4">
                          <label class="form-label">Date To</label>
                          <input type="date" class="form-control" name="b_date_to" value="<?php echo h($date_to); ?>" required>
                        </div>
                        <div class="col-md-4 d-flex gap-2">
                          <button class="btn btn-primary w-50" type="submit">Filter</button>
                          <a class="btn btn-outline-secondary w-50" href="?b_date_from=<?php echo h($today); ?>&b_date_to=<?php echo h($next7); ?>#tab-bookings">Reset</a>
                        </div>
                      </form>

                      <div class="table-responsive">
                        <table id="chef-bookings-tbl" class="table table-striped border-top">
                          <thead>
                            <tr>
                            <th>Req ID</th>
                            <th>Payment</th>
                            <th>Next Event Date</th>
                            <th class="d-none d-md-table-cell">Time</th>
                            <th>City</th>
                            
                            <th class="d-none d-md-table-cell">Customer</th>
                            <th class="d-none d-md-table-cell">Guests</th>
                            <th class="d-none d-lg-table-cell">Event Type</th>
                            <th class="d-none d-lg-table-cell">Created</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php if (!empty($bookingRows)) { ?>
                              <?php foreach($bookingRows as $br) { ?>
                                <tr>
                                  <td>
                                    <a class="fw-semibold text-decoration-none" href="<?php echo h(chefBookingViewUrl($br['reqUniqueID'])); ?>">
                                      <?php echo h($br['reqID']); ?>
                                    </a>
                                    <div class="text-muted small"><?php echo h($br['reqUniqueID']); ?></div>
                                  </td>
                            
                                  <td>
                                    <?php if ($br['paymentStatus'] === 'PAID') { ?>
                                      <span class="badge bg-success">PAID</span>
                                    <?php } else { ?>
                                      <span class="badge bg-danger">UNPAID</span>
                                    <?php } ?>
                                  </td>
                            
                                  <td><?php echo h($br['nextEventDate'] ?: '-'); ?></td>
                                  <td class="d-none d-md-table-cell"><?php echo h($r['reqEventTime']); ?></td>
                                  <td><?php echo h($br['reqEventCityName']); ?> <span class="text-muted small">(ID: <?php echo h($br['reqEventCityID']); ?>)</span></td>
                                <td class="d-none d-md-table-cell"><?php echo h($r['customerName']); ?></td>
                                <td class="d-none d-md-table-cell"><?php echo h($r['reqEventGuest']); ?></td>
                                <td class="d-none d-lg-table-cell"><?php echo h($r['reqEventType']); ?></td>
                                <td class="d-none d-lg-table-cell"><?php echo h($r['reqCreatedDate']); ?></td>
                                </tr>
                              <?php } ?>
                            <?php } ?>
                          </tbody>
                        </table>
                      </div>

                      
                    </div>
                    <!-- /BOOKINGS TAB -->

                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <?php include('include-footer.php'); ?>

      </main>
    </div>
  </section>

  <?php include('include-scripts.php'); ?>

  <!-- Page JS -->
  <script src="../js/datatables.min.js"></script>
  <script>
    // If the tab is switched client-side, DataTable init is fine globally.
    // Sort by Next Event Date column index = 2
    if (document.querySelector('#chef-bookings-tbl')) {
    new DataTable('#chef-bookings-tbl', {
  order: [[2, 'asc']],
  layout: { topStart: { buttons: ['pageLength','colvis'] } },
  language: { emptyTable: 'No accepted bookings found for the selected dates.' }
});
    }

    // Auto-open bookings tab if hash present
    document.addEventListener('DOMContentLoaded', function() {
      if (window.location.hash === '#tab-bookings') {
        // If you already have openTab() function, trigger it
        try {
          const btns = document.querySelectorAll('.tab-button');
          btns.forEach(b => { if (b.textContent.trim() === 'Bookings') b.click(); });
        } catch (e) {}
      }
    });
  </script>
  
  <script>
  // Tab switcher (safe even if already defined elsewhere)
  if (typeof window.openTab !== 'function') {
    window.openTab = function(evt, tabId) {
      // hide all
      document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
      document.querySelectorAll('.tab-button').forEach(el => el.classList.remove('active'));

      // show selected
      const tab = document.getElementById(tabId);
      if (tab) tab.classList.add('active');

      // activate button
      if (evt && evt.currentTarget) evt.currentTarget.classList.add('active');
    }
  }
</script>

</body>
</html>