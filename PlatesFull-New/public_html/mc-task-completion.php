<?php

$orderIDShow = $orderUniqueID;
define('FNAME', $customerFullName);
define('BOOKING_NUMBER', $orderIDShow);
define('FEEDBACK_LINK', $feedback_Link);
define('MCMAILID', $customerUsername);

require_once('../mailchimp/vendor/autoload.php');

    function run() {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "task-completion",
                            "template_content" => [
                                ["name" => "FNAME", "content" => FNAME],
                                ["name" => "Booking_Number", "content" => BOOKING_NUMBER],
                                ["name" => "Feedback_Link", "content" => FEEDBACK_LINK],
                            ],
                            "message" => [
                                "subject" => "Task Completion",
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
                                                "content" => "Task Completion"
                                            ],
                                            [
                                                "name" => "FNAME",
                                                "content" => FNAME
                                            ],
                                            ["name" => "Booking_Number", "content" => BOOKING_NUMBER],
                                            ["name" => "Feedback_Link", "content" => FEEDBACK_LINK]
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
