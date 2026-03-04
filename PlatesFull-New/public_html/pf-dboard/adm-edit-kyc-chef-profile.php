<?php 
include('include-config.php');
$pageTitle = 'Chef Update KYC';

if(isset($_GET['upmsg'])) {  $msg =  'KYC details updated successfully!'; }

if(isset($_GET['cuid']) && $_GET['cuid'] != '') {
         $chefUniqueID             = $_GET['cuid'];
         $chefSql                  = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID='$chefUniqueID'");
         $chefRow                  = mysqli_fetch_array($chefSql);
         $chefUniqueID             = $chefRow['chefUniqueID'];
         $chefID                   = $chefRow['chefID'];

         $chefUsername             = $chefRow['chefUsername'];
         $chefFirstName            = $chefRow['chefFirstName'];

         $chefProofImage           = $chefRow['chefProofImage'];
         $chefProofExpiryDate      = $chefRow['chefProofExpiryDate'];
         if($chefProofExpiryDate == '0000-00-00') { $chefProofExpiryDate = ''; }

         $chefWorkPermitImage      = $chefRow['chefWorkPermitImage'];
         $chefWorkPermitExpiryDate = $chefRow['chefWorkPermitExpiryDate'];
         if($chefWorkPermitExpiryDate == '0000-00-00') { $chefWorkPermitExpiryDate = ''; }

        $chefInsuranceProof                = $chefRow['chefInsuranceProof'];
        $chefInsuranceProofExpiryDate      = $chefRow['chefInsuranceProofExpiryDate'];
        if($chefInsuranceProofExpiryDate == '0000-00-00') { $chefInsuranceProofExpiryDate = ''; }

        $chefFoodHandlersLicenseImage      = $chefRow['chefFoodHandlersLicenseImage'];
        $chefFoodHandlersLicenseExpiryDate = $chefRow['chefFoodHandlersLicenseExpiryDate'];
        if($chefFoodHandlersLicenseExpiryDate == '0000-00-00') { $chefFoodHandlersLicenseExpiryDate = ''; }
    }

    $chefDocumentsFolder               = '../chef-documents/';

   if(isset($_POST['submit'])){

    $chefUniqueID       = trim($_POST['chefUniqueID']);
    $chefID             = $_POST['chefID'];

        if(isset($_FILES["chefProofImage"]["name"]) && $_FILES["chefProofImage"]["name"] != "") {
         $chefProofImageEpx                 = explode(".", $_FILES["chefProofImage"]["name"]);
         $chefProofImage                    = 'proof-'.$chefID.'-'.rand('1000','9999').'.'.end($chefProofImageEpx);
         move_uploaded_file($_FILES["chefProofImage"]["tmp_name"], $chefDocumentsFolder . $chefProofImage);  
        }
        if(!isset($_FILES["chefProofImage"]["name"]) || $_FILES["chefProofImage"]["name"] == "") {
         $chefProofImage                    = $_POST['chefProofImage1'];
        }
         $chefProofExpiryDate               = $_POST['chefProofExpiryDate'];
         // $chefProofExpiryDate               = date_create($chefProofExpiryDate); 
         // $chefProofExpiryDate               = date_format($chefProofExpiryDate, 'Y-m-d');

        if(isset($_FILES["chefWorkPermitImage"]["name"]) && $_FILES["chefWorkPermitImage"]["name"] != "") {
         $chefWorkPermitImageEpx            = explode(".", $_FILES["chefWorkPermitImage"]["name"]);
         $chefWorkPermitImage               = 'workpermit-'.$chefID.'-'.rand('1000','9999').'.'.end($chefWorkPermitImageEpx);
         move_uploaded_file($_FILES["chefWorkPermitImage"]["tmp_name"], $chefDocumentsFolder . $chefWorkPermitImage); 
         }
         if(!isset($_FILES["chefWorkPermitImage"]["name"]) || $_FILES["chefWorkPermitImage"]["name"] == "") {
         $chefWorkPermitImage               =  $_POST['chefWorkPermitImage1'];
         }

         $chefWorkPermitExpiryDate          = $_POST['chefWorkPermitExpiryDate'];
         // $chefWorkPermitExpiryDate          = date_create($chefWorkPermitExpiryDate); 
         // $chefWorkPermitExpiryDate          = date_format($chefWorkPermitExpiryDate, 'Y-m-d');

         if(isset($_FILES["chefInsuranceProof"]["name"]) && $_FILES["chefInsuranceProof"]["name"] != "") {
         $chefInsuranceProofEpx             = explode(".", $_FILES["chefInsuranceProof"]["name"]);
         $chefInsuranceProof                = 'insurance-'.$chefID.'-'.rand('1000','9999').'.'.end($chefInsuranceProofEpx);
         move_uploaded_file($_FILES["chefInsuranceProof"]["tmp_name"], $chefDocumentsFolder . $chefInsuranceProof);
        }
        if(!isset($_FILES["chefInsuranceProof"]["name"]) || $_FILES["chefInsuranceProof"]["name"] == "") {
         $chefInsuranceProof                = $_POST['chefInsuranceProof1'];
        }

         $chefInsuranceProofExpiryDate      = $_POST['chefInsuranceProofExpiryDate'];
         // $chefInsuranceProofExpiryDate      = date_create($chefInsuranceProofExpiryDate); 
         // $chefInsuranceProofExpiryDate      = date_format($chefInsuranceProofExpiryDate, 'Y-m-d');

        if(isset($_FILES["chefFoodHandlersLicenseImage"]["name"]) && $_FILES["chefFoodHandlersLicenseImage"]["name"] != "") {
         $chefFoodHandlersLicenseImageEpx   = explode(".", $_FILES["chefFoodHandlersLicenseImage"]["name"]);
         $chefFoodHandlersLicenseImage      = 'foodhandlerslicense-'.$chefID.'-'.rand('1000','9999').'.'.end($chefFoodHandlersLicenseImageEpx);
         move_uploaded_file($_FILES["chefFoodHandlersLicenseImage"]["tmp_name"], $chefDocumentsFolder . $chefFoodHandlersLicenseImage);
        }
        if(!isset($_FILES["chefFoodHandlersLicenseImage"]["name"]) || $_FILES["chefFoodHandlersLicenseImage"]["name"] == "") {
            $chefFoodHandlersLicenseImage      =  $_POST['chefFoodHandlersLicenseImage1'];
          }

         $chefFoodHandlersLicenseExpiryDate = $_POST['chefFoodHandlersLicenseExpiryDate'];
         // $chefFoodHandlersLicenseExpiryDate = date_create($chefFoodHandlersLicenseExpiryDate); 
         // $chefFoodHandlersLicenseExpiryDate = date_format($chefFoodHandlersLicenseExpiryDate, 'Y-m-d');


         $updateChef = $mysqli->query("UPDATE ppl_chef SET  chefProofImage='$chefProofImage' , chefProofExpiryDate='$chefProofExpiryDate' , chefWorkPermitImage='$chefWorkPermitImage' , chefWorkPermitExpiryDate='$chefWorkPermitExpiryDate' , chefInsuranceProof='$chefInsuranceProof' , chefInsuranceProofExpiryDate='$chefInsuranceProofExpiryDate' , chefFoodHandlersLicenseImage='$chefFoodHandlersLicenseImage' , chefFoodHandlersLicenseExpiryDate='$chefFoodHandlersLicenseExpiryDate' WHERE chefID='$chefID'");

        if($updateChef == true) {
                header("Location: adm-edit-kyc-chef-profile.php?cuid=$chefUniqueID&upmsg=success"); exit; 
        }
        if($updateChef == false) {
              header("Location: adm-edit-kyc-chef-profile.php?cuid=$chefUniqueID&fmsg=failed"); exit;  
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
                                        <h1 class="mb-4">Editing Chef <span class="h1 text-warning"><?php echo $chefFirstName."'s"; ?></span> KYC</h1>
                                       

                                    <?php if($msg != '') { ?>
                                   <!--<p class="text-success" style="text-align: center;"><?php echo $msg; ?></p>-->
                                   <div role="alert" class="alert alert-success mb-3 text-center"><?php echo $msg; ?></div>
                                   <?php } ?>
                                   <?php if($fmsg != '') { ?>
                                   <!--<p class="text-danger" style="text-align: center;"><?php echo $fmsg; ?></p>-->
                                   <div role="alert" class="alert alert-danger mb-3 text-center"><?php echo $fmsg; ?></div>
                                   <?php } ?>

                                    <form id="formAccountSettings" method="POST" name="editform" action="adm-edit-kyc-chef-profile.php" enctype="multipart/form-data" onsubmit="return registerValidation()">
                                       <input type="hidden" id="chefUniqueID" name="chefUniqueID" value="<?php echo $chefUniqueID; ?>" required/>
                                       <input type="hidden" id="chefID" name="chefID" value="<?php echo $chefID; ?>" required/>

                                       <div class="row">
                                                <h5 class="mb-3">KYC Documents</h5>

                                                <div class="mb-3 col-md-6">
                                                    <label for="file" class="form-label">Driving License/Passport</label>
                                                    <input class="form-control" type="file" id="chefProofImage" name="chefProofImage" accept=".jpg, .jpeg, .png, .pdf"  onchange="chefProofImageErrHide()">
                                                    <input type="hidden" id="chefProofImage1" name="chefProofImage1" value="<?php echo $chefProofImage; ?>">
                                                    <span style='color:red;' id="chefProofImageErr"></span>
                                                    <a class="text-warning" target="_blank" href="<?php echo $chefDocumentsFolder; ?><?php echo $chefProofImage; ?>"><?php echo $chefProofImage; ?></a>
                                                </div>

                                                <div class="mb-3 col-md-6">
                                                    <label for="flatpickr-date" class="form-label">Driving License/Passport Expiry date</label>
                                                    <input type="text" class="form-control" placeholder="YYYY-MM-DD" id="flatpickr-date-1" name="chefProofExpiryDate" value="<?php echo $chefProofExpiryDate; ?>" onchange="chefProofExpiryDateErrHide()">
                                                    <span style='color:red;' id="chefProofExpiryDateErr"></span>
                                                </div>



                                                <div class="mb-3 col-md-6">
                                                    <label for="file" class="form-label">Work Permit</label>
                                                    <input class="form-control" type="file" id="chefWorkPermitImage" name="chefWorkPermitImage" accept=".jpg, .jpeg, .png, .pdf"  onchange="chefWorkPermitImageErrHide()">
                                                     <input type="hidden" id="chefWorkPermitImage1" name="chefWorkPermitImage1" value="<?php echo $chefWorkPermitImage; ?>">
                                                    <span style='color:red;' id="chefWorkPermitImageErr"></span>
                                                    <a class="text-warning" target="_blank" href="<?php echo $chefDocumentsFolder; ?><?php echo $chefWorkPermitImage; ?>"><?php echo $chefWorkPermitImage; ?></a>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="flatpickr-date" class="form-label">Work Permit Expiry date</label>
                                                    <input type="text" class="form-control" placeholder="YYYY-MM-DD" id="flatpickr-date-2" name="chefWorkPermitExpiryDate" value="<?php echo $chefWorkPermitExpiryDate; ?>" onchange="chefWorkPermitExpiryDateErrHide()">
                                                    <span style='color:red;' id="chefWorkPermitExpiryDateErr"></span>
                                                </div>



                                                <div class="mb-3 col-md-6">
                                                    <label for="file" class="form-label">Liability Insurance Proof</label>
                                                    <input class="form-control" type="file" id="chefInsuranceProof" name="chefInsuranceProof" accept=".jpg, .jpeg, .png, .pdf" onchange="chefInsuranceProofErrHide()">
                                                     <input type="hidden" id="chefInsuranceProof1" name="chefInsuranceProof1" value="<?php echo $chefInsuranceProof; ?>">
                                                    <span style='color:red;' id="chefInsuranceProofErr"></span>
                                                    <a class="text-warning" target="_blank" href="<?php echo $chefDocumentsFolder; ?><?php echo $chefInsuranceProof; ?>"><?php echo $chefInsuranceProof; ?></a>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="flatpickr-date" class="form-label">Liability Insurance Proof Expiry date</label>
                                                    <input type="text" class="form-control" placeholder="YYYY-MM-DD" id="flatpickr-date-3" name="chefInsuranceProofExpiryDate" value="<?php echo $chefInsuranceProofExpiryDate; ?>" onchange="chefInsuranceProofExpiryDateErrHide()">
                                                    <span style='color:red;' id="chefInsuranceProofExpiryDateErr"></span>
                                                </div>

 

                                                <div class="mb-3 col-md-6">
                                                    <label for="cooking-video" class="form-label">Food Handlers License</label>
                                                    <input class="form-control" type="file" id="chefFoodHandlersLicenseImage" name="chefFoodHandlersLicenseImage" accept=".jpg, .jpeg, .png, .pdf" onchange="chefFoodHandlersLicenseImageErrHide()">
                                                     <input type="hidden" id="chefFoodHandlersLicenseImage1" name="chefFoodHandlersLicenseImage1" value="<?php echo $chefFoodHandlersLicenseImage; ?>">
                                                    <span style='color:red;' id="chefFoodHandlersLicenseImageErr"></span>
                                                    <a class="text-warning" target="_blank" href="<?php echo $chefDocumentsFolder; ?><?php echo $chefFoodHandlersLicenseImage; ?>"><?php echo $chefFoodHandlersLicenseImage; ?></a>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="flatpickr-date" class="form-label">Food Handlers License Expiry date</label>
                                                    <input type="text" class="form-control" placeholder="YYYY-MM-DD" id="flatpickr-date-4" name="chefFoodHandlersLicenseExpiryDate" value="<?php echo $chefFoodHandlersLicenseExpiryDate; ?>" onchange="chefFoodHandlersLicenseExpiryDateErrHide()">
                                                    <span style='color:red;' id="chefFoodHandlersLicenseExpiryDateErr"></span>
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
    <!---->

<script type="text/javascript">
// function chefProofImageErrHide(){
//     document.getElementById("chefProofImageErr").innerHTML = "";
// }
function chefProofExpiryDateErrHide(){
    document.getElementById("chefProofExpiryDateErr").innerHTML = "";
}
// function chefWorkPermitImageErrHide(){
//     document.getElementById("chefWorkPermitImageErr").innerHTML = "";
// }
function chefWorkPermitExpiryDateErrHide(){
    document.getElementById("chefWorkPermitExpiryDateErr").innerHTML = "";
}
// function chefInsuranceProofErrHide(){
//     document.getElementById("chefInsuranceProofErr").innerHTML = "";
// }
function chefInsuranceProofExpiryDateErrHide(){
    document.getElementById("chefInsuranceProofExpiryDateErr").innerHTML = "";
}
// function chefFoodHandlersLicenseImageErrHide(){
//     document.getElementById("chefFoodHandlersLicenseImageErr").innerHTML = "";
// }
function chefFoodHandlersLicenseExpiryDateErrHide(){
    document.getElementById("chefFoodHandlersLicenseExpiryDateErr").innerHTML = "";
}

function registerValidation() {
 var re = /(\.jpg|\.jpeg|\.pdf|\.png)$/i;
    // var chefProofImage = document.getElementById("chefProofImage").value;
    // if (chefProofImage == "" || chefProofImage == 0) {
    //     document.getElementById("chefProofImageErr").innerHTML = "Please upload Proof...!";
    //     document.getElementById("chefProofImage").focus();
    //     return false;
    // } 
    // if (!re.exec(chefProofImage)) {
    //     document.getElementById("chefProofImageErr").innerHTML = "Invalid file type...!";
    //     document.getElementById("chefProofImage").focus();
    //     return false;
    // } 
    // var chefProofImageSize = document.getElementById("chefProofImage");
    // var chefProofImageFileSize = (chefProofImageSize.files[0].size / 1024 / 1024).toFixed(2);
    // if(chefProofImageFileSize > 2){
    //     document.getElementById("chefProofImageErr").innerHTML = "File size must be less than 2 MB!";
    //     document.getElementById("chefProofImage").focus();
    //     return false;
    // }

    var chefProofExpiryDate = document.getElementById("chefProofExpiryDate").value;
    if (chefProofExpiryDate == "" || chefProofExpiryDate == 0) {
        document.getElementById("chefProofExpiryDateErr").innerHTML = "Please select Proof Expiry Date...!";
        document.getElementById("chefProofExpiryDate").focus();
        return false;
    } 


    // var chefWorkPermitImage = document.getElementById("chefWorkPermitImage").value;
    // if (chefWorkPermitImage == "" || chefWorkPermitImage == 0) {
    //     document.getElementById("chefWorkPermitImageErr").innerHTML = "Please upload Work Permit Image...!";
    //     document.getElementById("chefWorkPermitImage").focus();
    //     return false;
    // }
    // if (!re.exec(chefWorkPermitImage)) {
    //     document.getElementById("chefWorkPermitImageErr").innerHTML = "Invalid file type...!";
    //     document.getElementById("chefWorkPermitImage").focus();
    //     return false;
    // } 
    // var chefWorkPermitImage = document.getElementById("chefWorkPermitImage");
    // var chefWorkPermitImageFileSize = (chefWorkPermitImage.files[0].size / 1024 / 1024).toFixed(2);
    // if(chefWorkPermitImageFileSize > 2){
    //     document.getElementById("chefWorkPermitImageErr").innerHTML = "File size must be less than 2 MB!";
    //     document.getElementById("chefWorkPermitImage").focus();
    //     return false;
    // }

    var chefWorkPermitExpiryDate = document.getElementById("chefWorkPermitExpiryDate").value;
    if (chefWorkPermitExpiryDate == "" || chefWorkPermitExpiryDate == 0) {
        document.getElementById("chefWorkPermitExpiryDateErr").innerHTML = "Please select Work Permit Expiry Date...!";
        document.getElementById("chefWorkPermitExpiryDate").focus();
        return false;
    } 
    //  var chefInsuranceProof = document.getElementById("chefInsuranceProof").value;
    // if (chefInsuranceProof == "" || chefInsuranceProof == 0) {
    //     document.getElementById("chefInsuranceProofErr").innerHTML = "Please upload Insurance Proof...!";
    //     document.getElementById("chefInsuranceProof").focus();
    //     return false;
    // }
    // if (!re.exec(chefInsuranceProof)) {
    //     document.getElementById("chefInsuranceProofErr").innerHTML = "Invalid file type...!";
    //     document.getElementById("chefInsuranceProof").focus();
    //     return false;
    // } 
    // var chefInsuranceProof = document.getElementById("chefInsuranceProof");
    // var chefInsuranceProofFileSize = (chefInsuranceProof.files[0].size / 1024 / 1024).toFixed(2);
    // if(chefInsuranceProofFileSize > 2){
    //     document.getElementById("chefInsuranceProofErr").innerHTML = "File size must be less than 2 MB!";
    //     document.getElementById("chefInsuranceProof").focus();
    //     return false;
    // } 


    var chefInsuranceProofExpiryDate = document.getElementById("chefInsuranceProofExpiryDate").value; 
    if (chefInsuranceProofExpiryDate == "" || chefInsuranceProofExpiryDate == 0) {
        document.getElementById("chefInsuranceProofExpiryDateErr").innerHTML = "Please select Insurance Proof Expiry Date...!";
        document.getElementById("chefInsuranceProofExpiryDate").focus();
        return false;
    } 

    // var chefFoodHandlersLicenseImage = document.getElementById("chefFoodHandlersLicenseImage").value;
    // if (chefFoodHandlersLicenseImage == "" || chefFoodHandlersLicenseImage == 0) {
    //     document.getElementById("chefFoodHandlersLicenseImageErr").innerHTML = "Please upload Food Handlers License Image...!";
    //     document.getElementById("chefFoodHandlersLicenseImage").focus();
    //     return false;
    // }
    // if (!re.exec(chefFoodHandlersLicenseImage)) {
    //     document.getElementById("chefFoodHandlersLicenseImageErr").innerHTML = "Invalid file type...!";
    //     document.getElementById("chefFoodHandlersLicenseImage").focus();
    //     return false;
    // } 
    // var chefFoodHandlersLicenseImage = document.getElementById("chefFoodHandlersLicenseImage");
    // var chefFoodHandlersLicenseImageFileSize = (chefFoodHandlersLicenseImage.files[0].size / 1024 / 1024).toFixed(2);
    // if(chefFoodHandlersLicenseImageFileSize > 2){
    //     document.getElementById("chefFoodHandlersLicenseImageErr").innerHTML = "File size must be less than 2 MB!";
    //     document.getElementById("chefFoodHandlersLicenseImage").focus();
    //     return false;
    // } 


    var chefFoodHandlersLicenseExpiryDate = document.getElementById("chefFoodHandlersLicenseExpiryDate").value;
    if (chefFoodHandlersLicenseExpiryDate == "" || chefFoodHandlersLicenseExpiryDate == 0) {
        document.getElementById("chefFoodHandlersLicenseExpiryDateErr").innerHTML = "Please select Food Handlers License Expiry Date...!";
        document.getElementById("chefFoodHandlersLicenseExpiryDate").focus();
        return false;
    }
}



$("#flatpickr-date-1").flatpickr();
$("#flatpickr-date-2").flatpickr();
$("#flatpickr-date-3").flatpickr();
$("#flatpickr-date-4").flatpickr();

</script>
</body>
</html>
