<?php
    include('include-config.php');
    $pageTitle = 'Admin Dashboard - Manage Party Packages';
    
    $msg = $fmsg = "";
    if(isset($_GET['insmsg']) && $_GET['insmsg'] == 'success') { 
        $msg = 'Party Packages created successfully. <br>Continue with Step #2 below.';
        // $steplink = '<a href="adm-manage-party-menu-course.php?pmuid=z2y614pf">Click here</a> to proceed to next step.';
    }
    if(isset($_GET['upmsg']) && $_GET['upmsg'] == 'success') { $msg = 'Party Package updated successfully!'; }
    if(isset($_GET['delmsg']) && $_GET['delmsg'] == 'deleted') { $msg = 'Party Package deleted successfully!'; }
    if(isset($_GET['showmsg']) && $_GET['showmsg'] == 'show') { $msg = 'Party Package Activated successfully!'; }
    if(isset($_GET['hidemsg']) && $_GET['hidemsg'] == 'hide') { $msg = 'Party Package deactivated successfully!'; }
    if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }
    if(isset($_GET['msg']) && $_GET['msg'] == 'noedit') { $fmsg = 'Party Package not found!'; }
    
    if(isset($_GET['did'])) {
        $did = $_GET['did']; 
        $delete = $mysqli->query("UPDATE party_menu SET partymenuFlag=0 WHERE partymenuUniqueID='$did'");
        if($delete == true) {
        header("location:adm-manage-party-helper.php?delmsg=deleted");
        }
    }
    
    if(isset($_GET['show'])) {
        $show = $_GET['show']; 
        $showSql = $mysqli->query("UPDATE party_menu SET partymenuActiveStatus='Active' WHERE partymenuUniqueID='$show'");
        if($showSql == true) {
        header("location:adm-manage-party-helper.php?showmsg=show");
        }
    }
    
    
    if(isset($_GET['hide'])) {
        $hide = $_GET['hide']; 
        $hideSql = $mysqli->query("UPDATE party_menu SET partymenuActiveStatus='Inactive' WHERE partymenuUniqueID='$hide'");
        if($hideSql == true) {
         header("location:adm-manage-party-helper.php?hidemsg=hide");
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
                                    <h3 class="p-4 fw-semibold">Manage Party Package</h3>
                                    
                                    <div class="card-datatable table-responsive mb-5">
                                         <table id="pm-tbl" class="datatables-order table table-striped border-top mb-5">
    <thead>
        <tr>
            <th style="text-transform: none;">S.No</th>
            <th style="text-transform: none;">Actions</th>
            <th style="text-transform: none;">Party Helper</th>
            <th style="text-transform: none;">Party Package Name</th>
            <th style="text-transform: none;">Package Image</th>
            <th style="text-transform: none;">Min. Spend</th>
            <th style="text-transform: none;">Starting at</th>
            <th style="text-transform: none;">Event Duration</th>
            <th style="text-transform: none;">Wait Staff required from</th>
            <th style="text-transform: none;">Wait Staff charge</th>

            <th style="text-transform: none;">Status</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $i = 1;
    $pmSql = $mysqli->query("SELECT * FROM party_menu WHERE partymenuFlag=1 and party_billing_type='Event' ORDER BY partymenuID DESC"); 
    $pmSqlCount = mysqli_num_rows($pmSql);
    if ($pmSqlCount > 0) {
        while ($pmRow = mysqli_fetch_array($pmSql)) {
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

            $partymenuPerPersonCharge       = trim($pmRow['partymenuPerPersonCharge']);
            $partymenuMinimumSpend          = trim($pmRow['partymenuMinimumSpend']);
            $partymenuPerPersonStarting = trim($pmRow['partymenuPerPersonStarting']);
            
            $partymenuDuration              = trim($pmRow['partymenuDuration']);

            $partymenuWaitStaffRequiredFrom = trim($pmRow['partymenuWaitStaffRequiredFrom']);
            $partymenuWaitStaffCharge       = trim($pmRow['partymenuWaitStaffCharge']);
            
            $partymenuDuration = trim($pmRow['partymenuDuration']);

            $partymenuStatus = trim($pmRow['partymenuStatus']);
            $partymenuActiveStatus = trim($pmRow['partymenuActiveStatus']);

             $chefID           = $pmRow['chefID'];
             $chefSql          = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
             $chefRow          = mysqli_fetch_array($chefSql);
             $chefUniqueID     = $chefRow['chefUniqueID'];
             $chefUsername     = $chefRow['chefUsername'];
             $chefFirstName    = $chefRow['chefFirstName'];
             $chefFirstNameUrl = str_replace(' ', '-', strtolower($chefFirstName));
            
             $chefLastName     = $chefRow['chefLastName']; 
             $chefLastNameUrl  = str_replace(' ', '-', strtolower($chefLastName)); 
             // $chefLastNameUrl  = clean($chefLastNameUrl);

    ?>
        <tr> 
            <td><small><?php echo $i; ?></small></td>
            <td>
                <div class="dropdown">
                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="ti ti-dots-vertical"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" style="font-size: small;" href="adm-view-party-helper.php?pmuid=<?php echo $partymenuUniqueID; ?>"><i class="ti ti-eye me-1"></i> View Party Package</a>
                        <a class="dropdown-item" style="font-size: small;" href="adm-create-party-helper.php?pmuid=<?php echo $partymenuUniqueID; ?>"><i class="ti ti-pencil me-1"></i> Edit Party Package</a>
                        <?php if($partymenuActiveStatus == 'Active') { ?>
                        <a class="dropdown-item" style="font-size: small;" href="adm-manage-party-helper.php?hide=<?php echo $partymenuUniqueID; ?>"><i class="ti ti-brand-telegram"></i>Click to Hide this Package</a>
                        <?php } ?>
                        <?php if($partymenuActiveStatus == 'Inactive') { ?>
                        <a class="dropdown-item" style="font-size: small;" href="adm-manage-party-helper.php?show=<?php echo $partymenuUniqueID; ?>"><i class="ti ti-brand-telegram"></i>Click to Show this Package</a>
                        <?php } ?>
                        <a class="dropdown-item" style="font-size: small;" onclick="return confirm('Are you sure you want to delete this party package?');" href="adm-manage-party-helper.php?did=<?php echo $partymenuUniqueID; ?>"><i class="ti ti-trash me-1"></i> Delete Party Package</a>
                    </div>
                </div>
            </td>
           <td><small><a href='<?php echo $pgl_chef_profile; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>' target="_blank"><?php echo $chefFirstName; ?></a></small></td>
              <td><small><?php echo $partymenuName; ?></small></td>
            <td><img height="100" width="100" src="<?php echo $dishDocumentsFolder; ?><?php echo $partymenuImageVal1; ?>"></td>
            <td><small>$ <?php echo $partymenuMinimumSpend; ?></small></td>
            
            <td><small>$ <?php echo $partymenuPerPersonStarting; ?></small></td>
            <td><small><?php echo $partymenuDuration . ' mins'; ?></small></td>
            
            <td><small><?php echo $partymenuWaitStaffRequiredFrom; ?></small></td>
             <td><small><?php echo $partymenuWaitStaffCharge; ?></small></td>

            <td><small><?php echo $partymenuActiveStatus; ?></small></td>
        </tr>
    <?php $i++; } } ?>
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
        new DataTable('#pm-tbl', {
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
