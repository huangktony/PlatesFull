<?php
include('include-config.php');

 if(!isset($_GET['chefuid'])) { header("location:".$pgl_our_chefs); exit; }
    if(!isset($_GET['menu'])) { header("location:".$pgl_our_chefs); exit; }

if(isset($_GET['chefuid'])) {
    $chefuid   = $_GET['chefuid'];
    $chefSql   = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID LIKE '$chefuid' AND chefRegisterDone=1 AND chefActive='Active' AND chefFlag=1");
    $chefCount = mysqli_num_rows($chefSql);
    if($chefCount == 0) {
        unset($_SESSION['slots']);
        header("location:".$pgl_our_chefs); exit;
    }
    if($chefCount == 1) {
        $chefRow          = mysqli_fetch_array($chefSql); 
        $chefID           = $chefRow['chefID'];
        $chefName         = $chefRow['chefFirstName'];
        $chefNameURL      = str_replace(' ', '-', strtolower($chefName));

        $chefFirstName    = trim($chefRow['chefFirstName']); 
        $chefFirstNameUrl = str_replace(' ', '-', strtolower($chefFirstName)); 
        $chefFirstNameUrl = clean($chefFirstNameUrl);
        $chefLastName     = trim($chefRow['chefLastName']); 
        $chefLastNameUrl  = str_replace(' ', '-', strtolower($chefLastName)); 
        $chefLastNameUrl  = clean($chefLastNameUrl);
        $chefInterestedIn  = trim($chefRow['chefInterestedIn']); 
        
        $bookingType      = $_GET['menu'];

        if(isset($_SESSION['slots']['chefID'])) {
            if($_SESSION['slots']['chefID'] != $chefID || $_SESSION['slots']['bookingtype'] != $bookingType) {
                unset($_SESSION['slots']);
            }
        }
       
        $_SESSION['slots']['chefID']   = $chefID;
        $_SESSION['slots']['chefUID']  = $chefuid;
        $_SESSION['slots']['chefPage'] = $pgl_chef_profile.'/'.$chefLastNameUrl.'/'.$chefuid;
        $_SESSION['slots']['bookingtype'] = $bookingType;

        $typeShow = $typeShow1 = $typeShow2 = '';

        if($bookingType == 'course-menu') { 
            $tcmIDVal      = $_GET['tcmid'];
            $tcmSql        = $mysqli->query("SELECT * FROM three_course_meal WHERE tcmActive='Active' AND tcmID='$tcmIDVal'");
            $tcmRow        = mysqli_fetch_array($tcmSql);
            $chefID        = trim($tcmRow['chefID']);
            $tcmNameVal    = trim($tcmRow['tcmName']);
            $tcmNameValUrl = str_replace(' ', '-', strtolower($tcmNameVal));
            $_SESSION['slots']['bookingpage'] = $pgl_chef_3course.'/'.$chefLastNameUrl.'/'.$tcmNameValUrl.'/'.$tcmIDVal;
            $typeShow      = 'Cooking Class'; $typeShow1 = '-'; $typeShow2 = $tcmNameVal;
        }
        if($bookingType == 'party-menu') { 
              $partymenuUniqueIDVal           = $_GET['tcmid'];
              $pmSql   = $mysqli->query("SELECT * FROM party_menu WHERE partymenuActiveStatus='Active' AND partymenuUniqueID LIKE '$partymenuUniqueIDVal'");
                  $pmSqlCount = mysqli_num_rows($pmSql);
                              if($pmSqlCount == 0) {
                        unset($_SESSION['slots']);
                        header("location:".$pgl_chef_profile.'/'.$chefLastNameUrl.'/'.$chefuid); exit;
                    }

              $pmRow             = mysqli_fetch_array($pmSql);
              $chefID            = trim($pmRow['chefID']);
              $partymenuID       = trim($pmRow['partymenuID']);
              $partymenuUniqueID = trim($pmRow['partymenuUniqueID']);
              $partymenuName     = trim($pmRow['partymenuName']);
              $partymenuNameUrl  = str_replace(' ', '-', strtolower($partymenuName));
            $_SESSION['slots']['bookingpage'] = $pgl_party_menu_summary.'/'.$chefLastNameUrl.'/'.$chefuid.'/'.$partymenuUniqueID;
            $typeShow      = 'Party Options'; $typeShow1 = '-'; $typeShow2 = $partymenuName;
        }
        if($bookingType == 'mixologist') { $_SESSION['slots']['bookingpage'] = $pgl_bartender_booking.'/'.$chefLastNameUrl.'/'.$chefuid; $typeShow = 'Mixologist'; }
        if($bookingType == 'nutritionist-dietician') { $_SESSION['slots']['bookingpage'] = $pgl_nutri_diet_booking.'/'.$chefLastNameUrl.'/'.$chefuid; $typeShow = 'Nutritionist/Dietician'; }
        if($bookingType == 'cooking-help') { $_SESSION['slots']['bookingpage'] = $pgl_cooking_help_booking.'/'.$chefLastNameUrl.'/'.$chefuid; $typeShow = 'Cooking Help'; }
    }
}

$today = date('Y-m-d'); $notAvailableDateArr = array();
$datesSql = $mysqli->query("SELECT * FROM chef_not_available_dates WHERE chefID='$chefID' AND datesFlag=1 AND notAvailableDate > '$today'");
while($datesRow  = mysqli_fetch_array($datesSql)) {
    $notAvailableDateArr[]  = $datesRow['notAvailableDate'];
}
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>One Time Event | Find Chef's Available Time Slots | Platesfull</title>
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo FAVICON; ?>">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/platesfull-app.css">
    
        <style>
          .flatpickr-calendar.inline { top: 50px; position: absolute; }

          /* Basic styles for the loader */
        #loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5) url('https://uat.platesfull.com/assets/img/icons/loader.gif') no-repeat center center;
            background-size: 50px 50px;
            z-index: 1000;
            display: none; /* Initially hidden */
        }
    </style>


</head>

<body>
    
    <!-- Loader element -->
    <div id="loader"></div>

    <!--Preloader-->
    <?php include('include-preloader.php'); ?>
    <!---->

    <!-- Scroll Top -->
    <div class="scroll-top" data-target="html">
        <i class="fas fa-chevron-up"></i>
    </div>
    <!---->

    <!-- Header -->
     <header class="site-header">
        <div class="site-header-inner">
            <a href="/" class="logo">
                <span class="logo-text">Platesfull</span>
            </a>
            <nav id="main-nav" class="nav">
                <a href="/" class="nav-link">Home</a>
                <a href="/our-chefs" class="nav-link">Our Chefs</a>
                <a href="/our-menus" class="nav-link">Our Menus</a>
                <a href="/customer-enquiry" class="nav-link">Book Now</a>
                <a href="/pricing" class="nav-link">Pricing</a>
                <a href="/faq" class="nav-link">FAQ</a>
                <div class="nav-mobile-actions">
                    <?php if (isset($_SESSION['pf-customerDetails'])): ?>
                        <a href="/my-account" class="nav-link">
                            Welcome, <?php echo htmlspecialchars($_SESSION['pf-customerDetails']['customerFirstName']); ?>
                        </a>
                        <a href="/user-login/logout/clear" class="btn btn-primary btn-sm">Logout</a>
                    <?php else: ?>
                        <a href="/user-login" class="nav-link">Login</a>
                        <a href="/user-signup" class="btn btn-primary btn-sm">Sign Up</a>
                    <?php endif; ?>
                </div>
            </nav>
            <div class="header-actions">
                <?php if (isset($_SESSION['pf-customerDetails'])): ?>
                    <a href="/my-account" class="nav-link">
                        Welcome, <?php echo htmlspecialchars($_SESSION['pf-customerDetails']['customerFirstName']); ?>
                    </a>
                    <a href="/user-login/logout/clear" class="btn btn-primary btn-sm">Logout</a>
                <?php else: ?>
                    <a href="/user-login" class="nav-link">Login</a>
                    <a href="/user-signup" class="btn btn-primary btn-sm">Sign Up</a>
                <?php endif; ?>
            </div>
            <button type="button" class="header-menu-btn" aria-label="Toggle menu" aria-expanded="false" onclick="toggleMobileMenu()">
                <span class="header-menu-icon"></span>
            </button>
        </div>
    </header>
    <!---->

    <!-- Main -->
    <main class="main mb-5">

        <!--Section About -->
        <section class="section section-document">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <h3 class="mb-3"> <?php echo ($chefInterestedIn === 'Chef' ? 'Chef' : 'Party Helper') . ' ' . $chefLastName; ?>'s Available Slots</h3>

                        <h5 class="mb-5 fw-normal">for <?php echo $typeShow; ?> <?php echo $typeShow1; ?> <?php echo $typeShow2; ?></h5>
                        <!--<h6 class="mb-3 fw-light">When is your event with our Personal Chefs planned for</h6>-->
                        
                        <!--<h5 class="mb-3">Steps to make an one time booking request</h4>-->
                        <!--<ul class="mb-5">-->
                        <!--    <li>Step 1: Select your preferred date from the calendar below</li>-->
                        <!--    <li>Step 2: Select your preferred time from the available slots and continue with booking</li>-->
                        <!--    <li>Step 3: Choose from the menu items listed in the Chef's profile page</li>-->
                        <!--    <li>Step 4: Provide your events details and your requirement</li>-->
                        <!--    <li>Step 5: Check your generated estimates and submit your booking request</li>-->
                        <!--</ul>-->
                        
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-12">
                        

                        <!-- available slots -->
                    <form id="slotform" name="slotform" action="<?php echo $_SESSION['slots']['bookingpage']; ?>" method="POST" onsubmit="return checkSlot();">
                        <div class="card mb-4">
                            <h5 class="card-header text-white fw-light py-3" style="background: var(--col-primary);">When is your event planned for ?</h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-input col-lg-6 col-sm-12 mb-5">
                                        <label class="fw-lighter mb-3">Choose your preferred date to find available time slots</label>
                                        <div class="input-box" style="max-width: 350px;">
                                            <i class="fas fa-calendar-day"></i>
                                            <input class="input event-date" onchange="javascript:showAvailableSlots();" id="flatpickr-daterange" name="eventDateRange" placeholder="Select event date" required value="<?php if(isset($_SESSION['slots']['selecteddate'])) { echo $_SESSION['slots']['selecteddate']; } ?>"/>
                                            <input type="hidden" id="chefuid" name="chefuid" value="<?php echo $_GET['chefuid']; ?>"/>
                                        </div>
                                    </div>

                                    <?php if(isset($_SESSION['slots'])) { ?>
                                    <div class="form-input col-lg-12 col-sm-12" id="chefSlots">
                                        <?php if(isset($_SESSION['slots']['selecteddate'])) { ?>
                                        <h5 class="mb-3">Pick your slot from below</h5>
                                        <label class="fw-normal">Showing available slots on <?php echo $_SESSION['slots']['selectedDay']; ?>, <?php echo $_SESSION['slots']['selecteddate']; ?></label>
                                        <?php } ?>

                                        <?php if(isset($_SESSION['slots']['availability']) && $_SESSION['slots']['availability'] == 'Not Available') { ?>
                                        <div class="form-check form-check-inline mt-3">
                                            <!--<input class="form-check-input" type="radio" disabled name="" id="" value="Not Available"/>-->
                                            <label class="form-check-label" for="timeSlotRadio1">No Slots Available</label>
                                        </div>
                                        <?php } ?>

                                        <?php if(isset($_SESSION['slots']['selecteddate']) && in_array($_SESSION['slots']['selecteddate'], $notAvailableDateArr)) { ?>
                                             <?php //if($availableSlots != 'Not Available' && in_array($_SESSION['slots']['selecteddate'], $notAvailableDateArr)) { ?>
                                         <div class="form-check form-check-inline mt-3">
                                            <label class="form-check-label" for="timeSlotRadio1">No Slots Available</label>
                                        </div>
                                         <?php } ?>

                                        <?php $totalslot = 0;
                                        if(isset($_SESSION['slots']['availability']) && $_SESSION['slots']['availability'] != 'Not Available' && !in_array($_SESSION['slots']['selecteddate'], $notAvailableDateArr)) { 
                                                $chefPreferredDaysArrVal = $_SESSION['slots']['availability'];
                                                $chefPreferredDaysArrValArr = explode(",", $chefPreferredDaysArrVal);
                                                asort($chefPreferredDaysArrValArr);
                                                foreach($chefPreferredDaysArrValArr as $chefPreferredDaysArrValArrVal) {
                                                   $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$chefPreferredDaysArrValArrVal'");
                                                   $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
                                                   $timeSlot = $preferredtimeofworkRow['preferredtimeofworkName']; 
                                                   $timeSlotID = $preferredtimeofworkRow['preferredtimeofworkID']; 

                                                   $selectedDate = $_SESSION['slots']['selecteddate'];

                                                   $bookingCount = 0; $bookedDisabled = '';
                                                   // $bookingSql  = $mysqli->query("SELECT * FROM booking_request WHERE reqFlag=1 AND chefID='$chefID' AND reqEventDates LIKE '$selectedDate' AND reqEventTime='$timeSlotID' AND reqChefStatus='Accepted'");
                                                    $bookingSql  = $mysqli->query("SELECT * FROM booking_request WHERE reqFlag=1 AND chefID='$chefID' AND reqEventDates LIKE '%$selectedDate%' AND reqChefStatus='Accepted'");
                                                   $bookingCount = mysqli_num_rows($bookingSql);

                                                   $bookedStyle = 'border: var(--2px) solid var(--col-border)';

                                                   if($bookingCount != 0) {
                                                        while($bookingRow      = mysqli_fetch_array($bookingSql)) { 
                                                            $reqEventTime    = $bookingRow['reqEventTime'];
                                                            $reqEventType    = $bookingRow['reqEventType']; 

                                                            if($reqEventType == 'Individual Menu'){
                                                                $reqEventTimeArr = json_decode($bookingRow['reqEventTime'], TRUE);
                                                                foreach($reqEventTimeArr as $reqEventTimeK=>$reqEventTimeV){
                                                                    $timeExp = explode(",", $reqEventTimeV);
                                                                    $reqEventTimeShowArr = array();
                                                                    foreach($timeExp as $timeExpVal) {
                                                                        if($timeExpVal == $timeSlotID) {
                                                                            $bookedDisabled = 'disabled';
                                                                            $bookedStyle = 'border: var(--2px) solid var(--col-border)';
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                             if($reqEventType != 'Individual Menu'){
                                                                if($reqEventTime == $timeSlotID) {
                                                                    $bookedDisabled = 'disabled';
                                                                    $bookedStyle = 'border: var(--2px) solid var(--col-border)';
                                                                }
                                                             }


                                                        } 
                                                    }
                                                    
                                                    // if($bookingCount != 0) {
                                                    //      $bookedDisabled = 'disabled';
                                                    // }
                                                ?>
                                                <div class="form-check form-check-inline me-1 mt-3" style="border: var(--2px) solid var(--col-primary-light); border-radius: var(--6px); padding: 5px 5px 0 32px; width: 82px;">
                                                    <input class="form-check-input" style="<?php echo $bookedStyle; ?>" type="radio" <?php echo $bookedDisabled; ?> required name="freeTimeSlots" id="timeSlotRadio1" value="<?php echo $timeSlotID; ?>" />
                                                    <label class="form-check-label" for="timeSlotRadio1"><?php echo substr($timeSlot, 0, 4); ?></label>
                                                </div>
                                                <?php } } ?>
                                         </div>
                                    <?php } ?>
                                </div>
                            </div>
                            
                            <div class="card-body align-self-end" id="bookbtn" style="display: block;">
                                <input type="hidden" id="totalslot" name="totalslot" value="<?php echo $totalslot; ?>">
                                <span id="selectedSlotErr" class="text-danger"></span>
                                <button type="submit" id="slotsubmit" name="slotsubmit" class="btn">Continue to booking</button>
                            </div>
                        </div>
                    </form>
                        <!-- /available slots -->

                    </div>
                </div>
            </div>
        </section>
        <!---->

    </main>
    <!---->

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="site-footer-grid">
                <div class="site-footer-brand">
                    <a href="/" class="logo-text-footer">Platesfull</a>
                    <p class="site-footer-tagline">Connecting chefs &amp; home cooks to consumers.</p>
                    <div class="site-footer-contact">
                        <a href="mailto:info@platesfull.com">info@platesfull.com</a>
                        <a href="sms:+15122560732">+1 (512) 256-0732</a>
                    </div>
                </div>
                <div class="site-footer-links">
                    <p class="site-footer-heading">Explore</p>
                    <a href="/">Home</a>
                    <a href="/our-chefs">Our Chefs</a>
                    <a href="/our-menus">Our Menus</a>
                    <a href="/customer-enquiry">Book Now</a>
                </div>
                <div class="site-footer-links">
                    <p class="site-footer-heading">Support</p>
                    <a href="/faq">FAQ</a>
                    <a href="/chef-signup">Become a Chef</a>
                    <a href="/privacy">Privacy Policy</a>
                    <a href="/terms">Terms of Use</a>
                    <a href="/our-story">Our Story</a>
                    <a href="https://giftup.app/place-order/985af9ca-623e-45dd-3a05-08dd210f130d?platform=hosted" target="_blank" rel="noopener noreferrer">Gift Card</a>
                </div>
                <div class="site-footer-cities">
                    <p class="site-footer-heading">We're In</p>
                    <p class="site-footer-cities-list">Austin, Cedar Park, Dripping Springs, Elgin, Georgetown, Leander, Liberty Hill, Pflugerville, Round Rock, Dallas, Houston, San Antonio, San Diego, New York</p>
                    <div class="site-footer-social" aria-label="Social links">
                        <a href="https://www.facebook.com/profile.php?id=61561139441687" target="_blank" rel="noopener noreferrer" aria-label="Facebook">FB</a>
                        <a href="https://www.instagram.com/the.platesfull/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">IG</a>
                        <a href="https://www.linkedin.com/company/platesfull/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">LI</a>
                    </div>
                </div>
            </div>
            <p class="site-footer-copy">
                &copy; <?php echo date('Y'); ?> Platesfull.com. All rights reserved.
            </p>
        </div>
    </footer>
    <!---->

    <!-- Script -->
    <script src="<?php echo $domainName; ?>/js/jquery-3.6.0.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <!---->
    <script type="text/javascript">
        $("#flatpickr-daterange").flatpickr({
            // inline: true,
            dateFormat: "Y-m-d",
            minDate: new Date().fp_incr(2),
            maxDate: new Date().fp_incr(250),
            disableMobile: "true"
        });
    </script>
    
    <script>
        function showAvailableSlots() {
            //alert('Hi');
            if (window.XMLHttpRequest) { // Mozilla & other compliant browsers
            request = new XMLHttpRequest();
          }
          else if (window.ActiveXObject) { // Internet Explorer
            request = new ActiveXObject("Microsoft.XMLHTTP");
          }
          request.onreadystatechange = function ajaxResponse() {
            if (request.readyState == 4) {
              var returnFlag = request.responseText;
              // alert(returnFlag);
              // if (returnFlag == 1) {
                    $("#chefSlots").load(" #chefSlots");
                   // document.getElementById('bookbtn').style.display = 'block'; 
                    document.getElementById('selectedSlotErr').innerHTML = '';
                    // document.getElementById('slotsubmit').disabled = false; 

                     setTimeout(function() {
                        document.getElementById('loader').style.display = 'none'; // Changes the second line's text color after delay
                    }, 3000);

                    
                    
           //  }
           //  if(returnFlag == 0) {
           //      $("#chefSlots").load(" #chefSlots");
           //      document.getElementById('selectedSlotErr').innerHTML = '';
           //      document.getElementById('slotsubmit').disabled = false; 
           // } 
         }
       }

        var chefuid = document.getElementById('chefuid').value;
        var date = document.getElementById('flatpickr-daterange').value;
        //document.getElementById('bookbtn').style.display = 'none';
         document.getElementById('loader').style.display = 'block';
        url  = '<?php echo $urlRewriteSiteLink; ?>/include-ajax.php?chefuid='+chefuid+'&date='+date+'&slot=0';
         //alert(url);
          request.open("GET", url,true);
          request.send(null);
        }
    </script>

     <script>
        function checkSlot() {
            var totalslot = 1;
            var selectedslot = 0;
          //  var selecteddate = document.getElementById('selectedDate').value;
            var selecteddateForm = document.getElementById('flatpickr-daterange').value;
            var totalslot = document.getElementById('totalslot').value;
            for(var i=1; i<=totalslot; i++) {
                var slot = document.getElementById('timeSlotCheck'+i).checked;
                if(slot == true){
                    selectedslot = 1;
                }
            }
            if(selecteddateForm == '') {
                document.getElementById('selectedSlotErr').innerHTML = 'Select Date!'; 
               // document.getElementById('slotsubmit').disabled = true; 
                return false;
            }
            if(selecteddateForm != '') {
                document.getElementById('selectedSlotErr').innerHTML = ''; 
                document.getElementById('slotsubmit').disabled = false; 
                return true;
            }

            if(selecteddateForm != '') {
            //     document.getElementById('selectedSlotErr').innerHTML = '';
            //     if(selectedslot == 0){
            //         document.getElementById('selectedSlotErr').innerHTML = 'Select slot!'; 
            //         // document.getElementById('slotsubmit').disabled = true; 
            //         return false;
            //     }
            //      if(selectedslot == 1){
                    document.getElementById('selectedSlotErr').innerHTML = ''; 
            //         document.getElementById('slotsubmit').disabled = false;
            //         return true;
            //     }
            }
            
        }
</script>

</body>
</html>