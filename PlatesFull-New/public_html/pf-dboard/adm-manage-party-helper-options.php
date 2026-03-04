<?php
include('include-config.php');
$pageTitle       = 'Admin Dashboard - Create Party Package - Options';
$buttonName      = 'Create';

$msg = $fmsg = "";
if(isset($_GET['insmsg']) && $_GET['insmsg'] == 'success') { $msg = 'Party Package - Options created successfully! You can keep creating more dishes if required.'; }
if(isset($_GET['upmsg']) && $_GET['upmsg'] == 'success') { $msg = 'Party Package - Options updated successfully!'; }
if(isset($_GET['delmsg']) && $_GET['delmsg'] == 'deleted') { $msg = 'Party Package - Options deleted successfully!'; }
if(isset($_GET['showmsg']) && $_GET['showmsg'] == 'show') { $msg = 'Party Package - Options Activated successfully!'; }
if(isset($_GET['hidemsg']) && $_GET['hidemsg'] == 'hide') { $msg = 'Party Package - Options deactivated successfully!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'noedit') { $fmsg = 'Party Package - Options not found!'; }

if(isset($_GET['pmuid'])){
$partymenuUniqueIDVal     = $_GET['pmuid'];
$partymenuSql       = $mysqli->query("SELECT * FROM party_menu WHERE partymenuUniqueID='$partymenuUniqueIDVal'");
$partymenuSqlCount  = mysqli_num_rows($partymenuSql);
    if($partymenuSqlCount == 1) {
        $partymenuRow     = mysqli_fetch_array($partymenuSql);
        $partymenuIDVal   = trim($partymenuRow['partymenuID']);
        $partymenuNameVal = trim($partymenuRow['partymenuName']);
        $chefID           = $partymenuRow['chefID'];
        $chefUniqueID     = $partymenuRow['chefUniqueID'];
      }
    if($partymenuSqlCount == 0) {
         header("Location:adm-manage-party-menu.php?msg=noedit"); exit;
    }
}

    $pmdishIDVal = 0; 
    $pmdishUniqueID = substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 1, 8);
    $pmdishUniqueIDVal = strtolower($pmdishUniqueID);

    $pmdishNameVal = $pmdishCostVal = $pmdishDetailsVal = $pmcourseIDVal = "";
    $pmdishActiveStatus = $pmdishModified = '';
    
    if(isset($_POST['submit'])) {  

        $pmdishID           = $_POST['pmdishID'];

        $chefID             = $_POST['chefID'];
        $chefUniqueID       = $_POST['chefUniqueID'];
        
        $partymenuID        = trim($_POST['partymenuID']);
        $partymenuUniqueID  = trim($_POST['partymenuUniqueID']);

        $pmcourseID         = trim($_POST['pmcourseID']);
        $pmcourseSql        = $mysqli->query("SELECT * FROM party_menu_course WHERE pmcourseID='$pmcourseID'");
        $pmcourseRow        = mysqli_fetch_array($pmcourseSql);
        $pmcourseUniqueID   = trim($pmcourseRow['pmcourseUniqueID']);
        
        $pmdishName         = trim($_POST['pmdishName']);
        $pmdishDetails      = trim($_POST['pmdishDetails']);
        $pmdishCost         = trim($_POST['pmdishCost']);

        $pmdishActiveStatus = 'Active';
        $pmdishModified     = 'Chef';
        $pmdishAddedBy      = $_SESSION['pfd-details']['userID'];
        $pmdishModifiedBy   = $_SESSION['pfd-details']['userID'];

        $pmdishCreatedDate  = date('Y-m-d h:i:s');
        $pmdishModifiedDate = date('Y-m-d h:i:s');
        $pmdishStatus       = 1;
        $pmdishFlag         = 1;

        if ($pmdishID == 0) {
            $pmdishInsertSql = $mysqli->query("INSERT INTO party_menu_dish (pmdishUniqueID, partymenuID, partymenuUniqueID, pmcourseID, pmcourseUniqueID, chefID, chefUniqueID, pmdishName, pmdishDetails, pmdishCost, pmdishActiveStatus, pmdishModified, pmdishAddedBy, pmdishModifiedBy, pmdishCreatedDate, pmdishModifiedDate, pmdishStatus, pmdishFlag) VALUES ('$pmdishUniqueID', '$partymenuID', '$partymenuUniqueID', '$pmcourseID', '$pmcourseUniqueID', '$chefID', '$chefUniqueID', '$pmdishName', '$pmdishDetails', '$pmdishCost', '$pmdishActiveStatus', '$pmdishModified', '$pmdishAddedBy', '$pmdishModifiedBy', '$pmdishCreatedDate', '$pmdishModifiedDate', '$pmdishStatus', '$pmdishFlag')");

            if ($pmdishInsertSql == true) {
                $partymenuUniqueIDStartsAt  = $partymenuUniqueID;
                include('include-party-menu-starts-at.php');
                header("Location: adm-manage-party-helper-options.php?pmuid=$partymenuUniqueID&insmsg=success");
                exit;
            } else {
                header("Location: adm-manage-party-helper-options.php?pmuid=$partymenuUniqueID&msg=failed");
                exit;
            }
        }

        if ($pmdishID > 0) {
            $pmdishUpdateSql = $mysqli->query("UPDATE party_menu_dish SET pmcourseID='$pmcourseID', pmdishName='$pmdishName', pmdishCost='$pmdishCost', pmdishDetails='$pmdishDetails', pmdishModified='$pmdishModified', pmdishModifiedBy='$pmdishModifiedBy' WHERE pmdishID='$pmdishID'");

            if ($pmdishUpdateSql == true) {
                $partymenuUniqueIDStartsAt  = $partymenuUniqueID;
                include('include-party-menu-starts-at.php');
                header("Location: adm-manage-party-helper-options.php?pmuid=$partymenuUniqueID&upmsg=success");
                exit;
            } else {
                header("Location: adm-manage-party-helper-options.php?pmuid=$partymenuUniqueID&msg=failed");
                exit;
            }
        }
    }

    if (isset($_GET['pmdishuid'])) {
        $buttonName = 'Update';
        $pageTitle = 'Chef Dashboard - Update Party Package - Options';
        $pmdishUniqueIDVal = $_GET['pmdishuid'];
        $pmdishSql = $mysqli->query("SELECT * FROM party_menu_dish WHERE pmdishUniqueID='$pmdishUniqueIDVal'");
        $pmdishSqlCount = mysqli_num_rows($pmdishSql);
        
        if ($pmdishSqlCount == 1) {
         $pmdishRow        = mysqli_fetch_array($pmdishSql);
         $pmdishIDVal      = $pmdishRow['pmdishID'];
         $pmcourseIDVal    = $pmdishRow['pmcourseID'];
         $pmdishNameVal    = $pmdishRow['pmdishName'];
         $pmdishCostVal    = $pmdishRow['pmdishCost'];
         $pmdishDetailsVal = $pmdishRow['pmdishDetails'];
        }
        
        if ($pmdishSqlCount == 0) {
            header("Location: adm-manage-party-helper-options.php?pmuid=$partymenuUniqueID&msg=noedit");
            exit;
        }
    }


if(isset($_GET['did'])) {
    $did               = $_GET['did']; 
    $partymenuUniqueID = $_GET['pmuid'];
    $delete = $mysqli->query("UPDATE party_menu_dish SET pmdishFlag=0 WHERE pmdishUniqueID='$did'");
    if($delete == true) {
        $partymenuUniqueIDStartsAt  = $partymenuUniqueID;
        include('include-party-menu-starts-at.php');
        header("location:adm-manage-party-helper-options.php?pmuid=$partymenuUniqueID&delmsg=deleted");
    }
}

if(isset($_GET['show'])) {
    $show              = $_GET['show']; 
    $partymenuUniqueID = $_GET['pmuid'];
    $showSql = $mysqli->query("UPDATE party_menu_dish SET pmdishActiveStatus='Active' WHERE pmdishUniqueID='$show'");
    if($showSql == true) {
        $partymenuUniqueIDStartsAt  = $partymenuUniqueID;
        include('include-party-menu-starts-at.php');
        header("location:adm-manage-party-helper-options.php?pmuid=$partymenuUniqueID&showmsg=show");
    }
}


if(isset($_GET['hide'])) {
    $hide              = $_GET['hide']; 
    $partymenuUniqueID = $_GET['pmuid'];
    $hideSql = $mysqli->query("UPDATE party_menu_dish SET pmdishActiveStatus='Inactive' WHERE pmdishUniqueID='$hide'");
    if($hideSql == true) {
        $partymenuUniqueIDStartsAt  = $partymenuUniqueID;
        include('include-party-menu-starts-at.php');
        header("location:adm-manage-party-helper-options.php?pmuid=$partymenuUniqueID&hidemsg=hide");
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

                         <div class="container-xxl flex-grow-1 container-p-y">
                        <h5 class="mb-4">Step #3 of 3: 
                            <span class="float-end">
                                <a class="me-2" href="adm-manage-party-helper-packages.php?pmuid=<?php echo $partymenuUniqueIDVal; ?>">
                                    <i class="menu-icon tf-icons ti ti-arrow-back-up-double me-0"></i> Previous step
                                </a>
                                <a href="adm-manage-party-helper.php">
                                    <i class="menu-icon tf-icons ti ti-progress-check me-0"></i> Complete
                                </a>
                            </span>
                        </h5>
                        <div class="row">
                            <?php
                            if($msg != '') { ?>
                            <div class="alert alert-primary alert-dismissible" role="alert">
                                <?php echo $msg; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <?php } ?>

                            <?php
                            if($fmsg != '') { ?>
                            <div class="alert alert-primary alert-dismissible" role="alert">
                                <?php echo $fmsg; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <?php } ?>

                           
                          <div class="col-lg-4 col-sm-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="fw-semibold"><?php echo $buttonName; ?> Party Package - Option</h5>
                                        <p class="text-warning" style="font-size:18px;"><?php echo $partymenuNameVal; ?></p> 
                                    </div>
                                    <div class="card-body">
                                        <form id="smform" name="smform" action="adm-manage-party-helper-options.php" method="POST">

                                             <input type="hidden" id="partymenuID" name="partymenuID" value="<?php echo $partymenuIDVal; ?>">
                                         <input type="hidden" id="partymenuUniqueID" name="partymenuUniqueID" value="<?php echo $partymenuUniqueIDVal; ?>">

                                         <input type="hidden" id="chefID" name="chefID" value="<?php echo $chefID; ?>">
                                         <input type="hidden" id="chefUniqueID" name="chefUniqueID" value="<?php echo $chefUniqueID; ?>">

                                    
                                        <input type="hidden" id="pmdishID" name="pmdishID" value="<?php echo $pmdishIDVal; ?>">
                                         <input type="hidden" id="pmdishUniqueID" name="pmdishUniqueID" value="<?php echo $pmdishUniqueIDVal; ?>">

                                            <div class="row mb-3">
                                                <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Option Name</label>
                                                        <select id="" class="select2 form-select" id="pmcourseID" name="pmcourseID" required>
                                                            <option value="">Select a package</option>
                                                             <?php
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
                                                            <option value="<?php echo $pmcourseID; ?>" <?php if($pmcourseID == $pmcourseIDVal) { echo 'selected'; } ?>><?php echo $pmcourseName; ?></option>
                                                        <?php } ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Option Name</label>
                                                        <input type="text" class="form-control" id="pmdishName" name="pmdishName" value="<?php echo $pmdishNameVal; ?>" required>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Event Charges (in $)</label>
                                                        <input type="text" class="form-control" id="pmdishCost" name="pmdishCost" value="<?php echo $pmdishCostVal; ?>" required>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Description</label>
                                                        <textarea type="text" class="form-control" rows="7" id="pmdishDetails" name="pmdishDetails"><?php echo $pmdishDetailsVal; ?></textarea>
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
                            
                            <div class="col-lg-8 col-sm-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="fw-semibold">Manage Party Package - Option</h5>
                                        <p class="text-warning" style="font-size:18px;"><?php echo $partymenuNameVal; ?></p> 
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive mb-5">
                                            <table id="menu-course-tbl" class="table border-top">
                                                <thead>
                                                    <tr>
                                                        <th>Actions</th>
                                                        <th class="text-nowrap" style="text-transform: none;">Package Name</th>
                                                        <th class="text-nowrap" style="text-transform: none;">Option Name</th>
                                                        <th class="text-nowrap" style="text-transform: none;">Event Charge</th>
                                                        <th class="text-nowrap" style="text-transform: none;">Details</th>
                                                        <th class="text-nowrap" style="text-transform: none;">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $i=1;
                                                    $pmdSql = $mysqli->query("SELECT * FROM party_menu_dish WHERE pmdishFlag=1 AND partymenuUniqueID='$partymenuUniqueIDVal' ORDER BY pmdishID ASC");
                                                    while ($pmdRow = mysqli_fetch_assoc($pmdSql)) {
                                                        $pmcourseID      = $pmdRow['pmcourseID'];
                                                        $pmcourseSql     = $mysqli->query("SELECT * FROM party_menu_course WHERE pmcourseID='$pmcourseID'");
                                                         $pmcourseRow        = mysqli_fetch_array($pmcourseSql);
                                                         $pmcourseName       = trim($pmcourseRow['pmcourseName']);
                                                         $pmdishName         = $pmdRow['pmdishName'];
                                                         $pmdishCost         = $pmdRow['pmdishCost'];
                                                         $pmdishDetails      = $pmdRow['pmdishDetails'];
                                                         $pmdishActiveStatus = $pmdRow['pmdishActiveStatus'];
                                                         $pmdishID           = $pmdRow['pmdishID'];
                                                         $pmdishUniqueID     = $pmdRow['pmdishUniqueID'];
                                                         $pmdishActiveStatus = $pmdRow['pmdishActiveStatus'];
                                                        ?>
                                                    <tr>
                                                        <td>
                                                            <a class="dropdown-item" style="font-size: smaller;" href="adm-manage-party-helper-options.php?pmdishuid=<?php echo $pmdishUniqueID; ?>&pmuid=<?php echo $partymenuUniqueIDVal; ?>">
                                                                <i class="ti ti-pencil me-1"></i> Edit
                                                            </a>
                                                            <a class="dropdown-item" style="font-size: smaller;" onclick="return confirm('Are you sure you want to delete this party package option?');" href="adm-manage-party-helper-options.php?did=<?php echo $pmdishUniqueID; ?>&pmuid=<?php echo $partymenuUniqueIDVal; ?>">
                                                                <i class="ti ti-trash me-1"></i> Delete
                                                            </a>
                                                            <?php if($pmdishActiveStatus == 'Active') { ?>
                                                            <a class="dropdown-item" style="font-size: smaller;" href="adm-manage-party-helper-options.php?hide=<?php echo $pmdishUniqueID; ?>&pmuid=<?php echo $partymenuUniqueIDVal; ?>">
                                                                <i class="ti ti-eye-x me-1"></i> Hide
                                                            </a>
                                                            <?php } ?>
                                                            <?php if($pmdishActiveStatus == 'Inactive') { ?>
                                                            <a class="dropdown-item" style="font-size: smaller;" href="adm-manage-party-helper-options.php?show=<?php echo $pmdishUniqueID; ?>&pmuid=<?php echo $partymenuUniqueIDVal; ?>">
                                                                <i class="ti ti-eye-check me-1"></i> Show
                                                            </a>
                                                            <?php } ?>
                                                        </td>
                                                        <td style="font-size: small;"><?php echo $pmcourseName; ?></td>
                                                        <td style="font-size: small;"><?php echo $pmdishName; ?></td>
                                                        <td style="font-size: small;">$<?php echo $pmdishCost; ?></td>
                                                        <td style="font-size: small;"><?php echo $pmdishDetails; ?></td>
                                                        <td style="font-size: small;"><?php echo $pmdishActiveStatus; ?></td>
                                                    </tr>
                                                     <?php $i++; } ?>
                                                </body>
                                            </table>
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
