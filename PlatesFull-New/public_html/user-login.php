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

// ── Page metadata ────────────────────────────────────────────
$pageTitle       = 'Login | Platesfull';
$pageDescription = 'Log in to your Platesfull account to manage bookings and connect with your personal chef.';
$extraHead = '
<style>
  .login-page { min-height: calc(100vh - 72px); }
  .login-alert-success { color: var(--color-success); font-size: 0.9rem; margin-bottom: var(--space-lg); padding: var(--space-md); background: rgba(74,124,89,0.1); border: 1px solid rgba(74,124,89,0.3); border-radius: var(--radius); }
</style>';

include('include-header-new.php');
?>

<div class="login-page">
    <!-- Left: gradient brand panel -->
    <div class="login-left">
        <div style="text-align:center;padding:2rem">
            <h2 class="login-brand">PlatesFull</h2>
            <p style="color:rgba(255,255,255,0.82);font-size:1.05rem;margin-top:0.75rem;max-width:260px;line-height:1.6;margin-left:auto;margin-right:auto">
                Exceptional chefs. Extraordinary experiences.
            </p>
        </div>
    </div>

    <!-- Right: form -->
    <div class="login-right">
        <div class="login-card">
            <h1 class="login-title">Welcome back</h1>
            <p class="login-subtitle">Log in to your account</p>

            <form id="form-login" action="<?php echo $pgl_user_login ?>" method="POST" novalidate>
                <input type="hidden" name="action" value="login">

                <?php if (isset($_GET['msg']) && $_GET['msg'] == 'logout') { ?>
                <p class="login-alert-success">You have successfully logged out.</p>
                <?php } ?>
                <?php if (isset($_GET['msg']) && $_GET['msg'] == 'invalid') { ?>
                <p class="login-error">Invalid email or password. Please try again.</p>
                <?php } ?>
                <?php if (isset($_GET['msg']) && $_GET['msg'] == 'logintocontinue') { ?>
                <p class="login-error">Please log in to continue.</p>
                <?php } ?>
                <?php if (isset($_GET['msg']) && $_GET['msg'] == 'notverified') { ?>
                <p class="login-error">Please verify your email address before logging in.</p>
                <?php } ?>

                <div class="login-field">
                    <label for="username">Email</label>
                    <input type="email" name="username" id="username" placeholder="you@example.com" required autocomplete="email">
                </div>

                <div class="login-field">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="••••••••" required autocomplete="current-password">
                </div>

                <button type="submit" id="loginsubmit" name="loginsubmit" class="login-btn">Login</button>

                <p class="login-footer">
                    <a href="<?php echo $pgl_user_forgotpassword; ?>">Forgot Password?</a>
                </p>
                <p class="login-footer">
                    Don't have an account? <a href="<?php echo $pgl_user_signup; ?>">Sign up</a>
                </p>
            </form>
        </div>
    </div>
</div>

<?php include('include-footer-new.php'); ?>
