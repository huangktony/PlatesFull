<?php
    include('include-config.php');
    $pageTitle       = 'Chef Dashboard - Create Cooking Class';
    $buttonName      = 'Create';
    $tcmIDVal = 0; $tcmNameVal = $tcmMenuDetailsVal = $tcmImageVal = "";
    $tcmPerPersonChargeVal = $tcmMinimumSpendVal = $tcmCuisineVal = $tcmDurationVal = "";
    $tcmDietaryAttributesArr = $tcmBestPracticesArr = array();
    
    // slim - start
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
    // slim - end
    
    
    $dishDocumentsFolder               = '../dish-images/';

    if(isset($_POST['submit'])) {  
        //echo "<pre>"; print_r($_POST); exit; echo $_FILES["tcmImage"]["name"]; 
        $chefID               = $_SESSION['pfd-details']['userID'];
        $tcmID                = trim($_POST['tcmID']);
        $tcmName              = trim($_POST['tcmName']);
        $tcmName              = str_replace('"','\"',$tcmName);
        $tcmName              = str_replace("'","\'",$tcmName);
        $tcmMenuDetails       = trim($_POST['tcmMenuDetails']);
        $tcmMenuDetails       = str_replace('"','\"',$tcmMenuDetails);
        $tcmMenuDetails       = str_replace("'","\'",$tcmMenuDetails);

        $tcmIngredients       = trim($_POST['tcmIngredients']);
        $tcmIngredients       = str_replace('"','\"',$tcmIngredients);
        $tcmIngredients       = str_replace("'","\'",$tcmIngredients);

       // $tcmImage             = $_FILES['tcmImage']['name'];
       //  if(isset($_FILES["tcmImage"]["name"]) && $_FILES["tcmImage"]["name"] != "") {
       //   $tcmImageEpx   = explode(".", $_FILES["tcmImage"]["name"]);
       //   $tcmImage      = 'tcm-'.$chefID.'-'.rand('1000','9999').'.'.end($tcmImageEpx);
       //   move_uploaded_file($_FILES["tcmImage"]["tmp_name"], $dishDocumentsFolder . $tcmImage); 
       //  }
       // if(!isset($_FILES["tcmImage"]["name"]) || $_FILES["tcmImage"]["name"] == "") {
       //      $tcmImage      = trim($_POST['tcmImage1']); 
       //  }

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
        $newDP1 =  'tcm-'.$chefID.'-'.rand('1000','9999').'.'.$extension; 
        $newDP1 = preg_replace("/\s+/", "", $newDP1);
        // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
        compress_image($source_file1, $dishDocumentsFolder.$newDP1, 80);
        $chefImageArr[1] = $newDP1;    
    }
       if ($userDP1 == '') { $chefImageArr[1] = $_POST['imgVal1']; }
       $tcmImage = $chefImageArr[1];
        

        $tcmPerPersonCharge   = trim($_POST['tcmPerPersonCharge']);
        $tcmMinimumSpend      = trim($_POST['tcmMinimumSpend']);
        $tcmCuisine           = trim($_POST['tcmCuisine']);
        $tcmDuration          = trim($_POST['tcmDuration']);
        $tcmDietaryAttributes = json_encode($_POST['tcmDietaryAttributes'], TRUE);
        $tcmBestPractices     = json_encode($_POST['tcmBestPractices'], TRUE);

        $tcmActive            = 'Active';
        
        $tcmCreatedDate       = date('Y-m-d h:i:s'); 
        $tcmModifiedDate      = date('Y-m-d h:i:s'); 
        $tcmStatus            = 1;
        $tcmFlag              = 1;
        
        if($tcmID == 0) {
            $tcmInsertSql = $mysqli->query("INSERT INTO three_course_meal (chefID, tcmName, tcmMenuDetails,  tcmImage, tcmPerPersonCharge, tcmMinimumSpend, tcmCuisine, tcmDuration,  tcmActive, tcmCreatedDate, tcmModifiedDate, tcmStatus, tcmFlag) VALUES ('$chefID', '$tcmName', '$tcmMenuDetails',  '$tcmImage', '$tcmPerPersonCharge', '$tcmMinimumSpend', '$tcmCuisine', '$tcmDuration',  '$tcmActive', '$tcmCreatedDate', '$tcmModifiedDate', '$tcmStatus', '$tcmFlag') ");
            if($tcmInsertSql == true) {
                header("Location:cg-manage-3course-meal.php?insmsg=success"); exit;
            }
            if($tcmInsertSql == false) {
                header("Location:cg-manage-3course-meal.php?msg=failed"); exit;
            }
        }

        if($tcmID > 0) {
            $tcmUpdateSql = $mysqli->query("UPDATE three_course_meal SET chefID='$chefID', tcmName='$tcmName', tcmMenuDetails='$tcmMenuDetails', tcmIngredients='$tcmIngredients',  tcmImage='$tcmImage' , tcmPerPersonCharge='$tcmPerPersonCharge', tcmMinimumSpend='$tcmMinimumSpend', tcmCuisine='$tcmCuisine', tcmDuration='$tcmDuration', tcmDietaryAttributes='$tcmDietaryAttributes', tcmBestPractices='$tcmBestPractices' WHERE tcmID='$tcmID'");
            if($tcmUpdateSql == true) {
                header("Location:cg-manage-3course-meal.php?upmsg=success"); exit;
            }
            if($tcmUpdateSql == false) {
                header("Location:cg-manage-3course-meal.php?msg=failed"); exit;
            }
        }
    }


    if(isset($_GET['eid'])){
        $buttonName         = 'Update';
        $pageTitle          = 'Chef Dashboard - Update Cooking Class';
        $tcmIDVal    = $_GET['eid'];
        $tcmSql      = $mysqli->query("SELECT * FROM three_course_meal WHERE tcmID='$tcmIDVal'");
        $tcmSqlCount = mysqli_num_rows($tcmSql);
            if($tcmSqlCount == 1) {
                $tcmRow                  = mysqli_fetch_array($tcmSql);
                $tcmNameVal              = trim($tcmRow['tcmName']);
                $tcmMenuDetailsVal       = trim($tcmRow['tcmMenuDetails']);
                //$tcmIngredientsVal       = trim($tcmRow['tcmIngredients']);
                $tcmImageVal             = trim($tcmRow['tcmImage']); 
                $tcmPerPersonChargeVal   = trim($tcmRow['tcmPerPersonCharge']);
                $tcmMinimumSpendVal      = trim($tcmRow['tcmMinimumSpend']);
                $tcmCuisineVal           = trim($tcmRow['tcmCuisine']);
                $tcmDurationVal          = trim($tcmRow['tcmDuration']);
              //  $tcmDietaryAttributesArr = json_decode($tcmRow['tcmDietaryAttributes'], TRUE);
                //$tcmBestPracticesArr     = json_decode($tcmRow['tcmBestPractices'], TRUE);
                $tcmActive               = trim($tcmRow['tcmActive']);
            }
            if($tcmSqlCount == 0) {
                 header("Location:cg-manage-3course-meal.php?msg=noedit"); exit;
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

                <!-- Chef Create Cooking Class-->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h3 class="fw-semibold"><?php echo $buttonName; ?> Cooking Class</h3>
                                    </div>
                                    <div class="card-body">
                                        <form id="tcmform" class="needs-validation" name="tcmform" action="cg-create-3course-meal.php" method="POST" enctype="multipart/form-data" novalidate>
                                            <input type="hidden" id="tcmID" name="tcmID" value="<?php echo $tcmIDVal; ?>">
                                            <div class="row mb-3">
                                                <div class="col-lg-8 col-sm-12">
                                                    <label class="form-label">Cooking Class Name</label>
                                                    <input type="text" class="form-control" id="tcmName" name="tcmName" value="<?php echo $tcmNameVal; ?>" required/>
                                                </div>
                                                <div class="col-lg-4 col-sm-12 mb-3">
                                                    <label class="form-label">Cuisine</label>
                                                    <select id="" class="select2 form-select" id="tcmCuisine" name="tcmCuisine" required>
                                                        <option value="" selected disabled hidden></option>
                                                         <?php  $smDBName = 'sm_cuisines'; $smFieldPrefix = 'cuisines';
                                                        $fieldID  = $smFieldPrefix.'ID';
                                                        $fieldName = $smFieldPrefix.'Name';
                                                        $fieldFlag = $smFieldPrefix.'Flag'; 
                                                        $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                  while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                      $smFieldName = $erpsmEachTableRow[$fieldName];
                                                      $smFieldID = $erpsmEachTableRow[$fieldID]; ?>  
                                                <option value="<?php echo $smFieldID; ?>" <?php if($smFieldID == $tcmCuisineVal) { echo "Selected"; } ?>><?php echo $smFieldName; ?></option>
                                                <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4 col-sm-12 mb-3">
                                                    <label class="form-label">Per Person Charge (in USD)</label>
                                                    <input type="number" class="form-control" id="tcmPerPersonCharge" name="tcmPerPersonCharge" value="<?php echo $tcmPerPersonChargeVal; ?>" required/>
                                                </div>
                                                <div class="col-lg-4 col-sm-12 mb-3">
                                                    <label class="form-label">Minimum Spend (in USD)</label>
                                                    <input type="number" class="form-control" id="tcmMinimumSpend" name="tcmMinimumSpend" value="<?php echo $tcmMinimumSpendVal; ?>" required/>
                                                </div>
                                                <div class="col-lg-4 col-sm-12 mb-3">
                                                    <label class="form-label">Duration (in minutes)</label>
                                                    <input type="number" class="form-control" id="tcmDuration" name="tcmDuration" value="<?php echo $tcmDurationVal; ?>" required/>
                                                </div>
                                            </div>
                                            
                                            
                                            
                                            <div class="row mb-3">
                                                <div class="col-lg-4 col-sm-12 mb-3">
                                                    <label class="form-label">Cooking Class Image</label>
                                                    
                                                    <!--<input class="form-control" type="file" id="tcmImage" name="tcmImage" accept=".jpg, .png, .pdf">-->
                                                    <!--<input type="hidden" name="tcmImage1" id="tcmImage1" value="<?php echo $tcmImageVal; ?>">-->
                                                    <!--<a class="text-warning" target="_blank" href="<?php echo $dishDocumentsFolder; ?><?php echo $tcmImageVal; ?>"><?php echo $tcmImageVal; ?></a>-->
                                                    
                                                    <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="1:1" data-size="800,800" id="my-cropper">
                                                        <input type="file" id="slim" name="slim[]">
                                                        <?php if ($tcmImageVal != '') { ?> <img src="<?php echo $dishDocumentsFolder; ?>/<?php echo $tcmImageVal; ?>" alt="<?php echo $tcmImageVal; ?>"> <?php } ?>
                                                    </div>
                                                    <input type="hidden" id="imgVal1" name="imgVal1" value="<?php echo $tcmImageVal; ?>">
                                                    <small><em>Recommended Size:</em><br> 800px X 800px [or] 1:1 ratio</small>
                                                </div>
                                                <div class="col-lg-6 col-sm-12">
                                                    <label class="form-label">Cooking Class Details</label>
                                                    <textarea type="text" class="form-control" id="tcmMenuDetails" name="tcmMenuDetails" rows="6"><?php echo $tcmMenuDetailsVal; ?></textarea>
                                                </div>
                                            </div>
                                          
                                            <div class="mt-2 d-flex justify-content-end">
                                                <?php if(isset($_GET['eid'])) { ?>
                                                <button class="btn btn-label-secondary me-2" onclick="history.back()">Cancel</button>
                                                <?php } else { ?>
                                                <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                                <?php } ?>
                                                <button type="submit" id="submit" name="submit" class="btn btn-primary"><?php echo $buttonName; ?></button>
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
    <!---->
    
    <script>
      tinymce.init({
        selector: 'textarea#tcmIngredients',
        menubar: 'edit view format',
        plugins: 'lists',
        toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent removeformat'
      });
    </script>

    <!-- slim - start -->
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
    <!-- slim - end -->
    
    <script>
        (function () {
          'use strict'
        
          // Fetch all the forms we want to apply custom Bootstrap validation styles to
          var forms = document.querySelectorAll('.needs-validation')
        
          // Loop over them and prevent submission
          Array.prototype.slice.call(forms)
            .forEach(function (form) {
              form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                  event.preventDefault()
                  event.stopPropagation()
                }
        
                form.classList.add('was-validated')
              }, false)
            })
        })()
    </script>
    
</body>
</html>
