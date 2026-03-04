<?php 
    $chefProfilePhotoArrMenu = json_decode($_SESSION['pfd-details']['chefrow']['chefProfilePhoto'], TRUE);
    $chefProfilePhotoMenu    = $chefProfilePhotoArrMenu[1]; ?>
        <nav class="layout-navbar navbar navbar-expand-xl align-items-center" id="layout-navbar">
                    <div class="container">
                        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                            <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                                <i class="ti ti-menu-2 ti-sm"></i>
                            </a>
                        </div>
                        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                            <h3 class="navbar-title">Chef Dashboard</h3>
                            <ul class="navbar-nav flex-row align-items-center ms-auto">
                                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                                        <div class="avatar avatar-online">
                                            <?php if($chefProfilePhotoMenu == '') { ?>
                                            <img src="../assets/img/avatars/11.png" alt='<?php echo $_SESSION['pfd-details']['chefrow']['chefFirstName']; ?>' class="w-100 rounded-circle" /> 
                                           <?php } ?>
                                           <?php if($chefProfilePhotoMenu != '') { ?>
                                            <img src="<?php echo $chefDocumentsFolder; ?><?php echo $chefProfilePhotoMenu; ?>" alt='<?php echo $_SESSION['pfd-details']['chefrow']['chefFirstName']; ?>' class="w-100 rounded-circle" /> 
                                           <?php } ?>
                                        </div>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <div class="dropdown-item">
                                                <div class="d-flex">
                                                    <div class="flex-shrink-0 me-3">
                                                        <div class="avatar avatar-online">
                                                           <?php if($chefProfilePhotoMenu == '') { ?>
                                                            <img src="../assets/img/avatars/11.png" alt='<?php echo $_SESSION['pfd-details']['chefrow']['chefFirstName']; ?>' class="w-100 rounded-circle" /> 
                                                           <?php } ?>
                                                           <?php if($chefProfilePhotoMenu != '') { ?>
                                                            <img src="<?php echo $chefDocumentsFolder; ?><?php echo $chefProfilePhotoMenu; ?>" alt='<?php echo $_SESSION['pfd-details']['chefrow']['chefFirstName']; ?>' class="w-100 rounded-circle" /> 
                                                           <?php } ?>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <span class="fw-bold d-block"><?php echo $_SESSION['pfd-details']['chefrow']['chefFirstName']; ?></span>
                                                        <small class="text-muted"><?php echo $_SESSION['pfd-details']['chefrow']['chefInterestedIn']; ?></small>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li><div class="dropdown-divider"></div></li>
                                        <?php $firstnameURL = str_replace(' ', '-', strtolower($_SESSION['pfd-details']['chefrow']['chefFirstName'])); ?>
                                        <li>
                                            <a class="dropdown-item" target="_blank" href="<?php echo $pgl_chef_profile; ?>/<?php echo $firstnameURL; ?>/<?php echo $_SESSION['pfd-details']['chefrow']['chefUniqueID']; ?>">
                                                <i class="ti ti-user me-2 ti-sm"></i>
                                                <span class="align-middle">Profile</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="cg-password-update.php">
                                                <i class="ti ti-settings me-2 ti-sm"></i>
                                                <span class="align-middle">Settings</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="cg-login.php?action=logout">
                                                <i class="ti ti-logout me-2 ti-sm"></i>
                                                <span class="align-middle">Log Out</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>