<?php

define('FIRST_NAME', $customerFirstName);
define('LAST_NAME', $customerLastName);
define('EMAIL_ADDRESS', $customerUsername);
define('ADDRESS', $fullAddress);
define('CELL_NUMBER', $customerPhone);
define('REGISTRATION_DATE', $customerCreatedDate);

define('MCMAILID1', $infoPFMailID);

require_once('mailchimp/vendor/autoload.php');

    function run1() {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "new-customer-registration",
                            "template_content" => [
                                ["name" => "First_Name", "content" => FIRST_NAME],
                                ["name" => "Last_Name", "content" => LAST_NAME],
                                ["name" => "Email_Address", "content" => EMAIL_ADDRESS],
                                ["name" => "Address", "content" => ADDRESS],
                                ["name" => "Cell_Number", "content" => CELL_NUMBER],
                                ["name" => "Registration_date", "content" => REGISTRATION_DATE],
                            ],
                            "message" => [
                                "subject" => "New Customer Registration",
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
                                                "content" => "New Customer Registration"
                                            ],
                                            [
                                                "name" => "First_Name",
                                                "content" => FIRST_NAME
                                            ],
                                            [
                                                "name" => "Last_Name",
                                                "content" => LAST_NAME
                                            ],
                                            [
                                                "name" => "Email_Address",
                                                "content" => EMAIL_ADDRESS
                                            ],
                                            [
                                                "name" => "Address",
                                                "content" => ADDRESS
                                            ],
                                            [
                                                "name" => "Cell_Number",
                                                "content" => CELL_NUMBER
                                            ],
                                            [
                                                "name" => "Registration_date",
                                                "content" => REGISTRATION_DATE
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
