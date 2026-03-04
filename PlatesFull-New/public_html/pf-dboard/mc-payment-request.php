<?php

define('FNAME', $customerFullName);
define('BOOKING_NUMBER', $reqUniqueID);
define('PAYMENT_LINK', $payment_link);
define('MCMAILID', $customerUsername);

require_once('../mailchimp/vendor/autoload.php');

    function run() {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "payment-request",
                            "template_content" => [
                                ["name" => "FNAME", "content" => FNAME],
                                ["name" => "Booking_Number", "content" => BOOKING_NUMBER],
                                ["name" => "Payment_link", "content" => PAYMENT_LINK],
                            ],
                            "message" => [
                                "subject" => "Payment Request",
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
                                                "content" => "Payment Request"
                                            ],
                                            [
                                                "name" => "FNAME",
                                                "content" => FNAME
                                            ],
                                            ["name" => "Booking_Number", "content" => BOOKING_NUMBER],
                                            ["name" => "Payment_link", "content" => PAYMENT_LINK]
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
