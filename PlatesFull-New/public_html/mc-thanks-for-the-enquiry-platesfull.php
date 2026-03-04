<?php

function run($enquiryFullname,$enquiryEmail) {
                        try {
                            $mailchimp = new MailchimpTransactional\ApiClient();
                            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng'); //$mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');//TestKey
                            $response = $mailchimp->messages->sendTemplate([
                                            "template_name" => "Thanks-for-the-enquiry-Platesfull",
                                            "template_content" => [
                                                ["name" => "CustomerName", "content" => $enquiryFullname],
                                            ],
                                            "message" => [
                                                "subject" => "Thanks for the enquiry - Platesfull",
                                                "from_email" => MCFROMID,
                                                "to" => [ ["email" => $enquiryEmail, "type" => "to"] ],
                                                "merge_vars" => [
                                                    ["rcpt" => $enquiryEmail,
                                                        "vars" => [
                                                            [ "name" => "subject", "content" => "Thanks for the enquiry - Platesfull"],
                                                            ["name" => "CustomerName", "content" => $enquiryFullname]
                                                        ]
                                                    ]
                                                ],
                                            ],
                                        ]);
                        }
                        catch (Error $e) { 
                            //echo 'Error: ', $e->getMessage(), "\n"; 
                         }
                    }
                    run($enquiryFullname,$enquiryEmail);

?>