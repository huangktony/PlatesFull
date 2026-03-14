<?php
/**
 * PlatesFull — Our Chefs (New Frontend)
 * Server-rendered PHP + vanilla HTML/CSS/JS.
 * Matches the React OurChefs.jsx design with filter bar + chef grid.
 */

if (session_status() === PHP_SESSION_NONE) { session_start(); }

$dbAvailable = false;
try {
    include('include-config.php');
    $dbAvailable = isset($mysqli) && !$mysqli->connect_error;
} catch (\Throwable $e) {
    $domainName = '';
    $urlChefDocumentsLink = '/chef-documents';
}

$pageTitle = 'Our Chefs | Platesfull';
$pageDescription = 'Browse verified personal chefs. Filter by location, cuisine, and budget to find the perfect chef for your event.';

// ── Fetch SEO (if available) ─────────────────────────────
if ($dbAvailable) {
    $seoSql = $mysqli->query("SELECT * FROM website_seo WHERE seoID = 2");
    if ($seoRow = mysqli_fetch_assoc($seoSql)) {
        $pageTitle = $seoRow['seoTitle'] ?: $pageTitle;
        $pageDescription = $seoRow['seoDescription'] ?: $pageDescription;
    }
}

// ── Fetch Cities for filter ──────────────────────────────
$cities = [];
if ($dbAvailable) {
    $citySql = $mysqli->query("SELECT cityID, cityName FROM sm_city WHERE cityFlag = 1 AND cityForFooter = 1 ORDER BY cityName");
    while ($row = mysqli_fetch_assoc($citySql)) {
        $cities[] = $row;
    }
}
if (empty($cities)) {
    $cities = [
        ['cityID' => 1, 'cityName' => 'Austin'],
        ['cityID' => 2, 'cityName' => 'Dallas'],
        ['cityID' => 3, 'cityName' => 'Houston'],
        ['cityID' => 4, 'cityName' => 'San Antonio'],
        ['cityID' => 5, 'cityName' => 'San Diego'],
    ];
}

// ── Fetch Cuisines for filter ────────────────────────────
$cuisines = [];
if ($dbAvailable) {
    $cuisineSql = $mysqli->query("SELECT cuisinesID, cuisinesName FROM sm_cuisines WHERE cuisinesFlag = 1 ORDER BY cuisinesName");
    while ($row = mysqli_fetch_assoc($cuisineSql)) {
        $cuisines[] = $row;
    }
}
if (empty($cuisines)) {
    $cuisines = [
        ['cuisinesID' => 1, 'cuisinesName' => 'American'],
        ['cuisinesID' => 2, 'cuisinesName' => 'Asian'],
        ['cuisinesID' => 3, 'cuisinesName' => 'BBQ'],
        ['cuisinesID' => 4, 'cuisinesName' => 'French'],
        ['cuisinesID' => 5, 'cuisinesName' => 'Italian'],
        ['cuisinesID' => 6, 'cuisinesName' => 'Mediterranean'],
        ['cuisinesID' => 7, 'cuisinesName' => 'Mexican'],
    ];
}

// ── Fetch Chefs ──────────────────────────────────────────
$chefs = [];
if ($dbAvailable) {
    $chefSql = $mysqli->query("
        SELECT * FROM ppl_chef
        WHERE chefRegisterDone = 1
          AND chefActive = 'Active'
          AND chefShowInWeb = 'Yes'
          AND chefFlag = 1
          AND chefInterestedIn = 'Chef'
        ORDER BY chefCreatedDate ASC
    ");

    if ($chefSql && mysqli_num_rows($chefSql) > 0) {
        while ($chefRow = mysqli_fetch_array($chefSql)) {
            $chefID        = trim($chefRow['chefID']);
            $chefUniqueID  = trim($chefRow['chefUniqueID']);
            $chefLastName  = trim($chefRow['chefLastName']);
            $chefLastNameUrl = clean(str_replace(' ', '-', strtolower($chefLastName)));

            // ── City ──
            $cityName = '';
            $chefCityID = trim($chefRow['chefCityID']);
            if ($chefCityID > 0) {
                $citySql2 = $mysqli->query("SELECT cityName FROM sm_city WHERE cityID = '$chefCityID' AND cityFlag = 1");
                $cityRow2 = mysqli_fetch_array($citySql2);
                $cityName = $cityRow2['cityName'] ?? '';
            }

            // ── Cities Served (for filtering) ──
            $chefCityServedNames = [];
            $chefCityServed = $chefRow['chefCityServed'];
            if ($chefCityServed != '') {
                $chefCityServedArr = json_decode($chefCityServed, true);
                if (is_array($chefCityServedArr)) {
                    foreach ($chefCityServedArr as $cid) {
                        $cs = $mysqli->query("SELECT cityName FROM sm_city WHERE cityID = '$cid' AND cityFlag = 1");
                        $cr = mysqli_fetch_array($cs);
                        if ($cr) $chefCityServedNames[] = $cr['cityName'];
                    }
                }
            }
            $cityList = count($chefCityServedNames) > 5
                ? implode(', ', array_slice($chefCityServedNames, 0, 5)) . ' & more...'
                : implode(', ', $chefCityServedNames);

            // ── Cuisines ──
            $cuisineNames = [];
            $chefDishesSupported = $chefRow['chefDishesSupported'];
            if ($chefDishesSupported != '') {
                $arr = json_decode($chefDishesSupported, true);
                if (is_array($arr)) {
                    $arr = array_filter($arr);
                    foreach ($arr as $cuisineID) {
                        $cSql = $mysqli->query("SELECT cuisinesName FROM sm_cuisines WHERE cuisinesID = '$cuisineID' AND cuisinesFlag = 1");
                        $cRow = mysqli_fetch_array($cSql);
                        if ($cRow) $cuisineNames[] = $cRow['cuisinesName'];
                    }
                }
            }

            // ── USP ──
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

            // ── Features ──
            $chefFeatureAll = '';
            $chefFeature = $chefRow['chefFeature'];
            if ($chefFeature != '') {
                $chefFeatureArr = json_decode($chefFeature, true);
                if (is_array($chefFeatureArr)) {
                    $featureNames = [];
                    foreach ($chefFeatureArr as $fid) {
                        $fSql = $mysqli->query("SELECT cheffeatureName FROM sm_chef_feature WHERE cheffeatureID = '$fid' AND cheffeatureFlag = 1");
                        $fRow = mysqli_fetch_array($fSql);
                        if ($fRow) $featureNames[] = $fRow['cheffeatureName'];
                    }
                    $chefFeatureAll = implode(', ', $featureNames);
                }
            }

            // ── Profile Photo ──
            $profilePhotoArr = json_decode($chefRow['chefProfilePhoto'], true);
            $profilePhoto = $profilePhotoArr[1] ?? 'no-img-chef.png';
            if ($profilePhoto == '') $profilePhoto = 'no-img-chef.png';

            // ── Ratings ──
            $ratingAvg = 0; $reviewCount = 0;
            $ratingSql = $mysqli->query("SELECT * FROM customer_ratings WHERE chefID = '$chefID'");
            $reviewCount = mysqli_num_rows($ratingSql);
            if ($reviewCount > 0) {
                $totalPoints = 0;
                while ($rRow = mysqli_fetch_array($ratingSql)) { $totalPoints += $rRow['ratingPoints']; }
                $ratingAvg = round($totalPoints / $reviewCount, 1);
            }

            $chefMinimumSpend = (float)$chefRow['chefMinimumSpend'];

            $chefs[] = [
                'id'             => (int)$chefID,
                'uniqueId'       => $chefUniqueID,
                'lastName'       => $chefLastName,
                'city'           => $cityName,
                'citiesServed'   => $chefCityServedNames,
                'cityList'       => $cityList,
                'cuisines'       => $cuisineNames,
                'usp'            => $usp,
                'features'       => $chefFeatureAll,
                'minimumSpend'   => $chefMinimumSpend,
                'profilePhoto'   => $urlChefDocumentsLink . '/' . $profilePhoto,
                'profileUrl'     => $domainName . '/profile/' . $chefLastNameUrl . '/' . $chefUniqueID,
                'rating'         => $ratingAvg,
                'reviewCount'    => $reviewCount,
            ];
        }
    }
}

// ── Fallback demo chefs ──
if (empty($chefs)) {
    $chefs = [
        ['id'=>1,'uniqueId'=>'demo1','lastName'=>'Martinez','city'=>'Austin','citiesServed'=>['Austin','Cedar Park','Round Rock'],'cityList'=>'Austin, Cedar Park, Round Rock','cuisines'=>['Italian','Mediterranean','French'],'usp'=>'Michelin-trained','features'=>'Dinner Parties, Wine Pairing','minimumSpend'=>150,'profilePhoto'=>'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=400&h=400&fit=crop','profileUrl'=>'#','rating'=>4.9,'reviewCount'=>12],
        ['id'=>2,'uniqueId'=>'demo2','lastName'=>'Chen','city'=>'Dallas','citiesServed'=>['Dallas','Plano'],'cityList'=>'Dallas, Plano','cuisines'=>['Asian','Japanese','Fusion'],'usp'=>'Farm-to-table specialist','features'=>'Meal Prep, Private Dinners','minimumSpend'=>120,'profilePhoto'=>'https://images.unsplash.com/photo-1581299894007-aaa50297cf16?w=400&h=400&fit=crop','profileUrl'=>'#','rating'=>4.8,'reviewCount'=>8],
        ['id'=>3,'uniqueId'=>'demo3','lastName'=>'Williams','city'=>'Houston','citiesServed'=>['Houston','Sugar Land'],'cityList'=>'Houston, Sugar Land','cuisines'=>['American','BBQ','Southern'],'usp'=>'Award-winning pitmaster','features'=>'Events, BBQ Catering','minimumSpend'=>100,'profilePhoto'=>'https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=400&h=400&fit=crop','profileUrl'=>'#','rating'=>4.7,'reviewCount'=>15],
        ['id'=>4,'uniqueId'=>'demo4','lastName'=>'Patel','city'=>'San Antonio','citiesServed'=>['San Antonio'],'cityList'=>'San Antonio','cuisines'=>['Indian','Mediterranean','Fusion'],'usp'=>'Vegetarian specialist','features'=>'Meal Prep, Private Events','minimumSpend'=>130,'profilePhoto'=>'https://images.unsplash.com/photo-1600565193348-f74bd3c7ccdf?w=400&h=400&fit=crop','profileUrl'=>'#','rating'=>4.6,'reviewCount'=>7],
        ['id'=>5,'uniqueId'=>'demo5','lastName'=>'Garcia','city'=>'Austin','citiesServed'=>['Austin','Georgetown','Leander'],'cityList'=>'Austin, Georgetown, Leander','cuisines'=>['Mexican','Latin American','Spanish'],'usp'=>'Authentic regional cuisine','features'=>'Dinner Parties, Holiday Feasts','minimumSpend'=>110,'profilePhoto'=>'https://images.unsplash.com/photo-1583394293214-28ez1c9f18a8?w=400&h=400&fit=crop','profileUrl'=>'#','rating'=>4.5,'reviewCount'=>10],
        ['id'=>6,'uniqueId'=>'demo6','lastName'=>'Thompson','city'=>'Dallas','citiesServed'=>['Dallas','Fort Worth'],'cityList'=>'Dallas, Fort Worth','cuisines'=>['French','Continental','Steak'],'usp'=>'Fine dining expert','features'=>'Multi-Course Dinners, Wine Events','minimumSpend'=>200,'profilePhoto'=>'https://images.unsplash.com/photo-1607631568461-83c4e0b2bdcc?w=400&h=400&fit=crop','profileUrl'=>'#','rating'=>5.0,'reviewCount'=>3],
    ];
}

// Encode chefs data as JSON for client-side filtering
$chefsJson = json_encode($chefs, JSON_HEX_APOS | JSON_HEX_QUOT);

// Structured data
$extraHead = '
<script type="application/ld+json">
{
  "@context":"https://schema.org","@type":"FoodEstablishment",
  "name":"Platesfull","url":"https://www.platesfull.com/our-chefs",
  "headline":"Check out our chefs for an elevated in-home dining experience",
  "description":"' . htmlspecialchars($pageDescription) . '",
  "priceRange":"$$",
  "servesCuisine":["American","Continental","Italian","Mediterranean","Asian","Steak Menus","Fusion","Custom Menus"],
  "sameAs":["https://www.instagram.com/the.platesfull","https://www.facebook.com/profile.php?id=61561139441687","https://www.linkedin.com/company/platesfull/"],
  "contactPoint":{"@type":"ContactPoint","telephone":"+1 512 256 0732","contactType":"customer support","areaServed":"United States of America"}
}
</script>';

include('include-header-new.php');
?>

<!-- ── Page Header ────────────────────────────────── -->
<section class="oc-page-header">
    <div class="container">
        <h1 class="oc-page-title">Our Chefs</h1>
        <p class="oc-page-subtitle">Browse verified personal chefs. Filter by location, cuisine, and budget.</p>
    </div>
</section>

<!-- ── Filter Bar ─────────────────────────────────── -->
<section class="section oc-filter-section">
    <div class="container">
        <div class="oc-filter-bar card">
            <div class="oc-filter-bar-header">
                <h2 class="oc-filter-bar-title">Filters</h2>
                <button type="button" class="oc-filter-clear-btn" id="clearFiltersBtn" style="display:none;" onclick="clearAllFilters()">
                    Clear all (<span id="activeFilterCount">0</span>)
                </button>
            </div>
            <div class="oc-filter-grid">
                <!-- City Multi-Select -->
                <div class="oc-form-row" id="cityFilterRow">
                    <label class="oc-form-label">City</label>
                    <button type="button" class="oc-ms-trigger" onclick="toggleDropdown('cityDropdown')">
                        <span class="oc-ms-placeholder" id="cityPlaceholder">All cities</span>
                        <span class="oc-ms-arrow" id="cityArrow">&#9662;</span>
                    </button>
                    <div class="oc-ms-chips" id="cityChips"></div>
                    <div class="oc-ms-dropdown" id="cityDropdown" style="display:none;">
                        <?php foreach ($cities as $city): ?>
                        <label class="oc-ms-option">
                            <input type="checkbox" value="<?php echo htmlspecialchars($city['cityName']); ?>" onchange="handleCityFilter()">
                            <span><?php echo htmlspecialchars($city['cityName']); ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Cuisine Multi-Select -->
                <div class="oc-form-row" id="cuisineFilterRow">
                    <label class="oc-form-label">Cuisine</label>
                    <button type="button" class="oc-ms-trigger" onclick="toggleDropdown('cuisineDropdown')">
                        <span class="oc-ms-placeholder" id="cuisinePlaceholder">All cuisines</span>
                        <span class="oc-ms-arrow" id="cuisineArrow">&#9662;</span>
                    </button>
                    <div class="oc-ms-chips" id="cuisineChips"></div>
                    <div class="oc-ms-dropdown" id="cuisineDropdown" style="display:none;">
                        <?php foreach ($cuisines as $cuisine): ?>
                        <label class="oc-ms-option">
                            <input type="checkbox" value="<?php echo htmlspecialchars($cuisine['cuisinesName']); ?>" onchange="handleCuisineFilter()">
                            <span><?php echo htmlspecialchars($cuisine['cuisinesName']); ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Budget Range -->
                <div class="oc-form-row">
                    <label class="oc-form-label" id="budgetLabel">Price range: $0 – $1000</label>
                    <div class="oc-range-group">
                        <div class="oc-range-row">
                            <span class="oc-range-label">Min</span>
                            <input type="range" min="0" max="1000" step="10" value="0" class="oc-range-slider" id="budgetMin" oninput="handleBudgetFilter()">
                            <span class="oc-range-value" id="budgetMinVal">$0</span>
                        </div>
                        <div class="oc-range-row">
                            <span class="oc-range-label">Max</span>
                            <input type="range" min="0" max="1000" step="10" value="1000" class="oc-range-slider" id="budgetMax" oninput="handleBudgetFilter()">
                            <span class="oc-range-value" id="budgetMaxVal">$1000</span>
                        </div>
                    </div>
                </div>

                <!-- Search -->
                <div class="oc-form-row">
                    <label class="oc-form-label">Search</label>
                    <input type="text" class="oc-form-input" id="chefSearch" placeholder="Search by name..." oninput="handleSearchFilter()">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Chef Grid ──────────────────────────────────── -->
<section class="section">
    <div class="container">
        <p class="oc-results-count" id="resultsCount">Showing <?php echo count($chefs); ?> chefs</p>

        <div class="oc-chef-grid" id="chefGrid">
            <?php foreach ($chefs as $chef): ?>
            <article class="oc-chef-card card"
                     data-cities="<?php echo htmlspecialchars(json_encode($chef['citiesServed'])); ?>"
                     data-cuisines="<?php echo htmlspecialchars(json_encode($chef['cuisines'])); ?>"
                     data-min-spend="<?php echo $chef['minimumSpend']; ?>"
                     data-name="<?php echo htmlspecialchars(strtolower($chef['lastName'])); ?>">
                <a href="<?php echo htmlspecialchars($chef['profileUrl']); ?>" class="oc-chef-card-link">
                    <div class="oc-chef-card-image-wrap">
                        <img src="<?php echo htmlspecialchars($chef['profilePhoto']); ?>"
                             alt="Chef <?php echo htmlspecialchars($chef['lastName']); ?>"
                             class="oc-chef-card-image"
                             loading="lazy">
                        <?php if (!empty($chef['usp'])): ?>
                        <span class="oc-chef-card-badge"><?php echo htmlspecialchars($chef['usp']); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="oc-chef-card-body">
                        <h3 class="oc-chef-card-name"><?php echo htmlspecialchars($chef['lastName']); ?></h3>

                        <?php if (!empty($chef['features'])): ?>
                        <p class="oc-chef-card-tagline"><?php echo htmlspecialchars($chef['features']); ?></p>
                        <?php endif; ?>

                        <?php if (!empty($chef['cuisines'])): ?>
                        <div class="oc-chef-card-cuisines">
                            <?php foreach (array_slice($chef['cuisines'], 0, 4) as $c): ?>
                            <span class="oc-chef-tag"><?php echo htmlspecialchars($c); ?></span>
                            <?php endforeach; ?>
                            <?php if (count($chef['cuisines']) > 4): ?>
                            <span class="oc-chef-tag">+<?php echo count($chef['cuisines']) - 4; ?> more</span>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($chef['cityList'])): ?>
                        <p class="oc-chef-card-location">📍 <?php echo htmlspecialchars($chef['cityList']); ?></p>
                        <?php endif; ?>

                        <div class="oc-chef-card-footer">
                            <span class="oc-chef-card-price">
                                <?php if ($chef['minimumSpend'] > 0): ?>
                                    $<?php echo number_format($chef['minimumSpend']); ?> <span class="oc-chef-card-price-label">min. order</span>
                                <?php endif; ?>
                            </span>
                            <?php if ($chef['rating'] > 0): ?>
                            <span class="oc-chef-card-rating">★ <?php echo number_format($chef['rating'], 1); ?> (<?php echo $chef['reviewCount']; ?>)</span>
                            <?php endif; ?>
                            <span class="oc-chef-card-cta">View Profile →</span>
                        </div>
                    </div>
                </a>
            </article>
            <?php endforeach; ?>
        </div>

        <p class="oc-no-results" id="noResults" style="display:none;">No chefs match your filters. Try adjusting your criteria.</p>
    </div>
</section>

<!-- ── CTA Banner ─────────────────────────────────── -->
<section class="cta-banner section">
    <div class="container" style="text-align:center;">
        <h2 style="font-family:var(--font-display);font-size:2rem;margin-bottom:1rem;color:#fff;">Can't find the right chef?</h2>
        <p style="color:rgba(255,255,255,0.9);margin-bottom:2rem;max-width:500px;margin-left:auto;margin-right:auto;">
            Submit a free quote and let chefs come to you with custom menu proposals for your event.
        </p>
        <a href="/customer-enquiry" class="btn btn-primary">Get a Free Quote</a>
    </div>
</section>

<?php
$extraScripts = '
<script>
/* ── Our Chefs — Client-Side Filtering ──────────────── */
(function() {
    var selectedCities = [];
    var selectedCuisines = [];

    function getCards() { return document.querySelectorAll(".oc-chef-card"); }

    function updateResultsCount(count) {
        var el = document.getElementById("resultsCount");
        if (el) el.textContent = "Showing " + count + " chef" + (count !== 1 ? "s" : "");
    }

    function updateClearBtn() {
        var bMin = parseInt(document.getElementById("budgetMin").value);
        var bMax = parseInt(document.getElementById("budgetMax").value);
        var search = document.getElementById("chefSearch").value.trim();
        var count = selectedCities.length + selectedCuisines.length + (bMin > 0 || bMax < 1000 ? 1 : 0) + (search ? 1 : 0);
        var btn = document.getElementById("clearFiltersBtn");
        var span = document.getElementById("activeFilterCount");
        if (count > 0) { btn.style.display = "inline-block"; span.textContent = count; }
        else { btn.style.display = "none"; }
    }

    function applyFilters() {
        var bMin = parseInt(document.getElementById("budgetMin").value);
        var bMax = parseInt(document.getElementById("budgetMax").value);
        var search = document.getElementById("chefSearch").value.trim().toLowerCase();
        var cards = getCards();
        var shown = 0;

        cards.forEach(function(card) {
            var cities = JSON.parse(card.getAttribute("data-cities") || "[]");
            var cuisns = JSON.parse(card.getAttribute("data-cuisines") || "[]");
            var minSpend = parseFloat(card.getAttribute("data-min-spend") || "0");
            var name = card.getAttribute("data-name") || "";

            var show = true;

            // City filter
            if (selectedCities.length > 0) {
                var hasCity = false;
                for (var i = 0; i < selectedCities.length; i++) {
                    for (var j = 0; j < cities.length; j++) {
                        if (cities[j] === selectedCities[i]) { hasCity = true; break; }
                    }
                    if (hasCity) break;
                }
                if (!hasCity) show = false;
            }

            // Cuisine filter
            if (show && selectedCuisines.length > 0) {
                var hasCuisine = false;
                for (var i = 0; i < selectedCuisines.length; i++) {
                    for (var j = 0; j < cuisns.length; j++) {
                        if (cuisns[j] === selectedCuisines[i]) { hasCuisine = true; break; }
                    }
                    if (hasCuisine) break;
                }
                if (!hasCuisine) show = false;
            }

            // Budget filter
            if (show && minSpend > 0 && (minSpend < bMin || minSpend > bMax)) {
                show = false;
            }

            // Search filter
            if (show && search && name.indexOf(search) === -1) {
                show = false;
            }

            card.style.display = show ? "" : "none";
            if (show) shown++;
        });

        updateResultsCount(shown);
        document.getElementById("noResults").style.display = shown === 0 ? "block" : "none";
        updateClearBtn();
    }

    function renderChips(containerId, items, removeCallback) {
        var el = document.getElementById(containerId);
        el.innerHTML = "";
        items.forEach(function(val) {
            var chip = document.createElement("span");
            chip.className = "oc-ms-chip";
            chip.innerHTML = val + " <button type=\"button\" class=\"oc-ms-chip-x\" onclick=\"event.stopPropagation();\">&times;</button>";
            chip.querySelector("button").addEventListener("click", function() { removeCallback(val); });
            el.appendChild(chip);
        });
    }

    // Expose globally
    window.toggleDropdown = function(id) {
        var dd = document.getElementById(id);
        var isOpen = dd.style.display !== "none";
        // Close all dropdowns first
        document.querySelectorAll(".oc-ms-dropdown").forEach(function(d) { d.style.display = "none"; });
        document.querySelectorAll(".oc-ms-arrow").forEach(function(a) { a.classList.remove("oc-ms-arrow-up"); });
        if (!isOpen) {
            dd.style.display = "block";
            var arrowId = id === "cityDropdown" ? "cityArrow" : "cuisineArrow";
            document.getElementById(arrowId).classList.add("oc-ms-arrow-up");
        }
    };

    window.handleCityFilter = function() {
        selectedCities = [];
        document.querySelectorAll("#cityDropdown input:checked").forEach(function(cb) {
            selectedCities.push(cb.value);
        });
        var placeholder = document.getElementById("cityPlaceholder");
        placeholder.textContent = selectedCities.length === 0 ? "All cities" : selectedCities.length + " selected";
        placeholder.className = selectedCities.length > 0 ? "oc-ms-summary" : "oc-ms-placeholder";
        renderChips("cityChips", selectedCities, function(val) {
            selectedCities = selectedCities.filter(function(v) { return v !== val; });
            document.querySelectorAll("#cityDropdown input").forEach(function(cb) {
                if (cb.value === val) cb.checked = false;
            });
            handleCityFilter();
        });
        applyFilters();
    };

    window.handleCuisineFilter = function() {
        selectedCuisines = [];
        document.querySelectorAll("#cuisineDropdown input:checked").forEach(function(cb) {
            selectedCuisines.push(cb.value);
        });
        var placeholder = document.getElementById("cuisinePlaceholder");
        placeholder.textContent = selectedCuisines.length === 0 ? "All cuisines" : selectedCuisines.length + " selected";
        placeholder.className = selectedCuisines.length > 0 ? "oc-ms-summary" : "oc-ms-placeholder";
        renderChips("cuisineChips", selectedCuisines, function(val) {
            selectedCuisines = selectedCuisines.filter(function(v) { return v !== val; });
            document.querySelectorAll("#cuisineDropdown input").forEach(function(cb) {
                if (cb.value === val) cb.checked = false;
            });
            handleCuisineFilter();
        });
        applyFilters();
    };

    window.handleBudgetFilter = function() {
        var bMin = parseInt(document.getElementById("budgetMin").value);
        var bMax = parseInt(document.getElementById("budgetMax").value);
        if (bMin > bMax) { document.getElementById("budgetMin").value = bMax; bMin = bMax; }
        document.getElementById("budgetMinVal").textContent = "$" + bMin;
        document.getElementById("budgetMaxVal").textContent = "$" + bMax;
        document.getElementById("budgetLabel").textContent = "Price range: $" + bMin + " – $" + bMax;
        applyFilters();
    };

    window.handleSearchFilter = function() { applyFilters(); };

    window.clearAllFilters = function() {
        selectedCities = [];
        selectedCuisines = [];
        document.querySelectorAll(".oc-ms-dropdown input").forEach(function(cb) { cb.checked = false; });
        document.getElementById("cityPlaceholder").textContent = "All cities";
        document.getElementById("cityPlaceholder").className = "oc-ms-placeholder";
        document.getElementById("cuisinePlaceholder").textContent = "All cuisines";
        document.getElementById("cuisinePlaceholder").className = "oc-ms-placeholder";
        document.getElementById("cityChips").innerHTML = "";
        document.getElementById("cuisineChips").innerHTML = "";
        document.getElementById("budgetMin").value = 0;
        document.getElementById("budgetMax").value = 1000;
        document.getElementById("budgetMinVal").textContent = "$0";
        document.getElementById("budgetMaxVal").textContent = "$1000";
        document.getElementById("budgetLabel").textContent = "Price range: $0 – $1000";
        document.getElementById("chefSearch").value = "";
        applyFilters();
    };

    // Close dropdowns on outside click
    document.addEventListener("click", function(e) {
        if (!e.target.closest(".oc-form-row")) {
            document.querySelectorAll(".oc-ms-dropdown").forEach(function(d) { d.style.display = "none"; });
            document.querySelectorAll(".oc-ms-arrow").forEach(function(a) { a.classList.remove("oc-ms-arrow-up"); });
        }
    });
})();
</script>';

include('include-footer-new.php');
?>