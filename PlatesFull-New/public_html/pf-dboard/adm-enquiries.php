<?php
include('include-config.php');
$pageTitle = 'Admin Dashboard - Enquiries';

date_default_timezone_set('America/Chicago');

$msg = $fmsg = '';

// -----------------------------
// CSRF helper
// -----------------------------
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

// -----------------------------
// Handle Delete (only if NOT SENT)
// -----------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['action'])
    && $_POST['action'] === 'delete_enquiry') {

  $eid = isset($_POST['enquiryID']) ? (int)$_POST['enquiryID'] : 0;
  $postedToken = $_POST['csrf_token'] ?? '';

  if ($eid <= 0) {
    $fmsg = "Invalid enquiry.";
  } elseif (!hash_equals($_SESSION['csrf_token'], $postedToken)) {
    $fmsg = "Security check failed. Please refresh and try again.";
  } else {

    // Double-check it has NOT been sent
    $chk = $mysqli->query("
      SELECT
        e.enquiryID,
        (SELECT COUNT(*) FROM enquiry_assignment a
          WHERE a.enquiryID = e.enquiryID
            AND a.assignmentFlag=1
            AND a.assignmentStatus='Sent'
        ) AS sentCount
      FROM enquiry_request e
      WHERE e.enquiryID = {$eid}
        AND e.enquiryFlag = 1
      LIMIT 1
    ");

    if (!$chk || $chk->num_rows === 0) {
      $fmsg = "Enquiry not found (or already deleted).";
    } else {
      $row = $chk->fetch_assoc();
      $sentCount = (int)$row['sentCount'];

      if ($sentCount > 0) {
        $fmsg = "Cannot delete. This enquiry has already been sent to chefs.";
      } else {

        // Soft delete is safest
        $mysqli->begin_transaction();

        try {
          // 1) Soft-delete enquiry
          $ok1 = $mysqli->query("
            UPDATE enquiry_request
            SET enquiryFlag = 0,
                enquiryStatus = 0,
                enquiryModifiedDate = NOW()
            WHERE enquiryID = {$eid}
              AND enquiryFlag = 1
            LIMIT 1
          ");

          if (!$ok1 || $mysqli->affected_rows < 1) {
            throw new Exception("Failed to delete enquiry.");
          }

          // 2) OPTIONAL: cleanup any existing assignments/responses (if any exist but not sent)
          // If you truly only create assignments when sending, this will usually do nothing.
          $mysqli->query("
            UPDATE enquiry_assignment
            SET assignmentFlag = 0
            WHERE enquiryID = {$eid}
              AND assignmentFlag = 1
              AND assignmentStatus <> 'Sent'
          ");

          $mysqli->query("
            UPDATE enquiry_chef_response
            SET responseStatusFlag = 0
            WHERE enquiryID = {$eid}
              AND responseStatusFlag = 1
          ");

          $mysqli->commit();
          $msg = "Enquiry #{$eid} deleted successfully.";

        } catch (Throwable $e) {
          $mysqli->rollback();
          $fmsg = "Delete failed: " . $e->getMessage();
        }
      }
    }
  }
}



function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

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
// Filters
// -----------------------------
$today = date('Y-m-d');
$default_from = date('Y-m-d', strtotime('-14 days'));
$default_to   = date('Y-m-d', strtotime('+30 days'));

$date_from = isset($_GET['date_from']) ? trim($_GET['date_from']) : $default_from;
$date_to   = isset($_GET['date_to']) ? trim($_GET['date_to']) : $default_to;
$city_id   = isset($_GET['city_id']) ? trim($_GET['city_id']) : '';

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_from)) $date_from = $default_from;
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_to))   $date_to   = $default_to;
if (strtotime($date_from) > strtotime($date_to)) { $tmp=$date_from; $date_from=$date_to; $date_to=$tmp; }

// -----------------------------
// Cities dropdown
// -----------------------------
$cities = [];
$cityRes = $mysqli->query("SELECT cityID, cityName FROM sm_city WHERE cityStatus=1 AND cityFlag=1 ORDER BY cityName");
if ($cityRes) {
  while ($row = $cityRes->fetch_assoc()) $cities[] = $row;
}

// -----------------------------
// Query enquiries + derived city via postal code
// (Assumes enquiryPostalCode stores ZIP text that matches sm_postal_code.postalcodeName)
// -----------------------------
$where = [];
$where[] = "e.enquiryFlag = 1";
$where[] = "e.enquiryStatus = 1"; // keep if you use it as active; remove if not applicable

// enquiryEventDate is varchar - assume YYYY-MM-DD
$df = $mysqli->real_escape_string($date_from);
$dt = $mysqli->real_escape_string($date_to);
$where[] = "STR_TO_DATE(e.enquiryEventDate, '%Y-%m-%d') BETWEEN STR_TO_DATE('{$df}','%Y-%m-%d') AND STR_TO_DATE('{$dt}','%Y-%m-%d')";

if ($city_id !== '') {
  $cid = (int)$city_id;
  $where[] = "p.cityID = {$cid}";
}

$whereSql = implode(" AND ", $where);

$sql = "
  SELECT
    e.enquiryID,
    e.enquiryFullname,
    e.enquiryType,
    e.enquiryChoice,
    e.enquiryEventDate,
    e.enquiryMealTime,
    e.enquiryGuests,
    e.enquiryBudget,
    e.enquiryPostalCode,
    e.enquiryModifiedDate,

    p.cityID,
    c.cityName,

    -- assignment/response stats
    (SELECT COUNT(*) FROM enquiry_assignment a
      WHERE a.enquiryID = e.enquiryID AND a.assignmentFlag=1 AND a.assignmentStatus='Sent') AS sentCount,

    (SELECT COUNT(*) FROM enquiry_chef_response r
      JOIN enquiry_assignment a2 ON a2.assignmentID = r.assignmentID
      WHERE r.enquiryID = e.enquiryID
        AND a2.assignmentFlag=1 AND a2.assignmentStatus='Sent'
        AND r.responseStatus = 'Accepted') AS acceptedCount,

    (SELECT COUNT(*) FROM enquiry_chef_response r
      JOIN enquiry_assignment a2 ON a2.assignmentID = r.assignmentID
      WHERE r.enquiryID = e.enquiryID
        AND a2.assignmentFlag=1 AND a2.assignmentStatus='Sent'
        AND r.responseStatus = 'Rejected') AS rejectedCount,

    (SELECT COUNT(*) FROM enquiry_chef_response r
      JOIN enquiry_assignment a2 ON a2.assignmentID = r.assignmentID
      WHERE r.enquiryID = e.enquiryID
        AND a2.assignmentFlag=1 AND a2.assignmentStatus='Sent'
        AND r.responseStatus = 'Pending') AS pendingCount

  FROM enquiry_request e
  LEFT JOIN sm_postal_code p
    ON p.postalcodeName = e.enquiryPostalCode AND p.postalcodeFlag=1
  LEFT JOIN sm_city c
    ON c.cityID = p.cityID

  WHERE {$whereSql}
  ORDER BY e.enquiryID DESC
";

$rows = [];
$res = $mysqli->query($sql);
if (!$res) {
  $fmsg = "SQL Error: " . $mysqli->error;
} else {
  while ($r = $res->fetch_assoc()) $rows[] = $r;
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

    <main class="layout-page">
      <div class="content-wrapper">

        <?php include('include-adm-sidebar.php'); ?>

        <div class="container-xxl flex-grow-1 container-p-y">
          <div class="row">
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

            <div class="col-12">
              <div class="card">
                <h3 class="p-4 fw-semibold mb-0">Enquiries</h3>

                <div class="px-4 pb-3 text-muted">
                  View all enquiries and dispatch to chefs.
                </div>

                <!-- Filters -->
                <div class="px-4 pb-4">
                  <form method="get" class="row g-3 align-items-end">
                    <div class="col-md-3">
                      <label class="form-label">Date From</label>
                      <input type="date" name="date_from" class="form-control" value="<?php echo h($date_from); ?>" required>
                    </div>
                    <div class="col-md-3">
                      <label class="form-label">Date To</label>
                      <input type="date" name="date_to" class="form-control" value="<?php echo h($date_to); ?>" required>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label">City (optional)</label>
                      <select name="city_id" class="form-select">
                        <option value="">All Cities</option>
                        <?php foreach($cities as $c) { ?>
                          <option value="<?php echo h($c['cityID']); ?>" <?php echo ((string)$c['cityID'] === (string)$city_id) ? 'selected' : ''; ?>>
                            <?php echo h($c['cityName']); ?>
                          </option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                      <button type="submit" class="btn btn-primary w-50">Apply</button>
                      <a class="btn btn-outline-secondary w-50" href="adm-enquiries.php">Reset</a>
                    </div>
                  </form>
                </div>

                <div class="card-datatable table-responsive mb-5 px-4 pb-4">
                  <table id="enq-tbl" class="datatables-order table table-striped border-top">
                    <thead>
                      <tr>
                        <th>Enquiry ID</th>
                        <th>Customer</th>
                        <th>Event Date</th>
                        <th>Time</th>
                        <th>City</th>
                        <th>Guests</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Last Updated</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach($rows as $r) { 
                        $sent = (int)$r['sentCount'];
                        $acc  = (int)$r['acceptedCount'];
                        $rej  = (int)$r['rejectedCount'];
                        $pen  = (int)$r['pendingCount'];

                        $statusBadge = '<span class="badge bg-secondary">NEW</span>';
                        if ($sent > 0) $statusBadge = '<span class="badge bg-primary">SENT</span>';
                        if ($acc > 0)  $statusBadge = '<span class="badge bg-success">HAS ACCEPTED</span>';
                        if ($sent > 0 && $sent == $rej)  $statusBadge = '<span class="badge bg-danger">ALL REJECTED</span>';
                        
                      ?>
                        <tr>
                          <td class="fw-semibold"><?php echo h($r['enquiryID']); ?></td>
                          <td><?php echo h($r['enquiryFullname']); ?></td>
                          <td><?php echo h($r['enquiryEventDate']); ?></td>
                          <td><?php echo h($r['enquiryMealTime'] ?: '-'); ?></td>
                          <td><?php echo h($r['cityName'] ?: '-'); ?></td>
                          <td><?php echo h($r['enquiryGuests']); ?></td>
                          <td><?php echo h($r['enquiryType']); ?></td>
                          <td>
                            <?php echo $statusBadge; ?>
                            <div class="text-muted small">
                              Sent: <?php echo h($sent); ?> • Pending: <?php echo h($pen); ?> • Accepted: <?php echo h($acc); ?> • Rejected: <?php echo h($rej); ?>
                            </div>
                          </td>
                          <td><?php echo h($r['enquiryModifiedDate']); ?></td>
                          <td class="d-flex gap-2">
                              <a class="btn btn-sm btn-outline-primary" href="adm-enquiry-view.php?eid=<?php echo h($r['enquiryID']); ?>">
                                View / Send
                              </a>
                            
                              <?php if ((int)$sent === 0) { ?>
                                <form method="post" style="display:inline"
                                      onsubmit="return confirm('Delete enquiry #<?php echo h($r['enquiryID']); ?>? This cannot be undone.');">
                                  <input type="hidden" name="action" value="delete_enquiry">
                                  <input type="hidden" name="enquiryID" value="<?php echo h($r['enquiryID']); ?>">
                                  <input type="hidden" name="csrf_token" value="<?php echo h($csrf_token); ?>">
                                  <button type="submit" class="btn btn-sm btn-outline-danger">
                                    Delete
                                  </button>
                                </form>
                              <?php } ?>
                            </td>
                        </tr>
                      <?php } ?>
                    </tbody>
                  </table>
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

  // IMPORTANT: destroy if already initialized (prevents double-init popup)
  function initDT(selector, opts) {
    const el = document.querySelector(selector);
    if (!el) return;

    // If DataTables already applied by theme JS, remove it safely
    if (el.classList.contains('dataTable')) {
      try {
        // DataTables v2 API
        DataTable(selector).destroy();
      } catch (e) {
        // If API differs, ignore
      }
    }

    new DataTable(selector, opts);
  }

initDT('#enq-tbl', {
  order: [],
  pageLength: 25,
  layout: { topStart: { buttons: ['pageLength', 'colvis'] } }
});

});
</script>
</body>
</html>