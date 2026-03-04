<?php

 $bookingSql   = $mysqli->query("SELECT * FROM booking_request WHERE reqFlag=1 AND reqUniqueID LIKE '$lastBookingUID'");
 $bookingRow = mysqli_fetch_array($bookingSql);
            $reqID                  = $bookingRow['reqID']; 
            $reqUniqueID            = $bookingRow['reqUniqueID'];
            $customerID             = $bookingRow['customerID'];
            $customerSql            = $mysqli->query("SELECT * FROM ppl_customer WHERE customerID='$customerID'");
            $customerRow            = mysqli_fetch_array($customerSql);
            $customerUsername       = $customerRow['customerUsername'];
            $customerFirstName      = $customerRow['customerFirstName'];
            $customerLastName       = $customerRow['customerLastName'];
            $customerPhone          = $customerRow['customerPhone'];

           $customerAddressline1 = trim($customerRow['customerAddressline1']);
           $customerAddressline2 = trim($customerRow['customerAddressline2']);
           $customerCityName     = trim($customerRow['customerCityName']);
           $customerState        = trim($customerRow['customerState']);
           $stateNameVal = '';
           if($customerState > 0) {
               $stateSql     = $mysqli->query("SELECT * FROM sm_state WHERE stateID=$customerState");
               $stateRow     = mysqli_fetch_array($stateSql);
               $stateNameVal = $stateRow['stateName'];
            }

           $customerCountry = $customerRow['customerCountry'];
           $countrySql    = $mysqli->query("SELECT * FROM sm_country WHERE countryID='$customerCountry' AND countryFlag=1");
           $countryRow    = mysqli_fetch_array($countrySql); 
           $countryName   = $countryRow['countryName'];

           $customerCity    = $customerRow['customerCity'];
           $pincodeSql1      = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$customerCity'");
           $pincodeRow1      = mysqli_fetch_array($pincodeSql1); 
           $customerpincodeName1 = $pincodeRow1['postalcodeName'];

           $fullAddress = '';
           $fullAddress .= $customerAddressline1.'<br>';
          if($customerAddressline2 != '') { $fullAddress .= $customerAddressline2.'<br>'; }
           $fullAddress .= $customerCityName.'<br>';
           $fullAddress .= $stateNameVal.'<br>';
           $fullAddress .= $countryName.'<br>';
           $fullAddress .= $customerpincodeName1;


            $chefID                 = $bookingRow['chefID'];
            $chefSql                = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
            $chefRow                = mysqli_fetch_array($chefSql);
            $chefUniqueID           = $chefRow['chefUniqueID'];
            $chefUsername           = $chefRow['chefUsername'];
            $chefFirstName          = $chefRow['chefFirstName'];
            $chefLastName           = $chefRow['chefLastName'];
            $chefGender             = $chefRow['chefGender'];
            $chefEmail              = $chefRow['chefEmail'];
            $chefPhone              = $chefRow['chefPhone'];

            $reqEventExperience  = $bookingRow['reqEventExperience'];
            $reqEventType        = $bookingRow['reqEventType'];
            $reqEventMenuID      = $bookingRow['reqEventMenuID'];
            $reqEventMenuDetails = $bookingRow['reqEventMenuDetails']; 
            $reqEventLocation    = $bookingRow['reqEventLocation'];
            $pincodeSql          = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$reqEventLocation' AND postalcodeFlag=1");
            $pincodeRow          = mysqli_fetch_array($pincodeSql); 
            $pincodeName         = $pincodeRow['postalcodeName'];
            $postalcodeArea      = $pincodeRow['postalcodeArea'];

            $reqEventLocation    = $bookingRow['reqEventLocation'];
            $pincodeSql          = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$reqEventLocation'");
            $pincodeRow          = mysqli_fetch_array($pincodeSql); 
            $pincodeName         = $pincodeRow['postalcodeName'];
            $postalcodeArea      = $pincodeRow['postalcodeArea'];

           $reqEventAddressline1 = trim($bookingRow['reqEventAddressline1']);
           $reqEventAddressline2 = trim($bookingRow['reqEventAddressline2']);
           $reqEventCityName     = trim($bookingRow['reqEventCityName']);
           $reqEventCityID     = trim($bookingRow['reqEventCityID']);
           $reqEventState        = trim($bookingRow['reqEventState']);
           $eventstateSql        = $mysqli->query("SELECT * FROM sm_state WHERE stateID=$reqEventState");
           $eventstateRow        = mysqli_fetch_array($eventstateSql);
           $eventstateNameVal    = $eventstateRow['stateName'];
           $reqEventAddress = '';
           $reqEventAddress .= $reqEventAddressline1.'<br>';
           $reqEventAddress .= $reqEventAddressline2.'<br>';
           $reqEventAddress .= $reqEventCityName.' - '.$pincodeName.'<br>';
           $reqEventAddress .= $eventstateNameVal;

            
            $reqEventDates          = $bookingRow['reqEventDates'];
            $reqEventTime           = $bookingRow['reqEventTime'];

            $reqEventDates       = $bookingRow['reqEventDates'];

            $reqEventTimeShow = '';

            if($reqEventType != 'Individual Menu') { 
            $reqEventTime           = $bookingRow['reqEventTime'];
            $preferredtimeofworkSql = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$reqEventTime'");
            $preferredtimeofworkRow = mysqli_fetch_array($preferredtimeofworkSql); 
            // $reqEventTimeShow       = $preferredtimeofworkRow['preferredtimeofworkName']; 
             $reqEventTimeShow       = substr($preferredtimeofworkRow['preferredtimeofworkName'], 0, 4);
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
                        // $reqEventTimeShowArr[]       = $preferredtimeofworkRow['preferredtimeofworkName'];
                    } 
                  
                  
                     $slotDateValDay  = strtotime($reqEventTimeK);
                    $slotDateValDay  = date('l', $slotDateValDay);
                    $reqEventTimeShow .= $slotDateValDay.' ('.$reqEventTimeK.') : '.implode(', ',$reqEventTimeShowArr).'<br>'; 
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
        $eventDateMail = '';
        $reqEventDatesArr = explode(",",$reqEventDates); 
        foreach($reqEventDatesArr as $reqEventDatesArrVal) { 
        	$eventDateMail .= $reqEventDatesArrVal.'<br>'; 
        }

        $costDurationMailShow = '<p> Duration & Estimates </p>';


      // if($reqEventType == '3 Course Meal' || $reqEventType == 'Individual Menu') { 
         
      //       if($reqEventType == 'Individual Menu') { 
      //           $hrsMailShow =  $reqEventDurationFrom.' to '.$reqEventDurationTo.' hours'; 
      //       } 
      //       if($reqEventType == '3 Course Meal')  { 
      //            $hrsMailShow =  '-'; 
      //       }

      //     if($reqEventType == '3 Course Meal') { $costEstimateMail = '$'.$reqEventEstFrom.' to $'.$reqEventEstTo; }
      //        $costDurationMailShow .= '<p>Cost Estimate : $'.$reqEventEstFrom.' to $'.$reqEventEstTo.'</p>';
      //        $costDurationMailShow .= '<p>Duration Estimate : '.$hrsMailShow.'</p>';
      //     }

        if($reqEventType == 'Cooking Class')  { 
            $hrsMailShow          =  $reqEventDurationFrom.' to '.$reqEventDurationTo.' hours'; 
            $costEstimateMail     = '$'.$reqEventEstFrom.' to $'.$reqEventEstTo;
            $costDurationMailShow .= '<p>Cost Estimate : $'.$reqEventEstFrom.' to $'.$reqEventEstTo.'</p>';
            $costDurationMailShow .= '<p>Duration Estimate : '.$hrsMailShow.'</p>';
        }

       if($reqEventType == 'Party Menu') {
            $hrsMailShow          =  $reqEventActualDuration.' Mins'; 
            $costEstimateMail     = '$'.$reqEventEstActual;
            $costDurationMailShow .= '<p>Cost Estimate : $'.$reqEventEstActual.'</p>';
            $costDurationMailShow .= '<p>Duration Estimate : '.$reqEventActualDuration.' Mins</p>';
       }
       if($reqEventType == 'Individual Menu') {
              $hrsMailShow          =  $reqEventDurationFrom.' to '.$reqEventDurationTo.' hours'; 
              $costEstimateMail     = '$'.$reqEventEstActual;
              $costDurationMailShow .= '<p>Cost Estimate : $'.$reqEventEstFrom.' to $'.$reqEventEstTo.'</p>';
              $costDurationMailShow .= '<p>Duration Estimate : '.$hrsMailShow.'</p>';
       }


      if($reqEventType != 'Cooking Class' && $reqEventType != 'Individual Menu' && $reqEventType != 'Party Menu') { 
        if($reqEventHours > 6) { $hrsMailShow = '6+ hours'; } 
        else if($reqEventHours <= 6) { $hrsMailShow = $reqEventHours.' hour(s)'; }

         $costEstimateMail = '$'.$reqEventEstActual;
         $costDurationMailShow .= '<p>Cost Estimate : $'.$reqEventEstActual.'</p>';
         $costDurationMailShow .= '<p>Duration Estimate : '.$hrsMailShow.'</p>';
      }

      $customerFullName = $customerFirstName.' '.$customerLastName;
      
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
                    


                $experiences = [];
                
                                
                                
                                
                                                 $expIds = array_filter(
                                                        explode(',', $bookingRow['exp_id_requested']),
                                                        'is_numeric'
                                                    );
                                                    
                                                    if (empty($expIds)) {
                                                            $experiences = [];
                                                        }
                                

                $placeholders = implode(',', array_fill(0, count($expIds), '?'));

                $sql = "
                                SELECT 
                                    EC.exp_Name AS category,
                                    EP.exppartner_Name AS name,
                                    EP.exppartner_website AS website,
                                    EP.exppartner_instagram AS instagram
                                FROM sm_experience_partners EP
                                INNER JOIN sm_experience_category EC 
                                    ON EC.exp_id = EP.exp_id
                                WHERE 
                                    EP.exp_id IN ($placeholders)
                                    AND EP.citySupported = ?
                                    AND EP.exppartner_status = 1
                                    AND EP.exppartner_flag = 1
                                LIMIT 5
                            ";
                            
                            $stmt = $mysqli->prepare($sql);
                            
                            $types = str_repeat('i', count($expIds)) . 'i';
                            $params = array_merge($expIds, [$reqEventCityID]);
                            
                            $stmt->bind_param($types, ...$params);

                  
                            

                       
                   $stmt->execute();
                        $result = $stmt->get_result();
                        
                        $experiences = [];
                        
                        while ($row = $result->fetch_assoc()) {
                            $experiences[] = [
                                'CATEGORY'  => $row['category'],
                                'NAME'      => $row['name'],
                                'WEBSITE'   => $row['website'],
                                'INSTAGRAM' => $row['instagram']
                            ];
                        }
                        
                        $stmt->close();



                       $rowsHtml = '<table width="100%" border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;">
                                    <tr style="background:#f2f2f2;">
                                    <th>Category</th>
                                    <th>Partner Name</th>
                                    <th>Website</th>
                                    <th>Instagram</th>
                                    </tr>';
                                    
                                    foreach ($experiences as $exp) {
                                        $category  = htmlspecialchars($exp['CATEGORY'] ?? '');
                                        $name      = htmlspecialchars($exp['NAME'] ?? '');
                                        $website   = $exp['WEBSITE'] ?? '';
                                        $instagram = $exp['INSTAGRAM'] ?? '';
                                    
                                        $website = !empty($website) ? '<a href="' . ((strpos($website, 'http')===0)?$website:'https://'.$website) . '" target="_blank">Visit</a>' : '&nbsp;';
                                        $instagram = !empty($instagram) ? '<a href="' . $instagram . '" target="_blank">Instagram</a>' : '&nbsp;';
                                    
                                        $rowsHtml .= "<tr>
                                            <td>$category</td>
                                            <td>$name</td>
                                            <td>$website</td>
                                            <td>$instagram</td>
                                        </tr>";
                                    }
                                    
                                    $rowsHtml .= '</table>';


                                  
                    }         
                            
$emailBody = "<html>
    <head>
        <style>
            body { font-family: Arial, Helvetica, sans-serif;}
            .formbor { border: 3px solid #f1f1f1; font-family: Arial; }
            .container { padding: 20px 20px; }
            table {
                border-collapse: collapse;
                border-spacing: 0;
                width: 100%;
                border: 1px solid #001D4C;
                padding: 20px 20px 20px 20px;
            } 
            th, td { text-align: center; padding: 16px; }
            tr:nth-child(even) { background-color: #f2f2f2; }
        </style>
    </head>
    <body>
        <div class='formbor'>
            <div class='container' style='background-color:#f1f1f1;'>
                <h2 align='center'> Platesfull <br> Connecting chefs & home cooks to consumers </h2>
            </div>
            <p>Hi,</p>
            <p> New Booking for Chef $chefFirstName</p>
            <p>Below are the booking details for booking ID $lastBookingUID.</p>
            <p>Customer Details</p>
            <p>Full Name : $customerFirstName $customerLastName</p>
            <p>Location : $pincodeName</p>
            <p>Event Details</p>
            <p>Event Type : $reqEventType</p>
            <p>Event Date : $eventDateMail</p>
            <p>Event Time : $reqEventTime</p>
            <p>Total Guests : $reqEventGuest</p>
            $costDurationMailShow 
        </div>
    </body>
</html>";


$from       = "Platesfull <webmaster@platesfull.com>";
$to         = $chefUsername;
$subject    = "New Booking (#$lastBookingUID) - Platesfull";
$headers    = "MIME-Version: 1.0" . "\r\n";
$headers    .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers    .= 'From: Platesfull <webmaster@platesfull.com>' . "\r\n";
$headers    .= 'Cc: info@platesfull.com' . "\r\n";
// mail($to, $subject, $emailBody, $headers);




?>