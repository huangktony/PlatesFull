<?php
session_start();

/* STEP 1 — CSRF token generation */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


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


//GetStarted pop up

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
        $enquiryBudget = '';
        
        if (isset($_POST['budget']) && is_array($_POST['budget'])) {
            $allowedBudgets = ['50-75', '75-100', '100-150', '150+'];
            $cleanBudgets = array_intersect($_POST['budget'], $allowedBudgets);
            $enquiryBudget = implode(', ', $cleanBudgets);
        }

      if ($enquiryBudget === '') {
    exit;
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
            enquiryFlag, enquiryCuisine, enquiryDietary, enquiryAddedBy
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $enquiryActive = 1;
    $enquiryStatus = 1;
    $enquiryFlag   = 1;
    $enquiryAddedBy = 0;

    $stmt->bind_param(
        "ssssssssssiiissi",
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
        $enquiryAddedBy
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





/**
 * ============================
 * 1️⃣ SEARCH POPUP HANDLER
 * ============================
 */
if (isset($_POST['searchsubmitpopup'])) {

    if (!isset($_SESSION['searchmenu-fmlc'])) {
        $_SESSION['searchmenu-fmlc'] = [
            'cuisine'       => '',
            'cuisine_name'  => '',
            'category'      => '',
            'category_name' => '',
            'city'          => '',
            'city_name'     => '',
            'pincode'       => '',
            'pincode_name'  => '',
            'budgetfrom'    => '',
            'budgetto'      => '',
            'searchkeyword' => ''
        ];
    }

    if (!empty($_POST['popuplocation']) && $_POST['popuplocation'] > 0) {
        $reqEventLocation = (int)$_POST['popuplocation'];

        $stmt = $mysqli->prepare(
            "SELECT postalcodeName FROM sm_postal_code WHERE postalcodeID = ?"
        );
        $stmt->bind_param("i", $reqEventLocation);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if ($result) {
            $_SESSION['searchmenu-fmlc']['pincode'] = $reqEventLocation;
            $_SESSION['searchmenu-fmlc']['pincode_name'] = $result['postalcodeName'];
        }
        $stmt->close();
    } else {
        $_SESSION['searchmenu-fmlc']['pincode'] = '';
        $_SESSION['searchmenu-fmlc']['pincode_name'] = '';
    }

    if (!empty($_POST['popupdishcategory'])) {
        $menuOption = (int)$_POST['popupdishcategory'];
        $_SESSION['searchmenu-fmlc']['category'] = $menuOption;

        if ($menuOption === 1999) $_SESSION['searchmenu-fmlc']['category_name'] = 'Party Menus';
        if ($menuOption === 16)   $_SESSION['searchmenu-fmlc']['category_name'] = 'Meal Prep Options';
    } else {
        $_SESSION['searchmenu-fmlc']['category'] = '';
        $_SESSION['searchmenu-fmlc']['category_name'] = '';
    }

    $_SESSION['searchmenu-fmlc']['new'] = 1;

    header('Location: ' . $find_my_local_chefs);
    exit;
}

// popup submitsearch ends

$seoSql             = $mysqli->query("SELECT * FROM website_seo WHERE seoID=1");
$seoRow             =  mysqli_fetch_assoc($seoSql);
$seoTitle           = $seoRow['seoTitle'];  //html_entity_decode($seoTitle);
$seoDescription     = $seoRow['seoDescription'];
$seoKeywords        = $seoRow['seoKeywords'];
$seoRobots          = $seoRow['seoRobots'];
$seoPageContentType = $seoRow['seoPageContentType'];
$seoImageURL        = $seoRow['seoImageURL'];                                                      
?>
<!doctype html>
<html class="no-js" lang="en">
<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?php echo $seoTitle; ?></title> 
    <link rel="canonical" href="https://platesfull.com/" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="title" content="<?php echo $seoTitle; ?>">
    <meta name="description" content="<?php echo $seoDescription; ?>">
    <meta name="keywords" content="<?php echo $seoKeywords; ?>">
    <meta name="robots" content="<?php echo $seoRobots; ?>">
    <meta property="og:title" content="<?php echo $seoTitle; ?>">
    <meta property="og:site_name" content="Platesfull">
    <meta property="og:url" content="<?php echo $domainName; ?>">
    <meta property="og:description" content="<?php echo $seoDescription; ?>">
    <meta property="og:type" content="<?php echo $seoPageContentType; ?>">
    <meta property="og:image" content="<?php echo $seoImageURL; ?>">
    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'reqsuccess') { ?>
    <meta http-equiv = "refresh" content = "10; url = <?php echo $domainName; ?>" />
    <?php } ?>
    
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo FAVICON; ?>">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/slick.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/slick-theme.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css?v=1.42">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    <!-- Flatpickr CSS -->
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
        
        /* Modern carousel arrows */
            .carousel-control-prev,
            .carousel-control-next {
                width: 44px;
                height: 44px;
                top: 50%;
                transform: translateY(-50%);
                background: var(--col-secondary);
                border-radius: 50%;
                opacity: 1;
                transition: all 0.25s ease;
            }
            
            .carousel-control-prev {
                left: 12px;
            }
            
            .carousel-control-next {
                right: 12px;
            }
            
            .carousel-control-prev:hover,
            .carousel-control-next:hover {
                filter: brightness(0.9);
                transform: translateY(-50%) scale(1.05);
            }
            
            .carousel-control-prev-icon,
            .carousel-control-next-icon {
                background-size: 14px 14px;
                filter: invert(1); /* makes arrows white */
            }

     /* Hide arrows ONLY in homepage banner carousel */
            .section-banner .carousel-control-prev,
            .section-banner .carousel-control-next {
                display: none !important;
            }
     /* Hide carousel arrows in Services / Process section only */
        .section-process .carousel-control-prev,
        .section-process .carousel-control-next {
            display: none !important;
        }
        
        
        @media (max-width: 991px) {

                .why-slider {
                    padding-left: 10px;
                }
            
                .why-card {
                    border: 1px solid var(--col-primary);
                    border-radius: 10px;
                    width: 100%;
                }
            
                .slick-slide {
                    padding-right: 10px;
                }
             
            }
            @media (max-width: 991px) {

                .services-slider {
                    padding-left: 8px; /* lets left peek */
                }
            
                .service-card {
                    border: 1px solid var(--col-primary);
                    border-radius: 14px;   /* slightly more premium */
                    width: 100%;
                }
            
                .slick-slide {
                    padding-right: 12px; /* lets right peek */
                }
                .services-slider .slick-track {
                    display: flex !important;
                }
                
                .services-slider .slick-slide {
                    padding-right: 8px;
                }

            }
            

        @media (max-width: 991px) {
            
                .how-slider {
                    padding-left: 10px;
                }
            
                .how-slider .slick-slide {
                    padding-right: 10px;
                }
            
                .how-card {
                    border: 1px solid var(--col-primary);
                    border-radius: 14px;
                    width: 100%;
                    height: 390px;
                   
                }
                
               
            }


    </style>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FoodEstablishment",
  "name": "Platesfull",
  "url": "https://www.platesfull.com",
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

<!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Inter:wght@600&family=Pacifico&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo $domainName; ?>/css/styles.css">

<!--Google converstion tag manager-->
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-MZMV5WDJ');</script>
<!-- End Google Tag Manager -->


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



        <?php
            // If redirected after form submission, show Thank You
            if (isset($_GET['msg']) && $_GET['msg'] === 'reqsuccess') : ?>
                <div class="thank-you-box" style="text-align:center; padding:2rem;">
                    <h1>Thank you for submitting your request!</h1>
                    <p>We will respond to you within 24 hours.</p>
                    <p>Returning to homepage...</p>
                </div>
            
                <script>
                    setTimeout(() => {
                        window.location.href = "<?php echo $domainName; ?>";
                    }, 5000); // redirect home after 5 seconds
                </script>
            
            <?php else : ?>
            
                <!-- Your modal form HTML goes here -->
                <!-- ... all your form code ... -->
            
            <?php endif; ?>
                        
        <!-- Section Banner -->
        <section class="section section-banner">
            <div class="container" style="max-width: 100%; padding: 0;">
                <div id="carouselHome" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner" style="max-height:760px;">
                        <div class="carousel-item active">
                            <img loading="lazy" alt="Hire a personal chef for in-home meal prep and custom dining" src="<?php echo $homePageBanner1; ?>" class="d-block w-100" alt="...">
                            <?php if($bannerButtonTextArr[1] != '' && $bannerButtonActionArr[1] != '') { ?>
                            <div class="carousel-caption">
                               <a class="btn banner-btn" role="button" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#chefFlowModal"> <?php echo $bannerButtonTextArr[1]; ?> </a>

                            </div>
                            <?php } ?>
                        </div>
                        <div class="carousel-item">
                            <img loading="lazy" alt="Hire a personal chef for in-home meal prep and custom dining" src="<?php echo $homePageBanner2; ?>" class="d-block w-100" alt="...">
                            <?php if($bannerButtonTextArr[2] != '' && $bannerButtonActionArr[2] != '') { ?>
                            <div class="carousel-caption">
                               <a class="btn banner-btn" role="button" data-bs-toggle="modal" data-bs-target="#lookingForModal" href="<?php echo $bannerButtonActionArr[2]; ?>"><?php echo $bannerButtonTextArr[2]; ?></a>
                            </div>
                            <?php } ?>
                        </div>
                        <div class="carousel-item">
                            <img loading="lazy" alt="Hire a personal chef for in-home meal prep and custom dining" src="<?php echo $homePageBanner3; ?>" class="d-block w-100" alt="...">
                            <?php if($bannerButtonTextArr[3] != '' && $bannerButtonActionArr[3] != '') { ?>
                            <div class="carousel-caption">
                                <a class="btn banner-btn" role="button" href="<?php echo $bannerButtonActionArr[3]; ?>"> <?php echo $bannerButtonTextArr[3]; ?> </a>
                            </div>
                            <?php } ?>
                        </div>
                        <div class="carousel-item">
                            <img loading="lazy" alt="Hire a personal chef for in-home meal prep and custom dining"  src="<?php echo $homePageBanner4; ?>" class="d-block w-100" alt="...">
                            <?php if($bannerButtonTextArr[7] != '' && $bannerButtonActionArr[7] != '') { ?>
                            <div class="carousel-caption">
                                <a class="btn banner-btn" role="button" data-bs-toggle="modal" data-bs-target="#lookingForModal" href="<?php echo $bannerButtonActionArr[7]; ?>"><?php echo $bannerButtonTextArr[7]; ?></a>
                            </div>
                            <?php } ?>
                        </div>
                        <div class="carousel-item">
                            <img loading="lazy" alt="Hire a personal chef for in-home meal prep and custom dining"  src="<?php echo $homePageBanner5; ?>" class="d-block w-100" alt="...">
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
                             <h1 class="headline">
                             Book your Personal Chef in
                               <span id="city" class="city austin">Austin</span>
                             </h1>
                              <script src="<?php echo $domainName; ?>/js/rotate.js?v=1.39"></script>
                            <h3 style="color: var(--col-secondary);">From weekly meals to elegant dinners — your chef, your kitchen, your rules.</h3>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-12">
                        <div class="slickslider">

                        <?php
                           function limit_words($string, $word_limit) {
                            $words = preg_split('/\s+/', trim($string));
                        
                            if (count($words) > $word_limit) {
                                return implode(' ', array_slice($words, 0, $word_limit)) . ' ....& more';
                            }
                        
                            return $string;
                        }

                             $chefSql = $mysqli->query("SELECT * FROM ppl_chef WHERE chefRegisterDone=1 AND chefActive='Active' AND chefShowInWeb='Yes' AND chefFlag=1 ORDER BY RAND() LIMIT 6");
                            $chefCount    = mysqli_num_rows($chefSql); 
                            if($chefCount > 0) { 
                                while($chefRow = mysqli_fetch_array($chefSql)) {
                                $chefID           = trim($chefRow['chefID']);
                                $chefUniqueID     = trim($chefRow['chefUniqueID']);
                                $chefUsername     = trim($chefRow['chefUsername']);
                              //  $chefUsername     = trim($chefRow['chefEmail']); 
                                $chefFirstName    = trim($chefRow['chefFirstName']); 
                                $chefFirstNameUrl = str_replace(' ', '-', strtolower($chefFirstName)); 
                                $chefFirstNameUrl = clean($chefFirstNameUrl);
                                $chefLastName     = trim($chefRow['chefLastName']); 
                                $chefLastNameUrl = str_replace(' ', '-', strtolower($chefLastName)); 
                                $chefLastNameUrl = clean($chefLastNameUrl);
                                $chefGender       = trim($chefRow['chefGender']);
                                $chefEmail        = trim($chefRow['chefEmail']);
                                $chefPhone        = trim($chefRow['chefPhone']);  
                                    
                                $chefPincode = trim($chefRow['chefPincode']); $pincodeName = ""; 
                                if($chefPincode > 0) {
                                    $pincodeSql  = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$chefPincode' AND postalcodeFlag=1");
                                    $pincodeRow  = mysqli_fetch_array($pincodeSql); 
                                    $pincodeName = $pincodeRow['postalcodeName']; 
                                    $postalcodeArea = $pincodeRow['postalcodeArea']; 
                                } 

                                $chefCityID = trim($chefRow['chefCityID']); $cityName = ""; 
                                if($chefCityID > 0) {
                                    $citySql  = $mysqli->query("SELECT * FROM sm_city WHERE cityID='$chefCityID' AND cityFlag=1");
                                    $cityRow  = mysqli_fetch_array($citySql); 
                                    $cityName = $cityRow['cityName']; 
                                } 

                                $chefInterestedIn   = trim($chefRow['chefInterestedIn']); 
                                $chefHourlyCharges = $chefRow['chefHourlyCharges'];
                                $chefAboutSummary = $chefRow['chefAboutSummary'];
                                $chefMinimumSpend = $chefRow['chefMinimumSpend'];

                                $chefNationality    = $chefRow['chefNationality'];
                                $nationalitySql    = $mysqli->query("SELECT * FROM sm_nationality WHERE nationalityID='$chefNationality' AND nationalityFlag=1");
                                $nationalityRow     = mysqli_fetch_array($nationalitySql); 
                                $nationalityName    = $nationalityRow['nationalityName'];


                                $chefDishesSupported = $chefRow['chefDishesSupported'];
                                $dishesNameAll = '';
                                if($chefDishesSupported != "") {
                                   $chefDishesSupportedArr = json_decode($chefDishesSupported, TRUE);
                                   $dishesName = array();
                                        foreach($chefDishesSupportedArr as $chefDishesSupportedArrVal) {
                                        $dishesSql  = $mysqli->query("SELECT * FROM sm_cuisines WHERE cuisinesID='$chefDishesSupportedArrVal' AND cuisinesFlag=1");
                                        $dishesRow  = mysqli_fetch_array($dishesSql); 
                                        $dishesName[] = $dishesRow['cuisinesName'];
                                    } 
                                   $dishesNameAll = implode(",",$dishesName);
                                }

                                    $dishesNameAllArr = explode(",", $dishesNameAll);
                                    $dishesNameAllFirstThree = array_slice($dishesNameAllArr, 0, 3);
                                    $dishesNameAllShow = implode(",", $dishesNameAllFirstThree);
                                    if (count($dishesNameAllArr) > 3) {
                                        $dishesNameAllShow .= " & more...";
                                    }


                                     $chefUSP    = $chefRow['chefUSP'];
                                       $chefUSPAll = '';
                                       if($chefUSP != "") {
                                           $chefUSPArr = json_decode($chefUSP, TRUE);
                                           $chefUSPName = array();
                                            foreach($chefUSPArr as $chefUSPArrVal) {
                                               $chefuspSql = $mysqli->query("SELECT * FROM sm_chef_usp WHERE chefuspID='$chefUSPArrVal' AND chefuspFlag=1");
                                               $chefuspRow    = mysqli_fetch_array($chefuspSql); 
                                               $chefUSPName[] = $chefuspRow['chefuspName'];
                                            } 
                                           $chefUSPAll = $chefUSPName[0]; //implode(",",$chefUSPName);
                                        }


                                $chefProfilePhotoArr = json_decode($chefRow['chefProfilePhoto'], TRUE);
                                $chefProfilePhoto    = $chefProfilePhotoArr[1];
                                $chefBanner1         = $chefProfilePhotoArr[2];
                                if($chefProfilePhoto == '') {  $chefProfilePhoto = 'no-img-chef.png'; }
                                 if($chefBanner1 == '') {  $chefBanner1 = 'no-img-banner.jpg'; }

                                  $ratingPoints = $ratingPointsAvg = $ratingCleanlinessAvg = $ratingCommunicationAvg = $ratingStorytellingAvg = $ratingCheckCount = 0;
                                    $ratingSqlCheck   = $mysqli->query("SELECT * FROM customer_ratings WHERE chefID='$chefID'");
                                    $ratingCheckCount = mysqli_num_rows($ratingSqlCheck);
                                    if($ratingCheckCount > 0) {
                                        while($ratingRow = mysqli_fetch_array($ratingSqlCheck)) {
                                         $ratingPoints        += $ratingRow['ratingPoints'];
                                         $ratingCleanliness   += $ratingRow['ratingCleanliness'];
                                         $ratingCommunication += $ratingRow['ratingCommunication'];
                                         $ratingStorytelling  += $ratingRow['ratingStorytelling'];
                                        }
                                        $ratingPointsAvg        = $ratingPoints/$ratingCheckCount;

                                        $ratingCleanlinessAvg   = $ratingCleanliness/$ratingCheckCount;
                                        $ratingCommunicationAvg = $ratingCommunication/$ratingCheckCount;
                                        $ratingStorytellingAvg  = $ratingStorytelling/$ratingCheckCount;
                                    }
        
                            ?>
                    <div class="p-1 chef-card" data-url="<?php echo $pgl_chef_profile; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>">

                  <div class="chef-card-inner">
                
                    <!-- FRONT -->
                    <div class="chef-card-front">
                      <img class="img-fluid chef-slider"
                           alt="<?php echo $chefLastName; ?>"
                           loading="lazy"
                           src="<?php echo $urlChefDocumentsLink; ?>/<?php echo $chefProfilePhoto; ?>" />
                
                      <!-- Overlay -->
                      <div class="chef-overlay">
                        <div class="chef-usp">
                          <?php if($chefUSPAll != '') { ?>
                            <span class="text-white fs-small">
                              <em><?php echo $chefUSPAll; ?></em>
                            </span><br>
                          <?php } ?>
                
                          <span style="color: var(--col-secondary);">
                            <?php echo $chefLastName; ?>
                
                            <?php if($ratingPointsAvg > 0) { ?>
                              <span class="float-end text-white fs-small me-3">
                                <?php for($i = 0; $i < $ratingPointsAvg; $i++) { ?>
                                  <i class="fas fa-star"
                                     style="color: var(--col-secondary); font-size: var(--font-smaller);">
                                  </i>
                                <?php } ?>
                              </span>
                            <?php } ?>
                          </span><br>
                
                          <span class="text-white fs-small">
                            <i class="fas fa-location-dot"></i> <?php echo $cityName; ?>
                          </span><br>
                
                          <span class="text-white fs-small">
                            <?php echo $dishesNameAllShow; ?>
                          </span><br>
                
                          <span class="text-white fs-small">
                            Min. Order $<?php echo $chefMinimumSpend; ?>+
                          </span>
                        </div>
                      </div>
                    </div>
                
                    <!-- BACK -->
                    <div class="chef-card-back">
                      <div class="chef-back-content">
                        <h5 class="text-white">
                          <?php echo  $chefLastName; ?>
                        </h5>
                
                        <p class="text-white fs-small">
                          <?php
                            $plainSummary = strip_tags($chefAboutSummary);
                            echo limit_words($plainSummary, 50);
                        

                          ?>
                        </p>

                
                       <span class="chef-profile-cta"><strong>Tap again to view full profile →</strong></span>

                      </div>
                    </div>
                
                  </div>
                </div>









                             <?php } } ?>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-12">
                        <div class="d-flex flex-column align-items-center mt-3">
                            <button
                                type="button"
                                class="btn mb-2"
                                style="var(--col-secondary); width: 12rem;"
                                data-bs-toggle="modal"
                                data-bs-target="#lookingForModal">
                                Find My Local Chef
                            </button>
                        
                            <div class="trust-pill">
                                <i class="fas fa-shield-check"></i>
                                <span>Verified chefs</span>
                                <span class="dot">•</span>
                                <span>Flexible pricing</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- -->
        
        <!-- Section Enquiry -->
        <section class="section section-features py-2">
            <div class="container py-3">
                <div class="d-flex justify-content-center align-items-center">
                <h2 class="display-6 me-4 text-white">Need help in choosing the right Chef?</h2>
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#chefFlowModal" style="width: 16rem;" class="btn btn-light">Get Started</a>
                
                
                </div>
            </div>
        </section>
        
        <!-- Section Party Helpers -->
   <section class="section section-party-helpers">
          <div class="container">
            <div class="section-title text-center mb-4">
              <h2>Party Helpers</h2>
              
               <h3 style="color: var(--col-secondary);">Choose the right level of party assistance for your event</h3>
            </div>
            <div class="party-helpers-wrapper">
        
              <!-- Essentials -->
              <div class="flip-card" data-link="<?= $partyHelperEssentials; ?>">
                <div class="flip-card-inner">
                  <div class="flip-card-front">
                    <img src="assets/img/party-helpers/essentials.webp" alt="Essentials Party Helper" />
                    <h3>Essentials</h3>
                  </div>
                  <div class="flip-card-back">
                    <h3>Essentials</h3>
                    <ul class="card-features">
                      <li>✅ Prepare and beautifully arrange the kitchen counter and dining table for your dinner</li>
                      <li>🍷 Ensure water glasses are filled and the food is warmed, ready to delight your guests</li>
                      <li>👋 Welcome and assist your guests for the first 30 minutes, creating a warm and smooth start to your event</li>
                    </ul>
                    <ul class="card-info">
                      <li><span class="info-dot"></span> <strong>Pricing:</strong> $120</li>
                      <li><span class="info-dot"></span> <strong>Availability:</strong> Austin</li>
                    </ul>
                    <div class="helper-text">Tap again to Book Party Helper</div>
                  </div>
                </div>
              </div>
        
              <!-- Premium -->
              <div class="flip-card" data-link="<?= $partyHelperPremium; ?>">
                <div class="flip-card-inner">
                  <div class="flip-card-front">
                    <img src="assets/img/party-helpers/premium.webp" alt="Premium Party Helper" />
                    <h3>Premium</h3>
                  </div>
                  <div class="flip-card-back">
                    <h3>Premium</h3>
                    <ul class="card-features">
                      <li>✅ Includes all services from Essentials</li>
                      <li>🧽 Keep your kitchen sparkling—counters wiped and dishes neatly cleaned</li>
                      <li>🧹 Floors tidy and trash cleared, so your space is party-ready</li>
                    </ul>
                    <ul class="card-info">
                      <li><span class="info-dot"></span> <strong>Pricing:</strong> $180</li>
                      <li><span class="info-dot"></span> <strong>Availability:</strong> Austin</li>
                    </ul>
                    <div class="helper-text">Tap again to Book Party Helper</div>
                  </div>
                </div>
              </div>
        
              <!-- Signature -->
              <div class="flip-card" data-link="<?= $partyHelperSignature; ?>">
                <div class="flip-card-inner">
                  <div class="flip-card-front">
                    <img src="assets/img/party-helpers/signature.webp" alt="Signature Party Helper" />
                    <h3>Signature</h3>
                  </div>
                  <div class="flip-card-back">
                    <h3>Signature</h3>
                    <ul class="card-features">
                      <li>✅ All Premium services included</li>
                      <li>🧼 Post-party cleanup—relax while we restore your home to perfect condition</li>
                      <li>🎉 Optional luxurious add-ons: grazing tables, charcuterie boards, and elegant table decor</li>
                    </ul>
                    <ul class="card-info">
                      <li><span class="info-dot"></span> <strong>Pricing:</strong> $300</li>
                      <li><span class="info-dot"></span> <strong>Availability:</strong> Austin</li>
                    </ul>
                    <div class="helper-text">Tap again to Book Party Helper</div>
                  </div>
                </div>
              </div>
        
            </div>
          </div>
        </section>




            <!-- End Party Helpers -->

          <!-- Section Our Services -->
        <section class="section section-process">
           <div class="container overflow-visible">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="section-title text-center">
                            <h2>Our Services</h2>
                            <h3>Private Dining  — Your Chef, Your Kitchen</h3>
                        </div>
                    </div>
                </div>
                <div class="d-none d-lg-block">
                    <div class="row justify-content-center">
                        <h4 class="text-center my-3" style="color: var(--col-secondary);">Private Dinner</h4>
                        <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                            <img loading="lazy" alt="Casual comfort dining at home" class="img-fluid" src="assets/img/services/5.webp" style="border: 1px solid var(--col-primary); border-radius: 10px;" alt="Private dining experience with a personal chef cooking a casual comfort meal at home">
                        </div>
                        <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                            <img loading="lazy" alt="Elevated gourmet dining at home" class="img-fluid" src="assets/img/services/6.webp" style="border: 1px solid var(--col-primary); border-radius: 10px;" alt="Private dining experience with a personal chef with an elevated dining at home">
                        </div>
                        <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                            <img loading="lazy" alt="Signature luxury dining at home" class="img-fluid" src="assets/img/services/7.webp" style="border: 1px solid var(--col-primary); border-radius: 10px;" alt="Private dining experience with a personal chef with a luxury dining at home">
                        </div>
                        <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                            <img loading="lazy" alt="Plater party helper at home" class="img-fluid" src="assets/img/services/8.webp" style="border: 1px solid var(--col-primary); border-radius: 10px;" alt="Private dining experience with a personal chef with party helper at home">
                        </div>
                    </div>
                    
                   
                </div>
               <div class="d-block d-lg-none">
                        <h4 class="text-center my-3" style="color: var(--col-secondary);">
                            Private Dinner
                        </h4>
                    
                       <div class="services-slider">
                            <div><img src="assets/img/services/5.webp" class="img-fluid service-card" alt="Private dining experience with a personal chef cooking a casual comfort meal at home"></div>
                            <div><img src="assets/img/services/6.webp" class="img-fluid service-card" alt="Private dining experience with a personal chef with an elevated dining at home"></div>
                            <div><img src="assets/img/services/7.webp" class="img-fluid service-card" alt="Private dining experience with a personal chef with a luxury dining at home"></div>
                            <div><img src="assets/img/services/8.webp" class="img-fluid service-card" alt="Private dining experience with a personal chef with party helper at home"></div>
                        </div>

                    </div>

                <!--<div class="d-flex flex-wrap justify-content-center mt-3">
                    <button type="button" class="btn me-2 mb-3" style="var(--col-secondary); width: 12rem;" data-bs-toggle="modal" data-bs-target="#lookingForModal">Find My Local Chef</button>
                    <a class="btn mb-3" style="var(--col-secondary); width: 10rem;" href="<?php echo $pgl_request_form; ?>">Get Started</a>
                </div> -->
            </div>
        </section>
        <!---->
        
  <!-- Add-on Party Experiences Section -->
<!-- Add-on Party Experiences Section -->
<section class="section section-experiences">
  <div class="container overflow-visible">
    <div class="section-title text-center">
      <h2>Turn Dinner Into an Experience</h2>
      
       <h3 style="color: var(--col-secondary);">Add live entertainment to your chef booking</h3>
    </div>

    <div class="experience-slider">

      <!-- Magician (Live) -->
      <div class="experience-card">
        <div class="experience-card-inner">

          <!-- Front -->
          <div class="experience-card-front">
            <img src="assets/img/experiences/Magician.webp" alt="Magician" loading="lazy" />
            <div class="experience-overlay">
              <h5>Magician</h5>
              <span>Perfect for birthdays & celebrations</span>
            </div>
          </div>

          <!-- Back -->
          <div class="experience-card-back">
            <h5>Magician</h5>
            <p>
              Curated magic performances tailored to your guests, theme, and
              occasion.
            </p>
            <ul>
              <li><strong>Starting from:</strong> $750</li>
              <li><strong>Availability:</strong> Greater Austin Area</li>
            </ul>
            <span class="flip-hint">Tap to go back</span>
          </div>

        </div>
      </div>

<!-- Photographer (Coming Soon) -->
      <div class="experience-card">
        <div class="experience-card-inner">

          <div class="experience-card-front">
            <img src="assets/img/experiences/photographer.webp" alt="Poet" loading="lazy" />
            <div class="experience-overlay">
              <h5>Photographers</h5>
              <span>Picture-Perfect Memories</span>
            </div>
           
          </div>

          <div class="experience-card-back">
            <h5>Photographers</h5>
            <p>
              Capture every smile, candid moment, and special detail with professional photography tailored to your event.
            </p>
            <ul>
              <li><strong>Starting from:</strong> $175</li>
              <li><strong>Availability:</strong> Greater Austin Area</li>
            </ul>
            <span class="flip-hint">Tap to go back</span>
          </div>

        </div>
      </div>
      <!-- Violinist (Coming Soon) -->
      <div class="experience-card coming-soon">
        <div class="experience-card-inner">

          <div class="experience-card-front">
            <img src="assets/img/experiences/violnist.webp" alt="Violinist" loading="lazy" />
            <div class="experience-overlay">
              <h5>Live Violinist</h5>
              <span>Elegant & romantic evenings</span>
            </div>
            <div class="coming-soon-badge">
              <span>Coming Soon</span>
            </div>
          </div>

          <div class="experience-card-back">
            <h5>Live Violinist</h5>
            <p>
              Sophisticated live violin performances perfect for intimate
              dinners and celebrations.
            </p>
            <ul>
              <li><strong>Starting from:</strong> TBD</li>
              <li><strong>Availability:</strong> Coming Soon</li>
            </ul>
            <span class="flip-hint">Tap to go back</span>
          </div>

        </div>
      </div>

      <!-- Dancers (Coming Soon) -->
      <div class="experience-card coming-soon">
        <div class="experience-card-inner">

          <div class="experience-card-front">
            <img src="assets/img/experiences/dancers.webp" alt="Dancers" loading="lazy" />
            <div class="experience-overlay">
              <h5>Live Dancers</h5>
              <span>Elegant & vibrant evenings</span>
            </div>
            <div class="coming-soon-badge">
              <span>Coming Soon</span>
            </div>
          </div>

          <div class="experience-card-back">
            <h5>Live Dancers</h5>
            <p>
              High-energy dance performances customized to your event vibe.
            </p>
            <ul>
              <li><strong>Starting from:</strong> TBD</li>
              <li><strong>Availability:</strong> Coming Soon</li>
            </ul>
            <span class="flip-hint">Tap to go back</span>
          </div>

        </div>
      </div>

      

      <!-- & More -->
      <div class="experience-card experience-more">
        <div class="experience-more-content">
          <h5>& more</h5>
          <span>Surprise experiences available</span>
        </div>
      </div>

    </div>
  </div>
</section>


    
    <!--Add on party Experiences-->

        
        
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
                <div class="d-none d-lg-block">
                    <div class="row justify-content-center">
                        <div class="col-xl-2 col-md-3 col-sm-6 how-works mb-3">
                            <img src="assets/img/steps/1.png" class="img-fluid how-card" style="border: 1px solid var(--col-primary); border-radius: 10px;" alt="how platesfull works">
                        </div>
                        <div class="col-xl-2 col-md-3 col-sm-6 how-works mb-3">
                            <img src="assets/img/steps/2.png" class="img-fluid how-card" style="border: 1px solid var(--col-primary); border-radius: 10px;" alt="how platesfull works">
                        </div>
                        <div class="col-xl-2 col-md-3 col-sm-6 how-works mb-3">
                            <img src="assets/img/steps/3.png" class="img-fluid how-card" style="border: 1px solid var(--col-primary); border-radius: 10px;" alt="how platesfull works">
                        </div>
                        <div class="col-xl-2 col-md-3 col-sm-6 how-works mb-3">
                            <img src="assets/img/steps/4.png" class="img-fluid how-card" style="border: 1px solid var(--col-primary); border-radius: 10px;" alt="how platesfull works">
                        </div>
                        <div class="col-xl-2 col-md-3 col-sm-6 how-works mb-3">
                            <img src="assets/img/steps/5.png" class="img-fluid how-card" style="border: 1px solid var(--col-primary); border-radius: 10px;" alt="how platesfull works">
                        </div>
                        <div class="col-xl-2 col-md-3 col-sm-6 how-works mb-3">
                            <img src="assets/img/steps/6.png" class="img-fluid how-card" style="border: 1px solid var(--col-primary); border-radius: 10px;" alt="how platesfull works">
                        </div>
                    </div>
                </div>

                
                <div class="d-block d-lg-none">
                    <div class="how-slider">
                        <div><img src="assets/img/steps/1.png" class="img-fluid how-card" alt="how platesfull works"></div>
                        <div><img src="assets/img/steps/2.png" class="img-fluid how-card" alt="how platesfull works"></div>
                        <div><img src="assets/img/steps/3.png" class="img-fluid how-card" alt="how platesfull works"></div>
                        <div><img src="assets/img/steps/4.png" class="img-fluid how-card" alt="how platesfull works"></div>
                        <div><img src="assets/img/steps/5.png" class="img-fluid how-card" alt="how platesfull works"></div>
                        <div><img src="assets/img/steps/6.png" class="img-fluid how-card" alt="how platesfull works"></div>
                    </div>
                </div>


            </div>
        </section>
        <!---->

        
        
         <!-- Section Why Platesfull -->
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
            
                    <!-- Desktop Grid -->
                    <div class="d-none d-lg-flex row justify-content-center">
                        <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                            <img class="img-fluid" alt="Why choose Platesfull" loading="lazy" src="assets/img/why-platesfull/why-platesfull-1.webp" style="border: 1px solid var(--col-primary);border-radius: 10px;" alt="Why Choose Platesfull as a Personal Chef Service">
                        </div>
                        <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                            <img class="img-fluid" alt="Why choose Platesfull" loading="lazy" src="assets/img/why-platesfull/why-platesfull-2.webp" style="border: 1px solid var(--col-primary);border-radius: 10px;" alt="Why Choose Platesfull as a Personal Chef Service">
                        </div>
                        <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                            <img class="img-fluid" alt="Why choose Platesfull" loading="lazy" src="assets/img/why-platesfull/why-platesfull-3.webp" style="border: 1px solid var(--col-primary);border-radius: 10px;" alt="Why Choose Platesfull as a Personal Chef Service">
                        </div>
                        <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                            <img class="img-fluid" alt="Why choose Platesfull" loading="lazy" src="assets/img/why-platesfull/why-platesfull-4.webp" style="border: 1px solid var(--col-primary);border-radius: 10px;" alt="Why Choose Platesfull as a Personal Chef Service">
                        </div>
                    </div>
            
                    <!-- Mobile -->
                    <div class="d-block d-lg-none">
                        
                    
                        <div class="why-slider">
                            <div>
                                <img src="assets/img/why-platesfull/why-platesfull-1.webp" class="img-fluid why-card" alt="Why Choose Platesfull as a Personal Chef Service">
                            </div>
                            <div>
                                <img src="assets/img/why-platesfull/why-platesfull-2.webp" class="img-fluid why-card" alt="Why Choose Platesfull as a Personal Chef Service">
                            </div>
                            <div>
                                <img src="assets/img/why-platesfull/why-platesfull-3.webp" class="img-fluid why-card" alt="Why Choose Platesfull as a Personal Chef Service">
                            </div>
                            <div>
                                <img src="assets/img/why-platesfull/why-platesfull-4.webp" class="img-fluid why-card" alt="Why Choose Platesfull as a Personal Chef Service">
                            </div>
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


        
        
        
        <!---->
        
        <!-- Section Stat Counter -->
        <section class="section section-features">
            <div class="container">
                <div class="row">
                    <?php $statCount = array(); $s = 1;
                            $statSql = $mysqli->query("SELECT * FROM stat_counter");
                            While($statRow = mysqli_fetch_array($statSql)) {
                                $statCount[$s] = $statRow['statCount'];  $s++; } ?>
                    <div class="column col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-3">
                        <div class="features-content">
                            <div class="features-icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <div class="features-text">
                                <h4><?php echo $statCount[1]; ?>+</h4>
                                <p>Verified & trained chefs</p>
                            </div>
                        </div>
                    </div>
                    <div class="column col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-3">
                        <div class="features-content">
                            <div class="features-icon">
                                <i class="fas fa-house-user"></i>
                            </div>
                            <div class="features-text">
                                <h4 class="title"><?php echo $statCount[2]; ?>+</h4>
                                <p>Households served</p>
                            </div>
                        </div>
                    </div>
                    <div class="column col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-3">
                        <div class="features-content">
                            <div class="features-icon">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <div class="features-text">
                                <h4 class="title"><?php echo $statCount[3]; ?>+</h4>
                                <p>Meals cooked with love</p>
                            </div>
                        </div>
                    </div>
                    <div class="column col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-3">
                        <div class="features-content">
                            <div class="features-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="features-text">
                                <h4 class="title"><?php echo $statCount[4]; ?>+</h4>
                                <p>Guests Served</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!---->
        
        <!-- Section Cuisines 
        <section class="section section-cuisines">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="section-title">
                            
                            <h2>Our Top Menus</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                <?php
                    $c = 1;
                    $cravingSql = $mysqli->query("SELECT * FROM craving_for ORDER BY cravingID ASC");
                    While($cravingRow = mysqli_fetch_array($cravingSql)) {
                        $cravingID        = $cravingRow['cravingID'];
                        $cravingCuisineID = $cravingRow['cravingCuisineID'];
                        $cuisinesNameSql  = $mysqli->query("SELECT * FROM sm_cuisines WHERE cuisinesID=$cravingCuisineID");
                        $cuisinesNameRow  = mysqli_fetch_array($cuisinesNameSql);
                        $cuisinesName     = $cuisinesNameRow['cuisinesName'];
                        $cuisinesNameUrl  = str_replace(' ', '-', strtolower($cuisinesName)); 
                        
                        $cuisineIDSearchQuery = '(chefDishesSupported LIKE'."'%". '"' .$cravingCuisineID. '"' ."%') AND"; 
                        //$idishSearchSql        = $mysqli->query("SELECT * FROM individual_dish id JOIN ppl_chef pc ON id.chefID = pc.chefID WHERE id.idishCuisine=$cravingCuisineID AND id.idishActive = 'Active' AND id.idishStatus = 1 AND id.idishFlag = 1 AND pc.chefRegisterDone = 1 AND pc.chefActive = 'Active' AND pc.chefShowInWeb = 'Yes' AND pc.chefFlag = 1");

                          $idishSearchSql = $mysqli->query("SELECT * FROM party_menu pm JOIN ppl_chef pc ON pm.chefID = pc.chefID WHERE (pm.partymenuCuisine=$cravingCuisineID) AND pm.partymenuActiveStatus='Active' AND pm.partymenuFlag=1 AND pc.chefRegisterDone = 1 AND pc.chefActive = 'Active' AND pc.chefShowInWeb = 'Yes' AND pc.chefFlag = 1");

                        $idishSearchCount    = mysqli_num_rows($idishSearchSql); 
                        
                        $cravingImage1      = $cravingRow['cravingImage1'];
                        $cravingImage2      = $cravingRow['cravingImage2'];
                ?>
                    <?php if($c < 5) { ?>
                    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 d-none d-lg-block">
                        <div class="food-item">
                            <div id="carousel<?php echo $c; ?>" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <a style="cursor: pointer;" onclick='javacript: document.getElementById("ourtopmenusSearch").value = <?php echo $cravingCuisineID; ?>; document.getElementById("searchByCuisines").submit();'>
                                             
                                            <img loading="lazy"  alt="Top Menus prepared by Personal Chefs at Platesfull" class="d-block w-100" src="<?php echo $urlCMSImagesLink; ?>/<?php echo $cravingImage1; ?>">
                                        </a>
                                    </div>
                                    <div class="carousel-item">
                                       
                                        <a style="cursor: pointer;" onclick='javacript: document.getElementById("ourtopmenusSearch").value = <?php echo $cravingCuisineID; ?>; document.getElementById("searchByCuisines").submit();'>
                                            <img loading="lazy"  alt="Top Menus prepared by Personal Chefs at Platesfull" src="<?php echo $urlCMSImagesLink; ?>/<?php echo $cravingImage2; ?>">
                                        </a>
                                    </div>
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carousel<?php echo $c; ?>" data-bs-slide="prev">
                                    <img  alt="Top Menus prepared by Personal Chefs at Platesfull"  src="assets/svg/svg-left-arrow.svg">
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carousel<?php echo $c; ?>" data-bs-slide="next">
                                    <img  alt="Top Menus prepared by Personal Chefs at Platesfull"  src="assets/svg/svg-right-arrow.svg">
                                </button>
                            </div>
                            <a class="bg-warning" style="font-size: small; height: auto; cursor: pointer;" onclick='javacript: document.getElementById("ourtopmenusSearch").value = <?php echo $cravingCuisineID; ?>; document.getElementById("searchByCuisines").submit();'><?php echo $cuisinesName; ?>
                                <span>(<?php echo $idishSearchCount; ?>)</span>
                            </a>
                        </div>
                    </div>
                <?php } $c++; } ?>
                </div>
                
                <div class="row d-block d-lg-none">
                    <div class="col-xl-12">
                        <div class="sscuisine">
                             <?php
                                $cravingSql = $mysqli->query("SELECT * FROM craving_for ORDER BY cravingID ASC");
                                While($cravingRow = mysqli_fetch_array($cravingSql)) {
                                    $cravingID        = $cravingRow['cravingID'];
                                    $cravingCuisineID = $cravingRow['cravingCuisineID'];
                                    $cuisinesNameSql  = $mysqli->query("SELECT * FROM sm_cuisines WHERE cuisinesID=$cravingCuisineID");
                                    $cuisinesNameRow  = mysqli_fetch_array($cuisinesNameSql);
                                    $cuisinesName     = $cuisinesNameRow['cuisinesName'];
                                    $cuisinesNameUrl  = str_replace(' ', '-', strtolower($cuisinesName)); 
                                    
                                    $cuisineIDSearchQuery = '(chefDishesSupported LIKE'."'%". '"' .$cravingCuisineID. '"' ."%') AND"; 
                                  //  $idishSearchSql        = $mysqli->query("SELECT * FROM individual_dish id JOIN ppl_chef pc ON id.chefID = pc.chefID WHERE id.idishCuisine=$cravingCuisineID AND id.idishActive = 'Active' AND id.idishStatus = 1 AND id.idishFlag = 1 AND pc.chefRegisterDone = 1 AND pc.chefActive = 'Active' AND pc.chefShowInWeb = 'Yes' AND pc.chefFlag = 1");

                                       $idishSearchSql = $mysqli->query("SELECT * FROM party_menu pm JOIN ppl_chef pc ON pm.chefID = pc.chefID WHERE (pm.partymenuCuisine=$cravingCuisineID) AND pm.partymenuActiveStatus='Active' AND pm.partymenuFlag=1 AND pc.chefRegisterDone = 1 AND pc.chefActive = 'Active' AND pc.chefShowInWeb = 'Yes' AND pc.chefFlag = 1");

                                    $idishSearchCount    = mysqli_num_rows($idishSearchSql); 
                                    
                                    $cravingImage1      = $cravingRow['cravingImage1'];
                                    $cravingImage2      = $cravingRow['cravingImage2'];
                            ?>
                                <div class="p-1">
                                    <a style="cursor: pointer;" onclick='javacript: document.getElementById("ourtopmenusSearch").value = <?php echo $cravingCuisineID; ?>; document.getElementById("searchByCuisines").submit();'>
                                        <img loading="lazy"  alt="Top Menus prepared by Personal Chefs at Platesfull" class="img-fluid rounded" src="<?php echo $urlCMSImagesLink; ?>/<?php echo $cravingImage1; ?>">
                                        <p class="bg-warning rounded-bottom" style="position: relative; bottom: 20px; text-align: center;"><?php echo $cuisinesName; ?> <span style="font-size: small;">(<?php echo $idishSearchCount; ?>)</span></p>
                                    </a>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                
                <form name="searchByCuisines" id="searchByCuisines" action="<?php echo $pgl_our_menus; ?>" method="POST">
                    <input type="hidden" name="ourtopmenusSearch" id="ourtopmenusSearch" value="All">
                </form>
                
            </div>
        </section>
       -->
        
        <!-- Section Promo Videos 
        <section class="section section-blog">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="section-title text-center">
                            <span>Promotions & How-to's</span>
                            <h2>Our Videos</h2>
                        </div>
                    </div>
                </div>
                
                <div class="row justify-content-center">
                    <div class="col-lg-4 d-none d-lg-block">
                        <div class="blog-item" style="height: 375px;">
                            <div class="blog-img">
                                <div class="vcontainer">
                                    <iframe class="responsive-iframe" src="<?php echo $homePageVideoLink1; ?>" allowfullscreen></iframe>
                                </div>
                            </div>
                            <div class="blog-content p-3" style="gap: unset;">
                                <h5 class="fs-6" style="color:var(--col-secondary);"><?php echo $homePageVideoTitle1; ?></h5>
                                <p style="font-size: small; color:var(--col-primary);"><?php echo $homePageVideoDescription1; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 d-none d-lg-block">
                        <div class="blog-item" style="height: 375px;">
                            <div class="blog-img">
                                <div class="vcontainer">
                                     <iframe class="responsive-iframe" src="<?php echo $homePageVideoLink2; ?>" allowfullscreen></iframe>
                                </div>
                            </div>
                            <div class="blog-content p-3" style="gap: unset;">
                                <h5 class="fs-6" style="color:var(--col-secondary);"><?php echo $homePageVideoTitle2; ?></h5>
                                <p style="font-size: small; color:var(--col-primary);"><?php echo $homePageVideoDescription2; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 d-none d-lg-block">
                        <div class="blog-item" style="height: 375px;">
                            <div class="blog-img">
                                <div class="vcontainer">
                                     <iframe class="responsive-iframe" src="<?php echo $homePageVideoLink3; ?>" allowfullscreen></iframe>
                                </div>
                            </div>
                            <div class="blog-content p-3" style="gap: unset;">
                                <h5 class="fs-6" style="color:var(--col-secondary);"><?php echo $homePageVideoTitle3; ?></h5>
                                <p style="font-size: small; color:var(--col-primary);"><?php echo $homePageVideoDescription3; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row d-block d-lg-none">
                    <div class="col-xl-12">
                        <div class="ssvideo">
                            <div class="p-1">
                                <div class="blog-item" style="height: 350px;">
                                    <div class="blog-img">
                                        <div class="vcontainer">
                                             <iframe class="responsive-iframe" loading="lazy" src="<?php echo $homePageVideoLink1; ?>" allowfullscreen></iframe>
                                        </div>
                                    </div>
                                    <div class="blog-content p-3" style="gap: unset;">
                                        <h5 class="fs-6 mb-2" style="color:var(--col-secondary); line-height: 1.25rem;"><?php echo $homePageVideoTitle1; ?></h5>
                                        <p style="font-size: small; color:var(--col-primary);"><?php echo $homePageVideoDescription1; ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="p-1">
                                <div class="blog-item" style="height: 350px;">
                                    <div class="blog-img">
                                        <div class="vcontainer">
                                             <iframe class="responsive-iframe" loading="lazy" src="<?php echo $homePageVideoLink2; ?>" allowfullscreen></iframe>
                                        </div>
                                    </div>
                                    <div class="blog-content p-3" style="gap: unset;">
                                        <h5 class="fs-6 mb-2" style="color:var(--col-secondary); line-height: 1.25rem;"><?php echo $homePageVideoTitle2; ?></h5>
                                        <p style="font-size: small; color:var(--col-primary);"><?php echo $homePageVideoDescription2; ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="p-1">
                                <div class="blog-item" style="height: 350px;">
                                    <div class="blog-img">
                                        <div class="vcontainer">
                                             <iframe class="responsive-iframe" loading="lazy" src="<?php echo $homePageVideoLink3; ?>" allowfullscreen></iframe>
                                        </div>
                                    </div>
                                    <div class="blog-content p-3" style="gap: unset;">
                                        <h5 class="fs-6 mb-2" style="color:var(--col-secondary); line-height: 1.25rem;"><?php echo $homePageVideoTitle3; ?></h5>
                                        <p style="font-size: small; color:var(--col-primary);"><?php echo $homePageVideoDescription3; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </section>
      -->
        
        <!-- Section Blog-->
        <section class="section section-blog">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="section-title text-center">
                            <span>News & Blogs</span>
                            <h2>Our Latest News Feed</h2>
                            <p>Tips for hosting a dinner party: Receipe drops form celebrity chefs, top tips for alfresco <br> dining, favourite dinner party games and much more</p>
                        </div>
                    </div>
                </div>
                <!-- show only larger devices -->
                <div class="row justify-content-center">
                    <?php
                    $blogSql = $mysqli->query("SELECT * FROM blog WHERE blogActive='Online' AND blogFlag=1 ORDER BY RAND() LIMIT 3");
                    $blogSqlCount = mysqli_num_rows($blogSql);
                    if($blogSqlCount > 0) {
                        while($blogRow      = mysqli_fetch_array($blogSql)) {
                            $blogID       = trim($blogRow['blogID']);
                            $blogUniqueID = trim($blogRow['blogUniqueID']);
                            $blogTitle    = trim($blogRow['blogTitle']);

                            $blogTitleUrl = str_replace(' ', '-', strtolower($blogTitle)); 
                            $blogTitleUrl = clean($blogTitleUrl);

                            $blogCategory     = trim($blogRow['blogCategory']);
                            $bcSql  = $mysqli->query("SELECT * FROM sm_blog_category WHERE blogcategoryID=$blogCategory");
                            $bcRow            = mysqli_fetch_array($bcSql);
                            $blogcategoryID   = trim($bcRow['blogcategoryID']);
                            $blogcategoryName = trim($bcRow['blogcategoryName']); 

                            $blogLink    = trim($blogRow['blogLink']);
                            $blogDate    = date_create($blogRow['blogDate']);
                            $blogDate    = date_format($blogDate, 'd-M-Y');

                            $blogImage   = trim($blogRow['blogImage']);
                            $blogActive  = trim($blogRow['blogActive']);

                            $blogDetails = trim($blogRow['blogDetails']);
                            $blogAuthor  = trim($blogRow['blogAuthor']);  

                            // echo $_SERVER['DOCUMENT_ROOT'];

                            $imagePath        = $urlCMSImagesLink.'/'.$blogImage; 

                            if(file_exists($_SERVER['DOCUMENT_ROOT']."/cms-images/".$blogImage)) {
                               $imagePath = $urlCMSImagesLink.'/'.$blogImage;
                            }
                            if($blogImage == '' || (!file_exists($_SERVER['DOCUMENT_ROOT']."/cms-images/".$blogImage))) {
                                $imagePath = $urlNoImagesLink.'/no-image-blog.png';
                            }
                    ?>
                   <div class="col-lg-4 d-none d-lg-block">
                        <div class="blog-item" style="height: 390px;"> <!-- FIXED HERE -->
                            
                            <div class="blog-img">
                                <a href="<?php echo $pgl_blog_details; ?>/<?php echo $blogTitleUrl; ?>/<?php echo $blogUniqueID; ?>"
                                    class="blog-image-link">
                                    <img class="img-thumbnail"
                                         alt="<?php echo $blogTitle; ?>"
                                         loading="lazy"
                                         src="<?php echo $imagePath; ?>">
                                </a>
                            </div>
                    
                            <div class="blog-content p-3" style="gap: unset;">
                                <ul>
                                    <li><i class="far fa-calendar-check"></i> <?php echo $blogDate; ?></li>
                                    <li><i class="far fa-user-circle"></i> by <?php echo $blogAuthor; ?></li>
                                </ul>
                    
                                <a class="m-2 blog-title-link"
                                   href="<?php echo $pgl_blog_details; ?>/<?php echo $blogTitleUrl; ?>/<?php echo $blogUniqueID; ?>">
                                    <h5 class="fs-6 my-2"><?php echo $blogTitle; ?></h5>
                                </a>
                            </div>
                    
                        </div>
                    </div>
                <?php } } ?>
                </div>
                
                <!-- show only mobile devices -->
                <div class="row d-block d-lg-none">
                    <div class="col-xl-12">
                        <div class="ssblog">
                            <?php
                            $i = 0;
                            $blogSql = $mysqli->query("SELECT * FROM blog WHERE blogActive='Online' AND blogFlag=1 ORDER BY RAND() LIMIT 3");
                            $blogSqlCount = mysqli_num_rows($blogSql);
                            if($blogSqlCount > 0) {
                                while($blogRow      = mysqli_fetch_array($blogSql)) {
                                    $blogID       = trim($blogRow['blogID']);
                                    $blogUniqueID = trim($blogRow['blogUniqueID']);
                                    $blogTitle    = trim($blogRow['blogTitle']);
        
                                    $blogTitleUrl = str_replace(' ', '-', strtolower($blogTitle)); 
                                    $blogTitleUrl = clean($blogTitleUrl);
        
                                    $blogCategory     = trim($blogRow['blogCategory']);
                                    $bcSql  = $mysqli->query("SELECT * FROM sm_blog_category WHERE blogcategoryID=$blogCategory");
                                    $bcRow            = mysqli_fetch_array($bcSql);
                                    $blogcategoryID   = trim($bcRow['blogcategoryID']);
                                    $blogcategoryName = trim($bcRow['blogcategoryName']); 
        
                                    $blogLink    = trim($blogRow['blogLink']);
                                    $blogDate    = date_create($blogRow['blogDate']);
                                    $blogDate    = date_format($blogDate, 'd-M-Y');
        
                                    $blogImage   = trim($blogRow['blogImage']);
                                    $blogActive  = trim($blogRow['blogActive']);
        
                                    $blogDetails = trim($blogRow['blogDetails']);
                                    $blogAuthor  = trim($blogRow['blogAuthor']);  
        
                                    // echo $_SERVER['DOCUMENT_ROOT'];
        
                                    $imagePath        = $urlCMSImagesLink.'/'.$blogImage; 
        
                                    if(file_exists($_SERVER['DOCUMENT_ROOT']."/cms-images/".$blogImage)) {
                                       $imagePath = $urlCMSImagesLink.'/'.$blogImage;
                                    }
                                    if($blogImage == '' || (!file_exists($_SERVER['DOCUMENT_ROOT']."/cms-images/".$blogImage))) {
                                        $imagePath = $urlNoImagesLink.'/no-image-blog.png';
                                    }
                            ?>
                            
                            <div class="p-1">
                            <div class="blog-item" style="height: 390px;">
                                
                                <!-- Make this entire image area clickable -->
                                <a href="<?php echo $pgl_blog_details; ?>/<?php echo $blogTitleUrl; ?>/<?php echo $blogUniqueID; ?>"
                                   class="blog-image-link" 
                                   style="text-decoration:none; color:inherit;">
                                    <div class="blog-img">
                                        <img class="img-thumbnail" 
                                             alt="<?php echo $blogTitle; ?>" 
                                             loading="lazy" 
                                             src="<?php echo $imagePath; ?>">
                                       
                                    </div>
                                </a>
                        
                                <div class="blog-content p-3" style="gap: unset;">
                                    <ul>
                                        <li><span style="color:var(--col-secondary);"><i class="far fa-calendar-check"></i></span><span style="font-size: smaller;"><?php echo $blogDate; ?></span></li>
                                        <li><span style="color:var(--col-secondary);"><i class="far fa-user-circle"></i></span><span style="font-size: smaller;">by <?php echo $blogAuthor; ?></span></li>
                                    </ul>
                        
                                    <!-- Title also clickable -->
                                    <a class="m-2 blog-title-link"
                                       href="<?php echo $pgl_blog_details; ?>/<?php echo $blogTitleUrl; ?>/<?php echo $blogUniqueID; ?>">
                                        <h5 class="fs-6 my-2"><?php echo $blogTitle; ?></h5>
                                    </a>
                                </div>
                            </div>
                          </div>
                            <?php $i++; } } ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-12">
                        <div class="chef-item-btn">
                            <a class="btn" href="<?php echo $pgl_blog_listing; ?>">Explore all<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

            </div>
        </section>
        <!---->

        <!-- Section Testimonial -->
        <section class="section section-testimonial">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-6">
                        <div class="section-title">
                            <span>Our Testimonials</span>
                            <h2>What Our Customers Think And <br> Say About Platesfull</h2>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="testimonial-nav">
                            <button class="testimonial-nav-prev"><i class="fas fa-arrow-left"></i></button>
                            <button class="testimonial-nav-next"><i class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
                <div class="swiper-container">
                    <div class="swiper-wrapper">
                    <?php
                    $i = 1;
                    $testimonialSql = $mysqli->query("SELECT * FROM testimonial WHERE testimonialActive='Online' AND testimonialFlag=1 ORDER BY testimonialID DESC");
                    $testimonialSqlCount = mysqli_num_rows($testimonialSql);
                    if($testimonialSqlCount > 0) {
                        while($testimonialRow    = mysqli_fetch_array($testimonialSql)){
                            $testimonialID           = trim($testimonialRow['testimonialID']);
                            $testimonialPersonName   = trim($testimonialRow['testimonialPersonName']);
                            $testimonialProfileTitle = trim($testimonialRow['testimonialProfileTitle']);
                            $testimonialTitle        = trim($testimonialRow['testimonialTitle']);
                            $testimonialMessage      = trim($testimonialRow['testimonialMessage']);
                            $testimonialRating       = trim($testimonialRow['testimonialRating']); 
                            $testimonialImage        = trim($testimonialRow['testimonialImage']);
                            $testimonialActive       = trim($testimonialRow['testimonialActive']);
                            $testimonialCreatedDate  = trim($testimonialRow['testimonialCreatedDate']); ?>
                        <div class="swiper-slide">
                            <div class="testimonial-item">
                                <div class="testimonial-item-header">
                                    <div>
                                        <h5> <?php echo $testimonialTitle; ?></h5>
                                        <div>
                                            <?php for($s=1;$s<=$testimonialRating;$s++) { ?><i class="fas fa-star"></i><?php } ?>
                                        </div>
                                    </div>
                                   <div>
                                        <i class="fas fa-quote-right quote-icon"></i>
                                   </div>
                                </div>
                                <div class="testimonial-item-content" style="overflow: auto; scrollbar-width: thin; scrollbar-color: var(--col-primary) var(--col-secondary);">
                                    <p>“<?php echo $testimonialMessage; ?>”</p>
                                </div>
                                <div class="testimonial-item-footer">
                                    <div>
                                        <?php if($testimonialImage != '') { ?>
                                        <img class="img-thumbnail" alt="Customers feedback about Platesfull"  loading="lazy" src="<?php echo $urlCMSImagesLink; ?>/<?php echo $testimonialImage; ?>">
                                        <?php } ?>
                                    </div>
                                    <div>
                                        <h5><?php echo $testimonialPersonName; ?></h5>
                                        <span><?php echo $testimonialProfileTitle; ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } } ?>
                    </div>
                </div>
            </div>
        </section>
        <!---->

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
                        <img src="/assets/img/logo/logo-rounded.png" alt="Platesfull" onclick="location.href = '<?php echo $domainName; ?>';" style="cursor: pointer; max-width: 6rem;">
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
                              <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                <input type="text" name="website" value="" style="display:none">

            
                            <!-- Progress -->
                            <div class="text-center small text-muted mb-4">
                              Step <span id="stepCount">1</span> of 10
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
                              <h4>For how many guests?</h4>
                              <div class="row g-3 mt-2">
                                <div class="col-6">
                                  <label class="guest-option d-flex align-items-center justify-content-center p-2 rounded border">
                                    <input type="radio" name="guests" value="2" required>
                                    <span>2 guests ($130+ per person)</span>
                                  </label>
                                </div>
                                <div class="col-6">
                                  <label class="guest-option d-flex align-items-center justify-content-center p-2 rounded border">
                                    <input type="radio" name="guests" value="3-5">
                                    <span>3–5 guests ($115+ per person)</span>
                                  </label>
                                </div>
                                <div class="col-6">
                                  <label class="guest-option d-flex align-items-center justify-content-center p-2 rounded border">
                                    <input type="radio" name="guests" value="6-10">
                                    <span>6–10 guests ($100+ per person)</span>
                                  </label>
                                </div>
                                <div class="col-6">
                                  <label class="guest-option d-flex align-items-center justify-content-center p-2 rounded border">
                                    <input type="radio" name="guests" value="11-20">
                                    <span>11–20 guests ($90+ per person)</span>
                                  </label>
                                </div>
                                <div class="col-6">
                                  <label class="guest-option d-flex align-items-center justify-content-center p-2 rounded border">
                                    <input type="radio" name="guests" value="20+">
                                    <span>20+ guests ($80+ per person)</span>
                                  </label>
                                </div>
                              </div>
                            </div>
            
                            <!-- Step 5 -->
                            <div class="step" data-step="5">
                              <h4>Meal timing</h4>
                            
                              <label class="option-card"><input type="radio" name="meal_time" value="Brunch"> Brunch</label>
                              <label class="option-card"><input type="radio" name="meal_time" value="Lunch"> Lunch</label>
                              <label class="option-card"><input type="radio" name="meal_time" value="Dinner"> Dinner</label>
                            </div>
            
                            <!-- Step 6 -->
                            <div class="step" data-step="6">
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
            
                            <!-- Step 7 -->
                            <div class="step" data-step="7">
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
            
                            <!-- Step 8 -->
                            <div class="step" data-step="8">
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
                             <!-- Step 9 -->
                           <!-- Step 9 -->
                            <div class="step" data-step="9">
                              <h4>What is your Budget? <small>(per person)</small></h4>
                            
                              <div class="row g-3 mt-2">
                                <div class="col-6">
                                  <label class="option-card">
                                    <input type="checkbox" name="budget[]" value="50-75">
                                    <span>$50 – $75</span>
                                  </label>
                                </div>
                                <div class="col-6">
                                  <label class="option-card">
                                    <input type="checkbox" name="budget[]" value="75-100">
                                    <span>$75 – $100</span>
                                  </label>
                                </div>
                                <div class="col-6">
                                  <label class="option-card">
                                    <input type="checkbox" name="budget[]" value="100-150">
                                    <span>$100 – $150</span>
                                  </label>
                                </div>
                                <div class="col-6">
                                  <label class="option-card">
                                    <input type="checkbox" name="budget[]" value="150+">
                                    <span>$150+</span>
                                  </label>
                                </div>
                              </div>
                            </div>



                            <!-- Step 10 -->
                            <div class="step" data-step="10">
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


   

    
        
    
    
    <!-- Section Modal -->
        <div id="popad" class="modal fade" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-body p-3">
                        <div class="w-100 float-end">
                            <button type="button" class="btn-close float-end" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="row p-3">
                            <div class="col-md-6 col-sm-12">
                                <a href="<?php echo $offertextLinkArr[4]; ?>" target="_blank">
                                    <img class="img-thumbnail" alt="Platesfull" loading="lazy" src="<?php echo $bannerImagesFolder; ?>/<?php echo $offertextImageArr[4]; ?>" />
                                </a>
                            </div>
                            <div class="col-md-6 col-sm-12 my-auto">
                                <a href="<?php echo $offertextLinkArr[4]; ?>" target="_blank">
                                    <h3 class="mt-3"><?php echo $offertextTitleArr[4]; ?></h3>
                                    <p class="my-3"><?php echo $offertextDetailsArr[4]; ?></p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <!---->

<script>
  function submitFormTo(actionUrl) {
    const form = document.getElementById('lookingForForm');
    form.action = actionUrl;
  }
</script>

    <script> 
    /*$(function() {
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
        // Cuisines
        $(document).ready(function() {
            $('.sscuisine').slick({
              centerMode: true,
              centerPadding: '50px',
              slidesToShow: 4,
              autoplay: true,
              autoplaySpeed: 5000,
              responsive: [
                {
                  breakpoint: 1100,
                  settings: {
                    arrows: true,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 3
                  }
                },
                {
                  breakpoint: 900,
                  settings: {
                    arrows: true,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 2
                  }
                },
                {
                  breakpoint: 800,
                  settings: {
                    arrows: true,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 2
                  }
                },
                {
                  breakpoint: 480,
                  settings: {
                    arrows: true,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 1
                  }
                }
              ]
            });
        });
        
        // Chef
        $(document).ready(function() {
            $('.slickslider').slick({
                arrows: false,
              centerMode: true,
              centerPadding: '50px',
              slidesToShow: 4,
              autoplay: true,
              autoplaySpeed: 15000,
              responsive: [
                {
                  breakpoint: 1100,
                  settings: {
                    arrows: false,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 3
                  }
                },
                {
                  breakpoint: 900,
                  settings: {
                    arrows: false,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 2
                  }
                },
                {
                  breakpoint: 800,
                  settings: {
                    arrows: false,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 2
                  }
                },
                {
                  breakpoint: 480,
                  settings: {
                    arrows: false,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 1
                  }
                }
              ]
            });
        });
        
        // video
        $(document).ready(function() {
            $('.ssvideo').slick({
                arrows: false,
              centerMode: true,
              centerPadding: '50px',
              slidesToShow: 4,
              autoplay: true,
              autoplaySpeed: 5000,
              responsive: [
                {
                  breakpoint: 1100,
                  settings: {
                    arrows: false,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 3
                  }
                },
                {
                  breakpoint: 900,
                  settings: {
                    arrows: false,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 2
                  }
                },
                {
                  breakpoint: 800,
                  settings: {
                    arrows: false,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 2
                  }
                },
                {
                  breakpoint: 480,
                  settings: {
                    arrows: false,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 1
                  }
                }
              ]
            });
        });
        
        // blog
        $(document).ready(function() {
            $('.ssblog').slick({
                arrows: false,
              centerMode: true,
              centerPadding: '50px',
              slidesToShow: 4,
              autoplay: true,
              autoplaySpeed: 5000,
              responsive: [
                {
                  breakpoint: 1100,
                  settings: {
                    arrows: false,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 3
                  }
                },
                {
                  breakpoint: 900,
                  settings: {
                    arrows: false,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 2
                  }
                },
                {
                  breakpoint: 800,
                  settings: {
                    arrows: false,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 2
                  }
                },
                {
                  breakpoint: 480,
                  settings: {
                    arrows: false,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 1
                  }
                }
              ]
            });
        });
        
       $(window).on('load', function () {
    if ($('.why-slider').length && $.fn.slick) {
        $('.why-slider').slick({
            slidesToShow: 2,          // default for larger screens
            slidesToScroll: 1,
            arrows: false,
            dots: true,               // optional: show dots for mobile
            infinite: false,
            swipeToSlide: true,
            responsive: [
                {
                    breakpoint: 992,   // tablets
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 768,   // mobile phones
                    settings: {
                        slidesToShow: 1.2  // 1.2 gives a nice peek of next slide
                    }
                }
            ]
        });
    }
});


$(window).on('load', function () {
    if ($('.how-slider').length && $.fn.slick) {
        $('.how-slider').slick({
            slidesToShow: 2,         // default on tablets
            slidesToScroll: 1,
            arrows: false,
            dots: true,
            infinite: false,
            swipeToSlide: true,
            responsive: [
                {
                    breakpoint: 768,  // mobile
                    settings: {
                        slidesToShow: 1.2  // Netflix peek effect
                    }
                },
                {
                    breakpoint: 992,  // tablets
                    settings: {
                        slidesToShow: 2
                    }
                }
            ]
        });
    }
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

    // Step 4: text input (e.g., event address) or radio?
    case "4":
    const guestSelected = stepDiv.querySelector("input[name='guests']:checked");
    if (guestSelected) {
        isValid = true;
    }
    break;

    // Step 5: similar to 1-4
    case "5":
      if (stepDiv.querySelector("input:checked")) isValid = true;
      break;

    // Steps 6 & 8: multi-select checkboxes
    case "6":
    case "8":
      if (stepDiv.querySelectorAll("input:checked").length > 0) isValid = true;
      break;

    // Step 7: date picker
    case "7":
      const dateInput = stepDiv.querySelector("#datePicker");
      if (dateInput && dateInput.dataset.filled === "true") isValid = true;
      break;


  
  case "9":
  // Enable continue only if at least one budget checkbox is checked
  if (stepDiv.querySelectorAll("input:checked").length > 0) isValid = true;
  break;





    // Step 10: form fields + CAPTCHA
    case "10":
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
  updateContinueButton(10); // Re-check step 10
}

// Callback when CAPTCHA expires
function onCaptchaExpired() {
  updateContinueButton(10); // Disable next button
}

// Re-check inputs and CAPTCHA whenever user types
document.addEventListener("DOMContentLoaded", function () {
  const step10Inputs = document.querySelectorAll('.step[data-step="10"] input, .step[data-step="10"] textarea');

  step10Inputs.forEach(input => {
    input.addEventListener('input', () => updateContinueButton(10));
    input.addEventListener('change', () => updateContinueButton(10));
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
// Get all flip cards
const flipCards = document.querySelectorAll('.experience-card:not(.experience-more)');

flipCards.forEach(card => {
    card.addEventListener('click', () => {
        // Optional: close any other flipped cards
        flipCards.forEach(c => {
            if (c !== card) c.classList.remove('is-flipped');
        });

        // Toggle the clicked card
        card.classList.toggle('is-flipped');
    });
});
</script>

<script>

document.addEventListener('DOMContentLoaded', function () {

  document.querySelectorAll('.chef-card').forEach(card => {
    let flipped = false;

    card.addEventListener('click', function (e) {
      e.preventDefault();

      const url = card.getAttribute('data-url');

      // FIRST CLICK → FLIP
      if (!flipped) {
        // close other cards
        document.querySelectorAll('.chef-card.flip').forEach(c => {
          c.classList.remove('flip');
          c.dataset.flipped = 'false';
        });

        card.classList.add('flip');
        flipped = true;
        card.dataset.flipped = 'true';
        return;
      }

      // SECOND CLICK → NAVIGATE
      if (url) {
        window.location.href = url;
      }
    });
  });

});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

  const flipCards = document.querySelectorAll('.flip-card');
  let flippedCard = null;

  flipCards.forEach(card => {
    card.addEventListener('click', function (e) {
      e.preventDefault();

      // If already flipped, navigate to link
      if (this.classList.contains('flipped')) {
        const link = this.dataset.link;
        if (link) {
          window.location.href = link;
        }
        return;
      }

      // Flip back any other flipped card
      if (flippedCard && flippedCard !== this) {
        flippedCard.classList.remove('flipped');
      }

      // Flip this card
      this.classList.add('flipped');
      flippedCard = this;
    });
  });

});
</script>








</body>
<footer>
    
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MZMV5WDJ"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
</footer>
</html>