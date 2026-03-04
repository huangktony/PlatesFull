<?php
include('include-config.php');

if(isset($_GET['bloguid'])) {
    $bloguid      = $_GET['bloguid'];
    $blogSql      = $mysqli->query("SELECT * FROM blog WHERE blogUniqueID='$bloguid' AND blogActive='Online' AND blogFlag=1");
    $blogSqlCount = mysqli_num_rows($blogSql);

    if($blogSqlCount == 0) {
        header('location: '.$pgl_blog_listing); exit;
    }

    if($blogSqlCount > 0) {
        $blogRow     = mysqli_fetch_array($blogSql);
        $blogID           = trim($blogRow['blogID']);
        $blogTitle        = trim($blogRow['blogTitle']);

        $blogCategory     = trim($blogRow['blogCategory']);
        $bcSql = $mysqli->query("SELECT * FROM sm_blog_category WHERE blogcategoryID=$blogCategory");
        $bcRow            = mysqli_fetch_array($bcSql);
        $blogcategoryID   = trim($bcRow['blogcategoryID']);
        $blogcategoryName = trim($bcRow['blogcategoryName']); 

        $blogLink         = trim($blogRow['blogLink']);
        $blogDate         = date_create($blogRow['blogDate']);
        $blogDate         = date_format($blogDate, 'd-M-Y');

        $blogImage        = trim($blogRow['blogImage']);
        $blogActive       = trim($blogRow['blogActive']);

        $blogDetails      = trim($blogRow['blogDetails']);
        $blogAuthor       = trim($blogRow['blogAuthor']);  

        $imagePath = $urlCMSImagesLink.'/'.$blogImage; 
        if(file_exists($_SERVER['DOCUMENT_ROOT']."/cms-images/".$blogImage)) {
           $imagePath = $urlCMSImagesLink.'/'.$blogImage;
        }
        if($blogImage == '' || (!file_exists($_SERVER['DOCUMENT_ROOT']."/cms-images/".$blogImage))) {
            $imagePath = $urlNoImagesLink.'/no-image-blog.png';
        }
    }
}

$seoSql             = $mysqli->query("SELECT * FROM website_seo WHERE seoPage='Blog Details' AND seoDetailsID='$blogID' AND seoFlag=1");
$seoRow             =  mysqli_fetch_assoc($seoSql);
$seoTitle           = $seoRow['seoTitle'];  //html_entity_decode($seoTitle);
$seoDescription     = $seoRow['seoDescription'];
$seoKeywords        = $seoRow['seoKeywords'];
$seoRobots          = $seoRow['seoRobots'];
$seoPageContentType = $seoRow['seoPageContentType'];
$seoImageURL        = $seoRow['seoImageURL'];   

?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Blog | <?php echo $blogTitle; ?> | Platesfull</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="title" content="<?php echo $seoTitle; ?>">
    <meta name="description" content="<?php echo $seoDescription; ?>">
    <meta name="keywords" content="<?php echo $seoKeywords; ?>">
    <meta name="robots" content="<?php echo $seoRobots; ?>">
    <meta property="og:title" content="<?php echo $seoTitle; ?>">
    <meta property="og:site_name" content="Platesfull">
    <meta property="og:url" content="<?php echo $domainName; ?>">
    <meta property="og:description" content="<?php echo $seoDescription; ?>">
    <meta property="og:type" content="<?php echo $seoPageContentType; ?>">
    <meta property="og:image" content="<?php echo $seoImageURL; ?>">
    
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo FAVICON; ?>">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css"> 
</head>

<body>

    <!--Preloader-->
    <?php include('include-preloader.php'); ?>
    <!---->

    <!-- Scroll Top -->
    <div class="scroll-top" data-target="html">
        <i class="fas fa-chevron-up"></i>
    </div>
    <!---->

    <!-- Header -->
    <?php include('include-header.php'); ?>
    <!---->

    <!-- Main -->
    <main class="main">

        <!-- Section Blog Article -->
        <section class="section section-chef-details pt-2">
            <div class="container">
                <!-- Blog Section Start -->
                <!--<div class="shop-product-section section section-padding">-->
                <!--    <div class="container">-->
                        <div class="row">
                            <div class="col-lg-9 col-12">
                                <div class="single-blog">
                                    <div class="single-blog-image mb-4">
                                        <img class="rounded mx-auto d-block" loading="lazy" src="<?php echo $imagePath; ?>" alt="<?php echo $blogTitle; ?>">
                                    </div>
                                    <div class="single-blog-content">
                                        <p class="fs-5 mb-2" style="color: var(--col-secondary);"><?php echo $blogcategoryName; ?></p>
                                        <h4 class="single-blog-title mb-3"><?php echo $blogTitle; ?></h4>
                                        <p class="mb-3">Posted by <b class="hk-secondary-text" style="color: var(--col-secondary);"><em><?php echo $blogAuthor; ?></em></b> on <?php echo $blogDate; ?></p>
                                        <div class="single-blog-description">
                                            <div class="d-block mb-5">
                                                <?php echo $blogDetails; ?>
                                            </div>
                                        </div>
                                        <!--<div class="row justify-content-between">-->
                                        <!--    <div class="col-auto">-->
                                        <!--        <h6>Share:</h6>-->
                                        <!--        <div class="single-blog-share">-->
                                        <!--            <a href="" target="_blank"><img src="<?php echo $domainName; ?>/assets/img/icons/facebook.png" alt=""></a>-->
                                        <!--            <a href="" target="_blank"><img src="<?php echo $domainName; ?>/assets/img/icons/youtube.png" alt="youtube"></a>-->
                                        <!--            <a href="" target="_blank"><img src="<?php echo $domainName; ?>/assets/img/icons/linkedin.png" alt="linkedin"></a>-->
                                        <!--            <a href="" target="_blank"><img src="<?php echo $domainName; ?>/assets/img/icons/gmail.png" alt="gmail"></a>-->
                                        <!--        </div>-->
                                        <!--    </div>-->
                                        <!--</div>-->
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-12">
                                <div class="blog-sidebar-item mb-5">
                                    <p class="fs-5 mb-2">Search</p>
                                    <div class="blog-sidebar-body">
                                        <form name="searchByName" id="searchByName" action="<?php echo $pgl_blog_listing; ?>" method="POST">
                                            <div class="input-box">
                                                <i class="fas fa-search" title="click to search" onclick=""></i>
                                                <input class="input" type="text" name="keywordBlog" id="keywordBlog"
                                                    placeholder="Search Blog . . ." value="">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="blog-sidebar-item mb-5">
                                    <p class="fs-5 mb-2">Recent Post</p>
                                    <div class="blog-sidebar-body">
                                        <?php  $blogSql1  = $mysqli->query("SELECT * FROM blog WHERE blogActive='Online' AND blogFlag=1 AND (blogID !=$blogID) ORDER BY RAND() LIMIT 3");
                        $blogSqlCount1 = mysqli_num_rows($blogSql1);
                            if($blogSqlCount1 > 0) {
                                while($blogRow1     = mysqli_fetch_array($blogSql1)) {
                                        $blogID1           = trim($blogRow1['blogID']);
                                        $blogUniqueID1     = trim($blogRow1['blogUniqueID']);
                                        $blogTitle1        = trim($blogRow1['blogTitle']);

                                        $blogTitleUrl1     = str_replace(' ', '-', strtolower($blogTitle1)); 
                                        $blogTitleUrl1     = clean($blogTitleUrl1);

                                        $blogCategory1     = trim($blogRow1['blogCategory']);
                                        $bcSql1  = $mysqli->query("SELECT * FROM sm_blog_category WHERE blogcategoryID=$blogCategory1");
                                        $bcRow1            = mysqli_fetch_array($bcSql1);
                                        $blogcategoryID1   = trim($bcRow1['blogcategoryID']);
                                        $blogcategoryName1 = trim($bcRow1['blogcategoryName']); 

                                        $blogLink1         = trim($blogRow1['blogLink']);
                                        $blogDate1         = date_create($blogRow1['blogDate']);
                                        $blogDate1         = date_format($blogDate1, 'd-M-Y');

                                        $blogImage1        = trim($blogRow1['blogImage']);
                                        $blogActive1       = trim($blogRow1['blogActive']);

                                        $blogDetails1      = trim($blogRow1['blogDetails']);
                                        $blogAuthor1       = trim($blogRow1['blogAuthor']);  

                                     // echo $_SERVER['DOCUMENT_ROOT'];

                                     $imagePath1 = $urlCMSImagesLink.'/'.$blogImage1; 

                                    if(file_exists($_SERVER['DOCUMENT_ROOT']."/cms-images/".$blogImage1)) {
                                       $imagePath1 = $urlCMSImagesLink.'/'.$blogImage1;
                                    }
                                    if($blogImage1 == '' || (!file_exists($_SERVER['DOCUMENT_ROOT']."/cms-images/".$blogImage1))) {
                                        $imagePath1 = $urlNoImagesLink.'/no-image-blog.png';
                                    }

                                     ?>

                                        <div class="blog-side mb-3 pb-3" style="border-bottom: 1px solid #E5E5E5;">
                                            <a href="<?php echo $pgl_blog_details; ?>/<?php echo $blogTitleUrl1; ?>/<?php echo $blogUniqueID1; ?>" class="blog-sidebar-post-thumb my-auto" style="align-self: flex-start; -webkit-box-flex: 0; flex: 0 0 80px; width: 80px; height: 70px;">
                                                <img loading="lazy" src="<?php echo $imagePath1; ?>" alt="<?php echo $blogTitle1; ?>">
                                            </a>
                                            <div class="blog-sidebar-post-content" style="-webkit-box-flex: 1; -ms-flex: 1 0; flex: 1 0;">
                                                <span style="color: var(--col-secondary); font-size: 12px;"><em><?php echo $blogcategoryName1; ?></em></span>
                                                <p class="blog-sidebar-post-title">
                                                    <a style="font-size: 16px;" href="<?php echo $pgl_blog_details; ?>/<?php echo $blogTitleUrl1; ?>/<?php echo $blogUniqueID1; ?>"><?php echo $blogTitle1; ?></a>
                                                </p>
                                                <span style="color: var(--col-secondary); font-size: 12px;"><?php echo $blogDate1; ?></span>
                                            </div>
                                        </div>
                                        <?php } } ?>

<!-- 
                                        <div class="blog-side">
                                            <a href="" class="blog-sidebar-post-thumb"><img src="<?php echo $domainName; ?>/assets/img/others/sample-img-5.png" alt=""></a>
                                            <div class="blog-sidebar-post-content">
                                                <span class="hk-secondary-text"><em>From the HQ</em></span>
                                                <p class="blog-sidebar-post-title mb-1">
                                                    <a href="">Chinese New Year and Better Coffee</a>
                                                </p>
                                                <span class="blog-sidebar-post-date">2024-07-16 02:50 pm</span>
                                            </div>
                                        </div>
                                        <div class="blog-side">
                                            <a href="" class="blog-sidebar-post-thumb"><img src="<?php echo $domainName; ?>/assets/img/others/sample-img-6.png" alt=""></a>
                                            <div class="blog-sidebar-post-content">
                                                <span class="hk-secondary-text"><em>From the HQ</em></span>
                                                <p class="blog-sidebar-post-title mb-1">
                                                    <a href="">Chinese New Year and Better Coffee</a>
                                                </p>
                                                <span class="blog-sidebar-post-date">2024-07-16 02:50 pm</span>
                                            </div>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="blog-sidebar-item ">
                                    <div class="container">
                                        <p class="fs-5 mb-2">Tags</p>
                                        <div class="sidebar-tag">
                                            <div class="blog-tags-container">
                                                <div class="blog-tags">
                                                   <?php  $bcSql = $mysqli->query("SELECT * FROM sm_blog_category WHERE blogcategoryStatus=1 AND blogcategoryFlag=1 ORDER BY blogcategoryID DESC");
                                                                while($bcRow = mysqli_fetch_array($bcSql)) {
                                                            $blogcategoryID      = trim($bcRow['blogcategoryID']);
                                                            $blogcategoryName    = trim($bcRow['blogcategoryName']); 

                                                            $blogcategoryNameUrl = str_replace(' ', '-', strtolower($blogcategoryName)); 
                                                            $blogcategoryNameUrl = clean($blogcategoryNameUrl);
                                        ?> 
                                                        <a href="<?php echo $pgl_blog_listing; ?>/<?php echo $blogcategoryNameUrl; ?>/<?php echo $blogcategoryID; ?>" class="tag"><?php echo $blogcategoryName; ?></a>
                                                    <?php }  ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                <!--    </div>-->
                <!--</div>-->
                <!-- Blog Section End -->
            </div>
        </section>
        <!---->

    </main>
    <!---->

    <!-- Footer -->
    <?php include('include-footer.php'); ?>
    <!---->


    <!-- Script -->
    <script src="<?php echo $domainName; ?>/js/jquery-3.6.0.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/bootstrap.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <!---->

</body>

</html>