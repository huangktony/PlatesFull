<?php
function run($name, $cityNamesCSV, $expName) {
    global $infoPFMailID; // from include-config.php

    try {
        $mailchimp = new MailchimpTransactional\ApiClient();
        $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng'); // LIVE KEY

        $response = $mailchimp->messages->sendTemplate([
            "template_name" => "Thanks-for-Experience-Partnership-Signup",
            "template_content" => [], // leave empty for merge tags
            "message" => [
                "subject" => "Thanks for Experience Partnership Signup",
                "from_email" => MCFROMID,
                "from_name" => "Platesfull Team",
                "to" => [
                    ["email" => $infoPFMailID, "type" => "to"]
                ],
                "merge" => true,
                "merge_language" => "mailchimp",
                "global_merge_vars" => [
                    ["name" => "PartnerName", "content" => $name],
                    ["name" => "City", "content" => $cityNamesCSV],
                    ["name" => "Category", "content" => $expName]
                ]
            ]
        ]);

        // Debug (optional)
        // print_r($response);

    } catch (Exception $e) {
        echo 'Mailchimp Error: ' . $e->getMessage();
    }
}

run($_POST['name'], $cityNamesCSV, $expName);
?>
