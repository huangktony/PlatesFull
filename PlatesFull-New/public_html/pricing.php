<?php
include('include-config.php');
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Pricing | Platesfull</title>
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo $domainName; ?>/assets/img/logo/favicon.png">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/auto-suggestion.css">
    
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FoodEstablishment",
  "name": "Platesfull",
  "url": "https://www.platesfull.com/pricing",
  "headline": "Check out pricing for in-home dining experience",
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

        <!--Section Document -->
        <section class="section section-pricing">
            <div class="container">
                <div class="pricing-content">
                    <div class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="<?php echo $domainName; ?>/assets/img/pricing-banner/pricing-slider1.jpg">
                            </div>
                            <div class="carousel-item">
                                <img src="<?php echo $domainName; ?>/assets/img/pricing-banner/pricing-slider2.jpg">
                            </div>
                            <div class="carousel-item">
                                <img src="<?php echo $domainName; ?>/assets/img/pricing-banner/pricing-slider3.jpg">
                            </div>
                            <div class="carousel-item">
                                <img src="<?php echo $domainName; ?>/assets/img/pricing-banner/pricing-slider4.jpg">
                            </div>
                            <div class="carousel-item">
                                <img src="<?php echo $domainName; ?>/assets/img/pricing-banner/pricing-slider5.jpg">
                            </div>
                            <div class="carousel-item">
                                <img src="<?php echo $domainName; ?>/assets/img/pricing-banner/pricing-slider6.jpg">
                            </div>
                        </div>
                    </div>
                    <div class="pricing-card"> 
                        <div class="pricing-field">
                            <h4>No of Family Members</h4>
                            <div class="pricing-field-input count-field">
                                <button onclick="decrease('adult-count'), guestupdate(); ">-</button>
                                <input type="number" id="totalGuests" name="totalGuests" class="adult-count" min='1' max='10' value="2" readonly required>
                                <button onclick="increase('adult-count'), guestupdate();">+</button>
                            </div>
                        </div>
                        
                        <div class="pricing-field">
                            <h4>Chef preference</h4>
                            <div class="pricing-field-input booking-item-select">
                                <label><input type="radio" name="cheftype" id="cheftypeC" onclick="cheftypeErrHide()" required value="Chef">
                                    <p data-bs-toggle="tooltip" title="Someone who has culinary degree/restaurant experience">Chef</p>
                                </label>
                                <label><input type="radio" name="cheftype" id="cheftypeCG" onclick="cheftypeErrHide()" value="Cook Genie">
                                    <p data-bs-toggle="tooltip" title="Someone who has home cooking experience">Cook Genie</p>
                                </label>
                            </div>
                            <span style="color: #e3a814; font-size: small;" id="cheftypeErr"></span>
                        </div>
                        <div class="pricing-field">
                            <h4>City</h4>
                            <div class="pricing-field-input input-box">
                                <i class="fas fa-map-marker-alt"></i>
                                  <select type="text" class="input form-field"  id="chefCity" name="chefCity"/>
                                    <option value="">Select</option>
                                        <?php
                                        $smDBNameCity    = 'sm_city'; $smFieldPrefix = 'city';
                                        $fieldID     = $smFieldPrefix.'ID';
                                        $fieldName   = $smFieldPrefix.'Name';
                                        $fieldFlag   = $smFieldPrefix.'Flag'; 
                                        $fieldStatus = $smFieldPrefix.'Status';
                                        $a = 1;
                                        $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBNameCity WHERE $fieldFlag=1 AND $fieldStatus=1 AND cityForBooking=1");
                                        while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                            $smFieldName = $erpsmEachTableRow[$fieldName];
                                            $smFieldID = $erpsmEachTableRow[$fieldID];?>  
                                    <option value="<?php echo $smFieldID; ?>"><?php echo $smFieldName; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="pricing-field">
                            <h4>Postal Code</h4>
                            <div class="pricing-field-input input-box">
                                <i class="fas fa-map-marker-alt"></i>
                                <input type="text" class="input form-field" id="customerPincode" name="customerPincode" placeholder="Enter Postal code" autocomplete="off" disabled>
                                    <div id="suggestionsBox" class="suggestions-box"></div>
                                    <!-- Suggestions will be populated here -->
                                    <input type="hidden" id="reqEventLocation" name="reqEventLocation">
                               <!--  <select type="text" class="input form-field" id="customerPincode" name="customerPincode">
                                    <option value="" data-group="SHOW">Select</option>
                                    <?php $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1");
                                    while($postalcodeRow   = mysqli_fetch_array($postalcodeSql)) {
                                        $postalcodeIDVal   = $postalcodeRow['postalcodeID'];
                                        $postalcodeNameVal = $postalcodeRow['postalcodeName'];
                                        $postalcodeArea = $postalcodeRow['postalcodeArea'];
                                        $pccityID = $postalcodeRow['cityID']; ?>
                                    <option value="<?php echo $postalcodeIDVal; ?>" data-group='<?php echo $pccityID; ?>'><?php echo $postalcodeNameVal; ?></option>
                                  <?php } ?>
                                </select> -->
                            </div>
                        </div>
                        <div class="pricing-field">
                            <h4>What are you looking for?</h4>
                            <div class="pricing-field-input booking-item-select">
                                <label><input type="radio" id="eventtype1" onclick="eventtypeErrHide()" name="eventtype" required value="Daily Meal"><p>Daily Meal</p></label>
                                <label><input type="radio" id="eventtype2" onclick="eventtypeErrHide()" name="eventtype" value="Weekly Meal"><p>Weekly Meal</p></label>
                                <label><input type="radio" id="eventtype3" onclick="eventtypeErrHide()" name="eventtype" value="Chef Experience"><p>Chef Experience</p></label>
                            </div>
                            <span style="color: #e3a814; font-size: small;" id="eventtypeErr"></span>
                        </div>
                        <button class="btn" onclick="calculate();">Get Price Estimate</button>
                    </div>
                </div>
                <dialog class="estimate-dialog">
                    <div class="estimate-dialog-close" onclick="toggleDialog('estimate-dialog')">
                        <i class="fas fa-times"></i>
                    </div>
                    <div class="estimate-text">
                        <p>How much it costs you to cook a <span id="eventtypenamemsg" style="font-weight: bold; font-size: inherit;"></span> for <span id="totalguestmsg" style="font-weight: bold; font-size: inherit;"></span> family members : </p>
                        <h1 class="mt-2" id="eventEstimateMsg"></h1><span id="eventtypemsg"></span> <span id="cheftypemsg"></span>
                        <a href="<?php echo $pgl_our_chefs; ?>" class="btn mt-3">Book Now</a>
                    </div>
                    <div class="estimate-note mt-3">
                        <strong>Note:</strong>
                        <ol class="mt-2">
                            <li>This is just an estimate and actuals will vary based on Chef/Cook Genie selected and the kind of dish chosen</li>
                        </ol>
                    </div>
                </dialog>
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
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    
    <!-- Chat -->
    <?php include('include-chat.php'); ?>
    <!---->

    <script type="text/javascript">
        function cheftypeErrHide(){
          document.getElementById("cheftypeErr").innerHTML = "";
        }
        function eventtypeErrHide(){
         document.getElementById("eventtypeErr").innerHTML = "";
        }

        function calculate(){
                
                var eventEstimateMsg = 0; var estFrom = estTo = 0;
                 document.getElementById("eventEstimateMsg").innerHTML = eventEstimateMsg;

                if(!document.querySelector('input[name="cheftype"]:checked')) { 
                    document.getElementById("cheftypeErr").innerHTML = "Please select Chef Type...!";
                    document.getElementById("cheftypemsg").innerHTML = '';
                } 
                if(!document.querySelector('input[name="eventtype"]:checked')) { 
                    document.getElementById("eventtypeErr").innerHTML = "Please select Event Type...!";
                    document.getElementById("eventtypemsg").innerHTML = '';
                } 

                if(document.querySelector('input[name="cheftype"]:checked') && document.querySelector('input[name="eventtype"]:checked')) { 
                    var cheftype = document.querySelector('input[name="cheftype"]:checked').value;
                    var eventtype = document.querySelector('input[name="eventtype"]:checked').value; 
                    var totalguest = document.querySelector('input[name="totalGuests"]').value; 

                    document.getElementById("cheftypeErr").innerHTML = "";
                    document.getElementById("eventtypeErr").innerHTML = "";

                    document.getElementById("totalguestmsg").innerHTML =  totalguest;
                    document.getElementById("eventtypenamemsg").innerHTML =  eventtype;
                    document.getElementById("cheftypemsg").innerHTML = ' by ' + cheftype;
                    

                    var calcguest = 2*Math.round(totalguest/2);

                    if(eventtype == 'Chef Experience'){
                        estFrom = 50*calcguest;
                        estTo = 150*calcguest;
                        document.getElementById("eventEstimateMsg").innerHTML = '$'+estFrom+' to $'+estTo;
                        document.getElementById("eventtypemsg").innerHTML = '';
                    }

                    var basicguest = calcguest;

                    if(eventtype == 'Daily Meal'){
                        if(calcguest <= 4) { calcguest = calcguest; } if(calcguest > 4) { calcguest = 4; }
                            if(cheftype == 'Chef'){
                                estFrom = 70; //*calcguest;
                                estTo = 130; //*calcguest;
                            }
                            if(cheftype == 'Cook Genie'){
                                estFrom = 50; //*calcguest;
                                estTo = 90; //*calcguest;
                            }
                            if(basicguest > 4) { 
                                var balguest   = basicguest-4;
                                balguest       = balguest/2;
                                var addPercent = balguest*15; 
                                estFrom        = estFrom + (estFrom * (addPercent / 100)); 
                                estTo          = estTo + (estTo * (addPercent / 100));
                            }
                        document.getElementById("eventEstimateMsg").innerHTML = '$'+Math.round(estFrom)+' to $'+Math.round(estTo);
                        document.getElementById("eventtypemsg").innerHTML = ' per day';
                    }
                    

                    if(eventtype == 'Weekly Meal'){
                        if(calcguest <= 4) { calcguest = calcguest; } if(calcguest > 4) { calcguest = 4; }
                        if(cheftype == 'Chef'){
                            estFrom = 140; //*calcguest;
                            estTo = 240; //*calcguest;
                        }
                        if(cheftype == 'Cook Genie') {
                            estFrom = 100; //*calcguest;
                            estTo = 180; //*calcguest;
                        }
                        if(basicguest > 4) {
                            var balguest   = basicguest-4;
                            balguest       = balguest/2;
                            var addPercent = balguest*15;
                            estFrom        = estFrom + (estFrom * (addPercent / 100)); 
                            estTo          = estTo + (estTo * (addPercent / 100));
                        }
                        document.getElementById("eventEstimateMsg").innerHTML = '$'+Math.round(estFrom)+' to $'+Math.round(estTo);
                        document.getElementById("eventtypemsg").innerHTML = ' per week';
                    }

                    return toggleDialog('estimate-dialog');
                    
                } 
            
            
        }
    </script>

<script> 
//  $(function(){
//     $('#customerCityID').on('change', function(){
//         var val = $(this).val();
//         var sub = $('#customerPincode');

//         $('option', sub).filter(function(){
//             if (
//                  $(this).attr('data-group') === val 
//               || $(this).attr('data-group') === 'SHOW'
//             ) {
//               if ($(this).parent('span').length) {
//                 $(this).unwrap();
//               }
//             } else {
//               if (!$(this).parent('span').length) {
//                 $(this).wrap( "<span>" ).parent().hide();
//               }
//             }
//         });

//     });
//     $('#customerCityID').trigger('change');
// });
</script>


    <script type="text/javascript">
        function guestupdate() {
            if(document.getElementById('totalGuests').value == 0) { 
                document.getElementById('totalGuests').value = 1; 
            }
            if(document.getElementById('totalGuests').value > 10) { 
                document.getElementById('totalGuests').value = 10; 
            }
        }
    </script>
    <!---->
    
    <script>
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    </script>
    <script>
        window.onload = function() {
            const chefCity1             = document.getElementById('chefCity');
            const reqEventLocationInput = document.getElementById('customerPincode');
            const suggestionsBox        = document.getElementById('suggestionsBox');
            const hiddenPincodeID       = document.getElementById('reqEventLocation');
            
            // Fetch all postal codes and store them for later use
            const postalCodes = [];
            
            <?php 
            // PHP to fetch all pin codes with cityID data
            $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1");
            while($postalcodeRow = mysqli_fetch_array($postalcodeSql)) {
                $postalcodeIDVal = $postalcodeRow['postalcodeID'];
                $postalcodeNameVal = $postalcodeRow['postalcodeName'];
                $pccityID = $postalcodeRow['cityID'];
                echo "postalCodes.push({ id: '$postalcodeIDVal', name: '$postalcodeNameVal', cityID: '$pccityID' });";
            }
            ?>
        
            // Function to handle filtering and displaying auto-suggestions
            function filterSuggestions() {
                const searchTerm = reqEventLocationInput.value.toLowerCase();
                const selectedCity = chefCity1.value;
        
                // Clear current suggestions
                suggestionsBox.innerHTML = '';
                suggestionsBox.style.display = 'none';
        
                if (searchTerm === '') return;
        
                // Filter postal codes based on search term and selected city
                const filteredPostalCodes = postalCodes.filter(postalCode => 
                    postalCode.name.toLowerCase().includes(searchTerm) && 
                    (selectedCity === '' || postalCode.cityID === selectedCity)
                );
        
                if (filteredPostalCodes.length === 0) return;
        
                // Show the suggestions box 
                suggestionsBox.style.display = 'block';
        
                // Populate the suggestions box
                filteredPostalCodes.forEach(postalCode => {
                    const option = document.createElement('div');
                    option.classList.add('suggestion-item');
                    option.textContent = postalCode.name;
                    option.dataset.value = postalCode.id;
                    option.dataset.cityid = postalCode.cityID;
        
                    // When clicked, populate the input field and hide the suggestions box
                    option.addEventListener('click', function() {
                        reqEventLocationInput.value = postalCode.name;
                        reqEventLocationInput.dataset.value = postalCode.id;
                        hiddenPincodeID.value = postalCode.id; // Set the hidden field with pincode ID
                        suggestionsBox.innerHTML = '';
                        suggestionsBox.style.display = 'none';
                    });
        
                    suggestionsBox.appendChild(option);
                });
            }
        
            // Trigger the filter function on input
            reqEventLocationInput.addEventListener('input', filterSuggestions);
        
            // Clear suggestions when clicking outside the suggestions box
            document.addEventListener('click', function(event) {
                if (!suggestionsBox.contains(event.target) && event.target !== reqEventLocationInput) {
                    suggestionsBox.innerHTML = '';
                    suggestionsBox.style.display = 'none';
                }
            });
        
            // Enable or disable pincode input based on city selection
            chefCity1.addEventListener('change', function() {
                if (chefCity1.value) {
                    reqEventLocationInput.disabled = false; // Enable pincode input
                    reqEventLocationInput.value = ''; // Reset pincode value
                    suggestionsBox.innerHTML = '';
                    suggestionsBox.style.display = 'none';
                    hiddenPincodeID.value = ''; // Clear the hidden pincode ID field
                } else {
                    reqEventLocationInput.disabled = true; // Disable pincode input
                    reqEventLocationInput.value = ''; // Reset pincode value
                    suggestionsBox.innerHTML = '';
                    suggestionsBox.style.display = 'none';
                    hiddenPincodeID.value = ''; // Clear the hidden pincode ID field
                }
            });
        
            // Trigger the city change event on page load to initialize state
            chefCity1.dispatchEvent(new Event('change'));
        };
    </script>

</body>
</html>