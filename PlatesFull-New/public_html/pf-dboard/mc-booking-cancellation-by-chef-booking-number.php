<?php

$subject = 'Booking Cancellation by Chef - '.$reqUniqueID;
define('BOOKING_NUMBER', $reqUniqueID);
define('FNAME', $customerFullName);
define('CHEF_NAME', $chefFirstName);
define('CANCELLATION_REASON', $reqOtherDetails);
define('MCMAILID', $chefUsername);
define('SUBJECT', $subject);

require_once('../mailchimp/vendor/autoload.php');

    function run() {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "booking-cancellation-by-chef-booking-number-1",
                            "template_content" => [
                                ["name" => "FNAME", "content" => FNAME],
                                ["name" => "Booking_Number", "content" => BOOKING_NUMBER],
                                ["name" => "Chef_Name", "content" => CHEF_NAME],
                                ["name" => "Cancellation_Reason", "content" => CANCELLATION_REASON],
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
                                            ["name" => "Chef_Name", "content" => CHEF_NAME],
                                            ["name" => "Cancellation_Reason", "content" => CANCELLATION_REASON]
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
