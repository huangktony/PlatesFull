<?php
    include('include-config.php');
    $pageTitle = 'Stat Counter | Admin Dashboard';

$msg = $fmsg = "";
if(isset($_GET['fmsg']) && $_GET['fmsg'] == 'failed') {  $fmsg = 'Something went wrong.Try again!';  }
if(isset($_GET['upmsg']) && $_GET['upmsg'] == 'success') { $msg = 'Stat counter updated successfully!'; }

    if(isset($_POST['submit'])) { 
         $verifiedChefs   = trim($_POST['verifiedChefs']);
         $householdServed = trim($_POST['householdServed']);
         $mealsCooked     = trim($_POST['mealsCooked']);
         $guestsServed    = trim($_POST['guestsServed']);
            $statUpdateSql1 = $mysqli->query("UPDATE stat_counter SET statCount='$verifiedChefs' WHERE statID=1");
            $statUpdateSql2 = $mysqli->query("UPDATE stat_counter SET statCount='$householdServed' WHERE statID=2");
            $statUpdateSql3 = $mysqli->query("UPDATE stat_counter SET statCount='$mealsCooked' WHERE statID=3");
            $statUpdateSql4 = $mysqli->query("UPDATE stat_counter SET statCount='$guestsServed' WHERE statID=4");
            if($statUpdateSql1 == true && $statUpdateSql2 == true && $statUpdateSql3 == true && $statUpdateSql4 == true) {
                header("Location: adm-stat-counter.php?upmsg=success"); exit;
            }
            if($statUpdateSql1 == false || $statUpdateSql2 == false || $statUpdateSql3 == false || $statUpdateSql4 == false) {
                header("Location: adm-stat-counter.php?fmsg=failed"); exit;
            }
    }

        $statCount = array();
        $s = 1;
        $statSql = $mysqli->query("SELECT * FROM stat_counter");
        While($statRow = mysqli_fetch_array($statSql)) {
            $statID        = $statRow['statID'];
            $statName      = $statRow['statName'];
            $statCount[$s] = $statRow['statCount'];
            $s++;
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
                        <form name="statCounterForm" id="statCounterForm" action="adm-stat-counter.php" method="post">
                            <div class="row">

                                 <?php if($msg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                                    <?php echo $msg; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div><?php } ?>

                                    <?php if($fmsg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                                    <?php echo $fmsg; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div><?php } ?>
                                    
                                <div class="col-md-6">
                                    <div class="card mb-4">
                                        <h5 class="card-header">Stat Counters</h5>
                                        <div class="card-body">
                                            <div class="mb-4">
                                                <label for="verifiedChefs" class="form-label">Verified & trained chefs</label>
                                                <input type="text" class="form-control" id="verifiedChefs" name="verifiedChefs" aria-describedby="verifiedChefs" value="<?php echo $statCount[1]; ?>" required />
                                            </div> 
                                            
                                            <div class="mb-4">
                                                <label for="householdServed" class="form-label">Households served</label>
                                                <input type="text" class="form-control" id="householdServed" name="householdServed" aria-describedby="householdServed" value="<?php echo $statCount[2]; ?>" required />
                                            </div>
                                            
                                            <div class="mb-4">
                                                <label for="mealsCooked" class="form-label">Meals cooked with love</label>
                                                <input type="text" class="form-control" id="mealsCooked" name="mealsCooked" aria-describedby="mealsCooked" value="<?php echo $statCount[3]; ?>" required />
                                            </div>
                                            
                                            <div class="mb-4">
                                                <label for="guestsServed" class="form-label">Guests Served</label>
                                                <input type="text" class="form-control" id="guestsServed" name="guestsServed" aria-describedby="guestsServed" value="<?php echo $statCount[4]; ?>" required />
                                            </div>
                                            
                                            <div class="text-end">
                                                <button type="reset" class="btn btn-label-secondary">Reset</button>
                                                <button type="submit" id="submit" name="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                        </form>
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

</body>
</html>
