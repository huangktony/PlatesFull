<?php
/**
 * PlatesFull — Our Menus (New Frontend)
 * Server-rendered PHP + vanilla HTML/CSS/JS.
 * Renders live party menu data with lightweight client-side filtering.
 */

if (session_status() === PHP_SESSION_NONE) { session_start(); }

$dbAvailable = false;
try {
    include('include-config.php');
    $dbAvailable = isset($mysqli) && !$mysqli->connect_error;
} catch (\Throwable $e) {
    $domainName = '';
    $urlChefDocumentsLink = '/chef-documents';
    $urlDishImagesLink = '/dish-images';
}

$pageTitle = 'Our Menus | Platesfull';
$pageDescription = 'Browse chef-curated menus for private dinners, celebrations, and in-home dining experiences.';

if ($dbAvailable) {
    $seoSql = $mysqli->query("SELECT * FROM website_seo WHERE seoID = 3");
    if ($seoSql && $seoRow = mysqli_fetch_assoc($seoSql)) {
        $pageTitle = $seoRow['seoTitle'] ?: $pageTitle;
        $pageDescription = $seoRow['seoDescription'] ?: $pageDescription;
    }
}

$cities = [];
$cuisines = [];
$menus = [];
$maxMenuSpend = 1000;
$menuBlockedKeywords = ['test', 'tester', 'demo', 'sample', 'qa', 'mock', 'dummy'];

if ($dbAvailable) {
    $citySql = $mysqli->query("SELECT cityID, cityName FROM sm_city WHERE cityFlag = 1 AND cityForFooter = 1 ORDER BY cityName");
    if ($citySql) {
        while ($row = mysqli_fetch_assoc($citySql)) {
            $cities[] = $row;
        }
    }

    $cuisineSql = $mysqli->query("SELECT cuisinesID, cuisinesName FROM sm_cuisines WHERE cuisinesFlag = 1 ORDER BY cuisinesName");
    if ($cuisineSql) {
        while ($row = mysqli_fetch_assoc($cuisineSql)) {
            $cuisines[] = $row;
        }
    }

    $menuSql = $mysqli->query("
        SELECT
            pm.partymenuID,
            pm.partymenuUniqueID,
            pm.partymenuName,
            pm.partymenuDetails,
            pm.partymenuImages,
            pm.partymenuCuisine,
            pm.partymenuPerPersonStarting,
            pm.partymenuPerPersonCharge,
            pm.partymenuMinimumSpend,
            pm.partymenuDuration,
            pm.partymenuDietaryAttributes,
            pc.chefID,
            pc.chefUniqueID,
            pc.chefLastName,
            pc.chefProfilePhoto,
            pc.chefCityServed
        FROM party_menu pm
        INNER JOIN ppl_chef pc ON pm.chefID = pc.chefID
        WHERE pm.partymenuActiveStatus = 'Active'
          AND pm.partymenuFlag = 1
          AND pc.chefRegisterDone = 1
          AND pc.chefActive = 'Active'
          AND pc.chefShowInWeb = 'Yes'
          AND pc.chefFlag = 1
        ORDER BY pm.partymenuID DESC
    ");

    if ($menuSql) {
        while ($row = mysqli_fetch_assoc($menuSql)) {
            $partymenuName = trim($row['partymenuName']);
            $partymenuUniqueID = trim($row['partymenuUniqueID']);
            $partymenuNameUrl = clean(str_replace(' ', '-', strtolower($partymenuName)));
            $chefLastName = trim($row['chefLastName']);
            $chefLastNameUrl = clean(str_replace(' ', '-', strtolower($chefLastName)));
            $menuDetails = trim(strip_tags($row['partymenuDetails'] ?? ''));
            $searchBlob = strtolower(implode(' ', [
                $partymenuName,
                $partymenuUniqueID,
                $chefLastName,
            ]));

            $isBlockedMenu = false;
            foreach ($menuBlockedKeywords as $keyword) {
                if (strpos($searchBlob, $keyword) !== false) {
                    $isBlockedMenu = true;
                    break;
                }
            }

            $startingAt = (float)$row['partymenuPerPersonStarting'];
            $minimumSpend = (float)$row['partymenuMinimumSpend'];

            if ($isBlockedMenu || $partymenuName === '' || $minimumSpend <= 0) {
                continue;
            }

            $cuisineName = '';
            if (!empty($row['partymenuCuisine'])) {
                $cuisineID = (int)$row['partymenuCuisine'];
                $cuisineLookup = $mysqli->query("SELECT cuisinesName FROM sm_cuisines WHERE cuisinesID = '$cuisineID' AND cuisinesFlag = 1");
                if ($cuisineLookup && $cuisineRow = mysqli_fetch_assoc($cuisineLookup)) {
                    $cuisineName = $cuisineRow['cuisinesName'];
                }
            }

            $images = json_decode($row['partymenuImages'], true);
            $primaryImage = $images[1] ?? '';
            if ($primaryImage !== '') {
                $primaryImage = rtrim($urlDishImagesLink, '/') . '/' . $primaryImage;
            } else {
                $primaryImage = 'https://images.unsplash.com/photo-1544025162-d76694265947?w=900&h=700&fit=crop';
            }

            $profilePhotos = json_decode($row['chefProfilePhoto'], true);
            $chefAvatar = $profilePhotos[1] ?? 'no-img-chef.png';
            $chefAvatar = rtrim($urlChefDocumentsLink, '/') . '/' . $chefAvatar;

            $cityNames = [];
            if (!empty($row['chefCityServed'])) {
                $cityIds = json_decode($row['chefCityServed'], true);
                if (is_array($cityIds)) {
                    foreach ($cityIds as $cityId) {
                        $cityId = (int)$cityId;
                        if ($cityId <= 0) continue;
                        $cityLookup = $mysqli->query("SELECT cityName FROM sm_city WHERE cityID = '$cityId' AND cityFlag = 1");
                        if ($cityLookup && $cityRow = mysqli_fetch_assoc($cityLookup)) {
                            $cityNames[] = $cityRow['cityName'];
                        }
                    }
                }
            }
            $cityNames = array_values(array_unique(array_filter($cityNames)));

            $dietaryNames = [];
            if (!empty($row['partymenuDietaryAttributes'])) {
                $dietaryIds = json_decode($row['partymenuDietaryAttributes'], true);
                if (is_array($dietaryIds)) {
                    foreach ($dietaryIds as $dietaryId) {
                        $dietaryId = (int)$dietaryId;
                        if ($dietaryId <= 0) continue;
                        $dietaryLookup = $mysqli->query("SELECT dietaryattributesName FROM sm_dietary_attributes WHERE dietaryattributesID = '$dietaryId'");
                        if ($dietaryLookup && $dietaryRow = mysqli_fetch_assoc($dietaryLookup)) {
                            $dietaryNames[] = $dietaryRow['dietaryattributesName'];
                        }
                    }
                }
            }

            if ($cuisineName === '') {
                $cuisineName = 'Chef-curated';
            }

            if (empty($cityNames)) {
                $cityNames = ['Available on request'];
            }

            if ($menuDetails === '') {
                $menuDetails = 'Chef-curated in-home dining menu tailored for gatherings, celebrations, and private events.';
            }

            $maxMenuSpend = max($maxMenuSpend, (int)ceil($minimumSpend));

            $menus[] = [
                'id' => (int)$row['partymenuID'],
                'uniqueId' => $partymenuUniqueID,
                'name' => $partymenuName,
                'details' => $menuDetails,
                'image' => $primaryImage,
                'cuisine' => $cuisineName,
                'startingAt' => $startingAt,
                'minimumSpend' => $minimumSpend,
                'duration' => trim($row['partymenuDuration'] ?? ''),
                'dietary' => $dietaryNames,
                'citiesServed' => $cityNames,
                'cityList' => implode(', ', array_slice($cityNames, 0, 4)) . (count($cityNames) > 4 ? ' + more' : ''),
                'chefLastName' => $chefLastName,
                'chefAvatar' => $chefAvatar,
                'url' => $pgl_party_menu_booking . '/' . $chefLastNameUrl . '/' . $partymenuNameUrl . '/' . $row['chefUniqueID'] . '/' . $partymenuUniqueID,
            ];
        }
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

if (empty($cuisines)) {
    $cuisines = [
        ['cuisinesID' => 1, 'cuisinesName' => 'American'],
        ['cuisinesID' => 2, 'cuisinesName' => 'Italian'],
        ['cuisinesID' => 3, 'cuisinesName' => 'Mediterranean'],
        ['cuisinesID' => 4, 'cuisinesName' => 'Mexican'],
        ['cuisinesID' => 5, 'cuisinesName' => 'Asian'],
        ['cuisinesID' => 6, 'cuisinesName' => 'French'],
    ];
}

$menuBudgetMax = max(250, ((int)ceil($maxMenuSpend / 50)) * 50);

$extraHead = '
<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"ItemList",
  "name":"Platesfull Menus",
  "description":"' . htmlspecialchars($pageDescription) . '",
  "url":"https://www.platesfull.com/our-menus"
}
</script>';

include('include-header-new.php');
?>

<section class="om-page-header">
    <div class="container">
        <p class="om-eyebrow">Chef-curated dining</p>
        <h1 class="om-page-title">Our Menus</h1>
        <p class="om-page-subtitle">Browse dinner-party menus, celebration packages, and in-home experiences from Platesfull chefs.</p>
        <div class="om-header-stats">
            <div class="om-stat">
                <strong><?php echo count($menus); ?></strong>
                <span>Menus live</span>
            </div>
            <div class="om-stat">
                <strong><?php echo count($cuisines); ?></strong>
                <span>Cuisine styles</span>
            </div>
            <div class="om-stat">
                <strong><?php echo count($cities); ?></strong>
                <span>Cities served</span>
            </div>
        </div>
    </div>
</section>

<section class="section om-filter-section">
    <div class="container">
        <div class="card oc-filter-bar">
            <div class="oc-filter-bar-header">
                <h2 class="oc-filter-bar-title">Find the right menu</h2>
                <button type="button" class="oc-filter-clear-btn" id="clearMenuFiltersBtn" style="display:none;" onclick="clearAllMenuFilters()">
                    Clear all (<span id="activeMenuFilterCount">0</span>)
                </button>
            </div>
            <div class="oc-filter-grid">
                <div class="oc-form-row">
                    <label class="oc-form-label">City</label>
                    <button type="button" class="oc-ms-trigger" onclick="toggleMenuDropdown('menuCityDropdown')">
                        <span class="oc-ms-placeholder" id="menuCityPlaceholder">All cities</span>
                        <span class="oc-ms-arrow" id="menuCityArrow">&#9662;</span>
                    </button>
                    <div class="oc-ms-chips" id="menuCityChips"></div>
                    <div class="oc-ms-dropdown" id="menuCityDropdown" style="display:none;">
                        <?php foreach ($cities as $city): ?>
                        <label class="oc-ms-option">
                            <input type="checkbox" value="<?php echo htmlspecialchars($city['cityName']); ?>" onchange="handleMenuCityFilter()">
                            <span><?php echo htmlspecialchars($city['cityName']); ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="oc-form-row">
                    <label class="oc-form-label">Cuisine</label>
                    <button type="button" class="oc-ms-trigger" onclick="toggleMenuDropdown('menuCuisineDropdown')">
                        <span class="oc-ms-placeholder" id="menuCuisinePlaceholder">All cuisines</span>
                        <span class="oc-ms-arrow" id="menuCuisineArrow">&#9662;</span>
                    </button>
                    <div class="oc-ms-chips" id="menuCuisineChips"></div>
                    <div class="oc-ms-dropdown" id="menuCuisineDropdown" style="display:none;">
                        <?php foreach ($cuisines as $cuisine): ?>
                        <label class="oc-ms-option">
                            <input type="checkbox" value="<?php echo htmlspecialchars($cuisine['cuisinesName']); ?>" onchange="handleMenuCuisineFilter()">
                            <span><?php echo htmlspecialchars($cuisine['cuisinesName']); ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="oc-form-row">
                    <label class="oc-form-label" id="menuBudgetLabel">Minimum spend: $0 - $<?php echo $menuBudgetMax; ?></label>
                    <div class="oc-range-group">
                        <div class="oc-range-row">
                            <span class="oc-range-label">Min</span>
                            <input type="range" min="0" max="<?php echo $menuBudgetMax; ?>" step="25" value="0" class="oc-range-slider" id="menuBudgetMin" oninput="handleMenuBudgetFilter()">
                            <span class="oc-range-value" id="menuBudgetMinVal">$0</span>
                        </div>
                        <div class="oc-range-row">
                            <span class="oc-range-label">Max</span>
                            <input type="range" min="0" max="<?php echo $menuBudgetMax; ?>" step="25" value="<?php echo $menuBudgetMax; ?>" class="oc-range-slider" id="menuBudgetMax" oninput="handleMenuBudgetFilter()">
                            <span class="oc-range-value" id="menuBudgetMaxVal">$<?php echo $menuBudgetMax; ?></span>
                        </div>
                    </div>
                </div>

                <div class="oc-form-row">
                    <label class="oc-form-label">Search</label>
                    <input type="text" class="oc-form-input" id="menuSearch" placeholder="Search menus, chefs, or dietary tags..." oninput="handleMenuSearchFilter()">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <p class="oc-results-count" id="menuResultsCount">Showing <?php echo count($menus); ?> menus</p>

        <div class="om-menu-grid" id="menuGrid">
            <?php foreach ($menus as $menu): ?>
            <article
                class="om-menu-card card"
                data-cities="<?php echo htmlspecialchars(json_encode($menu['citiesServed'])); ?>"
                data-cuisine="<?php echo htmlspecialchars($menu['cuisine']); ?>"
                data-min-spend="<?php echo (int)$menu['minimumSpend']; ?>"
                data-search="<?php echo htmlspecialchars(strtolower($menu['name'] . ' ' . $menu['chefLastName'] . ' ' . $menu['cuisine'] . ' ' . implode(' ', $menu['dietary']))); ?>"
            >
                <a href="<?php echo htmlspecialchars($menu['url']); ?>" class="om-menu-card-link">
                    <div class="om-menu-card-media">
                        <img
                            src="<?php echo htmlspecialchars($menu['image']); ?>"
                            alt="<?php echo htmlspecialchars($menu['name']); ?>"
                            class="om-menu-card-image"
                            loading="lazy"
                        >
                        <?php if (!empty($menu['cuisine'])): ?>
                        <span class="om-menu-card-badge"><?php echo htmlspecialchars($menu['cuisine']); ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="om-menu-card-body">
                        <div class="om-menu-card-chef">
                            <img src="<?php echo htmlspecialchars($menu['chefAvatar']); ?>" alt="Chef <?php echo htmlspecialchars($menu['chefLastName']); ?>" class="om-menu-card-avatar" loading="lazy">
                            <span>Chef <?php echo htmlspecialchars($menu['chefLastName']); ?></span>
                        </div>

                        <h3 class="om-menu-card-title"><?php echo htmlspecialchars($menu['name']); ?></h3>
                        <p class="om-menu-card-desc"><?php echo htmlspecialchars($menu['details']); ?></p>

                        <div class="om-menu-card-meta">
                            <?php if (!empty($menu['duration'])): ?>
                            <span><?php echo htmlspecialchars($menu['duration']); ?></span>
                            <?php endif; ?>
                            <?php if (!empty($menu['cityList'])): ?>
                            <span><?php echo htmlspecialchars($menu['cityList']); ?></span>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($menu['dietary'])): ?>
                        <div class="om-menu-card-tags">
                            <?php foreach (array_slice($menu['dietary'], 0, 3) as $dietary): ?>
                            <span class="om-menu-tag"><?php echo htmlspecialchars($dietary); ?></span>
                            <?php endforeach; ?>
                            <?php if (count($menu['dietary']) > 3): ?>
                            <span class="om-menu-tag">+<?php echo count($menu['dietary']) - 3; ?> more</span>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                        <div class="om-menu-card-footer">
                            <div class="om-menu-card-pricing">
                                <?php if ($menu['startingAt'] > 0): ?>
                                <strong>$<?php echo number_format($menu['startingAt']); ?>/person</strong>
                                <span>starting at</span>
                                <?php endif; ?>
                            </div>
                            <div class="om-menu-card-pricing">
                                <?php if ($menu['minimumSpend'] > 0): ?>
                                <strong>$<?php echo number_format($menu['minimumSpend']); ?>+</strong>
                                <span>minimum spend</span>
                                <?php endif; ?>
                            </div>
                            <span class="om-menu-card-cta">View menu</span>
                        </div>
                    </div>
                </a>
            </article>
            <?php endforeach; ?>
        </div>

        <?php if (empty($menus)): ?>
        <p class="oc-no-results" style="display:block;">No live menus are available to show right now.</p>
        <?php else: ?>
        <p class="oc-no-results" id="menuNoResults" style="display:none;">No menus match your filters yet. Try widening the city, cuisine, or budget range.</p>
        <?php endif; ?>
    </div>
</section>

<section class="cta-banner section">
    <div class="container">
        <h2>Need something more custom?</h2>
        <p>Share your event details and we’ll help chefs send menu ideas that fit your guests, taste, and budget.</p>
        <a href="/customer-enquiry" class="btn btn-primary">Get a Free Quote</a>
    </div>
</section>

<?php
$extraScripts = '
<script>
(function() {
    var selectedCities = [];
    var selectedCuisines = [];
    var budgetMax = ' . $menuBudgetMax . ';

    function getCards() {
        return document.querySelectorAll(".om-menu-card");
    }

    function updateResultsCount(count) {
        var el = document.getElementById("menuResultsCount");
        if (el) el.textContent = "Showing " + count + " menu" + (count !== 1 ? "s" : "");
    }

    function updateBudgetUI() {
        var minEl = document.getElementById("menuBudgetMin");
        var maxEl = document.getElementById("menuBudgetMax");
        var minVal = parseInt(minEl.value, 10);
        var maxVal = parseInt(maxEl.value, 10);

        if (minVal > maxVal) {
            if (document.activeElement === minEl) maxEl.value = minVal;
            else minEl.value = maxVal;
            minVal = parseInt(minEl.value, 10);
            maxVal = parseInt(maxEl.value, 10);
        }

        document.getElementById("menuBudgetMinVal").textContent = "$" + minVal;
        document.getElementById("menuBudgetMaxVal").textContent = "$" + maxVal;
        document.getElementById("menuBudgetLabel").textContent = "Minimum spend: $" + minVal + " - $" + maxVal;
    }

    function updateClearBtn() {
        var minVal = parseInt(document.getElementById("menuBudgetMin").value, 10);
        var maxVal = parseInt(document.getElementById("menuBudgetMax").value, 10);
        var search = document.getElementById("menuSearch").value.trim();
        var count = selectedCities.length + selectedCuisines.length + (minVal > 0 || maxVal < budgetMax ? 1 : 0) + (search ? 1 : 0);
        var btn = document.getElementById("clearMenuFiltersBtn");
        var span = document.getElementById("activeMenuFilterCount");

        if (count > 0) {
            btn.style.display = "inline-block";
            span.textContent = count;
        } else {
            btn.style.display = "none";
        }
    }

    function applyFilters() {
        var minVal = parseInt(document.getElementById("menuBudgetMin").value, 10);
        var maxVal = parseInt(document.getElementById("menuBudgetMax").value, 10);
        var search = document.getElementById("menuSearch").value.trim().toLowerCase();
        var shown = 0;

        getCards().forEach(function(card) {
            var cities = JSON.parse(card.getAttribute("data-cities") || "[]");
            var cuisine = card.getAttribute("data-cuisine") || "";
            var spend = parseFloat(card.getAttribute("data-min-spend") || "0");
            var haystack = card.getAttribute("data-search") || "";
            var show = true;

            if (selectedCities.length > 0) {
                show = selectedCities.some(function(city) { return cities.indexOf(city) !== -1; });
            }

            if (show && selectedCuisines.length > 0) {
                show = selectedCuisines.indexOf(cuisine) !== -1;
            }

            if (show && spend > 0 && (spend < minVal || spend > maxVal)) {
                show = false;
            }

            if (show && search && haystack.indexOf(search) === -1) {
                show = false;
            }

            card.style.display = show ? "" : "none";
            if (show) shown++;
        });

        updateResultsCount(shown);
        document.getElementById("menuNoResults").style.display = shown === 0 ? "block" : "none";
        updateClearBtn();
    }

    function renderChips(containerId, items, removeCallback) {
        var el = document.getElementById(containerId);
        el.innerHTML = "";
        items.forEach(function(item) {
            var chip = document.createElement("span");
            chip.className = "oc-ms-chip";
            chip.innerHTML = item + " <button type=\"button\" class=\"oc-ms-chip-x\">&times;</button>";
            chip.querySelector("button").addEventListener("click", function(e) {
                e.stopPropagation();
                removeCallback(item);
            });
            el.appendChild(chip);
        });
    }

    function closeAllDropdowns() {
        document.querySelectorAll("#menuCityDropdown, #menuCuisineDropdown").forEach(function(dd) {
            dd.style.display = "none";
        });
        document.querySelectorAll("#menuCityArrow, #menuCuisineArrow").forEach(function(arrow) {
            arrow.classList.remove("oc-ms-arrow-up");
        });
    }

    window.toggleMenuDropdown = function(id) {
        var dd = document.getElementById(id);
        var isOpen = dd.style.display !== "none";
        closeAllDropdowns();
        if (!isOpen) {
            dd.style.display = "block";
            document.getElementById(id === "menuCityDropdown" ? "menuCityArrow" : "menuCuisineArrow").classList.add("oc-ms-arrow-up");
        }
    };

    window.handleMenuCityFilter = function() {
        selectedCities = [];
        document.querySelectorAll("#menuCityDropdown input:checked").forEach(function(cb) {
            selectedCities.push(cb.value);
        });
        var placeholder = document.getElementById("menuCityPlaceholder");
        placeholder.textContent = selectedCities.length === 0 ? "All cities" : selectedCities.length + " selected";
        placeholder.className = selectedCities.length > 0 ? "oc-ms-summary" : "oc-ms-placeholder";
        renderChips("menuCityChips", selectedCities, function(value) {
            document.querySelectorAll("#menuCityDropdown input").forEach(function(cb) {
                if (cb.value === value) cb.checked = false;
            });
            handleMenuCityFilter();
        });
        applyFilters();
    };

    window.handleMenuCuisineFilter = function() {
        selectedCuisines = [];
        document.querySelectorAll("#menuCuisineDropdown input:checked").forEach(function(cb) {
            selectedCuisines.push(cb.value);
        });
        var placeholder = document.getElementById("menuCuisinePlaceholder");
        placeholder.textContent = selectedCuisines.length === 0 ? "All cuisines" : selectedCuisines.length + " selected";
        placeholder.className = selectedCuisines.length > 0 ? "oc-ms-summary" : "oc-ms-placeholder";
        renderChips("menuCuisineChips", selectedCuisines, function(value) {
            document.querySelectorAll("#menuCuisineDropdown input").forEach(function(cb) {
                if (cb.value === value) cb.checked = false;
            });
            handleMenuCuisineFilter();
        });
        applyFilters();
    };

    window.handleMenuBudgetFilter = function() {
        updateBudgetUI();
        applyFilters();
    };

    window.handleMenuSearchFilter = function() {
        applyFilters();
    };

    window.clearAllMenuFilters = function() {
        selectedCities = [];
        selectedCuisines = [];
        document.querySelectorAll("#menuCityDropdown input, #menuCuisineDropdown input").forEach(function(cb) {
            cb.checked = false;
        });
        document.getElementById("menuSearch").value = "";
        document.getElementById("menuBudgetMin").value = 0;
        document.getElementById("menuBudgetMax").value = budgetMax;
        document.getElementById("menuCityPlaceholder").textContent = "All cities";
        document.getElementById("menuCityPlaceholder").className = "oc-ms-placeholder";
        document.getElementById("menuCuisinePlaceholder").textContent = "All cuisines";
        document.getElementById("menuCuisinePlaceholder").className = "oc-ms-placeholder";
        document.getElementById("menuCityChips").innerHTML = "";
        document.getElementById("menuCuisineChips").innerHTML = "";
        updateBudgetUI();
        applyFilters();
    };

    document.addEventListener("click", function(e) {
        if (!e.target.closest(".oc-form-row")) closeAllDropdowns();
    });

    updateBudgetUI();
    applyFilters();
})();
</script>';

include('include-footer-new.php');
?>
