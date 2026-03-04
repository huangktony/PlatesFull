<?php
define('BOOKING_NUMBER', $lastBookingUID);
define('FIRST_NAME1', $customerFirstName);
define('MCMAILID', $customerUsername);


function sendAdditionalExperienceEmail(array $experiences, string $rowsHtml) {

    if (empty($experiences)) return false;

    try {
        $mailchimp = new MailchimpTransactional\ApiClient();
        $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng'); // LIVE KEY

        // Build array for Mailchimp loop
        $experiencesForMailchimp = [];

        foreach ($experiences as $exp) {
            $website = '';
            if (!empty($exp['WEBSITE'])) {
                $website = (strpos($exp['WEBSITE'], 'http') === 0)
                    ? $exp['WEBSITE']
                    : 'https://' . $exp['WEBSITE'];
            }

            $experiencesForMailchimp[] = [
                'CATEGORY'  => $exp['CATEGORY'] ?? '',
                'NAME'      => $exp['NAME'] ?? '',
                'WEBSITE'   => $website,
                'INSTAGRAM' => $exp['INSTAGRAM'] ?? ''
            ];
        }

        $response = $mailchimp->messages->sendTemplate([
                    "template_name" => "additional-experiences",
                    "template_content" => [],
                    "message" => [
                        "subject"    => "Additional Experience Partner Information - Platesfull",
                        "from_email" => MCFROMID,
                        "to" => [
                            ["email" => MCMAILID, "type" => "to"]
                        ],
                
                        // 🔴 MUST BE global_merge_vars for EACH
                                    "global_merge_vars" => [
                                    ["name" => "BOOKING_NUMBER", "content" => BOOKING_NUMBER],
                                    ["name" => "FNAME", "content" => FIRST_NAME1],
                                    ["name" => "EXPERIENCE_ROWS", "content" => $rowsHtml]
                                ]

                    ]
                ]);


       


        return true;

    } catch (Exception $e) {
        file_put_contents(
            __DIR__ . '/mailchimp_error.log',
            date('Y-m-d H:i:s') . ' - ' . $e->getMessage() . PHP_EOL,
            FILE_APPEND
        );
        return false;
    }
}

// Call the function with your experiences array
sendAdditionalExperienceEmail($experiences, $rowsHtml);

?>