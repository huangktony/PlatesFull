<?php
include('include-config.php');
$pageTitle       = 'Chef Dashboard - View Party Menu';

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

            $partymenuCuisine         = trim($pmRow['partymenuCuisine']);
            $dishesSql    = $mysqli->query("SELECT * FROM sm_cuisines WHERE cuisinesID='$partymenuCuisine' AND cuisinesFlag=1");
            $dishesRow    = mysqli_fetch_array($dishesSql); 
            $cuisinesName = $dishesRow['cuisinesName'];

             $partymenuPerPersonCharge   = trim($pmRow['partymenuPerPersonCharge']);
              $partymenuMinimumSpend      = trim($pmRow['partymenuMinimumSpend']);
              $partymenuPerPersonStarting = trim($pmRow['partymenuPerPersonStarting']);
              $partymenuDuration          = trim($pmRow['partymenuDuration']);

              $partymenuWaitStaffRequiredFromVal = trim($pmRow['partymenuWaitStaffRequiredFrom']);
              $partymenuWaitStaffChargeVal       = trim($pmRow['partymenuWaitStaffCharge']);
            
            $partymenuDuration = trim($pmRow['partymenuDuration']);
            $partymenuDietaryAttributes = $pmRow['partymenuDietaryAttributes'];
            $dietaryAttributesNameAll = '';
            if ($partymenuDietaryAttributes != "") {
                $partymenuDietaryAttributesArr = json_decode($partymenuDietaryAttributes, TRUE);
                $dietaryAttributesName = array();
                foreach ($partymenuDietaryAttributesArr as $attribute) {
                    $daSql = $mysqli->query("SELECT * FROM sm_dietary_attributes WHERE dietaryattributesID='$attribute'");
                    $daRow = mysqli_fetch_array($daSql); 
                    $dietaryAttributesName[] = $daRow['dietaryattributesName'];
                }
                $dietaryAttributesNameAll = implode(", ", $dietaryAttributesName);
            }

            $partymenuBestPractices = $pmRow['partymenuBestPractices'];
            $bestPracticesNameAll = '';
            if ($partymenuBestPractices != "") {
                $partymenuBestPracticesArr = json_decode($partymenuBestPractices, TRUE);
                $bestPracticesName = array();
                foreach ($partymenuBestPracticesArr as $practice) {
                    $bpSql = $mysqli->query("SELECT * FROM sm_best_practices WHERE bestpracticeID='$practice'");
                    $bpRow = mysqli_fetch_array($bpSql); 
                    $bestPracticesName[] = $bpRow['bestpracticeName'];
                }
                $bestPracticesNameAll = implode(", ", $bestPracticesName);
            }

            $partymenuStatus = trim($pmRow['partymenuStatus']);
            $partymenuActiveStatus = trim($pmRow['partymenuActiveStatus']);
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

                <!-- Create Individual Dish -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h6 class="mb-4"><a href="cg-manage-party-menu.php"><i class="menu-icon tf-icons ti ti-arrow-back-up-double me-0"></i> back to <b><u>Party Menu</u></b> listing</a></h6>
                        <div class="row">
                            <div class="col-lg-6 col-sm-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h4 class="fw-semibold">Party Menu by <?php echo $chefFullName; ?></h4>
                                    </div>
                                    <div class="card-body mb-3">
                                        <div>
                                            <ul class="mb-4">
                                                <li class="mb-2"><h5>Name of Party Menu : <?php echo $partymenuName; ?></h5></li>
                                                <li class="mb-2"><em>Cuisine : </em><?php echo $cuisinesName; ?></li>
                                                <li class="mb-2"><em>Minimum Spend for the dish : </em>$<?php echo $partymenuMinimumSpend; ?></li>
                                                <li class="mb-2"><em>Per Person Service Charge : </em>$<?php echo $partymenuPerPersonCharge; ?></li>

                                                  <li class="mb-2"><em>Cooking Assistant required from : </em><?php echo $partymenuWaitStaffRequiredFromVal; ?></li>
                                                <li class="mb-2"><em>Cooking Assistant charge : </em>$<?php echo $partymenuWaitStaffChargeVal; ?></li>
                                                
                                                <li class="mb-2"><em>Starting at (per person) : </em>$<?php echo $partymenuPerPersonStarting; ?></li>
                                                <li class="mb-2"><em>Course Duration : </em><?php echo $partymenuDuration; ?> minutes</li>
                                                <li class="mb-2"><em>Dietary Attributes : </em><?php echo $dietaryAttributesNameAll; ?></li>
                                                <li class="mb-2"><em>Best Practices : </em><?php echo $bestPracticesNameAll; ?></li>
                                            </ul>
                                        </div>
                                        <h4>Party Menu Images</h4>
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
                                        <h4 class="fw-semibold">Courses - Dishes Menu Details</h4>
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
                                               <!--  <li>Mushroom Arancini - $15</li>
                                                <li>Rock Shrimp Potstickers - $15</li> -->
                                            </ul>
                                            <hr>
                                             <?php $i++; }  ?>


                                            <!-- <h5>Appetizer</h5>
                                            <ul class="mb-3">
                                                <li>Maryland Blue Crab Cakes - $25</li>
                                                <li>Mushroom Arancini - $15</li>
                                                <li>Rock Shrimp Potstickers - $15</li>
                                            </ul>
                                            <hr>
                                            <h5>Main Dish</h5>
                                            <ul class="mb-3">
                                                <li>Red Snapper Tacos - $25</li>
                                                <li>African Spiced ½ Chicken - $20</li>
                                                <li>Roast Chicken with Garlic Herb Potatoes - $25</li>
                                                <li>Pan Seared Sea Bass - $20</li>
                                                <li>Chicken Masala - $20</li>
                                            </ul>
                                            <hr>
                                            <h5>Dessert</h5>
                                            <ul class="mb-3">
                                                <li>Poached Pear Crepe Suzette - $15</li>
                                                <li>Chocolate Lava Cake - $15</li>
                                                <li>Creame Brule - $15</li>
                                            </ul> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!---->

                  <!-- Footer -->
                <?php include('include-footer.php'); ?>
                <!---->

            </main>
        </div>
        <!---->

    </section>
    <!---->

    <?php include('include-scripts.php'); ?>
                   
    <!-- Page JS -->
    <script src="../js/dashboard.js"></script>
    <!---->
</body>
</html>
