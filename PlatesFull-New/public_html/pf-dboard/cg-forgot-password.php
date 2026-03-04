<?php
include('../include-config.php');

if(isset($_POST['cgfpsubmit'])) {
        
        $chefUsername = trim($_POST['chefUsername']);
        $chefSql = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUsername LIKE '$chefUsername' AND chefFlag=1 AND chefActive='Active'");
        $chefCount = mysqli_num_rows($chefSql); 
        
        if($chefCount == 1) {
        
            $chefRow       = mysqli_fetch_array($chefSql);
            $chefEmail     = $chefRow['chefEmail'];
            $chefID        = $chefRow['chefID'];
            $chefFirstName = $chefRow['chefFirstName'];
            $chefUniqueID  = $chefRow['chefUniqueID'];
            
            $otpNumber   = rand('1000','9999');
            $chefSql = $mysqli->query("UPDATE ppl_chef SET chefEmailOTP='$otpNumber' WHERE chefID=$chefID");
            $resetLink   = $urlDashboardLink.'/cg-reset-password.php?cuid='.$chefUniqueID.'&cotp='.$otpNumber;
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
                                            <h2 align='center'> Reset your Password</h2>
                                        </div>
                                        <p>Hi $chefFirstName,</p>
                                        <p>We're sending you this email because you requested a password reset. Click on this link to create a new password</p>
                                        <p><a href='$resetLink'>Set a new Password</a></p>
                                        <p>If you didn't request a password reset, you can ignore this email.Your password will not be changed</p>
                                        <p>Team<br>Platesfull.com</p>
                                    </div>
                                </body>
                            </html>";
            $from       = "Platesfull <webmaster@platesfull.com>";
            $to         = $chefUsername;
            $subject    = "Reset Your Platesfull Account Password";
            $headers    = "MIME-Version: 1.0" . "\r\n";
            $headers    .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers    .= 'From: Platesfull <webmaster@platesfull.com>' . "\r\n";
            //$headers    .= 'Cc: bpprakash@gmail.com' . "\r\n";
           // mail($to, $subject, $emailBody, $headers);
             include('mc-password-reset.php');

            header("Location:cg-forgot-password.php?msg=sent");
            exit;
           
        }
        
        else if($chefCount == 0) {
            session_destroy(); 
            unset($_SESSION);
            header("Location:cg-forgot-password.php?msg=invalid"); exit;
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

<html
  lang="en"
  class="light-style layout-wide customizer-hide"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="../assets/"
  data-template="vertical-menu-template">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Chef &amp; Cook Genie - Forgot Password | Platesfull Dashboard</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap" rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="../assets/vendor/fonts/fontawesome.css" />
    <link rel="stylesheet" href="../assets/vendor/fonts/tabler-icons.css" />
    <link rel="stylesheet" href="../assets/vendor/fonts/flag-icons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../assets/vendor/css/rtl/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../assets/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />
    <link rel="stylesheet" href="../assets/css/custom.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../assets/vendor/libs/node-waves/node-waves.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/typeahead-js/typeahead.css" />
    <!-- Vendor -->
    <link rel="stylesheet" href="../assets/vendor/libs/@form-validation/form-validation.css" />

    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="../assets/vendor/css/pages/page-auth.css" />

    <!-- Helpers -->
    <script src="../assets/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <script src="../assets/vendor/js/template-customizer.js"></script>
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="../assets/js/config.js"></script>
  </head>

  <body>
    <!-- Content -->

    <div class="authentication-wrapper authentication-cover authentication-bg">
      <div class="authentication-inner row">
        <!-- /Left Text -->
        <div class="d-none d-lg-flex col-lg-7 p-0">
          <div class="auth-cover-bg auth-cover-bg-color d-flex justify-content-center align-items-center">
              <img src="<?php echo $loginPageBanner; ?>" alt="auth-login-cover" class="img-fluid my-5 auth-illustration" />
            <!--<img src="../assets/img/illustrations/auth-forgot-password-illustration-light.png" alt="auth-forgot-password-cover" class="img-fluid my-5 auth-illustration" data-app-light-img="illustrations/auth-forgot-password-illustration-light.png" data-app-dark-img="illustrations/auth-forgot-password-illustration-dark.png" />-->
            <!--<img src="../assets/img/illustrations/bg-shape-image-light.png" alt="auth-forgot-password-cover" class="platform-bg" data-app-light-img="illustrations/bg-shape-image-light.png" data-app-dark-img="illustrations/bg-shape-image-dark.png" />-->
          </div>
        </div>
        <!-- /Left Text -->

        <!-- Forgot Password -->
        <div class="d-flex col-12 col-lg-5 align-items-center p-sm-5 p-4">
          <div class="w-px-400 mx-auto">
            <!-- Logo -->
            <div class="app-brand mb-4">
              <a href="index.html" class="app-brand-link gap-2">
                <span class="app-brand-logo demo">
                  <img src="../assets/img/branding/platesfull-logo.png" />
                </span>
              </a>
            </div>
            <!-- /Logo -->
            <h3 class="mb-1">Forgot Password? 🔒</h3>
            <p class="mb-4">Enter your email and we'll send you instructions to reset your password</p>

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

            <form id="cgfpform" name="cgfpform" class="mb-3" action="cg-forgot-password.php" method="POST">
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="text" class="form-control" id="chefUsername" name="chefUsername" required placeholder="Enter your email" autofocus />
              </div>
              <button type="submit" id="cgfpsubmit" name="cgfpsubmit" class="btn btn-primary d-grid w-100">Send Reset Link</button>
            </form>
            <div class="text-center">
              <a href="cg-login.php" class="d-flex align-items-center justify-content-center">
                <i class="ti ti-chevron-left scaleX-n1-rtl"></i>
                Back to login
              </a>
            </div>
          </div>
        </div>
        <!-- /Forgot Password -->
      </div>
    </div>

    <!-- / Content -->

    <!-- Core JS -->
    <!-- build:js ../assets/vendor/js/core.js -->

    <script src="../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/node-waves/node-waves.js"></script>
    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../assets/vendor/libs/hammer/hammer.js"></script>
    <script src="../assets/vendor/libs/i18n/i18n.js"></script>
    <script src="../assets/vendor/libs/typeahead-js/typeahead.js"></script>
    <script src="../assets/vendor/js/menu.js"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="../assets/vendor/libs/@form-validation/popular.js"></script>
    <script src="../assets/vendor/libs/@form-validation/bootstrap5.js"></script>
    <script src="../assets/vendor/libs/@form-validation/auto-focus.js"></script>

    <!-- Main JS -->
    <script src="../assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="../assets/js/pages-auth.js"></script>
  </body>
</html>
