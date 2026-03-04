<?php 
include('include-config.php');
$pageTitle = 'Chef Dashboard - My Team';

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

                <!-- Chef Profile --> 
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-12">
                                <div class="card mb-4 p-4">
                                   <h3 class="p-4 fw-semibold">My Team</h3>

                                     <?php
                                    $i=1;
                                    $chefID = $_SESSION['pfd-details']['userID'];
                                    $teamSql = $mysqli->query("SELECT * FROM chef_team WHERE headChefID='$chefID' AND teamRequestStatus='Accepted' AND teamFlag=1 ORDER BY teamID DESC");
                                    $teamSqlCount = mysqli_num_rows($teamSql);
                                    if($teamSqlCount > 0) {
                                        while($teamRow      = mysqli_fetch_array($teamSql)) { 
                                         $teamIDVal             = trim($teamRow['teamID']);
                                         
                                         $teamChefID            = trim($teamRow['teamChefID']);
                                         $chefSql               = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$teamChefID");
                                         $chefRow               = mysqli_fetch_array($chefSql);
                                         $chefUniqueID          = $chefRow['chefUniqueID'];
                                         $chefUsername          = $chefRow['chefUsername'];
                                         $chefFirstName         = $chefRow['chefFirstName'];
                                         $chefFirstNameUrl      = str_replace(' ', '-', strtolower($chefFirstName));
                                         $chefProfilePhotoArr   = json_decode($chefRow['chefProfilePhoto'], TRUE);
                                         $chefProfilePhoto      = $chefProfilePhotoArr[1];

                                         $teamRoleInterested    = trim($teamRow['teamRoleInterested']);
                                         $teamRequestNote       = trim($teamRow['teamRequestNote']);
                                         $teamRequestStatus     = trim($teamRow['teamRequestStatus']);
                                         $teamRequestStatusDate = $teamRow['teamRequestStatusDate']; 
                                         $teamRequestStatusDate = date_create($teamRequestStatusDate); 
                                         $teamRequestStatusDate = date_format($teamRequestStatusDate, 'Y-m-d'); ?>

                                    <div class="user-profile-header d-flex flex-column align-items-center flex-sm-row text-sm-start text-center p-4">
                                        <div class="flex-shrink-0 mx-sm-0 mx-auto">
                                            <img src="<?php echo $chefDocumentsFolder; ?><?php echo $chefProfilePhoto; ?>" alt="<?php echo $chefFirstName; ?>" class="d-block rounded user-profile-img" style="width: 200px; height: 200px;" />
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-4 flex-md-row flex-column gap-4">
                                                <div class="user-profile-info">
                                                    <h2 class="fw-semibold"><a href='<?php echo $pgl_chef_profile; ?>/<?php echo $chefFirstNameUrl; ?>/<?php echo $chefUniqueID; ?>' target="_blank"><?php echo $chefFirstName; ?></a></h2>
                                                    <h6 class="mt-2 mb-4 fw-bold" style="color: var(--col-primary-light);"><?php echo $teamRoleInterested; ?></h6>
                                                    <ul class="list-inline mt-2 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-2">
                                                        <li class="list-inline-item d-flex gap-1"><i class="ti ti-calendar"></i> Since <?php echo $teamRequestStatusDate; ?></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } } ?>

                                <?php if($teamSqlCount == 0) { ?>
                                    No team found. <a href='cg-team-request.php'>Click here to form a team.</a>
                                <?php } ?>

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

</body>
</html>
