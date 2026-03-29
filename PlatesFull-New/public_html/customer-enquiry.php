<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

// Create CSRF token once (do NOT regenerate every request)
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Prevent cached HTML from serving stale/empty CSRF
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

include('include-config.php');

if (isset($_POST['submit'])) {
    $enquiryFullname = trim($_REQUEST['enquiryFullname']);
    $enquiryFullname = str_replace('"','\"',$enquiryFullname);
    $enquiryFullname = str_replace("'","\'",$enquiryFullname);
    $enquiryFullname = str_replace(",","\,",$enquiryFullname);

    $enquiryEmail    = trim($_REQUEST['enquiryEmail']);
    $enquiryEmail    = str_replace('"','\"',$enquiryEmail);
    $enquiryEmail    = str_replace("'","\'",$enquiryEmail);
    $enquiryEmail    = str_replace(",","\,",$enquiryEmail);

    $enquiryPhone    = trim($_REQUEST['enquiryPhone']);
    $enquiryPhone    = str_replace('"','\"',$enquiryPhone);
    $enquiryPhone    = str_replace("'","\'",$enquiryPhone);
    $enquiryPhone    = str_replace(",","\,",$enquiryPhone);

    $enquiryType     = trim($_REQUEST['enquiryType']);
    $enquiryChoice   = trim($_REQUEST['enquiryChoice']);

    $enquiryEventDate = trim($_REQUEST['enquiryEventDate']);
    $enquiryEventDate = str_replace('"','\"',$enquiryEventDate);
    $enquiryEventDate = str_replace("'","\'",$enquiryEventDate);
    $enquiryEventDate = str_replace(",","\,",$enquiryEventDate);

    $enquiryPostalCode = trim($_REQUEST['enquiryPostalCode']);
    $enquiryPostalCode = str_replace('"','\"',$enquiryPostalCode);
    $enquiryPostalCode = str_replace("'","\'",$enquiryPostalCode);
    $enquiryPostalCode = str_replace(",","\,",$enquiryPostalCode);

    $enquiryCity = trim($_REQUEST['enquiryCity']);
    $enquiryCity = str_replace('"','\"',$enquiryCity);
    $enquiryCity = str_replace("'","\'",$enquiryCity);
    $enquiryCity = str_replace(",","\,",$enquiryCity);

    if (isset($_POST['cuisinetype']) && is_array($_POST['cuisinetype'])) {
        $selectedCuisines = array_map('trim', $_POST['cuisinetype']);
        $cuisinetype = implode(', ', $selectedCuisines);
        echo $cuisinetype;
    }

    $enquiryGuests  = trim($_REQUEST['enquiryGuests']);
    $enquiryGuests  = str_replace('"','\"',$enquiryGuests);
    $enquiryGuests  = str_replace("'","\'",$enquiryGuests);
    $enquiryGuests  = str_replace(",","\,",$enquiryGuests);

    $enquiryBudget  = trim($_REQUEST['enquiryBudget']);
    $enquiryBudget  = str_replace('"','\"',$enquiryBudget);
    $enquiryBudget  = str_replace("'","\'",$enquiryBudget);
    $enquiryBudget  = str_replace(",","\,",$enquiryBudget);

    $enquiryDetails = trim($_REQUEST['enquiryDetails']);
    $enquiryDetails = str_replace('"','\"',$enquiryDetails);
    $enquiryDetails = str_replace("'","\'",$enquiryDetails);
    $enquiryDetails = str_replace(",","",$enquiryDetails);

    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryFullname, $fname);
    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryEmail, $email);
    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryPhone, $phone);
    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryEventDate, $edate);
    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryCity, $city);
    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryPostalCode, $pincode);
    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryGuests, $guests);
    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryBudget, $budget);
    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryDetails, $details);

    if (count($fname[0]) != 0 || count($email[0]) != 0 || count($phone[0]) != 0 || count($edate[0]) != 0 || count($city[0]) != 0 || count($pincode[0]) != 0 || count($guests[0]) != 0 || count($budget[0]) != 0 || count($details[0]) != 0) {
        header("Location: ".$pgl_request_form."/failed"); exit;
    }

    $eventTimestamp = strtotime($enquiryEventDate);
    $todayTimestamp = strtotime(date('Y-m-d'));
    if ($eventTimestamp === false || $eventTimestamp < $todayTimestamp) {
        header("Location: ".$pgl_request_form."/failed"); exit;
    }
    if (!is_numeric($enquiryBudget) || floatval($enquiryBudget) >= 10000) {
        header("Location: ".$pgl_request_form."/failed"); exit;
    }
    if (!is_numeric($enquiryGuests) || intval($enquiryGuests) >= 200) {
        header("Location: ".$pgl_request_form."/failed"); exit;
    }
    $cleanPhone = preg_replace('/\D/', '', $enquiryPhone);
    if (strlen($cleanPhone) !== 10) {
        header("Location: ".$pgl_request_form."/failed"); exit;
    }

    $enquiryActive       = 'Active';
    $enquiryModifiedDate = date('Y-m-d h:i:s');
    $enquiryStatus       = $enquiryFlag = 1;
    $dietary             = '';

    if (count($fname[0]) == 0 && count($email[0]) == 0 && count($phone[0]) == 0 && count($guests[0]) == 0 && count($budget[0]) == 0 && count($details[0]) == 0) {
        $enquirySql = $mysqli->query("INSERT INTO enquiry_request (enquiryFullname, enquiryEmail, enquiryPhone, enquiryType, enquiryChoice, enquiryEventDate, enquiryPostalCode, enquiryGuests, enquiryBudget, enquiryDetails, enquiryActive, enquiryAddedBy, enquiryModifiedDate, enquiryStatus, enquiryFlag) VALUES ('$enquiryFullname', '$enquiryEmail', '$enquiryPhone', '$enquiryType', '$enquiryChoice', '$enquiryEventDate', '$enquiryPostalCode', '$enquiryGuests', '$enquiryBudget', '$enquiryDetails', '$enquiryActive', '0', '$enquiryModifiedDate', '$enquiryStatus', '$enquiryFlag')");
    }
    if ($enquirySql == true) {
        require_once('mailchimp/vendor/autoload.php');
        include('mc-new-enquiry-platesfull.php');
        include('mc-thanks-for-the-enquiry-platesfull.php');
        $formSubmittedSuccessfully = true;
        header("Location: ".$pgl_request_form."/success"); exit;
    }
}

if (isset($_POST['submit_enquiry'])) {

    // CSRF protection
    if (empty($_POST['csrf_token']) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $logMessage = sprintf(
            "[%s] CSRF_FAIL | method=%s | IP=%s | HOST=%s | URI=%s | posted=%s | session=%s | session_id=%s | cookie_present=%s | cookie_val=%s | referer=%s\n",
            date('Y-m-d H:i:s'),
            $_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN',
            $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN',
            $_SERVER['HTTP_HOST'] ?? 'UNKNOWN',
            $_SERVER['REQUEST_URI'] ?? 'UNKNOWN',
            $_POST['csrf_token'] ?? 'NULL',
            $_SESSION['csrf_token'] ?? 'NULL',
            session_id(),
            isset($_COOKIE[session_name()]) ? 'YES' : 'NO',
            isset($_COOKIE[session_name()]) ? $_COOKIE[session_name()] : 'NO_COOKIE',
            $_SERVER['HTTP_REFERER'] ?? 'NONE'
        );
        error_log($logMessage, 3, __DIR__ . '/logs/csrf.log');
        http_response_code(403);
        exit('Invalid request');
    }

    if (!empty($_POST['website'])) { exit; }

    if (isset($_SESSION['last_enquiry_time']) && time() - $_SESSION['last_enquiry_time'] < 30) { exit; }
    $_SESSION['last_enquiry_time'] = time();

    $enquiryFullname   = trim($_POST['name'] ?? '');
    $enquiryEmail      = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $enquiryPhone      = preg_replace('/\D/', '', $_POST['phone'] ?? '');
    $enquiryType       = trim($_POST['service_type'] ?? '');
    $occasionOther     = trim(strip_tags($_POST['occasion_other'] ?? ''));
    $enquiryChoice     = $occasionOther !== '' ? $occasionOther : trim($_POST['occasion'] ?? '');
    $enquiryEventDate  = $_POST['event_date'] ?? '';
    $enquiryPostalCode = preg_replace('/[^0-9]/', '', $_POST['postal_code'] ?? '');
    $enquiryGuests     = $_POST['guests'] ?? '';
    $enquiryMealTime   = trim($_POST['meal_time'] ?? '');
    $enquiryDetails    = trim($_POST['description'] ?? '');

    $allowedCuisines = ['Italian', 'Mediterranean', 'Asian', 'American', 'French', 'Japanese'];
    $selectedCuisines = [];
    if (isset($_POST['cuisine']) && is_array($_POST['cuisine'])) {
        foreach ($_POST['cuisine'] as $cuisineValue) {
            $cuisineValue = trim(strip_tags($cuisineValue));
            if (in_array($cuisineValue, $allowedCuisines, true)) {
                $selectedCuisines[] = $cuisineValue;
            }
        }
    }
    $cuisineOther = trim(strip_tags($_POST['cuisine_other'] ?? ''));
    if ($cuisineOther !== '') {
        $selectedCuisines[] = $cuisineOther;
    }
    $selectedCuisines = array_values(array_unique($selectedCuisines));
    $cuisinetype = implode(', ', $selectedCuisines);

    $allowedDietary = ['Gluten-Free', 'Vegan', 'Vegetarian', 'Kosher', 'Halal', 'No Restrictions'];
    $selectedDietary = [];
    if (isset($_POST['dietaryrestrictions']) && is_array($_POST['dietaryrestrictions'])) {
        foreach ($_POST['dietaryrestrictions'] as $dietaryValue) {
            $dietaryValue = trim(strip_tags($dietaryValue));
            if (in_array($dietaryValue, $allowedDietary, true)) {
                $selectedDietary[] = $dietaryValue;
            }
        }
    }
    $selectedDietary = array_values(array_unique($selectedDietary));
    if (in_array('No Restrictions', $selectedDietary, true) && count($selectedDietary) > 1) {
        $selectedDietary = array_values(array_diff($selectedDietary, ['No Restrictions']));
    }
    $dietary = implode(', ', $selectedDietary);

    if (empty($enquiryFullname) || empty($enquiryEmail) || empty($enquiryEventDate) || ($enquiryPhone !== '' && strlen($enquiryPhone) !== 10)) { exit; }

    $allowedMealTimes = ['Brunch', 'Lunch', 'Dinner'];
    if (!in_array($enquiryMealTime, $allowedMealTimes, true)) { exit; }

    $eventTimestamp = strtotime($enquiryEventDate);
    if ($eventTimestamp === false || $eventTimestamp < strtotime('today')) { exit; }

    $allowedGuests = ['2','3-5','6-10','11-20','20+'];
    if (!in_array($enquiryGuests, $allowedGuests, true)) { exit; }

    $roleType      = $_POST['role_type'] ?? '';
    $enquiryBudget = '';

    if ($roleType === 'chef') {
        if (isset($_POST['budget']) && is_array($_POST['budget'])) {
            $allowedBudgets = ['50-75', '75-100', '100-150', '150+'];
            $cleanBudgets   = array_intersect($_POST['budget'], $allowedBudgets);
            $enquiryBudget  = implode(', ', $cleanBudgets);
        }
        if ($enquiryBudget === '') { exit; }
    }
    if ($roleType === 'party_helper') {
        if (!empty($_POST['helper_package'])) {
            $allowedPackages = ['Essentials 120', 'Premium 180', 'Signature 300'];
            if (in_array($_POST['helper_package'], $allowedPackages, true)) {
                $enquiryBudget = $_POST['helper_package'];
            }
        }
        if ($enquiryBudget === '') { exit; }
    }

    $stmt = $mysqli->prepare("
        INSERT INTO enquiry_request
        (enquiryFullname, enquiryEmail, enquiryPhone, enquiryType, enquiryChoice, enquiryEventDate,
         enquiryPostalCode, enquiryGuests, enquiryBudget, enquiryDetails, enquiryActive, enquiryStatus,
         enquiryFlag, enquiryCuisine, enquiryDietary, enquiryAddedBy, enquiryRoleType, enquiryMealTime)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $enquiryActive  = 1;
    $enquiryStatus  = 1;
    $enquiryFlag    = 1;
    $enquiryAddedBy = 0;

    $stmt->bind_param(
        "ssssssssssiiississ",
        $enquiryFullname, $enquiryEmail, $enquiryPhone,
        $enquiryType, $enquiryChoice, $enquiryEventDate,
        $enquiryPostalCode, $enquiryGuests, $enquiryBudget,
        $enquiryDetails, $enquiryActive, $enquiryStatus,
        $enquiryFlag, $cuisinetype, $dietary,
        $enquiryAddedBy, $roleType, $enquiryMealTime
    );

    if ($stmt->execute()) {
        $enquiryId = (int) $mysqli->insert_id;
        $stmt->close();

        $successLog = sprintf("[%s] CSRF_OK | IP=%s | session_id=%s\n", date('Y-m-d H:i:s'), $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN', session_id());
        error_log($successLog, 3, __DIR__ . '/logs/csrf.log');

        $matcherPayload = [
            'postal_code' => $enquiryPostalCode,
            'cuisine' => isset($_POST['cuisine']) && is_array($_POST['cuisine']) ? array_values($_POST['cuisine']) : [],
            'description' => $enquiryDetails,
            'dietaryrestrictions' => isset($_POST['dietaryrestrictions']) && is_array($_POST['dietaryrestrictions'])
                ? array_values($_POST['dietaryrestrictions'])
                : [],
        ];

        $bookNowMatchResult = [
            'status' => 'unavailable',
            'matches' => [],
            'candidate_count' => 0,
            'embedded_candidate_count' => 0,
            'enquiry_id' => $enquiryId,
        ];

        $matcherResponse = pf_call_chef_matcher($matcherPayload);
        if ($matcherResponse['ok']) {
            $matcherData = $matcherResponse['data'];
            $rawMatches = isset($matcherData['matches']) && is_array($matcherData['matches'])
                ? array_slice($matcherData['matches'], 0, 5)
                : [];

            $trimmedMatches = [];
            foreach ($rawMatches as $matchRow) {
                $chef = isset($matchRow['chef']) && is_array($matchRow['chef']) ? $matchRow['chef'] : [];
                $chefUniqueId = trim((string) ($chef['chef_unique_id'] ?? ''));
                $profileSlugSource = trim((string) ($chef['last_name'] ?? ''));
                if ($profileSlugSource === '') {
                    $profileSlugSource = trim((string) ($chef['name'] ?? ''));
                }

                $profileSlug = $profileSlugSource !== ''
                    ? clean(str_replace(' ', '-', strtolower($profileSlugSource)))
                    : '';
                $profileUrl = ($chefUniqueId !== '' && $profileSlug !== '')
                    ? $pgl_chef_profile . '/' . $profileSlug . '/' . $chefUniqueId
                    : '';

                $trimmedMatches[] = [
                    'chef_id' => isset($chef['chef_id']) ? (int) $chef['chef_id'] : 0,
                    'chef_unique_id' => $chefUniqueId,
                    'name' => trim((string) ($chef['name'] ?? '')),
                    'city_name' => trim((string) ($chef['city_name'] ?? '')),
                    'cuisines' => isset($chef['cuisines']) && is_array($chef['cuisines']) ? array_values($chef['cuisines']) : [],
                    'dietary_support' => isset($chef['dietary_support']) && is_array($chef['dietary_support']) ? array_values($chef['dietary_support']) : [],
                    'areas_of_expertise' => isset($chef['areas_of_expertise']) && is_array($chef['areas_of_expertise']) ? array_values($chef['areas_of_expertise']) : [],
                    'profile_url' => $profileUrl,
                ];
            }

            $bookNowMatchResult = [
                'status' => !empty($trimmedMatches) ? 'matched' : 'no_matches',
                'matches' => $trimmedMatches,
                'candidate_count' => isset($matcherData['candidate_count']) ? (int) $matcherData['candidate_count'] : 0,
                'embedded_candidate_count' => isset($matcherData['embedded_candidate_count']) ? (int) $matcherData['embedded_candidate_count'] : 0,
                'enquiry_id' => $enquiryId,
            ];

            pf_log_matcher(sprintf(
                'MATCHER_OK | enquiry_id=%d | endpoint=%s | status=%s | elapsed_ms=%d | candidate_count=%d | embedded_candidate_count=%d | matches=%d',
                $enquiryId,
                $chefMatcherEndpoint,
                isset($matcherResponse['status_code']) ? (string) $matcherResponse['status_code'] : 'NO_STATUS',
                isset($matcherResponse['elapsed_ms']) ? (int) $matcherResponse['elapsed_ms'] : 0,
                $bookNowMatchResult['candidate_count'],
                $bookNowMatchResult['embedded_candidate_count'],
                count($trimmedMatches)
            ));
        } else {
            $bodyPreview = '';
            if (isset($matcherResponse['body']) && is_string($matcherResponse['body']) && $matcherResponse['body'] !== '') {
                $bodyPreview = ' | body=' . substr(preg_replace('/\s+/', ' ', $matcherResponse['body']), 0, 240);
            }

            pf_log_matcher(sprintf(
                'MATCHER_FAIL | enquiry_id=%d | endpoint=%s | status=%s | elapsed_ms=%d | error=%s%s',
                $enquiryId,
                $chefMatcherEndpoint,
                isset($matcherResponse['status_code']) ? (string) $matcherResponse['status_code'] : 'NO_STATUS',
                isset($matcherResponse['elapsed_ms']) ? (int) $matcherResponse['elapsed_ms'] : 0,
                $matcherResponse['error'] ?? 'Unknown matcher error',
                $bodyPreview
            ));
        }

        $_SESSION['book_now_match_result'] = $bookNowMatchResult;

        require_once('mailchimp/vendor/autoload.php');
        include('mc-new-enquiry-platesfull.php');
        include('mc-thanks-for-the-enquiry-platesfull.php');
        $formSubmittedSuccessfully = true;
        header("Location: ".$domainName."/thank-you.php");
        exit;
    }

    $stmt->close();
}

// ── Page setup for new design ────────────────────────────────────────────
$pageTitle       = 'Book Now | Get a Free Quote | Platesfull';
$pageDescription = "Tell us about your event and we'll send you a personalized chef quote within minutes.";

ob_start();
include('include-gtag.php');
$gtagOutput = ob_get_clean();

$extraHead = $gtagOutput . '
<script>
  function gtag_report_conversion(url) {
    var callback = function () { if (typeof url !== "undefined") { window.location = url; } };
    gtag("event", "conversion", { "send_to": "AW-11520184239/ACjXCP2y2qYaEK-foPUq", "event_callback": callback });
    return false;
  }
</script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr" defer></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<style>
  .d-none { display: none !important; }

  .page-header-booknow {
    background: var(--color-surface);
    border-bottom: 1px solid var(--color-border);
    padding: 2.5rem 0 1.5rem;
  }
  .page-header-booknow .page-title   { text-align: center; }
  .page-header-booknow .page-subtitle { text-align: center; margin-top: 0.4rem; }

  .progress-steps {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 0.5rem;
    margin-top: 1.75rem;
  }
  .progress-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.3rem;
    opacity: 0.35;
    transition: opacity 0.2s;
    min-width: 3.5rem;
  }
  .progress-step.active { opacity: 1; }
  .progress-step-num {
    width: 2rem; height: 2rem;
    border-radius: 50%;
    background: var(--color-border);
    color: var(--color-text-muted);
    font-size: 0.8rem; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    transition: background 0.2s, color 0.2s;
  }
  .progress-step.active .progress-step-num { background: var(--color-accent); color: #fff; }
  .progress-step-label {
    font-size: 0.65rem; color: var(--color-text-muted);
    text-align: center; line-height: 1.2;
    max-width: 3.5rem; display: none;
  }
  @media (min-width: 700px) { .progress-step-label { display: block; } }

  .booknow-section { padding: 2.5rem 0 4rem; }
  .booknow-card {
    background: var(--color-surface);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    padding: 2.25rem 2rem;
    max-width: 520px;
    margin: 0 auto;
  }
  .form-step-title {
    font-family: var(--font-display);
    font-size: 1.35rem; font-weight: 700;
    color: var(--color-text);
    margin: 0 0 0.4rem;
  }
  .form-step-desc { font-size: 0.95rem; color: var(--color-text-muted); margin: 0 0 1.5rem; }
  .step-counter   { font-size: 0.85rem; color: var(--color-text-muted); text-align: center; margin-bottom: 1.5rem; }

  .step { display: none; }
  .step.active { display: block; }

  .option-card {
    display: flex; align-items: center; gap: 0.75rem;
    width: 100%; padding: 0.85rem 1rem; margin-bottom: 0.6rem;
    border: 2px solid var(--color-border); border-radius: var(--radius);
    cursor: pointer; font-weight: 500; font-size: 0.95rem;
    transition: border-color 0.15s, background 0.15s;
    background: var(--color-bg);
  }
  .option-card:hover { border-color: var(--color-accent); background: #fff; }
  .option-card input[type="radio"],
  .option-card input[type="checkbox"] { accent-color: var(--color-accent); width: 1.1rem; height: 1.1rem; flex-shrink: 0; }
  .option-card:has(input:checked) { border-color: var(--color-accent); background: #fdf3f0; }

  .guest-option, .dietary-option {
    display: flex; align-items: center; gap: 0.75rem;
    width: 100%; padding: 0.85rem 1rem; margin-bottom: 0.6rem;
    border: 2px solid var(--color-border); border-radius: var(--radius);
    cursor: pointer; font-weight: 500; font-size: 0.95rem;
    transition: border-color 0.15s, background 0.15s;
    background: var(--color-bg);
  }
  .guest-option:hover, .dietary-option:hover { border-color: var(--color-accent); background: #fff; }
  .guest-option input, .dietary-option input { accent-color: var(--color-accent); width: 1.1rem; height: 1.1rem; flex-shrink: 0; }
  .guest-option:has(input:checked),
  .dietary-option:has(input:checked) { border-color: var(--color-accent); background: #fdf3f0; }

  .option-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 0.6rem; margin-top: 0.75rem; }
  .option-grid-2 .option-card,
  .option-grid-2 .dietary-option { margin-bottom: 0; }

  .step input[type="text"],
  .step input[type="email"],
  .step input[type="tel"],
  .step textarea {
    width: 100%; padding: 0.75rem 1rem;
    border: 1px solid var(--color-border); border-radius: var(--radius);
    background: var(--color-bg); color: var(--color-text);
    font-size: 1rem; font-family: inherit;
    margin-bottom: 0.75rem; transition: border-color 0.2s;
    box-sizing: border-box;
  }
  .step input:focus, .step textarea:focus { outline: none; border-color: var(--color-accent); }
  .step textarea { min-height: 100px; resize: vertical; }
  #postalCode { text-align: center; font-size: 1.2rem; letter-spacing: 0.15em; }

  .date-field { margin-top: 0.5rem; }
  .date-label  { display: block; font-size: 0.9rem; font-weight: 600; color: var(--color-text); margin-bottom: 0.5rem; }
  .custom-other-field { margin-top: 1rem; }
  .custom-other-field input { margin-bottom: 0; }
  .flatpickr-input {
    width: 100%; padding: 0.75rem 1rem;
    border: 1px solid var(--color-border); border-radius: var(--radius);
    background: var(--color-bg); color: var(--color-text);
    font-size: 1rem; font-family: inherit; cursor: pointer;
    box-sizing: border-box;
  }
  .flatpickr-input:focus { outline: none; border-color: var(--color-accent); }

  #postalWarning { display: block; font-size: 0.82rem; color: var(--color-accent); margin-top: 0.4rem; }

  .form-nav {
    display: flex; justify-content: space-between; align-items: center;
    margin-top: 2rem; padding-top: 1.25rem;
    border-top: 1px solid var(--color-border);
  }
  .prev-btn {
    background: none; border: none; padding: 0;
    font-size: 0.95rem; font-weight: 600;
    color: var(--color-text-muted); cursor: pointer;
    display: flex; align-items: center; gap: 0.4rem;
    transition: color 0.15s;
  }
  .prev-btn:hover { color: var(--color-text); }
  .next-btn:disabled, .next-btn.btn-disabled { opacity: 0.45; cursor: not-allowed; transform: none; }

  #errMsg { display: block; font-size: 0.85rem; color: var(--color-accent); margin-top: 0.5rem; }
  .g-recaptcha { margin-top: 1rem; }
</style>
';

include('include-header-new.php');
?>

<!-- ── PAGE HEADER ── -->
<header class="page-header-booknow">
    <div class="container">
        <h1 class="page-title">Book Now</h1>
        <p class="page-subtitle">Tell us about your event and we'll send you a personalized quote.</p>

        <div class="progress-steps" id="progressSteps">
            <?php
            $stepLabels = [
                1 => 'Event Type', 2 => 'Occasion',    3 => 'Location',
                4 => 'Service',    5 => 'Guests',       6 => 'Timing',
                7 => 'Cuisine',    8 => 'Date',         9 => 'Dietary',
                10 => 'Package',   11 => 'Your Details',
            ];
            foreach ($stepLabels as $num => $label): ?>
            <div class="progress-step <?php echo $num === 1 ? 'active' : ''; ?>" id="pill-<?php echo $num; ?>">
                <span class="progress-step-num"><?php echo $num; ?></span>
                <span class="progress-step-label"><?php echo htmlspecialchars($label); ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</header>

<!-- ── MULTI-STEP FORM ── -->
<section class="booknow-section">
    <div class="container">
        <div class="booknow-card">

            <form id="multiStepForm" method="POST" onsubmit="return validation();">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="text" name="website" value="" style="display:none" tabindex="-1" autocomplete="off">

                <p class="step-counter">Step <span id="stepCount">1</span> of 11</p>

                <!-- Step 1 -->
                <div class="step active" data-step="1">
                    <h2 class="form-step-title">What are you planning?</h2>
                    <p class="form-step-desc">What kind of experience are you looking for?</p>
                    <label class="option-card"><input type="radio" name="service_type" value="Single Service" required> <span>Single Service</span></label>
                    <label class="option-card"><input type="radio" name="service_type" value="Multiple Service"> <span>Multiple Services</span></label>
                </div>

                <!-- Step 2 -->
                <div class="step" data-step="2">
                    <h2 class="form-step-title">What's the occasion?</h2>
                    <p class="form-step-desc">What are you celebrating or looking forward to?</p>
                    <div class="option-grid-2">
                        <label class="option-card"><input type="radio" name="occasion" value="Birthday"> <span>Birthday</span></label>
                        <label class="option-card"><input type="radio" name="occasion" value="Bachelorette"> <span>Bachelorette Party</span></label>
                        <label class="option-card"><input type="radio" name="occasion" value="Friends"> <span>Friends Gathering</span></label>
                        <label class="option-card"><input type="radio" name="occasion" value="Romantic"> <span>Romantic Dinner</span></label>
                        <label class="option-card"><input type="radio" name="occasion" value="Corporate"> <span>Corporate</span></label>
                        <label class="option-card"><input type="radio" name="occasion" value="Family"> <span>Family Reunion</span></label>
                    </div>
                    <div class="custom-other-field">
                        <label class="date-label" for="occasionOther">Other occasion</label>
                        <input type="text" id="occasionOther" name="occasion_other" placeholder="Type your occasion if it is not listed above">
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="step" data-step="3">
                    <h2 class="form-step-title">Where will the event happen?</h2>
                    <p class="form-step-desc">Enter 5 digits of your postal code.</p>
                    <input type="text" id="postalCode" name="postal_code" placeholder="Enter 5-digit postal code" autocomplete="postal-code" inputmode="numeric" required>
                    <small id="postalWarning" class="d-none">We do not support this postal code yet, but we'll check if we can get a chef for you.</small>
                </div>

                <!-- Step 4 -->
                <div class="step" data-step="4">
                    <h2 class="form-step-title">What are you looking for?</h2>
                    <p class="form-step-desc">Tell us more about the experience you want.</p>
                    <label class="option-card"><input type="radio" name="role_type" value="chef" required> <span>Personal Chef</span></label>
                    <label class="option-card"><input type="radio" name="role_type" value="party_helper"> <span>Party Helper</span></label>
                </div>

                <!-- Step 5 -->
                <div class="step" data-step="5">
                    <h2 class="form-step-title">How many guests will be attending?</h2>
                    <label class="guest-option"><input type="radio" name="guests" value="2" required>
                        <span class="chef-only">2 guests ($130+)</span>
                        <span class="helper-only d-none">2 guests</span>
                    </label>
                    <label class="guest-option"><input type="radio" name="guests" value="3-5">
                        <span class="chef-only">3–5 guests ($115+)</span>
                        <span class="helper-only d-none">3–5 guests</span>
                    </label>
                    <label class="guest-option"><input type="radio" name="guests" value="6-10">
                        <span class="chef-only">6–10 guests ($100+)</span>
                        <span class="helper-only d-none">6–10 guests</span>
                    </label>
                    <label class="guest-option"><input type="radio" name="guests" value="11-20">
                        <span class="chef-only">11–20 guests ($90+)</span>
                        <span class="helper-only d-none">11–20 guests</span>
                    </label>
                    <label class="guest-option"><input type="radio" name="guests" value="20+">
                        <span class="chef-only">20+ guests ($80+)</span>
                        <span class="helper-only d-none">20+ guests</span>
                    </label>
                </div>

                <!-- Step 6 -->
                <div class="step" data-step="6">
                    <h2 class="form-step-title">Meal Timing</h2>
                    <p class="form-step-desc">When would you like to have your meal?</p>
                    <label class="option-card"><input type="radio" name="meal_time" value="Brunch"> <span>Brunch</span></label>
                    <label class="option-card"><input type="radio" name="meal_time" value="Lunch"> <span>Lunch</span></label>
                    <label class="option-card"><input type="radio" name="meal_time" value="Dinner"> <span>Dinner</span></label>
                </div>

                <!-- Step 7 -->
                <div class="step" data-step="7">
                    <h2 class="form-step-title">What are you craving?</h2>
                    <p class="form-step-desc">Any specific cuisines or dietary preferences?</p>
                    <div class="option-grid-2">
                        <label class="option-card"><input type="checkbox" name="cuisine[]" value="Italian"> <span>Italian</span></label>
                        <label class="option-card"><input type="checkbox" name="cuisine[]" value="Mediterranean"> <span>Mediterranean</span></label>
                        <label class="option-card"><input type="checkbox" name="cuisine[]" value="Asian"> <span>Asian</span></label>
                        <label class="option-card"><input type="checkbox" name="cuisine[]" value="American"> <span>American</span></label>
                        <label class="option-card"><input type="checkbox" name="cuisine[]" value="French"> <span>French</span></label>
                        <label class="option-card"><input type="checkbox" name="cuisine[]" value="Japanese"> <span>Japanese</span></label>
                    </div>
                    <div class="custom-other-field">
                        <label class="date-label" for="cuisineOther">Other cuisine or dish preference</label>
                        <input type="text" id="cuisineOther" name="cuisine_other" placeholder="Type any cuisine, dish, or flavor preference">
                    </div>
                </div>

                <!-- Step 8 -->
                <div class="step" data-step="8">
                    <h2 class="form-step-title">Preferred Date</h2>
                    <p class="form-step-desc">When would you like the chef to come?</p>
                    <div class="date-field">
                        <label class="date-label" for="datePicker">Select a date</label>
                        <input id="datePicker" name="event_date" type="text" class="flatpickr-input" readonly required>
                    </div>
                </div>

                <!-- Step 9 -->
                <div class="step" data-step="9">
                    <h2 class="form-step-title">Any Dietary Restrictions or Allergies?</h2>
                    <p class="form-step-desc">Please let us know so your chef can customize the menu.</p>
                    <div class="option-grid-2">
                        <label class="dietary-option"><input type="checkbox" name="dietaryrestrictions[]" value="Gluten-Free"> <span>Gluten-Free</span></label>
                        <label class="dietary-option"><input type="checkbox" name="dietaryrestrictions[]" value="Vegan"> <span>Vegan</span></label>
                        <label class="dietary-option"><input type="checkbox" name="dietaryrestrictions[]" value="Vegetarian"> <span>Vegetarian</span></label>
                        <label class="dietary-option"><input type="checkbox" name="dietaryrestrictions[]" value="Kosher"> <span>Kosher</span></label>
                        <label class="dietary-option"><input type="checkbox" name="dietaryrestrictions[]" value="Halal"> <span>Halal</span></label>
                        <label class="dietary-option"><input type="checkbox" name="dietaryrestrictions[]" value="No Restrictions"> <span>No Restrictions</span></label>
                    </div>
                </div>

                <!-- Step 10 -->
                <div class="step" data-step="10">
                    <h2 class="form-step-title">Choose Your Package</h2>
                    <p class="form-step-desc">Select the package that best suits your needs.</p>
                    <div class="party-helper-pricing d-none">
                        <label class="option-card"><input type="radio" name="helper_package" value="Essentials 120"> <span>Essentials – $120+</span></label>
                        <label class="option-card"><input type="radio" name="helper_package" value="Premium 180"> <span>Premium – $180+</span></label>
                        <label class="option-card"><input type="radio" name="helper_package" value="Signature 300"> <span>Signature – $300+</span></label>
                    </div>
                    <div class="chef-budget d-none">
                        <label class="option-card"><input type="checkbox" name="budget[]" value="50-75"> <span>$50 – $75 per person</span></label>
                        <label class="option-card"><input type="checkbox" name="budget[]" value="75-100"> <span>$75 – $100 per person</span></label>
                        <label class="option-card"><input type="checkbox" name="budget[]" value="100-150"> <span>$100 – $150 per person</span></label>
                        <label class="option-card"><input type="checkbox" name="budget[]" value="150+"> <span>$150+ per person</span></label>
                    </div>
                </div>

                <!-- Step 11 -->
                <div class="step" data-step="11">
                    <h2 class="form-step-title">Tell us about yourself</h2>
                    <p class="form-step-desc">Any additional details or special requests?</p>
                    <input type="text"  name="name"        placeholder="Full Name"          required>
                    <input type="email" name="email"       placeholder="Email Address"      required>
                    <input type="tel"   name="phone"       placeholder="Phone (10 digits)"  pattern="[0-9]{10}" maxlength="10" inputmode="numeric">
                    <textarea           name="description" placeholder="Describe your event..." required></textarea>
                    <div class="g-recaptcha" id="g-recaptcha"
                         data-sitekey="<?php echo SITE_KEY; ?>"
                         data-callback="onCaptchaCompleted"
                         data-expired-callback="onCaptchaExpired">
                    </div>
                    <span id="errMsg"></span>
                </div>

                <!-- Navigation -->
                <div class="form-nav">
                    <button type="button" class="prev-btn" style="visibility:hidden">&#8592; Back</button>
                    <div>
                        <button type="button" class="btn btn-primary btn-lg next-btn" disabled>Continue</button>
                        <button type="submit" name="submit_enquiry" class="btn btn-primary btn-lg submit-btn d-none">Send Request</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</section>

<?php include('include-chat.php'); ?>
<?php include('include-footer-new.php'); ?>

<script>
window.addEventListener('load', function () {
  if (window.location.href.includes('/customer-enquiry/success')) {
    gtag('event', 'conversion', { send_to: 'AW-11520184239/ACjXCP2y2qYaEK-foPUq' });
  }
});
</script>

<script>
function validation() {
  var googleResponse = document.getElementById('g-recaptcha-response').value;
  if (!googleResponse) {
    document.getElementById('errMsg').innerHTML = 'Please complete the CAPTCHA.';
    return false;
  }
  document.getElementById('errMsg').innerHTML = '';
  return true;
}

function onCaptchaCompleted() { updateContinueButton(11); }
function onCaptchaExpired()   { updateContinueButton(11); }

var selectedRole = '';

document.addEventListener("DOMContentLoaded", function () {
  var currentStep = 1;
  var steps       = document.querySelectorAll("#multiStepForm .step");
  var nextBtn     = document.querySelector(".next-btn");
  var prevBtn     = document.querySelector(".prev-btn");
  var submitBtn   = document.querySelector(".submit-btn");
  var totalSteps  = steps.length;
  var stepCount   = document.getElementById("stepCount");
  var occasionOtherInput = document.getElementById("occasionOther");
  var cuisineOtherInput = document.getElementById("cuisineOther");
  var occasionInputs = document.querySelectorAll("input[name='occasion']");
  var dietaryInputs = document.querySelectorAll("input[name='dietaryrestrictions[]']");
  var noRestrictionsInput = document.querySelector("input[name='dietaryrestrictions[]'][value='No Restrictions']");

  document.querySelectorAll("input[name='budget[]']").forEach(function(input) {
    input.addEventListener("change", function() { updateContinueButton(10); });
  });

  occasionInputs.forEach(function(input) {
    input.addEventListener("change", function() {
      if (occasionOtherInput && input.checked) {
        occasionOtherInput.value = "";
      }
      updateContinueButton(2);
    });
  });

  if (occasionOtherInput) {
    occasionOtherInput.addEventListener("input", function() {
      if (occasionOtherInput.value.trim() !== "") {
        occasionInputs.forEach(function(input) { input.checked = false; });
      }
      updateContinueButton(2);
    });
  }

  if (cuisineOtherInput) {
    cuisineOtherInput.addEventListener("input", function() { updateContinueButton(7); });
  }

  dietaryInputs.forEach(function(input) {
    input.addEventListener("change", function() {
      if (noRestrictionsInput && input === noRestrictionsInput && noRestrictionsInput.checked) {
        dietaryInputs.forEach(function(otherInput) {
          if (otherInput !== noRestrictionsInput) {
            otherInput.checked = false;
          }
        });
      } else if (noRestrictionsInput && input !== noRestrictionsInput && input.checked) {
        noRestrictionsInput.checked = false;
      }
      updateContinueButton(9);
    });
  });

  function updatePills(step) {
    document.querySelectorAll(".progress-step").forEach(function(pill, idx) {
      pill.classList.toggle("active", idx + 1 === step);
    });
  }

  function showStep(step) {
    if (stepCount) stepCount.innerText = step;
    updatePills(step);

    steps.forEach(function(s) { s.classList.remove("active"); });
    var activeStep = document.querySelector('.step[data-step="' + step + '"]');
    if (activeStep) activeStep.classList.add("active");

    prevBtn.style.visibility = step === 1 ? "hidden" : "visible";
    nextBtn.classList.toggle("d-none", step === totalSteps);
    submitBtn.classList.toggle("d-none", step !== totalSteps);

    if (activeStep) {
      activeStep.querySelectorAll("input, textarea").forEach(function(input) {
        input.addEventListener("input",  function() { updateContinueButton(step); });
        input.addEventListener("change", function() { updateContinueButton(step); });
      });
    }

    if (step === 3 && typeof window.resetPostalInput === "function") {
      setTimeout(function() { window.resetPostalInput(); }, 50);
    }

    updateContinueButton(step);
    if (step === 10) togglePricing();
  }

  showStep(currentStep);

  nextBtn.addEventListener("click", function () {
    var activeStep = document.querySelector(".step.active");
    if (!activeStep) return;
    var firstEmpty = Array.from(activeStep.querySelectorAll("[required]"))
      .find(function(field) { return !field.value.trim(); });
    if (firstEmpty) { firstEmpty.focus(); return; }
    if (currentStep < totalSteps) { currentStep++; showStep(currentStep); }
  });

  prevBtn.addEventListener("click", function () {
    if (currentStep > 1) { currentStep--; showStep(currentStep); }
  });

  document.getElementById("multiStepForm").addEventListener("change", function(e) {
    var stepDiv = e.target.closest(".step");
    if (!stepDiv) return;
    updateContinueButton(parseInt(stepDiv.dataset.step));
  });

  document.querySelectorAll('.step[data-step="11"] input, .step[data-step="11"] textarea').forEach(function(input) {
    input.addEventListener('input',  function() { updateContinueButton(11); });
    input.addEventListener('change', function() { updateContinueButton(11); });
  });
});

function updateContinueButton(step) {
  var continueBtn = document.querySelector(".next-btn");
  var stepDiv     = document.querySelector('.step[data-step="' + step + '"]');
  if (!stepDiv) return;

  var isValid = false;
  switch (String(step)) {
    case "1": case "4": case "6":
      isValid = !!stepDiv.querySelector("input:checked");
      break;
    case "2":
      var customOccasion = stepDiv.querySelector("#occasionOther");
      isValid = !!stepDiv.querySelector("input[name='occasion']:checked")
        || (customOccasion && customOccasion.value.trim() !== "");
      break;
    case "3":
      var pi = stepDiv.querySelector("#postalCode");
      isValid = pi && pi.value.trim().length === 5;
      break;
    case "5":
      isValid = !!stepDiv.querySelector("input[name='guests']:checked");
      break;
    case "7":
      var customCuisine = stepDiv.querySelector("#cuisineOther");
      isValid = stepDiv.querySelectorAll("input[name='cuisine[]']:checked").length > 0
        || (customCuisine && customCuisine.value.trim() !== "");
      break;
    case "9":
      isValid = stepDiv.querySelectorAll("input[name='dietaryrestrictions[]']:checked").length > 0;
      break;
    case "8":
      var di = stepDiv.querySelector("#datePicker");
      isValid = di && di.dataset.filled === "true";
      break;
    case "10":
      isValid = stepDiv.querySelectorAll("input:checked").length > 0;
      break;
    case "11":
      var allFilled = Array.from(stepDiv.querySelectorAll("input[required], textarea[required]"))
        .every(function(input) { return input.value.trim() !== ""; });
      var recaptchaResponse = (typeof grecaptcha !== "undefined") ? grecaptcha.getResponse() : "";
      if (!allFilled) {
        document.getElementById('errMsg').textContent = "";
      } else if (!recaptchaResponse) {
        document.getElementById('errMsg').textContent = "Please complete the CAPTCHA";
      } else {
        document.getElementById('errMsg').textContent = "";
        isValid = true;
      }
      break;
    default: isValid = false;
  }

  continueBtn.disabled = !isValid;
  continueBtn.classList.toggle("btn-disabled", !isValid);
  continueBtn.classList.toggle("btn-active",   isValid);
}

function toggleRoleUI() {
  document.querySelectorAll(".chef-only").forEach(function(el) {
    el.classList.toggle("d-none", selectedRole === "party_helper");
  });
  document.querySelectorAll(".helper-only").forEach(function(el) {
    el.classList.toggle("d-none", selectedRole === "chef");
  });
}

function togglePricing() {
  document.querySelector(".party-helper-pricing").classList.toggle("d-none", selectedRole !== "party_helper");
  document.querySelector(".chef-budget").classList.toggle("d-none", selectedRole !== "chef");
}

document.querySelectorAll("input[name='role_type']").forEach(function(radio) {
  radio.addEventListener("change", function(e) {
    selectedRole = e.target.value;
    toggleRoleUI();
  });
});
</script>

<script>
(function () {
  var postalInput = document.getElementById('postalCode');
  var warningText = document.getElementById('postalWarning');

  postalInput.addEventListener('input', function () {
    var value = postalInput.value.replace(/\D/g, '');
    if (value.length > 5) value = value.slice(0, 5);
    postalInput.value = value;
    warningText.classList.add('d-none');
    if (value.length === 5) validatePostalCode(value);
  });

  function validatePostalCode(postalCode) {
    fetch('validate-postal.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'postal_code=' + encodeURIComponent(postalCode)
    })
    .then(function(res) { return res.json(); })
    .then(function(data) { if (!data.supported) warningText.classList.remove('d-none'); })
    .catch(function() { warningText.classList.remove('d-none'); });
  }

  window.resetPostalInput = function () {
    postalInput.removeAttribute('readonly');
    postalInput.style.pointerEvents = 'auto';
    postalInput.focus();
    postalInput.setSelectionRange(postalInput.value.length, postalInput.value.length);
  };
})();
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
  if (typeof flatpickr !== "undefined") {
    flatpickr("#datePicker", {
      dateFormat: "Y-m-d",
      minDate: new Date(Date.now() + 24 * 60 * 60 * 1000),
      disableMobile: true,
      onChange: function () {
        document.getElementById("datePicker").dataset.filled = "true";
        updateContinueButton(8);
      }
    });
  }
});
</script>
