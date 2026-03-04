<?php
    include('include-config.php');
    $pageTitle = 'Chef Dashboard - Manage Bookings'; 

    $msg = $fmsg = ""; 
    if(isset($_GET['delmsg']) && $_GET['delmsg'] == 'deleted') { $msg = 'Booking request cancelled successfully!'; }
    if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }
    if(isset($_GET['msg']) && $_GET['msg'] == 'noedit') { $fmsg = 'Booking not found!'; }

    if(isset($_GET['msg']) && $_GET['msg'] == 'copydone') { $msg = 'Booking created successfully!'; }
    if(isset($_GET['fmsg']) && $_GET['fmsg'] == 'copyfailed') { $fmsg = 'Something went wrong.Try again!'; } 
    if(isset($_GET['fmsg']) && $_GET['fmsg'] == 'invalid') { $fmsg = 'Something went wrong.Try again!'; } 
    
    if(isset($_GET['did'])) {
          $did      = $_GET['did']; 
          $brequid  = $_GET['brequid']; 
          $delete   = $mysqli->query("UPDATE booking_request SET reqChefStatus='Cancelled' WHERE reqID=$did");
          $date     = date('Y-m-d h:i:s');
          $track    = $mysqli->query("INSERT INTO booking_status_track (statusupdateBookingID, statusupdateStatus, statusupdateBy, statusupdateDate) VALUES ('$brequid', 'Cancelled', 'Chef', '$date')");
        if($delete == true) {

            $bookingSql       = $mysqli->query("SELECT * FROM booking_request WHERE reqID=$did");
            $bookingRow       = mysqli_fetch_array($bookingSql);
            $reqUniqueID      = $bookingRow['reqUniqueID'];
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
             $chefLastName    = $chefRow['chefLastName'];

            include('mc-booking-cancellation-to-cust-booking-number.php'); //Chef Booking Cancellation - To Customer
            include('mc-booking-cancellation-by-chef-booking-number.php'); //Chef Booking cancellation - to Chef and Platesfull
            include('mc-booking-cancellation-by-pf-booking-number.php');

            header("location:cg-manage-bookings.php?delmsg=deleted");
        }
    }
?>
<!doctype html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact layout-menu-collapsed" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template">

<?php include('include-header.php'); ?>
<style>
    table tr td h4, h5 { font-size: 0.8rem; }
</style>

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
                                    <h3 class="p-4 fw-semibold">Manage Bookings</h3>
                                    <div class="card-datatable table-responsive mb-5">
                                        <table id="booking-list-tbl" class="datatables-order table border-top">
                                            <thead>
                                                <tr>
                                                    <th style="text-transform: none; white-space: nowrap;">S.No</th>
                                                    <th style="text-transform: none; white-space: nowrap;">Actions</th>
                                                    <th style="text-transform: none; white-space: nowrap;">Booking Status</th>
                                                    <th style="text-transform: none; white-space: nowrap;">Payment Status</th>
                                                    <th style="text-transform: none; white-space: nowrap;">Booking ID</th>
                                                    <th style="text-transform: none; white-space: nowrap;">Customer Details</th>
                                                    <th style="text-transform: none; white-space: nowrap;">Event Type</th>
                                                    <th style="text-transform: none; white-space: nowrap;">Menu Preference</th>
                                                    <!-- <th style="text-transform: none;">Experience</th> -->
                                                    <th style="text-transform: none; white-space: nowrap;">Location</th>
                                                    <!-- <th style="text-transform: none;">Dates Requested</th> -->
                                                    <th style="text-transform: none; white-space: nowrap;">Event Date/Time</th>
                                                    <th style="text-transform: none; white-space: nowrap;">Guests</th>
                                                    <th style="text-transform: none; white-space: nowrap;">Estimate Cost</th>
                                                    <th style="text-transform: none; white-space: nowrap;">Estimate Duration</th>
                                                    <th style="text-transform: none; white-space: nowrap;">Other Details</th>
                                                    <th style="text-transform: none; white-space: nowrap;">Booking Date</th>
                                                    <th style="text-transform: none; white-space: nowrap;">Cancelled Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php $bi = 1;
                                               $chefID       = $_SESSION['pfd-details']['userID'];
                                               $bookingSql   = $mysqli->query("SELECT * FROM booking_request WHERE reqFlag=1 AND chefID='$chefID'  ORDER BY reqID DESC");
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

                                                         $reqEventLocation = $bookingRow['reqEventLocation'];
                                                         $pincodeSql       = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$reqEventLocation' AND postalcodeFlag=1");
                                                         $pincodeRow       = mysqli_fetch_array($pincodeSql); 
                                                         $pincodeName  = $pincodeRow['postalcodeName'];
                                                         $postalcodeArea   = $pincodeRow['postalcodeArea']; 

                                                        $reqEventDates          = $bookingRow['reqEventDates'];
                                                        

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
                                                    if($reqEventType == 'Party Menu') { 
                                                         $reqEventMenuDetailsArr = json_decode($reqEventMenuDetails,TRUE); 
                                                         $menuPreference         = $reqEventMenuDetailsArr['menudetails'];
                                                         $waitstaff         = $reqEventMenuDetailsArr['waitstaff'];
                                                         $waitstaffamount         = $reqEventMenuDetailsArr['waitstaffamount'];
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
                                                <td><?php echo $bi; ?></td>
                                                <td>
                                                    <div class="dropdown">
                                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                            <i class="ti ti-dots-vertical"></i>
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <a class="dropdown-item" href="cg-booking-details.php?brequid=<?php echo $reqUniqueID; ?>"><i class="ti ti-eye me-1"></i> View</a>

                                                            <?php if($reqEventType == 'Individual Menu') { ?>
                                                            <a class="dropdown-item"  onclick="return confirm('Are you sure you want to confirm this copied booking?');" href="cg-booking-confirmation.php?buid=<?php echo $reqUniqueID; ?>&msg=confirmation"><i class="ti ti-copy me-1"></i> Copy Booking</a>
                                                             <!-- <a class="dropdown-item" href="#"><i class="ti ti-copy me-1"></i> Copy Booking</a> -->
                                                             <?php } ?>
                                                            

                                                            <?php if($cancelShow == 1 && $reqChefStatus != 'Cancelled' && $reqChefStatus != 'Declined') { ?>
                                                            <a class="dropdown-item" onclick="return confirm('Are you sure you want to cancel this booking?');" href="cg-manage-bookings.php?did=<?php echo $reqID; ?>&brequid=<?php echo $reqUniqueID; ?>"><i class="ti ti-trash me-1"></i> Cancel</a> <?php } ?>

                                                             <?php if($transactionPaymentStatus == 'Success') { ?>
                                                                 <a class="dropdown-item txtSmall" target="_blank" href="../invoice.php?brequid=<?php echo $reqUniqueID; ?>&type=booking"><i class="ti ti-printer me-1"></i> Download Invoice</a>
                                                               <?php } ?>

                                                        </div>
                                                    </div>
                                                </td>
                                                <td style="font-size: small;">
                                                    <?php if($reqChefStatus == 'Accepted') { echo '<span class="badge bg-label-success me-1">'.$reqChefStatus.'</span>'; }
                                                    if($reqChefStatus == 'Declined') { echo '<span class="badge bg-label-danger me-1">'.$reqChefStatus.'</span>'; } if($reqChefStatus == 'Cancelled') { echo '<span class="badge bg-label-danger me-1">'.$reqChefStatus.'</span>'; }
                                                    else if($reqChefStatus == 'Pending') { echo '<span class="badge bg-label-warning me-1">'.$reqChefStatus.'</span>'; } ?>
                                                </td>
                                                
                                            <?php if($reqChefStatus != 'Accepted') { ?>
                                                <td style="white-space: nowrap;"><small>Link Not Generated / <span class="badge bg-label-warning me-1">Pending</span></small></td>
                                            <?php  } ?>

                                            <?php if($reqChefStatus == 'Accepted') { 
                                                  $paySql = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND orderUniqueID LIKE '$reqUniqueID' AND actualOrderID=0");
                                                    $payCount = mysqli_num_rows($paySql); 

                                                if($payCount == 0) { ?>
                                                  <td style="white-space: nowrap;"><small>Link Not Generated / <span class="badge bg-label-warning me-1">Pending</span></small></td>
                                                 <?php } ?>

                                            <?php  if($payCount > 0) { 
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
                                                <td style="white-space: nowrap;"><small>Payment link created for $<?php echo $chefAmountNoSplit;?><br> on <?php echo $transactionCreatedDate; ?><br> 
                                                <span class="badge bg-label-<?php echo $statusColor1; ?> me-1"><?php echo $transactionPaymentStatus; ?></span></small></td> 
                                                 <?php } ?>
                                              <?php } ?> 

                                                <td style="font-size: small;"><?php echo $reqUniqueID; ?></td>
                                                <td style="font-size: small;"><?php echo $customerFirstName; ?> <?php echo $customerLastName; ?></td>
                                                <td style="font-size: small;"><?php echo $reqEventType; ?></td>
                                                <td style="font-size: small; white-space: nowrap;"><?php if($reqEventType == 'Cooking Class' || $reqEventType == 'Individual Menu' || $reqEventType == 'Party Menu') { echo $menuPreference; } else { echo '-'; } ?></td>
                                                <!-- <td style="font-size: small;"><?php echo $reqEventExperience; ?></td> -->
                                                <td style="font-size: small;"><?php echo $pincodeName; ?></td>
                                                 <!-- <td style="font-size: small;"><?php  foreach($reqEventDatesArr as $reqEventDatesArrVal) { echo $reqEventDatesArrVal.'<br>'; } ?></td> -->
                                                <td style="font-size: small;"><?php echo $reqEventTimeShow; ?></td>
                                                <td style="font-size: small;"><?php echo $reqEventGuest; ?></td>
                                               
                                                <?php  if($reqEventType == 'Cooking Class' || $reqEventType == 'Individual Menu' || $reqEventType == 'Party Menu') { ?>
                                                <?php if($reqEventType == 'Individual Menu' || $reqEventType == 'Party Menu') { ?>
                                                 <td><small>$<?php echo $reqEventEstActual; ?></small></td><?php } ?>

                                                 <?php if($reqEventType == 'Cooking Class') { ?>
                                                 <td><small>$<?php echo $reqEventEstFrom; ?> to $<?php echo $reqEventEstTo; ?></small></td><?php } ?>

                                                <td><small><?php if($reqEventType == 'Individual Menu' || $reqEventType == 'Cooking Class') { echo $reqEventDurationFrom.' to '.$reqEventDurationTo.' hours'; }  else if($reqEventType == 'Party Menu') { echo $reqEventActualDuration.' minutes'; } else { echo '-'; } ?></small></td>
                                               <?php } ?>

                                               <?php  if($reqEventType != 'Cooking Class' && $reqEventType != 'Individual Menu' && $reqEventType != 'Party Menu') { ?>
                                                <td><small>$<?php echo $reqEventEstActual; ?></small></td>
                                                <td><small><?php if($reqEventHours > 6) { echo '6+'; } else if($reqEventHours <= 6) { echo $reqEventHours; } ?> hour(s)</small></td>
                                               <?php } ?>

                                                <td style="font-size: small;"><?php echo $reqOtherDetails; ?></td>
                                                <td style="font-size: small;"><?php echo $reqCreatedDate; ?></td>
                                                <td style="font-size: small;"><?php echo $cancelledStatusupdateShow; ?></td>
                                            </tr>
                                            <?php $bi++; } } ?>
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

        new DataTable('#booking-list-tbl', {
            layout: {
                topStart: {
                    buttons: [
                        'pageLength',
                        fixedColumns: true,
                        // {
                        //     extend: 'excelHtml5',
                        //     exportOptions: {
                        //         columns: ':visible'
                        //     }
                        // },
                        // {
                        //     extend: 'pdfHtml5',
                        //     exportOptions: {
                        //         columns: [0, 1, 2]
                        //     }
                        // },
                        'colvis'
                    ]
                }
            }
        });

    </script>
    <!---->

</body>
</html>
