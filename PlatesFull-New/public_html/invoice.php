<?php

include('include-config.php');


if(isset($_GET['brequid'])) {
    $reqUniqueID = $_GET['brequid'];
    // $customerID  = $_SESSION['pf-customerDetails']['customerID'];
    $bookingSql  = $mysqli->query("SELECT * FROM booking_request WHERE reqFlag=1 AND reqUniqueID='$reqUniqueID'");
    $bookingCount = mysqli_num_rows($bookingSql);
    if($bookingCount == 0) {
         header("location: $pgl_myaccount/noedit"); exit;
    }
    if($bookingCount == 1) {
        $bookingRow           = mysqli_fetch_array($bookingSql);
        $reqID                = $bookingRow['reqID']; 
        $reqUniqueID          = $bookingRow['reqUniqueID'];

        $customerID           = $bookingRow['customerID'];
        $customerSql          = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
        $customerRow          = mysqli_fetch_array($customerSql);
        $customerUsername     = $customerRow['customerUsername'];
        $customerFirstName    = $customerRow['customerFirstName'];
        $customerLastName     = $customerRow['customerLastName'];

        $customerAddressline1 = trim($customerRow['customerAddressline1']);
        $customerAddressline2 = trim($customerRow['customerAddressline2']);

        if($customerAddressline2 == '') { $customerAddressline = $customerAddressline1; }
        if($customerAddressline2 != '') { $customerAddressline = $customerAddressline1.'<br>'.$customerAddressline2; }
        $customerCityName     = trim($customerRow['customerCityName']).' - ';
        $customerState        = trim($customerRow['customerState']);
        $stateSql             = $mysqli->query("SELECT * FROM sm_state WHERE stateID=$customerState");
        $stateRow             = mysqli_fetch_array($stateSql);
        $stateNameVal         = $stateRow['stateName'];

        $customerCountry      = $customerRow['customerCountry'];
        $countrySql           = $mysqli->query("SELECT * FROM sm_country WHERE countryID='$customerCountry' AND countryFlag=1");
        $countryRow           = mysqli_fetch_array($countrySql); 
        $countryName          = $countryRow['countryName'];

        $customerPincode         = $customerRow['customerPincode'];
        $pincodeSql1          = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$customerPincode'");
        $pincodeRow1          = mysqli_fetch_array($pincodeSql1); 
        $customerpincodeName1 = $pincodeRow1['postalcodeName'];

        $reqChefStatus          = $bookingRow['reqChefStatus'];
            if($reqChefStatus == 'Accepted') { 
            $paySql  = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND orderUniqueID LIKE '$reqUniqueID' AND actualOrderID=0");
            $payCount = mysqli_num_rows($paySql); 
             if($payCount == 0) { $linkStatus = 'Not Generated'; }  
             if($payCount == 1) { 
               $payRow                 = mysqli_fetch_array($paySql);
               $chefAmount             = number_format((float)$payRow['chefAmount'], 2, '.', '');
               $conveniencefeesPercent = $payRow['conveniencefeesPercent'];
               $conveniencefeesAmount  = $payRow['conveniencefeesAmount'];
               $paymentAmount          = number_format((float)$payRow['paymentAmount'], 2, '.', ''); 
               $chefNotes              = $payRow['chefNotes'];
               $transactionDate        =  date_create($payRow['transactionDate']);
               $transactionDate        = date_format($transactionDate, 'm/d/Y');

                $transactionAmountTaxPercent = number_format((float)$payRow['transactionAmountTaxPercent'], 2, '.', ''); 
                $transactionAmountTaxTotal = number_format((float)$payRow['transactionAmountTaxTotal'], 2, '.', ''); 

                 $paymentAmountPlusTax = $paymentAmount+$transactionAmountTaxTotal;
                $paymentAmountPlusTax = number_format((float)$paymentAmountPlusTax, 2, '.', '');

              } 
            }

             $reqEventType         = $bookingRow['reqEventType'];
             $reqEventMenuDetails  = $bookingRow['reqEventMenuDetails']; 

            $menuPreferenceArr = $setmenuArr = array(); $menuPreference = '';
            if($reqEventType == 'Cooking Class') { 
                $menuPreference = $reqEventMenuDetails; 
            }
            if($reqEventType == 'Individual Menu') { 
                $reqEventMenuDetailsArr = json_decode($reqEventMenuDetails, TRUE);
                $setmenuArr             = $reqEventMenuDetailsArr['setmenu'];
                foreach($setmenuArr as $setmenuArrVal){
                    $menuPreferenceArr[] = $setmenuArrVal['dishname'].' ('.$setmenuArrVal['qty'].')';
                    $idishIDArr[] = $setmenuArrVal['idishid'];
                }
                $menuPreference = implode(',<br>',$menuPreferenceArr);
            } 
            if($reqEventType == 'Party Menu') { 
                 $reqEventMenuDetailsArr = json_decode($reqEventMenuDetails, TRUE);
                 $menuPreference         = $reqEventMenuDetailsArr['menudetails'];
            }

            if($reqEventType != 'Cooking Class' && $reqEventType != 'Individual Menu' && $reqEventType != 'Party Menu') {
                $showDetails = $reqEventType;
            }
            if($reqEventType == 'Cooking Class' || $reqEventType == 'Individual Menu' || $reqEventType == 'Party Menu') {
                $showDetails = $menuPreference;
            }

            $splitMsg = '';
            if(isset($_GET['split']) && $_GET['split'] > 0){ // if split
                $splitID    = $_GET['split'];
                $splitSql   = $mysqli->query("SELECT * FROM split_payment WHERE splitFlag=1 AND splitID='$splitID'");
                $splitCount = mysqli_num_rows($splitSql); 
                if($splitCount == 0) { header("location: $pgl_myaccount/noedit"); exit;} 
                if($splitCount == 1) { 
                       $splitRow               = mysqli_fetch_array($splitSql);
                       $transactionDate        =  date_create($splitRow['paymentDate']);
                       $transactionDate        = date_format($transactionDate, 'm/d/Y');
                       $customerFirstName      = $splitRow['splitName'];
                       $customerLastName       = '';
                       $customerAddressline    = $splitRow['splitEmail'];
                       $customerCityName       = $customerpincodeName1 = $stateNameVal = $countryName = '';
                       $splitMsg               = 'Your share for the following';
                       $stripeID               = $splitRow['stripeID'];
                       $paySqlSplit  = $mysqli->query("SELECT * FROM stripe_transaction WHERE stripTransactionID='$stripeID'");
                       $paySplitRow            = mysqli_fetch_array($paySqlSplit);
                       $chefAmount             = number_format((float)$paySplitRow['chefAmount'], 2, '.', '');
                       $conveniencefeesPercent = $paySplitRow['conveniencefeesPercent'];
                       $conveniencefeesAmount  = $paySplitRow['conveniencefeesAmount'];
                       $paymentAmount          = number_format((float)$paySplitRow['paymentAmount'], 2, '.', ''); 
                       $chefNotes              = $paySplitRow['chefNotes'];
                       $transactionDate        =  date_create($paySplitRow['transactionDate']);
                       $transactionDate        = date_format($transactionDate, 'm/d/Y');
                       $transactionAmountTaxPercent = number_format((float)$paySplitRow['transactionAmountTaxPercent'], 2, '.', ''); 
                        $transactionAmountTaxTotal = number_format((float)$paySplitRow['transactionAmountTaxTotal'], 2, '.', '');

                $paymentAmountPlusTax = $paymentAmount+$transactionAmountTaxTotal;
                $paymentAmountPlusTax = number_format((float)$paymentAmountPlusTax, 2, '.', '');

                }
            } //split ends

    }

        if(isset($_GET['orderuid']) && isset($_GET['type']) && $_GET['type'] == 'order') {
            $orderuid = $_GET['orderuid']; $showDetails = '';
            $orderSql = $mysqli->query("SELECT * FROM booking_orders WHERE reqFlag=1 AND orderUniqueID='$orderuid'");
            $orderCount = mysqli_num_rows($orderSql);
            if($orderCount == 0) { header("location: $pgl_myaccount/noedit"); exit;}
               if($orderCount == 1) { 
                  $reqUniqueID = $orderuid;
                  $paySql1                = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND actualOrderUniqueID='$orderuid'");
                  $payRow1                = mysqli_fetch_array($paySql1);
                  $stripTransactionID1    = $payRow1['stripTransactionID'];
                  $chefAmount             = number_format((float)$payRow1['chefAmount'], 2, '.', '');
                  $conveniencefeesPercent = $payRow1['conveniencefeesPercent'];
                  $conveniencefeesAmount  = $payRow1['conveniencefeesAmount'];
                  $paymentAmount          = number_format((float)$payRow1['paymentAmount'], 2, '.', ''); 
                  $showDetails             = $payRow1['chefNotes'];
                  $transactionDate        =  date_create($payRow1['transactionDate']);
                  $transactionDate        = date_format($transactionDate, 'm/d/Y');
                  $transactionAmountTaxPercent = number_format((float)$payRow1['transactionAmountTaxPercent'], 2, '.', ''); 
                  $transactionAmountTaxTotal = number_format((float)$payRow1['transactionAmountTaxTotal'], 2, '.', '');

                   $paymentAmountPlusTax = $paymentAmount+$transactionAmountTaxTotal;
                  $paymentAmountPlusTax = number_format((float)$paymentAmountPlusTax, 2, '.', '');
                }

        }
}

    require 'assets/dompdf/vendor/autoload.php';
    use Dompdf\Dompdf;

    $html1 = $html2 = $html3 = '';
    
    $html1 = '<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invoice '.$reqUniqueID.' - Platesfull</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        @media (max-width: 600px) {

            .header,
            .billing-row {
                flex-direction: column !important;
                align-items: flex-start !important;
            }

            .header-left,
            .header-right,
            .bill-to,
            .invoice-info {
                width: 100% !important;
                text-align: left !important;
            }

            .table th,
            .table td {
                font-size: 14px !important;
            }
        }

        .container {
            width: 100%;
            max-width: 1140px;
            margin: auto;
        }
    </style>
</head>

<body style="font-family: Arial, sans-serif; margin: 20px; color: #000;">
    <div class="container">
        <div class="header" style="display: flex; justify-content: space-between; flex-wrap: wrap; margin-top: 30px;">
            <div class="header-left" style="min-width: 200px;">
                <h2 style="margin: 0; font-weight: 700;">Platesfull</h2>
                <p style="margin: 5px 0;">5900 Balcones Drive # 21119</p>
                <p style="margin: 5px 0;">Austin Leander, Tx 78641 USA</p>
            </div>
            <div class="header-right" style="text-align: right; min-width: 200px;">
                <img src="https://www.platesfull.com/assets/img/logo/logo-rounded.png" alt="Platesfull Logo"
                    style="height: 80px; max-width: 100%;">
            </div>
        </div>

        <!-- Bill To and Invoice Info Side by Side -->
        <div class="billing-row"
            style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 30px; flex-wrap: wrap;">
            <div class="bill-to" style="min-width: 200px;">
                <h4 style="margin-bottom: 5px;">Bill To</h4>
                <p style="margin: 2px 0;">'.$customerFirstName.' '.$customerLastName.'</p>
                <p style="margin: 2px 0;">'.$customerAddressline.'</p>
                <p style="margin: 2px 0;">'.$customerCityName.' '.$customerpincodeName1.'</p>
                <p style="margin: 2px 0;">'.$stateNameVal.'</p>
                <p style="margin: 2px 0;">'.$countryName.'</p> 
            </div>
            <div class="invoice-info" style="text-align: right; min-width: 200px;">
                <p style="margin: 5px 0;"><strong>Invoice #:</strong> '.$reqUniqueID.'</p>
                <p style="margin: 5px 0;"><strong>Invoice Date:</strong> '.$transactionDate.'</p>
            </div>
        </div>

        <!-- Table -->
        <table class="table" style="width: 100%; margin-top: 30px; border-collapse: collapse;">
            <tr style="background-color: #f0f0f0;">
                <th style="text-align: left; padding: 10px; border: 1px solid #9d9d9d;">DESCRIPTION</th>
                <th style="text-align: right; padding: 10px; border: 1px solid #9d9d9d;">AMOUNT</th>
            </tr>
            <tr>
                <td style="padding: 10px; border: 1px solid #9d9d9d;">
                    '.$splitMsg.' '.$showDetails.'
                </td>
                <td style="padding: 10px; text-align: right; border: 1px solid #9d9d9d;">$'.$chefAmount.'</td>
            </tr>
            <tr>
                <td style="padding: 10px; text-align: right; border: 1px solid #9d9d9d;">
                    Convenience Fees ('.$conveniencefeesPercent.'%)
                </td>
                <td style="padding: 10px; text-align: right; border: 1px solid #9d9d9d;"> $'.$conveniencefeesAmount.'</td>
            </tr>';

                $html2 = '<tr>
                <td style="padding: 10px; text-align: right; border: 1px solid #9d9d9d;">
                    Tax Amount ('.$transactionAmountTaxPercent.'%)
                </td>
                <td style="padding: 10px; text-align: right; border: 1px solid #9d9d9d;"> $'.$transactionAmountTaxTotal.'</td>
            </tr>';

                $html3 = '<tr style="background-color: #f0f0f0;">
                <td style="padding: 10px; font-weight: bold; text-align: right; border: 1px solid #9d9d9d;">TOTAL</td>
                <td style="padding: 10px; font-weight: bold; text-align: right; border: 1px solid #9d9d9d;">$'.$paymentAmountPlusTax.'</td>
            </tr>
        </table>

        <p class="footer" style="text-align: right; font-size: 12px; margin-top: 40px;"></p>
    </div>
    <!-- Header Section -->
</body>

</html>';

$html = $html1;

if ($transactionAmountTaxPercent > 0 && $transactionAmountTaxTotal > 0) {
    $html .= $html2;
}

$html .= $html3;

    $dompdf = new Dompdf(array('enable_remote' => true));
    
    $dompdf->loadHtml($html);
    
    $dompdf->setPaper(array(0.0, 0.0, 1000.00, 1000.00), 'landscape');
    
    $dompdf->render();

    // (Display PDF in browser set Attachment->false) (to download  set Attachment->true or just $dompdf->stream();)
    $dompdf->stream($reqUniqueID, array("Attachment" => true));

?>