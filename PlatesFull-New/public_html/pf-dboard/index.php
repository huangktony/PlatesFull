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
                    <!--
                    <img src="<?php echo $loginPageBanner; ?>" alt="auth-login-cover" class="img-fluid my-5 auth-illustration" data-app-light-img="illustrations/auth-login-illustration-light.png" data-app-dark-img="illustrations/auth-login-illustration-dark.png" />
                    <img src="<?php echo $loginPageBanner; ?>" alt="auth-login-cover" class="platform-bg" data-app-light-img="illustrations/bg-shape-image-light.png" data-app-dark-img="illustrations/bg-shape-image-dark.png" />
                    -->
                </div>
            </div>
            <div class="d-flex col-12 col-lg-5 align-items-center p-sm-5 p-4">
                <div class="w-px-400 mx-auto">
                    <div class="app-brand justify-content-center mb-4">
                        <a href="#" class="app-brand-link gap-2">
                            <span class="app-brand-logo demo">
                                <img src="../assets/img/branding/platesfull-logo.png" />
                            </span>
                        </a>
                    </div>
                
                    <p class="text-center">
                         <a href="cg-login.php" id="submit" name="submit" class="btn btn-primary d-grid w-100 mt-3">Chef / Cook Genie Login</a>

                         <a href="adm-login.php" id="submit" name="submit" class="btn btn-primary d-grid w-100 mt-3">Admin Login</a>

                        <br><span>New to our platform?</span>
                        <a href="https://www.platesfull.com" target="_blank">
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
