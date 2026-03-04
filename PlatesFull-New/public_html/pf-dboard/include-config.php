<?php

function pf_is_json_request() {
  return (
    isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false
  ) || (
    isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false
  );
}

ob_start(); 
session_start();   
ini_set('display_errors', TRUE);
ini_set('error_reporting', E_ALL & ~E_NOTICE & ~E_WARNING & ~E_STRICT & ~E_DEPRECATED);
date_default_timezone_set('America/Monterrey');
ini_set("session.gc_maxlifetime", 300);

 if (session_status() === PHP_SESSION_NONE) session_start();
    
    /* ... your existing DB connection $mysqli and config variables here ... */
    
    // ---------------------------------------------------
    // AUTHORIZATION GUARD (Admin vs Chef)
    // ---------------------------------------------------
    $cfname = basename($_SERVER['PHP_SELF']);
    
    // pages naming convention
   $isAdminPage = (
    strpos($cfname, 'adm-') === 0 ||
    strpos($cfname, 'sm-')  === 0
);

    $isChefPage  = (strpos($cfname, 'cg-') === 0);
    
    // logged in?
    $isLoggedIn = !empty($_SESSION['pfd-details']['userID']);
    
    // detect role safely
    $roleType = $_SESSION['pfd-details']['roleType'] ?? '';     // preferred
    $roleID   = (int)($_SESSION['pfd-details']['roleID'] ?? 0);
    $roleName = $_SESSION['pfd-details']['roleName'] ?? null;   // admin has 1, chef has text
    
    // Backward compatibility (if roleType not set yet):
    if ($roleType === '') {
      // Chef roleID is 999 in your system
      if ($roleID === 999) {
        $roleType = 'chef';
      }
    
      // You said admin roleName value is 1
      // (this is unusual but we handle it)
      if ((string)$roleName === '1') {
        $roleType = 'admin';
      }
    }
    
    // require login for protected areas
    if (($isAdminPage || $isChefPage) && !$isLoggedIn) {
      header("Location: index.php?msg=login");
      exit;
    }
    
    // admin pages -> only admin
    if ($isAdminPage && $roleType !== 'admin') {
      // if chef tries to access admin, bounce them
      header("Location: cg-profile.php?msg=unauthorized");
      exit;
    }
    
    // chef pages -> only chef
    if ($isChefPage && $roleType !== 'chef') {
      // if admin tries to access chef pages, bounce them
      header("Location: adm-dashboard.php?msg=unauthorized");
      exit;
    }
    

 
 
 
 
$mysqli = new mysqli('localhost', 'uat3platesfull_dbun_u3pf_user', '5)qQm2=^.6vvHSR(', 'uat3platesfull_dbn_uat3_website');
if ($mysqli->connect_error) {
    die('Error : (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
} 

if(!isset($_SESSION['pfd-details'])) {
  if (pf_is_json_request()) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(["error" => "Unauthorized"]);
    exit;
  } else {
    echo "<script>document.location.href='index.php';</script>";
    exit;
  }
}
$domainName          = "https://uat2.platesfull.com";
$urlRewriteSiteLink  = $domainName; 
$urlDashboardLink    = $urlRewriteSiteLink. "/pf-dboard";  
$pgl_chef_register   = $domainName.'/chef-register';
$urlCGLoginLink      = $urlDashboardLink.'/cg-login.php';
$chefDocumentsFolder = '../chef-documents/';
$customerDocumentsFolder = '../customer-documents/';
$orderImagesFolder   = '../order-images/';
$dishDocumentsFolder = '../dish-images/';
$cmsImagesFolder     = '../cms-images/';
$noImagesFolder     = '../no-images/';
$bannerImagesFolder  = '../banner-images/';
$dietIconFolder = '../dietary-attributes/';
$pgl_chef_profile    = $domainName.'/profile';
$pgl_payment_link    = $domainName.'/booking-payment.php';
$pgl_feedback_link    = $domainName.'/user-ratings-review';
$pgl_user_reviews         = $domainName.'/user-review';

// OpenAI (server-side only)
//$OPENAI_API_KEY = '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';  // keep private, never send to browser

$infoPFMailID = 'info@platesfull.com'; //'info@platesfull.com'; //for cc & PF mails
define('MCFROMID', "webmaster@platesfull.com");

$cfname = basename($_SERVER['SCRIPT_NAME']); //cfname - current file name

define('LOGO', "../assets/img/logo/logo-rounded.png");
define('FAVICON', "../assets/img/logo/favicon.png");
define('TITLE', "Platesfull");

     function stringclean($str) { 
          $str = trim($str);
           $str = str_replace('"','\"',$str);
          $str = str_replace("'","\'",$str);
          $str = strip_tags($str);
          $str = str_replace("<","",$str);
          $str = str_replace(">","",$str);
          return $str; //replace(/<[^>]*>/g, '');
    }

?>