<?php

define('FNAME', $chefFirstName1);
define('CHEF_NAME', $chefFullName);
define('APPROVAL_STATUS', $approval_status);
 define('MCMAILID', $chefUsername1);
 
require_once('../mailchimp/vendor/autoload.php');

    function run() {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "update-to-team-request",
                            "template_content" => [
                                ["name" => "FNAME", "content" => FNAME],
                                ["name" => "Chef_Name", "content" => CHEF_NAME],
                                ["name" => "approval_status", "content" => APPROVAL_STATUS],
                            ],
                            "message" => [
                                "subject" => "Update to Team Request",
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
                                                "content" => "Update to Team Request"
                                            ],
                                            ["name" => "FNAME", "content" => FNAME],
                                            ["name" => "Chef_Name", "content" => CHEF_NAME],
                                            ["name" => "approval_status", "content" => APPROVAL_STATUS]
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
