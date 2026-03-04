<?php
    include('include-config.php');
    $pageTitle = 'Admin Dashboard';

       $msg = $fmsg = '';
       // Pfa@2K24
    
    if(isset($_POST['submit'])) { 
        $cid              = $_SESSION['pfd-details']['userID'];
        $password         = trim($_POST['password']);
        $chefPasswordHash = password_hash($password, PASSWORD_DEFAULT); 
    
        $userSql = $mysqli->query("UPDATE ppl_user SET userPassword='$password' WHERE userID='$cid'");
        if($userSql == true) {
            header("Location:adm-password-update.php?msg=success"); exit;
        }
        if($userSql == false) {
            header("Location:adm-password-update.php?msg=failed"); exit;
        }
    }

    if(isset($_POST['taxcode'])) { 
          $taxcodepm  = trim($_POST['taxcodepm']);
          $taxcodemp  = trim($_POST['taxcodemp']);
          $taxcodemix = trim($_POST['taxcodemix']);
          $taxcodend  = trim($_POST['taxcodend']);
          $taxcodech  = trim($_POST['taxcodech']);
          $taxcodecls  = trim($_POST['taxcodecls']);

         $updateSql1 = $mysqli->query("UPDATE stripe_tax_code SET taxcodeNumber='$taxcodepm' WHERE taxcodeID=1");
         $updateSql2 = $mysqli->query("UPDATE stripe_tax_code SET taxcodeNumber='$taxcodemp' WHERE taxcodeID=2");
         $updateSql3 = $mysqli->query("UPDATE stripe_tax_code SET taxcodeNumber='$taxcodemix' WHERE taxcodeID=3");
         $updateSql4 = $mysqli->query("UPDATE stripe_tax_code SET taxcodeNumber='$taxcodend' WHERE taxcodeID=4");
         $updateSql5 = $mysqli->query("UPDATE stripe_tax_code SET taxcodeNumber='$taxcodech' WHERE taxcodeID=5");
         $updateSql6 = $mysqli->query("UPDATE stripe_tax_code SET taxcodeNumber='$taxcodecls' WHERE taxcodeID=6");

            if($updateSql1 == true && $updateSql2 == true && $updateSql3 == true && $updateSql4 == true && $updateSql5 == true && $updateSql6 == true) {
                  header("Location:adm-password-update.php?msgtc=success"); exit;
            }
            if($updateSql1 == false || $updateSql2 == false || $updateSql3 == false || $updateSql4 == false || $updateSql5 == false || $updateSql6 == false) {
                 header("Location:adm-password-update.php?msgtc=failed"); exit;
            }
    }

        $taxcode = array();
        $taxcodeSql = $mysqli->query("SELECT * FROM stripe_tax_code");
        While($taxcodeRow = mysqli_fetch_array($taxcodeSql)) {
            $taxcodeID       = $taxcodeRow['taxcodeID'];
            $taxcodeName[$taxcodeID] = $taxcodeRow['taxcodeNumber'];
        }

       
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="horizontal-menu-template-no-customizer">

<?php include('include-header.php'); ?>

<body>

    <div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
        <div class="layout-container">

            <!-- Navbar -->
           <?php include('include-adm-navbar.php'); ?>
            <!---->

            <!-- Main Layout -->
            <main class="layout-page">
                <div class="content-wrapper">
                
                    <!-- Topbar Menu -->
                   <?php include('include-adm-sidebar.php'); ?>
                    <!---->
                
                    <!-- Admin Dashboard -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success') {?>
                        <div class="alert alert-success alert-container mb-3" role="alert">
                        Password got reset successfully.
                        </div>
                        <?php } ?>

                        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'failed') {?>
                        <div class="alert alert-danger alert-container mb-3" role="alert">
                        Sorry!! Password reset failed. 
                        </div>
                        <?php } ?>

                        <div class="row">
                            <div class="col-md-6">
                                <form id="passwordform" name="passwordform" action="adm-password-update.php" method="POST" onsubmit="return validatePass();">
                                <div class="card mb-4">
                                    <h5 class="card-header">Update New Password</h5>
                                    <div class="card-body">
                                        <div>
                                            <label for="newPassword" class="form-label">New Password</label>
                                            <input type="password" class="form-control" required id="password" name="password" aria-describedby="newPassword" />
                                        </div>

                                        <div>
                                            <label for="confirmPassword" class="form-label">Confirm New Password</label>
                                            <input type="password" class="form-control" required id="cpassword" name="cpassword" aria-describedby="confirmPassword" />
                                        </div>
                                         <span class="text-center text-danger" id="passwordErr1"></span>
                                        
                                        <div class="text-end pt-4">
                                            <button type="submit" id="submit" name="submit" class="btn btn-primary me-sm-3 me-1">Update</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            </div>
                        </div>
                    </div>
                    <!---->

                     <!-- Admin Dashboard -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <?php if (isset($_GET['msgtc']) && $_GET['msgtc'] == 'success') {?>
                        <div class="alert alert-success alert-container mb-3" role="alert">
                       Tax code updated successfully.
                        </div>
                        <?php } ?>

                        <?php if (isset($_GET['msgtc']) && $_GET['msgtc'] == 'failed') {?>
                        <div class="alert alert-danger alert-container mb-3" role="alert">
                        Sorry!! Try Again!  
                        </div>
                        <?php } ?>

                        <div class="row">
                            <div class="col-md-6">
                                <form id="taxcodeform" name="taxcodeform" action="adm-password-update.php" method="POST">
                                <div class="card mb-4">
                                    <h5 class="card-header">Update Tax Code</h5>
                                    <div class="card-body">
                                        <div>
                                            <label for="txcode1" class="form-label">Party Menu</label>
                                            <input type="text" class="form-control" required id="taxcode1" name="taxcodepm" value="<?php echo $taxcodeName[1]; ?>">
                                        </div>

                                        <div>
                                            <label for="txcode2" class="form-label">Meal Prep</label>
                                            <input type="text" class="form-control" required id="taxcode2" name="taxcodemp" value="<?php echo $taxcodeName[2]; ?>">
                                        </div>
                                         
                                         <div>
                                            <label for="txcode3" class="form-label">Mixologist</label>
                                            <input type="text" class="form-control" required id="taxcode3" name="taxcodemix" value="<?php echo $taxcodeName[3]; ?>">
                                        </div>

                                        <div>
                                            <label for="txcode4" class="form-label">Nutritionist/Dietician</label>
                                            <input type="text" class="form-control" required id="taxcode4" name="taxcodend" value="<?php echo $taxcodeName[4]; ?>">
                                        </div>

                                        <div>
                                            <label for="txcode5" class="form-label">Cooking Help</label>
                                            <input type="text" class="form-control" required id="taxcode5" name="taxcodech" value="<?php echo $taxcodeName[5]; ?>">
                                        </div>
                                        
                                          <div>
                                            <label for="txcode6" class="form-label">Cooking Class</label>
                                            <input type="text" class="form-control" required id="taxcode6" name="taxcodecls" value="<?php echo $taxcodeName[6]; ?>">
                                        </div>
                                        
                                        <div class="text-end pt-4">
                                            <button type="submit" id="taxcode" name="taxcode" class="btn btn-primary me-sm-3 me-1">Update</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            </div>
                        </div>
                    </div>
                    <!---->



                <!-- Footer -->
                <?php include('include-footer.php'); ?>
                <!---->
                </div>

            </main>
            <!---->
        </div>
    </div>

    <?php include('include-scripts.php'); ?>
    
    <!-- Page JS -->
    <script src="../js/app-ecommerce-order-list.js"></script>
    <script src="../js/dashboard.js"></script>
    <!---->
    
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
