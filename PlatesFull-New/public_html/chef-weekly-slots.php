<?php
include('include-config.php'); 

if(isset($_GET['chefuid'])) {
    $chefuid   = $_GET['chefuid'];
    $chefSql   = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID LIKE '$chefuid' AND chefRegisterDone=1 AND chefActive='Active' AND chefFlag=1");
    $chefCount = mysqli_num_rows($chefSql);
    if($chefCount == 0) {
        unset($_SESSION['slots']);
        header("location:".$pgl_our_chefs); exit;
    }
    if($chefCount == 1) { 
        $chefRow     = mysqli_fetch_array($chefSql); 
        $chefID      = $chefRow['chefID']; 

        $chefFirstName    = trim($chefRow['chefFirstName']); 
                                $chefFirstNameUrl = str_replace(' ', '-', strtolower($chefFirstName)); 
                                $chefFirstNameUrl = clean($chefFirstNameUrl);
                                $chefLastName     = trim($chefRow['chefLastName']); 
                                $chefLastNameUrl = str_replace(' ', '-', strtolower($chefLastName)); 
                                $chefLastNameUrl = clean($chefLastNameUrl);

        $bookingType = $_GET['menu']; 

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
        if($bookingType == 'bartender') { $_SESSION['slots']['bookingpage'] = $pgl_bartender_booking.'/'.$chefLastNameUrl.'/'.$chefuid; $typeShow = 'Bartender'; }
        if($bookingType == 'nutritionist-dietician') { $_SESSION['slots']['bookingpage'] = $pgl_nutri_diet_booking.'/'.$chefLastNameUrl.'/'.$chefuid; $typeShow = 'Nutritionist/Dietician'; }
        if($bookingType == 'cooking-help') { $_SESSION['slots']['bookingpage'] = $pgl_cooking_help_booking.'/'.$chefLastNameUrl.'/'.$chefuid; $typeShow = 'Cooking Help'; }

        if($bookingType == 'set-menu') { 
            $_SESSION['slots']['bookingpage'] = $pgl_set_menu_summary.'/'.$chefLastNameUrl.'/'.$chefuid;
            // $_SESSION['slots']['bookingpage'] = $pgl_chef_idish.'/'.$chefLastNameUrl.'/'.$chefuid; 
            $typeShow = 'Individual Menus'; }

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
                       <!--  <h5 class="mb-3">Steps to make a booking request</h5>
                        <ul class="mb-5">
                            <li>Step 1: Select your preferred date and time from the available slots in the mentioned seven days</li>
                            <li>Step 2: Choose from the menu items listed in the Chef's profile page</li>
                            <li>Step 3: Provide your events details and your requirement</li>
                            <li>Step 4: Check your generated estimates and submit your booking request</li>
                        </ul> -->
                    </div>
                </div>
                <form id="slotform" name="slotform" action="<?php echo $_SESSION['slots']['bookingpage']; ?>" method="POST" onsubmit="return checkSlot();"> 
                    <!-- <form id="slotform" name="slotform" action="<?php echo $_SESSION['slots']['bookingpage']; ?>" method="POST" onsubmit="return checkSlot();">  -->
                <div class="row">
                    <div class="col-xl-9">
                        
                        <!-- available slots -->
                        <div class="card mb-4">
                            <h5 class="card-header text-white py-3" style="background: var(--col-primary);">Slot's available for your booking</h5>
                            <div class="card-body">
                                <div class="form-input col-lg-4 col-sm-12">
                                    <label>Choose your preferred starting date</label>
                                    <div class="input-box col-3">
                                        <i class="fas fa-calendar-day"></i>
                                        <input class="input event-date" id="flatpickr-daterange" onchange="javascript:showAvailableSlots();" name="eventDateRange" placeholder="Select event date" required value="<?php if(isset($_SESSION['slots']['selecteddate'])) { echo $_SESSION['slots']['selecteddate']; } ?>"/>
                                         <input type="hidden" id="chefuid" name="chefuid" value="<?php echo $_GET['chefuid']; ?>"/>
                                    </div>
                                </div>
                            </div>
 
                            <div class="row ms-1" id="chefSlots">
                            <?php if(isset($_SESSION['slots']['selecteddate'])) { ?>
                            <label>Showing available slots on "<?php echo $_SESSION['slots']['selecteddate']; ?>" and next 6 days</label>

                            <?php $j=1; $totalslot = 0;
                              //  echo '<pre>'; print_r($_SESSION['slots']); 
                                $arrayDays = $arrayDays7 = array();
                                $Variable1 = strtotime($_SESSION['slots']['selectedDateFrom']);
                                $Variable2 = strtotime($_SESSION['slots']['selectedDateTo']);
                                if($Variable2 == '') { $Variable2 = $Variable1; }
                                $Variable3 = strtotime($_SESSION['slots']['selectedDateTo7']);
                                for ($currentDate = $Variable1; $currentDate <= $Variable2; $currentDate += (86400)){
                                    $store = date('Y-m-d', $currentDate);
                                    $arrayDays[] = $store;
                                }
                                $totalDaysSelected = count($arrayDays);
                                for ($currentDate = $Variable1; $currentDate <= $Variable3; $currentDate += (86400)){
                                    $store7 = date('Y-m-d', $currentDate);
                                    $arrayDays7[] = $store7;
                                }
                               // print_r($arrayDays); print_r($arrayDays7);

                                foreach($arrayDays7 as $arrayDays7Val) { 
                                    $arrayDays7ValDate = date_create($arrayDays7Val); 
                                    $arrayDays7ValDate = date_format($arrayDays7ValDate, 'd-M-Y');

                                    $arrayDays7ValDay  = strtotime($arrayDays7Val);
                                    $arrayDays7HeaderDay  = date('D', $arrayDays7ValDay);
                                    $arrayDays7HeaderMon  = date('M j', $arrayDays7ValDay);
                                    $arrayDays7ValDay  = date('l', $arrayDays7ValDay);

                                    if(in_array($arrayDays7Val, $arrayDays)) { $allowBooking = ''; }
                                    // if(!in_array($arrayDays7Val, $arrayDays)) { $allowBooking = 'disabled'; }

                                    $fieldName = 'availability'.$arrayDays7ValDay;
                                    $chefSlotSql = $mysqli->query("SELECT * FROM chef_availability WHERE chefID='$chefID' AND availabilityFlag=1");
                                    $chefSlotRow                = mysqli_fetch_array($chefSlotSql);
                                    $availableSlots             = $chefSlotRow[$fieldName];
                                    $chefPreferredDaysArrVal    = $availableSlots; ?>

                                <div class="col" style="min-width: 110px; max-width: 120px;">
                                    <ul class="list-group mb-4">
                                        <!--<li class="list-group-item text-white text-center" style="background: var(--col-primary);" aria-current="true"><?php echo $arrayDays7ValDay; ?><br><?php echo $arrayDays7ValDate; ?></li>-->
                                        <li class="list-group-item text-white text-center" style="background: var(--col-primary); font-size: small;" aria-current="true"><?php echo $arrayDays7HeaderDay.'<br>'.$arrayDays7HeaderMon; ?></li>

                                 <?php   if($availableSlots == 'Not Available') {  ?>
                                       <li class="list-group-item form-check d-flex justify-content-center ps-4 disabled">
                                            <!--<input class="form-check-input me-1" type="checkbox" id="timeSlotCheck<?php echo $j.'2'; ?>" style="border: var(--2px) solid var(--col-border);">-->
                                            <!--<label class="form-check-label" for="timeSlotCheck<?php echo $j.'2'; ?>">Not Available</label>-->
                                            <small>Not Available</small>
                                        </li>
                                <?php } ?>

                                       <?php if($availableSlots != 'Not Available' && in_array($arrayDays7Val, $notAvailableDateArr)) { ?>
                                         <li class="list-group-item form-check d-flex justify-content-center ps-4 disabled">
                                            <small>Not Available</small>
                                        </li>
                                         <?php } ?>


                                  <?php   if($availableSlots != 'Not Available' && !in_array($arrayDays7Val, $notAvailableDateArr)) {
                                        $chefPreferredDaysArrValArr = explode(",", $chefPreferredDaysArrVal);
                                        asort($chefPreferredDaysArrValArr);

                                        foreach($chefPreferredDaysArrValArr as $chefPreferredDaysArrValArrVal) {
                                           $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$chefPreferredDaysArrValArrVal'");
                                           $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
                                           $timeSlot = $preferredtimeofworkRow['preferredtimeofworkName']; 
                                           $timeSlotID = $preferredtimeofworkRow['preferredtimeofworkID']; 

                                           $bookingCount = 0; $bookedDisabled = ''; $bookedStyle = 'border: var(--2px) solid var(--col-primary-light)';
                                                   // $bookingSql  = $mysqli->query("SELECT * FROM booking_request WHERE reqFlag=1 AND chefID='$chefID' AND reqEventDates LIKE '$arrayDays7Val' AND reqEventTime='$timeSlotID' AND reqChefStatus='Accepted'");
                                                   // $bookingCount = mysqli_num_rows($bookingSql);
                                                   //  if($bookingCount != 0) {
                                                   //       $bookedDisabled = 'disabled';
                                                   //       $bookedStyle = 'border: var(--2px) solid var(--col-border)';
                                                   //  }

                                            // $bookingSql  = $mysqli->query("SELECT * FROM booking_request WHERE reqFlag=1 AND chefID='$chefID' AND reqEventDates LIKE '$arrayDays7Val' AND reqEventTime='$timeSlotID' AND reqChefStatus='Accepted'");
                                           $bookingSql  = $mysqli->query("SELECT * FROM booking_request WHERE reqFlag=1 AND chefID='$chefID' AND reqChefStatus='Accepted' AND reqEventDates LIKE '%$arrayDays7Val%'");
                                            $bookingCount = mysqli_num_rows($bookingSql);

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



                                                    // if(!in_array($arrayDays7Val, $arrayDays)) {
                                                         // $bookedDisabled = 'disabled';
                                                         // $bookedStyle = 'border: var(--2px) solid var(--col-border)';
                                                    // }
                                  ?>
                                       

                                       
                                        <li class="list-group-item form-check d-flex justify-content-center ps-4 <?php echo $bookedDisabled; ?>">
                                          
                                            <input class="form-check-input me-1" type="checkbox" value="<?php echo $timeSlotID; ?>" name="<?php echo $arrayDays7Val; ?>[]" id="timeSlotCheck<?php echo $j; ?>" style="<?php echo $bookedStyle; ?>;" onclick="javascript:checkSlot();">

                                            <!-- <input type="hidden" value="<?php echo $arrayDays7Val; ?>" name="timeSlotCheckDate[]" id="timeSlotCheck<?php echo $j.'1'; ?>" style="<?php echo $bookedStyle; ?>;"> -->

                                            <label class="form-check-label" for="timeSlotCheck<?php echo $j; ?>" style="font-size: small;"><?php echo substr($timeSlot, 0, 4); ?></label>

                                        </li>
                                        

                                            <?php $j++; 
                                                $totalslot += 1;
                                            } 
                                        } ?>
                                    </ul>

                                </div>
                                <?php } } ?>
                                <input type="hidden" id="totalslot" name="totalslot" value="<?php echo $totalslot; ?>">
                                <!-- <input type="hidden" id="totalslot" name="selectedDate" value="<?php echo $_SESSION['slots']['selectedDateFrom']; ?>"> -->

                            </div>
                
                            <div class="card-body align-self-end">
                                <span id="selectedSlotErr" class="text-danger"></span>
                                <button type="submit" id="slotsubmit" name="slotsubmit" class="btn">Continue to booking</button>
                            </div>
                            
                        </div>
                        <!-- /available slots -->

                    </div>
                </div>
                </form>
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
              // if (returnFlag == 1) {
                    $("#chefSlots").load(" #chefSlots");
                     document.getElementById('selectedSlotErr').innerHTML = '';

                    setTimeout(function() {
                        document.getElementById('loader').style.display = 'none'; // Changes the second line's text color after delay
                    }, 3000);

           //  }
           //  if(returnFlag == 0) {
           //      $("#chefSlots").load(" #chefSlots");
           // } 
         }
       }

        var chefuid = document.getElementById('chefuid').value;
        var date = document.getElementById('flatpickr-daterange').value;
        
        document.getElementById('loader').style.display = 'block'; 
        url  = '<?php echo $urlRewriteSiteLink; ?>/include-ajax.php?&chefuid='+chefuid+'&daterange='+date;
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
                //document.getElementById('slotsubmit').disabled = true; 
                return false;
            }
            if(selecteddateForm != '') {
                document.getElementById('selectedSlotErr').innerHTML = '';
                if(selectedslot == 0){
                    document.getElementById('selectedSlotErr').innerHTML = 'Select slot!'; 
                    // document.getElementById('slotsubmit').disabled = true; 
                    return false;
                }
                 if(selectedslot == 1){
                    document.getElementById('selectedSlotErr').innerHTML = ''; 
                    document.getElementById('slotsubmit').disabled = false;
                    return true;
                }
            }
            
        }
</script>
</body>
</html>