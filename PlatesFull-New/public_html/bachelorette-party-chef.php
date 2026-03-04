<?php
    include('include-config.php'); 
    
    $bannerFilenameArr = $bannerButtonTextArr = $bannerButtonActionArr = array();
    $bannerSql = $mysqli->query("SELECT * FROM banners");
    While($bannerRow =  mysqli_fetch_array($bannerSql)) {
      $bannerID                         = $bannerRow['bannerID'];
      $bannerFilenameArr[$bannerID]     = $bannerRow['bannerFilename'];
      $bannerButtonTextArr[$bannerID]   = $bannerRow['bannerButtonText'];
      $bannerButtonActionArr[$bannerID] = $bannerRow['bannerButtonAction'];  
    }
    $homePageBanner1 = $bannerImagesFolder.'/'.$bannerFilenameArr[1];
    $homePageBanner2 = $bannerImagesFolder.'/'.$bannerFilenameArr[2];
    $homePageBanner3 = $bannerImagesFolder.'/'.$bannerFilenameArr[3];
    $homePageBanner4 = $bannerImagesFolder.'/'.$bannerFilenameArr[7];
    $homePageBanner5 = $bannerImagesFolder.'/'.$bannerFilenameArr[8];

    $videoLinkArr = $videoTitleArr = $videoDescriptionArr = array();
    $l = 1;
    $linkSql = $mysqli->query("SELECT * FROM videos");
    While($linkRow = mysqli_fetch_array($linkSql)) {
        $videoID                 = $linkRow['videoID'];
        $videoLinkArr[$l]        = $linkRow['videoLink'];
        $videoTitleArr[$l]       = $linkRow['videoTitle'];
        $videoDescriptionArr[$l] = $linkRow['videoDescription'];
        $l++;
    }
    $homePageVideoLink1        = $videoLinkArr[5];
    $homePageVideoTitle1       = $videoTitleArr[5];
    $homePageVideoDescription1 = $videoDescriptionArr[5];

    $homePageVideoLink2        = $videoLinkArr[6];
    $homePageVideoTitle2       = $videoTitleArr[6];
    $homePageVideoDescription2 = $videoDescriptionArr[6];

    $homePageVideoLink3        = $videoLinkArr[7];
    $homePageVideoTitle3       = $videoTitleArr[7];
    $homePageVideoDescription3 = $videoDescriptionArr[7];


if (isset($_POST['submit_enquiry'])) {

    /* ===============================
       BASIC SECURITY CHECKS
    =============================== */

    // CSRF protection
    if (
        empty($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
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
if (!isset($_POST['meal_time'])) {
    error_log('Meal time is missing from POST!');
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
        require_once('mailchimp/vendor/autoload.php');
        include('mc-new-enquiry-platesfull.php');
        include('mc-thanks-for-the-enquiry-platesfull.php');
        $formSubmittedSuccessfully = true;
        header("Location: ".$domainName."/thank-you.php");
        exit;

    }

    $stmt->close();
}




// popup submit search start
if(isset($_POST['searchsubmitpopup'])){  

    if(!isset($_SESSION['searchmenu-fmlc'])){
        $_SESSION['searchmenu-fmlc']['cuisine']       = '';
        $_SESSION['searchmenu-fmlc']['cuisine_name']  = '';
        $_SESSION['searchmenu-fmlc']['category']      = '';
        $_SESSION['searchmenu-fmlc']['category_name'] = '';
        $_SESSION['searchmenu-fmlc']['city']          = '';
        $_SESSION['searchmenu-fmlc']['city_name']     = '';
        $_SESSION['searchmenu-fmlc']['pincode']       = '';
        $_SESSION['searchmenu-fmlc']['pincode_name']  = '';
        $_SESSION['searchmenu-fmlc']['budgetfrom']    = '';
        $_SESSION['searchmenu-fmlc']['budgetto']      = '';
        $_SESSION['searchmenu-fmlc']['searchkeyword'] = '';
    }

    if(isset($_POST['popuplocation']) && $_POST['popuplocation'] > 0){
        $reqEventLocation = $_POST['popuplocation'];
        $pincodeSql       = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$reqEventLocation'");
        $pincodeRow       = mysqli_fetch_array($pincodeSql); 
        $chefpincodeName  = $pincodeRow['postalcodeName'];
        $_SESSION['searchmenu-fmlc']['pincode']      = $reqEventLocation;
        $_SESSION['searchmenu-fmlc']['pincode_name'] = $chefpincodeName;
    }
    if(!isset($_POST['popuplocation']) || trim($_POST['popuplocation']) == '' || trim($_POST['popuplocation']) == 0) {
        $_SESSION['searchmenu-fmlc']['pincode']      = '';
        $_SESSION['searchmenu-fmlc']['pincode_name'] = '';
    }
   
    if(isset($_POST['popupdishcategory']) && $_POST['popupdishcategory'] > 0){
      $menuOption = trim($_POST['popupdishcategory']);
      $_SESSION['searchmenu-fmlc']['category'] =  trim($_POST['popupdishcategory']);
      if($menuOption == 1999) { $_SESSION['searchmenu-fmlc']['category_name'] =  'Party Menus'; }
      if($menuOption == 16)   { $_SESSION['searchmenu-fmlc']['category_name'] =  'Meal Prep Options'; }
    }
    if(!isset($_POST['popupdishcategory']) || $_POST['popupdishcategory'] == '' || $_POST['popupdishcategory'] == 0) {
       $_SESSION['searchmenu-fmlc']['category'] = ''; 
       $_SESSION['searchmenu-fmlc']['category_name'] = '';
    }
    // echo "<pre>"; print_r($_POST); print_r($_SESSION); exit;
     $_SESSION['searchmenu-fmlc']['new'] = 1;
    header('location: '.$find_my_local_chefs); exit;
}
// popup submitsearch ends

if(isset($_GET['city'])) {
    $citynameURL = $_GET['city']; $applied = 0;
    $cityseoSql  = $mysqli->query("SELECT * FROM website_city_seo");
    while($cityseoRow = mysqli_fetch_assoc($cityseoSql)) {
        $cityseoCityID = $cityseoRow['cityseoCityID'];
        $cityName      = '';
        $cityResult    = $mysqli->query("SELECT * FROM sm_city WHERE cityID=$cityseoCityID");
        $cityRow       = mysqli_fetch_array($cityResult);
        $cityName      = $cityRow['cityName'];

        $slug         = strtolower($cityName);
        $slug         = preg_replace('/\s+/', '-', $slug);
        $slug         = preg_replace('/[^a-z0-9-]/', '', $slug);
        $cityseoClean = trim($slug, '-');

        if($cityseoClean == $citynameURL) {
            $applied = 1;
            $cityseoTitle       = $cityseoRow['cityseoBacheloretteTitle'];  
            $cityseoDescription = $cityseoRow['cityseoBacheloretteDescription'];
            $cityseoKeywords    = $cityseoRow['cityseoBacheloretteKeywords'];
            $cityseoRobots      = $cityseoRow['cityseoRobots'];
            $cityseoType        = $cityseoRow['cityseoType'];
            $cityseoImageURL    = $cityseoRow['cityseoImageURL'];   
            $cityseoLocalParagraph = $cityseoRow['cityseoLocalParagraph'];   
            $cityseoChips = $cityseoRow['cityseoChips'];   
            $cityseoOutboundURL = $cityseoRow['cityseoOutboundURL'];   
            $cityseoOutboundAnchor = $cityseoRow['cityseoOutboundAnchor'];   
             $cityseoFaqJson = $cityseoRow['cityseoFaqJson'];   
            $cityseoContentHtml = $cityseoRow['cityseoBacheloretteContentHtml'];   
            $cityseoContentBulletsJson = $cityseoRow['cityseoBacheloretteContentBulletsJson'];   
            $cityseoInternalLinkURL = $cityseoRow['cityseoBacheloretteInternalLinkURL'];   
            $cityseoInternalLinkAnchor = $cityseoRow['cityseoBacheloretteInternalLinkAnchor'];   
              
            
            break;
        }
    }      
    if($applied == 0) {  header('location: '.$domainName); exit; }
    
    // 1) Paragraph (allow limited formatting like <b>)
$localParagraphRaw  = $cityseoLocalParagraph ?? '';
$localParagraphSafe = strip_tags($localParagraphRaw, '<b><strong><br><em><i>');

// 2) Chips (JSON preferred, fallback to comma-separated)
$chipsRaw = trim($cityseoChips ?? '');
$chips = [];

if ($chipsRaw !== '') {
  $decoded = json_decode($chipsRaw, true);
  if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
    $chips = array_values(array_filter(array_map('trim', $decoded)));
  } else {
    $chips = array_values(array_filter(array_map('trim', explode(',', $chipsRaw))));
  }
}

// 3) Outbound link
$outboundUrlRaw  = trim($cityseoOutboundURL ?? '');
$outboundUrlSafe = filter_var($outboundUrlRaw, FILTER_VALIDATE_URL) ? $outboundUrlRaw : '';

$outboundAnchorRaw  = trim($cityseoOutboundAnchor ?? '');
$outboundAnchorSafe = htmlspecialchars(
  $outboundAnchorRaw !== '' ? $outboundAnchorRaw : ("Visit {$cityName} – Eat & Drink"),
  ENT_QUOTES,
  'UTF-8'
);

$cityNameSafe = htmlspecialchars($cityName, ENT_QUOTES, 'UTF-8');
$faqRaw = trim($cityseoFaqJson ?? '');
$cityFaqs = [];

if ($faqRaw !== '') {
    $decoded = json_decode($faqRaw, true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        foreach ($decoded as $item) {
            $q = trim($item['q'] ?? '');
            $a = trim($item['a'] ?? '');
            if ($q !== '' && $a !== '') {
                $cityFaqs[] = ['q' => $q, 'a' => $a];
            }
        }
    }
}

// Limit to 3 city FAQs (optional)
$cityFaqs = array_slice($cityFaqs, 0, 3);

// IMPORTANT: start IDs after your last static FAQ (you have faq1..faq9)
$startIndex = 10;


// 1) HTML paragraph (allow limited tags only)
$contentHtmlRaw  = $cityseoContentHtml ?? '';
$contentHtmlSafe = strip_tags($contentHtmlRaw, '<b><strong><br><em><i><a>');

// 2) Bullets JSON (expects ["item 1","item 2"] or [{"t":".."}])
$bulletsRaw = trim($cityseoContentBulletsJson ?? '');
$bullets = [];

if ($bulletsRaw !== '') {
  $decoded = json_decode($bulletsRaw, true);
  if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
    foreach ($decoded as $item) {
      if (is_string($item)) $bullets[] = trim($item);
      if (is_array($item) && isset($item['t'])) $bullets[] = trim((string)$item['t']);
    }
    $bullets = array_values(array_filter($bullets));
  }
}

// 3) Internal link
$internalUrlRaw = trim($cityseoInternalLinkURL ?? '');
$internalUrlSafe = filter_var($internalUrlRaw, FILTER_VALIDATE_URL) ? $internalUrlRaw : '';

$internalAnchorRaw = trim($cityseoInternalLinkAnchor ?? '');
$internalAnchorSafe = htmlspecialchars(
  $internalAnchorRaw !== '' ? $internalAnchorRaw : "Austin personal chef pricing guide",
  ENT_QUOTES,
  'UTF-8'
);

// Render only if we have something to show
$hasBlock = ($contentHtmlSafe !== '') || !empty($bullets) || ($internalUrlSafe !== '');


}   


// Inputs you already have
$city = $cityName ?? '';
$citySafe = trim($city);

// Optional: state can be dynamic too. If not, keep TX for your current use-case.
$stateCode = 'TX';
$countryCode = 'US';

// Determine service type from URL/path
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '';
$serviceType = 'Personal Chef Services';
$serviceDesc = "Private in-home dining, dinner parties and custom menus in {$citySafe}, {$stateCode}.";

if (strpos($path, '/bachelorette-party-chef/') !== false) {
  $serviceType = 'Bachelorette Party Private Chef';
  $serviceDesc = "Private chef services for bachelorette parties in {$citySafe}, {$stateCode} including themed brunches, grazing tables and private dinners.";
} elseif (strpos($path, '/airbnb-chef/') !== false) {
  $serviceType = 'Airbnb Private Chef';
  $serviceDesc = "Private chef services for Airbnb stays, vacation homes and lake houses in {$citySafe}, {$stateCode} including cooking, serving and cleanup.";
} elseif (strpos($path, '/private-chef/') !== false) {
  $serviceType = 'Luxury Private Chef Services';
  $serviceDesc = "Luxury private chef experiences for dinner parties, events and special occasions in {$citySafe}, {$stateCode}.";
}

// Define an image per page type if you want
$imageUrl = "https://platesfull.com/assets/img/personal-chef/Personal-Chef.webp";
if (strpos($path, '/bachelorette-party-chef/') !== false) {
  $imageUrl = "https://platesfull.com/assets/img/bachelorette-chef/Bachelorette-Chef.webp";
} elseif (strpos($path, '/airbnb-chef/') !== false) {
  $imageUrl = "https://platesfull.com/assets/img/airbnb-chef/Airbnb-Chef.webp";
} elseif (strpos($path, '/private-chef/') !== false) {
  $imageUrl = "https://platesfull.com/assets/img/private-chef/Private-Chef.webp";
}

// Current page URL
$pageUrl = "https://platesfull.com" . $path;

// Build schema array (recommended: build in PHP array and json_encode)
$schema = [
  "@context" => "https://schema.org",
  "@type" => "ProfessionalService",
  "name" => "Platesfull - {$serviceType} in {$citySafe}",
  "url" => $pageUrl,
  "image" => $imageUrl,
  "areaServed" => [
    "@type" => "City",
    "name" => $citySafe,
    "address" => [
      "@type" => "PostalAddress",
      "addressLocality" => $citySafe,
      "addressRegion" => $stateCode,
      "addressCountry" => $countryCode
    ]
  ],
  "provider" => [
    "@type" => "Organization",
    "name" => "Platesfull",
    "url" => "https://platesfull.com"
  ],
  "serviceOffered" => [
    "@type" => "Service",
    "serviceType" => $serviceType,
    "description" => $serviceDesc,
    "areaServed" => [
      "@type" => "City",
      "name" => $citySafe
    ]
  ]
];


?>
<!doctype html>
<html class="no-js" lang="en">
<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?php echo $cityseoTitle; ?></title>
    <link rel="canonical" href="https://platesfull.com<?php echo $_SERVER['REQUEST_URI']; ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="title" content="<?php echo $cityseoTitle; ?>">
    <meta name="description" content="<?php echo $cityseoDescription; ?>">
    <meta name="keywords" content="<?php echo $cityseoKeywords; ?>">
    <meta name="robots" content="<?php echo $cityseoRobots; ?>">
    <meta property="og:title" content="<?php echo $cityseoTitle; ?>">
    <meta property="og:site_name" content="Platesfull">
    <meta property="og:url" content="<?php echo $domainName; ?>">
    <meta property="og:description" content="<?php echo $cityseoDescription; ?>">
    <meta property="og:type" content="<?php echo $cityseoType; ?>">
    <meta property="og:image" content="<?php echo $cityseoImageURL; ?>">

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo FAVICON; ?>">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/slick.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/slick-theme.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css?v=1.49">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/select2.min.css">
    <style>
        .select2-container--default .select2-selection--single { line-height: 48px; border: none; transition: 0.5s ease; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { display: none; }
        .select2-container--default .select2-selection--single .select2-selection__rendered { color: var(--col-text); }
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable { background-color: var(--col-text); color: white; }
    </style>
    
    <style>
        .transparent-header { position: absolute; left: 0; top: 36px; width: 100%; z-index: 9; height: auto; }
        @media (max-width: 767.98px) {
            .transparent-header { top: 36px; }
        }
        
        .main { padding-top: 2rem; }
        @media only screen and (max-width: 768px) {
            .main { padding-top: 30px; }
        }
        
             .banner-btn {
          background: #F6BE2D;
          border-radius: 40px;
          border: 2px solid #F6BE2D;
          color: #1a1a1a; /* dark text */
          font-size: 18px;
          font-weight: 600;
          padding: 20px 40px;
        }
        
        /* Hover state */
        .banner-btn:hover {
          background: #ffffff;
          color: #F6BE2D;
        }
        .carousel-caption { left: 45%; right: unset; padding-bottom: 12rem; }
        @media (max-width: 768px) {
             .carousel-caption {
                    bottom: 20%;
                    padding: 0 20px;
                  }
                  
                    .carousel-item img {
                    height: 60vh;          /* key fix */
                    min-height: 320px;
                    object-fit: cover;
                  }
             .banner-btn {
               font-size: 15px;        /* down from 18px */
                padding: 12px 24px;     /* slimmer */
                min-height: 44px;       /* still accessible */
              }
            .banner-sz { height: 540px; width: auto;}
            .how-works { width: 170px; height: auto; }
            .ss-text-bg { width: 248px; }
        }
        @media (min-width: 576px) {
            .carousel-caption { padding-bottom: 12rem; }
        }

        .nav-pills .nav-link.active, .nav-pills .show > .nav-link { color: var(--bs-nav-pills-link-active-color); background-color: var(--col-secondary); }
        .nav-link { color: var(--col-secondary); }
        .nav-link:focus, .nav-link:hover { color: var(--col-secondary); }
        
        .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active { background-color: var(--col-secondary); border-color: var(--col-secondary); }
        .nav-tabs { border-bottom: var(--bs-nav-tabs-border-width) solid var(--col-secondary); }
        .nav-tabs .nav-link:focus, .nav-tabs .nav-link:hover { border-color: var(--col-secondary); }
        
        .vcontainer { position: relative; width: 100%; overflow: hidden; padding-top: 56.25%; /* 16:9 Aspect Ratio */ }
        .responsive-iframe { position: absolute; top: 0; left: 0; bottom: 0; right: 0; width: 100%; height: 100%; border: none; }
        
        .chef-slider { width: 300px; height: 400px; }
        .chef-usp { /* position: absolute; top: 4%; padding-left: 12px; */ background: #00000094; padding: 4px 10px; height:122px; }
        .chef-usp > ul { display: flex; flex-wrap: wrap; gap: var(--8px); }
        .chef-usp > ul > li { padding: 8px; color: var(--col-primary); background: var(--col-white); border-radius: var(--6px); font-size: 10px; }
        .chef-name { position: absolute; top: 70%; padding-left: 30px; }
        
        .testimonial-item-content { height: 280px; }
        
        .slick-prev { left: -40px; }
        .slick-prev:before { content: "\f060"; font-family: "Font Awesome 6 Free"; color: var(--col-secondary); font-weight: bold; font-size: 21px; background: var(--col-primary); padding: 5px; border-radius: 6px; z-index: 99; }
        .slick-next:before { content: "\f061"; font-family: "Font Awesome 6 Free"; color: var(--col-secondary); font-weight: bold; font-size: 21px; background: var(--col-primary); padding: 5px; border-radius: 6px; z-index: 99; }
        @media (max-width: 576px) {
            .slick-next { right: 10px; z-index: 99; }
            .slick-prev { left: 2px; z-index: 99; }
        }
    
        .fs-small { font-size: var(--font-smaller); }
    </style>
    
    
<script type="application/ld+json">
<?php echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>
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
    
    <!-- Main-->
    <main class="main">

        <!-- Section Banner -->
        <section class="section section-banner">
            <div class="container" style="max-width: 100%; padding: 0;">
                <div id="carouselHome" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner" style="max-height:760px;">
                        <div class="carousel-item active">
                            <img loading="lazy" alt="Bachelorette Party chef in <?php echo htmlspecialchars($cityName, ENT_QUOTES, 'UTF-8'); ?> providing in-home dining services" src="/assets/img/bachelorette-party-chef/Bachelorette-Party-Chef.webp" class="d-block w-100" >
                            <?php if($bannerButtonTextArr[1] != '' && $bannerButtonActionArr[1] != '') { ?>
                            <div class="carousel-caption">
                                <a class="btn banner-btn" role="button" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#chefFlowModal"> <?php echo $bannerButtonTextArr[1]; ?> </a>
                            </div>
                            <?php } ?>
                        </div>
                        <div class="carousel-item">
                            <img loading="lazy" alt="Bachelorette Party chef in <?php echo htmlspecialchars($cityName, ENT_QUOTES, 'UTF-8'); ?> providing in-home dining services" src="<?php echo $homePageBanner2; ?>" class="d-block w-100" >
                            <?php if($bannerButtonTextArr[2] != '' && $bannerButtonActionArr[2] != '') { ?>
                            <div class="carousel-caption">
                               <a class="btn banner-btn" role="button" data-bs-toggle="modal" data-bs-target="#lookingForModal" href="<?php echo $bannerButtonActionArr[2]; ?>"><?php echo $bannerButtonTextArr[2]; ?></a>
                            </div>
                            <?php } ?>
                        </div>
                        <div class="carousel-item">
                            <img loading="lazy" alt="Bachelorette Party chef in <?php echo htmlspecialchars($cityName, ENT_QUOTES, 'UTF-8'); ?> providing in-home dining services" src="<?php echo $homePageBanner3; ?>" class="d-block w-100">
                            <?php if($bannerButtonTextArr[3] != '' && $bannerButtonActionArr[3] != '') { ?>
                            <div class="carousel-caption">
                            <a class="btn banner-btn" role="button" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#chefFlowModal"> <?php echo $bannerButtonTextArr[3]; ?> </a>
                            </div>
                            <?php } ?>
                        </div>
                        <div class="carousel-item">
                            <img loading="lazy" alt="Bachelorette Party chef in <?php echo htmlspecialchars($cityName, ENT_QUOTES, 'UTF-8'); ?> providing in-home dining services"  src="<?php echo $homePageBanner4; ?>" class="d-block w-100">
                            <?php if($bannerButtonTextArr[7] != '' && $bannerButtonActionArr[7] != '') { ?>
                            <div class="carousel-caption">
                                <a class="btn banner-btn" role="button" data-bs-toggle="modal" data-bs-target="#lookingForModal" href="<?php echo $bannerButtonActionArr[7]; ?>"><?php echo $bannerButtonTextArr[7]; ?></a>
                            </div>
                            <?php } ?>
                        </div>
                        <div class="carousel-item">
                            <img loading="lazy" alt="Bachelorette Party chef in <?php echo htmlspecialchars($cityName, ENT_QUOTES, 'UTF-8'); ?> providing in-home dining services" src="<?php echo $homePageBanner5; ?>" class="d-block w-100">
                            <?php if($bannerButtonTextArr[8] != '' && $bannerButtonActionArr[8] != '') { ?>
                            <div class="carousel-caption">
                                <a class="btn banner-btn" role="button" data-bs-toggle="modal" data-bs-target="#lookingForModal" href="<?php echo $bannerButtonActionArr[8]; ?>"><?php echo $bannerButtonTextArr[8]; ?></a>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselHome" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselHome" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </section>
        <!---->

        <!-- Section New Chef -->
        <section class="section section-chef">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="section-title text-center">
                            <h1>Book your Bachelorette Party Chef in - <?php echo $cityName; ?></h1>
                            <h3 style="color: var(--col-secondary);">Elegant Dinners — your chef, your kitchen, your rules.</h3>
                        </div>
                    </div>
                </div>
                <div class="d-none d-lg-block">
                    
                    <div class="row justify-content-center">
                        <h4 class="text-center my-3" style="color: var(--col-secondary);">Private Dinner</h4>
                        <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                            <img loading="lazy" class="img-fluid" alt="Casual comfort dining at home" src="<?php echo $domainName; ?>/assets/img/services/5.webp" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                        </div>
                        <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                            <img loading="lazy" class="img-fluid" alt="Elevated gourmet dining at home" src="<?php echo $domainName; ?>/assets/img/services/6.webp" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                        </div>
                        <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                            <img loading="lazy" class="img-fluid" alt="Signature luxury dining at home" src="<?php echo $domainName; ?>/assets/img/services/7.webp" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                        </div>
                        <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                            <img loading="lazy" class="img-fluid" alt="Plater party helper at home" src="<?php echo $domainName; ?>/assets/img/services/8.webp" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                        </div>
                    </div>
                </div>
                <div class="d-block d-lg-none">
                    
                    
                    <h4 class="text-center my-3" style="color: var(--col-secondary);">Private Dinner</h4>
                    <div id="carouselPrivateDinner" class="carousel carousel-dark slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img loading="lazy" alt="Casual comfort dining at home" src="<?php echo $domainName; ?>/assets/img/services/5.webp" class="border border-warning d-block w-100" alt="...">
                            </div>
                            <div class="carousel-item">
                                <img loading="lazy" alt="Elevated gourmet dining at home" src="<?php echo $domainName; ?>/assets/img/services/6.webp" class="border border-warning d-block w-100" alt="...">
                            </div>
                            <div class="carousel-item">
                                <img loading="lazy" alt="Signature luxury dining at home" src="<?php echo $domainName; ?>/assets/img/services/7.webp" class="border border-warning d-block w-100" alt="...">
                            </div>
                            <div class="carousel-item">
                                <img loading="lazy" alt="Plater party helper at home" src="<?php echo $domainName; ?>/assets/img/services/8.webp" class="border border-warning d-block w-100" alt="...">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselPrivateDinner" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselPrivateDinner" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
                
                <div class="d-flex flex-wrap justify-content-center mt-3">
                    <button type="button" class="btn me-2 mb-3" style="var(--col-secondary); width: 12rem;" data-bs-toggle="modal" data-bs-target="#lookingForModal">Find My Local Chef</button>
                    
                </div>
            </div>
        </section>
        <!-- -->
        
        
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
                              <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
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


   
   
   
        <!-- Section Enquiry -->
        <section class="section section-features py-2">
            <div class="container py-3">
                <div class="d-flex justify-content-center align-items-center">
                <h2 class="display-6 me-4 text-white">Need help in choosing the right Chef?</h2>
                 <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#chefFlowModal" style="width: 16rem;" class="btn btn-light">Get Started</a>
                </div>
            </div>
        </section>
        
       <?php if ($hasBlock): ?>
<section class="pf-locblock2">
  <div class="container">
    <div class="pf-loccard2">

      <!-- top accent -->
      <div class="pf-locaccent" aria-hidden="true"></div>

      <div class="pf-lochead2">
        <div class="pf-locbadge2">
          <span class="pf-ic pf-ic-pin" aria-hidden="true"></span>
          Local info
        </div>

        <h2 class="pf-loctitle2">Bachelorette Party Chef Services in <?php echo $cityNameSafe; ?></h2>

        <p class="pf-locsub2">
          Restaurant-quality dining at home — planning, groceries, cooking, plating & cleanup.
        </p>
      </div>

      <div class="pf-locgrid2">
        <?php if ($contentHtmlSafe !== ''): ?>
          <div class="pf-loccopy2">
            <?php echo $contentHtmlSafe; ?>
          </div>
        <?php endif; ?>

        <?php if (!empty($bullets)): ?>
          <aside class="pf-locpanel2" aria-label="<?php echo $cityNameSafe; ?> highlights">
            <div class="pf-locpanel-title">
              <span class="pf-ic pf-ic-check" aria-hidden="true"></span>
              What we handle
            </div>

            <ul class="pf-checklist">
              <?php foreach ($bullets as $b): ?>
                <li><?php echo htmlspecialchars($b, ENT_QUOTES, 'UTF-8'); ?></li>
              <?php endforeach; ?>
            </ul>

            <div class="pf-locpanel-foot">
              <span class="pf-ic pf-ic-spark" aria-hidden="true"></span>
              Chefs travel to homes, Airbnbs & lake houses.
            </div>
          </aside>
        <?php endif; ?>
      </div>

      <?php if ($internalUrlSafe !== ''): ?>
        <div class="pf-loccta2">
          <a class="pf-btn-primary"
             href="<?php echo htmlspecialchars($internalUrlSafe, ENT_QUOTES, 'UTF-8'); ?>">
            <span class="pf-ic pf-ic-doc" aria-hidden="true"></span>
            <?php echo $internalAnchorSafe; ?>
            <span class="pf-arrow" aria-hidden="true">→</span>
          </a>

          <!-- optional secondary CTA (remove if you don’t want it) -->
          <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#chefFlowModal" id="QuoteBtn"><span class="pf-ic pf-ic-cal" aria-hidden="true"></span>
            Get a quote
          </a>
     
            
        </div>
      <?php endif; ?>

    </div>
  </div>
</section>
<?php endif; ?>

  <!-- =========================
     Austin Local Section
     ========================= -->
<!-- =========================
     Austin Local (White, New-Gen)
     ========================= -->
<section class="section pf-austin-v2" aria-label="Bachelorette Party Chef in <?php echo $cityName; ?> - Platesfull">
  <div class="container">

    <div class="pf-austin-head">
      <div class="pf-austin-badge">Bachelorette Party Chef in <?php echo $cityName; ?></div>
      <h2 class="pf-austin-title">Luxury In-Home Dining in <?php echo $cityName; ?></h2>
     
      <div class="pf-austin-pills">
        <span class="pf-pill"><i class="fa-solid fa-check"></i> All-inclusive from <b>$80/person</b></span>
        <span class="pf-pill"><i class="fa-solid fa-check"></i> Groceries included</span>
        <span class="pf-pill"><i class="fa-solid fa-check"></i> Cooking + serving</span>
        <span class="pf-pill"><i class="fa-solid fa-check"></i> Cleanup after</span>
      </div>
      <div class="pf-austin-actions">
        <a class="btn btn-dark" href="/customer-enquiry/">Get a Free Quote</a>
        <a class="btn" href="/our-chefs/">Browse chefs</a>
      </div>

      
    </div>

    <div class="pf-austin-grid">
     

<article class="pf-card">
    <h3 class="pf-card-title">
        Serving all of <?php echo $cityNameSafe; ?>
    </h3>

    <?php if ($localParagraphSafe !== ''): ?>
        <p class="pf-card-text">
            <?php echo $localParagraphSafe; ?>
        </p>
    <?php endif; ?>

    <?php if (!empty($chips)): ?>
        <div class="pf-chips" aria-label="<?php echo $cityNameSafe; ?> areas we serve">
            <?php foreach ($chips as $chip): ?>
                <span class="pf-chip">
                    <?php echo htmlspecialchars($chip, ENT_QUOTES, 'UTF-8'); ?>
                </span>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!--<?php if ($miniTextSafe !== ''): ?>
        <div class="pf-mini">
            <span class="pf-mini-dot"></span>
            <?php echo $miniTextSafe; ?>
        </div>
    <?php endif; ?>--> 
</article>
      <!-- Card 2 -->
      <article class="pf-card pf-card--primary">
        <h3 class="pf-card-title">Pricing that’s clear (and actually all-inclusive)</h3>
        <p class="pf-card-text">
          <?php echo $cityName; ?> experiences start at <b>$80 per person</b>. Final pricing depends on the chef, menu, and guest count.
          Groceries are included — no surprise add-ons.
        </p>

        <div class="pf-kpis">
          <div class="pf-kpi">
            <div class="pf-kpi-top">From</div>
            <div class="pf-kpi-val">$80</div>
            <div class="pf-kpi-sub">per person</div>
          </div>
          <div class="pf-kpi">
            <div class="pf-kpi-top">Includes</div>
            <div class="pf-kpi-val">4</div>
            <div class="pf-kpi-sub">service steps</div>
          </div>
          <div class="pf-kpi">
            <div class="pf-kpi-top">Best for</div>
            <div class="pf-kpi-val">6–20</div>
            <div class="pf-kpi-sub">guests</div>
          </div>
        </div>

        <ul class="pf-list">
          <li><i class="fa-solid fa-basket-shopping"></i> Grocery shopping</li>
          <li><i class="fa-solid fa-utensils"></i> Cooking & plating</li>
          <li><i class="fa-solid fa-bell-concierge"></i> Serving (when selected)</li>
          <li><i class="fa-solid fa-sink"></i> Cleanup after</li>
        </ul>
      </article>
    </div>

    <!-- Steps (modern horizontal on desktop) -->
    <div class="pf-steps">
      <div class="pf-step">
        <div class="pf-step-num">1</div>
        <div class="pf-step-body">
          <h4>Choose a chef & menu</h4>
          <p>Browse curated menus and cuisines for your <?php echo $cityNameSafe; ?> event.</p>
        </div>
      </div>
      <div class="pf-step">
        <div class="pf-step-num">2</div>
        <div class="pf-step-body">
          <h4>Share your details</h4>
          <p>Date, guest count, location, and preferences — we confirm quickly.</p>
        </div>
      </div>
      <div class="pf-step">
        <div class="pf-step-num">3</div>
        <div class="pf-step-body">
          <h4>Enjoy the experience</h4>
          <p>Your chef handles everything end-to-end — you just host.</p>
        </div>
      </div>
    </div>

    <!-- Outbound link (for your SEO tool) -->
   <?php if ($outboundUrlSafe !== ''): ?>
  <p class="pf-outbound">
    Planning an <?php echo $cityNameSafe; ?> weekend? Local guide:
    <a href="<?php echo htmlspecialchars($outboundUrlSafe, ENT_QUOTES, 'UTF-8'); ?>"
       target="_blank"
       rel="noopener noreferrer">
       <?php echo $outboundAnchorSafe; ?>
    </a>
  </p>
<?php endif; ?>

  </div>
</section>

        <!-- Section How it works -->
        <section class="section section-process">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="section-title text-center">
                            <h2>How It Works</h2>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-xl-2 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                        <img loading="lazy" class="img-fluid" alt="Platesfull How it works" src="<?php echo $domainName; ?>/assets/img/steps/1.png" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                    </div>
                    <div class="col-xl-2 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                        <img loading="lazy" class="img-fluid" alt="Platesfull How it works" src="<?php echo $domainName; ?>/assets/img/steps/2.png" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                    </div>
                    <div class="col-xl-2 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                        <img loading="lazy" class="img-fluid" alt="Platesfull How it works" src="<?php echo $domainName; ?>/assets/img/steps/3.png" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                    </div>
                    <div class="col-xl-2 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                        <img loading="lazy" class="img-fluid" alt="Platesfull How it works" src="<?php echo $domainName; ?>/assets/img/steps/4.png" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                    </div>
                    <div class="col-xl-2 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                        <img loading="lazy" class="img-fluid" alt="Platesfull How it works" src="<?php echo $domainName; ?>/assets/img/steps/5.png" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                    </div>
                    <div class="col-xl-2 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                        <img loading="lazy" class="img-fluid" alt="Platesfull How it works" src="<?php echo $domainName; ?>/assets/img/steps/6.png" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                    </div>
                </div>
            </div>
        </section>
        <!---->
        
        <!-- Section Why Platesfull -->
        <section class="section section-process">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="section-title text-center">
                            <h2>Why Platesfull</h2>
                            <h3 style="color: var(--col-secondary);">Provides Personalized dining and Personal Chef services</h3>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                        <img class="img-fluid" loading="lazy" alt="Why should customers choose Platesfull" src="<?php echo $domainName; ?>/assets/img/why-platesfull/why-platesfull-1.webp" style="border: 1px solid var(--col-primary);border-radius: 10px;">
                    </div>
                    <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                        <img class="img-fluid" loading="lazy" alt="Why should customers choose Platesfull" src="<?php echo $domainName; ?>/assets/img/why-platesfull/why-platesfull-2.webp" style="border: 1px solid var(--col-primary);border-radius: 10px;">
                    </div>
                    <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                        <img class="img-fluid" loading="lazy" alt="Why should customers choose Platesfull" src="<?php echo $domainName; ?>/assets/img/why-platesfull/why-platesfull-3.webp" style="border: 1px solid var(--col-primary);border-radius: 10px;">
                    </div>
                    <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                        <img class="img-fluid" loading="lazy" alt="Why should customers choose Platesfull" src="<?php echo $domainName; ?>/assets/img/why-platesfull/why-platesfull-4.webp" style="border: 1px solid var(--col-primary);border-radius: 10px;">
                    </div>
                </div>
            </div>
        </section>
        <!---->
            
             <!--FAQs on Home page---->
                    
                    <!-- FAQs Section -->
            <!-- FAQs Section -->
            <section class="faq-section py-5">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
            
                            <div class="section-title text-center mb-4">
                                <h2 class="fw-bold">Frequently Asked Questions</h2>
                                <p class="text-muted mt-2">
                                    Everything you need to know before booking your chef
                                </p>
                            </div>
            
                            <div class="accordion accordion-flush faq-accordion" id="accordionFAQ">
            
                                <!-- FAQ Item -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#faq1">
                                            <i class="fas fa-utensils me-2 text-primary"></i>
                                            What’s included?
                                        </button>
                                    </h2>
                                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                        <div class="accordion-body">
                                            For Dinner Parties, pricing includes groceries, cooking, serving, and cleanup.
                                            Some chefs may bring additional staff depending on the service.
                                            Travel-related charges (if applicable) are discussed upfront.
                                        </div>
                                    </div>
                                </div>
            
                                <!-- FAQ Item -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#faq2">
                                            <i class="fas fa-pen-fancy me-2 text-primary"></i>
                                            Can I customize the menu?
                                        </button>
                                    </h2>
                                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                        <div class="accordion-body">
                                            Absolutely! You can customize the menu and share preferences
                                            with the chef during the booking process.
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- FAQ Item -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#faq3">
                                            <i class="fas fa-pen-fancy me-2 text-primary"></i>
                                          What types of events does Platesfull cater to?
                                        </button>
                                    </h2>
                                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                        <div class="accordion-body">
                                             Our chefs specialize in:In-home dinner parties, Birthday & anniversary celebrations, Brunches, Wine-paired dinners, Holiday gatherings, Corporate & team events, Private cooking classes
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- FAQ Item -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#faq4">
                                            <i class="fas fa-pen-fancy me-2 text-primary"></i>
                                           What if one of my guests has dietary restrictions?
                                        </button>
                                    </h2>
                                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                        <div class="accordion-body">
                                              No problem! Just let the chef know during the booking process, and they will customize the menu to suit your guest’s dietary requirements.
                                        </div>
                                    </div>
                                </div>
            
                                 <!-- FAQ Item -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#faq5">
                                            <i class="fas fa-pen-fancy me-2 text-primary"></i>
                                           How do I know if a chef is available?
                                        </button>
                                    </h2>
                                    <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                        <div class="accordion-body">
                                              Each chef's availability is displayed on their calendar. However, availability may occasionally change. If the chef becomes unavailable, they’ll suggest alternatives or help reschedule to a date that works for you.
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#faq6">
                                            <i class="fas fa-pen-fancy me-2 text-primary"></i>
                                           Can I chat with the chef?
                                        </button>
                                    </h2>
                                    <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                        <div class="accordion-body">
                                             Yes! You can chat with the chef after booking your event. If you haven’t booked yet, use the “Message Chef” option to ask questions or share event details.
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- FAQ Item -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#faq7">
                                            <i class="fas fa-pen-fancy me-2 text-primary"></i>
                                           Where is Platesfull available?
                                        </button>
                                    </h2>
                                    <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                        <div class="accordion-body">
                                             Platesfull currently serves multiple cities across Texas, San Diego, New York, New Jersey, Ashburn and select other markets. Availability depends on chef coverage in your area. If we don’t have a local chef, some chefs may travel based on availability.
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- FAQ Item -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#faq8">
                                            <i class="fas fa-pen-fancy me-2 text-primary"></i>
                                           Do we have to tip the chef?
                                        </button>
                                    </h2>
                                    <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                        <div class="accordion-body">
                                             Tipping on Platesfull is completely optional. We believe chefs are skilled professionals and should charge what they deserve for their services. Our pricing is designed to be fair and transparent, so tipping is never expected—only appreciated if you feel the experience went above and beyond.
                                        </div>
                                    </div>
                                </div>
                                
                                                    <!-- FAQ Item -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#faq9">
                                            <i class="fas fa-pen-fancy me-2 text-primary"></i>
                                           How are chefs vetted?
                                        </button>
                                    </h2>
                                    <div id="faq9" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                        <div class="accordion-body">
                                             Chefs go through a vetting process that may include:
            
            • Experience review
            
            • Portfolio or menu samples
            
            • Background checks (where applicable)
            
            • Interview and quality assessment
                                        </div>
                                    </div>
                                </div>
                                <!-- Repeat same pattern for remaining FAQs -->
                                
                                <?php if (!empty($cityFaqs)): ?>
                                    <?php foreach ($cityFaqs as $i => $faq): 
                                        $num = $startIndex + $i;
                                        $collapseId = "faq{$num}";
                                        $iconClass = "fas fa-map-marker-alt me-2 text-primary"; // location-ish icon
                                    ?>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#<?php echo $collapseId; ?>"
                                                        aria-controls="<?php echo $collapseId; ?>">
                                                    <i class="<?php echo $iconClass; ?>"></i>
                                                    <?php echo htmlspecialchars($faq['q'], ENT_QUOTES, 'UTF-8'); ?>
                                                </button>
                                            </h2>
                                            <div id="<?php echo $collapseId; ?>" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                                <div class="accordion-body">
                                                    <?php echo nl2br(htmlspecialchars($faq['a'], ENT_QUOTES, 'UTF-8')); ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
            
                            <!-- CTA -->
                            <div class="text-center mt-4">
                                <p class="mb-2"><b>Still have questions?</b></p>
                              <a href="<?php echo $pgl_request_form; ?>" class="btn btn-outline-primary px-4 fw-semibold faq-cta-btn" >Send it to us</a>
            
            
                            </div>
            
                        </div>
                    </div>
                </div>
            </section>
    </main>
    <!---->

    <!-- Footer -->
    <?php include('include-footer.php'); ?>
    <!---->

    <!-- Script -->
    <script src="<?php echo $domainName; ?>/js/jquery-3.6.0.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/bootstrap.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/swiper-bundle.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <script src="<?php echo $domainName; ?>/js/slick.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/select2.min.js"></script>
      <script src='https://www.google.com/recaptcha/api.js'></script>
    <!---->

    <!-- Chat -->
    <?php  include('include-chat.php'); ?>
    <!---->

    <!-- Looking For Modal -->
    <div id="lookingForModal" class="modal fade" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <img src="<?php echo $domainName; ?>/assets/img/logo/logo-rounded.png" alt="Platesfull" onclick="location.href = '<?php echo $domainName; ?>';" style="cursor: pointer; max-width: 6rem;">
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="row">
                    <div class="col-lg-4 offset-lg-4">
                    <form name="lookingForForm" id="lookingForForm" action="<?php echo $domainName; ?>" method="POST">
                        <div class="modal-body p-3">
                            <div class="text-center mb-4">
                                <p class="display-6 my-3" style="font-size: 1.5rem;">What are you looking for?</p>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input border-dark" type="radio" name="popupdishcategory" required id="partymenu" value="1999">
                                    <label class="form-check-label" for="partymenu" style="font-size: medium;">Party</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input border-dark" type="radio" name="popupdishcategory" id="mealprep" value="16">
                                    <label class="form-check-label" for="mealprep" style="font-size: medium;">Meal Prep</label>
                                </div>
                            </div>
                            <div class="text-center mb-4">
                                <p class="display-6 my-3" style="font-size: 1.5rem;">Where?</p>
                                <div class="input-box select mx-auto" style="width: 240px;">
                                    <select type="text" class="input form-field postalcodeSearch" style="width: 100%;" id="popuplocation" name="popuplocation" required>
                                        <option value="" >Enter City or Postal code above</option>
                                        <?php $postalcodeSql = $mysqli->query("SELECT SP.*, SC.cityName FROM sm_postal_code SP inner join sm_city SC on (SP.cityID=SC.cityID)  WHERE postalcodeFlag=1");
                                        while($postalcodeRow   = mysqli_fetch_array($postalcodeSql)) {
                                            $postalcodeIDVal   = $postalcodeRow['postalcodeID'];
                                            $postalcodeNameVal = $postalcodeRow['postalcodeName'];
                                            $postalcodeArea = $postalcodeRow['postalcodeArea'];
                                            $pccityName = $postalcodeRow['cityName'];
                                            $pccityID = $postalcodeRow['cityID']; ?>
                                        <option  value="<?php echo $postalcodeIDVal; ?>"><?php echo $postalcodeNameVal . ' - ' . $pccityName; ?></option>
                                      <?php } ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap justify-content-center">
                            <button type="submit" id="searchsubmitpopup" name="searchsubmitpopup" class="btn mx-2 mb-3" style="width: 7rem;">Next</button>
                            <button type="button" name="cancelButton" class="btn mx-2 mb-3" style="width: 7rem;" data-bs-dismiss="modal" aria-label="Cancel">Cancel</button>
                        </div>
                    </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End -->


    <script>
    function submitFormTo(actionUrl) {
        const form = document.getElementById('lookingForForm');
        form.action = actionUrl;
    }
    </script>

    <script> 
   /* $(function() {
        $('#popupcity').on('change', function() {
            var val = $(this).val();
            var sub = $('#popuplocation');

          //$('#popuplocation').val('').prop('selectedIndex', 0); 
          $('#popuplocation').val(''); // Reset pincode value

            $('option', sub).filter(function(){
                if (
                     $(this).attr('data-group') === val 
                  || $(this).attr('data-group') === 'SHOW'
                ) {
                  if ($(this).parent('span').length) {
                    $(this).unwrap();
                  }
                } else {
                  if (!$(this).parent('span').length) {
                    $(this).wrap("<span>").parent().hide();
                  }
                }
            });
        });

        $('#popupcity').trigger('change');
    });*/
    </script>


    <?php
    $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1");
    $postalCodes = [];
    while ($row = $postalcodeSql->fetch_assoc()) {
        $postalCodes[] = [
            'id' => $row['postalcodeID'],
            'name' => $row['postalcodeName']
        ];
    }
    ?>
    
    <script>
    // Load postal codes from PHP into JavaScript
    const postalCodes = <?php echo json_encode($postalCodes); ?>;
    
    // Get DOM elements
    const input = document.getElementById('popuplocation_input');
    const hiddenInput = document.getElementById('popuplocation');
    const suggestionBox = document.getElementById('autocomplete-list');
    
    // Show suggestions while typing
    input.addEventListener('input', function () {
        const val = this.value.trim().toLowerCase();
        suggestionBox.innerHTML = '';
        hiddenInput.value = '';
    
        // Don't show suggestions if less than 2 characters
        if (val.length < 2) {
            suggestionBox.innerHTML = '';
            return;
        }
    
        // Match postal code names
        const matches = postalCodes.filter(code => code.name.toLowerCase().includes(val)).slice(0, 10);
    
        // If no match, reset input
        if (matches.length === 0) {
            input.value = '';
            hiddenInput.value = '';
            return;
        }
    
        // Show suggestions
        matches.forEach((code, index) => {
            const div = document.createElement('div');
            div.classList.add('autocomplete-suggestion');
            if (index === 0) div.classList.add('selected'); // auto-highlight first
            div.textContent = code.name;
            div.addEventListener('click', () => {
                input.value = code.name;
                hiddenInput.value = code.id;
                suggestionBox.innerHTML = '';
            });
            suggestionBox.appendChild(div);
        });
    });
    
    // Validate input on blur or Enter: if not exact match, reset
    function validateInput() {
        const val = input.value.trim().toLowerCase();
        const match = postalCodes.find(code => code.name.toLowerCase() === val);
        if (!match) {
            input.value = '';
            hiddenInput.value = '';
        } else {
            input.value = match.name;
            hiddenInput.value = match.id;
        }
        suggestionBox.innerHTML = '';
    }
    
    // Validate on blur
    input.addEventListener('blur', () => setTimeout(validateInput, 200));
    
    // Validate on Enter
    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            validateInput();
        }
    });
    
    // Close suggestions on outside click
    document.addEventListener('click', (e) => {
        if (e.target !== input) {
            suggestionBox.innerHTML = '';
        }
    });
    </script>

    <script>
        $('.postalcodeSearch').select2({
            dropdownParent: $('#lookingForModal'),
            width: 'resolve'
        });
         $('.citySearch').select2({
    dropdownParent: $('#lookingForModal'),
    width: 'resolve'
       });
    </script>
    
      <script>
        window.onload = function() {
            $(document).ready(function() {
                setTimeout(function() { $("#chefFlowModal").modal('show'); }, 10000);
            });
        }
        
        $('.postalcodeSearch').select2({
            dropdownParent: $('#lookingForModal'),
            width: 'resolve'
        });
                $('.citySearch').select2({
    dropdownParent: $('#lookingForModal'),
    width: 'resolve'
       });
       
       $(window).on('load', function () {
                if ($('.services-slider').length && $.fn.slick) {
                    $('.services-slider').slick({
                        slidesToShow: 1.05,
                        slidesToScroll: 1,
                        arrows: false,
                        dots: false,
                        infinite: false,
                        swipeToSlide: true
                    });
                }
            });
            $(window).on('load', function () {
                if ($('.how-slider').length && $.fn.slick) {
                    $('.how-slider').slick({
                        slidesToShow: 1.05,   // big card + peek
                        slidesToScroll: 1,
                        arrows: false,
                        dots: false,
                        infinite: false,
                        swipeToSlide: true
                    });
                }
            });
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
    fetch('../validate-postal.php', {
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





document.addEventListener("DOMContentLoaded", function() {
  var freeQuoteBtn = document.getElementById("freeQuoteBtn");
  var chefModal = document.getElementById("chefFlowModal");

  if (chefModal) {
    // When modal opens
    chefModal.addEventListener('show.bs.modal', function () {
      freeQuoteBtn.style.display = 'none';
    });

    // When modal closes
    chefModal.addEventListener('hidden.bs.modal', function () {
      freeQuoteBtn.style.display = 'block';
    });
  }
});




</script>





<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#chefFlowModal" id="freeQuoteBtn">Get a Free Quote</a>

</body>
</html>