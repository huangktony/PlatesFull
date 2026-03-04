<?php 
include('include-config.php');
$pageTitle = 'Chef Dashboard - Generate Payment Link';

  if(isset($_GET['type'])) {
    $paymentFor = $_GET['type'];
    $chefID       = $_SESSION['pfd-details']['userID'];
    if($paymentFor == 'booking') {
        $reqUniqueID  = $_GET['brequid'];
        $bookingSql   = $mysqli->query("SELECT * FROM booking_request WHERE reqFlag=1 AND reqUniqueID LIKE '$reqUniqueID' AND chefID='$chefID'");
    }
    if($paymentFor == 'order') {
        $ouid  = $_GET['ouid'];
        $bookingSql   = $mysqli->query("SELECT * FROM booking_orders WHERE reqFlag=1 AND orderUniqueID LIKE '$ouid' AND chefID='$chefID'");
    }
        $bookingCount = mysqli_num_rows($bookingSql);
        if($bookingCount == 0 && $paymentFor == 'booking') {
             header("location:cg-manage-bookings.php?msg=noedit"); exit;
        }
        if($bookingCount == 0 && $paymentFor == 'order') {
             header("location:cg-manage-orders.php?msg=noedit"); exit;
        }
        if($bookingCount == 1) {
             $bookingRow        = mysqli_fetch_array($bookingSql);
             $reqID             = $bookingRow['reqID']; 
             $reqUniqueID       = $bookingRow['reqUniqueID'];
             $customerID        = $bookingRow['customerID'];
             $customerSql       = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
             $customerRow       = mysqli_fetch_array($customerSql);
             $customerUsername  = $customerRow['customerUsername'];
             $customerFirstName = $customerRow['customerFirstName'];
             $customerLastName  = $customerRow['customerLastName'];
             $chefID            = $bookingRow['chefID'];
             $reqEventDates     = $bookingRow['reqEventDates'];
             $reqEventDatesArr  = explode(",",$reqEventDates); 
             $reqEventEstActual = $bookingRow['reqEventEstActual'];
        }
    }

    if(isset($_POST['gplSubmit'])) {

          $reqID         = $_POST['reqID'];
          $reqUniqueID   = $_POST['reqUniqueID'];
          $chefID        = $_POST['chefID'];
          $customerID    = $_POST['customerID'];
            $actualOrderID  =  0;
            $paymentFor = $_POST['paymentFor'];
            if($paymentFor == 'order') {
                $actualOrderID  = $_POST['orderID'];
                $actualOrderUniqueID  = $_POST['orderUniqueID'];
            }

          $paymentAmount = $_POST['paymentAmount'];
          $paymentAmount = number_format((float)$paymentAmount, 2, '.', ''); 
          $chefNotes     = $_POST['chefNotes'];
          $chefNotes     = str_replace('"','\"',$chefNotes);
          $chefNotes     = str_replace("'","\'",$chefNotes);

          $uniqueCode  = substr(str_shuffle('0123456789abcdefghijklmnopqrstuvwxyz'),1,50);
          $createdDate   = date("Y-m-d H:i:s");

          $chefAmount             = $paymentAmount;
          $conveniencefeesPercent = 3;
          $conveniencefeesAmount  = ($conveniencefeesPercent / 100) * $paymentAmount;
          $paymentAmount          = $chefAmount+$conveniencefeesAmount;

          $orderType = ucfirst($paymentFor);

          $splitID = 0; $splitName = $splitEmail = '';

           $splitSql  = $mysqli->query("SELECT * FROM split_payment WHERE splitFlag=1 AND bookingUniqueID LIKE '$reqUniqueID'");
           $splitCount = mysqli_num_rows($splitSql); 

        if($splitCount == 0 || ($splitCount > 0 && $paymentFor == 'order') ) { //if($splitCount == 0) start

              $payInsert = $mysqli->query("INSERT INTO stripe_transaction (transactionRefID, transactionDate, paymentFor, actualOrderID, actualOrderUniqueID, orderID, orderUniqueID, chefID, customerID, splitID, splitName, splitEmail,SplitGuestCount, chefAmountNoSplit, chefAmountPerPerson, chefAmount, conveniencefeesPercent, conveniencefeesAmount, paymentAmount, chefNotes, stripeCustomerID, orderType, transactionType, transactionLast4Digit, transactionSubtotal, transactionDiscount, transactionAmount, transactionAmountConvFee, transactionAmountChefFee, transactionAmountTaxTotal, transactionAmountTaxPercent, transactionCurrency, transactionPaymentStatus, transactionAddress, transactionCity, transactionPincode, transactionTaxRefID, rawRequest, rawResponse, rawResponseIntent, rawResponseCharge, uniqueCode, transactionCreatedDate, transactionModifiedDate, transactionStatus, transactionFlag) VALUES ('', '0000-00-00', '$paymentFor' , '$actualOrderID' , '$actualOrderUniqueID' , '$reqID', '$reqUniqueID', '$chefID', '$customerID', '$splitID', '$splitName', '$splitEmail', '1', '$chefAmount',  '$chefAmount', '$chefAmount' , '$conveniencefeesPercent', '$conveniencefeesAmount' , '$paymentAmount' ,'$chefNotes', '', '$orderType', '', '', '0', '0', '0', '0', '0', '0', '0' , '', 'Pending', '', '', '', '', '', '', '', '', '$uniqueCode', '$createdDate', '$createdDate', '1', '1')");
            $stripTransactionID =  $mysqli->insert_id;

              $userID          = $_SESSION['pfd-details']['userID'];
            $track = $mysqli->query("INSERT INTO track_payment (trackpayBy, trackpayFor, trackpayBKORUniqueID, trackpayStripeID, trackpayAmount, trackpayAction, trackpayAddedBy, trackpayCreatedDate, trackpayFlag) VALUES ('Chef', '$orderType', '$reqUniqueID' ,'$stripTransactionID', '$chefAmount', 'Created' , '$userID', '$createdDate', '1')");


            if($payInsert == true) {

                $customerSql      = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
                $customerRow      = mysqli_fetch_array($customerSql);
                $customerUsername = $customerRow['customerUsername'];
                $customerFullName = $customerRow['customerFirstName'].' '.$customerRow['customerLastName'];
                $payment_link = '<a href="'.$pgl_payment_link.'?stid='.$stripTransactionID.'&brequid='.$reqUniqueID.'&uc='.$uniqueCode.'">Click here to make payment</a>';
                include('mc-payment-request.php');

              if($paymentFor == 'booking') { header("location:cg-booking-details.php?brequid=$reqUniqueID&msg=paysent"); exit; }
              if($paymentFor == 'order') { header("location:cg-manage-orders.php?ouid=$actualOrderUniqueID&msg=paysent"); exit; }
            }
            if($payInsert == false) {
                 if($paymentFor == 'booking') { header("location:cg-booking-details.php?brequid=$reqUniqueID&msg=failed"); exit; }
                  if($paymentFor == 'order') { header("location:cg-manage-orders.php?ouid=$actualOrderUniqueID&msg=failed"); exit; }
            }

         } //if($splitCount == 0) ends


        if($splitCount > 0 && $paymentFor == 'booking') { //if($splitCount > 0) start

            require_once('../mailchimp/vendor/autoload.php');
                  function run1($splitName,$splitEmail,$chefAmount,$payment_link) {
                        try {
                            $mailchimp = new MailchimpTransactional\ApiClient();
                            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
                            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
                            $response = $mailchimp->messages->sendTemplate([
                                            "template_name" => "payment-request-for-friends",
                                            "template_content" => [
                                                ["name" => "FNAME", "content" => $splitName],
                                                ["name" => "Booking_Number", "content" => BOOKING_NUMBER],
                                                ["name" => "FRNDNAME", "content" => FRNDNAME],
                                                ["name" => "CHEFNAME", "content" => CHEFNAME],
                                                ["name" => "TOTAMT", "content" => TOTAMT],
                                                ["name" => "SPLTAMT", "content" => $chefAmount],
                                                ["name" => "LOCNAME", "content" => LOCNAME],
                                                ["name" => "EVNTDATE", "content" => EVNTDATE],
                                                ["name" => "MENDTLS", "content" => MENDTLS],
                                                ["name" => "PaymentLink", "content" => $payment_link],
                                            ],
                                            "message" => [
                                                "subject" => "Payment Request for Friends",
                                                "from_email" => MCFROMID,
                                                "to" => [
                                                    [
                                                        "email" => $splitEmail,
                                                        "type" => "to"
                                                    ]
                                                ],
                                                "merge_vars" => [
                                                    [
                                                        "rcpt" => $splitEmail,
                                                        "vars" => [
                                                            [
                                                                "name" => "subject",
                                                                "content" => "Payment Request for Friends"
                                                            ],
                                                            ["name" => "FNAME", "content" => $splitName],
                                                            ["name" => "Booking_Number", "content" => BOOKING_NUMBER],
                                                            ["name" => "FRNDNAME", "content" => FRNDNAME],
                                                            ["name" => "CHEFNAME", "content" => CHEFNAME],
                                                            ["name" => "TOTAMT", "content" => TOTAMT],
                                                            ["name" => "SPLTAMT", "content" => $chefAmount],
                                                            ["name" => "LOCNAME", "content" => LOCNAME],
                                                            ["name" => "EVNTDATE", "content" => EVNTDATE],
                                                            ["name" => "MENDTLS", "content" => MENDTLS],
                                                            ["name" => "PaymentLink", "content" => $payment_link]
                                                        ]
                                                    ]
                                                ],
                                            ],
                                        ]);
                           //echo "<pre>"; print_r($response); 
                        }
                        catch (Error $e) {
                           // echo 'Error: ', $e->getMessage(), "\n"; 
                        }
                    }

            $totalGuestCount = 0;
            $splitGCSql  = $mysqli->query("SELECT * FROM split_payment WHERE splitFlag=1 AND bookingUniqueID LIKE '$reqUniqueID'");
            while($splitGCRow = mysqli_fetch_array($splitGCSql)){
                $totalGuestCount += $splitGCRow['splitGuestCount'];
            }


             while($splitRow = mysqli_fetch_array($splitSql)) {
                  $splitID    = $splitRow['splitID'];
                  $splitName  = $splitRow['splitName'];
                  $splitEmail = $splitRow['splitEmail'];
                  $splitGuestCount = $splitRow['splitGuestCount'];

                   $paymentAmount = $_POST['paymentAmount'];
                   $chefAmountNoSplit = $_POST['paymentAmount'];
                   $paymentAmountByChef = number_format((float)$paymentAmount, 2, '.', ''); 

                 

                  $uniqueCode             = substr(str_shuffle('0123456789abcdefghijklmnopqrstuvwxyz'),1,50);
                  $splitPerShare          = number_format($paymentAmountByChef/$totalGuestCount ,2);

                  $chefAmount             = number_format($splitPerShare*$splitGuestCount ,2);
                  $conveniencefeesPercent = 3;
                  $conveniencefeesAmount  = ($conveniencefeesPercent / 100) * $chefAmount;
                  $paymentAmount          = $chefAmount+$conveniencefeesAmount;


              $payInsert = $mysqli->query("INSERT INTO stripe_transaction (transactionRefID, transactionDate, paymentFor, actualOrderID, actualOrderUniqueID, orderID, orderUniqueID, chefID, customerID, splitID, splitName, splitEmail, SplitGuestCount, chefAmountNoSplit, chefAmountPerPerson, chefAmount, conveniencefeesPercent, conveniencefeesAmount, paymentAmount, chefNotes, stripeCustomerID, orderType, transactionType, transactionLast4Digit, transactionSubtotal, transactionDiscount, transactionAmount, transactionAmountConvFee, transactionAmountChefFee, transactionAmountTaxTotal, transactionAmountTaxPercent, transactionCurrency, transactionPaymentStatus, transactionAddress, transactionCity, transactionPincode, transactionTaxRefID, rawRequest, rawResponse, rawResponseIntent, rawResponseCharge, uniqueCode, transactionCreatedDate, transactionModifiedDate, transactionStatus, transactionFlag) VALUES ('', '0000-00-00', '$paymentFor' , '$actualOrderID' , '$actualOrderUniqueID' , '$reqID', '$reqUniqueID', '$chefID', '$customerID', '$splitID', '$splitName', '$splitEmail', '$splitGuestCount', '$paymentAmountByChef', '$splitPerShare' , '$chefAmount' , '$conveniencefeesPercent', '$conveniencefeesAmount' , '$paymentAmount' ,'$chefNotes', '', '$orderType', '', '', '0', '0', '0', '0', '0', '0', '0' , '', 'Pending', '', '', '', '', '', '', '', '', '$uniqueCode', '$createdDate', '$createdDate', '1', '1')");
            $stripTransactionID =  $mysqli->insert_id;

            $updateSplit = $mysqli->query("UPDATE split_payment SET bookingChefAmount='$paymentAmountByChef', splitPerShare='$splitPerShare', splitAmount='$chefAmount', stripeID='$stripTransactionID' WHERE splitID='$splitID'");

           $bookingSql        = $mysqli->query("SELECT * FROM booking_request WHERE reqUniqueID LIKE '$reqUniqueID' ");
           $bookingRow        = mysqli_fetch_array($bookingSql);

           $customerID        = $bookingRow['customerID'];
           $customerSql       = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
           $customerRow       = mysqli_fetch_array($customerSql);
           $customerUsername  = $customerRow['customerUsername'];
           $customerFirstName = $customerRow['customerFirstName'];
           $customerLastName  = $customerRow['customerLastName'];
           $customerFullName  = $customerFirstName.' '.$customerLastName;

           $chefID            = $bookingRow['chefID'];
           $chefSql           = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
           $chefRow           = mysqli_fetch_array($chefSql);
           $chefLastName      = $chefRow['chefLastName'];

           $reqEventLocation  = $bookingRow['reqEventLocation'];
           $pincodeSql        = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$reqEventLocation'");
           $pincodeRow        = mysqli_fetch_array($pincodeSql); 
           $pincodeName       = $pincodeRow['postalcodeName'];

         $reqEventTimeShow = '';
         $reqEventDates    = $bookingRow['reqEventDates'];
         $reqEventDates    = date_create($reqEventDates); 
         $reqEventDates    = date_format($reqEventDates, 'd-M-Y');

         $reqEventType     = $bookingRow['reqEventType'];
        if($reqEventType != 'Individual Menu') { 
            $reqEventTime           = $bookingRow['reqEventTime'];
            $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$reqEventTime'");
            $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
            $reqEventTimeShow       = $reqEventDates.' - '.substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4); 
        }
        if($reqEventType == 'Individual Menu') { 
            $reqEventTimeArr = json_decode($bookingRow['reqEventTime'], TRUE);
            foreach($reqEventTimeArr as $reqEventTimeK=>$reqEventTimeV){
                $timeExp = explode(",", $reqEventTimeV);
                $reqEventTimeShowArr = array();
                foreach($timeExp as $timeExpVal) {
                    $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$timeExpVal'");
                    $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
                    $reqEventTimeShowArr[]       = substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4); 
                } 
                $slotDateValDay  = strtotime($reqEventTimeK);
                $slotDateValDay  = date('l', $slotDateValDay);
                 $reqEventTimeShow .= $reqEventTimeK.' : '.implode(', ',$reqEventTimeShowArr).'<br>'; 
            }
        }

        $menuPreferenceArr = $setmenuArr = array(); $menuPreference = '';
         $reqEventMenuDetails = $bookingRow['reqEventMenuDetails']; 
        if($reqEventType == 'Cooking Class') { 
            $menuPreference = 'Cooking Class <br>'.$reqEventMenuDetails; 
        }
        if($reqEventType == 'Individual Menu') { 
            $reqEventMenuDetailsArr = json_decode($reqEventMenuDetails, TRUE);
            $setmenuArr             = $reqEventMenuDetailsArr['setmenu'];
            foreach($setmenuArr as $setmenuArrVal){
                $menuPreferenceArr[] = $setmenuArrVal['dishname'].' ('.$setmenuArrVal['qty'].')';
                $idishIDArr[] = $setmenuArrVal['idishid'];
            }
            $menuPreference =  'Individual Menu <br>'.implode(',<br>',$menuPreferenceArr);

        } 
        if($reqEventType == 'Party Menu') { 
             $reqEventMenuDetailsArr = json_decode($reqEventMenuDetails, TRUE);
             $menuPreference         = $reqEventMenuDetailsArr['menudetails'];
        }
         if($reqEventType != 'Cooking Class' && $reqEventType != 'Individual Menu' && $reqEventType != 'Party Menu') {
            $menuPreference  = $reqEventType;
        }

          $reqEventLocation     = $bookingRow['reqEventLocation'];
          $pincodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$reqEventLocation' AND postalcodeFlag=1");
          $pincodeRow           = mysqli_fetch_array($pincodeSql); 
          $pincodeName          = $pincodeRow['postalcodeName'];
          $postalcodeArea       = $pincodeRow['postalcodeArea'];

          $reqEventAddressline1 = trim($bookingRow['reqEventAddressline1']);
          $reqEventAddressline2 = trim($bookingRow['reqEventAddressline2']);
          $reqEventCityName     = trim($bookingRow['reqEventCityName']);
          $reqEventState        = trim($bookingRow['reqEventState']);
          $eventstateSql        = $mysqli->query("SELECT * FROM sm_state WHERE stateID=$reqEventState");
          $eventstateRow        = mysqli_fetch_array($eventstateSql);
          $eventstateNameVal    = $eventstateRow['stateName'];
          $reqEventAddress      = '';
          $reqEventAddress      .= $reqEventAddressline1.'<br>';
          $reqEventAddress      .= $reqEventAddressline2.'<br>';
          $reqEventAddress      .= $reqEventCityName.' - '.$pincodeName.'<br>';
          $reqEventAddress      .= $eventstateNameVal;


         $payment_link = '<a href="'.$pgl_payment_link.'?stid='.$stripTransactionID.'&brequid='.$reqUniqueID.'&uc='.$uniqueCode.'">Click here to make payment</a>';
        
        define('BOOKING_NUMBER', $reqUniqueID);

        define('FRNDNAME', $customerFullName);
        define('CHEFNAME', $chefLastName);
        define('TOTAMT', $paymentAmountByChef);
        // define('SPLTAMT', $chefAmount);

        define('LOCNAME', $reqEventAddress);
        define('EVNTDATE', $reqEventTimeShow);
        define('MENDTLS', $menuPreference);
         run1($splitName,$splitEmail,$chefAmount,$payment_link);
          
          //  include('mc-payment-request-for-friends.php');
            }

             $userID          = $_SESSION['pfd-details']['userID'];
            $track = $mysqli->query("INSERT INTO track_payment (trackpayBy, trackpayFor, trackpayBKORUniqueID, trackpayStripeID, trackpayAmount, trackpayAction, trackpayAddedBy, trackpayCreatedDate, trackpayFlag) VALUES ('Chef', '$orderType', '$reqUniqueID' ,'$stripTransactionID', '$paymentAmountByChef', 'Created' , '$userID', '$createdDate', '1')");
            

            if($payInsert == true) {
              if($paymentFor == 'booking') { header("location:cg-booking-details.php?brequid=$reqUniqueID&msg=paysent"); exit; }
              if($paymentFor == 'order') { header("location:cg-manage-orders.php?ouid=$actualOrderUniqueID&msg=paysent"); exit; }
            }
            if($payInsert == false) {
                if($paymentFor == 'booking') { header("location:cg-booking-details.php?brequid=$reqUniqueID&msg=failed"); exit; }
                if($paymentFor == 'order') { header("location:cg-manage-orders.php?ouid=$actualOrderUniqueID&msg=failed"); exit; }
            }

         } //if($splitCount == 1) ends



  




    }
?>
<!doctype html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact layout-menu-collapsed" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template">

<?php include('include-header.php'); ?>

<body>
    
    <!-- Chef Dashboard -->
    <section class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            <!-- Sidebar Menu -->
            <?php include('include-cg-sidebar.php'); ?>
            <!---->

            <!-- Main Layout -->
            <main class="layout-page">

                <!-- Navbar -->
                <?php include('include-cg-navbar.php'); ?>
                <!---->

                <!-- Chef Profile --> 
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="card mb-4 p-4">
                                   <div class="card-header">
                                    <h3 class="fw-semibold mb-4">Generate Payment Link</h3>
                                    <?php if($paymentFor == 'booking') { ?>
                                        <p>Booking ID: <?php echo $reqUniqueID; ?></p>
                                        <p>Customer Name: <?php echo $customerFirstName; ?> <?php echo $customerLastName; ?></p>
                                        <p>Event Date: <?php foreach($reqEventDatesArr as $reqEventDatesArrVal) { echo $reqEventDatesArrVal.'<br>'; } ?></p>
                                    <?php } ?>

                                    <?php if($paymentFor == 'order') { ?>
                                        <p>Order ID: <?php echo $bookingRow['orderUniqueID']; ?></p>
                                        <p>Customer Name: <?php echo $customerFirstName; ?> <?php echo $customerLastName; ?></p>
                                        <p>Event Date: <?php echo $bookingRow['reqEventDates']; ?></p>
                                    <?php } ?>

                                    </div>
                                    <div class="card-body">
                                        <form id="gplform" name="gplform" action="cg-generate-payment-link.php" method="POST">
                                            <input type="hidden" id="reqID" name="reqID" value="<?php echo $reqID; ?>">
                                            <input type="hidden" id="reqUniqueID" name="reqUniqueID" value="<?php echo $reqUniqueID; ?>">
                                            <input type="hidden" id="chefID" name="chefID" value="<?php echo $chefID; ?>">
                                            <input type="hidden" id="customerID" name="customerID" value="<?php echo $customerID; ?>">

                                            <input type="hidden" id="paymentFor" name="paymentFor" value="<?php echo $paymentFor; ?>">
                                            <?php if($paymentFor == 'order') { ?>
                                            <input type="hidden" id="orderID" name="orderID" value="<?php echo $bookingRow['orderID']; ?>">
                                            <input type="hidden" id="orderUniqueID" name="orderUniqueID" value="<?php echo $bookingRow['orderUniqueID']; ?>">
                                            <?php } ?>

                                            <div class="row mb-3">
                                                <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Amount to Pay (in $)</label> 
                                                        <input type="number" class="form-control" id="paymentAmount" name="paymentAmount" placeholder="Ex: 123.50" required>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Notes to Customer</label>
                                                        <textarea type="text" class="form-control" rows="5" id="chefNotes" name="chefNotes"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-2 d-flex justify-content-end">
                                                <button class="btn btn-label-secondary me-2" onclick="history.back()">Cancel</button>
                                                <button type="submit" id="gplSubmit" name="gplSubmit" onclick="return confirm('Are you sure you want to generate payment link?');" class="btn btn-primary">Send Link</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!---->

                <!-- Footer -->
                <?php include('include-footer.php'); ?>
                <!---->

            </main>
        </div>
        <!---->

    </section>
    <!---->

    <?php include('include-scripts.php'); ?>
                   
    <!-- Page JS -->
    <script src="../js/dashboard.js"></script>
    <!---->

</body>
</html>