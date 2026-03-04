<?php

include('../include-config.php');

$payment_id = $statusMsg = ''; 
$status = 'error'; 
 
// Check whether stripe checkout session is not empty 
if(!empty($_GET['checkout_session_id'])){ //1

    $checkout_session_id = $_GET['checkout_session_id'];

    // Fetch transaction data from the database if already exists 
    $paySql1  = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND rawRequest LIKE '$checkout_session_id'");
    $payCount1 = mysqli_num_rows($paySql1); 
    if($payCount1 > 0){ 
        // Transaction details 
        $transData      = mysqli_fetch_array($paySql1); 
        $payment_id     = $transData['stripTransactionID']; 
        $transactionID  = $transData['transactionRefID'];  
        $paidAmount     = $transData['transactionAmount']; 
        $paidCurrency   = $transData['transactionCurrency']; 
        $payment_status = $transData['transactionPaymentStatus']; 
        $lastOrderID  = $transData['orderID']; 
        $productID = $transData['uniqueCode']; 
         
         
         if($payment_status == 'succeeded') { $status = 'success'; $statusMsg = 'Your Payment has been Successful!'; }
         if($payment_status != 'succeeded') { $status = 'failed'; $statusMsg = "Transaction has been failed!"; }
    } else{ 
     // Include the Stripe PHP library 
      require_once 'vendor/stripe/stripe-php/init.php'; 
         
        // Set API key 
        //$stripe = new \Stripe\StripeClient('sk_test_51PwB5wHDvGFbwklYuSVCQy7ChMZffARQkVdr0Fugawi5E8SgaFo1wk456qTJQr8p6ihpj7FPEqewJmVCMVU9dYrs00HnpP2HgQ'); 
       
         $stripe = new \Stripe\StripeClient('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');
         
        // Fetch the Checkout Session to display the JSON result on the success page 
        try { 
            $checkout_session = $stripe->checkout->sessions->retrieve($checkout_session_id); 
              // echo "<pre>"; print_r($checkout_session); exit;
        } catch(Exception $e) {  
            $api_error = $e->getMessage();  
        } 
         
        if(empty($api_error) && $checkout_session){ //2
            // Get customer details 
            $customer_details = $checkout_session->customer_details; 
 
            // Retrieve the details of a PaymentIntent 
            try { 
                $paymentIntent = $stripe->paymentIntents->retrieve($checkout_session->payment_intent); 
            } catch (\Stripe\Exception\ApiErrorException $e) { 
                $api_error = $e->getMessage(); 
            } 
             
            if(empty($api_error) && $paymentIntent){  //3
                // Check whether the payment was successful 
                if(!empty($paymentIntent) && $paymentIntent->status == 'succeeded'){  //4
                    // Transaction details  

                    // print_r($paymentIntent);
                      $transactionID       = $paymentIntent->id;
                     $productID           = $checkout_session->metadata->payment_unique_code; 
                     // $paidAmount       = $paymentIntent->amount; 

                     $amount_subtotal     = $checkout_session->amount_subtotal;
                     $transactionSubtotal = ($amount_subtotal/100); 

                     $amount_total        = $checkout_session->amount_total; 
                     $amount_total        = ($amount_total/100);  

                     $amount_discount     = $checkout_session->total_details->amount_discount;
                     $transactionDiscount = ($amount_discount/100); 

                     $paidAmount          = $amount_total; //($paidAmount/100); 
                    
                     $paidDate            = $paymentIntent->created;
                     $paidDate            = date("Y-m-d H:i:s", $paidDate); //date('Y-m-d', strtotime($paidDate));

                    $paidCurrency        = $paymentIntent->currency; 
                     
                     $payment_status      = $paymentIntent->status;  
                     
                    // Customer info 
                    $customer_name = $customer_email = ''; 
                    if(!empty($customer_details)){ //5
                        $customer_name = !empty($customer_details->name)?$customer_details->name:''; 
                        $customer_email = !empty($customer_details->email)?$customer_details->email:''; 
                   // } 
                    $status = 'Success'; 
                    $statusMsg = 'Your Payment has been Successful!'; 
                     
                    // Check if any transaction data is exists already with the same TXN ID 
                    // Insert transaction data into the database 
                        $paySql                 = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND uniqueCode='$productID'");
                        $payRow                 = mysqli_fetch_array($paySql);
                        $stripTransactionID     = $payRow['stripTransactionID'];
                        $orderUniqueID          = $payRow['orderUniqueID'];
                        $paymentAmount          = $payRow['paymentAmount'];
                        $conveniencefeesPercent = $payRow['conveniencefeesPercent'];
                        $paymentFor             = $payRow['paymentFor'];

                        $chefID            = $payRow['chefID'];
                        $chefSql           = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
                        $chefRow           = mysqli_fetch_array($chefSql);
                        $chefUsername      = $chefRow['chefUsername'];
                        $chefFirstName     = $chefRow['chefFirstName'];

                        $customerID        = $payRow['customerID']; 
                        $customerSql       = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
                        $customerRow       = mysqli_fetch_array($customerSql);
                        $customerUsername  = $customerRow['customerUsername'];
                        $customerFullName = $customerRow['customerFirstName'].' '.$customerRow['customerLastName'];
                        $customerLastName  = $customerRow['customerLastName'];

                      $bookingSql   = $mysqli->query("SELECT * FROM booking_request WHERE reqFlag=1 AND reqUniqueID LIKE '$orderUniqueID'");
                      $bookingRow   = mysqli_fetch_array($bookingSql);
                      $reqID        = $bookingRow['reqID']; 
                      $reqEventType = $bookingRow['reqEventType'];

                       $paidAmountStripe = $transactionSubtotal/(100+$conveniencefeesPercent); 
                       //$paidAmountStripe = $paidAmount/(100+$conveniencefeesPercent);
                       $transactionAmountChefFee = $paidAmountStripe*100;
                       $transactionAmountConvFee = $paidAmountStripe*$conveniencefeesPercent;

                     if($paymentFor == 'booking') {

                        if($reqEventType != 'Individual Menu') { 

                            $insertBooking = mysqli_query($mysqli, "INSERT INTO booking_orders (reqID, reqUniqueID, customerID, chefID, reqEventType, reqEventMenuID, reqEventMenuDetails, reqEventExperience, reqEventLocation,  reqEventAddressline1, reqEventAddressline2, reqEventCityID, reqEventCityName, reqEventState , reqEventDates, reqEventTime, reqEventHours, reqEventDays, reqEventGuest, reqEventPerPersonCost, reqEventHourlyCharge, reqEventEstActual, reqEventEstFrom, reqEventEstTo, reqEventActualDuration, reqEventDurationFrom, reqEventDurationTo, reqDietaryRequirement, reqBurners, reqKitchenVessels, reqCustomerNote, reqChefStatus, reqOtherDetails, reqCreatedDate, reqModifiedDate, reqStatus, reqFlag) SELECT reqID, reqUniqueID, customerID, chefID, reqEventType, reqEventMenuID, reqEventMenuDetails, reqEventExperience, reqEventLocation,  reqEventAddressline1, reqEventAddressline2, reqEventCityID, reqEventCityName, reqEventState , reqEventDates, reqEventTime, reqEventHours, reqEventDays, reqEventGuest, reqEventPerPersonCost, reqEventHourlyCharge, reqEventEstActual, reqEventEstFrom, reqEventEstTo, reqEventActualDuration, reqEventDurationFrom, reqEventDurationTo, reqDietaryRequirement, reqBurners, reqKitchenVessels, reqCustomerNote, reqChefStatus, reqOtherDetails, reqCreatedDate, reqModifiedDate, reqStatus, reqFlag FROM booking_request WHERE reqUniqueID LIKE '$orderUniqueID'");

                            $lastOrderID = $mysqli->insert_id;

                             $orderUniqueCode = substr(str_shuffle('0123456789'),1,6); //substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,10);
                             $orderUniqueCode = 'OD'.$customerID.$chefID.$orderUniqueCode; //strtoupper($reqUniqueID);

                            $orderUpdateSql   = $mysqli->query("UPDATE booking_orders SET orderUniqueID='$orderUniqueCode', paymentAmount='$paymentAmount', paidAmount='$transactionAmountChefFee', paymentStatus='$status', stripTransactionID='$stripTransactionID', bookingStatus='Pending', bookingStatusDetails='' WHERE orderID='$lastOrderID'");
                        }

                        if($reqEventType == 'Individual Menu') { 

                             $reqEventDates   = $bookingRow['reqEventDates'];
                             $reqEventTimeArr = json_decode($bookingRow['reqEventTime'], TRUE);

                            foreach($reqEventTimeArr as $reqEventTimeK=>$reqEventTimeV){
                                $timeExp = explode(",", $reqEventTimeV);
                                $reqEventTimeShowArr = array();
                                foreach($timeExp as $timeExpVal) {
                                    $insertBooking = mysqli_query($mysqli, "INSERT INTO booking_orders (reqID, reqUniqueID, customerID, chefID, reqEventType, reqEventMenuID, reqEventMenuDetails, reqEventExperience, reqEventLocation,  reqEventAddressline1, reqEventAddressline2, reqEventCityID, reqEventCityName, reqEventState , reqEventDates, reqEventTime, reqEventHours, reqEventDays, reqEventGuest, reqEventPerPersonCost, reqEventHourlyCharge, reqEventEstActual, reqEventEstFrom, reqEventEstTo, reqEventActualDuration, reqEventDurationFrom, reqEventDurationTo, reqDietaryRequirement, reqBurners, reqKitchenVessels, reqCustomerNote, reqChefStatus, reqOtherDetails, reqCreatedDate, reqModifiedDate, reqStatus, reqFlag) SELECT reqID, reqUniqueID, customerID, chefID, reqEventType, reqEventMenuID, reqEventMenuDetails, reqEventExperience, reqEventLocation,  reqEventAddressline1, reqEventAddressline2, reqEventCityID, reqEventCityName, reqEventState , '$reqEventTimeK', '$timeExpVal', reqEventHours, reqEventDays, reqEventGuest, reqEventPerPersonCost, reqEventHourlyCharge, reqEventEstActual, reqEventEstFrom, reqEventEstTo, reqEventActualDuration, reqEventDurationFrom, reqEventDurationTo, reqDietaryRequirement, reqBurners, reqKitchenVessels, reqCustomerNote, reqChefStatus, reqOtherDetails, reqCreatedDate, reqModifiedDate, reqStatus, reqFlag FROM booking_request WHERE reqUniqueID LIKE '$orderUniqueID'");

                                    $lastOrderID = $mysqli->insert_id;

                                     $orderUniqueCode = substr(str_shuffle('0123456789'),1,6); //substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,10);
                                    $orderUniqueCode = 'OD'.$customerID.$chefID.$orderUniqueCode; //strtoupper($reqUniqueID);

                                    $orderUpdateSql   = $mysqli->query("UPDATE booking_orders SET orderUniqueID='$orderUniqueCode', paymentAmount='$paymentAmount', paidAmount='$transactionAmountChefFee', paymentStatus='$status', stripTransactionID='$stripTransactionID', bookingStatus='Pending', bookingStatusDetails='' WHERE orderID='$lastOrderID'");
                                } 
                                
                                } //for booking only

                                if($paymentFor == 'order') {
                                     // $actualOrderID   = $payRow['actualOrderID'];
                                     // $orderUpdateSql   = $mysqli->query("UPDATE booking_orders SET  paymentAmount='$paymentAmount', paidAmount='$paidAmount', paymentStatus='$status', stripTransactionID='$stripTransactionID', bookingStatus='Paid', bookingStatusDetails='' WHERE orderID='$actualOrderID'"); //all field details from booking payment can't rewrite

                                }//for order only

                            }

                            
                        }

                        $transactionRefID         = $transactionID;
                        $transactionDate          = $paidDate;
                        $stripeCustomerID         = '';
                        $transactionType          = $checkout_session->payment_method_types[0];
                        $transactionLast4Digit    = '';
                        $transactionAmount        = $paidAmount;
                        $transactionCurrency      = $paidCurrency;
                        $transactionPaymentStatus = $status; //$payment_status;
                        $rawRequest               = $checkout_session_id;
                        $rawResponse              = json_encode($checkout_session, TRUE);
                        $rawResponseIntent        = json_encode($paymentIntent, TRUE);
                        $rawResponseCharge        = json_encode($checkout_session, TRUE);

                       
                        
                        $stripeUpdateSql   = $mysqli->query("UPDATE stripe_transaction SET transactionRefID='$transactionRefID', transactionDate='$transactionDate',  stripeCustomerID='$stripeCustomerID', transactionType='$transactionType', transactionLast4Digit='$transactionLast4Digit', transactionSubtotal='$transactionSubtotal', transactionDiscount='$transactionDiscount', transactionAmount='$transactionAmount', transactionAmountConvFee='$transactionAmountConvFee', transactionAmountChefFee='$transactionAmountChefFee', transactionCurrency='$transactionCurrency', transactionPaymentStatus='$transactionPaymentStatus', rawRequest='$rawRequest',rawResponse='$rawResponse',rawResponseIntent='$rawResponseIntent', rawResponseCharge='$rawResponseCharge' WHERE stripTransactionID=$stripTransactionID");

                        if($stripeUpdateSql){ //if($insert){ 
                            $payment_id = $stripTransactionID; //$stmt->stid; 

                            include('../mc-payment-received-successfully.php');
                            include('../mc-payment-received-successfully-chef.php');

                        } 
                    // } 
                     
                } else{ 
                    $statusMsg = "Transaction has been failed!"; 
                } 
            
            } else{ 
                $statusMsg = "Unable to fetch the transaction details! $api_error";  
            } 
        }

        else{ 
            $statusMsg = "Invalid Transaction! $api_error";  
        } 
    }
  }
}
else{ 
    $statusMsg = "Invalid Request!"; 
} 
header('location: '.$pgl_booking_success.'?csid='.$checkout_session_id); exit;
    //  exit;
?>
<!DOCTYPE html>  
<html>
<head>
  <title>Thanks for your order!</title>
  <!-- <link rel="stylesheet" href="style.css"> -->
</head>
<body>
  <section>

    <?php if(!empty($payment_id)){ ?>
    <h1 class="<?php echo $status; ?>"><?php echo $statusMsg; ?></h1>
  
    <h4>Payment Information</h4>
    <p><b>Reference Number:</b> <?php echo $payment_id; ?></p>
    <p><b>Transaction ID:</b> <?php echo $transactionID; ?></p>
    <p><b>Paid Amount:</b> <?php echo $paidAmount.' '.$paidCurrency; ?></p>
    <p><b>Payment Status:</b> <?php echo $payment_status; ?></p>
    <p><b>Booking Unique Code:</b> <?php echo $productID; ?></p>
    <!-- <p><b>Order ID:</b> <?php echo $lastOrderID; ?></p>  -->
<?php }else{ ?>
    <h1 class="error">Your Payment been failed!</h1>
    <p class="error"><?php echo $statusMsg; ?></p>
<?php } ?>

    <p>
      We appreciate your business! If you have any questions, please email
      <a href="webmaster@platesfull.com">webmaster@platesfull.com</a>.
    </p>
  </section>
</body> 
</html> 