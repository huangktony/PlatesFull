<?php
    include('include-config.php');
    $pageTitle = 'Cuisine Showcase | Admin Dashboard';

    $msg = $fmsg = '';
if(isset($_GET['upmsg'])) {  $msg =  'Cuisine Showcase updated successfully!'; }
if(isset($_GET['fmsg'])) {  $fmsg =  'Something went wrong.Try Again!'; }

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
echo "<pre>"; print_r($_POST); 
     $cravingCuisineID = $_POST['cravingCuisineID'];
     $cravingID        = $_POST['cravingID'];

    $cravingImageArr = array();
    if(isset($_POST['slim'])) { $a = $_POST['slim']; }

    $userDP1 = json_decode($a[0]);
    if($userDP1 != "") {
        foreach ($userDP1 as $idx => $stand) {
            $aa1[] = $stand;
        }
        $userImage1 = $aa1[1];
        $source_file1 = 'tmp/' . $userImage1;
        $extension = end(explode(".", $userImage1));
        $newDP1 =  'craving-'.$cravingID.'-'.rand('1000','9999').'.'.$extension; 
        $newDP1 = preg_replace("/\s+/", "", $newDP1);
        // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
        compress_image($source_file1, $cmsImagesFolder.$newDP1, 80);
        $cravingImageArr[1] = $newDP1;    
    }
   if ($userDP1 == '') { $cravingImageArr[1] = $_POST['imgVal1']; }

    $userDP2 = json_decode($a[1]);
    if($userDP2 != "") {
        foreach ($userDP2 as $idx => $stand) {
            $aa2[] = $stand;
        }
        $userImage2 = $aa2[1];
        $source_file2 = 'tmp/' . $userImage2;
        $extension = end(explode(".", $userImage2));
        $newDP2 =  'craving-'.$cravingID.'-'.rand('1000','9999').'.'.$extension; 
        $newDP2 = preg_replace("/\s+/", "", $newDP2);
        // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
        compress_image($source_file2, $cmsImagesFolder.$newDP2, 80);
        $cravingImageArr[2] = $newDP2;    
    }
   if ($userDP2 == '') { $cravingImageArr[2] = $_POST['imgVal2']; }

   $cravingImage1 = $cravingImageArr[1];
   $cravingImage2 = $cravingImageArr[2];

// echo "UPDATE craving_for SET  cravingCuisineID='$cravingCuisineID',cravingImage1='$cravingImage1', cravingImage2='$cravingImage2' WHERE cravingID='$cravingID'";
//     exit;

     $updateCraving = $mysqli->query("UPDATE craving_for SET  cravingCuisineID='$cravingCuisineID',cravingImage1='$cravingImage1', cravingImage2='$cravingImage2' WHERE cravingID='$cravingID'");

    if($updateCraving == true) {
        header("Location:adm-cuisine-showcase.php?upmsg=success"); exit; 
    }
    else { header("Location:adm-cuisine-showcase.php?fmsg=failed"); exit;  }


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
                        <div class="row">
                            <h3 class="mb-4">What Are You Craving for ?</h3>
                            <?php

                            $statCount = array();
                            $c = 1;
                            $cravingSql = $mysqli->query("SELECT * FROM craving_for ORDER BY cravingID ASC");
                            While($cravingRow = mysqli_fetch_array($cravingSql)) {
                                    $cravingID        = $cravingRow['cravingID'];
                                    $cravingCuisineID = $cravingRow['cravingCuisineID'];
                                    $cravingImage1    = $cravingRow['cravingImage1'];
                                    $cravingImage2    = $cravingRow['cravingImage2'];
                                    // for($i=1; $i<=8; $i++) { ?>
                            <!-- Cuisine Slot #i Start -->
                            <div class="col-lg-6 col-sm-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h4 class="fw-semibold">Cuisine Slot #<?php echo $c; ?></h4>
                                    </div>
                                    <div class="card-body">
                                        <form id="cuisineShowcase" name="cuisineShowcase" action="adm-cuisine-showcase.php" method="POST">
                                            <input type="hidden" name="cravingID" id="cravingID" value="<?php echo $cravingID; ?>" required>
                                            <div class="row mb-3">
                                                <div class="col-lg-4 col-xs-12 mb-3">
                                                    <label class="form-label">Select a Cuisine</label>
                                                    <select class="select2 form-select" name="cravingCuisineID" id="cravingCuisineID" required>
                                                        <option value=""> -- </option>
                                                        <?php
                                                        $smDBName = 'sm_cuisines';
                                                        $smFieldPrefix = 'cuisines';
                                                        $fieldID  = $smFieldPrefix.'ID';
                                                        $fieldName = $smFieldPrefix.'Name';
                                                        $fieldFlag = $smFieldPrefix.'Flag'; 
                                                        $a = 1;
                                                        $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                        while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                            $smFieldName = $erpsmEachTableRow[$fieldName];
                                                            $smFieldID = $erpsmEachTableRow[$fieldID]; ?>  
                                                        <option value="<?php echo $smFieldID; ?>" <?php if($smFieldID == $cravingCuisineID) { echo 'selected'; } ?> ><?php echo $smFieldName; ?></option>
                                                        <?php } ?>
                                                     </select>
                                                </div>
                                                <div class="col-lg-4 col-xs-12 mb-3">
                                                    <label class="form-label">Image #1</label>
                                                    <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="3:4" data-size="300,400" id="my-cropper">
                                                        <input type="file" id="slim" name="slim[]">
                                                        <img src="<?php echo $cmsImagesFolder; ?>/<?php echo $cravingImage1; ?>" alt="<?php echo $cravingImage1; ?>">
                                                    </div>
                                                    <input value="<?php echo $cravingImage1; ?>" type="hidden" id="imgVal1" name="imgVal1">
                                                </div>
                                                <div class="col-lg-4 col-xs-12 mb-3">
                                                    <label class="form-label">Image #2</label>
                                                    <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="3:4" data-size="300,400" id="my-cropper">
                                                        <input type="file" id="slim" name="slim[]">
                                                        <img src="<?php echo $cmsImagesFolder; ?>/<?php echo $cravingImage2; ?>" alt="<?php echo $cravingImage2; ?>">
                                                    </div>
                                                    <input value="<?php echo $cravingImage2; ?>" type="hidden" id="imgVal2" name="imgVal2">
                                                    <small><em>Recommended Size:</em><br> 300px X 400px [or] 3:4 ratio</small>
                                                </div>
                                            </div>
                                            <div class="mt-2 d-flex justify-content-end">
                                                <button type="submit" id="submit" name="submit" class="btn btn-primary">Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                </div> 
                            </div>
                        <?php $c++; } ?>
                            <!-- Cuisine Slot #i End -->
                            
                           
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
