<?php	
    function  runChef($chefUsername,$chefFullName,$orderUniqueID,$customerFullName,$reqEventTimeShow,$reqEventAddress,$customerPhone) {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');  // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "event-reminder-chef-booking-number",
                            "template_content" => [
                                ["name" => "FNAME", "content" => $chefFullName],
                                ["name" => "Booking_Number", "content" => $orderUniqueID],
                                 ["name" => "Event_Date", "content" => $reqEventTimeShow],
                                ["name" => "Customer_Name", "content" => $customerFullName],
                                ["name" => "Event_Address", "content" => $reqEventAddress],
                                ["name" => "Cell_Number", "content" => $customerPhone],
                            ],
                            "message" => [
                                "subject" => "Reminder for your booking - ".$orderUniqueID,
                                "from_email" => MCFROMID,
                                "to" => [
                                    [
                                        "email" => $chefUsername,
                                        "type" => "to"
                                    ]
                                ],
                                "merge_vars" => [
                                    [
                                        "rcpt" => $chefUsername,
                                        "vars" => [
                                            [
                                                "name" => "subject",
                                                "content" => "Reminder for your booking - ".$orderUniqueID
                                            ],
                                            ["name" => "FNAME", "content" => $chefFullName],
                                            ["name" => "Booking_Number", "content" => $orderUniqueID],
                                            ["name" => "Customer_Name", "content" => $customerFullName],
                                             ["name" => "Event_Date", "content" => $reqEventTimeShow],
                                            ["name" => "Event_Address", "content" => $reqEventAddress],
                                            ["name" => "Cell_Number", "content" => $customerPhone]
                                        ]
                                    ]
                                ],
                            ],
                        ]);
           //echo "<pre>"; print_r($response); 
            return $response[0]->status;
        }
        catch (Error $e) {
           // echo 'Error: ', $e->getMessage(), "\n"; 
             return 'Failed';
        }
    }



    function runCustomer($customerUsername,$customerFullName,$orderUniqueID,$reqEventTimeShow,$reqEventAddress,$chefPhone) {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "event-reminder-customer-booking-number",
                            "template_content" => [
                                ["name" => "FNAME", "content" => $customerFullName],
                                ["name" => "Booking_Number", "content" => $orderUniqueID],
                                ["name" => "Event_Date", "content" => $reqEventTimeShow],
                                ["name" => "Event_Address", "content" => $reqEventAddress],
                                ["name" => "Chef_CellNumber", "content" => $chefPhone],
                            ],
                            "message" => [
                                "subject" => "Reminder for your booking - ".$orderUniqueID,
                                "from_email" => MCFROMID,
                                "to" => [
                                    [
                                        "email" => $customerUsername,
                                        "type" => "to"
                                    ]
                                ],
                                "merge_vars" => [
                                    [
                                        "rcpt" => $customerUsername,
                                        "vars" => [
                                            [
                                                "name" => "subject",
                                                "content" => "Reminder for your booking - ".$orderUniqueID
                                            ],
                                            ["name" => "FNAME", "content" => $customerFullName],
                                            ["name" => "Booking_Number", "content" => $orderUniqueID],
                                            ["name" => "Event_Date", "content" => $reqEventTimeShow],
                                            ["name" => "Event_Address", "content" => $reqEventAddress],
                                            ["name" => "Chef_CellNumber", "content" => $chefPhone]
                                        ]
                                    ]
                                ],
                            ],
                        ]);
           //echo "<pre>"; print_r($response); 
           return $response[0]->status;
        }
        catch (Error $e) {
           // echo 'Error: ', $e->getMessage(), "\n"; 
             return 'Failed';
        }
    }



?>