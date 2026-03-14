<?php
$pageTitle       = 'Pricing | Platesfull';
$pageDescription = 'Get a price estimate for your private chef experience based on your party size, service type, and location.';
$extraHead = '
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FoodEstablishment",
  "name": "Platesfull",
  "url": "https://www.platesfull.com/pricing",
  "description": "Platesfull offers premium private chef services, curated menus, and personalized dining experiences.",
  "priceRange": "$$",
  "servesCuisine": ["American","Continental","Italian","Mediterranean","Asian","Steak Menus","Fusion","Custom Menus"],
  "sameAs": [
    "https://www.instagram.com/the.platesfull",
    "https://www.facebook.com/profile.php?id=61561139441687",
    "https://www.linkedin.com/company/platesfull/"
  ],
  "contactPoint": { "@type": "ContactPoint", "telephone": "+1 512 256 0732", "contactType": "customer support", "areaServed": "US" }
}
</script>
<style>
  /* ── Page header ──────────────────────────── */
  .page-header-pricing {
    background: var(--color-surface);
    border-bottom: 1px solid var(--color-border);
    padding: 2.5rem 0 1.75rem;
    text-align: center;
  }

  /* ── Two-column layout ───────────────────── */
  .pricing-layout {
    display: grid;
    gap: 2rem;
    grid-template-columns: 1fr;
    align-items: start;
    padding: 2.5rem 0 4rem;
  }
  @media (min-width: 760px) {
    .pricing-layout { grid-template-columns: 1fr 1fr; }
  }

  /* ── Form card ───────────────────────────── */
  .pricing-form-card {
    background: var(--color-surface);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    padding: 2rem;
  }
  .pricing-form-title {
    font-family: var(--font-display);
    font-size: 1.35rem; font-weight: 700;
    color: var(--color-text);
    margin: 0 0 1.5rem;
  }

  /* ── Form rows ───────────────────────────── */
  .pf-field { margin-bottom: 1.25rem; }
  .pf-label {
    display: block;
    font-size: 0.9rem; font-weight: 600;
    color: var(--color-text);
    margin-bottom: 0.5rem;
  }
  .pf-select, .pf-input {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1px solid var(--color-border);
    border-radius: var(--radius);
    background: var(--color-bg);
    color: var(--color-text);
    font-size: 1rem; font-family: inherit;
    transition: border-color 0.2s;
    box-sizing: border-box;
  }
  .pf-select:focus, .pf-input:focus { outline: none; border-color: var(--color-accent); }

  /* ── Guest stepper ───────────────────────── */
  .stepper {
    display: flex; align-items: center; gap: 0;
    border: 1px solid var(--color-border);
    border-radius: var(--radius);
    overflow: hidden;
    width: fit-content;
  }
  .stepper-btn {
    background: var(--color-bg);
    border: none;
    padding: 0.75rem 1.1rem;
    font-size: 1.2rem; font-weight: 600;
    color: var(--color-text);
    cursor: pointer;
    transition: background 0.15s;
  }
  .stepper-btn:hover { background: var(--color-border); }
  .stepper-value {
    min-width: 3rem; text-align: center;
    font-size: 1.05rem; font-weight: 600;
    color: var(--color-text);
    border-left: 1px solid var(--color-border);
    border-right: 1px solid var(--color-border);
    padding: 0.75rem 0.5rem;
    background: var(--color-surface);
  }

  /* ── Radio option buttons ────────────────── */
  .radio-group { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 0.25rem; }
  .radio-btn   {
    display: inline-flex; align-items: center; gap: 0.5rem;
    padding: 0.6rem 1rem;
    border: 2px solid var(--color-border); border-radius: var(--radius);
    cursor: pointer; font-size: 0.9rem; font-weight: 500;
    background: var(--color-bg);
    transition: border-color 0.15s, background 0.15s;
  }
  .radio-btn:hover { border-color: var(--color-accent); background: #fff; }
  .radio-btn input { display: none; }
  .radio-btn:has(input:checked) { border-color: var(--color-accent); background: #fdf3f0; color: var(--color-accent); }

  /* ── Error text ──────────────────────────── */
  .field-error { font-size: 0.82rem; color: var(--color-accent); margin-top: 0.3rem; display: none; }
  .field-error.visible { display: block; }

  /* ── Result card ─────────────────────────── */
  .pricing-result-card {
    background: var(--color-surface);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    padding: 2rem;
    position: sticky;
    top: 6rem;
  }
  .result-title {
    font-family: var(--font-display);
    font-size: 1.25rem; font-weight: 700;
    color: var(--color-text);
    margin: 0 0 1rem;
  }
  .result-placeholder {
    font-size: 0.95rem; color: var(--color-text-muted);
    line-height: 1.6;
  }
  .result-range {
    font-family: var(--font-display);
    font-size: 2.2rem; font-weight: 700;
    color: var(--color-accent);
    margin: 0 0 0.75rem;
    display: none;
  }
  .result-note, .result-included {
    font-size: 0.9rem; color: var(--color-text-muted);
    line-height: 1.6; margin-bottom: 0.75rem;
    display: none;
  }
  .result-cta { display: none; }
  .result-show .result-placeholder { display: none; }
  .result-show .result-range,
  .result-show .result-note,
  .result-show .result-included,
  .result-show .result-cta { display: block; }

  .result-divider {
    border: none; border-top: 1px solid var(--color-border);
    margin: 1rem 0;
  }
</style>
';

include('include-config.php');
include('include-header-new.php');
?>

<!-- ── PAGE HEADER ── -->
<header class="page-header-pricing">
    <div class="container">
        <h1 class="page-title">Pricing</h1>
        <p class="page-subtitle">Get an estimate based on your party size, service type, and location.</p>
    </div>
</header>

<!-- ── PRICING LAYOUT ── -->
<div class="container">
    <div class="pricing-layout">

        <!-- Form card -->
        <div class="pricing-form-card">
            <h2 class="pricing-form-title">Price Estimator</h2>

            <!-- Family members -->
            <div class="pf-field">
                <label class="pf-label">Number of Family Members</label>
                <div class="stepper">
                    <button type="button" class="stepper-btn" onclick="changeGuests(-1)" aria-label="Decrease">−</button>
                    <span class="stepper-value" id="guestDisplay">2</span>
                    <button type="button" class="stepper-btn" onclick="changeGuests(1)"  aria-label="Increase">+</button>
                </div>
                <input type="hidden" id="totalGuests" value="2">
            </div>

            <!-- Chef preference -->
            <div class="pf-field">
                <label class="pf-label">Chef Preference</label>
                <div class="radio-group" id="cheftypeGroup">
                    <label class="radio-btn" title="Someone with culinary degree or restaurant experience">
                        <input type="radio" name="cheftype" value="Chef" onchange="cheftypeErrHide()"> Chef
                    </label>
                    <label class="radio-btn" title="Someone with home cooking experience">
                        <input type="radio" name="cheftype" value="Cook Genie" onchange="cheftypeErrHide()"> Cook Genie
                    </label>
                </div>
                <span class="field-error" id="cheftypeErr">Please select a chef type.</span>
            </div>

            <!-- City -->
            <div class="pf-field">
                <label class="pf-label" for="chefCity">City</label>
                <select id="chefCity" name="chefCity" class="pf-select">
                    <option value="">Select city…</option>
                    <?php
                    $erpsmSqlEachTable = $mysqli->query("SELECT * FROM sm_city WHERE cityFlag=1 AND cityStatus=1 AND cityForBooking=1");
                    while ($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                        $smFieldName = $erpsmEachTableRow['cityName'];
                        $smFieldID   = $erpsmEachTableRow['cityID'];
                    ?>
                    <option value="<?php echo $smFieldID; ?>"><?php echo htmlspecialchars($smFieldName); ?></option>
                    <?php } ?>
                </select>
            </div>

            <!-- Postal code -->
            <div class="pf-field">
                <label class="pf-label" for="customerPincode">Postal Code</label>
                <div style="position:relative">
                    <input type="text" class="pf-input" id="customerPincode" name="customerPincode" placeholder="Enter postal code" autocomplete="off" disabled>
                    <div id="suggestionsBox" class="suggestions-box"></div>
                    <input type="hidden" id="reqEventLocation" name="reqEventLocation">
                </div>
            </div>

            <!-- Event type -->
            <div class="pf-field">
                <label class="pf-label">What are you looking for?</label>
                <div class="radio-group">
                    <label class="radio-btn"><input type="radio" id="eventtype1" name="eventtype" value="Daily Meal"   onchange="eventtypeErrHide()"> Daily Meal</label>
                    <label class="radio-btn"><input type="radio" id="eventtype2" name="eventtype" value="Weekly Meal"  onchange="eventtypeErrHide()"> Weekly Meal</label>
                    <label class="radio-btn"><input type="radio" id="eventtype3" name="eventtype" value="Chef Experience" onchange="eventtypeErrHide()"> Chef Experience</label>
                </div>
                <span class="field-error" id="eventtypeErr">Please select an event type.</span>
            </div>

            <button type="button" class="btn btn-primary btn-lg btn-block" onclick="calculate()">Get Price Estimate</button>
        </div>

        <!-- Result card -->
        <div class="pricing-result-card" id="resultCard">
            <h3 class="result-title">Your Estimate</h3>
            <p class="result-placeholder">Fill in the form and click "Get Price Estimate" to see your range.</p>
            <p class="result-range" id="eventEstimateMsg"></p>
            <p class="result-note" id="resultNote"></p>
            <hr class="result-divider">
            <p class="result-included">
                <strong>What's included:</strong> Chef time, menu design, grocery shopping, cooking, serving, and cleanup.
            </p>
            <p class="result-note" style="font-size:0.8rem;color:var(--color-text-muted)">
                <em>This is an estimate — actual pricing varies by chef, menu selection, and location.</em>
            </p>
            <div class="result-cta">
                <a href="/customer-enquiry" class="btn btn-primary btn-lg btn-block">Book Now</a>
            </div>
        </div>

    </div>
</div>

<?php include('include-footer-new.php'); ?>

<script>
var guestCount = 2;

function changeGuests(delta) {
    guestCount = Math.max(1, Math.min(10, guestCount + delta));
    document.getElementById('guestDisplay').textContent = guestCount;
    document.getElementById('totalGuests').value = guestCount;
}

function cheftypeErrHide()  { document.getElementById("cheftypeErr").classList.remove("visible"); }
function eventtypeErrHide() { document.getElementById("eventtypeErr").classList.remove("visible"); }

function calculate() {
    var cheftypeInput  = document.querySelector('input[name="cheftype"]:checked');
    var eventtypeInput = document.querySelector('input[name="eventtype"]:checked');
    var valid          = true;

    if (!cheftypeInput) {
        document.getElementById("cheftypeErr").classList.add("visible");
        valid = false;
    }
    if (!eventtypeInput) {
        document.getElementById("eventtypeErr").classList.add("visible");
        valid = false;
    }
    if (!valid) return;

    var cheftype  = cheftypeInput.value;
    var eventtype = eventtypeInput.value;
    var totalguest = guestCount;
    var calcguest  = 2 * Math.round(totalguest / 2);
    var estFrom = 0, estTo = 0, perLabel = '';

    if (eventtype === 'Chef Experience') {
        estFrom = 50 * calcguest;
        estTo   = 150 * calcguest;
    }

    if (eventtype === 'Daily Meal') {
        var basicguest = calcguest;
        if (calcguest > 4) calcguest = 4;
        if (cheftype === 'Chef')        { estFrom = 70;  estTo = 130; }
        if (cheftype === 'Cook Genie')  { estFrom = 50;  estTo = 90;  }
        if (basicguest > 4) {
            var addPercent = ((basicguest - 4) / 2) * 15;
            estFrom = estFrom + (estFrom * addPercent / 100);
            estTo   = estTo   + (estTo   * addPercent / 100);
        }
        perLabel = ' per day';
    }

    if (eventtype === 'Weekly Meal') {
        var basicguest = calcguest;
        if (calcguest > 4) calcguest = 4;
        if (cheftype === 'Chef')        { estFrom = 140; estTo = 240; }
        if (cheftype === 'Cook Genie')  { estFrom = 100; estTo = 180; }
        if (basicguest > 4) {
            var addPercent = ((basicguest - 4) / 2) * 15;
            estFrom = estFrom + (estFrom * addPercent / 100);
            estTo   = estTo   + (estTo   * addPercent / 100);
        }
        perLabel = ' per week';
    }

    var rangeText = '$' + Math.round(estFrom) + ' – $' + Math.round(estTo) + perLabel;
    document.getElementById("eventEstimateMsg").textContent = rangeText;
    document.getElementById("resultNote").textContent =
        'Estimated range for ' + eventtype.toLowerCase() + ' for ' + totalguest + ' ' +
        (totalguest === 1 ? 'person' : 'people') + ' with a ' + cheftype + '.';

    document.getElementById("resultCard").classList.add("result-show");
    document.getElementById("resultCard").scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

// Auto-suggestion for postal code (city-filtered)
window.onload = function () {
    var chefCity1             = document.getElementById('chefCity');
    var reqEventLocationInput = document.getElementById('customerPincode');
    var suggestionsBox        = document.getElementById('suggestionsBox');
    var hiddenPincodeID       = document.getElementById('reqEventLocation');
    var postalCodes           = [];

    <?php
    $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1");
    while ($postalcodeRow = mysqli_fetch_array($postalcodeSql)) {
        $postalcodeIDVal   = $postalcodeRow['postalcodeID'];
        $postalcodeNameVal = $postalcodeRow['postalcodeName'];
        $pccityID          = $postalcodeRow['cityID'];
        echo "postalCodes.push({ id: '$postalcodeIDVal', name: '$postalcodeNameVal', cityID: '$pccityID' });";
    }
    ?>

    function filterSuggestions() {
        var searchTerm    = reqEventLocationInput.value.toLowerCase();
        var selectedCity  = chefCity1.value;
        suggestionsBox.innerHTML  = '';
        suggestionsBox.style.display = 'none';
        if (searchTerm === '') return;

        var filtered = postalCodes.filter(function(pc) {
            return pc.name.toLowerCase().includes(searchTerm) && (selectedCity === '' || pc.cityID === selectedCity);
        });
        if (filtered.length === 0) return;

        suggestionsBox.style.display = 'block';
        filtered.forEach(function(pc) {
            var option = document.createElement('div');
            option.classList.add('suggestion-item');
            option.textContent    = pc.name;
            option.dataset.value  = pc.id;
            option.dataset.cityid = pc.cityID;
            option.addEventListener('click', function () {
                reqEventLocationInput.value          = pc.name;
                reqEventLocationInput.dataset.value  = pc.id;
                hiddenPincodeID.value                = pc.id;
                suggestionsBox.innerHTML             = '';
                suggestionsBox.style.display         = 'none';
            });
            suggestionsBox.appendChild(option);
        });
    }

    reqEventLocationInput.addEventListener('input', filterSuggestions);

    document.addEventListener('click', function (event) {
        if (!suggestionsBox.contains(event.target) && event.target !== reqEventLocationInput) {
            suggestionsBox.innerHTML     = '';
            suggestionsBox.style.display = 'none';
        }
    });

    chefCity1.addEventListener('change', function () {
        if (chefCity1.value) {
            reqEventLocationInput.disabled    = false;
            reqEventLocationInput.value       = '';
            suggestionsBox.innerHTML          = '';
            suggestionsBox.style.display      = 'none';
            hiddenPincodeID.value             = '';
        } else {
            reqEventLocationInput.disabled    = true;
            reqEventLocationInput.value       = '';
            suggestionsBox.innerHTML          = '';
            suggestionsBox.style.display      = 'none';
            hiddenPincodeID.value             = '';
        }
    });

    chefCity1.dispatchEvent(new Event('change'));
};
</script>

<link rel="stylesheet" href="<?php echo $domainName; ?>/css/auto-suggestion.css">
