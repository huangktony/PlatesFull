<?php
    include('include-config.php');
    $pageTitle = 'Menu Details | Admin Dashboard';

    if(isset($_GET['eid'])){
        $idishIDVal    = $_GET['eid'];
        $idishSql      = $mysqli->query("SELECT * FROM individual_dish WHERE idishID='$idishIDVal'");
        $idishSqlCount = mysqli_num_rows($idishSql);
            if($idishSqlCount == 1) {
                $idishRow               = mysqli_fetch_array($idishSql);
                $idishNameVal           = $idishRow['idishName'];

                $idishTypeVal           = trim($idishRow['idishType']);
                $idishServingDetailsVal = trim($idishRow['idishServingDetails']);
                $idishPriceVal          = trim($idishRow['idishPrice']);
                $idishMinQtyVal         = trim($idishRow['idishMinQty']);
                $idishMaxQtyVal         = trim($idishRow['idishMaxQty']);

                $idishMenuDetailsVal    = trim($idishRow['idishMenuDetails']);
                $idishIngredientsVal    = trim($idishRow['idishIngredients']);
                $idishImageVal          = $idishRow['idishImage']; 
                $idishDishCategoryVal   = trim($idishRow['idishDishCategory']);
                $idishMinimumSpendVal   = $idishRow['idishMinimumSpend'];
                $idishCuisineVal        = trim($idishRow['idishCuisine']);
                $idishDurationVal       = $idishRow['idishDuration'];
                if($idishRow['idishDietaryAttributes'] != '') { $idishDietaryAttributesArr = json_decode($idishRow['idishDietaryAttributes'], TRUE); }
                if($idishRow['idishBestPractices'] != '') { $idishBestPracticesArr = json_decode($idishRow['idishBestPractices'], TRUE); }
                $idishActive               = trim($idishRow['idishActive']);

                $idishDishCategoryVal   = trim($idishRow['idishDishCategory']);
                $dishecategorySql     = $mysqli->query("SELECT * FROM sm_dish_category WHERE dishcategoryID='$idishDishCategoryVal' AND dishcategoryFlag=1");
                $dishecategoryRow     = mysqli_fetch_array($dishecategorySql); 
                $dishcategoryName = $dishecategoryRow['dishcategoryName'];

                $idishCuisineVal = trim($idishRow['idishCuisine']);
                $dishesSql     = $mysqli->query("SELECT * FROM sm_cuisines WHERE cuisinesID='$idishCuisineVal' AND cuisinesFlag=1");
                $dishesRow     = mysqli_fetch_array($dishesSql); 
                $cuisinesName = $dishesRow['cuisinesName'];


                $idishDietaryAttributes = $idishRow['idishDietaryAttributes'];
                $dietaryattributesNameAll = '';
                if($idishDietaryAttributes != "") {
                    $idishDietaryAttributesArr = json_decode($idishDietaryAttributes, TRUE);
                    $dietaryattributesName = array();
                    foreach($idishDietaryAttributesArr as $idishDietaryAttributesArrVal) {
                    $daSql = $mysqli->query("SELECT * FROM sm_dietary_attributes WHERE dietaryattributesID='$idishDietaryAttributesArrVal'");
                    $daRow = mysqli_fetch_array($daSql); 
                    $dietaryattributesName[] = $daRow['dietaryattributesName'];
                    } 
                    $dietaryattributesNameAll = implode("<br>",$dietaryattributesName);
                }

                $idishBestPractices     = $idishRow['idishBestPractices'];
                $bestpracticeNameAll = '';
                if($idishBestPractices != "") {
                    $idishBestPracticesArr = json_decode($idishBestPractices, TRUE);
                    $bestpracticeName = array();
                    foreach($idishBestPracticesArr as $idishBestPracticesArrVal) {
                    $bpSql = $mysqli->query("SELECT * FROM sm_best_practices WHERE bestpracticeID='$idishBestPracticesArrVal'");
                    $bpRow = mysqli_fetch_array($bpSql); 
                    $bestpracticeName[] = $bpRow['bestpracticeName'];
                    } 
                    $bestpracticeNameAll = implode("<br>",$bestpracticeName);
                }

            }
            if($idishSqlCount == 0) {
                 header("Location:cg-manage-sample-menu.php?msg=noedit"); exit;
            }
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
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="row">
                                    <div class="col-lg-12 mb-3">
                                        <a href="adm-individual-dish.php"><h6 class="text-warning mb-3"><< back to all menu listing</h6></a>
                                        <!-- Booking Details -->
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <h4 class="mb-3">Menu Details</h4>
                                                <ul class="list-unstyled mb-4 mt-3">
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Dish Image:</span> 
                                                        <span class="col-8"><img class="img-thumbnail" style="height: 300px;" src="<?php echo $dishDocumentsFolder; ?><?php echo $idishImageVal; ?>"></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Dish Name:</span> 
                                                        <span class="col-8"><?php echo $idishNameVal; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Dish Price:</span> 
                                                        <span class="col-8"><?php echo '$ '. $idishPriceVal; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Preparation Type:</span> 
                                                        <span class="col-8"><?php echo $idishTypeVal; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Serving/Quantity Details:</span> 
                                                        <span class="col-8"><?php echo $idishServingDetailsVal; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Minimum Order Quantity:</span> 
                                                        <span class="col-8"><?php echo $idishMinQtyVal; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Maximum Order Quantity:</span> 
                                                        <span class="col-8"><?php echo $idishMaxQtyVal; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Dish Category:</span> 
                                                        <span class="col-8"><?php echo $dishcategoryName; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Cuisine:</span> 
                                                        <span class="col-8"><?php echo $cuisinesName; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Duration (in minutes):</span> 
                                                        <span class="col-8"><?php echo $idishDurationVal; ?></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Dietary Attributes:</span> 
                                                        <span class="col-8"><?php echo $dietaryattributesNameAll; ?><hr></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Best Practices:</span> 
                                                        <span class="col-8"><?php echo $bestpracticeNameAll; ?><hr></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Menu Ingredients:</span> 
                                                        <span class="col-8"><?php echo $idishIngredientsVal; ?><hr></span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <span class="fw-bold col-4 mx-2">Menu Details:</span> 
                                                        <span class="col-8"><?php echo $idishMenuDetailsVal; ?></span>
                                                    </li>
                                                </ul>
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
