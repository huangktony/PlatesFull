<?php
    include('include-config.php');
    $pageTitle       = 'Chef Dashboard - Team Requests';
    $buttonName      = 'Send Request';

    $msg = $fmsg = "";
if(isset($_GET['msg']) && $_GET['msg'] == 'alreadysent') { $msg = 'Request already sent for selected Chef!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'alreadyteam') { $msg = 'Selected Chef is alreay in your team!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'exists') { $fmsg = 'Alreay in your Team!'; }

$chefSearchCount = 0; $chefIDSearch = $chefUniqueID = $chefFirstName = $chefFirstNameUrl = array();

$chefIDSess = $_SESSION['pfd-details']['userID'];

if(isset($_POST['searchSubmit'])){
        $chefNameSearch    = trim($_POST['teamChefName']);
        $chefNameSearchSql = " (chefFirstName LIKE '%$chefNameSearch%') AND ";
        $chefSearchSql     = $mysqli->query("SELECT * FROM ppl_chef WHERE $chefNameSearchSql chefRegisterDone=1 AND chefActive='Active' AND chefFlag=1 AND chefID!=$chefIDSess");
    $chefSearchCount = mysqli_num_rows($chefSearchSql); 
    if($chefSearchCount > 0) { 
        while($chefSearchRow = mysqli_fetch_array($chefSearchSql)) {
            $chefIDSearch[]     = trim($chefSearchRow['chefID']);
            $chefUniqueID[]     = trim($chefSearchRow['chefUniqueID']);
            $chefFirstName[]    = trim($chefSearchRow['chefFirstName']);
            $chefFirstNameUrl[] = str_replace(' ', '-', strtolower($chefSearchRow['chefFirstName']));
         }
    }
}


if(isset($_POST['submit'])){
         $headChefID            = $_SESSION['pfd-details']['userID'];
         $teamChefID            = trim($_POST['teamChefID']);
         $teamRoleInterested    = trim($_POST['teamRoleInterested']);
         $teamRequestNote       = trim($_POST['teamRequestNote']);
         $teamRequestNote       = str_replace('"','\"',$teamRequestNote);
         $teamRequestNote       = str_replace("'","\'",$teamRequestNote);

         $teamRequestedDate     = date('Y-m-d h:i:s'); 
         $teamRequestStatus     = 'Pending';
         $teamRequestStatusDate = date('Y-m-d h:i:s'); 
         $teamCreatedDate       = date('Y-m-d h:i:s'); 
         $teamModifiedDate      = date('Y-m-d h:i:s'); 
         $teamStatus            = 1;
         $teamFlag              = 1;

         $teamSqlCheckCount = 0; $teamRequestStatusCheck = '';
         $teamSqlCheck = $mysqli->query("SELECT * FROM chef_team WHERE headChefID='$chefIDSess' AND teamChefID='$teamChefID' AND teamRoleInterested='$teamRoleInterested' AND teamFlag=1 ORDER BY teamID DESC");
         $teamSqlCheckCount = mysqli_num_rows($teamSqlCheck);

         if($teamSqlCheckCount != 0) { 
            $teamCheckRow           = mysqli_fetch_array($teamSqlCheck);
            $teamRequestStatusCheck = $teamCheckRow['teamRequestStatus'];
            if($teamRequestStatusCheck == 'Pending') { header("Location: cg-team-request.php?msg=alreadysent"); exit; }
            if($teamRequestStatusCheck == 'Accepted') { header("Location: cg-team-request.php?msg=alreadyteam"); exit; }
         }

            if($teamRequestStatusCheck == 'Rejected' || $teamRequestStatusCheck == '' || $teamSqlCheckCount == 0) { 
                $insertSql = $mysqli->query("INSERT INTO chef_team (headChefID, teamChefID, teamRoleInterested, teamRequestNote, teamRequestedDate, teamRequestStatus, teamRequestStatusDate, teamCreatedDate, teamModifiedDate, teamStatus, teamFlag) VALUES ('$headChefID', '$teamChefID', '$teamRoleInterested', '$teamRequestNote', '$teamRequestedDate', '$teamRequestStatus', '$teamRequestStatusDate', '$teamCreatedDate', '$teamModifiedDate', '$teamStatus', '$teamFlag')");
                    if($insertSql == true) {

                      $chefSql        = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$teamChefID");
                      $chefRow        = mysqli_fetch_array($chefSql);
                      $chefUniqueID   = $chefRow['chefUniqueID'];
                      $chefUsername   = $chefRow['chefUsername'];
                      $chefFirstName  = $chefRow['chefFirstName'];

                      $chefSql1       = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$headChefID");
                      $chefRow1       = mysqli_fetch_array($chefSql1);
                      $chefFirstName1 = $chefRow1['chefFirstName'];
                      $chefLastName1  = $chefRow1['chefLastName'];

                        include('mc-team-request.php');
                        header("Location: cg-manage-team-sent-request.php?insmsg=success"); exit;
                    }
                    if($insertSql == false) {
                        header("Location: cg-manage-team-sent-request.php?msg=failed"); exit;
                     }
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

                <!-- Create Individual Dish -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">

                            <?php if($msg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                            <?php echo $msg; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div><?php } ?>

                            <?php if($fmsg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                            <?php echo $fmsg; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div><?php } ?>

                            <div class="col-lg-6 col-sm-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h3 class="fw-semibold">Find a Chef to <?php echo $buttonName; ?></h3>
                                    </div>

                                    <?php if(isset($_POST['searchSubmit']) && $chefSearchCount == 0) { ?>
                                        <p>No Chef found for <b><?php echo $chefNameSearch; ?></b>!!!</p>
                                    <?php } ?>

                                    <div class="card-body">
                                        <form id="smform" name="smform" action="cg-team-request.php" method="POST">
                                            <div class="row mb-3">
                                                <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                        <!-- Only chef interested in forming a team will be considered -->
                                                        <label class="form-label">Find a Chef</label>
                                                        <input type="text" class="form-control" required id="teamChefName" name="teamChefName" placeholder="Try Chef's first name">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-2 d-flex justify-content-end">
                                                <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                                <button type="submit" id="searchSubmit" name="searchSubmit" class="btn btn-primary">Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                </div> 
                            </div>



                            <?php if(isset($_POST['searchSubmit']) && $chefSearchCount > 0) { ?>

                            <div class="col-lg-6 col-sm-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h3 class="fw-semibold"><?php echo $buttonName; ?></h3>
                                    </div>
                                    <div class="card-body">
                                        <form id="smform" name="smform" action="cg-team-request.php" method="POST">
                                            <div class="row mb-3">
                                                <div class="col-12">
                                                    <!-- Ajax call - load the chefs list based on name entered above -->
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Matching Chefs accepting team requests</label>
                                                        <select class="select2 form-select mb-2" id="teamChefID" name="teamChefID" required onchange="javascript:getLink();">
                                                            <option value="">Select a chef</option>
                                                            <?php for($i=0; $i < count($chefIDSearch); $i++) { ?>
                                                            <option value="<?php echo $chefIDSearch[$i]; ?>"><?php echo $chefFirstName[$i]; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                        <!-- show below based on above selection -->
                                                        <span id="chefProfileLink"></span>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Role Interested</label>
                                                        <select class="select2 form-select" id="teamRoleInterested" name="teamRoleInterested" required>
                                                            <option value="">Select a role</option>
                                                            <option value="Bartender">Bartender</option>
                                                            <option value="Nutritionist">Nutritionist/Dietician</option>
                                                            <option value="Cooking Help">Cooking Help</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Request Note</label>
                                                        <textarea type="text" required class="form-control" id="" rows="7" id="teamRequestNote" name="teamRequestNote"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-2 d-flex justify-content-end">
                                                <button type="reset" class="btn btn-label-secondary me-2">Discard</button>
                                                <button type="submit" id="submit" name="submit" class="btn btn-primary"><?php echo $buttonName; ?></button>
                                            </div>
                                        </form>
                                    </div>
                                </div> 
                            </div>
                        <?php } ?>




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

    <script type="text/javascript">
      function getLink(){
        if (window.XMLHttpRequest) { // Mozilla & other compliant browsers
            request = new XMLHttpRequest();
          }
          else if (window.ActiveXObject) { // Internet Explorer
            request = new ActiveXObject("Microsoft.XMLHTTP");
          }
          request.onreadystatechange = function ajaxResponse() {
                if (request.readyState == 4) {
                  var returnFlag = request.responseText;
                 // alert(returnFlag);
                  document.getElementById('chefProfileLink').innerHTML = returnFlag;
                  if (returnFlag == 1) {
                        document.getElementById('chefProfileLink').innerHTML = returnFlag;
                    }
                    if (returnFlag == 0) {
                        document.getElementById('chefProfileLink').innerHTML = returnFlag;
                    }
                }
           }

        var chefid = document.getElementById('teamChefID').value;
        if(chefid !== '' && chefid > 0) { 
            url  = 'include-ajax.php?&chefid='+chefid;
           // alert(url);
            request.open("GET", url,true);
            request.send(null);
        }
    }
</script>


</body>
</html>
