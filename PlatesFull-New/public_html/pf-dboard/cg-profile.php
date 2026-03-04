<?php 
include('include-config.php');
$pageTitle = 'Chef Profile';

date_default_timezone_set('America/Chicago');

$msg = $fmsg = '';
if(isset($_GET['upmsg'])) { $msg = 'Profile details updated successfully!'; }

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function customerInitials($name) {
  $name = trim((string)$name);
  if ($name === '') return '—';

  // remove extra spaces
  $name = preg_replace('/\s+/', ' ', $name);

  $parts = explode(' ', $name);
  $first = $parts[0] ?? '';
  $last  = $parts[count($parts)-1] ?? '';

  $fi = $first !== '' ? mb_substr($first, 0, 1) : '';
  $li = ($last !== '' && $last !== $first) ? mb_substr($last, 0, 1) : '';

  $initials = mb_strtoupper($fi . $li);
  return $initials !== '' ? $initials : '—';
}

// Chef booking detail page (you can change this if needed)
function chefBookingViewUrl($reqUniqueID) {
  return 'cg-booking-details.php?brequid=' . urlencode((string)$reqUniqueID);
}

// -----------------------------
// Logged in chef
// -----------------------------
$chefID = $_SESSION['pfd-details']['userID'];

// ============================
// CHEF: Handle inquiry response
// ============================
// ============================
// CHEF: Handle inquiry response
// ============================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'chef_inquiry_response') {

  $assignmentID   = isset($_POST['assignmentID']) ? (int)$_POST['assignmentID'] : 0;
  $decision       = isset($_POST['decision']) ? trim($_POST['decision']) : '';
  $proposal       = isset($_POST['proposalText']) ? trim($_POST['proposalText']) : '';
  $pricePerPerson = isset($_POST['pricePerPerson']) ? trim($_POST['pricePerPerson']) : '';

  if ($assignmentID <= 0 || !in_array($decision, ['Accepted','Rejected'], true)) {
    $fmsg = "Invalid request.";
  } else {

    // Validate that this assignment belongs to this chef + is Sent
    $chk = $mysqli->query("
      SELECT a.assignmentID, a.enquiryID
      FROM enquiry_assignment a
      WHERE a.assignmentID={$assignmentID}
        AND a.chefID=".(int)$chefID."
        AND a.assignmentFlag=1
        AND a.assignmentStatus='Sent'
      LIMIT 1
    ");

    if (!$chk || $chk->num_rows === 0) {
      $fmsg = "You are not authorized for this inquiry.";
    } else {

      $row = $chk->fetch_assoc();
      $enquiryID = (int)$row['enquiryID'];

      // -----------------------
      // Validation
      // -----------------------
      $priceNum = null;

      if ($decision === 'Accepted') {

        if ($proposal === '') {
          $fmsg = "Proposal is required when accepting.";
        } else {
          $cleanPrice = str_replace(['$', ','], '', $pricePerPerson);

          if ($cleanPrice === '' || !is_numeric($cleanPrice)) {
            $fmsg = "Price per person (inclusive of platform fees) is required when accepting.";
          } else {
            $priceNum = round((float)$cleanPrice, 2);
            if ($priceNum <= 0) {
              $fmsg = "Price per person must be greater than 0.";
            }
          }
        }

      } else {
        // Rejected: price not required, proposal optional
        $priceNum = null;
      }

      // -----------------------
      // Persist only if valid
      // -----------------------
      if ($fmsg === '') {

        $proposalEsc = $mysqli->real_escape_string($proposal);
        $decisionEsc = $mysqli->real_escape_string($decision);

        $priceSql = ($priceNum === null)
          ? "NULL"
          : ("'".$mysqli->real_escape_string(number_format($priceNum, 2, '.', ''))."'");

        // Check if response row exists
        $exists = $mysqli->query("
          SELECT responseID
          FROM enquiry_chef_response
          WHERE assignmentID={$assignmentID}
            AND chefID=".(int)$chefID."
          LIMIT 1
        ");

        if ($exists && $exists->num_rows > 0) {
          // UPDATE
          $up = $mysqli->query("
            UPDATE enquiry_chef_response
            SET responseStatus='{$decisionEsc}',
                proposalText='{$proposalEsc}',
                pricePerPerson={$priceSql},
                respondedDate=NOW()
            WHERE assignmentID={$assignmentID}
              AND chefID=".(int)$chefID."
          ");
        } else {
          // INSERT (set whatever flags your table expects)
          $up = $mysqli->query("
            INSERT INTO enquiry_chef_response
              (assignmentID, enquiryID, chefID, responseStatus, proposalText, pricePerPerson, respondedDate, responseStatusFlag)
            VALUES
              ({$assignmentID}, {$enquiryID}, ".(int)$chefID.", '{$decisionEsc}', '{$proposalEsc}', {$priceSql}, NOW(), 1)
          ");
        }

        if ($up) {
  $msg = "Response submitted successfully!";

  // -----------------------------
  // Email admin about chef response
  // -----------------------------
  try {

    // 1) Load enquiry + admin email + chef info
    $info = $mysqli->query("
      SELECT 
        a.enquiryID,
        e.enquiryID AS enquiryID2,
        CONCAT(c.chefFirstName,' ',c.chefLastName) AS chefName,
        c.chefEmail AS chefEmail,
        e.enquiryEmail AS customerEmail
      FROM enquiry_assignment a
      JOIN enquiry_request e ON e.enquiryID = a.enquiryID
      JOIN ppl_chef c ON c.chefID = a.chefID
      WHERE a.assignmentID = {$assignmentID}
        AND a.chefID = ".(int)$chefID."
        AND a.assignmentFlag = 1
      LIMIT 1
    ");

    if ($info && $info->num_rows > 0) {
      $row = $info->fetch_assoc();
      $enquiryID = (int)$row['enquiryID'];

      // 2) Determine which email to notify
      // OPTION A (recommended): define ADMINMAILID or INFO mailbox in config
      // OPTION B: notify who assigned it (assignedBy user)
      $adminEmail = defined('$infoPFMailID') ? ADMINMAILID : 'info@platesfull.com';

      if ($adminEmail === '') {
        // If you want "assignedBy" admin:
        $adm = $mysqli->query("
          SELECT u.userEmail
          FROM enquiry_assignment a
          JOIN users u ON u.userID = a.assignedBy
          WHERE a.assignmentID = {$assignmentID}
          LIMIT 1
        ");
        if ($adm && $adm->num_rows > 0) {
          $adminEmail = (string)$adm->fetch_assoc()['userEmail'];
        }
      }

      // 3) Build admin link
      $protocol   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
      $domainName = $protocol . $_SERVER['HTTP_HOST'];
      $adminLink  = $domainName . "/pf-dboard/adm-enquiry-view.php?eid=" . $enquiryID;

      // 4) Load respondedDate from DB (so it matches exactly)
      $rd = $mysqli->query("
        SELECT respondedDate
        FROM enquiry_chef_response
        WHERE assignmentID = {$assignmentID}
          AND chefID = ".(int)$chefID."
        LIMIT 1
      ");
      $respondedDate = '';
      if ($rd && $rd->num_rows > 0) {
        $respondedDate = (string)$rd->fetch_assoc()['respondedDate'];
      }

      // 5) Send email (clean function file)
      require_once __DIR__ . '/mc-chef-response-to-admin.php';

      if ($adminEmail !== '') {
        $sent = sendChefResponseToAdminEmail(
          $adminEmail,
          $enquiryID,
          (string)$row['chefName'],
          (string)$row['chefEmail'],
          $decision,
          $proposal,
          $respondedDate,
          $adminLink
        );

        if (!$sent) {
          error_log("Chef response email NOT sent for assignmentID={$assignmentID}, enquiryID={$enquiryID}");
        }
      } else {
        error_log("Chef response email skipped: adminEmail empty for assignmentID={$assignmentID}");
      }
    } else {
      error_log("Chef response email skipped: could not load enquiry/chef for assignmentID={$assignmentID}");
    }

  } catch (Throwable $e) {
    error_log("Chef response email exception: " . $e->getMessage());
  }

} else {
          $fmsg = "DB error: " . $mysqli->error;
        }

      } // end persist
    }
  }
}

// -----------------------------
// Load chef profile data (YOUR EXISTING CODE - unchanged)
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

$chefCookingVideo = $chefRow['chefCookingVideo'];

$chefCreatedDate   = $chefRow['chefCreatedDate'];
$chefCreatedDate   = date_create($chefCreatedDate); 
$chefCreatedDate   = date_format($chefCreatedDate, 'M Y');

$bannerFilenameArr = array();
$bannerSql = $mysqli->query("SELECT * FROM banners");
While($bannerRow =  mysqli_fetch_array($bannerSql)) {
  $bannerID                     = $bannerRow['bannerID'];
  $bannerFilenameArr[$bannerID] = $bannerRow['bannerFilename'];
}
$profilePageBanner1 = $bannerImagesFolder.'/'.$bannerFilenameArr[5];
$profilePageBanner2 = $bannerImagesFolder.'/'.$bannerFilenameArr[6];

// ======================================================================
// BOOKINGS TAB - Option B: Mobile cards + Desktop DataTable (Accepted only)
// ======================================================================
$today  = date('Y-m-d');
$next7  = date('Y-m-d', strtotime('+7 days'));
$next30 = date('Y-m-d', strtotime('+30 days'));

$date_from = isset($_GET['b_date_from']) ? trim($_GET['b_date_from']) : $today;
$date_to   = isset($_GET['b_date_to']) ? trim($_GET['b_date_to']) : $next7;

// validate
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_from)) $date_from = $today;
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_to))   $date_to   = $next7;
if (strtotime($date_from) > strtotime($date_to)) { $tmp=$date_from; $date_from=$date_to; $date_to=$tmp; }

// build date list inclusive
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

// nextEventDate computed only within selected range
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

$bookingRows = [];
$bookingSql = "
  SELECT
    b.reqID,
    b.reqUniqueID,
    b.customerID,
    CONCAT(IFNULL(cu.customerFirstName,''),' ',IFNULL(cu.customerLastName,'')) AS customerName,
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

  /* PAID if any transaction exists for (chefID, reqUniqueID) */
  LEFT JOIN (
    SELECT chefID, orderUniqueID, MIN(stripTransactionID) AS stripTransactionID
    FROM stripe_transaction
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





// ============================
// CHEF: Load assigned inquiries
// ============================
$inquiryRows = [];

$inqSql = "
  SELECT
    a.assignmentID,
    a.enquiryID,
    a.assignedDate,

    e.enquiryFullname,
    e.enquiryType,
    e.enquiryChoice,
    e.enquiryEventDate,
    e.enquiryMealTime,
    e.enquiryGuests,
    e.enquiryBudget,
    e.enquiryDetails,
    e.enquiryPostalCode,

    c.cityName,

    COALESCE(r.responseStatus,'Pending') AS responseStatus,
    COALESCE(r.proposalText,'') AS proposalText,
    r.pricePerPerson,
    r.respondedDate

  FROM enquiry_assignment a
  JOIN enquiry_request e ON e.enquiryID = a.enquiryID AND e.enquiryFlag=1
  LEFT JOIN sm_postal_code p ON p.postalcodeName = e.enquiryPostalCode AND p.postalcodeFlag=1
  LEFT JOIN sm_city c ON c.cityID = p.cityID
  LEFT JOIN enquiry_chef_response r ON r.assignmentID = a.assignmentID AND r.responseStatusFlag=1

  WHERE a.chefID=".(int)$chefID."
    AND a.assignmentFlag=1
    AND a.assignmentStatus='Sent'

  ORDER BY a.assignedDate DESC,STR_TO_DATE(e.enquiryEventDate,'%Y-%m-%d') ASC
";

$iq = $mysqli->query($inqSql);
if ($iq) {
  while ($row = $iq->fetch_assoc()) $inquiryRows[] = $row;
} else {
  $fmsg = "Inquiry SQL error: ".$mysqli->error;
}

?>
<!doctype html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact layout-menu-collapsed" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template">

<?php include('include-header.php'); ?>
<style>
  /* Ensure tabs always clickable */
  .tabs, .tab-button { position: relative; z-index: 99999; } /* bump way higher */
  .user-profile-header-banner,
  .user-profile-header-banner img { position: relative; z-index: 1; }
  .user-profile-header { position: relative; z-index: 2; }
  .user-profile-header-banner::before,
  .user-profile-header-banner::after,
  .user-profile-header::before,
  .user-profile-header::after { pointer-events: none !important; }

  .tab-content { display: none; }
  .tab-content.active { display: block; }

  /* Highlight bookings tab */
  .tab-button { padding: 10px 18px; border-radius: 8px; font-weight: 500; transition: all .25s ease; }
  .tab-button.active { background: linear-gradient(135deg, #5f2eea, #8a63ff); color: #fff !important; box-shadow: 0 4px 12px rgba(95,46,234,.3); }
  .tab-bookings-highlight { border: 2px solid #5f2eea; }
  .tab-bookings-highlight.active { background: linear-gradient(135deg, #ff7a18, #ffb347); border-color: #ff7a18; box-shadow: 0 6px 16px rgba(255,122,24,.35); }

  /* Mobile friendly bookings (Option B) */
  .pf-booking-card { border: 1px solid rgba(0,0,0,.08); border-radius: 12px; }
  .pf-booking-card:hover { border-color: rgba(0,0,0,.18); }
  .pf-kv { display:flex; justify-content:space-between; gap:12px; }
  .pf-kv strong { font-weight:700; }

  /* Table usability */
  .table-responsive { overflow-x:auto; -webkit-overflow-scrolling:touch; }
  .dt-container, .dt-layout-row { width:100%; }
  .dt-layout-row { flex-wrap:wrap !important; gap:.5rem; }
  .dt-search, .dt-length { width:100%; }
  .dt-search input { width:100% !important; }
  @media (max-width:768px){
    table.dataTable td, table.dataTable th { padding:.5rem .5rem; white-space:nowrap; }
  }

  /* If an invisible overlay is blocking clicks */
  .layout-overlay,
  .content-backdrop,
  .modal-backdrop,
  .offcanvas-backdrop {
    pointer-events: none !important;
  }
</style>


<body>
  <section class="layout-wrapper layout-content-navbar">
    <div class="layout-container">

      <?php include('include-cg-sidebar.php'); ?>

      <main class="layout-page">
        <?php include('include-cg-navbar.php'); ?>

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
                   <div class="tabs" id="chef-profile-tabs">
                      <button type="button" class="tab-button" data-tab="tab-personal-info">Personal Info</button>
                      <button type="button" class="tab-button" data-tab="tab-communication">Communication</button>
                      <button type="button" class="tab-button" data-tab="tab-experience">Experience</button>
                      <button type="button" class="tab-button" data-tab="tab-preference">Preference</button>
                      <button type="button" class="tab-button tab-bookings-highlight active" data-tab="tab-bookings">Bookings</button>
                      <button type="button" class="tab-button" data-tab="tab-inquiries">Inquiries</button>
                    </div>

                    <!-- Personal Info -->
                    <div id="tab-personal-info" class="tab-content">
                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-man"></i><span class="fw-bold mx-2">Gender:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($chefGender); ?></span></div>
                      </div>
                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-cake"></i><span class="fw-bold mx-2">Date of Birth:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($chefDOB); ?></span></div>
                      </div>
                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-flag"></i><span class="fw-bold mx-2">Nationality:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($nationalityName); ?></span></div>
                      </div>
                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-language"></i><span class="fw-bold mx-2">Languages Spoken:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo h($chefLanguagesSpokenAll); ?></span></div>
                      </div>
                      <div class="row mb-3">
                        <div class="col-md-3 col-sm-12 col-xs-12 mb-2"><i class="ti ti-message"></i><span class="fw-bold mx-2">Summary:</span></div>
                        <div class="col-md-9 col-sm-12 col-xs-12 mb-2"><span><?php echo $chefAboutSummary; ?></span></div>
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

                    <!-- BOOKINGS TAB (DEFAULT ACTIVE) -->
                    <div id="tab-bookings" class="tab-content active">

                      <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-3 mt-3">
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

                      <!-- MOBILE (cards) -->
                      <div class="d-block d-md-none">
                        <?php if (empty($bookingRows)) { ?>
                          <div class="text-center text-muted py-4">No accepted bookings found for the selected dates.</div>
                        <?php } else { ?>
                          <?php foreach($bookingRows as $br) { ?>
                            <a href="<?php echo h(chefBookingViewUrl($br['reqUniqueID'])); ?>" class="text-decoration-none text-body">
                              <div class="pf-booking-card p-3 mb-3">
                                <div class="d-flex align-items-start justify-content-between gap-2">
                                  <div>
                                    <div class="fw-semibold">Req #<?php echo h($br['reqID']); ?></div>
                                    <div class="text-muted small text-break"><?php echo h($br['reqUniqueID']); ?></div>
                                  </div>
                                  <div>
                                    <?php if (($br['paymentStatus'] ?? '') === 'PAID') { ?>
                                      <span class="badge bg-success">PAID</span>
                                    <?php } else { ?>
                                      <span class="badge bg-danger">UNPAID</span>
                                    <?php } ?>
                                  </div>
                                </div>

                                <hr class="my-2">

                                <div class="small">
                                  <div class="pf-kv"><span><strong>Date</strong></span><span><?php echo h($br['nextEventDate'] ?: '-'); ?></span></div>
                                  <div class="pf-kv"><span><strong>Time</strong></span><span><?php echo h($br['reqEventTime'] ?: '-'); ?></span></div>
                                  <div class="pf-kv"><span><strong>City</strong></span><span><?php echo h($br['reqEventCityName'] ?: '-'); ?></span></div>
                                  <div class="pf-kv"><span><strong>Guests</strong></span><span><?php echo h($br['reqEventGuest'] ?: '-'); ?></span></div>
                                  <div class="pf-kv"><span><strong>Type</strong></span><span><?php echo h($br['reqEventType'] ?: '-'); ?></span></div>
                                </div>

                                <div class="mt-2 text-primary small fw-semibold">Tap to view booking →</div>
                              </div>
                            </a>
                          <?php } ?>
                        <?php } ?>
                      </div>

                      <!-- DESKTOP (datatable) -->
                      <div class="d-none d-md-block">
                        <div class="table-responsive">
                          <table id="chef-bookings-tbl" class="table table-striped border-top">
                            <thead>
                              <tr>
                                <th>Req ID</th>
                                <th>Payment</th>
                                <th>Next Event Date</th>
                                <th>Time</th>
                                <th>City</th>
                                <th>Customer</th>
                                <th>Guests</th>
                                <th>Event Type</th>
                                <th>Created</th>
                              </tr>
                            </thead>
                            <tbody>
                              <?php if (!empty($bookingRows)) { ?>
                                <?php foreach($bookingRows as $br) { ?>
                                  <tr class="pf-row" data-href="<?php echo h(chefBookingViewUrl($br['reqUniqueID'])); ?>">
                                    <td>
                                      <a class="fw-semibold text-decoration-none" href="<?php echo h(chefBookingViewUrl($br['reqUniqueID'])); ?>">
                                        <?php echo h($br['reqID']); ?>
                                      </a>
                                      <div class="text-muted small"><?php echo h($br['reqUniqueID']); ?></div>
                                    </td>

                                    <td>
                                      <?php if (($br['paymentStatus'] ?? '') === 'PAID') { ?>
                                        <span class="badge bg-success">PAID</span>
                                      <?php } else { ?>
                                        <span class="badge bg-danger">UNPAID</span>
                                      <?php } ?>
                                    </td>

                                    <td><?php echo h($br['nextEventDate'] ?: '-'); ?></td>
                                    <td><?php echo h($br['reqEventTime'] ?: '-'); ?></td>
                                    <td><?php echo h($br['reqEventCityName'] ?: '-'); ?> <span class="text-muted small">(ID: <?php echo h($br['reqEventCityID']); ?>)</span></td>
                                    <td><?php echo h($br['customerName'] ?: '-'); ?></td>
                                    <td><?php echo h($br['reqEventGuest'] ?: '-'); ?></td>
                                    <td><?php echo h($br['reqEventType'] ?: '-'); ?></td>
                                    <td><?php echo h($br['reqCreatedDate'] ?: '-'); ?></td>
                                  </tr>
                                <?php } ?>
                              <?php } ?>
                            </tbody>
                          </table>
                        </div>
                      </div>

                    </div>
                    <!-- /BOOKINGS TAB -->


                    <div id="tab-inquiries" class="tab-content">
                      <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-3">
                        <div>
                          <h5 class="mb-1">Inquiries</h5>
                          <div class="text-muted small">Customer contact details are hidden. Respond with Accept/Reject + proposal.</div>
                        </div>
                      </div>
                    
                      <?php if (empty($inquiryRows)) { ?>
                        <div class="alert alert-info">No inquiries assigned to you yet.</div>
                      <?php } else { ?>
                    
                        <div class="row g-3">
                          <?php foreach($inquiryRows as $ir) { 
                            $badge = '<span class="badge bg-secondary">Pending</span>';
                            if ($ir['responseStatus'] === 'Accepted') $badge = '<span class="badge bg-success">Accepted</span>';
                            if ($ir['responseStatus'] === 'Rejected') $badge = '<span class="badge bg-danger">Rejected</span>';
                    
                            // mask customer name to initials only
                            $maskedName = customerInitials($ir['enquiryFullname']);
                          ?>
                            <div class="col-12">
                              <div class="border rounded p-3">
                                <div class="d-flex flex-column flex-md-row justify-content-between gap-2">
                                  <div class="fw-semibold">
                                    Inquiry #<?php echo h($ir['enquiryID']); ?>
                                    <span class="text-muted small">• Assigned: <?php echo h($ir['assignedDate']); ?></span>
                                  </div>
                                  <div><?php echo $badge; ?></div>
                                </div>
                    
                                <div class="mt-2 row g-2">
                                  <div class="col-md-3"><strong>Customer:</strong> <?php echo h($maskedName); ?></div>
                                  <div class="col-md-3"><strong>Date:</strong> <?php echo h($ir['enquiryEventDate']); ?></div>
                                  <div class="col-md-3"><strong>Time:</strong> <?php echo h($ir['enquiryMealTime'] ?: '-'); ?></div>
                                <div class="col-md-3">
                                  <strong>City:</strong>
                                  <?php echo h($ir['cityName'] ?: '-'); ?>
                                  <?php if (!empty($ir['enquiryPostalCode'])) { ?>
                                    <span class="text-muted">(<?php echo h($ir['enquiryPostalCode']); ?>)</span>
                                  <?php } ?>
                                </div>
                    
                                  <div class="col-md-3"><strong>Guests:</strong> <?php echo h($ir['enquiryGuests']); ?></div>
                                  <div class="col-md-3"><strong>Type:</strong> <?php echo h($ir['enquiryType']); ?></div>
                                  <div class="col-md-3"><strong>Choice:</strong> <?php echo h($ir['enquiryChoice']); ?></div>
                                  <div class="col-md-3"><strong>Budget:</strong> <?php echo h($ir['enquiryBudget']); ?></div>
                    
                                  <div class="col-12">
                                    <strong>Details:</strong><br>
                                    <div class="text-muted"><?php echo nl2br(h($ir['enquiryDetails'])); ?></div>
                                  </div>
                                </div>
                    
                                <hr>
                    
                                <?php if ($ir['responseStatus'] === 'Pending') { ?>
                                  <form method="post" class="mt-2">
                                    <input type="hidden" name="action" value="chef_inquiry_response">
                                    <input type="hidden" name="assignmentID" value="<?php echo h($ir['assignmentID']); ?>">
                                    <div class="mb-2">
                                      <label class="form-label">
                                        Price per person (inclusive of platform fees) <span class="text-danger">*</span>
                                      </label>
                                      <input
                                        type="number"
                                        name="pricePerPerson"
                                        class="form-control"
                                        step="0.01"
                                        min="0"
                                        placeholder="e.g., 95"
                                      >
                                      <div class="text-muted small mt-1">
                                        Enter the final per-person price the client should pay (fees included).
                                      </div>
                                    </div>
                                    <div class="mb-2">
                                      <label class="form-label">Your Proposal</label>
                                      <textarea name="proposalText" class="form-control" rows="3" placeholder="Enter your proposal (required for Accept)"></textarea>
                                    </div>
                    
                                    <div class="d-flex gap-2">
                                      <button type="submit" name="decision" value="Accepted" class="btn btn-success">Accept</button>
                                      <button type="submit" name="decision" value="Rejected" class="btn btn-outline-danger">Reject</button>
                                    </div>
                                  </form>
                                <?php } else { ?>
                                  <div class="text-muted small">
                                    Responded: <?php echo h($ir['respondedDate'] ?: '-'); ?>
                                  </div>
                                  <div class="mt-2">
                                  <strong>Price per person (incl. fees):$</strong>
                                  <?php echo $ir['pricePerPerson'] !== null ? '$'.h(number_format((float)$ir['pricePerPerson'], 2)) : '-'; ?>
                                </div>
                                  <div class="mt-2">
                                    <strong>Your Proposal:</strong><br>
                                    <?php echo nl2br(h($ir['proposalText'] ?: '-')); ?>
                                  </div>
                                <?php } ?>
                    
                              </div>
                            </div>
                          <?php } ?>
                        </div>
                    
                      <?php } ?>
                    </div>
                  </div><!-- /tabs wrapper -->
                </div>
              </div>

            </div>
          </div>
        </div>

        <?php include('include-footer.php'); ?>
      </main>
    </div>
  </section>

  <?php include('include-scripts.php'); ?>

  <script src="../js/datatables.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
console.log('Chef profile JS loaded');
  // --- tab click handler (no inline onclick needed) ---
  const tabsWrap = document.getElementById('chef-profile-tabs');
  if (tabsWrap) {
    tabsWrap.addEventListener('click', function (e) {
      const btn = e.target.closest('.tab-button');
      if (!btn) return;

      e.preventDefault();
      e.stopPropagation();

      const tabId = btn.getAttribute('data-tab');
      if (!tabId) return;

      document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
      document.querySelectorAll('.tab-button').forEach(el => el.classList.remove('active'));

      const tab = document.getElementById(tabId);
      if (tab) tab.classList.add('active');
      btn.classList.add('active');

      // keep hash in URL (optional)
      history.replaceState(null, '', '#' + tabId);
    });
  }

  // --- open tab from hash on load ---
  if (window.location.hash) {
    const id = window.location.hash.replace('#', '');
    const btn = document.querySelector('#chef-profile-tabs .tab-button[data-tab="' + id + '"]');
    if (btn) btn.click();
  }

});

tabsWrap.addEventListener('click', function (e) {
  console.log('TAB CLICK', e.target); // <-- add this
  const btn = e.target.closest('.tab-button');
  if (!btn) return;

  console.log('BUTTON FOUND', btn.getAttribute('data-tab')); // <-- add this
});
</script>
<script>
document.addEventListener('click', function(e){
  const btn = e.target.closest('button[name="decision"]');
  if(!btn) return;
  const form = btn.closest('form');
  if(!form) return;

  const price = form.querySelector('input[name="pricePerPerson"]');
  const proposal = form.querySelector('textarea[name="proposalText"]');

  if(btn.value === 'Accepted') {
    if(price) price.setAttribute('required', 'required');
    if(proposal) proposal.setAttribute('required', 'required');
  } else {
    if(price) price.removeAttribute('required');
    if(proposal) proposal.removeAttribute('required');
  }
});
</script>

</body>
</html>