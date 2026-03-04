<?php
    include('include-config.php');

    if(isset($_GET['brequid'])) {
    $reqUniqueID       = $_GET['brequid'];
    $bookingSql   = $mysqli->query("SELECT * FROM booking_orders WHERE reqFlag=1 AND orderID LIKE '$reqUniqueID'");
    $bookingCount = mysqli_num_rows($bookingSql);
    if($bookingCount == 0) {
         header("location: $pgl_user_ratings_review/$bookingUniqueID/invalid"); exit;
    }
    if($bookingCount == 1) {
            $bookingRow = mysqli_fetch_array($bookingSql);
            $orderID                = $bookingRow['orderID'];
            $reqID                  = $bookingRow['reqID']; 
            $reqUniqueID            = $bookingRow['reqUniqueID'];
            $customerID             = $bookingRow['customerID'];
            $customerSql            = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
            $customerRow            = mysqli_fetch_array($customerSql);
            $customerUsername       = $customerRow['customerUsername'];
            $customerFirstName      = $customerRow['customerFirstName'];
            $customerLastName       = $customerRow['customerLastName'];
            $customerPhone          = $customerRow['customerPhone'];

            $chefID                 = $bookingRow['chefID'];
            $chefSql                = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
            $chefRow                = mysqli_fetch_array($chefSql);
            $chefUniqueID           = $chefRow['chefUniqueID'];
            $chefUsername           = $chefRow['chefUsername'];
            $chefFirstName          = $chefRow['chefFirstName'];

            $ratingSqlCheck  = $mysqli->query("SELECT * FROM customer_ratings WHERE bookingID='$reqID'");
            $ratingCheckCount = mysqli_num_rows($ratingSqlCheck);
            if($ratingCheckCount == 1) {
                $ratingRow           = mysqli_fetch_array($ratingSqlCheck);
                $ratingID            = $ratingRow['ratingID'];
                $ratingPoints        = $ratingRow['ratingPoints'];
                $ratingCleanliness   = $ratingRow['ratingCleanliness'];
                $ratingCommunication = $ratingRow['ratingCommunication'];
                $ratingStorytelling  = $ratingRow['ratingStorytelling'];
                $ratingFeedback      = $ratingRow['ratingFeedback'];
            }
            if($ratingCheckCount == 0) {
                $ratingPoints  = '';
                $ratingFeedback  = '';
            }
        }
    }

if(isset($_POST['ratingSubmit'])) {
   
     $ratingCleanliness   = $_POST['ratingCleanliness'];
     $ratingCommunication = $_POST['ratingCommunication'];
     $ratingStorytelling  = $_POST['ratingStorytelling'];
     $ratingPoints        = $ratingCleanliness+$ratingCommunication+$ratingStorytelling;
     $ratingPoints        = $ratingPoints/3;
     $ratingPoints        = number_format((float)$ratingPoints, 1, '.', '');

     $ratingFeedback     = $_POST['ratingFeedback'];
     $ratingFeedback     = str_replace('"','\"',$ratingFeedback);
     $ratingFeedback     = str_replace("'","\'",$ratingFeedback);
     $ratingFeedback     = htmlspecialchars("$ratingFeedback", ENT_QUOTES);

     $bookingUniqueID    = $_POST['reqUniqueID'];
     $bookingID          = $_POST['reqID'];
     $customerID         = $_POST['customerID'];
     $chefID             = $_POST['chefID'];
     $orderID            = $_POST['orderID'];

     $ratingActiveStatus = 'Active';
     $ratingCreatedDate  = date('Y-m-d h:i:s');
     $ratingModifiedDate = date('Y-m-d h:i:s');
     $ratingStatus       = 1;
     $ratingFlag         = 1;

     $customerTitle = $customerName = $emailUniqueID = '';

     $ratingSqlCheck  = $mysqli->query("SELECT * FROM customer_ratings WHERE orderID=$orderID");
     $ratingCheckCount = mysqli_num_rows($ratingSqlCheck);
        if($ratingCheckCount == 0) {
            $ratingSql = $mysqli->query("INSERT INTO customer_ratings (orderID, bookingID, bookingUniqueID, chefID, customerID, customerTitle, customerName, emailUniqueID, ratingPoints, ratingCleanliness, ratingCommunication, ratingStorytelling, ratingFeedback, ratingActiveStatus, ratingCreatedDate, ratingModifiedDate, ratingStatus, ratingFlag) VALUES ('$orderID', '$bookingID', '$bookingUniqueID', '$chefID', '$customerID', '$customerTitle', '$customerName', '$emailUniqueID', '$ratingPoints', '$ratingCleanliness', '$ratingCommunication', '$ratingStorytelling', '$ratingFeedback', '$ratingActiveStatus', '$ratingCreatedDate', '$ratingModifiedDate', '$ratingStatus', '$ratingFlag')");
            $ratingLastID =  $mysqli->insert_id;
        }
        if($ratingCheckCount == 1) {
            $ratingRow = mysqli_fetch_array($ratingSqlCheck);
            $ratingID  = $ratingRow['ratingID'];
            $ratingSql = $mysqli->query("UPDATE customer_ratings SET ratingPoints='$ratingPoints', ratingCleanliness='$ratingCleanliness', ratingCommunication='$ratingCommunication', ratingStorytelling='$ratingStorytelling', ratingFeedback='$ratingFeedback' WHERE ratingID='$ratingID'");
        }

        if($ratingSql == true) {
            header("Location: ".$pgl_user_ratings_review."/".$orderID."/success"); exit;
        }
        if($ratingSql == true) {
             header("Location: ".$pgl_user_ratings_review."/".$orderID."/failed"); exit;
        }


}
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Chef Rating & Feedback | Platesfull</title>
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo FAVICON; ?>">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
</head>

<body>

    <!--Preloader-->
    <?php include('include-preloader.php'); ?>
    <!---->

    <!-- Scroll Top -->
    <div class="scroll-top" data-target="html">
        <i class="fas fa-chevron-up"></i>
    </div>
    <!---->

    <!-- Header -->
     <?php include('include-header.php'); ?>
    <!---->

    <!-- Main -->
    <main class="main">

        <!--Section Authentication -->
        <section class="section section-auth">
            <div class="container">
                <div class="auth-page">
                    <div class="auth-img">
                        <img src="<?php echo $domainName; ?>/assets/img/others/chef2.png">
                    </div>
                    <div class="form-content">

                        <?php if(isset($_GET['msg'])&& $_GET['msg'] == 'success') { ?>
                                <!-- <div class="chef-details bg-white text-center" style="min-height: 300px;"> -->
                                    <h3 style="margin-top: 100px;">Your feedback submitted successfully...!</h3>
                                <!-- </div> -->
                        <?php } ?>


                        <?php if(isset($_GET['msg'])&& $_GET['msg'] == 'failed') { ?><div class="alert alert-danger alert-container mb-3" role="alert">Something went wrong. Try Again !  </div><?php } ?>
                        <?php if(isset($_GET['msg'])&& $_GET['msg'] == 'invalid') { ?><div class="alert alert-danger alert-container mb-3" role="alert">Something went wrong. Try Again !  </div><?php } ?>

                        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'ratings') { ?>

                        <form class="form-login" id="form-ratings" name="form-ratings" action="<?php echo $pgl_user_ratings_review; ?>/<?php echo $orderID; ?>/ratings" method="POST">
                            <div class="form-title">
                                <h1>Ratings & Review</h1>
                                <p>Please provide your ratings and feedback based on your experience with the Chef.</p>
                            </div>
                            <!-- to auto fetch the chef name and booking id -->
                            <div class="form-input">
                                <label for="email">Booking ID</label>
                                <div class="input-box">
                                    <input class="input" style="cursor: not-allowed;" type="text" name="reqUniqueID" id="reqUniqueID" value="<?php echo $reqUniqueID; ?>" readonly>
                                    <input type="hidden" name="reqID" id="reqID" value="<?php echo $reqID; ?>">
                                    <input type="hidden" name="chefID" id="chefID" value="<?php echo $chefID; ?>">
                                    <input type="hidden" name="customerID" id="customerID" value="<?php echo $customerID; ?>">
                                    <input type="hidden" name="orderID" id="orderID" value="<?php echo $orderID; ?>">
                                </div>
                            </div>
                            <div class="form-input mb-5">
                                <label for="email">Chef Name</label>
                                <div class="input-box">
                                    <input class="input" style="cursor: not-allowed;" type="text" name="chefName" id="chefName" value="<?php echo $chefFirstName; ?>" readonly>
                                </div>
                            </div>
                            <h5 class="mb-4">Rate your chef experience</h5>
                            <div class="row">
                            <div class="form-input col-lg-4 col-xs-12">
                                <label>Professionalism</label>
                                <div class="input-box select">
                                    <select type="text" class="input form-field" id="ratingCleanliness" name="ratingCleanliness" style="appearance: none; -webkit-appearance: none; -moz-appearance: none;" required="required">
                                        <option value="">---</option>
                                        <option value="5" <?php if($ratingCleanliness == 5) { echo 'selected'; } ?>>5 Stars</option>
                                        <option value="4" <?php if($ratingCleanliness == 4) { echo 'selected'; } ?>>4 Stars</option>
                                        <option value="3" <?php if($ratingCleanliness == 3) { echo 'selected'; } ?>>3 Stars</option>
                                        <option value="2" <?php if($ratingCleanliness == 2) { echo 'selected'; } ?>>2 Stars</option>
                                        <option value="1" <?php if($ratingCleanliness == 1) { echo 'selected'; } ?>>1 Star</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-input col-lg-4 col-xs-12">
                                <label>Taste</label>
                                <div class="input-box select">
                                    <select type="text" class="input form-field" id="ratingCommunication" name="ratingCommunication" style="appearance: none; -webkit-appearance: none; -moz-appearance: none;" required="required">
                                        <option value="">---</option>
                                        <option value="5" <?php if($ratingCommunication == 5) { echo 'selected'; } ?>>5 Stars</option>
                                        <option value="4" <?php if($ratingCommunication == 4) { echo 'selected'; } ?>>4 Stars</option>
                                        <option value="3" <?php if($ratingCommunication == 3) { echo 'selected'; } ?>>3 Stars</option>
                                        <option value="2" <?php if($ratingCommunication == 2) { echo 'selected'; } ?>>2 Stars</option>
                                        <option value="1" <?php if($ratingCommunication == 1) { echo 'selected'; } ?>>1 Star</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-input col-lg-4 col-xs-12">
                                <label>Quality of Service</label>
                                <div class="input-box select">
                                    <select type="text" class="input form-field" id="ratingStorytelling" name="ratingStorytelling" style="appearance: none; -webkit-appearance: none; -moz-appearance: none;" required="required">
                                        <option value="">---</option>
                                        <option value="5" <?php if($ratingStorytelling == 5) { echo 'selected'; } ?>>5 Stars</option>
                                        <option value="4" <?php if($ratingStorytelling == 4) { echo 'selected'; } ?>>4 Stars</option>
                                        <option value="3" <?php if($ratingStorytelling == 3) { echo 'selected'; } ?>>3 Stars</option>
                                        <option value="2" <?php if($ratingStorytelling == 2) { echo 'selected'; } ?>>2 Stars</option>
                                        <option value="1" <?php if($ratingStorytelling == 1) { echo 'selected'; } ?>>1 Star</option>
                                    </select>
                                </div>
                            </div>
                            </div>
                            <div class="form-input">
                                <label for="customerFeedback">Feedback</label>
                                <textarea class="form-control" id="ratingFeedback" name="ratingFeedback" rows="5" required><?php echo $ratingFeedback; ?></textarea>
                            </div>
                            <div class="form-input">
                                <button type="submit" id="ratingSubmit" name="ratingSubmit" class="btn btn-dark btn-lg">Submit</button>
                            </div>
                        </form>
                    <?php } ?>
                    </div>
                </div>
            </div>
        </section>
        <!---->

    </main>
    <!---->

    <!-- Footer -->
    <?php include('include-footer.php'); ?>
    <!---->

    <!-- Script -->
    <script src="<?php echo $domainName; ?>/js/jquery-3.6.0.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/bootstrap.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <!---->
    
    <!-- Main JS -->
    <script src="<?php echo $domainName; ?>/assets/js/main.js"></script>
</body>
</html>