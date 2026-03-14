<?php
/**
 * POST /api/v1/homepage/enquiry.php
 *
 * Handles the "Get a Free Quote" form submission.
 * Mirrors the logic from the original index.php form handler.
 * Returns JSON instead of redirecting.
 */

require_once __DIR__ . '/../_bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError('Method not allowed', 405);
}

// ── Parse JSON body or form data ───────────────────────────────────────
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
if (strpos($contentType, 'application/json') !== false) {
    $input = json_decode(file_get_contents('php://input'), true) ?? [];
} else {
    $input = $_POST;
}

// ── CSRF protection ────────────────────────────────────────────────────
$csrfToken = $input['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
if (empty($csrfToken) || !hash_equals($_SESSION['csrf_token'], $csrfToken)) {
    jsonError('Invalid CSRF token', 403);
}

// ── Honeypot ───────────────────────────────────────────────────────────
if (!empty($input['website'])) {
    jsonError('Invalid request', 400);
}

// ── Rate limit ─────────────────────────────────────────────────────────
if (isset($_SESSION['last_enquiry_time']) && time() - $_SESSION['last_enquiry_time'] < 30) {
    jsonError('Please wait before submitting again', 429);
}
$_SESSION['last_enquiry_time'] = time();

// ── Sanitize & validate ────────────────────────────────────────────────
$enquiryFullname   = trim($input['name'] ?? '');
$enquiryEmail      = filter_var($input['email'] ?? '', FILTER_VALIDATE_EMAIL);
$enquiryPhone      = preg_replace('/\D/', '', $input['phone'] ?? '');
$enquiryType       = trim($input['service_type'] ?? '');
$enquiryChoice     = trim($input['occasion'] ?? '');
$enquiryEventDate  = $input['event_date'] ?? '';
$enquiryPostalCode = preg_replace('/[^0-9]/', '', $input['postal_code'] ?? '');
$enquiryGuests     = $input['guests'] ?? '';
$enquiryMealTime   = trim($input['meal_time'] ?? '');
$enquiryDetails    = trim($input['description'] ?? '');
$roleType          = $input['role_type'] ?? '';

$cuisinetype = '';
if (isset($input['cuisine']) && is_array($input['cuisine'])) {
    $cuisinetype = implode(', ', array_map('strip_tags', $input['cuisine']));
}

$dietary = '';
if (isset($input['dietaryrestrictions']) && is_array($input['dietaryrestrictions'])) {
    $dietary = implode(', ', array_map('strip_tags', $input['dietaryrestrictions']));
}

// Required fields
if (empty($enquiryFullname) || empty($enquiryEmail) || empty($enquiryEventDate)) {
    jsonError('Name, email, and event date are required');
}

if ($enquiryPhone !== '' && strlen($enquiryPhone) !== 10) {
    jsonError('Phone number must be 10 digits');
}

// Meal time validation
$allowedMealTimes = ['Brunch', 'Lunch', 'Dinner'];
if (!in_array($enquiryMealTime, $allowedMealTimes, true)) {
    jsonError('Invalid meal time');
}

// Date must be valid & future
$eventTimestamp = strtotime($enquiryEventDate);
if ($eventTimestamp === false || $eventTimestamp < strtotime('today')) {
    jsonError('Event date must be a valid future date');
}

// Guests whitelist
$allowedGuests = ['2', '3-5', '6-10', '11-20', '20+'];
if (!in_array($enquiryGuests, $allowedGuests, true)) {
    jsonError('Invalid guest count');
}

// Budget handling
$enquiryBudget = '';

if ($roleType === 'chef') {
    if (isset($input['budget']) && is_array($input['budget'])) {
        $allowedBudgets = ['50-75', '75-100', '100-150', '150+'];
        $cleanBudgets   = array_intersect($input['budget'], $allowedBudgets);
        $enquiryBudget  = implode(', ', $cleanBudgets);
    }
    if ($enquiryBudget === '') {
        jsonError('Budget is required for chef bookings');
    }
}

if ($roleType === 'party_helper') {
    if (!empty($input['helper_package'])) {
        $allowedPackages = ['Essentials 120', 'Premium 180', 'Signature 300'];
        if (in_array($input['helper_package'], $allowedPackages, true)) {
            $enquiryBudget = $input['helper_package'];
        }
    }
    if ($enquiryBudget === '') {
        jsonError('Package selection is required for party helper bookings');
    }
}

// ── Database insert ────────────────────────────────────────────────────
$stmt = $mysqli->prepare("
    INSERT INTO enquiry_request
    (
        enquiryFullname, enquiryEmail, enquiryPhone,
        enquiryType, enquiryChoice, enquiryEventDate,
        enquiryPostalCode, enquiryGuests, enquiryBudget,
        enquiryDetails, enquiryActive, enquiryStatus,
        enquiryFlag, enquiryCuisine, enquiryDietary, enquiryAddedBy,
        enquiryRoleType, enquiryMealTime
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

if (!$stmt) {
    jsonError('Database error', 500);
}

$enquiryActive  = 1;
$enquiryStatus  = 1;
$enquiryFlag    = 1;
$enquiryAddedBy = 0;

$stmt->bind_param(
    "ssssssssssiiississ",
    $enquiryFullname,
    $enquiryEmail,
    $enquiryPhone,
    $enquiryType,
    $enquiryChoice,
    $enquiryEventDate,
    $enquiryPostalCode,
    $enquiryGuests,
    $enquiryBudget,
    $enquiryDetails,
    $enquiryActive,
    $enquiryStatus,
    $enquiryFlag,
    $cuisinetype,
    $dietary,
    $enquiryAddedBy,
    $roleType,
    $enquiryMealTime
);

if ($stmt->execute()) {
    // Optional: trigger mailchimp emails (uncomment when ready)
    // require_once(__DIR__ . '/../../mailchimp/vendor/autoload.php');
    // include(__DIR__ . '/../../mc-new-enquiry-platesfull.php');
    // include(__DIR__ . '/../../mc-thanks-for-the-enquiry-platesfull.php');

    // Regenerate CSRF token after successful submission
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    jsonSuccess([
        'message'      => 'Thank you for submitting your request! We will respond within 24 hours.',
        'newCsrfToken' => $_SESSION['csrf_token'],
    ]);
} else {
    jsonError('Failed to save enquiry. Please try again.', 500);
}

$stmt->close();
