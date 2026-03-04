<?php
include('include-config.php');
 
if(isset($_GET['cid']) && isset($_GET['cuid']) && !isset($_GET['msg'])) { 
    $customerID       =   $_GET['cid'];
    $customerUniqueID =  $_GET['cuid'];
    $customerSql     = $mysqli->query("SELECT * FROM ppl_customer WHERE customerUniqueID LIKE '$customerUniqueID' AND customerID='$customerID' AND customerFlag=1");
    $customerCount    = mysqli_num_rows($customerSql); 
        if($customerCount == 0) {
            header("Location: ".$pgl_verify_email."/invalid"); exit; 
        }  
        if($customerCount == 1) {
            $customerRow         = mysqli_fetch_array($customerSql);
            $customerUsername    = trim($customerRow['customerUsername']);
            $customerFirstName   = trim($customerRow['customerFirstName']); 
            $customerLastName    = trim($customerRow['customerLastName']);
            $customerPhone       = trim($customerRow['customerPhone']);
            $customerCountry     = trim($customerRow['customerCountry']);
            $customerCreatedDate = trim($customerRow['customerCreatedDate']);

            $customerAddressline1    = trim($customerRow['customerAddressline1']);
            $customerAddressline2    = trim($customerRow['customerAddressline2']);
            $customerCityName        = trim($customerRow['customerCityName']);
            $customerState           = trim($customerRow['customerState']);
            $stateSql                = $mysqli->query("SELECT * FROM sm_state WHERE stateID=$customerState");
            $stateRow                = mysqli_fetch_array($stateSql);
            $stateNameVal            = $stateRow['stateName'];

            $customerCountry         = $customerRow['customerCountry'];
            $countrySql              = $mysqli->query("SELECT * FROM sm_country WHERE countryID='$customerCountry' AND countryFlag=1");
            $countryRow              = mysqli_fetch_array($countrySql); 
            $countryName             = $countryRow['countryName'];

            $customerCity            = $customerRow['customerCity'];
            $pincodeSql1             = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$customerCity'");
            $pincodeRow1             = mysqli_fetch_array($pincodeSql1); 
            $customerpincodeName1    = $pincodeRow1['postalcodeName'];

            $fullAddress             = '';
            $fullAddress             .= $customerAddressline1.'<br>';
            if($customerAddressline2 != '') { $fullAddress .= $customerAddressline2.'<br>'; }
            $fullAddress             .= $customerCityName.'<br>';
            $fullAddress             .= $stateNameVal.'<br>';
            $fullAddress             .= $countryName.'<br>';
            $fullAddress             .= $customerpincodeName1;

            $customerSignupVerifiedOld = $customerRow['customerSignupVerified'];


            $customerUpdate    = $mysqli->query("UPDATE ppl_customer SET customerEmailOTP='', customerEmailVerified='Yes', customerSignupVerified='Yes' WHERE customerUniqueID LIKE '$customerUniqueID' AND customerID='$customerID'");
            if($customerUpdate == true) {

                $emailBody = "<html>
                                <head>
                                    <style>
                                        body { font-family: Arial, Helvetica, sans-serif;}
                                        .formbor { border: 3px solid #f1f1f1; font-family: Arial; }
                                        .container { padding: 20px 20px; }
                                        table {
                                            border-collapse: collapse;
                                            border-spacing: 0;
                                            width: 100%;
                                            border: 1px solid #001D4C;
                                            padding: 20px 20px 20px 20px;
                                        } 
                                        th, td { text-align: center; padding: 16px; }
                                        tr:nth-child(even) { background-color: #f2f2f2; }
                                    </style>
                                </head>
                                <body>
                                    <div class='formbor'>
                                        <div class='container' style='background-color:#f1f1f1;'>
                                            <h2 align='center'> Platesfull <br> Connecting chefs & home cooks to consumers </h2>
                                        </div>
                                        <p>Hi,</p>
                                        <p>New customer signup done & email verified at Platesfull.com</p>
                                        <p>Below are the details.</p>
                                        <p>Username : $customerUsername</p>
                                        <p>Full Name : $customerFirstName $customerLastName</p>
                                        <p>Mobile : $customerPhone</p>
                                        <p>Created Date : $customerCreatedDate</p>
                                    </div>
                                </body>
                            </html>";
                            $from       = "Platesfull <webmaster@platesfull.com>";
                            $to         = 'info@platesfull.com';
                            $subject    = "New Customer Signup - Platesfull";
                            $headers    = "MIME-Version: 1.0" . "\r\n";
                            $headers    .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                            $headers    .= 'From: Platesfull <webmaster@platesfull.com>' . "\r\n";
                           // $headers    .= 'Cc: sainarmatha26@gmail.com' . "\r\n";
                           // mail($to, $subject, $emailBody, $headers);

                            if($customerSignupVerifiedOld != 'Yes') {
                                include('mc-new-customer-registration.php'); 
                            }

                 header("Location: ".$pgl_verify_email."/".$customerID."/".$customerUniqueID."/verified"); exit; 
            }
            if($customerUpdate == false) {
                header("Location: ".$pgl_verify_email."/failed"); exit; 
            }
        } 
}

if(isset($_GET['cid']) && isset($_GET['cuid']) && isset($_GET['msg']) && $_GET['msg'] == 'verified') { 
    $customerID        =   $_GET['cid'];
    $customerUniqueID  =  $_GET['cuid'];
    $customerSql  = $mysqli->query("SELECT * FROM ppl_customer WHERE customerUniqueID LIKE '$customerUniqueID' AND customerID='$customerID' AND customerFlag=1");
    $customerRow       = mysqli_fetch_array($customerSql); 
    $customerUsername  = trim($customerRow['customerUsername']);
    $customerFirstName = trim($customerRow['customerFirstName']); 
    $customerLastName  = trim($customerRow['customerLastName']);
}
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Account Verification | Platesfull</title>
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

        <!--Section Document -->
        <section class="section section-document">
            <div class="container">
            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'verified') { ?>
                <h1>Dear <?php echo $customerFirstName.' '.$customerLastName; ?></h1>
                <h2>Thank you , Your email has been verified.</h2>
                <p>Thank you for choosing Platesfull!</p>
            <?php } ?>

            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { ?>
                <h1>Something went wrong.Try Again!!!</h1>
            <?php } ?>

            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'invalid') { ?>
                <h1>Invalid Link</h1>
            <?php } ?>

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