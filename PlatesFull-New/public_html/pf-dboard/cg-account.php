<?php
    include('include-config.php');
?>
<!doctype html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact layout-menu-collapsed" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template">

<?php include('include-header.php'); ?>

<body>

    <!-- Chef Dashboard -->
    <section class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            <!-- Sidebar Menu -->
            <?php include('include-cg-sidebar.php'); ?>
            <!-- -->

            <!-- Main Layout -->
            <main class="layout-page">

                <!-- Navbar -->
                <?php include('include-cg-navbar.php'); ?>
                <!-- -->

                <!-- Chef My Account -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-xl-4 col-lg-5 col-md-5">
                                <div class="row">
                                    <div class="col-lg-12 mb-4">
                                        <!-- Chef Profile Card -->
                                        <div class="card h-100">
                                            <div class="user-profile-header-banner">
                                                <img src="../assets/img/pages/profile-banner.png" alt="Banner image" class="rounded-top w-100" style="height: 150px;" />
                                            </div>
                                            <div class="user-profile-header d-flex flex-column align-items-center text-center pb-4 gap-3">
                                                <div class="position-absolute" style="top: 60px;">
                                                    <img src="../assets/img/avatars/11.png" alt="user image" class="d-block rounded user-profile-img" style="width: 120px; height: 120px;" />
                                                </div>
                                                <div class="flex-grow-1 mt-5">
                                                    <div>
                                                        <div class="user-profile-info">
                                                            <h3>Antonio & Team</h3>
                                                            <ul class="list-inline mt-1 mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-2">
                                                                <li class="list-inline-item d-flex gap-1"><i class="ti ti-map-pin"></i>Washginton, USA</li>
                                                                <li class="list-inline-item d-flex gap-1"><i class="ti ti-calendar"></i>Joined Aug, 2024</li>
                                                            </ul>
                                                        </div>
                                                        <a href="cg-profile.html" class="btn btn-primary mt-3"><i class="ti ti-user-circle me-2"></i>View Profile</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!---->
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12 mb-4">
                                        <!-- Chef Personal & Communication Info -->
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <small class="card-text text-uppercase">Personal Info</small>
                                                <ul class="list-unstyled mb-4 mt-3">
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-user"></i>
                                                        <span class="fw-bold mx-2">Full Name:</span> 
                                                        <span>Antonio & Team</span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-man"></i>
                                                        <span class="fw-bold mx-2">Gender:</span>
                                                        <span>Male</span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-cake"></i>
                                                        <span class="fw-bold mx-2">Date of Birth:</span>
                                                        <span>7th july, 1999</span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-flag"></i>
                                                        <span class="fw-bold mx-2">Nationality:</span>
                                                        <span>American</span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-language"></i>
                                                        <span class="fw-bold mx-2">Languages Spoken:</span>
                                                        <span>English</span>
                                                    </li>
                                                </ul>
                                                <small class="card-text text-uppercase">Communication</small>
                                                <ul class="list-unstyled mb-4 mt-3">
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-mail"></i>
                                                        <span class="fw-bold mx-2">Email:</span>
                                                        <span>antonio@gmail.com</span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-phone-call"></i>
                                                        <span class="fw-bold mx-2">Cell Number:</span>
                                                        <span>(+737) 555-5555</span>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-map-pin"></i>
                                                        <span class="fw-bold mx-2">Address:</span>
                                                        <span>Washigton, USA</span>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!---->
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12 mb-4">
                                        <!-- Chef Reviews & Rating -->
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <h2 class="text-primary d-flex align-items-center gap-1 mb-2">4.89<i class="ti ti-star-filled"></i></h2>
                                                <p class="h6 mb-2">Total 187 reviews</p>
                                                <div class="gap-2 text-nowrap d-flex flex-column justify-content-between py-sm-2">
                                                    <div class="d-flex align-items-center gap-3">
                                                        <small>5 Star</small>
                                                        <div class="progress w-100" style="height: 10px">
                                                            <div class="progress-bar bg-primary" role="progressbar" style="width: 61.5%" aria-valuenow="61.50" aria-valuemin="0" aria-valuemax="100"></div>
                                                        </div>
                                                        <small class="w-px-20 text-end">124</small>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <small>4 Star</small>
                                                        <div class="progress w-100" style="height: 10px">
                                                            <div class="progress-bar bg-primary" role="progressbar" style="width: 24%" aria-valuenow="24" aria-valuemin="0" aria-valuemax="100"></div></div>
                                                        <small class="w-px-20 text-end">40</small>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <small>3 Star</small>
                                                        <div class="progress w-100" style="height: 10px">
                                                            <div class="progress-bar bg-primary" role="progressbar" style="width: 12%" aria-valuenow="12" aria-valuemin="0" aria-valuemax="100"></div>
                                                        </div>
                                                        <small class="w-px-20 text-end">12</small>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <small>2 Star</small>
                                                        <div class="progress w-100" style="height: 10px">
                                                            <div class="progress-bar bg-primary" role="progressbar" style="width: 7%" aria-valuenow="7" aria-valuemin="0" aria-valuemax="100"></div>
                                                        </div>
                                                        <small class="w-px-20 text-end">7</small>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <small>1 Star</small>
                                                        <div class="progress w-100" style="height: 10px">
                                                            <div class="progress-bar bg-primary" role="progressbar" style="width: 2%" aria-valuenow="2" aria-valuemin="0" aria-valuemax="100"></div>
                                                        </div>
                                                        <small class="w-px-20 text-end">2</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!---->
                                    </div> 
                                </div>
                            </div>
                            <div class="col-lg-8 mb-4 col-md-12">
                                <div class="row">
                                    <div class="col-lg-12 mb-4">
                                        <!-- Chef Statistics -->
                                        <div class="card h-100">
                                            <div class="card-header d-flex justify-content-between">
                                                <h5 class="mb-0">Statistics</h5>
                                            </div>
                                            <div class="card-body pt-2">
                                                <div class="row gy-3">
                                                    <div class="col-md-3 col-6">
                                                        <div class="d-flex align-items-center">
                                                            <div class="badge rounded-pill bg-label-primary me-3 p-2">
                                                                <i class="ti ti-calendar-event ti-sm"></i>
                                                            </div>
                                                            <div class="card-info">
                                                                <h5 class="mb-0">230k</h5>
                                                                <small>Total Bookings</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 col-6">
                                                        <div class="d-flex align-items-center">
                                                            <div class="badge rounded-pill bg-label-info me-3 p-2">
                                                                <i class="ti ti-stack-2 ti-sm"></i>
                                                            </div>
                                                            <div class="card-info">
                                                                <h5 class="mb-0">8.549k</h5>
                                                                <small>Total Orders</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 col-6">
                                                        <div class="d-flex align-items-center">
                                                            <div class="badge rounded-pill bg-label-danger me-3 p-2">
                                                                <i class="ti ti-category ti-sm"></i>
                                                            </div>
                                                            <div class="card-info">
                                                                <h5 class="mb-0">1.423k</h5>
                                                                <small>Total Menus</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 col-6">
                                                        <div class="d-flex align-items-center">
                                                            <div class="badge rounded-pill bg-label-success me-3 p-2">
                                                                <i class="ti ti-currency-dollar ti-sm"></i>
                                                            </div>
                                                            <div class="card-info">
                                                                <h5 class="mb-0">$9745</h5>
                                                                <small>Total Earnings</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!---->
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 mb-4">
                                        <!-- Upcoming Orders -->
                                        <div class="card h-100">
                                            <div class="card-header d-flex justify-content-between pb-0 mb-0">
                                                <div class="card-title mb-1">
                                                    <h5 class="m-0 me-2">Upcoming Orders</h5>
                                                    <small class="text-muted">2 Deliveries in Progress</small>
                                                </div>
                                                <div class="dropdown">
                                                    <button class="btn p-0" type="button" id="salesByCountryTabs" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="ti ti-dots-vertical ti-sm text-muted"></i>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="salesByCountryTabs">
                                                        <a class="dropdown-item" href="javascript:void(0);">Details</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="mt-4">
                                                    <ul class="timeline mb-2 pb-1">
                                                        <li class="timeline-item ps-4 border-left-dashed">
                                                            <span class="timeline-indicator-advanced timeline-indicator-success">
                                                                <i class="ti ti-circle-check"></i>
                                                            </span>
                                                            <div class="timeline-event ps-0 pb-0">
                                                                <div class="timeline-header">
                                                                    <small class="text-success text-uppercase fw-medium">Active</small>
                                                                </div>
                                                                <h6 class="mb-0">Cooking Class</h6>
                                                                <p class="text-muted mb-0">101 Boulder, California(CA), 95959</p>
                                                            </div>
                                                        </li>
                                                        <li class="timeline-item ps-4 border-transparent">
                                                            <span class="timeline-indicator-advanced timeline-indicator-primary">
                                                                <i class="ti ti-calendar-event"></i>
                                                            </span>
                                                            <div class="timeline-event ps-0 pb-0">
                                                                <div class="timeline-header">
                                                                    <small class="text-primary text-uppercase fw-medium">10th Feb, 2025</small>
                                                                </div>
                                                                <h6 class="mb-0">Myrtle Ullrich</h6>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                    <div class="border-bottom border-bottom-dashed mt-0 mb-4"></div>
                                                    <ul class="timeline mb-0">
                                                        <li class="timeline-item ps-4 border-left-dashed">
                                                            <span class="timeline-indicator-advanced timeline-indicator-success">
                                                                <i class="ti ti-circle-check"></i>
                                                            </span>
                                                            <div class="timeline-event ps-0 pb-0">
                                                                <div class="timeline-header">
                                                                    <small class="text-success text-uppercase fw-medium">Active</small>
                                                                </div>
                                                                <h6 class="mb-0">Cooking Class</h6>
                                                                <p class="text-muted mb-0">162 Windsor, California(CA), 95492</p>
                                                            </div>
                                                        </li>
                                                        <li class="timeline-item ps-4 border-transparent">
                                                            <span class="timeline-indicator-advanced timeline-indicator-primary">
                                                                <i class="ti ti-calendar-event"></i>
                                                            </span>
                                                            <div class="timeline-event ps-0 pb-0">
                                                                <div class="timeline-header">
                                                                    <small class="text-primary text-uppercase fw-medium">27th Mar, 2025</small>
                                                                </div>
                                                                <h6 class="mb-0">Veronica Herman</h6>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>   
                                            </div>
                                        </div>
                                        <!---->
                                    </div>
                                    <div class="col-lg-6 mb-4">
                                        <!-- Recent Booking List -->
                                        <div class="card h-100">
                                            <div class="card-header d-flex align-items-center justify-content-between">
                                                <div class="card-title mb-0">
                                                    <h5 class="m-0 me-2">Recent Bookings List</h5>
                                                </div>
                                                <div class="dropdown">
                                                    <button class="btn p-0" type="button" id="popularInstructors" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="ti ti-dots-vertical"></i>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="popularInstructors">
                                                        <a class="dropdown-item" href="javascript:void(0);">Details</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-borderless">
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-sm me-2">
                                                                        <span class="avatar-initial rounded-circle bg-primary">pi</span>
                                                                    </div>
                                                                    <div class="d-flex flex-column">
                                                                        <h6 class="mb-0">Cooking Class</h6>
                                                                        <small class="text-truncate text-muted">Texas</small>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-end">
                                                                <div class="user-progress mt-lg-3">
                                                                <p class="mb-0 fw-medium">7th Apr 2025</p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-sm me-2">
                                                                        <span class="avatar-initial rounded-circle bg-primary">pi</span>
                                                                    </div>
                                                                    <div class="d-flex flex-column">
                                                                        <h6 class="mb-0">Cooking Class</h6>
                                                                        <small class="text-truncate text-muted">Texas</small>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-end">
                                                                <div class="user-progress">
                                                                <p class="mb-0 fw-medium">7th Apr 2025</p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-sm me-2">
                                                                        <span class="avatar-initial rounded-circle bg-primary">pi</span>
                                                                    </div>
                                                                    <div class="d-flex flex-column">
                                                                        <h6 class="mb-0">Cooking Class</h6>
                                                                        <small class="text-truncate text-muted">Texas</small>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-end">
                                                                <div class="user-progress">
                                                                <p class="mb-0 fw-medium">7th Apr 2025</p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-sm me-2">
                                                                        <span class="avatar-initial rounded-circle bg-primary">pi</span>
                                                                    </div>
                                                                    <div class="d-flex flex-column">
                                                                        <h6 class="mb-0">Cooking Class</h6>
                                                                        <small class="text-truncate text-muted">Texas</small>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-end">
                                                                <div class="user-progress">
                                                                <p class="mb-0 fw-medium">7th Apr 2025</p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-sm me-2">
                                                                        <span class="avatar-initial rounded-circle bg-primary">pi</span>
                                                                    </div>
                                                                    <div class="d-flex flex-column">
                                                                        <h6 class="mb-0">Cooking Class</h6>
                                                                        <small class="text-truncate text-muted">Texas</small>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-end">
                                                                <div class="user-progress">
                                                                <p class="mb-0 fw-medium">7th Apr 2025</p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-sm me-2">
                                                                        <span class="avatar-initial rounded-circle bg-primary">pi</span>
                                                                    </div>
                                                                    <div class="d-flex flex-column">
                                                                        <h6 class="mb-0">Cooking Class</h6>
                                                                        <small class="text-truncate text-muted">Texas</small>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-end">
                                                                <div class="user-progress">
                                                                <p class="mb-0 fw-medium">7th Apr 2025</p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!---->
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 mb-4">
                                        <!-- Recent Orders List -->
                                        <div class="card h-100">
                                            <div class="card-header d-flex align-items-center justify-content-between">
                                                <div class="card-title mb-0">
                                                    <h5 class="m-0 me-2">Recent Orders List</h5>
                                                </div>
                                                <div class="dropdown">
                                                    <button class="btn p-0" type="button" id="popularInstructors" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="ti ti-dots-vertical"></i>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="popularInstructors">
                                                        <a class="dropdown-item" href="javascript:void(0);">Details</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-borderless">
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-sm me-2">
                                                                        <span class="avatar-initial rounded-circle bg-primary">pi</span>
                                                                    </div>
                                                                    <div class="d-flex flex-column">
                                                                        <h6 class="mb-0">Cooking Class</h6>
                                                                        <small class="text-truncate text-muted">Texas</small>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-end">
                                                                <div class="user-progress mt-lg-3">
                                                                <p class="mb-0 fw-medium">7th Apr 2025</p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-sm me-2">
                                                                        <span class="avatar-initial rounded-circle bg-primary">pi</span>
                                                                    </div>
                                                                    <div class="d-flex flex-column">
                                                                        <h6 class="mb-0">Cooking Class</h6>
                                                                        <small class="text-truncate text-muted">Texas</small>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-end">
                                                                <div class="user-progress">
                                                                <p class="mb-0 fw-medium">7th Apr 2025</p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-sm me-2">
                                                                        <span class="avatar-initial rounded-circle bg-primary">pi</span>
                                                                    </div>
                                                                    <div class="d-flex flex-column">
                                                                        <h6 class="mb-0">Cooking Class</h6>
                                                                        <small class="text-truncate text-muted">Texas</small>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-end">
                                                                <div class="user-progress">
                                                                <p class="mb-0 fw-medium">7th Apr 2025</p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-sm me-2">
                                                                        <span class="avatar-initial rounded-circle bg-primary">pi</span>
                                                                    </div>
                                                                    <div class="d-flex flex-column">
                                                                        <h6 class="mb-0">Cooking Class</h6>
                                                                        <small class="text-truncate text-muted">Texas</small>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-end">
                                                                <div class="user-progress">
                                                                <p class="mb-0 fw-medium">7th Apr 2025</p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-sm me-2">
                                                                        <span class="avatar-initial rounded-circle bg-primary">pi</span>
                                                                    </div>
                                                                    <div class="d-flex flex-column">
                                                                        <h6 class="mb-0">Cooking Class</h6>
                                                                        <small class="text-truncate text-muted">Texas</small>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-end">
                                                                <div class="user-progress">
                                                                <p class="mb-0 fw-medium">7th Apr 2025</p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-sm me-2">
                                                                        <span class="avatar-initial rounded-circle bg-primary">pi</span>
                                                                    </div>
                                                                    <div class="d-flex flex-column">
                                                                        <h6 class="mb-0">Cooking Class</h6>
                                                                        <small class="text-truncate text-muted">Texas</small>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-end">
                                                                <div class="user-progress">
                                                                <p class="mb-0 fw-medium">7th Apr 2025</p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!---->
                                    </div>
                                    <div class="col-lg-6 mb-4">
                                        <!-- Recent Transactions -->
                                        <div class="card h-100">
                                            <div class="card-header d-flex justify-content-between">
                                                <div class="card-title m-0 me-2">
                                                    <h5 class="m-0 me-2">Recent Transactions</h5>
                                                    <small class="text-muted">Total 58 Transactions done in this Month</small>
                                                </div>
                                                <div class="dropdown">
                                                    <button class="btn p-0" type="button" id="transactionID" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="ti ti-dots-vertical ti-sm text-muted"></i>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="transactionID">
                                                        <a class="dropdown-item" href="javascript:void(0);">Last 28 Days</a>
                                                        <a class="dropdown-item" href="javascript:void(0);">Last Month</a>
                                                        <a class="dropdown-item" href="javascript:void(0);">Last Year</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <ul class="p-0 m-0">
                                                    <li class="d-flex mb-2 pb-1 align-items-center">
                                                        <div class="badge bg-label-primary me-3 rounded p-2">
                                                            <i class="ti ti-wallet ti-sm"></i>
                                                        </div>
                                                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                                            <div class="me-2">
                                                                <h6 class="mb-0">Wallet</h6>
                                                                <small class="text-muted d-block mb-1">Client Payment</small>
                                                            </div>
                                                            <div class="user-progress d-flex align-items-center gap-1">
                                                                <h6 class="mb-0 text-success">+$75</h6>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="d-flex mb-2 pb-1 align-items-center">
                                                        <div class="badge bg-label-success rounded me-3 p-2">
                                                            <i class="ti ti-browser-check ti-sm"></i>
                                                        </div>
                                                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                                            <div class="me-2">
                                                                <h6 class="mb-0">Bank Transfer</h6>
                                                                <small class="text-muted d-block mb-1">Client Payment</small>
                                                            </div>
                                                            <div class="user-progress d-flex align-items-center gap-1">
                                                                <h6 class="mb-0 text-success">+$480</h6>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="d-flex mb-2 pb-1 align-items-center">
                                                        <div class="badge bg-label-danger rounded me-3 p-2">
                                                            <i class="ti ti-brand-paypal ti-sm"></i>
                                                        </div>
                                                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                                            <div class="me-2">
                                                                <h6 class="mb-0">Paypal</h6>
                                                                <small class="text-muted d-block mb-1">Client Payment</small>
                                                            </div>
                                                            <div class="user-progress d-flex align-items-center gap-1">
                                                                <h6 class="mb-0 text-success">+$268</h6>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="d-flex mb-2 pb-1 align-items-center">
                                                        <div class="badge bg-label-secondary me-3 rounded p-2">
                                                            <i class="ti ti-credit-card ti-sm"></i>
                                                        </div>
                                                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                                            <div class="me-2">
                                                                <h6 class="mb-0">Master Card</h6>
                                                                <small class="text-muted d-block mb-1">Client Payment</small>
                                                            </div>
                                                            <div class="user-progress d-flex align-items-center gap-1">
                                                                <h6 class="mb-0 text-success">+$699</h6>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="d-flex mb-2 pb-1 align-items-center">
                                                        <div class="badge bg-label-info me-3 rounded p-2">
                                                            <i class="ti ti-currency-dollar ti-sm"></i>
                                                        </div>
                                                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                                            <div class="me-2">
                                                                <h6 class="mb-0">Bank Transactions</h6>
                                                                <small class="text-muted d-block mb-1">Client Payment</small>
                                                            </div>
                                                            <div class="user-progress d-flex align-items-center gap-1">
                                                                <h6 class="mb-0 text-success">+$98</h6>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="d-flex mb-2 align-items-center">
                                                        <div class="badge bg-label-danger me-3 rounded p-2">
                                                            <i class="ti ti-brand-paypal ti-sm"></i>
                                                        </div>
                                                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                                            <div class="me-2">
                                                                <h6 class="mb-0">Paypal</h6>
                                                                <small class="text-muted d-block mb-1">Client Payment</small>
                                                            </div>
                                                            <div class="user-progress d-flex align-items-center gap-1">
                                                                <h6 class="mb-0 text-success">+$126</h6>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!---->
                                    </div>
                                </div>
                                <div class="row">
                                    <!-- Recent Reviews -->
                                    <div class="col-lg-12 mb-4">
                                        <div class="card h-100">
                                            <div class="card-header d-flex align-items-center justify-content-between">
                                                <div class="card-title mb-0">
                                                    <h5 class="m-0 me-2">Recent Reviews</h5>
                                                </div>
                                                <div class="dropdown">
                                                    <button class="btn p-0" type="button" id="popularInstructors" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="ti ti-dots-vertical"></i>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="popularInstructors">
                                                        <a class="dropdown-item" href="javascript:void(0);">Details</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="swiper-container">
                                                    <div class="swiper-wrapper">
                                                        <div class="swiper-slide">
                                                            <div class="testimonial-item">
                                                                <div class="testimonial-item-header">
                                                                    <div>
                                                                        <h5>Great Quality!</h5>
                                                                        <div>
                                                                            <i class="fas fa-star"></i>
                                                                            <i class="fas fa-star"></i>
                                                                            <i class="fas fa-star"></i>
                                                                            <i class="fas fa-star"></i>
                                                                            <i class="fas fa-star"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="testimonial-item-content">
                                                                    <p>“Chef Thomas prepared a brilliant meal for us. The food was delicious and the service was fantastic. Highly recommend Thomas, he made our father's 60th a very special evening.”</p>
                                                                </div>
                                                                <div class="testimonial-item-footer">
                                                                    <div>
                                                                        <img src="../assets/img/others/testi1.png">
                                                                    </div>
                                                                    <div>
                                                                        <h5>Tommy Lee Jones</h5>
                                                                        <span>Designer</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="swiper-slide">
                                                            <div class="testimonial-item">
                                                                <div class="testimonial-item-header">
                                                                    <div>
                                                                        <h5>Great Quality!</h5>
                                                                        <div>
                                                                            <i class="fas fa-star"></i>
                                                                            <i class="fas fa-star"></i>
                                                                            <i class="fas fa-star"></i>
                                                                            <i class="fas fa-star"></i>
                                                                            <i class="fas fa-star"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="testimonial-item-content">
                                                                    <p>“Abhishek was the chef for our party. He made the amazing winter delicacy moong dal halwa, perfectly sweet & less ghee, spent a good amount of time & cooked with patience.”</p>
                                                                </div>
                                                                <div class="testimonial-item-footer">
                                                                    <div>
                                                                        <img src="../assets/img/others/testi2.png">
                                                                    </div>
                                                                    <div>
                                                                        <h5>Nlcole Kidman</h5>
                                                                        <span>Designer</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="swiper-slide">
                                                            <div class="testimonial-item">
                                                                <div class="testimonial-item-header">
                                                                    <div>
                                                                        <h5>Great Quality!</h5>
                                                                        <div>
                                                                            <i class="fas fa-star"></i>
                                                                            <i class="fas fa-star"></i>
                                                                            <i class="fas fa-star"></i>
                                                                            <i class="fas fa-star"></i>
                                                                            <i class="fas fa-star"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="testimonial-item-content">
                                                                    <p>“Chef Thomas prepared a brilliant meal for us. The food was delicious and the service was fantastic. Highly recommend Thomas, he made our father's 60th a very special evening.”</p>
                                                                </div>
                                                                <div class="testimonial-item-footer">
                                                                    <div>
                                                                        <img src="../assets/img/others/testi3.png">
                                                                    </div>
                                                                    <div>
                                                                        <h5>Tommy Lee Jones</h5>
                                                                        <span>Designer</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="swiper-slide">
                                                            <div class="testimonial-item">
                                                                <div class="testimonial-item-header">
                                                                    <div>
                                                                        <h5>Great Quality!</h5>
                                                                        <div>
                                                                            <i class="fas fa-star"></i>
                                                                            <i class="fas fa-star"></i>
                                                                            <i class="fas fa-star"></i>
                                                                            <i class="fas fa-star"></i>
                                                                            <i class="fas fa-star"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="testimonial-item-content">
                                                                    <p>“Abhishek was the chef for our party. He made the amazing winter delicacy moong dal halwa, perfectly sweet & less ghee, spent a good amount of time & cooked with patience.”</p>
                                                                </div>
                                                                <div class="testimonial-item-footer">
                                                                    <div>
                                                                        <img src="../assets/img/others/testi1.png">
                                                                    </div>
                                                                    <div>
                                                                        <h5>Nlcole Kidman</h5>
                                                                        <span>Designer</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>   
                                        </div>
                                    </div>
                                    <!---->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!---->

                <!-- Footer -->
                <?php include('include-footer.php'); ?>
                <!---->

            </main>
        </div>
        <!---->

    </section>
    <!---->

    <?php include('include-scripts.php'); ?>

</body>
</html>
