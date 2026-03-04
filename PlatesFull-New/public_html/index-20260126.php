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

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo FAVICON; ?>">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/slick.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/slick-theme.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    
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
                            <img loading="lazy" alt="Hire a personal chef for in-home meal prep and custom dining" src="<?php echo $homePageBanner1; ?>" class="d-block w-100" alt="...">
                            <?php if($bannerButtonTextArr[1] != '' && $bannerButtonActionArr[1] != '') { ?>
                            <div class="carousel-caption">
                               <a class="btn banner-btn" role="button" href="<?php echo $bannerButtonActionArr[1]; ?>"><?php echo $bannerButtonTextArr[1]; ?></a>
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
                                <a class="btn banner-btn" role="button" href="<?php echo $bannerButtonActionArr[3]; ?>"><?php echo $bannerButtonTextArr[3]; ?></a>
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


                            <script src="<?php echo $domainName; ?>/js/rotate_3.js"></script>
                            <h3 style="color: var(--col-secondary);">From weekly meals to elegant dinners — our chefs cook right in your home.</h3>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-12">
                        <div class="slickslider">

                        <?php
                            function limit_words($string, $word_limit) {
                                $words = explode(" ",$string);
                                return implode(" ", array_splice($words, 0, $word_limit));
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
                            <div class="chef-card">
                                <a href="<?php echo $pgl_chef_profile; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>">
                                    <div class="chef-img-wrap">
                                        <img
                                            class="chef-img"
                                            loading="lazy"
                                            alt="Personal Chef <?php echo $chefLastName; ?> in <?php echo $cityName; ?>"
                                            src="<?php echo $urlChefDocumentsLink; ?>/<?php echo $chefProfilePhoto; ?>"
                                        />
                            
                                        <div class="chef-overlay">
                                              <div class="chef-info">
                                            
                                                <div class="chef-top">
                                                  <h4 class="chef-name">
                                                    <?php echo $chefLastName; ?>
                                                  </h4>
                                            
                                                  <?php if($ratingPointsAvg > 0) { ?>
                                                    <div class="chef-rating">
                                                      <?php for($i=0; $i<$ratingPointsAvg; $i++) { ?>
                                                        <i class="fas fa-star"></i>
                                                      <?php } ?>
                                                    </div>
                                                  <?php } ?>
                                                </div>
                                            
                                                <p class="chef-location">
                                                  <i class="fas fa-location-dot"></i> <?php echo $cityName; ?>
                                                </p>
                                            
                                                <?php if($chefUSPAll != '') { ?>
                                                  <p class="chef-usp"><?php echo $chefUSPAll; ?></p>
                                                <?php } ?>
                                            
                                                <!-- Hidden by default, revealed on hover -->
                                                <div class="chef-extra">
                                                  <p><?php echo $dishesNameAllShow; ?></p>
                                                  <p>Min order $<?php echo $chefMinimumSpend; ?>+</p>
                                                  <span class="chef-cta">View Profile →</span>
                                                </div>
                                            
                                              </div>
                                        </div>

                                    </div>
                                </a>
                            </div>

                             <?php } } ?>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-12">
                        <div class="d-flex flex-wrap justify-content-center mt-3">
                            <button type="button" class="btn me-2 mb-3" style="var(--col-secondary); width: 12rem;" data-bs-toggle="modal" data-bs-target="#lookingForModal">Find My Local Chef</button>
                            <a class="btn mb-3" style="var(--col-secondary); width: 10rem;" href="<?php echo $pgl_request_form; ?>">Get Started</a>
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
                <a href="<?php echo $pgl_request_form; ?>" style="width: 16rem;" class="btn btn-light">Get Started</a>
                </div>
            </div>
        </section>
        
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
                            <img loading="lazy" alt="Casual comfort dining at home" class="img-fluid" src="assets/img/services/5.webp" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                        </div>
                        <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                            <img loading="lazy" alt="Elevated gourmet dining at home" class="img-fluid" src="assets/img/services/6.webp" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                        </div>
                        <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                            <img loading="lazy" alt="Signature luxury dining at home" class="img-fluid" src="assets/img/services/7.webp" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                        </div>
                        <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                            <img loading="lazy" alt="Plater party helper at home" class="img-fluid" src="assets/img/services/8.webp" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                        </div>
                    </div>
                    
                   
                </div>
               <div class="d-block d-lg-none">
                        <h4 class="text-center my-3" style="color: var(--col-secondary);">
                            Private Dinner
                        </h4>
                    
                       <div class="services-slider">
                            <div><img src="assets/img/services/5.webp" class="img-fluid service-card"></div>
                            <div><img src="assets/img/services/6.webp" class="img-fluid service-card"></div>
                            <div><img src="assets/img/services/7.webp" class="img-fluid service-card"></div>
                            <div><img src="assets/img/services/8.webp" class="img-fluid service-card"></div>
                        </div>

                    </div>

                <!--<div class="d-flex flex-wrap justify-content-center mt-3">
                    <button type="button" class="btn me-2 mb-3" style="var(--col-secondary); width: 12rem;" data-bs-toggle="modal" data-bs-target="#lookingForModal">Find My Local Chef</button>
                    <a class="btn mb-3" style="var(--col-secondary); width: 10rem;" href="<?php echo $pgl_request_form; ?>">Get Started</a>
                    </div>-->
            </div>
        </section>
        <!---->
        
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
                            <img src="assets/img/steps/1.png" class="img-fluid how-card" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                        </div>
                        <div class="col-xl-2 col-md-3 col-sm-6 how-works mb-3">
                            <img src="assets/img/steps/2.png" class="img-fluid how-card" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                        </div>
                        <div class="col-xl-2 col-md-3 col-sm-6 how-works mb-3">
                            <img src="assets/img/steps/3.png" class="img-fluid how-card" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                        </div>
                        <div class="col-xl-2 col-md-3 col-sm-6 how-works mb-3">
                            <img src="assets/img/steps/4.png" class="img-fluid how-card" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                        </div>
                        <div class="col-xl-2 col-md-3 col-sm-6 how-works mb-3">
                            <img src="assets/img/steps/5.png" class="img-fluid how-card" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                        </div>
                        <div class="col-xl-2 col-md-3 col-sm-6 how-works mb-3">
                            <img src="assets/img/steps/6.png" class="img-fluid how-card" style="border: 1px solid var(--col-primary); border-radius: 10px;">
                        </div>
                    </div>
                </div>

                
                <div class="d-block d-lg-none">
                    <div class="how-slider">
                        <div><img src="assets/img/steps/1.png" class="img-fluid how-card"></div>
                        <div><img src="assets/img/steps/2.png" class="img-fluid how-card"></div>
                        <div><img src="assets/img/steps/3.png" class="img-fluid how-card"></div>
                        <div><img src="assets/img/steps/4.png" class="img-fluid how-card"></div>
                        <div><img src="assets/img/steps/5.png" class="img-fluid how-card"></div>
                        <div><img src="assets/img/steps/6.png" class="img-fluid how-card"></div>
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
                            <img class="img-fluid" alt="Why choose Platesfull" loading="lazy" src="assets/img/why-platesfull/why-platesfull-1.webp" style="border: 1px solid var(--col-primary);border-radius: 10px;">
                        </div>
                        <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                            <img class="img-fluid" alt="Why choose Platesfull" loading="lazy" src="assets/img/why-platesfull/why-platesfull-2.webp" style="border: 1px solid var(--col-primary);border-radius: 10px;">
                        </div>
                        <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                            <img class="img-fluid" alt="Why choose Platesfull" loading="lazy" src="assets/img/why-platesfull/why-platesfull-3.webp" style="border: 1px solid var(--col-primary);border-radius: 10px;">
                        </div>
                        <div class="col-xl-3 col-md-3 col-sm-6 col-xs-12 how-works mb-3">
                            <img class="img-fluid" alt="Why choose Platesfull" loading="lazy" src="assets/img/why-platesfull/why-platesfull-4.webp" style="border: 1px solid var(--col-primary);border-radius: 10px;">
                        </div>
                    </div>
            
                    <!-- Mobile -->
                    <div class="d-block d-lg-none">
                        
                    
                        <div class="why-slider">
                            <div>
                                <img src="assets/img/why-platesfull/why-platesfull-1.webp" class="img-fluid why-card">
                            </div>
                            <div>
                                <img src="assets/img/why-platesfull/why-platesfull-2.webp" class="img-fluid why-card">
                            </div>
                            <div>
                                <img src="assets/img/why-platesfull/why-platesfull-3.webp" class="img-fluid why-card">
                            </div>
                            <div>
                                <img src="assets/img/why-platesfull/why-platesfull-4.webp" class="img-fluid why-card">
                            </div>
                        </div>
                    </div>


                </div>
            </section>

        
        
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
        $(document).ready(function() {$('.slickslider').slick({
                          slidesToShow: 3.2,
                          slidesToScroll: 1,
                          arrows: false,
                          dots: false,
                          infinite: true,
                          centerMode: true,
                          centerPadding: '0px',
                        
                          responsive: [
                            {
                              breakpoint: 992,
                              settings: {
                                slidesToShow: 2.2
                              }
                            },
                            {
                              breakpoint: 768,
                              settings: {
                                slidesToShow: 1.15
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
        
        $('.why-slider').slick({
    slidesToShow: 1.15,   // 👈 THIS is the magic
    slidesToScroll: 1,
    arrows: false,
    dots: false,
    infinite: false,
    swipeToSlide: true
});


    </script>
    
    <script>
        window.onload = function() {
            $(document).ready(function() {
                setTimeout(function() { $("#lookingForModal").modal('show'); }, 10000);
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
</body>
</html>