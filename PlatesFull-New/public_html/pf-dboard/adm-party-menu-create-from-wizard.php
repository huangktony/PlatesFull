<?php
include('include-config.php');
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['pfd-details']['userID'])) {
  http_response_code(401);
  echo json_encode(["ok"=>false,"error"=>"Unauthorized"]);
  exit;
}

$raw = file_get_contents('php://input');
$in = json_decode($raw, true);
if (!$in) {
  http_response_code(400);
  echo json_encode(["ok"=>false,"error"=>"Invalid JSON","raw"=>$raw]);
  exit;
}

$chefID = (int)($in['chefID'] ?? 0);
if($chefID <= 0){
  http_response_code(400);
  echo json_encode(["ok"=>false,"error"=>"Chef required"]);
  exit;
}

$chefSql = $mysqli->query("SELECT chefUniqueID FROM ppl_chef WHERE chefID=$chefID LIMIT 1");
$chefRow = mysqli_fetch_assoc($chefSql);
$chefUniqueID = $chefRow['chefUniqueID'] ?? '';
if(!$chefUniqueID){
  http_response_code(400);
  echo json_encode(["ok"=>false,"error"=>"Invalid chef"]);
  exit;
}

$chefSql = $mysqli->query("SELECT chefUniqueID FROM ppl_chef WHERE chefID=$chefID");
$chefRow = mysqli_fetch_assoc($chefSql);
$chefUniqueID = $chefRow['chefUniqueID'] ?? '';
if (!$chefUniqueID) {
  http_response_code(500);
  echo json_encode(["ok"=>false,"error"=>"Chef not found"]);
  exit;
}

$menuName     = trim($in['menuName'] ?? '');
$cuisineId    = (int)($in['cuisineId'] ?? 0);
$duration     = trim($in['duration'] ?? '');
$totalInclFee = (float)($in['totalPerPersonInclFee'] ?? 0);
$minimumSpend = (float)($in['minimumSpend'] ?? 0);
$waitFrom     = (int)($in['waitFrom'] ?? 0);
$waitCharge   = (float)($in['waitCharge'] ?? 0);

$images  = $in['images'] ?? [];
$courses = $in['courses'] ?? [];

if (!is_array($images))  $images = [];
if (!is_array($courses)) $courses = [];

if ($menuName==='' || !$cuisineId || $totalInclFee<=0 || $minimumSpend<=0 || count($courses) < 1) {
  http_response_code(400);
  echo json_encode(["ok"=>false,"error"=>"Missing required fields"]);
  exit;
}

function rand_id8() {
  return strtolower(substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 1, 8));
}

$pmuid = rand_id8();

/**
 * -----------------------------
 * WEIGHTAGE MODEL (Option A)
 * -----------------------------
 * Service charge = 30% of total (ceil).
 * Remaining foodBudget distributed by weights.
 * Course weight = baseWeight(bucket) * minPick.
 * Allocate using floor, remainder goes to first entree else last course.
 * Dish price for a course = round(courseAlloc / minPick) whole dollars.
 */
$total = (int) round($totalInclFee);

$serviceCharge = (int) ceil($total * 0.30);
$foodBudget = $total - $serviceCharge;
if ($foodBudget < 0) $foodBudget = 0;

$BASE = [
  'appetizer' => 15,
  'dessert'   => 10,
  'entree'    => 50,
  'extra'     => 10,
  'other'     => 0
];

$courseMeta = [];
$sumW = 0;

foreach ($courses as $idx => $c) {
  $bucket = $c['bucket'] ?? 'other';
  $minPick = (int)($c['minPick'] ?? 1);
  if ($minPick < 1) $minPick = 1;

  $baseW = $BASE[$bucket] ?? 0;
  $w = $baseW * $minPick;

  $courseMeta[] = [
    'idx'     => $idx,
    'bucket'  => $bucket,
    'minPick' => $minPick,
    'weight'  => $w
  ];
  $sumW += $w;
}

// Edge case: no weights at all -> allocate to entree if exists else first course
if ($sumW <= 0) {
  $sumW = 1;
  foreach ($courseMeta as &$m) { $m['weight'] = 0; }
  unset($m);

  $absorbIdx = null;
  foreach ($courseMeta as $m) {
    if ($m['bucket'] === 'entree') { $absorbIdx = $m['idx']; break; }
  }
  if ($absorbIdx === null && count($courseMeta) > 0) $absorbIdx = $courseMeta[0]['idx'];

  foreach ($courseMeta as &$m) {
    if ($m['idx'] === $absorbIdx) $m['weight'] = 1;
  }
  unset($m);
}

$alloc = [];   // per course idx => dollars
$sumAlloc = 0;

foreach ($courseMeta as $m) {
  $idx = $m['idx'];
  $a = (int) floor($foodBudget * ($m['weight'] / $sumW));
  if ($a < 0) $a = 0;
  $alloc[$idx] = $a;
  $sumAlloc += $a;
}

$remainder = $foodBudget - $sumAlloc;

// Entree absorbs remainder
$absorbIdx = null;
foreach ($courseMeta as $m) {
  if ($m['bucket'] === 'entree') { $absorbIdx = $m['idx']; break; }
}
if ($absorbIdx === null && count($courseMeta) > 0) {
  $absorbIdx = $courseMeta[count($courseMeta)-1]['idx'];
}
if ($absorbIdx !== null) {
  $alloc[$absorbIdx] = ($alloc[$absorbIdx] ?? 0) + $remainder;
}

// Per-course dish price (whole dollars) based on minPick
$courseDishPrice = []; // idx => dollars/dish
foreach ($courseMeta as $m) {
  $idx = $m['idx'];
  $minPick = $m['minPick'];
  $courseAlloc = (int)($alloc[$idx] ?? 0);

  $p = ($minPick > 0) ? (int) round($courseAlloc / $minPick) : 0;
  if ($p < 0) $p = 0;

  $courseDishPrice[$idx] = $p;
}

// Images JSON in your DB format (keys 1..5)
$imgArr = [];
$i = 1;
foreach ($images as $fn) {
  $fn = basename((string)$fn);
  if ($fn === '') continue;
  $imgArr[(string)$i] = $fn;
  $i++;
  if ($i > 5) break;
}
$imgJson = empty($imgArr) ? "None" : json_encode($imgArr, true);

// Defaults
$partymenuDetails = "";
$partymenuDietaryAttributes = "None";
$partymenuBestPractices = "None";
$partymenuMinimumSpend = $minimumSpend;
$starting = 0; // will be recalculated by include-party-menu-starts-at.php
$customizable = 0;

$activeStatus = "Active";
$modified = "Chef";
$createdDate = date('Y-m-d H:i:s');
$status = 1;
$flag = 1;

// Insert menu
$menuNameEsc = $mysqli->real_escape_string($menuName);
$durationEsc = $mysqli->real_escape_string($duration);

$ins = $mysqli->query("
  INSERT INTO party_menu
  (partymenuUniqueID, chefID, chefUniqueID, partymenuName, partymenuCuisine, partymenuDetails, partymenuImages,
   partymenuPerPersonCharge, partymenuMinimumSpend, partymenuPerPersonStarting, partymenuDuration,
   partymenuWaitStaffRequiredFrom, partymenuWaitStaffCharge, partymenuDietaryAttributes, partymenuBestPractices,
   partymenuCustomizable, partymenuActiveStatus, partymenuModified, partymenuAddedBy, partymenuModifiedBy,
   partymenuCreatedDate, partymenuModifiedDate, partymenuStatus, partymenuFlag)
  VALUES
  ('$pmuid', '$chefID', '$chefUniqueID', '$menuNameEsc', '$cuisineId', '$partymenuDetails', '$imgJson',
   '$serviceCharge', '$partymenuMinimumSpend', '$starting', '$durationEsc',
   '$waitFrom', '$waitCharge', '$partymenuDietaryAttributes', '$partymenuBestPractices',
   '$customizable', '$activeStatus', '$modified', '$chefID', '$chefID',
   '$createdDate', '$createdDate', '$status', '$flag')
");
if (!$ins) {
  http_response_code(500);
  echo json_encode(["ok"=>false,"error"=>"Menu insert failed","db"=>$mysqli->error]);
  exit;
}

$pmRow = mysqli_fetch_assoc($mysqli->query("SELECT partymenuID FROM party_menu WHERE partymenuUniqueID='$pmuid' LIMIT 1"));
$partymenuID = (int)($pmRow['partymenuID'] ?? 0);
if (!$partymenuID) {
  http_response_code(500);
  echo json_encode(["ok"=>false,"error"=>"Menu created but could not read ID"]);
  exit;
}

// Insert courses + dishes
foreach ($courses as $courseIndex => $c) {

  $courseName = trim($c['name'] ?? '');
  $bucket = $c['bucket'] ?? 'other';
  $courseType = (($c['type'] ?? 'Mandatory') === 'Optional') ? 'Optional' : 'Mandatory';
  $minPick = (int)($c['minPick'] ?? 1);
  if ($minPick < 1) $minPick = 1;

  $dishes = $c['dishes'] ?? [];
  if ($courseName==='' || !is_array($dishes) || count($dishes)===0) continue;

  $pmcourseUniqueID = rand_id8();
  $cname = $mysqli->real_escape_string($courseName);
  $courseDetails = "Auto-priced bucket: ".$bucket;
  $cdetails = $mysqli->real_escape_string($courseDetails);
  $ctype = $mysqli->real_escape_string($courseType);

  // ✅ store minPick in DB
  $pmcourseMaxDishPick = $minPick;

  $insC = $mysqli->query("
    INSERT INTO party_menu_course
    (pmcourseUniqueID, partymenuID, partymenuUniqueID, chefID, chefUniqueID,
     pmcourseName, pmcourseDetails, pmcourseType, pmcourseMaxDishPick,
     pmcourseActiveStatus, pmcourseModified, pmcourseAddedBy, pmcourseModifiedBy,
     pmcourseCreatedDate, pmcourseModifiedDate, pmcourseStatus, pmcourseFlag)
    VALUES
    ('$pmcourseUniqueID', '$partymenuID', '$pmuid', '$chefID', '$chefUniqueID',
     '$cname', '$cdetails', '$ctype', '$pmcourseMaxDishPick',
     '$activeStatus', '$modified', '$chefID', '$chefID',
     '$createdDate', '$createdDate', '$status', '$flag')
  ");
  if (!$insC) {
    http_response_code(500);
    echo json_encode(["ok"=>false,"error"=>"Course insert failed","db"=>$mysqli->error]);
    exit;
  }

  $cRow = mysqli_fetch_assoc(
    $mysqli->query("SELECT pmcourseID FROM party_menu_course WHERE pmcourseUniqueID='$pmcourseUniqueID' LIMIT 1")
  );
  $pmcourseID = (int)($cRow['pmcourseID'] ?? 0);

  // ✅ dish price for this course (whole dollars)
  $dishCost = (float)($courseDishPrice[$courseIndex] ?? 0);

  foreach ($dishes as $dishName) {
    $dishName = trim($dishName);
    if ($dishName==='') continue;

    $pmdishUniqueID = rand_id8();
    $dname = $mysqli->real_escape_string($dishName);
    $ddetails = $mysqli->real_escape_string(" ");

    $insD = $mysqli->query("
      INSERT INTO party_menu_dish
      (pmdishUniqueID, partymenuID, partymenuUniqueID, pmcourseID, pmcourseUniqueID,
       chefID, chefUniqueID, pmdishName, pmdishDetails, pmdishCost,
       pmdishActiveStatus, pmdishModified, pmdishAddedBy, pmdishModifiedBy,
       pmdishCreatedDate, pmdishModifiedDate, pmdishStatus, pmdishFlag)
      VALUES
      ('$pmdishUniqueID', '$partymenuID', '$pmuid', '$pmcourseID', '$pmcourseUniqueID',
       '$chefID', '$chefUniqueID', '$dname', '$ddetails', '$dishCost',
       '$activeStatus', '$modified', '$chefID', '$chefID',
       '$createdDate', '$createdDate', '$status', '$flag')
    ");
    if (!$insD) {
      http_response_code(500);
      echo json_encode(["ok"=>false,"error"=>"Dish insert failed","db"=>$mysqli->error]);
      exit;
    }
  }
}

// ✅ compute "starts at" like normal flow
$partymenuUniqueIDStartsAt = $pmuid;
include('include-party-menu-starts-at.php');

echo json_encode(["ok"=>true, "partymenuUniqueID"=>$pmuid]);
?>