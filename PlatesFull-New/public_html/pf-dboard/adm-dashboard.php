<?php
include('include-config.php');
$pageTitle = 'Admin Dashboard - Accepted Bookings';

date_default_timezone_set('America/Chicago');

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// booking detail page expects brequid (reqUniqueID)
function bookingViewUrl($reqUniqueID) {
  return 'adm-view-booking.php?brequid=' . urlencode((string)$reqUniqueID);
}

// -----------------------------
// Presets / Defaults
// -----------------------------
$today = date('Y-m-d');
$default_to_7  = date('Y-m-d', strtotime('+7 days'));

$this_week_start = date('Y-m-d', strtotime('monday this week'));
$this_week_end   = date('Y-m-d', strtotime('sunday this week'));
$next_7_end      = date('Y-m-d', strtotime('+7 days'));
$next_30_end     = date('Y-m-d', strtotime('+30 days'));

// -----------------------------
// Filters
// -----------------------------
$date_from = isset($_GET['date_from']) ? trim($_GET['date_from']) : $today;
$date_to   = isset($_GET['date_to']) ? trim($_GET['date_to']) : $default_to_7;
$city_id   = isset($_GET['city_id']) ? trim($_GET['city_id']) : 'all';

// validate dates
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_from)) $date_from = $today;
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_to))   $date_to   = $default_to_7;

// ensure from <= to
if (strtotime($date_from) > strtotime($date_to)) {
  $tmp = $date_from; $date_from = $date_to; $date_to = $tmp;
}

// -----------------------------
// Load cities dropdown
// -----------------------------
$cities = [];
$cityRes = $mysqli->query("SELECT cityID, cityName FROM sm_city WHERE cityStatus=1 AND cityFlag=1 ORDER BY cityName");
if ($cityRes) {
  while ($row = $cityRes->fetch_assoc()) $cities[] = $row;
}

// -----------------------------
// Build list of dates for range (inclusive)
// -----------------------------
$dates = [];
$cursor = strtotime($date_from);
$end    = strtotime($date_to);
while ($cursor <= $end) {
  $dates[] = date('Y-m-d', $cursor);
  $cursor = strtotime('+1 day', $cursor);
}
if (empty($dates)) $dates = [$today];

// Clean CSV in SQL (remove spaces, CR, LF, tabs)
$cleanDatesExpr = "REPLACE(REPLACE(REPLACE(REPLACE(b.reqEventDates,' ',''), CHAR(13), ''), CHAR(10), ''), CHAR(9), '')";

// -----------------------------
// Date WHERE built from same expression used for nextEventDate
// -----------------------------
$dateConditions = [];
foreach ($dates as $d) {
  $dEsc = $mysqli->real_escape_string($d);
  $dateConditions[] = "FIND_IN_SET('{$dEsc}', {$cleanDatesExpr}) > 0";
}
$dateWhere = '(' . implode(' OR ', $dateConditions) . ')';

// City filter
$cityWhere = '';
if ($city_id !== 'all' && $city_id !== '') {
  $cityWhere = " AND b.reqEventCityID = " . (int)$city_id;
}

// -----------------------------
// nextEventDate SELECT fragment (safe for 0/1/many dates)
// Uses same cleanDatesExpr + same $dates list
// -----------------------------
$sentinel = '9999-12-31';
$parts = [];
foreach ($dates as $d) {
  $dEsc = $mysqli->real_escape_string($d);
  $parts[] = "IF(FIND_IN_SET('{$dEsc}', {$cleanDatesExpr}) > 0, '{$dEsc}', '{$sentinel}')";
}

if (count($parts) === 0) {
  $nextEventSelect = "NULL AS nextEventDate";
} elseif (count($parts) === 1) {
  $nextEventSelect = "NULLIF({$parts[0]}, '{$sentinel}') AS nextEventDate";
} else {
  $leastExpr = "LEAST(" . implode(", ", $parts) . ")";
  $nextEventSelect = "NULLIF({$leastExpr}, '{$sentinel}') AS nextEventDate";
}

// -----------------------------
// Query Accepted bookings in date range
// PAID if exists stripe_transaction for (chefID + orderUniqueID=reqUniqueID) and transactionFlag=1
// Dedup stripe_transaction to avoid duplicates
// -----------------------------
$rows = [];
$fmsg = '';

$sql = "
  SELECT
    b.reqID,
    b.reqUniqueID,
    b.chefID,
    CONCAT(c.chefFirstName,' ',c.chefLastName) AS chefName,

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
  LEFT JOIN ppl_chef c ON c.chefID = b.chefID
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
    {$cityWhere}
    AND {$dateWhere}

  ORDER BY (nextEventDate IS NULL) ASC, nextEventDate ASC, b.reqEventTime ASC, b.reqID DESC
";

$res = $mysqli->query($sql);
if (!$res) {
  $fmsg = "SQL error: " . $mysqli->error;
} else {
  while ($r = $res->fetch_assoc()) $rows[] = $r;
}
?>
<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr"
      data-theme="theme-default" data-assets-path="../assets/"
      data-template="horizontal-menu-template-no-customizer">

<?php include('include-header.php'); ?>

<body>
<div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
  <div class="layout-container">

    <!-- Navbar -->
    <?php include('include-adm-navbar.php'); ?>

    <!-- Main Layout -->
    <main class="layout-page">
      <div class="content-wrapper">

        <!-- Sidebar -->
        <?php include('include-adm-sidebar.php'); ?>

        <!-- Page Content -->
        <div class="container-xxl flex-grow-1 container-p-y">
          <div class="row">

            <?php if($fmsg != '') { ?>
              <div class="alert alert-danger alert-dismissible" role="alert">
                <?php echo $fmsg; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            <?php } ?>

            <div class="col-12">
              <div class="card">
                <h3 class="p-4 fw-semibold mb-0">Accepted Bookings</h3>

                <!-- Filters -->
                <div class="px-4 pb-4">
                  <form method="get" class="row g-3 align-items-end">

                    <div class="col-md-3">
                      <label class="form-label">Date From</label>
                      <input type="date" class="form-control" name="date_from" value="<?php echo h($date_from); ?>" required>
                    </div>

                    <div class="col-md-3">
                      <label class="form-label">Date To</label>
                      <input type="date" class="form-control" name="date_to" value="<?php echo h($date_to); ?>" required>
                    </div>

                    <div class="col-md-4">
                      <label class="form-label">City</label>
                      <select name="city_id" class="form-select">
                        <option value="all" <?php echo ($city_id==='all')?'selected':''; ?>>All Cities</option>
                        <?php foreach($cities as $c) { ?>
                          <option value="<?php echo h($c['cityID']); ?>" <?php echo ((string)$city_id === (string)$c['cityID']) ? 'selected' : ''; ?>>
                            <?php echo h($c['cityName']); ?> (ID: <?php echo h($c['cityID']); ?>)
                          </option>
                        <?php } ?>
                      </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                      <button class="btn btn-primary w-100" type="submit">Filter</button>
                    </div>
                  </form>

                  <!-- Preset buttons -->
                  <div class="d-flex flex-wrap gap-2 mt-3">
                    <a class="btn <?php echo ($date_from==$this_week_start && $date_to==$this_week_end) ? 'btn-primary' : 'btn-outline-primary'; ?> btn-sm"
                       href="?date_from=<?php echo h($this_week_start); ?>&date_to=<?php echo h($this_week_end); ?>&city_id=<?php echo h($city_id); ?>">
                       This Week
                    </a>

                    <a class="btn <?php echo ($date_from==$today && $date_to==$next_7_end) ? 'btn-primary' : 'btn-outline-primary'; ?> btn-sm"
                       href="?date_from=<?php echo h($today); ?>&date_to=<?php echo h($next_7_end); ?>&city_id=<?php echo h($city_id); ?>">
                       Next 7 Days
                    </a>

                    <a class="btn <?php echo ($date_from==$today && $date_to==$next_30_end) ? 'btn-primary' : 'btn-outline-primary'; ?> btn-sm"
                       href="?date_from=<?php echo h($today); ?>&date_to=<?php echo h($next_30_end); ?>&city_id=<?php echo h($city_id); ?>">
                       Next 30 Days
                    </a>

                    <a class="btn btn-outline-secondary btn-sm"
                       href="?date_from=<?php echo h($today); ?>&date_to=<?php echo h($default_to_7); ?>&city_id=all">
                       Reset (All Cities)
                    </a>
                  </div>

                  <div class="text-muted small mt-2">
                    Sorted by <strong>Next Event Date</strong> (ascending).
                  </div>
                </div>

                <!-- Table -->
                <div class="card-datatable table-responsive mb-5 px-4 pb-4">
                  <table id="accepted-bookings-tbl" class="datatables-order table table-striped border-top">
                    <thead>
                      <tr>
                        <th>Req ID</th>
                        <th>Payment</th>
                        <th>Next Event Date</th>
                        <th>Time</th>
                        <th>City</th>
                        <th>Chef</th>
                        <th>Customer</th>
                        <th>Guests</th>
                        <th>Event Type</th>
                        <th>Created</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach($rows as $r) { ?>
                        <!-- Debug (remove later) -->
                        <span class="pf-debug" style="display:none;">
                          reqID=<?php echo h($r['reqID']); ?>
                          reqEventDates=<?php echo h($r['reqEventDates']); ?>
                          nextEventDate=<?php echo h($r['nextEventDate']); ?>
                        </span>

                        <tr>
                          <td>
                            <a class="fw-semibold text-decoration-none" href="<?php echo h(bookingViewUrl($r['reqUniqueID'])); ?>">
                              <?php echo h($r['reqID']); ?>
                            </a>
                            <div class="text-muted small"><?php echo h($r['reqUniqueID']); ?></div>
                          </td>

                          <td>
                            <?php if ($r['paymentStatus'] === 'PAID') { ?>
                              <span class="badge bg-success">PAID</span>
                            <?php } else { ?>
                              <span class="badge bg-danger">UNPAID</span>
                            <?php } ?>
                          </td>

                          <td><?php echo h($r['nextEventDate'] ?: '-'); ?></td>
                          <td><?php echo h($r['reqEventTime']); ?></td>
                          <td><?php echo h($r['reqEventCityName']); ?> <span class="text-muted small">(ID: <?php echo h($r['reqEventCityID']); ?>)</span></td>
                          <td><?php echo h($r['chefName'] ?: ('ChefID: '.$r['chefID'])); ?></td>
                          <td><?php echo h($r['customerName'] ?: ('CustomerID: '.$r['customerID'])); ?></td>
                          <td><?php echo h($r['reqEventGuest']); ?></td>
                          <td><?php echo h($r['reqEventType']); ?></td>
                          <td><?php echo h($r['reqCreatedDate']); ?></td>
                        </tr>
                      <?php } ?>
                    </tbody>
                  </table>

                  <div class="mt-3 text-muted small">
                    Payment is tagged <strong>PAID</strong> if a record exists in <code>stripe_transaction</code> where
                    <code>stripe_transaction.chefID = booking_request.chefID</code> AND
                    <code>stripe_transaction.orderUniqueID = booking_request.reqUniqueID</code> AND
                    <code>stripe_transaction.transactionFlag = 1</code>.
                  </div>
                </div>

              </div>
            </div>

          </div>
        </div>

        <!-- Footer -->
        <?php include('include-footer.php'); ?>

      </div>
    </main>

  </div>
</div>

<?php include('include-scripts.php'); ?>

<!-- Page JS -->
<script src="../js/datatables.min.js"></script>
<script>
  new DataTable('#accepted-bookings-tbl', {
    order: [[2, 'asc']], // Next Event Date column
    layout: {
      topStart: {
        buttons: ['pageLength', 'colvis']
      }
    },
    language: {
      emptyTable: 'No accepted bookings found for the selected filters.'
    }
  });
</script>

</body>
</html>