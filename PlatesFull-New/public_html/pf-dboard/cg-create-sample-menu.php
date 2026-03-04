<?php
include('include-config.php');
$pageTitle       = 'Chef Dashboard - Create Sample Menu';
$buttonName      = 'Create';
$samplemenuIDVal = 0; $samplemenuNameVal = $samplemenuCategoryVal = $samplemenuDetailsVal = "";

    if(isset($_POST['submit'])) { 
        $samplemenuID           = trim($_POST['samplemenuID']);
        $samplemenuName         = trim($_POST['samplemenuName']);
        $samplemenuName         = str_replace('"','\"',$samplemenuName);
        $samplemenuName         = str_replace("'","\'",$samplemenuName);

        $samplemenuCategory     = ''; //trim($_POST['samplemenuCategory']);
        $samplemenuDetails      = trim($_POST['samplemenuDetails']);
        $samplemenuDetails      = str_replace('"','\"',$samplemenuDetails);
        $samplemenuDetails      = str_replace("'","\'",$samplemenuDetails);

        $chefID                 = $_SESSION['pfd-details']['userID'];
        $samplemenuImage        = '';
        $samplemenuShow         = 'Active';
        $samplemenuCreatedDate  = date('Y-m-d h:i:s'); 
        $samplemenuModifiedDate = date('Y-m-d h:i:s'); 
        $samplemenuStatus       = 1;
        $samplemenuFlag         = 1;
        
        if($samplemenuID == 0) {
            $samplemenuInsertSql = $mysqli->query("INSERT INTO sample_menu (chefID, samplemenuName, samplemenuCategory, samplemenuDetails, samplemenuImage, samplemenuShow, samplemenuCreatedDate, samplemenuModifiedDate, samplemenuStatus, samplemenuFlag) VALUES ('$chefID', '$samplemenuName', '$samplemenuCategory' , '$samplemenuDetails', '$samplemenuImage', '$samplemenuShow', '$samplemenuCreatedDate', '$samplemenuModifiedDate', '$samplemenuStatus', '$samplemenuFlag') ");
            if($samplemenuInsertSql == true) {
                header("Location:cg-manage-sample-menu.php?insmsg=success"); exit;
            }
            if($samplemenuInsertSql == false) {
                header("Location:cg-manage-sample-menu.php?msg=failed"); exit;
            }
        }

        if($samplemenuID > 0) {
            $samplemenuUpdateSql = $mysqli->query("UPDATE sample_menu SET samplemenuName='$samplemenuName', samplemenuCategory='$samplemenuCategory', samplemenuDetails='$samplemenuDetails' WHERE samplemenuID='$samplemenuID'");
            if($samplemenuUpdateSql == true) {
                header("Location:cg-manage-sample-menu.php?upmsg=success"); exit;
            }
            if($samplemenuUpdateSql == false) {
                header("Location:cg-manage-sample-menu.php?msg=failed"); exit;
            }
        }
    }


    if(isset($_GET['eid'])){
        $buttonName         = 'Update';
        $pageTitle          = 'Chef Dashboard - Update Sample Menu';
        $samplemenuIDVal    = $_GET['eid'];
        $samplemenuSql      = $mysqli->query("SELECT * FROM sample_menu WHERE samplemenuID='$samplemenuIDVal'");
        $samplemenuSqlCount = mysqli_num_rows($samplemenuSql);
            if($samplemenuSqlCount == 1) {
                $samplemenuRow         = mysqli_fetch_array($samplemenuSql);
                $samplemenuNameVal     = $samplemenuRow['samplemenuName'];
                $samplemenuCategoryVal = $samplemenuRow['samplemenuCategory'];
                $samplemenuDetailsVal  = trim($samplemenuRow['samplemenuDetails']);
            }
            if($samplemenuSqlCount == 0) {
                 header("Location:cg-manage-sample-menu.php?msg=noedit"); exit;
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
                        <div class="row">
                            <div class="col-lg-6 col-sm-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h3 class="fw-semibold"><?php echo $buttonName; ?> Sample Menu</h3>
                                    </div>
                                    <div class="card-body">
                                        <form id="smform" name="smform" action="cg-create-sample-menu.php" method="POST">
                                            <input type="hidden" id="samplemenuID" name="samplemenuID" value="<?php echo $samplemenuIDVal; ?>">
                                            <div class="row mb-3">
                                                <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Sample Menu Name</label>
                                                        <input type="text" class="form-control" id="samplemenuName" name="samplemenuName" value="<?php echo $samplemenuNameVal; ?>" required>
                                                    </div>
                                                    <div class="col-12 mb-3" style="display: none;">
                                                        <label class="form-label">Sample Menu Category</label>
                                                        <select class="select2 form-select" id="samplemenuCategory" name="samplemenuCategory">
                                                            <option value=""></option>
                                                            <option value="Bartender" <?php if($samplemenuCategoryVal == 'Bartender') { echo "Selected"; } ?>>Bartender</option>
                                                            <option value="Nutritionist/Dietician" <?php if($samplemenuCategoryVal == 'Nutritionist/Dietician') { echo "Selected"; } ?>>Nutritionist/Dietician</option>
                                                            <option value="Cooking Help" <?php if($samplemenuCategoryVal == 'Cooking Help') { echo "Selected"; } ?>>Cooking Help</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Sample Menu Details</label>
                                                        <textarea type="text" class="form-control" rows="7" id="samplemenuDetails" name="samplemenuDetails"><?php echo $samplemenuDetailsVal; ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-2 d-flex justify-content-end">
                                                <?php if(isset($_GET['eid'])) { ?>
                                                <button class="btn btn-label-secondary me-2" onclick="history.back()">Cancel</button>
                                                <?php } else { ?>
                                                <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                                <?php } ?>
                                                <button type="submit" id="submit" name="submit" class="btn btn-primary"><?php echo $buttonName; ?></button>
                                            </div>
                                        </form>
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
    
    <script>
      tinymce.init({
        selector: 'textarea#samplemenuDetails',
        menubar: 'edit view format',
        plugins: 'lists',
        toolbar: 'undo redo | blocks | ' + 'bold italic | alignleft aligncenter ' + 'alignright alignjustify | bullist numlist outdent indent | ' + 'removeformat'
      });
    </script>
</body>
</html>
