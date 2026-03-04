<?php
    include('include-config.php');
    $pageTitle = 'Admin Dashboard - Ratings & Feedback';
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
                
                    <!-- Admin - Chef Signup -->
                    <div class="container-xxl container-p-y">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <h3 class="p-4 fw-semibold">Customer Ratings & Feedbacks</h3>
                                    <div class="card-datatable table-responsive mb-5">
                                        <table id="chef-rating-tbl" class="datatables-order table border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-nowrap" style="text-transform: none;">S.No</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Customer Name</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Chef Name</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Booking ID</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Order ID</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Feedback</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Rating</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Professionalism</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Taste</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Quality of Service</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $i = 1;
                                                    //$chefID = $_SESSION['pfd-details']['userID'];
                                                    $ratingSqlCheck  = $mysqli->query("SELECT * FROM customer_ratings");
                                                    $ratingCheckCount = mysqli_num_rows($ratingSqlCheck);
                                                    if($ratingCheckCount > 0) {
                                                        while($ratingRow = mysqli_fetch_array($ratingSqlCheck)) {
                                                            $ratingID            = $ratingRow['ratingID'];
                                                            $orderID            = $ratingRow['orderID'];
                                                            if($orderID == 0) { $orderID = ''; }
                                                            $bookingUniqueID     = $ratingRow['bookingUniqueID'];
                                                            $ratingPoints        = $ratingRow['ratingPoints'];
                                                            $ratingCleanliness   = $ratingRow['ratingCleanliness'];
                                                            $ratingCommunication = $ratingRow['ratingCommunication'];
                                                            $ratingStorytelling  = $ratingRow['ratingStorytelling'];
                                                            $ratingFeedback      = $ratingRow['ratingFeedback']; 
                                                            $ratingCreatedDate   = $ratingRow['ratingCreatedDate']; 
                                                           
                                                            $customerID          = $ratingRow['customerID'];
                                                             if($customerID > 0) {
                                                                $customerSql         = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
                                                             $customerRow         = mysqli_fetch_array($customerSql);
                                                             $customerUsername    = $customerRow['customerUsername'];
                                                             $customerFirstName   = $customerRow['customerFirstName'];
                                                             $customerLastName    = $customerRow['customerLastName'];
                                                             $customerNameShow = $customerFirstName.' '.$customerLastName;
                                                            }
                                                            if($customerID == 0) {
                                                                 $customerTitle      = $ratingRow['customerTitle']; 
                                                             $customerName   = $ratingRow['customerName'];
                                                              $customerNameShow = $customerName.'<br>'.$customerTitle;
                                                            }


                                                            $chefID              = $ratingRow['chefID'];
                                                            $chefSql             = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID='$chefID'");
                                                            $chefRow             = mysqli_fetch_array($chefSql);
                                                            $chefFirstName       = $chefRow['chefFirstName'];
                                                            $chefLastName        = $chefRow['chefLastName'];
                                                ?>
                                                <tr>
                                                    <td><small><?php echo $i; ?></small></td>
                                                    <td><small><?php echo $customerNameShow; ?></small></td>
                                                    <td><small><?php echo $chefFirstName.' '.$chefLastName; ?></small></td>
                                                    <td><small><?php echo $bookingUniqueID; ?></small></td>
                                                    <td><small><?php echo $orderID; ?></small></td>
                                                    <td><small><?php echo $ratingFeedback; ?></small></td>
                                                    <td><small><?php echo $ratingPoints; ?> Stars</small></td>
                                                    <td><small><?php echo $ratingCleanliness; ?> Stars</small></td>
                                                    <td><small><?php echo $ratingCommunication; ?> Stars</small></td>
                                                    <td><small><?php echo $ratingStorytelling; ?> Stars</small></td>
                                                    <td><small><?php echo $ratingCreatedDate; ?></small></td>
                                                </tr>
                                                <?php $i++; } } ?>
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
    <script src="../js/datatables.min.js"></script>
    <script>
        new DataTable('#chef-rating-tbl', {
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
