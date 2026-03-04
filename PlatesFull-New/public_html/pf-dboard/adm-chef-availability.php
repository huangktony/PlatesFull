<?php
include('include-config.php');
$pageTitle = 'Admin Dashboard - Chef Availability';

$msg = $fmsg = "";

// -----------------------------
// Inputs
// -----------------------------
date_default_timezone_set('America/Chicago');

$event_date = isset($_GET['event_date']) ? trim($_GET['event_date']) : date('Y-m-d');
$city_id    = isset($_GET['city_id']) ? trim($_GET['city_id']) : '';

// validate date
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $event_date)) {
  $event_date = date('Y-m-d');
}

// -----------------------------
// Helper: escape output
// -----------------------------
function h($s) {
  return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

// Update this if your booking detail page has a different path/name:
function bookingLinkByUnique($reqUniqueID) {
  return 'adm-view-booking.php?brequid=' . urlencode((string)$reqUniqueID);
}

// Render a list of booking cards from the GROUP_CONCAT string
// Format per item: reqID~uniqueID~time~guests
function renderBookingList($concatString, $badgeHtml) {
  if (!$concatString) return '-';

  $items = explode('||', $concatString);
  $out = '<div class="small">';
  foreach ($items as $it) {
    $parts = explode('~', $it);
    $reqID   = $parts[0] ?? '';
    $uniq    = $parts[1] ?? '';
    $time    = $parts[2] ?? '';
    $guests  = $parts[3] ?? '';

    if ($reqID === '') continue;

    $out .= '<div class="border rounded p-2 mb-2">';
    $out .= '<div class="d-flex align-items-center justify-content-between">';
    $out .= '<div>' . $badgeHtml . '</div>';
    $out .= '<div><a class="text-decoration-none fw-semibold" href="' . h(bookingLinkByUnique($uniq)) . '">Req #' . h($reqID) . '</a></div>';
    $out .= '</div>';

    $out .= '<div class="mt-1 text-muted">';
    $out .= '<div><strong>Time:</strong> ' . h($time ?: '-') . '</div>';
    $out .= '<div><strong>Guests:</strong> ' . h($guests ?: '-') . '</div>';
    $out .= '<div><strong>UniqueID:</strong> <span class="text-break">' . h($uniq ?: '-') . '</span></div>';
    $out .= '</div>';

    $out .= '</div>';
  }
  $out .= '</div>';
  return $out;
}

// Badge builder
function badge($text, $class) {
  return '<span class="badge '.$class.' me-1">'.h($text).'</span>';
}

// -----------------------------
// Load cities for dropdown
// -----------------------------
$cities = [];
$cityName = '';

$cityRes = $mysqli->query("SELECT cityID, cityName FROM sm_city WHERE cityStatus=1 AND cityFlag=1 ORDER BY cityName");
if ($cityRes) {
  while ($row = $cityRes->fetch_assoc()) {
    $cities[] = $row;
  }
}

// default city if empty
if ($city_id === '' && !empty($cities)) {
  $city_id = (string)$cities[0]['cityID'];
}

// city name
if ($city_id !== '') {
  $safeCityIdInt = (int)$city_id;
  $cityNameRes = $mysqli->query("SELECT cityName FROM sm_city WHERE cityID={$safeCityIdInt} LIMIT 1");
  if ($cityNameRes && $cityNameRes->num_rows > 0) {
    $cityName = $cityNameRes->fetch_assoc()['cityName'];
  }
}

// -----------------------------
// Main query
// Show BOOKED + HOLD + PTO simultaneously,
// AND show MULTIPLE bookings (GROUP_CONCAT) + clickable req IDs
// -----------------------------
$rows = [];
$counts = [
  'AVAILABLE' => 0,
  'PTO' => 0,
  'BOOKED' => 0,
  'HOLD' => 0
];

if ($city_id !== '') {
  $city_id_str = $mysqli->real_escape_string((string)$city_id); // JSON string contains check
  $city_id_int = (int)$city_id;
  $event_date_esc = $mysqli->real_escape_string($event_date);

  $sql = "
    SELECT
      c.chefID,
      c.chefUniqueID,
      CONCAT(c.chefFirstName, ' ', c.chefLastName) AS chefName,

      CASE WHEN pto.chefID IS NULL THEN 0 ELSE 1 END AS hasPTO,
      CASE WHEN acc.chefID IS NULL THEN 0 ELSE 1 END AS hasBooked,
      CASE WHEN pen.chefID IS NULL THEN 0 ELSE 1 END AS hasHold,

      acc.accepted_list,
      pen.pending_list

    FROM ppl_chef c

    LEFT JOIN (
      SELECT DISTINCT chefID
      FROM chef_not_available_dates
      WHERE datesStatus = 1
        AND datesFlag = 1
        AND notAvailableDate = '{$event_date_esc}'
    ) pto ON pto.chefID = c.chefID

    LEFT JOIN (
      SELECT
        b.chefID,
        GROUP_CONCAT(
          DISTINCT CONCAT(
            b.reqID, '~',
            IFNULL(b.reqUniqueID,''), '~',
            IFNULL(b.reqEventTime,''), '~',
            IFNULL(b.reqEventGuest,'')
          )
          ORDER BY b.reqID SEPARATOR '||'
        ) AS accepted_list
      FROM booking_request b
      WHERE b.reqStatus = 1
        AND b.reqFlag = 1
        AND b.reqChefStatus = 'Accepted'
        AND b.reqEventCityID = {$city_id_int}
        AND FIND_IN_SET(DATE_FORMAT('{$event_date_esc}','%Y-%m-%d'), REPLACE(b.reqEventDates,' ','')) > 0
      GROUP BY b.chefID
    ) acc ON acc.chefID = c.chefID

    LEFT JOIN (
      SELECT
        b.chefID,
        GROUP_CONCAT(
          DISTINCT CONCAT(
            b.reqID, '~',
            IFNULL(b.reqUniqueID,''), '~',
            IFNULL(b.reqEventTime,''), '~',
            IFNULL(b.reqEventGuest,'')
          )
          ORDER BY b.reqID SEPARATOR '||'
        ) AS pending_list
      FROM booking_request b
      WHERE b.reqStatus = 1
        AND b.reqFlag = 1
        AND b.reqChefStatus = 'Pending'
        AND b.reqEventCityID = {$city_id_int}
        AND FIND_IN_SET(DATE_FORMAT('{$event_date_esc}','%Y-%m-%d'), REPLACE(b.reqEventDates,' ','')) > 0
      GROUP BY b.chefID
    ) pen ON pen.chefID = c.chefID

    WHERE
      c.chefActive = 'Active'
      AND c.chefStatus = 1
      AND c.chefFlag = 1
      AND c.chefShowInWeb='Yes'
      AND c.chefCityServed IS NOT NULL
      AND c.chefCityServed <> ''
      AND JSON_CONTAINS(c.chefCityServed, JSON_QUOTE('{$city_id_str}'))

    ORDER BY
      (CASE
        WHEN (pto.chefID IS NULL AND acc.chefID IS NULL AND pen.chefID IS NULL) THEN 0
        WHEN (pto.chefID IS NOT NULL AND acc.chefID IS NULL AND pen.chefID IS NULL) THEN 1
        WHEN (pen.chefID IS NOT NULL AND acc.chefID IS NULL) THEN 2
        WHEN (acc.chefID IS NOT NULL) THEN 3
        ELSE 4
      END),
      chefName
  ";

  $res = $mysqli->query($sql);
  if (!$res) {
    $fmsg = "SQL error: " . $mysqli->error;
  } else {
    while ($r = $res->fetch_assoc()) {
      $hasBooked = (int)$r['hasBooked'] === 1;
      $hasHold   = (int)$r['hasHold'] === 1;
      $hasPTO    = (int)$r['hasPTO'] === 1;

      // Mutually exclusive counts for summary
      if ($hasBooked) $counts['BOOKED']++;
      elseif ($hasHold) $counts['HOLD']++;
      elseif ($hasPTO) $counts['PTO']++;
      else $counts['AVAILABLE']++;

      $rows[] = $r;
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

    <!-- Navbar -->
    <?php include('include-adm-navbar.php'); ?>

    <!-- Main Layout -->
    <main class="layout-page">
      <div class="content-wrapper">

        <!-- Sidebar / Topbar Menu -->
        <?php include('include-adm-sidebar.php'); ?>

        <!-- Page Content -->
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
                <h3 class="p-4 fw-semibold mb-0">Chef Availability</h3>

                <div class="px-4 pb-2 text-muted">
                  Date: <strong><?php echo h($event_date); ?></strong> • City: <strong><?php echo h($cityName ?: $city_id); ?></strong>
                </div>

                <!-- Filters -->
                <div class="px-4 pb-4">
                  <form method="get" class="row g-3 align-items-end">
                    <div class="col-md-3">
                      <label class="form-label">Event Date</label>
                      <input type="date" name="event_date" class="form-control" value="<?php echo h($event_date); ?>" required>
                    </div>

                    <div class="col-md-5">
                      <label class="form-label">City</label>
                      <select name="city_id" class="form-select" required>
                        <?php foreach($cities as $c) { ?>
                          <option value="<?php echo h($c['cityID']); ?>" <?php echo ((string)$c['cityID'] === (string)$city_id) ? 'selected' : ''; ?>>
                            <?php echo h($c['cityName']); ?> (ID: <?php echo h($c['cityID']); ?>)
                          </option>
                        <?php } ?>
                      </select>
                    </div>

                    <div class="col-md-4 d-flex gap-2">
                      <button type="submit" class="btn btn-primary w-50">Search</button>
                      <a class="btn btn-outline-secondary w-50" href="?event_date=<?php echo h(date('Y-m-d')); ?>&city_id=<?php echo h($city_id); ?>">Today</a>
                    </div>
                  </form>
                </div>

                <!-- Summary Cards -->
                <div class="px-4 pb-4">
                  <div class="row g-3">
                    <div class="col-md-3">
                      <div class="card bg-label-success">
                        <div class="card-body">
                          <div class="text-muted">Available</div>
                          <div class="fs-3 fw-bold"><?php echo h($counts['AVAILABLE']); ?></div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="card bg-label-danger">
                        <div class="card-body">
                          <div class="text-muted">PTO</div>
                          <div class="fs-3 fw-bold"><?php echo h($counts['PTO']); ?></div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="card bg-label-warning">
                        <div class="card-body">
                          <div class="text-muted">Hold (Pending)</div>
                          <div class="fs-3 fw-bold"><?php echo h($counts['HOLD']); ?></div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="card bg-label-primary">
                        <div class="card-body">
                          <div class="text-muted">Booked (Accepted)</div>
                          <div class="fs-3 fw-bold"><?php echo h($counts['BOOKED']); ?></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Table -->
                <div class="card-datatable table-responsive mb-5 px-4 pb-4">
                  <table id="chef-avail-tbl" class="datatables-order table table-striped border-top">
                    <thead>
                      <tr>
                        <th style="width:90px;">Chef ID</th>
                        <th>Chef</th>
                        <th style="width:240px;">Flags</th>
                        <th>Accepted Bookings (can be multiple)</th>
                        <th>Pending Bookings (can be multiple)</th>
                      </tr>
                    </thead>
                    <tbody>
                     <?php if (!empty($rows)) { ?>
  
                        <?php foreach($rows as $r) { ?>
                          <?php
                            $hasPTO = (int)$r['hasPTO'] === 1;
                            $hasBooked = (int)$r['hasBooked'] === 1;
                            $hasHold = (int)$r['hasHold'] === 1;

                            $flagHtml = '';
                            if (!$hasPTO && !$hasBooked && !$hasHold) {
                              $flagHtml .= badge('AVAILABLE', 'bg-success');
                            } else {
                              if ($hasBooked) $flagHtml .= badge('BOOKED', 'bg-primary');
                              if ($hasHold)   $flagHtml .= badge('HOLD', 'bg-warning text-dark');
                              if ($hasPTO)    $flagHtml .= badge('PTO', 'bg-danger');
                            }

                            $accBlock = renderBookingList($r['accepted_list'] ?? '', '<span class="badge bg-primary">Accepted</span>');
                            $penBlock = renderBookingList($r['pending_list'] ?? '', '<span class="badge bg-warning text-dark">Pending</span>');
                          ?>
                          <tr>
                            <td><?php echo h($r['chefID']); ?></td>
                            <td><?php echo h($r['chefName']); ?></td>
                            <td><?php echo $flagHtml; ?></td>
                            <td><?php echo $accBlock; ?></td>
                            <td><?php echo $penBlock; ?></td>
                          </tr>
                        <?php } ?>
                      <?php } ?>
                    </tbody>
                  </table>

                  <div class="mt-3 text-muted small">
                    <div><strong>Logic:</strong> Accepted = BOOKED, Pending = HOLD, PTO from chef_not_available_dates, Cancelled ignored.</div>
                    <div>Req IDs link to <code>adm-view-booking?brequid=REQ_ID</code> — change the filename in <code>bookingLink()</code> if needed.</div>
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
  new DataTable('#chef-avail-tbl', {
    layout: {
      topStart: {
        buttons: ['pageLength', 'colvis']
      }
    },
    language: {
      emptyTable: 'No chefs found for this city/date.'
    }
  });
</script>
    <!---->


</body>
</html>