                    <aside id="layout-menu" class="layout-menu-horizontal menu-horizontal menu">
                        <div class="container-xxl d-flex">
                            <ul class="menu-inner">
                                 <li class="menu-item <?php if($cfname == 'adm-dashboard.php' || $cfname == 'adm-enquiries.php'  ||$cfname == 'adm-customer-signup.php' || $cfname == 'adm-chef-signup.php' || $cfname == 'adm-chef-registration.php' || $cfname == 'adm-chef-active.php' || $cfname == 'adm-team-requests.php' || $cfname == 'adm-bookings.php' || $cfname == 'adm-manage-orders.php' || $cfname == 'adm-manage-transactions.php' || $cfname == 'adm-process-payments.php' || $cfname == 'adm-chef-availability.php') { echo 'active'; } ?>">
                                    <a href="javascript:void(0);" class="menu-link menu-toggle"><i class="ti ti-smart-home"></i><div>Main</div></a>
                                    <ul class="menu-sub">
                                        <li class="menu-item <?php if($cfname == 'adm-dashboard.php') { echo 'active'; } ?>"><a href="adm-dashboard.php" class="menu-link"><i class="ti ti-minus"></i><div>Dashboard</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-enquiries.php') { echo 'active'; } ?>"><a href="adm-enquiries.php" class="menu-link"><i class="ti ti-minus"></i><div>Inquiries</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-customer-signup.php') { echo 'active'; } ?>"><a href="adm-customer-signup.php" class="menu-link"><i class="ti ti-minus"></i><div>Customers</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-chef-signup.php') { echo 'active'; } ?>"><a href="adm-chef-signup.php" class="menu-link"><i class="ti ti-minus"></i><div>Chef Signup</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-chef-registration.php') { echo 'active'; } ?>"><a href="adm-chef-registration.php" class="menu-link"><i class="ti ti-minus"></i><div>Chef Registration</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-chef-active.php') { echo 'active'; } ?>"><a href="adm-chef-active.php" class="menu-link"><i class="ti ti-minus"></i><div>Chef Profile</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-team-requests.php') { echo 'active'; } ?>"><a href="adm-team-requests.php" class="menu-link"><i class="ti ti-minus"></i><div>Team Requests</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-bookings.php') { echo 'active'; } ?>"><a href="adm-bookings.php" class="menu-link"><i class="ti ti-minus"></i><div>Bookings</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-chef-availability.php') { echo 'active'; } ?>"><a href="adm-chef-availability.php" class="menu-link"><i class="ti ti-minus"></i><div>Chef Availability</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-manage-orders.php') { echo 'active'; } ?>"><a href="adm-manage-orders.php" class="menu-link"><i class="ti ti-minus"></i><div>Orders</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-manage-transactions.php') { echo 'active'; } ?>"><a href="adm-manage-transactions.php" class="menu-link"><i class="ti ti-minus"></i><div>Customer Transactions</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-process-payments.php') { echo 'active'; } ?>"><a href="adm-process-payments.php" class="menu-link"><i class="ti ti-minus"></i><div>Process Payments</div></a></li>
                                    </ul>
                                </li>


                                <li class="menu-item <?php if($cfname == 'adm-party-menu-wizard.php' || $cfname == 'adm-create-individual-dish.php' || $cfname == 'adm-individual-dish.php' || $cfname == 'adm-create-party-menu.php' || $cfname == 'adm-manage-party-menu.php' || $cfname == 'adm-manage-party-menu-course.php' || $cfname == 'adm-manage-party-menu-dishes.php' || $cfname == 'adm-view-party-menu.php' ||  $cfname == 'adm-create-party-helper.php' || $cfname == 'adm-manage-party-helper.php' || $cfname == 'adm-manage-party-helper-packages.php' || $cfname == 'adm-manage-party-helper-options.php' || $cfname == 'adm-view-party-helper.php' || $cfname == 'adm-create-3course-meal.php' || $cfname == 'adm-3course-meal.php' || $cfname == 'adm-create-sample-menu.php' || $cfname == 'adm-sample-menus.php') { echo 'active'; } ?>">
                                    <a href="javascript:void(0);" class="menu-link menu-toggle"><i class="ti ti-smart-home"></i><div>Menu</div></a>
                                    <ul class="menu-sub">
                                        
                                       <li class="menu-item pf-highlight-wizard <?php if($cfname == 'adm-party-menu-wizard.php') { echo 'active'; } ?>"><a href="adm-party-menu-wizard.php" class="menu-link"><i class="menu-icon tf-icons ti ti-wand"></i><div>Quick Menu Wizard</div><span class="badge bg-warning text-dark ms-auto">FAST</span></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-create-individual-dish.php') { echo 'active'; } ?>"><a href="adm-create-individual-dish.php" class="menu-link"><i class="ti ti-minus"></i><div>Create Individual Dish</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-individual-dish.php') { echo 'active'; } ?>"><a href="adm-individual-dish.php" class="menu-link"><i class="ti ti-minus"></i><div>Manage Individual Dishes</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-create-party-menu.php') { echo 'active'; } ?>"><a href="adm-create-party-menu.php" class="menu-link"><i class="ti ti-minus"></i><div>Create Party Menu</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-manage-party-menu.php') { echo 'active'; } ?>"><a href="adm-manage-party-menu.php" class="menu-link"><i class="ti ti-minus"></i><div>Manage Party Menu</div></a></li>
                                        
                                        <li class="menu-item <?php if($cfname == 'adm-create-party-helper.php') { echo 'active'; } ?>"><a href="adm-create-party-helper.php" class="menu-link"><i class="ti ti-minus"></i><div>Create Party Packages</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-manage-party-helper.php') { echo 'active'; } ?>"><a href="adm-manage-party-helper.php" class="menu-link"><i class="ti ti-minus"></i><div>Manage Party Packages</div></a></li>
                                        
                                        <li class="menu-item <?php if($cfname == 'adm-create-3course-meal.php') { echo 'active'; } ?>"><a href="adm-create-3course-meal.php" class="menu-link"><i class="ti ti-minus"></i><div>Create Cooking Classes</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-3course-meal.php') { echo 'active'; } ?>"><a href="adm-3course-meal.php" class="menu-link"><i class="ti ti-minus"></i><div>Manage Cooking Classes</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-create-sample-menu.php') { echo 'active'; } ?>"><a href="adm-create-sample-menu.php" class="menu-link"><i class="ti ti-minus"></i><div>Create Sample Menu</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-sample-menus.php') { echo 'active'; } ?>"><a href="adm-sample-menus.php" class="menu-link"><i class="ti ti-minus"></i><div>Manage Sample Menu</div></a></li>
                                    </ul>
                                </li>


                                <?php $supportSqlMenu = $mysqli->query("SELECT * FROM support_modules WHERE smFlag=1"); 
                                        while($supportRowMenu  = mysqli_fetch_array($supportSqlMenu)) {
                                        $supportLabelArr[]     = $supportRowMenu['smLabel'];
                                        $supportPageArr[]      = $supportRowMenu['smPage']; } ?>
                                <li class="menu-item <?php if(in_array($cfname,$supportPageArr)) { echo 'active'; } ?>">
                                    <a href="javascript:void(0);" class="menu-link menu-toggle"><i class="ti ti-cards"></i><div>Support Modules</div></a>
                                    <ul class="menu-sub">
                                    <?php for($menui=0; $menui < count($supportPageArr); $menui++) { ?>
                                        <li class="menu-item <?php if($cfname == $supportPageArr[$menui]) { echo 'active'; } ?>"><a href="<?php echo $supportPageArr[$menui]; ?>" class="menu-link"><i class="ti ti-minus"></i><div><?php echo $supportLabelArr[$menui]; ?></div></a></li>
                                    <?php } ?>
                                    </ul>
                                </li>
                                <li class="menu-item <?php if($cfname == 'adm-ratings.php' || $cfname == 'adm-create-testimonial.php' || $cfname == 'adm-manage-testimonials.php') { echo 'active'; } ?>">
                                    <a href="javascript:void(0);" class="menu-link menu-toggle"><i class="ti ti-app-window"></i><div>CRM</div></a>
                                    <ul class="menu-sub">
                                        <li class="menu-item <?php if($cfname == 'adm-ratings.php') { echo 'active'; } ?>"><a href="adm-ratings.php" class="menu-link"><i class="ti ti-minus"></i><div>Ratings & Feedbacks</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-create-testimonial.php') { echo 'active'; } ?>"><a href="adm-create-testimonial.php" class="menu-link"><i class="ti ti-minus"></i><div>Create Testimonial</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-manage-testimonials.php') { echo 'active'; } ?>"><a href="adm-manage-testimonials.php" class="menu-link"><i class="ti ti-minus"></i><div>Manage Testimonials</div></a></li>
                                    </ul>
                                </li>
                                <li class="menu-item <?php if($cfname == 'adm-create-blog.php' || $cfname == 'adm-manage-blogs.php' || $cfname == 'adm-stat-counter.php' || $cfname == 'adm-cuisine-showcase.php' || $cfname == 'adm-manage-banners.php' || $cfname == 'adm-manage-videos.php' || $cfname == 'adm-manage-offer-texts.php' || $cfname == 'adm-manage-seo.php') { echo 'active'; } ?>">
                                    <a href="javascript:void(0);" class="menu-link menu-toggle"><i class="ti ti-app-window"></i><div>CMS</div></a>
                                    <ul class="menu-sub">
                                        <li class="menu-item <?php if($cfname == 'adm-create-blog.php') { echo 'active'; } ?>"><a href="adm-create-blog.php" class="menu-link"><i class="ti ti-minus"></i><div>Create Blog</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-manage-blogs.php') { echo 'active'; } ?>"><a href="adm-manage-blogs.php" class="menu-link"><i class="ti ti-minus"></i><div>Manage Blogs</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-stat-counter.php') { echo 'active'; } ?>"><a href="adm-stat-counter.php" class="menu-link"><i class="ti ti-minus"></i><div>Stat Counter</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-cuisine-showcase.php') { echo 'active'; } ?>"><a href="adm-cuisine-showcase.php" class="menu-link"><i class="ti ti-minus"></i><div>What Are You Craving for ?</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-manage-banners.php') { echo 'active'; } ?>"><a href="adm-manage-banners.php" class="menu-link"><i class="ti ti-minus"></i><div>Manage Banners</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-manage-videos.php') { echo 'active'; } ?>"><a href="adm-manage-videos.php" class="menu-link"><i class="ti ti-minus"></i><div>Manage Videos</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-manage-offer-texts.php') { echo 'active'; } ?>"><a href="adm-manage-offer-texts.php" class="menu-link"><i class="ti ti-minus"></i><div>Manage Offer Texts</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-manage-seo.php') { echo 'active'; } ?>"><a href="adm-manage-seo.php" class="menu-link"><i class="ti ti-minus"></i><div>Manage SEO</div></a></li>
                                        <li class="menu-item <?php if($cfname == 'adm-manage-cities-seo.php') { echo 'active'; } ?>"><a href="adm-manage-cities-seo.php" class="menu-link"><i class="ti ti-minus"></i><div>Manage Cities SEO</div></a></li>
                                        
                                        <!--<li class="menu-item"><a href="javascript:void(0);" class="menu-link"><i class="ti ti-minus"></i><div>Terms</div></a></li>-->
                                        <!--<li class="menu-item"><a href="javascript:void(0);" class="menu-link"><i class="ti ti-minus"></i><div>Policies</div></a></li>-->
                                        <!--<li class="menu-item"><a href="javascript:void(0);" class="menu-link"><i class="ti ti-minus"></i><div>FAQ</div></a></li>-->
                                        <!--<li class="menu-item"><a href="javascript:void(0);" class="menu-link"><i class="ti ti-minus"></i><div>3rd Party API Settings</div></a></li>-->
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </aside> 