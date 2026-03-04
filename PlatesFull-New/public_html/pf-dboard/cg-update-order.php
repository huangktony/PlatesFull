<?php
    include('include-config.php');
    $pageTitle  = 'Update Order | Chef Dashboard';
    $buttonName = 'Update'; 
    
    $msg = $fmsg = '';
    if(isset($_GET['upmsg'])) { $msg =  'Order updated successfully!'; }
    if(isset($_GET['fmsg']) && $_GET['fmsg'] == 'failed') { $fmsg =  'Something went wrong. Try Again!'; }
     if(isset($_GET['fmsg']) && $_GET['fmsg'] == 'failedimg') { $fmsg =  'Sorry.. update failed! Either no image was uploaded or image not uploaded properly. Kindly follow the above steps and try again!!'; }
    
    $name = ''; $type = ''; $size = ''; $error = '';
    function compress_image($source_url, $destination_url, $quality) {
        $info = getimagesize($source_url);
        if ($info['mime'] == 'image/jpeg')
            $image = imagecreatefromjpeg($source_url);   
        elseif ($info['mime'] == 'image/gif') 
            $image = imagecreatefromgif($source_url);
        elseif ($info['mime'] == 'image/png') 
            $image = imagecreatefrompng($source_url); 
        imagejpeg($image, $destination_url, $quality);
        return $destination_url; 
    }
    
    if(isset($_POST['preSubmit'])) {
        
        //echo "<pre>"; print_r($_POST); exit; 
        // img starts 
        $orderID = $_POST['orderID'];

        $bookingSql       = $mysqli->query("SELECT * FROM booking_orders WHERE reqFlag=1 AND orderID='$orderID'");
        $bookingRow       = mysqli_fetch_array($bookingSql);
        $orderUniqueID    = $bookingRow['orderUniqueID'];
        $customerID       = $bookingRow['customerID'];
        $customerSql      = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
        $customerRow      = mysqli_fetch_array($customerSql);
        $customerUsername = $customerRow['customerUsername'];
        $customerFullName = $customerRow['customerFirstName'].' '.$customerRow['customerLastName'];
        
        $chefImageArr = array();
        if(isset($_POST['slim'])) { $a = $_POST['slim']; }
        
        $userDP1 = json_decode($a[0]);
        if($userDP1 != "") {
            foreach ($userDP1 as $idx => $stand) {
                $aa1[] = $stand;
            }
            $userImage1 = $aa1[1];
            $source_file1 = 'tmp/' . $userImage1;
            $extension = end(explode(".", $userImage1));
            $newDP1 =  'preevent-img1-'.$orderID.'-'.rand('1000','9999').'.'.$extension; 
            $newDP1 = preg_replace("/\s+/", "", $newDP1);
            // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
            compress_image($source_file1, $orderImagesFolder.$newDP1, 80);
            $chefImageArr[1] = $newDP1;
        }
        if ($userDP1 == '') { $chefImageArr[1] = $_POST['preImage1']; }
        
        $userDP2 = json_decode($a[1]);
        if($userDP2 != "") {
            foreach ($userDP2 as $idx => $stand) {
                $aa2[] = $stand;
            }
            $userImage2 = $aa2[1];
            $source_file2 = 'tmp/' . $userImage2;
            $extension = end(explode(".", $userImage2));
            $newDP2 =  'preevent-img2-'.$orderID.'-'.rand('1000','9999').'.'.$extension; 
            $newDP2 = preg_replace("/\s+/", "", $newDP2);
            // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
            compress_image($source_file2, $orderImagesFolder.$newDP2, 80);
            $chefImageArr[2] = $newDP2;
        }
        if ($userDP2 == '') { $chefImageArr[2] = $_POST['preImage2']; }
        
        $userDP3 = json_decode($a[2]);
        if($userDP3 != "") {
            foreach ($userDP3 as $idx => $stand) {
                $aa3[] = $stand;
            }
            $userImage3 = $aa3[1];
            $source_file3 = 'tmp/' . $userImage3;
            $extension = end(explode(".", $userImage3));
            $newDP3 =  'preevent-img3-'.$orderID.'-'.rand('1000','9999').'.'.$extension; 
            $newDP3 = preg_replace("/\s+/", "", $newDP3);
            // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
            compress_image($source_file3, $orderImagesFolder.$newDP3, 80);
            $chefImageArr[3] = $newDP3;    
        }
        if ($userDP3 == '') { $chefImageArr[3] = $_POST['preImage3']; }
        
        $userDP4 = json_decode($a[3]);
        if($userDP4 != "") {
            foreach ($userDP4 as $idx => $stand) {
                $aa4[] = $stand;
            }
            $userImage4 = $aa4[1];
            $source_file4 = 'tmp/' . $userImage4;
            $extension = end(explode(".", $userImage4));
            $newDP4 =  'preevent-img4-'.$orderID.'-'.rand('1000','9999').'.'.$extension; 
            $newDP4 = preg_replace("/\s+/", "", $newDP4);
            // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
            compress_image($source_file4, $orderImagesFolder.$newDP4, 80);
            $chefImageArr[4] = $newDP4;    
        }
        if ($userDP4 == '') { $chefImageArr[4] = $_POST['preImage4']; }

        if($chefImageArr[1] == '' && $chefImageArr[2] == '' && $chefImageArr[3] == '' && $chefImageArr[4] == '') {
            header("Location:cg-update-order.php?oid=$orderID&fmsg=failedimg"); exit;
        }

        $commencingMessage = $_POST['commencingMessage'];
        $chefImageArr['pre-event-comments'] = $commencingMessage;
        
        $preEventDetails = json_encode($chefImageArr, TRUE);
        
        $updateorder = $mysqli->query("UPDATE booking_orders SET preEventDetails='$preEventDetails', bookingStatus='Active' WHERE orderID='$orderID'");
        
        if($updateorder == true) {
            include('mc-update-to-your-order.php');
            header("Location:cg-update-order.php?oid=$orderID&upmsg=success"); exit; 
        }
        else {
            header("Location:cg-update-order.php?oid=$orderID&fmsg=failed"); exit;
        }
    }



        if(isset($_POST['postSubmit'])) {
        
        //echo "<pre>"; print_r($_POST); //exit; 
        // img starts 
        $orderID = $_POST['orderID'];

        $bookingSql       = $mysqli->query("SELECT * FROM booking_orders WHERE reqFlag=1 AND orderID='$orderID'");
        $bookingRow       = mysqli_fetch_array($bookingSql);
         $orderUniqueID    = $bookingRow['orderUniqueID'];
        $customerID       = $bookingRow['customerID'];
        $customerSql      = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
        $customerRow      = mysqli_fetch_array($customerSql);
        $customerUsername = $customerRow['customerUsername'];
        $customerFullName = $customerRow['customerFirstName'].' '.$customerRow['customerLastName'];
        $linkRatings = $pgl_feedback_link.'/'.$orderID.'/ratings';
        $feedback_Link = '<a href="'.$pgl_feedback_link.'/'.$orderID.'/ratings">Click here</a>';

        $chefImageArr = array();
        if(isset($_POST['slim'])) { $a = $_POST['slim']; }
        
        $userDP1 = json_decode($a[0]);
        if($userDP1 != "") {
            foreach ($userDP1 as $idx => $stand) {
                $aa1[] = $stand;
            }
            $userImage1 = $aa1[1];
            $source_file1 = 'tmp/' . $userImage1;
            $extension = end(explode(".", $userImage1));
            $newDP1 =  'postevent-img1-'.$orderID.'-'.rand('1000','9999').'.'.$extension; 
            $newDP1 = preg_replace("/\s+/", "", $newDP1);
            // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
            compress_image($source_file1, $orderImagesFolder.$newDP1, 80);
            $chefImageArr[1] = $newDP1;
        }
        if ($userDP1 == '') { $chefImageArr[1] = $_POST['postImage1']; }
        
        $userDP2 = json_decode($a[1]);
        if($userDP2 != "") {
            foreach ($userDP2 as $idx => $stand) {
                $aa2[] = $stand;
            }
            $userImage2 = $aa2[1];
            $source_file2 = 'tmp/' . $userImage2;
            $extension = end(explode(".", $userImage2));
            $newDP2 =  'postevent-img2-'.$orderID.'-'.rand('1000','9999').'.'.$extension; 
            $newDP2 = preg_replace("/\s+/", "", $newDP2);
            // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
            compress_image($source_file2, $orderImagesFolder.$newDP2, 80);
            $chefImageArr[2] = $newDP2;
        }
        if ($userDP2 == '') { $chefImageArr[2] = $_POST['postImage2']; }
        
        $userDP3 = json_decode($a[2]);
        if($userDP3 != "") {
            foreach ($userDP3 as $idx => $stand) {
                $aa3[] = $stand;
            }
            $userImage3 = $aa3[1];
            $source_file3 = 'tmp/' . $userImage3;
            $extension = end(explode(".", $userImage3));
            $newDP3 =  'postevent-img3-'.$orderID.'-'.rand('1000','9999').'.'.$extension; 
            $newDP3 = preg_replace("/\s+/", "", $newDP3);
            // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
            compress_image($source_file3, $orderImagesFolder.$newDP3, 80);
            $chefImageArr[3] = $newDP3;    
        }
        if ($userDP3 == '') { $chefImageArr[3] = $_POST['postImage3']; }
        
        $userDP4 = json_decode($a[3]);
        if($userDP4 != "") {
            foreach ($userDP4 as $idx => $stand) {
                $aa4[] = $stand;
            }
            $userImage4 = $aa4[1];
            $source_file4 = 'tmp/' . $userImage4;
            $extension = end(explode(".", $userImage4));
            $newDP4 =  'postevent-img4-'.$orderID.'-'.rand('1000','9999').'.'.$extension; 
            $newDP4 = preg_replace("/\s+/", "", $newDP4);
            // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
            compress_image($source_file4, $orderImagesFolder.$newDP4, 80);
            $chefImageArr[4] = $newDP4;    
        }
        if ($userDP4 == '') { $chefImageArr[4] = $_POST['postImage4']; }

        if($chefImageArr[1] == '' && $chefImageArr[2] == '' && $chefImageArr[3] == '' && $chefImageArr[4] == '') {
            header("Location:cg-update-order.php?oid=$orderID&fmsg=failedimg"); exit;
        }
 
        $commencingMessage = $_POST['completionMessage'];
        $chefImageArr['post-event-comments'] = $commencingMessage;
        
        $postEventDetails = json_encode($chefImageArr, TRUE);
        
        $updateorder = $mysqli->query("UPDATE booking_orders SET postEventDetails='$postEventDetails', bookingStatus='Completed' WHERE orderID='$orderID'");
        
        if($updateorder == true) {
            include('mc-task-completion.php');
            header("Location:cg-update-order.php?oid=$orderID&upmsg=success"); exit; 
        }
        else {
            header("Location:cg-update-order.php?oid=$orderID&fmsg=failed"); exit;
        }
    }


 
     if(isset($_GET['oid'])) {
        $orderID       = $_GET['oid'];
        $chefID       = $_SESSION['pfd-details']['userID'];
        $bookingSql   = $mysqli->query("SELECT * FROM booking_orders WHERE reqFlag=1 AND orderID='$orderID' AND chefID='$chefID'");
        $bookingCount = mysqli_num_rows($bookingSql);
        if($bookingCount == 0) {
             header("location:cg-manage-orders.php?msg=noedit");
        }
        if($bookingCount == 1) {
            $bookingRow             = mysqli_fetch_array($bookingSql);
            $reqID                  = $bookingRow['reqID']; 
            $orderUniqueID                  = $bookingRow['orderUniqueID']; 
            
            $reqUniqueID            = $bookingRow['reqUniqueID'];
            $customerID             = $bookingRow['customerID'];
            $customerSql            = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
            $customerRow            = mysqli_fetch_array($customerSql);
            $customerFirstName      = $customerRow['customerFirstName'];
            $customerLastName       = $customerRow['customerLastName'];


            $chefID                 = $bookingRow['chefID'];
            $chefSql                = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
            $chefRow                = mysqli_fetch_array($chefSql);
            $chefFirstName          = $chefRow['chefFirstName'];
            $reqEventType           = $bookingRow['reqEventType'];

            $reqEventDates          = $bookingRow['reqEventDates'];
            $reqEventTime           = $bookingRow['reqEventTime'];
            $reqEventTimeShow       = '';
            $reqEventTime           = $bookingRow['reqEventTime'];
            $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$reqEventTime'");
            $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
            $reqEventTimeShow       = substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4); 

                if($bookingRow['preEventDetails'] != '') {
                    $preEventDetailsArr = json_decode($bookingRow['preEventDetails'], TRUE);
                    $preEventImg1       = $preEventDetailsArr[1];
                    $preEventImg2       = $preEventDetailsArr[2];
                    $preEventImg3       = $preEventDetailsArr[3];
                    $preEventImg4       = $preEventDetailsArr[4];
                    $preEventComments   = $preEventDetailsArr['pre-event-comments'];
                }
                if($bookingRow['postEventDetails'] != '') {
                    $postEventDetailsArr = json_decode($bookingRow['postEventDetails'], TRUE);
                    $postEventImg1       = $postEventDetailsArr[1];
                    $postEventImg2       = $postEventDetailsArr[2];
                    $postEventImg3       = $postEventDetailsArr[3];
                    $postEventImg4       = $postEventDetailsArr[4];
                    $postEventComments   = $postEventDetailsArr['post-event-comments'];
                }
        }
    }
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

                <!-- Manage Gallery -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h3 class="fw-semibold mb-4"><?php echo $buttonName; ?> Order ID : <?php echo $orderUniqueID; ?></h3>
                        <p>Booking Ref ID : <?php echo $reqUniqueID; ?> | Customer : <?php echo $customerFirstName; ?> <?php echo $customerLastName; ?>  </p>
                        <p>Event Type : <?php echo $reqEventType; ?> | Event Date&Time : <?php echo $reqEventDates; ?> : <?php echo $reqEventTimeShow; ?></p><br>

                        <div class="row">
                            <div class="col-12">
                                <div class="card mb-4">
                                    <div class="my-3">
                                        <p class="px-4"><u>Steps to Upload Photos:</u><br>
                                        Step 1 : Take photos as per Platesfull policy before starting the work<br>
                                        Step 2 : Click on "Drop your image here", browse for the folder to select the captured photo<br>
                                        Step 3 : Click "Edit (pen) icon" in the middle to crop, resize or change image orientation<br>
                                        Step 4 : Click "Upload (up-arrow) icon" which is placed last to save the image and repeat it for other image uploads<br>
                                        Step 5 : Repeat steps 2 to 4 for the rest image uploads</p>
                                    </div>
                                    <hr>
                                    
                                    <?php if($msg != '') { ?><div class="alert alert-primary alert-dismissible mx-4" role="alert">
                                    <small><?php echo $msg; ?></small>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div><?php } ?>

                                    <?php if($fmsg != '') { ?><div class="alert alert-danger alert-dismissible mx-4" role="alert">
                                    <small><?php echo $fmsg; ?></small>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div><?php } ?>
                                    
                                    <div class="card-header">
                                        <h3 class="fw-semibold">Pre-event Update</h3>
                                        <span class="badge bg-label-primary"><i class="fa-solid fa-circle-info"></i> Minimum one image upload is mandatory to submit the pre-event update.</span>
                                    </div>

                                    <div class="card-body">
                                         <form id="preEventUpdate" name="preEventUpdate" action="cg-update-order.php" onsubmit="return confirm('Are you sure you want to post the update?');" method="POST" enctype="multipart/form-data">
                                                        <input value="<?php echo $orderID; ?>" type="hidden" id="orderID" name="orderID">

                                            <div class="row mb-3">
                                                <div class="col-lg-3 col-xs-12 mb-3">
                                                    <div class="mb-3">
                                                        <h5 class="mb-3">Upload Photo #1</h5>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="3:2" data-size="900,600" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($preEventImg1 != '') { ?> <img src="<?php echo $orderImagesFolder; ?><?php echo $preEventImg1; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $preEventImg1; ?>" type="hidden" id="preImage1" name="preImage1">
                                                        <small><em>Recommended Size:</em><br> 900px X 600px [or] 3:2 ratio</small>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-xs-12 mb-3">
                                                    <div class="mb-3">
                                                        <h5 class="mb-3">Upload Photo #2</h5>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="3:2" data-size="900,600" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($preEventImg2 != '') { ?> <img src="<?php echo $orderImagesFolder; ?><?php echo $preEventImg2; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $preEventImg2; ?>" type="hidden" id="preImage2" name="preImage2">
                                                        <small><em>Recommended Size:</em><br> 900px X 600px [or] 3:2 ratio</small>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-xs-12 mb-3">
                                                    <div class="mb-3">
                                                        <h5 class="mb-3">Upload Photo #3</h5>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="3:2" data-size="900,600" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($preEventImg3 != '') { ?> <img src="<?php echo $orderImagesFolder; ?><?php echo $preEventImg3; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $preEventImg3; ?>" type="hidden" id="preImage3" name="preImage3">
                                                        <small><em>Recommended Size:</em><br> 900px X 600px [or] 3:2 ratio</small>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-xs-12 mb-3">
                                                    <div class="mb-3">
                                                        <h5 class="mb-3">Upload Photo #4</h5>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="3:2" data-size="900,600" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                             <?php if ($preEventImg4 != '') { ?> <img src="<?php echo $orderImagesFolder; ?><?php echo $preEventImg4; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $preEventImg4; ?>" type="hidden" id="preImage4" name="preImage4">
                                                        <small><em>Recommended Size:</em><br> 900px X 600px [or] 3:2 ratio</small>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-12">
                                                    <label class="form-label">Message to Customer</label>
                                                    <textarea type="text" class="form-control" id="commencingMessage" name="commencingMessage" rows="3" required><?php echo $preEventComments; ?></textarea>
                                                </div>
                                            </div>
                                            <?php if($bookingRow['postEventDetails'] == '') { ?>
                                            <div class="mt-2 d-flex justify-content-end">
                                                <button class="btn btn-label-secondary me-2" onclick="history.back()">Cancel</button>
                                                <button type="submit" id="preSubmit" name="preSubmit" class="btn btn-primary">Update</button>
                                            </div>
                                        <?php } ?>
                                        <?php if($bookingRow['postEventDetails'] != '') { ?>
                                            <div class="mt-2 d-flex justify-content-end">
                                                <button type="submit" disabled class="btn btn-primary">Update</button>
                                            </div>
                                        <?php } ?>
                                        </form>
                                    </div>
                                </div> 
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h3 class="fw-semibold">Post-event Update</h3>
                                        <span class="badge bg-label-primary"><i class="fa-solid fa-circle-info"></i> Minimum one image upload is mandatory to submit the post-event update.</span>
                                    </div>
                                    <div class="card-body">
                                         <form id="postEventUpdate" name="postEventUpdate" action="cg-update-order.php" onsubmit="return confirm('Are you sure you want to post the update?');" method="POST" enctype="multipart/form-data">
                                             <input value="<?php echo $orderID; ?>" type="hidden" id="orderID" name="orderID">
                                            <div class="row mb-3">
                                                <div class="col-lg-3 col-xs-12 mb-3">
                                                    <div class="mb-3">
                                                        <h5 class="mb-3">Upload Photo #1</h5>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="3:2" data-size="900,600" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($postEventImg1 != '') { ?> <img src="<?php echo $orderImagesFolder; ?><?php echo $postEventImg1; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $postEventImg1; ?>" type="hidden" id="postImage1" name="postImage1">
                                                        <small><em>Recommended Size:</em><br> 900px X 600px [or] 3:2 ratio</small>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-xs-12 mb-3">
                                                    <div class="mb-3">
                                                        <h5 class="mb-3">Upload Photo #2</h5>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="3:2" data-size="900,600" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($postEventImg2 != '') { ?> <img src="<?php echo $orderImagesFolder; ?><?php echo $postEventImg2; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $postEventImg2; ?>" type="hidden" id="postImage2" name="postImage2">
                                                        <small><em>Recommended Size:</em><br> 900px X 600px [or] 3:2 ratio</small>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-xs-12 mb-3">
                                                    <div class="mb-3">
                                                        <h5 class="mb-3">Upload Photo #3</h5>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="3:2" data-size="900,600" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($postEventImg3 != '') { ?> <img src="<?php echo $orderImagesFolder; ?><?php echo $postEventImg3; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $postEventImg3; ?>" type="hidden" id="postImage3" name="postImage3">
                                                        <small><em>Recommended Size:</em><br> 900px X 600px [or] 3:2 ratio</small>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-xs-12 mb-3">
                                                    <div class="mb-3">
                                                        <h5 class="mb-3">Upload Photo #4</h5>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="3:2" data-size="900,600" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($postEventImg4 != '') { ?> <img src="<?php echo $orderImagesFolder; ?><?php echo $postEventImg4; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $postEventImg4; ?>" type="hidden" id="postImage4" name="postImage4">
                                                        <small><em>Recommended Size:</em><br> 900px X 600px [or] 3:2 ratio</small>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-12">
                                                    <label class="form-label">Completion Message to Customer</label>
                                                    <textarea type="text" class="form-control" id="completionMessage" name="completionMessage" rows="3" required><?php echo $postEventComments; ?></textarea>
                                                </div>
                                            </div>
                                            <div class="mt-2 d-flex justify-content-end">
                                                
                                            <?php if(($bookingRow['preEventDetails'] == '' && $bookingRow['postEventDetails'] == '') || $bookingRow['postEventDetails'] != '') { ?>
                                                <button type="submit" disabled class="btn btn-primary">Update</button>
                                               <?php } ?>
                                            <?php if($bookingRow['preEventDetails'] != '' && $bookingRow['postEventDetails'] == '') { ?>
                                                <button class="btn btn-label-secondary me-2" onclick="history.back()">Cancel</button>
                                                <button type="submit" id="postSubmit" name="postSubmit" class="btn btn-primary">Update</button>
                                            <?php } ?>
                                            </div>
                                        </form>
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

    <script src="../js/slim.kickstart.min.js"></script>
    <script>
      // load this code when the document has loaded
      document.addEventListener('DOMContentLoaded', function() {

          // get a reference to the remove button
          var button = document.querySelector('#remove-button');

          // listen to clicks on the remove button
          button.addEventListener('click', function() {

              // get the element with id 'my-cropper'
              var element = document.querySelector('#my-cropper');

              // find the cropper attached to the element
              var cropper = Slim.find(element);

              // call the remove method on the cropper
              cropper.remove();

          });
      });
    </script>
    <!---->

</body>
</html>
