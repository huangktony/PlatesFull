<?php

$subject2 = 'Booking Cancellation to Chef'.' '.$reqUniqueID;
define('BOOKING_NUMBER2', $reqUniqueID.' ');
define('FNAME2', $chefFirstName);
define('CUSTOMER_NAME2', $customerFullName);
define('MCMAILID2', $infoPFMailID);
define('SUBJECT2', $subject1);


require_once('mailchimp/vendor/autoload.php');

    function run2() {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "booking-cancellation-to-chef-booking-number-1",
                            "template_content" => [
                                ["name" => "FNAME", "content" => FNAME2],
                                ["name" => "Booking_Number", "content" => BOOKING_NUMBER2],
                                ["name" => "Customer_Name", "content" => CUSTOMER_NAME2],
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
                                            ["name" => "Customer_Name", "content" => CUSTOMER_NAME2]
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
