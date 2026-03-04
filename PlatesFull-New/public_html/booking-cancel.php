<?php
include('include-config.php');

 if(isset($_GET['stid']) && isset($_GET['brequid'])) { 
    $reqUniqueID = $_GET['brequid'];
    $stid        = $_GET['stid'];
    $uniqueCode  = $_GET['uc'];
        $paySql  = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND orderUniqueID LIKE '$reqUniqueID' AND stripTransactionID='$stid' AND uniqueCode='$uniqueCode'");
        $payCount = mysqli_num_rows($paySql); 
         if($payCount == 0) {  header("location: $pgl_myaccount/noedit"); exit; }  
         if($payCount == 1) { 
              $linkStatus               = 'Generated'; 
              $payRow                   = mysqli_fetch_array($paySql);
              $paymentAmount            = $payRow['paymentAmount']; 
              $chefNotes                = $payRow['chefNotes'];
              $transactionCreatedDate   = $payRow['transactionCreatedDate'];
              $transactionPaymentStatus = $payRow['transactionPaymentStatus'];
              $stripTransactionID       = $payRow['stripTransactionID'];
              $orderUniqueID            = $payRow['orderUniqueID'];

            $bookingSql   = $mysqli->query("SELECT * FROM booking_request WHERE reqFlag=1 AND reqUniqueID LIKE '$reqUniqueID'");
            $bookingRow = mysqli_fetch_array($bookingSql);
            $reqID                  = $bookingRow['reqID']; 
            $reqUniqueID            = $bookingRow['reqUniqueID'];
            $customerID             = $bookingRow['customerID'];

            $chefID                 = $bookingRow['chefID'];
            $chefSql                = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
            $chefRow                = mysqli_fetch_array($chefSql);
            $chefUniqueID           = $chefRow['chefUniqueID'];
            $chefUsername           = $chefRow['chefUsername'];
            $chefFirstName          = $chefRow['chefFirstName'];

            $reqEventDates     = $bookingRow['reqEventDates'];
             $reqEventDatesArr  = explode(",",$reqEventDates);

          } 
    }
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Booking Payment | Platesfull</title>
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo FAVICON; ?>">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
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

        <!--Section About -->
        <section class="section section-about">
            <div class="container">
                <div class="row gx-5">
                    <div class="col-xl-6">
                        <div class="about-content-img">
                            <img src="<?php echo $domainName; ?>/assets/img/others/chef1.png">
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="about-content-text">
                             <h1>Payment Cancelled!!!</h1>
                            <h2>Stripe Payment</h2>
                            <h4>Booking Details:</h4>
                            <p>Booking ID: <?php echo $reqUniqueID; ?><br>
                            Amount to pay: $<?php echo $paymentAmount; ?><br>
                            Chef Name: <?php echo $chefFirstName; ?><br>
                            Event Date: <?php foreach($reqEventDatesArr as $reqEventDatesArrVal) { 
                                                                        echo $reqEventDatesArrVal.'<br>'; 
                                                                    } ?><br>
                            <?php if($chefNotes != "") { ?> Chef Notes: <?php echo $chefNotes; ?> <?php } ?></p>

                            <a href="stripe/checkout.php?uc=<?php echo $uniqueCode; ?>" id="paySubmit" name="paySubmit" class="btn btn-primary text-dark mt-0">Click Here to Re-try Payment</a>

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
    <!---->

</body>
</html>