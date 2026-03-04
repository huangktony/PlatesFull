<?php
 
include('../include-config.php');

 if(isset($_GET['uc'])) { 
    $uniqueCode  = $_GET['uc']; 
        $paySql  = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND uniqueCode='$uniqueCode'");
        $payCount = mysqli_num_rows($paySql); 
         if($payCount == 0) {  header("location: $pgl_myaccount/noedit"); exit; }  
         if($payCount == 1) {   
              $payRow                 = mysqli_fetch_array($paySql);
              $stripTransactionID     = $payRow['stripTransactionID'];
              $paymentAmount          = $payRow['paymentAmount']*100; 
              // $paymentAmountUnit   = $payRow['paymentAmount']*100;
              $transactionCreatedDate = $payRow['transactionCreatedDate']; 
              $orderID                = $payRow['orderID'];
              $orderUniqueID          = $payRow['orderUniqueID'];
               $splitEmail           = trim($payRow['splitEmail']);

              $bkSql             = $mysqli->query("SELECT * FROM booking_request WHERE reqID=$orderID AND reqUniqueID='$orderUniqueID'");
              $bkRow                = mysqli_fetch_array($bkSql);
              $reqEventType         = $bkRow['reqEventType'];

              $customerID           = $bkRow['customerID'];
              $customerSql          = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
              $customerRow          = mysqli_fetch_array($customerSql);
              $customerUsername     = $customerRow['customerUsername'];
              $customerFullName    = $customerRow['customerFirstName'].' '.$customerRow['customerLastName'];
              $customerLastName     = $customerRow['customerLastName'];

              if($splitEmail != '') {  $customerUsername =  $splitEmail; }

              $reqEventAddressline1 = trim($bkRow['reqEventAddressline1']);
              $reqEventAddressline2 = trim($bkRow['reqEventAddressline2']);
              $reqEventCityName     = trim($bkRow['reqEventCityName']);
              $reqEventState        = trim($bkRow['reqEventState']);
              $eventstateSql        = $mysqli->query("SELECT * FROM sm_state WHERE stateID=$reqEventState");
              $eventstateRow        = mysqli_fetch_array($eventstateSql);
              $eventstateNameVal    = $eventstateRow['stateName'];
              $reqEventLocation     = $bkRow['reqEventLocation'];
              $pincodeSql           = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$reqEventLocation' AND postalcodeFlag=1");
              $pincodeRow           = mysqli_fetch_array($pincodeSql); 
              $pincodeName          = $pincodeRow['postalcodeName'];

              $stripetxcdSql        = $mysqli->query("SELECT * FROM stripe_tax_code WHERE taxcodeFor='$reqEventType'");
              $stripetxcdRow        = mysqli_fetch_array($stripetxcdSql);
              $taxcodeNumber = $stripetxcdRow['taxcodeNumber'];

          }  
    }

    $pgl_booking_cancelURL = $pgl_booking_cancel.'?stid='.$stripTransactionID.'&brequid='.$orderUniqueID.'&payment=cancelled&uc='.$uniqueCode;

require_once 'vendor/autoload.php';

header('Content-Type: application/json');

$YOUR_DOMAIN = $domainName.'/stripe'; //'https://platesfull.com/stripe';
$stripe = new \Stripe\StripeClient('sk_test_51PwB5wHDvGFbwklYuSVCQy7ChMZffARQkVdr0Fugawi5E8SgaFo1wk456qTJQr8p6ihpj7FPEqewJmVCMVU9dYrs00HnpP2HgQ');


// Replace with your actual secret API key
\Stripe\Stripe::setApiKey('sk_test_51PwB5wHDvGFbwklYuSVCQy7ChMZffARQkVdr0Fugawi5E8SgaFo1wk456qTJQr8p6ihpj7FPEqewJmVCMVU9dYrs00HnpP2HgQ');

$shipping_address = [
    'address' => [
        'line1' => $reqEventAddressline1,
        'line2' => $reqEventAddressline2,
        'city' => $reqEventCityName,
        'state' => $eventstateNameVal,
        'postal_code' => $pincodeName,
        'country' => 'US',
    ],
    'name' => $customerFullName,
];

try {
    // Step 1: Create a Customer with the shipping address
    // $customer = \Stripe\Customer::create([
    //     'name' => $shipping_address['name'],
    //     'shipping' => $shipping_address,
    //     'email' => $customerUsername,
    // ]);


 $customer = \Stripe\Customer::create([
  'email'  => $customerUsername,
  'shipping'=> [
    'name' => $customerFullName,
    'address' => [
        'line1' => $reqEventAddressline1,
        'line2' => $reqEventAddressline2,
        'city' => $reqEventCityName,
        'state' => $eventstateNameVal,
        'postal_code' => $pincodeName,
        'country' => 'US',
    ],
  ],
  'address' => [
        'line1' => $reqEventAddressline1,
        'line2' => $reqEventAddressline2,
        'city' => $reqEventCityName,
        'state' => $eventstateNameVal,
        'postal_code' => $pincodeName,
        'country' => 'US',
  ],
 ]);


    // Step 2: Create a Checkout Session
    $checkout_session = $stripe->checkout->sessions->create([
     
        'line_items' => [[
            'price_data' => [
            'currency' => 'usd',
            'product_data' => [
                'name' => 'Payment for Event Booking',
                'tax_code' => $taxcodeNumber,
            ],
            'unit_amount' => $paymentAmount,
        ],
        'quantity' => 1,
        ]],
        'customer' => $customer->id, // Pass the newly created customer ID
       
        'automatic_tax' => [ 
            'enabled' => true,
        ],
        'customer_update' => [ 
            'shipping' => 'auto'  // This saves the shipping address entered during checkout to Customer
        ],
        'mode' => 'payment',
        'allow_promotion_codes' => true,
        'metadata' => ['payment_unique_code' => $uniqueCode],
        'success_url' => $YOUR_DOMAIN.'/success.php?checkout_session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => $pgl_booking_cancelURL,
    ]);

    // Redirect the user to the Stripe Checkout page
    header("HTTP/1.1 303 See Other");
    header("Location: " . $checkout_session->url);

} catch (\Exception $e) {
    // Handle any errors
    echo json_encode(['error' => $e->getMessage()]);
}


?>