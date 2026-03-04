<?php
include('include-config.php');
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Event Booking | Platesfull</title>
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="assets/img/logo/favicon.png">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="css/custom.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>

<body>

    <!--Preloader-->
    <?php include('include-preloader.php'); ?>
    <!---->

    <!--Section Event Selector -->
    <section class="section-event-booking">
        <div class="container">
            <div class="event-booking-header">
                <img src="<?php echo LOGO; ?>" alt="<?php echo TITLE; ?>">
                <a href="javascript:history.back()"><i class="fas fa-times"></i></a>
            </div>
            <!-- Book an Event Form - Start -->
            <form id="bookEventForm" name="bookEventForm" action="our-chefs.php" method="POST">
            <div class="event-booking-content">
                <div class="event-booking-steps">
                    <div class="step-nav active" id="step-nav1">Step 1</div>
                    <div class="step-nav" id="step-nav2">Step 2</div>
                    <div class="step-nav" id="step-nav3">Step 3</div>
                    <div class="step-nav" id="step-nav4">Step 4</div>
                </div>
                <div class="event-booking-wizard active">
                    <div class="row">
                        <div class="col-xl-4">
                            <div class="booking-item">
                                <div class="booking-item-title">
                                    <h4>What are you looking for?</h4>
                                </div>
                                <div class="booking-item-select event-select grid-2">
                                    <label>
                                        <input type="radio" name="event-type" id="daily-cooking" value="daily-cooking">
                                        <img src="assets/img/others/food_thumb1.jpg" alt="">
                                        <p>One Time <br> Experience</p>
                                    </label>
                                    <label>
                                        <input type="radio" name="event-type" id="weekly-cooking" value="weekly-cooking">
                                        <img src="assets/img/others/food_thumb2.jpg" alt="">
                                        <p> Multi Day <br> Cooking</p>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="booking-item">
                                <div class="booking-item-title">
                                    <h4>For how many?</h4>
                                </div>
                                <div class="number-input">
                                    <div>
                                        <p>Adults</p>
                                        <span>No of adults (18+)</span>
                                    </div>
                                    <div class="number-input-in">
                                        <button type="button" onclick="decrease('adult-count')">-</button>
                                        <input type="number" class="adult-count" name="adultGuests" value="0">
                                        <button type="button" onclick="increase('adult-count')">+</button>
                                    </div>
                                </div>
                                <div class="number-input my-4">
                                    <div>
                                        <p>Children</p>
                                        <span>No of children (12-18)</span>
                                    </div>
                                    <div class="number-input-in">
                                        <button type="button" onclick="decrease('child-count')">-</button>
                                        <input type="number" class="child-count" name="childGuests" value="0">
                                        <button type="button" onclick="increase('child-count')">+</button>
                                    </div>
                                </div>
                                <div class="number-input">
                                    <div>
                                        <p>Kids</p>
                                        <span>No of kids (2-11)</span>
                                    </div>
                                    <div class="number-input-in">
                                        <button type="button" onclick="decrease('kids-count')">-</button>
                                        <input type="number" class="kids-count" name="kidGuests" value="0">
                                        <button type="button" onclick="increase('kids-count')">+</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="booking-item">
                                <div class="booking-item-title">
                                    <h4>Where?</h4>
                                </div>
                                <!--
                                <div class="input-box">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <input class="input" type="text" name="eventLocation" placeholder="Enter postcode">
                                </div>
                                -->
                                <div class="input-box">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <select type="text" class="input form-field" id="eventLocation" name="eventLocation">
                                        <option value="">---</option>
                                        <?php $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1");
                                        while($postalcodeRow   = mysqli_fetch_array($postalcodeSql)) {
                                            $postalcodeIDVal   = $postalcodeRow['postalcodeID'];
                                            $postalcodeNameVal = $postalcodeRow['postalcodeName'];
                                            $postalcodeArea = $postalcodeRow['postalcodeArea']; ?>
                                        <option value="<?php echo $postalcodeIDVal; ?>"><?php echo $postalcodeNameVal; ?></option>
                                      <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="booking-item mt-4">
                                <div class="booking-item-title">
                                    <h4>When?</h4>
                                </div>
                                <div class="input-box">
                                    <i class="fas fa-calendar-day"></i>
                                    <input class="input event-date" type="text" name="eventDate" id="flatpickr-date2" placeholder="Select event date(s)"/>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="event-booking-wizard">
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="booking-item">
                                <div class="booking-item-title">
                                    <h4>Select cuisines</h4>
                                </div>
                                <div class="booking-item-select grid-2">
                                    <label>
                                        <input type="checkbox" name="cuisine-type" id="indian" value="indian">
                                        <p>Indian</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="cuisine-type" id="southern" value="southern">
                                        <p>Southern</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="cuisine-type" id="american" value="american">
                                        <p>American</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="cuisine-type" id="italian" value="italian">
                                        <p>Italian</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="cuisine-type" id="chinese" value="chinese">
                                        <p>Chinese</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="cuisine-type" id="mexican" value="mexican">
                                        <p>Mexican</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="cuisine-type" id="thai" value="thai">
                                        <p>Thai</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="cuisine-type" id="asian" value="asian">
                                        <p>Asian</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="cuisine-type" id="mediterranean" value="mediterranean">
                                        <p>Mediterranean</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="cuisine-type" id="european" value="european">
                                        <p>European</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="cuisine-type" id="british" value="british">
                                        <p>British</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="cuisine-type" id="french" value="french">
                                        <p>French</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="cuisine-type" id="other" value="other">
                                        <p>Other</p>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="booking-item">
                                <div class="booking-item-title">
                                    <h4>What dietary requirement?</h4>
                                </div>
                                <div class="booking-item-select grid-2">
                                    <label>
                                        <input type="checkbox" name="requirement-type" id="none" value="none">
                                        <p>None</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="requirement-type" id="vegetarian" value="vegetarian">
                                        <p>Vegetarian</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="requirement-type" id="vegan" value="vegan">
                                        <p>Vegan</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="requirement-type" id="gluten-free" value="gluten-free">
                                        <p>Gluten-free</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="requirement-type" id="no-egg" value="no-egg">
                                        <p>No Egg</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="requirement-type" id="no-nuts" value="no-nuts">
                                        <p>No Nuts</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="requirement-type" id="no-pork" value="no-pork">
                                        <p>No Pork</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="requirement-type" id="no-seafood" value="no-seafood">
                                        <p>No Seafood</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="requirement-type" id="no-beef" value="no-beef">
                                        <p>No Beef</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="requirement-type" id="halal" value="halal">
                                        <p>Halal</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="requirement-type" id="kosher" value="kosher">
                                        <p>Kosher</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="requirement-type" id="other" value="other">
                                        <p>Other</p>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="event-booking-wizard">
                    <div class="row"> 
                        <div class="col-xl-4">
                            <div class="booking-item">
                                <div class="booking-item-title">
                                    <h4>Chef preference</h4>
                                    <p>You can choose both.</p>
                                </div>
                                <div class="booking-item-select chef-select grid-2">
                                    <label title="Chef is a professional who has culinary degree or have worked at a restaurant">
                                        <input type="checkbox" name="chef-type" value="chef">
                                        <p>Chef</p>
                                        <img src="assets/img/others/chef1.png">
                                    </label>
                                    <label title="Cook Genie is a professional who has created magic with their home cooking experience">
                                        <input type="checkbox" name="chef-type" value="chef-gnee">
                                        <p>Cook Genie</p>
                                        <img src="assets/img/others/chef2.png">
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="booking-item">
                                <div class="booking-item-title">
                                    <h4>Tell us more</h4>
                                    <p>Dietaries, vibe of event - causual, sharing etc, any equipment needed etc.</p>
                                </div>
                                <textarea class="textarea" name="addInfo" rows="10" placeholder="E.g. Two of us are gluten free. We would love sharing style tapas plates. We like mushrooms but want to avoid cheese. This is for a special 70th birthday. We are also looking for the chef to provide linens, cutlery, crockery and a server."></textarea>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="booking-item">
                                <div class="booking-item-title">
                                    <h4>What kitchen vessels and machinery do you have?</h4>
                                </div>
                                <div class="number-input mb-4">
                                    <div>
                                        <p>No of Burners</p>
                                        <span></span>
                                    </div>
                                    <div class="number-input-in">
                                        <button type="button" onclick="decrease('num-burners')">-</button>
                                        <input type="number" class="num-burners" name="totalBurners" value="0">
                                        <button type="button" onclick="increase('num-burners')">+</button>
                                    </div>
                                </div>
                                <div class="booking-item-select grid-2">
                                    <label>
                                        <input type="checkbox" name="kitchen-assets" id="microwave-oven" value="microwave-oven">
                                        <p>Microwave Oven</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="kitchen-assets" id="air-fryer" value="air-fryer">
                                        <p>Air Fryer</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="kitchen-assets" id="gas-cook-top" value="gas-cook-top">
                                        <p>Gas Cook Top</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="kitchen-assets" id="electric-cook-top" value="electric-cook-top">
                                        <p>Electric Cook Top</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="kitchen-assets" id="insta-pot" value="insta-pot">
                                        <p>Insta Pot</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="kitchen-assets" id="blender" value="blender">
                                        <p>Blender</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="kitchen-assets" id="cooking-pans" value="cooking-pans">
                                        <p>Cooking Pans</p>
                                    </label>
                                    <label>
                                        <input type="checkbox" name="kitchen-assets" id="utensils" value="utensils">
                                        <p>Utensils</p>
                                    </label>
                                </div>
                                <textarea class="textarea mt-4" name="otherKitchenAssests" placeholder="For others please mention"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="event-booking-wizard">
                    <div class="booking-wizard-result">
                        <div class="chef-list-content">
                            <h4>See available chefs</h4>
                            <p>Based on your location, event date, budget and cuisine preferences</p>
                            <div class="chef-list">
                                <img src="assets/img/chef-profile/chef1.png">
                                <img src="assets/img/chef-profile/chef2.png">
                                <img src="assets/img/chef-profile/chef3.png">
                                <img src="assets/img/chef-profile/chef4.png">
                                <img src="assets/img/chef-profile/chef5.png">
                                <img src="assets/img/chef-profile/chef4.png">
                            </div>
                            <p>To see more login continue . . .</p>
                        </div>
                        <div class="form-content booking-form">
                            <!--<form class="form-login" name="form-login">-->
                                <div class="form-title">
                                    <h1>Login to continue</h1>
                                    <p>Please enter below details to login</p>
                                </div>
                                <div class="form-input">
                                    <label for="email">Email Address</label>
                                    <div class="input-box">
                                        <input class="input" type="email" name="email" required>
                                    </div>
                                </div>
                                <div class="form-input">
                                    <label for="password">Password</label>
                                    <div class="input-box">
                                        <input class="input" type="password" name="password" required>
                                    </div>
                                </div>
                                <div class="form-link">
                                    <a href="#">Forgot Password?</a>
                                </div>
                                <div class="form-btn">
                                    <a class="btn" href="user-signup.php">Sign Up</a>
                                    <a class="btn btn-dark" href="#">Login</a>
                                </div>
                            <!--</form>-->
                        </div>
                    </div>
                </div>
            </div>
            <div class="event-booking-footer">
                <button class="btn" id="prevBtn" onclick="prevStep()">Back</button>
                <button class="btn" id="nextBtn" onclick="nextStep()">Next</button>
            </div>
            </form>
            <!-- Book an Event Form - End -->
        </div>
    </section>
    <!---->

    <!-- Script -->
    <script src="js/jquery-3.6.0.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="js/custom.js"></script>

    <script>
        // for multi day experience
        $("#flatpickr-date2").flatpickr({
            mode: "multiple",
            dateFormat: "Y-m-d",
            minDate: new Date().fp_incr(3),
            maxDate: new Date().fp_incr(30)
        });
        
       // for one time experience, uncomment below and comment above block
        $("#flatpickr-date1").flatpickr({
            dateFormat: "Y-m-d",
            minDate: new Date().fp_incr(3),
            maxDate: new Date().fp_incr(30)
        });
    </script>
    <!---->

</body>
</html>