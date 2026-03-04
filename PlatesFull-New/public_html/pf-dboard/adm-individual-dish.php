<?php
    include('include-config.php');
    $pageTitle = 'Admin Dashboard - Individual Dish';

    $msg = $fmsg = "";
if(isset($_GET['insmsg']) && $_GET['insmsg'] == 'success') { $msg = 'Individual Dish created successfully!'; }
if(isset($_GET['upmsg']) && $_GET['upmsg'] == 'success') { $msg = 'Individual Dish updated successfully!'; }
if(isset($_GET['delmsg']) && $_GET['delmsg'] == 'deleted') { $msg = 'Individual Dish deleted successfully!'; }
if(isset($_GET['showmsg']) && $_GET['showmsg'] == 'show') { $msg = 'Individual Dish Activated successfully!'; }
if(isset($_GET['hidemsg']) && $_GET['hidemsg'] == 'hide') { $msg = 'Individual Dish deactivated successfully!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'noedit') { $fmsg = 'Individual Dish not found!'; }

if(isset($_GET['did'])) { 
    $did = $_GET['did']; 
    $delete = $mysqli->query("UPDATE individual_dish SET idishFlag=0 WHERE idishID=$did");
    if($delete == true) {
    header("location:adm-individual-dish.php?delmsg=deleted");
    }
}

if(isset($_GET['show'])) {
    $show = $_GET['show']; 
    $showSql = $mysqli->query("UPDATE individual_dish SET idishActive='Active' WHERE idishID=$show");
    if($showSql == true) {
    header("location:adm-individual-dish.php?showmsg=show");
    }
}


if(isset($_GET['hide'])) {
    $hide = $_GET['hide']; 
    $hideSql = $mysqli->query("UPDATE individual_dish SET idishActive='Inactive' WHERE idishID=$hide");
    if($hideSql == true) {
     header("location:adm-individual-dish.php?hidemsg=hide");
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
                
                    <!-- Admin - Chef Signup -->
                    <div class="container-xxl container-p-y">
                        <div class="row">
                            <?php
                            if($msg != '') { ?>
                            <div class="alert alert-primary alert-dismissible" role="alert">
                                <?php echo $msg; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <?php } ?>
        
                            <?php if($fmsg != '') { ?>
                            <div class="alert alert-primary alert-dismissible" role="alert">
                                <?php echo $fmsg; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <?php } ?>
                            <div class="col-12">
                                <div class="card">
                                    <h3 class="p-4 fw-semibold">All Individual Dishes</h3>
                                    
                                    <div class="card-datatable table-responsive mb-5">
                                         <table id="3cm-tbl" class="datatables-order table table-striped border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-nowrap" style="text-transform: none;">S.No</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Actions</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Chef Name</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Dish Name</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Dish Price</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Dish Image</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Menu Details</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Cuisine</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Preparation</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Dish Category</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Duration</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Status</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Attributes</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Best Practices</th>
                                                </tr>
                                            </thead>
                                            <tbody> 
                                        <?php
                                        $i=1;
                                        // $chefID = $_SESSION['pfd-details']['userID'];
                                        $idishSql = $mysqli->query("SELECT * FROM individual_dish WHERE idishFlag=1 ORDER BY idishID DESC");
                                        $idishSqlCount = mysqli_num_rows($idishSql);
                                        if($idishSqlCount > 0) {
                                           while($idishRow = mysqli_fetch_array($idishSql)) {
                                            $idishIDVal             = trim($idishRow['idishID']);
                                            $idishNameVal           = trim($idishRow['idishName']);

                                            $idishTypeVal           = trim($idishRow['idishType']);
                                            $idishServingDetailsVal = trim($idishRow['idishServingDetails']);
                                            $idishPriceVal          = trim($idishRow['idishPrice']);
                                            $idishMinQtyVal         = trim($idishRow['idishMinQty']);
                                            $idishMaxQtyVal         = trim($idishRow['idishMaxQty']);

                                            $idishMenuDetailsVal    = trim($idishRow['idishMenuDetails']);
                                            $idishImageVal          = trim($idishRow['idishImage']); 

                                            $idishDishCategoryVal   = trim($idishRow['idishDishCategory']);
                                            $dishecategorySql     = $mysqli->query("SELECT * FROM sm_dish_category WHERE dishcategoryID='$idishDishCategoryVal' AND dishcategoryFlag=1");
                                            $dishecategoryRow     = mysqli_fetch_array($dishecategorySql); 
                                            $dishcategoryName = $dishecategoryRow['dishcategoryName'];

                                            $idishMinimumSpendVal      = trim($idishRow['idishMinimumSpend']);

                                            $idishCuisineVal = trim($idishRow['idishCuisine']);
                                            $dishesSql     = $mysqli->query("SELECT * FROM sm_cuisines WHERE cuisinesID='$idishCuisineVal' AND cuisinesFlag=1");
                                            $dishesRow     = mysqli_fetch_array($dishesSql); 
                                            $cuisinesName = $dishesRow['cuisinesName'];

                                            $idishDurationVal          = trim($idishRow['idishDuration']);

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

                                            $idishActive               = trim($idishRow['idishActive']); 

                                            $chefID           = $idishRow['chefID'];
                                             $chefSql          = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
                                             $chefRow          = mysqli_fetch_array($chefSql);
                                             $chefUniqueID     = $chefRow['chefUniqueID'];
                                             $chefUsername     = $chefRow['chefUsername'];
                                             $chefFirstName    = $chefRow['chefFirstName'];
                                             $chefFirstNameUrl = str_replace(' ', '-', strtolower($chefFirstName));
                                             $chefLastName     = $chefRow['chefLastName'];
                                             ?>
                                                <tr>
                                                   <td><small><?php echo $i; ?></small></td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                                <i class="ti ti-dots-vertical"></i>
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <?php if($idishActive == 'Active') { ?>
                                                                <a class="dropdown-item" href="adm-individual-dish.php?hide=<?php echo $idishIDVal; ?>"><i class="ti ti-brand-telegram"></i>Click to Hide</a>
                                                                <?php } ?>
                                                                <?php if($idishActive == 'Inactive') { ?>
                                                                <a class="dropdown-item" href="adm-individual-dish.php?show=<?php echo $idishIDVal; ?>"><i class="ti ti-brand-telegram"></i>Click to Show</a>
                                                                <?php } ?>
                                                                <a class="dropdown-item" href="adm-view-menu-details.php?eid=<?php echo $idishIDVal; ?>"><i class="ti ti-eye me-1"></i> View</a>
                                                                <a class="dropdown-item" href="adm-create-individual-dish.php?eid=<?php echo $idishIDVal; ?>"><i class="ti ti-pencil me-1"></i> Edit</a>
                                                                <a class="dropdown-item" onclick="return confirm('Are you sure you want to delete this individual dish?');" href="adm-individual-dish.php?did=<?php echo $idishIDVal; ?>"><i class="ti ti-trash me-1"></i> Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td><small><a href='<?php echo $pgl_chef_profile; ?>/<?php echo $chefFirstNameUrl; ?>/<?php echo $chefUniqueID; ?>' target="_blank"><?php echo $chefFirstName; ?></a></small></td>
                                                    <td><small><?php echo $idishNameVal; ?></small></td>
                                                    <td><small><?php echo '$'.$idishPriceVal; ?></small></td>
                                                    <td><img height="100" width="100" src="<?php echo $dishDocumentsFolder; ?><?php echo $idishImageVal; ?>"></td>
                                                    <td><small><?php echo $idishMenuDetailsVal; ?></small></td>
                                                    <td><small><?php echo $cuisinesName; ?></small></td>
                                                     <td><small><?php echo $idishTypeVal; ?></small></td>
                                                    <td><small><?php echo $dishcategoryName; ?></small></td>
                                                    <td><small><?php echo $idishDurationVal.' mins'; ?></small></td>
                                                    <td><small><?php echo $idishActive; ?></small></td>
                                                    <td><small><?php echo $dietaryattributesNameAll; ?></small></td>
                                                    <td><small><?php echo $bestpracticeNameAll; ?></small></td>
                                                </tr>
                                                <?php $i++; } } ?>

                                                <?php if($idishSqlCount == 0) { ?>
                                                    <tr><td colspan="12">No record found</td></tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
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
    <script src="../js/datatables.min.js"></script>
    <script>
        new DataTable('#3cm-tbl', {
            layout: {
                topStart: {
                    buttons: [
                        'pageLength',
                        'colvis'
                    ]
                }
            }
        });
    </script>
    <!---->

</body>
</html>
