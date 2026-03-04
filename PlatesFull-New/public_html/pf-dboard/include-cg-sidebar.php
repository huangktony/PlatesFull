            <aside id="layout-menu" class="layout-menu menu-vertical menu">
                <div class="app-brand demo">
                    <span class="app-brand-logo demo">
                        <img class="w-px-50" src="../assets/img/icons/platesfull-icon-sm.png" />
                    </span>
                    <span class="app-brand-text demo menu-text">Platesfull</span>
                    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
                        <i class="ti menu-toggle-icon d-none d-xl-block ti-sm align-middle"></i>
                        <i class="ti ti-x d-block d-xl-none ti-sm align-middle"></i>
                    </a>
                </div>
                <ul class="menu-inner">
                    <li class="menu-item  <?php if($cfname == 'cg-profile.php' || $cfname == 'cg-manage-kyc.php' || $cfname == 'cg-edit-profile.php' || $cfname == 'cg-my-gallery.php' || $cfname == 'cg-manage-dates.php') { echo 'active open'; } ?>">
                        <a href="javascript:void(0);" class="menu-link menu-toggle"><i class="menu-icon tf-icons ti ti-smart-home"></i><div>Main</div></a>
                        <ul class="menu-sub">
                            <!--<li class="menu-item"><a href="#" class="menu-link"><div>My Account</div></a></li>-->
                            <li class="menu-item <?php if($cfname == 'cg-profile.php' || $cfname == 'cg-edit-profile.php') { echo 'active'; } ?>"><a href="cg-profile.php" class="menu-link"><div>Profile Settings</div></a></li>
                            <li class="menu-item <?php if($cfname == 'cg-manage-kyc.php') { echo 'active'; } ?>"><a href="cg-manage-kyc.php" class="menu-link"><div>Manage KYC</div></a></li>
                            <li class="menu-item <?php if($cfname == 'cg-my-gallery.php') { echo 'active'; } ?>"><a href="cg-my-gallery.php" class="menu-link"><div> Gallery</div></a></li>
                            <li class="menu-item <?php if($cfname == 'cg-manage-dates.php') { echo 'active'; } ?>"><a href="cg-manage-dates.php" class="menu-link"><div> Manage Calendar</div></a></li>
                        </ul>
                    </li>
                    <li class="menu-item <?php if($cfname == 'cg-manage-team-received-request.php' || $cfname == 'cg-manage-team-sent-request.php' || $cfname == 'cg-team-request.php' || $cfname == 'cg-my-team.php') { echo 'active open'; } ?>">
                        <a href="javascript:void(0);" class="menu-link menu-toggle"><i class="menu-icon tf-icons ti ti-users-group"></i><div>Team</div></a>
                        <ul class="menu-sub"> 
                            <li class="menu-item <?php if($cfname == 'cg-manage-team-received-request.php') { echo 'active'; } ?>"><a href="cg-manage-team-received-request.php" class="menu-link"><div>Received Requests</div></a></li>
                            <li class="menu-item <?php if($cfname == 'cg-manage-team-sent-request.php') { echo 'active'; } ?>"><a href="cg-manage-team-sent-request.php" class="menu-link"><div>Sent Requests</div></a></li>
                            <li class="menu-item <?php if($cfname == 'cg-team-request.php') { echo 'active'; } ?>"><a href="cg-team-request.php" class="menu-link"><div>Create Team Request</div></a></li>
                             <li class="menu-item <?php if($cfname == 'cg-my-team.php') { echo 'active'; } ?>"><a href="cg-my-team.php" class="menu-link"><div>My Team</div></a></li>
                        </ul>
                    </li>
                    <li class="menu-item pf-highlight-wizard">
                      <a href="cg-party-menu-wizard.php" class="menu-link">
                          <i class="menu-icon tf-icons ti ti-wand"></i>
                          <div>Quick Menu Wizard</div>
                          <span class="badge bg-warning text-dark ms-auto">FAST</span>
                        </a>
                    </li>
                    <li class="menu-item <?php if( $cfname == 'cg-create-party-menu.php' || $cfname == 'cg-manage-party-menu.php' || $cfname == 'cg-manage-party-menu-course.php' || $cfname == 'cg-manage-party-menu-dishes.php' || $cfname == 'cg-create-party-helper.php' || $cfname == 'cg-manage-party-helper.php' || $cfname == 'cg-manage-party-helper-packages.php' || $cfname == 'cg-manage-party-helper-options.php' || $cfname == 'cg-create-3course-meal.php' || $cfname == 'cg-manage-3course-meal.php' || $cfname == 'cg-create-individual-dish.php' || $cfname == 'cg-manage-individual-dish.php' || $cfname == 'cg-create-sample-menu.php' || $cfname == 'cg-manage-sample-menu.php' ) { echo 'active open'; } ?>">
                        <a href="javascript:void(0);" class="menu-link menu-toggle"><i class="menu-icon tf-icons ti ti-category"></i><div>Menu</div></a>
                        <ul class="menu-sub">
                            <li class="menu-item <?php if($cfname == 'cg-create-party-menu.php') { echo 'active'; } ?>"><a href="cg-create-party-menu.php" class="menu-link"><div>Create Party Menu</div></a></li>
                            <li class="menu-item <?php if(($cfname == 'cg-manage-party-menu.php') || ($cfname == 'cg-manage-party-menu-course.php') || ($cfname == 'cg-manage-party-menu-dishes.php')) { echo 'active'; } ?>"><a href="cg-manage-party-menu.php" class="menu-link"><div>Manage Party Menus</div></a></li>
                             <li class="menu-item <?php if($cfname == 'cg-create-party-helper.php') { echo 'active'; } ?>"><a href="cg-create-party-helper.php" class="menu-link"><div>Create Party Packages</div></a></li>
                            <li class="menu-item <?php if(($cfname == 'cg-manage-party-helper.php') || ($cfname == 'cg-manage-party-helper-packages.php') || ($cfname == 'cg-manage-party-helper-options.php')) { echo 'active'; } ?>"><a href="cg-manage-party-helper.php" class="menu-link"><div>Manage Party Packages</div></a></li>
                           
                           <li class="menu-item <?php if($cfname == 'cg-create-3course-meal.php') { echo 'active'; } ?>"><a href="cg-create-3course-meal.php" class="menu-link"><div>Create Cooking Classes</div></a></li>
                            <li class="menu-item <?php if($cfname == 'cg-manage-3course-meal.php') { echo 'active'; } ?>"><a href="cg-manage-3course-meal.php" class="menu-link"><div>Manage Cooking Classes</div></a></li>
                            <li class="menu-item <?php if($cfname == 'cg-create-individual-dish.php') { echo 'active'; } ?>"><a href="cg-create-individual-dish.php" class="menu-link"><div>Create Individual Dish</div></a></li>
                            <li class="menu-item <?php if($cfname == 'cg-manage-individual-dish.php') { echo 'active'; } ?>"><a href="cg-manage-individual-dish.php" class="menu-link"><div>Manage Individual Dishes</div></a></li>
                            <li class="menu-item <?php if($cfname == 'cg-create-sample-menu.php') { echo 'active'; } ?>"><a href="cg-create-sample-menu.php" class="menu-link"><div>Create Sample Menu</div></a></li>
                            <li class="menu-item <?php if($cfname == 'cg-manage-sample-menu.php') { echo 'active'; } ?>"><a href="cg-manage-sample-menu.php" class="menu-link"><div>Manage Sample Menus</div></a></li>
                        </ul>
                    </li>
                   
                    <li class="menu-item <?php if($cfname == 'cg-manage-bookings.php' || $cfname == 'cg-booking-details.php') { echo 'active open'; } ?>">
                        <a href="javascript:void(0);" class="menu-link menu-toggle"><i class="menu-icon tf-icons ti ti-calendar-event"></i><div>Bookings</div></a>
                        <ul class="menu-sub">
                            <li class="menu-item <?php if($cfname == 'cg-manage-bookings.php' || $cfname == 'cg-booking-details.php') { echo 'active'; } ?>"><a href="cg-manage-bookings.php" class="menu-link"><div>Booking List</div></a></li>
                            <!--<li class="menu-item"><a href="#" class="menu-link"><div>Booking Details</div></a></li>-->
                        </ul>
                    </li>
                     <li class="menu-item <?php if($cfname == 'cg-view-settlements.php') { echo 'active open'; } ?>">
                        <a href="javascript:void(0);" class="menu-link menu-toggle"><i class="menu-icon tf-icons ti ti-cash"></i><div>Transaction</div></a>
                        <ul class="menu-sub">
                            <li class="menu-item <?php if($cfname == 'cg-view-settlements.php') { echo 'active'; } ?>"><a href="cg-view-settlements.php" class="menu-link"><div>My Settlements</div></a></li>
                        </ul>
                    </li>
                    <li class="menu-item <?php if($cfname == 'cg-manage-orders.php') { echo 'active open'; } ?>">
                        <a href="javascript:void(0);" class="menu-link menu-toggle"><i class="menu-icon tf-icons ti ti-stack-2"></i><div>Orders</div></a>
                        <ul class="menu-sub">
                            <li class="menu-item <?php if($cfname == 'cg-manage-orders.php') { echo 'active'; } ?>"><a href="cg-manage-orders.php" class="menu-link"><div>Order List</div></a></li>
                        </ul>
                    </li>
                    <li class="menu-item <?php if($cfname == 'cg-manage-ratings.php') { echo 'active'; } ?>"><a href="cg-manage-ratings.php" class="menu-link"><i class="menu-icon tf-icons ti ti-star"></i><div>Performance</div></a></li>
                </ul>
            </aside>