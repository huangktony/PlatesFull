            <nav class="layout-navbar navbar navbar-expand-xl align-items-center" id="layout-navbar">
                <div class="container">
                    <div class="navbar-brand app-brand demo d-md-none d-flex py-0 me-4">
                        <a href="javascript:void(0)" class="app-brand-link">
                            <span class="app-brand-logo demo">
                                <img class="w-px-50" src="../assets/img/logo/favicon.png">
                            </span>
                            <h4 class="app-brand-text demo menu-text">Platesfull</h4>
                        </a>
                        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-xl-none"><i class="ti ti-x ti-sm align-middle"></i></a>
                    </div>
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)"><i class="ti ti-menu-2 ti-sm"></i></a>
                    </div>
                    
                    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                        <a href="adm-dashboard.php"><img class="w-px-50 rounded-2 me-3 d-lg-flex d-none" src="../assets/img/logo/favicon.png"></a>
                        <h4 class="navbar-title">Admin Dashboard</h4>
                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        <img src="../assets/img/avatars/1.png" alt class="h-auto rounded-circle" />
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar avatar-online">
                                                        <img src="../assets/img/avatars/1.png" alt class="h-auto rounded-circle" />
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <span class="fw-medium d-block"><?php echo $_SESSION['pfd-details']['userrow']['userFullName']; ?></span>
                                                    <small class="text-muted"><?php echo $_SESSION['pfd-details']['roleName']; ?></small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li><div class="dropdown-divider"></div></li>
                                    <li><a class="dropdown-item" href="adm-password-update.php"><i class="ti ti-settings me-2 ti-sm"></i><span class="align-middle">Settings</span></a></li>
                                    <li><a class="dropdown-item" href="adm-login.php?action=logout"><i class="ti ti-logout me-2 ti-sm"></i><span class="align-middle">Log Out</span></a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>

                </div>
            </nav>