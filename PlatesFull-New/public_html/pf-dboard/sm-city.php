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

$currentPageName             = $supportPage;
$smDBName                    = $supportDB ; 
$smFieldPrefix               = $supportPrefix;  
$smFieldPrefixID             = $smFieldPrefix.'ID';
$smFieldPrefixName           = $smFieldPrefix.'Name';
$smFieldPrefixState         = 'stateID';
$smFieldPrefixcityForSignup  = 'cityForSignup';
$smFieldPrefixcityForBooking = 'cityForBooking';
$smFieldPrefixcityForFooter = 'cityForFooter';

$smFieldPrefixSortBy         = $smFieldPrefix.'SortBy';
$smFieldPrefixCreatedBy      = $smFieldPrefix.'CreatedBy';
$smFieldPrefixModifiedBy     = $smFieldPrefix.'ModifiedBy';
$smFieldPrefixCreatedDate    = $smFieldPrefix.'CreatedDate'; 
$smFieldPrefixModifiedDate   = $smFieldPrefix.'ModifiedDate';
$smFieldPrefixStatus         = $smFieldPrefix.'Status'; 
$smFieldPrefixFlag           = $smFieldPrefix.'Flag';  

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
    $smFormHeading     = 'Modify '.$smLabel;
    $smHelpText        = 'Modify '.$smLabel;
    $smAddEditSubmit   = "Modify"; 
    $eidVal            = $_GET['eid'];
    $editSql           = $mysqli->query("SELECT * FROM $smDBName WHERE $smFieldPrefixID=$eidVal AND $smFieldPrefixFlag=1 order by $smFieldPrefixName"); 
    $editRow           = mysqli_fetch_array($editSql);
    $nameVal           = $editRow[$smFieldPrefixName];
    $stateVal           = $editRow[$smFieldPrefixState];

    $cityForSignupVal  = $editRow['cityForSignup'];
    $cityForBookingVal = $editRow['cityForBooking'];
    $cityForFooterVal  = $editRow['cityForFooter'];
}



if(isset($_POST['submit'])) {  
     // echo "<pre>"; print_r($_POST); exit;
    $primaryID     = $_POST['primaryID'];
    $smName        = trim($_POST['fieldName']);
    $smName        = str_replace('"','\"',$smName);
    $smName        = str_replace("'","\'",$smName);
    $smName        = htmlspecialchars("$smName", ENT_QUOTES);
    $smState        = trim($_POST['stateName']);
    $smAddedBy     = $_SESSION['pfd-details']['userID'];
    $smModifiedBy  = $_SESSION['pfd-details']['userID'];
    $smCreatedDate = date("Y-m-d H:i:s");
    $smStatus      = 1;
    $smFlag        = 1; 

    
    if(isset($_POST['cityForSignup'])) { $cityForSignup = 1; }   if(!isset($_POST['cityForSignup'])) { $cityForSignup = 0; }
    if(isset($_POST['cityForBooking'])) { $cityForBooking = 1; } if(!isset($_POST['cityForBooking'])) { $cityForBooking = 0; }
    if(isset($_POST['cityForFooter'])) { $cityForFooter = 1; } if(!isset($_POST['cityForFooter'])) { $cityForFooter = 0; }

   if($primaryID == 0) {

    $checkSql    = $mysqli->query("SELECT * FROM $smDBName WHERE $smFieldPrefixName='$smName' AND $smFieldPrefixFlag=1");
        $checkCount  = mysqli_num_rows($checkSql);
        if($checkCount > 0){
            $checkRow     = mysqli_fetch_array($checkSql);
            $nameVal      = $checkRow[$smFieldPrefixName];
            $primaryIDVal = $checkRow[$smFieldPrefixID]; 
             header("location: $currentPageName?dupmsg=duplicate&uid=".$primaryIDVal); exit;
        }

      $insertSql = $mysqli->query("INSERT INTO $smDBName ($smFieldPrefixName, $smFieldPrefixcityForSignup, $smFieldPrefixcityForBooking, $smFieldPrefixcityForFooter, $smFieldPrefixCreatedBy, $smFieldPrefixModifiedBy , $smFieldPrefixCreatedDate, $smFieldPrefixStatus, $smFieldPrefixFlag,$smFieldPrefixState) VALUES ('$smName' , '$cityForSignup' , '$cityForBooking' , '$cityForFooter', '$smAddedBy' , '$smModifiedBy' , '$smCreatedDate' , '$smStatus', '$smFlag','$smState')");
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

       $updateSql = $mysqli->query("UPDATE $smDBName SET $smFieldPrefixName='$smName', $smFieldPrefixcityForSignup='$cityForSignup', $smFieldPrefixcityForBooking='$cityForBooking', $smFieldPrefixcityForFooter='$cityForFooter',$smFieldPrefixState='$smState' WHERE $smFieldPrefixID=$primaryID");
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
                                        <div>
                                            <label for="defaultFormControlInput" class="form-label"><?php echo $smLabel; ?> <sup class="text-danger">*</sup></label>
                                            <input type="text" class="form-control" id="fieldName" name="fieldName" required value="<?php echo $nameVal; ?>"  aria-describedby="defaultFormControlHelp" />
                                        </div><br>
                                           <div>
                                            <label for="defaultFormControlInput" class="form-label">State<sup class="text-danger">*</sup></label>
                                            <select type="text" class="select2 form-select"  id="stateName" name="stateName" required>
                                            <option value=""></option>
                                                <?php
                                               
                                                $erpsmSqlEachTable = $mysqli->query("SELECT * FROM sm_state WHERE stateFlag=1 AND stateStatus=1");
                                                while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                    $stateName = $erpsmEachTableRow['stateName'];
                                                    $stateID = $erpsmEachTableRow['stateID'];?>  
                                            <option value="<?php echo $stateID; ?>" <?php if($stateVal == $stateID) { echo "Selected"; } ?>><?php echo $stateName; ?></option>
                                            <?php } ?>
                                            </select>
                                        </div> 
                                           <div class="form-checkbox">
                                                <span>Enable city for Chef/Customer Signups </span> &nbsp;
                                                <input type="checkbox" id='cityForSignup' name='cityForSignup' <?php if($cityForSignupVal == 1) { echo 'checked'; } ?>>
                                            </div> <br>

                                             <div class="form-checkbox">
                                               <span>Enable city for Chef Preference/Bookings </span> &nbsp;
                                               <input type="checkbox" id='cityForBooking' name='cityForBooking' <?php if($cityForBookingVal == 1) { echo 'checked'; } ?>>
                                            </div> <br>

                                            <div class="form-checkbox">
                                               <span>Enable city for 'Top Cities in Footer' </span> &nbsp;
                                               <input type="checkbox" id='cityForFooter' name='cityForFooter' <?php if($cityForFooterVal == 1) { echo 'checked'; } ?>>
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
                                                    <th class="text-nowrap"><?php echo $smTitle; ?></th>
                                                    <th class="text-nowrap">State</th>
                                                    <th class="text-nowrap">For Signups</th>
                                                    <th class="text-nowrap">For Preference/Bookings </th>
                                                      <th class="text-nowrap">For Top Cities </th>
                                                    <th class="text-nowrap">Created On</th>
                                                    <th class="text-nowrap">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                             <?php
                                                $i = 1;

                                                $smSql = $mysqli->query("SELECT A.*, B.stateName FROM $smDBName A left outer join sm_state B on A.stateID=B.stateID WHERE ($smFieldPrefixFlag=1) order by $smFieldPrefixName");
                                                 while($smRow   = mysqli_fetch_array($smSql)) {
                                                   
                                                   $smID          = $smRow[$smFieldPrefixID]; 
                                                   $smName        = $smRow[$smFieldPrefixName]; 
                                                   $smCreatedBy   = $smRow[$smFieldPrefixCreatedBy];
                                                   $smStatus      = $smRow[$smFieldPrefixStatus];
                                                   $smStateName      = $smRow['stateName'];

                                                   $cityForSignup   = $smRow['cityForSignup'];
                                                   if($cityForSignup == 1) { $cityForSignup = 'Enabled'; }  
                                                   if($cityForSignup == 0) { $cityForSignup = 'Disabled'; } 

                                                   $cityForBooking  = $smRow['cityForBooking'];
                                                   if($cityForBooking == 1) { $cityForBooking = 'Enabled'; }  
                                                   if($cityForBooking == 0) { $cityForBooking = 'Disabled'; } 

                                                   $cityForFooter  = $smRow['cityForFooter'];
                                                   if($cityForFooter == 1) { $cityForFooter = 'Enabled'; }  
                                                   if($cityForFooter == 0) { $cityForFooter = 'Disabled'; } 

                                                   $userSql       =  $mysqli->query("SELECT * FROM ppl_user WHERE userID=$smCreatedBy");
                                                   $userRow       = mysqli_fetch_array($userSql);
                                                   $userNameVal   = $userRow['userName'];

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
                                                    <td><?php echo $smName; ?> </td>
                                                    <td><?php echo $smStateName; ?> </td>
                                                    <td><?php echo $cityForSignup; ?> </td>
                                                    <td><?php echo $cityForBooking; ?> </td>
                                                    <td><?php echo $cityForFooter; ?> </td>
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
