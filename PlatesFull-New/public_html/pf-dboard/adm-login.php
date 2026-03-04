<?php
include('../include-config.php');
$lmsg = $msg = "";
        
    if (isset($_REQUEST['action'])) {  
        if ($_REQUEST['action'] == "logout") {     
            $lmsg = "You have successfully logged out...!";   
            $msg = "";
            session_destroy();
            unset($_SESSION);
        }  
        else if ($_REQUEST['action'] == "login") {
            $username = trim($_REQUEST['username']); 
            $password = trim($_REQUEST['password']); 
    
          $loginSql= $mysqli->query("SELECT * FROM ppl_user WHERE userName='$username' AND userPassword='$password' AND userActiveStatus='Active' AND userFlag=1");
          $loginSqlCount = mysqli_num_rows($loginSql);
               
            if($loginSqlCount == 1) {
                $loginSqlRow            = mysqli_fetch_array($loginSql);   
                $userNameCurrent        = $loginSqlRow['userName'];
                $userPasswordCurrent    = $loginSqlRow['userPassword'];   
                $userIDCurrent          = $loginSqlRow['userID']; 
                $userRoleCurrent        = $loginSqlRow['userRole'];
                $roleSql                = $mysqli->query("SELECT * FROM role WHERE roleID=$userRoleCurrent");
                $roleRow                = mysqli_fetch_array($roleSql);
                $roleNameVal            = $roleRow['roleName'];
    
                if ($username == $userNameCurrent && $password == $userPasswordCurrent && $loginSqlCount == 1) {
                    $_SESSION['pfd-details']['username'] = $username;
                    $_SESSION['pfd-details']['usertype'] = 'Admin';
                    $_SESSION['pfd-details']['userrow']  = $loginSqlRow;

                    $_SESSION['pfd-details']['userID']   = $userIDCurrent;
                    $_SESSION['pfd-details']['roleID']   = $userRoleCurrent;
                    $_SESSION['pfd-details']['roleName'] = $roleNameVal;
                    $_SESSION['pfd-details']['roleType'] = 'admin';       
                    
                    header("Location:adm-dashboard.php");
                } 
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

    <title>Admin &amp; Staff - Login | Platesfull Dashboard</title>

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

    <div class="container-xxl">
      <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner py-4">
          <!-- Login -->
          <div class="card">
            <div class="card-body">
              <!-- Logo -->
              <div class="app-brand justify-content-center mb-4 mt-2">
                <a href="index.php" class="app-brand-link gap-2">
                  <span class="app-brand-logo demo">
                    <img src="../assets/img/branding/platesfull-logo.png" />
                  </span>
                </a>
              </div>
              <!-- /Logo -->
              <h4 class="mb-1 pt-2">Welcome to Admin Dashboard!</h4>
              <p class="mb-4">Please sign-in to your account and start the adventure</p>

               <?php if ($lmsg == '' && $msg != '') { ?>
            <p class="text-danger" style="text-align: center;"><?php echo $msg; ?></p>
            <?php } else if ($lmsg != '' && $msg == '') {?>
            <p class="text-success" style="text-align: center;"><?php echo $lmsg; ?></p>
            <?php } ?>

              <form id="admloginform" name="admloginform" class="mb-3" action="adm-login.php" method="POST">
                <div class="mb-3">
                  <label for="email" class="form-label">Email or Username</label>
                   <input type="hidden" id="action" name="action" value="login">
                  <input type="text"  class="form-control" id="username" name="username"  placeholder="Enter your email or username" autofocus />
                </div>
                <div class="mb-3 form-password-toggle">
                  <div class="d-flex justify-content-between">
                    <label class="form-label" for="password">Password</label>
                  </div>
                  <div class="input-group input-group-merge">
                    <input  type="password" id="password" class="form-control" name="password"
                      placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"    aria-describedby="password" />
                    <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                  </div>
                </div>
                <div class="mb-3" style="display: none;">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember-me" />
                    <label class="form-check-label" for="remember-me"> Remember Me </label>
                  </div>
                </div>
                <div class="mb-3">
                  <button class="btn btn-primary d-grid w-100" type="submit" id="submit" name="submit" >Sign in</button>
              </form>

            </div>
          </div>
          <!-- /Register -->
        </div>
      </div>
    </div>

    <!-- / Content -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->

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
