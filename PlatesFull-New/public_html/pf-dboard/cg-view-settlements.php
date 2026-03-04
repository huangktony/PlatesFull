<?php
    include('include-config.php');
    $pageTitle = 'My Settlements | Chef Dashboard';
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
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <h3 class="p-4 fw-semibold">My Settlements</h3>
                                    <div class="card-datatable table-responsive mb-5">
                                        <table id="payment-received-tbl" class="datatables-order table border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-nowrap" style="text-transform: none;">S.No</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Booking ID</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Order ID</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Status</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Customer Name</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Total BK/OD Amount</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Settlement $</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Settlement Date</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Admin Comment</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php  $i=1;
                                                $chefID       = $_SESSION['pfd-details']['userID'];
                                                $settlementHistorySql    = $mysqli->query("SELECT * FROM settlement WHERE chefID='$chefID' AND settlementTo='Chef' ORDER BY settlementID DESC");
                                                    $settlementHistorySqlCount = mysqli_num_rows($settlementHistorySql); 
                                                    if($settlementHistorySqlCount > 0){ 
                                                        while($settlementHistoryRow    = mysqli_fetch_array($settlementHistorySql)) {

                                                            $orderID           = $settlementHistoryRow['orderID']; 
                                                            $orderUniqueID     = $settlementHistoryRow['orderUniqueID']; 
                                                            $bookingID         = $settlementHistoryRow['bookingID']; 
                                                            $bookingUniqueID   = $settlementHistoryRow['bookingUniqueID']; 
                                                            
                                                            $customerID        = $settlementHistoryRow['customerID'];
                                                            $customerSql       = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
                                                            $customerRow       = mysqli_fetch_array($customerSql);
                                                            $customerFirstName = $customerRow['customerFirstName'];

                                                            $orderAmount     = $settlementHistoryRow['orderAmount'];
                                                            $settlementToH     = $settlementHistoryRow['settlementTo'];
                                                            $platformFeeH      = $settlementHistoryRow['platformFee'];
                                                            $settlementAmountH = $settlementHistoryRow['settlementAmount'];
                                                            $settlementStatusH = $settlementHistoryRow['settlementStatus'];
                                                            $settlementDateH   = $settlementHistoryRow['settlementDate'];
                                                            $settlementNotesH  = $settlementHistoryRow['settlementNotes']; ?>
                                                <tr>
                                                    <td style="font-size: small;"><?php echo $i; ?></td>
                                                    <td style="font-size: small;"><?php echo $bookingUniqueID; ?></td>
                                                    <td style="font-size: small;"><?php echo $orderUniqueID; ?></td>
                                                    <td style="font-size: small;">

                                                    <?php if($settlementStatusH == 'Paid') { ?><span class="badge bg-label-primary me-1">Settled</span> <?php } ?>
                                                    <?php if($settlementStatusH != 'Paid') { ?><span class="badge bg-label-warning me-1">Partially Settled</span> <?php } ?>
                                                    </td>
                                                    <td style="font-size: small;"><?php echo $customerFirstName; ?></td>
                                                    <td style="font-size: small;">$<?php echo $orderAmount; ?></td>
                                                    <td style="font-size: small;">$<?php echo $settlementAmountH; ?></td>
                                                    <td style="font-size: small;"><?php echo $settlementDateH; ?></td>
                                                    <td style="font-size: small;"><?php echo $settlementNotesH; ?></td>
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

        new DataTable('#payment-received-tbl', {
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
