<?php
include('include-config.php');
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Our Story | Platesfull</title>
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">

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

        <!--Section About -->
        <section class="section section-about">
            <div class="container">
                <div class="row align-items-end gx-5">
                    <div class="col-xl-6">
                        <div class="about-content-img">
                            <img src="<?php echo $domainName; ?>/assets/img/others/chef1.png">
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="about-content-text">
                            <h1>Our Story</h1>
                            <h4>Welcome to Platesfull!</h4>
                            <p>A cutting-edge online platform headquartered in Austin-Texas, that links passionate chefs and skilled home cooks (referred to as Cook Genies) with individuals and families seeking daily, healthy, and affordable home-cooked meals prepared in their own kitchens. Founded by Sheela Sharon, a prominent personality in Austin's real estate sector, Platesfull aims to streamline access to chefs while empowering culinary professionals in Austin.</p>
                            <p>Platesfull began its journey in 2019 when Sheela Sharon and her husband identified a gap in Austin's culinary landscape while searching for high-quality chef services. Platesfull was paused due to COVID-19 and Sheela's intensive focus on expanding her real estate venture. However, her steadfast determination and passion for cooking drove her to revive the Platesfull initiative in 2023.</p>
                            <p>Platesfull strives to be the one-stop platform for consumers to have easy access to Chefs and Cook Genies. Leveraging Sheela's marketing background and MBA, alongside her experience in culinary entrepreneurship with ventures like Sweet Zions Bakehouse, Platesfull is positioned to exceed expectations by offering a personalized & affordable Chef platform.</p>
                            <p>More than a business endeavor, Platesfull embodies Sheela Sharon's commitment to bridging the gap between talented culinary artisans and discerning consumers. It fosters a community where a passion for food and exceptional service converge to create memorable dining experiences, reflecting Sheela's vision for a more accessible, affordable and enriching culinary landscape.</p>
                            <br><br>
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
    <script src="<?php echo $domainName; ?>/js/jquery-3.6.0.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/bootstrap.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <!---->

</body>
</html>