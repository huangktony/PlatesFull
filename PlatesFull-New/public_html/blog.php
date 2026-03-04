<?php
include('include-config.php');

if(isset($_POST['keywordBlog'])){
    $keywordBlog = trim($_POST['keywordBlog']);
   
    $blogIDArr = array(); $blogSqlCount = 0; $searchDetail = ''; $whereQuerySearch = '';

   
    $blogSql  = $mysqli->query("SELECT * FROM blog WHERE blogActive='Online' AND blogFlag=1 AND (blogTitle LIKE '%$keywordBlog%' OR blogDetails LIKE '%$keywordBlog%')");

    $blogSqlCount = mysqli_num_rows($blogSql);          

    if($blogSqlCount > 0) { $searchDetail = $blogSqlCount.' result(s) found for <b>'.$keywordBlog.'</b>'; }  
    if($blogSqlCount == 0) { $searchDetail = 'No result(s) found for <b>'.$keywordBlog.'</b>'; }       
    
        while($blogRow       = mysqli_fetch_array($blogSql)) {
                $blogIDArr[] = trim($blogRow['blogID']);
        }

            $blogIDArrImp = implode(',',$blogIDArr);
            $whereQuerySearch = '(blogID IN ('.$blogIDArrImp.')) AND';
}

if(isset($_GET['blogcategoryid'])){
    $keywordBlog = trim($_GET['blogcategoryid']);
   
    $blogIDArr = array(); $blogSqlCount = 0; $searchDetail = ''; $whereQuerySearch = '';

 $blogSql  = $mysqli->query("SELECT * FROM blog WHERE blogActive='Online' AND blogFlag=1 AND (blogCategory='$keywordBlog')");


    $blogSqlCount = mysqli_num_rows($blogSql);     

                                        $bcSql1 = $mysqli->query("SELECT * FROM sm_blog_category WHERE blogcategoryID=$keywordBlog");
                                        $bcRow1            = mysqli_fetch_array($bcSql1);
                                        $blogcategoryName1 = trim($bcRow1['blogcategoryName']);      

    if($blogSqlCount > 0) { $searchDetail = $blogSqlCount.' result(s) found for <b style="color: var(--col-secondary);">'.$blogcategoryName1.'</b>'; }  
    if($blogSqlCount == 0) { $searchDetail = 'No result(s) found for <b>'.$blogcategoryName1.'</b>'; }        
    
        while($blogRow       = mysqli_fetch_array($blogSql)) {
                $blogIDArr[] = trim($blogRow['blogID']);
        }

            $blogIDArrImp = implode(',',$blogIDArr);
           $whereQuerySearch = '(blogID IN ('.$blogIDArrImp.')) AND';
}

$seoSql             = $mysqli->query("SELECT * FROM website_seo WHERE seoID=4");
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
    <title><?php echo $seoTitle; ?></title>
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

        <!-- Section Blog -->

        <section class="section section-chef-details">

            <div class="container">

                <div class="row grid-view mbn-30">
                    <h1 class="mb-3">Our Blog</h1>
                    <?php if (isset($searchDetail) && ($searchDetail != '')) ?>
                    <p class="text-center mb-3"><?php echo $searchDetail; ?></p>
                    
                    <?php
                        if(isset($_POST['keywordBlog']) && $blogSqlCount > 0){
                            $blogSql  = $mysqli->query("SELECT * FROM blog WHERE $whereQuerySearch blogActive='Online' AND blogFlag=1 ORDER BY blogID DESC");
                        }
                        if(isset($_POST['keywordBlog']) && $blogSqlCount == 0){
                            $blogSql  = $mysqli->query("SELECT * FROM blog WHERE blogActive='Online' AND blogFlag=1 ORDER BY blogID DESC");
                        }
                        
                        if(isset($_GET['blogcategoryid']) && $blogSqlCount > 0){
                            $blogSql  = $mysqli->query("SELECT * FROM blog WHERE $whereQuerySearch blogActive='Online' AND blogFlag=1 ORDER BY blogID DESC");
                        }
                        if(isset($_GET['blogcategoryid']) && $blogSqlCount == 0){
                            $blogSql  = $mysqli->query("SELECT * FROM blog WHERE blogActive='Online' AND blogFlag=1 ORDER BY blogID DESC");
                        }
                        
                        if(!isset($_POST['keywordBlog']) && !isset($_GET['blogcategoryid'])){
                            $blogSql  = $mysqli->query("SELECT * FROM blog WHERE blogActive='Online' AND blogFlag=1 ORDER BY blogID DESC");
                        }

                        $blogSqlCount = mysqli_num_rows($blogSql);
                            if($blogSqlCount > 0) {
                                while($blogRow     = mysqli_fetch_array($blogSql)) {
                                    $blogID           = trim($blogRow['blogID']);
                                    $blogUniqueID           = trim($blogRow['blogUniqueID']);
                                    $blogTitle        = trim($blogRow['blogTitle']);

                                    $blogTitleUrl = str_replace(' ', '-', strtolower($blogTitle)); 
                                    $blogTitleUrl = clean($blogTitleUrl);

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

                                    
                                    $blogAuthor       = trim($blogRow['blogAuthor']);  

                                    // echo $_SERVER['DOCUMENT_ROOT'];

                                    $imagePath = $urlCMSImagesLink.'/'.$blogImage; 

                                    if(file_exists($_SERVER['DOCUMENT_ROOT']."/cms-images/".$blogImage)) {
                                       $imagePath = $urlCMSImagesLink.'/'.$blogImage;
                                    }
                                    if($blogImage == '' || (!file_exists($_SERVER['DOCUMENT_ROOT']."/cms-images/".$blogImage))) {
                                        $imagePath = $urlNoImagesLink.'/no-image-blog.png';
                                    }

                                   $blogDetails     = trim($blogRow['blogDetails']);
                                   $plain_text      = strip_tags($blogDetails); // Remove HTML tags
                                   $decoded_text    = html_entity_decode($plain_text); // Decode HTML entities
                                   $decoded_text    = preg_replace('/^(<br\s*\/?>|\s)+/i', '', $decoded_text);
                                   $words           = explode(' ', $decoded_text); // Split into words
                                   $first_few_words = array_slice($words, 0, 16); // Get first 100 words

                                   $blogDetails     = implode(' ', $first_few_words).'...'; // Combine back into a string


                    ?>
                    <div class="col-md-4 col-sm-6" style="margin-bottom: 20px;">
                        <div class="card" style="height: 440px;">
                            <a href="<?php echo $pgl_blog_details; ?>/<?php echo $blogTitleUrl; ?>/<?php echo $blogUniqueID; ?>">
                                <img loading="lazy" src="<?php echo $imagePath; ?>" style="height: 14rem;" class="card-img-top" alt="<?php echo $blogTitle; ?>">
                            </a>
                            <div class="card-body">
                                <h5 class="fs-6 my-2" style="line-height: unset; height: 64px;"><?php echo $blogTitle; ?></h5>
                                <p class="mb-2" style="font-size: small;">Posted by <span style="color: var(--col-secondary); font-size: small;"><?php echo $blogAuthor; ?></span> on <span style="color: var(--col-secondary); font-size: small;"><?php echo $blogDate; ?></span></p>
                                <div class="card-text mb-2" style="height: 48px; font-size: small;"><?php echo trim($blogDetails); ?></div>
                                <a href="<?php echo $pgl_blog_details; ?>/<?php echo $blogTitleUrl; ?>/<?php echo $blogUniqueID; ?>">
                                    <p class="text-end text-decoration-underline" style="color: var(--col-secondary); font-size: 14px;">read more</p>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php } } ?>

                </div>      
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