<?php
include('include-config.php'); 

    $msg = $lmsg = "";
    $loginhistoryIP       = $_SERVER['REMOTE_ADDR'];
    $loginhistoryDateTime = date("Y-m-d H:i:s");
    $loginhistoryDetails  = $_SERVER['HTTP_USER_AGENT'];
    $loginhistoryBrowser  = getBrowser();
    $loginhistoryOS       = getOS();
    $loginBy              = 'Customer';
    $isMob                = is_numeric(strpos(strtolower($_SERVER["HTTP_USER_AGENT"]), "mobile")); 
    $isTab                = is_numeric(strpos(strtolower($_SERVER["HTTP_USER_AGENT"]), "tablet")); 
    if($isMob){  if($isTab) {  $loginhistoryDevice  = 'Tablet'; } else { $loginhistoryDevice = 'Mobile';  } }
    else {  $loginhistoryDevice = 'Desktop'; }
       
    if(isset($_GET['clear']) && $_GET['action'] == "logout") {
            // logout history start
            $loginhistoryCustomerID = $_SESSION['pf-customerDetails']['customerID'];
            if(!isset($_SESSION['pf-customerDetails']['customerID'])) { $loginhistoryCustomerID = 0; }
            $loginhistoryAction     = 'Logout';
            $insertLoginHistory     = $mysqli->query("INSERT INTO history_login (loginhistoryCustomerID, loginhistoryIP, loginhistoryAction, loginhistoryDateTime, loginhistoryBrowser, loginhistoryOS, loginhistoryDevice, loginhistoryDetails, loginBy, loginhistoryFlag) VALUES ('$loginhistoryCustomerID', '$loginhistoryIP', '$loginhistoryAction', '$loginhistoryDateTime', '$loginhistoryBrowser', '$loginhistoryOS', '$loginhistoryDevice', '$loginhistoryDetails', '$loginBy', '1')");
            // logout history end
          //session_destroy();
          unset($_SESSION['pf-customerDetails']); unset($_SESSION['pf-cart']); unset($_SESSION['pf-reward']);
          setcookie("encryptedUsername", $encryptedUsername, time() - (86400 * 365), "/");
          setcookie("encryptedPassword", $encryptedPassword, time() - (86400 * 365), "/");
          header("Location: ".$pgl_user_login."/logout"); exit;
    }

if(isset($_SESSION['pf-customerDetails']) && !isset($_GET['action'])) { 
  header("Location: $pgl_myaccount"); exit;
}
 
  if(isset($_REQUEST['action'])) {

    if($_REQUEST['action'] == "logout") { 
        // logout history start
        $loginhistoryCustomerID = $_SESSION['pf-customerDetails']['customerID'];
        $loginhistoryAction     = 'Logout';
        $insertLoginHistory     = $mysqli->query("INSERT INTO history_login (loginhistoryCustomerID, loginhistoryIP, loginhistoryAction, loginhistoryDateTime, loginhistoryBrowser, loginhistoryOS, loginhistoryDevice, loginhistoryDetails, loginBy, loginhistoryFlag) VALUES ('$loginhistoryCustomerID', '$loginhistoryIP', '$loginhistoryAction', '$loginhistoryDateTime', '$loginhistoryBrowser', '$loginhistoryOS', '$loginhistoryDevice', '$loginhistoryDetails', '$loginBy',  '1')");
        // logout history end
      $lmsg = "You have successfully logged out!";
      $msg = "";
      session_destroy(); 
      unset($_SESSION['pf-customerDetails']); unset($_SESSION['pf-cart']); unset($_SESSION['pf-reward']);
      setcookie("encryptedUsername", $encryptedUsername, time() - (86400 * 365), "/");
      setcookie("encryptedPassword", $encryptedPassword, time() - (86400 * 365), "/");
      header("Location: ".$pgl_user_login."/logout"); exit;
    }

    else if($_REQUEST['action'] == "login") {
       $customerUsername = trim($_REQUEST['username']);
       $password         = trim($_REQUEST['password']);
       
       if(isset($_REQUEST['keep-signed'])){
           // Encrypt the username and password
           $encryptedUsername = encryptData($customerUsername, $secretKey);
           $encryptedPassword = encryptData($password, $secretKey);
           setcookie("encryptedUsername", $encryptedUsername, time() + (86400 * 365), "/");
           setcookie("encryptedPassword", $encryptedPassword, time() + (86400 * 365), "/");
       }
       $customerSql   = $mysqli->query("SELECT * FROM ppl_customer WHERE customerUsername LIKE '$customerUsername' AND customerFlag=1 AND customerActive='Active'");
       $customerCount    = mysqli_num_rows($customerSql); 
       
        if($customerCount == 1) {
             $customerRow            = mysqli_fetch_assoc($customerSql);
             $hash                   = $customerRow['customerPasswordHash'];
             $customerSignupVerified = $customerRow['customerSignupVerified'];
             $verify                 = password_verify($password, $hash);

             if($customerSignupVerified == 'No') {  header("Location: ".$pgl_user_login."/notverified"); exit; }

            if($verify == true) {
                $_SESSION['pf-customerDetails']  = $customerRow;
                $customerCart = $customerRow['customerCart'];
                // login history start
                $loginhistoryCustomerID = $_SESSION['pf-customerDetails']['customerID'];
                $loginhistoryAction     = 'Login';
                $insertLoginHistory = $mysqli->query("INSERT INTO history_login (loginhistoryCustomerID, loginhistoryIP, loginhistoryAction, loginhistoryDateTime, loginhistoryBrowser, loginhistoryOS, loginhistoryDevice, loginhistoryDetails, loginBy, loginhistoryFlag) VALUES ('$loginhistoryCustomerID', '$loginhistoryIP', '$loginhistoryAction', '$loginhistoryDateTime', '$loginhistoryBrowser', '$loginhistoryOS', '$loginhistoryDevice', '$loginhistoryDetails', '$loginBy', '1')");
                // login history end

            if(isset($_SESSION['redirectTo'])) { $redirectTo = $_SESSION['redirectTo']; unset($_SESSION['redirectTo']); header("location:".$redirectTo); exit; }
            if(!isset($_SESSION['redirectTo'])) { header("location:".$domainName); exit; }
            }
            if($verify == false) {
                header("Location: ".$pgl_user_login."/invalid"); exit;
            } 
        }
        if($customerCount == 0) {
             header("Location: ".$pgl_user_login."/invalid"); exit;
        }
    }
     
      else {
        $msg = "Invalid Username / Password.. Try Again !";
        $lmsg = "";
        session_destroy();
        unset($_SESSION);
        unset($customerUsername,$password);
        header("Location: ".$pgl_user_login."/invalid"); exit;
      }
    }

if(isset($_COOKIE['encryptedUsername']) && isset($_COOKIE['encryptedPassword'])) {
       $customerUsername = trim(decryptData($_COOKIE['encryptedUsername'], $secretKey));
       $password      = trim(decryptData($_COOKIE['encryptedPassword'], $secretKey));
       $customerSql   = $mysqli->query("SELECT * FROM ppl_customer WHERE customerUsername LIKE '$customerUsername' AND customerFlag=1 AND customerActive='Active'");
       $customerCount = mysqli_num_rows($customerSql); 
    if($customerCount == 1) {
        $customerRow = mysqli_fetch_array($customerSql);
        $hash        = $customerRow['customerPasswordHash'];
        $verify      = password_verify($password, $hash);
        if($verify == true) {
            $_SESSION['pf-customerDetails']  = $customerRow;
            header("Location: $pgl_myaccount"); exit;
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
    <title>Login | Platesfull</title>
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
                        <form class="form-login" id="form-login" name="form-login" action="<?php echo $pgl_user_login ?>" method="POST">
                            <input type="hidden" id="action" name="action" value="login">
                            
                            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'logout') {?>
                            <div class="alert alert-warning alert-container mb-3" role="alert"> You have successfully logged out !!</div>
                            <?php } ?>

                            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'invalid') {?>
                            <div class="alert alert-danger alert-container mb-3" role="alert">Invalid Username / Password.. Try Again !!  </div>
                            <?php } ?>

                            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'logintocontinue') {?>
                            <div class="alert alert-warning alert-container mb-3" role="alert">Please Login to continue !!  </div>
                            <?php } ?>

                            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'notverified') {?>
                            <div class="alert alert-warning alert-container mb-3" role="alert">Verify your Email to continue !!  </div>
                            <?php } ?>
                            
                            <div class="form-title">
                                <h1>Login to continue</h1>
                                <p>Please enter below details to login</p>
                            </div>
                            <div class="form-input">
                                <label for="email">Email Address</label>
                                <div class="input-box">
                                    <input class="input" type="email" name="username" id="username" required>
                                </div>
                            </div>
                            <div class="form-input">
                                <label for="password">Password</label>
                                <div class="input-box">
                                    <input class="input" type="password" name="password" id="password" required>
                                </div>
                            </div>
                            <div class="form-input">
                                <!--<a class="btn" href="<?php echo $pgl_user_signup; ?>">Sign Up</a>-->
                                <button type="submit" id="loginsubmit" name="loginsubmit" class="btn btn-dark btn-lg">Login</button>
                            </div>
                            <div class="form-link">
                                <a href="<?php echo $pgl_user_forgotpassword; ?>">Forgot Password?</a>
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