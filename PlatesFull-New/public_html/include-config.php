<?php
ob_start(); 
ini_set('display_errors', TRUE);
ini_set('error_reporting', E_ALL & ~E_NOTICE & ~E_WARNING & ~E_STRICT & ~E_DEPRECATED);
date_default_timezone_set('America/Monterrey');
ini_set("session.gc_maxlifetime", 1800);
session_start();
// Ensure log directory exists
$logDir = __DIR__ . '/logs';
$logFile = $logDir . '/csrf.log';

if (!is_dir($logDir)) {
    @mkdir($logDir, 0755, true);
}

$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
$isBot = (bool) preg_match(
  '/bot|spider|crawler|slurp|facebookexternalhit|meta-webindexer|Applebot|Amazonbot|PetalBot|Bytespider|CensysInspect|Google-InspectionTool|AdsBot|AhrefsBot|SemrushBot|MJ12bot|DotBot|Baiduspider|YandexBot|bingbot|Googlebot|ChatGPT-User/i',
  $ua
);

if (!$isBot) {

    // Log ONE line per request (sampled ~5%)
    if (mt_rand(1, 20) === 1) {
        $msg = sprintf(
            "[%s] REQ | method=%s | host=%s | uri=%s | ip=%s | sid=%s | cookie=%s\n",
            date('Y-m-d H:i:s'),
            $_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN',
            $_SERVER['HTTP_HOST'] ?? 'UNKNOWN',
            $_SERVER['REQUEST_URI'] ?? 'UNKNOWN',
            $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN',
            session_id(),
            isset($_COOKIE[session_name()]) ? $_COOKIE[session_name()] : 'NO_COOKIE'
        );
        error_log($msg, 3, $logFile);
    }

    // Log session start once per session
    if (empty($_SESSION['session_started_logged'])) {
        $_SESSION['session_started_logged'] = true;

        $msg = sprintf(
            "[%s] SESSION_STARTED | session_id=%s | IP=%s | HOST=%s | UA=%s\n",
            date('Y-m-d H:i:s'),
            session_id(),
            $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN',
            $_SERVER['HTTP_HOST'] ?? 'UNKNOWN',
            $_SERVER['HTTP_USER_AGENT'] ?? 'UNKNOWN'
        );

        error_log($msg, 3, $logFile);
    }

    // Log CSRF token creation
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        $msg = sprintf(
            "[%s] CSRF_TOKEN_CREATED | session_id=%s\n",
            date('Y-m-d H:i:s'),
            session_id()
        );
        error_log($msg, 3, $logFile);
    }
}

// CHANGE LATER
// $mysqli = new mysqli('localhost', 'uat3platesfull', '(-aRs5%T)WN!8x9#', 'uat3platesfull_dbn_uat3_website'); // UAT3 (production)
$mysqli = new mysqli('localhost', 'root', 'root', 'platesfull_local'); // local dev

if ($mysqli->connect_error) {
    $dbErrorMessage = 'Error : (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error;
    if (defined('PF_ALLOW_DB_FALLBACK') && PF_ALLOW_DB_FALLBACK) {
        throw new RuntimeException($dbErrorMessage);
    }
    die($dbErrorMessage);
} 
          
// CHANGE LATER
// $domainName = "https://uat3.platesfull.com"; // UAT3 (production)
$domainName               = "http://localhost:8888"; // local dev
$urlRewriteSiteLink       = "https://uat3.platesfull.com"; // remote assets (images, documents)

$urlDashboardLink         = $urlRewriteSiteLink. "/pf-dboard";   
$urlChefDocumentsLink     = $urlRewriteSiteLink. "/chef-documents";  
$urlCustomerDocumentsLink = $urlRewriteSiteLink. "/customer-documents";   
$orderImagesFolder        = $urlRewriteSiteLink."/order-images";
$urlDishImagesLink        = $urlRewriteSiteLink. "/dish-images";  
$urlDietaryIconsLink      = $urlRewriteSiteLink. "/dietary-attributes";   
$urlCMSImagesLink         = $urlRewriteSiteLink. "/cms-images";  
$bannerImagesFolder       = $urlRewriteSiteLink."/banner-images";
$urlNoImagesLink          = $urlRewriteSiteLink. "/no-images"; 

$partyHelperEssentials = $urlRewriteSiteLink. "/party-menu/party-helper/party-helper-essentials/hmcn9/p8fueyg2";  
$partyHelperPremium    = $urlRewriteSiteLink. "/party-menu/party-helper/party-helper-essentials/hmcn9/p8fueyg2";
$partyHelperSignature  = $urlRewriteSiteLink. "/party-menu/party-helper/party-helper-essentials/hmcn9/p8fueyg2";

$partyHelperID    = 14;
$infoPFMailID = 'info@platesfull.com'; //'info@platesfull.com';
define('MCFROMID', "webmaster@platesfull.com");

$chefMatcherBaseUrl = getenv('PF_CHEF_MATCHER_URL') ?: 'http://127.0.0.1:4242';
$chefMatcherTimeoutSeconds = (int) (getenv('PF_CHEF_MATCHER_TIMEOUT') ?: 12);
if ($chefMatcherTimeoutSeconds <= 0) {
    $chefMatcherTimeoutSeconds = 12;
}
$chefMatcherEndpoint = rtrim($chefMatcherBaseUrl, '/') . '/match-chefs';
$matcherLogFile = $logDir . '/matcher.log';

define('LOGO', "/assets/img/logo/logo-rounded.png");
define('FAVICON', "/assets/img/logo/favicon.png");
define('TITLE', "Platesfull");

// G-Captcha
$currentHost = strtolower($_SERVER['HTTP_HOST'] ?? '');
$isLocalDevHost = strpos($currentHost, 'localhost') !== false
    || strpos($currentHost, '127.0.0.1') !== false
    || strpos($currentHost, '::1') !== false;

if ($isLocalDevHost) {
    // Google reCAPTCHA v2 test keys work on localhost and should never be used in production.
    define('SITE_KEY', '6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI');
    define('SECRET_KEY', '6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe');
} else {
    define('SITE_KEY', '6LdWySQqAAAAAD9UXcKXRgYAd5w1kPJuwZXJHQCd');  // v2
    define('SECRET_KEY', '6LdWySQqAAAAAOTXXs2jRw4thUpj0kWSSKCNXdx-');
}

//page links - pgl
$pgl_user_login           = $domainName.'/user-login'; 
$pgl_user_signup          = $domainName.'/user-signup';
$pgl_user_forgotpassword  = $domainName.'/user-forgot-password';
$pgl_user_resetpassword   = $domainName.'/user-reset-password'; 
$pgl_verify_email         = $domainName.'/verify-email';
$pgl_logout               = $domainName.'/user-login/logout/clear';
$pgl_myaccount            = $domainName.'/my-account';
$pgl_bookingdetails       = $domainName.'/my-booking-details'; 
$pgl_orderdetails         = $domainName.'/my-order-details'; 
$pgl_user_ratings_review  = $domainName.'/user-ratings-review';
$pgl_user_review         = $domainName.'/user-review';

$pgl_pricing              = $domainName.'/pricing';
$pgl_privacy              = $domainName.'/privacy';
$pgl_terms                = $domainName.'/terms';
$pgl_faq                  = $domainName.'/faq';
$pgl_our_story            = $domainName.'/our-story';
$pgl_our_chefs            = $domainName.'/our-chefs';
$pgl_party_helper            = $domainName.'/party-helper';
$pgl_our_menus            = $domainName.'/our-menus';
$find_my_local_chefs      = $domainName.'/find-my-local-chefs';
$pgl_chef_signup          = $domainName.'/chef-signup';
$pgl_chef_register        = $domainName.'/chef-register';

$pgl_chef_profile         = $domainName.'/profile';
$pgl_chef_3course         = $domainName.'/course-menu';
$pgl_chef_idish           = $domainName.'/set-menu';
$pgl_party_menu_booking   = $domainName.'/party-menu';
$pgl_chef_1time_slot      = $domainName.'/chef-one-time-slots';
$pgl_chef_weekly_slot     = $domainName.'/chef-weekly-slots';
$pgl_chef_setmenu_slot    = $domainName.'/chef-setmenu-time-slots';

$pgl_party_menu_summary   = $domainName.'/pm-summary';
$pgl_set_menu_summary     = $domainName.'/sm-summary';
$pgl_bartender_booking    = $domainName.'/mixologist-booking';
$pgl_cooking_help_booking = $domainName.'/cooking-help-booking';
$pgl_nutri_diet_booking   = $domainName.'/nutritionist-dietician-booking';

$pgl_booking_confirmation = $domainName.'/booking-confirmation';

$pgl_booking_success      = $domainName.'/booking-success.php';
$pgl_booking_cancel       = $domainName.'/booking-cancel.php';

$pgl_book_event           = $domainName.'/event-booking';
$pgl_book_chef            = $domainName.'/chef-booking';

$pgl_request_form         = $domainName.'/customer-enquiry';

$pgl_blog_listing         = $domainName.'/blog';
$pgl_blog_details         = $domainName.'/article';

if(isset($_SESSION['pf-customerDetails'])) {
    $customerIDSess           = $_SESSION['pf-customerDetails']['customerID'];
    $customerUsernameSess     = $_SESSION['pf-customerDetails']['customerUsername'];
    $customerTitleSess        = $_SESSION['pf-customerDetails']['customerTitle'];
    $customerFirstNameSess    = $_SESSION['pf-customerDetails']['customerFirstName'];
    $customerLastNameSess     = $_SESSION['pf-customerDetails']['customerLastName'];
    $customerPhoneSess        = $_SESSION['pf-customerDetails']['customerPhone'];
    $customerEmailSess        = $_SESSION['pf-customerDetails']['customerEmail'];
    $customerAltEmailSess     = $_SESSION['pf-customerDetails']['customerAltEmail'];
    $customerCreatedDateSess  = $_SESSION['pf-customerDetails']['customerCreatedDate'];
    $customerCitySess      = $_SESSION['pf-customerDetails']['customerCity'];
     $customerCountrySess      = $_SESSION['pf-customerDetails']['customerCountry'];
    $customerReferralCodeSess = $_SESSION['pf-customerDetails']['customerReferralCode'];

    $customerProfilePic       = $_SESSION['pf-customerDetails']['customerProfilePic'];
    if($customerProfilePic != "") {
        $custImageArr  = json_decode($customerProfilePic, TRUE);
    }
    if($custImageArr[1] == "") {
        $custImageArr[1] = 'no-image-placeholder.png';
    }
    $customerProfilePicSess   = $custImageArr[1];

    if($customerCountrySess > 0) {
        $countrySqlSess = $mysqli->query("SELECT * FROM sm_country WHERE countryID=$customerCountrySess");
        $countryRowSess = mysqli_fetch_array($countrySqlSess);
        $countryNameSess = $countryRowSess['countryName'];
    }
    if($customerCountrySess == 0) { $countryNameSess = "N/A"; }
        $customerCreatedDateSess1 = date_create($customerCreatedDateSess); 
        $customerCreatedDateShow  = date_format($customerCreatedDateSess1, 'M Y');
}
if(!isset($_SESSION['pf-customerDetails'])) {
    $customerIDSess = $customerTitleSess = $customerFirstNameSess = $customerLastNameSess =  $customerEmailSess = '';
}

    $offertextTitleArr =  $offertextLinkArr =  $offertextDetailsArr =  $offertextImageArr = array();
    $l = 1;
    $linkSql = $mysqli->query("SELECT * FROM offer_text");
    While($linkRow = mysqli_fetch_array($linkSql)) {
        $offertextID                       = $linkRow['offertextID'];
        $offertextTitleArr[$offertextID]   = $linkRow['offertextTitle'];
        $offertextLinkArr[$offertextID]    = $linkRow['offertextLink'];
        $offertextDetailsArr[$offertextID] = $linkRow['offertextDetails'];
        $offertextImageArr[$offertextID]   = $linkRow['offertextImage'];
        $l++;
    }


function clean($string) {
   $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.
   $string = preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
   return preg_replace('/-+/', '-', $string); // Replaces multiple hyphens with single one.
}

$currentFileName = basename($_SERVER['SCRIPT_FILENAME']);


// Function to encrypt data
function encryptData($data, $key) {
    $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
    $encrypted = openssl_encrypt($data, 'aes-256-cbc', $key, 0, $iv);
    return base64_encode($encrypted . '::' . $iv);
}

// Function to decrypt data
function decryptData($data, $key) {
    list($encryptedData, $iv) = explode('::', base64_decode($data), 2);
    return openssl_decrypt($encryptedData, 'aes-256-cbc', $key, 0, $iv);
}

if (!function_exists('pf_log_matcher')) {
    function pf_log_matcher($message) {
        global $matcherLogFile;

        $logLine = sprintf("[%s] %s\n", date('Y-m-d H:i:s'), $message);
        error_log($logLine, 3, $matcherLogFile);
    }
}

if (!function_exists('pf_call_chef_matcher')) {
    function pf_call_chef_matcher(array $payload) {
        global $chefMatcherEndpoint, $chefMatcherTimeoutSeconds;

        $startedAt = microtime(true);
        $jsonPayload = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($jsonPayload === false) {
            return [
                'ok' => false,
                'status_code' => null,
                'error' => 'Unable to encode matcher payload',
                'elapsed_ms' => (int) round((microtime(true) - $startedAt) * 1000),
            ];
        }

        $responseBody = false;
        $statusCode = null;
        $transportError = '';

        if (function_exists('curl_init')) {
            $ch = curl_init($chefMatcherEndpoint);
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'Accept: application/json',
                ],
                CURLOPT_POSTFIELDS => $jsonPayload,
                CURLOPT_CONNECTTIMEOUT => min(2, $chefMatcherTimeoutSeconds),
                CURLOPT_TIMEOUT => $chefMatcherTimeoutSeconds,
            ]);

            $responseBody = curl_exec($ch);
            if ($responseBody === false) {
                $transportError = curl_error($ch);
            }

            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            if ($httpCode > 0) {
                $statusCode = (int) $httpCode;
            }

            curl_close($ch);
        } else {
            $context = stream_context_create([
                'http' => [
                    'method' => 'POST',
                    'header' => "Content-Type: application/json\r\nAccept: application/json\r\n",
                    'content' => $jsonPayload,
                    'timeout' => $chefMatcherTimeoutSeconds,
                    'ignore_errors' => true,
                ],
            ]);

            $responseBody = @file_get_contents($chefMatcherEndpoint, false, $context);
            if ($responseBody === false) {
                $lastError = error_get_last();
                $transportError = $lastError['message'] ?? 'Unknown HTTP transport error';
            }

            if (!empty($http_response_header[0]) && preg_match('#HTTP/\S+\s+(\d{3})#', $http_response_header[0], $matches)) {
                $statusCode = (int) $matches[1];
            }
        }

        if ($responseBody === false) {
            return [
                'ok' => false,
                'status_code' => $statusCode,
                'error' => $transportError ?: 'No response from matcher',
                'elapsed_ms' => (int) round((microtime(true) - $startedAt) * 1000),
            ];
        }

        $decoded = json_decode($responseBody, true);
        if (!is_array($decoded)) {
            return [
                'ok' => false,
                'status_code' => $statusCode,
                'error' => 'Matcher returned invalid JSON',
                'elapsed_ms' => (int) round((microtime(true) - $startedAt) * 1000),
                'body' => $responseBody,
            ];
        }

        if ($statusCode !== 200) {
            return [
                'ok' => false,
                'status_code' => $statusCode,
                'error' => $decoded['error'] ?? 'Matcher returned a non-200 response',
                'elapsed_ms' => (int) round((microtime(true) - $startedAt) * 1000),
                'data' => $decoded,
            ];
        }

        return [
            'ok' => true,
            'status_code' => $statusCode,
            'elapsed_ms' => (int) round((microtime(true) - $startedAt) * 1000),
            'data' => $decoded,
        ];
    }
}

// Function to get user OS & device browser details
$user_agent             = $_SERVER['HTTP_USER_AGENT'];
function getOS() { 
    global $user_agent;
    $os_platform  = "Unknown OS Platform";
    $os_array     = array(
                          '/windows nt 10/i'      =>  'Windows 10',
                          '/windows nt 6.3/i'     =>  'Windows 8.1',
                          '/windows nt 6.2/i'     =>  'Windows 8',
                          '/windows nt 6.1/i'     =>  'Windows 7',
                          '/windows nt 6.0/i'     =>  'Windows Vista',
                          '/windows nt 5.2/i'     =>  'Windows Server 2003/XP x64',
                          '/windows nt 5.1/i'     =>  'Windows XP',
                          '/windows xp/i'         =>  'Windows XP',
                          '/windows nt 5.0/i'     =>  'Windows 2000',
                          '/windows me/i'         =>  'Windows ME',
                          '/win98/i'              =>  'Windows 98',
                          '/win95/i'              =>  'Windows 95',
                          '/win16/i'              =>  'Windows 3.11',
                          '/macintosh|mac os x/i' =>  'Mac OS X',
                          '/mac_powerpc/i'        =>  'Mac OS 9',
                          '/linux/i'              =>  'Linux',
                          '/ubuntu/i'             =>  'Ubuntu',
                          '/iphone/i'             =>  'iPhone',
                          '/ipod/i'               =>  'iPod',
                          '/ipad/i'               =>  'iPad',
                          '/android/i'            =>  'Android',
                          '/blackberry/i'         =>  'BlackBerry',
                          '/webos/i'              =>  'Mobile'
                    );
    foreach ($os_array as $regex => $value)
        if (preg_match($regex, $user_agent))
            $os_platform = $value;
    return $os_platform;
}
function getBrowser() {
    global $user_agent;
    $browser        = "Unknown Browser";
    $browser_array = array(
                            '/msie/i'      => 'Internet Explorer',
                            '/firefox/i'   => 'Firefox',
                            '/safari/i'    => 'Safari',
                            '/chrome/i'    => 'Chrome',
                            '/edge/i'      => 'Edge',
                            '/opera/i'     => 'Opera',
                            '/netscape/i'  => 'Netscape',
                            '/maxthon/i'   => 'Maxthon',
                            '/konqueror/i' => 'Konqueror',
                            '/mobile/i'    => 'Handheld Browser'
                     );
    foreach ($browser_array as $regex => $value)
        if (preg_match($regex, $user_agent))
            $browser = $value;
    return $browser;
}

include('include-history.php'); 
?>
