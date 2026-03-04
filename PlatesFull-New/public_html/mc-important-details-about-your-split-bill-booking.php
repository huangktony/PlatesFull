<?php

// define('FNAME3', $customerFullName);
// define('MCMAILID3', $customerUsername);
// include('include-config.php'); 
// $customerFullName = 'Sai';
// $customerUsername = 'sainarmatha26@gmail.com';

require_once('mailchimp/vendor/autoload.php');

    function runsplit($customerFullName,$customerUsername,$reqUniqueID) {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "important-details-about-your-split-bill-booking",
                            "template_content" => [
                                ["name" => "FNAME", "content" => $customerFullName],
                                 ["name" => "Booking Number", "content" => $reqUniqueID],
                            ],
                            "message" => [
                                "subject" => "Important Details About Your Split Bill Booking",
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
                                                "content" => "Important Details About Your Split Bill Booking"
                                            ],
                                            [
                                                "name" => "FNAME",
                                                "content" => $customerFullName
                                            ],
                                            [
                                                "name" => "Booking Number",
                                                "content" => $reqUniqueID
                                            ]
                                        ]
                                    ]
                                ],
                            ],
                        ]);
         //  echo "<pre>"; print_r($response); 
        }
        catch (Error $e) {
           // echo 'Error: ', $e->getMessage(), "\n"; 
        }
    }

    runsplit($customerFullName,$customerUsername,$reqUniqueID);
?>
