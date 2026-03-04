<?php
include('../include-config.php');

$msg = "";

if(isset($_GET['cuid']) && isset($_GET['cotp'])) {
       $cuid = trim($_GET['cuid']); 
       $cotp = trim($_GET['cotp']);
       $chefSql = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID LIKE '$cuid' AND chefEmailOTP='$cotp' AND chefFlag=1 AND chefActive='Active'");
       $chefCount = mysqli_num_rows($chefSql); 
      if($chefCount == 1) {  
          $chefRow       = mysqli_fetch_array($chefSql);
          $chefID        = $chefRow['chefID'];
          $chefUniqueID  = $chefRow['chefUniqueID']; 
          $chefFirstName = $chefRow['chefFirstName'];
      }
      if($chefCount == 0) {
           header("Location:cg-reset-password.php?msg=invalidlink"); exit;
      }
}

if(isset($_POST['cgrpsubmit'])) { 
    $cuid                 = trim($_POST['cuid']);
    $password             = trim($_POST['password']);
    $chefPasswordHash = password_hash($password, PASSWORD_DEFAULT); 

       $chefSql = $mysqli->query("UPDATE ppl_chef SET chefPassword='$password', chefPasswordHash='$chefPasswordHash',  chefEmailOTP='', chefEmailVerified='Yes' WHERE chefUniqueID='$cuid'");
      if($chefSql == true) {
           header("Location:cg-reset-password.php?msg=success"); exit;
      }
      if($chefSql == false) {
           header("Location:cg-reset-password.php?msg=failed"); exit;
      }
}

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
            <img
              src="../assets/img/illustrations/auth-forgot-password-illustration-light.png"
              alt="auth-forgot-password-cover"
              class="img-fluid my-5 auth-illustration"
              data-app-light-img="illustrations/auth-forgot-password-illustration-light.png"
              data-app-dark-img="illustrations/auth-forgot-password-illustration-dark.png" />

            <img
              src="../assets/img/illustrations/bg-shape-image-light.png"
              alt="auth-forgot-password-cover"
              class="platform-bg"
              data-app-light-img="illustrations/bg-shape-image-light.png"
              data-app-dark-img="illustrations/bg-shape-image-dark.png" />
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
            <h3 class="mb-1">Reset Password 🔒</h3>
           

            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success') {?>
            <div class="alert alert-success alert-container mb-3" role="alert">
            Password got reset successfully. <br><a href="cg-login.php" class="alert-link">Click here to Login !!</a>
            </div>
            <?php } ?>

            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'failed') {?>
            <div class="alert alert-danger alert-container mb-3" role="alert">
            Sorry!! Password reset failed. <br><a href="cg-forgot-password.php" class="alert-link">Click here to try again !!</a>
            </div>
            <?php } ?>

            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'invalidlink') {?>
            <div class="alert alert-danger alert-container mb-3" role="alert">
            Invalid Reset Password Link!!! <br> <a href="cg-forgot-password.php" class="alert-link">Click here to try again !!</a>
            </div>
            <?php } ?>

            <?php if(isset($_GET['cuid']) && isset($_GET['cotp'])) { ?>
               <p class="mb-4">Hi <?php echo $chefFirstName; ?>,</p>
            <form id="cgrpform" name="cgrpform" class="mb-3" action="cg-reset-password.php" method="POST" onsubmit="return validatePass();">
              <input class="form-field" type="hidden" id="cuid" name="cuid" value="<?php echo $cuid; ?>">
              <div class="mb-3">
                <label for="password" class="form-label">New Password</label>
                <input type="password" class="form-control" id="password" name="password" required  autofocus/>
              </div>
               <div class="mb-3">
                <label for="password" class="form-label">Confirm New Password</label>
                <input type="password" class="form-control" id="cpassword" name="cpassword" onkeyup="javascript:document.getElementById('passwordErr1').innerHTML='';" required/>
              <span class="text-center text-danger" id="passwordErr1"></span>
              </div>
              <button type="submit" id="cgrpsubmit" name="cgrpsubmit" class="btn btn-primary d-grid w-100"> Reset Password</button>
            </form>
            <?php } ?>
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

     <script type="text/javascript">
  function validatePass() {
    var password = document.getElementById("password").value;
    var confirmPassword = document.getElementById("cpassword").value;
    if (password != confirmPassword) {
     document.getElementById("passwordErr1").innerHTML = "Passwords do not match...!";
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
