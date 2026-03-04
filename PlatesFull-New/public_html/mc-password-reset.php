<?php

define('FNAME', $customerFirstName);
define('RESET_PASSWORD_LINK', $resetLink);
define('MCMAILID', $customerUsername);

require_once('mailchimp/vendor/autoload.php');

    function run() {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "password-reset",
                            "template_content" => [
                                ["name" => "FNAME", "content" => FNAME],
                                ["name" => "Reset_Password_Link", "content" => RESET_PASSWORD_LINK],
                            ],
                            "message" => [
                                "subject" => "Password Reset",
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
                                                "content" => "Password Reset"
                                            ],
                                            [
                                                "name" => "FNAME",
                                                "content" => FNAME
                                            ],
                                            [
                                                "name" => "Reset_Password_Link",
                                                "content" => RESET_PASSWORD_LINK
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
