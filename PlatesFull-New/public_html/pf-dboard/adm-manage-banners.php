<?php
    include('include-config.php');
    $pageTitle = 'Manage Banners | Admin Dashboard';

    $msg = '';
    if(isset($_GET['upmsg'])) { $msg = "Banner Images updated successfully...!"; }
    if(isset($_GET['fmsg'])) { $msg = "Something went wrong.Try Again...!"; }
    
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

    // echo "<pre>"; print_r($_POST); exit;
    
    $userID = $_SESSION['pfd-details']['userID'];
    // img starts 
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
        $newDP1           = 'banner1-'.random_strings(5).'.'.$extension; 
        $newDP1           = preg_replace("/\s+/", "", $newDP1);
        compress_image($source_file, "../banner-images/".$newDP1, 80);
        $userImageArr[1] = $newDP1;
    }
    
    $bannerDP2 = json_decode($a[1]);
    if($bannerDP2 != "") {
        foreach ($bannerDP2 as $idx => $stand) {
            $aa2[] = $stand;
        }
        $bannerImage2    = $aa2[1];
        $source_file      = 'tmp/'.$bannerImage2;
        $destination_path = '../banner-images/';
        $extension        = end(explode(".", $bannerImage2));
        $newDP2           = 'banner2-'.random_strings(5).'.'.$extension; 
        $newDP2           = preg_replace("/\s+/", "", $newDP2);
        compress_image($source_file, "../banner-images/".$newDP2, 80);
        $userImageArr[2] = $newDP2;
    }
    
    $bannerDP3 = json_decode($a[2]);
    if($bannerDP3 != "") {
        foreach ($bannerDP3 as $idx => $stand) {
            $aa3[] = $stand;
        }
        $bannerImage3    = $aa3[1];
        $source_file      = 'tmp/'.$bannerImage3;
        $destination_path = '../banner-images/';
        $extension        = end(explode(".", $bannerImage3));
        $newDP3           = 'banner3-'.random_strings(5).'.'.$extension; 
        $newDP3           = preg_replace("/\s+/", "", $newDP3);
        compress_image($source_file, "../banner-images/".$newDP3, 80);
        $userImageArr[3] = $newDP3;
    }
    
    $bannerDP4 = json_decode($a[3]);
    if($bannerDP4 != "") {
        foreach ($bannerDP4 as $idx => $stand) {
            $aa4[] = $stand;
        }
        $bannerImage4    = $aa4[1];
        $source_file      = 'tmp/'.$bannerImage4;
        $destination_path = '../banner-images/';
        $extension        = end(explode(".", $bannerImage4));
        $newDP4           = 'banner4-'.random_strings(5).'.'.$extension; 
        $newDP4           = preg_replace("/\s+/", "", $newDP4);
        compress_image($source_file, "../banner-images/".$newDP4, 80);
        $userImageArr[4] = $newDP4;
    }
    
    $bannerDP5 = json_decode($a[4]);
    if($bannerDP5 != "") {
        foreach ($bannerDP5 as $idx => $stand) {
            $aa5[] = $stand;
        }
        $bannerImage5    = $aa5[1];
        $source_file      = 'tmp/'.$bannerImage5;
        $destination_path = '../banner-images/';
        $extension        = end(explode(".", $bannerImage5));
        $newDP5           = 'banner5-'.random_strings(5).'.'.$extension; 
        $newDP5           = preg_replace("/\s+/", "", $newDP5);
        compress_image($source_file, "../banner-images/".$newDP5, 80);
        $userImageArr[5] = $newDP5;
    }

    $bannerDP6 = json_decode($a[5]);
    if($bannerDP6 != "") {
        foreach ($bannerDP6 as $idx => $stand) {
            $aa6[] = $stand;
        }
        $bannerImage6    = $aa6[1];
        $source_file      = 'tmp/'.$bannerImage6;
        $destination_path = '../banner-images/';
        $extension        = end(explode(".", $bannerImage6));
        $newDP6           = 'banner6-'.random_strings(5).'.'.$extension; 
        $newDP6           = preg_replace("/\s+/", "", $newDP6);
        compress_image($source_file, "../banner-images/".$newDP6, 80);
        $userImageArr[6] = $newDP6;
    }

    $bannerDP7 = json_decode($a[6]);
    if($bannerDP7 != "") {
        foreach ($bannerDP7 as $idx => $stand) {
            $aa7[] = $stand;
        }
        $bannerImage7    = $aa7[1];
        $source_file      = 'tmp/'.$bannerImage7;
        $destination_path = '../banner-images/';
        $extension        = end(explode(".", $bannerImage7));
        $newDP7           = 'banner7-'.random_strings(5).'.'.$extension; 
        $newDP7           = preg_replace("/\s+/", "", $newDP7);
        compress_image($source_file, "../banner-images/".$newDP7, 80);
        $userImageArr[7] = $newDP7;
    }

    $bannerDP8 = json_decode($a[7]);
    if($bannerDP8 != "") {
        foreach ($bannerDP8 as $idx => $stand) {
            $aa8[] = $stand;
        }
        $bannerImage8    = $aa8[1];
        $source_file      = 'tmp/'.$bannerImage8;
        $destination_path = '../banner-images/';
        $extension        = end(explode(".", $bannerImage8));
        $newDP8           = 'banner8-'.random_strings(5).'.'.$extension; 
        $newDP8           = preg_replace("/\s+/", "", $newDP8);
        compress_image($source_file, "../banner-images/".$newDP8, 80);
        $userImageArr[8] = $newDP8;
    }
    
    
    if($newDP1 == ''){ $userImageArr[1] = $_POST['imgVal1']; } //home banner image 1
    if($newDP2 == ''){ $userImageArr[2] = $_POST['imgVal2']; } //home banner image 2
    if($newDP3 == ''){ $userImageArr[3] = $_POST['imgVal3']; } //home banner image 3

    if($newDP4 == ''){ $userImageArr[4] = $_POST['imgVal7']; } //home banner image 4
    if($newDP5 == ''){ $userImageArr[5] = $_POST['imgVal8']; } //home banner image 5

    if($newDP6 == ''){ $userImageArr[6] = $_POST['imgVal4']; } //dashboard banner image 5
    if($newDP7 == ''){ $userImageArr[7] = $_POST['imgVal5']; } //dashboard banner image 5
    if($newDP8 == ''){ $userImageArr[8] = $_POST['imgVal6']; } //dashboard banner image 5

    $bannerButtonText1 = $_POST['bannerButtonText1'];
    $bannerButtonAction1 = $_POST['bannerButtonAction1'];

    $bannerButtonText2 = $_POST['bannerButtonText2'];
    $bannerButtonAction2 = $_POST['bannerButtonAction2'];

    $bannerButtonText3 = $_POST['bannerButtonText3'];
    $bannerButtonAction3 = $_POST['bannerButtonAction3'];

    $bannerButtonText4 = $_POST['bannerButtonText4'];
    $bannerButtonAction4 = $_POST['bannerButtonAction4'];

    $bannerButtonText5 = $_POST['bannerButtonText5'];
    $bannerButtonAction5 = $_POST['bannerButtonAction5'];

    $updateBanner1 = $mysqli->query("UPDATE banners SET bannerFilename='$userImageArr[1]' , bannerButtonText='$bannerButtonText1', bannerButtonAction='$bannerButtonAction1', bannerModifiedBy='$userID' WHERE bannerID=1");

    $updateBanner2 = $mysqli->query("UPDATE banners SET bannerFilename='$userImageArr[2]' , bannerButtonText='$bannerButtonText2', bannerButtonAction='$bannerButtonAction2', bannerModifiedBy='$userID' WHERE bannerID=2");

    $updateBanner3 = $mysqli->query("UPDATE banners SET bannerFilename='$userImageArr[3]' , bannerButtonText='$bannerButtonText3', bannerButtonAction='$bannerButtonAction3', bannerModifiedBy='$userID' WHERE bannerID=3");

    $updateBanner4 = $mysqli->query("UPDATE banners SET bannerFilename='$userImageArr[6]' , bannerModifiedBy='$userID' WHERE bannerID=4");
    $updateBanner5 = $mysqli->query("UPDATE banners SET bannerFilename='$userImageArr[7]' , bannerModifiedBy='$userID' WHERE bannerID=5");
    $updateBanner6 = $mysqli->query("UPDATE banners SET bannerFilename='$userImageArr[8]' , bannerModifiedBy='$userID' WHERE bannerID=6");

    $updateBanner7 = $mysqli->query("UPDATE banners SET bannerFilename='$userImageArr[4]' , bannerButtonText='$bannerButtonText4', bannerButtonAction='$bannerButtonAction4', bannerModifiedBy='$userID' WHERE bannerID=7");

    $updateBanner8 = $mysqli->query("UPDATE banners SET bannerFilename='$userImageArr[5]' , bannerButtonText='$bannerButtonText5', bannerButtonAction='$bannerButtonAction5', bannerModifiedBy='$userID' WHERE bannerID=8");
    
    if($updateBanner1 == true) {
         header("location: adm-manage-banners.php?upmsg=success"); exit;
    }
    if($updateBanner1 == false) {
         header("location: adm-manage-banners.php?fmsg=failed"); exit;
    }

}
    $bannerFilenameArr = $bannerButtonTextArr = $bannerButtonActionArr = array();
    $bannerSql = $mysqli->query("SELECT * FROM banners");
    While($bannerRow =  mysqli_fetch_array($bannerSql)) {
      $bannerID                         = $bannerRow['bannerID'];
      $bannerFilenameArr[$bannerID]     = $bannerRow['bannerFilename'];
      $bannerButtonTextArr[$bannerID]   = $bannerRow['bannerButtonText'];
      $bannerButtonActionArr[$bannerID] = $bannerRow['bannerButtonAction'];  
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
                
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h3 class="fw-semibold">Manage Website and Dashboard Banners</h3>
                                    </div>

                                    <?php if($msg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                                    <?php echo $msg; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div><?php } ?>

                                    <?php if($fmsg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                                    <?php echo $fmsg; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div><?php } ?>

                                    <div class="mb-3">
                                        <p class="px-4"><u>Steps to Upload Banners:</u><br>
                                        Step 1 : Select a image<br>
                                        Step 2 : Click "Edit (pen) icon" in the middle to crop, resize or change image orientation<br>
                                        Step 3 : Click "Upload (up-arrow) icon" which is placed last to save the image and repeat it for other image uploads</p>
                                    </div>

                                    <div class="card-body">
                                         <form id="manageBanners" name="manageBanners" action="adm-manage-banners.php" method="POST" enctype="multipart/form-data">
                                            <h4 class="mb-4">Website Banners</h4>
                                            <div class="row mb-3">
                                                <div class="col-lg-4 col-12 mb-5">
                                                    <div class="mb-3">
                                                        <h6 class="mb-3">Home Banner Image #1</h6>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="2:1" data-size="1280,640" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if($bannerFilenameArr[1] != '') { ?> <img src="<?php echo $bannerImagesFolder; ?><?php echo $bannerFilenameArr[1]; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $bannerFilenameArr[1]; ?>" type="hidden" id="imgVal1" name="imgVal1">
                                                        <small><em>Recommended Size:</em><br> 1280px X 640px [or] 2:1 ratio</small>
                                                        <div class="col-12 mb-3">
                                                            <label class="form-label">Button Text</label>
                                                            <input type="text" class="form-control" id="bannerButtonText1" name="bannerButtonText1" value="<?php echo $bannerButtonTextArr[1]; ?>">
                                                        </div>
                                                        <div class="col-12 mb-3">
                                                            <label class="form-label">Button Action</label>
                                                            <input type="text" class="form-control" id="bannerButtonAction1" name="bannerButtonAction1" placeholder="enter an url" value="<?php echo $bannerButtonActionArr[1]; ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-12">
                                                    <div class="mb-3">
                                                        <h6 class="mb-3">Home Banner Image #2</h6>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="2:1" data-size="1280,640" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($bannerFilenameArr[2] != '') { ?> <img src="<?php echo $bannerImagesFolder; ?><?php echo $bannerFilenameArr[2]; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $bannerFilenameArr[2]; ?>" type="hidden" id="imgVal2" name="imgVal2">
                                                        <small><em>Recommended Size:</em><br> 1280px X 640px [or] 2:1 ratio</small>
                                                        <div class="col-12 mb-3">
                                                            <label class="form-label">Button Text</label>
                                                            <input type="text" class="form-control" id="bannerButtonText2" name="bannerButtonText2" value="<?php echo $bannerButtonTextArr[2]; ?>">
                                                        </div>
                                                        <div class="col-12 mb-3">
                                                            <label class="form-label">Button Action</label>
                                                            <input type="text" class="form-control" id="bannerButtonAction2" name="bannerButtonAction2" placeholder="enter an url" value="<?php echo $bannerButtonActionArr[2]; ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-12">
                                                    <div class="mb-3">
                                                        <h6 class="mb-3">Home Banner Image #3</h6>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="2:1" data-size="1280,640" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($bannerFilenameArr[3] != '') { ?> <img src="<?php echo $bannerImagesFolder; ?><?php echo $bannerFilenameArr[3]; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $bannerFilenameArr[3]; ?>" type="hidden" id="imgVal3" name="imgVal3">
                                                        <small><em>Recommended Size:</em><br> 1280px X 640px [or] 2:1 ratio</small>
                                                        <div class="col-12 mb-3">
                                                            <label class="form-label">Button Text</label>
                                                            <input type="text" class="form-control" id="bannerButtonText3" name="bannerButtonText3" value="<?php echo $bannerButtonTextArr[3]; ?>">
                                                        </div>
                                                        <div class="col-12 mb-3">
                                                            <label class="form-label">Button Action</label>
                                                            <input type="text" class="form-control" id="bannerButtonAction3" name="bannerButtonAction3" placeholder="enter an url" value="<?php echo $bannerButtonActionArr[3]; ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-12">
                                                    <div class="mb-3">
                                                        <h6 class="mb-3">Home Banner Image #4</h6>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="2:1" data-size="1280,640" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($bannerFilenameArr[7] != '') { ?> <img src="<?php echo $bannerImagesFolder; ?><?php echo $bannerFilenameArr[7]; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $bannerFilenameArr[7]; ?>" type="hidden" id="imgVal7" name="imgVal7">
                                                        <small><em>Recommended Size:</em><br> 1280px X 640px [or] 2:1 ratio</small>
                                                        <div class="col-12 mb-3">
                                                            <label class="form-label">Button Text</label>
                                                            <input type="text" class="form-control" id="bannerButtonText4" name="bannerButtonText4" value="<?php echo $bannerButtonTextArr[7]; ?>">
                                                        </div>
                                                        <div class="col-12 mb-3">
                                                            <label class="form-label">Button Action</label>
                                                            <input type="text" class="form-control" id="bannerButtonAction4" name="bannerButtonAction4" placeholder="enter an url" value="<?php echo $bannerButtonActionArr[7]; ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-12">
                                                    <div class="mb-3">
                                                        <h6 class="mb-3">Home Banner Image #5</h6>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="2:1" data-size="1280,640" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($bannerFilenameArr[8] != '') { ?> <img src="<?php echo $bannerImagesFolder; ?><?php echo $bannerFilenameArr[8]; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $bannerFilenameArr[8]; ?>" type="hidden" id="imgVal8" name="imgVal8">
                                                        <small><em>Recommended Size:</em><br> 1280px X 640px [or] 2:1 ratio</small>
                                                        <div class="col-12 mb-3">
                                                            <label class="form-label">Button Text</label>
                                                            <input type="text" class="form-control" id="bannerButtonText5" name="bannerButtonText5" value="<?php echo $bannerButtonTextArr[8]; ?>">
                                                        </div>
                                                        <div class="col-12 mb-3">
                                                            <label class="form-label">Button Action</label>
                                                            <input type="text" class="form-control" id="bannerButtonAction5" name="bannerButtonAction5" placeholder="enter an url" value="<?php echo $bannerButtonActionArr[8]; ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr>
                                            <h4 class="my-4">Dashboard Banners</h4>
                                            <div class="row mb-3">
                                                <div class="col-lg-4 col-12 mb-5">
                                                    <div class="mb-3">
                                                        <h6 class="mb-3">Dashboard Login Page Banner</h6>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="3:4" data-size="900,1200" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($bannerFilenameArr[4] != '') { ?> <img src="<?php echo $bannerImagesFolder; ?><?php echo $bannerFilenameArr[4]; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $bannerFilenameArr[4]; ?>" type="hidden" id="imgVal4" name="imgVal4">
                                                        <small><em>Recommended Size:</em><br> 900px X 1200px [or] 3:4 ratio</small>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-12 mb-5">
                                                    <div class="mb-3">
                                                        <h6 class="mb-3">Dashboard Banner Ads #1 - Chef Profile Page</h6>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="5:2" data-size="600,240" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($bannerFilenameArr[5] != '') { ?> <img src="<?php echo $bannerImagesFolder; ?><?php echo $bannerFilenameArr[5]; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $bannerFilenameArr[5]; ?>" type="hidden" id="imgVal5" name="imgVal5">
                                                        <small><em>Recommended Size:</em><br> 600px X 240px [or] 5:2 ratio</small>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-12 mb-5">
                                                    <div class="mb-3">
                                                        <h6 class="mb-3">Dashboard Banner Ads #2 - Chef Profile Page</h6>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="5:2" data-size="600,240" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($bannerFilenameArr[6] != '') { ?> <img src="<?php echo $bannerImagesFolder; ?><?php echo $bannerFilenameArr[6]; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $bannerFilenameArr[6]; ?>" type="hidden" id="imgVal6" name="imgVal6">
                                                        <small><em>Recommended Size:</em><br> 600px X 240px [or] 5:2 ratio</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-2 d-flex justify-content-end">
                                                <button class="btn btn-label-secondary me-2" onclick="history.back()">Cancel</button>
                                                <button type="submit" id="submit" name="submit" class="btn btn-primary">Update</button>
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
