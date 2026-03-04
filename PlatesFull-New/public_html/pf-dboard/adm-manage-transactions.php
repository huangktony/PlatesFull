<?php
    include('include-config.php');
    $pageTitle = 'Admin Dashboard - Manage Transactions';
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
                            <div class="col-12">
                                <div class="card">
                                    <h3 class="p-4 fw-semibold">Customer Transactions<br><span class="fw-medium">Manage Payments Received</span></h3>
                                    <div class="card-datatable table-responsive mb-5">
                                        <table id="payment-received-tbl" class="datatables-order table border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-nowrap" style="text-transform: none;">S.No</th>
                                                    <th class="text-nowrap" style="text-transform: none;">BK/OD ID</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Customer</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Chef</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Received $</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Conv.Fee</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Tax $</th>

                                                    <!-- <th class="text-nowrap" style="text-transform: none;">Subtotal $</th> -->
                                                    

                                                    <th class="text-nowrap" style="text-transform: none;">Order $</th>

                                                    <th class="text-nowrap" style="text-transform: none;">Coupon Discount $</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Status</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Transaction ID</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Transaction Date</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Method</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Notes to Customer</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $t=1;
                                                  $paySql1  = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 ORDER BY stripTransactionID DESC");
                                                    $payCount1 = mysqli_num_rows($paySql1); 
                                                    if($payCount1 > 0){ 
                                                       while($transData = mysqli_fetch_array($paySql1)) {
                                                        $payment_id            = $transData['stripTransactionID']; 
                                                        $transactionID         = $transData['transactionRefID'];  
                                                        $paidAmount            = $transData['transactionAmount']; 
                                                        $paidCurrency          = $transData['transactionCurrency']; 
                                                        $transactionType       = $transData['transactionType']; 
                                                        $transactionDate       = $transData['transactionDate']; 
                                                        $payment_status        = $transData['transactionPaymentStatus']; 
                                                        $bookingID             = $transData['orderID']; 
                                                        $orderUniqueID         = $transData['orderUniqueID']; 
                                                        $chefID                = $transData['chefID']; 

                                                        $chefSql               = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID='$chefID' AND chefFlag=1");
                                                        $chefRow               = mysqli_fetch_array($chefSql);
                                                        $chefFirstName         = $chefRow['chefFirstName'];

                                                        $customerID            = $transData['customerID'];
                                                        $customerSql           = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
                                                        $customerRow           = mysqli_fetch_array($customerSql);
                                                        $customerFirstName     = $customerRow['customerFirstName'];

                                                        $chefNotes             = $transData['chefNotes'];

                                                        $chefAmount            = $transData['chefAmount'];
                                                        $conveniencefeesAmount = $transData['conveniencefeesAmount']; 
                                                        $paymentFor            = $transData['paymentFor']; 
                                                        $actualOrderUniqueID   = $transData['actualOrderUniqueID']; 
                                                           if($paymentFor == 'booking'){
                                                             $uniqueIDShow = $orderUniqueID; 
                                                           }
                                                           if($paymentFor == 'order'){
                                                              $uniqueIDShow = $actualOrderUniqueID; 
                                                           }

                                                           $conveniencefeesPercent = $transData['conveniencefeesPercent']; 

                                                             $transactionAmountConvFee = $transData['transactionAmountConvFee']; 
                                                             $transactionAmountChefFee = $transData['transactionAmountChefFee']; 

                                                              $transactionSubtotal = $transData['transactionSubtotal'];
                                                              $transactionAmountTaxTotal = $transData['transactionAmountTaxTotal'];
                                                               $transactionDiscount = $transData['transactionDiscount'];

                                                           if($payment_status == 'Success') { $statusColor1 = 'success';  } 
                                                           if($payment_status == 'Pending') { $statusColor1 =  'warning'; } 

                                                           if($payment_status == 'Pending' && $paidAmount == 0) {
                                                             $transactionAmountConvFee = $transData['conveniencefeesAmount'];  
                                                             $transactionAmountChefFee = $transData['chefAmount'];
                                                           }

                                                             ?>
                                                <tr>
                                                    <td style="font-size: small;"><?php echo $t; ?></td>
                                                    <td style="font-size: small;"><?php echo $uniqueIDShow; ?></td>
                                                    <td style="font-size: small;"><?php echo $customerFirstName; ?></td>
                                                    <td style="font-size: small;"><?php echo $chefFirstName; ?></td>
                                                    <td style="font-size: small;">$<?php echo $paidAmount; ?></td>
                                                    <td style="font-size: small;">$<?php echo $transactionAmountConvFee; ?> </td>
                                                    <td style="font-size: small;">$<?php echo $transactionAmountTaxTotal; ?> </td>

                                                    <!-- <td style="font-size: small;">$<?php echo $transactionSubtotal; ?> </td> -->

                                                    <td style="font-size: small;">$<?php echo $transactionAmountChefFee; ?> </td>
                                                    <td style="font-size: small;">$<?php echo $transactionDiscount; ?> </td>

                                                    <td style="font-size: small;"><span class="badge bg-label-<?php echo $statusColor1; ?> me-1"><?php echo $payment_status; ?></span></td>
                                                    <td style="font-size: small;"><?php echo $transactionID; ?></td>
                                                    <td style="font-size: small;"><?php echo $transactionDate; ?></td>
                                                    <td style="font-size: small;"><?php echo $transactionType; ?></td>
                                                    <td style="font-size: small;"><?php echo $chefNotes; ?></td>
                                                </tr>
                                                <?php $t++; } } ?>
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
                    buttons: ['pageLength', 'csv', 'excel', 'colvis']
                }
            }
        });

    </script>
    <!---->

</body>
</html>
