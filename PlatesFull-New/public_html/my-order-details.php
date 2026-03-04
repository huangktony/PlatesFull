<?php
    include('include-config.php');
    
    if(!$_SESSION['pf-customerDetails']) {
          header("Location: ".$pgl_user_login."/logintocontinue"); exit; 
    }

     if(isset($_GET['oid'])) {
        $orderUniqueID = $_GET['oid'];
        $customerID    = $_SESSION['pf-customerDetails']['customerID'];
        $bookingSql    = $mysqli->query("SELECT * FROM booking_orders WHERE reqFlag=1 AND orderUniqueID='$orderUniqueID' AND customerID='$customerID'");
        $bookingCount  = mysqli_num_rows($bookingSql);
        if($bookingCount == 0) {
             header("Location: ".$pgl_myaccount."/noorder"); exit;
        }
        if($bookingCount == 1) {
            $bookingRow             = mysqli_fetch_array($bookingSql);
             $orderUniqueID            = $bookingRow['orderUniqueID'];
            $reqID                  = $bookingRow['reqID']; 
            $reqUniqueID            = $bookingRow['reqUniqueID']; 
            $customerID             = $bookingRow['customerID'];
            $customerSql            = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
            $customerRow            = mysqli_fetch_array($customerSql);
            $customerFirstName      = $customerRow['customerFirstName'];
            $customerLastName       = $customerRow['customerLastName'];


            $chefID           = $bookingRow['chefID'];
            $chefSql          = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
            $chefRow          = mysqli_fetch_array($chefSql);
            $chefFirstName    = $chefRow['chefFirstName'];
            $chefFirstNameUrl = str_replace(' ', '-', strtolower($chefFirstName));
            $chefFirstNameUrl = clean($chefFirstNameUrl);
            $chefLastName     = $chefRow['chefLastName'];
            $chefLastNameUrl  = str_replace(' ', '-', strtolower($chefLastName)); 
            $chefLastNameUrl  = clean($chefLastNameUrl);
                                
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
            $reqEventAddress      = '';
        $reqEventAddress      .= $reqEventAddressline1.'<br>';
        $reqEventAddress      .= $reqEventAddressline2.'<br>';
        $reqEventAddress      .= $reqEventCityName.' - '.$pincodeName.'<br>';
        $reqEventAddress      .= $eventstateNameVal;

           $stripTransactionID = $bookingRow['stripTransactionID'];
           $paySql             = $mysqli->query("SELECT * FROM stripe_transaction WHERE stripTransactionID='$stripTransactionID'");
           $payRow             = mysqli_fetch_array($paySql);
           $transactionDate    = $payRow['transactionDate'];
           // $transactionDate    = date_create($transactionDate); 
           // $transactionDate    = date_format($transactionDate, 'Y-m-d h:i A');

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
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Customer Order Details | My Account | Platesfull</title>
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo $domainName; ?>/assets/img/logo/favicon.png">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Core CSS -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/assets/vendor/css/rtl/core.css" />
    <link rel="stylesheet" href="<?php echo $domainName; ?>/assets/vendor/css/rtl/theme-default.css" />
    <!---->
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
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
        <section class="section section-auth mb-5">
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
                        
                        <h4 class="text-muted mb-2">My Dashboard</h4>
                        <span style="font-size: medium"><< back to <a style="font-size: medium" href="<?php echo $pgl_myaccount; ?>">My Orders</a></span>
                        
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12">
                                <div class="row">
                                    <div class="col-lg-6 offset-lg-3">
                                        <!-- Order Details -->
                                        <div class="chef-details bg-white">
                                            <h5 class="mb-3">Order Details</h5>
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-id"></i>
                                                    <span class="fw-normal col-4 mx-2">Order ID:</span> 
                                                    <span class="col-8"><?php echo $orderUniqueID; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-id"></i>
                                                    <span class="fw-normal col-4 mx-2">Booking ID:</span> 
                                                    <span class="col-8"><?php echo $reqUniqueID; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-user"></i>
                                                    <span class="fw-normal col-4 mx-2">Chef Name:</span> 
                                                    <span class="col-8"><a href='<?php echo $pgl_chef_profile; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>' target="_blank"><?php echo $chefLastName; ?></a></span>
                                                </li>
                                            </ul>
                                            <small class="card-text text-uppercase">Event Details</small>
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-map-pin"></i>
                                                    <span class="fw-normal col-4 mx-2">Address:</span>
                                                    <span class="col-8"><?php echo $reqEventAddress; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-map-pin"></i>
                                                    <span class="fw-normal col-4 mx-2">Location:</span>
                                                    <span class="col-8"><?php echo $pincodeName; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-calendar-event"></i>
                                                    <span class="fw-normal col-4 mx-2">Event Type:</span>
                                                    <span class="col-8"><?php echo $reqEventType; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-users-group"></i>
                                                    <span class="fw-normal col-4 mx-2">Amount Paid:</span>
                                                    <span class="col-8">$<?php echo $paidAmount; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-users-group"></i>
                                                    <span class="fw-normal col-4 mx-2">Paid Date:</span>
                                                    <span class="col-8"><?php echo $transactionDate; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-calendar"></i>
                                                    <span class="fw-normal col-4 mx-2">Date & Time:</span>
                                                    <span class="col-8"><?php echo $reqEventDates; ?> : <?php echo $reqEventTimeShow; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-calendar"></i>
                                                    <span class="fw-normal col-4 mx-2">Order Status:</span>
                                                    <span class="col-8"><?php echo $bookingStatus; ?></span>
                                                </li>

                                                <?php if($bookingStatus == 'Cancelled') { ?>
                                                    <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-calendar"></i>
                                                    <span class="fw-normal col-4 mx-2">Cancelled Date :</span>
                                                    <span class="col-8"><?php echo $odcancelledStatusupdateShow; ?></span>
                                                </li>
                                                <?php } ?>
                                            </ul>
                                        </div>
                                        <!---->
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="chef-details bg-white">
                                    <h4 class="mb-4">Pre-Event Details</h4>
                                    <div class="row">
                                        <?php if ($preEventImg1 != '') { ?>
                                        <div class="col-lg-6 mb-4">
                                            <span class="fw-normal">Image #1:</span>
                                            <a href="<?php echo $orderImagesFolder; ?>/<?php echo $preEventImg1; ?>" data-toggle="lightbox" data-caption="Pre-Event Image #1">
                                                <img class="img-thumbnail" src="<?php echo $orderImagesFolder; ?>/<?php echo $preEventImg1; ?>" alt="Platesfull">
                                            </a>
                                        </div>
                                        <?php } ?>
                                        <?php if ($preEventImg2 != '') { ?>
                                        <div class="col-lg-6 mb-4">
                                            <span class="fw-normal">Image #2:</span>
                                            <a href="<?php echo $orderImagesFolder; ?>/<?php echo $preEventImg2; ?>" data-toggle="lightbox" data-caption="Pre-Event Image #2">
                                                <img class="img-thumbnail" src="<?php echo $orderImagesFolder; ?>/<?php echo $preEventImg2; ?>" alt="Platesfull">
                                            </a>
                                        </div>
                                        <?php } ?>
                                        <?php if ($preEventImg3 != '') { ?>
                                        <div class="col-lg-6 mb-4">
                                            <span class="fw-normal">Image #3:</span>
                                            <a href="<?php echo $orderImagesFolder; ?>/<?php echo $preEventImg3; ?>" data-toggle="lightbox" data-caption="Pre-Event Image #3">
                                                <img class="img-thumbnail" src="<?php echo $orderImagesFolder; ?>/<?php echo $preEventImg3; ?>" alt="Platesfull">
                                            </a>
                                        </div>
                                        <?php } ?>
                                        <?php if ($preEventImg4 != '') { ?>
                                        <div class="col-lg-6 mb-4">
                                            <span class="fw-normal">Image #4:</span>
                                            <a href="<?php echo $orderImagesFolder; ?>/<?php echo $preEventImg4; ?>" data-toggle="lightbox" data-caption="Pre-Event Image #4">
                                                <img class="img-thumbnail" src="<?php echo $orderImagesFolder; ?>/<?php echo $preEventImg4; ?>" alt="Platesfull">
                                            </a>
                                        </div>
                                    <?php } ?>
                                        <div class="col-lg-12 mb-4">
                                            <span class="fw-normal col-4 mx-2">Chef's Message:</span>
                                            <span class="col-8"><?php echo $preEventComments; ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="chef-details bg-white">
                                    <h4 class="mb-4">Post-Event Details</h4>
                                    <div class="row">
                                        <?php if ($postEventImg1 != '') { ?>
                                        <div class="col-lg-6 mb-4">
                                            <span class="fw-normal">Image #1:</span>
                                            <a href="<?php echo $orderImagesFolder; ?>/<?php echo $postEventImg1; ?>" data-toggle="lightbox" data-caption="Post-Event Image #1">
                                                <img class="img-thumbnail" src="<?php echo $orderImagesFolder; ?>/<?php echo $postEventImg1; ?>" alt="Platesfull">
                                            </a>
                                        </div>
                                        <?php } ?>
                                        <?php if ($postEventImg2 != '') { ?>
                                        <div class="col-lg-6 mb-4">
                                            <span class="fw-normal">Image #2:</span>
                                            <a href="<?php echo $orderImagesFolder; ?>/<?php echo $postEventImg2; ?>" data-toggle="lightbox" data-caption="Post-Event Image #2">
                                                <img class="img-thumbnail" src="<?php echo $orderImagesFolder; ?>/<?php echo $postEventImg2; ?>" alt="Platesfull">
                                            </a>
                                        </div>
                                        <?php } ?>
                                        <?php if ($postEventImg3 != '') { ?>
                                        <div class="col-lg-6 mb-4">
                                            <span class="fw-normal">Image #3:</span>
                                            <a href="<?php echo $orderImagesFolder; ?>/<?php echo $postEventImg3; ?>" data-toggle="lightbox" data-caption="Post-Event Image #3">
                                                <img class="img-thumbnail" src="<?php echo $orderImagesFolder; ?>/<?php echo $postEventImg3; ?>" alt="Platesfull">
                                            </a>
                                        </div>
                                        <?php } ?>
                                        <?php if ($postEventImg4 != '') { ?>
                                        <div class="col-lg-6 mb-4">
                                            <span class="fw-normal">Image #4:</span>
                                            <a href="<?php echo $orderImagesFolder; ?>/<?php echo $postEventImg4; ?>" data-toggle="lightbox" data-caption="Post-Event Image #4">
                                                <img class="img-thumbnail" src="<?php echo $orderImagesFolder; ?>/<?php echo $postEventImg4; ?>" alt="Platesfull">
                                            </a>
                                        </div>
                                        <?php } ?>
                                        
                                        <div class="col-lg-12 mb-4">
                                            <span class="fw-normal col-4 mx-2">Chef's Message:</span>
                                            <span class="col-8"><?php echo $postEventComments; ?></span>
                                        </div>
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
    <script src="https://cdn.jsdelivr.net/npm/bs5-lightbox@1.8.3/dist/index.bundle.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <script src="<?php echo $domainName; ?>/js/main.js"></script>
    <!---->

</body>
</html>