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

              $transactionRefID         = $payRow['transactionRefID']; 
              $transactionPaymentStatus = $payRow['transactionPaymentStatus']; 
              $rawResponse              = $payRow['rawResponse'];
              $rawRequest               = $payRow['rawRequest'];
              if($transactionRefID !== '' && $rawResponse != '' && $transactionPaymentStatus == 'Success') {
                header("location: booking-success.php?csid=".$rawRequest); exit;
              }
 
              $chefAmount               = $payRow['chefAmount']; 
              $conveniencefeesPercent   = $payRow['conveniencefeesPercent']; 
              $conveniencefeesAmount    = $payRow['conveniencefeesAmount']; 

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
            $chefLastName          = $chefRow['chefLastName'];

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
                            <h2>Stripe Payment</h2>
                            
                            <?php if($payRow['paymentFor'] == 'booking') { ?>
                            <h4><b>Booking Details:</b></h4>
                            <p><b>Booking ID:</b> <?php echo $reqUniqueID; ?><br>
                               <b>Booking Amount:</b> $<?php echo $chefAmount; ?><br>
                            <?php } ?>

                             <?php if($payRow['paymentFor'] == 'order') { ?>
                            <h4><b>Order Details:</b></h4>
                            <p><b>Order ID:</b> <?php echo $payRow['actualOrderUniqueID']; ?><br>
                                <b>Booking ID:</b> <?php echo $reqUniqueID; ?><br>
                               <b>Order Amount:</b> $<?php echo $chefAmount; ?><br>
                            <?php } ?>


                                 <b>Convenience Fees <?php echo $conveniencefeesPercent; ?>%:</b> $<?php echo $conveniencefeesAmount; ?><br>

                            <b>Amount to pay:</b> $<?php echo $paymentAmount; ?>  + sales tax (determined at the time of payment) <br>
                            <b>Chef/Party Helper Name:</b> <?php echo $chefLastName; ?><br>
                            <b>Event Date:</b> <?php foreach($reqEventDatesArr as $reqEventDatesArrVal) { 
                                                                        echo $reqEventDatesArrVal.'<br>'; 
                                                                    } ?><br>
                            <?php if($chefNotes != "") { ?> <b>Notes:</b> <?php echo $chefNotes; ?> <?php } ?></p>

                            <a href="stripe/checkout.php?uc=<?php echo $uniqueCode; ?>" id="paySubmit" name="paySubmit" class="btn mt-0">Pay Now</a>

                            <!-- <p>Applicable sales tax will be calculated during checkout.</p> -->

                            <p>Please note that cancellation charges are applicable as per our cancellation policy </p>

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