<?php
include('include-config.php');

$matchResult = isset($_SESSION['book_now_match_result']) && is_array($_SESSION['book_now_match_result'])
    ? $_SESSION['book_now_match_result']
    : null;

unset($_SESSION['book_now_match_result']);

$matchStatus = $matchResult['status'] ?? 'generic';
$matches = isset($matchResult['matches']) && is_array($matchResult['matches'])
    ? $matchResult['matches']
    : [];

if (!function_exists('pf_render_match_tags')) {
    function pf_render_match_tags($items, $fallback) {
        if (!is_array($items) || empty($items)) {
            return '<span class="tag">' . htmlspecialchars($fallback, ENT_QUOTES, 'UTF-8') . '</span>';
        }

        $html = '';
        foreach ($items as $item) {
            $label = trim((string) $item);
            if ($label === '') {
                continue;
            }
            $html .= '<span class="tag">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</span>';
        }

        return $html !== ''
            ? $html
            : '<span class="tag">' . htmlspecialchars($fallback, ENT_QUOTES, 'UTF-8') . '</span>';
    }
}

switch ($matchStatus) {
    case 'matched':
        $heroTitle = 'Your request is in, and we found chefs you may love.';
        $heroBody = 'We have received your event details and will follow up within 24 hours. In the meantime, here are the strongest chef matches for your request.';
        $supportMessage = 'These are our best current matches based on location, dietary fit, and cuisine preferences.';
        break;

    case 'no_matches':
        $heroTitle = 'Your request is in.';
        $heroBody = 'We did not find an instant automated match for this request, but our team will review it and follow up with the best chef options.';
        $supportMessage = 'Your enquiry was submitted successfully, and a real person will continue the matching process.';
        break;

    case 'unavailable':
        $heroTitle = 'Your request was submitted successfully.';
        $heroBody = 'Our team has your event details and will respond within 24 hours. Live chef matching was temporarily unavailable, but your enquiry still went through.';
        $supportMessage = 'Nothing else is needed from you right now.';
        break;

    default:
        $heroTitle = 'Thank you for submitting your request.';
        $heroBody = 'We have your details and will respond within 24 hours with the next steps.';
        $supportMessage = 'If you reached this page directly, your latest match preview may no longer be available.';
        break;
}

$pageTitle = 'Thank You | Platesfull';
$pageDescription = 'Thanks for submitting your Platesfull request. We will be in touch shortly.';

ob_start();
include('include-gtag.php');
$gtagOutput = ob_get_clean();

$extraHead = $gtagOutput . <<<'HTML'
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-MZMV5WDJ');</script>
<style>
  .thankyou-hero {
    padding: 3rem 0 1.5rem;
    background:
      radial-gradient(circle at top right, rgba(212, 121, 86, 0.16), transparent 38%),
      linear-gradient(180deg, #fbf4ef 0%, #fffaf7 100%);
    border-bottom: 1px solid rgba(0, 0, 0, 0.06);
  }

  .thankyou-shell {
    padding: 2.5rem 0 4rem;
  }

  .thankyou-card {
    max-width: 920px;
    margin: 0 auto;
    background: #ffffff;
    border-radius: 28px;
    box-shadow: 0 20px 60px rgba(29, 22, 17, 0.08);
    border: 1px solid rgba(0, 0, 0, 0.05);
    overflow: hidden;
  }

  .thankyou-card-main {
    padding: 2.5rem 2rem 1.75rem;
  }

  .thankyou-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.45rem 0.85rem;
    border-radius: 999px;
    background: #fdf0e9;
    color: #b75b31;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
  }

  .thankyou-title {
    font-family: var(--font-display);
    font-size: clamp(2rem, 4vw, 3.1rem);
    line-height: 1.05;
    margin: 1rem 0 0.8rem;
    max-width: 12ch;
  }

  .thankyou-copy {
    font-size: 1rem;
    line-height: 1.7;
    color: var(--color-text-muted);
    max-width: 60ch;
    margin: 0;
  }

  .thankyou-support {
    margin-top: 1.25rem;
    padding: 1rem 1.1rem;
    border-radius: 18px;
    background: #f6f1ec;
    color: var(--color-text);
    font-size: 0.95rem;
  }

  .thankyou-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.85rem;
    margin-top: 1.6rem;
  }

  .thankyou-actions .btn.btn-secondary {
    background: #ffffff;
    color: var(--color-text);
    border: 1px solid rgba(0, 0, 0, 0.12);
  }

  .match-section {
    padding: 0 2rem 2.4rem;
  }

  .match-section-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 1rem;
    margin-bottom: 1.4rem;
  }

  .match-section-title {
    font-family: var(--font-display);
    font-size: 1.55rem;
    margin: 0;
  }

  .match-section-copy {
    margin: 0.35rem 0 0;
    color: var(--color-text-muted);
    font-size: 0.95rem;
  }

  .match-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem;
  }

  .match-card {
    border: 1px solid rgba(0, 0, 0, 0.08);
    border-radius: 22px;
    padding: 1.25rem;
    background:
      linear-gradient(180deg, rgba(255, 250, 247, 0.95), #ffffff 70%);
    height: 100%;
  }

  .match-card-link {
    display: block;
    color: inherit;
    text-decoration: none;
    height: 100%;
  }

  .match-card-link:hover .match-card,
  .match-card-link:focus-visible .match-card {
    transform: translateY(-2px);
    box-shadow: 0 16px 32px rgba(29, 22, 17, 0.09);
    border-color: rgba(183, 91, 49, 0.28);
  }

  .match-card-link:focus-visible {
    outline: none;
  }

  .match-card-link:focus-visible .match-card {
    outline: 3px solid rgba(183, 91, 49, 0.2);
    outline-offset: 3px;
  }

  .match-card h3 {
    margin: 0;
    font-size: 1.15rem;
  }

  .match-meta {
    margin: 0.35rem 0 0;
    color: var(--color-text-muted);
    font-size: 0.92rem;
  }

  .match-card-cta {
    margin-top: 1rem;
    font-size: 0.9rem;
    font-weight: 700;
    color: #b75b31;
  }

  .match-group {
    margin-top: 1rem;
  }

  .match-group-label {
    display: block;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.03em;
    text-transform: uppercase;
    color: var(--color-text-muted);
    margin-bottom: 0.45rem;
  }

  .tag-row {
    display: flex;
    flex-wrap: wrap;
    gap: 0.45rem;
  }

  .tag {
    display: inline-flex;
    align-items: center;
    padding: 0.38rem 0.7rem;
    border-radius: 999px;
    background: #f3ece7;
    color: var(--color-text);
    font-size: 0.82rem;
    line-height: 1.2;
  }

  .empty-state {
    border-top: 1px solid rgba(0, 0, 0, 0.06);
    padding: 1.75rem 2rem 2.25rem;
    color: var(--color-text-muted);
  }

  @media (max-width: 760px) {
    .thankyou-card-main,
    .match-section,
    .empty-state {
      padding-left: 1.2rem;
      padding-right: 1.2rem;
    }

    .match-grid {
      grid-template-columns: 1fr;
    }
  }
</style>
HTML;

include('include-header-new.php');
?>

<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MZMV5WDJ"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

<section class="thankyou-hero">
    <div class="container">
        <span class="thankyou-badge">Request received</span>
        <h1 class="thankyou-title"><?php echo htmlspecialchars($heroTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
        <p class="thankyou-copy"><?php echo htmlspecialchars($heroBody, ENT_QUOTES, 'UTF-8'); ?></p>
    </div>
</section>

<section class="thankyou-shell">
    <div class="container">
        <div class="thankyou-card">
            <div class="thankyou-card-main">
                <div class="thankyou-support">
                    <?php echo htmlspecialchars($supportMessage, ENT_QUOTES, 'UTF-8'); ?>
                </div>

                <div class="thankyou-actions">
                    <a class="btn btn-primary btn-lg" href="/our-chefs">Browse Our Chefs</a>
                    <a class="btn btn-secondary btn-lg" href="/">Return Home</a>
                </div>
            </div>

            <?php if ($matchStatus === 'matched' && !empty($matches)): ?>
            <div class="match-section">
                <div class="match-section-header">
                    <div>
                        <h2 class="match-section-title">Top chef matches for your event</h2>
                        <p class="match-section-copy">A quick preview of chefs whose coverage and specialties best align with your request.</p>
                    </div>
                </div>

                <div class="match-grid">
                    <?php foreach ($matches as $match): ?>
                    <?php
                    $profileUrl = trim((string) ($match['profile_url'] ?? ''));
                    $chefName = (string) ($match['name'] ?? 'Chef Match');
                    ?>
                    <?php if ($profileUrl !== ''): ?>
                    <a
                        class="match-card-link"
                        href="<?php echo htmlspecialchars($profileUrl, ENT_QUOTES, 'UTF-8'); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="<?php echo htmlspecialchars('View ' . $chefName . ' profile in a new tab', ENT_QUOTES, 'UTF-8'); ?>"
                    >
                    <?php endif; ?>
                    <article class="match-card">
                        <h3><?php echo htmlspecialchars($chefName, ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p class="match-meta">
                            <?php
                            $cityName = trim((string) ($match['city_name'] ?? ''));
                            echo htmlspecialchars($cityName !== '' ? $cityName : 'Service area confirmed during follow-up', ENT_QUOTES, 'UTF-8');
                            ?>
                        </p>

                        <div class="match-group">
                            <span class="match-group-label">Cuisines</span>
                            <div class="tag-row">
                                <?php echo pf_render_match_tags($match['cuisines'] ?? [], 'Flexible menus'); ?>
                            </div>
                        </div>

                        <div class="match-group">
                            <span class="match-group-label">Dietary support</span>
                            <div class="tag-row">
                                <?php echo pf_render_match_tags($match['dietary_support'] ?? [], 'Custom accommodations'); ?>
                            </div>
                        </div>

                        <div class="match-group">
                            <span class="match-group-label">Areas of expertise</span>
                            <div class="tag-row">
                                <?php echo pf_render_match_tags($match['areas_of_expertise'] ?? [], 'Private dining'); ?>
                            </div>
                        </div>

                        <?php if ($profileUrl !== ''): ?>
                        <p class="match-card-cta">View full chef profile</p>
                        <?php endif; ?>
                    </article>
                    <?php if ($profileUrl !== ''): ?>
                    </a>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <p>
                    <?php
                    if ($matchStatus === 'no_matches') {
                        echo 'No instant automated matches were available for this request, but our team will continue the search and follow up personally.';
                    } elseif ($matchStatus === 'unavailable') {
                        echo 'Live matching was temporarily unavailable, but your request is safely in our system and our team will review it manually.';
                    } else {
                        echo 'We have your request and will follow up soon with the best next steps for your event.';
                    }
                    ?>
                </p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include('include-footer-new.php'); ?>
