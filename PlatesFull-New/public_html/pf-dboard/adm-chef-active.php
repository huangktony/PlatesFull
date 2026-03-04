<?php
    include('include-config.php');
    $pageTitle = 'Admin Dashboard - Active Chefs'; 

    $msg = $fmsg = '';

if(isset($_GET['msg']) && $_GET['msg'] == 'invalidcuid') { $msg = "Chef doesn't exist or invalid!"; }
if(isset($_GET['upmsg']) && $_GET['upmsg'] == 'success') { $msg = 'Chef profile details updated successfully!'; }
if(isset($_GET['delmsg']) && $_GET['delmsg'] == 'deleted') { $msg = 'Chef profile deleted successfully!'; }

if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'noedit') { $fmsg = 'Individual Dish not found!'; }

if(isset($_GET['msg']) && $_GET['msg'] == 'enabled') { $msg = 'Chef profile enabled successfully!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'disabled') { $msg = 'Chef profile disabled successfully!'; }

if(isset($_GET['insseomsg']) && $_GET['insseomsg'] == 'success') { $msg = 'Chef SEO details added successfully!'; }
if(isset($_GET['upseomsg']) && $_GET['upseomsg'] == 'success') { $msg = 'Chef SEO details updated successfully!'; }

if(isset($_GET['did'])) { 
    $did = $_GET['did']; 
    $delete = $mysqli->query("UPDATE ppl_chef SET chefFlag=0 WHERE chefUniqueID LIKE '$did' AND chefFlag=1");
    if($delete == true) {
    header("location:adm-chef-active.php?delmsg=deleted");
    }
} 


if(isset($_GET['enablecuid'])) { 
    $enablecuid = $_GET['enablecuid']; 
    $enable = $mysqli->query("UPDATE ppl_chef SET chefShowInWeb='Yes' WHERE chefUniqueID LIKE '$enablecuid' AND chefFlag=1");
    if($enable == true) {
    header("location:adm-chef-active.php?msg=enabled");
    }
}

if(isset($_GET['disablecuid'])) { 
    $disablecuid = $_GET['disablecuid']; 
    $disabled = $mysqli->query("UPDATE ppl_chef SET chefShowInWeb='No' WHERE chefUniqueID LIKE '$disablecuid' AND chefFlag=1");
    if($disabled == true) {
    header("location:adm-chef-active.php?msg=disabled");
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
                            <div class="col-12">
                                <div class="card p-4">
                                    <h3 class="p-4 fw-semibold">Active Chefs List</h3>
                                   <?php if($msg != '') { ?>
                                   <!--<p class="text-success" style="text-align: center;"><?php echo $msg; ?></p>-->
                                   <div role="alert" class="alert alert-warning mb-3 text-center"><?php echo $msg; ?></div>
                                   <?php } ?>
                                   <?php if($fmsg != '') { ?>
                                   <!--<p class="text-danger" style="text-align: center;"><?php echo $fmsg; ?></p>-->
                                   <div role="alert" class="alert alert-danger mb-3 text-center"><?php echo $fmsg; ?></div>
                                   <?php } ?>
                                    <div class="card-datatable table-responsive mb-5">
                                        <table id="chef-signup-tbl" class="datatables-order table table-striped border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-nowrap" style="text-transform: none;">S.No</th>
                                                    <th style="text-transform: none;">Actions</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Full Name</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Website Showcase</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Status</th>
                                                     <th class="text-nowrap" style="text-transform: none;">City</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Postal Code</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Interested in</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Chef Type</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Email Address</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Cell Number</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Culinary Degree</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Gender</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php $i = 1;
                                            $chefSql = $mysqli->query("SELECT * FROM ppl_chef WHERE chefRegisterDone=1 AND chefActive='Active' AND chefFlag=1 ORDER BY chefID DESC");
                                            $chefCount    = mysqli_num_rows($chefSql); 
                                            if($chefCount > 0) { 
                                                while($chefRow            = mysqli_fetch_array($chefSql)) {
                                                    $chefID             = trim($chefRow['chefID']);
                                                    $chefUniqueID       = trim($chefRow['chefUniqueID']);
                                                    $chefUsername       = trim($chefRow['chefUsername']);
                                                    $chefUsername       = trim($chefRow['chefEmail']); 
                                                    $chefFirstName      = trim($chefRow['chefFirstName']);  
                                                    $chefLastName       = trim($chefRow['chefLastName']); 
                                                    $chefGender         = trim($chefRow['chefGender']);
                                                    $chefEmail          = trim($chefRow['chefEmail']);
                                                    $chefPhone          = trim($chefRow['chefPhone']); 

                                                     $chefCityID   = trim($chefRow['chefCityID']);
    
                                                    $citySql      =  $mysqli->query("SELECT * FROM sm_city WHERE cityID=$chefCityID");
                                                    $cityRow      = mysqli_fetch_array($citySql);
                                                    $chefCityName = $cityRow['cityName']; 
                                                    
                                                $chefPincode = trim($chefRow['chefPincode']); $pincodeName = ""; 
                                                if($chefPincode > 0) {
                                                $pincodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$chefPincode' AND postalcodeFlag=1");
                                                $pincodeRow = mysqli_fetch_array($pincodeSql); 
                                                $pincodeName = $pincodeRow['postalcodeName']; $postalcodeArea = $pincodeRow['postalcodeArea'];  } 

                                                    $chefCulinaryDegree = trim($chefRow['chefCulinaryDegree']); 
                                                    $chefExperience     = trim($chefRow['chefExperience']); 
                                                    $chefInterestedIn   = trim($chefRow['chefInterestedIn']); 

                                                    $chefType = trim($chefRow['chefType']); $cheftypeName = "";
                                                    if($chefType > 0) {
                                                    $cheftypeSql  = $mysqli->query("SELECT * FROM sm_chef_type WHERE cheftypeID='$chefType' AND cheftypeFlag=1");
                                                    $cheftypeRow  = mysqli_fetch_array($cheftypeSql); 
                                                    $cheftypeName = $cheftypeRow['cheftypeName'];
                                                    }

                                                    $chefRegisterDone   = trim($chefRow['chefRegisterDone']);
                                                    $chefActive         = trim($chefRow['chefActive']);
                                                    $chefSignupDone     = trim($chefRow['chefSignupDone']); 

                                                    $chefShowInWeb     = trim($chefRow['chefShowInWeb']);  ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                                <i class="ti ti-dots-vertical"></i>
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <?php if($chefShowInWeb == 'No') { $chefShowInWebShow = 'Disabled'; ?>
                                                                <a class="dropdown-item" href="adm-chef-active.php?enablecuid=<?php echo $chefUniqueID; ?>"><i class="ti ti-user-check"></i> Enable</a>
                                                                <?php } ?>
                                                                <?php if($chefShowInWeb == 'Yes') { $chefShowInWebShow = 'Enabled'; ?>
                                                                <a class="dropdown-item" href="adm-chef-active.php?disablecuid=<?php echo $chefUniqueID; ?>"><i class="ti ti-user-cancel"></i> Disable</a>
                                                                <?php } ?>
                                                                <a class="dropdown-item" href="adm-chef-profile.php?cuid=<?php echo $chefUniqueID; ?>"><i class="ti ti-brand-telegram"></i> View</a>
                                                                <a class="dropdown-item" href="adm-chef-reviews.php?cuid=<?php echo $chefUniqueID; ?>"><i class="ti ti-star me-1"></i> Reviews</a>
                                                                <a class="dropdown-item" href="adm-edit-chef-profile.php?cuid=<?php echo $chefUniqueID; ?>"><i class="ti ti-pencil me-1"></i> Edit</a>
                                                                <a class="dropdown-item" href="adm-edit-kyc-chef-profile.php?cuid=<?php echo $chefUniqueID; ?>"><i class="ti ti-pencil me-1"></i> Edit KYC</a>
                                                                <a class="dropdown-item" href="adm-edit-gallery-chef-profile.php?cuid=<?php echo $chefUniqueID; ?>"><i class="ti ti-pencil me-1"></i> Edit Gallery</a>
                                                                <a class="dropdown-item" href="adm-manage-seo.php?details=<?php echo $chefID; ?>&type=chef"><i class="ti ti-pencil me-1"></i> SEO</a>
                                                                <a class="dropdown-item" onclick="return confirm('Are you sure you want to delete this Chef profile?');" href="adm-chef-active.php?did=<?php echo $chefUniqueID; ?>"><i class="ti ti-trash me-1"></i> Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td><small><?php echo $chefFirstName; ?> <?php echo $chefLastName; ?></small></td>
                                                    <td><small><?php echo $chefShowInWebShow; ?></small></td>
                                                    <td><small><?php echo $chefActive; ?></small></td>
                                                    <td><small><?php echo $chefCityName; ?></small></td>
                                                    <td><small><?php echo $pincodeName; ?></small></td>
                                                    <td><small><?php echo $chefInterestedIn; ?></small></td>
                                                    <td><small><?php echo $cheftypeName; ?></small></td>
                                                    <td><small><?php echo $chefUsername; ?></small></td>
                                                    <td><small>+1-<?php echo substr($chefPhone, 0, 3); ?>-<?php echo substr($chefPhone, 3, 3); ?>-<?php echo substr($chefPhone, -4); ?></small></td>
                                                    <td><small><?php echo $chefCulinaryDegree; ?></small></td>
                                                    <td><small><?php echo $chefGender; ?></small></td>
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
        new DataTable('#chef-signup-tbl', {
            layout: {
                topStart: {
                    buttons: [
                        'pageLength',
                        {
                            extend: 'excelHtml5',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        'colvis'
                    ]
                }
            }
        });
    </script>
    <!---->

</body>
</html>
