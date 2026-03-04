<?php
include('include-config.php');
  
if(!$_SESSION['pf-customerDetails']) { 
      header("Location: ".$pgl_user_login."/logintocontinue"); exit;  
}

$bookingTab1 = ' show active'; $ordersTab1 = ''; $profileTab1 = '';
$bookingTab2 = ' active show'; $ordersTab2 = ''; $profileTab2 = '';

if(isset($_GET['msg']) && ($_GET['msg'] == 'profilesuccess' || $_GET['msg'] == 'profilefailed' || $_GET['msg'] == 'profile')) { 
$bookingTab1 = ''; $ordersTab1 = ''; $transactionsTab1 = ''; $profileTab1 = ' show active';
$bookingTab2 = ''; $ordersTab2 = ''; $transactionsTab2 = ''; $profileTab2 = ' active show';
}

if(isset($_GET['msg']) && ($_GET['msg'] == 'noorder') || ($_GET['msg'] == 'cancelordersuccess')) {  
$bookingTab1 = ''; $ordersTab1 = ' show active'; $transactionsTab1 = ''; $profileTab1 = '';
$bookingTab2 = ''; $ordersTab2 = ' active show'; $transactionsTab2 = ''; $profileTab2 = '';
}
 
if(!isset($_SESSION['pf-customerDetails']['customerID'])) {
    header("Location: ".$pgl_user_login."/logintocontinue"); exit; 
}
 

if(isset($_POST['profilesubmit'])) {
    $customerID           = $_SESSION['pf-customerDetails']['customerID'];
     $customerUniqueID           = $_SESSION['pf-customerDetails']['customerUniqueID'];
    $customerFirstName    = $_POST['customerFirstName'];
    $customerLastName     = $_POST['customerLastName'];
    $customerPhone        = $_POST['customerPhone'];

    $customerAddressline1 = trim($_POST['customerAddressline1']);
        $customerAddressline1 = str_replace('"','\"',$customerAddressline1);
        $customerAddressline1 = str_replace("'","\'",$customerAddressline1);

        $customerAddressline2 = trim($_POST['customerAddressline2']);
        $customerAddressline2 = str_replace('"','\"',$customerAddressline2);
        $customerAddressline2 = str_replace("'","\'",$customerAddressline2);

        $customerCityID     = trim($_REQUEST['customerCityID']);

        $citySql       =  $mysqli->query("SELECT * FROM sm_city WHERE cityID=$customerCityID");
        $cityRow       = mysqli_fetch_array($citySql);
        $cityNameVal   = $cityRow['cityName'];

        $customerCityName     = $cityNameVal; //trim($_POST['customerCityName']);
        // $customerCityName     = str_replace('"','\"',$customerCityName);
        // $customerCityName     = str_replace("'","\'",$customerCityName);

        $customerState        = trim($_POST['customerState']);

    $customerPincode      = $_POST['customerPincode']; //pincode
    $customerCountry      = $_POST['customerCountry'];
    $customerPassword     = trim($_POST['customerPassword']);
    $customerPasswordHash = password_hash($customerPassword, PASSWORD_DEFAULT); 

        $customerDocumentsFolder    = 'customer-documents/'; //$urlCustomerDocumentsLink.'/';
        if(isset($_FILES["customerIDProof"]["name"]) && $_FILES["customerIDProof"]["name"] != "") {
         $customerIDProofImageEpx = explode(".", $_FILES["customerIDProof"]["name"]);
         $customerProofImage = 'customerproof-'.$customerUniqueID.'-'.rand('1000','9999').'.'.end($customerIDProofImageEpx);
         move_uploaded_file($_FILES["customerIDProof"]["tmp_name"], $customerDocumentsFolder.$customerProofImage);
        }
        if(!isset($_FILES["customerIDProof"]["name"]) || $_FILES["customerIDProof"]["name"] == "") {
            $customerProofImage = $_POST['customerIDProof1'];
        }

    $customerSql = $mysqli->query("UPDATE ppl_customer SET customerFirstName='$customerFirstName', customerLastName='$customerLastName', customerPhone='$customerPhone', customerAddressline1='$customerAddressline1', customerAddressline2='$customerAddressline2', customerCityID='$customerCityID', customerCityName='$customerCityName', customerState='$customerState', customerPincode='$customerPincode', customerCountry='$customerCountry', customerProofImage='$customerProofImage' WHERE customerID=$customerID"); 

    if($customerPassword != "") {
         $customerSqlPassword = $mysqli->query("UPDATE ppl_customer SET  customerPassword='$customerPassword', customerPasswordHash='$customerPasswordHash' WHERE customerID=$customerID"); 
    }
   
      if($customerSql == true) {
        $customerSql                    = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID=$customerID");
        $customerRow                    = mysqli_fetch_array($customerSql);
        $_SESSION['pf-customerDetails'] = $customerRow;
        header("Location: ".$pgl_myaccount."/profilesuccess"); exit;
      }
      if($customerSql == false) {
           header("Location: ".$pgl_myaccount."/profilefailed"); exit;
      }
}

if(isset($_GET['brequid']) && isset($_GET['msg']) && ($_GET['msg'] == 'cancelorder')) {
     $brequid = $_GET['brequid'];
     $delete  = $mysqli->query("UPDATE booking_orders SET bookingStatus='Cancelled' WHERE orderUniqueID LIKE '$brequid'");
     $date    = date('Y-m-d h:i:s');
     $track   = $mysqli->query(" INSERT INTO booking_order_status_track (statusupdateBookingID, statusupdateStatus, statusupdateBy, statusupdateDate) VALUES ('$brequid', 'Cancelled', 'Customer', '$date')");
     $reqUniqueID = $brequid;

            $bookingSql       = $mysqli->query("SELECT * FROM booking_orders WHERE orderUniqueID LIKE '$brequid'");
            $bookingRow       = mysqli_fetch_array($bookingSql);
            $customerID       = $bookingRow['customerID'];
            $customerSql      = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
            $customerRow      = mysqli_fetch_array($customerSql);
            $customerUsername = $customerRow['customerUsername'];
            $customerFullName = $customerRow['customerFirstName'].' '.$customerRow['customerLastName'];
            $chefID           = $bookingRow['chefID'];
            $chefSql          = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
            $chefRow          = mysqli_fetch_array($chefSql);
            $chefUsername     = $chefRow['chefUsername'];
            $chefFirstName    = $chefRow['chefFirstName'];

      include('mc-booking-cancellation-booking-number.php');
      include('mc-booking-cancellation-to-chef-booking-number.php'); //booking-cancellation-by-chef-booking-number-1
      include('mc-booking-cancellation-to-pf-booking-number.php');
     header("Location: ".$pgl_myaccount."/cancelordersuccess"); exit;
}

if(isset($_GET['brequid']) && isset($_GET['msg']) && ($_GET['msg'] == 'cancel')) {
     $brequid = $_GET['brequid'];
     $delete  = $mysqli->query("UPDATE booking_request SET reqChefStatus='Cancelled' WHERE reqUniqueID LIKE '$brequid'");
     $date    = date('Y-m-d h:i:s');
     $track   = $mysqli->query(" INSERT INTO booking_status_track (statusupdateBookingID, statusupdateStatus, statusupdateBy, statusupdateDate) VALUES ('$brequid', 'Cancelled', 'Customer', '$date')");
      if($delete == true) {
            $bookingSql       = $mysqli->query("SELECT * FROM booking_request WHERE reqUniqueID LIKE '$brequid'");
            $bookingRow       = mysqli_fetch_array($bookingSql);
            $reqUniqueID      = $bookingRow['reqUniqueID'];
            $customerID       = $bookingRow['customerID'];
            $customerSql      = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
            $customerRow      = mysqli_fetch_array($customerSql);
            $customerUsername = $customerRow['customerUsername'];
            $customerFullName = $customerRow['customerFirstName'].' '.$customerRow['customerLastName'];
            $chefID           = $bookingRow['chefID'];
            $chefSql          = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
            $chefRow          = mysqli_fetch_array($chefSql);
            $chefUsername     = $chefRow['chefUsername'];
            $chefFirstName    = $chefRow['chefFirstName'];
             $chefLatName    = $chefRow['chefLatName'];

            $from       = "Platesfull <webmaster@platesfull.com>";
            $to         = $chefUsername; 
            $subject    = "Booking $reqUniqueID was Cancelled - Platesfull";
            $headers    = "MIME-Version: 1.0" . "\r\n";
            $headers    .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers    .= 'From: Platesfull <webmaster@platesfull.com>' . "\r\n";
            $headers    .= 'Cc: info@platesfull.com' . "\r\n";
            // mail($to, $subject, $emailBody, $headers);
             include('mc-booking-cancellation-booking-number.php');
             include('mc-booking-cancellation-to-chef-booking-number.php'); //booking-cancellation-by-chef-booking-number-1
             include('mc-booking-cancellation-to-pf-booking-number.php');

        header("Location: ".$pgl_myaccount."/cancelsuccess"); exit;
      }
      if($delete == false) {
           header("Location: ".$pgl_myaccount."/cancelfailed"); exit;
      }
}

?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Customer | My Account | Platesfull</title>
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo FAVICON; ?>">

    <!-- Icons -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/assets/vendor/fonts/fontawesome.css" />
    <link rel="stylesheet" href="<?php echo $domainName; ?>/assets/vendor/fonts/tabler-icons.css" />
    <link rel="stylesheet" href="<?php echo $domainName; ?>/assets/vendor/fonts/flag-icons.css" />
    <!---->

    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Core CSS -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/assets/vendor/css/rtl/core.css" />
    <link rel="stylesheet" href="<?php echo $domainName; ?>/assets/vendor/css/rtl/theme-default.css" />
    <!---->

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    
    <!-- Password Validation -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/pass-validate.css">
    <style>
        .txtSmall { font-size: small; }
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
                <!-- Chef My Account -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                         <?php if($msg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                        <?php echo $msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div><?php } ?>

                        <?php if($fmsg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                        <?php echo $fmsg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div><?php } ?>
                        
                        <h4 class="text-muted mb-4">My Dashboard</h4>
                        
                        <div class="nav-align-top mb-4">
                            <ul class="nav nav-pills mb-3" id="myaccountTab" role="tablist">
                                <li class="nav-item">
                                    <button type="button" class="nav-link<?php echo $bookingTab1; ?>" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-bookings" aria-controls="navs-pills-bookings" aria-selected="<?php if($bookingTab1 != '') { echo 'true'; } if($bookingTab1 == '') { echo 'false'; } ?>">
                                        <i class="tf-icons ti ti-file-description ti-xs me-1"></i> Bookings
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link<?php echo $ordersTab1; ?>" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-orders" aria-controls="navs-pills-orders" aria-selected="<?php if($ordersTab1 != '') { echo 'true'; } else { echo 'false'; } ?>">
                                        <i class="tf-icons ti ti-chef-hat ti-xs me-1"></i> Orders
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link<?php echo $transactionsTab1; ?>" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-transactions" aria-controls="navs-pills-transactions" aria-selected="<?php if($transactionsTab1 != '') { echo 'true'; } else { echo 'false'; } ?>">
                                        <i class="tf-icons ti ti-credit-card ti-xs me-1"></i> Transactions
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link<?php echo $profileTab1; ?>" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-profile" aria-controls="navs-pills-profile" aria-selected="<?php if($profileTab1 != '') { echo 'true'; } if($profileTab1 == '') { echo 'false'; } ?>">
                                        <i class="tf-icons ti ti-address-book ti-xs me-1"></i> Profile
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link<?php echo $ratingTab1; ?>" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-rating" aria-controls="navs-pills-rating" aria-selected="<?php if($ratingTab1 != '') { echo 'true'; } else { echo 'false'; } ?>">
                                        <i class="tf-icons ti ti-star ti-xs me-1"></i> Ratings
                                    </button>
                                </li>
                            </ul>
                            <div class="tab-content">

                                <?php if(isset($_GET['msg']) && $_GET['msg'] == 'cancelsuccess') {?>
                                <div class="alert alert-success alert-container mb-3" role="alert">Booking cancelled successfully !!</div>
                                <?php } ?>
    
                                <?php if (isset($_GET['msg']) && $_GET['msg'] == 'cancelfailed') { ?>
                                <div class="alert alert-danger alert-container mb-3" role="alert">Something went wrong. Try Again !!</div>
                                <?php } ?>
                                
                                <div class="tab-pane fade<?php echo $bookingTab2; ?>" id="navs-pills-bookings" role="tabpanel">
                                    <!-- Hoverable Table rows -->
                                    <h5 class="mb-3">My Bookings</h5>
                                    <div class="table-responsive text-nowrap">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <!--<th>S.No</th>-->
                                                    <th>Actions</th>
                                                    <th>Booking ID</th>
                                                    <th>Booking Status</th>
                                                    <th>Payment Status</th>
                                                    <th>Chef</th>
                                                    <th>Event Type</th>
                                                    <th>Event Date/Time</th>
                                                    <th>Est. Cost & Time</th>
                                                    <th>Cancelled Date</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-border-bottom-0">
                                                <?php
                                                    $bi = 1;
                                                    $customerIDSess = $_SESSION['pf-customerDetails']['customerID'];
                                                    $bookingSql = $mysqli->query("SELECT * FROM booking_request WHERE reqFlag=1 AND customerID='$customerIDSess' ORDER BY reqID DESC");
                                                    $bookingCount = mysqli_num_rows($bookingSql);
                                                    if($bookingCount > 0) {
                                                    while($bookingRow = mysqli_fetch_array($bookingSql)) {
                                                        $reqID                  = $bookingRow['reqID'];
                                                        $reqUniqueID            = $bookingRow['reqUniqueID'];
                                                        $customerID             = $bookingRow['customerID'];
                                                        $customerSql            = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
                                                        $customerRow            = mysqli_fetch_array($customerSql);
                                                        $customerUsername       = $customerRow['customerUsername'];
                                                        $customerFirstName      = $customerRow['customerFirstName'];
                                                        $customerLastName       = $customerRow['customerLastName'];
                                                        $customerPhone          = $customerRow['customerPhone'];

                                                        $chefID                 = $bookingRow['chefID'];
                                                        $chefSql                = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
                                                        $chefRow                = mysqli_fetch_array($chefSql);
                                                        $chefUniqueID           = $chefRow['chefUniqueID'];
                                                        $chefUsername           = $chefRow['chefUsername'];
                                                        $chefFirstName          = $chefRow['chefFirstName'];
                                                        $chefLastName           = $chefRow['chefLastName'];
                                                        $chefGender             = $chefRow['chefGender'];
                                                        $chefEmail              = $chefRow['chefEmail'];
                                                        $chefPhone              = $chefRow['chefPhone'];

                                                        $reqEventExperience     = $bookingRow['reqEventExperience'];
                                                        $reqEventType           = $bookingRow['reqEventType'];
                                                        $reqEventMenuID         = $bookingRow['reqEventMenuID'];
                                                        $reqEventMenuDetails    = $bookingRow['reqEventMenuDetails']; 
                                                        $reqEventLocation       = $bookingRow['reqEventLocation'];
                                                        $reqEventDates          = $bookingRow['reqEventDates'];
                                                        $reqEventTime           = $bookingRow['reqEventTime'];
                                                        
                                                         $reqEventTimeShow = '';

                                                        if($reqEventType != 'Individual Menu') { 
                                                        $reqEventTime           = $bookingRow['reqEventTime'];
                                                        $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$reqEventTime'");
                                                        $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
                                                        $reqEventTimeShow       = $reqEventDates.' : '.substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4); 
                                                        }

                                                        
                                                        if($reqEventType == 'Individual Menu') { 
                                                            $reqEventTimeArr = json_decode($bookingRow['reqEventTime'], TRUE);
                                                            foreach($reqEventTimeArr as $reqEventTimeK=>$reqEventTimeV){
                                                                $timeExp = explode(",", $reqEventTimeV);
                                                                $reqEventTimeShowArr = array();
                                                                foreach($timeExp as $timeExpVal) {
                                                                    $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$timeExpVal'");
                                                                    $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
                                                                    $reqEventTimeShowArr[]       = substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4); //$preferredtimeofworkRow['preferredtimeofworkName'];
                                                                } 
                                                                $slotDateValDay  = strtotime($reqEventTimeK);
                                                                $slotDateValDay  = date('l', $slotDateValDay);
                                                                // $reqEventTimeShow .= $slotDateValDay.' ('.$reqEventTimeK.') : '.implode(', ',$reqEventTimeShowArr).'<br>'; 
                                                                 $reqEventTimeShow .= $reqEventTimeK.' : '.implode(', ',$reqEventTimeShowArr).'<br>'; 
                                                            }
                                                        }
            
                                                        $reqEventDays           = $bookingRow['reqEventDays'];

                                                        $reqEventGuest          = $bookingRow['reqEventGuest'];
                                                        $reqEventPerPersonCost  = $bookingRow['reqEventPerPersonCost'];
                                                        $reqEventHourlyCharge   = $bookingRow['reqEventHourlyCharge'];

                                                        $reqEventEstActual      = $bookingRow['reqEventEstActual'];
                                                        $reqEventEstFrom        = $bookingRow['reqEventEstFrom'];
                                                        $reqEventEstTo          = $bookingRow['reqEventEstTo'];
                                                        $reqEventActualDuration = $bookingRow['reqEventActualDuration'];
                                                        $reqEventDurationFrom   = $bookingRow['reqEventDurationFrom'];
                                                        $reqEventDurationTo     = $bookingRow['reqEventDurationTo'];
                                                        $reqChefStatus          = $bookingRow['reqChefStatus'];
                                                        $reqOtherDetails        = $bookingRow['reqOtherDetails'];

                                                        $reqCreatedDate         = $bookingRow['reqCreatedDate'];
                                                        $reqCreatedDate         = date_create($reqCreatedDate); 
                                                        $reqCreatedDate         = date_format($reqCreatedDate, 'd-M-Y h:i A');

                                                        $reqModifiedDate        = $bookingRow['reqModifiedDate'];
                                                        $reqStatus              = $bookingRow['reqStatus'];
                                                        $reqFlag                = $bookingRow['reqFlag'];

                                                        $reqEventHours = $bookingRow['reqEventHours'];

                                                    $menuPreferenceArr = $setmenuArr = array(); $menuPreference = '';
                                                    if($reqEventType == 'Cooking Class') { 
                                                        $menuPreference = $reqEventMenuDetails;
                                                    }
                                                    if($reqEventType == 'Individual Menu') { 
                                                        $reqEventMenuDetailsArr = json_decode($reqEventMenuDetails, TRUE);
                                                        $setmenuArr             = $reqEventMenuDetailsArr['setmenu'];
                                                        foreach($setmenuArr as $setmenuArrVal){
                                                            $menuPreferenceArr[] = $setmenuArrVal['dishname'].' ('.$setmenuArrVal['qty'].')';
                                                        }
                                                        $menuPreference = implode(',<br>',$menuPreferenceArr);
                                                    } 

                                                     $reqEventDatesArr = explode(",",$reqEventDates);

                                                    $cancelShow = 0;
                                                    $eventFirstDate = $reqEventDatesArr[0];
                                                    $currentDate    = date('Y-m-d');
                                                    $minus3Day       = date('Y-m-d', strtotime($eventFirstDate. ' - 3 days'));

                                                    if($currentDate <= $minus3Day) {
                                                        $cancelShow = 1;
                                                    }
                                                    if($currentDate > $minus3Day) {
                                                        $cancelShow = 0;
                                                    }

                                                    $cancelledStatusupdateBy  = $cancelledStatusupdateDate = $cancelledStatusupdateShow = '';
                                                    if($reqChefStatus == 'Cancelled') {
                                                        $cancelledSql = $mysqli->query("SELECT * FROM booking_status_track WHERE statusupdateBookingID='$reqUniqueID' AND statusupdateStatus='Cancelled'");
                                                        $cancelledRow = mysqli_fetch_array($cancelledSql); 
                                                        $cancelledStatusupdateBy  = $cancelledRow['statusupdateBy'];
                                                        $cancelledStatusupdateDate = $cancelledRow['statusupdateDate'];
                                                        $cancelledStatusupdateShow = $cancelledStatusupdateDate.'<br> By '.$cancelledStatusupdateBy;
                                                    }  

                                                    $transactionPaymentStatus =  '';
                                                    if($reqChefStatus == 'Accepted') { 
                                                      $paySql = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND actualOrderID=0 AND orderUniqueID LIKE '$reqUniqueID'");
                                                        $payCount = mysqli_num_rows($paySql); 
                                                        if($payCount == 1) { 
                                                          $payRow                   = mysqli_fetch_array($paySql);
                                                           $chefAmount = $payRow['chefAmount'];
                                                          $paymentAmount            = $payRow['paymentAmount']; 
                                                          $chefNotes                = $payRow['chefNotes'];
                                                          $transactionCreatedDate   = $payRow['transactionCreatedDate'];
                                                          $transactionPaymentStatus = $payRow['transactionPaymentStatus'];
                                                        }
                                                     }

                                                ?>
                                                <tr>
                                                    <!--<td class="txtSmall"><?php echo $bi; ?></td>-->
                                                    <td class="txtSmall">
                                                        <a class="dropdown-item txtSmall" href="<?php echo $pgl_bookingdetails; ?>/<?php echo $reqUniqueID; ?>#chatchef" title="click to chat with chef"><i class="ti ti-messages me-1"></i> Chat</a>
                                                        <?php if($transactionPaymentStatus == 'Success') { ?>
                                                        <a class="dropdown-item txtSmall" target="_blank" href="<?php echo $domainName; ?>/invoice.php?brequid=<?php echo $reqUniqueID; ?>&type=booking" title="click to download your invoice"><i class="ti ti-printer me-1"></i> Download Invoice</a>
                                                        <?php } ?>
                                                        <?php if($cancelShow == 1 && $reqChefStatus != 'Cancelled' && $reqChefStatus != 'Declined') { ?>
                                                        <a class="dropdown-item txtSmall" onclick="return confirm('Are you sure you want to cancel this booking?');" href="<?php echo $pgl_myaccount; ?>/<?php echo $reqUniqueID; ?>/cancel" title="click to cancel the booking"><i class="ti ti-x me-1"></i> Cancel Booking</a>
                                                        <?php } ?>
                                                    </td>
                                                    <!--<td class="txtSmall">-->
                                                    <!--    <div class="dropdown">-->
                                                    <!--        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">-->
                                                    <!--            <i class="ti ti-dots-vertical"></i>-->
                                                    <!--        </button>-->
                                                    <!--        <div class="dropdown-menu">-->
                                                    <!--            <a class="dropdown-item txtSmall" href="<?php echo $pgl_bookingdetails; ?>/<?php echo $reqUniqueID; ?>"><i class="ti ti-eye me-1"></i> View</a>-->

                                                    <!--           <?php if($transactionPaymentStatus == 'Success') { ?>-->
                                                    <!--             <a class="dropdown-item txtSmall" target="_blank" href="invoice.php?brequid=<?php echo $reqUniqueID; ?>&type=booking"><i class="ti ti-printer me-1"></i> Download Invoice</a>-->
                                                    <!--           <?php } ?>-->

                                                    <!--             <?php if($cancelShow == 1 && $reqChefStatus != 'Cancelled' && $reqChefStatus != 'Declined') { ?>-->
                                                    <!--            <a class="dropdown-item txtSmall" onclick="return confirm('Are you sure you want to cancel this booking?');" href="<?php echo $pgl_myaccount; ?>/<?php echo $reqUniqueID; ?>/cancel"><i class="ti ti-trash me-1"></i> Cancel Booking</a>-->
                                                    <!--        <?php } ?>-->
                                                    <!--        </div>-->
                                                    <!--    </div>-->
                                                    <!--</td>-->
                                                    <td class="txtSmall">
                                                        <a style="font-size: small;" title="click to view booking detail" href="<?php echo $pgl_bookingdetails; ?>/<?php echo $reqUniqueID; ?>"><?php echo $reqUniqueID; ?></a>
                                                    </td>
                                                    
                                                    <?php if($reqChefStatus == 'Accepted') { $statusColor = 'success'; } 
                                                    if($reqChefStatus == 'Pending') { $statusColor =  'warning'; } 
                                                    if($reqChefStatus == 'Cancelled' || $reqChefStatus == 'Declined') { $statusColor =  'danger'; } ?>
                                                    <td class="txtSmall"><span class="badge bg-label-<?php echo $statusColor; ?> me-1"><?php echo $reqChefStatus; ?></span></td>

                                                    <?php if($reqChefStatus != 'Accepted') { ?>
                                                    <td><small>Link Not Generated / <span class="badge bg-label-warning me-1">Pending</span></small></td>
                                                    <?php } ?>
        
                                                    <?php if($reqChefStatus == 'Accepted') { 
                                                        $paySql = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND actualOrderID=0 AND orderUniqueID LIKE '$reqUniqueID'");
                                                        $payCount = mysqli_num_rows($paySql);
                                                        if($payCount == 0) {
                                                    ?>
                                                    <td><small>Link Not Generated / <span class="badge bg-label-warning me-1">Pending</span></small></td>
                                                    <?php } ?>

                                                    <?php if($payCount > 0) {
                                                        $allPaid = true;
                                                    while($payRow  = mysqli_fetch_array($paySql)) {
                                                        $chefAmount = $payRow['chefAmount'];
                                                        $paymentAmount            = $payRow['paymentAmount'];
                                                        $chefNotes                = $payRow['chefNotes'];
                                                        $transactionCreatedDate   = $payRow['transactionCreatedDate'];
                                                        $chefAmountNoSplit        = $payRow['chefAmountNoSplit'];
                                                        $transactionPaymentStatus = $payRow['transactionPaymentStatus'];
                                                        if($transactionPaymentStatus == 'Success') { $statusColor1 = 'success'; }
                                                        if($transactionPaymentStatus == 'Pending') { $statusColor1 =  'warning'; }
                                                        if ($payRow['transactionPaymentStatus'] !== 'Success') {
                                                            $allPaid = false; break;
                                                        }
                                                    }
                                                     $transactionPaymentStatus = $allPaid ? 'Paid' : 'Pending';
                                                            
                                                    ?>
                                                    <td><small>Payment link created for $<?php echo $chefAmountNoSplit;?><br> on <?php echo $transactionCreatedDate; ?> /
                                                    <span class="badge bg-label-<?php echo $statusColor1; ?> me-1"><?php echo $transactionPaymentStatus; ?></span></small></td>
                                                    <?php } ?>
                                                    <?php } ?>
                                              
                                                    <td class="txtSmall"><?php echo $chefLastName; ?></td>
                                                    <td class="txtSmall"><?php echo $reqEventType; ?></td>
                                                    <!-- <td class="txtSmall"><?php  foreach($reqEventDatesArr as $reqEventDatesArrVal) { echo $reqEventDatesArrVal.'<br>'; } ?></td> -->
                                                    <td class="txtSmall"><?php echo $reqEventTimeShow; ?></td>

                                                    <?php  if($reqEventType == 'Cooking Class') { ?>
                                                    <td class="txtSmall">$<?php echo $reqEventEstFrom; ?> to $<?php echo $reqEventEstTo; ?></td>
                                                    <?php } ?>

                                                    <?php if($reqEventType == 'Party Menu' || $reqEventType == 'Individual Menu') { ?>
                                                    <td class="txtSmall">$<?php echo (int)$reqEventEstActual; ?></td>
                                                    <?php } ?>
                                                    
                                                    <?php if($reqEventType != 'Cooking Class' && $reqEventType != 'Individual Menu' && $reqEventType != 'Party Menu') { ?>
                                                    <td class="txtSmall">$<?php echo $reqEventEstActual; ?><br>
                                                    <?php if($reqEventHours > 6) { echo '6+'; } else if($reqEventHours <= 6) { echo $reqEventHours; } ?> hour(s)</td>
                                                    <?php } ?>

                                                    <td class="txtSmall"><?php echo $cancelledStatusupdateShow; ?></td>
                                                </tr>
                                                <?php $bi++; } } ?>
                                                <tr><td colspan="9"></td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <!--/ Hoverable Table rows -->                                            
                                    
                                </div>
                                
                                <div class="tab-pane fade<?php echo $ordersTab2; ?>" id="navs-pills-orders" role="tabpanel">
                                    <!-- Hoverable Table rows -->
                                    <h5 class="mb-3">My Orders</h5>
                                    <div class="table-responsive text-nowrap">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Actions</th>
                                                    <th>OrderStatus</th>
                                                    <th>Payment Status</th>
                                                    <th>Order ID</th>
                                                    <th>Booking ID</th>
                                                    <th>Chef</th>
                                                    <th>Booking Amount</th>
                                                    <th>Event Type</th>
                                                    <th>Date & Time</th>
                                                    <th>Paid On</th>
                                                    <th>Cancelled Date</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-border-bottom-0">
                                                <?php
                                                    $oi = 1;
                                                    $customerIDSess = $_SESSION['pf-customerDetails']['customerID'];
                                                    $bookingSql = $mysqli->query("SELECT * FROM booking_orders WHERE reqFlag=1 AND customerID='$customerIDSess' ORDER BY orderID DESC");
                                                    $bookingCount = mysqli_num_rows($bookingSql);
                                                    if($bookingCount > 0) {
                                                    while($bookingRow = mysqli_fetch_array($bookingSql)) {
                                                        $orderID           = $bookingRow['orderID'];
                                                        $orderUniqueID     = $bookingRow['orderUniqueID'];
                                                        $reqID             = $bookingRow['reqID'];
                                                        $reqUniqueID       = $bookingRow['reqUniqueID'];
                                                        $customerID        = $bookingRow['customerID'];
                                                        $customerSql       = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
                                                        $customerRow       = mysqli_fetch_array($customerSql);
                                                        $customerUsername  = $customerRow['customerUsername'];
                                                        $customerFirstName = $customerRow['customerFirstName'];
                                                        $customerLastName  = $customerRow['customerLastName'];
                                                        $customerPhone     = $customerRow['customerPhone'];

                                                        $chefID              = $bookingRow['chefID'];
                                                        $chefSql             = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
                                                        $chefRow             = mysqli_fetch_array($chefSql);
                                                        $chefUniqueID        = $chefRow['chefUniqueID'];
                                                        $chefUsername        = $chefRow['chefUsername'];
                                                        $chefFirstName       = $chefRow['chefFirstName'];
                                                        $chefLastName        = $chefRow['chefLastName'];
                                                        $chefGender          = $chefRow['chefGender'];
                                                        $chefEmail           = $chefRow['chefEmail'];
                                                        $chefPhone           = $chefRow['chefPhone'];

                                                        $reqEventExperience  = $bookingRow['reqEventExperience'];
                                                        $reqEventType        = $bookingRow['reqEventType'];
                                                        $reqEventMenuID      = $bookingRow['reqEventMenuID'];
                                                        $reqEventMenuDetails = $bookingRow['reqEventMenuDetails']; 
                                                        $reqEventLocation    = $bookingRow['reqEventLocation'];
                                                        $reqEventDates       = $bookingRow['reqEventDates'];
                                                        $reqEventTime        = $bookingRow['reqEventTime'];
                                                        
                                                        $reqEventTimeShow = '';
                                                        $reqEventTime           = $bookingRow['reqEventTime'];
                                                        $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$reqEventTime'");
                                                        $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
                                                        $reqEventTimeShow       = substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4); 
                                                       
                                                        $reqEventDays           = $bookingRow['reqEventDays'];

                                                        $reqEventGuest          = $bookingRow['reqEventGuest'];
                                                        $reqEventPerPersonCost  = $bookingRow['reqEventPerPersonCost'];
                                                        $reqEventHourlyCharge   = $bookingRow['reqEventHourlyCharge'];

                                                        $reqEventEstActual      = $bookingRow['reqEventEstActual'];
                                                        $reqEventEstFrom        = $bookingRow['reqEventEstFrom'];
                                                        $reqEventEstTo          = $bookingRow['reqEventEstTo'];
                                                        $reqEventActualDuration = $bookingRow['reqEventActualDuration'];
                                                        $reqEventDurationFrom   = $bookingRow['reqEventDurationFrom'];
                                                        $reqEventDurationTo     = $bookingRow['reqEventDurationTo'];
                                                        $reqChefStatus          = $bookingRow['reqChefStatus'];
                                                        $reqOtherDetails        = $bookingRow['reqOtherDetails'];

                                                        $reqCreatedDate         = $bookingRow['reqCreatedDate'];
                                                        $reqCreatedDate         = date_create($reqCreatedDate); 
                                                        $reqCreatedDate         = date_format($reqCreatedDate, 'd-M-Y h:i A');

                                                        $reqModifiedDate        = $bookingRow['reqModifiedDate'];
                                                        $reqStatus              = $bookingRow['reqStatus'];
                                                        $reqFlag                = $bookingRow['reqFlag'];

                                                        $paidAmount             = $bookingRow['paidAmount'];
                                                        $bookingStatus          = $bookingRow['bookingStatus'];

                                                        $reqEventHours          = $bookingRow['reqEventHours'];

                                                    $menuPreferenceArr = $setmenuArr = array(); $menuPreference = '';
                                                    if($reqEventType == 'Cooking Class') { 
                                                        $menuPreference = $reqEventMenuDetails;
                                                    }
                                                    if($reqEventType == 'Individual Menu') { 
                                                        $reqEventMenuDetailsArr = json_decode($reqEventMenuDetails, TRUE);
                                                        $setmenuArr             = $reqEventMenuDetailsArr['setmenu'];
                                                        foreach($setmenuArr as $setmenuArrVal){
                                                            $menuPreferenceArr[] = $setmenuArrVal['dishname'].' ('.$setmenuArrVal['qty'].')';
                                                        }
                                                        $menuPreference = implode(',<br>',$menuPreferenceArr);
                                                    } 

                                                    $stripTransactionID = $bookingRow['stripTransactionID'];
                                                    $paySql         = $mysqli->query("SELECT * FROM stripe_transaction WHERE stripTransactionID=$stripTransactionID");
                                                    $payRow          = mysqli_fetch_array($paySql);
                                                    $transactionDate = $payRow['transactionDate'];
                                                    // $transactionDate = date_create($transactionDate); 
                                                    // $transactionDate = date_format($transactionDate, 'Y-m-d h:i A');
    
                                                    $reqEventDates   = $bookingRow['reqEventDates'];

                                                    $cancelShow1 = 0;
                                                    $eventFirstDate = $reqEventDates;
                                                    $currentDate    = date('Y-m-d');
                                                    $minus3Day1      = date('Y-m-d', strtotime($eventFirstDate. ' - 2 days'));

                                                    if($currentDate < $minus3Day1) {
                                                        $cancelShow1 = 1;
                                                    }
                                                    if($currentDate == $minus3Day1) {
                                                        $cancelShow1 = 1;
                                                    }
                                                    if($currentDate > $minus3Day1) {
                                                        $cancelShow1 = 0;
                                                    }

                                                    if($bookingStatus == 'Cancelled') { $colorLabel = 'danger'; }
                                                     if($bookingStatus == 'Completed') { $colorLabel = 'success'; }
                                                     if($bookingStatus == 'Pending') { $colorLabel = 'warning'; }
                                                     if($bookingStatus == 'Active') { $colorLabel = 'info'; } 

                                                    $odcancelledStatusupdateBy  = $odcancelledStatusupdateDate = $odcancelledStatusupdateShow = '';
                                                    if($bookingStatus == 'Cancelled') {
                                                        $odcancelledSql = $mysqli->query("SELECT * FROM booking_order_status_track WHERE statusupdateBookingID='$orderUniqueID' AND statusupdateStatus='Cancelled'");
                                                        $odcancelledRow = mysqli_fetch_array($odcancelledSql); 
                                                        $odcancelledStatusupdateBy  = $odcancelledRow['statusupdateBy'];
                                                        $odcancelledStatusupdateDate = $odcancelledRow['statusupdateDate'];
                                                        $odcancelledStatusupdateShow = $odcancelledStatusupdateDate.'<br> By '.$odcancelledStatusupdateBy;
                                                    }  

                                                    $payCount1 = 0; $transactionPaymentStatus1 = '';
                                                    $paySql1   = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND actualOrderUniqueID LIKE '$orderUniqueID'");
                                                    $payCount1 = mysqli_num_rows($paySql1); 
                                                    if($payCount1 == 1) { 
                                                        $payRow1                   = mysqli_fetch_array($paySql1);
                                                        $stripTransactionID1       = $payRow1['stripTransactionID'];
                                                        $transactionPaymentStatus1 = $payRow1['transactionPaymentStatus'];
                                                    }
                                                ?>
                                                <tr>
                                                    <td class="txtSmall"><?php echo $oi; ?></td>
                                                    <td class="txtSmall">
                                                        <div class="dropdown">
                                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                                <i class="ti ti-dots-vertical"></i>
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <a class="dropdown-item txtSmall" href="<?php echo $pgl_orderdetails; ?>/<?php echo $orderUniqueID; ?>"><i class="ti ti-eye me-1"></i> View</a>

                                                                <?php if($transactionPaymentStatus1 == 'Success') { ?>
                                                                 <a class="dropdown-item txtSmall" target="_blank" href="invoice.php?brequid=<?php echo $reqUniqueID; ?>&orderuid=<?php echo $orderUniqueID; ?>&type=order"><i class="ti ti-printer me-1"></i> Download Invoice</a>
                                                                <?php } ?>

                                                                <?php if($bookingStatus == 'Pending' && $cancelShow1 == 1) { ?>
                                                                <a class="dropdown-item txtSmall" onclick="return confirm('Are you sure you want to cancel this order?');" href="<?php echo $pgl_myaccount; ?>/<?php echo $orderUniqueID; ?>/cancelorder"><i class="ti ti-trash me-1"></i> Cancel Order</a><?php } ?>

                                                                <?php if($bookingStatus == 'Completed') { ?>
                                                                <a class="dropdown-item txtSmall" href="<?php echo $pgl_user_ratings_review; ?>/<?php echo $orderID; ?>/ratings"><i class="ti ti-star me-1"></i> Ratings & Review</a>
                                                            <?php } ?>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="txtSmall"><span class="badge bg-label-<?php echo $colorLabel; ?> me-1"><?php echo $bookingStatus; ?></span></td>
                                                    <?php
                                                    $paySql1   = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND actualOrderUniqueID LIKE '$orderUniqueID'");
                                                    $payCount1 = mysqli_num_rows($paySql1); 
                                                    
                                                    if($payCount1 == 0) { ?>
                                                    <td> <small> <span class="badge bg-label-primary me-1">No Payment initiated</span></small></td>
                                                    <?php } ?>
                                                    
                                                    <?php if($payCount1 == 1) { 
                                                        $payRow1                   = mysqli_fetch_array($paySql1);
                                                        $stripTransactionID1       = $payRow1['stripTransactionID'];
                                                        $chefAmount1               = $payRow1['chefAmount'];
                                                        $paymentAmount             = $payRow1['paymentAmount']; 
                                                        $chefNotes1                = $payRow1['chefNotes'];
                                                        $transactionCreatedDate1   = $payRow1['transactionCreatedDate'];
                                                        $transactionPaymentStatus1 = $payRow1['transactionPaymentStatus'];
                                                        $uniqueCode1               = $payRow1['uniqueCode'];
                                                        if($transactionPaymentStatus1 == 'Success') { $statusColor11 = 'success';  } 
                                                        if($transactionPaymentStatus1 == 'Pending') { $statusColor11 =  'warning'; } 
                                                    ?>
                                                    <td>
                                                        <small>Payment link created for $<?php echo $chefAmount1;?> on <?php echo $transactionCreatedDate1;?>
                                                        <?php if($chefNotes1 != '') { ?><br> Notes : <?php echo $chefNotes1; } else { echo '-'; } ?>
                                                        <br><span class="badge bg-label-<?php echo $statusColor11; ?> me-1"><?php echo $transactionPaymentStatus1; ?></span>
                                                        <?php if($transactionPaymentStatus1 == 'Pending') { ?>
                                                        <a href="<?php echo $domainName; ?>/booking-payment.php?stid=<?php echo $stripTransactionID1; ?>&brequid=<?php echo $reqUniqueID; ?>&uc=<?php echo $uniqueCode1; ?>">
                                                        <span class="badge bg-label-primary me-1" style="font-size: 12px;">Click here to make payment</span></a><?php } ?></small></td>
                                                        <?php } ?>
                                                    </td>

                                                    <td class="txtSmall"><?php echo $orderUniqueID; ?></td>
                                                    <td class="txtSmall"><?php echo $reqUniqueID; ?></td>
                                                    <td class="txtSmall"><?php echo $chefLastName; ?></td>
                                                    <td class="txtSmall">$<?php echo $paidAmount; ?></td>
                                                    <td class="txtSmall"><?php echo $reqEventType; ?></td>
                                                    <td class="txtSmall"><?php echo $reqEventDates; ?> : <?php echo $reqEventTimeShow; ?></td>
                                                    <td class="txtSmall"><?php echo $transactionDate; ?></td>
                                                    <td class="txtSmall"><?php echo $odcancelledStatusupdateShow; ?></td>
                                                </tr>
                                                <?php $oi++; } } ?>
                                                <tr><td colspan="10"></td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <!--/ Hoverable Table rows -->  
                                </div>
                                
                                <div class="tab-pane fade<?php echo $transactionsTab2; ?>" id="navs-pills-transactions" role="tabpanel">
                                    <!-- Hoverable Table rows -->
                                    <h5 class="mb-3">Payment Transactions</h5>
                                    <div class="table-responsive text-nowrap">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Booking/Order ID</th>
                                                    <th>Chef Name</th>
                                                    <th>Amount (in $)</th>
                                                    <th>Convenience Fee (3% in $)</th>
                                                     <th>Sales Tax (in $)</th>
                                                    <th>Coupon Discount(in $)</th>
                                                    <th>Paid Amount (in $)</th>
                                                    <th>Transaction ID</th>
                                                    <th>Payment Status</th>
                                                    <th>Payment Method</th>
                                                    <th>Transaction Date</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-border-bottom-0">
                                                <?php $t=1;
                                                  $paySql1  = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND customerID='$customerIDSess' AND transactionPaymentStatus='Success' ORDER BY stripTransactionID DESC");
                                                    $payCount1 = mysqli_num_rows($paySql1); 
                                                    if($payCount1 > 0){ 
                                                       while($transData = mysqli_fetch_array($paySql1)) {
                                                            $payment_id            = $transData['stripTransactionID']; 
                                                            $transactionID         = $transData['transactionRefID'];  
                                                            $paidAmount            = $transData['transactionAmount']; 
                                                            $paidCurrency          = $transData['transactionCurrency']; 
                                                            $transactionType       = $transData['transactionType']; 
                                                            $transactionDate       = $transData['transactionDate']; 
                                                            $payment_status        = $transData['transactionPaymentStatus']; 
                                                            $bookingID             = $transData['orderID']; 
                                                            $orderUniqueID         = $transData['orderUniqueID']; 
                                                            $chefID                = $transData['chefID']; 

                                                            $transactionID         = $transData['transactionRefID'];
                                                            $chefAmount            = $transData['chefAmount'];
                                                            $conveniencefeesAmount = $transData['conveniencefeesAmount']; 
                                                            $conveniencefeesPercent = $transData['conveniencefeesPercent']; 
                                                            $paymentFor            = $transData['paymentFor']; 
                                                            $actualOrderUniqueID   = $transData['actualOrderUniqueID']; 
                                                           if($paymentFor == 'booking'){
                                                             $uniqueIDShow = $orderUniqueID; 
                                                           }
                                                           if($paymentFor == 'order'){
                                                              $uniqueIDShow = $actualOrderUniqueID; 
                                                           }

                                                           $conveniencefeesPercent = $transData['conveniencefeesPercent']; 
                                                           $transactionAmountConvFee = $transData['transactionAmountConvFee']; 
                                                             $transactionAmountChefFee = $transData['transactionAmountChefFee']; 
                                                              $transactionAmountTaxTotal = $transData['transactionAmountTaxTotal']; 

                                                              $transactionSubtotal = $transData['transactionSubtotal'];
                                                             $transactionDiscount = $transData['transactionDiscount'];


                                                            $chefSql       = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID='$chefID' AND chefFlag=1");
                                                            $chefRow       = mysqli_fetch_array($chefSql);
                                                            $chefFirstName = $chefRow['chefFirstName'];
                                                            $chefLastName = $chefRow['chefLastName'];
                                                             ?>
                                                <tr>
                                                    <td class="txtSmall"><?php echo $t; ?></td>
                                                    <td class="txtSmall"><?php echo $uniqueIDShow; ?></td>
                                                    <td class="txtSmall"><?php echo $chefLastName; ?></td>
                                                    <td class="txtSmall"><?php echo $transactionAmountChefFee; ?></td>
                                                    <td class="txtSmall"><?php echo $transactionAmountConvFee; ?></td>
                                                      <td class="txtSmall"><?php echo $transactionAmountTaxTotal; ?></td>
                                                     <td class="txtSmall"><?php echo $transactionDiscount; ?></td>
                                                    <td class="txtSmall"><?php echo $paidAmount; ?></td>
                                                    <td class="txtSmall"><?php echo $transactionID; ?></td>
                                                    <td class="txtSmall"><span class="badge bg-label-primary me-1"><?php echo $payment_status; ?></span></td>
                                                    <td class="txtSmall"><?php echo $transactionType; ?></td>
                                                    <td class="txtSmall"><?php echo $transactionDate; ?></td>
                                                </tr>
                                                <?php $t++; } } ?>
                                                <tr><td colspan="10"></td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <!--/ Hoverable Table rows -->  
                                </div>
                                
                                <div class="tab-pane fade<?php echo $profileTab2; ?>" id="navs-pills-profile" role="tabpanel">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <!-- Customer Profile -->
                                            <div class="row">
                                                <h5 class="mb-3">My Profile</h5>
                                                <small class="card-text">Manage Profile and Account Informations</small>
                                                
                                                <div class="col-md-6 col-sm-12 mt-3">
                                                    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'profilesuccess') {?>
                                                    <div class="alert alert-success alert-container mb-3" role="alert">Your profile updated successfully !!</div>
                                                    <?php } ?>
                        
                                                    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'profilefailed') { ?>
                                                    <div class="alert alert-danger alert-container mb-3" role="alert">Something went wrong. Try Again !!</div>
                                                    <?php } ?>

                                                    <form class="form-signup" name="profileUpdateForm" id="profileUpdateForm" action="<?php echo $pgl_myaccount; ?>" method="POST" enctype="multipart/form-data" onsubmit="return checkPassword()">
                                                    
                                                    <div class="row align-items-center">
                                                        <div class="form-input">
                                                            <label for="firstname">First Name</label>
                                                            <div class="input-box">
                                                                <input class="input" type="text" name="customerFirstName" id="customerFirstName" required  value="<?php echo $_SESSION['pf-customerDetails']['customerFirstName']; ?>">
                                                            </div>
                                                        </div>
                                                        <div class="form-input">
                                                            <label for="lastname">Last Name</label>
                                                            <div class="input-box">
                                                                <input class="input" type="text" name="customerLastName" id="customerLastName" required  value="<?php echo $_SESSION['pf-customerDetails']['customerLastName']; ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-input">
                                                        <label for="email">Email Address</label>
                                                        <div class="input-box">
                                                            <input class="input" type="email" name="customerEmail" id="customerEmail" readonly value="<?php echo $_SESSION['pf-customerDetails']['customerUsername']; ?>">
                                                        </div>
                                                        <span class="text-center text-danger text-center text-left help-block" id="customerEmailErr"></span>
                                                    </div>
                                                    <div class="form-input">
                                                        <label for="phone">Phone No</label>
                                                        <div class="input-group input-group-merge input-box">
                                                                <span class="input-group-text">(+1)</span>
                                                            <input class="form-control" type="tel" pattern="\d{10}" name="customerPhone" id="customerPhone" required  value="<?php echo $_SESSION['pf-customerDetails']['customerPhone']; ?>">
                                                        </div>
                                                    </div>

                                                     <!-- newly included fields - start -->
                            <div class="form-input">
                                <label>Address Line 1 <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box">
                                    <input type="text" class="input" name="customerAddressline1" id="customerAddressline1" placeholder="Ex: Apartment Name & Unit No" required value="<?php echo $_SESSION['pf-customerDetails']['customerAddressline1']; ?>">
                                </div>
                            </div>
                            <div class="form-input">
                                <label>Address Line 2</label>
                                <div class="input-box">
                                    <input type="text" class="input" name="customerAddressline2" id="customerAddressline2" value="<?php echo $_SESSION['pf-customerDetails']['customerAddressline2']; ?>">
                                </div>
                            </div>
                            <div class="form-input">
                                <label>City <sup style="top: -1.25em;">*</sup></label>
                                <div class="input-box"> 
                                    <!-- <input type="text" class="input" name="customerCityName" id="customerCityName" value="<?php echo $_SESSION['pf-customerDetails']['customerCityName']; ?>" required> -->

                                    <select type="text" class="input form-field"  id="customerCityID" name="customerCityID" onchange="customerCityNameErrHide()"/>
                                            <option value=""></option>
                                                <?php
                                                $smDBNameCity    = 'sm_city'; $smFieldPrefix = 'city';
                                                $fieldID     = $smFieldPrefix.'ID';
                                                $fieldName   = $smFieldPrefix.'Name';
                                                $fieldFlag   = $smFieldPrefix.'Flag'; 
                                                $fieldStatus = $smFieldPrefix.'Status';
                                                $a = 1;
                                                $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBNameCity WHERE $fieldFlag=1 AND $fieldStatus=1 AND cityForSignup=1");
                                                while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                    $smFieldName = $erpsmEachTableRow[$fieldName];
                                                    $smFieldID = $erpsmEachTableRow[$fieldID];?>  
                                            <option value="<?php echo $smFieldID; ?>" <?php if($smFieldID == $_SESSION['pf-customerDetails']['customerCityID']) { echo 'selected'; } ?>><?php echo $smFieldName; ?></option>
                                            <?php } ?>
                                            </select>

                                </div>
                            </div>

                            <div class="form-input">
                                                        <label for="city">Postal Code</label>
                                                        <div class="input-box select">
                                                            <select type="text" class="input form-field" id="customerPincode" name="customerPincode" required>
                                                                <option value="" data-group="SHOW">Select</option>
                                                                <?php $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1");
                                                                while($postalcodeRow   = mysqli_fetch_array($postalcodeSql)) {
                                                                    $postalcodeIDVal   = $postalcodeRow['postalcodeID'];
                                                                    $postalcodeNameVal = $postalcodeRow['postalcodeName'];
                                                                    $postalcodeArea = $postalcodeRow['postalcodeArea'];
                                                                    $pccityID = $postalcodeRow['cityID'];  ?>
                                                                <option data-group='<?php echo $pccityID; ?>' value="<?php echo $postalcodeIDVal; ?>" <?php if($postalcodeIDVal == $_SESSION['pf-customerDetails']['customerPincode']) { echo 'selected'; } ?>><?php echo $postalcodeNameVal; ?></option>
                                                              <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>

                            <div class="form-input">
                                <label>State <sup style="top: -1.25em;">*</sup></label> 
                                <div class="input-box select">
                                    <select type="text" class="input form-field" name="customerState" id="customerState" required>
                                        <option value="">Select</option>
                                        <?php $stateSql = $mysqli->query("SELECT * FROM sm_state WHERE stateFlag=1");
                                            while($stateRow   = mysqli_fetch_array($stateSql)) {
                                                $stateIDVal   = $stateRow['stateID'];
                                                $stateNameVal = $stateRow['stateName']; ?>
                                            <option value="<?php echo $stateIDVal; ?>" <?php if($stateIDVal == $_SESSION['pf-customerDetails']['customerState']) { echo 'selected'; } ?>><?php echo $stateNameVal; ?></option>
                                          <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <!-- newly included fields - end -->

                                                    
                                                    <div class="form-input">
                                                        <label for="country">Country</label>
                                                        <div class="input-box">
                                                            <!-- <input class="input" type="text" name="customerCountry" id="customerCountry" required> -->
                                                            <select class="input form-field" aria-label="addr-country" id="customerCountry" name="customerCountry" required>
                                                                <?php $countrySql = $mysqli->query("SELECT * FROM sm_country WHERE countryFlag=1");
                                                                while($countryRow   = mysqli_fetch_array($countrySql)) {
                                                                    $countryIDVal   = $countryRow['countryID'];
                                                                    $countryNameVal = $countryRow['countryName']; ?>
                                                                <option value="<?php echo $countryIDVal; ?>" <?php if($countryIDVal == $_SESSION['pf-customerDetails']['customerCountry']) { echo 'selected'; } ?>><?php echo $countryNameVal; ?></option>
                                                              <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                            
                                                    <div class="form-input">
                                                        <?php  
                                                        $customerProofImage = $_SESSION['pf-customerDetails']['customerProofImage']; ?>
                                                        <label>ID Proof <p>(Accept -.pdf, .jpg, .jpeg, .png only)</p><span>Max - 1MB</span></label>
                                                        <div class="input-box">
                                                            <input type="file" class="input" name="customerIDProof" id="customerIDProof" accept=".jpg, .jpeg, .png, .pdf" onchange="customerIDProofErrHide()">
                                                            <input type="hidden" id="customerIDProof1" name="customerIDProof1" value="<?php echo $customerProofImage; ?>">
                                                        </div>
                                                         <?php if($customerProofImage != '') { ?><a target="_blank" href="<?php echo $urlCustomerDocumentsLink.'/'.$customerProofImage; ?>">Click here to view</a><?php } ?>
                                                        <label><p>note: any govt. issued like driver's license</p></label>
                                                        <span style='color:var(--col-secondary);' id="customerIDProofErrHide"></span>
                                                    </div>

                                                    <div class="form-input">
                                                        <label for="phone">Password</label>
                                                        <div class="input-box">
                                                            <input class="input" type="password" name="customerPassword" id="customerPassword">
                                                        </div>
                                                        <span class="text-center text-danger text-center text-left help-block" id="passwordErr"></span>
                                                    </div>
                                                    <div id="pwdmsg" class="p-3 mb-3">
                                                        <p class="text-start mb-2">Password must contain the following:</p>
                                                        <p id="letter" class="invalid text-start ms-5 mb-1">a <b>lowercase</b> letter</p>
                                                        <p id="capital" class="invalid text-start ms-5 mb-1">a <b>capital (uppercase)</b> letter</p>
                                                        <p id="number" class="invalid text-start ms-5 mb-1">a <b>number</b></p>
                                                        <p id="length" class="invalid text-start ms-5 mb-1">minimum <b>12 characters</b></p>
                                                    </div>
                                                    <div class="form-input">
                                                        <label for="phone">Re-type Password</label>
                                                        <div class="input-box">
                                                            <input class="input" type="password" name="customerRetypePassword" id="customerRetypePassword">
                                                        </div>
                                                         <span class="text-center text-danger text-center text-left help-block" id="passwordErr1"></span>
                                                    </div>
                                                    
                                                    <div class="form-link">
                                                        <button type="submit" id="profilesubmit" name="profilesubmit" class="btn btn-dark">Update Profile</button>
                                                    </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <!---->
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="tab-pane fade<?php echo $ratingTab2; ?>" id="navs-pills-rating" role="tabpanel">
                                    <!-- Hoverable Table rows -->
                                    <h5 class="mb-3">My Ratings & Feedbacks</h5>
                                    <div class="table-responsive text-nowrap">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Chef Name</th>
                                                    <th>Booking ID</th>
                                                    <th>Feedback</th>
                                                    <th>Overall Rating</th>
                                                    <th>Professionalism</th>
                                                    <th>Taste</th>
                                                    <th>Quality of Service</th>
                                                    <th>Date</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-border-bottom-0">
                                            <tbody>
                                                <?php
                                                    $rfi = 1;
                                                    $customerIDSess = $_SESSION['pf-customerDetails']['customerID'];
                                                    $ratingSqlCheck  = $mysqli->query("SELECT * FROM customer_ratings WHERE customerID='$customerIDSess'");
                                                    $ratingCheckCount = mysqli_num_rows($ratingSqlCheck);
                                                    if($ratingCheckCount > 0) {
                                                        while($ratingRow = mysqli_fetch_array($ratingSqlCheck)) {
                                                            $ratingID            = $ratingRow['ratingID'];
                                                            $bookingUniqueID     = $ratingRow['bookingUniqueID'];
                                                            $ratingPoints        = $ratingRow['ratingPoints'];
                                                            $ratingCleanliness   = $ratingRow['ratingCleanliness'];
                                                            $ratingCommunication = $ratingRow['ratingCommunication'];
                                                            $ratingStorytelling  = $ratingRow['ratingStorytelling'];
                                                            $ratingFeedback      = $ratingRow['ratingFeedback']; 
                                                            $ratingCreatedDate   = $ratingRow['ratingCreatedDate'];
                                                            $chefID              = $ratingRow['chefID'];
                                                            $chefSql             = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID='$chefID'");
                                                            $chefRow             = mysqli_fetch_array($chefSql);
                                                            $chefFirstName       = $chefRow['chefFirstName'];
                                                            $chefLastName        = $chefRow['chefLastName'];
                                                            ?>
                                                <tr>
                                                    <td class="txtSmall"><?php echo $rfi; ?></td>
                                                    <td class="txtSmall"><?php echo $chefLastName; ?></td>
                                                    <td class="txtSmall"><?php echo $bookingUniqueID; ?></td>
                                                    <td class="txtSmall" style="text-wrap: wrap;"><?php echo $ratingFeedback; ?></td>
                                                    <td class="txtSmall"><?php echo $ratingPoints; ?> Stars</td>
                                                    <td class="txtSmall"><?php echo $ratingCleanliness; ?> Stars</td>
                                                    <td class="txtSmall"><?php echo $ratingCommunication; ?> Stars</td>
                                                    <td class="txtSmall"><?php echo $ratingStorytelling; ?> Stars</td>
                                                    <td class="txtSmall"><?php echo $ratingCreatedDate; ?></td>
                                                </tr>
                                                <?php $rfi++; } } ?>
                                            </body>
                                        </table>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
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
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <script src="<?php echo $domainName; ?>/js/main.js"></script>
    <!---->

    <!-- Password Validation -->
    <!-- <script src="<?php echo $domainName; ?>/js/pass-validate.js"></script> -->
    <!---->


        <script> 
 $(function(){
    $('#customerCityID').on('change', function(){
        var val = $(this).val();
        var sub = $('#customerPincode');

        $('option', sub).filter(function(){
            if (
                 $(this).attr('data-group') === val 
              || $(this).attr('data-group') === 'SHOW'
            ) {
              if ($(this).parent('span').length) {
                $(this).unwrap();
              }
            } else {
              if (!$(this).parent('span').length) {
                $(this).wrap( "<span>" ).parent().hide();
              }
            }
        });

    });
    $('#customerCityID').trigger('change');
});
</script>

    <script type="text/javascript">
        function checkPasswordNA() { //removed password validation - so changed function name

             var regEmail = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
             var customerEmail = document.getElementById("customerEmail").value;
             if(!regEmail.test(customerEmail)) {
                document.getElementById("customerEmailErr").innerHTML = "Invalid Email ID...!";
                document.getElementById("customerEmail").focus();
                return false;
            } 
            if(regEmail.test(customerEmail)) {
                document.getElementById("customerEmailErr").innerHTML = "";
            }

            var y = document.getElementById("customerPassword").value;
            if (y.length < 12) {
              document.getElementById("passwordErr").innerHTML = "Password must contain minimum of 12 characters...!!!";
              return false;
            } else if (y.search(/[a-z]/) < 0) {
              document.getElementById("passwordErr").innerHTML = "Password must contain atleast one lower case letter...!!!";
              return false;
            } else if(y.search(/[A-Z]/) < 0) {
              document.getElementById("passwordErr").innerHTML = "Password must contain atleast one upper case letter...!!!";
              return false;
            } else  if (y.search(/[0-9]/) < 0) {
              document.getElementById("passwordErr").innerHTML = "Password must contain atleast one number...!!!";
              return false;
            }
            else {
                 document.getElementById("passwordErr").innerHTML = "";
            }

            var password = document.getElementById("customerPassword").value;
            var confirmPassword = document.getElementById("customerRetypePassword").value;
            if (password != confirmPassword) {
                document.getElementById("passwordErr1").innerHTML = "Passwords do not match...!";
                //document.getElementById("signupsubmit").disabled = true;
                return false;
            }
            if (password == confirmPassword) {
                document.getElementById("passwordErr1").innerHTML = "";
                // document.getElementById("signupsubmit").disabled = false;
                // return true;
            }
        }
    </script>
    
    
    <?php
    if (isset($_SERVER['HTTP_REFERER'])) {
        $refUrl = $_SERVER['HTTP_REFERER'];
       if (str_contains($refUrl, 'https://platesfull.com/my-order-details')) {
    ?>
        <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Show second tab (0-indexed, like an array);
            var secondTabElement = document.querySelectorAll("#myaccountTab li")[1].firstElementChild;
            var secondTab = new bootstrap.Tab(secondTabElement);
            secondTab.show();
        });
        </script>
    <?php
       }
    }
    ?>
</body>
</html>