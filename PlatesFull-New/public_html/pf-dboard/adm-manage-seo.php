<?php
    include('include-config.php');
    $pageTitle = 'Admin Dashboard';

$tab=1;
$msg1 = $fmsg1 = ""; $msg2 = $fmsg2 = ""; $msg3 = $fmsg3 = ""; $msg4 = $fmsg4 = "";
if(isset($_GET['upmsg']) && $_GET['upmsg'] == 'success'){ $tab = $_GET['tab']; ${"msg".$tab} = 'Details updated successfully!'; }
if(isset($_GET['upmsg']) && $_GET['upmsg'] == 'failed'){ $tab = $_GET['tab']; ${"fmsg".$tab} = 'Something went wrong. Try again!'; }

    if(isset($_POST['seoID'])) {
        $seoID              = $_POST['seoID']; 
        $seoTitle           = $mysqli->real_escape_string($_POST['seoTitle']);
        $seoDescription     = $mysqli->real_escape_string($_POST['seoDescription']);
        $seoKeywords        = $mysqli->real_escape_string($_POST['seoKeywords']);
        $seoRobots          = $mysqli->real_escape_string($_POST['seoRobots']);
        $seoPageContentType = $mysqli->real_escape_string($_POST['seoPageContentType']);
        $seoImageURL        = $mysqli->real_escape_string($_POST['seoImageURL']);
        $seoModifiedBy      = $_SESSION['pfd-details']['userID'];
        $seoModifiedDate    = date('Y-m-d h:i:s'); 

        $updateSql = $mysqli->query("UPDATE website_seo SET seoTitle='$seoTitle', seoDescription='$seoDescription', seoKeywords='$seoKeywords', seoRobots='$seoRobots', seoPageContentType='$seoPageContentType', seoImageURL='$seoImageURL', seoModifiedBy='$seoModifiedBy', seoModifiedDate='$seoModifiedDate' WHERE seoID='$seoID'");

        if($updateSql == true) {
            header("location:adm-manage-seo.php?tab=$seoID&upmsg=success");
        }

        if($updateSql == false) {
            header("location:adm-manage-seo.php?tab=$seoID&upmsg=failed");
        }
    }


if(isset($_POST['seoIDcb'])) {
    $seoIDcb            = $_POST['seoIDcb'];
    $seoPage            = $_POST['type'];
    $seoDetailsID       = $_POST['details'];

    $seoTitle           = $mysqli->real_escape_string($_POST['seoTitle']);
    $seoDescription     = $mysqli->real_escape_string($_POST['seoDescription']);
    $seoKeywords        = $mysqli->real_escape_string($_POST['seoKeywords']);
    $seoRobots          = $mysqli->real_escape_string($_POST['seoRobots']);
    $seoPageContentType = $mysqli->real_escape_string($_POST['seoPageContentType']);
    $seoImageURL        = $mysqli->real_escape_string($_POST['seoImageURL']);
    $seoModifiedBy      = $_SESSION['pfd-details']['userID'];
    $seoModifiedDate    = date('Y-m-d h:i:s'); 

    if($seoPage == 'Chef') { $seoPage1 = $seoPage.' Details'; $redirectCBPage = 'adm-chef-active.php'; }
    if($seoPage == 'Blog') { $seoPage1 = $seoPage.' Details'; $redirectCBPage = 'adm-manage-blogs.php'; }

    $seoSqlcb = $mysqli->query("SELECT * FROM website_seo WHERE seoPage='$seoPage1' AND seoDetailsID=$seoDetailsID AND seoFlag=1");
    if(mysqli_num_rows($seoSqlcb) > 0) {
        $seoRowcb =  mysqli_fetch_assoc($seoSqlcb);
        $seoIDcbCheck  = $seoRowcb['seoID'];
    }

    if($seoIDcb == 0 && mysqli_num_rows($seoSqlcb) == 0) {
        $insertSql = $mysqli->query("INSERT INTO website_seo (seoPage, seoDetailsID, seoTitle, seoDescription, seoKeywords, seoRobots, seoPageContentType, seoImageURL, seoActive, seoModifiedBy, seoCreatedDate, seoModifiedDate, seoStatus, seoFlag) VALUES ('$seoPage1', '$seoDetailsID', '$seoTitle', '$seoDescription', '$seoKeywords', '$seoRobots', '$seoPageContentType', '$seoImageURL', 'Active', '$seoModifiedBy', '$seoModifiedDate', '$seoModifiedDate', '1', '1')");
        if($insertSql == true) {
             header("location:$redirectCBPage?insseomsg=success");
        }
        if($insertSql == false) {
             header("location:$redirectCBPage?msg=failed");
        }
    }

    if($seoIDcb > 0 && $seoIDcbCheck == $seoIDcb) {
        $updateSql = $mysqli->query("UPDATE website_seo SET seoTitle='$seoTitle', seoDescription='$seoDescription', seoKeywords='$seoKeywords', seoRobots='$seoRobots', seoPageContentType='$seoPageContentType', seoImageURL='$seoImageURL', seoModifiedBy='$seoModifiedBy', seoModifiedDate='$seoModifiedDate' WHERE seoID='$seoIDcb'");

        if($updateSql == true) {
             header("location:$redirectCBPage?upseomsg=success");
        }

        if($updateSql == false) {
             header("location:$redirectCBPage?msg=failed");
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
                
                    <!-- Main Content -->
                     <?php if(!isset($_GET['type']) && !isset($_GET['details'])) { ?> 
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="d-flex align-items-start">
                            
                            <div class="nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                <button class="nav-link <?php if($tab==1) { echo 'active'; } ?>" style="width: 10rem;" id="v-pills-home-tab" data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home" aria-selected="<?php if($tab==1) { echo 'true'; } else { echo 'false'; } ?>">Home</button>

                                <button class="nav-link <?php if($tab==2) { echo 'active'; } ?>" style="width: 10rem;" id="v-pills-our-chefs-tab" data-bs-toggle="pill" data-bs-target="#v-pills-our-chefs" type="button" role="tab" aria-controls="v-pills-our-chefs" aria-selected="<?php if($tab==2) { echo 'true'; } else { echo 'false'; } ?>">Our Chefs</button>

                                <button class="nav-link <?php if($tab==3) { echo 'active'; } ?>" style="width: 10rem;" id="v-pills-our-menus-tab" data-bs-toggle="pill" data-bs-target="#v-pills-our-menus" type="button" role="tab" aria-controls="v-pills-our-menus" aria-selected="<?php if($tab==3) { echo 'true'; } else { echo 'false'; } ?>">Our Menus</button>

                                <button class="nav-link <?php if($tab==4) { echo 'active'; } ?>" style="width: 10rem;" id="v-pills-blog-tab" data-bs-toggle="pill" data-bs-target="#v-pills-blog" type="button" role="tab" aria-controls="v-pills-blog" aria-selected="<?php if($tab==4) { echo 'true'; } else { echo 'false'; } ?>">Blog</button>
                            </div>
                            
                            <div class="tab-content" id="v-pills-tabContent"> 
                                
                                <div class="tab-pane fade <?php if($tab==1) { echo ' show active'; } ?>" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-lg-8 col-sm-12">
                                            <div class="card mb-4">
                                                <div class="card-header">
                                                    <h5 class="mb-3">Manage SEO Meta Tags for Home Page</h5>
                                                </div>
                                                <div class="card-body">
                                                    <form id="manageSeoForm" name="manageSeoForm" action="adm-manage-seo.php" method="POST">
                                                    <div class="row mb-3">
                                                        <?php if($msg1 != '') { ?>
                                                        <div class="alert alert-primary alert-dismissible" role="alert">
                                                            <?php echo $msg1; ?>
                                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                        </div>
                                                        <?php } ?>
            
                                                        <?php if($fmsg1 != '') { ?>
                                                        <div class="alert alert-primary alert-dismissible" role="alert">
                                                            <?php echo $fmsg1; ?>
                                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                        </div>
                                                        <?php } ?>
                                                        
                                                        <?php 
                                                            $seoSql1 = $mysqli->query("SELECT * FROM website_seo WHERE seoID=1");
                                                            $seoRow1 =  mysqli_fetch_assoc($seoSql1);
                                                            $seoTitle1           = $seoRow1['seoTitle'];
                                                            $seoDescription1     = $seoRow1['seoDescription'];
                                                            $seoKeywords1        = $seoRow1['seoKeywords'];
                                                            $seoRobots1          = $seoRow1['seoRobots'];
                                                            $seoPageContentType1 = $seoRow1['seoPageContentType'];
                                                            $seoImageURL1        = $seoRow1['seoImageURL'];
                                                        ?>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Title</label>
                                                                <input type="text" class="form-control" id="seoTitle" name="seoTitle" value="<?php echo htmlspecialchars($seoTitle1); ?>">
                                                                 <input type="hidden" id="seoID" name="seoID" value="1">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Description</label>
                                                                <input type="text" class="form-control" id="seoDescription" name="seoDescription" value="<?php echo htmlspecialchars($seoDescription1); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Keywords</label>
                                                                <input type="text" class="form-control" id="seoKeywords" name="seoKeywords" value="<?php echo htmlspecialchars($seoKeywords1); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Robots</label>
                                                                <input type="text" class="form-control" id="seoRobots" name="seoRobots" value="<?php echo htmlspecialchars($seoRobots1); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Page Content Type</label>
                                                                <input type="text" class="form-control" id="seoPageContentType" name="seoPageContentType" value="<?php echo htmlspecialchars($seoPageContentType1); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Image URL</label>
                                                                <input type="text" class="form-control" id="seoImageURL" name="seoImageURL" value="<?php echo htmlspecialchars($seoImageURL1); ?>">
                                                            </div>
                                                        </div>
                                                       
                                                    </div>
                                                    <div class="mt-2 d-flex justify-content-end">
                                                        <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                                        <button type="submit" id="homeSubmit" name="homeSubmit" class="btn btn-primary">Submit</button>
                                                    </div>
                                                    </form>
                                                </div>
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                
                              <div class="tab-pane fade <?php if($tab==2) { echo ' show active'; } ?>" id="v-pills-our-chefs" role="tabpanel" aria-labelledby="v-pills-our-chefs-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-lg-8 col-sm-12">
                                            <div class="card mb-4">
                                                <div class="card-header">
                                                    <h5 class="mb-3">Manage SEO Meta Tags for Our Chefs Page</h5>
                                                </div>
                                                <div class="card-body">
                                                    <form id="manageSeoForm" name="manageSeoForm" action="adm-manage-seo.php" method="POST">
                                                    <div class="row mb-3">
                                                        <?php if($msg2 != '') { ?>
                                                        <div class="alert alert-primary alert-dismissible" role="alert">
                                                            <?php echo $msg2; ?>
                                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                        </div>
                                                        <?php } ?>
            
                                                        <?php if($fmsg2 != '') { ?>
                                                        <div class="alert alert-primary alert-dismissible" role="alert">
                                                            <?php echo $fmsg2; ?>
                                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                        </div>
                                                        <?php } ?>
                                                        
                                                        <?php 
                                                            $seoSql2 = $mysqli->query("SELECT * FROM website_seo WHERE seoID=2");
                                                            $seoRow2 =  mysqli_fetch_assoc($seoSql2);
                                                            $seoTitle2           = $seoRow2['seoTitle'];
                                                            $seoDescription2     = $seoRow2['seoDescription'];
                                                            $seoKeywords2        = $seoRow2['seoKeywords'];
                                                            $seoRobots2          = $seoRow2['seoRobots'];
                                                            $seoPageContentType2 = $seoRow2['seoPageContentType'];
                                                            $seoImageURL2        = $seoRow2['seoImageURL'];
                                                        ?>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Title</label>
                                                                <input type="text" class="form-control" id="seoTitle" name="seoTitle" value="<?php echo htmlspecialchars($seoTitle2); ?>">
                                                                 <input type="hidden" id="seoID" name="seoID" value="2">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Description</label>
                                                                <input type="text" class="form-control" id="seoDescription" name="seoDescription" value="<?php echo htmlspecialchars($seoDescription2); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Keywords</label>
                                                                <input type="text" class="form-control" id="seoKeywords" name="seoKeywords" value="<?php echo htmlspecialchars($seoKeywords2); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Robots</label>
                                                                <input type="text" class="form-control" id="seoRobots" name="seoRobots" value="<?php echo htmlspecialchars($seoRobots2); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Page Content Type</label>
                                                                <input type="text" class="form-control" id="seoPageContentType" name="seoPageContentType" value="<?php echo htmlspecialchars($seoPageContentType2); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Image URL</label>
                                                                <input type="text" class="form-control" id="seoImageURL" name="seoImageURL" value="<?php echo htmlspecialchars($seoImageURL2); ?>">
                                                            </div>
                                                        </div>
                                                       
                                                    </div>
                                                    <div class="mt-2 d-flex justify-content-end">
                                                        <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                                        <button type="submit" id="chefSubmit" name="chefSubmit" class="btn btn-primary">Submit</button>
                                                    </div>
                                                    </form>
                                                </div>
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                
                               <div class="tab-pane fade <?php if($tab==3) { echo ' show active'; } ?>" id="v-pills-our-menus" role="tabpanel" aria-labelledby="v-pills-our-menus-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-lg-8 col-sm-12">
                                            <div class="card mb-4">
                                                <div class="card-header">
                                                    <h5 class="mb-3">Manage SEO Meta Tags for Our Menus Page</h5>
                                                </div>
                                                <div class="card-body">
                                                    <form id="manageSeoForm" name="manageSeoForm" action="adm-manage-seo.php" method="POST">
                                                    <div class="row mb-3">
                                                        <?php if($msg3 != '') { ?>
                                                        <div class="alert alert-primary alert-dismissible" role="alert">
                                                            <?php echo $msg3; ?>
                                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                        </div>
                                                        <?php } ?>
            
                                                        <?php if($fmsg3 != '') { ?>
                                                        <div class="alert alert-primary alert-dismissible" role="alert">
                                                            <?php echo $fmsg3; ?>
                                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                        </div>
                                                        <?php } ?>
                                                        
                                                        <?php 
                                                            $seoSql3 = $mysqli->query("SELECT * FROM website_seo WHERE seoID=3");
                                                            $seoRow3 =  mysqli_fetch_assoc($seoSql3);
                                                            $seoTitle3           = $seoRow3['seoTitle'];
                                                            $seoDescription3     = $seoRow3['seoDescription'];
                                                            $seoKeywords3        = $seoRow3['seoKeywords'];
                                                            $seoRobots3          = $seoRow3['seoRobots'];
                                                            $seoPageContentType3 = $seoRow3['seoPageContentType'];
                                                            $seoImageURL3        = $seoRow3['seoImageURL'];
                                                        ?>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Title</label>
                                                                <input type="text" class="form-control" id="seoTitle" name="seoTitle" value="<?php echo htmlspecialchars($seoTitle3); ?>">
                                                                 <input type="hidden" id="seoID" name="seoID" value="3">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Description</label>
                                                                <input type="text" class="form-control" id="seoDescription" name="seoDescription" value="<?php echo htmlspecialchars($seoDescription3); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Keywords</label>
                                                                <input type="text" class="form-control" id="seoKeywords" name="seoKeywords" value="<?php echo htmlspecialchars($seoKeywords3); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Robots</label>
                                                                <input type="text" class="form-control" id="seoRobots" name="seoRobots" value="<?php echo htmlspecialchars($seoRobots3); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Page Content Type</label>
                                                                <input type="text" class="form-control" id="seoPageContentType" name="seoPageContentType" value="<?php echo htmlspecialchars($seoPageContentType3); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Image URL</label>
                                                                <input type="text" class="form-control" id="seoImageURL" name="seoImageURL" value="<?php echo htmlspecialchars($seoImageURL3); ?>">
                                                            </div>
                                                        </div>
                                                       
                                                    </div>
                                                    <div class="mt-2 d-flex justify-content-end">
                                                        <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                                        <button type="submit" id="menuSubmit" name="menuSubmit" class="btn btn-primary">Submit</button>
                                                    </div>
                                                    </form>
                                                </div>
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                
                              <div class="tab-pane fade <?php if($tab==4) { echo ' show active'; } ?>" id="v-pills-blog" role="tabpanel" aria-labelledby="v-pills-blog-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-lg-8 col-sm-12">
                                            <div class="card mb-4">
                                                <div class="card-header">
                                                    <h5 class="mb-3">Manage SEO Meta Tags for Blog Page</h5>
                                                </div>
                                                <div class="card-body">
                                                    <form id="manageSeoForm" name="manageSeoForm" action="adm-manage-seo.php" method="POST">
                                                    <div class="row mb-3">
                                                        <?php if($msg4 != '') { ?>
                                                        <div class="alert alert-primary alert-dismissible" role="alert">
                                                            <?php echo $msg4; ?>
                                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                        </div>
                                                        <?php } ?>
            
                                                        <?php if($fmsg4 != '') { ?>
                                                        <div class="alert alert-primary alert-dismissible" role="alert">
                                                            <?php echo $fmsg4; ?>
                                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                        </div>
                                                        <?php } ?>
                                                        
                                                        <?php 
                                                            $seoSql4 = $mysqli->query("SELECT * FROM website_seo WHERE seoID=4");
                                                            $seoRow4 =  mysqli_fetch_assoc($seoSql4);
                                                            $seoTitle4           = $seoRow4['seoTitle'];
                                                            $seoDescription4     = $seoRow4['seoDescription'];
                                                            $seoKeywords4        = $seoRow4['seoKeywords'];
                                                            $seoRobots4          = $seoRow4['seoRobots'];
                                                            $seoPageContentType4 = $seoRow4['seoPageContentType'];
                                                            $seoImageURL4        = $seoRow4['seoImageURL'];
                                                        ?>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Title</label>
                                                                <input type="text" class="form-control" id="seoTitle" name="seoTitle" value="<?php echo htmlspecialchars($seoTitle4); ?>">
                                                                 <input type="hidden" id="seoID" name="seoID" value="4">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Description</label>
                                                                <input type="text" class="form-control" id="seoDescription" name="seoDescription" value="<?php echo htmlspecialchars($seoDescription4); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Keywords</label>
                                                                <input type="text" class="form-control" id="seoKeywords" name="seoKeywords" value="<?php echo htmlspecialchars($seoKeywords4); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Robots</label>
                                                                <input type="text" class="form-control" id="seoRobots" name="seoRobots" value="<?php echo htmlspecialchars($seoRobots4); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Page Content Type</label>
                                                                <input type="text" class="form-control" id="seoPageContentType" name="seoPageContentType" value="<?php echo htmlspecialchars($seoPageContentType4); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Image URL</label>
                                                                <input type="text" class="form-control" id="seoImageURL" name="seoImageURL" value="<?php echo htmlspecialchars($seoImageURL4); ?>">
                                                            </div>
                                                        </div>
                                                       
                                                    </div>
                                                    <div class="mt-2 d-flex justify-content-end">
                                                        <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                                        <button type="submit" id="blogSubmit" name="blogSubmit" class="btn btn-primary">Submit</button>
                                                    </div>
                                                    </form>
                                                </div>
                                            </div> 
                                        </div>
                                    </div>
                                </div>

                                
                            </div>
                            
                        </div>
                    </div>
                <?php } ?> 
                    <!---->





                     <!-- Main Content -->
                     <?php if(isset($_GET['type']) && isset($_GET['details'])) { ?> 
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="d-flex align-items-start">
                            <?php $type = ucfirst($_GET['type']);
                                  $details = ucfirst($_GET['details']); 
                                  $seoIDcb = 0;
                                  if($type == 'Chef') {
                                        $chefSql      = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$details AND chefActive='Active' AND chefFlag=1");
                                        $chefRow      = mysqli_fetch_array($chefSql);
                                        $detailsName = trim($chefRow['chefFirstName']).' '.trim($chefRow['chefLastName']);  
                                  }

                                  if($type == 'Blog') {
                                     $blogSql     = $mysqli->query("SELECT * FROM blog WHERE blogFlag=1 AND blogID=$details");
                                     $blogRow     = mysqli_fetch_array($blogSql);
                                     $detailsName = trim($blogRow['blogTitle']);
                                  }

                                  $type1 = $type.' Details';
                                  $seoSqlcb = $mysqli->query("SELECT * FROM website_seo WHERE seoPage='$type1' AND seoDetailsID=$details AND seoFlag=1");
                                    if(mysqli_num_rows($seoSqlcb) == 1) {
                                        $seoRowcb =  mysqli_fetch_assoc($seoSqlcb);
                                        $seoIDcb  = $seoRowcb['seoID'];
                                    }

                                  ?>
                            
                            <div class="nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                <button class="nav-link active" style="width: 10rem;" id="v-pills-home-tab" data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home" aria-selected="true"><?php echo $type; ?> Details</button>
                            </div>
                            
                            <div class="tab-content" id="v-pills-tabContent"> 
                                
                                <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-lg-8 col-sm-12">
                                            <div class="card mb-4">
                                                <div class="card-header">
                                                    <h5 class="mb-3">Manage SEO Meta Tags for <?php echo $type; ?> Details</h5>
                                                    <h5 class="mb-3"><?php echo $detailsName; ?></h5>
                                                </div>
                                                <div class="card-body">
                                                    <form id="manageSeoForm" name="manageSeoForm" action="adm-manage-seo.php" method="POST">
                                                    <div class="row mb-3">
                                                        <?php 
                                                        if($seoIDcb > 0) {
                                                            $seoSql = $mysqli->query("SELECT * FROM website_seo WHERE seoID=$seoIDcb");
                                                            $seoRow =  mysqli_fetch_assoc($seoSql);
                                                            $seoTitle           = $seoRow['seoTitle'];
                                                            $seoDescription     = $seoRow['seoDescription'];
                                                            $seoKeywords        = $seoRow['seoKeywords'];
                                                            $seoRobots          = $seoRow['seoRobots'];
                                                            $seoPageContentType = $seoRow['seoPageContentType'];
                                                            $seoImageURL        = $seoRow['seoImageURL'];
                                                        }
                                                        ?>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Title</label>
                                                                <input type="text" class="form-control" id="seoTitle" name="seoTitle" value="<?php echo htmlspecialchars($seoTitle); ?>">
                                                                 <input type="hidden" id="seoIDcb" name="seoIDcb" value="<?php echo $seoIDcb; ?>">
                                                                 <input type="hidden" id="type" name="type" value="<?php echo $type; ?>">
                                                                 <input type="hidden" id="details" name="details" value="<?php echo $details; ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Description</label>
                                                                <input type="text" class="form-control" id="seoDescription" name="seoDescription" value="<?php echo htmlspecialchars($seoDescription); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Keywords</label>
                                                                <input type="text" class="form-control" id="seoKeywords" name="seoKeywords" value="<?php echo htmlspecialchars($seoKeywords); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Robots</label>
                                                                <input type="text" class="form-control" id="seoRobots" name="seoRobots" value="<?php echo htmlspecialchars($seoRobots); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Page Content Type</label>
                                                                <input type="text" class="form-control" id="seoPageContentType" name="seoPageContentType" value="<?php echo htmlspecialchars($seoPageContentType); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Image URL</label>
                                                                <input type="text" class="form-control" id="seoImageURL" name="seoImageURL" value="<?php echo htmlspecialchars($seoImageURL); ?>">
                                                            </div>
                                                        </div>
                                                       
                                                    </div>
                                                    <div class="mt-2 d-flex justify-content-end">
                                                        <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                                        <button type="submit" id="cbSubmit" name="cbSubmit" class="btn btn-primary">Submit</button>
                                                    </div>
                                                    </form>
                                                </div>
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                
                                
                            </div>
                            
                        </div>
                    </div>
                <?php } ?> 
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

</body>
</html>
