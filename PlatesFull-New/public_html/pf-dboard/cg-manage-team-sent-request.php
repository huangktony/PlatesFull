<?php
    include('include-config.php');
    $pageTitle = 'Chef Dashboard - Manage Sent Request';

$msg = $fmsg = "";
if(isset($_GET['insmsg']) && $_GET['insmsg'] == 'success') { $msg = 'Team request sent successfully!'; }
if(isset($_GET['delmsg']) && $_GET['delmsg'] == 'deleted') { $msg = 'Team request deleted successfully!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'exists') { $fmsg = 'Alreay in your Team!'; }


if(isset($_GET['did'])) { 
    $did = $_GET['did']; 
    $delete = $mysqli->query("UPDATE chef_team SET teamFlag=0 WHERE teamID=$did");
    if($delete == true) {
    header("location:cg-manage-team-sent-request.php?delmsg=deleted");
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

                <!-- Manage Individual Dish -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">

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
                                    <h3 class="p-4 fw-semibold">Manage Sent Request</h3>
                                    <div class="card-datatable table-responsive mb-5">
                                        <table id="team-request-tbl" class="datatables-order table border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-nowrap" style="text-transform: none;">S.No</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Chef Name</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Team Role</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Request Note</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Status</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Date</th>
                                                    <th style="text-transform: none;">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php

                                                    $i=1;
                                                    $chefID = $_SESSION['pfd-details']['userID'];
                                                    $teamSql = $mysqli->query("SELECT * FROM chef_team WHERE headChefID='$chefID' AND teamFlag=1 ORDER BY teamID DESC");
                                                    $teamSqlCount = mysqli_num_rows($teamSql);
                                                    if($teamSqlCount > 0) {
                                                        while($teamRow      = mysqli_fetch_array($teamSql)) {
                                                         $teamIDVal          = trim($teamRow['teamID']);
                                                         
                                                         $teamChefID         = trim($teamRow['teamChefID']);
                                                         $chefSql            = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$teamChefID");
                                                         $chefRow            = mysqli_fetch_array($chefSql);
                                                         $chefUniqueID       = $chefRow['chefUniqueID'];
                                                         $chefUsername       = $chefRow['chefUsername'];
                                                         $chefFirstName      = $chefRow['chefFirstName'];
                                                         $chefFirstNameUrl   = str_replace(' ', '-', strtolower($chefFirstName));

                                                         $teamRoleInterested = trim($teamRow['teamRoleInterested']);
                                                         $teamRequestNote    = trim($teamRow['teamRequestNote']);
                                                         $teamRequestStatus  = trim($teamRow['teamRequestStatus']);
                                                         $teamCreatedDate    = $teamRow['teamCreatedDate']; 
                                                         $teamCreatedDate    = date_create($teamCreatedDate); 
                                                         $teamCreatedDate    = date_format($teamCreatedDate, 'Y-m-d H:i:s'); ?>

                                                <tr>
                                                    <td><small><?php echo $i; ?></small></td>
                                                    <td><small><a href='<?php echo $pgl_chef_profile; ?>/<?php echo $chefFirstNameUrl; ?>/<?php echo $chefUniqueID; ?>' target="_blank"><?php echo $chefFirstName; ?></a></small></td>
                                                    <td><small><?php echo $teamRoleInterested; ?></small></td>
                                                    <td><small><?php echo $teamRequestNote; ?></small></td>
                                                    <td>
                                                        <?php if($teamRequestStatus == 'Pending') { ?><span class="text-info"><small>Request Sent</small></span><?php } ?>
                                                        <?php if($teamRequestStatus == 'Accepted') { ?><span class="text-primary"><small>Accepted</small></span><?php } ?>
                                                        <?php if($teamRequestStatus == 'Rejected') { ?><span class="text-warning"><small>Rejected</small></span><?php } ?>
                                                    </td>
                                                    <td><small><?php echo $teamCreatedDate; ?></small></td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                                <i class="ti ti-dots-vertical"></i>
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <a class="dropdown-item" onclick="return confirm('Are you sure you want to delete this team request?');" href="cg-manage-team-sent-request.php?did=<?php echo $teamIDVal; ?>"><i class="ti ti-trash me-1"></i> Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php $i++; } } ?>

                                            </body>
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

            </main>
        </div>
        <!---->

    </section>
    <!---->

    <?php include('include-scripts.php'); ?>
                   
    <!-- Page JS -->
    <script src="../js/dashboard.js"></script>
    <script src="../js/datatables.min.js"></script>
    <script>
    /*
        $('#sample-menu-tbl').DataTable({
            dom: 'Bftip',
            buttons: [
                'copy', 'excel', 'pdf'
            ]
        });
    */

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
