<?php
    include('include-config.php');
    $pageTitle = 'Chef Dashboard - Manage Orders';

    $msg = $fmsg = "";
    if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }
    if(isset($_GET['msg']) && $_GET['msg'] == 'statusupdated') { $msg = 'Order status updated successfully!'; }

    $msg = $fmsg = "";
if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'paysent') { $msg = 'Payment link generated successfully!'; }
if(isset($_GET['paycancelmsg']) && $_GET['paycancelmsg'] == 'success') { $msg = 'Payment link Cancelled successfully!'; }

    if(isset($_GET['paycancel'])) {
        $paycancel       = $_GET['paycancel'];
        $reqUniqueID     = $_GET['reqUniqueID'];
        $paycancelupdate = $mysqli->query("UPDATE stripe_transaction SET transactionFlag=0 WHERE actualOrderUniqueID='$reqUniqueID' AND paymentFor='order'");
        $date            = date('Y-m-d h:i:s');
        $chefID          = $_SESSION['pfd-details']['userID'];
        $trackpayAmount = $_GET['amt'];
        $track = $mysqli->query("INSERT INTO track_payment (trackpayBy, trackpayFor, trackpayBKORUniqueID, trackpayStripeID, trackpayAmount, trackpayAction, trackpayAddedBy, trackpayCreatedDate, trackpayFlag) VALUES ('Chef', 'Order', '$reqUniqueID' ,'$paycancel', '$trackpayAmount', 'Cancelled' , '$chefID', '$date', '1')");
        if($paycancelupdate == true) {
            $bookingSql       = $mysqli->query("SELECT * FROM booking_orders WHERE orderUniqueID LIKE '$reqUniqueID'");
            $bookingRow       = mysqli_fetch_array($bookingSql);
            $customerID       = $bookingRow['customerID'];
            $customerSql      = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
            $customerRow      = mysqli_fetch_array($customerSql);
            $customerUsername = $customerRow['customerUsername'];
            $customerFullName = $customerRow['customerFirstName'].' '.$customerRow['customerLastName'];
            include('mc-payment-link-cancellation-booking-number.php');
            header("location:cg-manage-orders.php?paycancelmsg=success"); exit;
        }
        if($paycancelupdate == false) {
            header("location:cg-manage-orders.php?msg=failed"); exit;
        }
    } 


    if(isset($_GET['brequid']) && isset($_GET['msg']) && ($_GET['msg'] == 'cancelorder')) {
     $brequid = $_GET['brequid'];
     $delete  = $mysqli->query("UPDATE booking_orders SET bookingStatus='Cancelled' WHERE orderUniqueID LIKE '$brequid'");
     $date    = date('Y-m-d h:i:s');
     $track   = $mysqli->query(" INSERT INTO booking_order_status_track (statusupdateBookingID, statusupdateStatus, statusupdateBy, statusupdateDate) VALUES ('$brequid', 'Cancelled', 'Chef', '$date')");

           $reqUniqueID      = $brequid;

            $bookingSql       = $mysqli->query("SELECT * FROM booking_orders WHERE orderUniqueID LIKE '$brequid'");
            $bookingRow       = mysqli_fetch_array($bookingSql);
           
            $reqOtherDetails  = $bookingRow['reqOtherDetails'];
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

            include('mc-booking-cancellation-to-cust-booking-number.php'); //Chef Booking Cancellation - To Customer
            include('mc-booking-cancellation-by-chef-booking-number.php'); //Chef Booking cancellation - to Chef and Platesfull
            include('mc-booking-cancellation-by-pf-booking-number.php');

     header("Location: cg-manage-orders.php?msg=cancelordersuccess"); exit;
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

                <!-- Manage Individual Dish -->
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

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <h3 class="p-4 fw-semibold">Manage Orders</h3>
                                    <div class="card-datatable table-responsive mb-5">
                                        <table id="manage-orders-tbl" class="datatables-order table border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-nowrap" style="text-transform: none;">S.No</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Action</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Order Status</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Payment Status</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Order ID</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Booking ID</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Customer Name</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Booking Amount</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Paid Date</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Event Type</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Date & Time</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Cancelled Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $oi = 1;
                                                   $chefID = $_SESSION['pfd-details']['userID'];
                                                    $bookingSql = $mysqli->query("SELECT * FROM booking_orders WHERE reqFlag=1 AND chefID='$chefID' ORDER BY orderID DESC");
                                                    $bookingCount = mysqli_num_rows($bookingSql);
                                                    if($bookingCount > 0) {
                                                    while($bookingRow = mysqli_fetch_array($bookingSql)) {
                                                        $orderID                  = $bookingRow['orderID'];
                                                         $orderUniqueID            = $bookingRow['orderUniqueID'];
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
                                                        $reqEventTime           = $bookingRow['reqEventTime'];
                                                        $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$reqEventTime'");
                                                        $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
                                                        $reqEventTimeShow       = substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4); 
                                                        //$preferredtimeofworkRow['preferredtimeofworkName']; 

                                                       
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

                                                        $paidAmount = $bookingRow['paidAmount'];
                                                        $bookingStatus           = $bookingRow['bookingStatus'];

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

                                                     $stripTransactionID = $bookingRow['stripTransactionID'];
                                                     $paySql             = $mysqli->query("SELECT * FROM stripe_transaction WHERE stripTransactionID='$stripTransactionID'");
                                                     $payRow             = mysqli_fetch_array($paySql);
                                                     $transactionDate = $payRow['transactionDate'];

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

                                                    $bookingStatus = $bookingRow['bookingStatus'];
                                                    $odcancelledStatusupdateBy  = $odcancelledStatusupdateDate = $odcancelledStatusupdateShow = '';
                                                    if($bookingStatus == 'Cancelled') {
                                                        $odcancelledSql = $mysqli->query("SELECT * FROM booking_order_status_track WHERE statusupdateBookingID='$orderUniqueID' AND statusupdateStatus='Cancelled'");
                                                        $odcancelledRow = mysqli_fetch_array($odcancelledSql); 
                                                        $odcancelledStatusupdateBy  = $odcancelledRow['statusupdateBy'];
                                                        $odcancelledStatusupdateDate = $odcancelledRow['statusupdateDate'];
                                                        $odcancelledStatusupdateShow = $odcancelledStatusupdateDate.' By '.$odcancelledStatusupdateBy;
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
                                                    <td style="font-size: small;"><?php echo $oi; ?></td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                                <i class="ti ti-dots-vertical"></i>
                                                            </button>
                                                            <div class="dropdown-menu">
                                                             <?php   $paySql1   = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND actualOrderUniqueID LIKE '$orderUniqueID'");
                                                            $payCount1 = mysqli_num_rows($paySql1); 
                                                            if($payCount1 == 0 && $bookingStatus != 'Cancelled') { ?>

                                                                <a class="dropdown-item" href="cg-generate-payment-link.php?type=order&ouid=<?php echo $orderUniqueID; ?>"><i class="ti ti-money me-1"></i>Generate Payment Link</a>

                                                                <?php } ?>
                                                                <?php if($bookingStatus == 'Pending' || $bookingStatus == 'Active') { ?>
                                                                <a class="dropdown-item" href="cg-update-order.php?oid=<?php echo $orderID; ?>"><i class="ti ti-list-check me-1"></i> Update</a><?php } ?>
                                                                <?php if($bookingStatus == 'Cancelled') { ?>
                                                                <a class="dropdown-item" style="cursor: not-allowed;"><i class="ti ti-list-check me-1"></i> Update</a><?php } ?>
                                                                <?php if($bookingStatus == 'Completed') { ?>
                                                                <a class="dropdown-item" href="cg-update-order.php?oid=<?php echo $orderID; ?>"><i class="ti ti-list-check me-1"></i> View </a><?php } ?>
                                                                 <?php if($bookingStatus == 'Pending' && $cancelShow1 == 1) { ?>
                                                                <a class="dropdown-item txtSmall" onclick="return confirm('Are you sure you want to cancel this order?');" href="cg-manage-orders.php?brequid=<?php echo $orderUniqueID; ?>&msg=cancelorder"><i class="ti ti-trash me-1"></i> Cancel Order</a><?php } ?>

                                                                 <?php if($transactionPaymentStatus1 == 'Success') { ?>
                                                                 <a class="dropdown-item txtSmall" target="_blank" href="../invoice.php?brequid=<?php echo $reqUniqueID; ?>&orderuid=<?php echo $orderUniqueID; ?>&type=order"><i class="ti ti-printer me-1"></i> Download Invoice</a>
                                                                <?php } ?>


                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td style="font-size: small;"><span class="badge bg-label-<?php echo $colorLabel; ?> me-1"><?php echo $bookingStatus; ?></span></td>

                                                    <td>
                                                        <?php if($payCount1 == 0) {?>
                                                                <span class="badge bg-label-primary me-1 txtSmall">No Payment initiated</span>
                                                            <?php } ?>

                                                         <?php  if($payCount1 == 1) { 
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
                                                             <span style="font-size: small;">Payment link created for $<?php echo $chefAmount1;?> on <?php echo $transactionCreatedDate1;?>
                                                            <?php if($chefNotes1 != '') { ?><br> Notes : <?php echo $chefNotes1; } else { echo '-'; } ?>
                                                            <br><span class="badge bg-label-<?php echo $statusColor11; ?> me-1 txtSmall"><?php echo $transactionPaymentStatus1; ?></span>

                                                            <?php  if($payCount1 == 1 && $transactionPaymentStatus1 == 'Pending') { ?>
                                                             <br><span class="badge bg-label-danger mt-1"><a class="text-danger" style="font-size: 0.75rem;" onclick="return confirm('Are you sure you want to cancel this payment?');"  href="cg-manage-orders.php?paycancel=<?php echo $stripTransactionID1; ?>&reqUniqueID=<?php echo $orderUniqueID; ?>&amt=<?php echo $chefAmount1; ?>">Click here to Cancel Payment Link</a></span>   <?php } ?>

                                                             <?php } ?>
                                                    </td>

                                                    <td style="font-size: small;"><?php echo $orderUniqueID; ?></td>
                                                    <td style="font-size: small;"><?php echo $reqUniqueID; ?></td>
                                                    <td style="font-size: small;"><?php echo $customerFirstName; ?></td>
                                                    <td style="font-size: small;">$<?php echo $paidAmount; ?></td>
                                                    <td style="font-size: small;"><?php echo $transactionDate; ?></td>
                                                    <td style="font-size: small;"><?php echo $reqEventType; ?></td>
                                                    <td style="font-size: small;"><?php echo $reqEventDates; ?> : <?php echo $reqEventTimeShow; ?></td>
                                                    <td style="font-size: small;"><?php echo $odcancelledStatusupdateShow; ?></td>
                                                </tr>
                                                 <?php $oi++; } } ?>
                                            </body>
                                        </table>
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
    <script src="../js/datatables.min.js"></script>
    <script>
    /*
        $('#sample-menu-tbl').DataTable({
            dom: 'Bftip',
            buttons: [
                'copy', 'excel', 'pdf'
            ]
        });
    */

        new DataTable('#manage-orders-tbl', {
            layout: {
                topStart: {
                    buttons: [
                        'pageLength'
                    ]
                }
            }
        });

    </script>
    <!---->

</body>
</html>
