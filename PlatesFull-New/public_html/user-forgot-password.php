<?php
    include('include-config.php');

    if(isset($_POST['fpsubmit'])) {
        
        $customerUsername = trim($_POST['customerEmail']);
        $customerSql = $mysqli->query("SELECT * FROM ppl_customer WHERE customerUsername='$customerUsername' AND customerFlag=1 AND customerActive='Active'");
        $customerCount = mysqli_num_rows($customerSql); 
        
        if($customerCount == 1) {
        
            $customerRow       = mysqli_fetch_array($customerSql);
            $customerEmail     = $customerRow['customerEmail'];
            $customerID        = $customerRow['customerID'];
            $customerFirstName = $customerRow['customerFirstName'];
            $customerUniqueID  = $customerRow['customerUniqueID'];
            
            $otpNumber   = rand('1000','9999');
            $customerSql1 = $mysqli->query("UPDATE ppl_customer SET customerEmailOTP='$otpNumber' WHERE customerID=$customerID");
            $resetLink   = $pgl_user_resetpassword.'/'.$customerUniqueID.'/'.$otpNumber;
           
            include('mc-password-reset.php');

            header("Location: ".$pgl_user_forgotpassword."/sent");
            exit;
           
        }
        
        else if($customerCount == 0) {
            session_destroy(); 
            unset($_SESSION);
            header("Location: ".$pgl_user_forgotpassword."/invalid"); exit;
        }
    }

?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Forgot Password | Platesfull</title>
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

        <!--Section Authentication -->
        <section class="section section-auth">
            <div class="container">
                <div class="auth-page">
                    <div class="auth-img">
                        <img src="<?php echo $domainName; ?>/assets/img/others/chef2.png">
                    </div>
                    <div class="form-content">
                        <form class="form-signup" name="form-signup" id="form-signup" action="<?php echo $pgl_user_forgotpassword; ?>" method="POST">
                            <div class="form-title">
                                <h1>Forgot Password?</h1>
                                <p>Enter the email address associated with your account and we'll send you a link to reset your password.</p>
                            </div>

                            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'sent') {?>
                            <div class="alert alert-success alert-container mb-3" role="alert">
                                <h4 class="hk-primary-text">Email Sent!!</h6>
                                <p>We've e-mailed you instructions for resetting your password. You should be receiving it shortly.</p>
                                <p>If you don't receive an email, please make sure you've entered the address you registered with, and check your spam folder.</p>
                            </div>
                            <?php } ?>

                            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'invalid') { ?>
                            <div class="alert alert-danger alert-container mb-3" role="alert">Invalid Email-ID...!</div>
                            <?php } ?>

                            <div class="form-input">
                                <label for="email">Username / Email Address</label>
                                <div class="input-box">
                                    <input class="input" type="email" name="customerEmail" id="customerEmail" required>
                                </div>
                            </div>
                            <div class="form-btn">
                                <a class="btn" href="<?php echo $pgl_user_login; ?>"><< back to login</a>
                                <button type="submit" id="fpsubmit" name="fpsubmit" class="btn btn-dark">Send Reset Link</button>
                            </div>
                        </form>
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