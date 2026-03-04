<?php
include('include-config.php');

if(!$_SESSION['pf-customerDetails']) { 
      header("Location: ".$pgl_user_login."/logintocontinue"); exit; 
} 
 
$msg = $fmsg = "";
if(isset($_GET['msg']) && $_GET['msg'] == 'failed') { $fmsg = 'Something went wrong.Try again!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'chatsent') { $fmsg = 'Message sent to customer successfully!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'imgsent') { $fmsg = 'Image sent to chef successfully!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'splitupdated') { $fmsg = 'Guest details updated successfully!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'paymentsucess') { $fmsg = 'Payment successfully!'; }

if(isset($_POST['msgSubmit'])) {
    $chatReqID        = $_POST['reqID']; 
    $chatReqUniqueID  = $_POST['reqUniqueID']; 
    $chatChefID       = $_POST['chefID']; 
    $chatCustomerID   = $_POST['customerID'];
    $chatAddedBy      = 'Customer'; 
    $chatMessage      = trim($_POST['chatMessage']);
    $chatMessage      = str_replace('"','\"',$chatMessage);
    $chatMessage      = str_replace("'","\'",$chatMessage);
    // $chatMessage     = htmlspecialchars("$chatMessage", ENT_QUOTES);

    $chatOtherDetails = ''; 
    $chatActiveStatus = 'Active';
    $chatCreatedDate  = date("Y-m-d H:i:s");
    $chatModifiedDate = date("Y-m-d H:i:s");
    $chatStatus       = 1;
    $chatFlag         = 1;

    $chatInsert  = $mysqli->query("INSERT INTO booking_chat (chatReqID, chatReqUniqueID, chatChefID, chatCustomerID, chatAddedBy, chatMessage, chatOtherDetails, chatActiveStatus, chatCreatedDate, chatModifiedDate, chatStatus, chatFlag) VALUES ('$chatReqID', '$chatReqUniqueID', '$chatChefID', '$chatCustomerID', '$chatAddedBy', '$chatMessage', '$chatOtherDetails', '$chatActiveStatus', '$chatCreatedDate', '$chatModifiedDate', '$chatStatus', '$chatFlag')");
    if($chatInsert == true) {
    $customerID             = $chatCustomerID;
    $customerSql            = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
    $customerRow            = mysqli_fetch_array($customerSql);
    $customerUsername       = $customerRow['customerUsername'];
    $customerFullName      = $customerRow['customerFirstName'].' '.$customerRow['customerLastName'];
    $chefID                 = $chatChefID;
    $chefSql                = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
    $chefRow                = mysqli_fetch_array($chefSql);
    $chefUsername           = $chefRow['chefUsername'];
    $chefFirstName          = $chefRow['chefFirstName'];
     include('mc-message-from-platesfull.php');
 
        header("location: $pgl_bookingdetails/$chatReqUniqueID/chatsent"); exit;
    }
    if($chatInsert == false) {
        header("location: $pgl_bookingdetails/$chatReqUniqueID/failed"); exit;
    }
}


 // slim - start
    $name = ''; $type = ''; $size = ''; $error = '';
    function compress_image($source_url, $destination_url, $quality) {
        $info = getimagesize($source_url);
        if ($info['mime'] == 'image/jpeg')
            $image = imagecreatefromjpeg($source_url);   
        elseif ($info['mime'] == 'image/gif') 
            $image = imagecreatefromgif($source_url);
        elseif ($info['mime'] == 'image/png') 
            $image = imagecreatefrompng($source_url); 
        imagejpeg($image, $destination_url, $quality);
        return $destination_url; 
    }
    // slim - end

if(isset($_POST['kitchenSubmit'])) {
    //echo "<pre>"; print_r($_POST); 
    $bookingID        = $_POST['reqID']; 
    $bookingUniqueID  = $_POST['reqUniqueID']; 
    
    $bookingimgCreatedDate  = date("Y-m-d H:i:s");
    $bookingimgFlag         = 1;

     // $kitchenImageArr = array();
     // $destination_path = $orderImagesFolder.'/';
     //    if(isset($_POST['slim'])) { $a = $_POST['slim']; }
        
     //    $userDP1 = json_decode($a[0]);
     //    if($userDP1 != "") {
     //        foreach ($userDP1 as $idx => $stand) {
     //            $aa1[] = $stand;
     //        }
     //        $kitchenImage1 = $aa1[1];
     //        $source_file1 = 'pf-dboard/tmp/' . $kitchenImage1;
     //        $extension = end(explode(".", $kitchenImage1));
     //        $newDP1 =  'kitchen-img1-'.$bookingUniqueID.'-'.rand('1000','9999').'.'.$extension; 
     //        // $newDP1 = preg_replace("/\s+/", "", $newDP1);
     //        compress_image($source_file1, 'order-images/'.$newDP1, 80);
     //        // rename($source_file1, $destination_path . pathinfo($source_file1, PATHINFO_BASENAME));
     //        // move_uploaded_file($source_file1, $destination_path.$newDP1);
     //        $kitchenImageArr[1] = $newDP1;
     //    }
     //    if ($userDP1 == '') { $kitchenImageArr[1] = $_POST['kimgVal1']; }
     //    $kitchenImage = json_encode($kitchenImageArr, TRUE);


    $kitchenImageArr = array();

        $destination_path    = 'order-images/';  //$orderImagesFolder.'/';
        if(isset($_FILES["kitchenImage"]["name"]) && $_FILES["kitchenImage"]["name"] != "") {
         $extension = explode(".", $_FILES["kitchenImage"]["name"]);
         $kitchenImage1 = 'kitchen-img1-'.$bookingUniqueID.'-'.rand('1000','9999').'.'.end($extension);
         move_uploaded_file($_FILES["kitchenImage"]["tmp_name"], $destination_path.$kitchenImage1);
         $kitchenImageArr[1] = $kitchenImage1;
        }
        if(!isset($_FILES["kitchenImage"]["name"]) || $_FILES["kitchenImage"]["name"] == "") {
            $kitchenImageArr[1] = $_POST['kimgVal1'];
        }
        $kitchenImage = json_encode($kitchenImageArr, TRUE);


     $kitchenInsert  = $mysqli->query("INSERT INTO booking_request_image (bookingID, bookingUniqueID, kitchenImage, bookingimgCreatedDate, bookingimgFlag) VALUES ('$bookingID', '$bookingUniqueID', '$kitchenImage', '$bookingimgCreatedDate', '$bookingimgFlag')");
    if($kitchenInsert == true) {
        header("location: $pgl_bookingdetails/$bookingUniqueID/imgsent"); exit;
    }
    if($kitchenInsert == false) {
        header("location: $pgl_bookingdetails/$bookingUniqueID/failed"); exit;
    }
}

if(isset($_POST['splitSubmit'])){
    // echo "<pre>"; print_r($_POST); exit;
   $splitID          = $_POST['splitID'];
   $splitName        = trim($_POST['splitName']);
   $splitEmail       = trim($_POST['splitEmail']);
   $bookingID        = $_POST['bookingID'];
   $bookingUniqueID  = $_POST['bookingUniqueID'];
    $uniqueCode  = substr(str_shuffle('0123456789abcdefghijklmnopqrstuvwxyz'),1,50);

    if($splitName != '' && $splitEmail != '') {
      $updateSplit = $mysqli->query("UPDATE split_payment SET splitName='$splitName', splitEmail='$splitEmail' WHERE splitID='$splitID'");
      $updateStripe = $mysqli->query("UPDATE stripe_transaction SET splitName='$splitName', splitEmail='$splitEmail', uniqueCode='$uniqueCode' WHERE splitID='$splitID'");

        if($updateStripe == true) {

               require_once('mailchimp/vendor/autoload.php');
                  function run1($splitName,$splitEmail,$payment_link) {
                        try {
                            $mailchimp = new MailchimpTransactional\ApiClient();
                            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
                            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
                            $response = $mailchimp->messages->sendTemplate([
                                            "template_name" => "payment-request-for-friends",
                                            "template_content" => [
                                                ["name" => "FNAME", "content" => $splitName],
                                                ["name" => "Booking_Number", "content" => BOOKING_NUMBER],
                                                ["name" => "FRNDNAME", "content" => FRNDNAME],
                                                ["name" => "CHEFNAME", "content" => CHEFNAME],
                                                ["name" => "TOTAMT", "content" => TOTAMT],
                                                ["name" => "SPLTAMT", "content" => SPLTAMT],
                                                ["name" => "LOCNAME", "content" => LOCNAME],
                                                ["name" => "EVNTDATE", "content" => EVNTDATE],
                                                ["name" => "MENDTLS", "content" => MENDTLS],
                                                ["name" => "PaymentLink", "content" => $payment_link],
                                            ],
                                            "message" => [
                                                "subject" => "Payment Request for Friends",
                                                "from_email" => MCFROMID,
                                                "to" => [
                                                    [
                                                        "email" => $splitEmail,
                                                        "type" => "to"
                                                    ]
                                                ],
                                                "merge_vars" => [
                                                    [
                                                        "rcpt" => $splitEmail,
                                                        "vars" => [
                                                            [
                                                                "name" => "subject",
                                                                "content" => "Payment Request for Friends"
                                                            ],
                                                            ["name" => "FNAME", "content" => $splitName],
                                                            ["name" => "Booking_Number", "content" => BOOKING_NUMBER],
                                                            ["name" => "FRNDNAME", "content" => FRNDNAME],
                                                            ["name" => "CHEFNAME", "content" => CHEFNAME],
                                                            ["name" => "TOTAMT", "content" => TOTAMT],
                                                            ["name" => "SPLTAMT", "content" => SPLTAMT],
                                                            ["name" => "LOCNAME", "content" => LOCNAME],
                                                            ["name" => "EVNTDATE", "content" => EVNTDATE],
                                                            ["name" => "MENDTLS", "content" => MENDTLS],
                                                            ["name" => "PaymentLink", "content" => $payment_link]
                                                        ]
                                                    ]
                                                ],
                                            ],
                                        ]);
                           //echo "<pre>"; print_r($response); 
                        }
                        catch (Error $e) {
                           // echo 'Error: ', $e->getMessage(), "\n"; 
                        }
                    }

        $splitSqlMail        = $mysqli->query("SELECT * FROM split_payment WHERE splitID='$splitID'");
        $splitRowMail        = mysqli_fetch_array($splitSqlMail);
        $paymentAmountByChef = $splitRowMail['bookingChefAmount'];
        $chefAmount          = $splitRowMail['splitAmount'];
        $stripTransactionID  = $splitRowMail['stripeID'];

        $reqUniqueID         = $bookingUniqueID;
        $bookingSql          = $mysqli->query("SELECT * FROM booking_request WHERE reqUniqueID LIKE '$reqUniqueID' ");
        $bookingRow          = mysqli_fetch_array($bookingSql);

        $customerID          = $bookingRow['customerID'];
        $customerSql         = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
        $customerRow         = mysqli_fetch_array($customerSql);
        $customerUsername    = $customerRow['customerUsername'];
        $customerFirstName   = $customerRow['customerFirstName'];
        $customerLastName    = $customerRow['customerLastName'];
        $customerFullName    = $customerFirstName.' '.$customerLastName;

        $chefID              = $bookingRow['chefID'];
        $chefSql             = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
        $chefRow             = mysqli_fetch_array($chefSql);
        $chefLastName        = $chefRow['chefLastName'];

        $reqEventLocation    = $bookingRow['reqEventLocation'];
        $pincodeSql          = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$reqEventLocation'");
        $pincodeRow          = mysqli_fetch_array($pincodeSql); 
        $pincodeName         = $pincodeRow['postalcodeName'];

        $reqEventTimeShow    = '';
        $reqEventDates       = $bookingRow['reqEventDates'];
        $reqEventDates       = date_create($reqEventDates); 
        $reqEventDates       = date_format($reqEventDates, 'd-M-Y');

        $reqEventType      = $bookingRow['reqEventType'];
        if($reqEventType != 'Individual Menu') { 
            $reqEventTime           = $bookingRow['reqEventTime'];
            $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$reqEventTime'");
            $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
            $reqEventTimeShow       = $reqEventDates.' - '.substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4); 
        }
        if($reqEventType == 'Individual Menu') { 
            $reqEventTimeArr = json_decode($bookingRow['reqEventTime'], TRUE);
            foreach($reqEventTimeArr as $reqEventTimeK=>$reqEventTimeV){
                $timeExp = explode(",", $reqEventTimeV);
                $reqEventTimeShowArr = array();
                foreach($timeExp as $timeExpVal) {
                    $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$timeExpVal'");
                    $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
                    $reqEventTimeShowArr[]       = substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4); 
                } 
                $slotDateValDay  = strtotime($reqEventTimeK);
                $slotDateValDay  = date('l', $slotDateValDay);
                 $reqEventTimeShow .= $reqEventTimeK.' : '.implode(', ',$reqEventTimeShowArr).'<br>'; 
            }
        }

        $menuPreferenceArr = $setmenuArr = array(); $menuPreference = '';
         $reqEventMenuDetails = $bookingRow['reqEventMenuDetails']; 
        if($reqEventType == 'Cooking Class') { 
            $menuPreference = 'Cooking Class <br>'.$reqEventMenuDetails; 
        }
        if($reqEventType == 'Individual Menu') { 
            $reqEventMenuDetailsArr = json_decode($reqEventMenuDetails, TRUE);
            $setmenuArr             = $reqEventMenuDetailsArr['setmenu'];
            foreach($setmenuArr as $setmenuArrVal){
                $menuPreferenceArr[] = $setmenuArrVal['dishname'].' ('.$setmenuArrVal['qty'].')';
                $idishIDArr[] = $setmenuArrVal['idishid'];
            }
            $menuPreference =  'Individual Menu <br>'.implode(',<br>',$menuPreferenceArr);

        } 
        if($reqEventType == 'Party Menu') { 
             $reqEventMenuDetailsArr = json_decode($reqEventMenuDetails, TRUE);
             $menuPreference         = $reqEventMenuDetailsArr['menudetails'];
        }
         if($reqEventType != 'Cooking Class' && $reqEventType != 'Individual Menu' && $reqEventType != 'Party Menu') {
            $menuPreference  = $reqEventType;
        }

          $reqEventLocation     = $bookingRow['reqEventLocation'];
          $pincodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$reqEventLocation' AND postalcodeFlag=1");
          $pincodeRow           = mysqli_fetch_array($pincodeSql); 
          $pincodeName          = $pincodeRow['postalcodeName'];
          $postalcodeArea       = $pincodeRow['postalcodeArea'];

          $reqEventAddressline1 = trim($bookingRow['reqEventAddressline1']);
          $reqEventAddressline2 = trim($bookingRow['reqEventAddressline2']);
          $reqEventCityName     = trim($bookingRow['reqEventCityName']);
          $reqEventState        = trim($bookingRow['reqEventState']);
          $eventstateSql        = $mysqli->query("SELECT * FROM sm_state WHERE stateID=$reqEventState");
          $eventstateRow        = mysqli_fetch_array($eventstateSql);
          $eventstateNameVal    = $eventstateRow['stateName'];
          $reqEventAddress      = '';
          $reqEventAddress      .= $reqEventAddressline1.'<br>';
          $reqEventAddress      .= $reqEventAddressline2.'<br>';
          $reqEventAddress      .= $reqEventCityName.' - '.$pincodeName.'<br>';
          $reqEventAddress      .= $eventstateNameVal;
            $pgl_payment_link    = $domainName.'/booking-payment.php';

         $payment_link = '<a href="'.$pgl_payment_link.'?stid='.$stripTransactionID.'&brequid='.$reqUniqueID.'&uc='.$uniqueCode.'">Click here to make payment</a>';
        define('BOOKING_NUMBER', $reqUniqueID);
        define('FRNDNAME', $customerFullName);
        define('CHEFNAME', $chefLastName);
        define('TOTAMT', $paymentAmountByChef);
        define('SPLTAMT', $chefAmount);

        define('LOCNAME', $reqEventAddress);
        define('EVNTDATE', $reqEventTimeShow);
        define('MENDTLS', $menuPreference);
        if($paymentAmountByChef > 0 && $chefAmount > 0) {
         run1($splitName,$splitEmail,$payment_link); 
        }


           header("location: $pgl_bookingdetails/$bookingUniqueID/splitupdated"); exit;
        }
        if($updateStripe  == false) {
            header("location: $pgl_bookingdetails/$bookingUniqueID/failed"); exit;
        }

    }

}




if(isset($_GET['brequid'])) {
    $reqUniqueID       = $_GET['brequid'];
    $customerID           = $_SESSION['pf-customerDetails']['customerID'];
    $bookingSql   = $mysqli->query("SELECT * FROM booking_request WHERE reqFlag=1 AND reqUniqueID LIKE '$reqUniqueID' AND customerID='$customerID'");
    $bookingCount = mysqli_num_rows($bookingSql);
    if($bookingCount == 0) {
         header("location: $pgl_myaccount/noedit"); exit;
    }
    if($bookingCount == 1) {
        $bookingRow           = mysqli_fetch_array($bookingSql);
        $reqID                = $bookingRow['reqID']; 
        $reqUniqueID          = $bookingRow['reqUniqueID'];
        $customerID           = $bookingRow['customerID'];
        $customerSql          = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
        $customerRow          = mysqli_fetch_array($customerSql);
        $customerUsername     = $customerRow['customerUsername'];
        $customerFirstName    = $customerRow['customerFirstName'];
        $customerLastName     = $customerRow['customerLastName'];
        $customerPhone        = $customerRow['customerPhone'];
        $customerAddressline1 = trim($customerRow['customerAddressline1']);
        $customerAddressline2 = trim($customerRow['customerAddressline2']);
        $customerCityName     = trim($customerRow['customerCityName']);
        $customerState        = trim($customerRow['customerState']);
        $stateSql             = $mysqli->query("SELECT * FROM sm_state WHERE stateID=$customerState");
        $stateRow             = mysqli_fetch_array($stateSql);
        $stateNameVal         = $stateRow['stateName'];

        $customerCountry      = $customerRow['customerCountry'];
        $countrySql           = $mysqli->query("SELECT * FROM sm_country WHERE countryID='$customerCountry' AND countryFlag=1");
        $countryRow           = mysqli_fetch_array($countrySql); 
        $countryName          = $countryRow['countryName'];

        $customerPincode         = $customerRow['customerPincode'];
        $pincodeSql1          = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$customerPincode'");
        $pincodeRow1          = mysqli_fetch_array($pincodeSql1); 
        $customerpincodeName1 = $pincodeRow1['postalcodeName'];

        $fullAddress          = '';
        $fullAddress          .= $customerAddressline1.'<br>';
          if($customerAddressline2 != '') { $fullAddress .= $customerAddressline2.'<br>'; }
           $fullAddress .= $customerCityName.'- '.$customerpincodeName1.'<br>';
           $fullAddress .= $stateNameVal.'<br>';
           $fullAddress .= $countryName.'<br>';
           // $fullAddress .= $customerpincodeName1;

        $chefID               = $bookingRow['chefID'];
        $chefSql              = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
        $chefRow              = mysqli_fetch_array($chefSql);
        $chefUniqueID         = $chefRow['chefUniqueID'];
        $chefUsername         = $chefRow['chefUsername'];
        $chefFirstName        = $chefRow['chefFirstName'];
        $chefFirstNameUrl     = str_replace(' ', '-', strtolower($chefFirstName));
        $chefFirstNameUrl = clean($chefFirstNameUrl);
        $chefLastName         = $chefRow['chefLastName'];
        $chefLastNameUrl = str_replace(' ', '-', strtolower($chefLastName)); 
                                $chefLastNameUrl = clean($chefLastNameUrl);
        $chefGender           = $chefRow['chefGender']; 
        $chefEmail            = $chefRow['chefEmail'];
        $chefPhone            = $chefRow['chefPhone'];

        $reqEventExperience   = $bookingRow['reqEventExperience'];
        $reqEventType         = $bookingRow['reqEventType'];
        $reqEventMenuID       = $bookingRow['reqEventMenuID'];
        $reqEventMenuDetails  = $bookingRow['reqEventMenuDetails']; 
        $reqEventLocation     = $bookingRow['reqEventLocation'];
        $pincodeSql           = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$reqEventLocation' AND postalcodeFlag=1");
        $pincodeRow           = mysqli_fetch_array($pincodeSql); 
        $pincodeName          = $pincodeRow['postalcodeName'];
        $postalcodeArea       = $pincodeRow['postalcodeArea'];

        $reqEventAddressline1 = trim($bookingRow['reqEventAddressline1']);
        $reqEventAddressline2 = trim($bookingRow['reqEventAddressline2']);
       $reqEventCityName     = trim($bookingRow['reqEventCityName']);
        $reqEventState        = trim($bookingRow['reqEventState']);
        $eventstateSql        = $mysqli->query("SELECT * FROM sm_state WHERE stateID=$reqEventState");
        $eventstateRow        = mysqli_fetch_array($eventstateSql);
        $eventstateNameVal    = $eventstateRow['stateName'];
        $reqEventAddress      = '';
        $reqEventAddress      .= $reqEventAddressline1.'<br>';
        $reqEventAddress      .= $reqEventAddressline2.'<br>';
        $reqEventAddress      .= $reqEventCityName.' - '.$pincodeName.'<br>';
        $reqEventAddress      .= $eventstateNameVal;
            
        $reqEventDates          = $bookingRow['reqEventDates'];
            
        $reqEventTimeShow = '';

        if($reqEventType != 'Individual Menu') { 
            $reqEventTime           = $bookingRow['reqEventTime'];
            $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$reqEventTime'");
            $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
            $reqEventTimeShow       = $reqEventDates.' : '.substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4); //$preferredtimeofworkRow['preferredtimeofworkName'];
        }

        
        if($reqEventType == 'Individual Menu') { 
            $reqEventTimeArr = json_decode($bookingRow['reqEventTime'], TRUE);
            foreach($reqEventTimeArr as $reqEventTimeK=>$reqEventTimeV){
                $timeExp = explode(",", $reqEventTimeV);
                $reqEventTimeShowArr = array();
                foreach($timeExp as $timeExpVal) {
                    $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$timeExpVal'");
                    $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
                    $reqEventTimeShowArr[]       = substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4); //$preferredtimeofworkRow['preferredtimeofworkName'];
                } 
                $slotDateValDay  = strtotime($reqEventTimeK);
                $slotDateValDay  = date('l', $slotDateValDay);
                // $reqEventTimeShow .= $slotDateValDay.' ('.$reqEventTimeK.') : '.implode(', ',$reqEventTimeShowArr).'<br>';
                 $reqEventTimeShow .= $reqEventTimeK.' : '.implode(', ',$reqEventTimeShowArr).'<br>'; 
            }
        }

            $reqEventDays           = $bookingRow['reqEventDays'];

            $reqEventGuest          = $bookingRow['reqEventGuest'];
            $reqEventPerPersonCost  = $bookingRow['reqEventPerPersonCost'];
            $reqEventHourlyCharge   = $bookingRow['reqEventHourlyCharge'];

            $reqEventEstActual      = $bookingRow['reqEventEstActual'];
            $reqEventEstFrom        = $bookingRow['reqEventEstFrom'];
            $reqEventEstTo          = $bookingRow['reqEventEstTo'];
            $reqEventActualDuration = $bookingRow['reqEventActualDuration'];
            $reqEventDurationFrom   = $bookingRow['reqEventDurationFrom'];
            $reqEventDurationTo     = $bookingRow['reqEventDurationTo'];
            $reqChefStatus          = $bookingRow['reqChefStatus'];
            $reqOtherDetails        = $bookingRow['reqOtherDetails'];

            $reqCreatedDate         = $bookingRow['reqCreatedDate'];
            $reqCreatedDate         = date_create($reqCreatedDate); 
            $reqCreatedDate         = date_format($reqCreatedDate, 'd-M-Y h:i A');

            $reqModifiedDate        = $bookingRow['reqModifiedDate'];
            $reqStatus              = $bookingRow['reqStatus'];
            $reqFlag                = $bookingRow['reqFlag'];

            $reqDietaryRequirement     = $bookingRow['reqDietaryRequirement'];
            $reqDietaryRequirementAll  = '';
           if($reqDietaryRequirement != "") {
               $reqDietaryRequirementArr = json_decode($reqDietaryRequirement, TRUE);
               $reqDietaryRequirementName = array();
                foreach($reqDietaryRequirementArr as $reqDietaryRequirementArrVal) {
                   $dietreqSql = $mysqli->query("SELECT * FROM sm_dietary_attributes WHERE dietaryattributesID='$reqDietaryRequirementArrVal' AND dietaryattributesFlag=1");
                   $dietreqRow    = mysqli_fetch_array($dietreqSql); 
                   $reqDietaryRequirementName[] = $dietreqRow['dietaryattributesName'];
                } 
               $reqDietaryRequirementAll = implode(", ",$reqDietaryRequirementName);
            }


        $reqKitchenVessels     = $bookingRow['reqKitchenVessels'];
            $reqKitchenVesselsAll  = '';
           if($reqKitchenVessels != "") {
               $reqKitchenVesselsArr = json_decode($reqKitchenVessels, TRUE);
               $reqKitchenVesselsName = array();
                foreach($reqKitchenVesselsArr as $reqKitchenVesselsArrVal) {
                   $kitchenvesselSql = $mysqli->query("SELECT * FROM sm_kitchen_appliances_and_cook WHERE kitchenappliancesandcookwareID='$reqKitchenVesselsArrVal' AND kitchenappliancesandcookwareFlag=1");
                   $kitchenvesselRow    = mysqli_fetch_array($kitchenvesselSql); 
                   $reqKitchenVesselsName[] = $kitchenvesselRow['kitchenappliancesandcookwareName'];
                } 
               $reqKitchenVesselsAll = implode(", ",$reqKitchenVesselsName);
            }


        $reqBurners            = $bookingRow['reqBurners'];
        $reqCustomerNote       = $bookingRow['reqCustomerNote'];
        $reqEventHours = $bookingRow['reqEventHours'];


        $menuPreferenceArr = $setmenuArr = array(); $menuPreference = '';
        if($reqEventType == 'Cooking Class') { 
            $menuPreference = $reqEventMenuDetails; 
        }
        if($reqEventType == 'Individual Menu') { 
            $reqEventMenuDetailsArr = json_decode($reqEventMenuDetails, TRUE);
            $setmenuArr             = $reqEventMenuDetailsArr['setmenu'];
            foreach($setmenuArr as $setmenuArrVal){
                $menuPreferenceArr[] = $setmenuArrVal['dishname'].' ('.$setmenuArrVal['qty'].')';
                $idishIDArr[] = $setmenuArrVal['idishid'];
            }
            $menuPreference = implode(',<br>',$menuPreferenceArr);
        } 
        if($reqEventType == 'Party Menu') { 
             $reqEventMenuDetailsArr = json_decode($reqEventMenuDetails, TRUE);
             $menuPreference         = $reqEventMenuDetailsArr['menudetails'];
             $waitstaff         = $reqEventMenuDetailsArr['waitstaff'];
             $waitstaffamount         = $reqEventMenuDetailsArr['waitstaffamount'];
             
             $expNames = [];

                    if ($reqEventType === 'Party Menu' && !empty($bookingRow['exp_id_requested'])) {
                    
                        // Convert "2,5,9" → [2,5,9]
                        $expIds = array_filter(
                            explode(',', $bookingRow['exp_id_requested']),
                            'is_numeric'
                        );
                    
                        if (!empty($expIds)) {
                    
                            // ?,?,?
                            $placeholders = implode(',', array_fill(0, count($expIds), '?'));
                    
                            $sql = "SELECT exp_Name 
                                    FROM sm_experience_category 
                                    WHERE exp_id IN ($placeholders)";
                    
                            $stmt = $mysqli->prepare($sql);
                    
                            // Bind params dynamically
                            $types = str_repeat('i', count($expIds));
                            $stmt->bind_param($types, ...$expIds);
                    
                            $stmt->execute();
                            $result = $stmt->get_result();
                    
                            while ($row = $result->fetch_assoc()) {
                                $expNames[] = $row['exp_Name'];
                            }
                    
                            $stmt->close();
                        }
                    }
        }
    }
}


?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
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
    
    <link rel="stylesheet" href="<?php echo $domainName; ?>/assets/vendor/fonts/tabler-icons.css" />
    
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/slim.min.css">
        
    <style>
        .txtSmall { font-size: small; }
    </style>
    
    <script src="https://cdn.tiny.cloud/1/6lmtyequatk8fxj4fbm86qas30gejl9tdo41ul1th0wudagn/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
    
    <style>
        .list-unstyled li span { font-size: 0.8rem; }
        .list-unstyled li span h4 { font-size: 1rem; font-weight: 500; }
        .list-unstyled li span h5 { font-size: 0.9rem; font-weight: 500; margin: 10px 0; }
        
        .chef-details h6 { font-size: 18px; font-weight: 600; }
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
        <section class="section section-auth mb-5">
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
                        
                        <h4 class="text-muted mb-2">My Dashboard</h4>
                        <span style="font-size: medium"><< back to <a style="font-size: medium" href="<?php echo $pgl_myaccount; ?>">My Bookings</a></span>
                        
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-5">
                                <div class="row">
                                    
                                    <div class="col-lg-12">
                                        <!-- Booking Status -->
                                        <form id="bookingResponseForm" name="bookingResponseForm" action="cg-booking-details.php" method="POST">
                                        <input  type="hidden" name="reqUniqueID" id="reqUniqueID" value="<?php echo $reqUniqueID;?>" />
                                        <div class="chef-details bg-white">
                                            <h4 class="mb-3">Booking Status</h4>
                                             <p>Current Booking Status : <span class="fs-6 fw-bold text-warning"><?php echo $reqChefStatus;?></span></p>
                                             <?php if($reqChefStatus == 'Cancelled') { 
                                                        $cancelledSql = $mysqli->query("SELECT * FROM booking_status_track WHERE statusupdateBookingID='$reqUniqueID' AND statusupdateStatus='Cancelled'");
                                                        $cancelledRow = mysqli_fetch_array($cancelledSql); 
                                                        $cancelledStatusupdateBy  = $cancelledRow['statusupdateBy'];
                                                        $cancelledStatusupdateDate = $cancelledRow['statusupdateDate'];
                                                        $cancelledStatusupdateShow = $cancelledStatusupdateDate.'<br> By '.$cancelledStatusupdateBy;
                                                      ?>
                                                       <p>Cancelled Date : <?php echo $cancelledStatusupdateDate;?></p>
                                                       <p>Cancelled By : <?php echo $cancelledStatusupdateBy;?></p>
                                                     <?php  } ?>
                                             <p>Response Message : <?php if($reqOtherDetails != '') { echo $reqOtherDetails; } else { echo '-'; } ?></p>
                                        </div>
                                        </form>
                                        <!---->
                                    </div>
                                    

                                    <?php if($reqChefStatus == 'Accepted') { 
                                        $paySql  = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND orderUniqueID LIKE '$reqUniqueID' AND paymentFor='booking'");
                                        $payCount = mysqli_num_rows($paySql); 
                                         if($payCount == 0) { $linkStatus = 'Not Generated'; }  
                                         if($payCount > 0) { 
                                              $allPaid = true;
                                               $linkStatus               = 'Generated'; 
                                               while($payRow                   = mysqli_fetch_array($paySql)) {
                                                       $chefAmount = $payRow['chefAmount'];
                                                       $paymentAmount            = $payRow['paymentAmount']; 
                                                       $chefNotes                = $payRow['chefNotes'];
                                                       $transactionCreatedDate   = $payRow['transactionCreatedDate'];
                                                       $transactionPaymentStatus = $payRow['transactionPaymentStatus'];
                                                       $stripTransactionID       = $payRow['stripTransactionID'];
                                                       $orderUniqueID            = $payRow['orderUniqueID'];
                                                       $uniqueCode               = $payRow['uniqueCode'];

                                                      $chefAmountNoSplit        = $payRow['chefAmountNoSplit'];
                                                      $chefAmountNoSplit        = $payRow['chefAmount'];
                                                      $transactionCreatedDate   = $payRow['transactionCreatedDate'];
                                                      $transactionPaymentStatus = $payRow['transactionPaymentStatus'];

                                                      if ($payRow['transactionPaymentStatus'] !== 'Success') {
                                                            $allPaid = false; break;
                                                        }
                                                 }
                                             $transactionPaymentStatus = $allPaid ? 'Paid' : 'Pending';
                                                            
                                          } ?>
                                    <div class="col-lg-12">
                                        <div class="chef-details bg-white">
                                            <p>Payment Link Status: <span class="fs-6"><?php echo $linkStatus; ?></span></p>
                                           
                                            <?php if($payCount > 0) { ?>
                                            <p>Amount to pay: <span class="fs-6 fw-bold text-warning">$<?php echo $chefAmountNoSplit; ?></span></p>

                                            <p>Convenience Fee (3%) : <span class="fs-6 fw-bold text-warning">$<?php $feeConvenience = ($chefAmountNoSplit / 100) * 3; 
                                                    echo number_format((float)$feeConvenience, 2, '.', ''); ?></span></p>

                                                    <p>Total Amount to pay: <span class="fs-6 fw-bold text-warning">$<?php $totalShow = $chefAmountNoSplit+$feeConvenience; echo number_format((float)$totalShow, 2, '.', ''); ?></span> + sales tax (determined at the time of payment) </p>


                                            <p>Notes : <?php if($chefNotes != '') { echo $chefNotes; } else { echo '-'; } ?></p>
                                           
                                           <?php $customerProofImage = $_SESSION['pf-customerDetails']['customerProofImage']; ?>
                                            <?php if($transactionPaymentStatus == 'Pending' && $customerProofImage != '') {  ?>

                                                <?php   if($payCount == 1) { ?>
                                            <p>Payment Link: <a class="fs-6 text-warning" href="<?php echo $domainName; ?>/booking-payment.php?stid=<?php echo $stripTransactionID; ?>&brequid=<?php echo $reqUniqueID; ?>&uc=<?php echo $uniqueCode; ?>">Click here to make payment</a></p><?php } ?>

                                <?php   if($payCount > 1) {
                                     $splitSqlCust           = $mysqli->query("SELECT * FROM split_payment WHERE splitFlag=1 AND bookingUniqueID LIKE '$reqUniqueID' AND splitEmail='$customerUsername'");
                                     $splitRowCust           = mysqli_fetch_array($splitSqlCust);
                                     $custStripeID           = $splitRowCust['stripeID'];

                                     $paySqlCust             = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND orderUniqueID LIKE '$reqUniqueID'");
                                     $payRowCust             = mysqli_fetch_array($paySqlCust);
                                     $stripTransactionIDCust = $payRowCust['stripTransactionID'];
                                     $uniqueCodeCust         = $payRowCust['uniqueCode'];
                                     $transactionPaymentStatusCust         = $payRowCust['transactionPaymentStatus'];

                                     if($transactionPaymentStatusCust !== 'Success') {
                                    ?> 
                                    <p>Payment Link: <a class="fs-6 text-warning" href="<?php echo $domainName; ?>/booking-payment.php?stid=<?php echo $stripTransactionIDCust; ?>&brequid=<?php echo $reqUniqueID; ?>&uc=<?php echo $uniqueCodeCust; ?>">Click here to make payment</a></p>
                                    <?php } 
                                    } ?> 
                                <?php } ?>

                                            <?php if($transactionPaymentStatus == 'Pending' && $customerProofImage == '') { ?>
                                            <p>Payment Link: <i class="fa-solid fa-triangle-exclamation"></i> Generated, but in-active.</p>
                                            <p><a class="fs-6 text-warning" style="pointer:curser;" href="<?php echo $pgl_myaccount; ?>/profile"> Click here to upload your ID Proof to enable payment link.</a></p>
                                            <?php } ?>

                                            <p>Payment Status: <?php echo $transactionPaymentStatus; ?></p>
                                            <?php } ?>
                                        </div>
                                    </div>
                                <?php }  ?>

                                    
                                    <div class="col-lg-12">
                                        <!-- Booking Details -->
                                        <div class="chef-details bg-white">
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
                                                    <i class="ti ti-user"></i>
                                                    <span class="fw-bold col-4 mx-2">Address:</span> 
                                                    <span class="col-8"><?php echo $fullAddress; ?></span>
                                                </li>
                                            </ul>
                                            <small class="card-text text-uppercase">Event Details</small>
                                            <ul class="list-unstyled mb-4 mt-3">
                                               <!--  <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-map-pin"></i>
                                                    <span class="fw-bold col-4 mx-2">Location:</span>
                                                    <span class="col-8"><?php echo $pincodeName; ?></span>
                                                </li> -->
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-map-pin"></i>
                                                    <span class="fw-bold col-4 mx-2">Address:</span>
                                                    <span class="col-8"><?php echo $reqEventAddress; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-user"></i>
                                                        <span class="fw-bold col-4 mx-2">Chef Name:</span> 
                                                        <span class="col-8"><a style="font-size: small;" href='<?php echo $pgl_chef_profile; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>' target="_blank"><?php echo $chefLastName; ?></a></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-users-group"></i>
                                                    <span class="fw-bold col-4 mx-2">Guests:</span>
                                                    <span class="col-8"><?php echo $reqEventGuest; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-calendar-event"></i>
                                                    <span class="fw-bold col-4 mx-2">Event Type:</span>
                                                    <span class="col-8"><?php echo $reqEventType; ?></span>
                                                </li>
                                                 <?php  if($reqEventType == 'Cooking Class' || $reqEventType == 'Individual Menu' || $reqEventType == 'Party Menu') { ?>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-tools-kitchen-2"></i>
                                                    <span class="fw-bold col-4 mx-2">Menu Preference:</span>
                                                    <span class="col-8"><?php echo $menuPreference; ?></span>
                                                </li>
                                                 <?php } ?>
                                                <!-- <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold col-4 mx-2">Experience:</span>
                                                    <span class="col-8"><?php echo $reqEventExperience; ?></span>
                                                </li> -->
                                                <!-- <li class="d-flex align-items-center mb-3" style="display: none;">
                                                    <i class="ti ti-calendar"></i>
                                                    <span class="fw-bold col-4 mx-2">Date(s) Required:</span>
                                                    <span class="col-8"><?php $reqEventDatesArr = explode(",",$reqEventDates); foreach($reqEventDatesArr as $reqEventDatesArrVal) { echo $reqEventDatesArrVal.'<br>'; } ?></span>
                                                </li> -->
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold col-4 mx-2">Event Date/Time:</span>
                                                    <span class="col-8"><?php echo $reqEventTimeShow; ?></span>
                                                </li>
                                                
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-chef-hat"></i>
                                                    <span class="fw-bold col-4 mx-2">Additional Experiences</span>
                                                    <span class="col-8"> <?php echo !empty($expNames) ? implode(', ', $expNames) : 'None'; ?></span>
                                                </li>
                                                
                                                
                                                <?php if($reqEventHours > 0) { ?>
                                                     <!-- <li class="d-flex align-items-center mb-3">
                                                        <i class="ti ti-clock"></i>
                                                        <span class="fw-bold col-4 mx-2">No. of Hours:</span>
                                                        <span class="col-8"><?php echo $reqEventHours; ?></span>
                                                    </li> -->
                                                    <?php } ?>
                                            </ul>
                                            <small class="card-text text-uppercase">Recommeded Estimates</small>
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <?php  if($reqEventType == 'Cooking Class' || $reqEventType == 'Individual Menu' || $reqEventType == 'Party Menu') { ?>

                                                <?php  if($reqEventType == 'Party Menu') { ?>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-coin"></i>
                                                    <span class="fw-bold col-4 mx-2">Cost Per Person:</span>
                                                    <span class="col-8">$<?php echo $reqEventPerPersonCost; ?></span>
                                                </li>
                                                <?php } ?>

                                                <?php  if($reqEventType == 'Cooking Class') { ?>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-coin"></i>
                                                    <span class="fw-bold col-4 mx-2">Cost Estimate:</span>
                                                    <span class="col-8">$<?php echo $reqEventEstFrom; ?> to $<?php echo $reqEventEstTo; ?></span>
                                                </li>
                                                <?php } ?>
                                                <?php  if($reqEventType == 'Party Menu' || $reqEventType == 'Individual Menu') { ?>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-coin"></i>
                                                    <span class="fw-bold col-4 mx-2">Cost Estimate:</span>
                                                    <span class="col-8">$<?php echo $reqEventEstActual; ?></span>
                                                </li>
                                                <?php } ?>


                                                  <?php  if($reqEventType == 'Party Menu' && $waitstaff == 1 && $waitstaffamount > 0) { ?>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-coin"></i>
                                                    <span class="fw-bold col-4 mx-2">Cooking Assistant Charge:</span>
                                                    <span class="col-8">$<?php echo $waitstaffamount; ?></span>
                                                </li>
                                                <?php } ?>
                                                
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-clock"></i>
                                                    <span class="fw-bold col-4 mx-2">Duration Estimate:</span>
                                                    <span class="col-8"><?php if($reqEventType == 'Individual Menu' || $reqEventType == 'Cooking Class') { echo $reqEventDurationFrom.' to '.$reqEventDurationTo.' hours'; } else if($reqEventType == 'Party Menu') { echo $reqEventActualDuration.' mins'; } else { echo '-'; } ?></span>
                                                </li>
                                            <?php } ?>

                                             <?php  if($reqEventType != 'Cooking Class' && $reqEventType != 'Individual Menu' && $reqEventType != 'Party Menu') { ?>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-coin"></i>
                                                    <span class="fw-bold col-4 mx-2">Cost Estimate:</span>
                                                    <span class="col-8">$<?php echo $reqEventEstActual; ?></span>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-clock"></i>
                                                    <span class="fw-bold col-4 mx-2">Duration :</span>
                                                    <span class="col-8"><?php if($reqEventHours > 6) { echo '6+'; } else if($reqEventHours <= 6) { echo $reqEventHours; } ?> hour(s)</span>
                                                </li>
                                            <?php } ?>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-calendar"></i>
                                                    <span class="fw-bold col-4 mx-2">Booked on:</span>
                                                    <span class="col-8"><?php echo $reqCreatedDate; ?></span>
                                                </li>
                                            </ul>
                                        </div>
                                        <!---->
                                    </div>
                                    
                                    <div class="col-lg-12">
                                        <!-- Ingredients List -->
                                        <?php  if($reqEventType == 'Cooking Class' || $reqEventType == 'Individual Menu') { ?>
                                        <div class="chef-details bg-white">
                                            <h4 class="mb-3">Ingredients List</h4>
                                            <?php   if($reqEventType == 'Cooking Class') { 
                                                     $reqEventMenuID = $bookingRow['reqEventMenuID'];
                                                     $tcmSql         = $mysqli->query("SELECT * FROM three_course_meal WHERE tcmID='$reqEventMenuID'");
                                                     $tcmRow         = mysqli_fetch_array($tcmSql);
                                                     $tcmName        = trim($tcmRow['tcmName']);
                                                     $tcmIngredients = trim($tcmRow['tcmIngredients']);
                                                    ?>
                                            <!-- ingredient #1-->
                                            <h6>For "<?php echo $tcmName; ?>"</h6>
                                            <p><?php if($tcmIngredients != '') { echo htmlspecialchars_decode($tcmIngredients); } if($tcmIngredients == '') { echo 'Not Available'; } ?></p>
                                            <hr>
                                        <?php } ?>

                                           <?php   if($reqEventType == 'Individual Menu') { 
                                                    foreach($idishIDArr as $idishIDArrVal){ 
                                                        $idishSql = $mysqli->query("SELECT * FROM individual_dish WHERE idishID='$idishIDArrVal'");
                                                        $idishRow = mysqli_fetch_array($idishSql);
                                                        $idishIngredients           = trim($idishRow['idishIngredients']);
                                                         $idishName        = trim($idishRow['idishName']); 
                                                        ?>
                                            <!-- ingredient #2-->
                                            <h6>For "<?php echo $idishName; ?>"</h6>
                                            <p><?php if($idishIngredients != '') { echo htmlspecialchars_decode($idishIngredients); } if($idishIngredients == '') { echo 'Not Available'; } ?></p>
                                            <hr>
                                             <?php } } ?>

                                        </div>
                                    <?php } ?>
                                        <!---->
                                    </div>
                                    
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-5">
                                <div class="row">
                                    
                                    <div class="col-lg-12 mb-4">
                                        <div class="chef-details bg-white">
                                            <h4>Additional Details</h4>
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <?php  if($reqEventType == 'Cooking Class' || $reqEventType == 'Individual Menu') { ?>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-coin"></i>
                                                    <span class="fw-bold col-4" style="min-width: 110px;">Dietary Requirement:</span>
                                                    <span class="col-8"><?php echo $reqDietaryRequirementAll; ?></span>
                                                </li>
                                                 <?php } ?>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-clock"></i>
                                                    <span class="fw-bold col-4" style="min-width: 110px;">Customer Note:</span>
                                                    <span class="col-8"><?php echo $reqCustomerNote; ?></span>
                                                </li>
                                                <?php  if($reqEventType == 'Cooking Class' || $reqEventType == 'Individual Menu' || $reqEventType == 'Cooking Help' || $reqEventType == 'Party Menu') { ?>
                                                <li class="d-flex align-items-center mb-3">
                                                    <i class="ti ti-calendar"></i>
                                                    <span class="fw-bold col-4" style="min-width: 110px;">Equipments:</span>
                                                    <span class="col-8">No of Burners : <?php echo $reqBurners; ?> <br> 
                                                        <?php echo $reqKitchenVesselsAll; ?> </span>
                                                </li>
                                                <?php } ?>
                                            </ul>

                                            <?php   
                                            $kitchenimgSql   = $mysqli->query("SELECT * FROM booking_request_image WHERE bookingUniqueID='$reqUniqueID' ORDER BY bookingimgID DESC");
                                            $kitchenimgRow   = mysqli_fetch_array($kitchenimgSql);
                                            $kitchenImageArr = json_decode($kitchenimgRow['kitchenImage'], TRUE);
                                            $kitchenImageVal =  $kitchenImageArr[1];
                                            ?>
                                            
                                             <form name="formKitchenImage" id="formKitchenImage" method="POST" enctype="multipart/form-data" action="<?php echo $pgl_bookingdetails; ?>/<?php echo $reqUniqueID; ?>">
                                                <input  type="hidden" name="reqID" id="reqID" value="<?php echo $reqID;?>" />
                                                <input  type="hidden" name="reqUniqueID" id="reqUniqueID" value="<?php echo $reqUniqueID;?>" />

                                                <div class="form-input">
                                                        <label>Upload Kitchen Image <p>(Accept -.pdf, .jpg, .jpeg, .png only)</p></label>
                                                        <div class="input-box">
                                                            <input type="file" required class="input" name="kitchenImage" id="kitchenImage" accept=".jpg, .jpeg, .png, .pdf" onchange="kitchenImageErrHide()">
                                                            <input type="hidden" id="kimgVal1" name="kimgVal1" value="<?php echo $kitchenImageVal; ?>">
                                                        </div>
                                                        <br>
                                                         <?php if($kitchenImageVal != '') { ?><img src="<?php echo $orderImagesFolder.'/'.$kitchenImageVal; ?>"  alt="<?php echo $kitchenImageVal; ?>"><?php } ?>
                                                           <!-- <small><em>Recommended Size:</em> 900px X 600px [or] 3:2 ratio</small> -->
                                                        <span style='color:var(--col-secondary);' id="kitchenImageErrHide"></span>
                                                    </div>

                                                <div class="mt-2 d-flex justify-content-end">
                                                    <button type="submit" id="kitchenSubmit" name="kitchenSubmit" class="btn btn-primary text-dark mt-0">Upload</button>
                                                </div>

                                            </form>
                                        </div>
                                    </div>
                                    
                                    <?php  $splitSql  = $mysqli->query("SELECT * FROM split_payment WHERE splitFlag=1 AND bookingUniqueID LIKE '$reqUniqueID'");
                                        $splitCount = mysqli_num_rows($splitSql); 
                                        if($splitCount > 0) { ?>
                                    <div class="col-lg-12 mb-4">
                                        <div class="chef-details bg-white">
                                            <h4>Split the bill details</h4>
                                            <?php $chefAmountShow = $chefAmountNoSplit = $perMemberShare = '--';  $chefAmount = 0;
                                           
                                            if($reqChefStatus == 'Accepted') { 
                                                $paySql  = $mysqli->query("SELECT * FROM stripe_transaction WHERE transactionFlag=1 AND orderUniqueID LIKE '$reqUniqueID'");
                                                $payCount = mysqli_num_rows($paySql);
                                                if($payCount > 0) { 
                                                    $payRow              = mysqli_fetch_array($paySql);
                                                    $stripeTransactionID = $payRow['stripTransactionID']; 
                                                    $chefAmountShow      = $payRow['chefAmount']; 
                                                    $chefAmount          = $payRow['chefAmount']; 
                                                    $chefAmountNoSplit   = $payRow['chefAmountNoSplit'];
                                                      $chefAmountPerPerson = $payRow['chefAmountPerPerson'];
                                                } 
                                                if($payCount == 0) { 
                                                     $statusShow = '<span class="col-4 text-warning">NA</span>';
                                                } 
                                            } ?>
                                            <p>Total Amount : <b>$<?php echo $chefAmountNoSplit; ?></b></p>
                                            <p>Per Guest Share : <b>$<?php echo $chefAmountPerPerson; ?></b></p>
                                            <ul class="list-unstyled mb-4 mt-3">
                                                <?php 
                                                while($splitTransRow = mysqli_fetch_array($splitSql)) {
                                                    $splitPaymentStatus = $splitTransRow['splitPaymentStatus'];
                                                    $payDate           = $splitTransRow['paymentDate'];
                                                    $splitAmount       = $splitTransRow['splitAmount'];
                                                     $splitID      = $splitTransRow['splitID'];
                                                     $splitGuestCount = $splitTransRow['splitGuestCount'];
                                                    if($splitPaymentStatus == 'Success') { 
                                                        $statusShow = '<span class="col-4 text-success"> Paid on '.$payDate.'</span>';
                                                    }
                                                    if($chefAmount > 0 && $splitPaymentStatus == 'Pending') { 
                                                        $statusShow = '<span class="col-4 text-danger"> Not Paid</span>';
                                                    }
                                                    if($chefAmount <= 0 && $splitPaymentStatus == 'Pending') { 
                                                        $statusShow = '<span class="col-4 text-warning"> NA</span>';
                                                    }
                                                     if($chefAmount == 0) { 
                                                     $statusShow = '<span class="col-4 text-warning"> NA</span>';
                                                } 
                                                ?>  
                                                <li class="d-flex align-items-center mb-3">
                                                    <span class="fw-bold col-8" style="min-width: 150px;">
                                                    <?php if($splitPaymentStatus != 'Success' && $customerUsername != $splitTransRow['splitEmail']) { ?>   
                                                        <a href="#" data-bs-toggle="modal" data-bs-target="#memberEditModal<?php echo $splitID; ?>"><i class="ti ti-edit me-2"></i></a> 
                                                    <?php } ?>
                                                    

                                                        <?php echo $splitTransRow['splitName']; ?> (No.of Guests <?php echo $splitGuestCount; ?>) <br>
                                                          <?php echo $splitTransRow['splitEmail']; ?><?php if($splitPaymentStatus == 'Success') { ?> <a class="txtSmall" target="_blank" href="<?php echo $domainName; ?>/invoice.php?brequid=<?php echo $reqUniqueID; ?>&type=booking&split=<?php echo $splitID; ?>" title="click to download your invoice"><i class="ti ti-printer me-1"></i></a>
                                                        <?php } ?>
                                                    </span>
                                                     
                                                   <span class="">$<?php echo number_format($splitGuestCount*$chefAmountPerPerson, 2); ?> </span>
                                                     <?php echo $statusShow; ?>
                                                </li>
                                                <div class="modal fade" id="memberEditModal<?php echo $splitID; ?>" tabindex="-1" aria-labelledby="memberEditModalLabel<?php echo $splitID; ?>" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Modify Member Details</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form name="memberEditForm" id="memberEditForm" method="POST" action="">
                                                                    <div class="mb-3">
                                                                        <label for="memberName1" class="form-label">Member Name</label>
                                                                        <input type="hidden"  name="splitID" id="splitID" value="<?php echo $splitTransRow['splitID']; ?>">
                                                                         <input type="hidden"  name="bookingID" id="bookingID" value="<?php echo $reqID; ?>">
                                                                          <input type="hidden"  name="bookingUniqueID" id="bookingUniqueID" value="<?php echo $reqUniqueID; ?>">
                                                                        <input type="text" class="form-control text-primary" id="splitName" name="splitName" style="height: var(--48px); border: var(--2px) solid var(--col-border); border-radius: var(--6px); transition: 0.5s ease;" autocomplete="off" placeholder="" value="<?php echo $splitTransRow['splitName']; ?>">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="memberEmail1" class="form-label">Email address</label>
                                                                        <input type="email" class="form-control text-primary" id="splitEmail" name="splitEmail" style="height: var(--48px); border: var(--2px) solid var(--col-border); border-radius: var(--6px); transition: 0.5s ease;" autocomplete="off" placeholder="" value=" <?php echo $splitTransRow['splitEmail']; ?>">
                                                                    </div>
                                                               
                                                                <div class="d-flex justify-content-center">
                                                                    <button type="button" class="btn btn-dark mx-3" data-bs-dismiss="modal" style="width: 154px;">Cancel</button>
                                                                    <button type="submit" id="splitSubmit" name="splitSubmit" class="btn btn-dark mx-3" style="width: 150px;">Update</button>
                                                                </div>
                                                                 </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                             
                                            </ul>
                                        </div>
                                    </div>
                                <?php } ?>
                                    
                                    <div class="col-lg-12" id="chatchef">
                                        <!-- Send Message -->
                                        <div class="chef-details bg-white">
                                            <h4>Contact Chef</h4>
                                            <small class="card-text">
                                                <?php
                                                 $loginhistorySql = $mysqli->query("SELECT * FROM history_login_chef WHERE loginhistoryChefID='$chefID' ORDER BY  loginhistoryID DESC");
                                                     $loginhistoryRow    = mysqli_fetch_array($loginhistorySql);
                                                     $loginhistoryAction = trim($loginhistoryRow['loginhistoryAction']); ?>
                                                     Current Status : <?php if($loginhistoryAction == 'Login') { ?><span class="badge text-bg-warning">Online</span><?php } ?>
                                                     <?php if($loginhistoryAction == 'Logout') { ?> <span class="badge text-bg-secondary">Offline</span><?php } ?>
                                            </small>
                                            
                                             <form id="directMessageForm" name="directMessageForm" action="<?php echo $pgl_bookingdetails; ?>/<?php echo $reqUniqueID; ?>" method="POST">
                                                <input  type="hidden" name="reqID" id="reqID" value="<?php echo $reqID;?>" />
                                                <input  type="hidden" name="reqUniqueID" id="reqUniqueID" value="<?php echo $reqUniqueID;?>" />
                                                <input  type="hidden" name="customerID" id="customerID" value="<?php echo $customerID;?>" />
                                                <input  type="hidden" name="chefID" id="chefID" value="<?php echo $chefID;?>" />
                                                <div class="row my-3">
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Send message to Chef:</label>
                                                        <textarea type="text" class="form-control" style="background: #f8f7fa;" rows="7" id="chatMessage" name="chatMessage"></textarea>
                                                    </div>
                                                </div>
                                                <div class="mt-2 d-flex justify-content-end">
                                                    <button type="reset" class="btn btn-primary text-dark mt-0 me-2">Reset</button>
                                                    <button type="submit" id="msgSubmit" name="msgSubmit" class="btn btn-primary text-dark mt-0">Send</button>
                                                </div>
                                            </form>
                                        </div>
                                        <!---->
                                    </div>
                                    
                                    <div class="col-lg-12" id="chathistoryDiv">
                                        <!-- Message History -->
                                        <div class="chef-details bg-white">
                                            <h4>Conversation History</h4>
                                            <small class="card-text">Past messages</small> 
                                            
                                            <ul class="timeline pt-5">

                                            <?php 
                                            $chatSql  = $mysqli->query("SELECT * FROM booking_chat WHERE chatReqID='$reqID' AND chatReqUniqueID='$reqUniqueID' AND chatChefID='$chefID' AND chatCustomerID='$customerID' AND chatFlag=1 ORDER BY chatCreatedDate ASC");
                                            $chatCount = mysqli_num_rows($chatSql);
                                            if($chatCount > 0) {
                                                while($chatRow   = mysqli_fetch_array($chatSql)) {
                                                $chatAddedBy     = $chatRow['chatAddedBy'];
                                                 $chatMessage     = htmlspecialchars_decode($chatRow['chatMessage']);
                                                $chatCreatedDate = $chatRow['chatCreatedDate'];
                                                $chatCreatedDate = date_create($chatCreatedDate); 
                                                $chatCreatedDate = date_format($chatCreatedDate, 'd-M-Y h:i A');

                                                if($chatAddedBy == 'Chef') { $chatColor = 'primary'; $nameShow = $chefLastName; }
                                                if($chatAddedBy == 'Customer') { $chatColor = 'success'; $nameShow = $customerFirstName.' '.$customerLastName; }
                                                ?>
                                                <li class="timeline-item pb-4 timeline-item-<?php echo $chatColor; ?> border-left-dashed">
                                                        <span class="timeline-indicator-advanced timeline-indicator-primary">
                                                            <i class="ti ti-send rounded-circle scaleX-n1-rtl"></i>
                                                        </span>
                                                        <div class="timeline-event">
                                                            <div class="timeline-header border-bottom mb-3">
                                                                <p class="mb-0">by <?php echo $chatAddedBy; ?> <?php echo ' - '.$nameShow; ?></p>
                                                                <small class="text-muted txtSmall">posted on <?php echo $chatCreatedDate;?></small>
                                                            </div>
                                                            <!-- <div class="d-flex justify-content-between flex-wrap mb-2"> -->
                                                                <?php echo $chatMessage;?>
                                                            <!-- </div> -->
                                                        </div>
                                                    </li>
                                                <?php } } ?>
                                                <?php if($chatCount == 0) { ?>
                                                    <li class="timeline-item pb-4 timeline-item-primary border-left-dashed">
                                                        <span class="timeline-indicator-advanced timeline-indicator-primary">
                                                            <i class="ti ti-send rounded-circle scaleX-n1-rtl"></i>
                                                        </span>
                                                        <div class="timeline-event">
                                                            <div class="timeline-header border-bottom mb-3">
                                                                <h6 class="mb-0">No Past messages</h6>
                                                            </div>
                                                            <div class="d-flex justify-content-between flex-wrap mb-2">
                                                                <p></p>
                                                            </div>
                                                        </div>
                                                    </li>
                                                <?php } ?>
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
    <!---->
    
    <script>
      tinymce.init({
        selector: 'textarea#chatMessage',
        menubar: 'edit view format',
        plugins: 'lists',
        toolbar: 'undo redo | blocks | ' + 'bold italic | alignleft aligncenter ' + 'alignright alignjustify | bullist numlist outdent indent | ' + 'removeformat'
      });
    </script>

    <script type="text/javascript">
        $(document).ready(function () {
            setInterval(function () {
               $('#chathistoryDiv').load(location.href + ' #chathistoryDiv');
            }, 10000);
        });
    </script>
    
    <!-- slim - start -->
    <script src="<?php echo $domainName; ?>/js/slim.kickstart.min.js"></script>
    <script>
      // load this code when the document has loaded
      document.addEventListener('DOMContentLoaded', function() {

          // get a reference to the remove button
          var button = document.querySelector('#remove-button');

          // listen to clicks on the remove button
          button.addEventListener('click', function() {

              // get the element with id 'my-cropper'
              var element = document.querySelector('#my-cropper');

              // find the cropper attached to the element
              var cropper = Slim.find(element);

              // call the remove method on the cropper
              cropper.remove();

          });
      });
    </script>
    <!-- slim - end -->

</body>
</html>