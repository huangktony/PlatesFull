<?php
    include('include-config.php');
    $pageTitle = 'Admin Dashboard - All Team Requests';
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
                                <div class="card">
                                    <h3 class="p-4 fw-semibold">All Team Requests</h3>
                                    <div class="card-datatable table-responsive mb-5">
                                        <table id="team-request-tbl" class="datatables-order table border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-nowrap" style="text-transform: none;">S.No</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Request From</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Request To</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Team Role</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Request Note</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Status</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php

                                                    $i=1;
                                                    $chefID = $_SESSION['pfd-details']['userID'];
                                                    $teamSql = $mysqli->query("SELECT * FROM chef_team WHERE teamFlag=1 ORDER BY teamID DESC");
                                                    $teamSqlCount = mysqli_num_rows($teamSql);
                                                    if($teamSqlCount > 0) {
                                                        while($teamRow      = mysqli_fetch_array($teamSql)) {
                                                         $teamIDVal          = trim($teamRow['teamID']);
                                                         
                                                         $headChefID         = trim($teamRow['headChefID']);
                                                         $chefSql            = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$headChefID");
                                                         $chefRow            = mysqli_fetch_array($chefSql);
                                                         $chefUniqueID       = $chefRow['chefUniqueID'];
                                                         $chefUsername       = $chefRow['chefUsername'];
                                                         $chefFirstName      = $chefRow['chefFirstName'];
                                                         $chefFirstNameUrl   = str_replace(' ', '-', strtolower($chefFirstName));

                                                         $teamChefID         = trim($teamRow['teamChefID']);
                                                         $chefSql1            = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$teamChefID");
                                                         $chefRow1            = mysqli_fetch_array($chefSql1);
                                                         $chefUniqueID1       = $chefRow1['chefUniqueID'];
                                                         $chefUsername1       = $chefRow1['chefUsername'];
                                                         $chefFirstName1      = $chefRow1['chefFirstName'];
                                                         $chefFirstNameUrl1   = str_replace(' ', '-', strtolower($chefFirstName1));


                                                         $teamRoleInterested = trim($teamRow['teamRoleInterested']);
                                                         $teamRequestNote    = trim($teamRow['teamRequestNote']);
                                                         $teamRequestStatus  = trim($teamRow['teamRequestStatus']);
                                                         $teamCreatedDate    = $teamRow['teamCreatedDate']; 
                                                         $teamCreatedDate    = date_create($teamCreatedDate); 
                                                         $teamCreatedDate    = date_format($teamCreatedDate, 'Y-m-d H:i:s'); ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><a href='<?php echo $pgl_chef_profile; ?>/<?php echo $chefFirstNameUrl; ?>/<?php echo $chefUniqueID; ?>' target="_blank"><?php echo $chefFirstName; ?></a></td>
                                                    <td><a href='<?php echo $pgl_chef_profile; ?>/<?php echo $chefFirstNameUrl1; ?>/<?php echo $chefUniqueID1; ?>' target="_blank"><?php echo $chefFirstName1; ?></a></td>
                                                    <td><?php echo $teamRoleInterested; ?></td>
                                                    <td><small><?php echo $teamRequestNote; ?></small></td>
                                                    <td><?php if($teamRequestStatus == 'Pending') { ?><span class="text-info"><small>Pending</small></span><?php } ?>
                                                        <?php if($teamRequestStatus == 'Accepted') { ?><span class="text-primary"><small>Accepted</small></span><?php } ?>
                                                        <?php if($teamRequestStatus == 'Rejected') { ?><span class="text-warning"><small>Rejected</small></span><?php } ?></td>
                                                    <td><?php echo $teamCreatedDate; ?></td>
                                                </tr>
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
