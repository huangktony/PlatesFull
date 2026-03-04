<?php
$registerLink1 = '<a href="'.$registerLink.'">Click Here To Login to your dashboard</a>';
define('FNAME', $chefFirstName);
define('CLICK_HERE_TO_LOGIN_TO_YOUR_DASHBOARD', $registerLink1);
define('USERNAME', $chefUsername);
define('PASSWORD', $chefPassword);
define('MCMAILID', $chefUsername);

require_once('../mailchimp/vendor/autoload.php');

    function run() {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "welcome-to-platesfull-chef",
                            "template_content" => [
                                ["name" => "FNAME", "content" => FNAME],
                                ["name" => "Click_Here_To_Login_to_your_dashboard", "content" => CLICK_HERE_TO_LOGIN_TO_YOUR_DASHBOARD],
                                ["name" => "Username", "content" => USERNAME],
                                ["name" => "Password", "content" => PASSWORD],
                            ],
                            "message" => [
                                "subject" => "Welcome to Platesfull - Chef",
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
                                                "content" => "Welcome to Platesfull - Chef"
                                            ],
                                            [
                                                "name" => "FNAME",
                                                "content" => FNAME
                                            ],
                                            [
                                                "name" => "Click_Here_To_Login_to_your_dashboard",
                                                "content" => CLICK_HERE_TO_LOGIN_TO_YOUR_DASHBOARD
                                            ],
                                            [
                                                "name" => "Username",
                                                "content" => USERNAME
                                            ],
                                            [
                                                "name" => "Password",
                                                "content" => PASSWORD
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
