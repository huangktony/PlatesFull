<?php
    include('include-config.php');
    $pageTitle       = 'Admin Dashboard - Create Individual Dish';
    $buttonName      = 'Create';
    $idishIDVal = 0; $idishNameVal = $idishMenuDetailsVal =  $idishPriceVal = $idishIngredientsVal = $idishImageVal = "";
    $idishDishCategoryVal = $idishMinimumSpendVal = $idishCuisineVal = $idishDurationVal = "";
    $idishTypeVal =  $idishServingDetailsVal = $idishMinQtyVal = $idishMaxQtyVal = "";
    
    $idishDietaryAttributesArr = $idishBestPracticesArr = array();
    
    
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

    if(isset($_POST['submit'])) { 
      //  echo "<pre>"; print_r($_POST); exit;
         $chefID                 = trim($_POST['chefID']);
        $idishID             = trim($_POST['idishID']);
        $idishName           = trim($_POST['idishName']);
        $idishName           = str_replace('"','\"',$idishName);
        $idishName           = str_replace("'","\'",$idishName);

        $idishType           = trim($_POST['idishType']);
        $idishServingDetails = trim($_POST['idishServingDetails']);
        $idishServingDetails = str_replace('"','\"',$idishServingDetails);
        $idishServingDetails = str_replace("'","\'",$idishServingDetails);
        $idishPrice          =  trim($_POST['idishPrice']);
        $idishMinQty         = trim($_POST['idishMinQty']);
        $idishMaxQty         = trim($_POST['idishMaxQty']);

        $idishMenuDetails    = trim($_POST['idishMenuDetails']);
        $idishMenuDetails    = str_replace('"','\"',$idishMenuDetails);
        $idishMenuDetails    = str_replace("'","\'",$idishMenuDetails);

        $idishIngredients    = trim($_POST['idishIngredients']);
        $idishIngredients    = str_replace('"','\"',$idishIngredients);
        $idishIngredients    = str_replace("'","\'",$idishIngredients);

        //$idishImage             = $_FILES['idishID']['name'];
       //   if(isset($_FILES["idishImage"]["name"]) && $_FILES["idishImage"]["name"] != "") {
       //   $idishImageExp   = explode(".", $_FILES["idishImage"]["name"]);
       //   $idishImage      = 'idish-'.$chefID.'-'.rand('1000','9999').'.'.end($idishImageExp);
       //   move_uploaded_file($_FILES["idishImage"]["tmp_name"], $dishDocumentsFolder . $idishImage); 
       //  }
       // if(!isset($_FILES["idishImage"]["name"]) || $_FILES["idishImage"]["name"] == "") {
       //      $idishImage      = trim($_POST['idishImage1']); 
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
        $newDP1 =  'idish-'.$chefID.'-'.rand('1000','9999').'.'.$extension; 
        $newDP1 = preg_replace("/\s+/", "", $newDP1);
        // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
        compress_image($source_file1, $dishDocumentsFolder.$newDP1, 80);
        $chefImageArr[1] = $newDP1;    
    }
       if ($userDP1 == '') { $chefImageArr[1] = $_POST['imgVal1']; }
       $idishImage = $chefImageArr[1];
       

        $idishDishCategory      = trim($_POST['idishDishCategory']);
        $idishMinimumSpend      = 0; //trim($_POST['idishMinimumSpend']);
        $idishCuisine           = trim($_POST['idishCuisine']);
        $idishDuration          = trim($_POST['idishDuration']);
        if(isset($_POST['idishDietaryAttributes'])){ $idishDietaryAttributes = json_encode($_POST['idishDietaryAttributes'], TRUE); } 
        if(!isset($_POST['idishDietaryAttributes'])){ $idishDietaryAttributes = '';}
        if(isset($_POST['idishBestPractices'])) { $idishBestPractices = json_encode($_POST['idishBestPractices'], TRUE);}  
        if(!isset($_POST['idishBestPractices'])) { $idishBestPractices = ''; }

        $idishActive            = 'Active';
        $chefID                 = trim($_POST['chefID']);
        $idishCreatedDate       = date('Y-m-d h:i:s'); 
        $idishModifiedDate      = date('Y-m-d h:i:s'); 
        $idishStatus            = 1;
        $idishFlag              = 1;
        
        if($idishID == 0) {
            $idishInsertSql = $mysqli->query("INSERT INTO individual_dish (chefID, idishName, idishType, idishServingDetails, idishPrice, idishMinQty, idishMaxQty, idishMenuDetails, idishIngredients, idishImage, idishDishCategory, idishMinimumSpend, idishCuisine, idishDuration, idishDietaryAttributes, idishBestPractices, idishActive, idishCreatedDate, idishModifiedDate, idishStatus, idishFlag) VALUES ('$chefID', '$idishName', '$idishType', '$idishServingDetails', '$idishPrice' , '$idishMinQty', '$idishMaxQty', '$idishMenuDetails', '$idishIngredients', '$idishImage', '$idishDishCategory', '$idishMinimumSpend', '$idishCuisine', '$idishDuration', '$idishDietaryAttributes', '$idishBestPractices', '$idishActive', '$idishCreatedDate', '$idishModifiedDate', '$idishStatus', '$idishFlag') ");
            if($idishInsertSql == true) {
                header("Location:adm-individual-dish.php?insmsg=success"); exit;
            }
            if($idishInsertSql == false) {
                header("Location:adm-individual-dish.php?msg=failed"); exit;
            }
        }

        if($idishID > 0) {
            $idishUpdateSql = $mysqli->query("UPDATE individual_dish SET chefID='$chefID' , idishName='$idishName', idishType='$idishType', idishServingDetails='$idishServingDetails', idishPrice='$idishPrice', idishMinQty='$idishMinQty', idishMaxQty='$idishMaxQty', idishMenuDetails='$idishMenuDetails', idishIngredients='$idishIngredients', idishImage='$idishImage' , idishDishCategory='$idishDishCategory', idishMinimumSpend='$idishMinimumSpend', idishCuisine='$idishCuisine', idishDuration='$idishDuration', idishDietaryAttributes='$idishDietaryAttributes', idishBestPractices='$idishBestPractices' WHERE idishID='$idishID'");
            if($idishUpdateSql == true) {
                header("Location:adm-individual-dish.php?upmsg=success"); exit;
            }
            if($idishUpdateSql == false) {
                header("Location:adm-individual-dish.php?msg=failed"); exit;
            }
        }
    }

$idishBestPracticesArr = array();

    if(isset($_GET['eid'])){
        $buttonName         = 'Update';
        $pageTitle          = 'Admin Dashboard - Update Individual Dish';
        $idishIDVal    = $_GET['eid'];
        $idishSql      = $mysqli->query("SELECT * FROM individual_dish WHERE idishID='$idishIDVal'");
        $idishSqlCount = mysqli_num_rows($idishSql);
            if($idishSqlCount == 1) {
             $idishRow               = mysqli_fetch_array($idishSql);
             $chefIDVal              = $idishRow['chefID'];
             $idishNameVal           = $idishRow['idishName'];

             $idishTypeVal           = trim($idishRow['idishType']);
             $idishServingDetailsVal = trim($idishRow['idishServingDetails']);
             $idishPriceVal          =  trim($idishRow['idishPrice']);
             $idishMinQtyVal         = trim($idishRow['idishMinQty']);
             $idishMaxQtyVal         = trim($idishRow['idishMaxQty']);

             $idishMenuDetailsVal    = trim($idishRow['idishMenuDetails']);
             $idishIngredientsVal    = trim($idishRow['idishIngredients']);
             $idishImageVal          = $idishRow['idishImage']; 
             $idishDishCategoryVal   = trim($idishRow['idishDishCategory']);
             $idishMinimumSpendVal   = $idishRow['idishMinimumSpend'];
             $idishCuisineVal        = trim($idishRow['idishCuisine']);
             $idishDurationVal       = $idishRow['idishDuration'];
                if($idishRow['idishDietaryAttributes'] != '') { $idishDietaryAttributesArr = json_decode($idishRow['idishDietaryAttributes'], TRUE); }
                if($idishRow['idishBestPractices'] != '') { $idishBestPracticesArr = json_decode($idishRow['idishBestPractices'], TRUE); }
                $idishActive               = trim($idishRow['idishActive']);
            }
            if($idishSqlCount == 0) {
                 header("Location:adm-individual-dish.php?msg=noedit"); exit;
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
                            <div class="col-lg-12 col-sm-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h3 class="fw-semibold"><?php echo $buttonName; ?> Individual Dish</h3>
                                    </div>
                                    <div class="card-body">
                                            <form class="needs-validation" id="idishform" name="idishform" action="adm-create-individual-dish.php" method="POST" enctype="multipart/form-data" novalidate>
                                            <input type="hidden" id="idishID" name="idishID" value="<?php echo $idishIDVal; ?>">
                                            <div class="row mb-3">

                                                <div class="col-lg-3 col-sm-12 mb-3">
                                                    <label class="form-label">Chef</label>
                                                    <select id="" class="select2 form-select" id="chefID" name="chefID" required>
                                                        <option value="" selected disabled hidden></option>
                                                         <?php  $chefSql = $mysqli->query("SELECT * FROM ppl_chef WHERE chefRegisterDone=1 AND chefActive='Active' AND chefFlag=1 ORDER BY chefFirstName");
                                                                    while($chefRow = mysqli_fetch_array($chefSql)) {
                                                                    $chefID           = trim($chefRow['chefID']);
                                                                    $chefUniqueID     = trim($chefRow['chefUniqueID']);
                                                                    $chefUsername     = trim($chefRow['chefUsername']);
                                                                    $chefUsername     = trim($chefRow['chefEmail']); 
                                                                    $chefFirstName    = trim($chefRow['chefFirstName']); 
                                                                    $chefLastName     = trim($chefRow['chefLastName']);  ?>  
                                                <option value="<?php echo $chefID; ?>" <?php if($chefID == $chefIDVal) { echo "Selected"; } ?>><?php echo $chefFirstName; ?> <?php echo $chefLastName; ?></option>
                                                <?php } ?>
                                                    </select>
                                                </div>

                                                <div class="col-lg-6 col-sm-12">
                                                    <label class="form-label">Dish Name</label>
                                                    <input type="text" class="form-control" id="idishName" name="idishName" value="<?php echo $idishNameVal; ?>" required/>
                                                </div>
                                                <div class="col-lg-3 col-sm-12">
                                                    <label class="form-label">Preparation Type</label>
                                                    <div class="col mt-2">
                                                        <div class="form-check form-check-inline">
                                                            <input name="idishType" class="form-check-input" type="radio"  id="idishPrepTypeQty" <?php if($idishTypeVal == 'Quantity') { echo 'checked'; } ?> value="Quantity" required/>
                                                            <label class="form-check-label" for="idishPrepTypeQty">Quantity</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input name="idishType" class="form-check-input" type="radio" id="idishPrepTypeServing" <?php if($idishTypeVal == 'Servings') { echo 'checked'; } ?> value="Servings"/>
                                                            <label class="form-check-label" for="idishPrepTypeServing">Servings</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <!-- added on 18/8 - delete this comment once done-->
                                                <div class="col-lg-3 col-sm-12">
                                                    <label class="form-label">Dish Price (in USD)</label>
                                                    <input type="number" class="form-control" id="idishPrice" name="idishPrice" value="<?php echo $idishPriceVal; ?>" required/>
                                                </div>
                                                <div class="col-lg-3 col-sm-12">
                                                    <label class="form-label">Serves Upto</label>
                                                    <input type="number" class="form-control" id="idishServingDetails" name="idishServingDetails" value="<?php echo $idishServingDetailsVal; ?>" required/>
                                                </div>
                                                <div class="col-lg-3 col-sm-12">
                                                    <label class="form-label">Minimum Order Quantity</label>
                                                    <input type="number" class="form-control" id="idishMinQty" name="idishMinQty" value="<?php echo $idishMinQtyVal; ?>" required/>
                                                </div>
                                                <div class="col-lg-3 col-sm-12">
                                                    <label class="form-label">Maximum Order Quantity</label>
                                                    <input type="number" class="form-control" id="idishMaxQty" name="idishMaxQty" value="<?php echo $idishMaxQtyVal; ?>" required/>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4 col-sm-12 mb-3">
                                                    <label class="form-label">Dish Category</label>
                                                    <select id="" class="select2 form-select" id="idishDishCategory" name="idishDishCategory" required>
                                                        <option value="" selected disabled hidden></option>
                                                         <?php  $smDBName = 'sm_dish_category'; $smFieldPrefix = 'dishcategory';
                                                        $fieldID  = $smFieldPrefix.'ID';
                                                        $fieldName = $smFieldPrefix.'Name';
                                                        $fieldFlag = $smFieldPrefix.'Flag'; 
                                                        $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                  while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                      $smFieldName = $erpsmEachTableRow[$fieldName];
                                                      $smFieldID = $erpsmEachTableRow[$fieldID]; ?>  
                                                <option value="<?php echo $smFieldID; ?>" <?php if($smFieldID == $idishDishCategoryVal) { echo "Selected"; } ?>><?php echo $smFieldName; ?></option>
                                                <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="col-lg-4 col-sm-12 mb-3">
                                                    <label class="form-label">Cuisine</label>
                                                    <select id="" class="select2 form-select" id="idishCuisine" name="idishCuisine" required>
                                                        <option value="" selected disabled hidden></option>
                                                         <?php  $smDBName = 'sm_cuisines'; $smFieldPrefix = 'cuisines';
                                                        $fieldID  = $smFieldPrefix.'ID';
                                                        $fieldName = $smFieldPrefix.'Name';
                                                        $fieldFlag = $smFieldPrefix.'Flag'; 
                                                        $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                  while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                      $smFieldName = $erpsmEachTableRow[$fieldName];
                                                      $smFieldID = $erpsmEachTableRow[$fieldID]; ?>  
                                                <option value="<?php echo $smFieldID; ?>" <?php if($smFieldID == $idishCuisineVal) { echo "Selected"; } ?>><?php echo $smFieldName; ?></option>
                                                <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="col-lg-4 col-sm-12 mb-3">
                                                    <label class="form-label">Duration (in minutes)</label>
                                                    <input type="number" class="form-control" id="idishDuration" name="idishDuration" value="<?php echo $idishDurationVal; ?>" required/>
                                                </div>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-lg-6 col-sm-12 mb-3">
                                                    <label for="idishDietaryAttributes" class="form-label">Dietary Attributes</label>
                                                    <select id="idishDietaryAttributes" name="idishDietaryAttributes[]" class="selectpicker w-100" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" required>
                                                        <?php
                                                        $smDBName = 'sm_dietary_attributes'; $smFieldPrefix = 'dietaryattributes';
                                                        $fieldID  = $smFieldPrefix.'ID';
                                                        $fieldName = $smFieldPrefix.'Name';
                                                        $fieldFlag = $smFieldPrefix.'Flag'; 
                                                        $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                        while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                            $smFieldName = $erpsmEachTableRow[$fieldName];
                                                            $smFieldID = $erpsmEachTableRow[$fieldID]; ?>
                                                        <option value="<?php echo $smFieldID; ?>" <?php if(in_array($smFieldID, $idishDietaryAttributesArr)) { echo "Selected"; } ?>><?php echo $smFieldName; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="col-lg-6 col-sm-12 mb-3">
                                                    <label for="idishBestPractices" class="form-label">Best Practices</label>
                                                    <select id="idishBestPractices" name="idishBestPractices[]" class="selectpicker w-100" data-style="btn-default" multiple data-icon-base="ti" data-tick-icon="ti-check text-primary" required>
                                                        <?php
                                                        $smDBName = 'sm_best_practices'; $smFieldPrefix = 'bestpractice';
                                                        $fieldID  = $smFieldPrefix.'ID';
                                                        $fieldName = $smFieldPrefix.'Name';
                                                        $fieldFlag = $smFieldPrefix.'Flag'; 
                                                        $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                                                        while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                            $smFieldName = $erpsmEachTableRow[$fieldName];
                                                            $smFieldID = $erpsmEachTableRow[$fieldID]; ?>
                                                        <option value="<?php echo $smFieldID; ?>" <?php if(in_array($smFieldID, $idishBestPracticesArr)) { echo "Selected"; } ?>><?php echo $smFieldName; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            
                                            <div class="row mb-3">
                                                <div class="col-lg-4 col-sm-12 mb-3">
                                                    <label class="form-label">Dish Image</label>
                                                    <!--<input class="form-control" type="file" id="idishImage" name="idishImage" accept=".jpg, .png, .pdf">-->
                                                    <!--<input type="hidden" name="idishImage1" id="idishImage1" value="<?php echo $idishImageVal; ?>">-->
                                                    <!--<a class="text-warning" target="_blank" href="<?php echo $dishDocumentsFolder; ?><?php echo $idishImageVal; ?>"><?php echo $idishImageVal; ?></a>-->
                                                    <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="1:1" data-size="800,800" id="my-cropper">
                                                        <input type="file" id="slim" name="slim[]">
                                                        <?php if ($idishImageVal != '') { ?> <img src="<?php echo $dishDocumentsFolder; ?>/<?php echo $idishImageVal; ?>" alt="<?php echo $idishImageVal; ?>"> <?php } ?>
                                                    </div>
                                                    <input type="hidden" id="imgVal1" name="imgVal1" value="<?php echo $idishImageVal; ?>">
                                                    <small><em>Recommended Size:</em><br> 800px X 800px [or] 1:1 ratio</small>
                                                </div>
                                                <div class="col-lg-8 col-sm-12">
                                                    <label class="form-label">Menu Ingredients</label>
                                                    <textarea type="text" class="form-control" id="idishIngredients" name="idishIngredients" rows="8"><?php echo $idishIngredientsVal; ?></textarea>
                                                </div>
                                                <div class="col-lg-6 col-sm-12">
                                                    <label class="form-label">Menu Details</label>
                                                    <textarea type="text" class="form-control" id="idishMenuDetails" name="idishMenuDetails" rows="6"><?php echo $idishMenuDetailsVal; ?></textarea>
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
    
    <script>
      tinymce.init({
        selector: 'textarea#idishIngredients',
        menubar: 'edit view format',
        plugins: 'lists',
        toolbar: 'undo redo | blocks | ' + 'bold italic | alignleft aligncenter ' + 'alignright alignjustify | bullist numlist outdent indent | ' + 'removeformat'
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
