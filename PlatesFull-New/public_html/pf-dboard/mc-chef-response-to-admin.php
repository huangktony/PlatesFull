<?php
/**
 * mc-chef-response-to-admin.php
 * Sends email to Admin when chef responds (Accepted/Rejected).
 */

require_once __DIR__ . '/../mailchimp/vendor/autoload.php';

if (!function_exists('sendChefResponseToAdminEmail')) {

  function sendChefResponseToAdminEmail(
    string $toEmail,
    int $enquiryID,
    string $chefName,
    string $chefEmail,
    string $decision,
    ?string $proposal,
    ?string $respondedDate,
    string $adminLink
  ): bool {

    // Normalize nulls
    $proposal = trim((string)($proposal ?? ''));
    if ($proposal === '') $proposal = '-';

    $respondedDate = trim((string)($respondedDate ?? ''));
    if ($respondedDate === '') $respondedDate = date('Y-m-d H:i:s');

    $adminLinkAnchor = '<a href="' . htmlspecialchars($adminLink, ENT_QUOTES, 'UTF-8') . '">View inquiry in admin</a>';

    try {
      $mailchimp = new MailchimpTransactional\ApiClient();
      $mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng');

      $subject = "Chef Response Received (Inquiry #{$enquiryID})";

      $payload = [
        "template_name" => "Chef Responded to Inquiry",   // must match Mandrill template name exactly
        "template_content" => [],
        "message" => [
          "subject" => $subject,
          "from_email" => MCFROMID,                       // ensure defined in include-config.php
          "from_name"  => "Platesfull",
          "to" => [
            ["email" => $toEmail, "type" => "to"]
          ],

          // Because your HTML uses *|VAR|* tags
          "merge_language" => "mailchimp",

          // Easiest: global merge vars
          "global_merge_vars" => [
            ["name" => "SUBJECT",       "content" => $subject],
            ["name" => "ENQUIRYID",     "content" => (string)$enquiryID],
            ["name" => "CHEFNAME",      "content" => $chefName],
            ["name" => "CHEFEMAIL",     "content" => $chefEmail],
            ["name" => "DECISION",      "content" => $decision],
            ["name" => "PROPOSAL",      "content" => nl2br($proposal)],
            ["name" => "RESPONDEDDATE", "content" => $respondedDate],
            ["name" => "ADMINLINK",     "content" => $adminLinkAnchor],
          ],
        ],
      ];

      // Optional debug
      //error_log("Mandrill chef response payload: " . print_r($payload, true));

      $resp = $mailchimp->messages->sendTemplate($payload);

    //  error_log("Mandrill chef response result: " . print_r($resp, true));

      // Mailchimp Transactional returns stdClass objects
      if (is_array($resp) && isset($resp[0]) && is_object($resp[0]) && isset($resp[0]->status)) {
        return in_array($resp[0]->status, ['sent','queued'], true);
      }

      return false;

    } catch (Throwable $e) {
      error_log("Mandrill sendChefResponseToAdminEmail exception: " . $e->getMessage());
      return false;
    }
  }
}