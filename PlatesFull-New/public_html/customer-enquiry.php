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

if(isset($_POST['submit'])) {  
       // echo "<pre>"; print_r($_POST); exit;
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

        $enquiryType    = trim($_REQUEST['enquiryType']); 
        $enquiryChoice    = trim($_REQUEST['enquiryChoice']); 

        $enquiryEventDate    = trim($_REQUEST['enquiryEventDate']); 
        $enquiryEventDate    = str_replace('"','\"',$enquiryEventDate); 
        $enquiryEventDate    = str_replace("'","\'",$enquiryEventDate);
        $enquiryEventDate    = str_replace(",","\,",$enquiryEventDate);

        $enquiryPostalCode    = trim($_REQUEST['enquiryPostalCode']); 
        $enquiryPostalCode    = trim($_REQUEST['enquiryPostalCode']); 
        $enquiryPostalCode    = str_replace('"','\"',$enquiryPostalCode);
        $enquiryPostalCode    = str_replace("'","\'",$enquiryPostalCode);
        $enquiryPostalCode    = str_replace(",","\,",$enquiryPostalCode); 


        $enquiryCity = trim($_REQUEST['enquiryCity']); 
        $enquiryCity = str_replace('"','\"',$enquiryCity);
        $enquiryCity = str_replace("'","\'",$enquiryCity);
        $enquiryCity = str_replace(",","\,",$enquiryCity);

       
        if(isset($_POST['cuisinetype']) && is_array($_POST['cuisinetype'])) {
            // Trim each selected value
            $selectedCuisines = array_map('trim', $_POST['cuisinetype']);
            
            // Convert array to comma-separated string
            $cuisinetype = implode(', ', $selectedCuisines);
            
            echo $cuisinetype;
        }
      
        
        $enquiryGuests   = trim($_REQUEST['enquiryGuests']); 
        $enquiryGuests   = str_replace('"','\"',$enquiryGuests);
        $enquiryGuests   = str_replace("'","\'",$enquiryGuests);
        $enquiryGuests   = str_replace(",","\,",$enquiryGuests);

        $enquiryBudget   = trim($_REQUEST['enquiryBudget']); 
        $enquiryBudget   = str_replace('"','\"',$enquiryBudget);
        $enquiryBudget   = str_replace("'","\'",$enquiryBudget);
        $enquiryBudget   = str_replace(",","\,",$enquiryBudget);

        $enquiryDetails  = trim($_REQUEST['enquiryDetails']); 
        $enquiryDetails  = str_replace('"','\"',$enquiryDetails);
        $enquiryDetails  = str_replace("'","\'",$enquiryDetails);
        $enquiryDetails  = str_replace(",","",$enquiryDetails);

        // Validate : if any field contains URL/script
         
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryFullname, $fname);
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryEmail, $email);
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryPhone, $phone);
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryEventDate, $edate);
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryCity, $city);
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryPostalCode, $pincode);
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryGuests, $guests);
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryBudget, $budget);
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryDetails, $details);

         if( count($fname[0]) != 0 || count($email[0]) != 0 || count($phone[0]) != 0 || count($edate[0]) != 0 || count($city[0]) != 0  || count($pincode[0]) != 0 || count($guests[0]) != 0 || count($budget[0]) != 0 || count($details[0]) != 0) {
            header("Location: ".$pgl_request_form."/failed"); exit;  //echo 0; exit;
        }

        // 1. Validate Event Date is not in the past
        $eventTimestamp = strtotime($enquiryEventDate);
        $todayTimestamp = strtotime(date('Y-m-d'));
        if ($eventTimestamp === false || $eventTimestamp < $todayTimestamp) {
            header("Location: ".$pgl_request_form."/failed");
            exit;
        }

        // 2. Budget should be numeric and less than 10000
        if (!is_numeric($enquiryBudget) || floatval($enquiryBudget) >= 10000) {
            header("Location: ".$pgl_request_form."/failed");
            exit;
        }

        // 3. Guests should be numeric and less than 200
        if (!is_numeric($enquiryGuests) || intval($enquiryGuests) >= 200) {
            header("Location: ".$pgl_request_form."/failed");
            exit;
        }

        // 4. Phone number must be exactly 10 digits
        $cleanPhone = preg_replace('/\D/', '', $enquiryPhone); // Remove non-digit characters
        if (strlen($cleanPhone) !== 10) {
            header("Location: ".$pgl_request_form."/failed");
            exit;
        }


        $enquiryActive = 'Active';
        // $enquiryCretedDate  = date('Y-m-d h:i:s');
        $enquiryModifiedDate = date('Y-m-d h:i:s');
        $enquiryStatus = $enquiryFlag = 1;
        $dietary = '';
        
        if( count($fname[0]) == 0 && count($email[0]) == 0 && count($phone[0]) == 0 && count($guests[0]) == 0 && count($budget[0]) == 0 && count($details[0]) == 0) {
        
          $enquirySql = $mysqli->query("INSERT INTO enquiry_request (enquiryFullname, enquiryEmail, enquiryPhone, enquiryType, enquiryChoice, enquiryEventDate, enquiryPostalCode, enquiryGuests, enquiryBudget, enquiryDetails, enquiryActive, enquiryAddedBy, enquiryModifiedDate, enquiryStatus, enquiryFlag) VALUES ('$enquiryFullname', '$enquiryEmail', '$enquiryPhone', '$enquiryType', '$enquiryChoice', '$enquiryEventDate' , '$enquiryPostalCode' , '$enquiryGuests', '$enquiryBudget', '$enquiryDetails', '$enquiryActive', '0' , '$enquiryModifiedDate', '$enquiryStatus', '$enquiryFlag')");
        }

        if($enquirySql == true) {
            require_once('mailchimp/vendor/autoload.php');
            include('mc-new-enquiry-platesfull.php'); 
            include('mc-thanks-for-the-enquiry-platesfull.php'); 
            $formSubmittedSuccessfully = true;
            header("Location: ".$pgl_request_form."/success"); exit;

        }


}

if (isset($_POST['submit_enquiry'])) {

    /* ===============================
       BASIC SECURITY CHECKS
    =============================== */

    // CSRF protection
   if (
    empty($_POST['csrf_token']) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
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

    // Honeypot (bots fill this)
    if (!empty($_POST['website'])) {
        exit;
    }

    // Rate limit: 1 submission per 30 seconds
    if (isset($_SESSION['last_enquiry_time']) && time() - $_SESSION['last_enquiry_time'] < 30) {
        exit;
    }
    $_SESSION['last_enquiry_time'] = time();
    
    
    

    /* ===============================
       SANITIZE & VALIDATE INPUT
    =============================== */

    $enquiryFullname   = trim($_POST['name'] ?? '');
    $enquiryEmail      = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $enquiryPhone      = preg_replace('/\D/', '', $_POST['phone'] ?? '');
    $enquiryType       = trim($_POST['service_type'] ?? '');
    $enquiryChoice     = trim($_POST['occasion'] ?? '');
    $enquiryEventDate  = $_POST['event_date'] ?? '';
    $enquiryPostalCode = preg_replace('/[^0-9]/', '', $_POST['postal_code'] ?? '');
    $enquiryGuests     = $_POST['guests'] ?? '';
   $enquiryMealTime = trim($_POST['meal_time'] ?? '');

    $enquiryDetails    = trim($_POST['description'] ?? '');

    $cuisinetype = isset($_POST['cuisine']) ? implode(', ', array_map('strip_tags', $_POST['cuisine'])) : '';
    $dietary     = isset($_POST['dietaryrestrictions']) ? implode(', ', array_map('strip_tags', $_POST['dietaryrestrictions'])) : '';

    // Required fields
   if (
    empty($enquiryFullname) ||
    empty($enquiryEmail) ||
    empty($enquiryEventDate) ||
    ($enquiryPhone !== '' && strlen($enquiryPhone) !== 10)
) {
    exit;
}

$allowedMealTimes = ['Brunch', 'Lunch', 'Dinner'];

if (!in_array($enquiryMealTime, $allowedMealTimes, true)) {
    exit;
}


    // Date must be valid & future
    $eventTimestamp = strtotime($enquiryEventDate);
    if ($eventTimestamp === false || $eventTimestamp < strtotime('today')) {
        exit;
    }

    // Guests whitelist
    $allowedGuests = ['2','3-5','6-10','11-20','20+'];
    if (!in_array($enquiryGuests, $allowedGuests, true)) {
        exit;
    }

    // Budget sanity
       $roleType = $_POST['role_type'] ?? '';
        $enquiryBudget = '';
        
        // PERSONAL CHEF → budget[]
        if ($roleType === 'chef') {
        
            if (isset($_POST['budget']) && is_array($_POST['budget'])) {
                $allowedBudgets = ['50-75', '75-100', '100-150', '150+'];
                $cleanBudgets = array_intersect($_POST['budget'], $allowedBudgets);
                $enquiryBudget = implode(', ', $cleanBudgets);
            }
        
            if ($enquiryBudget === '') {
                exit;
            }
        }
        
        // PARTY HELPER → helper_package
        if ($roleType === 'party_helper') {
        
            if (!empty($_POST['helper_package'])) {
                $allowedPackages = ['Essentials 120', 'Premium 180', 'Signature 300'];
        
                if (in_array($_POST['helper_package'], $allowedPackages, true)) {
                    $enquiryBudget = $_POST['helper_package'];
                }
            }
        
            if ($enquiryBudget === '') {
                exit;
            }
        }


    /* ===============================
       DATABASE INSERT
    =============================== */

    $stmt = $mysqli->prepare("
        INSERT INTO enquiry_request
        (
            enquiryFullname, enquiryEmail, enquiryPhone,
            enquiryType, enquiryChoice, enquiryEventDate,
            enquiryPostalCode, enquiryGuests, enquiryBudget,
            enquiryDetails, enquiryActive, enquiryStatus,
            enquiryFlag, enquiryCuisine, enquiryDietary, enquiryAddedBy, enquiryRoleType, enquiryMealTime
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $enquiryActive = 1;
    $enquiryStatus = 1;
    $enquiryFlag   = 1;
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
        
        $successLog = sprintf(
                    "[%s] CSRF_OK | IP=%s | session_id=%s\n",
                    date('Y-m-d H:i:s'),
                    $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN',
                    session_id()
                );
                
                error_log($successLog, 3, __DIR__ . '/logs/csrf.log');

        require_once('mailchimp/vendor/autoload.php');
        include('mc-new-enquiry-platesfull.php');
        include('mc-thanks-for-the-enquiry-platesfull.php');
        $formSubmittedSuccessfully = true;
        header("Location: ".$domainName."/thank-you.php");
        exit;

    }

    $stmt->close();
}


?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <script>
        function gtag_report_conversion(url) { var callback = function () { if (typeof(url) != 'undefined') { window.location = url; } }; gtag('event', 'conversion', { 'send_to': 'AW-11520184239/ACjXCP2y2qYaEK-foPUq', 'event_callback': callback }); return false; }
    </script>
    
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Enquiry | Request a Chef | Platesfull</title>
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo FAVICON; ?>">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css?v=1.51">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/checkbox.css">
    
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container--default .select2-selection--single { line-height: 48px; border: none; transition: 0.5s ease; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { display: none; }
        .select2-container--default .select2-selection--single .select2-selection__rendered { color: var(--col-text); }
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable { background-color: var(--col-text); color: white; }
    </style>
    
   <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FoodEstablishment",
  "name": "Platesfull",
  "url": "https://uat2.platesfull.com/customer-enquiry",
  "headline": "Submit your inquiry to get a free quote for a personal chef",
  "datePublished": "2025-01-24",
  "dateModified": "2026-02-02",
  "description": "Platesfull offers premium private chef and personal chef services, curated multi-course menus, and personalized dining experiences for homes, events, and small gatherings.",
  "image": "",
  "logo": "",
  "priceRange": "$$",
  "servesCuisine": [
    "American",
    "Continental",
    "Italian",
    "Mediterranean",
    "Asian",
    "Steak Menus",
    "Fusion",
    "Custom Menus"
  ],
  "sameAs": [
    "https://www.instagram.com/the.platesfull",
    "https://www.facebook.com/profile.php?id=61561139441687",
    "https://www.linkedin.com/company/platesfull/"
  ],
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+1 512 256 0732",
    "contactType": "customer support",
    "areaServed": "United States of America"
  },
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "",
    "addressLocality": "",
    "addressRegion": "",
    "postalCode": "",
    "addressCountry": "US"
  }
}
</script>

</head>

<body>

    <!--Preloader-->
    <?php include('include-preloader.php'); ?>
    <!---->

    <!-- Scroll Top -->
    <div class="scroll-top" data-target="html">
        <i class="fas fa-chevron-up"></i>
    </div>
    <!---->

    <!-- Header -->
     <?php include('include-header.php'); ?>
    <!---->

    <!-- Main -->
    <main class="main">

     
        <!---->

    </main>
    <!---->


 <!-- Pop up for User data capture -->
    

                            
              <!-- Modal -->
            <div class="modal fade" id="chefFlowModal" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-fullscreen">
                <div class="modal-content">
            
                  <!-- Header -->
                  <div class="modal-header justify-content-between">
                    <img src="/assets/img/logo/logo-rounded.png" alt="Platesfull"
                         style="cursor:pointer; max-width:6rem;"
                         onclick="location.href='<?php echo $domainName; ?>';">
            
                    <div class="small text-muted d-none d-md-block">
                      ✔ Response within minutes &nbsp; ✔ No commitment
                    </div>
            
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
            
                  <!-- Body -->
                  <div class="modal-body p-0">
                    <div class="row h-100">
                      <div class="col-12 d-flex justify-content-center">
                        <div class="form-container w-100 px-3 py-4" style="max-width: 400px;">
                          
                          <!-- Form -->
                          <form id="multiStepForm" method="POST" onsubmit="return validation();">
                              <input type="hidden" name="csrf_token"
       value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                <input type="text" name="website" value="" style="display:none">

            
                            <!-- Progress -->
                            <div class="text-center small text-muted mb-4">
                              Step <span id="stepCount">1</span> of 11
                            </div>
            
                            <!-- Step 1 -->
                            <div class="step active" data-step="1">
                              <h4>What are you planning?</h4>
                              <label class="option-card"><input type="radio" name="service_type" value="Single Service" required> <span>Single Service</span></label>
                              <label class="option-card"><input type="radio" name="service_type" value="Multiple Service"> <span>Multiple Services</span></label>
                            </div>
            
                            <!-- Step 2 -->
                            <div class="step" data-step="2">
                              <h4>What’s the occasion?</h4>
                              <div class="row g-3 mt-2">
                                <div class="col-6">
                                  <label class="option-card d-flex align-items-center p-2">
                                    <input type="radio" name="occasion" value="Birthday" class="me-2">
                                    <span>Birthday</span>
                                  </label>
                                </div>
                                <div class="col-6">
                                  <label class="option-card d-flex align-items-center p-2">
                                    <input type="radio" name="occasion" value="Bachelorette" class="me-2">
                                    <span>Bachelorette Party</span>
                                  </label>
                                </div>
                                <div class="col-6">
                                  <label class="option-card d-flex align-items-center p-2">
                                    <input type="radio" name="occasion" value="Friends" class="me-2">
                                    <span>Friends Gathering</span>
                                  </label>
                                </div>
                                <div class="col-6">
                                  <label class="option-card d-flex align-items-center p-2">
                                    <input type="radio" name="occasion" value="Romantic" class="me-2">
                                    <span>Romantic Dinner</span>
                                  </label>
                                </div>
                                <div class="col-6">
                                  <label class="option-card d-flex align-items-center p-2">
                                    <input type="radio" name="occasion" value="Corporate" class="me-2">
                                    <span>Corporate</span>
                                  </label>
                                </div>
                                <div class="col-6">
                                  <label class="option-card d-flex align-items-center p-2">
                                    <input type="radio" name="occasion" value="Family" class="me-2">
                                    <span>Family Reunion</span>
                                  </label>
                                </div>
                                <div class="col-6">
                                  <label class="option-card d-flex align-items-center p-2">
                                    <input type="radio" name="occasion" value="Other" class="me-2">
                                    <span>Other</span>
                                  </label>
                                </div>
                              </div>
                            </div>
            
                            <!-- Step 3 -->
                            <div class="step" data-step="3">
                              <h4>Where will the event happen?</h4>
                              <input type="text" id="postalCode" name="postal_code" class="form-control text-center" placeholder="Enter 5-digit postal code" autocomplete="postal-code" inputmode="numeric" required>
                              <small id="postalWarning" class="text-warning d-none mt-2">
                                We do not support this postal code yet, but we’ll check if we can get a chef for you.
                              </small>
                            </div>
            
                            <!-- Step 4 -->
                              <div class="step" data-step="4">
                                <h4>What are you looking for?</h4>
                                <label class="option-card">
                                  <input type="radio" name="role_type" value="chef" required>
                                  <span>Personal Chef</span>
                                </label>
                                <label class="option-card">
                                  <input type="radio" name="role_type" value="party_helper">
                                  <span>Party Helper</span>
                                </label>
                              </div>
                            <!-- STEP 5 -->
                            <div class="step" data-step="5">
                              <h4>For how many guests?</h4>
                          
                              <label class="guest-option">
                                <input type="radio" name="guests" value="2" required>
                                <span class="chef-only">2 guests ($130+)</span>
                                <span class="helper-only d-none">2 guests</span>
                              </label>
                          
                              <label class="guest-option">
                                <input type="radio" name="guests" value="3-5">
                                <span class="chef-only">3–5 guests ($115+)</span>
                                <span class="helper-only d-none">3–5 guests</span>
                              </label>
                              
                              <label class="guest-option">
                                <input type="radio" name="guests" value="6-10">
                                <span class="chef-only">6-10 guests ($100+)</span>
                                <span class="helper-only d-none">6-10 guests</span>
                              </label>
                              <label class="guest-option">
                                <input type="radio" name="guests" value="11-20">
                                <span class="chef-only">11-20 guests ($90+)</span>
                                <span class="helper-only d-none">11-20 guests</span>
                              </label>
                              <label class="guest-option">
                                <input type="radio" name="guests" value="20+">
                                <span class="chef-only">20+ guests ($80+)</span>
                                <span class="helper-only d-none">20+ guests</span>
                              </label>
                              </div>
            
                            <!-- Step 6 -->
                            <div class="step" data-step="6">
                              <h4>Meal timing</h4>
                            
                              <label class="option-card"><input type="radio" name="meal_time" value="Brunch"> Brunch</label>
                              <label class="option-card"><input type="radio" name="meal_time" value="Lunch"> Lunch</label>
                              <label class="option-card"><input type="radio" name="meal_time" value="Dinner"> Dinner</label>
                            </div>
            
                            <!-- Step 7 -->
                            <div class="step" data-step="7">
                              <h4>What are you craving for?</h4>
                              <div class="row g-3 mt-2">
                                <div class="col-6"><label class="option-card"><input type="checkbox" name="cuisine[]" value="Italian"> Italian</label></div>
                                <div class="col-6"><label class="option-card"><input type="checkbox" name="cuisine[]" value="Mediterranean"> Mediterranean</label></div>
                                <div class="col-6"><label class="option-card"><input type="checkbox" name="cuisine[]" value="Asian"> Asian</label></div>
                                <div class="col-6"><label class="option-card"><input type="checkbox" name="cuisine[]" value="American"> American</label></div>
                                <div class="col-6"><label class="option-card"><input type="checkbox" name="cuisine[]" value="French"> French</label></div>
                                <div class="col-6"><label class="option-card"><input type="checkbox" name="cuisine[]" value="Japanese"> Japanese</label></div>
                                <div class="col-6"><label class="option-card"><input type="checkbox" name="cuisine[]" value="Other"> Other</label></div>
                              </div>
                            </div>
            
                            <!-- Step 8 -->
                            <div class="step" data-step="8">
                              <h4>When?</h4>
                              <div class="date-field">
                                  <label class="date-label" for="datePicker">Select a date</label>
                                  <input
                                    id="datePicker"
                                    name="event_date"
                                    type="text"
                                    class="form-control"
                                    readonly
                                    required
                                  />
                                </div>

                            </div>
            
                            <!-- Step 9 -->
                            <div class="step" data-step="9">
                              <h4>Any dietary restrictions?</h4>
                              <div class="row g-3 mt-2">
                                <div class="col-6"><label class="dietary-option"><input type="checkbox" name="dietaryrestrictions[]" value="Gluten-Free"> Gluten-Free</label></div>
                                <div class="col-6"><label class="dietary-option"><input type="checkbox" name="dietaryrestrictions[]" value="Vegan"> Vegan</label></div>
                                <div class="col-6"><label class="dietary-option"><input type="checkbox" name="dietaryrestrictions[]" value="Vegetarian"> Vegetarian</label></div>
                                <div class="col-6"><label class="dietary-option"><input type="checkbox" name="dietaryrestrictions[]" value="Kosher"> Kosher</label></div>
                                <div class="col-6"><label class="dietary-option"><input type="checkbox" name="dietaryrestrictions[]" value="Halal"> Halal</label></div>
                                <div class="col-6"><label class="dietary-option"><input type="checkbox" name="dietaryrestrictions[]" value="No Restrictions"> No Restrictions</label></div>
                              </div>
                            </div>
                   
                             <!-- STEP 10 -->
                                <div class="step" data-step="10">
                                   <h4>Choose your package</small></h4>
                              
                                  <!-- Party Helper -->
                                  <div class="party-helper-pricing d-none">
                                    <label class="option-card">
                                      <input type="radio" name="helper_package" value="Essentials 120">
                                      <span>Essentials – $120+</span>
                                    </label>
                                    <label class="option-card">
                                      <input type="radio" name="helper_package" value="Premium 180">
                                      <span>Premium – $180+</span>
                                    </label>
                                    <label class="option-card">
                                      <input type="radio" name="helper_package" value="Signature 300">
                                      <span>Signature – $300+</span>
                                    </label>
                                  </div>
                              
                                  <!-- Chef -->
                                  <div class="chef-budget d-none">
                                      <label class="option-card">
                                      <input type="checkbox" name="budget[]" value="50-75">
                                      <span>$50 – $75 per person</span>
                                    </label>
                                    
                                    <label class="option-card">
                                      <input type="checkbox" name="budget[]" value="75-100">
                                      <span>$75 – $100 per person</span>
                                    </label>
                                    <label class="option-card">
                                      <input type="checkbox" name="budget[]" value="100-150">
                                      <span>$100 – $150 per person</span>
                                    </label>
                                     <label class="option-card">
                                      <input type="checkbox" name="budget[]" value="150+">
                                      <span>$150+ per person</span>
                                    </label>
                                  </div>
                                </div>
                            

                            <!-- Step 11 -->
                            <div class="step" data-step="11">
                              <h4>Tell us more</h4>
                              <input type="text" name="name" class="form-control modern-input mb-2" placeholder="Full Name" required>
                              <input type="email" name="email" class="form-control modern-input mb-2" placeholder="Email" required>
                              <input type="tel" name="phone" class="form-control modern-input mb-2" placeholder="Phone (10 digits)" pattern="[0-9]{10}" maxlength="10" inputmode="numeric">

                              <textarea name="description" class="form-control modern-input" placeholder="Describe your event..." required></textarea>
                              <div class="form-input">
                                <div class="single-input">
                                  <div class="g-recaptcha" 
                                       id="g-recaptcha" 
                                       data-sitekey="<?php echo SITE_KEY; ?>" 
                                       data-callback="onCaptchaCompleted"
                                       data-expired-callback="onCaptchaExpired">
                                  </div>
                                </div>
                                <span style='color:var(--col-secondary);' id="errMsg"></span>
                              </div>
                            </div>

            
                            <!-- Footer -->
                            <div class="form-footer d-flex justify-content-between align-items-center p-3 border-top bg-white">
                              <span class="prev-btn d-flex align-items-center" style="cursor:pointer; color: black;">
                                <i class="bi bi-arrow-left me-1"></i><strong> Previous Step</strong>
                              </span>
                              <div>
                                <button type="button" class="btn btn-primary next-btn" disabled>Continue</button>
                                <button type="submit" name="submit_enquiry" class="btn btn-primary submit-btn d-none">Send</button>
                                

                              </div>
                            </div>
            
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>


   

    
    
    <!-- Footer -->
    <?php include('include-footer.php'); ?>
    <!---->

    <!-- Script -->
    <script src="<?php echo $domainName; ?>/js/jquery-3.6.0.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <script src='https://www.google.com/recaptcha/api.js'></script>
    
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
 
   
    <!-- Chat -->
    <?php include('include-chat.php'); ?>
    <!---->
    
     <script>
  window.addEventListener('load', function () {
    if (window.location.href.includes('/customer-enquiry/success')) {
      gtag('event', 'conversion', {
        send_to: 'AW-11520184239/ACjXCP2y2qYaEK-foPUq',
      })
    }
  })
</script>


   <script type="text/javascript">
  function validation() {
    
    var googleResponse = document.getElementById('g-recaptcha-response').value;
    if (!googleResponse || googleResponse == '' || empty(googleResponse)) {
        document.getElementById('errMsg').innerHTML = 'Please Check Captcha...!';
        return false;
    } else if (googleResponse != '' || !empty(googleResponse)) {
        document.getElementById('errMsg').innerHTML = '';
    }
    


    return true; // All validations passed
  }
</script>
    
  <script>
  
 


document.addEventListener("DOMContentLoaded", function () {
  let currentStep = 1;
  const steps = document.querySelectorAll("#multiStepForm .step");
  const nextBtn = document.querySelector(".next-btn");
  const prevBtn = document.querySelector(".prev-btn");
  const submitBtn = document.querySelector(".submit-btn");
  const totalSteps = steps.length;
  const stepCount = document.getElementById("stepCount");
let budgetTouched = false;

  
  document.querySelectorAll("input[name='budget[]']").forEach(input => {
  input.addEventListener("change", () => {
    budgetTouched = true;
    updateContinueButton(9);
  });
});


  function showStep(step) {
    if (stepCount) stepCount.innerText = step;

    steps.forEach(s => s.classList.remove("active"));
    const activeStep = document.querySelector(`.step[data-step="${step}"]`);
    if (activeStep) activeStep.classList.add("active");

    prevBtn.style.visibility = step === 1 ? "hidden" : "visible";
    nextBtn.classList.toggle("d-none", step === totalSteps);
    submitBtn.classList.toggle("d-none", step !== totalSteps);

    // Attach input/change listeners for this step
    if (activeStep) {
      const inputs = activeStep.querySelectorAll("input, textarea");
      inputs.forEach(input => {
        input.addEventListener("input", () => updateContinueButton(step));
        input.addEventListener("change", () => updateContinueButton(step));
      });
    }

    // Postal code step fix
    if (step === 3 && typeof window.resetPostalInput === "function") {
      setTimeout(() => window.resetPostalInput(), 50);
    }

    // Update button state immediately
    updateContinueButton(step);
        if (step === 10) togglePricing();
  }

  showStep(currentStep);

  nextBtn.addEventListener("click", function () {
    const activeStep = document.querySelector(".step.active");
    if (!activeStep) return;

    const firstEmpty = Array.from(activeStep.querySelectorAll("[required]"))
      .find(field => !field.value.trim());

    if (firstEmpty) {
      firstEmpty.focus();
      return;
    }

    if (currentStep < totalSteps) {
      currentStep++;
      showStep(currentStep);
    }
  });

  prevBtn.addEventListener("click", function () {
    if (currentStep > 1) {
      currentStep--;
      showStep(currentStep);
    }
  });
});



// Call this function on each step input change
function updateContinueButton(step) {
  const continueBtn = document.querySelector(".next-btn");
  const stepDiv = document.querySelector(`.step[data-step="${step}"]`);
  if (!stepDiv) return;

  let isValid = false;

  // Step-specific validation
  switch(stepDiv.dataset.step) {

    // Steps 1 & 2: single select (radio or guest-option)
    case "1":   
    case "2":
      if (stepDiv.querySelector("input:checked")) isValid = true;
      break;

    // Step 3: postal code
    case "3":
      const postalInput = stepDiv.querySelector("#postalCode");
      if (postalInput && postalInput.value.trim().length === 5) {
        isValid = true;
      }
      break;

  case "4":
      if (stepDiv.querySelector("input:checked")) isValid = true;
      break;

    // Step 5: text input (e.g., event address) or radio?
    case "5":
    const guestSelected = stepDiv.querySelector("input[name='guests']:checked");
    if (guestSelected) {
        isValid = true;
    }
    break;

    // Step 6: similar to 1-4
    case "6":
      if (stepDiv.querySelector("input:checked")) isValid = true;
      break;

    // Steps 7 & 9: multi-select checkboxes
    case "7":
    case "9":
      if (stepDiv.querySelectorAll("input:checked").length > 0) isValid = true;
      break;

    // Step 8: date picker
    case "8":
      const dateInput = stepDiv.querySelector("#datePicker");
      if (dateInput && dateInput.dataset.filled === "true") isValid = true;
      break;


  
  case "10":
  // Enable continue only if at least one budget checkbox is checked
  if (stepDiv.querySelectorAll("input:checked").length > 0) isValid = true;
  break;





    // Step 11: form fields + CAPTCHA
    case "11":
          const allFilled = [...stepDiv.querySelectorAll("input[required], textarea[required]")]
                            .every(input => input.value.trim() !== "");
          
          // Ensure grecaptcha is loaded
          let recaptchaResponse = "";
          if (typeof grecaptcha !== "undefined") {
            recaptchaResponse = grecaptcha.getResponse();
          }
        
          if (!allFilled) {
            isValid = false;
            document.getElementById('errMsg').textContent = "";
          } else if (recaptchaResponse.length === 0) {
            isValid = false;
            document.getElementById('errMsg').textContent = "Please complete the CAPTCHA";
          } else {
            isValid = true;
            document.getElementById('errMsg').textContent = "";
          }
          break;


    default:
      isValid = false;
  }

  // Enable / disable button
  continueBtn.disabled = !isValid;

  if (isValid) {
    continueBtn.classList.add("btn-active");
    continueBtn.classList.remove("btn-disabled");
  } else {
    continueBtn.classList.remove("btn-active");
    continueBtn.classList.add("btn-disabled");
  }
}

  // Your existing updateContinueButton(step) function should already be defined here

 // Callback when CAPTCHA is completed
function onCaptchaCompleted() {
  updateContinueButton(11); // Re-check step 10
}

// Callback when CAPTCHA expires
function onCaptchaExpired() {
  updateContinueButton(11); // Disable next button
}

  function toggleRoleUI() {
    document.querySelectorAll(".chef-only")
      .forEach(el => el.classList.toggle("d-none", selectedRole === "party_helper"));

    document.querySelectorAll(".helper-only")
      .forEach(el => el.classList.toggle("d-none", selectedRole === "chef"));


  }

  function togglePricing() {
    document.querySelector(".party-helper-pricing")
      .classList.toggle("d-none", selectedRole !== "party_helper");

    document.querySelector(".chef-budget")
      .classList.toggle("d-none", selectedRole !== "chef");
  }

  document.querySelectorAll("input[name='role_type']").forEach(radio => {
    radio.addEventListener("change", e => {
      selectedRole = e.target.value;
      toggleRoleUI();
    });
  });
// Re-check inputs and CAPTCHA whenever user types
document.addEventListener("DOMContentLoaded", function () {
  const step10Inputs = document.querySelectorAll('.step[data-step="11"] input, .step[data-step="11"] textarea');

  step10Inputs.forEach(input => {
    input.addEventListener('input', () => updateContinueButton(11));
    input.addEventListener('change', () => updateContinueButton(11));
  });
});




// Also check when the step changes
function goToStep(stepNumber) {
  // Hide all steps
  document.querySelectorAll('.step').forEach(step => step.classList.remove('active'));
  // Show current step
  const currentStep = document.querySelector(`.step[data-step="${stepNumber}"]`);
  currentStep.classList.add('active');
  // Check inputs for new step
  //checkStepInputs();
}

// Initial check on page load
//document.addEventListener('DOMContentLoaded', checkStepInputs);



</script>
<script>
(() => {
  const postalInput = document.getElementById('postalCode');
  const warningText = document.getElementById('postalWarning');

  let validatedOnce = false;

  postalInput.addEventListener('input', () => {
    // Allow delete + typing freely
    let value = postalInput.value.replace(/\D/g, '');

    if (value.length > 5) {
      value = value.slice(0, 5);
    }

    postalInput.value = value;
    warningText.classList.add('d-none');
    validatedOnce = false;

    if (value.length === 5) {
      validatePostalCode(value);
      validatedOnce = true;
    }
  });

  function validatePostalCode(postalCode) {
    fetch('validate-postal.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'postal_code=' + encodeURIComponent(postalCode)
    })
    .then(res => res.json())
    .then(data => {
      if (!data.supported) {
        warningText.classList.remove('d-none');
      }
    })
    .catch(() => {
      warningText.classList.remove('d-none');
    });
  }

  // 🔑 THIS is the critical fix
  window.resetPostalInput = () => {
    postalInput.removeAttribute('readonly');
    postalInput.style.pointerEvents = 'auto';
    postalInput.focus();
    postalInput.setSelectionRange(
      postalInput.value.length,
      postalInput.value.length
    );
  };
})();
</script>

<!--<script>
  // Highlight selected option
  document.querySelectorAll('.guest-option input').forEach(input => {
    input.addEventListener('change', function () {
      document.querySelectorAll('.guest-option').forEach(label => label.classList.remove('selected'));
      if (this.checked) this.parentElement.classList.add('selected');
    });
  });
</script>-->

<script>

flatpickr("#datePicker", {
  dateFormat: "Y-m-d",
  minDate: new Date(Date.now() + 24 * 60 * 60 * 1000), // tomorrow
  disableMobile: true, // 🔥 IMPORTANT

  onChange: function () {
    const input = document.getElementById("datePicker");
    input.dataset.filled = "true";
    updateContinueButton(7);
  }
});




document.getElementById("multiStepForm").addEventListener("change", e => {
  const stepDiv = e.target.closest(".step");
  if (!stepDiv) return;

  const step = stepDiv.dataset.step;
  updateContinueButton(step);
});


</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const el = document.getElementById("chefFlowModal");
  if (!el || typeof bootstrap === "undefined") return;

  const modal = bootstrap.Modal.getOrCreateInstance(el, {
    backdrop: "static",   // prevents closing by clicking outside
    keyboard: false       // prevents ESC close
  });

  modal.show();
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const modalEl = document.getElementById("chefFlowModal");
  if (!modalEl) return;

  modalEl.addEventListener("hidden.bs.modal", function () {
    window.location.href = "<?php echo $domainName; ?>";
    // OR simply use:
    // window.location.href = "/";
  });
});
</script>

</body>
</html>