<?php
/**
 * GET /api/v1/homepage/data.php
 *
 * Combined homepage data endpoint.
 * Returns all data needed to render the homepage in a single request:
 *   seo, banners, chefs, stats, offers, cities, faqs, videos, experiences, services
 */

require_once __DIR__ . '/../_bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonError('Method not allowed', 405);
}

// ────────────────────────────────────────────────────────────────────────
// 1. SEO Metadata
// ────────────────────────────────────────────────────────────────────────
$seo = [];
$seoSql = $mysqli->query("SELECT * FROM website_seo WHERE seoID = 1");
if ($seoRow = mysqli_fetch_assoc($seoSql)) {
    $seo = [
        'title'           => $seoRow['seoTitle'],
        'description'     => $seoRow['seoDescription'],
        'keywords'        => $seoRow['seoKeywords'],
        'robots'          => $seoRow['seoRobots'],
        'pageContentType' => $seoRow['seoPageContentType'],
        'imageURL'        => $seoRow['seoImageURL'],
    ];
}

// ────────────────────────────────────────────────────────────────────────
// 2. Banners
// ────────────────────────────────────────────────────────────────────────
$banners = [];
$bannerSql = $mysqli->query("SELECT * FROM banners");
while ($row = mysqli_fetch_array($bannerSql)) {
    $banners[] = [
        'id'           => (int)$row['bannerID'],
        'filename'     => $bannerImagesFolder . '/' . $row['bannerFilename'],
        'buttonText'   => $row['bannerButtonText'],
        'buttonAction' => $row['bannerButtonAction'],
    ];
}

// ────────────────────────────────────────────────────────────────────────
// 3. Videos
// ────────────────────────────────────────────────────────────────────────
$videos = [];
$videoSql = $mysqli->query("SELECT * FROM videos");
while ($row = mysqli_fetch_array($videoSql)) {
    $videos[] = [
        'id'          => (int)$row['videoID'],
        'link'        => $row['videoLink'],
        'title'       => $row['videoTitle'],
        'description' => $row['videoDescription'],
    ];
}

// ────────────────────────────────────────────────────────────────────────
// 4. Offer Text (Marquee)
// ────────────────────────────────────────────────────────────────────────
$offers = [];
$offerSql = $mysqli->query("SELECT * FROM offer_text");
while ($row = mysqli_fetch_array($offerSql)) {
    $offers[] = [
        'id'      => (int)$row['offertextID'],
        'title'   => $row['offertextTitle'],
        'link'    => $row['offertextLink'],
        'details' => $row['offertextDetails'],
        'image'   => $row['offertextImage'],
    ];
}

// ────────────────────────────────────────────────────────────────────────
// 5. Featured Chefs (random 6, active, registered, shown on web)
// ────────────────────────────────────────────────────────────────────────
$chefs = [];
$chefSql = $mysqli->query("
    SELECT * FROM ppl_chef
    WHERE chefRegisterDone = 1
      AND chefActive = 'Active'
      AND chefShowInWeb = 'Yes'
      AND chefFlag = 1
      AND chefInterestedIn = 'Chef'
    ORDER BY RAND()
    LIMIT 6
");

if ($chefSql && mysqli_num_rows($chefSql) > 0) {
    while ($chefRow = mysqli_fetch_array($chefSql)) {
        $chefID       = trim($chefRow['chefID']);
        $chefUniqueID = trim($chefRow['chefUniqueID']);
        $chefFirstName = trim($chefRow['chefFirstName']);
        $chefLastName  = trim($chefRow['chefLastName']);
        $chefLastNameUrl = clean(str_replace(' ', '-', strtolower($chefLastName)));

        // City lookup
        $cityName = '';
        $chefCityID = trim($chefRow['chefCityID']);
        if ($chefCityID > 0) {
            $citySql = $mysqli->query("SELECT cityName FROM sm_city WHERE cityID = '$chefCityID' AND cityFlag = 1");
            $cityRow = mysqli_fetch_array($citySql);
            $cityName = $cityRow['cityName'] ?? '';
        }

        // Cuisines
        $cuisines = [];
        $chefDishesSupported = $chefRow['chefDishesSupported'];
        if ($chefDishesSupported != '') {
            $arr = json_decode($chefDishesSupported, true);
            if (is_array($arr)) {
                foreach ($arr as $cuisineID) {
                    $cSql = $mysqli->query("SELECT cuisinesName FROM sm_cuisines WHERE cuisinesID = '$cuisineID' AND cuisinesFlag = 1");
                    $cRow = mysqli_fetch_array($cSql);
                    if ($cRow) $cuisines[] = $cRow['cuisinesName'];
                }
            }
        }

        // USP
        $usp = '';
        $chefUSP = $chefRow['chefUSP'];
        if ($chefUSP != '') {
            $uspArr = json_decode($chefUSP, true);
            if (is_array($uspArr) && count($uspArr) > 0) {
                $uspSql = $mysqli->query("SELECT chefuspName FROM sm_chef_usp WHERE chefuspID = '{$uspArr[0]}' AND chefuspFlag = 1");
                $uspRow = mysqli_fetch_array($uspSql);
                $usp = $uspRow['chefuspName'] ?? '';
            }
        }

        // Profile photo
        $profilePhotoArr = json_decode($chefRow['chefProfilePhoto'], true);
        $profilePhoto    = $profilePhotoArr[1] ?? 'no-img-chef.png';
        $bannerPhoto     = $profilePhotoArr[2] ?? 'no-img-banner.jpg';

        // Rating
        $ratingAvg   = 0;
        $reviewCount = 0;
        $ratingSql = $mysqli->query("SELECT * FROM customer_ratings WHERE chefID = '$chefID'");
        $reviewCount = mysqli_num_rows($ratingSql);
        if ($reviewCount > 0) {
            $totalPoints = 0;
            while ($rRow = mysqli_fetch_array($ratingSql)) {
                $totalPoints += $rRow['ratingPoints'];
            }
            $ratingAvg = round($totalPoints / $reviewCount, 1);
        }

        $chefs[] = [
            'id'              => (int)$chefID,
            'uniqueId'        => $chefUniqueID,
            'firstName'       => $chefFirstName,
            'lastName'        => $chefLastName,
            'lastNameSlug'    => $chefLastNameUrl,
            'city'            => $cityName,
            'cuisines'        => $cuisines,
            'cuisinesDisplay' => count($cuisines) > 3
                ? implode(', ', array_slice($cuisines, 0, 3)) . ' & more...'
                : implode(', ', $cuisines),
            'usp'             => $usp,
            'minimumSpend'    => (float)$chefRow['chefMinimumSpend'],
            'aboutSummary'    => limitWords(strip_tags($chefRow['chefAboutSummary']), 50),
            'profilePhoto'    => $urlChefDocumentsLink . '/' . $profilePhoto,
            'bannerPhoto'     => $urlChefDocumentsLink . '/' . $bannerPhoto,
            'profileUrl'      => $domainName . '/profile/' . $chefLastNameUrl . '/' . $chefUniqueID,
            'rating'          => $ratingAvg,
            'reviewCount'     => $reviewCount,
        ];
    }
}

// ────────────────────────────────────────────────────────────────────────
// 6. Stat Counters
// ────────────────────────────────────────────────────────────────────────
$stats = [];
$statLabels = [1 => 'Verified & trained chefs', 2 => 'Households served', 3 => 'Meals cooked with love', 4 => 'Guests Served'];
$statIcons  = [1 => 'fas fa-user-check', 2 => 'fas fa-house-user', 3 => 'fas fa-utensils', 4 => 'fas fa-users'];
$statSql = $mysqli->query("SELECT * FROM stat_counter");
$s = 1;
while ($row = mysqli_fetch_array($statSql)) {
    $stats[] = [
        'count' => $row['statCount'],
        'label' => $statLabels[$s] ?? '',
        'icon'  => $statIcons[$s] ?? '',
    ];
    $s++;
}

// ────────────────────────────────────────────────────────────────────────
// 7. Footer Cities
// ────────────────────────────────────────────────────────────────────────
$cities = [];
$citySql = $mysqli->query("SELECT * FROM sm_city WHERE cityFlag = 1 AND cityStatus = 1 AND cityForFooter = 1 ORDER BY cityName");
while ($row = mysqli_fetch_array($citySql)) {
    $slug = strtolower($row['cityName']);
    $slug = preg_replace('/\s+/', '-', $slug);
    $slug = preg_replace('/[^a-z0-9-]/', '', $slug);
    $slug = trim($slug, '-');

    $cities[] = [
        'id'   => (int)$row['cityID'],
        'name' => $row['cityName'],
        'slug' => $slug,
        'url'  => $domainName . '/personal-chef/' . $slug,
    ];
}

// ────────────────────────────────────────────────────────────────────────
// 8. FAQs (hardcoded same as index.php)
// ────────────────────────────────────────────────────────────────────────
$faqs = [
    ['question' => "What's included?", 'answer' => "For Dinner Parties, pricing includes groceries, cooking, serving, and cleanup. Some chefs may bring additional staff depending on the service. Travel-related charges (if applicable) are discussed upfront.", 'icon' => 'fas fa-utensils'],
    ['question' => 'Can I customize the menu?', 'answer' => 'Absolutely! You can customize the menu and share preferences with the chef during the booking process.', 'icon' => 'fas fa-pen-fancy'],
    ['question' => 'What types of events does Platesfull cater to?', 'answer' => 'Our chefs specialize in: In-home dinner parties, Birthday & anniversary celebrations, Brunches, Wine-paired dinners, Holiday gatherings, Corporate & team events, Private cooking classes.', 'icon' => 'fas fa-pen-fancy'],
    ['question' => 'What if one of my guests has dietary restrictions?', 'answer' => "No problem! Just let the chef know during the booking process, and they will customize the menu to suit your guest's dietary requirements.", 'icon' => 'fas fa-pen-fancy'],
    ['question' => 'How do I know if a chef is available?', 'answer' => "Each chef's availability is displayed on their calendar. However, availability may occasionally change. If the chef becomes unavailable, they'll suggest alternatives or help reschedule to a date that works for you.", 'icon' => 'fas fa-pen-fancy'],
    ['question' => 'Can I chat with the chef?', 'answer' => "Yes! You can chat with the chef after booking your event. If you haven't booked yet, use the \"Message Chef\" option to ask questions or share event details.", 'icon' => 'fas fa-pen-fancy'],
    ['question' => 'Where is Platesfull available?', 'answer' => "Platesfull currently serves multiple cities across Texas, San Diego, New York, New Jersey, Ashburn and select other markets. Availability depends on chef coverage in your area. If we don't have a local chef, some chefs may travel based on availability.", 'icon' => 'fas fa-pen-fancy'],
    ['question' => 'Do we have to tip the chef?', 'answer' => "Tipping on Platesfull is completely optional. We believe chefs are skilled professionals and should charge what they deserve for their services. Our pricing is designed to be fair and transparent, so tipping is never expected—only appreciated if you feel the experience went above and beyond.", 'icon' => 'fas fa-pen-fancy'],
    ['question' => 'How are chefs vetted?', 'answer' => "Chefs go through a vetting process that may include: Experience review, Portfolio or menu samples, Background checks (where applicable), Interview and quality assessment.", 'icon' => 'fas fa-pen-fancy'],
];

// ────────────────────────────────────────────────────────────────────────
// 9. Services / Chef Packages (static data matching index.php)
// ────────────────────────────────────────────────────────────────────────
$services = [
    ['title' => 'Casual Comfort', 'image' => $domainName . '/assets/img/services/5.webp', 'alt' => 'Casual comfort dining at home'],
    ['title' => 'Elevated Gourmet', 'image' => $domainName . '/assets/img/services/6.webp', 'alt' => 'Elevated gourmet dining at home'],
    ['title' => 'Signature Luxury', 'image' => $domainName . '/assets/img/services/7.webp', 'alt' => 'Signature luxury dining at home'],
];

// ────────────────────────────────────────────────────────────────────────
// 10. Party Helper Packages (static data matching index.php)
// ────────────────────────────────────────────────────────────────────────
$partyHelpers = [
    [
        'title'    => 'Essentials',
        'price'    => '$120+',
        'image'    => $domainName . '/assets/img/party-helpers/essentials.webp',
        'features' => [
            'Prepare and beautifully arrange the kitchen counter and dining table for your dinner',
            'Ensure water glasses are filled and the food is warmed, ready to delight your guests',
            'Welcome and assist your guests for the first 30 minutes, creating a warm and smooth start to your event',
        ],
        'availability' => 'Austin',
    ],
    [
        'title'    => 'Premium',
        'price'    => '$180+',
        'image'    => $domainName . '/assets/img/party-helpers/premium.webp',
        'features' => [
            'Includes all services from Essentials',
            'Keep your kitchen sparkling—counters wiped and dishes neatly cleaned',
            'Floors tidy and trash cleared, so your space is party-ready',
        ],
        'availability' => 'Austin',
    ],
    [
        'title'    => 'Signature',
        'price'    => '$300+',
        'image'    => $domainName . '/assets/img/party-helpers/signature.webp',
        'features' => [
            'All Premium services included',
            'Post-party cleanup—relax while we restore your home to perfect condition',
            'Optional luxurious add-ons: grazing tables, charcuterie boards, and elegant table decor',
        ],
        'availability' => 'Austin',
    ],
];

// ────────────────────────────────────────────────────────────────────────
// 11. Experiences (static data matching index.php)
// ────────────────────────────────────────────────────────────────────────
$experiences = [
    [
        'title'       => 'Magician',
        'tagline'     => 'Perfect for birthdays & celebrations',
        'description' => 'Curated magic performances tailored to your guests, theme, and occasion.',
        'price'       => '$750',
        'availability' => 'Greater Austin Area',
        'image'       => $domainName . '/assets/img/experiences/Magician.webp',
        'comingSoon'  => false,
    ],
    [
        'title'       => 'Photographers',
        'tagline'     => 'Picture-Perfect Memories',
        'description' => 'Capture every smile, candid moment, and special detail with professional photography tailored to your event.',
        'price'       => '$175',
        'availability' => 'Greater Austin Area',
        'image'       => $domainName . '/assets/img/experiences/photographer.webp',
        'comingSoon'  => false,
    ],
    [
        'title'       => 'Live Violinist',
        'tagline'     => 'Elegant & romantic evenings',
        'description' => 'Sophisticated live violin performances perfect for intimate dinners and celebrations.',
        'price'       => 'TBD',
        'availability' => 'Coming Soon',
        'image'       => $domainName . '/assets/img/experiences/violnist.webp',
        'comingSoon'  => true,
    ],
    [
        'title'       => 'Live Dancers',
        'tagline'     => 'Elegant & vibrant evenings',
        'description' => 'High-energy dance performances customized to your event vibe.',
        'price'       => 'TBD',
        'availability' => 'Coming Soon',
        'image'       => $domainName . '/assets/img/experiences/dancers.webp',
        'comingSoon'  => true,
    ],
];

// ────────────────────────────────────────────────────────────────────────
// 12. How It Works Steps
// ────────────────────────────────────────────────────────────────────────
$howItWorks = [
    ['step' => 1, 'title' => 'Submit a free quote', 'text' => 'Share your date, guests, location, cuisine, and budget.', 'image' => $domainName . '/assets/img/how/how-it-works-Platesfull-Step1.webp', 'badge' => $domainName . '/assets/img/how/how-badge-1-send-a-quote.webp'],
    ['step' => 2, 'title' => 'Receive proposals', 'text' => 'Chefs send menus + pricing for your request.', 'image' => $domainName . '/assets/img/how/how-it-works-Platesfull-Step2.webp', 'badge' => $domainName . '/assets/img/how/how-badge-2-receive-proposals.webp'],
    ['step' => 3, 'title' => 'Choose your chef', 'text' => 'Pick the menu and chef that fits your vibe.', 'image' => $domainName . '/assets/img/how/how-it-works-Platesfull-Step3.webp', 'badge' => $domainName . '/assets/img/how/how-badge-3-chef.webp'],
    ['step' => 4, 'title' => 'Pay & confirm', 'text' => 'Chef sends a payment link. Once paid, your booking is confirmed.', 'image' => $domainName . '/assets/img/how/how-it-works-Platesfull-step4.webp', 'badge' => $domainName . '/assets/img/how/how-badge-4-pay.webp'],
    ['step' => 5, 'title' => 'Enjoy your event', 'text' => 'We handle groceries, cooking, serving, and cleaning up after.', 'image' => $domainName . '/assets/img/how/how-it-works-Platesfull-Step5.webp', 'badge' => $domainName . '/assets/img/how/how-badge-5-enjoy.webp'],
];

// ────────────────────────────────────────────────────────────────────────
// Output combined response
// ────────────────────────────────────────────────────────────────────────
jsonSuccess([
    'seo'          => $seo,
    'banners'      => $banners,
    'videos'       => $videos,
    'offers'       => $offers,
    'chefs'        => $chefs,
    'stats'        => $stats,
    'cities'       => $cities,
    'faqs'         => $faqs,
    'services'     => $services,
    'partyHelpers' => $partyHelpers,
    'experiences'  => $experiences,
    'howItWorks'   => $howItWorks,
    'csrfToken'    => $_SESSION['csrf_token'],
    'domain'       => $domainName,
]);
