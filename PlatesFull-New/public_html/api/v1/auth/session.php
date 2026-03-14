<?php
/**
 * GET /api/v1/auth/session.php
 *
 * Returns the current session state as JSON.
 * If the user is logged in (pf-customerDetails in session), returns their info.
 * Otherwise returns authenticated: false.
 */

require_once __DIR__ . '/../_bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonError('Method not allowed', 405);
}

$response = [
    'authenticated' => false,
    'csrfToken'     => $_SESSION['csrf_token'],
    'user'          => null,
];

if (isset($_SESSION['pf-customerDetails'])) {
    $details = $_SESSION['pf-customerDetails'];

    // Resolve country name
    $countryName = 'N/A';
    $customerCountry = $details['customerCountry'] ?? 0;
    if ($customerCountry > 0) {
        $countrySql = $mysqli->query("SELECT countryName FROM sm_country WHERE countryID = $customerCountry");
        $countryRow = mysqli_fetch_array($countrySql);
        $countryName = $countryRow['countryName'] ?? 'N/A';
    }

    // Profile picture
    $profilePic = $details['customerProfilePic'] ?? '';
    $profilePicUrl = $domainName . '/no-images/no-image-placeholder.png';
    if ($profilePic !== '') {
        $custImageArr = json_decode($profilePic, true);
        if (!empty($custImageArr[1])) {
            $profilePicUrl = $urlChefDocumentsLink . '/' . $custImageArr[1];
        }
    }

    $response['authenticated'] = true;
    $response['user'] = [
        'id'           => $details['customerID'],
        'username'     => $details['customerUsername'],
        'title'        => $details['customerTitle'],
        'firstName'    => $details['customerFirstName'],
        'lastName'     => $details['customerLastName'],
        'phone'        => $details['customerPhone'],
        'email'        => $details['customerEmail'],
        'altEmail'     => $details['customerAltEmail'],
        'city'         => $details['customerCity'] ?? '',
        'country'      => $countryName,
        'referralCode' => $details['customerReferralCode'] ?? '',
        'profilePic'   => $profilePicUrl,
        'createdDate'  => $details['customerCreatedDate'],
        'memberSince'  => date('M Y', strtotime($details['customerCreatedDate'])),
    ];
}

jsonSuccess($response);
