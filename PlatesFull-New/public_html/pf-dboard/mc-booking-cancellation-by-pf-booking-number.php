<?php

$subject2 = 'Booking Cancellation by Chef - '.$reqUniqueID;
define('BOOKING_NUMBER2', $reqUniqueID);
define('FNAME2', $customerFullName);
define('CHEF_NAME2', $chefFirstName);
define('CANCELLATION_REASON2', $reqOtherDetails);
define('MCMAILID2', $infoPFMailID);
define('SUBJECT2', $subject);

require_once('../mailchimp/vendor/autoload.php');

    function run2() {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "booking-cancellation-by-chef-booking-number-1",
                            "template_content" => [
                                ["name" => "FNAME", "content" => FNAME2],
                                ["name" => "Booking_Number", "content" => BOOKING_NUMBER2],
                                ["name" => "Chef_Name", "content" => CHEF_NAME2],
                                ["name" => "Cancellation_Reason", "content" => CANCELLATION_REASON2],
                            ],
                            "message" => [
                                "subject" => SUBJECT2,
                                "from_email" => MCFROMID,
                                "to" => [
                                    [
                                        "email" => MCMAILID2,
                                        "type" => "to"
                                    ]
                                ],
                                "merge_vars" => [
                                    [
                                        "rcpt" => MCMAILID2,
                                        "vars" => [
                                            [
                                                "name" => "subject",
                                                "content" => SUBJECT2,
                                            ],
                                            ["name" => "FNAME", "content" => FNAME2],
                                            ["name" => "Booking_Number", "content" => BOOKING_NUMBER2],
                                            ["name" => "Chef_Name", "content" => CHEF_NAME2],
                                            ["name" => "Cancellation_Reason", "content" => CANCELLATION_REASON2]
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

    run2();
?>
