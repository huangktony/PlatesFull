<?php

require_once('mailchimp/vendor/autoload.php');

 function run($chefFullName,$customerName,$customerEmail,$customerMobile,$customerEventDate,$enquiryCity,$customerPostalCode,$enquiryGuests,$customerBudget,$enquiryDetails,$infoPFMailID,$enquiryType,$enquiryChoice,$cuisinetype) {
                        try {
                            $mailchimp = new MailchimpTransactional\ApiClient();
                            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng'); //$mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');//TestKey
                            $response = $mailchimp->messages->sendTemplate([
                                            "template_name" => "new-enquiry-message-chef-template",
                                            "template_content" => [
                                                ["name" => "ChefName", "content" => $chefFullName],
                                                ["name" => "CustomerName", "content" => $customerName],
                                                ["name" => "EmailAddress", "content" => $customerEmail],
                                                ["name" => "CellNumber", "content" => $customerMobile],
                                                ["name" => "EventDate", "content" => $customerEventDate],
                                                ["name" => "City", "content" => $enquiryCity],
                                                ["name" => "PostalCode", "content" => $customerPostalCode],
                                                ["name" => "NumberofGuests", "content" => $enquiryGuests],
                                                ["name" => "Budget", "content" => $customerBudget],
                                                ["name" => "ShortDescription", "content" => $enquiryDetails],
                                                ["name" => "EventType", "content" => $enquiryType],
                                                ["name" => "Package", "content" => $enquiryChoice],
                                                ["name" => "CuisineType", "content" => $cuisinetype],
                                            ],
                                            "message" => [
                                                "subject" => "New Enquiry Message for Chef ".$chefFullName,
                                                "from_email" => MCFROMID,
                                                "to" => [ ["email" => $infoPFMailID, "type" => "to"] ],
                                                "merge_vars" => [
                                                    ["rcpt" => $infoPFMailID,
                                                        "vars" => [
                                                            [ "name" => "subject", "content" => "New Enquiry Message for Chef ".$chefFullName],
                                                            ["name" => "ChefName", "content" => $chefFullName],
                                                            ["name" => "CustomerName", "content" => $customerName],
                                                            ["name" => "EmailAddress", "content" => $customerEmail],
                                                            ["name" => "CellNumber", "content" => $customerMobile],
                                                            ["name" => "EventDate", "content" => $customerEventDate],
                                                            ["name" => "City", "content" => $enquiryCity],
                                                            ["name" => "PostalCode", "content" => $customerPostalCode],
                                                            ["name" => "NumberofGuests", "content" => $enquiryGuests],
                                                            ["name" => "Budget", "content" => $customerBudget],
                                                            ["name" => "ShortDescription", "content" => $enquiryDetails],
                                                            ["name" => "EventType", "content" => $enquiryType],
                                                            ["name" => "Package", "content" => $enquiryChoice],
                                                            ["name" => "CuisineType", "content" => $cuisinetype],
                                                        ]
                                                    ]
                                                ],
                                            ],
                                        ]);
                        }
                        catch (Error $e) {  }
                    }
                    run($chefFullName,$customerName,$customerEmail,$customerMobile,$customerEventDate,$enquiryCity,$customerPostalCode,$enquiryGuests,$customerBudget,$enquiryDetails,$infoPFMailID,$enquiryType,$enquiryChoice,$cuisinetype);

?>