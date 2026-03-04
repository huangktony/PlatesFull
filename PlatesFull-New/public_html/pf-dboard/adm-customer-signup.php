<?php
include('include-config.php');
$pageTitle = 'Admin Dashboard - Customer Signup';

$msg = $fmsg = "";
if(isset($_GET['insmsg']) && $_GET['insmsg'] == 'success') { $msg = 'Customer created successfully!'; }
if(isset($_GET['upmsg']) && $_GET['upmsg'] == 'success') { $msg = 'Customer updated successfully!'; }
if(isset($_GET['delmsg']) && $_GET['delmsg'] == 'deleted') { $msg = 'Customer deleted successfully!'; }
if(isset($_GET['showmsg']) && $_GET['showmsg'] == 'show') { $msg = 'Customer Activated successfully!'; }
if(isset($_GET['hidemsg']) && $_GET['hidemsg'] == 'hide') { $msg = 'Customer deactivated successfully!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'noedit') { $fmsg = 'Customer not found!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'opened') { $fmsg = 'Customer Hijack successfull in new tab!'; }

if(isset($_GET['did'])) {
    $did = $_GET['did']; 
    $delete = $mysqli->query("UPDATE ppl_customer SET customerFlag=0 WHERE customerID=$did");
    if($delete == true) {
        header("location:adm-customer-signup.php?delmsg=deleted");
    }
}

if(isset($_GET['show'])) {
    $show = $_GET['show']; 
    $showSql = $mysqli->query("UPDATE ppl_customer SET customerActive='Active' WHERE customerID=$show");
    if($showSql == true) {
        header("location:adm-customer-signup.php?showmsg=show");
    }
}


if(isset($_GET['hide'])) {
    $hide = $_GET['hide']; 
    $hideSql = $mysqli->query("UPDATE ppl_customer SET customerActive='Inactive' WHERE customerID=$hide");
    if($hideSql == true) {
        $customerSql       = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID=$hide");
        $customerRow       = mysqli_fetch_array($customerSql);
        $customerFirstName = $customerRow['customerFirstName'];
        $customerUsername = $customerRow['customerUsername'];
        include('mc-user-deactivation-platesfull.php');
        header("location:adm-customer-signup.php?hidemsg=hide");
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
                                <div class="card p-4">
                                    <h3 class="p-4 fw-semibold">Customer Signup List</h3>
                                    <div class="card-datatable table-responsive mb-5">
                                        <table id="customer-signup-tbl" class="datatables-order table table-striped border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-nowrap" style="text-transform: none;">S.No</th>
                                                    <th style="text-transform: none;">Actions</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Full Name</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Email Address</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Cell Number</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Full Address</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Postal Code</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Status</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Email Verified</th>
                                                    <th class="text-nowrap" style="text-transform: none;">ID Proof</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Registered Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $i = 1;
                                                $customerSql      = $mysqli->query("SELECT * FROM ppl_customer WHERE customerFlag=1 ORDER BY customerID DESC");
                                                $customerCount    = mysqli_num_rows($customerSql); 
                                                
                                                if($customerCount > 0) {
                                                  while($customerRow = mysqli_fetch_array($customerSql)) {
                                                   $customerID           = $customerRow['customerID'];
                                                   $customerUsername     = $customerRow['customerUsername'];
                                                   $customerFirstName    = $customerRow['customerFirstName'];
                                                   $customerLastName     = $customerRow['customerLastName'];
                                                   $customerPhone        = $customerRow['customerPhone'];
                                                   $customerActive       = $customerRow['customerActive'];
                                                   $customerEmailVerified = $customerRow['customerEmailVerified'];
                                                   $customerCreatedDate  = $customerRow['customerCreatedDate'];

                                                   $customerAddressline1 = trim($customerRow['customerAddressline1']);
                                                   $customerAddressline2 = trim($customerRow['customerAddressline2']);
                                                   $customerCityName     = trim($customerRow['customerCityName']);
                                                   $customerState        = trim($customerRow['customerState']);
                                                   $stateSql     = $mysqli->query("SELECT * FROM sm_state WHERE stateID=$customerState");
                                                   $stateRow     = mysqli_fetch_array($stateSql);
                                                   $stateNameVal = $stateRow['stateName'];

                                                   $customerCountry = $customerRow['customerCountry'];
                                                   $countrySql    = $mysqli->query("SELECT * FROM sm_country WHERE countryID='$customerCountry' AND countryFlag=1");
                                                   $countryRow    = mysqli_fetch_array($countrySql); 
                                                   $countryName   = $countryRow['countryName'];

                                                   $fullAddress = '';
                                                   $fullAddress .= $customerAddressline1.'<br>';
                                                  if($customerAddressline2 != '') { $fullAddress .= $customerAddressline2.'<br>'; }
                                                   $fullAddress .= $customerCityName.'<br>';
                                                   $fullAddress .= $stateNameVal.'<br>';
                                                   $fullAddress .= $countryName.'<br>';

                                                   $customerPincode    = $customerRow['customerPincode'];
                                                   $pincodeSql      = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$customerPincode'");
                                                   $pincodeRow      = mysqli_fetch_array($pincodeSql); 
                                                   $pincodeName = $pincodeRow['postalcodeName'];
                                                   $postalcodeArea  = $pincodeRow['postalcodeArea']; 

                                                    $customerProofImage = $customerRow['customerProofImage'];

                                                    $customerCreatedDate = $customerRow['customerCreatedDate'];
                                                    $customerCreatedDate = date_create($customerCreatedDate); 
                                                    $customerCreatedDate = date_format($customerCreatedDate, 'd-M-Y h:i A');


                                                   
                                                   $deleteMsg = 'Are you sure you want to delete this customer '.$customerFirstName.' '.$customerLastName.' ?';

                                                   ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                                <i class="ti ti-dots-vertical"></i>
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <?php if($customerActive == 'Active') { ?>
                                                                <a class="dropdown-item" href="adm-customer-signup.php?hide=<?php echo $customerID; ?>"><i class="ti ti-brand-telegram"></i>Click to Deactivate</a>
                                                                <?php } ?>
                                                                <?php if($customerActive == 'Inactive') { ?>
                                                                <a class="dropdown-item" href="adm-customer-signup.php?show=<?php echo $customerID; ?>"><i class="ti ti-brand-telegram"></i>Click to Activate</a>
                                                                <?php } ?>
                                                                <!--<a class="dropdown-item" href="#"><i class="ti ti-eye me-1"></i> View</a>-->
                                                                <!-- <a class="dropdown-item" href="#"><i class="ti ti-pencil me-1"></i> Edit</a> -->

                                                                 <a class="dropdown-item" onclick="return confirm('Are you sure you want to Hijack this customer <?php echo $customerFirstName.' '.$customerLastName; ?> ?');" target="_blank" href="adm-customer-hijack.php?hijackid=<?php echo $customerID; ?>"><i class="ti ti-key me-1"></i> Hijack <?php echo $customerFirstName.' '.$customerLastName; ?></a>

                                                                  <!-- <a class="dropdown-item" href="#"><i class="ti ti-key me-1"></i> Hijack <?php echo $customerFirstName.' '.$customerLastName; ?></a> -->

                                                                <a class="dropdown-item" onclick="return confirm('Are you sure you want to delete this customer <?php echo $customerFirstName.' '.$customerLastName; ?> ?');" href="adm-customer-signup.php?did=<?php echo $customerID; ?>"><i class="ti ti-trash me-1"></i> Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td><small><?php echo $customerFirstName.' '.$customerLastName; ?></small></td>
                                                    <td><small><?php echo $customerUsername; ?></small></td>
                                                    <td><small>+1-<?php echo substr($customerPhone, 0, 3); ?>-<?php echo substr($customerPhone, 3, 3); ?>-<?php echo substr($customerPhone, -4); ?></small></td>
                                                    <td><small><?php echo $fullAddress; ?></small></td>
                                                    <td><small><?php echo $pincodeName; ?></small></td>
                                                    <td><small><span class="badge bg-label-<?php if($customerActive == 'Active') echo 'primary'; else echo 'warning'; ?> me-1"><?php echo $customerActive; ?></span></small></td>
                                                    <td><small><?php echo $customerEmailVerified; ?></small></td>
                                                     <td><small><?php if($customerProofImage != '') { ?><a target="_blank" href="<?php echo $customerDocumentsFolder.$customerProofImage; ?>">Click here to view</a><?php } ?></small></td>
                                                    <td><small><?php echo $customerCreatedDate; ?></small></td>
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
        new DataTable('#customer-signup-tbl', {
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
