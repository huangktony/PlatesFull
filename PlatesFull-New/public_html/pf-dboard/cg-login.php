<?php
    ob_start(); 
    session_start();   
    ini_set('display_errors', TRUE);
    ini_set('error_reporting', E_ALL & ~E_NOTICE & ~E_WARNING & ~E_STRICT & ~E_DEPRECATED);
    date_default_timezone_set('America/Winnipeg');
     
$mysqli = new mysqli('localhost', 'uat2platesful_dbun_u2pf_user', 'A$5nu$+WgPRZfrSRLn', 'uat2platesful_dbn_uat2_website');
if ($mysqli->connect_error) {
        die('Error : (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
    } 

    // Function to get user OS & device browser details
$user_agent             = $_SERVER['HTTP_USER_AGENT'];
function getOS() { 
    global $user_agent;
    $os_platform  = "Unknown OS Platform";
    $os_array     = array(
                          '/windows nt 10/i'      =>  'Windows 10',
                          '/windows nt 6.3/i'     =>  'Windows 8.1',
                          '/windows nt 6.2/i'     =>  'Windows 8',
                          '/windows nt 6.1/i'     =>  'Windows 7',
                          '/windows nt 6.0/i'     =>  'Windows Vista',
                          '/windows nt 5.2/i'     =>  'Windows Server 2003/XP x64',
                          '/windows nt 5.1/i'     =>  'Windows XP',
                          '/windows xp/i'         =>  'Windows XP',
                          '/windows nt 5.0/i'     =>  'Windows 2000',
                          '/windows me/i'         =>  'Windows ME',
                          '/win98/i'              =>  'Windows 98',
                          '/win95/i'              =>  'Windows 95',
                          '/win16/i'              =>  'Windows 3.11',
                          '/macintosh|mac os x/i' =>  'Mac OS X',
                          '/mac_powerpc/i'        =>  'Mac OS 9',
                          '/linux/i'              =>  'Linux',
                          '/ubuntu/i'             =>  'Ubuntu',
                          '/iphone/i'             =>  'iPhone',
                          '/ipod/i'               =>  'iPod',
                          '/ipad/i'               =>  'iPad',
                          '/android/i'            =>  'Android',
                          '/blackberry/i'         =>  'BlackBerry',
                          '/webos/i'              =>  'Mobile'
                    );
    foreach ($os_array as $regex => $value)
        if (preg_match($regex, $user_agent))
            $os_platform = $value;
    return $os_platform;
}
function getBrowser() {
    global $user_agent;
    $browser        = "Unknown Browser";
    $browser_array = array(
                            '/msie/i'      => 'Internet Explorer',
                            '/firefox/i'   => 'Firefox',
                            '/safari/i'    => 'Safari',
                            '/chrome/i'    => 'Chrome',
                            '/edge/i'      => 'Edge',
                            '/opera/i'     => 'Opera',
                            '/netscape/i'  => 'Netscape',
                            '/maxthon/i'   => 'Maxthon',
                            '/konqueror/i' => 'Konqueror',
                            '/mobile/i'    => 'Handheld Browser'
                     );
    foreach ($browser_array as $regex => $value)
        if (preg_match($regex, $user_agent))
            $browser = $value;
    return $browser;
}

        
    $lmsg = $msg = "";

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

        
    if (isset($_REQUEST['action'])) {  
        if ($_REQUEST['action'] == "logout") {     
            // logout history start
            $loginhistoryChefID = $_SESSION['pfd-details']['userID'];
            if(!isset($_SESSION['pfd-details']['userID'])) { $loginhistoryChefID = 0; }
            $loginhistoryAction     = 'Logout';
            $insertLoginHistory     = $mysqli->query("INSERT INTO history_login_chef (loginhistoryChefID, loginhistoryIP, loginhistoryAction, loginhistoryDateTime, loginhistoryBrowser, loginhistoryOS, loginhistoryDevice, loginhistoryDetails, loginBy, loginhistoryFlag) VALUES ('$loginhistoryChefID', '$loginhistoryIP', '$loginhistoryAction', '$loginhistoryDateTime', '$loginhistoryBrowser', '$loginhistoryOS', '$loginhistoryDevice', '$loginhistoryDetails', '$loginBy', '1')");
            // logout history end
            $lmsg = "You have successfully logged out...!";   
            $msg = "";
            session_destroy();
            unset($_SESSION);
        }  
        else if ($_REQUEST['action'] == "login") {
            $username = trim($_REQUEST['username']); 
            $password = trim($_REQUEST['password']); 
            
            $loginSql = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUsername='$username' AND chefPassword='$password' AND chefActive='Active' AND chefFlag=1");
            $loginSqlCount   = mysqli_num_rows($loginSql);
            $loginSqlRow     = mysqli_fetch_array($loginSql);
            if($loginSqlCount == 1) {
                $chefUsername    = $loginSqlRow['chefUsername'];
                $chefInterstedIn = trim($loginSqlRow['chefInterstedIn']);  
                $chefID          = trim($loginSqlRow['chefID']);                  
                 
                $_SESSION['pfd-details']['username'] = $chefUsername;
                $_SESSION['pfd-details']['usertype'] = $chefInterstedIn;
                $_SESSION['pfd-details']['chefrow']  = $loginSqlRow;

                $_SESSION['pfd-details']['userID']   = $chefID;
                $_SESSION['pfd-details']['roleID']   = 999;
                $_SESSION['pfd-details']['roleName'] = $chefInterstedIn;
                $_SESSION['pfd-details']['roleType']      = 'chef';  

                // logout history start
            $loginhistoryChefID = $_SESSION['pfd-details']['userID'];
            $loginhistoryAction     = 'Login';
            $insertLoginHistory     = $mysqli->query("INSERT INTO history_login_chef (loginhistoryChefID, loginhistoryIP, loginhistoryAction, loginhistoryDateTime, loginhistoryBrowser, loginhistoryOS, loginhistoryDevice, loginhistoryDetails, loginBy, loginhistoryFlag) VALUES ('$loginhistoryChefID', '$loginhistoryIP', '$loginhistoryAction', '$loginhistoryDateTime', '$loginhistoryBrowser', '$loginhistoryOS', '$loginhistoryDevice', '$loginhistoryDetails', '$loginBy', '1')");
            // logout history end
                header("Location:cg-profile.php");
            }
        else {
            $msg = "Invalid Username / Password.. Try Again...!";
            $lmsg = "";
            session_destroy();
            unset($_SESSION);
            unset($username, $password);
        }
    }
        
    }


$bannerFilenameArr = array();
    $bannerSql = $mysqli->query("SELECT * FROM banners");
    While($bannerRow =  mysqli_fetch_array($bannerSql)) {
        $bannerID                     = $bannerRow['bannerID'];
        $bannerFilenameArr[$bannerID] = $bannerRow['bannerFilename'];
    }
    $bannerImagesFolder  = '../banner-images/';
    $loginPageBanner = $bannerImagesFolder.'/'.$bannerFilenameArr[4];


?>
<!doctype html>
<html lang="en" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title> Platesfull | Chef - Login </title>
    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico" />
    <!---->

    <!-- Icons -->
    <link rel="stylesheet" href="../assets/vendor/fonts/fontawesome.css" />
    <link rel="stylesheet" href="../assets/vendor/fonts/tabler-icons.css" />
    <link rel="stylesheet" href="../assets/vendor/fonts/flag-icons.css" />
    <!---->

    <!-- Core CSS -->
    <link rel="stylesheet" href="../assets/vendor/css/rtl/core.css" />
    <link rel="stylesheet" href="../assets/vendor/css/rtl/theme-default.css" />
    <!---->

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../assets/vendor/libs/node-waves/node-waves.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/typeahead-js/typeahead.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/@form-validation/form-validation.css" />
    <!---->

    <!-- Page CSS -->
    <link rel="stylesheet" href="../assets/vendor/css/pages/page-auth.css" />
    <link rel="stylesheet" href="../assets/css/chef-dashboard.css" />
    <!---->

    <!-- JS Plugins -->
    <script src="../assets/vendor/js/helpers.js"></script>
    <!-- <script src="../assets/vendor/js/template-customizer.js"></script> -->
    <script src="../assets/js/config.js"></script>
    <!---->
</head>

  <body>
   
    <!-- Chef Login -->
    <section class="authentication-wrapper authentication-cover authentication-bg">
        <div class="authentication-inner row">
            <div class="d-none d-lg-flex col-lg-7 p-0">
                <div class="auth-cover-bg auth-cover-bg-color d-flex justify-content-center align-items-center">
                    <img src="<?php echo $loginPageBanner; ?>" alt="auth-login-cover" class="img-fluid my-5 auth-illustration" />

                    <!--<img src="<?php echo $loginPageBanner; ?>" alt="auth-login-cover" class="platform-bg" data-app-light-img="illustrations/bg-shape-image-light.png" data-app-dark-img="illustrations/bg-shape-image-dark.png" />-->
                </div>
            </div>
            <div class="d-flex col-12 col-lg-5 align-items-center p-sm-5 p-4">
                <div class="w-px-400 mx-auto">
                    <div class="app-brand mb-4">
                        <a href="#" class="app-brand-link gap-2">
                            <span class="app-brand-logo demo">
                                <img src="../assets/img/branding/platesfull-logo.png" />
                            </span>
                        </a>
                    </div>
                    <h3 class="mb-1">Welcome to Chef &amp; Cook Genie Dashboard!</h3>
                    <p class="mb-4">Please sign-in to your account and start the adventure</p>

                    <?php if ($lmsg == '' && $msg != '') { ?>
                    <p class="text-danger" style="text-align: center;"><?php echo $msg; ?></p>
                    <?php } else if ($lmsg != '' && $msg == '') {?>
                    <p class="text-success" style="text-align: center;"><?php echo $lmsg; ?></p>
                    <?php } ?>

                    <form class="mb-3" name="loginform" action="cg-login.php" method="POST">
                        <input type="hidden" id="action" name="action" value="login">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email or Username</label>
                            <input type="email" class="form-control" id="username" name="username" autofocus required />
                        </div>
                        <div class="mb-3 form-password-toggle">
                            <div class="d-flex justify-content-between">
                                <label class="form-label" for="password">Password</label>
                            </div>
                            <div class="input-group input-group-merge">
                                <input type="password" id="password" class="form-control" name="password" required aria-describedby="password" />
                                <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                            </div>
                        </div>
                        <a href="cg-forgot-password.php" class="d-grid w-100 justify-content-end"><small>Forgot Password?</small></a>
                        <button type="submit" id="submit" name="submit" class="btn btn-primary d-grid w-100 mt-3">Sign in</button>
                    </form>
                    <p class="text-center">
                        <span>New to our platform?</span>
                        <a href="https://platesfull.com/chef-signup" target="_blank">
                            <span>Create an account</span>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </section>
    <!---->


    <!-- Core JS -->
    <script src="../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/node-waves/node-waves.js"></script>
    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../assets/vendor/libs/hammer/hammer.js"></script>
    <script src="../assets/vendor/libs/i18n/i18n.js"></script>
    <script src="../assets/vendor/libs/typeahead-js/typeahead.js"></script>
    <script src="../assets/vendor/js/menu.js"></script>
    <!---->

    <!-- Vendors JS -->
    <script src="../assets/vendor/libs/@form-validation/popular.js"></script>
    <script src="../assets/vendor/libs/@form-validation/bootstrap5.js"></script>
    <script src="../assets/vendor/libs/@form-validation/auto-focus.js"></script>
    <!---->

    <!-- Main JS -->
    <script src="../assets/js/main.js"></script>
    <!---->
    
    <!-- Page JS -->
    <script src="../assets/js/pages-auth.js"></script>
    <!---->

</body>
</html>
