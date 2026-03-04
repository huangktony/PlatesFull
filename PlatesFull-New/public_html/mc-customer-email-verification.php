<?php
// include('include-config.php');

$mailTo = 'nammahost@gmail.com';
// $verifyEmailLink = '<a href="https://platesfull.com/verify-email/1/mixy4" target="_blank">VERIFY EMAIL</a>';

define('FNAME', 'Lynda');
define('MCMAILID', $mailTo);
// define('VERIFYEMAIL', $verifyEmailLink);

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
                                ["name" => "VERIFY_EMAIL", "content" => '<a href="https://platesfull.com/verify-email/1/mixy4" target="_blank">VERIFY EMAIL</a>'],
                            ],
                            "message" => [
                                "subject" => "Thanks for Signing Up",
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
                                                "content" => "Thanks for Signing Up"
                                            ],
                                            [
                                                "name" => "FNAME",
                                                "content" => FNAME
                                            ],
                                            [
                                                "name" => "VERIFY_EMAIL",
                                                "content" => '<a href="https://platesfull.com/verify-email/1/mixy4" target="_blank">VERIFY EMAIL</a>'
                                            ]
                                        ]
                                    ]
                                ],
                            ],
                        ]);
           echo "<pre>"; print_r($response); 
        }
        catch (Error $e) {
            echo 'Error: ', $e->getMessage(), "\n"; 
        }
    }

    run();
?>
