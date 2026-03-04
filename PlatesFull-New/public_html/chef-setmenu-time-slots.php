<?php
include('include-config.php');

 if(!isset($_GET['chefuid'])) { header("location:".$pgl_our_chefs); exit; }
    if(!isset($_GET['menu'])) { header("location:".$pgl_our_chefs); exit; }

if(isset($_GET['chefuid'])) {
    $chefuid   = $_GET['chefuid'];
    $chefSql   = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID LIKE '$chefuid' AND chefRegisterDone=1 AND chefActive='Active' AND chefFlag=1");
    $chefCount = mysqli_num_rows($chefSql);
    if($chefCount == 0) {
        unset($_SESSION['slots']);  unset($_SESSION['slots1']);
        header("location:".$pgl_our_chefs); exit;
    }
    if($chefCount == 1) {
        $chefRow     = mysqli_fetch_array($chefSql); 
        $chefID      = $chefRow['chefID'];
        $chefName    = $chefRow['chefFirstName'];
        $chefNameURL = str_replace(' ', '-', strtolower($chefName));

         $chefFirstName    = trim($chefRow['chefFirstName']); 
                                $chefFirstNameUrl = str_replace(' ', '-', strtolower($chefFirstName)); 
                                $chefFirstNameUrl = clean($chefFirstNameUrl);
                                $chefLastName     = trim($chefRow['chefLastName']); 
                                $chefLastNameUrl = str_replace(' ', '-', strtolower($chefLastName)); 
                                $chefLastNameUrl = clean($chefLastNameUrl);

        $bookingType = $_GET['menu'];

        if(isset($_SESSION['slots']['chefID'])) {
            if($_SESSION['slots']['chefID'] != $chefID || $_SESSION['slots']['bookingtype'] != $bookingType) {
                unset($_SESSION['slots']);  unset($_SESSION['slots1']);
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
                        unset($_SESSION['slots']);  unset($_SESSION['slots1']);
                        header("location:".$pgl_chef_profile.'/'.$chefLastNameUrl.'/'.$chefuid); exit;
                    }

              $pmRow             = mysqli_fetch_array($pmSql);
              $chefID            = trim($pmRow['chefID']);
              $partymenuID       = trim($pmRow['partymenuID']);
              $partymenuUniqueID = trim($pmRow['partymenuUniqueID']);
              $partymenuName     = trim($pmRow['partymenuName']);
              $partymenuNameUrl  = str_replace(' ', '-', strtolower($partymenuName));
            $_SESSION['slots']['bookingpage'] = $pgl_party_menu_summary.'/'.$chefLastNameUrl.'/'.$chefuid.'/'.$partymenuUniqueID;
            $typeShow      = 'Party Menu'; $typeShow1 = '-'; $typeShow2 = $partymenuName;
        }
        if($bookingType == 'mixologist') { $_SESSION['slots']['bookingpage'] = $pgl_bartender_booking.'/'.$chefLastNameUrl.'/'.$chefuid; $typeShow = 'Mixologist'; }
        if($bookingType == 'nutritionist-dietician') { $_SESSION['slots']['bookingpage'] = $pgl_nutri_diet_booking.'/'.$chefLastNameUrl.'/'.$chefuid; $typeShow = 'Nutritionist/Dietician'; }
        if($bookingType == 'cooking-help') { $_SESSION['slots']['bookingpage'] = $pgl_cooking_help_booking.'/'.$chefLastNameUrl.'/'.$chefuid; $typeShow = 'Cooking Help'; }
        if($bookingType == 'set-menu') { $_SESSION['slots']['bookingpage'] = $pgl_set_menu_summary.'/'.$chefLastNameUrl.'/'.$chefuid; $typeShow = 'Individual Menus'; }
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
    <title>Weekly Event | Find Chef's Available Time Slots | Platesfull</title>
    <link rel="canonical" href="https://platesfull.com<?php echo $_SERVER['REQUEST_URI']; ?>" />
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo FAVICON; ?>">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">

        <style>
          .flatpickr-calendar.inline { top: 50px; position: absolute; }

          /* Basic styles for the loader */
        #loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5) url('https://platesfull.com/assets/img/icons/loader.gif') no-repeat center center;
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
     <?php include('include-header.php'); ?>
    <!---->

    <!-- Main -->
    <main class="main mb-5">

        <!--Section About -->
        <section class="section section-document">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <h2 class="mb-3">Chef <?php echo $chefLastName; ?>'s Available Slots</h2>
                        <h4 class="mb-3">for "Individual Menus"</h4>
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
                            <h5 class="card-header text-white fw-light py-3" style="background: var(--col-primary);">When is your event with our Personal Chefs planned for ?</h5>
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

                                        <?php
                                        $totalslot = 0;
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
                                            <input class="form-check-input" style="<?php echo $bookedStyle; ?>" type="radio" <?php echo $bookedDisabled; ?> required name="freeTimeSlots" id="timeSlotRadio1" onselect="javascript:document.getElementById('flatpickr-daterange2').disabled=false;" value="<?php echo $timeSlotID; ?>" />
                                            <label class="form-check-label" for="timeSlotRadio1"><?php echo substr($timeSlot, 0, 4); ?></label>
                                        </div>
                                        <?php } } ?>
                                    </div>
                                    
                                    <?php } ?>
                                </div>
                                
                                <hr>
                                
                                <div>
                                    <p><em>Would you like the Chef to return for another visit with the same meal prep package?</em></p>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="revisit" id="inlineRadio1" value="yes" required onchange="javascript:document.getElementById('additionalDate').style.display = 'block'; resetAdditionalFields();">
                                        <label class="form-check-label" for="inlineRadio1">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="revisit" id="inlineRadio2" value="no" onchange="javascript:document.getElementById('additionalDate').style.display = 'none'; resetAdditionalFields();">
                                        <label class="form-check-label" for="inlineRadio2">No</label>
                                    </div>
                                </div>
                                    
                                <div class="row" id="additionalDate" style="display: none;">
                                    <div class="form-input col-lg-6 col-sm-12 mb-5">
                                        <label class="fw-lighter mb-3">Choose your preferred date to find available time slots for another visit</label>
                                        <div class="input-box" style="max-width: 350px;">
                                            <i class="fas fa-calendar-day"></i>
                                            <input class="input event-date" onchange="javascript:showAvailableSlots1();" id="flatpickr-daterange2" name="eventDateRange" placeholder="Select event date" value="<?php if(isset($_SESSION['slots1']['selecteddate'])) { echo $_SESSION['slots1']['selecteddate']; } ?>"/>
                                        </div>
                                    </div>
                                    
                                    <div id="altchefSlots">

                                    <?php if(isset($_SESSION['slots1'])) { ?>
                                    <div class="form-input col-lg-12 col-sm-12">
                                         <?php if(isset($_SESSION['slots1']['selecteddate'])) { ?>
                                        <h5 class="mb-3">Pick your slot from below</h5>
                                        <label class="fw-normal">Showing available slots on <?php echo $_SESSION['slots1']['selectedDay']; ?>, <?php echo $_SESSION['slots1']['selecteddate']; ?></label>
                                        <?php } ?>

                                        <?php if(isset($_SESSION['slots1']['availability']) && $_SESSION['slots1']['availability'] == 'Not Available') { ?>
                                        <div class="form-check form-check-inline mt-3">
                                            <!--<input class="form-check-input" type="radio" disabled name="" id="" value="Not Available"/>-->
                                            <label class="form-check-label" for="timeSlotRadio2">No Slots Available</label>
                                        </div>
                                        <?php } ?>

                                        <?php if(isset($_SESSION['slots1']['selecteddate']) && in_array($_SESSION['slots1']['selecteddate'], $notAvailableDateArr)) { ?>
                                             <?php //if($availableSlots != 'Not Available' && in_array($_SESSION['slots']['selecteddate'], $notAvailableDateArr)) { ?>
                                        <div class="form-check form-check-inline mt-3">
                                            <label class="form-check-label" for="timeSlotRadio2">No Slots Available</label>
                                        </div>
                                         <?php } ?>

                                        <?php
                                            $totalslot = 0;
                                            if(isset($_SESSION['slots1']['availability']) && $_SESSION['slots1']['availability'] != 'Not Available' && !in_array($_SESSION['slots1']['selecteddate'], $notAvailableDateArr)) { 
                                                $chefPreferredDaysArrVal = $_SESSION['slots1']['availability'];
                                                $chefPreferredDaysArrValArr = explode(",", $chefPreferredDaysArrVal);
                                                asort($chefPreferredDaysArrValArr);
                                                foreach($chefPreferredDaysArrValArr as $chefPreferredDaysArrValArrVal) {
                                                   $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$chefPreferredDaysArrValArrVal'");
                                                   $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
                                                   $timeSlot = $preferredtimeofworkRow['preferredtimeofworkName']; 
                                                   $timeSlotID = $preferredtimeofworkRow['preferredtimeofworkID']; 

                                                   $selectedDate = $_SESSION['slots1']['selecteddate'];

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
                                                             if($reqEventType != 'Individual Menu') {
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
                                                <input class="form-check-input" style="<?php echo $bookedStyle; ?>" type="radio" <?php echo $bookedDisabled; ?>  name="freeTimeSlots2" id="timeSlotRadio2" value="<?php echo $timeSlotID; ?>" />
                                                <label class="form-check-label" for="timeSlotRadio2"><?php echo substr($timeSlot, 0, 4); ?></label>
                                            </div>
                                            <?php } } ?>
                                        </div>
                                    <?php } ?>

                                    </div>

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
    <?php include('include-footer.php'); ?>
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
        
        $("#flatpickr-daterange2").flatpickr({
            // inline: true,
            dateFormat: "Y-m-d",
            minDate: new Date().fp_incr(2),
            maxDate: new Date().fp_incr(250),
            disableMobile: "true"
        });
    </script>

  <script>
    window.onload = function() {
  // For a single field with radio buttons; replace 'fieldname' with the name attribute
  var radios = document.getElementsByName('revisit');
  for (var i = 0; i < radios.length; i++) {
    radios[i].checked = false;
  }

   // Call server to unset session variable
  var xhr = new XMLHttpRequest();
  //alert();
  xhr.open('GET', '<?php echo $urlRewriteSiteLink; ?>/include-ajax.php?unset2date=yes', true);
  xhr.send();

}


function resetAdditionalFields() {
  // Reset event date input
 // document.getElementById('flatpickr-daterange2').value = ''; 

// Call server to unset session variable
  var xhr = new XMLHttpRequest();
  //alert();
  xhr.open('GET', '<?php echo $urlRewriteSiteLink; ?>/include-ajax.php?unset2date=yes', true);
  xhr.send();

  // Reset all radio buttons for time slots
    document.getElementById('flatpickr-daterange2').value = '';
  var timeSlotRadios = document.getElementsByName('freeTimeSlots2');
  for (var i = 0; i < timeSlotRadios.length; i++) {
    timeSlotRadios[i].checked = false;
  }
}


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
              //alert(returnFlag);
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
        function showAvailableSlots1() {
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
              //alert(returnFlag);
              // if (returnFlag == 1) {
                    $("#altchefSlots").load(" #altchefSlots");
                   // document.getElementById('bookbtn').style.display = 'block'; 
                    // document.getElementById('selectedSlotErr').innerHTML = '';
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
        var date = document.getElementById('flatpickr-daterange2').value;
        //document.getElementById('bookbtn').style.display = 'none';
         document.getElementById('loader').style.display = 'block';
        url  = '<?php echo $urlRewriteSiteLink; ?>/include-ajax.php?chefuid='+chefuid+'&date='+date+'&slot1=0';
         // alert(url);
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