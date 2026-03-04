<?php
include('include-config.php'); 

if(isset($_POST['submit'])) {  
       // echo "<pre>"; print_r($_POST); exit;
        $enquiryFullname = trim($_REQUEST['enquiryFullname']); 
        $enquiryFullname = str_replace('"','\"',$enquiryFullname);
        $enquiryFullname = str_replace("'","\'",$enquiryFullname);
        $enquiryFullname = str_replace(",","\,",$enquiryFullname);

        $enquiryEmail    = trim($_REQUEST['enquiryEmail']); 
        $enquiryEmail    = str_replace('"','\"',$enquiryEmail);
        $enquiryEmail    = str_replace("'","\'",$enquiryEmail);
        $enquiryEmail    = str_replace(",","\,",$enquiryEmail);

        $enquiryPhone    = trim($_REQUEST['enquiryPhone']); 
        $enquiryPhone    = str_replace('"','\"',$enquiryPhone);
        $enquiryPhone    = str_replace("'","\'",$enquiryPhone);
        $enquiryPhone    = str_replace(",","\,",$enquiryPhone); 

        $enquiryEventDate    = trim($_REQUEST['enquiryEventDate']); 
        $enquiryEventDate    = str_replace('"','\"',$enquiryEventDate); 
        $enquiryEventDate    = str_replace("'","\'",$enquiryEventDate);
        $enquiryEventDate    = str_replace(",","\,",$enquiryEventDate);

        $enquiryPostalCode    = trim($_REQUEST['enquiryPostalCode']); 

        $enquiryGuests   = trim($_REQUEST['enquiryGuests']); 
        $enquiryGuests   = str_replace('"','\"',$enquiryGuests);
        $enquiryGuests   = str_replace("'","\'",$enquiryGuests);
        $enquiryGuests   = str_replace(",","\,",$enquiryGuests);

        $enquiryBudget   = trim($_REQUEST['enquiryBudget']); 
        $enquiryBudget   = str_replace('"','\"',$enquiryBudget);
        $enquiryBudget   = str_replace("'","\'",$enquiryBudget);
        $enquiryBudget   = str_replace(",","\,",$enquiryBudget);

        $enquiryType    = trim($_REQUEST['enquiryType']); 
        $enquiryChoice  = trim($_REQUEST['enquiryChoice']); 

        $enquiryDetails  = trim($_REQUEST['enquiryDetails']); 
        $enquiryDetails  = str_replace('"','\"',$enquiryDetails);
        $enquiryDetails  = str_replace("'","\'",$enquiryDetails);
        $enquiryDetails  = str_replace(",","",$enquiryDetails);

        // Validate : if any field contains URL/script
         
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryFullname, $fname);
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryEmail, $email);
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryPhone, $phone);
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryEventDate, $edate);
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryPostalCode, $pincode);
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryGuests, $guests);
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryBudget, $budget);
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $enquiryDetails, $details);

         if( count($fname[0]) != 0 || count($email[0]) != 0 || count($phone[0]) != 0 || count($edate[0]) != 0 || count($pincode[0]) != 0 || count($guests[0]) != 0 || count($budget[0]) != 0 || count($details[0]) != 0) {
            header("Location: ".$pgl_request_form."/failed"); exit;  //echo 0; exit;
        }

        // 1. Validate Event Date is not in the past
        $eventTimestamp = strtotime($enquiryEventDate);
        $todayTimestamp = strtotime(date('Y-m-d'));
        if ($eventTimestamp === false || $eventTimestamp < $todayTimestamp) {
            header("Location: ".$pgl_request_form."/failed");
            exit;
        }

        // 2. Budget should be numeric and less than 10000
        if (!is_numeric($enquiryBudget) || floatval($enquiryBudget) >= 10000) {
            header("Location: ".$pgl_request_form."/failed");
            exit;
        }

        // 3. Guests should be numeric and less than 200
        if (!is_numeric($enquiryGuests) || intval($enquiryGuests) >= 200) {
            header("Location: ".$pgl_request_form."/failed");
            exit;
        }

        // 4. Phone number must be exactly 10 digits
        $cleanPhone = preg_replace('/\D/', '', $enquiryPhone); // Remove non-digit characters
        if (strlen($cleanPhone) !== 10) {
            header("Location: ".$pgl_request_form."/failed");
            exit;
        }


        $enquiryActive = 'Active';
        // $enquiryCretedDate  = date('Y-m-d h:i:s');
        $enquiryModifiedDate = date('Y-m-d h:i:s');
        $enquiryStatus = $enquiryFlag = 1;

        if( count($fname[0]) == 0 && count($email[0]) == 0 && count($phone[0]) == 0 && count($guests[0]) == 0 && count($budget[0]) == 0 && count($details[0]) == 0) {
        
          $enquirySql = $mysqli->query("INSERT INTO enquiry_request (enquiryFullname, enquiryEmail, enquiryPhone, enquiryEventDate, enquiryPostalCode, enquiryGuests, enquiryBudget, enquiryType, enquiryChoice, enquiryDetails, enquiryActive, enquiryAddedBy, enquiryModifiedDate, enquiryStatus, enquiryFlag) VALUES ('$enquiryFullname', '$enquiryEmail', '$enquiryPhone', '$enquiryEventDate' , '$enquiryPostalCode' , '$enquiryGuests', '$enquiryBudget', '$enquiryType', '$enquiryChoice', '$enquiryDetails', '$enquiryActive', '0' , '$enquiryModifiedDate', '$enquiryStatus', '$enquiryFlag')");
        }

        if($enquirySql == true) {
            $emailBody = "<p>Full Name : $enquiryFullname</p>
                        <p>Email: $enquiryEmail</p>
                        <p>Phone: $enquiryPhone</p>
                        <p>Number of Guests : $enquiryGuests</p>
                        <p>Budget : $enquiryBudget</p>
                        <p>Short Description of your Requirement: $enquiryDetails</p>";

                 require_once('mailchimp/vendor/autoload.php');

               include('mc-new-enquiry-platesfull.php'); 
               include('mc-thanks-for-the-enquiry-platesfull.php'); 
                header("Location: ".$pgl_request_form."/success"); exit;

        }


}

?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <script>
        function gtag_report_conversion(url) { var callback = function () { if (typeof(url) != 'undefined') { window.location = url; } }; gtag('event', 'conversion', { 'send_to': 'AW-11520184239/ACjXCP2y2qYaEK-foPUq', 'event_callback': callback }); return false; }
    </script>
    
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Enquiry | Request Form | Platesfull</title>
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo FAVICON; ?>">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container--default .select2-selection--single { line-height: 48px; border: none; transition: 0.5s ease; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { display: none; }
        .select2-container--default .select2-selection--single .select2-selection__rendered { color: var(--col-text); }
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable { background-color: var(--col-text); color: white; }
    </style>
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

        <!--Section Authentication -->
        <section class="section section-auth">
            <div class="container">
                <div class="auth-page">
                    <div class="auth-img">
                        <img src="<?php echo $domainName; ?>/assets/img/others/chef2.png">
                    </div>
                    <div class="form-content">
                        <form class="form-login" id="request-form" name="request-form" action="<?php echo $pgl_request_form; ?>" method="POST" onsubmit="return validation();">

                            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'success') { ?>
                            <div class="alert alert-success alert-container mb-3" role="alert">Your enquiry submitted successfull!! Our team member will get in touch with you shortly.</div>
                            <?php } ?>
                            
                            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { ?>
                            <div class="alert alert-danger alert-container mb-3" role="alert">Sorry... enquiry submission failed. Please Try Again !!</div>
                            <?php } ?>
                            
                            <div class="form-title">
                                <h1>Find a chef within your budget</h1>
                                <p>We understand that it can sometimes be overwhelming to find chefs for your needs. Leave the hassle to us and provide details of your requirements & budget.</p>
                                <p class="text-end fst-italic">* all fields are mandatory</p>
                            </div>
                            <div class="form-input">
                                <label for="enquiryFullname">Full Name <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input class="input" type="text" name="enquiryFullname" id="enquiryFullname" onkeyup="enquiryFullnameErrHide()">
                                </div>
                                 <span style='color:var(--col-secondary);' id="enquiryFullnameErr"></span>
                            </div>
                            <div class="form-input">
                                <label for="enquiryEmail">Email Address <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input class="input" type="email" name="enquiryEmail" id="enquiryEmail" onkeyup="enquiryEmailErrHide()">
                                </div>
                                 <span style='color:var(--col-secondary);' id="enquiryEmailErr"></span>
                            </div>
                            <div class="form-input">
                                <label for="enquiryPhone">Cell Number <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input class="input" type="text" name="enquiryPhone" id="enquiryPhone" onkeyup="enquiryPhoneErrHide()">
                                </div>
                                 <span style='color:var(--col-secondary);' id="enquiryPhoneErr"></span>
                            </div>
                            
                            <div class="pricing-field">
                                <h4>Event Type <sup style="top: -1.25em;">*</sup></h4>
                                <div class="pricing-field-input booking-item-select">
                                    <label><input type="radio" id="eventtype1" name="enquiryType" onclick="javascript:changeChoice(this.value);document.getElementById('enquiryTypeErr').innerHTML = '';" value="Meal Prep" required><p>Meal Prep</p></label>
                                    <label><input type="radio" id="eventtype2" name="enquiryType" onclick="javascript:changeChoice(this.value);document.getElementById('enquiryTypeErr').innerHTML = '';" value="Party Menu"><p>Party</p></label>
                                </div>
                                 <span style='color:var(--col-secondary);' id="enquiryTypeErr"></span>
                            </div>
                            
                            <div class="pricing-field" id="mpDiv" style="display: none;">
                                <h4>Meal Prep Choice <sup style="top: -1.25em;">*</sup></h4>
                                <div class="pricing-field-input booking-item-select">
                                    <label><input type="radio" id="mealPrepChoice1" name="enquiryChoice" value="3meals" required><p>3 Meals</p></label>
                                    <label><input type="radio" id="mealPrepChoice2" name="enquiryChoice" value="4meals"><p>4 Meals</p></label>
                                    <label><input type="radio" id="mealPrepChoice3" name="enquiryChoice" value="5meals"><p>5+ Meals</p></label>
                                </div>
                            </div>
                            
                            <div class="pricing-field" id="pmDiv" style="display: none;">
                                <h4>Party Choice <sup style="top: -1.25em;">*</sup></h4>
                                <div class="pricing-field-input booking-item-select">
                                    <label><input type="radio" id="partyChoice1" name="enquiryChoice" value="Buffet Style" required><p>Buffet Style</p></label>
                                    <label><input type="radio" id="partyChoice2" name="enquiryChoice" value="Plated Style"><p>Plated Style</p></label>
                                    <label><input type="radio" id="partyChoice3" name="enquiryChoice" value="Hybrid Style"><p>Hybrid Style</p></label>
                                </div>
                            </div>
                             <span style='color:var(--col-secondary);' id="enquiryChoiceErr"></span>
                        
                            <div class="form-input">
                                <label for="enquiryEventDate">Event Date <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input type="text" class="input dob flatpickr-input" name="enquiryEventDate" id="enquiryEventDate" placeholder="yyyy-mm-dd" onchange="enquiryEventDateErrHide()">
                                </div>
                                 <span style='color:var(--col-secondary);' id="enquiryEventDateErr"></span>
                            </div>
                            <div class="form-input">
                                <label for="enquiryPostalCode">Postal Code <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box select">
                                    <select type="text" class="input form-field postalcodeSearch" id="enquiryPostalCode" name="enquiryPostalCode" onchange="enquiryPostalCodeErrHide()">
                                        <option value="" data-group="SHOW">Select</option>
                                        <?php $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1");
                                        while($postalcodeRow   = mysqli_fetch_array($postalcodeSql)) {
                                            $postalcodeIDVal   = $postalcodeRow['postalcodeID'];
                                            $postalcodeNameVal = $postalcodeRow['postalcodeName'];
                                            $postalcodeArea = $postalcodeRow['postalcodeArea'];
                                            $pccityID = $postalcodeRow['cityID']; ?>
                                        <option data-group='<?php echo $pccityID; ?>' value="<?php echo $postalcodeNameVal; ?>"><?php echo $postalcodeNameVal; ?></option>
                                      <?php } ?>
                                    </select>
                                </div>
                                 <span style='color:var(--col-secondary);' id="enquiryPostalCodeErr"></span>
                            </div>
                            <div class="form-input">
                                <label for="enquiryGuests">Number of Guests <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input class="input" type="number" name="enquiryGuests" id="enquiryGuests" onkeyup="enquiryGuestsErrHide()">
                                </div>
                                 <span style='color:var(--col-secondary);' id="enquiryGuestsErr"></span>
                            </div>
                            <div class="form-input">
                                <label for="enquiryBudget">Budget <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input class="input" type="number" name="enquiryBudget" id="enquiryBudget" onkeyup="enquiryBudgetErrHide()">
                                </div>
                                 <span style='color:var(--col-secondary);' id="enquiryBudgetErr"></span>
                            </div>
                            <div class="form-input">
                                <label for="enquiryDetails">Short Description of your Requirement <sup style="top: -1.25em;">*</sup></label>
                                <textarea class="form-control" style="border: var(--2px) solid var(--col-border); border-radius: var(--6px);" name="enquiryDetails" id="enquiryDetails" rows="3" onkeyup="enquiryDetailsErrHide()"></textarea>
                                  <span style='color:var(--col-secondary);' id="enquiryDetailsErr"></span>
                            </div>
                            <div class="form-input">
                                  <div class="single-input">
                                         <div class="g-recaptcha" id="g-recaptcha" data-sitekey="<?php echo SITE_KEY; ?>">
                                         </div>
                                     </div>
                                  <span style='color:var(--col-secondary);' id="errMsg"></span>
                            </div>

                            <div class="form-input">
                                <button type="submit" id="submit" name="submit" class="btn btn-dark btn-lg">Submit</button>
                            </div>
                        </form>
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
    <script src='https://www.google.com/recaptcha/api.js'></script>
    
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
    // Calculate today's date and the date 8 months from today
    const today = new Date();
    const eightMonthsLater = new Date();
    eightMonthsLater.setMonth(eightMonthsLater.getMonth() + 8);

    // Format dates to Y-m-d
    function formatDate(date) {
        return date.toISOString().split('T')[0]; // "YYYY-MM-DD"
    }

    $("#enquiryEventDate").flatpickr({
        dateFormat: "Y-m-d",
        enable: [
            {
                from: formatDate(today),
                to: formatDate(eightMonthsLater)
            }
        ],
        allowInput: true
    });

    $(document).ready(function() {
        $('.postalcodeSearch').select2();
    });
</script>

<script>
function changeChoice(value) {
  const mpDiv = document.getElementById('mpDiv');
  const pmDiv = document.getElementById('pmDiv');

  if (value === "Meal Prep") {
    mpDiv.style.display = 'block';
    pmDiv.style.display = 'none';
    clearEnquiryChoice(); // clear previous choice
  } else if (value === "Party Menu") {
    pmDiv.style.display = 'block';
    mpDiv.style.display = 'none';
    clearEnquiryChoice(); // clear previous choice
  }
}

function clearEnquiryChoice() {
  const choices = document.getElementsByName('enquiryChoice');
  for (let i = 0; i < choices.length; i++) {
    choices[i].checked = false;
  }
}
</script>



<script type="text/javascript">
    function enquiryFullnameErrHide() {
        document.getElementById("enquiryFullnameErr").innerHTML = "";
    }

    function enquiryEmailErrHide() {
        document.getElementById("enquiryEmailErr").innerHTML = "";
    }

    function enquiryPhoneErrHide() {
        document.getElementById("enquiryPhoneErr").innerHTML = "";
    }

    function enquiryEventDateErrHide() {
        document.getElementById("enquiryEventDateErr").innerHTML = "";
    }

    function enquiryPostalCodeErrHide() {
        document.getElementById("enquiryPostalCodeErr").innerHTML = "";
    }

    function enquiryGuestsErrHide() {
        document.getElementById("enquiryGuestsErr").innerHTML = "";
    }

    function enquiryBudgetErrHide() {
        document.getElementById("enquiryBudgetErr").innerHTML = "";
    }

    function enquiryDetailsErrHide() {
        document.getElementById("enquiryDetailsErr").innerHTML = "";
    }
</script>


<script type="text/javascript">
  function validation() {
    const enquiryFullname   = document.getElementById('enquiryFullname').value.trim();
    const enquiryEmail      = document.getElementById('enquiryEmail').value.trim();
    const enquiryPhone      = document.getElementById('enquiryPhone').value.trim();
    const enquiryEventDate  = document.getElementById('enquiryEventDate').value.trim();
    const enquiryPostalCode = document.getElementById('enquiryPostalCode').value.trim();
    const enquiryGuests     = document.getElementById('enquiryGuests').value.trim();
    const enquiryBudget     = document.getElementById('enquiryBudget').value.trim();
    const enquiryDetails    = document.getElementById('enquiryDetails').value.trim();

    const nameRegex  = /<script\b[^>]*>([\s\S]*?)<\/script\b[^>]*>/gm;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phoneRegex = /^[0-9]{10}$/;

    if (enquiryFullname === "") {
      document.getElementById("enquiryFullnameErr").innerHTML = "Please enter your full name.";
      document.getElementById("enquiryFullname").focus();
      return false;
    }
    if(nameRegex.test(enquiryFullname)) {
        document.getElementById("enquiryFullnameErr").innerHTML = "Please enter valid full name.";
        document.getElementById("enquiryFullname").focus();
        return false;
    } 

    if (!emailRegex.test(enquiryEmail)) {
      document.getElementById("enquiryEmailErr").innerHTML = "Please enter a valid email.";
      document.getElementById("enquiryEmail").focus();
      return false;
    }

    if (!phoneRegex.test(enquiryPhone)) {
      document.getElementById("enquiryPhoneErr").innerHTML = "Phone number must be exactly 10 digits.";
      document.getElementById("enquiryPhone").focus();
      return false;
    }

    //  Event Type start
    // const selected = document.querySelector('#enquiryType input:checked');
    // if (!selected) {
    //     document.getElementById("enquiryTypeErr").innerHTML = "Please select an event type.";
    //     return false;
    // }
    // const selectedEventType = selected.value;

    // const choiceSelected = document.querySelector('input[name="enquiryChoice"]:checked');
    //     if (!choiceSelected) {
    //         if (selectedEventType === "Meal Prep") {
    //             document.getElementById("enquiryChoiceErr").innerHTML = "Please select a Meal Prep choice.";
    //         } else if (selectedEventType === "Party") {
    //             document.getElementById("enquiryChoiceErr").innerHTML = "Please select a Party Menu choice.";
    //         } 
    //         return false;
    //     }
    // event type ends


    if (enquiryEventDate === "") {
      document.getElementById("enquiryEventDateErr").innerHTML = "Please select an event date.";
      document.getElementById("enquiryEventDate").focus();
      return false;
    }

    const selectedDate = new Date(enquiryEventDate);
    const today = new Date();
    today.setHours(0, 0, 0, 0); // ignore time

    if (selectedDate < today) {
      document.getElementById("enquiryEventDateErr").innerHTML = "Event date cannot be in the past.";
      document.getElementById("enquiryEventDate").focus();
      return false;
    }

    if (enquiryPostalCode === "") {
      document.getElementById("enquiryPostalCodeErr").innerHTML = "Please select a postal code.";
      document.getElementById("enquiryPostalCode").focus();
      return false;
    }

    if (enquiryGuests === "" || isNaN(enquiryGuests) || Number(enquiryGuests) > 200) {
      document.getElementById("enquiryGuestsErr").innerHTML = "Guests must be a number less than 200.";
      document.getElementById("enquiryGuests").focus();
      return false;
    }

    if (enquiryBudget === "" || isNaN(enquiryBudget) || Number(enquiryBudget) >= 10000) {
      document.getElementById("enquiryBudgetErr").innerHTML = "Budget must be less than $10,000.";
      document.getElementById("enquiryBudget").focus();
      return false;
    }


    if (enquiryDetails === "") {
      document.getElementById("enquiryDetailsErr").innerHTML = "Please provide additional details.";
      document.getElementById("enquiryDetails").focus();
      return false;
    }
    var googleResponse = document.getElementById('g-recaptcha-response').value;
    if (!googleResponse || googleResponse == '' || empty(googleResponse)) {
        document.getElementById('errMsg').innerHTML = 'Please Check Captcha...!';
        return false;
    } else if (googleResponse != '' || !empty(googleResponse)) {
        document.getElementById('errMsg').innerHTML = '';
    }

    return true; // All validations passed
  }
</script>

    
   
    <!-- Chat -->
    <?php include('include-chat.php'); ?>
    <!---->
</body>
</html>