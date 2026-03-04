<?php
include('include-config.php');
$pageTitle       = 'Admin Dashboard - View Party Package';

  if(isset($_GET['pmuid'])){
    $partymenuUniqueIDVal = $_GET['pmuid'];
    $partymenuSql         = $mysqli->query("SELECT * FROM party_menu WHERE partymenuUniqueID='$partymenuUniqueIDVal'");
    $pmSqlCount           = mysqli_num_rows($partymenuSql);
    if($pmSqlCount == 0) {
      header("Location:cg-manage-party-menu.php?msg=noedit"); exit;
    }
    if ($pmSqlCount == 1) {
            $pmRow = mysqli_fetch_array($partymenuSql);

            $chefID       = trim($pmRow['chefID']);
            $chefSql      = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
            $chefRow      = mysqli_fetch_array($chefSql);
            $chefFullName      = $chefRow['chefFirstName'].' '.$chefRow['chefLastName'];

            $partymenuID              = trim($pmRow['partymenuID']);
            $partymenuUniqueID        = trim($pmRow['partymenuUniqueID']);
            $partymenuName            = trim($pmRow['partymenuName']);
            $partymenuDetails         = trim($pmRow['partymenuDetails']);
           
              $partymenuImagesVal  = json_decode($pmRow['partymenuImages'], TRUE);
              $partymenuImageVal1  =  $partymenuImagesVal[1];
              $partymenuImageVal2  =  $partymenuImagesVal[2];
              $partymenuImageVal3  =  $partymenuImagesVal[3];
              $partymenuImageVal4  =  $partymenuImagesVal[4];
              $partymenuImageVal5  =  $partymenuImagesVal[5];

          

            
              $partymenuMinimumSpend      = trim($pmRow['partymenuMinimumSpend']);
              $partymenuPerPersonStarting = trim($pmRow['partymenuPerPersonStarting']);
              $partymenuDuration          = trim($pmRow['partymenuDuration']);
                $partymenuWaitStaffRequiredFromVal = trim($pmRow['partymenuWaitStaffRequiredFrom']);
              $partymenuWaitStaffChargeVal       = trim($pmRow['partymenuWaitStaffCharge']);
            
            $partymenuDuration = trim($pmRow['partymenuDuration']);
            $partymenuDietaryAttributes = $pmRow['partymenuDietaryAttributes'];
           
           

            $partymenuStatus = trim($pmRow['partymenuStatus']);
            $partymenuActiveStatus = trim($pmRow['partymenuActiveStatus']);
    }
}
?>
<!doctype html>
<!--<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact layout-menu-collapsed" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template">-->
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
                   
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h6 class="mb-4"><a href="adm-manage-party-helper.php"><i class="menu-icon tf-icons ti ti-arrow-back-up-double me-0"></i> back to <b><u>Party package</u></b> listing</a></h6>
                        <div class="row">
                          
                            <div class="col-lg-6 col-sm-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h4 class="fw-semibold">Party Package by <?php echo $chefFullName; ?></h4>
                                    </div>
                                    <div class="card-body mb-3">
                                        <div>
                                            <ul class="mb-4">
                                                <li class="mb-2"><h5>Name of Party Package : <?php echo $partymenuName; ?></h5></li>
                                               
                                                <li class="mb-2"><em>Minimum Spend for the event : </em>$<?php echo $partymenuMinimumSpend; ?></li>
                                               

                                                 <li class="mb-2"><em>Helping Assistant required from : </em><?php echo $partymenuWaitStaffRequiredFromVal; ?></li>
                                                <li class="mb-2"><em>Helping Assistant charge : </em>$<?php echo $partymenuWaitStaffChargeVal; ?></li>

                                                <li class="mb-2"><em>Starting at : </em>$<?php echo $partymenuPerPersonStarting; ?></li>
                                                <li class="mb-2"><em>Event Duration : </em><?php echo $partymenuDuration; ?> minutes</li>
                                                
                                            </ul>
                                        </div>
                                        <h4>Party Package Images</h4>
                                        <div class="p-3">
                                            <div id="carouselDish" class="carousel slide" data-bs-ride="carousel">
                                                <div class="carousel-inner">
                                                    <?php if($partymenuImageVal1 != '') { ?>
                                                    <div class="carousel-item active">
                                                        <img class="img-fluid" src="<?php echo $dishDocumentsFolder; ?><?php echo $partymenuImageVal1; ?>">
                                                    </div>
                                                    <?php } ?>

                                                    <?php if($partymenuImageVal2 != '') { ?>
                                                    <div class="carousel-item">
                                                        <img class="img-fluid" src="<?php echo $dishDocumentsFolder; ?><?php echo $partymenuImageVal2; ?>">
                                                    </div>
                                                    <?php } ?>

                                                    <?php if($partymenuImageVal3 != '') { ?>
                                                    <div class="carousel-item">
                                                        <img class="img-fluid" src="<?php echo $dishDocumentsFolder; ?><?php echo $partymenuImageVal3; ?>">
                                                    </div>
                                                    <?php } ?>

                                                    <?php if($partymenuImageVal4 != '') { ?>
                                                    <div class="carousel-item">
                                                        <img class="img-fluid" src="<?php echo $dishDocumentsFolder; ?><?php echo $partymenuImageVal4; ?>">
                                                    </div>
                                                    <?php } ?>

                                                    <?php if($partymenuImageVal5 != '') { ?>
                                                    <div class="carousel-item">
                                                        <img class="img-fluid" src="<?php echo $dishDocumentsFolder; ?><?php echo $partymenuImageVal5; ?>">
                                                    </div>
                                                    <?php } ?>
                                                </div>
                                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselDish" data-bs-slide="prev">
                                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Previous</span>
                                                </button>
                                                <button class="carousel-control-next" type="button" data-bs-target="#carouselDish" data-bs-slide="next">
                                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Next</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div> 
                            </div>

                            <div class="col-lg-6 col-sm-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h4 class="fw-semibold">Package - Options</h4>
                                    </div>
                                    <div class="card-body mb-3">
                                        <div>
                                            <?php
                                            $i=1;
                                            $pmcSql = $mysqli->query("SELECT * FROM party_menu_course WHERE pmcourseFlag=1 AND partymenuUniqueID='$partymenuUniqueIDVal' ORDER BY pmcourseID ASC");
                                            while ($pmcRow = mysqli_fetch_assoc($pmcSql)) {
                                                $pmcourseID           = $pmcRow['pmcourseID'];
                                                $pmcourseUniqueID     = $pmcRow['pmcourseUniqueID'];
                                                $pmcourseName         = $pmcRow['pmcourseName'];
                                                $pmcourseDetails      = $pmcRow['pmcourseDetails'];
                                                $pmcourseType         = $pmcRow['pmcourseType'];
                                                $pmcourseMaxDishPick  = $pmcRow['pmcourseMaxDishPick'];
                                                $pmcourseActiveStatus = $pmcRow['pmcourseActiveStatus'];
                                            ?>
                                            <h5><?php echo $pmcourseName.' <span style="font-size: small;">('.$pmcourseType.') - Please select '.$pmcourseMaxDishPick.' or more dishes</span>'; ?></h5>

                                            <?php if($pmcourseDetails != '') { ?>
                                            <p class="py-2"><?php echo 'Description/Options : '.$pmcourseDetails; ?></p>
                                            <?php } ?>
                                            <ul class="ps-5 mb-3" style="list-style: square;">
                                            <?php
                                            $pmdSql = $mysqli->query("SELECT * FROM party_menu_dish WHERE pmdishFlag=1 AND partymenuUniqueID='$partymenuUniqueIDVal' AND pmcourseID='$pmcourseID' ORDER BY pmdishID ASC");
                                            while ($pmdRow = mysqli_fetch_assoc($pmdSql)) {
                                                 $pmdishName         = $pmdRow['pmdishName'];
                                                 $pmdishCost         = $pmdRow['pmdishCost'];
                                            ?>
                                            <li><?php echo $pmdishName; ?> - $<?php echo $pmdishCost; ?></li>
                                            <?php } ?>
                                            </ul>
                                            <hr>
                                            <?php $i++; }  ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                <!-- Footer -->
                <?php include('include-footer.php'); ?>
                <!---->
                
                </div>
            </main>
            
        </div>
        <!---->
    </div>
    <!---->

    <?php include('include-scripts.php'); ?>

</body>
</html>
