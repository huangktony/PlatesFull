<?php
include('include-config.php');

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['pfd-details']['userID'])) {
  http_response_code(401);
  echo json_encode(["error" => "Unauthorized"]);
  exit;
}

if (!isset($OPENAI_API_KEY) || $OPENAI_API_KEY === '') {
  http_response_code(500);
  echo json_encode(["error" => "Missing OPENAI_API_KEY in include-config.php"]);
  exit;
}

$raw = file_get_contents('php://input');
$payload = json_decode($raw, true);

if (!is_array($payload)) {
  http_response_code(400);
  echo json_encode(["error" => "No/invalid JSON payload received", "raw" => $raw]);
  exit;
}



$chefID = (int)$_SESSION['pfd-details']['userID'];
$chefSql = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
$chefRow = mysqli_fetch_array($chefSql);
$chefUniqueID = $chefRow['chefUniqueID'];

$pmuid = trim($payload['partymenuUniqueID'] ?? '');
$partymenuName = trim($payload['partymenuName'] ?? '');
$partymenuCuisine = trim($payload['partymenuCuisine'] ?? '');
$ppCharge = (float)($payload['partymenuPerPersonCharge'] ?? 0);
$minSpend = (float)($payload['partymenuMinimumSpend'] ?? 0);
$duration = trim($payload['partymenuDuration'] ?? '');
$waitFrom = (int)($payload['partymenuWaitStaffRequiredFrom'] ?? 0);
$waitCharge = (float)($payload['partymenuWaitStaffCharge'] ?? 0);
$customizable = (int)($payload['partymenuCustomizable'] ?? 0);

$dietary = $payload['partymenuDietaryAttributes'] ?? [];
$bestp = $payload['partymenuBestPractices'] ?? [];

if ($pmuid === '' || $partymenuName === '' || $partymenuCuisine === '' || $ppCharge <= 0 || $minSpend <= 0) {
  http_response_code(400);
  echo json_encode(["error" => "Missing required fields"]);
  exit;
}

// store as JSON like your current system (or "None")
$partymenuDietaryAttributes = empty($dietary) ? "None" : json_encode($dietary, TRUE);
$partymenuBestPractices     = empty($bestp) ? "None" : json_encode($bestp, TRUE);

// For AI draft, no images yet
$partymenuImages = "None";
$partymenuDetails = ""; // optional; you can pass from UI later

// 1) Ensure party_menu exists for this pmuid
$pmSql = $mysqli->query("SELECT partymenuID FROM party_menu WHERE partymenuUniqueID='$pmuid' AND chefID='$chefID' LIMIT 1");
if (mysqli_num_rows($pmSql) == 0) {
  $partymenuActiveStatus = 'Active';
  $partymenuModified = 'Chef';
  $partymenuAddedBy = $chefID;
  $partymenuModifiedBy = $chefID;
  $createdDate = date('Y-m-d H:i:s');
  $status = 1;
  $flag = 1;
  $starting = 0;

  $ins = $mysqli->query("INSERT INTO party_menu
    (partymenuUniqueID, chefID, chefUniqueID, partymenuName, partymenuCuisine, partymenuDetails, partymenuImages,
     partymenuPerPersonCharge, partymenuMinimumSpend, partymenuPerPersonStarting, partymenuDuration,
     partymenuWaitStaffRequiredFrom, partymenuWaitStaffCharge, partymenuDietaryAttributes, partymenuBestPractices,
     partymenuCustomizable, partymenuActiveStatus, partymenuModified, partymenuAddedBy, partymenuModifiedBy,
     partymenuCreatedDate, partymenuModifiedDate, partymenuStatus, partymenuFlag)
    VALUES
    ('$pmuid', '$chefID', '$chefUniqueID', '$partymenuName', '$partymenuCuisine', '$partymenuDetails', '$partymenuImages',
     '$ppCharge', '$minSpend', '$starting', '$duration',
     '$waitFrom', '$waitCharge', '$partymenuDietaryAttributes', '$partymenuBestPractices',
     '$customizable', '$partymenuActiveStatus', '$partymenuModified', '$partymenuAddedBy', '$partymenuModifiedBy',
     '$createdDate', '$createdDate', '$status', '$flag')
  ");

  if (!$ins) {
    http_response_code(500);
    echo json_encode(["error" => "Failed to create party_menu", "db" => $mysqli->error]);
    exit;
  }
}

$pmRow = mysqli_fetch_array($mysqli->query("SELECT partymenuID FROM party_menu WHERE partymenuUniqueID='$pmuid' AND chefID='$chefID' LIMIT 1"));
$partymenuID = (int)$pmRow['partymenuID'];

// 2) Don’t duplicate if courses already exist
$existingCourses = $mysqli->query("SELECT pmcourseID FROM party_menu_course WHERE pmcourseFlag=1 AND partymenuUniqueID='$pmuid' LIMIT 1");
if (mysqli_num_rows($existingCourses) > 0) {
  echo json_encode(["ok" => true, "partymenuUniqueID" => $pmuid, "note" => "Courses already exist"]);
  exit;
}

// 3) Build prompt so output matches your schema
$promptObj = [
  "menu_name" => $partymenuName,
  "cuisine_id" => $partymenuCuisine,
  "instructions" => [
    "Create 3 to 6 courses for a party menu.",
    "Each course must have: course_name, course_type (Mandatory/Optional), min_dishes_required (1-4), and dishes.",
    "Each dish must have: dish_name and dish_description.",
    "Do NOT include prices. We'll set dish additional charge to 0 by default."
  ]
];

$schema = [
  "name" => "party_menu_builder",
  "schema" => [
    "type" => "object",
    "additionalProperties" => false,
    "properties" => [
      "courses" => [
        "type" => "array",
        "minItems" => 3,
        "items" => [
          "type" => "object",
          "additionalProperties" => false,
          "properties" => [
            "course_name" => ["type" => "string"],
            "course_type" => ["type" => "string", "enum" => ["Mandatory", "Optional"]],
            "min_dishes_required" => ["type" => "integer", "minimum" => 1, "maximum" => 4],
            "course_details" => ["type" => "string"],
            "dishes" => [
              "type" => "array",
              "minItems" => 2,
              "items" => [
                "type" => "object",
                "additionalProperties" => false,
                "properties" => [
                  "dish_name" => ["type" => "string"],
                  "dish_description" => ["type" => "string"]
                ],
                "required" => ["dish_name", "dish_description"]
              ]
            ]
          ],
          "required" => ["course_name","course_type","min_dishes_required","course_details","dishes"]
        ]
      ]
    ],
    "required" => ["courses"]
  ]
];

$requestBody = [
  "model" => "gpt-4.1-mini",
  "temperature" => 0.4,
  "messages" => [
    [
      "role" => "system",
      "content" => "Generate a party menu draft JSON that matches the required schema with a top-level 'courses' array. Output ONLY JSON."
    ],
[
  "role" => "user",
  "content" => json_encode($promptObj, JSON_PRETTY_PRINT)
],
  ],
  "response_format" => [
  "type" => "json_schema",
  "json_schema" => $schema
]
];

           $ch = curl_init("https://api.openai.com/v1/chat/completions");

            curl_setopt_array($ch, [
              CURLOPT_POST => true,
              CURLOPT_RETURNTRANSFER => true,
            
              // 🔥 IMPORTANT: timeouts
              CURLOPT_CONNECTTIMEOUT => 10,  // seconds to wait for connection
              CURLOPT_TIMEOUT => 30,         // max total execution time
            
              CURLOPT_HTTPHEADER => [
                "Authorization: Bearer " . $OPENAI_API_KEY,
                "Content-Type: application/json"
              ],
              CURLOPT_POSTFIELDS => json_encode($requestBody),
            ]);
           $res = curl_exec($ch);

$curlErrNo = curl_errno($ch);
$curlErr   = curl_error($ch);
$http      = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

if ($curlErrNo) {
  http_response_code(502);
  echo json_encode([
    "error" => "cURL failed",
    "curl_errno" => $curlErrNo,
    "curl_error" => $curlErr
  ]);
  exit;
}

if ($http < 200 || $http >= 300) {
  http_response_code(502);
  echo json_encode([
    "error" => "OpenAI error",
    "status" => $http,
    "raw" => $res
  ]);
  exit;
}

$decoded = json_decode($res, true);

$content = $decoded['choices'][0]['message']['content'] ?? '';
if (!$content) {
  http_response_code(502);
  echo json_encode([
    "error" => "No message content returned from OpenAI",
    "raw" => $decoded
  ]);
  exit;
}

$draft = json_decode($content, true);
if (!$draft || !isset($draft['courses']) || !is_array($draft['courses'])) {
  http_response_code(502);
  echo json_encode([
    "error" => "Invalid JSON from AI (missing courses[])",
    "raw_text" => $content
  ]);
  exit;
}

// ✅ Use $draft['courses'] from here onward


// helpers
function rand_id8() {
  return strtolower(substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 1, 8));
}

$activeStatus = "Active";
$modified = "Chef";
$addedBy = $chefID;
$modifiedBy = $chefID;
$createdDate = date('Y-m-d H:i:s');
$status = 1;
$flag = 1;

// 4) Insert courses + dishes
foreach ($draft['courses'] as $course) {
  $pmcourseUniqueID = rand_id8();
  $cname = $mysqli->real_escape_string(trim($course['course_name']));
  $cdetails = $mysqli->real_escape_string(trim($course['course_details']));
  $ctype = $mysqli->real_escape_string(trim($course['course_type']));
  $minReq = (int)$course['min_dishes_required'];

  $insC = $mysqli->query("INSERT INTO party_menu_course
    (pmcourseUniqueID, partymenuID, partymenuUniqueID, chefID, chefUniqueID,
     pmcourseName, pmcourseDetails, pmcourseType, pmcourseMaxDishPick,
     pmcourseActiveStatus, pmcourseModified, pmcourseAddedBy, pmcourseModifiedBy,
     pmcourseCreatedDate, pmcourseModifiedDate, pmcourseStatus, pmcourseFlag)
    VALUES
    ('$pmcourseUniqueID', '$partymenuID', '$pmuid', '$chefID', '$chefUniqueID',
     '$cname', '$cdetails', '$ctype', '$minReq',
     '$activeStatus', '$modified', '$addedBy', '$modifiedBy',
     '$createdDate', '$createdDate', '$status', '$flag')
  ");

  if (!$insC) {
    http_response_code(500);
    echo json_encode(["error" => "Insert course failed", "db" => $mysqli->error]);
    exit;
  }

  $pmcourseRow = mysqli_fetch_array($mysqli->query("SELECT pmcourseID FROM party_menu_course WHERE pmcourseUniqueID='$pmcourseUniqueID' LIMIT 1"));
  $pmcourseID = (int)$pmcourseRow['pmcourseID'];

  foreach ($course['dishes'] as $dish) {
    $pmdishUniqueID = rand_id8();
    $dname = $mysqli->real_escape_string(trim($dish['dish_name']));
    $ddetails = $mysqli->real_escape_string(trim($dish['dish_description']));
    $dcost = 0.00; // chef can edit later in Step 3

    $insD = $mysqli->query("INSERT INTO party_menu_dish
      (pmdishUniqueID, partymenuID, partymenuUniqueID, pmcourseID, pmcourseUniqueID,
       chefID, chefUniqueID, pmdishName, pmdishDetails, pmdishCost,
       pmdishActiveStatus, pmdishModified, pmdishAddedBy, pmdishModifiedBy,
       pmdishCreatedDate, pmdishModifiedDate, pmdishStatus, pmdishFlag)
      VALUES
      ('$pmdishUniqueID', '$partymenuID', '$pmuid', '$pmcourseID', '$pmcourseUniqueID',
       '$chefID', '$chefUniqueID', '$dname', '$ddetails', '$dcost',
       '$activeStatus', '$modified', '$addedBy', '$modifiedBy',
       '$createdDate', '$createdDate', '$status', '$flag')
    ");

    if (!$insD) {
      http_response_code(500);
      echo json_encode(["error" => "Insert dish failed", "db" => $mysqli->error]);
      exit;
    }
  }
}

echo json_encode(["ok" => true, "partymenuUniqueID" => $pmuid]);