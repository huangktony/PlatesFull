<?php
    include('include-config.php');
    $pageTitle = 'Manage Videos | Admin Dashboard';

    $msg = $fmsg =  $msg1 = $fmsg1 = "";
    if(isset($_GET['fmsg']) && $_GET['fmsg'] == 'failed') {  $fmsg = 'Something went wrong.Try again!';  }
    if(isset($_GET['upmsg']) && $_GET['upmsg'] == 'success') { $msg = 'Links updated successfully!'; }

     if(isset($_GET['fmsgmv']) && $_GET['fmsgmv'] == 'failed') {  $fmsg1 = 'Something went wrong.Try again!';  }
    if(isset($_GET['upmsgmv']) && $_GET['upmsgmv'] == 'success') { $msg1 = 'Links updated successfully!'; }

    if(isset($_POST['submit'])) { 
         $link1 = trim($_POST['link1']);
         $link2 = trim($_POST['link2']);
         $link3 = trim($_POST['link3']);
         $link4 = trim($_POST['link4']);
            $updateSql1 = $mysqli->query("UPDATE videos SET videoLink='$link1' WHERE videoID=1");
            $updateSql2 = $mysqli->query("UPDATE videos SET videoLink='$link2' WHERE videoID=2");
            $updateSql3 = $mysqli->query("UPDATE videos SET videoLink='$link3' WHERE videoID=3");
            $updateSql4 = $mysqli->query("UPDATE videos SET videoLink='$link4' WHERE videoID=4");
            if($updateSql1 == true && $updateSql2 == true && $updateSql3 == true && $updateSql4 == true) {
                header("Location: adm-manage-videos.php?upmsg=success"); exit;
            }
            if($updateSql1 == false || $updateSql2 == false || $updateSql3 == false || $updateSql4 == false) {
                header("Location: adm-manage-videos.php?fmsg=failed"); exit;
            }
    }

    if(isset($_POST['mvsubmit'])) { 
        $link1        = trim($_POST['mvlink1']);
        $title1       = trim($_POST['mvtitle1']);
        $description1 = trim($_POST['mvdescription1']);

        $link2        = trim($_POST['mvlink2']);
        $title2       = trim($_POST['mvtitle2']);
        $description2 = trim($_POST['mvdescription2']);

        $link3        = trim($_POST['mvlink3']);
        $title3       = trim($_POST['mvtitle3']);
        $description3 = trim($_POST['mvdescription3']);

         $link4        = trim($_POST['mvlink4']);

         $link2 = trim($_POST['mvlink2']);
            $updateSql1 = $mysqli->query("UPDATE videos SET videoLink='$link1', videoTitle='$title1', videoDescription='$description1' WHERE videoID=5");
            $updateSql2 = $mysqli->query("UPDATE videos SET videoLink='$link2', videoTitle='$title2', videoDescription='$description2' WHERE videoID=6");
            $updateSql3 = $mysqli->query("UPDATE videos SET videoLink='$link3', videoTitle='$title3', videoDescription='$description3' WHERE videoID=7");

             $updateSql4 = $mysqli->query("UPDATE videos SET videoLink='$link4' WHERE videoID=8");

            if($updateSql1 == true && $updateSql2 == true && $updateSql3 == true && $updateSql4 == true) {
                header("Location: adm-manage-videos.php?upmsgmv=success"); exit;
            }
            if($updateSql1 == false || $updateSql2 == false) {
                header("Location: adm-manage-videos.php?fmsgmv=failed"); exit;
            }
    }

    $videoLinkArr = $videoTitleArr = $videoDescriptionArr = array();
    $l = 1;
    $linkSql = $mysqli->query("SELECT * FROM videos");
    While($linkRow = mysqli_fetch_array($linkSql)) {
        $videoID                 = $linkRow['videoID'];
        $videoLinkArr[$l]        = $linkRow['videoLink'];
        $videoTitleArr[$l]       = $linkRow['videoTitle'];
        $videoDescriptionArr[$l] = $linkRow['videoDescription'];
        $l++;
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
                        <h3 class="fw-semibold mb-4">Manage Videos</h3>
                        <div class="row">
                            <div class="col-lg-6 col-sm-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="mb-3">For Home Page:</h5>
                                    </div>
                                    <div class="card-body">
                                    <form id="hvform" name="hvform" action="adm-manage-videos.php" method="POST">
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
                                            
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Home Page Banner Video Link</label>
                                                    <input type="text" class="form-control" id="mvlink4" name="mvlink4" value="<?php echo $videoLinkArr[8]; ?>">
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Marketing Video Link #1</label>
                                                    <input type="text" class="form-control" id="mvlink1" name="mvlink1" value="<?php echo $videoLinkArr[5]; ?>">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Marketing Video Title #1</label>
                                                    <input type="text" class="form-control" id="mvtitle1" name="mvtitle1" value="<?php echo $videoTitleArr[5]; ?>">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Marketing Video Description #1</label>
                                                    <textarea type="text" class="form-control" id="mvdescription1" name="mvdescription1"><?php echo $videoDescriptionArr[5]; ?></textarea>
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Marketing Video Link #2</label>
                                                    <input type="text" class="form-control" id="mvlink2" name="mvlink2" value="<?php echo $videoLinkArr[6]; ?>">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Marketing Video Title #2</label>
                                                    <input type="text" class="form-control" id="mvtitle2" name="mvtitle2" value="<?php echo $videoTitleArr[6]; ?>">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Marketing Video Description #2</label>
                                                    <textarea type="text" class="form-control" id="mvdescription2" name="mvdescription2"><?php echo $videoDescriptionArr[6]; ?></textarea>
                                                </div>
                                            </div>
                                             <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Marketing Video Link #3</label>
                                                    <input type="text" class="form-control" id="mvlink3" name="mvlink3" value="<?php echo $videoLinkArr[7]; ?>">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Marketing Video Title #3</label>
                                                    <input type="text" class="form-control" id="mvtitle3" name="mvtitle3" value="<?php echo $videoTitleArr[7]; ?>">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Marketing Video Description #3</label>
                                                    <textarea type="text" class="form-control" id="mvdescription3" name="mvdescription3"><?php echo $videoDescriptionArr[7]; ?></textarea>
                                                </div>
                                            </div>
                                            <hr>
                                        </div>
                                        <div class="mt-2 d-flex justify-content-end">
                                            <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                            <button type="submit" id="mvsubmit" name="mvsubmit" class="btn btn-primary">Submit</button>
                                        </div>
                                    </form>
                                    </div>
                                </div> 
                            </div>
                            
                            <div class="col-lg-6 col-sm-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="mb-3">For Chef Sign-up Page:</h5>
                                    </div>
                                    <div class="card-body">
                                    <form id="mvform" name="mvform" action="adm-manage-videos.php" method="POST">
                                        <div class="row mb-3">
                                            <?php if($msg != '') { ?>
                                            <div class="alert alert-primary alert-dismissible" role="alert">
                                                <?php echo $msg; ?>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                            <?php } ?>

                                            <?php if($fmsg != '') { ?>
                                            <div class="alert alert-primary alert-dismissible" role="alert">
                                                <?php echo $fmsg; ?>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                            <?php } ?>
                                            
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Promo Video Link #1</label>
                                                    <input type="text" class="form-control" id="videoLink1" name="link1" value="<?php echo $videoLinkArr[1]; ?>">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Promo Video Link #2</label>
                                                    <input type="text" class="form-control" id="videoLink1" name="link2" value="<?php echo $videoLinkArr[2]; ?>">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Promo Video Link #3</label>
                                                    <input type="text" class="form-control" id="videoLink1" name="link3" value="<?php echo $videoLinkArr[3]; ?>">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Promo Video Link #4</label>
                                                    <input type="text" class="form-control" id="videoLink1" name="link4" value="<?php echo $videoLinkArr[4]; ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-2 d-flex justify-content-end">
                                            <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                            <button type="submit" id="submit" name="submit" class="btn btn-primary">Submit</button>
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

</body>
</html>
