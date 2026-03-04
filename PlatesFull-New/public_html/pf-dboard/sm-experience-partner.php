<?php
include('include-config.php'); 

$pageNameSM       = basename($_SERVER['PHP_SELF']);
$supportSql       = $mysqli->query("SELECT * FROM support_modules WHERE smPage='$pageNameSM'"); 
$supportRow       = mysqli_fetch_array($supportSql);
$supportTitle     = $supportRow['smTitle'];
$supportLabel     = $supportRow['smLabel'];
$supportPage      = $supportRow['smPage'];
$supportDB        = $supportRow['smDB'];
$supportPrefix    = $supportRow['smPrefix'];

$smTitle          = $supportTitle;
$smLabel          = $supportLabel;
$smFormHeading    = 'Add New '.$smLabel; 
$smHelpText       = 'Add New '.$smLabel;
$smAddEditSubmit  = 'Create';
$smListingHeading = $smTitle.' Listing';
$pageTitle        = 'Support Modules - '.$smTitle;

$currentPageName           = $supportPage;
$smDBName                  = $supportDB ; 
$smFieldPrefix             = $supportPrefix;  
$smFieldPrefixID           = $smFieldPrefix.'id';
$smFieldPrefixName         = $smFieldPrefix.'Name';
$smFieldPrefixCreatedDate  = $smFieldPrefix.'CreatedDate'; 
$smFieldPrefixModifiedDate = $smFieldPrefix.'ModifiedDate';
$smFieldPrefixStatus       = $smFieldPrefix.'Status'; 
$smFieldPrefixFlag         = $smFieldPrefix.'Flag'; 
$smFieldPrefixEmail         = $smFieldPrefix.'email_address'; 
$smFieldPrefixCell         = $smFieldPrefix.'cell_number'; 
$smFieldPrefixInstagram         = $smFieldPrefix.'instagram'; 
$smFieldPrefixWebsite         = $smFieldPrefix.'website'; 
$smFieldexpid         = 'exp_id';
$smFieldcitySupported         = 'citySupported';
   
$msg     = '';
$eidVal  = $primaryID = 0;
$nameVal = $msgVal = "";

if(isset($_GET['uid'])) {
    $uidVal  = $_GET['uid'];
    $msgSql  = $mysqli->query("SELECT * FROM $smDBName WHERE $smFieldPrefixID=$uidVal"); 
    $msgRow  = mysqli_fetch_array($msgSql);
    $msgVal = $msgRow[$smFieldPrefixName];
}

if(isset($_GET['insmsg'])) { $msg =  'A new item "'.$msgVal.'" added successfully to "'.$smLabel.'"!'; }
if(isset($_GET['upmsg'])) {  $msg =  '"'.$msgVal.'" item from "'.$smLabel.'" updated successfully!'; }
if(isset($_GET['delmsg'])) { $msg =  '"'.$msgVal.'" item from "'.$smLabel.'" deleted successfully!'; }
if(isset($_GET['actmsg'])) {  $msg = '"'.$msgVal.'" item from "'.$smLabel.'" activated successfully!'; }
if(isset($_GET['deactmsg'])) { $msg = '"'.$msgVal.'" item from "'.$smLabel.'" deactivated successfully!'; }
if(isset($_GET['dupmsg'])) { $fmsg = '"'.$msgVal.'" item from "'.$smLabel.'" already exists!'; }

if(isset($_GET['did'])) { 
  $did = $_GET['did']; 
  $delete = $mysqli->query("UPDATE $smDBName SET $smFieldPrefixFlag=0 WHERE $smFieldPrefixID=$did");
  if($delete == true) {
    header("location:". $currentPageName."?delmsg=deleted&uid=".$did);
    }
}


if(isset($_GET['actid'])) { 
  $actid = $_GET['actid']; 
  $activate = $mysqli->query("UPDATE $smDBName SET $smFieldPrefixStatus=1 WHERE $smFieldPrefixID=$actid");
  if($activate == true) {
    header("location:". $currentPageName."?actmsg=activated&uid=".$actid);
    }
}


if(isset($_GET['deactid'])) { 
  $deactid = $_GET['deactid']; 
  $deactivate = $mysqli->query("UPDATE $smDBName SET $smFieldPrefixStatus=0 WHERE $smFieldPrefixID=$deactid");
  if($deactivate == true) {
    header("location:". $currentPageName."?deactmsg=deactivated&uid=".$deactid);
    }
}


if(isset($_GET['eid'])){ 
    $smFormHeading   = 'Modify '.$smLabel;
    $smHelpText      = 'Modify '.$smLabel;
    $smAddEditSubmit = "Modify"; 
    $eidVal          = $_GET['eid'];
    $editSql         = $mysqli->query("SELECT * FROM $smDBName WHERE $smFieldPrefixID=$eidVal AND $smFieldPrefixFlag=1"); 
    $editRow         = mysqli_fetch_array($editSql);
    $nameVal         = $editRow[$smFieldPrefixName];
    $cityVal         = $editRow['citySupported'];
    $expVal          = $editRow['exp_id'];
    $email           = $editRow[$smFieldPrefixEmail];
    $cell            = $editRow[$smFieldPrefixCell];
    $instagram       =$editRow[$smFieldPrefixInstagram];
    $website         =$editRow[$smFieldPrefixWebsite];
}



if(isset($_POST['submit'])) {  
     
    $primaryID     = $_POST['primaryID'];
    $smName        = trim($_POST['fieldName']);
    $smName        = str_replace('"','\"',$smName);
    $smName        = str_replace("'","\'",$smName);
    $smName        = htmlspecialchars("$smName", ENT_QUOTES);

    $smCity        = trim($_POST['fieldName1']);
    $smexpID        = trim($_POST['exp_catgy']);
    $smemail        = trim($_POST['emailaddress']);
    $smcell        = trim($_POST['cellnumber']);
    
    $sminstagram        = trim($_POST['instagram']);
    $smwebsite        = trim($_POST['website']);


    $smCreatedDate = date("Y-m-d H:i:s");
    $smStatus      = 1;
    $smFlag        = 1; 

   if($primaryID == 0) {

    $checkSql    = $mysqli->query("SELECT * FROM $smDBName WHERE $smFieldPrefixName='$smName' AND $smFieldPrefixFlag=1");
        $checkCount  = mysqli_num_rows($checkSql);
        if($checkCount > 0){
            $checkRow     = mysqli_fetch_array($checkSql);
            $nameVal      = $checkRow[$smFieldPrefixName];
            $primaryIDVal = $checkRow[$smFieldPrefixID]; 
             header("location: $currentPageName?dupmsg=duplicate&uid=".$primaryIDVal); exit;
        }

      $insertSql = $mysqli->query("INSERT INTO $smDBName ($smFieldPrefixName, $smFieldexpid, $smFieldcitySupported,  $smFieldPrefixCreatedDate, $smFieldPrefixStatus, $smFieldPrefixFlag,$smFieldPrefixEmail,$smFieldPrefixCell,$smFieldPrefixInstagram,$smFieldPrefixWebsite) VALUES ('$smName' , '$smexpID', '$smCity', '$smCreatedDate' , '$smStatus', '$smFlag','$smemail','$smcell','$sminstagram','$smwebsite')");
      $lastInsertedID =  $mysqli->insert_id;
    if($insertSql == true) {
           header("location:$currentPageName?insmsg=success&uid=".$lastInsertedID);
    }
    if($insertSql == false) {
          header("location: $currentPageName?fmsg=failed");
    }
   }

    if($primaryID != 0) {

        $checkSql    = $mysqli->query("SELECT * FROM $smDBName WHERE $smFieldPrefixName='$smName' AND $smFieldPrefixID != $primaryID AND $smFieldPrefixFlag=1");
        $checkCount  = mysqli_num_rows($checkSql);
        if($checkCount > 0){
            $checkRow     = mysqli_fetch_array($checkSql);
            $nameVal      = $checkRow[$smFieldPrefixName];
            $primaryIDVal = $checkRow[$smFieldPrefixID]; 
             header("location: $currentPageName?dupmsg=duplicate&uid=".$primaryIDVal); exit;
        }

       $updateSql = $mysqli->query("UPDATE $smDBName SET $smFieldPrefixName='$smName', $smFieldexpid='$smexpID', $smFieldcitySupported='$smCity',$smFieldPrefixEmail='$smemail',$smFieldPrefixCell='$smcell', $smFieldPrefixInstagram='$sminstagram',$smFieldPrefixWebsite='$smwebsite'  WHERE $smFieldPrefixID=$primaryID");
       if ($updateSql == true) {
            header("location: $currentPageName?upmsg=success&uid=".$primaryID);
        }
        if($updateSql == false) {
          header("location: $currentPageName?fmsg=failed");
        }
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
                         <form class="" name="sm_form" id="sm_form" action="<?php echo $currentPageName; ?>" method="post">
                             <input type="hidden" id="primaryID" name="primaryID" value="<?php echo $eidVal; ?>">
                       <div class="row">
                            <div class="col-md-6">
                                <div class="card mb-4">
                                    <h5 class="card-header"><?php echo $smFormHeading; ?></h5>
                                    <div class="card-body">
                                        <div><br>
                                            <label for="defaultFormControlInput" class="form-label"><?php echo $smLabel; ?> <sup class="text-danger">*</sup></label>
                                            <input type="text" class="form-control" id="fieldName" name="fieldName" required value="<?php echo $nameVal; ?>"  aria-describedby="defaultFormControlHelp" />
                                        </div>
                                        
                                        <div>
                                            <label for="defaultFormControlInput" class="form-label">Cities Supported<sup class="text-danger">*</sup></label>
                                            <select type="text" class="select2 form-select"  id="fieldName1" name="fieldName1" required/>
                                            <option value=""></option>
                                                <?php
                                                $smDBNameCity    = 'sm_city'; $smFieldPrefix = 'city';
                                                $fieldID     = $smFieldPrefix.'ID';
                                                $fieldName   = $smFieldPrefix.'Name';
                                                $fieldFlag   = $smFieldPrefix.'Flag'; 
                                                $fieldStatus = $smFieldPrefix.'Status';
                                                $a = 1;
                                                $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBNameCity WHERE $fieldFlag=1 AND $fieldStatus=1 order by $fieldName");
                                                while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                    $smFieldName = $erpsmEachTableRow[$fieldName];
                                                    $smFieldID = $erpsmEachTableRow[$fieldID];?>  
                                            <option value="<?php echo $smFieldID; ?>" <?php if($cityVal == $smFieldID) { echo "Selected"; } ?>><?php echo $smFieldName; ?></option>
                                            <?php } ?>
                                            </select>
                                        </div>
                                        
                                        

                                         <div>
                                            <label for="defaultFormControlInput" class="form-label">Experience Category<sup class="text-danger">*</sup></label>
                                            <select type="text" class="select2 form-select"  id="exp_catgy" name="exp_catgy" required/>
                                            <option value=""></option>
                                                <?php
                                                $smDBNameexp    = 'sm_experience_category'; $smFieldPrefix = 'exp_';
                                                $fieldID     = $smFieldPrefix.'id';
                                                $fieldName   = $smFieldPrefix.'Name';
                                                $fieldFlag   = $smFieldPrefix.'flag'; 
                                                $fieldStatus = $smFieldPrefix.'status';
                                                $a = 1;
                                                $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBNameexp WHERE $fieldFlag=1 AND $fieldStatus=1 order by $fieldName");
                                                while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                    $smexpexpFieldName = $erpsmEachTableRow[$fieldName];
                                                    $smexpexpFieldID = $erpsmEachTableRow[$fieldID];?>  
                                            <option value="<?php echo $smexpexpFieldID; ?>" <?php if($expVal == $smexpexpFieldID) { echo "Selected"; } ?>><?php echo $smexpexpFieldName; ?></option>
                                            <?php } ?>
                                            </select>
                                        </div>
                                        <div><br>
                                            <label for="defaultFormControlInput" class="form-label">Email Address <sup class="text-danger">*</sup></label>
                                            <input type="text" class="form-control" id="emailaddress" name="emailaddress" required value="<?php echo $email; ?>"  aria-describedby="defaultFormControlHelp" />
                                        </div>
                                        <div><br>
                                            <label for="defaultFormControlInput" class="form-label">Cell # <sup class="text-danger">*</sup></label>
                                            <input type="text" class="form-control" id="cellnumber" name="cellnumber" required value="<?php echo $cell; ?>"  aria-describedby="defaultFormControlHelp" />
                                        </div>
                                        
                                         <div><br>
                                            <label for="defaultFormControlInput" class="form-label">Instagram </label>
                                            <input type="text" class="form-control" id="instagram" name="instagram" value="<?php echo $instagram; ?>"  aria-describedby="defaultFormControlHelp" />
                                        </div>
                                        
                                         <div><br>
                                            <label for="defaultFormControlInput" class="form-label">Website </label>
                                            <input type="text" class="form-control" id="website" name="website" value="<?php echo $website; ?>"  aria-describedby="defaultFormControlHelp" />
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
                            <div class="col-12">
                                <div class="card p-4">
                                    <h5 class="p-4 fw-semibold"><?php echo $smListingHeading; ?></h5>
                                  
                                    <div class="card-datatable table-responsive">
                                        <!--<table id="chef-signup-tbl" class="table table-striped" style="width:100%">-->
                                        <table id="chef-signup-tbl" class="datatables-order table table-striped border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-nowrap">S.No</th>
                                                    <th>Actions</th>
                                                    <th class="text-nowrap">Cities Supported</th>
                                                    <th class="text-nowrap"><?php echo $smTitle; ?></th>
                                                    <th class="text-nowrap">Experience Category</th>
                                                    <th class="text-nowrap">Email Address</th>
                                                    <th class="text-nowrap">Cell #</th>
                                                    <th class="text-nowrap">Instagram</th>
                                                    <th class="text-nowrap">Website</th>
                                                    <th class="text-nowrap">Created On</th>
                                                    <th class="text-nowrap">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                             <?php
                                                $i = 1;

                                                $smSql = $mysqli->query("SELECT * FROM $smDBName WHERE ($smFieldPrefixFlag=1) order by exppartner_CreatedDate desc, $smFieldcitySupported, $smFieldPrefixName");
                                                 while($smRow   = mysqli_fetch_array($smSql)) {
                                                   
                                                   $smID          = $smRow[$smFieldPrefixID]; 
                                                   $smName        = $smRow[$smFieldPrefixName]; 
                                                   $cityID        = $smRow[$smFieldcitySupported];
                                                   $expID        = $smRow['exp_id'];
                                                   $smEmail        = $smRow[$smFieldPrefixEmail];
                                                   $smCell        = $smRow[$smFieldPrefixCell];
                                                   $smStatus      = $smRow['exppartner_status' ];
                                                   $smInstagram        = $smRow[$smFieldPrefixInstagram];
                                                   $smWebsite        = $smRow[$smFieldPrefixWebsite];
                                                   $citySql       =  $mysqli->query("SELECT * FROM sm_city WHERE cityID=$cityID");
                                                   $cityRow       = mysqli_fetch_array($citySql);
                                                   $cityNameVal   = $cityRow['cityName'];

                                                   $expcatgySql       =  $mysqli->query("SELECT * FROM sm_experience_category WHERE exp_id=$expID");
                                                   $expcatgyRow       = mysqli_fetch_array($expcatgySql);
                                                   $expNameVal   = $expcatgyRow['exp_Name'];
                                                   
                                                   
                                                   $smCreatedDate = $smRow[$smFieldPrefixCreatedDate];
                                                   $smCreatedDate = date_create($smCreatedDate); 
                                                   $smCreatedDate = date_format($smCreatedDate, 'd-M-Y'); //d M, Y h:i A

                                                   $delAlert = 'Are you sure you want to delete ' .$smName. ' ?';
                                                 ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td> 
                                                        <div class="dropdown">
                                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                                <i class="ti ti-dots-vertical"></i>
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                 <a class="dropdown-item" href="<?php echo $currentPageName; ?>?eid=<?php echo $smID; ?>"><i class="ti ti-pencil me-1"></i> Edit</a>
                                                                <?php if($smStatus == 0) { ?><a class="dropdown-item" href="<?php echo $currentPageName; ?>?actid=<?php echo $smID; ?>"><i class="ti ti-thumb-up me-1"></i> Click to Activate</a><?php } ?>
                                                                <?php if($smStatus == 1) { ?><a class="dropdown-item" href="<?php echo $currentPageName; ?>?deactid=<?php echo $smID; ?>"><i class="ti ti-thumb-down me-1"></i> Click to Deactivate</a><?php } ?>
                                                                <a class="dropdown-item" href="<?php echo $currentPageName; ?>?did=<?php echo $smID; ?>" onclick="return confirm('<?php echo $delAlert; ?>');"><i class="ti ti-trash me-1"></i> Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td><?php echo $cityNameVal; ?></td>
                                                    <td><?php echo $smName; ?> </td>
                                                    <td><?php echo $expNameVal; ?> </td>
                                                    <td><?php echo $smEmail; ?> </td>
                                                    <td><?php echo $smCell; ?> </td>
                                                    <td><?php echo $smInstagram; ?> </td>
                                                    <td><?php echo $smWebsite; ?> </td>
                                                    <td><?php echo $smCreatedDate ; ?></td>
                                                    <td><?php if($smStatus == 1) { ?><span class="badge bg-label-primary me-1">Active</span><?php } ?>
                                                      <?php if($smStatus == 0) { ?><span class="badge bg-label-danger me-1">Inactive</span><?php } ?>
                                                    </td>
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
