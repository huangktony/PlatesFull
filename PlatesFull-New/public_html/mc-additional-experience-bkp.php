<?php
define('BOOKING_NUMBER', $lastBookingUID);
define('FIRST_NAME1', $customerFirstName);
define('MCMAILID', $customerUsername);

// Make sure "from" email is defined
if (!defined('MCFROMID')) {
    define('MCFROMID', 'info@platesfull.com'); // Replace with your email
}

require_once('mailchimp/vendor/autoload.php');

function sendAdditionalExperienceEmail(array $experiences) {
    if (empty($experiences)) return false;

    // Take first experience for single-record testing
    $exp = $experiences[0];

    try {
        $mailchimp = new MailchimpTransactional\ApiClient();
        $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng'); // LIVE KEY

        $response = $mailchimp->messages->sendTemplate([
            "template_name" => "additional-experiences",
            "template_content" => [],
            "message" => [
                "subject" => "Additional Experience Partner Information - Platesfull",
                "from_email" => MCFROMID,
                "to" => [
                    ["email" => MCMAILID, "type" => "to"]
                ],
                "merge_vars" => [
                    [
                        "rcpt" => MCMAILID,
                        "vars" => [
                            ["name" => "BOOKING_NUMBER", "content" => BOOKING_NUMBER],
                            ["name" => "FNAME", "content" => FIRST_NAME1],
                            ["name" => "CATEGORY", "content" => $exp['CATEGORY'] ?? ''],
                            ["name" => "NAME", "content" => $exp['NAME'] ?? ''],
                            ["name" => "WEBSITE", "content" => $exp['WEBSITE'] ?? ''],
                            ["name" => "INSTAGRAM", "content" => $exp['INSTAGRAM'] ?? '']
                        ]
                    ]
                ]
            ]
        ]);
$logData = [
    'booking_number' => BOOKING_NUMBER,
    'first_name' => FIRST_NAME1,
    'experience_sent' => $exp,
    'mailchimp_response' => $response
];

file_put_contents(
    __DIR__ . '/mailchimp_debug.log',
    date('Y-m-d H:i:s') . ' - ' . print_r($logData, true) . PHP_EOL,
    FILE_APPEND
);

        // Debug: check what is being sent
        file_put_contents(__DIR__ . '/mailchimp_debug.log', print_r($response, true), FILE_APPEND);

        return true;

    } catch (Exception $e) {
        file_put_contents(__DIR__ . '/mailchimp_error.log',
            date('Y-m-d H:i:s') . ' - ' . $e->getMessage() . PHP_EOL,
            FILE_APPEND
        );
        return false;
    }
}

// Call the function with your experiences array
sendAdditionalExperienceEmail($experiences);
?>
