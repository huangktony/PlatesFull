<?php
require_once __DIR__ . '/mailchimp/vendor/autoload.php';

$mailchimp = new MailchimpTransactional\ApiClient();
$mailchimp->setApiKey('md-aYUFmgSCVG9rvjU4_Uwvng'); // your key

// Put the EXACT template name you expect here:
$templateNameToCheck = "New-Inquiry-Assigned-to-Chef";

header('Content-Type: text/plain');

function getVal($data, $key, $default = '') {
  if (is_array($data)) return $data[$key] ?? $default;
  if (is_object($data)) return $data->$key ?? $default;
  return $default;
}

echo "=== Mandrill Template Debug ===\n\n";

try {
  // 1) LIST templates
  echo "1) Listing templates (first 50)...\n";
  $list = $mailchimp->templates->list([]);

  // list can be array of arrays OR array of objects
  if (!is_array($list)) {
    echo "Unexpected list response type: " . gettype($list) . "\n";
    var_dump($list);
    exit;
  }

  $foundInList = false;
  $count = 0;

  foreach ($list as $t) {
    $name = getVal($t, 'name', '');
    $publishedAt = getVal($t, 'published_at', '');
    $draftUpdatedAt = getVal($t, 'updated_at', '');

    if ($name !== '') {
      $count++;
      echo "- {$name} | published_at: " . ($publishedAt ?: 'NULL') . " | updated_at: " . ($draftUpdatedAt ?: 'NULL') . "\n";
      if ($name === $templateNameToCheck) $foundInList = true;
    }

    if ($count >= 100) break;
  }

  echo "\nFound in list exact match? " . ($foundInList ? "YES" : "NO") . "\n\n";

  // 2) INFO on a specific template
  echo "2) Checking template info for: {$templateNameToCheck}\n";
  $info = $mailchimp->templates->info(["name" => $templateNameToCheck]);

  $name = getVal($info, 'name', '');
  $publishedAt = getVal($info, 'published_at', '');
  $subject = getVal($info, 'subject', '');

  echo "FOUND TEMPLATE INFO ✅\n";
  echo "name: " . ($name ?: '(blank)') . "\n";
  echo "published_at: " . ($publishedAt ?: 'NULL (not published?)') . "\n";
  echo "subject: " . ($subject ?: '(blank)') . "\n";

} catch (Throwable $e) {
  echo "\nERROR ❌\n";
  echo get_class($e) . "\n";
  echo $e->getMessage() . "\n";

  // If it's a Mandrill API error, it often contains a response body
  if (method_exists($e, 'getResponse') && $e->getResponse()) {
    echo "\n--- Response Body ---\n";
    echo (string) $e->getResponse()->getBody();
    echo "\n---------------------\n";
  }
}