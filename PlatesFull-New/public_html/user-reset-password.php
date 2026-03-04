<?php
include('include-config.php');

$msg = "";

if(isset($_GET['cuid']) && isset($_GET['cotp'])) {
       $cuid = trim($_GET['cuid']); 
       $cotp = trim($_GET['cotp']);
       $customerSql = $mysqli->query("SELECT * FROM ppl_customer WHERE customerUniqueID LIKE '$cuid' AND customerEmailOTP='$cotp' AND customerFlag=1 AND customerActive='Active'");
       $customerCount = mysqli_num_rows($customerSql); 
      if($customerCount == 1) {  
          $customerRow       = mysqli_fetch_array($customerSql);
          $customerID        = $customerRow['customerID'];
          $customerUniqueID  = $customerRow['customerUniqueID']; 
          $customerFirstName = $customerRow['customerFirstName'];
      }
      if($customerCount == 0) {
           header("Location: ".$pgl_user_resetpassword."/invalidlink"); exit;
      }
}

if(isset($_POST['rpsubmit'])) {
    $cuid                 = trim($_POST['cuid']);
    $password             = trim($_POST['password']);
    $customerPasswordHash = password_hash($password, PASSWORD_DEFAULT); 

       $customerSql = $mysqli->query("UPDATE ppl_customer SET customerPassword='$password', customerPasswordHash='$customerPasswordHash',  customerEmailOTP='', customerEmailVerified='Yes', customerSignupVerified='Yes' WHERE customerUniqueID='$cuid'");
      if($customerSql == true) {
           header("Location: ".$pgl_user_resetpassword."/success"); exit;
      }
      if($customerSql == false) {
           header("Location: ".$pgl_user_resetpassword."/failed"); exit;
      }
}

?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Reset Password | Platesfull</title>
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

                         <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success') {?>
                            <div class="alert alert-success alert-container mb-3" role="alert">
                            Password got reset successfully. <a href="<?php echo $pgl_user_login; ?>" class="alert-link">Click here to Login !!</a>
                            </div>
                            <?php } ?>

                            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'failed') {?>
                            <div class="alert alert-danger alert-container mb-3" role="alert">
                            Sorry!! Password reset failed. <a href="<?php echo $pgl_user_forgotpassword; ?>" class="alert-link">Click here to try again !!</a>
                            </div>
                            <?php } ?>

                            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'invalidlink') {?>
                            <div class="alert alert-danger alert-container mb-3" role="alert">
                            Invalid Reset Password Link!!!  <a href="<?php echo $pgl_user_forgotpassword; ?>" class="alert-link">Click here to try again !!</a>
                            </div>
                            <?php } ?>

                            <?php if(isset($_GET['cuid']) && isset($_GET['cotp'])) { ?>

                        <form class="form-signup" name="form-signup" id="form-signup" action="<?php echo $pgl_user_resetpassword; ?>" method="POST" onsubmit="return validatePass();">
                              <input class="form-field" type="hidden" id="cuid" name="cuid" value="<?php echo $cuid; ?>">
                            <div class="form-title">
                                <p>Hi <?php echo $customerFirstName; ?>,</p>
                                <h1>Reset your password</h1>
                            </div>
                            <div class="form-input">
                                <label for="phone">New Password</label>
                                <div class="input-box">
                                    <input class="input" type="password" name="password" id="password" required>
                                </div>
                            </div>
                            <div class="form-input">
                                <label for="phone">Confirm New Password</label>
                                <div class="input-box">
                                    <input class="input" type="password" name="confirmPassword" id="confirmPassword" required>
                                </div>
                                <span class="text-center text-danger" id="passwordErr1"></span>
                            </div>
                            <div class="form-btn">
                                <button type="submit" id="rpsubmit" name="rpsubmit" class="btn btn-dark">Reset Password</button>
                            </div>
                        </form>
                        <?php } ?>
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

 <script type="text/javascript">
  function validatePass() {
    var password = document.getElementById("password").value;
    var confirmPassword = document.getElementById("confirmPassword").value;
    if (password != confirmPassword) {
     document.getElementById("passwordErr1").innerHTML = "   Passwords do not match...!";
    // document.getElementById("rpsubmit").disabled = true;
     return false;
   }
   if (password == confirmPassword) {
     document.getElementById("passwordErr1").innerHTML = "";
     //document.getElementById("rpsubmit").disabled = false;
     return true;
   }
 }
</script>


</body>
</html>