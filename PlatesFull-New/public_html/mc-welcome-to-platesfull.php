<?php

define('FNAME', $customerFirstName);
define('VERIFY_EMAIL', $verifyLink);
define('MCMAILID', $customerUsername);

require_once('mailchimp/vendor/autoload.php');

    function run() {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "welcome-to-platesfull",
                            "template_content" => [
                                ["name" => "FNAME", "content" => FNAME],
                                ["name" => "VERIFY_EMAIL", "content" => VERIFY_EMAIL],
                            ],
                            "message" => [
                                "subject" => "Welcome to Platesfull",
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
                                                "content" => "Welcome to Platesfull"
                                            ],
                                            [
                                                "name" => "FNAME",
                                                "content" => FNAME
                                            ],
                                            [
                                                "name" => "VERIFY_EMAIL",
                                                "content" => VERIFY_EMAIL
                                            ]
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
