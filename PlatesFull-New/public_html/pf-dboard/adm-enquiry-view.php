<?php
include('include-config.php');
$pageTitle = 'Admin Dashboard - Enquiry Details';

date_default_timezone_set('America/Chicago');

$msg = $fmsg = '';

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }


function redact_contact_info($text) {
  $text = (string)$text;

  // 1) Emails
  // Example: john.doe+test@gmail.com -> [email hidden]
  $text = preg_replace(
    '/\b[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}\b/i',
    '[email hidden]',
    $text
  );

  // 2) Phone numbers (US-style, flexible)
  // Matches:
  // 512-555-1212, (512) 555-1212, 512.555.1212, 512 555 1212, +1 512 555 1212
  // Avoids catching small numbers by requiring ~10 digits total
  $text = preg_replace_callback(
    '/(?<!\d)(?:\+?1[\s\-.]?)?(?:\(\s*\d{3}\s*\)|\d{3})[\s\-.]?\d{3}[\s\-.]?\d{4}(?!\d)/',
    function($m){
      // Optional: show last 2 digits for reference
      $digits = preg_replace('/\D+/', '', $m[0]);
      $last2 = substr($digits, -2);
      return '[phone hidden **' . $last2 . ']';
    },
    $text
  );

  return $text;
}


// Build domain once (used for profile links + inquiry link)
$protocol   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$domainName = $protocol . ($_SERVER['HTTP_HOST'] ?? '');

// -----------------------------
// Slug + Profile URL helpers
// -----------------------------
function slugify_lastname($lastname) {
  $s = strtolower(trim((string)$lastname));
  $s = preg_replace('/\s+/', '-', $s);          // spaces -> hyphen
  $s = preg_replace('/[^a-z0-9\-]/', '', $s);   // remove special chars
  $s = preg_replace('/\-+/', '-', $s);          // collapse hyphens
  return $s ?: 'chef';
}

function chef_profile_url($domainName, $lastName, $chefUniqueID) {
  $slug = slugify_lastname($lastName);
  return rtrim($domainName, '/') . '/profile/' . $slug . '/' . $chefUniqueID;
}

// Infer a “Menu” title from the first line of proposal text (fallback)
function infer_menu_title($proposalText) {
  $t = trim((string)$proposalText);
  if ($t === '') return 'Chef Proposal';
  $lines = preg_split("/\r\n|\n|\r/", $t);
  $first = trim((string)($lines[0] ?? ''));
  if ($first !== '' && mb_strlen($first) <= 70 && !preg_match('/\.$/', $first)) return $first;
  return 'Chef Proposal';
}

function customerInitials($full) {
  $full = trim(preg_replace('/\s+/', ' ', (string)$full));
  if ($full === '') return '-';
  $parts = explode(' ', $full);
  $first = $parts[0] ?? '';
  $last  = (count($parts) > 1) ? $parts[count($parts)-1] : '';
  $fi = $first !== '' ? strtoupper(mb_substr($first, 0, 1)) : '';
  $li = $last  !== '' ? strtoupper(mb_substr($last,  0, 1)) : '';
  return trim($fi . ' ' . $li);
}

// -----------------------------
// Draft output (Collate)
// -----------------------------
$draftSubject = '';
$draftBody    = '';
$draftBodyHtml = '';

// -----------------------------
// Input
// -----------------------------
$eid = isset($_GET['eid']) ? (int)$_GET['eid'] : 0;
if ($eid <= 0) {
  header("Location: adm-enquiries.php");
  exit;
}

// -----------------------------
// Load enquiry + derive city
// -----------------------------
$enq = null;
$enqSql = "
  SELECT
    e.*,
    p.cityID,
    c.cityName
  FROM enquiry_request e
  LEFT JOIN sm_postal_code p
    ON p.postalcodeName = e.enquiryPostalCode AND p.postalcodeFlag=1
  LEFT JOIN sm_city c
    ON c.cityID = p.cityID
  WHERE e.enquiryID = {$eid}
    AND e.enquiryFlag = 1
  LIMIT 1
";
$enqRes = $mysqli->query($enqSql);
if (!$enqRes || $enqRes->num_rows === 0) {
  header("Location: adm-enquiries.php");
  exit;
}
$enq = $enqRes->fetch_assoc();

// Normalize event date
$eventDate = trim((string)$enq['enquiryEventDate']);
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $eventDate)) {
  $eventDate = '';
}
$cityID = isset($enq['cityID']) ? (int)$enq['cityID'] : 0;

// -----------------------------
// Handle "Send to selected chefs"
// -----------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'send_to_chefs') {

  $selected = isset($_POST['chef_ids']) && is_array($_POST['chef_ids']) ? $_POST['chef_ids'] : [];
  $selected = array_map('intval', $selected);
  $selected = array_values(array_filter($selected, function($v){ return $v > 0; }));

  if (empty($selected)) {
    $fmsg = "Please select at least one chef.";
  } else {

    $adminID = isset($_SESSION['pfd-details']['userID']) ? (int)$_SESSION['pfd-details']['userID'] : 0;

    require_once __DIR__ . '/mc-inquiry-assigned-to-chef.php';

    foreach ($selected as $chefID) {
      $chefID = (int)$chefID;

      // 1) Insert assignment (ignore duplicates)
      $ins = $mysqli->query("
        INSERT IGNORE INTO enquiry_assignment (enquiryID, chefID, assignedBy, assignmentStatus, assignmentFlag)
        VALUES ({$eid}, {$chefID}, {$adminID}, 'Sent', 1)
      ");
      if (!$ins) continue;

      $insertedNew = ($mysqli->affected_rows === 1);

      // 2) Get assignmentID
      $aRes = $mysqli->query("
        SELECT assignmentID
        FROM enquiry_assignment
        WHERE enquiryID={$eid} AND chefID={$chefID} AND assignmentFlag=1
        LIMIT 1
      ");
      if (!$aRes || $aRes->num_rows === 0) continue;

      $assignmentID = (int)$aRes->fetch_assoc()['assignmentID'];

      // 3) Ensure response row exists
      $mysqli->query("
        INSERT IGNORE INTO enquiry_chef_response (assignmentID, enquiryID, chefID, responseStatus, responseStatusFlag)
        VALUES ({$assignmentID}, {$eid}, {$chefID}, 'Pending', 1)
      ");

      // 4) Send email ONLY if new assignment
      if ($insertedNew) {

        $cRes = $mysqli->query("
          SELECT chefFirstName, chefEmail
          FROM ppl_chef
          WHERE chefID={$chefID}
          LIMIT 1
        ");
        if (!$cRes || $cRes->num_rows === 0) continue;
        $cRow = $cRes->fetch_assoc();

        $eRes = $mysqli->query("
          SELECT enquiryID, enquiryEventDate, enquiryMealTime, enquiryGuests, enquiryBudget, enquiryDetails, enquiryPostalCode
          FROM enquiry_request
          WHERE enquiryID={$eid}
          LIMIT 1
        ");
        if (!$eRes || $eRes->num_rows === 0) continue;
        $eRow = $eRes->fetch_assoc();

        $cityName = '';
        if (!empty($eRow['enquiryPostalCode'])) {
          $pc = $mysqli->real_escape_string($eRow['enquiryPostalCode']);
          $cityRes = $mysqli->query("
            SELECT c.cityName
            FROM sm_postal_code p
            LEFT JOIN sm_city c ON c.cityID = p.cityID
            WHERE p.postalcodeName='{$pc}' AND p.postalcodeFlag=1
            LIMIT 1
          ");
          if ($cityRes && $cityRes->num_rows > 0) {
            $cityName = $cityRes->fetch_assoc()['cityName'] ?? '';
          }
        }

        // Vars expected by mail file
        $chefFirstName     = $cRow['chefFirstName'];
        $chefUsername      = $cRow['chefEmail'];
        $enquiryID         = (int)$eRow['enquiryID'];
        $enquiryEventDate  = (string)($eRow['enquiryEventDate'] ?? '');
        $enquiryMealTime   = (string)($eRow['enquiryMealTime'] ?? 'TBD');
        $enquiryGuests     = (string)($eRow['enquiryGuests'] ?? '');
        $enquiryBudget     = (string)($eRow['enquiryBudget'] ?? '');
        $enquiryDetails    = (string)($eRow['enquiryDetails'] ?? '');

        $inquiryLink = $domainName . "/pf-dboard/cg-profile.php#tab-inquiries";

        sendInquiryAssignedEmail(
          $chefFirstName,
          $chefUsername,
          $enquiryID,
          $enquiryEventDate,
          $enquiryMealTime,
          $enquiryGuests,
          $enquiryBudget,
          $enquiryDetails,
          $inquiryLink,
          $cityName
        );
      }
    }

    $msg = "Enquiry sent to selected chefs.";
  }
}

// -----------------------------
// Availability calculations
// -----------------------------
$chefs = [];
if ($cityID > 0 && $eventDate !== '') {

  $cityIdStr = $mysqli->real_escape_string((string)$cityID);
  $eventDateEsc = $mysqli->real_escape_string($eventDate);

  $cleanDatesExpr = "REPLACE(REPLACE(REPLACE(REPLACE(b.reqEventDates,' ',''), CHAR(13), ''), CHAR(10), ''), CHAR(9), '')";

  $chefSql = "
    SELECT
      c.chefID,
      c.chefUniqueID,
      CONCAT(c.chefFirstName,' ',c.chefLastName) AS chefName,

      CASE WHEN pto.chefID IS NULL THEN 0 ELSE 1 END AS hasPTO,
      CASE WHEN acc.chefID IS NULL THEN 0 ELSE 1 END AS hasBooked,
      CASE WHEN pen.chefID IS NULL THEN 0 ELSE 1 END AS hasHold,

      a.assignmentID,
      COALESCE(r.responseStatus,'') AS responseStatus,
      COALESCE(r.proposalText,'') AS proposalText,
      r.pricePerPerson,
      r.respondedDate

    FROM ppl_chef c

    LEFT JOIN (
      SELECT DISTINCT chefID
      FROM chef_not_available_dates
      WHERE datesStatus = 1
        AND datesFlag = 1
        AND notAvailableDate = '{$eventDateEsc}'
    ) pto ON pto.chefID = c.chefID

    LEFT JOIN (
      SELECT DISTINCT b.chefID
      FROM booking_request b
      WHERE b.reqStatus = 1
        AND b.reqFlag = 1
        AND b.reqChefStatus = 'Accepted'
        AND b.reqEventCityID = {$cityID}
        AND FIND_IN_SET('{$eventDateEsc}', {$cleanDatesExpr}) > 0
    ) acc ON acc.chefID = c.chefID

    LEFT JOIN (
      SELECT DISTINCT b.chefID
      FROM booking_request b
      WHERE b.reqStatus = 1
        AND b.reqFlag = 1
        AND b.reqChefStatus = 'Pending'
        AND b.reqEventCityID = {$cityID}
        AND FIND_IN_SET('{$eventDateEsc}', {$cleanDatesExpr}) > 0
    ) pen ON pen.chefID = c.chefID

    LEFT JOIN enquiry_assignment a
      ON a.enquiryID = {$eid}
     AND a.chefID = c.chefID
     AND a.assignmentFlag = 1
     AND a.assignmentStatus = 'Sent'

    LEFT JOIN enquiry_chef_response r
      ON r.assignmentID = a.assignmentID
     AND r.responseStatusFlag = 1

    WHERE
      c.chefActive = 'Active'
      AND c.chefStatus = 1
      AND c.chefFlag = 1 AND c.chefShowInWeb='Yes'
      AND c.chefCityServed IS NOT NULL
      AND c.chefCityServed <> ''
      AND JSON_CONTAINS(c.chefCityServed, JSON_QUOTE('{$cityIdStr}'))

    ORDER BY chefName
  ";

  $res = $mysqli->query($chefSql);
  if (!$res) {
    $fmsg = "Chef availability SQL error: " . $mysqli->error;
  } else {
    while ($r = $res->fetch_assoc()) $chefs[] = $r;
  }
}

// -----------------------------
// Responses list (for admin view)
// NOTE: Added chefLastName + chefUniqueID so we can build profile URL
// -----------------------------
$responses = [];
$respSql = "
  SELECT
    a.assignmentID,
    a.chefID,
    ch.chefFirstName,
    ch.chefLastName,
    ch.chefUniqueID,
    CONCAT(ch.chefFirstName,' ',ch.chefLastName) AS chefName,
    a.assignedDate,
    COALESCE(r.responseStatus,'Pending') AS responseStatus,
    COALESCE(r.proposalText,'') AS proposalText,
    r.pricePerPerson,
    r.respondedDate
  FROM enquiry_assignment a
  JOIN ppl_chef ch ON ch.chefID = a.chefID
  LEFT JOIN enquiry_chef_response r ON r.assignmentID = a.assignmentID AND r.responseStatusFlag=1
  WHERE a.enquiryID = {$eid}
    AND a.assignmentFlag=1
    AND a.assignmentStatus='Sent'
  ORDER BY
    FIELD(COALESCE(r.responseStatus,'Pending'),'Accepted','Pending','Rejected'),
    a.assignedDate DESC
";
$rr = $mysqli->query($respSql);
if ($rr) {
  while ($row = $rr->fetch_assoc()) $responses[] = $row;
}

// -----------------------------
// Handle Collate Draft (ONLY Accepted proposals)
// -----------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'collate_draft') {

  $selected = isset($_POST['assignment_ids']) && is_array($_POST['assignment_ids']) ? $_POST['assignment_ids'] : [];
  $selected = array_map('intval', $selected);
  $selected = array_values(array_filter($selected, function($v){ return $v > 0; }));

  if (empty($selected)) {
    $fmsg = "Please select at least one Accepted proposal to collate.";
  } else {

    $selMap = array_flip($selected);
    $picked = [];

    // Server-side enforcement: ONLY Accepted
    foreach ($responses as $r) {
      $aid = (int)$r['assignmentID'];
      if (!isset($selMap[$aid])) continue;
      if (($r['responseStatus'] ?? '') !== 'Accepted') continue; // enforce
      $picked[] = $r;
    }

    if (empty($picked)) {
      $fmsg = "Please select at least one Accepted proposal to collate.";
    } else {

      $clientName = trim((string)($enq['enquiryFullname'] ?? 'there'));
      $eventDateNice = trim((string)($enq['enquiryEventDate'] ?? ''));

      $draftSubject = "Platesfull proposals for your event" . ($eventDateNice ? " – {$eventDateNice}" : "") . " (Enquiry #{$eid})";

     // TEXT email
$lines = [];
$lines[] = "Hi " . ($clientName ?: 'there') . ",";
$lines[] = "";
$lines[] = "Here are chef proposal options for your event:";
$lines[] = "";

// HTML email
$html = [];
$html[] = "<p>Hi " . h($clientName ?: 'there') . ",</p>";
$html[] = "<p>Here are chef proposal options for your event:</p>";

foreach ($picked as $r) {

  $menuTitle = infer_menu_title($r['proposalText'] ?? '');
  $ppp = $r['pricePerPerson'];

  $pppText = ($ppp !== null && $ppp !== '' && is_numeric($ppp))
    ? '$' . number_format((float)$ppp, 2) . " per person"
    : "To confirm";

  $lastOnly = trim((string)($r['chefLastName'] ?? 'Chef'));
  if ($lastOnly === '') $lastOnly = 'Chef';

  $profile = '';
  if (!empty($r['chefUniqueID'])) {
    $profile = chef_profile_url($domainName, $r['chefLastName'] ?? '', $r['chefUniqueID']);
  }

  // --- TEXT block ---
  $lines[] = "----------------------------------------";
  $lines[] = "Chef: " . $lastOnly;
  $lines[] = "Menu: " . $menuTitle;
  $lines[] = "Price per person: " . $pppText;
  $lines[] = "";

  $pt = trim(redact_contact_info($r['proposalText'] ?? ''));
  if ($pt !== '') {
    $lines[] = "Proposal:";
    $lines[] = $pt;
    $lines[] = "";
  }

  if ($profile) {
    // raw URL => most email clients auto-link
    $lines[] = "Chef profile: " . $profile;
    $lines[] = "";
  }

  // --- HTML block ---
  $html[] = "<hr>";
  $html[] = "<p><strong>Chef:</strong> " . h($lastOnly) . "<br>"
          . "<strong>Menu:</strong> " . h($menuTitle) . "<br>"
          . "<strong>Price per person:</strong> " . h($pppText) . "</p>";

  if ($pt !== '') {
    $html[] = "<p><strong>Proposal:</strong><br>" . nl2br(h($pt)) . "</p>";
  }

  if ($profile) {
    // clickable hyperlink
    $html[] = '<p><strong>Chef profile:</strong> <a href="' . h($profile) . '">' . h($profile) . '</a></p>';
  }
}

// Summary section (TEXT)
$lines[] = "----------------------------------------";
$lines[] = "Summary (price per person):";
foreach ($picked as $r) {
  $menuTitle = infer_menu_title($r['proposalText'] ?? '');
  $ppp = $r['pricePerPerson'];
  $pppText = ($ppp !== null && $ppp !== '' && is_numeric($ppp))
    ? '$' . number_format((float)$ppp, 2)
    : "To confirm";

  $lastOnly = trim((string)($r['chefLastName'] ?? 'Chef'));
  if ($lastOnly === '') $lastOnly = 'Chef';

  $lines[] = "- " . $menuTitle . " (" . $lastOnly . "): " . $pppText . " per person";
}

$lines[] = "";
$lines[] = "Reply with your preferred option and we’ll confirm availability and next steps.";
$lines[] = "";
$lines[] = "Regards,";
$lines[] = "Platesfull";

$draftBody = implode("\n", $lines);

// Summary section (HTML)
$html[] = "<hr>";
$html[] = "<p><strong>Summary (price per person):</strong></p><ul>";
foreach ($picked as $r) {
  $menuTitle = infer_menu_title($r['proposalText'] ?? '');
  $ppp = $r['pricePerPerson'];
  $pppText = ($ppp !== null && $ppp !== '' && is_numeric($ppp))
    ? '$' . number_format((float)$ppp, 2)
    : "To confirm";

  $lastOnly = trim((string)($r['chefLastName'] ?? 'Chef'));
  if ($lastOnly === '') $lastOnly = 'Chef';

  $html[] = "<li>" . h($menuTitle) . " (" . h($lastOnly) . "): " . h($pppText) . " per person</li>";
}
$html[] = "</ul>";
$html[] = "<p>Reply with your preferred option and we’ll confirm availability and next steps.</p>";
$html[] = "<p>Regards,<br>Platesfull</p>";

$draftBodyHtml = implode("\n", $html);
      $msg = "Draft created. Scroll down to see Collated Email Draft.";
    }
  }
}

?>
<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="horizontal-menu-template-no-customizer">

<?php include('include-header.php'); ?>

<body>
<div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
  <div class="layout-container">

    <?php include('include-adm-navbar.php'); ?>

    <main class="layout-page">
      <div class="content-wrapper">

        <?php include('include-adm-sidebar.php'); ?>

        <div class="container-xxl flex-grow-1 container-p-y">
          <div class="row">

            <?php if($msg != '') { ?>
              <div class="alert alert-primary alert-dismissible" role="alert">
                <?php echo h($msg); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            <?php } ?>
            <?php if($fmsg != '') { ?>
              <div class="alert alert-danger alert-dismissible" role="alert">
                <?php echo h($fmsg); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            <?php } ?>

            <div class="col-12">
              <div class="card">
                <div class="d-flex align-items-center justify-content-between p-4">
                  <h3 class="fw-semibold mb-0">Enquiry #<?php echo h($enq['enquiryID']); ?></h3>
                  <a class="btn btn-outline-secondary" href="adm-enquiries.php">Back</a>
                </div>

                <!-- Enquiry Details -->
                <div class="px-4 pb-4">
                  <div class="row g-3">
                    <div class="col-md-6">
                      <div class="border rounded p-3">
                        <div class="text-muted small mb-2">Customer (Admin view)</div>
                        <div class="fw-semibold"><?php echo h($enq['enquiryFullname']); ?> <span class="text-muted">(<?php echo h(customerInitials($enq['enquiryFullname'])); ?>)</span></div>
                        <div class="mt-2"><strong>Email:</strong> <?php echo h($enq['enquiryEmail']); ?></div>
                        <div><strong>Phone:</strong> <?php echo h($enq['enquiryPhone']); ?></div>
                        <div class="mt-2"><strong>Type:</strong> <?php echo h($enq['enquiryType']); ?></div>
                        <div><strong>Choice:</strong> <?php echo h($enq['enquiryChoice']); ?></div>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="border rounded p-3">
                        <div class="text-muted small mb-2">Event</div>
                        <div><strong>Date:</strong> <?php echo h($enq['enquiryEventDate']); ?></div>
                        <div><strong>Meal Time:</strong> <?php echo h($enq['enquiryMealTime'] ?: '-'); ?></div>
                        <div><strong>Guests:</strong> <?php echo h($enq['enquiryGuests']); ?></div>
                        <div><strong>Budget:</strong> <?php echo h($enq['enquiryBudget']); ?></div>
                        <div><strong>Postal Code:</strong> <?php echo h($enq['enquiryPostalCode']); ?></div>
                        <div><strong>City:</strong> <?php echo h($enq['cityName'] ?: '-'); ?> <span class="text-muted small">(ID: <?php echo h($cityID); ?>)</span></div>
                      </div>
                    </div>

                    <div class="col-12">
                      <div class="border rounded p-3">
                        <div class="text-muted small mb-2">Details</div>
                        <div><?php echo nl2br(h($enq['enquiryDetails'])); ?></div>
                        <div class="mt-2 text-muted small">
                          Cuisine: <?php echo h($enq['enquiryCuisine'] ?: '-'); ?> • Dietary: <?php echo h($enq['enquiryDietary'] ?: '-'); ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Chefs list + assign -->
                <div class="px-4 pb-4">
                  <h5 class="mb-3">Chefs in this City (Availability for <?php echo h($eventDate ?: '-'); ?>)</h5>

                  <?php if ($cityID <= 0) { ?>
                    <div class="alert alert-warning">Could not detect city from postal code. Please ensure sm_postal_code has a row where postalcodeName equals enquiryPostalCode.</div>
                  <?php } else if ($eventDate === '') { ?>
                    <div class="alert alert-warning">Enquiry event date is not in YYYY-MM-DD format. Please normalize enquiryEventDate.</div>
                  <?php } else { ?>

                    <form method="post">
                      <input type="hidden" name="action" value="send_to_chefs">

                      <div class="table-responsive">
                        <table id="chef-tbl" class="table table-striped border-top">
                          <thead>
                            <tr>
                              <th style="width:60px;">Select</th>
                              <th>Chef</th>
                              <th style="width:220px;">Availability</th>
                              <th style="width:220px;">Inquiry Status</th>
                              <th>Proposal (Admin view)</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php foreach($chefs as $c) {
                              $hasPTO = (int)$c['hasPTO'] === 1;
                              $hasBooked = (int)$c['hasBooked'] === 1;
                              $hasHold = (int)$c['hasHold'] === 1;

                              $availHtml = '';
                              if (!$hasPTO && !$hasBooked && !$hasHold) {
                                $availHtml = '<span class="badge bg-success">AVAILABLE</span>';
                              } else {
                                if ($hasBooked) $availHtml .= '<span class="badge bg-primary me-1">BOOKED</span>';
                                if ($hasHold)   $availHtml .= '<span class="badge bg-warning text-dark me-1">HOLD</span>';
                                if ($hasPTO)    $availHtml .= '<span class="badge bg-danger me-1">PTO</span>';
                              }

                              $assigned = !empty($c['assignmentID']);
                              $respStatus = $c['responseStatus'] ?: ($assigned ? 'Pending' : '');
                              $respBadge = '';
                              if ($assigned) {
                                if ($respStatus === 'Accepted') $respBadge = '<span class="badge bg-success">Accepted</span>';
                                else if ($respStatus === 'Rejected') $respBadge = '<span class="badge bg-danger">Rejected</span>';
                                else $respBadge = '<span class="badge bg-secondary">Pending</span>';
                              } else {
                                $respBadge = '<span class="badge bg-light text-muted">Not Sent</span>';
                              }
                            ?>
                              <tr>
                                <td>
                                  <?php if(!$assigned) { ?>
                                    <input type="checkbox" name="chef_ids[]" value="<?php echo h($c['chefID']); ?>">
                                  <?php } else { ?>
                                    <span class="text-muted small">—</span>
                                  <?php } ?>
                                </td>
                                <td class="fw-semibold"><?php echo h($c['chefName']); ?> <div class="text-muted small">ChefID: <?php echo h($c['chefID']); ?></div></td>
                                <td><?php echo $availHtml; ?></td>
                                <td><?php echo $respBadge; ?> <?php if($assigned){ ?><div class="text-muted small">Assigned</div><?php } ?></td>
                                <td><?php echo $assigned ? nl2br(h($c['proposalText'] ?: '-')) : '-'; ?></td>
                              </tr>
                            <?php } ?>
                          </tbody>
                        </table>
                      </div>

                      <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Send Inquiry to Selected Chefs</button>
                        <a class="btn btn-outline-secondary" href="adm-enquiry-view.php?eid=<?php echo h($eid); ?>">Refresh</a>
                      </div>

                      <div class="text-muted small mt-2">
                        Availability logic: AVAILABLE if no PTO (chef_not_available_dates datesStatus=1 & datesFlag=1) and no Accepted/Pending booking for this city/date.
                      </div>

                    </form>
                  <?php } ?>
                </div>

                <!-- Responses section -->
                <div class="px-4 pb-5">
                  <h5 class="mb-3">Chef Responses</h5>

                  <!-- Collate form (ONLY Accepted) -->
                  <form method="post">
                    <input type="hidden" name="action" value="collate_draft">

                    <div class="table-responsive">
                      <table id="resp-tbl" class="table table-striped border-top">
                        <thead>
                          <tr>
                            <th style="width:80px;">Select</th>
                            <th>Chef</th>
                            <th>Status</th>
                            <th>Responded</th>
                            <th>Proposal</th>
                            <th>Price pp</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php if (!empty($responses)) { ?>
                            <?php foreach($responses as $r) {
                              $badge = '<span class="badge bg-secondary">Pending</span>';
                              if ($r['responseStatus'] === 'Accepted') $badge = '<span class="badge bg-success">Accepted</span>';
                              if ($r['responseStatus'] === 'Rejected') $badge = '<span class="badge bg-danger">Rejected</span>';

                              // ONLY Accepted proposals selectable
                              $canSelect = ($r['responseStatus'] === 'Accepted');
                            ?>
                              <tr>
                                <td>
                                  <?php if ($canSelect) { ?>
                                    <input type="checkbox" name="assignment_ids[]" value="<?php echo h($r['assignmentID']); ?>">
                                  <?php } else { ?>
                                    <span class="text-muted small">Accepted only</span>
                                  <?php } ?>
                                </td>
                                <td class="fw-semibold">
                                  <?php echo h($r['chefName']); ?><br>
                                  <small class="text-muted">ChefID: <?php echo h($r['chefID']); ?></small>
                                </td>
                                <td><?php echo $badge; ?></td>
                                <td><?php echo h($r['respondedDate'] ?: '-'); ?></td>
                                <td><?php echo nl2br(h($r['proposalText'] ?: '-')); ?></td>
                                <td>
                                  <?php
                                    echo ($r['pricePerPerson'] !== null && $r['pricePerPerson'] !== '')
                                      ? '$' . h(number_format((float)$r['pricePerPerson'], 2))
                                      : '-';
                                  ?>
                                </td>
                              </tr>
                            <?php } ?>
                          <?php } ?>
                        </tbody>
                      </table>
                    </div>

                    <div class="mt-3 d-flex gap-2">
                      <button type="submit" class="btn btn-secondary">Collate Accepted (Create Draft)</button>
                    </div>
                  </form>

                  <!-- Collated Draft Output -->
                  <?php if ($draftSubject || $draftBody): ?>
                    <div class="card mt-4">
                      <div class="card-body">
                        <h5 class="mb-3">Collated Email Draft</h5>

                        <label class="form-label">Subject</label>
                        <div class="d-flex gap-2">
                          <input id="draftSubject" class="form-control" value="<?php echo h($draftSubject); ?>" readonly>
                          <button type="button" class="btn btn-outline-secondary" onclick="copyText('draftSubject')">Copy</button>
                        </div>

                        <label class="form-label mt-3">Body</label>
                        <div class="d-flex gap-2 align-items-start">
                          <textarea id="draftBody" class="form-control" rows="14" readonly><?php echo h($draftBody); ?></textarea>
                          <button type="button" class="btn btn-outline-secondary" onclick="copyText('draftBody')">Copy</button>
                        </div>
                       <label class="form-label mt-3">Rendered Version (Best for Outlook)</label>

                        <div id="draftHtmlPreview"
                             style="border:1px solid #ddd; padding:16px; border-radius:8px; background:#fff;">
                          <?php echo $draftBodyHtml; ?>
                        </div>
                        
                        <div class="mt-2">
                          <button type="button"
                                  class="btn btn-outline-secondary"
                                  onclick="copyRich('draftHtmlPreview')">
                            Copy (Rich)
                          </button>
                        </div>
                        
                        <small class="text-muted d-block mt-2">
                          Click "Copy (Rich)" and paste into Outlook compose.
                          Links will remain clickable.
                        </small>
                        
                        <small class="text-muted d-block mt-2">
                          This only creates a draft. No email is sent.
                        </small>
                      </div>
                    </div>

                    <script>
                      function copyText(id){
                        const el = document.getElementById(id);
                        if (!el) return;
                        el.select?.();
                        el.setSelectionRange?.(0, 999999);
                        navigator.clipboard.writeText(el.value || '').catch(() => {
                          try { document.execCommand('copy'); } catch(e) {}
                        });
                      }
                    </script>
                  <?php endif; ?>

                </div>

              </div>
            </div>

          </div>
        </div>

        <?php include('include-footer.php'); ?>
      </div>
    </main>
  </div>
</div>

<?php include('include-scripts.php'); ?>
<script src="../js/datatables.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

  if (document.querySelector('#chef-tbl')) {
    new DataTable('#chef-tbl', {
      destroy: true,
      order: [[1,'asc']],
      layout: { topStart: { buttons: ['pageLength','colvis'] } },
      language: { emptyTable: 'No chefs found for this city/date.' }
    });
  }

  if (document.querySelector('#resp-tbl')) {
    new DataTable('#resp-tbl', {
      destroy: true,
      order: [[2,'asc']], // status column
      layout: { topStart: { buttons: ['pageLength','colvis'] } },
      language: { emptyTable: 'No chefs assigned yet.' }
    });
  }

});
</script>
</body>
</html>