<?php

define('BOOKING_NUMBER1', $lastBookingUID);
define('FIRST_NAME1', $customerFirstName);
define('LAST_NAME1', $customerLastName);
define('ADDRESS1', $reqEventAddress);
define('EVENT_TYPE1', $reqEventType);

define('CELL_NUMBER1', $reqEventDates);
define('REGISTRATION_DATE1', $reqEventTimeShow);
define('GUEST_COUNT1', $reqEventGuest);
define('COST_ESTIMATE1', $costEstimateMail);
define('TIME_DURATION1', $hrsMailShow);
define('MCMAILID1', $chefUsername);
define('MCMAILID2', $infoPFMailID);

require_once('mailchimp/vendor/autoload.php');

    function run1() {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "new-booking-for-you",
                            "template_content" => [
                               ["name" => "Booking_Number", "content" => BOOKING_NUMBER1],
                                ["name" => "First_Name", "content" => FIRST_NAME1],
                                ["name" => "Last_Name", "content" => LAST_NAME1],
                                ["name" => "Address", "content" => ADDRESS1],
                                ["name" => "Event_type", "content" => EVENT_TYPE1],
                                ["name" => "Cell_Number", "content" => CELL_NUMBER1],
                                ["name" => "Registration_date", "content" => REGISTRATION_DATE1],
                                ["name" => "Guest_count", "content" => GUEST_COUNT1],
                                ["name" => "Cost_Estimate", "content" => COST_ESTIMATE1],
                                ["name" => "Time_duration", "content" => TIME_DURATION1],
                            ],
                            "message" => [
                                "subject" => "New Booking for you",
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
                                                "content" => "New Booking for you"
                                            ],
                                            ["name" => "Booking_Number", "content" => BOOKING_NUMBER1],
                                            ["name" => "First_Name", "content" => FIRST_NAME1],
                                            ["name" => "Last_Name", "content" => LAST_NAME1],
                                            ["name" => "Address", "content" => ADDRESS1],
                                            ["name" => "Event_type", "content" => EVENT_TYPE1],
                                            ["name" => "Cell_Number", "content" => CELL_NUMBER1],
                                            ["name" => "Registration_date", "content" => REGISTRATION_DATE1],
                                            ["name" => "Guest_count", "content" => GUEST_COUNT1],
                                            ["name" => "Cost_Estimate", "content" => COST_ESTIMATE1],
                                            ["name" => "Time_duration", "content" => TIME_DURATION1]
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


    function run2() {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "new-booking-for-you",
                            "template_content" => [
                               ["name" => "Booking_Number", "content" => BOOKING_NUMBER1],
                                ["name" => "First_Name", "content" => FIRST_NAME1],
                                ["name" => "Last_Name", "content" => LAST_NAME1],
                                ["name" => "Address", "content" => ADDRESS1],
                                ["name" => "Event_type", "content" => EVENT_TYPE1],
                                ["name" => "Cell_Number", "content" => CELL_NUMBER1],
                                ["name" => "Registration_date", "content" => REGISTRATION_DATE1],
                                ["name" => "Guest_count", "content" => GUEST_COUNT1],
                                ["name" => "Cost_Estimate", "content" => COST_ESTIMATE1],
                                ["name" => "Time_duration", "content" => TIME_DURATION1],
                            ],
                            "message" => [
                                "subject" => "New Booking for you",
                                "from_email" => MCFROMID,
                                "to" => [
                                    [
                                        "email" => MCMAILID2,
                                        "type" => "to"
                                    ]
                                ],
                                "merge_vars" => [
                                    [
                                        "rcpt" => MCMAILID2,
                                        "vars" => [
                                            [
                                                "name" => "subject",
                                                "content" => "New Booking for you"
                                            ],
                                            ["name" => "Booking_Number", "content" => BOOKING_NUMBER1],
                                            ["name" => "First_Name", "content" => FIRST_NAME1],
                                            ["name" => "Last_Name", "content" => LAST_NAME1],
                                            ["name" => "Address", "content" => ADDRESS1],
                                            ["name" => "Event_type", "content" => EVENT_TYPE1],
                                            ["name" => "Cell_Number", "content" => CELL_NUMBER1],
                                            ["name" => "Registration_date", "content" => REGISTRATION_DATE1],
                                            ["name" => "Guest_count", "content" => GUEST_COUNT1],
                                            ["name" => "Cost_Estimate", "content" => COST_ESTIMATE1],
                                            ["name" => "Time_duration", "content" => TIME_DURATION1]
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

    run2();

?>
