<?php

define('BOOKING_NUMBER', $chatReqUniqueID);
define('FNAME', $customerFullName);
define('MESSAGE', $chatMessage);
define('MCMAILID', $customerUsername);
define('SUBJECT', 'Message from Platesfull');

require_once('../mailchimp/vendor/autoload.php');

    function run() {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "message-from-platesfull",
                            "template_content" => [
                                ["name" => "FNAME", "content" => FNAME],
                                ["name" => "Booking_Number", "content" => BOOKING_NUMBER],
                                   ["name" => "Message", "content" => MESSAGE],
                            ],
                            "message" => [
                                "subject" => SUBJECT,
                                "from_email" => MCFROMID,
                                "to" => [
                                    [
                                        "email" => MCMAILID,
                                        "type" => "to"
                                    ]
                                ],
                                "merge_vars" => [
                                    [
                                        "rcpt" => MCMAILID,
                                        "vars" => [
                                            [
                                                "name" => "subject",
                                                "content" => SUBJECT,
                                            ],
                                            ["name" => "FNAME", "content" => FNAME],
                                            ["name" => "Booking_Number", "content" => BOOKING_NUMBER],
                                             ["name" => "Message", "content" => MESSAGE]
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

    run();
?>
