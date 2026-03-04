<?php
include('include-config.php');
$pageTitle = 'Manage Payments | Admin Dashboard';

$msg = $fmsg = '';
if(isset($_GET['insmsg']) && $_GET['insmsg'] == 'success') { $msg = "Settlement updated successfully!"; }
if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }

if(isset($_POST['upSubmit'])) {

    $orderID                = $_POST['orderID']; 
    $orderUniqueID          = $_POST['orderUniqueID']; 
    $bookingID              = $_POST['bookingID']; 
    $bookingUniqueID        = $_POST['bookingUniqueID']; 
    $customerID             = $_POST['customerID']; 
    $chefID                 = $_POST['chefID']; 
    $stripeTransactionID    = $_POST['stripeTransactionID']; 
    $settlementTo           = $_POST['settlementTo']; 
    $orderAmount            = $_POST['orderAmount']; 
    $platformFee            = $_POST['platformFee']; 
    $settlementAmount       = $_POST['settlementAmount']; 
    $settlementDue          = 0; //$_POST['settlementDue']; 
    $settlementStatus       = $_POST['settlementStatus']; 
    $settlementDate         = $_POST['settlementDate']; 
    $settlementNotes        = $_POST['settlementNotes']; 
    $settlementRefNo        = $_POST['settlementRefNo']; 
    $addedBy                = $_SESSION['pfd-details']['userID'];
    $settlementCreateDate   = date('Y-m-d h:i:s'); 
    $settlementModifiedDate = date('Y-m-d h:i:s'); 
    $settlementFlag         = 1;

    $settlementInsert  = $mysqli->query("INSERT INTO settlement (orderID, orderUniqueID, bookingID, bookingUniqueID, customerID, chefID, stripeTransactionID, settlementTo, orderAmount, platformFee, settlementAmount, settlementDue, settlementStatus, settlementDate, settlementNotes, settlementRefNo, addedBy, settlementCreateDate, settlementModifiedDate, settlementFlag) VALUES ('$orderID', '$orderUniqueID', '$bookingID', '$bookingUniqueID', '$customerID', '$chefID', '$stripeTransactionID', '$settlementTo', '$orderAmount', '$platformFee', '$settlementAmount', '$settlementDue', '$settlementStatus', '$settlementDate', '$settlementNotes', '$settlementRefNo', '$addedBy', '$settlementCreateDate', '$settlementModifiedDate', '$settlementFlag')");

    if($settlementInsert == true) {
         header("Location:adm-process-payments.php?insmsg=success"); exit;
    }
    if($settlementInsert == false) {
         header("Location:adm-process-payments.php.php?msg=failed"); exit;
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
                    <div class="col-12">
                        <div class="card">
                            <h3 class="p-4 fw-semibold">Process Payments<br><span class="fw-medium">Manage Payment Settlements</span></h3>

                           <?php if($msg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                        <?php echo $msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div><?php } ?>

                        <?php if($fmsg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                        <?php echo $fmsg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div><?php } ?>

                         <div class="card-datatable table-responsive mb-5">
                            <table id="payment-received-tbl" class="datatables-order table border-top">
                                <thead>
                                    <tr>
                                        <th class="text-nowrap" style="text-transform: none;">S.No</th>
                                        <th class="text-nowrap" style="text-transform: none;">Action</th>
                                        <th class="text-nowrap" style="text-transform: none;">Booking ID</th>
                                        <th class="text-nowrap" style="text-transform: none;">Order ID</th>
                                        <th class="text-nowrap" style="text-transform: none;">Chef</th>
                                        <th class="text-nowrap" style="text-transform: none;">Customer</th>
                                        <th class="text-nowrap" style="text-transform: none;">City - Pincode</th>
                                        <th class="text-nowrap" style="text-transform: none;">Booking Status</th>
                                         <th class="text-nowrap" style="text-transform: none;">Order Status</th>
                                        <th class="text-nowrap" style="text-transform: none;">Event Date</th>
                                        <th class="text-nowrap" style="text-transform: none;">Order $</th>
                                        <th class="text-nowrap" style="text-transform: none;">Received $</th>
                                        <th class="text-nowrap" style="text-transform: none;">Conv.Fee</th>
                                        <th class="text-nowrap" style="text-transform: none;">Tax $</th>
                                        <th class="text-nowrap" style="text-transform: none;">Platform $</th>
                                        <th class="text-nowrap" style="text-transform: none;">Settled $</th>
                                        <th class="text-nowrap" style="text-transform: none;">Settlement Status</th>
                                        <th class="text-nowrap" style="text-transform: none;">Settlement Date</th>
                                        <th class="text-nowrap" style="text-transform: none;">Payment Status</th>
                                        <th class="text-nowrap" style="text-transform: none;">Transaction ID</th>
                                        <th class="text-nowrap" style="text-transform: none;">Transaction Date</th>
                                        <th class="text-nowrap" style="text-transform: none;">Method</th>
                                        <th class="text-nowrap" style="text-transform: none;">Payment Notes to Customer</th>
                                        <th class="text-nowrap" style="text-transform: none;">Payment Notes to Chef</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php $t=1;
                                    $paySql1  = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND transactionPaymentStatus='Success' ORDER BY stripTransactionID DESC");
                                    $payCount1 = mysqli_num_rows($paySql1); 
                                    if($payCount1 > 0){ 
                                     while($transData = mysqli_fetch_array($paySql1)) {
                                        $payment_id               = $transData['stripTransactionID']; 
                                        $transactionID            = $transData['transactionRefID'];  
                                        $paidAmount               = $transData['transactionAmount']; 
                                        $paidCurrency             = $transData['transactionCurrency']; 
                                        $transactionType          = $transData['transactionType']; 
                                        $transactionDate          = $transData['transactionDate']; 
                                        $payment_status           = $transData['transactionPaymentStatus']; 
                                        $bookingID                = $transData['orderID']; 
                                        $bookingUniqueID          = $transData['orderUniqueID']; 
                                        $paymentFor               = $transData['paymentFor']; 
                                        $actualOrderID            = $transData['actualOrderID'];
                                        $actualOrderUniqueID      = $transData['actualOrderUniqueID'];

                                        $chefID                   = $transData['chefID']; 

                                        $chefSql                  = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID='$chefID' AND chefFlag=1");
                                        $chefRow                  = mysqli_fetch_array($chefSql);
                                        $chefFirstName            = $chefRow['chefFirstName'];

                                        $customerID               = $transData['customerID'];
                                        $customerSql              = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
                                        $customerRow              = mysqli_fetch_array($customerSql);
                                        $customerFirstName        = $customerRow['customerFirstName'];

                                        $bookingSql = $mysqli->query("SELECT * FROM booking_request WHERE reqFlag=1 AND reqUniqueID='$bookingUniqueID'");
                                        $bookingRow       = mysqli_fetch_array($bookingSql);
                                        $reqChefStatus    = $bookingRow['reqChefStatus'];
                                        $reqEventDates    = $bookingRow['reqEventDates'];
                                        $reqEventDatesArr = explode(",",$reqEventDates);
                                        $reqEventDatesImp = implode("<br>",$reqEventDatesArr);
                                        $eventFirstDate   = $reqEventDatesArr[0];

                                        $orderSql = $mysqli->query("SELECT * FROM booking_orders WHERE orderUniqueID='$actualOrderUniqueID'");
                                        $orderRow = mysqli_fetch_array($orderSql);
                                        $orderBookingStatus = $orderRow['bookingStatus'];


                                        $chefNotes                = $transData['chefNotes'];
                                        $chefAmount               = $transData['chefAmount'];
                                        $conveniencefeesAmount    = $transData['conveniencefeesAmount']; 
                                        $conveniencefeesPercent   = $transData['conveniencefeesPercent']; 
                                         $transactionAmountTaxTotal = $transData['transactionAmountTaxTotal'];

                                         $custCity = $transData['transactionCity'];
                                         $custPincode = $transData['transactionPincode'];

                                        $transactionAmountConvFee = $transData['transactionAmountConvFee']; 
                                        $transactionAmountChefFee = $transData['transactionAmountChefFee']; 

                                      if($payment_status == 'Success') { $statusColor1 = 'success';  } 
                                      if($payment_status == 'Pending') { $statusColor1 =  'warning'; } 

                                    $settlementSql    = $mysqli->query("SELECT * FROM settlement WHERE stripeTransactionID='$payment_id' AND chefID='$chefID' ORDER BY settlementID ASC");
                                    $settlementSqlCount = mysqli_num_rows($settlementSql); 
                                    $settlementAmount = $platformFee = 0.00; $platformFeeChef = $platformFeeCustomer = 0.00;
                                        $settlementAmountCustomer = $settlementAmountChef = 0.00; $settlementNotes = '';
                                        $settleToLabelChef = $settleToLabelCustomer = 0;
                                        $settlementNotesChef = $settlementNotesCust = array();
                                        
                                    if($settlementSqlCount > 0){ 
                                        
                                        while($settlementRow    = mysqli_fetch_array($settlementSql)) {
                                            $settlementTo     = $settlementRow['settlementTo'];
                                            $platformFee      = $settlementRow['platformFee'];
                                            $settlementAmount = $settlementRow['settlementAmount'];
                                            $settlementStatus = $settlementRow['settlementStatus'];
                                            $settlementDate   = $settlementRow['settlementDate'];
                                            $settlementNotes  = $settlementRow['settlementNotes'];
                                            if($settlementTo == 'Chef'){
                                                $platformFeeChef      += $platformFee;
                                                $settlementAmountChef += $settlementAmount;
                                                $settleToLabelChef   = 1;
                                                $settlementNotesChef[]  = $settlementNotes; 
                                            }
                                            if($settlementTo == 'Customer'){
                                                $platformFeeCustomer      += $platformFee; 
                                                $settlementAmountCustomer += $settlementAmount;
                                                $settleToLabelCustomer   = 1;
                                                $settlementNotesCust[]  = $settlementNotes; 
                                            }
                                        }
                                        $settlementNotesChef = array_filter($settlementNotesChef);
                                        $settlementNotesCust = array_filter($settlementNotesCust);
                                    }
                                    if($settlementSqlCount == 0){ 
                                        $settlementTo             = $settlementNotes      = $settlementDate = '';
                                        $settlementAmount         = $platformFee          = 0.00; 
                                        $platformFeeChef          = $platformFeeCustomer  = 0.00; 
                                        $settlementAmountChef     = $settlementAmountCustomer = 0.00; 
                                        $settlementStatus         = 'Not Paid';
                                        $settlementNotesChef = $settlementNotesCust = array();
                                    }

                                    $platform10Per = (15 / 100) * $transactionAmountChefFee;
                                    $chefAmt90Per = (85 / 100) * $transactionAmountChefFee;


                                  ?>

                                  <tr>
                                    <td style="font-size: small;"><?php echo $t; ?></td>
                                    <td> 
                                        <!-- Form with Modal -->
                                        <!--<button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#updatePaymentModal<?php echo $t; ?>">Update Payment</button>-->
                                        <a class="badge bg-label-primary bg-glow mb-3" href="#" data-bs-toggle="modal" data-bs-target="#updatePaymentModal<?php echo $t; ?>">Update Payment</a>
                                        <div class="modal-onboarding modal fade animate__animated" id="updatePaymentModal<?php echo $t; ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <form id="updatePaymentFrm" name="updatePaymentFrm" action="adm-process-payments.php" method="POST">
                                                    <input type="hidden" id="orderID" name="orderID" value="<?php echo $actualOrderID; ?>"/>
                                                    <input type="hidden" id="orderUniqueID" name="orderUniqueID" value="<?php echo $actualOrderUniqueID; ?>"/>
                                                    <input type="hidden" id="bookingID" name="bookingID" value="<?php echo $bookingID; ?>"/>
                                                    <input type="hidden" id="bookingUniqueID" name="bookingUniqueID" value="<?php echo $bookingUniqueID; ?>"/>
                                                    <input type="hidden" id="customerID" name="customerID" value="<?php echo $customerID; ?>"/>
                                                    <input type="hidden" id="chefID" name="chefID" value="<?php echo $chefID; ?>"/>
                                                    <input type="hidden" id="stripeTransactionID" name="stripeTransactionID" value="<?php echo $payment_id; ?>"/>
                                                     <input type="hidden" id="orderAmount" name="orderAmount" value="<?php echo $transactionAmountChefFee; ?>"/>
                                                    <div class="modal-content text-center">
                                                        <div class="modal-body p-0">
                                                            <div class="onboarding-content mb-0">
                                                                <h4 class="onboarding-title text-body mb-4">Update Settlement Details</h4>
                                                                <p><span>Booking ID : <?php echo $bookingUniqueID; ?> <br> Order Amount : $<?php echo $transactionAmountChefFee; ?></span></p>
                                                                <div class="row">
                                                                    <div class="col-sm-12">
                                                                        <div class="mb-3">
                                                                            <label for="settledTo" class="form-label">Settled To</label>
                                                                            <select id="settlementTo" name="settlementTo" class="form-select" required>
                                                                                <option value=""></option>
                                                                                <option value="Customer">Customer</option>
                                                                                <option value="Chef">Chef</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-6">
                                                                        <div class="mb-3">
                                                                            <label for="platformFee" class="form-label">Platform Fee (in $)</label>
                                                                            <input type="text" id="platformFee" name="platformFee" class="form-control" placeholder="Ex: $20.00" required value="<?php echo $platform10Per; ?>"/>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-6">
                                                                        <div class="mb-3">
                                                                            <label for="amountSettled" class="form-label">Amount Settled (in $)</label>
                                                                            <input type="text" id="settlementAmount" name="settlementAmount" class="form-control" placeholder="Ex: $180.00" required value="<?php echo $chefAmt90Per; ?>"/>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-6">
                                                                        <div class="mb-3">
                                                                            <label for="settledStatus" class="form-label">Settled Status</label>
                                                                           <select id="settlementStatus" name="settlementStatus" class="form-select" required>
                                                                                <option value=""></option>
                                                                                <option value="Paid">Paid</option>
                                                                                <option value="Partially Paid">Partially Paid</option>
                                                                                <option value="Not Paid">Not Paid</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-6">
                                                                        <div class="mb-3">
                                                                            <label for="dateSettled" class="form-label">Settled Date</label>
                                                                            <input type="date" id="settlementDate" name="settlementDate" class="form-control" placeholder="Ex: yyyy-mm-dd" required/>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-12">
                                                                        <div class="mb-3">
                                                                            <label for="adminComment" class="form-label">Payment Notes</label>
                                                                            <input type="text" id="settlementNotes" name="settlementNotes" class="form-control" placeholder="Ex: settlement note"/>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer border-0">
                                                            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary" id="upSubmit" name="upSubmit">Submit</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <!--/ Form with Modal -->
                                        
                                        <!-- Form with Table -->
                                       <?php  if($settlementSqlCount > 0){ ?>
                                        <a class="badge bg-label-warning bg-glow" href="#" data-bs-toggle="modal" data-bs-target="#paymentHistoryModal<?php echo $t; ?>">Payment History</a> <?php } ?>
                                        <div class="modal-onboarding modal fade animate__animated" id="paymentHistoryModal<?php echo $t; ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content text-center">
                                                    <div class="modal-body p-0">
                                                        <div class="onboarding-content mb-0">
                                                            <h4 class="onboarding-title text-body mb-4">View Payment History</h4>
                                                            <div class="table-responsive">
                                                                <table class="table">
                                                                    <thead>
                                                                        <tr>
                                                                            <th scope="col">Settled to</th>
                                                                            <th scope="col">Platform Fee</th>
                                                                            <th scope="col">Paid Amount</th>
                                                                            <th scope="col">Payment Status</th>
                                                                            <th scope="col">Settled Date</th>
                                                                            <th scope="col">Notes</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php $settlementHistorySql    = $mysqli->query("SELECT * FROM settlement WHERE stripeTransactionID='$payment_id' AND chefID='$chefID' ORDER BY settlementID ASC");
                                                                            $settlementHistorySqlCount = mysqli_num_rows($settlementHistorySql); 
                                                                            if($settlementHistorySqlCount > 0){ 
                                                                                while($settlementHistoryRow    = mysqli_fetch_array($settlementHistorySql)) {
                                                                                $settlementToH     = $settlementHistoryRow['settlementTo'];
                                                                                $platformFeeH      = $settlementHistoryRow['platformFee'];
                                                                                $settlementAmountH = $settlementHistoryRow['settlementAmount'];
                                                                                $settlementStatusH = $settlementHistoryRow['settlementStatus'];
                                                                                $settlementDateH   = $settlementHistoryRow['settlementDate'];
                                                                                $settlementNotesH  = $settlementHistoryRow['settlementNotes']; ?>
                                                                        <tr>
                                                                            <td><?php echo $settlementToH; ?> 
                                                                            <?php if($settlementToH == 'Chef') { echo $chefFirstName; } 
                                                                            if($settlementToH == 'Customer') { echo $customerFirstName; }  ?>
                                                                            </td>
                                                                            <td>$<?php echo $platformFeeH; ?></td>
                                                                            <td>$<?php echo $settlementAmountH; ?></td>
                                                                            <td><?php echo $settlementStatusH; ?></td>
                                                                            <td><?php echo $settlementDateH; ?></td>
                                                                            <td><?php echo $settlementNotesH; ?></td>
                                                                        </tr>
                                                                    <?php } } ?>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0">
                                                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!--/ Form with Table --> 
                                    </td>
                                    <td style="font-size: small;"> <a target="_blank" class="dropdown-item" href="adm-view-booking.php?brequid=<?php echo $bookingUniqueID; ?>"><?php echo $bookingUniqueID; ?></a></td>
                                    <td style="font-size: small;"><a target="_blank" class="dropdown-item" href="adm-order-details.php?oid=<?php echo $actualOrderID; ?>"><?php echo $actualOrderUniqueID; ?></a></td>
                                    <td style="font-size: small;"><?php if($settleToLabelChef == 1) { echo '<span class="badge bg-label-primary bg-glow">Settled to</span>'; } ?> <?php echo $chefFirstName; ?></td>
                                    <td style="font-size: small;"><?php if($settleToLabelCustomer == 1) { echo '<span class="badge bg-label-primary bg-glow">Settled to</span>'; } ?> <?php echo $customerFirstName; ?></td>

                                   <td style="font-size: small;"><?php if($custCity != '') { echo $custCity.' - '.$custPincode; } ?></td>

                                    <td style="font-size: small;"><?php echo $reqChefStatus; ?></td>
                                    <td style="font-size: small;"><?php echo $orderBookingStatus; ?></td>
                                    <td style="font-size: small;"><?php echo $reqEventDatesImp; ?></td> 
                                    <td style="font-size: small;">$<?php echo $transactionAmountChefFee; ?></td>
                                    <td style="font-size: small;">$<?php echo $paidAmount; ?> </td>
                                    <td style="font-size: small;">$<?php echo $transactionAmountConvFee; ?></td>
                                    <td style="font-size: small;">$<?php echo $transactionAmountTaxTotal; ?> </td>
                                    <td style="font-size: small;">$<?php echo $platformFeeChef; ?></td>
                                    <td style="font-size: small;">$<?php echo $settlementAmountChef; ?></td>

                                    <td style="font-size: small;">
                                    <?php if($settlementStatus == 'Paid') { ?> <span class="badge bg-label-primary me-1">Paid</span> <?php } ?>
                                    <?php if($settlementStatus == 'Partially Paid') { ?> <span class="badge bg-label-info me-1">Partially Paid</span> <?php } ?>
                                    <?php if($settlementStatus == 'Not Paid') { ?> <span class="badge bg-label-warning me-1">Not Paid</span> <?php } ?>
                                    </td>
                                    <td style="font-size: small;"><?php echo $settlementDate; ?></td>

                                    <td style="font-size: small;"><?php echo $payment_status; ?></td>
                                    <td style="font-size: small;"><?php echo $transactionID; ?></td>
                                    <td style="font-size: small;"><?php echo $transactionDate; ?></td>
                                    <td style="font-size: small;"><?php echo $transactionType; ?></td>

                                    <td style="font-size: small;"><?php  echo end($settlementNotesCust); ?> </td>
                                    <td style="font-size: small;"><?php  echo end($settlementNotesChef); ?></td>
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
