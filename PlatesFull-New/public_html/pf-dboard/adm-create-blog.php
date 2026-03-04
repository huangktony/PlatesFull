<?php
    include('include-config.php');
    $pageTitle = 'Create Blog | Admin Dashboard';
    $buttonName = "Create";

    $blogIDVal = 0; 
    $blogTitle = $blogCategory = $blogLink = $blogDate = $blogImage =  "";


$name = ''; $type = ''; $size = ''; $error = '';
function compress_image($source_url, $destination_url, $quality) {
    $info = getimagesize($source_url);
    if ($info['mime'] == 'image/jpeg')
        $image = imagecreatefromjpeg($source_url);   
    elseif ($info['mime'] == 'image/gif') 
        $image = imagecreatefromgif($source_url);
    elseif ($info['mime'] == 'image/png') 
        $image = imagecreatefrompng($source_url); 
    imagejpeg($image, $destination_url, $quality);
    return $destination_url; 
}



    if(isset($_POST['submit'])) {  
        //echo "<pre>"; print_r($_POST); exit;
        $userID           = $_SESSION['pfd-details']['userID'];
        $blogID           = trim($_POST['blogID']);

        $blogUniqueID     = substr(str_shuffle('0123456789'),1,10);
    $blogUniqueID     = strtoupper($blogUniqueID);

        $blogTitle        = trim($_POST['blogTitle']);
        $blogTitle        = str_replace('"','\"',$blogTitle);
        $blogTitle        = str_replace("'","\'",$blogTitle);

        $blogCategory     = trim($_POST['blogCategory']);
        $blogCategory     = str_replace('"','\"',$blogCategory);
        $blogCategory     = str_replace("'","\'",$blogCategory);

        $blogDetails     = trim($_POST['blogDetails']);
        $blogDetails     = str_replace('"','\"',$blogDetails);
        $blogDetails     = str_replace("'","\'",$blogDetails);

        $blogAuthor     = trim($_POST['blogAuthor']);
        $blogAuthor     = str_replace('"','\"',$blogAuthor);
        $blogAuthor     = str_replace("'","\'",$blogAuthor);

        $blogTags     = trim($_POST['blogTags']);
        $blogTags     = str_replace('"','\"',$blogTags);
        $blogTags     = str_replace("'","\'",$blogTags);


        $blogLink         = trim($_POST['blogLink']);
        $blogDate         = trim($_POST['blogDate']);

        $blogActive       = 'Online';
        $blogAddedBy      = $_SESSION['pfd-details']['userID'];
        $blogModifiedBy   = $_SESSION['pfd-details']['userID'];
        $blogCreatedDate  = date('Y-m-d h:i:s'); 
        $blogModifiedDate = date('Y-m-d h:i:s'); 
        $blogStatus       = 1;
        $blogFlag         = 1;

        if(isset($_POST['slim'])) { $a = $_POST['slim']; }
        $blogImageArr = array();
        $userDP1      = json_decode($a[0]);
        if($userDP1 != "") {
            foreach ($userDP1 as $idx => $stand) {
              $aa1[] = $stand;
            }
            $userImage1      = $aa1[1];
            $source_file1    = 'tmp/' . $userImage1;
            $extension       = end(explode(".", $userImage1));
            $newDP1          =  'blog-'.rand('1000','9999').'.'.$extension; 
            $newDP1          = preg_replace("/\s+/", "", $newDP1);
            compress_image($source_file1, $cmsImagesFolder.$newDP1, 80);
            $blogImageArr[1] = $newDP1;    
        }
        if($userDP1 == '') { $blogImageArr[1] = $_POST['imgVal1']; }
        $blogImage = $blogImageArr[1];
        
        if($blogID == 0) {
            $blogInsertSql = $mysqli->query("INSERT INTO blog (blogUniqueID, blogTitle, blogCategory, blogDetails, blogAuthor, blogTags, blogLink, blogDate, blogImage, blogActive, blogAddedBy, blogModifiedBy, blogCreatedDate, blogModifiedDate, blogStatus, blogFlag) VALUES ('$blogUniqueID', '$blogTitle', '$blogCategory', '$blogDetails', '$blogAuthor', '$blogTags', '$blogLink', '$blogDate' , '$blogImage', '$blogActive', '$blogAddedBy', '$blogModifiedBy', '$blogCreatedDate', '$blogModifiedDate', '$blogStatus', '$blogFlag') ");
            if($blogInsertSql == true) {
                header("Location:adm-manage-blogs.php?insmsg=success"); exit;
            }
            if($blogInsertSql == false) {
                header("Location:adm-manage-blogs.php?msg=failed"); exit;
            }
        }

        if($blogID > 0) {
            $blogUpdateSql = $mysqli->query("UPDATE blog SET blogTitle='$blogTitle', blogCategory='$blogCategory', blogDetails='$blogDetails', blogAuthor='$blogAuthor', blogTags='$blogTags', blogLink='$blogLink', blogDate='$blogDate',  blogImage='$blogImage' , blogModifiedBy='$blogModifiedBy' WHERE blogID='$blogID'");
            if($blogUpdateSql == true) {
                header("Location:adm-manage-blogs.php?upmsg=success"); exit;
            }
            if($blogUpdateSql == false) {
                header("Location:adm-manage-blogs.php?msg=failed"); exit;
            }
        }
    }


    if(isset($_GET['eid'])){
        $buttonName   = 'Update';
        $pageTitle    = 'Update Blog | Admin Dashboard';
        $blogIDVal    = $_GET['eid'];
        $blogSql      = $mysqli->query("SELECT * FROM blog WHERE blogID='$blogIDVal'");
        $blogSqlCount = mysqli_num_rows($blogSql);
            if($blogSqlCount == 1) {
                $blogRow      = mysqli_fetch_array($blogSql);
                $blogTitle    = trim($blogRow['blogTitle']);
                $blogCategory = trim($blogRow['blogCategory']);

                $blogDetails     = trim($blogRow['blogDetails']);
                $blogAuthor    = trim($blogRow['blogAuthor']); 

                $blogLink     = trim($blogRow['blogLink']);
                $blogDate     = trim($blogRow['blogDate']); 
                $blogImage    = trim($blogRow['blogImage']);
                $blogActive   = trim($blogRow['blogActive']);
            }
            if($blogSqlCount == 0) {
                 header("Location:adm-manage-blogs.php?msg=noedit"); exit;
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
                    
                    <!-- Admin Dashboard -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-lg-12 col-sm-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h3 class="fw-semibold"><?php echo $buttonName; ?> Blog</h3>
                                    </div>
                                    <div class="card-body">
                                        <form id="smform" name="smform" action="adm-create-blog.php" method="POST">
                                             <input type="hidden" id="blogID" name="blogID" value="<?php echo $blogIDVal; ?>" required>
                                            <div class="row mb-3">
                                                <!-- <div class="col-12"> -->

                                               <div class="col-lg-4 col-sm-12 mb-3">
                                                    <label class="form-label">Category</label>
                                                    <select required class="select2 form-select" id="blogCategory" name="blogCategory" required>
                                                        <option value=""></option>
                                                         <?php  $bcSql = $mysqli->query("SELECT * FROM sm_blog_category WHERE blogcategoryStatus=1 AND blogcategoryFlag=1 ORDER BY blogcategoryID DESC");
                                                                    while($bcRow = mysqli_fetch_array($bcSql)) {
                                                                    $blogcategoryID           = trim($bcRow['blogcategoryID']);
                                                                    $blogcategoryName     = trim($bcRow['blogcategoryName']); ?>  
                                                <option value="<?php echo $blogcategoryID; ?>" <?php if($blogcategoryID == $blogCategory) { echo "Selected"; } ?>><?php echo $chefFirstName; ?> <?php echo $blogcategoryName; ?></option>
                                                <?php } ?>
                                                    </select>
                                                </div>

                                                    <div class="col-8 mb-3">
                                                        <label class="form-label">Blog Title</label>
                                                        <input type="text" class="form-control" id="blogTitle" name="blogTitle" value="<?php echo $blogTitle; ?>" required>
                                                    </div>
                                                   <!--  <div class="col-6 mb-3">
                                                        <label class="form-label">Blog Full Link</label>
                                                        <input type="text" class="form-control" id="blogLink" name="blogLink" required value="<?php echo $blogLink; ?>">
                                                    </div> -->
                                                    <div class="col-4 mb-3">
                                                        <label class="form-label">Blog Date</label>
                                                        <!--<input type="text" class="form-control" id="blogDate" name="blogDate" required value="<?php echo $blogDate; ?>">-->
                                                        <input class="form-control" type="text" name="blogDate" id="flatpickr-date1" placeholder="Select date" value="<?php echo $blogDate; ?>" required />
                                                    </div>
                                                    <div class="col-4 mb-3">
                                                        <label class="form-label">Blog Author</label>
                                                        <input type="text" class="form-control" id="blogAuthor" name="blogAuthor" required value="<?php echo $blogAuthor; ?>">
                                                    </div>
                                                    
                                                    <div class="col-4 mb-3">
                                                        <label class="form-label">Blog Image</label>
                                                        <div class="slim" data-service="async.php" data-fetcher="fetch.php" data-ratio="3:2" data-size="900,600" id="my-cropper">
                                                            <input type="file" id="slim" name="slim[]">
                                                            <?php if ($blogImage != '') { ?> <img src="<?php echo $cmsImagesFolder; ?>/<?php echo $blogImage; ?>" alt="<?php echo $blogImage; ?>"> <?php } ?>
                                                        </div>
                                                        <input type="hidden" id="imgVal1" name="imgVal1" value="<?php echo $blogImage; ?>">
                                                        <small><em>Recommended Size:</em><br> 900px X 600px [or] 3:2 ratio</small>
                                                    </div>

                                                    <div class="col-8 mb-3">
                                                        <label class="form-label">Blog Description</label>
                                                        <textarea type="text" class="form-control" rows="10" id="blogDetails" name="blogDetails"><?php echo $blogDetails; ?></textarea>
                                                    </div>

                                                <!-- </div> -->
                                            </div>
                                            <div class="mt-2 d-flex justify-content-end">
                                                <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                                <button type="submit" id="submit" name="submit" class="btn btn-primary"><?php echo $buttonName; ?></button>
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
    
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        $("#flatpickr-date1").flatpickr({
            dateFormat: "Y-m-d"
        });
    </script>
    <!---->

    <script>
      tinymce.init({
        selector: 'textarea#blogDetails',
        menubar: 'edit view format',
        plugins: 'lists image imagetools',
        toolbar: 'image undo redo | blocks | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent removeformat',
        convert_urls: false
      });
    </script>
    
    <script src="../js/slim.kickstart.min.js"></script>
    <script>
      // load this code when the document has loaded
      document.addEventListener('DOMContentLoaded', function() {

          // get a reference to the remove button
          var button = document.querySelector('#remove-button');

          // listen to clicks on the remove button
          button.addEventListener('click', function() {

              // get the element with id 'my-cropper'
              var element = document.querySelector('#my-cropper');

              // find the cropper attached to the element
              var cropper = Slim.find(element);

              // call the remove method on the cropper
              cropper.remove();

          });
      });
    </script>
    <!---->
</body>
</html>
