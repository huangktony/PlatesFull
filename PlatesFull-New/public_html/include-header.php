    <div class="w-100 mb-1" style="background: var(--col-primary); height: 32px; display: flex; align-items: center; justify-content: center; position: absolute; z-index: 777; letter-spacing: 0.02em;">
        <!-- <p><a class="text-white" style="font-size: 12px;" href="#">Flash Sale: Get 50% off your first order of 3 course meal!</a></p> -->
        <marquee>
        <?php for($ot=1; $ot<4; $ot++) { 
                if($offertextTitleArr[$ot] != "") {
                    if($offertextLinkArr[$ot] == '') { $offertextLinkArr[$ot] = '#'; } ?>
        <span style="margin-right: 300px;"><a class="text-white" style="font-size: 12px;" href="<?php echo $offertextLinkArr[$ot]; ?>" target="_blank"><?php echo $offertextTitleArr[$ot]; ?></a></span>
        <?php } }?>
        </marquee>
    </div>
    
<?php
$requestUri = $_SERVER['REQUEST_URI'];

if (
    $currentFileName == 'index.php' ||
    strpos($requestUri, '/personal-chef/') !== false ||
    strpos($requestUri, '/private-chef/') !== false ||
    strpos($requestUri, '/bachelorette-party-chef/') !== false ||
    strpos($requestUri, '/airbnb-chef/') !== false
) { ?>
    <header class="transparent-header">
<?php } else { ?>
    <header class="header fixed-top" style="top: 32px; position: absolute;">
<?php } ?>

        <div class="container">
            <div class="row">
                <div class="nav-item">
                    <div class="nav-icon" onclick="toggleMenu()">
                        <i class="fas fa-bars"></i>
                    </div>
                    <div class="nav-logo">
                         <img src="<?php echo LOGO; ?>" alt="<?php echo TITLE; ?>" onclick="location.href = '<?php echo $domainName; ?>';" style="cursor: pointer;">
                    </div>
                    <!-- Desktop horizontal navigation links -->
                    <nav class="nav-links">
                        <a href="<?php echo $domainName; ?>" <?php if($currentFileName == 'index.php') echo 'class="active"'; ?>>Home</a>
                        <a href="<?php echo $pgl_our_chefs; ?>" <?php if($currentFileName == 'our-chefs.php') echo 'class="active"'; ?>>Our Chefs</a>
                        <a href="<?php echo $pgl_party_helper; ?>" <?php if($currentFileName == 'party-helper.php') echo 'class="active"'; ?>>Party Helpers</a>
                        <a href="<?php echo $pgl_our_menus; ?>" <?php if($currentFileName == 'our-menus.php') echo 'class="active"'; ?>>Our Menus</a>
                        <a href="<?php echo $pgl_pricing; ?>" <?php if($currentFileName == 'pricing.php') echo 'class="active"'; ?>>Pricing</a>
                        <a href="<?php echo $pgl_request_form; ?>" <?php if($currentFileName == 'customer-enquiry.php') echo 'class="active"'; ?>>Enquiry</a>
                        <a href="https://giftup.app/place-order/985af9ca-623e-45dd-3a05-08dd210f130d?platform=hosted" target="_blank">Gift Card</a>
                    </nav>
                    <div class="nav-btn">
                        <?php if(isset($_SESSION['pf-customerDetails']) && $currentFileName != 'chef-signup.php' && $currentFileName != 'chef-register.php') { ?>
                            <span style="font-size:14px; font-weight:500; white-space:nowrap;">Hi, <?php echo $customerFirstNameSess; ?></span>
                            <a class="btn" style="width:auto; padding: 0 14px; height:2.5rem; font-size:14px;" href="<?php echo $pgl_myaccount; ?>">
                                <i class="fas fa-user"></i> Account
                            </a>
                            <a class="btn btn-primary-filled" style="width:auto; padding: 0 14px; height:2.5rem; font-size:14px;" href="<?php echo $pgl_logout; ?>">Logout</a>
                        <?php } ?>
                        <?php if($currentFileName != 'user-login.php' && $currentFileName != 'user-signup.php' && !isset($_SESSION['pf-customerDetails'])) { ?>
                        <a class="btn" style="width:auto; padding: 0 14px; height:2.5rem; font-size:14px;" href="<?php echo $pgl_user_login; ?>">Login</a>
                        <a class="btn btn-primary-filled" style="width:auto; padding: 0 14px; height:2.5rem; font-size:14px;" href="<?php echo $pgl_user_signup; ?>">Sign Up</a>
                        <?php } ?>
                    </div>
                </div>
                <div class="menu">
                    <div class="menu-header" style="position: absolute;right: 10%;">
                        <!--<div class="menu-logo">-->
                        <!--    <img src="<?php echo LOGO; ?>" alt="<?php echo TITLE; ?>">-->
                        <!--</div>-->
                        <div class="menu-icon" onclick="toggleMenu()">
                            <i class="fas fa-times"></i>
                        </div>
                    </div>
                    <div class="menu-item">
                        <?php if(isset($_SESSION['pf-customerDetails'])) { ?>
                            <span style="color: var(--col-text-light);">Welcome <b><?php echo $customerFirstNameSess; ?></b>!!</span>
                        <?php } ?>
                        
                        <a href="<?php echo $domainName; ?>"><i class="fas fa-caret-right"></i>Home</a>
                        <a href="<?php echo $pgl_our_chefs; ?>"><i class="fas fa-caret-right"></i>Our Chefs</a>
                        <a href="<?php echo $pgl_party_helper; ?>"><i class="fas fa-caret-right"></i>Our Party Helpers</a>
                        <a href="<?php echo $pgl_our_menus; ?>"><i class="fas fa-caret-right"></i>Our Menus</a>
                        <a href="<?php echo $pgl_pricing; ?>"><i class="fas fa-caret-right"></i>Pricing</a>
                        <a href="<?php echo $pgl_request_form; ?>"><i class="fas fa-caret-right"></i>Enquiry</a>
                        <a href="https://giftup.app/place-order/985af9ca-623e-45dd-3a05-08dd210f130d?platform=hosted" target="_blank"><i class="fas fa-caret-right"></i>Gift Card</a>
                        <?php if(isset($_SESSION['pf-customerDetails'])) { ?><a href="<?php echo $pgl_myaccount; ?>"><i class="fas fa-caret-right"></i>My Account</a><?php } ?>
                    </div>
                    
                    <?php
                    if(isset($_SESSION['pf-customerDetails'])) { ?>
                    <div class="menu-btn pt-4">
                        <a class="btn btn-light" href="<?php echo $pgl_logout; ?>">
                            <i class="fas fa-sign-in-alt"></i> Logout
                        </a>
                    </div>
                    <?php } else { ?>
                    <div class="menu-btn">
                        <a class="btn btn-light" href="<?php echo $pgl_user_login; ?>">Login</a> 
                        <a class="btn btn-light" href="<?php echo $pgl_user_signup; ?>">Sign Up</a>
                    </div>
                    <?php } ?>
                    
                    <div class="menu-links">
                        <a href="sms: +1-512-256-0732"><i class="fas fa-message"></i> +1-512-256-0732</a>
                        <a href="mailto:info@platesfull.com"><i class="fas fa-envelope"></i>info@platesfull.com</a>
                    </div>
                    <div class="menu-icons">
                        <p>Follow us on</p>
                        <ul>
                            <li><a href="https://www.facebook.com/profile.php?id=61561139441687" rel="nofollow noopener noreferrer" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="https://www.instagram.com/the.platesfull/"  rel="nofollow noopener noreferrer" target="_blank"><i class="fab fa-instagram"></i></a></li>
                            <li><a href="https://www.linkedin.com/company/platesfull/" rel="nofollow noopener noreferrer" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>