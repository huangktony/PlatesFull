<?php

define('FNAME', $chefFullName);
define('MCMAILID1', $infoPFMailID);

require_once('mailchimp/vendor/autoload.php');

    function run1() {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "thanks-for-signing-up",
                            "template_content" => [
                                ["name" => "FNAME", "content" => FNAME],
                            ],
                            "message" => [
                                "subject" => "Thanks for Signing Up",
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
                                                "content" => "Thanks for Signing Up"
                                            ],
                                            [
                                                "name" => "FNAME",
                                                "content" => FNAME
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

    run1();
?>
