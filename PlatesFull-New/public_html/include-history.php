<?php

if (!isset($mysqli) || !($mysqli instanceof mysqli)) {
    return;
}

try {
    $pgvisitCustomerID = isset($_SESSION['pf-customerDetails']['customerID'])
        ? (int) $_SESSION['pf-customerDetails']['customerID']
        : 0;

    $pgvisitIP = $_SERVER['REMOTE_ADDR'] ?? '';
    $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $pgvisitPageURI = $scheme . '://' . $host . $requestUri;
    $pgvisitPageName = basename($_SERVER['PHP_SELF'] ?? '');
    $pgvisitStartTime = date('Y-m-d H:i:s');
    $pgvisitEndTime = $pgvisitStartTime;
    $pgvisitDuration = '0 Min';
    $pgvisitDetails = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

    $userAgent = strtolower($pgvisitDetails);
    $isMob = strpos($userAgent, 'mobile') !== false;
    $isTab = strpos($userAgent, 'tablet') !== false;
    if ($isMob) {
        $pgvisitDevice = $isTab ? 'Tablet' : 'Mobile';
    } else {
        $pgvisitDevice = 'Desktop';
    }

    $pgvisitBrowser = getBrowser();
    $pgvisitOS = getOS();

    $visitorUIDSess = $_SESSION['hk-visitor'] ?? '';
    if ($visitorUIDSess !== '') {
        $selectStmt = $mysqli->prepare(
            'SELECT pgvisitStartTime FROM history_page_visit WHERE pgvisitUniqueID = ? LIMIT 1'
        );
        $selectStmt->bind_param('s', $visitorUIDSess);
        $selectStmt->execute();
        $pgvisitResult = $selectStmt->get_result();

        if ($pgvisitResult && $pgvisitResult->num_rows === 1) {
            $pgvisitRow = $pgvisitResult->fetch_assoc();
            $pgvisitStartTimeOld = $pgvisitRow['pgvisitStartTime'];
            $pgvisitEndTime = date('Y-m-d H:i:s');

            $datetime1 = new DateTime($pgvisitStartTimeOld);
            $datetime2 = new DateTime($pgvisitEndTime);
            $interval = $datetime1->diff($datetime2);
            $minutes = ($interval->days * 24 * 60) + ($interval->h * 60) + $interval->i;
            $pgvisitDuration = $minutes . ' Min';

            $updateStmt = $mysqli->prepare(
                'UPDATE history_page_visit SET pgvisitEndTime = ?, pgvisitDuration = ? WHERE pgvisitUniqueID = ?'
            );
            $updateStmt->bind_param('sss', $pgvisitEndTime, $pgvisitDuration, $visitorUIDSess);
            $updateStmt->execute();
            $updateStmt->close();
        }

        $selectStmt->close();
    }

    $pgvisitUniqueID = date('YmdHis') . '-' . random_int(10000, 99999);
    $_SESSION['hk-visitor'] = $pgvisitUniqueID;
    $pgvisitFlag = 1;

    // The table requires non-null end time and duration, so seed them on first insert.
    $insertStmt = $mysqli->prepare(
        'INSERT INTO history_page_visit (
            pgvisitCustomerID,
            pgvisitIP,
            pgvisitPageURI,
            pgvisitPageName,
            pgvisitStartTime,
            pgvisitEndTime,
            pgvisitDuration,
            pgvisitBrowser,
            pgvisitOS,
            pgvisitDevice,
            pgvisitDetails,
            pgvisitUniqueID,
            pgvisitFlag
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $insertStmt->bind_param(
        'isssssssssssi',
        $pgvisitCustomerID,
        $pgvisitIP,
        $pgvisitPageURI,
        $pgvisitPageName,
        $pgvisitStartTime,
        $pgvisitEndTime,
        $pgvisitDuration,
        $pgvisitBrowser,
        $pgvisitOS,
        $pgvisitDevice,
        $pgvisitDetails,
        $pgvisitUniqueID,
        $pgvisitFlag
    );
    $insertStmt->execute();
    $insertStmt->close();
} catch (\Throwable $e) {
    error_log('History logging failed: ' . $e->getMessage());
}

