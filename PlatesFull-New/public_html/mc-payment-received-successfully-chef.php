<?php

// define('FNAME1', $chefFirstName);
// define('BOOKING_NUMBER1', $orderUniqueID);
// define('MCMAILID1', $chefUsername);

// require_once('mailchimp/vendor/autoload.php');


    function runchef($chefFirstName,$orderUniqueID,$chefUsername,$customerPhone,$customerFullName) {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "payment-received-successfully-chef",
                            "template_content" => [
                                ["name" => "FNAME", "content" => $chefFirstName],
                                ["name" => "Booking_Number", "content" => $orderUniqueID],
                            ],
                            "message" => [
                                "subject" => "Payment received successfully - Chef",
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
                                                "content" => "Payment received successfully - Chef"
                                            ],
                                            [
                                                "name" => "FNAME",
                                                "content" => $chefFirstName
                                            ],
                                            ["name" => "Booking_Number", "content" => $orderUniqueID],
                                             ["name" => "Cell_Number", "content" => $customerPhone],
                                             ["name" => "Customer_Name", "content" => $customerFullName],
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

    // run1();
?>
