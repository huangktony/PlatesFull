<?php
include('include-config.php'); 

$smFormHeading    = 'Send Review E-Mails '; 
$smHelpText       = 'Send Review E-Mails '; 
$smAddEditSubmit  = 'Send';
$smListingHeading = 'Chef Reviews - Listing';
$pageTitle        = 'Chef Reviews';
   
$msg     = '';
$msgVal = '';

if(isset($_GET['insmsg'])) { $msg =  'Email with Review link sent successfully!'; }
if(isset($_GET['fmsg'])) {  $msg =  'Something went wrong.Try Again!'; }



if(isset($_POST['submit'])) {  
     
    $chefID                 = $_POST['chefID'];
    $chefUniqueID           = $_POST['chefUniqueID'];
    $chefLastName           = $_POST['chefLastName'];
    
    $reviewemailAddress     = trim($_POST['reviewEmails']);

    $reviewemailAddedBy     = $_SESSION['pfd-details']['userID'];
    $reviewemailCreatedDate = date("Y-m-d H:i:s");
    $reviewemailStatus      = 1;
    $reviewemailFlag        = 1; 

    $reviewemailAddressArr  = explode(",", $reviewemailAddress);

    include('mc-we-would-love-your-feedback-on-chef-platesfull.php');

    // foreach($reviewemailAddressArr as $reviewemailAddressArrVal) {
    for($i=0; $i < count($reviewemailAddressArr); $i++) {

        $reviewemailAddressArrVal = $reviewemailAddressArr[$i];
        $reviewemailUniqueID      = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'),1,10);
        $reviewemailUniqueID      = strtolower($reviewemailUniqueID);

      $insertSql = $mysqli->query("INSERT INTO review_emails (reviewemailUniqueID, chefID, chefUniqueID, reviewemailAddress, reviewemailAddedBy, reviewemailCreatedDate, reviewemailStatus, reviewemailFlag) VALUES ('$reviewemailUniqueID' , '$chefID' , '$chefUniqueID' , '$reviewemailAddressArrVal' , '$reviewemailAddedBy', '$reviewemailCreatedDate', '$reviewemailStatus', '$reviewemailFlag')");

      $verifyLinkUrl = $pgl_user_reviews.'/'.$chefUniqueID.'/'.$reviewemailUniqueID;
      $verifyLink = '<a href="'.$verifyLinkUrl.'">Click Here to Review</a>';

      run($chefLastName,$verifyLink,$reviewemailAddressArrVal);

      
    }

    if($insertSql == true) {
              header("location:adm-chef-reviews.php?insmsg=success&cuid=".$chefUniqueID);
    }
    if($insertSql == false) {
          header("location: adm-chef-reviews.php?fmsg=failed&cuid=".$chefUniqueID);
    }

}


if(isset($_GET['cuid']) && $_GET['cuid'] != '') {
    $chefUniqueID = $_GET['cuid'];
    $chefSql      = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID='$chefUniqueID'");

     $chefount  = mysqli_num_rows($chefSql);
        if($chefount == 0){
             header("location: adm-chef-active.php?msg=invalidcuid");
        }
        if($chefount == 1){
            $chefRow      = mysqli_fetch_array($chefSql);
            $chefUniqueID = $chefRow['chefUniqueID'];
            $chefID       = $chefRow['chefID'];
            $chefFullName       = $chefRow['chefFirstName'].' '.$chefRow['chefLastName'];
            $chefLastName       = $chefRow['chefLastName'];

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
                
                    <!-- Admin - Chef Signup -->
                    <div class="container-xxl container-p-y">
                        <?php if($msg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                        <?php echo $msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div><?php } ?>

                        <?php if($fmsg != '') { ?><div class="alert alert-warning alert-dismissible" role="alert">
                        <?php echo $fmsg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div><?php } ?>

                    <form class="" name="sm_form" id="sm_form" action="adm-chef-reviews.php" method="post">
                       <input type="hidden" id="chefID" name="chefID" value="<?php echo $chefID; ?>">
                        <input type="hidden" id="chefUniqueID" name="chefUniqueID" value="<?php echo $chefUniqueID; ?>">
                        <input type="hidden" id="chefLastName" name="chefLastName" value="<?php echo $chefLastName; ?>">
                       <div class="row">
                            <div class="col-md-10">
                                <div class="card mb-4">
                                    <h5 class="card-header">  <?php echo $chefFullName; ?> | <?php echo $smFormHeading; ?> </h5>
                                    <div class="card-body">
                                        <div>
                                            <label for="defaultFormControlInput" class="form-label">Enter Email IDs <sup class="text-danger">*</sup></label>
                                            <textarea type="text" rows="5" class="form-control" id="reviewEmails" name="reviewEmails" required/></textarea>
                                        </div>
                                        
                                        <div class="text-end pt-4">
                                            <button type="reset" class="btn btn-label-secondary">Reset</button>
                                            <button type="submit" id="submit" name="submit" class="btn btn-primary me-sm-3 me-1"><?php echo $smAddEditSubmit; ?></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> 
                    </form>
                        
                        <div class="row">
                            <div class="col-10">
                                <div class="card p-4">
                                    <h5 class="p-4 fw-semibold">Sent Review Emails - Listings</h5>
                                  
                                    <div class="card-datatable table-responsive">
                                        <!--<table id="chef-signup-tbl" class="table table-striped" style="width:100%">-->
                                        <table id="chef-signup-tbl" class="datatables-order table table-striped border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-nowrap">S.No</th>
                                                    <th class="text-nowrap">Email IDs</th>
                                                    <th class="text-nowrap">Email Sent On</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                             <?php
                                                $i = 1;

                                                $smSql = $mysqli->query("SELECT * FROM review_emails WHERE (chefID=$chefID) AND (chefUniqueID='$chefUniqueID') AND (reviewemailFlag=1)");
                                                 while($smRow   = mysqli_fetch_array($smSql)) {
                                                   
                                                    $reviewemailID       = $smRow['reviewemailID']; 
                                                    $reviewemailUniqueID = $smRow['reviewemailUniqueID']; 
                                                    $reviewemailAddress  = $smRow['reviewemailAddress'];

                                                    $reviewemailAddedBy = $smRow['reviewemailAddedBy'];
                                                    $userSql = $mysqli->query("SELECT * FROM ppl_user WHERE userID=$reviewemailAddedBy");
                                                    $userRow     = mysqli_fetch_array($userSql);
                                                    $userNameVal = $userRow['userName'];

                                                    $reviewemailCreatedDate = $smRow['reviewemailCreatedDate'];
                                                    $reviewemailCreatedDate = date_create($reviewemailCreatedDate); 
                                                    $reviewemailCreatedDate = date_format($reviewemailCreatedDate, 'd-M-Y h:i A'); 

                                                 ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $reviewemailAddress; ?> </td>
                                                    <td><?php echo $reviewemailCreatedDate ; ?></td>
                                                </tr>
                                                <?php $i++; }  ?>
                                            </tbody>
                                        </table>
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
    <script src="../js/datatables.min.js"></script>
    <script>
        new DataTable('#chef-signup-tbl', {
            layout: {
                topStart: {
                    buttons: [
                        'pageLength',
                        {
                            extend: 'excelHtml5',
                            exportOptions: {
                                 columns: [0, 2, 3, 4]
                            }
                        },
                        {
                            extend: 'pdfHtml5',
                            exportOptions: {
                                columns: [0, 2, 3, 4]
                            }
                        }
                    ]
                }
            }
        });
    </script>
    <!---->

</body>
</html>
