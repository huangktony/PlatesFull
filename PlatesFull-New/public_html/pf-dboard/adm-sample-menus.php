<?php
    include('include-config.php');
    $pageTitle = 'Admin Dashboard - Sample Menus';

    $msg = $fmsg = "";
if(isset($_GET['insmsg']) && $_GET['insmsg'] == 'success') { $msg = 'Sample menu created successfully!'; }
if(isset($_GET['upmsg']) && $_GET['upmsg'] == 'success') { $msg = 'Sample menu updated successfully!'; }
if(isset($_GET['delmsg']) && $_GET['delmsg'] == 'deleted') { $msg = 'Sample menu deleted successfully!'; }
if(isset($_GET['showmsg']) && $_GET['showmsg'] == 'show') { $msg = 'Sample menu Activated successfully!'; }
if(isset($_GET['hidemsg']) && $_GET['hidemsg'] == 'hide') { $msg = 'Sample menu deactivated successfully!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'noedit') { $fmsg = 'Sample menu not found!'; }

if(isset($_GET['did'])) {
    $did = $_GET['did']; 
    $delete = $mysqli->query("UPDATE sample_menu SET samplemenuFlag=0 WHERE samplemenuID=$did");
    if($delete == true) {
    header("location:adm-sample-menus.php?delmsg=deleted");
    }
}

if(isset($_GET['show'])) {
    $show = $_GET['show']; 
    $showSql = $mysqli->query("UPDATE sample_menu SET samplemenuShow='Active' WHERE samplemenuID=$show");
    if($showSql == true) {
    header("location:adm-sample-menus.php?showmsg=show");
    }
}


if(isset($_GET['hide'])) {
    $hide = $_GET['hide']; 
    $hideSql = $mysqli->query("UPDATE sample_menu SET samplemenuShow='Inactive' WHERE samplemenuID=$hide");
    if($hideSql == true) {
     header("location:adm-sample-menus.php?hidemsg=hide");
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

                        <?php if($msg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                        <?php echo $msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div><?php } ?>

                        <?php if($fmsg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                        <?php echo $fmsg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div><?php } ?>


                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <h3 class="p-4 fw-semibold">All Sample Menu</h3>
                                    <div class="card-datatable table-responsive mb-5">
                                        <table id="sample-menu-tbl" class="datatables-order table border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-nowrap" style="text-transform: none;">S.No</th>
                                                    <th style="text-transform: none;">Actions</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Chef Name</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Sample Menu Name</th>
                                                    <!-- <th class="text-nowrap" style="text-transform: none;">Sample Menu Category</th> -->
                                                    <th class="text-nowrap" style="text-transform: none;">Sample Menu Details</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            $i=1;
                                            //$chefID             = $_SESSION['pfd-details']['userID'];
                                            $samplemenuSql      = $mysqli->query("SELECT * FROM sample_menu WHERE samplemenuFlag=1 ORDER BY samplemenuID DESC");
                                            $samplemenuSqlCount = mysqli_num_rows($samplemenuSql);
                                                if($samplemenuSqlCount > 0) {
                                                    while($samplemenuRow   = mysqli_fetch_array($samplemenuSql)) {
                                                    $samplemenuIDVal       = $samplemenuRow['samplemenuID'];
                                                    $samplemenuNameVal     = $samplemenuRow['samplemenuName'];
                                                    $samplemenuCategoryVal = $samplemenuRow['samplemenuCategory'];
                                                    $samplemenuDetailsVal  = trim($samplemenuRow['samplemenuDetails']);
                                                    $samplemenuShowVal     = trim($samplemenuRow['samplemenuShow']);

                                                    $chefID           = $samplemenuRow['chefID'];
                                             $chefSql          = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
                                             $chefRow          = mysqli_fetch_array($chefSql);
                                             $chefUniqueID     = $chefRow['chefUniqueID'];
                                             $chefUsername     = $chefRow['chefUsername'];
                                             $chefFirstName    = $chefRow['chefFirstName'];
                                             $chefFirstNameUrl = str_replace(' ', '-', strtolower($chefFirstName));
                                             $chefLastName     = $chefRow['chefLastName'];

                                                ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                                <i class="ti ti-dots-vertical"></i>
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <?php if($samplemenuShowVal == 'Active') { ?>
                                                                <a class="dropdown-item" href="adm-sample-menus.php?hide=<?php echo $samplemenuIDVal; ?>"><i class="ti ti-brand-telegram"></i>Click to Hide</a>
                                                                <?php } ?>
                                                                <?php if($samplemenuShowVal == 'Inactive') { ?>
                                                                <a class="dropdown-item" href="adm-sample-menus.php?show=<?php echo $samplemenuIDVal; ?>"><i class="ti ti-brand-telegram"></i>Click to Show</a>
                                                                <?php } ?>
                                                                <a class="dropdown-item" href="adm-create-sample-menu.php?eid=<?php echo $samplemenuIDVal; ?>"><i class="ti ti-pencil me-1"></i> Edit</a>
                                                                <a class="dropdown-item" onclick="return confirm('Are you sure you want to delete this sample menu?');" href="adm-sample-menus.php?did=<?php echo $samplemenuIDVal; ?>"><i class="ti ti-trash me-1"></i> Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td><small><a href='<?php echo $pgl_chef_profile; ?>/<?php echo $chefFirstNameUrl; ?>/<?php echo $chefUniqueID; ?>' target="_blank"><?php echo $chefFirstName; ?></a></small></td>
                                                    <td><small><?php echo $samplemenuNameVal; ?></small></td>
                                                    <!-- <td><small><?php echo $samplemenuCategoryVal; ?></small></td> -->
                                                    <td><small><?php echo $samplemenuDetailsVal; ?></small></td>
                                                    <td><small><?php echo $samplemenuShowVal; ?></small></td>
                                                </tr>
                                                <?php $i++; } } ?>

                                                <?php if($samplemenuSqlCount == 0) { ?>
                                                    <tr><td colspan="5">No record found</td></tr>
                                                <?php } ?>
                                            </body>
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
        new DataTable('#sample-menu-tbl', {
            layout: {
                topStart: {
                    buttons: [
                        'pageLength'
                    ]
                }
            }
        });
    </script>
    <!---->

</body>
</html>
