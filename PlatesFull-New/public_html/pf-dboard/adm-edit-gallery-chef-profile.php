<?php
include('include-config.php');
$pageTitle        = 'Update Chef Gallery';
$buttonName       = 'Create'; 
 
$msg = $fmsg = '';
if(isset($_GET['upmsg'])) {  $msg =  'Gallery updated successfully!'; }
if(isset($_GET['fmsg'])) {  $fmsg =  'Something went wrong.Try Again!'; }

if(isset($_GET['cuid']) && $_GET['cuid'] != '') {
         $chefUniqueID             = $_GET['cuid'];
         $chefSql                  = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID='$chefUniqueID'");
         $chefRow                  = mysqli_fetch_array($chefSql);
         $chefUniqueID             = $chefRow['chefUniqueID'];
         $chefID                   = $chefRow['chefID'];

         $chefUsername             = $chefRow['chefUsername'];
         $chefFirstName            = $chefRow['chefFirstName'];

        $chefProfilePhotoArr = json_decode($chefRow['chefProfilePhoto'], TRUE);
        $chefProfilePhoto    = $chefProfilePhotoArr[1];
        $chefBanner1         = $chefProfilePhotoArr[2];
        $chefBanner2         = $chefProfilePhotoArr[3];
        $chefBanner3         = $chefProfilePhotoArr[4];
}

 $chefDocumentsFolder               = '../chef-documents/';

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


if(isset($_POST['submit'])) {
//echo "<pre>"; print_r($_POST); //exit; 

     $chefUniqueID       = trim($_POST['chefUniqueID']);
    $chefID             = $_POST['chefID'];
    
 // img starts 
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
        $newDP1 =  'profilephoto-'.$chefID.'-'.rand('1000','9999').'.'.$extension; 
        $newDP1 = preg_replace("/\s+/", "", $newDP1);
        // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
        compress_image($source_file1, $chefDocumentsFolder.$newDP1, 80);
        $chefImageArr[1] = $newDP1;    
    }
   if ($userDP1 == '') { $chefImageArr[1] = $_POST['imgVal1']; }

    $userDP2 = json_decode($a[1]);
    if($userDP2 != "") {
        foreach ($userDP2 as $idx => $stand) {
            $aa2[] = $stand;
        }
        $userImage2 = $aa2[1];
        $source_file2 = 'tmp/' . $userImage2;
        $extension = end(explode(".", $userImage2));
        $newDP2 =  'banner1-'.$chefID.'-'.rand('1000','9999').'.'.$extension; 
        $newDP2 = preg_replace("/\s+/", "", $newDP2);
        // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
        compress_image($source_file2, $chefDocumentsFolder.$newDP2, 80);
        $chefImageArr[2] = $newDP2;    
    }
   if ($userDP2 == '') { $chefImageArr[2] = $_POST['imgVal2']; }

   $userDP3 = json_decode($a[2]);
    if($userDP3 != "") {
        foreach ($userDP3 as $idx => $stand) {
            $aa3[] = $stand;
        }
        $userImage3 = $aa3[1];
        $source_file3 = 'tmp/' . $userImage3;
        $extension = end(explode(".", $userImage3));
        $newDP3 =  'banner2-'.$chefID.'-'.rand('1000','9999').'.'.$extension; 
        $newDP3 = preg_replace("/\s+/", "", $newDP3);
        // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
        compress_image($source_file3, $chefDocumentsFolder.$newDP3, 80);
        $chefImageArr[3] = $newDP3;    
    }
   if ($userDP3 == '') { $chefImageArr[3] = $_POST['imgVal3']; }


   $userDP4 = json_decode($a[3]);
    if($userDP4 != "") {
        foreach ($userDP4 as $idx => $stand) {
            $aa4[] = $stand;
        }
        $userImage4 = $aa4[1];
        $source_file4 = 'tmp/' . $userImage4;
        $extension = end(explode(".", $userImage4));
        $newDP4 =  'banner3-'.$chefID.'-'.rand('1000','9999').'.'.$extension; 
        $newDP4 = preg_replace("/\s+/", "", $newDP4);
        // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
        compress_image($source_file4, $chefDocumentsFolder.$newDP4, 80);
        $chefImageArr[4] = $newDP4;    
    }
   if ($userDP4 == '') { $chefImageArr[4] = $_POST['imgVal4']; }

     $chefProfilePhoto = json_encode($chefImageArr, TRUE);

     $updateChef = $mysqli->query("UPDATE ppl_chef SET  chefProfilePhoto='$chefProfilePhoto' WHERE chefID='$chefID'");

    if($updateChef == true) {
        header("Location:adm-edit-gallery-chef-profile.php?cuid=$chefUniqueID&upmsg=success"); exit; 
    }
    else { header("Location:adm-edit-gallery-chef-profile.php?cuid=$chefUniqueID&fmsg=failed"); exit;
    }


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
                    
                    <!-- Chef Edit Profile -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-12">
                                <a href="adm-chef-active.php"><h6 class="text-warning mb-3">&lt;&lt; back to manage profiles</h6></a>
                                <!--<a href="adm-chef-active.php"><h6 class="text-warning mb-3">&lt;&lt; back to manage profiles</h6></a>-->
                                <div class="card p-xl-4 p-2 mb-4">
                                    <div class="card-body">
                                        <h1 class="mb-4">Editing Chef <span class="h1 text-warning"><?php echo $chefFirstName."'s"; ?></span> Gallery</h1>
                                       

                                    <?php if($msg != '') { ?>
                                   <!--<p class="text-success" style="text-align: center;"><?php echo $msg; ?></p>-->
                                   <div role="alert" class="alert alert-success mb-3 text-center"><?php echo $msg; ?></div>
                                   <?php } ?>
                                   <?php if($fmsg != '') { ?>
                                   <!--<p class="text-danger" style="text-align: center;"><?php echo $fmsg; ?></p>-->
                                   <div role="alert" class="alert alert-danger mb-3 text-center"><?php echo $fmsg; ?></div>
                                   <?php } ?>

                                    <form id="formAccountSettings" method="POST" name="editform" action="adm-edit-gallery-chef-profile.php" enctype="multipart/form-data" onsubmit="return registerValidation()">
                                      <input type="hidden" id="chefUniqueID" name="chefUniqueID" value="<?php echo $chefUniqueID; ?>" required/>
                                       <input type="hidden" id="chefID" name="chefID" value="<?php echo $chefID; ?>" required/>

                                        <div class="row mb-3">
                                                <div class="col-lg-6 col-12 mb-5">
                                                    <div class="mb-3">
                                                        <h5 class="mb-3">Profile Picture</h5>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="1:1" data-size="600,600" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($chefProfilePhoto != '') { ?> <img src="<?php echo $chefDocumentsFolder; ?><?php echo $chefProfilePhoto; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $chefProfilePhoto; ?>" type="hidden" id="imgVal1" name="imgVal1">
                                                        <small><em>Recommended Size:</em><br> 600px X 600px [or] 1:1 ratio</small>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-12 mb-5">
                                                    <div class="mb-3">
                                                        <h5 class="mb-3">Banner Image #1</h5>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="3:1" data-size="900,300" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($chefBanner1 != '') { ?> <img src="<?php echo $chefDocumentsFolder; ?><?php echo $chefBanner1; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $chefBanner1; ?>" type="hidden" id="imgVal2" name="imgVal2">
                                                        <small><em>Recommended Size:</em><br> 900px X 300px [or] 3:1 ratio</small>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-12">
                                                    <div class="mb-3">
                                                        <h5 class="mb-3">Banner Image #2</h5>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="3:1" data-size="900,300" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($chefBanner2 != '') { ?> <img src="<?php echo $chefDocumentsFolder; ?><?php echo $chefBanner2; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $chefBanner2; ?>" type="hidden" id="imgVal3" name="imgVal3">
                                                        <small><em>Recommended Size:</em><br> 900px X 300px [or] 3:1 ratio</small>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-12">
                                                    <div class="mb-3">
                                                        <h5 class="mb-3">Banner Image #3</h5>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="3:1" data-size="900,300" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($chefBanner3 != '') { ?> <img src="<?php echo $chefDocumentsFolder; ?><?php echo $chefBanner3; ?>" alt=""> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $chefBanner3; ?>" type="hidden" id="imgVal4" name="imgVal4">
                                                        <small><em>Recommended Size:</em><br> 900px X 300px [or] 3:1 ratio</small>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            
                                            <div class="mt-2 d-flex justify-content-end">
                                                <button class="btn btn-label-secondary me-2" onclick="history.back()">Cancel</button>
                                                <button type="submit" id="submit" name="submit" class="btn btn-primary">Save changes</button>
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
