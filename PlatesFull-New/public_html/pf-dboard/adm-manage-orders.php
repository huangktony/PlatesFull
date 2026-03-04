<?php
    include('include-config.php');
    $pageTitle = 'Admin Dashboard - Manage Orders';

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
        $track = $mysqli->query("INSERT INTO track_payment (trackpayBy, trackpayFor, trackpayBKORUniqueID, trackpayStripeID, trackpayAmount, trackpayAction, trackpayAddedBy, trackpayCreatedDate, trackpayFlag) VALUES ('Admin', 'Order', '$reqUniqueID' ,'$paycancel', '$trackpayAmount', 'Cancelled' , '$chefID', '$date', '1')");
        if($paycancelupdate == true) {
            $bookingSql       = $mysqli->query("SELECT * FROM booking_orders WHERE orderUniqueID LIKE '$reqUniqueID'");
            $bookingRow       = mysqli_fetch_array($bookingSql);
            $customerID       = $bookingRow['customerID'];
            $customerSql      = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
            $customerRow      = mysqli_fetch_array($customerSql);
            $customerUsername = $customerRow['customerUsername'];
            $customerFullName = $customerRow['customerFirstName'].' '.$customerRow['customerLastName'];
            include('mc-payment-link-cancellation-booking-number.php');
            header("location:adm-manage-orders.php?paycancelmsg=success"); exit;
        }
        if($paycancelupdate == false) {
            header("location:adm-manage-orders.php?msg=failed"); exit;
        }
    } 


?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="horizontal-menu-template-no-customizer">

<?php include('include-header.php'); ?>

<body>

    <div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
        <div class="layout-container">

            <!-- Navbar -->
           <?php include('include-adm-navbar.php'); ?>
            <!---->

            <!-- Main Layout -->
            <main class="layout-page">
                <div class="content-wrapper">
                
                    <!-- Topbar Menu -->
                   <?php include('include-adm-sidebar.php'); ?>
                    <!---->
                
                    <!-- Admin Dashboard -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <h3 class="p-4 fw-semibold">Manage Orders</h3>
                                    <div class="card-datatable table-responsive mb-5">
                                        <table id="manage-orders-tbl" class="datatables-order table border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-nowrap" style="text-transform: none;">S.No</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Actions</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Order Status</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Payment Status</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Order ID</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Booking ID</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Customer</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Chef</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Event Date & Time</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Booking Amount</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Paid Date</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Event Type</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Cancelled Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                 <?php
                                                    $oi = 1;
                                                    $bookingSql = $mysqli->query("SELECT * FROM booking_orders WHERE reqFlag=1 ORDER BY orderID DESC");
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
                                                      $transactionDate = $payRow['transactionModifiedDate'];
                                               $transactionDate = date_create($transactionDate); 
                                               $transactionDate = date_format($transactionDate, 'Y-m-d h:i A');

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
                                                                <a class="dropdown-item" href="adm-generate-payment-link.php?type=order&ouid=<?php echo $orderUniqueID; ?>"><i class="ti ti-money me-1"></i>Generate Payment Link</a>
                                                                <?php } ?>

                                                                <a class="dropdown-item" href="adm-order-details.php?oid=<?php echo $orderID; ?>"><i class="ti ti-eye me-1"></i> View</a>
                                                                <?php if($transactionPaymentStatus1 == 'Success') { ?>
                                                                 <a class="dropdown-item txtSmall" target="_blank" href="../invoice.php?brequid=<?php echo $reqUniqueID; ?>&orderuid=<?php echo $orderUniqueID; ?>&type=order"><i class="ti ti-printer me-1"></i> Download Invoice</a>
                                                                <?php } ?>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td style="font-size: small;"><span class="badge bg-label-<?php echo $colorLabel; ?> me-1"><?php echo $bookingStatus; ?></span></td>

                                                    <td style="font-size: small;">
                                                        <?php $paySql1   = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND actualOrderUniqueID LIKE '$orderUniqueID'");
                                                            $payCount1 = mysqli_num_rows($paySql1); 

                                                            if($payCount1 == 0) {?>
                                                                <span class="badge bg-label-primary me-1">No Payment initiated</span>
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
                                                            <br><span style="font-size: small;" class="badge bg-label-<?php echo $statusColor11; ?> me-1"><?php echo $transactionPaymentStatus1; ?></span>
                                                            <?php  if($payCount1 == 1 && $transactionPaymentStatus1 == 'Pending') { ?>
                                                             <br><span class="badge bg-label-danger mt-1"><a class="text-danger" style="font-size: 0.75rem;" onclick="return confirm('Are you sure you want to cancel this payment?');"  href="adm-manage-orders.php?paycancel=<?php echo $stripTransactionID1; ?>&reqUniqueID=<?php echo $orderUniqueID; ?>&amt=<?php echo $chefAmount1; ?>">Click here to Cancel Payment Link</a></span>   <?php } ?>

                                                             <?php } ?>
                                                    </td>
                                                    
                                                    <td style="font-size: small;"><?php echo $orderUniqueID; ?></td>
                                                    <td style="font-size: small;"><?php echo $reqUniqueID; ?></td>
                                                    <td style="font-size: small;"><?php echo $customerFirstName; ?></td>
                                                    <td style="font-size: small;"><?php echo $chefFirstName; ?></td>
                                                    <td style="font-size: small;"><?php echo $reqEventDates; ?> : <?php echo $reqEventTimeShow; ?></td>
                                                    <td style="font-size: small;">$<?php echo $paidAmount; ?></td>
                                                    <td style="font-size: small;"><?php echo $transactionDate; ?></td>
                                                    <td style="font-size: small;"><?php echo $reqEventType; ?></td>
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
                    <!---->

                <!-- Footer -->
                <?php include('include-footer.php'); ?>
                <!---->
                </div>

            </main>
            <!---->
        </div>
    </div>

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
