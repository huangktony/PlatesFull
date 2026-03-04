<?php

 require_once('../mailchimp/vendor/autoload.php');
 function run($chefLastName,$verifyLink,$reviewemailAddressArrVal) {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng'); //$mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');//TestKey
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "We-would-Love-Your-Feedback-on-Chef-Platesfull",
                            "template_content" => [
                                ["name" => "ChefName", "content" => $chefLastName],
                                ["name" => "UniqueLink", "content" => $verifyLink],
                            ],
                            "message" => [
                                "subject" => "We would Love Your Feedback on Chef - Platesfull",
                                "from_email" => MCFROMID,
                                "to" => [ ["email" => $reviewemailAddressArrVal, "type" => "to"] ],
                                "merge_vars" => [
                                    ["rcpt" => $reviewemailAddressArrVal,
                                        "vars" => [
                                            [ "name" => "subject", "content" => "We would Love Your Feedback on Chef - Platesfull"],
                                            ["name" => "ChefName", "content" => $chefLastName],
                                            ["name" => "UniqueLink", "content" => $verifyLink]
                                        ]
                                    ]
                                ],
                            ],
                        ]);
        }
        catch (Error $e) { 
            // echo 'Error: ', $e->getMessage(), "\n"; 
         }
    }
    
?>
