<?php
include('include-config.php');
$pageTitle       = 'Admin Dashboard - Create Sample Menu';
$buttonName      = 'Create';
$samplemenuIDVal = 0; $samplemenuNameVal = $samplemenuCategoryVal = $samplemenuDetailsVal = "";

    if(isset($_POST['submit'])) { 
         $chefID           = trim($_POST['chefID']);
        $samplemenuID           = trim($_POST['samplemenuID']);
        $samplemenuName         = trim($_POST['samplemenuName']);
        $samplemenuName         = str_replace('"','\"',$samplemenuName);
        $samplemenuName         = str_replace("'","\'",$samplemenuName);

        $samplemenuCategory     = ''; //trim($_POST['samplemenuCategory']);
        $samplemenuDetails      = trim($_POST['samplemenuDetails']);
        $samplemenuDetails      = str_replace('"','\"',$samplemenuDetails);
        $samplemenuDetails      = str_replace("'","\'",$samplemenuDetails);

        $samplemenuImage        = '';
        $samplemenuShow         = 'Active';
        $samplemenuCreatedDate  = date('Y-m-d h:i:s'); 
        $samplemenuModifiedDate = date('Y-m-d h:i:s'); 
        $samplemenuStatus       = 1;
        $samplemenuFlag         = 1;
        
        if($samplemenuID == 0) {
            $samplemenuInsertSql = $mysqli->query("INSERT INTO sample_menu (chefID, samplemenuName, samplemenuCategory, samplemenuDetails, samplemenuImage, samplemenuShow, samplemenuCreatedDate, samplemenuModifiedDate, samplemenuStatus, samplemenuFlag) VALUES ('$chefID', '$samplemenuName', '$samplemenuCategory' , '$samplemenuDetails', '$samplemenuImage', '$samplemenuShow', '$samplemenuCreatedDate', '$samplemenuModifiedDate', '$samplemenuStatus', '$samplemenuFlag') ");
            if($samplemenuInsertSql == true) {
                header("Location:adm-sample-menus.php?insmsg=success"); exit;
            }
            if($samplemenuInsertSql == false) {
                header("Location:adm-sample-menus.php?msg=failed"); exit;
            }
        }

        if($samplemenuID > 0) {
            $samplemenuUpdateSql = $mysqli->query("UPDATE sample_menu SET chefID='$chefID', samplemenuName='$samplemenuName', samplemenuCategory='$samplemenuCategory', samplemenuDetails='$samplemenuDetails' WHERE samplemenuID='$samplemenuID'");
            if($samplemenuUpdateSql == true) {
                header("Location:adm-sample-menus.php?upmsg=success"); exit;
            }
            if($samplemenuUpdateSql == false) {
                header("Location:adm-sample-menus.php?msg=failed"); exit;
            }
        }
    }


    if(isset($_GET['eid'])){
        $buttonName         = 'Update';
        $pageTitle          = 'Admin Dashboard - Update Sample Menu';
        $samplemenuIDVal    = $_GET['eid'];
        $samplemenuSql      = $mysqli->query("SELECT * FROM sample_menu WHERE samplemenuID='$samplemenuIDVal'");
        $samplemenuSqlCount = mysqli_num_rows($samplemenuSql);
            if($samplemenuSqlCount == 1) {
                $samplemenuRow         = mysqli_fetch_array($samplemenuSql);
                $chefIDVal     = $samplemenuRow['chefID'];
                 $samplemenuNameVal     = $samplemenuRow['samplemenuName'];
                $samplemenuCategoryVal = $samplemenuRow['samplemenuCategory'];
                $samplemenuDetailsVal  = trim($samplemenuRow['samplemenuDetails']);
            }
            if($samplemenuSqlCount == 0) {
                 header("Location:adm-sample-menus.php?msg=noedit"); exit;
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
                            <div class="col-lg-12 col-sm-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h3 class="fw-semibold"><?php echo $buttonName; ?> Sample Menu</h3>
                                    </div>
                                    <div class="card-body">
                                         <form id="smform" name="smform" action="adm-create-sample-menu.php" method="POST">
                                            <input type="hidden" id="samplemenuID" name="samplemenuID" value="<?php echo $samplemenuIDVal; ?>">
                                            <div class="row mb-3">
                                                <!-- <div class="col-12"> -->

                                                <div class="col-lg-4 col-sm-12 mb-3">
                                                    <label class="form-label">Chef</label>
                                                    <select class="select2 form-select" id="chefID" name="chefID" required>
                                                        <option value=""></option>
                                                         <?php  $chefSql = $mysqli->query("SELECT * FROM ppl_chef WHERE chefRegisterDone=1 AND chefActive='Active' AND chefFlag=1 ORDER BY chefFirstName");
                                                                    while($chefRow = mysqli_fetch_array($chefSql)) {
                                                                    $chefID           = trim($chefRow['chefID']);
                                                                    $chefUniqueID     = trim($chefRow['chefUniqueID']);
                                                                    $chefUsername     = trim($chefRow['chefUsername']);
                                                                    $chefUsername     = trim($chefRow['chefEmail']); 
                                                                    $chefFirstName    = trim($chefRow['chefFirstName']); 
                                                                    $chefLastName     = trim($chefRow['chefLastName']);  ?>  
                                                <option value="<?php echo $chefID; ?>" <?php if($chefID == $chefIDVal) { echo "Selected"; } ?>><?php echo $chefFirstName; ?> <?php echo $chefLastName; ?></option>
                                                <?php } ?>
                                                    </select>
                                                </div>

                                                    <div class="col-8 mb-3">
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
