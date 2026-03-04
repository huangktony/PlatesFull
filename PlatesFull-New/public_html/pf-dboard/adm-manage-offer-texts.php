<?php
    include('include-config.php');
    $pageTitle = 'Manage Videos | Admin Dashboard';

    $msg = $fmsg =  $msg1 = $fmsg1 = "";
    if(isset($_GET['fmsg']) && $_GET['fmsg'] == 'failed') {  $fmsg = 'Something went wrong.Try again!';  }
    if(isset($_GET['upmsg']) && $_GET['upmsg'] == 'success') { $msg = 'Details updated successfully!'; }

    if(isset($_GET['fmsgmv']) && $_GET['fmsgmv'] == 'failed') {  $fmsg1 = 'Something went wrong.Try again!';  }
    if(isset($_GET['upmsgmv']) && $_GET['upmsgmv'] == 'success') { $msg1 = 'Details updated successfully!'; }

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
     function random_strings($length_of_string) {
        $str_result = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'; //'0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
        return substr(str_shuffle($str_result), 0, $length_of_string);
    }

    if(isset($_POST['submit'])) { 
          $offertext1     = stringclean($_POST['offertext1']);
          $offertextlink1 = stringclean($_POST['offertextlink1']);
          
          $offertext2     = stringclean($_POST['offertext2']);
          $offertextlink2 = stringclean($_POST['offertextlink2']);

          $offertext3     = stringclean($_POST['offertext3']);
          $offertextlink3 = stringclean($_POST['offertextlink3']);

            $updateSql1 = $mysqli->query("UPDATE offer_text SET offertextTitle='$offertext1', offertextLink='$offertextlink1' WHERE offertextID=1");
            $updateSql2 = $mysqli->query("UPDATE offer_text SET offertextTitle='$offertext2', offertextLink='$offertextlink2' WHERE offertextID=2");
            $updateSql3 = $mysqli->query("UPDATE offer_text SET offertextTitle='$offertext3', offertextLink='$offertextlink3' WHERE offertextID=3");

            if($updateSql1 == true && $updateSql2 == true && $updateSql3 == true) {
                header("Location: adm-manage-offer-texts.php?upmsg=success"); exit;
            }
            if($updateSql1 == false || $updateSql2 == false || $updateSql3 == false) {
                header("Location: adm-manage-offer-texts.php?fmsg=failed"); exit;
            }
    }

    if(isset($_POST['popsubmit'])) { 
         $offertext        = stringclean($_POST['offertext']);
         $offertextLink    = stringclean($_POST['offertextLink']);
         $offertextDetails = stringclean($_POST['offertextDetails']);
         

        $userImageArr = array();
        if(isset($_POST['slim'])) { $a = $_POST['slim']; }
        
        $bannerDP1 = json_decode($a[0]);
        if($bannerDP1 != "") {
            foreach ($bannerDP1 as $idx => $stand) {
                $aa1[] = $stand;
            }
            $bannerImage1    = $aa1[1];
            $source_file      = 'tmp/'.$bannerImage1;
            $destination_path = '../banner-images/';
            $extension        = end(explode(".", $bannerImage1));
            $newDP1           = 'popup-img-'.random_strings(5).'.'.$extension; 
            $newDP1           = preg_replace("/\s+/", "", $newDP1);
            compress_image($source_file, "../banner-images/".$newDP1, 80);
            $userImageArr[1] = $newDP1;
        }
         if($newDP1 == ''){ $userImageArr[1] = $_POST['imgVal1']; } 

         $offertextImage   = $userImageArr[1];

            $updateSql1 = $mysqli->query("UPDATE offer_text SET offertextTitle='$offertext', offertextLink='$offertextLink',offertextDetails='$offertextDetails', offertextImage='$offertextImage' WHERE offertextID=4");
            if($updateSql1 == true) {
                header("Location: adm-manage-offer-texts.php?upmsgmv=success"); exit;
            }
            if($updateSql1 == false) {
                header("Location: adm-manage-offer-texts.php?fmsgmv=failed"); exit;
            }
    }


    $offertextTitleArr =  $offertextLinkArr =  $offertextDetailsArr =  $offertextImageArr = array();
    $l = 1;
    $linkSql = $mysqli->query("SELECT * FROM offer_text");
    While($linkRow = mysqli_fetch_array($linkSql)) {
        $offertextID                       = $linkRow['offertextID'];
        $offertextTitleArr[$offertextID]   = $linkRow['offertextTitle'];
        $offertextLinkArr[$offertextID]    = $linkRow['offertextLink'];
        $offertextDetailsArr[$offertextID] = $linkRow['offertextDetails'];
        $offertextImageArr[$offertextID]   = $linkRow['offertextImage'];
        $l++;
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
                        <h3 class="fw-semibold mb-4">Manage Offer Texts</h3>
                        <div class="row">

                            
                            <div class="col-lg-6 col-sm-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="mb-3">For Home Page Offer Text:</h5>
                                    </div>
                                    <div class="card-body">
                                    <form id="mvform" name="mvform" action="adm-manage-offer-texts.php" method="POST">
                                        <div class="row mb-3">
                                            <?php if($msg != '') { ?>
                                            <div class="alert alert-primary alert-dismissible" role="alert">
                                                <?php echo $msg; ?>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                            <?php } ?>

                                            <?php if($fmsg != '') { ?>
                                            <div class="alert alert-primary alert-dismissible" role="alert">
                                                <?php echo $fmsg; ?>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                            <?php } ?>
                                            
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Offer Text #1</label>
                                                    <input type="text" class="form-control" id="offertext1" name="offertext1" value="<?php echo $offertextTitleArr[1]; ?>">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Offer Text Link #1</label>
                                                    <input type="text" class="form-control" id="offertextlink1" name="offertextlink1" value="<?php echo $offertextLinkArr[1]; ?>">
                                                </div>
                                            </div>
                                            <hr>
                                             <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Offer Text #2</label>
                                                    <input type="text" class="form-control" id="offertext2" name="offertext2" value="<?php echo $offertextTitleArr[2]; ?>">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Offer Text Link #2</label>
                                                    <input type="text" class="form-control" id="offertextlink2" name="offertextlink2" value="<?php echo $offertextLinkArr[2]; ?>">
                                                </div>
                                            </div>
                                            <hr>
                                             <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Offer Text #3</label>
                                                    <input type="text" class="form-control" id="offertext3" name="offertext3" value="<?php echo $offertextTitleArr[3]; ?>">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Offer Text Link #3</label>
                                                    <input type="text" class="form-control" id="offertextlink3" name="offertextlink3" value="<?php echo $offertextLinkArr[3]; ?>">
                                                </div>
                                            </div>
                                           
                                        </div>
                                        <div class="mt-2 d-flex justify-content-end">
                                            <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                            <button type="submit" id="submit" name="submit" class="btn btn-primary">Submit</button>
                                        </div>
                                    </form>
                                    </div>
                                </div> 
                            </div>


                            <div class="col-lg-6 col-sm-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="mb-3">For Home Page Pop-Up Section:</h5>
                                    </div>
                                    <div class="card-body">
                                    <form id="hvform" name="hvform" action="adm-manage-offer-texts.php" method="POST">
                                        <div class="row mb-3">
                                            <?php if($msg1 != '') { ?>
                                            <div class="alert alert-primary alert-dismissible" role="alert">
                                                <?php echo $msg1; ?>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                            <?php } ?>

                                            <?php if($fmsg1 != '') { ?>
                                            <div class="alert alert-primary alert-dismissible" role="alert">
                                                <?php echo $fmsg1; ?>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                            <?php } ?>
                                            
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Pop-up Title</label>
                                                    <input type="text" class="form-control" id="offertext" name="offertext" value="<?php echo $offertextTitleArr[4]; ?>">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Pop-up Link</label>
                                                    <input type="text" class="form-control" id="offertextLink" name="offertextLink" value="<?php echo $offertextLinkArr[4]; ?>">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Pop-up Description</label>
                                                    <textarea type="text" class="form-control" id="offertextDetails" name="offertextDetails"><?php echo $offertextDetailsArr[4]; ?></textarea>
                                                </div>
                                            </div>

                                            <div class="col-lg-4 col-12 mb-5">
                                                <div class="mb-3">
                                                    <h6 class="mb-3">Pop-up Image</h6>
                                                    <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="1:1" data-size="320,320" id="my-cropper">
                                                        <input type="file" id="slim" name="slim[]">
                                                        <?php if($offertextImageArr[4] != '') { ?> <img src="<?php echo $bannerImagesFolder; ?><?php echo $offertextImageArr[4]; ?>" alt=""> <?php } ?>
                                                    </div>
                                                    <input value="<?php echo $offertextImageArr[4]; ?>" type="hidden" id="imgVal1" name="imgVal1">
                                                    <small><em>Recommended Size:</em><br> 320px X 320px [or] 1:1 ratio</small>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="mt-2 d-flex justify-content-end">
                                            <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                            <button type="submit" id="popsubmit" name="popsubmit" class="btn btn-primary">Submit</button>
                                        </div>
                                    </form>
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
    <script src="../js/app-ecommerce-order-list.js"></script>
    <script src="../js/dashboard.js"></script>
    <!---->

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
