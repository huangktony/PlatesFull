<?php
    include('include-config.php');
    $pageTitle       = 'Chef Dashboard - Manage Dates';
    $buttonName      = 'Submit';

    $msg = $fmsg = "";
if(isset($_GET['msg']) && $_GET['msg'] == 'success') { $msg = "Blocked dates updated Successfully!"; }
if(isset($_GET['dupmsg']) && $_GET['dupmsg'] == 'failed') { $msg = "'Blocked date already in your list!"; }
if(isset($_GET['delmsg']) && $_GET['delmsg'] == 'deleted') { $msg = "Blocked date deleted successfully!"; }
if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }

$chefIDSess = $_SESSION['pfd-details']['userID'];

if(isset($_POST['submit'])){
    //echo "<pre>"; print_r($_POST); exit;
       $chefID            = $_SESSION['pfd-details']['userID'];
       $chefUniqueID      = $_SESSION['pfd-details']['chefrow']['chefUniqueID'];

       $notAvailableDateArr  = explode(",",$_POST['notAvailableDate']);

       $datesAddedBy      = $_SESSION['pfd-details']['userID'];
       $datesModifiedBy   = $_SESSION['pfd-details']['userID'];

       $datesCreatedDate  = date('Y-m-d h:i:s'); 
       $datesModifiedDate = date('Y-m-d h:i:s'); 
       $datesStatus       = 1;
       $datesFlag         = 1;

        foreach($notAvailableDateArr as $notAvailableDateArrVal){

            $datesUniqueID    = substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,8);
            $datesUniqueID    = strtolower($datesUniqueID);

            $notAvailableDate = trim($notAvailableDateArrVal);
            $datesDay         = date_create($notAvailableDate); 
            $datesDay         = date_format($datesDay, 'l');

             $datesSqlCheck     = $mysqli->query("SELECT * FROM chef_not_available_dates WHERE chefID='$chefID' AND datesFlag=1 AND notAvailableDate='$notAvailableDate'");
            $datesSqlCheckCount = mysqli_num_rows($datesSqlCheck);
            if($datesSqlCheckCount > 0) {
                 header("Location: cg-manage-dates.php?dupmsg=failed"); exit;
            }



           $insertSql = $mysqli->query("INSERT INTO chef_not_available_dates (datesUniqueID, chefID, chefUniqueID, notAvailableDate, datesDay, datesAddedBy, datesModifiedBy, datesCreatedDate, datesModifiedDate, datesStatus, datesFlag) VALUES ('$datesUniqueID', '$chefID', '$chefUniqueID' , '$notAvailableDate', '$datesDay', '$datesAddedBy', '$datesModifiedBy', '$datesCreatedDate', '$datesModifiedDate', '$datesStatus', '$datesFlag')");
        }

    if($insertSql == true) {
        header("Location: cg-manage-dates.php?msg=success"); exit;
    }
    if($insertSql == false) {
        header("Location: cg-manage-dates.php?msg=failed"); exit;
    }
}


if(isset($_GET['did'])) {
    $did = $_GET['did']; 
    $datesModifiedBy   = $_SESSION['pfd-details']['userID'];
    $delete = $mysqli->query("UPDATE chef_not_available_dates SET datesFlag=0,datesModifiedBy='$datesModifiedBy' WHERE datesUniqueID LIKE '$did'");
    if($delete == true) {
    header("location:cg-manage-dates.php?delmsg=deleted");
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

                <!-- Create Individual Dish -->
                <div class="content-wrapper">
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

                            <div class="col-lg-12 col-sm-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h3 class="fw-semibold">Manage Blocked Date(s)</h3>
                                    </div>

                                    <div class="card-body">
                                        <form id="smform" name="smform" action="cg-manage-dates.php" method="POST">
                                            <div class="row mb-3">
                                                <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Select date(s) to block</label>
                                                        <input type="date" class="form-control" required id="notAvailableDate" name="notAvailableDate">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-2 d-flex justify-content-end">
                                                <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                                <button type="submit" id="submit" name="submit" class="btn btn-primary">Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                </div> 
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <h3 class="p-4 fw-semibold">Already Blocked Date(s)</h3>
                                    <div class="card-datatable table-responsive mb-5">
                                        <table id="sample-menu-tbl" class="datatables-order table border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-nowrap" style="text-transform: none;">S.No</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Date</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Day</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Updated On</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                           <?php $i=1;
                                            $chefID       = $_SESSION['pfd-details']['userID'];
                                            $chefUniqueID = $_SESSION['pfd-details']['chefrow']['chefUniqueID'];
                                            $datesSql     = $mysqli->query("SELECT * FROM chef_not_available_dates WHERE chefID='$chefID' AND datesFlag=1  ORDER BY datesID DESC");
                                            $datesSqlCount = mysqli_num_rows($datesSql);
                                                if($datesSqlCount > 0) {
                                                    while($datesRow   = mysqli_fetch_array($datesSql)) {
                                                        $datesID           = $datesRow['datesID'];
                                                        $datesUniqueID     = $datesRow['datesUniqueID'];

                                                        $chefID            = $datesRow['chefID'];
                                                        $chefUniqueID      = $datesRow['chefUniqueID'];

                                                        $notAvailableDate  = $datesRow['notAvailableDate'];
                                                        $datesDay          = $datesRow['datesDay'];

                                                        $datesAddedBy      = $datesRow['datesAddedBy'];
                                                        $datesModifiedBy   = $datesRow['datesModifiedBy'];

                                                        $datesCreatedDate  = $datesRow['datesCreatedDate'];
                                                        $datesModifiedDate = $datesRow['datesModifiedDate'];

                                                        $datesStatus       = $datesRow['datesStatus'];
                                                        $datesFlag         = $datesRow['datesFlag'];
                                                ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $notAvailableDate; ?></td>
                                                    <td><?php echo $datesDay; ?></td>
                                                    <td><?php echo $datesModifiedDate; ?></td>
                                                    <td><a class="dropdown-item" onclick="return confirm('Are you sure you want to make this date available?');"  href="cg-manage-dates.php?did=<?php echo $datesUniqueID; ?>"><i class="ti ti-trash me-1"></i> </a></td>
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
    
    <script>
        // for multi day experience
        $("#notAvailableDate").flatpickr({
            mode: "multiple",
            dateFormat: "Y-m-d",
            minDate: new Date().fp_incr(1),
            maxDate: new Date().fp_incr(180),
            disableMobile: "true"
        });
    </script>

</body>
</html>
