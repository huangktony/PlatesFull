<?php

define('BOOKING_NUMBER', $lastBookingUID);
define('FIRST_NAME', $chefLastName);
define('LAST_NAME', '');
define('ADDRESS', $reqEventAddress);
define('EVENT_TYPE', $reqEventType);

define('CELL_NUMBER', $reqEventDates);
define('REGISTRATION_DATE', $reqEventTimeShow);
define('GUEST_COUNT', $reqEventGuest);
define('COST_ESTIMATE', $costEstimateMail);
define('TIME_DURATION', $hrsMailShow);

define('MCMAILID', $customerUsername);

require_once('mailchimp/vendor/autoload.php');

    function run() {
        try {
            $mailchimp = new MailchimpTransactional\ApiClient();
            $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');     // Live Key
            // $mailchimp->setApiKey('md-uGYgmwDIxETYobe3Fl6n2A');     // Test Key
            $response = $mailchimp->messages->sendTemplate([
                            "template_name" => "thanks-for-booking-with-us",
                            "template_content" => [
                                ["name" => "Booking_Number", "content" => BOOKING_NUMBER],
                                ["name" => "First_Name", "content" => FIRST_NAME],
                                ["name" => "Last_Name", "content" => LAST_NAME],
                                ["name" => "Address", "content" => ADDRESS],
                                ["name" => "Event_type", "content" => EVENT_TYPE],
                                ["name" => "Cell_Number", "content" => CELL_NUMBER],
                                ["name" => "Registration_date", "content" => REGISTRATION_DATE],
                                ["name" => "Guest_count", "content" => GUEST_COUNT],
                                ["name" => "Cost_Estimate", "content" => COST_ESTIMATE],
                                ["name" => "Time_duration", "content" => TIME_DURATION],
                            ],
                            "message" => [
                                "subject" => "Thanks for Booking with us",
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
                                                "content" => "Thanks for Booking with us"
                                            ],
                                            ["name" => "Booking_Number", "content" => BOOKING_NUMBER],
                                            ["name" => "First_Name", "content" => FIRST_NAME],
                                            ["name" => "Last_Name", "content" => LAST_NAME],
                                            ["name" => "Address", "content" => ADDRESS],
                                            ["name" => "Event_type", "content" => EVENT_TYPE],
                                            ["name" => "Cell_Number", "content" => CELL_NUMBER],
                                            ["name" => "Registration_date", "content" => REGISTRATION_DATE],
                                            ["name" => "Guest_count", "content" => GUEST_COUNT],
                                            ["name" => "Cost_Estimate", "content" => COST_ESTIMATE],
                                            ["name" => "Time_duration", "content" => TIME_DURATION]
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
