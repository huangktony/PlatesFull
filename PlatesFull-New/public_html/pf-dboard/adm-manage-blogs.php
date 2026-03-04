<?php
    include('include-config.php');
    $pageTitle = 'Manage Blogs | Admin Dashboard';

    $msg = $fmsg = "";
if(isset($_GET['insmsg']) && $_GET['insmsg'] == 'success') { $msg = 'Blog created successfully!'; }
if(isset($_GET['upmsg']) && $_GET['upmsg'] == 'success') { $msg = 'Blog updated successfully!'; }
if(isset($_GET['delmsg']) && $_GET['delmsg'] == 'deleted') { $msg = 'Blog deleted successfully!'; }
if(isset($_GET['showmsg']) && $_GET['showmsg'] == 'show') { $msg = 'Blog Activated successfully!'; }
if(isset($_GET['hidemsg']) && $_GET['hidemsg'] == 'hide') { $msg = 'Blog deactivated successfully!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'noedit') { $fmsg = 'Blog not found!'; }
if(isset($_GET['insseomsg']) && $_GET['insseomsg'] == 'success') { $msg = 'Blog SEO details added successfully!'; }
if(isset($_GET['upseomsg']) && $_GET['upseomsg'] == 'success') { $msg = 'Blog SEO details updated successfully!'; }

if(isset($_GET['did'])) {
    $did = $_GET['did']; 
    $delete = $mysqli->query("UPDATE blog SET blogFlag=0 WHERE blogID=$did");
    if($delete == true) {
    header("location:adm-manage-blogs.php?delmsg=deleted");
    }
}

if(isset($_GET['show'])) {
    $show = $_GET['show']; 
    $showSql = $mysqli->query("UPDATE blog SET blogActive='Online' WHERE blogID=$show");
    if($showSql == true) {
    header("location:adm-manage-blogs.php?showmsg=show");
    }
}


if(isset($_GET['hide'])) {
    $hide = $_GET['hide']; 
    $hideSql = $mysqli->query("UPDATE blog SET blogActive='Offline' WHERE blogID=$hide");
    if($hideSql == true) {
     header("location:adm-manage-blogs.php?hidemsg=hide");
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
                        <div class="row">
                        <?php if($msg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                        <?php echo $msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div><?php } ?>

                        <?php if($fmsg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                        <?php echo $fmsg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div><?php } ?>

                            <div class="col-12">
                                <div class="card">
                                    <h3 class="p-4 fw-semibold">Manage Blogs</h3>
                                    <div class="card-datatable table-responsive mb-5">
                                        <table id="blog-tbl" class="datatables-order table border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-nowrap" style="text-transform: none;">S.No</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Blog Image</th>
                                                     <th class="text-nowrap" style="text-transform: none;">Blog Category</th>
                                                     

                                                    <th class="text-nowrap" style="text-transform: none;">Blog Title</th>
                                                    <!-- <th class="text-nowrap" style="text-transform: none;">Blog Full Link</th> -->
                                                     <th class="text-nowrap" style="text-transform: none;">Author</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Blog Date</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Status</th>
                                                    <th class="text-nowrap" style="text-transform: none;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $i = 1;
                                                $blogSql      = $mysqli->query("SELECT * FROM blog WHERE blogFlag=1 ORDER BY blogID DESC");
                                                    $blogSqlCount = mysqli_num_rows($blogSql);
                                                        if($blogSqlCount > 0) {
                                                            while($blogRow     = mysqli_fetch_array($blogSql)) {
                                                                 $blogID       = trim($blogRow['blogID']);
                                                                 $blogTitle    = trim($blogRow['blogTitle']);
                                                                 $blogCategory = trim($blogRow['blogCategory']);
                                                                 $bcSql = $mysqli->query("SELECT * FROM sm_blog_category WHERE blogcategoryID=$blogCategory");
                                                                   $bcRow = mysqli_fetch_array($bcSql);
                                                                    $blogcategoryID           = trim($bcRow['blogcategoryID']);
                                                                    $blogcategoryName     = trim($bcRow['blogcategoryName']); 

                                                                 $blogLink     = trim($blogRow['blogLink']);
                                                                 $blogDate     = trim($blogRow['blogDate']); 
                                                                 $blogImage    = trim($blogRow['blogImage']);
                                                                 $blogActive   = trim($blogRow['blogActive']);

                                                                 $blogDetails  = trim($blogRow['blogDetails']);
                                                                 $blogAuthor   = trim($blogRow['blogAuthor']); 

                                                                  $imagePath = $urlCMSImagesLink.'/'.$blogImage; 

                                    if(file_exists($_SERVER['DOCUMENT_ROOT']."/cms-images/".$blogImage)) {
                                       $imagePath = $cmsImagesFolder.'/'.$blogImage;
                                    }
                                    if($blogImage == '' || (!file_exists($_SERVER['DOCUMENT_ROOT']."/cms-images/".$blogImage))) {
                                        $imagePath = $noImagesFolder.'/no-image-blog.png';
                                    }

                                                             ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><img class="img-thumbnail me-3" style="max-width: 100px;" src="<?php echo $imagePath; ?>" /></td>
                                                    

                                                     <td><?php echo $blogcategoryName; ?></td>
                                                     <td><?php echo $blogTitle; ?></td>
                                                     

                                                    <!-- <td><a href="<?php echo $blogLink; ?>" target="_blank"><?php echo $blogLink; ?></a></td> -->
                                                     <td><?php echo $blogAuthor; ?></td>
                                                    <td><?php echo $blogDate; ?></td>
                                                    <td><?php if($blogActive == 'Online') { ?><span class="text-primary">Online</span><?php } ?>
                                                    <?php if($blogActive == 'Offline') { ?><span class="text-warning">Offline</span></td><?php } ?>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                                <i class="ti ti-dots-vertical"></i>
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <?php if($blogActive == 'Online') { ?>
                                                                <a class="dropdown-item" href="adm-manage-blogs.php?hide=<?php echo $blogID; ?>"><i class="ti ti-brand-telegram"></i>Go Offline</a>
                                                                <?php } ?>
                                                                <?php if($blogActive == 'Offline') { ?>
                                                                <a class="dropdown-item" href="adm-manage-blogs.php?show=<?php echo $blogID; ?>"><i class="ti ti-brand-telegram"></i>Go Online</a>
                                                                <?php } ?>
                                                                <a class="dropdown-item" href="adm-create-blog.php?eid=<?php echo $blogID; ?>"><i class="ti ti-pencil me-1"></i> Edit</a>
                                                                  <a class="dropdown-item" href="adm-manage-seo.php?details=<?php echo $blogID; ?>&type=blog"><i class="ti ti-pencil me-1"></i> SEO</a>
                                                                <a class="dropdown-item" onclick="return confirm('Are you sure you want to delete this blog?');" href="adm-manage-blogs.php?did=<?php echo $blogID; ?>"><i class="ti ti-trash me-1"></i> Delete</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php $i++; } } ?>
                                            </body>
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
        new DataTable('#blog-tbl', {
            layout: {
                topStart: {
                    buttons: [
                        'pageLength'
                    ]
                }
            }
        });
    </script>
    <!---->

</body>
</html>
