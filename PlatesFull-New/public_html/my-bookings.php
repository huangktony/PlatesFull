<?php
include('include-config.php');
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Customer | My Account | Platesfull</title>
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <link rel="shortcut icon" type="image/x-icon" href="<?php echo $domainName; ?>/assets/img/logo/favicon.png">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Core CSS -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/assets/vendor/css/rtl/core.css" />
    <link rel="stylesheet" href="<?php echo $domainName; ?>/assets/vendor/css/rtl/theme-default.css" />
    <!---->
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    
    <!-- Password Validation -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/pass-validate.css">
    
    <style>
        .txtSmall { font-size: small; }
    </style>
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

        <!--Section Authentication -->
        <section class="section section-auth">
            <div class="container">
                <!-- Chef My Account -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <?php if($msg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                        <?php echo $msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div><?php } ?>

                        <?php if($fmsg != '') { ?><div class="alert alert-primary alert-dismissible" role="alert">
                        <?php echo $fmsg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div><?php } ?>
                        
                        <h4 class="text-muted mb-4">My Dashboard</h4>
                        
                        <div class="nav-align-top mb-4">
                            <ul class="nav nav-pills mb-3" role="tablist">
                                <li class="nav-item">
                                    <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-bookings" aria-controls="navs-pills-bookings" aria-selected="true">
                                        <i class="tf-icons ti ti-file-description ti-xs me-1"></i> <small>Bookings</small>
                                    </button>
                                </li>
                                <!--
                                <li class="nav-item">
                                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-orders" aria-controls="navs-pills-orders" aria-selected="false">
                                        <i class="tf-icons ti ti-chef-hat ti-xs me-1"></i> <small>Orders</small>
                                    </button>
                                </li>
                                -->
                                <li class="nav-item">
                                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-profile" aria-controls="navs-pills-profile" aria-selected="false">
                                        <i class="tf-icons ti ti-address-book ti-xs me-1"></i> <small>Profile</small>
                                    </button>
                                </li>
                            </ul>
                            <div class="tab-content">
                                
                                <div class="tab-pane fade show active" id="navs-pills-bookings" role="tabpanel">
                                    <!-- Hoverable Table rows -->
                                    <h4 class="mb-3">Manage My Bookings</h5>
                                    <div class="table-responsive text-nowrap">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Actions</th>
                                                    <th>Status</th>
                                                    <th>Booking ID</th>
                                                    <th>Chef</th>
                                                    <th>Event Type & Experience</th>
                                                    <th>Requested Date(s)</th>
                                                    <th>Est. Cost & Time</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-border-bottom-0">
                                                <tr>
                                                    <td class="txtSmall">1</td>
                                                    <td class="txtSmall">
                                                        <div class="dropdown">
                                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                                <i class="ti ti-dots-vertical"></i>
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <a class="dropdown-item txtSmall" href="javascript:void(0);"><i class="ti ti-eye me-1"></i> View</a>
                                                                <a class="dropdown-item txtSmall" href="javascript:void(0);"><i class="ti ti-pencil me-1"></i> Edit</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="txtSmall"><span class="badge bg-label-primary me-1">Active</span></td>
                                                    <td class="txtSmall">P9VN1UDXAL</td>
                                                    <td class="txtSmall">Albert Cook</td>
                                                    <td class="txtSmall">Cooking Class - One Time</td>
                                                    <td class="txtSmall">2024-09-18,<br>2024-09-19,<br>2024-09-20</td>
                                                    <td class="txtSmall">$1166 to $2165<br>2 to 4 hours</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <!--/ Hoverable Table rows -->                                            
                                    
                                </div>
                                
                                <div class="tab-pane fade" id="navs-pills-orders" role="tabpanel">
                                    
                                </div>
                                
                                <div class="tab-pane fade" id="navs-pills-profile" role="tabpanel">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <!-- Customer Profile -->
                                            <div class="row">
                                                <h4 class="mb-3">My Profile</h4>
                                                <small class="card-text">Manage Profile and Account Informations</small>
                                                
                                                <div class="col-md-6 col-sm-12 mt-3">
                                                    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'success') {?>
                                                    <div class="alert alert-success alert-container mb-3" role="alert">Your profile updated successfully !!</div>
                                                    <?php } ?>
                        
                                                    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'failed') { ?>
                                                    <div class="alert alert-danger alert-container mb-3" role="alert">Something went wrong. Try Again !!</div>
                                                    <?php } ?>

                                                    <form class="form-signup" name="profileUpdateForm" id="profileUpdateForm" action="#" method="POST" onsubmit="return checkPassword()">
                                                    
                                                    <div class="row align-items-center">
                                                        <div class="form-input">
                                                            <label for="firstname">First Name</label>
                                                            <div class="input-box">
                                                                <input class="input" type="text" name="customerFirstName" id="customerFirstName" required>
                                                            </div>
                                                        </div>
                                                        <div class="form-input">
                                                            <label for="lastname">Last Name</label>
                                                            <div class="input-box">
                                                                <input class="input" type="text" name="customerLastName" id="customerLastName" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-input">
                                                        <label for="email">Email Address</label>
                                                        <div class="input-box">
                                                            <input class="input" type="email" name="customerEmail" id="customerEmail" readonly>
                                                        </div>
                                                        <span class="text-center text-danger text-center text-left help-block" id="customerEmailErr"></span>
                                                    </div>
                                                    <div class="form-input">
                                                        <label for="phone">Phone No</label>
                                                        <div class="input-group input-group-merge input-box">
                                                                <span class="input-group-text">(+1)</span>
                                                            <input class="form-control" type="tel" pattern="\d{10}" name="customerPhone" id="customerPhone" required>
                                                        </div>
                                                    </div>
                                                    <div class="row row-cols-xl-2 align-items-center">
                                                        <div class="form-input">
                                                            <label for="city">Postal Code</label>
                                                            <div class="input-box select">
                                                                <select type="text" class="input form-field" id="customerCity" name="customerCity" required>
                                                                    <option value="">Select</option>
                                                                    <?php $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1");
                                                                    while($postalcodeRow   = mysqli_fetch_array($postalcodeSql)) {
                                                                        $postalcodeIDVal   = $postalcodeRow['postalcodeID'];
                                                                        $postalcodeNameVal = $postalcodeRow['postalcodeName'];
                                                                        $postalcodeArea = $postalcodeRow['postalcodeArea']; ?>
                                                                    <option value="<?php echo $postalcodeIDVal; ?>"><?php echo $postalcodeArea; ?> - <?php echo $postalcodeNameVal; ?></option>
                                                                  <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="form-input">
                                                            <label for="country">Country</label>
                                                            <div class="input-box">
                                                                <!-- <input class="input" type="text" name="customerCountry" id="customerCountry" required> -->
                                                                <select class="input form-field" aria-label="addr-country"  id="customerCountry" name="customerCountry" required>
                                                                    <?php $countrySql = $mysqli->query("SELECT * FROM sm_country WHERE countryFlag=1");
                                                                    while($countryRow   = mysqli_fetch_array($countrySql)) {
                                                                        $countryIDVal   = $countryRow['countryID'];
                                                                        $countryNameVal = $countryRow['countryName']; ?>
                                                                    <option value="<?php echo $countryIDVal; ?>"><?php echo $countryNameVal; ?></option>
                                                                  <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div> 
                                                    <div class="form-input">
                                                        <label for="phone">Password</label>
                                                        <div class="input-box">
                                                            <input class="input" type="password" name="customerPassword" id="customerPassword" required>
                                                        </div>
                                                        <span class="text-center text-danger text-center text-left help-block" id="passwordErr"></span>
                                                    </div>
                                                    <div id="pwdmsg" class="p-3 mb-3">
                                                        <p class="text-start mb-2">Password must contain the following:</p>
                                                        <p id="letter" class="invalid text-start ms-5 mb-1">a <b>lowercase</b> letter</p>
                                                        <p id="capital" class="invalid text-start ms-5 mb-1">a <b>capital (uppercase)</b> letter</p>
                                                        <p id="number" class="invalid text-start ms-5 mb-1">a <b>number</b></p>
                                                        <p id="length" class="invalid text-start ms-5 mb-1">minimum <b>12 characters</b></p>
                                                    </div>
                                                    <div class="form-input">
                                                        <label for="phone">Re-type Password</label>
                                                        <div class="input-box">
                                                            <input class="input" type="password" name="customerRetypePassword" id="customerRetypePassword" required>
                                                        </div>
                                                         <span class="text-center text-danger text-center text-left help-block" id="passwordErr1"></span>
                                                    </div>
                                                    
                                                    <div class="form-link">
                                                        <button type="submit" id="signupsubmit" name="signupsubmit" class="btn btn-dark">Update Profile</button>
                                                    </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <!---->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-5">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <!-- Booking Details -->
                                        <div class="chef-details">
                                            <h4 class="mb-3">Booking Details</h4>
                                            <small class="card-text text-uppercase">Customer Details</small>
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-id"></i>
                                                    <span class="fw-bold col-4 mx-2">Booking ID:</span> 
                                                    <span class="col-8"><?php echo $reqUniqueID; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-user"></i>
                                                    <span class="fw-bold col-4 mx-2">Full Name:</span> 
                                                    <span class="col-8"><?php echo $customerFirstName; ?> <?php echo $customerLastName; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-map-pin"></i>
                                                    <span class="fw-bold col-4 mx-2">Location:</span>
                                                    <span class="col-8"><?php echo $reqEventLocation; ?></span>
                                                </li>
                                            </ul>
                                            <small class="card-text text-uppercase">Event Details</small>
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-users-group"></i>
                                                    <span class="fw-bold col-4 mx-2">Total Guests:</span>
                                                    <span class="col-8"><?php echo $reqEventGuest; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-calendar-event"></i>
                                                    <span class="fw-bold col-4 mx-2">Event Type:</span>
                                                    <span class="col-8"><?php echo $reqEventType; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-tools-kitchen-2"></i>
                                                    <span class="fw-bold col-4 mx-2">Menu Preference:</span>
                                                    <span class="col-8"><?php echo $menuPreference; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold col-4 mx-2">Experience:</span>
                                                    <span class="col-8"><?php echo $reqEventExperience; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-calendar"></i>
                                                    <span class="fw-bold col-4 mx-2">Date(s) Required:</span>
                                                    <span class="col-8"><?php $reqEventDatesArr = explode(",",$reqEventDates); foreach($reqEventDatesArr as $reqEventDatesArrVal) { echo $reqEventDatesArrVal.'<br>'; } ?></span>
                                                </li>
                                            </ul>
                                            <small class="card-text text-uppercase">Recommeded Estimates</small>
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-coin"></i>
                                                    <span class="fw-bold col-4 mx-2">Cost Estimate:</span>
                                                    <span class="col-8">$<?php echo $reqEventEstFrom; ?> to $<?php echo $reqEventEstTo; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-clock"></i>
                                                    <span class="fw-bold col-4 mx-2">Duration Estimate:</span>
                                                    <span class="col-8"><?php if($reqEventType == 'Individual Menu') { echo $reqEventDurationFrom.' to '.$reqEventDurationTo.' hours'; } else { echo '-'; } ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-calendar"></i>
                                                    <span class="fw-bold col-4 mx-2">Booked on:</span>
                                                    <span class="col-8"><?php echo $reqCreatedDate; ?></span>
                                                </li>
                                            </ul>
                                            <?php //if($reqUsedWizard == 'Yes') { ?>
                                            <small class="card-text text-uppercase">Additional Details</small>
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-coin"></i>
                                                    <span class="fw-bold col-4 mx-2">Dietary Requirement:</span>
                                                    <span class="col-8 pe-4">Vegan, No Egg, No Nuts, No Beef</span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-clock"></i>
                                                    <span class="fw-bold col-4 mx-2">Customer Note:</span>
                                                    <span class="col-8 pe-4">Two of us are gluten free. We would love sharing style tapas plates. We like mushrooms but want to avoid cheese. This is for a special 70th birthday. We are also looking for the chef to provide linens, cutlery, crockery and a server.</span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-calendar"></i>
                                                    <span class="fw-bold col-4 mx-2">Kitchen Vessels and Machinery Details:</span>
                                                    <span class="col-8 pe-4">No of Burners : 3, Microwave Oven, Air Fryer, Gas Cook Top, Blender, Cooking Pans</span>
                                                </li>
                                            </ul>
                                            <?php //} ?>
                                        </div>
                                        <!---->
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-5">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <!-- Booking Status -->
                                        <form id="bookingResponseForm" name="bookingResponseForm" action="cg-booking-details.php" method="POST">
                                        <input  type="hidden" name="reqUniqueID" id="reqUniqueID" value="<?php echo $reqUniqueID;?>" />
                                        <div class="chef-details">
                                            <h4 class="mb-3">Booking Status</h4>
                                            <?php if($reqChefStatus == 'Pending') { ?>
                                            <div class="col-12 mb-3">
                                                <label class="form-label me-3">Accept Booking</label>
                                                <div class="form-check form-check-inline mt-3">
                                                  <input class="form-check-input" type="radio" required='required' name="reqChefStatus" id="reqChefStatusAccept" value="Accepted" />
                                                  <label class="form-check-label" for="inlineRadio1">Accept</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                  <input class="form-check-input" type="radio" name="reqChefStatus" id="reqChefStatusDecline" value="Declined" />
                                                  <label class="form-check-label" for="inlineRadio2">Decline</label>
                                                </div>
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Response Message</label>
                                                <input type="text" class="form-control" id="reqOtherDetails" name="reqOtherDetails" value="" required>
                                            </div>
                                            
                                            <div class="mt-2 d-flex justify-content-end">
                                                <button type="reset" class="btn btn-primary text-dark me-2">Reset</button>
                                                <button type="submit" id="statusSubmit" name="statusSubmit" class="btn btn-primary text-dark">Submit</button>
                                            </div>
                                            <?php } ?>
                                            <?php if($reqChefStatus != 'Pending') { ?>
                                             <p>Current Booking Status : <?php echo $reqChefStatus;?></p>
                                             <p>Response Message : <?php echo $reqOtherDetails;?></p>
                                            <?php } ?>
                                        </div>
                                        </form>
                                        <!---->
                                    </div>
                                    
                                    <div class="col-lg-12">
                                        <!-- Send Message -->
                                        <div class="chef-details">
                                            <h4>Contact Customer</h4>
                                            <small class="card-text">Note: Send direct message to customer to finalize this booking.</small>
                                            
                                             <form id="directMessageForm" name="directMessageForm" action="cg-booking-details.php" method="POST">
                                                <input  type="hidden" name="reqID" id="reqID" value="<?php echo $reqID;?>" />
                                                <input  type="hidden" name="reqUniqueID" id="reqUniqueID" value="<?php echo $reqUniqueID;?>" />
                                                <input  type="hidden" name="customerID" id="customerID" value="<?php echo $customerID;?>" />
                                                <input  type="hidden" name="chefID" id="chefID" value="<?php echo $chefID;?>" />
                                                <div class="row my-3">
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Send message to customer:</label>
                                                        <textarea type="text" class="form-control" rows="7" id="chatMessage" name="chatMessage" required></textarea>
                                                    </div>
                                                </div>
                                                <div class="mt-2 d-flex justify-content-end">
                                                    <button type="reset" class="btn btn-primary text-dark mt-0 me-2">Discard</button>
                                                    <button type="submit" id="msgSubmit" name="msgSubmit" class="btn btn-primary text-dark mt-0">Send</button>
                                                </div>
                                            </form>
                                        </div>
                                        <!---->
                                    </div>
                                    
                                    <div class="col-lg-12">
                                        <!-- Message History -->
                                        <div class="chef-details">
                                            <h4>Conversation History</h4>
                                            <small class="card-text text-uppercase">Past messages</small>
                                            
                                            <ul class="timeline pt-5">
                                                
                                                <li class="timeline-item pb-4 timeline-item-primary border-left-dashed">
                                                    <span class="timeline-indicator-advanced timeline-indicator-primary">
                                                        <i class="ti ti-send rounded-circle scaleX-n1-rtl"></i>
                                                    </span>
                                                    <div class="timeline-event">
                                                        <div class="timeline-header border-bottom mb-3">
                                                            <h6 class="mb-0">by Chef Name</h6>
                                                            <span class="text-muted">posted on 2024-09-18 01:26:07</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between flex-wrap mb-2">
                                                            <p>I am interested in your booking. I understood your requirement and I can do it for $700. Thanks for contacting me!!</p>
                                                        </div>
                                                    </div>
                                                </li>
                                                
                                                <li class="timeline-item pb-4 timeline-item-success border-left-dashed">
                                                    <span class="timeline-indicator-advanced timeline-indicator-primary">
                                                        <i class="ti ti-send rounded-circle scaleX-n1-rtl"></i>
                                                    </span>
                                                    <div class="timeline-event">
                                                        <div class="timeline-header border-bottom mb-3">
                                                            <h6 class="mb-0">by Customer Name</h6>
                                                            <span class="text-muted">posted on 2024-09-18 02:12:34</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between flex-wrap mb-2">
                                                            <p>Thank you for accepting my booking request and getting back with your estimate. My maximum budget for the event is $600. Could you please do it for my budget. Thanks in advance!!</p>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                        <!---->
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
    <script src="<?php echo $domainName; ?>/js/jquery-3.6.0.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/bootstrap.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <script src="<?php echo $domainName; ?>/js/main.js"></script>
    
    <!-- Password Validation -->
    <script src="<?php echo $domainName; ?>/js/pass-validate.js"></script>
    <!---->
    <script type="text/javascript">
        function checkPassword() {

             var regEmail = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
             var customerEmail = document.getElementById("customerEmail").value;
             if(!regEmail.test(customerEmail)) {
                document.getElementById("customerEmailErr").innerHTML = "Invalid Email ID...!";
                document.getElementById("customerEmail").focus();
                return false;
            } 
            if(regEmail.test(customerEmail)) {
                document.getElementById("customerEmailErr").innerHTML = "";
            }

            var y = document.getElementById("customerPassword").value;
            if (y.length < 12) {
              document.getElementById("passwordErr").innerHTML = "Password must contain minimum of 12 characters...!!!";
              return false;
            } else if (y.search(/[a-z]/) < 0) {
              document.getElementById("passwordErr").innerHTML = "Password must contain atleast one lower case letter...!!!";
              return false;
            } else if(y.search(/[A-Z]/) < 0) {
              document.getElementById("passwordErr").innerHTML = "Password must contain atleast one upper case letter...!!!";
              return false;
            } else  if (y.search(/[0-9]/) < 0) {
              document.getElementById("passwordErr").innerHTML = "Password must contain atleast one number...!!!";
              return false;
            }
            else {
                 document.getElementById("passwordErr").innerHTML = "";
            }

            var password = document.getElementById("customerPassword").value;
            var confirmPassword = document.getElementById("customerRetypePassword").value;
            if (password != confirmPassword) {
                document.getElementById("passwordErr1").innerHTML = "Passwords do not match...!";
                //document.getElementById("signupsubmit").disabled = true;
                return false;
            }
            if (password == confirmPassword) {
                document.getElementById("passwordErr1").innerHTML = "";
                // document.getElementById("signupsubmit").disabled = false;
                // return true;
            }
        }
    </script>

</body>
</html>