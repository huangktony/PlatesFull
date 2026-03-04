<?php

$subject = "Update to your booking - ".$reqUniqueID;
define('BOOKING_NUMBER', $reqUniqueID);
define('FNAME', $customerFullName);
define('APPROVAL_STATUS', $reqChefStatus);
define('APPROVAL_MESSAGE', $reqOtherDetails);
define('MCMAILID', $customerUsername);
define('SUBJECT', $subject);

define('MCMAILID1', $infoPFMailID);

require_once('../mailchimp/vendor/autoload.php');

    function run() {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "update-to-your-booking-booking-number-1",
                            "template_content" => [
                                ["name" => "Booking_Number", "content" => BOOKING_NUMBER],
                                ["name" => "FNAME", "content" => FNAME],
                                ["name" => "approval_status", "content" => APPROVAL_STATUS],
                                ["name" => "approval_message", "content" => APPROVAL_MESSAGE],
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
                                            ["name" => "Booking_Number", "content" => BOOKING_NUMBER],
                                            ["name" => "FNAME", "content" => FNAME],
                                            ["name" => "approval_status", "content" => APPROVAL_STATUS],
                                            ["name" => "approval_message", "content" => APPROVAL_MESSAGE]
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

    function run1() {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "update-to-your-booking-booking-number-1",
                            "template_content" => [
                                ["name" => "Booking_Number", "content" => BOOKING_NUMBER],
                                ["name" => "FNAME", "content" => FNAME],
                                ["name" => "approval_status", "content" => APPROVAL_STATUS],
                                ["name" => "approval_message", "content" => APPROVAL_MESSAGE],
                            ],
                            "message" => [
                                "subject" => SUBJECT,
                                "from_email" => MCFROMID,
                                "to" => [
                                    [
                                        "email" => MCMAILID1,
                                        "type" => "to"
                                    ]
                                ],
                                "merge_vars" => [
                                    [
                                        "rcpt" => MCMAILID1,
                                        "vars" => [
                                            [
                                                "name" => "subject",
                                                "content" => SUBJECT,
                                            ],
                                            ["name" => "Booking_Number", "content" => BOOKING_NUMBER],
                                            ["name" => "FNAME", "content" => FNAME],
                                            ["name" => "approval_status", "content" => APPROVAL_STATUS],
                                            ["name" => "approval_message", "content" => APPROVAL_MESSAGE]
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

    run1();

?>
