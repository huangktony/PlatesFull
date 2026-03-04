<?php

$subject1 = 'Booking Cancellation to Chef'.' '.$reqUniqueID;
define('BOOKING_NUMBER1', $reqUniqueID.' ');
define('FNAME1', $chefFirstName);
define('CUSTOMER_NAME1', $customerFullName);
define('MCMAILID1', $chefUsername);
define('SUBJECT1', $subject1);


require_once('mailchimp/vendor/autoload.php');

    function run1() {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "booking-cancellation-to-chef-booking-number-1",
                            "template_content" => [
                                ["name" => "FNAME", "content" => FNAME1],
                                ["name" => "Booking_Number", "content" => BOOKING_NUMBER1],
                                ["name" => "Customer_Name", "content" => CUSTOMER_NAME1],
                            ],
                            "message" => [
                                "subject" => SUBJECT1,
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
                                                "content" => SUBJECT1,
                                            ],
                                            ["name" => "FNAME", "content" => FNAME1],
                                            ["name" => "Booking_Number", "content" => BOOKING_NUMBER1],
                                            ["name" => "Customer_Name", "content" => CUSTOMER_NAME1]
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
