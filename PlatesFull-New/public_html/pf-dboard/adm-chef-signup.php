<?php
    include('include-config.php');
    $pageTitle = 'Admin Dashboard - Chef Signup'; 

    $msg = $fmsg = '';
    if(isset($_GET['msg']) && $_GET['msg'] == 'invalidcuid') { $msg = "Chef doesn't exist or invalid!"; }
    if(isset($_GET['msg']) && $_GET['msg'] == 'mailsent') { $msg = "Invite mail sent to Chef's registered email id successfully!"; }
    if(isset($_GET['delmsg']) && $_GET['delmsg'] == 'deleted') { $msg = 'Chef Signup entry deleted successfully!'; }
    
    if(isset($_GET['did'])) {
        $did = $_GET['did']; 
        $delete = $mysqli->query("UPDATE ppl_chef SET chefFlag=0 WHERE chefUniqueID LIKE '$did'");
        if($delete == true) {
            header("location:adm-chef-signup.php?delmsg=deleted");
        }
    }

    if(isset($_GET['sendinvite'])) {
        $chefUniqueID  = $_GET['sendinvite'];
        $chefSql       = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID LIKE '$chefUniqueID' AND chefFlag=1");
        $chefCount    = mysqli_num_rows($chefSql); 
        if($chefCount == 0) { 
            header("Location: adm-chef-signup.php?msg=invalidcuid"); exit;  
        }
        $chefRow       = mysqli_fetch_array($chefSql); 
        $chefUsername  = trim($chefRow['chefUsername']); 
        $chefFirstName = trim($chefRow['chefFirstName']);  
        $chefLastName  = trim($chefRow['chefLastName']); 

        $chefUpdate = $mysqli->query("UPDATE ppl_chef SET chefSignupDone=1 WHERE chefUniqueID LIKE '$chefUniqueID' AND chefFlag=1");

        $registerLink = "<a href='".$pgl_chef_register."/".$chefUniqueID."'>".$pgl_chef_register."/".$chefUniqueID."</a>";
        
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
                                    <p>Thank you for creating your account at Platesfull.</p>
                                    <p><a href='$registerLink'>Register your details here</a></p>
                                    <p></p>
                                    <p>Team<br>Platesfull.com</p>
                                </div>
                            </body>
                        </html>";
        $from       = "Platesfull <webmaster@platesfull.com>";
        $to         = $chefUsername;
        $subject    = "Welcome to Platesfull";
        $headers    = "MIME-Version: 1.0" . "\r\n";
        $headers    .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers    .= 'From: Platesfull <webmaster@platesfull.com>' . "\r\n";
        //$headers    .= 'Cc: bpprakash@gmail.com' . "\r\n";
       // mail($to, $subject, $emailBody, $headers);
       include('mc-invite-to-join-platesfull.php');
        header('location: adm-chef-signup.php?msg=mailsent');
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
                        <div class="row">
                            <div class="col-12">
                                <div class="card p-4">
                                    <h3 class="p-4 fw-semibold">Chef Signup List</h3>
                                    <?php if($msg != '') { ?>
                                    <!--<p class="text-success" style="text-align: center;"><?php echo $msg; ?></p>-->
                                    <div role="alert" class="alert alert-warning mb-3 text-center"><?php echo $msg; ?></div>
                                    <?php } ?>
                                    
                                    <?php if($fmsg != '') { ?><p class="text-danger" style="text-align: center;"><?php echo $fmsg; ?></p><?php } ?>
                                    <div class="card-datatable table-responsive mb-5">
                                        <table id="chef-signup-tbl" class="datatables-order table table-striped border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-nowrap" style="text-transform: none;">S.No</th>
                                                    <th style="text-transform: none;">Actions</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Status</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Full Name</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Gender</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Email Address</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Cell Number</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Interested in</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Chef Type</th>
                                                    <th class="text-nowrap" style="text-transform: none;">City</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Postal Code</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Culinary Degree</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php $i = 1;
                                            $chefSql = $mysqli->query("SELECT * FROM ppl_chef WHERE chefRegisterDone=0 AND chefFlag=1 ORDER BY chefID DESC");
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
                                                                <a class="dropdown-item" href="adm-chef-signup.php?sendinvite=<?php echo $chefUniqueID; ?>"><i class="ti ti-brand-telegram"></i> Send Invite</a>
                                                                <!--<a class="dropdown-item" href="#"><i class="ti ti-pencil me-1"></i> Edit</a>-->
                                                                <a class="dropdown-item" href="adm-chef-signup.php?did=<?php echo $chefUniqueID; ?>" onclick="return confirm('Are you sure you want to delete this entry?');"><i class="ti ti-trash me-1"></i> Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td><small>
                                                    <span class="badge bg-label-<?php if($chefSignupDone == 1) echo 'primary'; else echo 'warning'; ?> me-1">
                                                        <?php if($chefSignupDone == 1) { echo 'Invite Sent'; } if($chefSignupDone == 0) { echo 'Pending'; } ?>
                                                    </span></small>
                                                    </small></td>
                                                    <td><small><?php echo $chefFirstName; ?> <?php echo $chefLastName; ?></small></td>
                                                    <td><small><?php echo $chefGender; ?></small></td>
                                                    <td><small><?php echo $chefUsername; ?></small></td>
                                                    <td><small>+1-<?php echo substr($chefPhone, 0, 3); ?>-<?php echo substr($chefPhone, 3, 3); ?>-<?php echo substr($chefPhone, -4); ?></small></td>
                                                    <td><small><?php echo $chefInterestedIn; ?></small></td>
                                                    <td><small><?php echo $cheftypeName; ?></small></td>
                                                    <td><small><?php echo $chefCityName; ?></small></td>
                                                     <td><small><?php echo $pincodeName; ?></small></td>
                                                    <td><small><?php echo $chefCulinaryDegree; ?></small></td>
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
