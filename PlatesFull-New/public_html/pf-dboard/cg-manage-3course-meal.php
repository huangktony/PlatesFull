<?php
include('include-config.php');
$pageTitle = 'Chef Dashboard - Manage Cooking Class';

$msg = $fmsg = "";
if(isset($_GET['insmsg']) && $_GET['insmsg'] == 'success') { $msg = 'Cooking Class created successfully!'; }
if(isset($_GET['upmsg']) && $_GET['upmsg'] == 'success') { $msg = 'Cooking Class  updated successfully!'; }
if(isset($_GET['delmsg']) && $_GET['delmsg'] == 'deleted') { $msg = 'Cooking Class deleted successfully!'; }
if(isset($_GET['showmsg']) && $_GET['showmsg'] == 'show') { $msg = 'Cooking Class Activated successfully!'; }
if(isset($_GET['hidemsg']) && $_GET['hidemsg'] == 'hide') { $msg = 'Cooking Class deactivated successfully!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'noedit') { $fmsg = 'Cooking Class  not found!'; }

if(isset($_GET['did'])) {
    $did = $_GET['did']; 
    $delete = $mysqli->query("UPDATE three_course_meal SET tcmFlag=0 WHERE tcmID=$did");
    if($delete == true) {
    header("location:cg-manage-3course-meal.php?delmsg=deleted");
    }
}

if(isset($_GET['show'])) {
    $show = $_GET['show']; 
    $showSql = $mysqli->query("UPDATE three_course_meal SET tcmActive='Active' WHERE tcmID=$show");
    if($showSql == true) {
    header("location:cg-manage-3course-meal.php?showmsg=show");
    }
}


if(isset($_GET['hide'])) {
    $hide = $_GET['hide']; 
    $hideSql = $mysqli->query("UPDATE three_course_meal SET tcmActive='Inactive' WHERE tcmID=$hide");
    if($hideSql == true) {
     header("location:cg-manage-3course-meal.php?hidemsg=hide");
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

                <!-- Manage Cooking Class -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <?php if($msg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                                    <?php echo $msg; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div><?php } ?>

                                    <?php if($fmsg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                                    <?php echo $fmsg; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div><?php } ?>
                            <div class="col-12">
                                <div class="card">
                                    <h3 class="p-4 fw-semibold">Manage Cooking Class</h3>
                                    
                                    <div class="card-datatable table-responsive mb-5">
                                         <table id="3cm-tbl" class="datatables-order table table-striped border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-nowrap" style="text-transform: none;">S.No</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Actions</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Name</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Meal Image</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Class Details</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Cuisine</th>
                                                    <th class="text-nowrap" style="text-transform: none;">PP Charge</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Min. Spend</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Duration</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Status</th>
                                                    <!--<th class="text-nowrap" style="text-transform: none;">Attributes</th>
                                                    <!--<th class="text-nowrap" style="text-transform: none;">Best Practices</th>-->
                                                </tr>
                                            </thead>
                                            <tbody>
                                <?php
                                $i=1;
                                $chefID = $_SESSION['pfd-details']['userID'];
                                $tcmSql = $mysqli->query("SELECT * FROM three_course_meal WHERE chefID='$chefID' AND tcmFlag=1 ORDER BY tcmID DESC");
                                    $tcmSqlCount = mysqli_num_rows($tcmSql);
                                        if($tcmSqlCount > 0) {
                                            while($tcmRow                  = mysqli_fetch_array($tcmSql)) {
                                            $tcmIDVal              = trim($tcmRow['tcmID']);
                                            $tcmNameVal              = trim($tcmRow['tcmName']);
                                            $tcmMenuDetailsVal       = trim($tcmRow['tcmMenuDetails']);
                                            $tcmImageVal             = trim($tcmRow['tcmImage']); 
                                            $tcmPerPersonChargeVal   = trim($tcmRow['tcmPerPersonCharge']);
                                            $tcmMinimumSpendVal      = trim($tcmRow['tcmMinimumSpend']);

                                            $tcmCuisineVal = trim($tcmRow['tcmCuisine']);
                                            $dishesSql     = $mysqli->query("SELECT * FROM sm_cuisines WHERE cuisinesID='$tcmCuisineVal' AND cuisinesFlag=1");
                                            $dishesRow     = mysqli_fetch_array($dishesSql); 
                                            $cuisinesName = $dishesRow['cuisinesName'];

                                            $tcmDurationVal          = trim($tcmRow['tcmDuration']);

                                            /*$tcmDietaryAttributes = $tcmRow['tcmDietaryAttributes'];
                                            $dietaryattributesNameAll = '';
                                            if($tcmDietaryAttributes != "") {
                                                $tcmDietaryAttributesArr = json_decode($tcmDietaryAttributes, TRUE);
                                                $dietaryattributesName = array();
                                                foreach($tcmDietaryAttributesArr as $tcmDietaryAttributesArrVal) {
                                                $daSql = $mysqli->query("SELECT * FROM sm_dietary_attributes WHERE dietaryattributesID='$tcmDietaryAttributesArrVal'");
                                                $daRow = mysqli_fetch_array($daSql); 
                                                $dietaryattributesName[] = $daRow['dietaryattributesName'];
                                                } 
                                                $dietaryattributesNameAll = implode("<br>",$dietaryattributesName);
                                            }

                                            $tcmBestPractices     = $tcmRow['tcmBestPractices'];
                                            $bestpracticeNameAll = '';
                                            if($tcmBestPractices != "") {
                                                $tcmBestPracticesArr = json_decode($tcmBestPractices, TRUE);
                                                $bestpracticeName = array();
                                                foreach($tcmBestPracticesArr as $tcmBestPracticesArrVal) {
                                                $bpSql = $mysqli->query("SELECT * FROM sm_best_practices WHERE bestpracticeID='$tcmBestPracticesArrVal'");
                                                $bpRow = mysqli_fetch_array($bpSql); 
                                                $bestpracticeName[] = $bpRow['bestpracticeName'];
                                                } 
                                                $bestpracticeNameAll = implode("<br>",$bestpracticeName);
                                            }*/

                                            $tcmActive               = trim($tcmRow['tcmActive']); ?>
                                                <tr> 
                                                    <td><small><?php echo $i; ?></small></td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                                <i class="ti ti-dots-vertical"></i>
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <?php if($tcmActive == 'Active') { ?>
                                                                <a class="dropdown-item" href="cg-manage-3course-meal.php?hide=<?php echo $tcmIDVal; ?>"><i class="ti ti-brand-telegram"></i>Click to Hide</a>
                                                                <?php } ?>
                                                                <?php if($tcmActive == 'Inactive') { ?>
                                                                <a class="dropdown-item" href="cg-manage-3course-meal.php?show=<?php echo $tcmIDVal; ?>"><i class="ti ti-brand-telegram"></i>Click to Show</a>
                                                                <?php } ?>
                                                                <a class="dropdown-item" href="cg-create-3course-meal.php?eid=<?php echo $tcmIDVal; ?>"><i class="ti ti-pencil me-1"></i> Edit</a>
                                                                <a class="dropdown-item" onclick="return confirm('Are you sure you want to delete this Cooking Class?');" href="cg-manage-3course-meal.php?did=<?php echo $tcmIDVal; ?>"><i class="ti ti-trash me-1"></i> Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td><small><?php echo $tcmNameVal; ?></small></td>
                                                    <td><img height="100" width="100" src="<?php echo $dishDocumentsFolder; ?><?php echo $tcmImageVal; ?>"></td>
                                                    <td><small><?php echo $tcmMenuDetailsVal; ?></small></td>
                                                    <td><small><?php echo $cuisinesName; ?></small></td>
                                                    <td><small><?php echo '$'.$tcmPerPersonChargeVal; ?></small></td>
                                                    <td><small><?php echo '$'.$tcmMinimumSpendVal; ?></small></td>
                                                    <td><small><?php echo $tcmDurationVal.' mins'; ?></small></td>
                                                    <td><small><?php echo $tcmActive; ?></small></td>
                                                   <!-- <td><small><?php echo $dietaryattributesNameAll; ?></small></td>
                                                    <!--<td><small><?php echo $bestpracticeNameAll; ?></small></td>-->
                                                </tr>
                                                <?php $i++; } } ?>
                                            </tbody>
                                        </table>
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
    <script src="../js/datatables.min.js"></script>
    <script>
        new DataTable('#3cm-tbl', {
            layout: {
                topStart: {
                    buttons: [
                        'pageLength'
                    ]
                }
            }
        });
    </script>

</body>
</html>
