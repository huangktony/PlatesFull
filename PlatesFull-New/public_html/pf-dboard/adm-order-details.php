<?php
    include('include-config.php');
    $pageTitle = 'Order Details | Admin Dashboard';

        if(isset($_GET['oid'])) {
        $orderID      = $_GET['oid'];
        $bookingSql   = $mysqli->query("SELECT * FROM booking_orders WHERE reqFlag=1 AND orderID='$orderID'");
        $bookingCount = mysqli_num_rows($bookingSql);
        if($bookingCount == 0) {
             header("location:adm-manage-orders.php?msg=noedit");
        }
        if($bookingCount == 1) {
            $bookingRow             = mysqli_fetch_array($bookingSql);
            $reqID                  = $bookingRow['reqID']; 
             $orderUniqueID         = $bookingRow['orderUniqueID'];
            $reqUniqueID            = $bookingRow['reqUniqueID'];
            $customerID             = $bookingRow['customerID'];
            $customerSql            = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
            $customerRow            = mysqli_fetch_array($customerSql);
            $customerFirstName      = $customerRow['customerFirstName'];
            $customerLastName       = $customerRow['customerLastName'];


            $chefID                 = $bookingRow['chefID'];
            $chefSql                = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
            $chefRow                = mysqli_fetch_array($chefSql);
            $chefFirstName          = $chefRow['chefFirstName'];
            $chefFirstNameUrl       = str_replace(' ', '-', strtolower($chefFirstName));
            $chefUniqueID           = $chefRow['chefUniqueID'];
            $reqEventType           = $bookingRow['reqEventType'];

            $paidAmount             = $bookingRow['paidAmount'];

            $reqEventLocation       = $bookingRow['reqEventLocation'];
            $pincodeSql             = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$reqEventLocation' AND postalcodeFlag=1");
            $pincodeRow             = mysqli_fetch_array($pincodeSql); 
            $pincodeName            = $pincodeRow['postalcodeName'];

            $reqEventAddressline1   = trim($bookingRow['reqEventAddressline1']);
            $reqEventAddressline2   = trim($bookingRow['reqEventAddressline2']);
            $reqEventCityName           = trim($bookingRow['reqEventCityName']);
            $reqEventState          = trim($bookingRow['reqEventState']);
            $eventstateSql          = $mysqli->query("SELECT * FROM sm_state WHERE stateID=$reqEventState");
            $eventstateRow          = mysqli_fetch_array($eventstateSql);
            $eventstateNameVal      = $eventstateRow['stateName'];
            $reqEventAddress        = '';
            $reqEventAddress        .= $reqEventAddressline1.'<br>';
            $reqEventAddress        .= $reqEventAddressline2.'<br>';
            $reqEventAddress        .= $reqEventCityName.' - '.$pincodeName.'<br>';
            $reqEventAddress        .= $eventstateNameVal;

           $stripTransactionID = $bookingRow['stripTransactionID'];
           $paySql             = $mysqli->query("SELECT * FROM stripe_transaction WHERE stripTransactionID='$stripTransactionID'");
           $payRow             = mysqli_fetch_array($paySql);
           $transactionDate    = $payRow['transactionModifiedDate'];
           $transactionDate    = date_create($transactionDate); 
           $transactionDate    = date_format($transactionDate, 'Y-m-d h:i A');

            $reqEventDates          = $bookingRow['reqEventDates'];
            $reqEventTime           = $bookingRow['reqEventTime'];
            $reqEventTimeShow       = '';
            $reqEventTime           = $bookingRow['reqEventTime'];
            $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$reqEventTime'");
            $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
            $reqEventTimeShow       = substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4); 

                if($bookingRow['preEventDetails'] != '') {
                    $preEventDetailsArr = json_decode($bookingRow['preEventDetails'], TRUE);
                    $preEventImg1       = $preEventDetailsArr[1];
                    $preEventImg2       = $preEventDetailsArr[2];
                    $preEventImg3       = $preEventDetailsArr[3];
                    $preEventImg4       = $preEventDetailsArr[4];
                    $preEventComments   = $preEventDetailsArr['pre-event-comments'];
                }
                if($bookingRow['postEventDetails'] != '') {
                    $postEventDetailsArr = json_decode($bookingRow['postEventDetails'], TRUE);
                    $postEventImg1       = $postEventDetailsArr[1];
                    $postEventImg2       = $postEventDetailsArr[2];
                    $postEventImg3       = $postEventDetailsArr[3];
                    $postEventImg4       = $postEventDetailsArr[4];
                    $postEventComments   = $postEventDetailsArr['post-event-comments'];
                }

                 $bookingStatus = $bookingRow['bookingStatus'];
                $odcancelledStatusupdateBy  = $odcancelledStatusupdateDate = $odcancelledStatusupdateShow = '';
                if($bookingStatus == 'Cancelled') {
                    $odcancelledSql = $mysqli->query("SELECT * FROM booking_order_status_track WHERE statusupdateBookingID='$orderUniqueID' AND statusupdateStatus='Cancelled'");
                    $odcancelledRow = mysqli_fetch_array($odcancelledSql); 
                    $odcancelledStatusupdateBy  = $odcancelledRow['statusupdateBy'];
                    $odcancelledStatusupdateDate = $odcancelledRow['statusupdateDate'];
                    $odcancelledStatusupdateShow = $odcancelledStatusupdateDate.' By '.$odcancelledStatusupdateBy;
                }  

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
                        <div class="row mb-5">
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="row">
                                    <div class="col-lg-12 mb-4">
                                        <a href="adm-manage-orders.php"><h6 class="text-warning mb-3"><< back to all orders listing</h6></a>
                                        <!-- Booking Details -->
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <h4 class="mb-3">Order Details</h4>
                                                <ul class="list-unstyled mb-4 mt-3">
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Order ID :</span> 
                                                        <span class="col-8"><?php echo $orderUniqueID; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Booking ID :</span> 
                                                        <span class="col-8"><?php echo $reqUniqueID; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Customer Name :</span> 
                                                        <span class="col-8"><?php echo $customerFirstName; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Chef Name :</span> 
                                                        <span class="col-8"><a href='<?php echo $pgl_chef_profile; ?>/<?php echo $chefFirstNameUrl; ?>/<?php echo $chefUniqueID; ?>' target="_blank"><?php echo $chefFirstName; ?></a></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Event Address:</span> 
                                                        <span class="col-8"><?php echo $reqEventAddress; ?> <br> <?php echo $pincodeName; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Event Type:</span> 
                                                        <span class="col-8"><?php echo $reqEventType; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Date & Time:</span> 
                                                        <span class="col-8"><?php echo $reqEventDates; ?> : <?php echo $reqEventTimeShow; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Amount Paid :</span> 
                                                        <span class="col-8">$<?php echo $paidAmount; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Date Paid:</span> 
                                                        <span class="col-8"><?php echo $transactionDate; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Order Status:</span> 
                                                        <span class="col-8"><?php echo $bookingStatus; ?></span>
                                                    </li>
                                                     <?php if($bookingStatus == 'Cancelled') { ?>
                                                   <li class="d-flex align-items-center mb-3">
                                                    <span class="fw-bold col-4 mx-2">Cancelled Date :</span>
                                                    <span class="col-8"><?php echo $odcancelledStatusupdateShow; ?></span>
                                                </li>
                                                <?php } ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6 mb-4">
                                <!-- Pre-Details -->
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="mb-4">Pre-event Update Info</h5>
                                        <div class="row mb-3">
                                        <?php if ($preEventImg1 != '') { ?>
                                            <div class="col-lg-6 col-12 mb-3">
                                                <span class="fw-normal col-4 mx-2">Pre-Event Image #1:</span> 
                                                <span class="col-8">
                                                    <a href="<?php echo $orderImagesFolder; ?>/<?php echo $preEventImg1; ?>" data-toggle="lightbox" data-caption="Pre-Event Image #1">
                                                        <img class="img-thumbnail" src="<?php echo $orderImagesFolder; ?>/<?php echo $preEventImg1; ?>" alt="Platesfull">
                                                    </a>
                                                </span>
                                            </div>
                                            <?php } ?>
                                        <?php if ($preEventImg2 != '') { ?>
                                            <div class="col-lg-6 col-12 mb-3">
                                                <span class="fw-normal col-4 mx-2">Pre-Event Image #2:</span> 
                                                <span class="col-8">
                                                    <a href="<?php echo $orderImagesFolder; ?>/<?php echo $preEventImg2; ?>" data-toggle="lightbox" data-caption="Pre-Event Image #1">
                                                        <img class="img-thumbnail" src="<?php echo $orderImagesFolder; ?>/<?php echo $preEventImg2; ?>" alt="Platesfull">
                                                    </a>
                                                </span>
                                            </div>
                                            <?php } ?>
                                        <?php if ($preEventImg3 != '') { ?>
                                            <div class="col-lg-6 col-12 mb-3">
                                                <span class="fw-normal col-4 mx-2">Pre-Event Image #3:</span> 
                                                <span class="col-8">
                                                    <a href="<?php echo $orderImagesFolder; ?>/<?php echo $preEventImg3; ?>" data-toggle="lightbox" data-caption="Pre-Event Image #1">
                                                        <img class="img-thumbnail" src="<?php echo $orderImagesFolder; ?>/<?php echo $preEventImg3; ?>" alt="Platesfull">
                                                    </a>
                                                </span>
                                            </div>
                                            <?php } ?>
                                        <?php if ($preEventImg4 != '') { ?>
                                            <div class="col-lg-6 col-12 mb-3">
                                                <span class="fw-normal col-4 mx-2">Pre-Event Image #4:</span> 
                                                <span class="col-8">
                                                    <a href="<?php echo $orderImagesFolder; ?>/<?php echo $preEventImg4; ?>" data-toggle="lightbox" data-caption="Pre-Event Image #1">
                                                        <img class="img-thumbnail" src="<?php echo $orderImagesFolder; ?>/<?php echo $preEventImg4; ?>" alt="Platesfull">
                                                    </a>
                                                </span>
                                            </div>
                                            <?php } ?>
                                            <div class="col-lg-12 col-12 mb-3">
                                                <span class="fw-normal col-4 mx-2">Chef's Message:</span> 
                                                <span class="col-8"><?php echo $preEventComments; ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 mb-4">
                                <!-- Post-Details -->
                                <div class="card h-100">
                                    <div class="card-body">                                        
                                        <h5 class="mb-4">Post-event Update Info</h5>
                                        <div class="row mb-3">

                                        <?php if ($postEventImg1 != '') { ?>
                                            <div class="col-lg-6 col-12 mb-3">
                                                <span class="fw-normal col-4 mx-2">Post-Event Image #1:</span> 
                                                <span class="col-8">
                                                   <a href="<?php echo $orderImagesFolder; ?>/<?php echo $postEventImg1; ?>" data-toggle="lightbox" data-caption="Post-Event Image #1">
                                                        <img class="img-thumbnail" src="<?php echo $orderImagesFolder; ?>/<?php echo $postEventImg1; ?>" alt="Platesfull">
                                                    </a>
                                                </span>
                                            </div>
                                            <?php } ?>
                                        <?php if ($postEventImg2 != '') { ?>
                                            <div class="col-lg-6 col-12 mb-3">
                                                <span class="fw-normal col-4 mx-2">Post-Event Image #2:</span> 
                                                <span class="col-8">
                                                    <a href="<?php echo $orderImagesFolder; ?>/<?php echo $postEventImg2; ?>" data-toggle="lightbox" data-caption="Post-Event Image #1">
                                                        <img class="img-thumbnail" src="<?php echo $orderImagesFolder; ?>/<?php echo $postEventImg2; ?>" alt="Platesfull">
                                                    </a>
                                                </span>
                                            </div>
                                            <?php } ?>
                                        <?php if ($postEventImg3 != '') { ?>
                                            <div class="col-lg-6 col-12 mb-3">
                                                <span class="fw-normal col-4 mx-2">Post-Event Image #3:</span> 
                                                <span class="col-8">
                                                    <a href="<?php echo $orderImagesFolder; ?>/<?php echo $postEventImg3; ?>" data-toggle="lightbox" data-caption="Post-Event Image #1">
                                                        <img class="img-thumbnail" src="<?php echo $orderImagesFolder; ?>/<?php echo $postEventImg3; ?>" alt="Platesfull">
                                                    </a>
                                                </span>
                                            </div>
                                            <?php } ?>
                                        <?php if ($postEventImg4 != '') { ?>
                                            <div class="col-lg-6 col-12 mb-3">
                                                <span class="fw-normal col-4 mx-2">Post-Event Image #4:</span> 
                                                <span class="col-8">
                                                    <a href="<?php echo $orderImagesFolder; ?>/<?php echo $postEventImg4; ?>" data-toggle="lightbox" data-caption="Post-Event Image #1">
                                                        <img class="img-thumbnail" src="<?php echo $orderImagesFolder; ?>/<?php echo $postEventImg4; ?>" alt="Platesfull">
                                                    </a>
                                                </span>
                                            </div>
                                            <?php } ?>
                                            <div class="col-lg-12 col-12 mb-3">
                                                <span class="fw-normal col-4 mx-2">Chef's Message:</span> 
                                                <span class="col-8"><?php echo $postEventComments; ?></span>
                                            </div>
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
                </div>

            </main>
            <!---->
        </div>
    </div>

    <?php include('include-scripts.php'); ?>
    
    <!-- Page JS -->
    <script src="../js/app-ecommerce-order-list.js"></script>
    <script src="../js/dashboard.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bs5-lightbox@1.8.3/dist/index.bundle.min.js"></script>
    <!---->

</body>
</html>
