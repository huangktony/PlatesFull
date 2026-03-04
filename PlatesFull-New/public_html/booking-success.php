<?php
include('include-config.php');

if(isset($_GET['csid']) && !empty($_GET['csid'])){ //1

    $checkout_session_id = $_GET['csid'];

    // Fetch transaction data from the database if already exists 
    $paySql1  = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND rawRequest LIKE '$checkout_session_id'");
    $payCount1 = mysqli_num_rows($paySql1); 
    if($payCount1 > 0){ 
        // Transaction details 
        $transData      = mysqli_fetch_array($paySql1); 
        $payment_id     = $transData['stripTransactionID']; 
        $transactionID  = $transData['transactionRefID'];  
        $paidAmount     = $transData['transactionAmount']; 
        $paidCurrency   = $transData['transactionCurrency']; 
        $payment_status = $transData['transactionPaymentStatus']; 
        if($payment_status == 'Success') { $status = 'Success'; $statusMsg = 'Your Payment has been Successful!'; }
         if($payment_status != 'Success') { $status = 'Failed'; $statusMsg = "Transaction has been failed!"; }
        $bookingID  = $transData['orderID']; 
        $productID = $transData['uniqueCode']; 
    }

     // if($payCount1 == 0){ 
        
     // }
}
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Payment Success | Platesfull</title>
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
                            <?php if(!empty($payment_id)){ ?>
                                <h1 class="<?php echo $status; ?>"><?php echo $statusMsg; ?></h1>
                              
                                <h4>Payment Information</h4>
                                <p><b>Reference Number:</b> <?php echo $payment_id; ?></p>
                                <p><b>Transaction ID:</b> <?php echo $transactionID; ?></p>
                                <p><b>Paid Amount:</b> <?php echo $paidAmount.' '.$paidCurrency; ?></p>
                                <p><b>Payment Status:</b> <?php echo $payment_status; ?></p>
                                <!-- <p><b>Booking Unique Code:</b> <?php echo $productID; ?></p> -->
                                <!-- <p><b>Order ID:</b> <?php echo $lastOrderID; ?></p>  -->
                            <?php }else{ ?>
                                <h1 class="error">Your Payment been failed!</h1>
                                <p class="error"><?php echo $statusMsg; ?></p>
                            <?php } ?>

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