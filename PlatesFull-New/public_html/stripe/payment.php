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
               $paymentAmount          = $payRow['paymentAmount']; 
               $transactionCreatedDate = $payRow['transactionCreatedDate'];
               $orderID                = $payRow['orderID'];
               $orderUniqueID          = $payRow['orderUniqueID'];
               $customerID             = $bookingRow['customerID'];
               $chefID                 = $bookingRow['chefID'];
          } 
    }

?>
<!DOCTYPE html>
<html>
  <head>
    <title>Stripe Payment | Platesfull</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://js.stripe.com/v3/"></script>
  </head>
  <body>
    <section>
      <div class="product">
        <img src="https://platesfull.com/assets/img/logo/logo-rounded.png" alt="Platesfull" />
        <div class="description">
          <h3>Payment for Event Booking</h3>
          <h5>$<?php echo $paymentAmount; ?></h5>
        </div>
      </div>
      <form action="checkout.php" method="POST">
        <button type="submit" id="checkout-button">Checkout</button>
      </form>
    </section>
  </body>
</html>