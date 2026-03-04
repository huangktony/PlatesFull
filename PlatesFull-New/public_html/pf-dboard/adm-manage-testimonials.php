<?php
    include('include-config.php');
    $pageTitle = 'Manage Testimonials | Admin Dashboard';
 
$msg = $fmsg = "";
if(isset($_GET['insmsg']) && $_GET['insmsg'] == 'success') { $msg = 'Testimonial created successfully!'; }
if(isset($_GET['upmsg']) && $_GET['upmsg'] == 'success') { $msg = 'Testimonial updated successfully!'; }
if(isset($_GET['delmsg']) && $_GET['delmsg'] == 'deleted') { $msg = 'Testimonial deleted successfully!'; }
if(isset($_GET['showmsg']) && $_GET['showmsg'] == 'show') { $msg = 'Testimonial Activated successfully!'; }
if(isset($_GET['hidemsg']) && $_GET['hidemsg'] == 'hide') { $msg = 'Testimonial deactivated successfully!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'noedit') { $fmsg = 'Testimonial not found!'; }

if(isset($_GET['did'])) {
    $did = $_GET['did']; 
    $delete = $mysqli->query("UPDATE testimonial SET testimonialFlag=0 WHERE testimonialID=$did");
    if($delete == true) {
    header("location:adm-manage-testimonials.php?delmsg=deleted");
    }
}
 
if(isset($_GET['show'])) {
    $show = $_GET['show']; 
    $showSql = $mysqli->query("UPDATE testimonial SET testimonialActive='Online' WHERE testimonialID=$show");
    if($showSql == true) {
    header("location:adm-manage-testimonials.php?showmsg=show");
    }
}


if(isset($_GET['hide'])) {
    $hide = $_GET['hide']; 
    $hideSql = $mysqli->query("UPDATE testimonial SET testimonialActive='Offline' WHERE testimonialID=$hide");
    if($hideSql == true) {
     header("location:adm-manage-testimonials.php?hidemsg=hide");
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
                                    <h3 class="p-4 fw-semibold">Manage Testimonials</h3>
                                    <div class="card-datatable table-responsive mb-5">
                                        <table id="team-request-tbl" class="datatables-order table border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-nowrap" style="text-transform: none;">S.No</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Image</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Person Name</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Profile Title</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Testimonial Title</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Testimonial Message</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Ratings</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Date</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Status</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Action</th> 
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $i = 1;
                                               $testimonialSql = $mysqli->query("SELECT * FROM testimonial WHERE testimonialFlag=1 ORDER BY testimonialID DESC");
                                                $testimonialSqlCount = mysqli_num_rows($testimonialSql);
                                                    if($testimonialSqlCount > 0) {
                                                        while($testimonialRow    = mysqli_fetch_array($testimonialSql)){
                                                            $testimonialID           = trim($testimonialRow['testimonialID']);
                                                            $testimonialPersonName   = trim($testimonialRow['testimonialPersonName']);
                                                            $testimonialProfileTitle = trim($testimonialRow['testimonialProfileTitle']);
                                                            $testimonialTitle        = trim($testimonialRow['testimonialTitle']);
                                                            $testimonialMessage      = trim($testimonialRow['testimonialMessage']);
                                                            $testimonialRating       = trim($testimonialRow['testimonialRating']); 
                                                            $testimonialImage        = trim($testimonialRow['testimonialImage']);
                                                            $testimonialActive       = trim($testimonialRow['testimonialActive']);
                                                            $testimonialCreatedDate  = trim($testimonialRow['testimonialCreatedDate']);
                                                            if($testimonialImage == '') {  $testimonialImage = 'no-image.png'; } ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td> 
                                                    <td><img class="img-thumbnail me-3" src="<?php echo $cmsImagesFolder; ?>/<?php echo $testimonialImage; ?>" /></td>
                                                    <td><?php echo $testimonialPersonName; ?></td>
                                                    <td><?php echo $testimonialProfileTitle; ?></td>
                                                    <td><?php echo $testimonialTitle; ?></td>
                                                    <td><small><?php echo $testimonialMessage; ?></small></td>
                                                    <td><?php echo $testimonialRating; ?></td>
                                                    <td><?php echo $testimonialCreatedDate; ?></td>
                                                    <td><?php if($testimonialActive == 'Online') { ?><span class="text-primary">Online</span><?php } ?>
                                                    <?php if($testimonialActive == 'Offline') { ?><span class="text-warning">Offline</span></td><?php } ?>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                                <i class="ti ti-dots-vertical"></i>
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <?php if($testimonialActive == 'Online') { ?>
                                                                <a class="dropdown-item" href="adm-manage-testimonials.php?hide=<?php echo $testimonialID; ?>"><i class="ti ti-brand-telegram"></i>Go Offline</a>
                                                                <?php } ?>
                                                                <?php if($testimonialActive == 'Offline') { ?>
                                                                <a class="dropdown-item" href="adm-manage-testimonials.php?show=<?php echo $testimonialID; ?>"><i class="ti ti-brand-telegram"></i>Go Online</a>
                                                                <?php } ?>
                                                                <a class="dropdown-item" href="adm-create-testimonial.php?eid=<?php echo $testimonialID; ?>"><i class="ti ti-pencil me-1"></i> Edit</a>
                                                                <a class="dropdown-item" onclick="return confirm('Are you sure you want to delete this testimonial?');" href="adm-manage-testimonials.php?did=<?php echo $testimonialID; ?>"><i class="ti ti-trash me-1"></i> Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                 <?php $i++; } } ?>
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
        new DataTable('#team-request-tbl', {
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
