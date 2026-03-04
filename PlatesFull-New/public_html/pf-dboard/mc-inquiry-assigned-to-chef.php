<?php
/**
 * mc-inquiry-assigned-to-chef.php
 * Sends email to Chef when an inquiry is assigned.
 */

require_once __DIR__ . '/../mailchimp/vendor/autoload.php';

if (!function_exists('sendInquiryAssignedEmail')) {

  function sendInquiryAssignedEmail(
    string $chefFirstName,
    string $chefEmail,
    int $enquiryID,
    ?string $enquiryEventDate,
    ?string $enquiryMealTime,
    ?string $enquiryGuests,
    ?string $enquiryBudget,
    ?string $enquiryDetails,
    string $inquiryLink,
    string $cityName = ''
  ): bool {

    // Normalize nulls -> safe strings
    $enquiryEventDate = $enquiryEventDate ?? '';
    $enquiryMealTime  = $enquiryMealTime  ?? 'TBD';
    $enquiryGuests    = $enquiryGuests    ?? '';
    $enquiryBudget    = $enquiryBudget    ?? '';
    $enquiryDetails   = $enquiryDetails   ?? '';
    $cityName         = $cityName         ?? '';

    $inquiryLinkAnchor = '<a href="'.$inquiryLink.'">Click here to view & respond</a>';

    try {
      if (!defined('MCFROMID')) {
        error_log("Mandrill sendInquiryAssignedEmail error: MCFROMID is not defined");
        return false;
      }

      $mailchimp = new MailchimpTransactional\ApiClient();
      $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');

      $subject = "New Inquiry Assigned (Enquiry #{$enquiryID})";

      $payload = [
        "template_name" => "New-Inquiry-Assigned-to-Chef", // MUST match Mandrill template name exactly
        "template_content" => [],
        "message" => [
          "subject"    => $subject,
          "from_email" => MCFROMID,
          "from_name"  => "Platesfull",
          "to" => [
            ["email" => $chefEmail, "type" => "to"]
          ],

          // template uses *|VAR|* syntax
          "merge_language" => "mailchimp",

          // Most reliable in Mandrill
          "global_merge_vars" => [
            ["name" => "FNAME",       "content" => $chefFirstName],
            ["name" => "ENQUIRYID",   "content" => (string)$enquiryID],
            ["name" => "EVENTDATE",   "content" => $enquiryEventDate],
            ["name" => "MEALTIME",    "content" => $enquiryMealTime],
            ["name" => "GUESTS",      "content" => $enquiryGuests],
            ["name" => "CITY",        "content" => $cityName],
            ["name" => "BUDGET",      "content" => $enquiryBudget],
            ["name" => "DETAILS",     "content" => nl2br($enquiryDetails)],
            ["name" => "INQUIRYLINK", "content" => $inquiryLinkAnchor],
          ],

          // Per-recipient (keep, sometimes helps)
          "merge_vars" => [
            [
              "rcpt" => $chefEmail,
              "vars" => [
                ["name" => "FNAME",       "content" => $chefFirstName],
                ["name" => "ENQUIRYID",   "content" => (string)$enquiryID],
                ["name" => "EVENTDATE",   "content" => $enquiryEventDate],
                ["name" => "MEALTIME",    "content" => $enquiryMealTime],
                ["name" => "GUESTS",      "content" => $enquiryGuests],
                ["name" => "CITY",        "content" => $cityName],
                ["name" => "BUDGET",      "content" => $enquiryBudget],
                ["name" => "DETAILS",     "content" => nl2br($enquiryDetails)],
                ["name" => "INQUIRYLINK", "content" => $inquiryLinkAnchor],
              ]
            ]
          ],
        ],
      ];

      // Debug (enable if needed)
      // error_log("Mandrill inquiry assigned payload: " . print_r($payload, true));

      $resp = $mailchimp->messages->sendTemplate($payload);

      // Debug response
      //error_log("Mandrill inquiry assigned response: " . print_r($resp, true));

      /**
       * SDK returns: array of stdClass objects:
       *   [0] => stdClass { email, status, _id, reject_reason, queued_reason }
       */
      if (is_array($resp) && isset($resp[0])) {
        $first = $resp[0];

        // Handle both stdClass and array just in case
        $status = is_object($first) ? ($first->status ?? '') : ($first['status'] ?? '');

        return in_array($status, ['sent', 'queued'], true);
      }

      return false;

    } catch (Throwable $e) {
      error_log("Mandrill sendInquiryAssignedEmail exception: " . $e->getMessage());
      return false;
    }
  }
}