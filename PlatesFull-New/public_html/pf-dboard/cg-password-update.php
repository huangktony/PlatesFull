<?php
    include('include-config.php');
    $pageTitle = 'Chef Dashboard - Password Update'; 

    $msg = $fmsg = '';
    if(isset($_GET['msg']) && $_GET['msg'] == 'invalidcuid') { $msg = 'Chef not found...!!!'; }
    if(isset($_GET['msg']) && $_GET['msg'] == 'mailsent') { $msg = 'Invite email sent to chef...!!!'; }
    
    if(isset($_POST['submit'])) { 
        $cid              = $_SESSION['pfd-details']['userID'];
        $password         = trim($_POST['password']);
        $chefPasswordHash = password_hash($password, PASSWORD_DEFAULT); 
    
        $chefSql = $mysqli->query("UPDATE ppl_chef SET chefPassword='$password', chefPasswordHash='$chefPasswordHash',  chefEmailOTP='', chefEmailVerified='Yes' WHERE chefID='$cid'");
        if($chefSql == true) {
            header("Location:cg-password-update.php?msg=success"); exit;
        }
        if($chefSql == false) {
            header("Location:cg-password-update.php?msg=failed"); exit;
        }
    }
?>
<!doctype html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact layout-menu-collapsed" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template">

<?php include('include-header.php'); ?>

<body>
  <!-- Chef Dashboard -->
    <section class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            <!-- Sidebar Menu -->
            <?php include('include-cg-sidebar.php'); ?>
            <!---->

            <!-- Main Layout -->
            <main class="layout-page">

                <!-- Navbar -->
                <?php include('include-cg-navbar.php'); ?>
                <!---->

                
                    <!-- Admin - Chef Password -->
                    <div class="container-xxl container-p-y">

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

                        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'invalidlink') {?>
                        <div class="alert alert-danger alert-container mb-3" role="alert">
                        Invalid Reset Password Link!!!
                        </div>
                        <?php } ?>

                        <div class="row">
                            <div class="col-md-6">
                                <form id="passwordform" name="passwordform" action="cg-password-update.php" method="POST" onsubmit="return validatePass();">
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
                                            <button type="reset" class="btn btn-label-secondary">Reset</button>
                                            <button type="submit" id="submit" name="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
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
