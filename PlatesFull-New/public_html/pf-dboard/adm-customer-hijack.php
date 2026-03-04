<?php
include('include-config.php');
$pageTitle = 'Admin Dashboard - Hijack Customer';
$redirectUrl = $domainName . "/my-account";

if(isset($_GET['hijackid'])) {
    $hijackid      = $_GET['hijackid']; 
    $customerSql   = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID=$hijackid");
    $customerCount = mysqli_num_rows($customerSql); 
    if($customerCount == 0){
        header("Location:adm-customer-signup.php?msg=noedit"); exit;
    }
    if($customerCount == 1){
        $customerRow      = mysqli_fetch_array($customerSql);
        $customerID       =  $customerRow['customerID'];
        $customerFullName =  $customerRow['customerFirstName'].' '.$customerRow['customerLastName'];
    }
}



if(isset($_GET['openweb'])) {
    $hijackid      = $_GET['openweb']; 
    $customerSql   = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID=$hijackid");
    $customerCount = mysqli_num_rows($customerSql); 
    if($customerCount == 0){
        header("Location:adm-customer-signup.php?msg=noedit"); exit;
    }
    if($customerCount == 1){
        $customerRow      = mysqli_fetch_array($customerSql);
        $customerID       =  $customerRow['customerID'];
        $customerFullName =  $customerRow['customerFirstName'].' '.$customerRow['customerLastName'];
        $_SESSION['pf-customerDetails']  = $customerRow;
        $_SESSION['pf-customerDetails-hijack'] = 1;

        $trackCustHijackCreatedDate = date('Y-m-d h:i:s');

        $trackInsertSql = $mysqli->query("INSERT INTO track_customer_hijack (trackCustHijackCustomerID, trackCustHijackCreatedDate, trackCustHijackAction, trackCustHijackFlag) VALUES ('$customerID', '$trackCustHijackCreatedDate', 'Hijack', '1')");

        header("Location:".$redirectUrl); exit;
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
                                <div class="col-md-12">
                                    <div class="card mb-4">
                                        <h5 class="card-header">You are about to open the customer <?php echo $customerFullName; ?>’s account.</h5>
                                        <div class="card-body">
                                            <div class="text-end">
                                                <a class="btn btn-primary me-sm-3 me-1" href="#" onclick="window.close(); return false;">Cancel Hijack</a>

                                                <a href="adm-customer-hijack.php?openweb=<?php echo $customerID; ?>" class="btn btn-primary me-sm-3 me-1">Confirm Hijack & Open Account</a>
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
                </div>

            </main>
            <!---->
        </div>
    </div>

    <?php include('include-scripts.php'); ?>
    
    <!-- Page JS -->
    <script src="../js/app-ecommerce-order-list.js"></script>
    <script src="../js/dashboard.js"></script>
    <!---->

</body>
</html>

