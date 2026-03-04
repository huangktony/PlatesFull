<?php
include('include-config.php');
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Blog | Platesfull</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo FAVICON; ?>">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="css/custom.css">
    <link rel="stylesheet" href="css/responsive.css">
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

        <!-- Section Blog Results -->
        <section class="section section-chef-details">
            <div class="container">
                <div class="container">
                    <div class="row mb-n8">
                        <div class="col-lg-12">

                            <div class="row row-cols-md-2 row-cols-1 g-4">
                                <p class="w-100">Found <b><em>0 blog article(s)</em></b> for the category - <b><em>Back
                                            to
                                            Basics</em></b> !!</p>
                                <div class="col-md-12">
                                    <h4>We're Sorry. No articles found for the category <em
                                            class="hk-primary-text">"Back to
                                            Basics"</em>.</h4>
                                    <p>Please try again with some other keyword(s) or view blogs from the categories
                                        below!!</p>
                                    <p class="thumbnail"><img class=""
                                            src="assets/img/others/chef.png">
                                    </p>
                                    <div class="blog-sidebar-item">
                                        <h5 class="blog-sidebar-title">New Search</h5>
                                        <div class="blog-sidebar-body col-md-6 col-12">
                                            <div class="blog-sidebar-search">
                                                <form name="searchByName" id="searchByName" action="" method="POST">
                                                    <div class="input-box">
                                                        <i class="fas fa-search" title="click to search" onclick=""></i>
                                                        <input class="input" type="text" name="cgSearch"
                                                            placeholder="Search Blog . . ." value="">
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="hk-primary-text"> - [or] - </p>
                                    <div class="blog-sidebar-body mt-4">
                                        <h5 class="blog-sidebar-title">Blog Categories</h5>
                                        <div class="blog-sidebar-tag">
                                            <div class="blog-tags">
                                                <a href="#" class="tag">ChefTips</a>
                                                <a href="#" class="tag">CookingTechniques</a>
                                                <a href="#" class="tag">QuickRecipes</a>
                                                <a href="#" class="tag">VeganRecipes</a>
                                                <a href="#" class="tag">HealthyEating</a>
                                                <a href="#" class="tag">ComfortFood</a>
                                                <a href="#" class="tag">RecipeIdeas</a>
                                                <a href="#" class="tag">HomeCooking</a>
                                                <a href="#" class="tag">CookbookTips</a>
                                                <a href="#" class="tag">ComfortFood</a>
                                                <a href="#" class="tag">FoodCulture</a>
                                                <a href="#" class="tag">MealPrep</a>
                                              </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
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
    <script src="js/jquery-3.6.0.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/custom.js"></script>
    <!---->

</body>
</html>