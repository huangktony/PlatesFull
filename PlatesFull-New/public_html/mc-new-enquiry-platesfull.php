<?php

 function run1($enquiryFullname,$enquiryEmail,$enquiryPhone,$enquiryEventDate,$enquiryCity,$enquiryPostalCode,$enquiryGuests,$enquiryBudget,$enquiryDetails,$infoPFMailID,$enquiryType,$enquiryChoice,$cuisinetype,$dietary,$roleType,$enquiryMealTime) {
                        try {
                            $mailchimp = new MailchimpTransactional\ApiClient();
                            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng'); //$mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');//TestKey
                            $response = $mailchimp->messages->sendTemplate([
                                            "template_name" => "New-Enquiry-Platesfull",
                                            "template_content" => [
                                                ["name" => "CustomerName", "content" => $enquiryFullname],
                                                ["name" => "EmailAddress", "content" => $enquiryEmail],
                                                ["name" => "CellNumber", "content" => $enquiryPhone],
                                                ["name" => "EventDate", "content" => $enquiryEventDate],
                                                ["name" => "City", "content" => $enquiryCity],
                                                ["name" => "PostalCode", "content" => $enquiryPostalCode],
                                                ["name" => "Budget", "content" => $enquiryBudget],
                                                ["name" => "NumberofGuests", "content" => $enquiryGuests],
                                                ["name" => "ShortDescription", "content" => $enquiryDetails],
                                                ["name" => "EventType", "content" => $enquiryType],
                                                ["name" => "Package", "content" => $enquiryChoice],
                                                ["name" => "CuisineType", "content" => $cuisinetype],
                                                ["name" => "Dietary", "content" => $dietary],
                                                ["name" => "RoleType", "content" => $roleType],
                                                ["name" => "MealTime", "content" => $enquiryMealTime],
                                                
                                            ],
                                            "message" => [
                                                "subject" => "New Enquiry - Platesfull",
                                                "from_email" => MCFROMID,
                                                "to" => [ ["email" => $infoPFMailID, "type" => "to"] ],
                                                "merge_vars" => [
                                                    ["rcpt" => $infoPFMailID,
                                                        "vars" => [
                                                            [ "name" => "subject", "content" => "New Enquiry - Platesfull"],
                                                            ["name" => "CustomerName", "content" => $enquiryFullname],
                                                            ["name" => "EmailAddress", "content" => $enquiryEmail],
                                                            ["name" => "CellNumber", "content" => $enquiryPhone],
                                                            ["name" => "EventDate", "content" => $enquiryEventDate],
                                                            ["name" => "City", "content" => $enquiryCity],
                                                            ["name" => "PostalCode", "content" => $enquiryPostalCode],
                                                            ["name" => "Budget", "content" => $enquiryBudget],
                                                            ["name" => "NumberofGuests", "content" => $enquiryGuests],
                                                            ["name" => "ShortDescription", "content" => $enquiryDetails],
                                                             ["name" => "EventType", "content" => $enquiryType],
                                                            ["name" => "Package", "content" => $enquiryChoice],
                                                            ["name" => "CuisineType", "content" => $cuisinetype],
                                                            ["name" => "Dietary", "content" => $dietary],
                                                            ["name" => "RoleType", "content" => $roleType],
                                                            ["name" => "MealTime", "content" => $enquiryMealTime],
                                                        ]
                                                    ]
                                                ],
                                            ],
                                        ]);
                        }
                        catch (Error $e) {  }
                    }
                    run1($enquiryFullname,$enquiryEmail,$enquiryPhone,$enquiryEventDate,$enquiryCity, $enquiryPostalCode,$enquiryGuests,$enquiryBudget,$enquiryDetails,$infoPFMailID,$enquiryType,$enquiryChoice,$cuisinetype,$dietary,$roleType,$enquiryMealTime);

?>