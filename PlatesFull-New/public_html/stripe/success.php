<?php

include('../include-config.php');

//echo "<pre>"; print_r($_GET); //exit; 
$payment_id = $statusMsg = ''; $status = 'error'; 

require_once('../mailchimp/vendor/autoload.php');
include('../mc-payment-received-successfully-chef.php');
 
// Check whether stripe checkout session is not empty 
if(!empty($_GET['checkout_session_id'])){ //1

    $checkout_session_id = $_GET['checkout_session_id'];

    // Fetch transaction data from the database if already exists 
    $paySql1 = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND rawRequest='$checkout_session_id'");
    $payCount1 = mysqli_num_rows($paySql1); 
    if($payCount1 > 0){ 
        $transData      = mysqli_fetch_array($paySql1); 
        $payment_id     = $transData['stripTransactionID']; 
        $transactionID  = $transData['transactionRefID'];  
        $paidAmount     = $transData['transactionAmount']; 
        $paidCurrency   = $transData['transactionCurrency']; 
        $payment_status = $transData['transactionPaymentStatus']; 
        $lastOrderID    = $transData['orderID']; 
        $productID      = $transData['uniqueCode']; 
         
        if($payment_status == 'succeeded') { $status = 'success'; $statusMsg = 'Your Payment has been Successful!'; }
        if($payment_status != 'succeeded') { $status = 'failed'; $statusMsg = "Transaction has been failed!"; }
    } 
    else{ 
        // Include the Stripe PHP library 
        require_once 'vendor/stripe/stripe-php/init.php'; 
         
        // Set API key 
        $stripe = new \Stripe\StripeClient('sk_test_51PwB5wHDvGFbwklYuSVCQy7ChMZffARQkVdr0Fugawi5E8SgaFo1wk456qTJQr8p6ihpj7FPEqewJmVCMVU9dYrs00HnpP2HgQ'); 
       
       
         
        // Fetch the Checkout Session to display the JSON result on the success page 
        try { 
            $checkout_session = $stripe->checkout->sessions->retrieve($checkout_session_id); 
           
 // print_r($checkout_session); 
 // exit;


        } 
        catch(Exception $e) {  
            $api_error = $e->getMessage();  
        } 
         
        if(empty($api_error) && $checkout_session){ 

            $customer_details = $checkout_session->customer_details;   // Get customer details 
            try {  // Retrieve the details of a PaymentIntent 
                $paymentIntent = $stripe->paymentIntents->retrieve($checkout_session->payment_intent); 
            } catch (\Stripe\Exception\ApiErrorException $e) { 
                $api_error = $e->getMessage(); 
            } 
             
            if(empty($api_error) && $paymentIntent){  
                // Check whether the payment was successful 
            if(!empty($paymentIntent) && $paymentIntent->status == 'succeeded'){
                 // Transaction details  // print_r($paymentIntent);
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
                if(!empty($customer_details)){ 
                    $customer_name  = !empty($customer_details->name)?$customer_details->name:''; 
                    $customer_email = !empty($customer_details->email)?$customer_details->email:''; 
                    $status         = 'Success'; 
                    $statusMsg      = 'Your Payment has been Successful!'; 

                    // Check if any transaction data is exists already with the same TXN ID 
                    // Insert transaction data into the database 

                    $paySql = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND uniqueCode='$productID'");
                    $payRow                 = mysqli_fetch_array($paySql);
                    $stripTransactionID     = $payRow['stripTransactionID'];
                    $orderUniqueID          = $payRow['orderUniqueID'];
                    $paymentAmount          = $payRow['paymentAmount'];
                    $conveniencefeesPercent = $payRow['conveniencefeesPercent'];
                    $chefAmount             = $payRow['chefAmount'];
                    $paymentFor             = $payRow['paymentFor'];

                    $splitSqlCust = $mysqli->query("SELECT * FROM split_payment WHERE splitFlag=1 AND bookingUniqueID='$orderUniqueID'");
                    $splitSqlCustCount = mysqli_num_rows($splitSqlCust); 

                    $chefID                   = $payRow['chefID'];
                    $chefSql                  = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
                    $chefRow                  = mysqli_fetch_array($chefSql);
                    $chefUsername             = $chefRow['chefUsername'];
                    $chefFirstName            = $chefRow['chefFirstName'];

                    $customerID               = $payRow['customerID']; 
                    $customerSql              = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
                    $customerRow              = mysqli_fetch_array($customerSql);
                    $customerUsername         = $customerRow['customerUsername'];
                    $customerFullName         = $customerRow['customerFirstName'].' '.$customerRow['customerLastName'];
                    $customerLastName         = $customerRow['customerLastName'];
                    $customerUsernameOriginal = $customerRow['customerUsername'];
                    $customerFullNameOriginal = $customerRow['customerFirstName'].' '.$customerRow['customerLastName'];
                    $customerPhone     = $customerRow['customerPhone'];

                    $bookingSql  = $mysqli->query("SELECT * FROM booking_request WHERE reqFlag=1 AND reqUniqueID LIKE '$orderUniqueID'");
                    $bookingRow   = mysqli_fetch_array($bookingSql);
                    $reqID        = $bookingRow['reqID']; 
                    $reqEventType = $bookingRow['reqEventType'];

                    $transactionAmountChefFeeStripe = $chefAmount;
                    $paidAmountStripe               = $transactionSubtotal/(100+$conveniencefeesPercent); 
                    //$paidAmountStripe             = $paidAmount/(100+$conveniencefeesPercent);
                    $transactionAmountChefFeeOrder  = $paidAmountStripe*100;
                    $transactionAmountConvFee       = $paidAmountStripe*$conveniencefeesPercent;

                     if($splitSqlCustCount > 0 && $paymentFor == 'booking') {
                        $splitSqlUpdate = $mysqli->query("UPDATE split_payment SET splitPaymentStatus='$status', paymentDate='$paidDate', stripeTransactionID='$transactionID' WHERE stripeID='$stripTransactionID' AND bookingUniqueID='$orderUniqueID'");
                        $splitSqlCust1                  = $mysqli->query("SELECT * FROM split_payment WHERE splitFlag=1 AND bookingUniqueID='$orderUniqueID' AND stripeID='$stripTransactionID'");
                        $splitRowCust                   = mysqli_fetch_array($splitSqlCust1);
                        $transactionAmountChefFeeOrder  = $splitRowCust['bookingChefAmount'];
                        $transactionAmountChefFeeStripe = $splitRowCust['splitAmount'];
                        $convenienceFeeAmountAllSplit   = ($transactionAmountChefFeeStripe * $conveniencefeesPercent) / 100;
                        // $paymentAmount               = $transactionAmountChefFeeStripe + $convenienceFeeAmountAllSplit;
                        $paymentAmount1                 = ($transactionAmountChefFeeOrder* $conveniencefeesPercent) / 100;
                        $paymentAmount                  = $transactionAmountChefFeeOrder+$paymentAmount1;
                        $splitSqlMail                   = $mysqli->query("SELECT * FROM split_payment WHERE stripeID='$stripTransactionID' AND bookingUniqueID='$orderUniqueID'");
                        $splitRowMail                   = mysqli_fetch_array($splitSqlMail);
                        $customerUsername               = $splitRowMail['splitEmail'];
                        $customerFullName               = $splitRowMail['splitName'];
                    }
                    
                    if($paymentFor == 'booking') {
                        $allPaid = true;
                        $paySqlSplitCheck  = $mysqli->query("SELECT * FROM split_payment WHERE splitFlag=1 AND bookingUniqueID='$orderUniqueID'");
                        while($paySplitCheckRow = mysqli_fetch_array($paySqlSplitCheck)) {
                            if($paySplitCheckRow['splitPaymentStatus'] !== 'Success') {
                                $allPaid = false; break;
                            }
                        }
                        $transactionPaymentStatusCheck = $allPaid ? 'Paid' : 'Pending';
                        
                        if($transactionPaymentStatusCheck == 'Paid') { //if all split paid then create order
                            // require_once('../mailchimp/vendor/autoload.php');
                            // include('../mc-payment-received-successfully-chef.php');
                            
                             // echo $orderUniqueID;
                              
                            if($reqEventType != 'Individual Menu') { 

                                $insertBooking = mysqli_query($mysqli, "INSERT INTO booking_orders (orderUniqueID, paymentAmount, paidAmount, paymentStatus, stripTransactionID, bookingStatus, bookingStatusDetails, preEventDetails, postEventDetails, reqMailSent, reqID, reqUniqueID, customerID, chefID, reqEventType, reqEventMenuID, reqEventMenuDetails, reqEventExperience, reqEventLocation,  reqEventAddressline1, reqEventAddressline2, reqEventCityID, reqEventCityName, reqEventState , reqEventDates, reqEventTime, reqEventHours, reqEventDays, reqEventGuest, reqEventPerPersonCost, reqEventHourlyCharge, reqEventEstActual, reqEventEstFrom, reqEventEstTo, reqEventActualDuration, reqEventDurationFrom, reqEventDurationTo, reqDietaryRequirement, reqBurners, reqKitchenVessels, reqCustomerNote, reqChefStatus, reqOtherDetails, reqCreatedDate, reqModifiedDate, reqStatus, reqFlag) SELECT '', '0', '0', '', '0', '', '', '', '', '0', reqID, reqUniqueID, customerID, chefID, reqEventType, reqEventMenuID, reqEventMenuDetails, reqEventExperience, reqEventLocation,  reqEventAddressline1, reqEventAddressline2, reqEventCityID, reqEventCityName, reqEventState , reqEventDates, reqEventTime, reqEventHours, reqEventDays, reqEventGuest, reqEventPerPersonCost, reqEventHourlyCharge, reqEventEstActual, reqEventEstFrom, reqEventEstTo, reqEventActualDuration, reqEventDurationFrom, reqEventDurationTo, reqDietaryRequirement, reqBurners, reqKitchenVessels, reqCustomerNote, reqChefStatus, reqOtherDetails, reqCreatedDate, reqModifiedDate, reqStatus, reqFlag FROM booking_request WHERE reqUniqueID='$orderUniqueID'");

                                $lastOrderID     = $mysqli->insert_id;
                                $orderUniqueCode = substr(str_shuffle('0123456789'),1,6); 
                                $orderUniqueCode = 'OD'.$customerID.$chefID.$orderUniqueCode; 

                                $orderUpdateSql   = $mysqli->query("UPDATE booking_orders SET orderUniqueID='$orderUniqueCode', paymentAmount='$paymentAmount', paidAmount='$transactionAmountChefFeeOrder', paymentStatus='$status', stripTransactionID='$stripTransactionID', bookingStatus='Pending', bookingStatusDetails='', reqMailSent='0' WHERE orderID='$lastOrderID'");
                                //include('../mc-payment-received-successfully-chef.php');
                                 runchef($chefFirstName,$orderUniqueID,$chefUsername,$customerPhone,$customerFullName);
                            } //ends if != indivi dish

                            if($reqEventType == 'Individual Menu') { 

                                $reqEventDates   = $bookingRow['reqEventDates'];
                                $reqEventTimeArr = json_decode($bookingRow['reqEventTime'], TRUE);

                                foreach($reqEventTimeArr as $reqEventTimeK=>$reqEventTimeV){
                                    $timeExp = explode(",", $reqEventTimeV);
                                    $reqEventTimeShowArr = array();
                                    foreach($timeExp as $timeExpVal) {
                                        $insertBooking = mysqli_query($mysqli, "INSERT INTO booking_orders (orderUniqueID, paymentAmount, paidAmount, paymentStatus, stripTransactionID, bookingStatus, bookingStatusDetails, preEventDetails, postEventDetails, reqMailSent, reqID, reqUniqueID, customerID, chefID, reqEventType, reqEventMenuID, reqEventMenuDetails, reqEventExperience, reqEventLocation,  reqEventAddressline1, reqEventAddressline2, reqEventCityID, reqEventCityName, reqEventState , reqEventDates, reqEventTime, reqEventHours, reqEventDays, reqEventGuest, reqEventPerPersonCost, reqEventHourlyCharge, reqEventEstActual, reqEventEstFrom, reqEventEstTo, reqEventActualDuration, reqEventDurationFrom, reqEventDurationTo, reqDietaryRequirement, reqBurners, reqKitchenVessels, reqCustomerNote, reqChefStatus, reqOtherDetails, reqCreatedDate, reqModifiedDate, reqStatus, reqFlag) SELECT '', '0', '0', '', '0', '', '', '', '', '0', reqID, reqUniqueID, customerID, chefID, reqEventType, reqEventMenuID, reqEventMenuDetails, reqEventExperience, reqEventLocation,  reqEventAddressline1, reqEventAddressline2, reqEventCityID, reqEventCityName, reqEventState , '$reqEventTimeK', '$timeExpVal', reqEventHours, reqEventDays, reqEventGuest, reqEventPerPersonCost, reqEventHourlyCharge, reqEventEstActual, reqEventEstFrom, reqEventEstTo, reqEventActualDuration, reqEventDurationFrom, reqEventDurationTo, reqDietaryRequirement, reqBurners, reqKitchenVessels, reqCustomerNote, reqChefStatus, reqOtherDetails, reqCreatedDate, reqModifiedDate, reqStatus, reqFlag FROM booking_request WHERE reqUniqueID LIKE '$orderUniqueID'");

                                        $lastOrderID     = $mysqli->insert_id;
                                        $orderUniqueCode = substr(str_shuffle('0123456789'),1,6); 
                                        $orderUniqueCode = 'OD'.$customerID.$chefID.$orderUniqueCode; 

                                        $orderUpdateSql   = $mysqli->query("UPDATE booking_orders SET orderUniqueID='$orderUniqueCode', paymentAmount='$paymentAmount', paidAmount='$transactionAmountChefFeeOrder', paymentStatus='$status', stripTransactionID='$stripTransactionID', bookingStatus='Pending', bookingStatusDetails='', reqMailSent='0' WHERE orderID='$lastOrderID'");   
                                        // include('../mc-payment-received-successfully-chef.php');
                                        // runchef($chefFirstName,$orderUniqueID,$chefUsername);
                                    } //foreach ends
                                    
                                } //foreach ends
                                runchef($chefFirstName,$orderUniqueID,$chefUsername,$customerPhone, $customerFullName);
                            } //ends if == individual dish

                        } //ends if all split paid -> create order

                            
                    } //ends == for bookings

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
                        
                        $amount_tax = $checkout_session->total_details->amount_tax; 
                        $amountTax  = ($amount_tax/100); 
                        $taxPercent = ($amountTax / $transactionSubtotal) * 100;
                        
                        $transactionAddress  = json_encode($checkout_session->customer_details->address, TRUE); 
                        $transactionCity     = $checkout_session->customer_details->address->city;
                        $transactionPincode  = $checkout_session->customer_details->address->postal_code;
                        $transactionTaxRefID = '';
                        
                        $stripeUpdateSql   = $mysqli->query("UPDATE stripe_transaction SET transactionRefID='$transactionRefID', transactionDate='$transactionDate',  stripeCustomerID='$stripeCustomerID', transactionType='$transactionType', transactionLast4Digit='$transactionLast4Digit', transactionSubtotal='$transactionSubtotal', transactionDiscount='$transactionDiscount', transactionAmount='$transactionAmount', transactionAmountConvFee='$transactionAmountConvFee', transactionAmountChefFee='$transactionAmountChefFeeStripe', transactionAmountTaxTotal='$amountTax', transactionAmountTaxPercent='$taxPercent', transactionCurrency='$transactionCurrency', transactionPaymentStatus='$transactionPaymentStatus', transactionAddress='$transactionAddress', transactionCity='$transactionCity', transactionPincode='$transactionPincode', transactionTaxRefID='$transactionTaxRefID', rawRequest='$rawRequest',rawResponse='$rawResponse',rawResponseIntent='$rawResponseIntent', rawResponseCharge='$rawResponseCharge' WHERE stripTransactionID=$stripTransactionID");

                        if($stripeUpdateSql){ //if($insert){ 
                            $payment_id = $stripTransactionID; //$stmt->stid; 
                            include('../mc-payment-received-successfully.php');
                                if($paymentFor == 'order') {
                                    // include('../mc-payment-received-successfully-chef.php');
                                    runchef($chefFirstName,$orderUniqueID,$chefUsername,$customerPhone, $customerFullName);
                                }
                        } 
                   
                    

                } //if customer details not empty
                else{ 
                    $statusMsg = "Transaction has been failed!"; 
                } 

            } // if(!empty($paymentIntent) && $paymentIntent->status == 'succeeded'){ 
            
            } // if(empty($api_error) && $paymentIntent){  
            else{ 
                $statusMsg = "Unable to fetch the transaction details! $api_error";  
            } 


        } // if(empty($api_error) && $checkout_session){ 

        else{ 
            $statusMsg = "Invalid Transaction! $api_error";  
        } 



    } //if($payCount1 > 0){ 
  


} //1
else{ 
    $statusMsg = "Invalid Request!"; 
} 
header('location: '.$pgl_booking_success.'?csid='.$checkout_session_id); exit;
//  exit;
?>
