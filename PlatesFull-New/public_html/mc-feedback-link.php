<?php   
    function  runfeedback($customerFullName,$orderUniqueID,$feedback_Link,$customerUsername) {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');  // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "review-requested",
                            "template_content" => [
                               ["name" => "FNAME", "content" => $customerFullName],
                                ["name" => "Booking_Number", "content" => $orderUniqueID],
                                ["name" => "Feedback_Link", "content" => $feedback_Link],
                            ],
                            "message" => [
                                "subject" => "Review Requested",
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
                                                "content" => "Review Requested"
                                            ],
                                        [
                                                "name" => "FNAME",
                                                "content" => $customerFullName
                                            ],
                                            ["name" => "Booking_Number", "content" => $orderUniqueID],
                                            ["name" => "Feedback_Link", "content" => $feedback_Link]
                                        ]
                                    ]
                                ],
                            ],
                        ]);
           echo "<pre>"; print_r($response); 
           return $response[0]->status;
        }
        catch (Error $e) {
            echo 'Error: ', $e->getMessage(), "\n"; 
           return $e->getMessage();
        }
    }
 
?>