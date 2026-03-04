<?php
include('include-config.php');
$pageTitle       = 'Admin Dashboard - Create Party Packages';
$buttonName      = 'Create';

$msg = $fmsg = $newinsmsg = "";

if(isset($_GET['insmsg']) && $_GET['insmsg'] == 'success') {
    // $msg = 'Party Menu - Course created successfully!';
    $msg = 'Party Packages created successfully. <br>Continue with Step #2 - Package Creation below.';
}
if(isset($_GET['uppmmsg']) && $_GET['uppmmsg'] == 'success') {
    // $msg = 'Party Menu - Course created successfully!';
    $pmuid = $_GET['pmuid'];
    $msg = 'Party Packages updated successfully. <br> Continue with Step #2 - Package Creation below or <a href="adm-manage-party-helper-options.php?pmuid='.$pmuid.'"><u><b>click here</b></u></a> to proceed to next step #3.';
}

if(isset($_GET['newinsmsg']) && $_GET['newinsmsg'] == 'success') {
    $pmuid = $_GET['pmuid'];
    $newinsmsg = 'Party Package created successfully. Continue with another package creation or <a href="adm-manage-party-helper-options.php?pmuid='.$pmuid.'"><u><b>click here</b></u></a> to proceed to next step #3.';
    // $msg = 'Party Menu created successfully. <br>Continue with Step #2 - Course Creation below.';
}

if(isset($_GET['upmsg']) && $_GET['upmsg'] == 'success') { $pmuid = $_GET['pmuid']; $msg = 'Party Package updated successfully. <a href="adm-manage-party-helper-options.php?pmuid='.$pmuid.'"><u><b>click here</b></u></a> to proceed to next step #3.'; }
if(isset($_GET['delmsg']) && $_GET['delmsg'] == 'deleted') { $pmuid = $_GET['pmuid']; $msg = 'Party Package deleted successfully. <a href="adm-manage-party-helper-options.php?pmuid='.$pmuid.'"><u><b>click here</b></u></a> to proceed to next step #3.'; }
if(isset($_GET['showmsg']) && $_GET['showmsg'] == 'show') { $pmuid = $_GET['pmuid']; $msg = 'Party Package Activated successfully. <a href="adm-manage-party-helper-options.php?pmuid='.$pmuid.'"><u><b>click here</b></u></a> to proceed to next step #3.'; }
if(isset($_GET['hidemsg']) && $_GET['hidemsg'] == 'hide') { $pmuid = $_GET['pmuid']; $msg = 'Party Package deactivated successfully.<a href="adm-manage-party-helper-options.php?pmuid='.$pmuid.'"><u><b>click here</b></u></a> to proceed to next step #3.'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong. Try again!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'noedit') { $fmsg = 'Party Package not found!'; }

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
         header("Location:adm-manage-party-helper.php?msg=noedit"); exit;
    }
}

    $pmcourseIDVal = 0; 
    $pmcourseUniqueID = substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 1, 8);
    $pmcourseUniqueIDVal = strtolower($pmcourseUniqueID);

    $pmcourseNameVal = $pmcourseTypeVal = $pmcourseDetailsVal = $pmcourseMaxDishPickVal = "";
    $pmcourseActiveStatus = $pmcourseModified = $pmcourseAddedBy = $pmcourseModifiedBy = "";
    
    if(isset($_POST['submit'])) {  

        $chefID            = $_POST['chefID'];
        $chefUniqueID      = $_POST['chefUniqueID'];
        $partymenuID       = trim($_POST['partymenuID']);
        $partymenuUniqueID = trim($_POST['partymenuUniqueID']);

        // Gather the course menu data from the form
        $pmcourseID = trim($_POST['pmcourseID']);
        $pmcourseUniqueID = trim($_POST['pmcourseUniqueID']);
        
        $pmcourseName        = trim($_POST['pmcourseName']);
        $pmcourseDetails     = trim($_POST['pmcourseDetails']);
        $pmcourseType        = trim($_POST['pmcourseType']);
        $pmcourseMaxDishPick = trim($_POST['pmcourseMaxDishPick']);

        // Handle Active Status and other data
        $pmcourseActiveStatus = 'Active';
        $pmcourseModified     = 'Chef';
        $pmcourseAddedBy      = $_SESSION['pfd-details']['userID'];
        $pmcourseModifiedBy   = $_SESSION['pfd-details']['userID'];

        $pmcourseCreatedDate = date('Y-m-d h:i:s');
        $pmcourseModifiedDate = date('Y-m-d h:i:s');
        $pmcourseStatus = 1;
        $pmcourseFlag = 1;

        // Insert or update logic for pmcourse
        if ($pmcourseID == 0) {
            // Insert new course menu entry
            $pmcourseInsertSql = $mysqli->query("INSERT INTO party_menu_course (pmcourseUniqueID, partymenuID, partymenuUniqueID, chefID, chefUniqueID, pmcourseName, pmcourseDetails, pmcourseType, pmcourseMaxDishPick, pmcourseActiveStatus, pmcourseModified, pmcourseAddedBy, pmcourseModifiedBy, pmcourseCreatedDate, pmcourseModifiedDate, pmcourseStatus, pmcourseFlag) 
            VALUES ('$pmcourseUniqueID', '$partymenuID', '$partymenuUniqueID', '$chefID', '$chefUniqueID', '$pmcourseName', '$pmcourseDetails', '$pmcourseType', '$pmcourseMaxDishPick', '$pmcourseActiveStatus', '$pmcourseModified', '$pmcourseAddedBy', '$pmcourseModifiedBy', '$pmcourseCreatedDate', '$pmcourseModifiedDate', '$pmcourseStatus', '$pmcourseFlag')");

            if ($pmcourseInsertSql == true) {
                header("Location: adm-manage-party-helper-packages.php?pmuid=$partymenuUniqueID&newinsmsg=success");
                exit;
            } else {
                header("Location: adm-manage-party-helper-packages.php?pmuid=$partymenuUniqueID&msg=failed");
                exit;
            }
        }

        if ($pmcourseID > 0) {
            // Update existing course menu entry
            $pmcourseUpdateSql = $mysqli->query("UPDATE party_menu_course SET pmcourseName='$pmcourseName', pmcourseDetails='$pmcourseDetails', pmcourseType='$pmcourseType', pmcourseMaxDishPick='$pmcourseMaxDishPick' WHERE pmcourseID='$pmcourseID'");

            if ($pmcourseUpdateSql == true) {
                $partymenuUniqueIDStartsAt  = $partymenuUniqueID;
                include('include-party-menu-starts-at.php');
                header("Location: adm-manage-party-helper-packages.php?pmuid=$partymenuUniqueID&upmsg=success");
                exit;
            } else {
                header("Location: adm-manage-party-helper-packages.php?pmuid=$partymenuUniqueID&msg=failed");
                exit;
            }
        }
    }

    if (isset($_GET['pmcourseuid'])) {
        $buttonName = 'Update';
        $pageTitle = 'Chef Dashboard - Update Party Package';
        $pmcourseUniqueIDVal = $_GET['pmcourseuid'];
        $pmcourseSql = $mysqli->query("SELECT * FROM party_menu_course WHERE pmcourseUniqueID='$pmcourseUniqueIDVal'");
        $pmcourseSqlCount = mysqli_num_rows($pmcourseSql);
        
        if ($pmcourseSqlCount == 1) {
            $pmcourseRow            = mysqli_fetch_array($pmcourseSql);
            $pmcourseIDVal          = trim($pmcourseRow['pmcourseID']);
            $pmcourseNameVal        = trim($pmcourseRow['pmcourseName']);
            $pmcourseDetailsVal     = trim($pmcourseRow['pmcourseDetails']);
            $pmcourseTypeVal        = trim($pmcourseRow['pmcourseType']);
            $pmcourseMaxDishPickVal = trim($pmcourseRow['pmcourseMaxDishPick']);
            $pmcourseActiveStatus   = trim($pmcourseRow['pmcourseActiveStatus']);
        }
        
        if ($pmcourseSqlCount == 0) {
            header("Location: adm-manage-party-helper-packages.php?pmuid=$partymenuUniqueID&msg=noedit");
            exit;
        }
    }


if(isset($_GET['did'])) {
    $did               = $_GET['did']; 
    $partymenuUniqueID = $_GET['pmuid'];
    $delete = $mysqli->query("UPDATE party_menu_course SET pmcourseFlag=0 WHERE pmcourseUniqueID='$did'");
    if($delete == true) {
        $partymenuUniqueIDStartsAt  = $partymenuUniqueID;
        include('include-party-menu-starts-at.php');
        header("location:adm-manage-party-helper-packages.php?pmuid=$partymenuUniqueID&delmsg=deleted");
    }
}

if(isset($_GET['show'])) {
    $show              = $_GET['show']; 
    $partymenuUniqueID = $_GET['pmuid'];
    $showSql = $mysqli->query("UPDATE party_menu_course SET pmcourseActiveStatus='Active' WHERE pmcourseUniqueID='$show'");
    if($showSql == true) {
        $partymenuUniqueIDStartsAt  = $partymenuUniqueID;
        include('include-party-menu-starts-at.php');
        header("location:adm-manage-party-helper-packages.php?pmuid=$partymenuUniqueID&showmsg=show");
    }
}


if(isset($_GET['hide'])) {
    $hide              = $_GET['hide']; 
    $partymenuUniqueID = $_GET['pmuid'];
    $hideSql = $mysqli->query("UPDATE party_menu_course SET pmcourseActiveStatus='Inactive' WHERE pmcourseUniqueID='$hide'");
    if($hideSql == true) {
        $partymenuUniqueIDStartsAt  = $partymenuUniqueID;
        include('include-party-menu-starts-at.php');
        header("location:adm-manage-party-helper-packages.php?pmuid=$partymenuUniqueID&hidemsg=hide");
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
                    <div class="container-xxl container-p-y">

                          <?php if(!isset($_GET['pmuid'])){ ?>
                        <h5 class="mb-4">Step #2 of 3: <span class="float-end"><a href="adm-manage-party-helper.php"><i class="menu-icon tf-icons ti ti-arrow-back-up-double me-0"></i> Previous step</a></span></h5>  <?php } ?>

                         <?php if(isset($_GET['pmuid'])){ ?>
                          <h5 class="mb-4">Step #2 of 3: <span class="float-end"><a href="adm-create-party-helper.php?pmuid=<?php echo $partymenuUniqueIDVal; ?>"><i class="menu-icon tf-icons ti ti-arrow-back-up-double me-0"></i> Previous step</a></span></h5>  <?php } ?>


                        <div class="row">

                              <?php
                            if($msg != '') { ?>
                            <div class="alert alert-primary alert-dismissible" role="alert">
                                <?php echo $msg; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <?php } ?>
                            
                            <?php
                            if($newinsmsg != '') { ?>
                            <div class="alert alert-primary alert-dismissible" role="alert">
                                <?php echo $newinsmsg; ?>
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
                                        <h5 class="fw-semibold"><?php echo $buttonName; ?> Party package</h5>
                                        <p class="text-warning" style="font-size:18px;"><?php echo $partymenuNameVal; ?></p>
                                    </div>
                                    <div class="card-body">
                                    <form id="smform" name="smform" action="adm-manage-party-helper-packages.php" method="POST">
                                         <input type="hidden" id="partymenuID" name="partymenuID" value="<?php echo $partymenuIDVal; ?>">
                                         <input type="hidden" id="partymenuUniqueID" name="partymenuUniqueID" value="<?php echo $partymenuUniqueIDVal; ?>">

                                         <input type="hidden" id="chefID" name="chefID" value="<?php echo $chefID; ?>">
                                         <input type="hidden" id="chefUniqueID" name="chefUniqueID" value="<?php echo $chefUniqueID; ?>">

                                         <input type="hidden" id="pmcourseID" name="pmcourseID" value="<?php echo $pmcourseIDVal; ?>">
                                         <input type="hidden" id="pmcourseUniqueID" name="pmcourseUniqueID" value="<?php echo $pmcourseUniqueIDVal; ?>">
                                         
                                            <div class="row mb-3">
                                                <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Name for Package</label>
                                                        <input type="text" class="form-control" id="pmcourseName" name="pmcourseName" value="<?php echo $pmcourseNameVal; ?>" required>
                                                    </div>

                                                    <div class="col-12 mb-3">
                                                        <label class="form-label" for="type">Type</label>
                                                        <div>
                                                            <input type="radio" required id="pmcourseType1" name="pmcourseType" value="Mandatory" <?php if($pmcourseTypeVal == 'Mandatory') { echo 'checked'; } ?>>
                                                            <label for="male" style="font-size: small;">Mandatory</label>
                                                        </div>
                                                        <div>
                                                            <input type="radio" id="pmcourseType2" name="pmcourseType" value="Optional" <?php if($pmcourseTypeVal == 'Optional') { echo 'checked'; } ?>>
                                                            <label for="female" style="font-size: small;">Optional</label>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Minimum no. of options to be picked per package</label>
                                                        <input type="text" class="form-control" id="pmcourseMaxDishPick" name="pmcourseMaxDishPick" value="<?php echo $pmcourseMaxDishPickVal; ?>" required>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Description</label>
                                                        <textarea type="text" class="form-control" rows="7" id="pmcourseDetails" name="pmcourseDetails"><?php echo $pmcourseDetailsVal; ?></textarea>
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
                                        <h5 class="fw-semibold">Manage Party Package</h5>
                                        <p class="text-warning" style="font-size:18px;"><?php echo $partymenuNameVal; ?></p> 
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive mb-5">

                                            <table id="menu-course-tbl" class="table border-top">
                                                    <thead>
                                                        <tr>
                                                            <th>Actions</th>
                                                            <th class="text-nowrap" style="text-transform: none;">Package Name</th>
                                                            <!-- <th class="text-nowrap" style="text-transform: none;">Type</th> -->
                                                            <th class="text-nowrap" style="text-transform: none;">Min. Options that can be picked</th>
                                                            <th class="text-nowrap" style="text-transform: none;">Description</th>
                                                            <th class="text-nowrap" style="text-transform: none;">Active Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php
                                                        $i=1;
                                                        // echo "SELECT * FROM party_menu_course WHERE pmcourseFlag=1 AND partymenuUniqueID='$partymenuUniqueIDVal' ORDER BY pmcourseID ASC";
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
                                                            <tr>
                                                                <td>
                                                                    <a class="dropdown-item" style="font-size: small;" href="adm-manage-party-helper-packages.php?pmcourseuid=<?php echo $pmcourseUniqueID; ?>&pmuid=<?php echo $partymenuUniqueIDVal; ?>">
                                                                        <i class="ti ti-pencil me-1"></i> Edit
                                                                    </a>
                                                                    <a class="dropdown-item" style="font-size: small;" onclick="return confirm('Are you sure you want to delete this party package?');" href="adm-manage-party-helper-packages.php?did=<?php echo $pmcourseUniqueID; ?>&pmuid=<?php echo $partymenuUniqueIDVal; ?>">
                                                                        <i class="ti ti-trash me-1"></i> Delete
                                                                    </a>
                                                                    <?php if($pmcourseActiveStatus == 'Active') { ?>
                                                                    <a class="dropdown-item" style="font-size: small;" href="adm-manage-party-helper-packages.php?hide=<?php echo $pmcourseUniqueID; ?>&pmuid=<?php echo $partymenuUniqueIDVal; ?>">
                                                                        <i class="ti ti-eye-x me-1"></i> Hide
                                                                    </a>
                                                                    <?php } ?>
                                                                    <?php if($pmcourseActiveStatus == 'Inactive') { ?>
                                                                    <a class="dropdown-item" style="font-size: small;" href="adm-manage-party-helper-packages.php?show=<?php echo $pmcourseUniqueID; ?>&pmuid=<?php echo $partymenuUniqueIDVal; ?>">
                                                                        <i class="ti ti-eye-check me-1"></i> Show
                                                                    </a>
                                                                    <?php } ?>
                                                                </td>
                                                                <td style="font-size: small;"><?php echo $pmcourseName; ?></td>
                                                                <td style="font-size: small;"><?php echo $pmcourseMaxDishPick; ?> (<?php echo $pmcourseType; ?>) </td>
                                                                <td style="font-size: small;"><?php echo $pmcourseDetails; ?></td>
                                                                <td style="font-size: small;"><?php echo $pmcourseActiveStatus; ?></td>
                                                            </tr>
                                                        <?php $i++; } ?>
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
