<?php
    include('include-config.php');
    $pageTitle            = 'Admin Dashboard - Create Party Package';
    $buttonName           = 'Create';
    $partymenuIDVal       = 0; 

    $chefIDVal = $chefUniqueIDVal = "";  $partymenuNameVal = $partymenuCuisineVal = $partymenuMinimumSpendVal = "";
    $partymenuPerPersonChargeVal =  $partymenuPerPersonStartingVal = $partymenuDurationVal = ""; 
    $partymenuDietaryAttributesArr = $partymenuBestPracticesArr = array();

    $partymenuUniqueIDVal = substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,8);
        $partymenuUniqueIDVal = strtolower($partymenuUniqueIDVal);
    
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
    
    
    $partyMenuDocumentsFolder  = '../dish-images/';

    if(isset($_POST['submit'])) {  
       // echo "<pre>"; print_r($_POST);  echo $_FILES["partymenuImage"]["name"];  exit;

        $chefID            = trim($_POST['chefID']);
        $chefSql           = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
        $chefRow           = mysqli_fetch_array($chefSql);
        $chefUniqueID      = $chefRow['chefUniqueID'];

        $partymenuID       = trim($_POST['partymenuID']);
        $partymenuUniqueID = trim($_POST['partymenuUniqueID']);

        $partymenuName     = trim($_POST['partymenuName']);
        $partymenuName     = str_replace('"','\"',$partymenuName);
        $partymenuName     = str_replace("'","\'",$partymenuName);

        

        $partymenuDetails  = trim($_POST['partymenuDetails']);
        $partymenuDetails  = str_replace('"','\"',$partymenuDetails);
        $partymenuDetails  = str_replace("'","\'",$partymenuDetails);
        
        $partymenuImageArr = array();
        if(isset($_POST['slim'])) { $a = $_POST['slim']; }
        
        $userDP1 = json_decode($a[0]);
        if($userDP1 != "") {
            foreach ($userDP1 as $idx => $stand) {
                $aa1[] = $stand;
            }
            $userImage1 = $aa1[1];
            $source_file1 = 'tmp/' . $userImage1;
            $extension = end(explode(".", $userImage1));
            $newDP1 =  'partymenu-img1-'.$partymenuUniqueID.'-'.rand('1000','9999').'.'.$extension; 
            $newDP1 = preg_replace("/\s+/", "", $newDP1);
            // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
            compress_image($source_file1, $partyMenuDocumentsFolder.$newDP1, 80);
            $partymenuImageArr[1] = $newDP1;
        }
        if ($userDP1 == '') { $partymenuImageArr[1] = $_POST['imgVal1']; }
        
        $userDP2 = json_decode($a[1]);
        if($userDP2 != "") {
            foreach ($userDP2 as $idx => $stand) {
                $aa2[] = $stand;
            }
            $userImage2 = $aa2[1];
            $source_file2 = 'tmp/' . $userImage2;
            $extension = end(explode(".", $userImage2));
            $newDP2 =  'partymenu-img2-'.$partymenuUniqueID.'-'.rand('1000','9999').'.'.$extension; 
            $newDP2 = preg_replace("/\s+/", "", $newDP2);
            // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
            compress_image($source_file2, $partyMenuDocumentsFolder.$newDP2, 80);
            $partymenuImageArr[2] = $newDP2;
        }
        if ($userDP2 == '') { $partymenuImageArr[2] = $_POST['imgVal2']; }
        
        $userDP3 = json_decode($a[2]);
        if($userDP3 != "") {
            foreach ($userDP3 as $idx => $stand) {
                $aa3[] = $stand;
            }
            $userImage3 = $aa3[1];
            $source_file3 = 'tmp/' . $userImage3;
            $extension = end(explode(".", $userImage3));
            $newDP3 =  'partymenu-img3-'.$partymenuUniqueID.'-'.rand('1000','9999').'.'.$extension; 
            $newDP3 = preg_replace("/\s+/", "", $newDP3);
            // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
            compress_image($source_file3, $partyMenuDocumentsFolder.$newDP3, 80);
            $partymenuImageArr[3] = $newDP3;    
        }
        if ($userDP3 == '') { $partymenuImageArr[3] = $_POST['imgVal3']; }
        
        $userDP4 = json_decode($a[3]);
        if($userDP4 != "") {
            foreach ($userDP4 as $idx => $stand) {
                $aa4[] = $stand;
            }
            $userImage4 = $aa4[1];
            $source_file4 = 'tmp/' . $userImage4;
            $extension = end(explode(".", $userImage4));
            $newDP4 =  'partymenu-img4-'.$partymenuUniqueID.'-'.rand('1000','9999').'.'.$extension; 
            $newDP4 = preg_replace("/\s+/", "", $newDP4);
            // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
            compress_image($source_file4, $partyMenuDocumentsFolder.$newDP4, 80);
            $partymenuImageArr[4] = $newDP4;    
        }
        if ($userDP4 == '') { $partymenuImageArr[4] = $_POST['imgVal4']; }

        $userDP5 = json_decode($a[4]);
        if($userDP5 != "") {
            foreach ($userDP5 as $idx => $stand) {
                $aa5[] = $stand;
            }
            $userImage5 = $aa5[1];
            $source_file5 = 'tmp/' . $userImage5;
            $extension = end(explode(".", $userImage5));
            $newDP5 =  'partymenu-img5-'.$partymenuUniqueID.'-'.rand('1000','9999').'.'.$extension; 
            $newDP5 = preg_replace("/\s+/", "", $newDP5);
            // rename($source_file, $destination_path . pathinfo($source_file, PATHINFO_BASENAME));
            compress_image($source_file5, $partyMenuDocumentsFolder.$newDP5, 80);
            $partymenuImageArr[5] = $newDP5;    
        }
        if ($userDP5 == '') { $partymenuImageArr[5] = $_POST['imgVal5']; }


        // if($partymenuImageArr[1] == '' && $partymenuImageArr[2] == '' && $partymenuImageArr[3] == '' && $partymenuImageArr[4] == '' && $partymenuImageArr[5] == '') {
        
        // }

        $partymenuImages = json_encode($partymenuImageArr, TRUE);

        $partymenuPerPersonCharge   = 0;
        $partymenuMinimumSpend      = trim($_POST['partymenuMinimumSpend']);
        $partymenuPerPersonStarting = 0; //trim($_POST['partymenuPerPersonStarting']);
        $partymenuDuration          = trim($_POST['partymenuDuration']);

        $partymenuWaitStaffRequiredFrom = trim($_POST['partymenuWaitStaffRequiredFrom']);
            $partymenuWaitStaffCharge       = trim($_POST['partymenuWaitStaffCharge']);

        $partymenuDietaryAttributes = ' ';
        $partymenuBestPractices     = ' ';
        $partyBillingType           ='Event';

        $partymenuActiveStatus      = 'Active';

        $partymenuModified          = 'Chef';
        $partymenuAddedBy           = $_SESSION['pfd-details']['userID'];
        $partymenuModifiedBy        = $_SESSION['pfd-details']['userID'];
        
        $partymenuCreatedDate       = date('Y-m-d h:i:s'); 
        $partymenuModifiedDate      = date('Y-m-d h:i:s'); 
        $partymenuStatus            = 1;
        $partymenuFlag              = 1;

        $partymenuCustomizable = 0;


        if($partymenuID == 0) {
            $partymenuInsertSql = $mysqli->query("INSERT INTO party_menu (partymenuUniqueID, chefID, chefUniqueID, partymenuName,  partymenuDetails, partymenuImages, partymenuPerPersonCharge, partymenuMinimumSpend, partymenuPerPersonStarting, partymenuDuration, partymenuWaitStaffRequiredFrom, partymenuWaitStaffCharge ,partymenuDietaryAttributes, partymenuBestPractices, partymenuCustomizable, partymenuActiveStatus, partymenuModified, partymenuAddedBy, partymenuModifiedBy, partymenuCreatedDate, partymenuModifiedDate, partymenuStatus, partymenuFlag, party_billing_type) VALUES ('$partymenuUniqueID', '$chefID', '$chefUniqueID', '$partymenuName', '$partymenuDetails', '$partymenuImages', '$partymenuPerPersonCharge', '$partymenuMinimumSpend', '$partymenuPerPersonStarting', '$partymenuDuration', '$partymenuWaitStaffRequiredFrom', '$partymenuWaitStaffCharge', '$partymenuDietaryAttributes', '$partymenuBestPractices', '$partymenuCustomizable', '$partymenuActiveStatus', '$partymenuModified', '$partymenuAddedBy', '$partymenuModifiedBy', '$partymenuCreatedDate', '$partymenuModifiedDate', '$partymenuStatus', '$partymenuFlag, $partyBillingType') ");

            if($partymenuInsertSql == true) {
                
                header("Location:adm-manage-party-helper-packages.php?insmsg=success&pmuid=$partymenuUniqueID"); exit;
            }
            if($partymenuInsertSql == false) {
                header("Location:adm-manage-party-helper.php?msg=failed"); exit;
            }
        }

        if($partymenuID > 0) {
            $partymenuUpdateSql = $mysqli->query("UPDATE party_menu SET chefID='$chefID', chefUniqueID='$chefUniqueID', partymenuName='$partymenuName',  partymenuDetails='$partymenuDetails', partymenuImages='$partymenuImages', partymenuPerPersonCharge='$partymenuPerPersonCharge', partymenuMinimumSpend='$partymenuMinimumSpend', partymenuPerPersonStarting='$partymenuPerPersonStarting', partymenuDuration='$partymenuDuration', partymenuWaitStaffRequiredFrom='$partymenuWaitStaffRequiredFrom', partymenuWaitStaffCharge='$partymenuWaitStaffCharge', partymenuDietaryAttributes='$partymenuDietaryAttributes', partymenuBestPractices='$partymenuBestPractices', partymenuCustomizable='$partymenuCustomizable' WHERE partymenuID='$partymenuID'");
            
            $partymenuUpdateSql1 = $mysqli->query("UPDATE party_menu_course SET chefID='$chefID', chefUniqueID='$chefUniqueID' WHERE partymenuID='$partymenuID'");
            $partymenuUpdateSql2 = $mysqli->query("UPDATE party_menu_dish SET chefID='$chefID', chefUniqueID='$chefUniqueID' WHERE partymenuID='$partymenuID'");

            if($partymenuUpdateSql == true) {
                $partymenuUniqueIDStartsAt  = $partymenuUniqueID;
                include('include-party-menu-starts-at.php');
                header("Location:adm-manage-party-helper-packages.php?uppmmsg=success&pmuid=$partymenuUniqueID"); exit;
            }
            if($partymenuUpdateSql == false) {
                header("Location:adm-manage-party-helper.php?msg=failed"); exit;
            }
        }
    }


    if(isset($_GET['pmuid'])){
        $buttonName         = 'Update';
        $pageTitle          = 'Chef Dashboard - Update Party Packages';
        $partymenuUniqueIDVal     = $_GET['pmuid'];
        $partymenuSql       = $mysqli->query("SELECT * FROM party_menu WHERE partymenuUniqueID='$partymenuUniqueIDVal'");
        $partymenuSqlCount  = mysqli_num_rows($partymenuSql);
            if($partymenuSqlCount == 1) {
              $partymenuRow        = mysqli_fetch_array($partymenuSql);
              $partymenuIDVal      = trim($partymenuRow['partymenuID']);
               $chefIDVal      = trim($partymenuRow['chefID']);
              $partymenuNameVal    = trim($partymenuRow['partymenuName']);
              $partymenuCuisineVal = trim($partymenuRow['partymenuCuisine']);
              $partymenuDetailsVal = trim($partymenuRow['partymenuDetails']);

              $partymenuImagesVal  = json_decode($partymenuRow['partymenuImages'], TRUE);
              $partymenuImageVal1  =  $partymenuImagesVal[1];
              $partymenuImageVal2  =  $partymenuImagesVal[2];
              $partymenuImageVal3  =  $partymenuImagesVal[3];
              $partymenuImageVal4  =  $partymenuImagesVal[4];
              $partymenuImageVal5  =  $partymenuImagesVal[5];

              $partymenuPerPersonChargeVal   = trim($partymenuRow['partymenuPerPersonCharge']);
              $partymenuMinimumSpendVal      = trim($partymenuRow['partymenuMinimumSpend']);
              $partymenuPerPersonStartingVal = trim($partymenuRow['partymenuPerPersonStarting']);
              $partymenuDurationVal          = trim($partymenuRow['partymenuDuration']);

              $partymenuWaitStaffRequiredFromVal = trim($partymenuRow['partymenuWaitStaffRequiredFrom']);
              $partymenuWaitStaffChargeVal       = trim($partymenuRow['partymenuWaitStaffCharge']);

              $partymenuDietaryAttributesArr = json_decode($partymenuRow['partymenuDietaryAttributes'], TRUE);
              $partymenuBestPracticesArr     = json_decode($partymenuRow['partymenuBestPractices'], TRUE);
              $partymenuActiveStatus         = trim($partymenuRow['partymenuActiveStatus']);
              $partymenuCustomizableVal = $partymenuRow['partymenuCustomizable'];
            }
            if($partymenuSqlCount == 0) {
                 header("Location:adm-manage-party-helper.php?msg=noedit"); exit;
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

                        <h5 class="mb-4">Step #1 of 3:
                            <span class="float-end"><a href="adm-manage-party-helper.php">
                                <i class="menu-icon tf-icons ti ti-arrow-back-up-double me-0"></i> <b><u>back to listing</u></b></a>
                            </span>
                        </h5>

                        <div class="row">
                            <div class="col-lg-12 col-sm-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h3 class="fw-semibold"><?php echo $buttonName; ?> Party Package</h3>
                                    </div>
                                    <div class="card-body">
                                             <form id="pmform" class="needs-validation" name="pmform" action="adm-create-party-helper.php" method="POST" enctype="multipart/form-data" novalidate>
                                            <input type="hidden" id="partymenuID" name="partymenuID" value="<?php echo $partymenuIDVal; ?>">
                                             <input type="hidden" id="partymenuUniqueID" name="partymenuUniqueID" value="<?php echo $partymenuUniqueIDVal; ?>">
                                            <div class="row mb-3">
                                                <div class="col-lg-3 col-sm-12 mb-3">
                                                    <label class="form-label">Chef</label>
                                                    <select id="" class="select2 form-select" id="chefID" name="chefID" required>
                                                        <option value="" selected disabled hidden></option>
                                                         <?php  $chefSql = $mysqli->query("SELECT * FROM ppl_chef WHERE chefRegisterDone=1 AND chefActive='Active' AND chefFlag=1 AND chefInterestedIn='Party Helper' ORDER BY chefFirstName");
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
                                                <div class="col-lg-4 col-sm-12">
                                                    <label class="form-label">Name of Party Package</label>
                                                    <input type="text" class="form-control" id="partymenuName" name="partymenuName" value="<?php echo $partymenuNameVal; ?>" required />
                                                </div>
                                               
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3 col-sm-12 mb-3">
                                                    <!-- This should be shown by default as the total cost and should be increased only if the calculated price goes beyond it -->
                                                    <label class="form-label">Minimum Spend for the event (in USD)</label>
                                                    <input type="number" class="form-control" id="partymenuMinimumSpend" name="partymenuMinimumSpend" value="<?php echo $partymenuMinimumSpendVal; ?>" required />
                                                    <div style="font-size: 12px;" class="alert alert-light">
                                                        <i class="menu-icon tf-icons ti ti-info-triangle"></i> Minimum charge for you to accept the order
                                                    </div>
                                                </div>
                                                
                                                <div class="col-lg-3 col-sm-12 mb-3">
                                                    <label class="form-label">Helping Assistant required from</label>
                                                    <input type="number" class="form-control"id="partymenuWaitStaffRequiredFrom" name="partymenuWaitStaffRequiredFrom" value="<?php echo $partymenuWaitStaffRequiredFromVal; ?>" required />
                                                    <div style="font-size: 12px;" class="alert alert-light">
                                                        <i class="menu-icon tf-icons ti ti-info-triangle"></i> The number of guests after which Helping Assistant support is needed.
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-sm-12 mb-3">
                                                    <label class="form-label">Helping Assistant charge (in USD)</label>
                                                    <input type="number" class="form-control" id="partymenuWaitStaffCharge" name="partymenuWaitStaffCharge" value="<?php echo $partymenuWaitStaffChargeVal; ?>" required />
                                                    <div style="font-size: 12px;" class="alert alert-light">
                                                        <i class="menu-icon tf-icons ti ti-info-triangle"></i> Indicates the cost associated with hiring Helping Assistant. This gets added to the total cost to a customer.
                                                    </div>
                                                </div>
                                                
                                            </div>

                                            <div class="row">
                                                <div class="col-lg-3 col-sm-12 mb-3">
                                                    <label class="form-label">Starting at (in USD) - system calculated</label>
                                                    <input type="number" class="form-control"id="partymenuPerPersonStarting" name="partymenuPerPersonStarting" value="<?php echo $partymenuPerPersonStartingVal; ?>" readonly />
                                                </div>
                                                <div class="col-lg-3 col-sm-12 mb-3">
                                                    <label class="form-label">Event Duration (in minutes)</label>
                                                    <input type="number" class="form-control" id="partymenuDuration" name="partymenuDuration" value="<?php echo $partymenuDurationVal; ?>" required />
                                                </div>
                                            </div>

                                            
                                            
                                            <div class="row mb-3">
                                                <div class="col-lg-2 col-sm-12 mb-3">
                                                    <label class="form-label">Party Package Image</label>
                                                    <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="1:1" data-size="600,600" id="my-cropper">
                                                        <input type="file" id="slim" name="slim[]">
                                                        <?php if ($partymenuImageVal1 != '') { ?> <img src="<?php echo $partyMenuDocumentsFolder; ?><?php echo $partymenuImageVal1; ?>" alt="<?php echo $partymenuImageVal1; ?>"> <?php } ?>
                                                    </div>
                                                    <input type="hidden" id="imgVal1" name="imgVal1" value="<?php echo $partymenuImageVal1; ?>">
                                                    <small><em>Recommended Size:</em><br> 600px X 600px [or] 1:1 ratio</small>
                                                </div>
                                                <div class="col-lg-2 col-sm-12 mb-3">
                                                    <label class="form-label">Party Package Image</label>
                                                    <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="1:1" data-size="600,600" id="my-cropper">
                                                        <input type="file" id="slim" name="slim[]">
                                                         <?php if ($partymenuImageVal2 != '') { ?> <img src="<?php echo $partyMenuDocumentsFolder; ?><?php echo $partymenuImageVal2; ?>" alt="<?php echo $partymenuImageVal2; ?>"> <?php } ?>
                                                    </div>
                                                    <input type="hidden" id="imgVal1" name="imgVal2" value="<?php echo $partymenuImageVal2; ?>">
                                                    <small><em>Recommended Size:</em><br> 600px X 600px [or] 1:1 ratio</small>
                                                </div>
                                                <div class="col-lg-2 col-sm-12 mb-3">
                                                    <label class="form-label">Party Package Image</label>
                                                    <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="1:1" data-size="600,600" id="my-cropper">
                                                        <input type="file" id="slim" name="slim[]">
                                                          <?php if ($partymenuImageVal3 != '') { ?> <img src="<?php echo $partyMenuDocumentsFolder; ?><?php echo $partymenuImageVal3; ?>" alt="<?php echo $partymenuImageVal3; ?>"> <?php } ?>
                                                    </div>
                                                    <input type="hidden" id="imgVal1" name="imgVal3" value="<?php echo $partymenuImageVal3; ?>">
                                                    <small><em>Recommended Size:</em><br> 600px X 600px [or] 1:1 ratio</small>
                                                </div>
                                                <div class="col-lg-2 col-sm-12 mb-3">
                                                    <label class="form-label">Party Package Image</label>
                                                    <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="1:1" data-size="600,600" id="my-cropper">
                                                        <input type="file" id="slim" name="slim[]">
                                                          <?php if ($partymenuImageVal4 != '') { ?> <img src="<?php echo $partyMenuDocumentsFolder; ?><?php echo $partymenuImageVal4; ?>" alt="<?php echo $partymenuImageVal4; ?>"> <?php } ?>
                                                    </div>
                                                    <input type="hidden" id="imgVal1" name="imgVal4" value="<?php echo $partymenuImageVal4; ?>">
                                                    <small><em>Recommended Size:</em><br> 600px X 600px [or] 1:1 ratio</small>
                                                </div>
                                                <div class="col-lg-2 col-sm-12 mb-3">
                                                    <label class="form-label">Party Package Image</label>
                                                    <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="1:1" data-size="600,600" id="my-cropper">
                                                        <input type="file" id="slim" name="slim[]">
                                                          <?php if ($partymenuImageVal5 != '') { ?> <img src="<?php echo $partyMenuDocumentsFolder; ?><?php echo $partymenuImageVal5; ?>" alt="<?php echo $partymenuImageVal5; ?>"> <?php } ?>
                                                    </div>
                                                    <input type="hidden" id="imgVal1" name="imgVal5" value="<?php echo $partymenuImageVal5; ?>">
                                                    <small><em>Recommended Size:</em><br> 600px X 600px [or] 1:1 ratio</small>
                                                </div>
                                            </div>
                                            <div class="mt-2 d-flex justify-content-end">
                                                <?php if(isset($_GET['eid'])) { ?>
                                                <button class="btn btn-label-secondary me-2" onclick="history.back()">Cancel</button>
                                                <?php } else { ?>
                                                <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                                <?php } ?>
                                                <button type="submit" id="submit" name="submit" class="btn btn-primary">
                                                    <?php if($buttonName == 'Create') { echo $buttonName.' and proceed to step #2'; }
                                                    else { echo $buttonName.' and proceed to step #2'; } ?>
                                                </button>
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
