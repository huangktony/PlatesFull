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
                                                    <th class="text-nowrap" style="text-transform: none;">First Name</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Last Name</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Email Address</th>
                                                    <th class="text-nowrap" style="text-transform: none;"> Addressline 1</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Addressline 1</th>
                                                    <th class="text-nowrap" style="text-transform: none;">City </th>
                                                    <th class="text-nowrap" style="text-transform: none;">State</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Registered Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $i = 1;
                                                $customerSql      = $mysqli->query("SELECT * FROM ppl_customer_junk WHERE customerPassword='Wq98hkca%5F' AND customerFlag=1 ORDER BY customerID DESC");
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

                                                   $customerCity    = $customerRow['customerCity'];
                                                   $pincodeSql      = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$customerCity' AND postalcodeFlag=1");
                                                   $pincodeRow      = mysqli_fetch_array($pincodeSql); 
                                                   $chefpincodeName = $pincodeRow['postalcodeName'];
                                                   $postalcodeArea  = $pincodeRow['postalcodeArea']; 

                                                    $customerProofImage = $customerRow['customerProofImage'];

                                                    $customerCreatedDate = $customerRow['customerCreatedDate'];
                                                    $customerCreatedDate = date_create($customerCreatedDate); 
                                                    $customerCreatedDate = date_format($customerCreatedDate, 'd-M-Y h:i A');

                                                    $string = "The text you want to filter goes here. http://google.com, https://www.youtube.com/watch?v=K_m7NEDMrV0,https://instagram.com/hellow/";

                                                    $fname = $lname = $addr1 = $addr2 = $cityname = array();
                                                    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $customerFirstName, $fname);
                                                    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $customerLastName, $lname);
                                                    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $customerAddressline1, $addr1);
                                                    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $customerAddressline2, $addr2);
                                                    preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $customerCityName, $cityname);

                                                   $deleteMsg = 'Are you sure you want to delete this customer '.$customerFirstName.' '.$customerLastName.' ?';

                                                   //if($fname[0] == '' && $lname[0] == '' && $addr1[0] == '' && $addr2[0] == '' && $cityname[0] == '') {
                                                   ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><small><?php print_r($fname[0]); ?></small></td>
                                                    <td><small><?php print_r($lname[0]); ?></small></td>
                                                    <td><small><?php echo $customerUsername; ?></small></td>
                                                    <td><small><?php  print_r($addr1[0]); ?></small></td>
                                                    <td><small><?php print_r($addr2[0]); ?></small></td>
                                                    <td><small><?php print_r($cityname[0]); ?></small></td>
                                                    <td><small><?php echo $stateNameVal; ?></small></td>
                                                    <td><small><?php echo $customerCreatedDate; ?></small></td>
                                                </tr>
                                            <?php $i++; } } //} ?>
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
