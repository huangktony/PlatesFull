<?php
    include('include-config.php');
    $pageTitle = 'Add Testimonial | Admin Dashboard'; 
    $buttonName = "Create";

    $testimonialIDVal = 0; 
    $testimonialProfileTitle = $testimonialPersonName = $testimonialTitle = "";
    $testimonialMessage = $testimonialRating = $testimonialImage =  ""; 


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
       // echo "<pre>"; print_r($_POST); exit;
        $userID                  = $_SESSION['pfd-details']['userID'];
        $testimonialID           = trim($_POST['testimonialID']);

        $testimonialPersonName   = trim($_POST['testimonialPersonName']);
        $testimonialPersonName   = str_replace('"','\"',$testimonialPersonName);
        $testimonialPersonName   = str_replace("'","\'",$testimonialPersonName);

        $testimonialProfileTitle = trim($_POST['testimonialProfileTitle']);
        $testimonialProfileTitle = str_replace('"','\"',$testimonialProfileTitle);
        $testimonialProfileTitle = str_replace("'","\'",$testimonialProfileTitle);

        $testimonialTitle        = trim($_POST['testimonialTitle']);
        $testimonialTitle        = str_replace('"','\"',$testimonialTitle);
        $testimonialTitle        = str_replace("'","\'",$testimonialTitle);

        $testimonialMessage      = trim($_POST['testimonialMessage']);
        $testimonialMessage      = str_replace('"','\"',$testimonialMessage);
        $testimonialMessage      = str_replace("'","\'",$testimonialMessage);

        $testimonialRating       = trim($_POST['testimonialRating']);

        $testimonialActive       = 'Online';
        $testimonialAddedBy      = $_SESSION['pfd-details']['userID'];
        $testimonialModifiedBy   = $_SESSION['pfd-details']['userID'];
        $testimonialCreatedDate  = date('Y-m-d h:i:s'); 
        $testimonialModifiedDate = date('Y-m-d h:i:s'); 
        $testimonialStatus       = 1;
        $testimonialFlag         = 1;

        if(isset($_POST['slim'])) { $a = $_POST['slim']; }
        $testimonialImageArr = array();
        $userDP1      = json_decode($a[0]);
        if($userDP1 != "") {
            foreach ($userDP1 as $idx => $stand) {
              $aa1[] = $stand;
            }
            $userImage1      = $aa1[1];
            $source_file1    = 'tmp/' . $userImage1;
            $extension       = end(explode(".", $userImage1));
            $newDP1          =  'testimonial-'.rand('1000','9999').'.'.$extension; 
            $newDP1          = preg_replace("/\s+/", "", $newDP1);
            compress_image($source_file1, $cmsImagesFolder.$newDP1, 80);
            $testimonialImageArr[1] = $newDP1;    
        }
        if($userDP1 == '') { $testimonialImageArr[1] = $_POST['imgVal1']; }
        $testimonialImage = $testimonialImageArr[1];

        if(isset($_POST['deleteImage']) && $_POST['deleteImage'] == 'yes') { $testimonialImage = ''; }
        
        if($testimonialID == 0) {
            $testimonialInsertSql = $mysqli->query("INSERT INTO testimonial (testimonialPersonName, testimonialProfileTitle, testimonialTitle, testimonialMessage, testimonialRating, testimonialImage, testimonialActive, testimonialAddedBy, testimonialModifiedBy, testimonialCreatedDate, testimonialModifiedDate, testimonialStatus, testimonialFlag) VALUES ('$testimonialPersonName', '$testimonialProfileTitle', '$testimonialTitle', '$testimonialMessage', '$testimonialRating' , '$testimonialImage', '$testimonialActive', '$testimonialAddedBy', '$testimonialModifiedBy', '$testimonialCreatedDate', '$testimonialModifiedDate', '$testimonialStatus', '$testimonialFlag') ");
            if($testimonialInsertSql == true) {
                header("Location:adm-manage-testimonials.php?insmsg=success"); exit;
            }
            if($testimonialInsertSql == false) {
                header("Location:adm-manage-testimonials.php?msg=failed"); exit;
            }
        }

        if($testimonialID > 0) {
            $testimonialUpdateSql = $mysqli->query("UPDATE testimonial SET testimonialPersonName='$testimonialPersonName', testimonialProfileTitle='$testimonialProfileTitle', testimonialTitle='$testimonialTitle', testimonialMessage='$testimonialMessage', testimonialRating='$testimonialRating',  testimonialImage='$testimonialImage' , testimonialModifiedBy='$testimonialModifiedBy' WHERE testimonialID='$testimonialID'");
            if($testimonialUpdateSql == true) {
                header("Location:adm-manage-testimonials.php?upmsg=success"); exit;
            }
            if($testimonialUpdateSql == false) {
                header("Location:adm-manage-testimonials.php?msg=failed"); exit;
            }
        }
    }


    if(isset($_GET['eid'])){
        $buttonName   = 'Update';
        $pageTitle    = 'Update Testimonial | Admin Dashboard';
        $testimonialIDVal    = $_GET['eid'];
        $testimonialSql      = $mysqli->query("SELECT * FROM testimonial WHERE testimonialID='$testimonialIDVal'");
        $testimonialSqlCount = mysqli_num_rows($testimonialSql);
            if($testimonialSqlCount == 1) {
                $testimonialRow          = mysqli_fetch_array($testimonialSql);
                $testimonialPersonName   = trim($testimonialRow['testimonialPersonName']);
                $testimonialProfileTitle = trim($testimonialRow['testimonialProfileTitle']);
                $testimonialTitle        = trim($testimonialRow['testimonialTitle']);
                $testimonialMessage      = trim($testimonialRow['testimonialMessage']);
                $testimonialRating       = trim($testimonialRow['testimonialRating']); 
                $testimonialImage        = trim($testimonialRow['testimonialImage']);
                $testimonialActive       = trim($testimonialRow['testimonialActive']);
            }
            if($testimonialSqlCount == 0) {
                 header("Location:adm-manage-testimonials.php?msg=noedit"); exit;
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
                    
                    <!-- Admin Dashboard -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-lg-6 col-sm-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h3 class="fw-semibold"><?php echo $buttonName; ?> Testimonials</h3>
                                    </div>
                                    <div class="card-body">
                                        <form id="smform" name="smform" action="adm-create-testimonial.php" method="POST">
                                              <input type="hidden" id="testimonialID" name="testimonialID" value="<?php echo $testimonialIDVal; ?>" required>
                                            <div class="row mb-3">
                                                <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Person Name</label>
                                                        <input type="text" class="form-control" id="testimonialPersonName" name="testimonialPersonName" value="<?php echo $testimonialPersonName; ?>" required>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Profile Title</label>
                                                        <input type="text" class="form-control" id="testimonialProfileTitle" name="testimonialProfileTitle"  value="<?php echo $testimonialProfileTitle; ?>" required>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Testimonial Title</label>
                                                        <input type="text" class="form-control" id="testimonialTitle" name="testimonialTitle"  value="<?php echo $testimonialTitle; ?>" required>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Testimonial Message</label>
                                                        <textarea type="text" class="form-control" id="" rows="5" id="testimonialMessage" name="testimonialMessage" required><?php echo $testimonialMessage; ?></textarea>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Rating</label>
                                                        <div class="input-box select">
                                                            <select type="text" class="select2 form-select" id="testimonialRating" name="testimonialRating" required>
                                                                <option value="">---</option>
                                                                <option value="5" <?php if($testimonialRating == 5) { echo 'selected'; } ?>>5 Stars</option>
                                                                <option value="4" <?php if($testimonialRating == 4) { echo 'selected'; } ?>>4 Stars</option>
                                                                <option value="3" <?php if($testimonialRating == 3) { echo 'selected'; } ?>>3 Stars</option>
                                                                <option value="2" <?php if($testimonialRating == 2) { echo 'selected'; } ?>>2 Stars</option>
                                                                <option value="1" <?php if($testimonialRating == 1) { echo 'selected'; } ?>>1 Star</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-6 mb-3">
                                                        <label class="form-label">Picture</label>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="1:1" data-size="300,300" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($testimonialImage != '') { ?> <img src="<?php echo $cmsImagesFolder; ?>/<?php echo $testimonialImage; ?>" alt="<?php echo $testimonialImage; ?>"> <?php } ?>
                                                        </div>
                                                        <input value="<?php echo $testimonialImage; ?>" type="hidden" id="imgVal1" name="imgVal1">
                                                        <small><em>Recommended Size:</em><br> 300px X 300px [or] 1:1 ratio</small>
                                                    </div>

                                                    <?php if(isset($_GET['eid']) && $testimonialImage != "") { ?>
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Delete Image?</label>
                                                        <input type="checkbox" id="deleteImage" name="deleteImage" value='yes'>
                                                    </div>
                                                   <?php } ?>

                                                </div>
                                            </div>
                                            <div class="mt-2 d-flex justify-content-end">
                                                <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                                <button type="submit" id="submit" name="submit" class="btn btn-primary"><?php echo $buttonName; ?></button>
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
