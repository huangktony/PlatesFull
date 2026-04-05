<?php
/**
 * PlatesFull — Homepage (New Frontend)
 * Server-rendered PHP + vanilla HTML/CSS/JS.
 * Fetches data from the DB (same queries as /api/v1/homepage/data.php)
 * and renders the identical layout to the React Home.jsx.
 */

if (session_status() === PHP_SESSION_NONE) { session_start(); }

$dbAvailable = false;
try {
    define('PF_ALLOW_DB_FALLBACK', true);
    include('include-config.php');
    $dbAvailable = isset($mysqli) && !$mysqli->connect_error;
} catch (\Throwable $e) {
    // DB not available — use fallback data for local testing
    $domainName = '';
    $urlChefDocumentsLink = '/chef-documents';
}

// ── Page SEO ──────────────────────────────────────────────────
$seo = [];
if ($dbAvailable) {
    $seoSql = $mysqli->query("SELECT * FROM website_seo WHERE seoID = 1");
    if ($seoRow = mysqli_fetch_assoc($seoSql)) {
        $seo = $seoRow;
    }
}
$pageTitle = ($seo['seoTitle'] ?? '') ?: 'Platesfull — Book a Personal Chef for Your Next Event';
$pageDescription = ($seo['seoDescription'] ?? '') ?: 'Premium private chef services, curated menus, and personalized dining experiences.';

// ── Featured Chefs ────────────────────────────────────────────
$chefs = [];
if ($dbAvailable) {
    $chefSql = $mysqli->query("
        SELECT * FROM ppl_chef
        WHERE chefRegisterDone = 1
          AND chefActive = 'Active'
          AND chefShowInWeb = 'Yes'
          AND chefFlag = 1
          AND chefInterestedIn = 'Chef'
        ORDER BY RAND()
    ");
    if ($chefSql && mysqli_num_rows($chefSql) > 0) {
        while ($chefRow = mysqli_fetch_array($chefSql)) {
            $chefID = trim($chefRow['chefID']);
            $chefUniqueID = trim($chefRow['chefUniqueID']);
            $chefLastName = trim($chefRow['chefLastName']);
            $chefLastNameUrl = clean(str_replace(' ', '-', strtolower($chefLastName)));

            $cityName = '';
            $chefCityID = trim($chefRow['chefCityID']);
            if ($chefCityID > 0) {
                $citySql2 = $mysqli->query("SELECT cityName FROM sm_city WHERE cityID = '$chefCityID' AND cityFlag = 1");
                $cityRow2 = mysqli_fetch_array($citySql2);
                $cityName = $cityRow2['cityName'] ?? '';
            }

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

            $profilePhotoArr = json_decode($chefRow['chefProfilePhoto'], true);
            $profilePhoto = $profilePhotoArr[1] ?? 'no-img-chef.png';

            $ratingAvg = 0; $reviewCount = 0;
            $ratingSql = $mysqli->query("SELECT * FROM customer_ratings WHERE chefID = '$chefID'");
            $reviewCount = mysqli_num_rows($ratingSql);
            if ($reviewCount > 0) {
                $totalPoints = 0;
                while ($rRow = mysqli_fetch_array($ratingSql)) { $totalPoints += $rRow['ratingPoints']; }
                $ratingAvg = round($totalPoints / $reviewCount, 1);
            }

            $cuisinesDisplay = count($cuisines) > 3
                ? implode(', ', array_slice($cuisines, 0, 3)) . ' & more...'
                : implode(', ', $cuisines);

            $chefs[] = [
                'id' => (int)$chefID, 'uniqueId' => $chefUniqueID,
                'lastName' => $chefLastName, 'city' => $cityName,
                'cuisinesDisplay' => $cuisinesDisplay, 'usp' => $usp,
                'minimumSpend' => (float)$chefRow['chefMinimumSpend'],
                'profilePhoto' => $urlChefDocumentsLink . '/' . $profilePhoto,
                'profileUrl' => $domainName . '/profile/' . $chefLastNameUrl . '/' . $chefUniqueID,
                'rating' => $ratingAvg, 'reviewCount' => $reviewCount,
            ];
        }
    }
}

// Fallback demo chefs for local testing
if (empty($chefs)) {
    $chefs = [
        ['id'=>1,'uniqueId'=>'demo1','lastName'=>'Martinez','city'=>'Austin','cuisinesDisplay'=>'Italian, Mediterranean, French','usp'=>'Michelin-trained','minimumSpend'=>150,'profilePhoto'=>'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=400&h=400&fit=crop','profileUrl'=>'#','rating'=>4.9,'reviewCount'=>12],
        ['id'=>2,'uniqueId'=>'demo2','lastName'=>'Chen','city'=>'Dallas','cuisinesDisplay'=>'Asian, Japanese, Fusion','usp'=>'Farm-to-table','minimumSpend'=>120,'profilePhoto'=>'https://images.unsplash.com/photo-1581299894007-aaa50297cf16?w=400&h=400&fit=crop','profileUrl'=>'#','rating'=>4.8,'reviewCount'=>8],
        ['id'=>3,'uniqueId'=>'demo3','lastName'=>'Williams','city'=>'Houston','cuisinesDisplay'=>'American, BBQ, Southern','usp'=>'Award-winning','minimumSpend'=>100,'profilePhoto'=>'https://images.unsplash.com/photo-1583394293214-28ez1c9f18a8?w=400&h=400&fit=crop','profileUrl'=>'#','rating'=>4.7,'reviewCount'=>15],
    ];
}

// ── Stats ─────────────────────────────────────────────────────
$stats = [];
$statLabels = [1 => 'Verified & trained chefs', 2 => 'Households served', 3 => 'Meals cooked with love', 4 => 'Guests Served'];
if ($dbAvailable) {
    $statSql = $mysqli->query("SELECT * FROM stat_counter");
    $s = 1;
    while ($row = mysqli_fetch_array($statSql)) {
        $stats[] = ['count' => $row['statCount'], 'label' => $statLabels[$s] ?? ''];
        $s++;
    }
}
if (empty($stats)) {
    $stats = [
        ['count' => '50+', 'label' => 'Verified & trained chefs'],
        ['count' => '500+', 'label' => 'Households served'],
        ['count' => '2000+', 'label' => 'Meals cooked with love'],
        ['count' => '5000+', 'label' => 'Guests Served'],
    ];
}


// ── How It Works ──────────────────────────────────────────────
$howItWorks = [
    ['step' => 1, 'title' => 'Submit a free quote', 'text' => 'Share your date, guests, location, cuisine, and budget.', 'image' => $domainName.'/assets/img/how/how-it-works-Platesfull-Step1.webp', 'badge' => $domainName.'/assets/img/how/how-badge-1-send-a-quote.webp'],
    ['step' => 2, 'title' => 'Receive proposals', 'text' => 'Chefs send menus + pricing for your request.', 'image' => $domainName.'/assets/img/how/how-it-works-Platesfull-Step2.webp', 'badge' => $domainName.'/assets/img/how/how-badge-2-receive-proposals.webp'],
    ['step' => 3, 'title' => 'Choose your chef', 'text' => 'Pick the menu and chef that fits your vibe.', 'image' => $domainName.'/assets/img/how/how-it-works-Platesfull-Step3.webp', 'badge' => $domainName.'/assets/img/how/how-badge-3-chef.webp'],
    ['step' => 4, 'title' => 'Pay & confirm', 'text' => 'Chef sends a payment link. Once paid, your booking is confirmed.', 'image' => $domainName.'/assets/img/how/how-it-works-Platesfull-step4.webp', 'badge' => $domainName.'/assets/img/how/how-badge-4-pay.webp'],
    ['step' => 5, 'title' => 'Enjoy your event', 'text' => 'We handle groceries, cooking, serving, and cleaning up after.', 'image' => $domainName.'/assets/img/how/how-it-works-Platesfull-Step5.webp', 'badge' => $domainName.'/assets/img/how/how-badge-5-enjoy.webp'],
];

// ── Services ──────────────────────────────────────────────────
$services = [
    [
        'title' => 'Casual Comfort',
        'eyebrow' => 'Relaxed hosting',
        'serviceStyle' => 'Family Style',
        'summaryHtml' => 'Food cooked in <strong>buffet style or family style</strong>. Approachable chef-crafted menus designed for easy entertainment or effortlessly hosting family-style dinners and cozy nights in.',
        'pricing' => ['2 from $125+ Per person', '3-6 from $70+ Per person', '6-10 from $65+ Per person', '10+ from $60+ Per person'],
        'detail' => 'Best for weeknight hosting, birthdays, and laid-back celebrations.',
        'image' => '/dish-images/idish-16-9983.jpg',
        'alt' => 'Luxury plated private chef dish presented for an intimate dinner',
    ],
    [
        'title' => 'Elevated Gourmet',
        'eyebrow' => 'Special occasions',
        'serviceStyle' => 'Hybrid Style',
        'summaryHtml' => 'Food cooked in a <strong>mix of family style and plated service</strong>. A multi-course experience with thoughtful pacing, refined plating, and restaurant-quality execution at home.',
        'pricing' => ['2 from $150+ Per person', '3-6 from $90+ Per person', '6-10 from $85+ Per person', '10+ from $75+ Per person'],
        'detail' => 'Ideal for anniversaries, client dinners, and intimate celebrations.',
        'image' => '/dish-images/idish-16-3770.jpg',
        'alt' => 'Chef-plated hors d oeuvre presentation for an elevated dinner',
    ],
    [
        'title' => 'Signature Luxury',
        'eyebrow' => 'White-glove dining',
        'serviceStyle' => null,
        'summaryHtml' => 'Food cooked and <strong>plated</strong> with table <strong>service</strong>. An elevated private chef experience with premium presentation, standout menus, and a memorable in-home atmosphere.',
        'pricing' => ['2 from $150+ Per person', '3-6 from $125+ Per person', '6-10 from $110+ Per person', '10+ from $100+ Per person'],
        'detail' => 'Perfect for milestone events and luxury private dining.',
        'image' => '/dish-images/idish-7-3735.png',
        'alt' => 'Colorful plated gourmet dinner spread for a luxury at-home experience',
    ],
];

// ── Party Helpers ─────────────────────────────────────────────
$partyHelpers = [
    ['title'=>'Essentials','price'=>'$120+','image'=>$domainName.'/assets/img/party-helpers/essentials.webp','features'=>['Prepare and beautifully arrange the kitchen counter and dining table for your dinner','Ensure water glasses are filled and the food is warmed, ready to delight your guests','Welcome and assist your guests for the first 30 minutes'],'availability'=>'Austin'],
    ['title'=>'Premium','price'=>'$180+','image'=>$domainName.'/assets/img/party-helpers/premium.webp','features'=>['Includes all services from Essentials','Keep your kitchen sparkling—counters wiped and dishes neatly cleaned','Floors tidy and trash cleared, so your space is party-ready'],'availability'=>'Austin'],
    ['title'=>'Signature','price'=>'$300+','image'=>$domainName.'/assets/img/party-helpers/signature.webp','features'=>['All Premium services included','Post-party cleanup—relax while we restore your home to perfect condition','Optional luxurious add-ons: grazing tables, charcuterie boards, and elegant table decor'],'availability'=>'Austin'],
];

// ── Experiences ───────────────────────────────────────────────
$experiences = [
    ['title'=>'Magician','tagline'=>'Perfect for birthdays & celebrations','description'=>'Curated magic performances tailored to your guests, theme, and occasion.','price'=>'$750','availability'=>'Greater Austin Area','image'=>$domainName.'/assets/img/experiences/Magician.webp','comingSoon'=>false],
    ['title'=>'Photographers','tagline'=>'Picture-Perfect Memories','description'=>'Capture every smile, candid moment, and special detail with professional photography tailored to your event.','price'=>'$175','availability'=>'Greater Austin Area','image'=>$domainName.'/assets/img/experiences/photographer.webp','comingSoon'=>false],
    ['title'=>'Live Violinist','tagline'=>'Elegant & romantic evenings','description'=>'Sophisticated live violin performances perfect for intimate dinners and celebrations.','price'=>'TBD','availability'=>'Coming Soon','image'=>$domainName.'/assets/img/experiences/violnist.webp','comingSoon'=>true],
    ['title'=>'Live Dancers','tagline'=>'Elegant & vibrant evenings','description'=>'High-energy dance performances customized to your event vibe.','price'=>'TBD','availability'=>'Coming Soon','image'=>$domainName.'/assets/img/experiences/dancers.webp','comingSoon'=>true],
];

// ── Render ─────────────────────────────────────────────────────
include('include-header-new.php');
?>

<!-- ─── HERO ─── -->
<section class="hero hero-home">
    <div class="hero-content">
        <h1 class="hero-title">Your chef. Your kitchen.<br>Your Rules.</h1>
        <p class="hero-tagline">Chef-curated menus, grocery shopping, cooking, serving &amp; clean-up. Verified chefs in your city.</p>
        <div class="hero-availability">
            <span class="city-label">Now serving</span>
            <span class="city-name js-rotating-city">Austin</span>
        </div>
        <div class="hero-ctas">
            <a href="/customer-enquiry" class="btn hero-btn-primary">Book Now</a>
            <a href="/our-chefs" class="btn hero-btn-ghost">Browse chefs</a>
        </div>
    </div>
    <div class="hero-collage" aria-hidden="true">
        <div class="collage-cell"><img src="/dish-images/idish-7-3735.png" alt=""></div>
        <div class="collage-cell"><img src="/dish-images/idish-7-8819.png" alt=""></div>
        <div class="collage-cell"><img src="/dish-images/idish-16-3770.jpg" alt=""></div>
        <div class="collage-cell"><img src="/dish-images/idish-1-1844.png" alt=""></div>
        <div class="collage-cell"><img src="/dish-images/idish-16-9983.jpg" alt=""></div>
    </div>
</section>

<!-- ─── HOW IT WORKS ─── -->
<section class="section fade-in-section">
    <div class="container">
        <h2 class="section-title">How It Works</h2>
        <p class="section-subtitle">Submit a free quote → choose a chef → pay → confirmed → enjoy your event.</p>
        <div class="how-grid">
            <?php foreach ($howItWorks as $step): ?>
            <div class="card how-card">
                <div class="how-card-img-wrap">
                    <img src="<?php echo $step['image']; ?>" alt="<?php echo htmlspecialchars($step['title']); ?>" class="how-card-photo" loading="lazy">
                    <?php if (!empty($step['badge'])): ?>
                    <img src="<?php echo $step['badge']; ?>" alt="" class="how-card-badge">
                    <?php endif; ?>
                </div>
                <div class="how-card-body">
                    <div class="how-step-num"><?php echo $step['step']; ?></div>
                    <h3 class="how-card-title"><?php echo htmlspecialchars($step['title']); ?></h3>
                    <p class="how-card-text"><?php echo htmlspecialchars($step['text']); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ─── FEATURED CHEFS ─── -->
<?php if (count($chefs) > 0): ?>
<section class="section section-alt fade-in-section">
    <div class="container">
        <h2 class="section-title">Book Your Personal Chef in <span style="color:var(--color-accent)" class="js-rotating-city">Austin</span></h2>
        <p class="section-subtitle">Fine Dining at Home — Your personal chef. A truly private experience.</p>

        <div class="chef-carousel-wrap">
            <button class="chef-carousel-btn chef-carousel-prev" aria-label="Previous">&#8249;</button>
            <div class="chef-carousel-track-wrap">
                <div class="chef-carousel-track">
                    <?php foreach ($chefs as $chef): ?>
                    <a href="<?php echo $chef['profileUrl']; ?>" class="chef-carousel-slide" style="text-decoration:none;color:inherit">
                        <div class="card">
                            <div class="chef-card-image-wrap">
                                <img src="<?php echo $chef['profilePhoto']; ?>" alt="Chef <?php echo htmlspecialchars($chef['lastName']); ?>" class="chef-card-image" loading="lazy">
                                <?php if (!empty($chef['usp'])): ?>
                                <span class="chef-card-badge"><?php echo htmlspecialchars($chef['usp']); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="chef-card-body">
                                <h3 class="chef-card-name"><?php echo htmlspecialchars($chef['lastName']); ?></h3>
                                <?php if ($chef['rating'] > 0): ?>
                                <div style="margin-bottom:0.35rem">
                                    <span class="stars"><?php echo str_repeat('★', round($chef['rating'])); ?></span>
                                    <span style="font-size:0.75rem;color:var(--color-text-muted);margin-left:6px">(<?php echo $chef['reviewCount']; ?>)</span>
                                </div>
                                <?php endif; ?>
                                <p class="chef-card-location">📍 <?php echo htmlspecialchars($chef['city']); ?></p>
                                <p class="chef-card-tagline"><?php echo htmlspecialchars($chef['cuisinesDisplay']); ?></p>
                                <p class="chef-card-min">Min. Order <strong>$<?php echo $chef['minimumSpend']; ?>+</strong></p>
                                <span class="chef-card-cta">View Profile →</span>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <button class="chef-carousel-btn chef-carousel-next" aria-label="Next">&#8250;</button>
        </div>

        <div class="chef-carousel-dots"></div>

        <div class="homepage-cta-group">
            <a href="/customer-enquiry" class="btn btn-primary btn-lg">Get Started</a>
            <a href="/our-chefs" class="btn btn-secondary">Browse Chefs</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ─── CHEF PACKAGES / SERVICES ─── -->
<?php if (count($services) > 0): ?>
<section class="section fade-in-section">
    <div class="container">
        <h2 class="section-title">Chef Packages</h2>
        <p class="section-subtitle section-subtitle-tight">From casual meals to luxury dining at home.</p>
        <p class="section-subtitle section-subtitle-compact">Chefs cook onsite. Groceries included. Kitchen clean up.</p>
        <div class="services-grid">
            <?php foreach ($services as $svc): ?>
            <div class="card service-card">
                <div class="service-card-media">
                    <img src="<?php echo $svc['image']; ?>" alt="<?php echo htmlspecialchars($svc['alt']); ?>" loading="lazy">
                </div>
                <div class="service-card-body">
                    <div class="service-card-meta">
                        <p class="service-card-eyebrow"><?php echo htmlspecialchars($svc['eyebrow']); ?></p>
                        <?php if (!empty($svc['serviceStyle'])): ?>
                        <p class="service-card-style"><?php echo htmlspecialchars($svc['serviceStyle']); ?></p>
                        <?php endif; ?>
                    </div>
                    <h3 class="service-card-title"><?php echo htmlspecialchars($svc['title']); ?></h3>
                    <p class="service-card-summary"><?php echo $svc['summaryHtml']; ?></p>
                    <ul class="service-card-pricing">
                        <?php foreach ($svc['pricing'] as $tier): ?>
                        <li><?php echo htmlspecialchars($tier); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="service-card-detail"><?php echo htmlspecialchars($svc['detail']); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ─── PARTY HELPER PACKAGES ─── -->
<?php if (count($partyHelpers) > 0): ?>
<section class="section section-alt fade-in-section">
    <div class="container">
        <h2 class="section-title">Party Helper Packages</h2>
        <p class="section-subtitle">Party Helpers to setup, serve, and clean — so you can enjoy with your guests.</p>
        <div class="party-grid">
            <?php foreach ($partyHelpers as $pkg): ?>
            <div class="card party-card">
                <img src="<?php echo $pkg['image']; ?>" alt="<?php echo htmlspecialchars($pkg['title']); ?>" loading="lazy">
                <h3 class="party-card-title"><?php echo htmlspecialchars($pkg['title']); ?></h3>
                <p class="party-card-price"><?php echo $pkg['price']; ?></p>
                <ul class="party-card-features">
                    <?php foreach ($pkg['features'] as $f): ?>
                    <li><?php echo htmlspecialchars($f); ?></li>
                    <?php endforeach; ?>
                </ul>
                <p style="font-size:0.8rem;color:var(--color-text-muted)">📍 Available in <?php echo htmlspecialchars($pkg['availability']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ─── EXPERIENCES ─── -->
<?php if (count($experiences) > 0): ?>
<section class="section fade-in-section">
    <div class="container">
        <h2 class="section-title">Turn Dinner Into an Experience</h2>
        <p class="section-subtitle">Connect with our party partners to elevate your chef experience</p>
        <div class="experience-grid">
            <?php foreach ($experiences as $exp): ?>
            <div class="card experience-card">
                <img src="<?php echo $exp['image']; ?>" alt="<?php echo htmlspecialchars($exp['title']); ?>" loading="lazy">
                <?php if ($exp['comingSoon']): ?>
                <span class="experience-badge">Coming Soon</span>
                <?php endif; ?>
                <div class="experience-body">
                    <h3 style="font-size:1.1rem;font-weight:700;margin:0 0 0.25rem"><?php echo htmlspecialchars($exp['title']); ?></h3>
                    <p style="font-size:0.85rem;color:var(--color-accent);margin:0 0 0.5rem;font-weight:600"><?php echo htmlspecialchars($exp['tagline']); ?></p>
                    <p style="font-size:0.9rem;color:var(--color-text-muted);margin:0 0 0.75rem;line-height:1.5"><?php echo htmlspecialchars($exp['description']); ?></p>
                    <div style="font-size:0.85rem;color:var(--color-text-muted)">
                        <span>Starting from: <strong><?php echo $exp['price']; ?></strong></span><br>
                        <span>📍 <?php echo htmlspecialchars($exp['availability']); ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ─── STATS ─── -->
<?php if (count($stats) > 0): ?>
<section class="stats-section fade-in-section">
    <div class="container">
        <div class="stats-grid">
            <?php foreach ($stats as $stat): ?>
            <div>
                <h3 class="stat-count"><?php echo $stat['count']; ?>+</h3>
                <p class="stat-label"><?php echo htmlspecialchars($stat['label']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ─── WHY PLATESFULL ─── -->
<section class="section section-why fade-in-section">
    <div class="container">
        <h2 class="section-title">Why Platesfull?</h2>
        <div class="value-grid">
            <div class="value-card card"><span class="value-icon" aria-hidden="true">✓</span><h3 class="value-title">Verified Chefs</h3><p class="value-desc">Every chef is vetted, insured, and reviewed by real customers so you can book with confidence.</p></div>
            <div class="value-card card"><span class="value-icon" aria-hidden="true">$</span><h3 class="value-title">Flexible Pricing</h3><p class="value-desc">Choose from one-off dinners, weekly meal prep, or full event catering — no hidden fees.</p></div>
            <div class="value-card card"><span class="value-icon" aria-hidden="true">♥</span><h3 class="value-title">Personalized Experiences</h3><p class="value-desc">Menus tailored to your taste, dietary needs, and occasion. Your kitchen, your rules.</p></div>
            <div class="value-card card"><span class="value-icon" aria-hidden="true">✦</span><h3 class="value-title">We Handle the Cleanup</h3><p class="value-desc">Your chef leaves your kitchen spotless. You just enjoy the meal.</p></div>
        </div>
    </div>
</section>

<!-- ─── CTA BANNER ─── -->
<section class="cta-banner fade-in-section">
    <div class="container">
        <h2>Need help choosing the right Chef?</h2>
        <p>We'll match you with the perfect chef for your occasion.</p>
        <a href="/customer-enquiry" class="btn btn-lg" style="background:#fff;color:var(--color-accent);font-weight:700;border-radius:var(--radius);padding:0.9rem 2rem">Get Started</a>
    </div>
</section>

<!-- ─── BOOK NOW MODAL (hidden) ─── -->
<div id="quote-overlay" class="quote-overlay hidden" onclick="closeQuoteModal()"></div>

<?php include('include-footer-new.php'); ?>
