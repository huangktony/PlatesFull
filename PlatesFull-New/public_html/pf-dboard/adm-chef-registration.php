<?php
    include('include-config.php');
    $pageTitle = 'Admin Dashboard - Chef Register'; 

    $msg = $fmsg = '';
    if(isset($_GET['msg']) && $_GET['msg'] == 'invalidcuid') { $msg = "Chef doesn't exist or invalid!"; }
    if(isset($_GET['msg']) && $_GET['msg'] == 'mailsent') { $msg = 'Approval email with dashboard access credentials sent to Chef successfully!!'; }
    if(isset($_GET['rmsg']) && $_GET['rmsg'] == 'mailsent') { $msg = 'Rejectection email sent to Chef successfully!!'; }
if(isset($_GET['upmsg']) && $_GET['upmsg'] == 'success') { $msg = 'Chef profile details updated successfully!'; }
if(isset($_GET['delmsg']) && $_GET['delmsg'] == 'deleted') { $msg = 'Chef profile deleted successfully!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'noedit') { $fmsg = 'Individual Dish not found!'; }

if(isset($_GET['did'])) { 
    $did = $_GET['did']; 
    $delete = $mysqli->query("UPDATE ppl_chef SET chefFlag=0 WHERE chefUniqueID LIKE '$did' AND chefFlag=1");
    if($delete == true) {
    header("location:adm-chef-registration.php?delmsg=deleted");
    }
}


    if(isset($_GET['approve'])){
        $chefUniqueID  = $_GET['approve'];
        $chefSql       = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID LIKE '$chefUniqueID' AND chefFlag=1");
        $chefCount    = mysqli_num_rows($chefSql); 
        if($chefCount == 0) {  
            header("Location: adm-chef-registration.php?msg=invalidcuid"); exit;   
        }
        $chefRow       = mysqli_fetch_array($chefSql); 
        $chefUsername  = trim($chefRow['chefUsername']); 
        $chefFirstName = trim($chefRow['chefFirstName']);  
        $chefLastName  = trim($chefRow['chefLastName']);
        $chefPassword  = trim($chefRow['chefPassword']); 

        $chefUpdate  = $mysqli->query("UPDATE ppl_chef SET chefActive='Active' WHERE chefUniqueID LIKE '$chefUniqueID' AND chefFlag=1");

        $registerLink = $urlCGLoginLink;
        $emailBody = "<html>
                            <head>
                                <style>
                                    body { font-family: Arial, Helvetica, sans-serif;}
                                    .formbor { border: 3px solid #f1f1f1; font-family: Arial; }
                                    .container { padding: 20px 20px; }
                                    table {
                                        border-collapse: collapse;
                                        border-spacing: 0;
                                        width: 100%;
                                        border: 1px solid #001D4C;
                                        padding: 20px 20px 20px 20px;
                                    } 
                                    th, td { text-align: center; padding: 16px; }
                                    tr:nth-child(even) { background-color: #f2f2f2; }
                                </style>
                            </head>
                            <body>
                                <div class='formbor'>
                                    <div class='container' style='background-color:#f1f1f1;'>
                                        <h2 align='center'> Welcome to Platesfull <br> Connecting chefs & home cooks to consumers </h2>
                                    </div>
                                    <p>Hi $chefFirstName,</p>
                                    <p>Your account details are verified and approved.</p>
                                    <p><a href='$registerLink'>Click here to login your dashboard</a></p>
                                    <p>Username : $chefUsername</p>
                                    <p>Password : $chefPassword</p>
                                    <p></p>
                                    <p>Team<br>Platesfull.com</p>
                                </div>
                            </body>
                        </html>";
        $from       = "Platesfull <webmaster@platesfull.com>";
        $to         = $chefUsername;
        $subject    = "Platesfull account verified and approved";
        $headers    = "MIME-Version: 1.0" . "\r\n";
        $headers    .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers    .= 'From: Platesfull <webmaster@platesfull.com>' . "\r\n";
        //$headers    .= 'Cc: bpprakash@gmail.com' . "\r\n";
        // mail($to, $subject, $emailBody, $headers);
        include('mc-welcome-to-platesfull-chef.php');
        header('location: adm-chef-registration.php?msg=mailsent');
    }


    if(isset($_GET['reject'])){
        $chefUniqueID  = $_GET['reject'];
        $chefSql       = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID LIKE '$chefUniqueID' AND chefFlag=1");
        $chefCount    = mysqli_num_rows($chefSql); 
        if($chefCount == 0) {  
            header("Location: adm-chef-registration.php?msg=invalidcuid"); exit;   
        }
        $chefRow       = mysqli_fetch_array($chefSql); 
        $chefUsername  = trim($chefRow['chefUsername']); 
        $chefFirstName = trim($chefRow['chefFirstName']);  
        $chefLastName  = trim($chefRow['chefLastName']);
        $chefPassword  = trim($chefRow['chefPassword']); 

        $chefUpdate  = $mysqli->query("UPDATE ppl_chef SET chefActive='Rejected' WHERE chefUniqueID LIKE '$chefUniqueID' AND chefFlag=1");

        $registerLink = $urlCGLoginLink;
        $emailBody = "<html>
                            <head>
                                <style>
                                    body { font-family: Arial, Helvetica, sans-serif;}
                                    .formbor { border: 3px solid #f1f1f1; font-family: Arial; }
                                    .container { padding: 20px 20px; }
                                    table {
                                        border-collapse: collapse;
                                        border-spacing: 0;
                                        width: 100%;
                                        border: 1px solid #001D4C;
                                        padding: 20px 20px 20px 20px;
                                    } 
                                    th, td { text-align: center; padding: 16px; }
                                    tr:nth-child(even) { background-color: #f2f2f2; }
                                </style>
                            </head>
                            <body>
                                <div class='formbor'>
                                    <div class='container' style='background-color:#f1f1f1;'>
                                        <h2 align='center'> Welcome to Platesfull <br> Connecting chefs & home cooks to consumers </h2>
                                    </div>
                                    <p>Hi $chefFirstName,</p>
                                    <p>Your account was Rejected.</p>
                                    <p>Kindly contact Platesfull Team</p>
                                    <p></p>
                                    <p>Team<br>Platesfull.com</p>
                                </div>
                            </body>
                        </html>";
        $from       = "Platesfull <webmaster@platesfull.com>";
        $to         = $chefUsername;
        $subject    = "Platesfull account rejected";
        $headers    = "MIME-Version: 1.0" . "\r\n";
        $headers    .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers    .= 'From: Platesfull <webmaster@platesfull.com>' . "\r\n";
        //$headers    .= 'Cc: bpprakash@gmail.com' . "\r\n";
        // mail($to, $subject, $emailBody, $headers);
        include('mc-update-on-your-registration.php');
        header('location: adm-chef-registration.php?rmsg=mailsent');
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
                       <!--  <div class="row">
                            <div class="col-md-6">
                                <div class="card mb-4">
                                    <h5 class="card-header">Default</h5>
                                    <div class="card-body">
                                        <div>
                                            <label for="defaultFormControlInput" class="form-label">Name</label>
                                            <input type="text" class="form-control" id="defaultFormControlInput" placeholder="John Doe" aria-describedby="defaultFormControlHelp" />
                                            <div id="defaultFormControlHelp" class="form-text">
                                                We'll never share your details with anyone else.
                                            </div>
                                        </div>
                                        
                                        <div class="pt-4">
                                            <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                                            <button type="reset" class="btn btn-label-secondary">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                        
                        <div class="row">
                            <div class="col-12">
                                <div class="card p-4">
                                   <h3 class="p-4 fw-semibold">Chef Register List</h3>
                                   <?php if($msg != '') { ?>
                                   <!--<p class="text-success" style="text-align: center;"><?php echo $msg; ?></p>-->
                                   <div role="alert" class="alert alert-success mb-3 text-center"><?php echo $msg; ?></div>
                                   <?php } ?>
                                   <?php if($fmsg != '') { ?>
                                   <!--<p class="text-danger" style="text-align: center;"><?php echo $fmsg; ?></p>-->
                                   <div role="alert" class="alert alert-danger mb-3 text-center"><?php echo $fmsg; ?></div>
                                   <?php } ?>
                                   
                                    <div class="card-datatable table-responsive mb-5">
                                        <!--<table id="chef-signup-tbl" class="table table-striped" style="width:100%">-->
                                        <table id="chef-signup-tbl" class="datatables-order table table-striped border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-nowrap" style="text-transform: none;">S.No</th>
                                                    <th style="text-transform: none;">Actions</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Full Name</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Gender</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Email Address</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Cell Number</th>
                                                     <th class="text-nowrap" style="text-transform: none;">City</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Postal Code</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Culinary Degree</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Interested in</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Chef Type</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php $i = 1;
                                            $chefSql = $mysqli->query("SELECT * FROM ppl_chef WHERE chefRegisterDone=1 AND (chefActive='Pending' || chefActive='Rejected') AND chefFlag=1  ORDER BY chefID DESC");
                                            $chefCount    = mysqli_num_rows($chefSql); 
                                            if($chefCount > 0) { 
                                                while($chefRow            = mysqli_fetch_array($chefSql)) {
                                                    $chefID             = trim($chefRow['chefID']);
                                                    $chefUniqueID       = trim($chefRow['chefUniqueID']);
                                                    $chefUsername       = trim($chefRow['chefUsername']);
                                                    $chefUsername       = trim($chefRow['chefEmail']); 
                                                    $chefFirstName      = trim($chefRow['chefFirstName']);  
                                                    $chefLastName       = trim($chefRow['chefLastName']); 
                                                    $chefGender         = trim($chefRow['chefGender']);
                                                    $chefEmail          = trim($chefRow['chefEmail']);
                                                    $chefPhone          = trim($chefRow['chefPhone']);  

                                                     $chefCityID   = trim($chefRow['chefCityID']);
    
                                                    $citySql      =  $mysqli->query("SELECT * FROM sm_city WHERE cityID=$chefCityID");
                                                    $cityRow      = mysqli_fetch_array($citySql);
                                                    $chefCityName = $cityRow['cityName'];
                                                    
                                                $chefPincode = trim($chefRow['chefPincode']); $pincodeName = "";
                                                if($chefPincode > 0) {
                                                $pincodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$chefPincode' AND postalcodeFlag=1");
                                                $pincodeRow = mysqli_fetch_array($pincodeSql); 
                                                $pincodeName = $pincodeRow['postalcodeName']; $postalcodeArea = $pincodeRow['postalcodeArea'];  } 

                                                    $chefCulinaryDegree = trim($chefRow['chefCulinaryDegree']); 
                                                    $chefExperience     = trim($chefRow['chefExperience']); 
                                                    $chefInterestedIn   = trim($chefRow['chefInterestedIn']); 

                                                    $chefType = trim($chefRow['chefType']); $cheftypeName = "";
                                                    if($chefType > 0) {
                                                    $cheftypeSql  = $mysqli->query("SELECT * FROM sm_chef_type WHERE cheftypeID='$chefType' AND cheftypeFlag=1");
                                                    $cheftypeRow  = mysqli_fetch_array($cheftypeSql); 
                                                    $cheftypeName = $cheftypeRow['cheftypeName'];
                                                    }

                                                    $chefRegisterDone   = trim($chefRow['chefRegisterDone']);
                                                    $chefActive         = trim($chefRow['chefActive']);
                                                    $chefSignupDone     = trim($chefRow['chefSignupDone']);  ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                                <i class="ti ti-dots-vertical"></i>
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <?php if($chefActive != 'Rejected') { ?>
                                                                <a class="dropdown-item" href="adm-chef-registration.php?approve=<?php echo $chefUniqueID; ?>"><i class="ti ti-brand-telegram"></i>Click to Approve</a>
                                                                <a class="dropdown-item" href="adm-chef-registration.php?reject=<?php echo $chefUniqueID; ?>"><i class="ti ti-brand-telegram"></i>Click to Reject</a>
                                                                <a class="dropdown-item" href="adm-chef-profile.php?cuid=<?php echo $chefUniqueID; ?>"><i class="ti ti-eye"></i>View</a>
                                                                <a class="dropdown-item" href="adm-edit-chef-profile.php?cuid=<?php echo $chefUniqueID; ?>"><i class="ti ti-pencil me-1"></i> Edit</a>
                                                                <a class="dropdown-item" onclick="return confirm('Are you sure you want to delete this Chef profile?');" href="adm-chef-registration.php?did=<?php echo $chefUniqueID; ?>"><i class="ti ti-trash me-1"></i> Delete</a>
                                                            <?php } ?>
                                                             <?php if($chefActive == 'Rejected') { ?>
                                                                <a class="dropdown-item" href="adm-chef-profile.php?cuid=<?php echo $chefUniqueID; ?>"><i class="ti ti-eye"></i>View</a>
                                                            <?php } ?>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td><?php echo $chefFirstName; ?> <?php echo $chefLastName; ?></td>
                                                    <td><?php echo $chefGender; ?></td>
                                                    <td><?php echo $chefUsername; ?></td>
                                                     <td>+1-<?php echo substr($chefPhone, 0, 3); ?>-<?php echo substr($chefPhone, 3, 3); ?>-<?php echo substr($chefPhone, -4); ?></td>
                                                     <td><?php echo $chefCityName; ?></td>
                                                    <td><?php echo $pincodeName; ?></td>
                                                    <td><?php echo $chefCulinaryDegree; ?></td>
                                                    <td><?php echo $chefInterestedIn; ?></td>
                                                    <td><?php echo $cheftypeName; ?></td>
                                                    <td><?php echo $chefActive; ?></td>
                                                </tr>
                                                <?php $i++; } } ?>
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
                                columns: ':visible'
                            }
                        },
                        'colvis'
                    ]
                }
            }
        });
    </script>
    <!---->

</body>
</html>
