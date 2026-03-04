<?php

define('FNAME', $chefFirstName);
define('FIRST_NAME', $chefFirstName1);
define('LAST_NAME', $chefLastName1);
define('MCMAILID', $chefUsername);

require_once('../mailchimp/vendor/autoload.php');

    function run() {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "team-request",
                            "template_content" => [
                                ["name" => "FNAME", "content" => FNAME],
                                ["name" => "First_Name", "content" => FIRST_NAME],
                                ["name" => "Last_Name", "content" => LAST_NAME],
                            ],
                            "message" => [
                                "subject" => "Team Request",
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
                                                "content" => "Team Request"
                                            ],
                                            ["name" => "FNAME", "content" => FNAME],
                                            ["name" => "First_Name", "content" => FIRST_NAME],
                                            ["name" => "Last_Name", "content" => LAST_NAME]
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
