<?php
include('include-config.php');

$pageTitle = 'Privacy Policy | Platesfull';
$pageDescription = 'Learn how Platesfull collects, uses, and protects your personal information.';

ob_start();
include('include-gtag.php');
$gtagOutput = ob_get_clean();

$extraHead = $gtagOutput . <<<HTML
<style>
  .legal-wrap { max-width: 920px; margin: 0 auto; }
  .legal-card { padding: clamp(1.5rem, 3vw, 2.5rem); }
  .legal-meta {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.45rem 0.9rem;
    border-radius: 999px;
    background: rgba(196, 92, 62, 0.08);
    color: var(--color-accent);
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.03em;
    text-transform: uppercase;
    margin-bottom: 1.25rem;
  }
  .policy-content h2,
  .policy-content h3,
  .policy-content h4,
  .policy-content h5,
  .policy-content h6 {
    color: var(--color-text);
    margin-top: 1.5rem;
    margin-bottom: 0.6rem;
  }
  .policy-content h2:first-child { margin-top: 0; }
  .policy-content h2 { font-family: var(--font-display); font-size: clamp(1.45rem, 3vw, 1.9rem); }
  .policy-content h3 { font-size: 1.15rem; }
  .policy-content h4 { font-size: 1.02rem; }
  .policy-content h5 { font-size: 0.98rem; }
  .policy-content h6 { font-size: 0.92rem; }
  .policy-content p,
  .policy-content li {
    color: var(--color-text-muted);
    line-height: 1.72;
  }
  .policy-content ul {
    margin: 0.6rem 0 1rem 1.2rem;
    padding: 0;
  }
  .policy-content li { margin-bottom: 0.45rem; }
</style>
HTML;

include('include-header-new.php');
?>

<section class="page-header">
    <div class="container">
        <h1 class="page-title">Privacy Policy</h1>
        <p class="page-subtitle">How Platesfull collects, uses, shares, and safeguards your information across the platform.</p>
    </div>
</section>

<section class="section">
    <div class="container legal-wrap">
        <article class="card legal-card">
            <div class="legal-meta">Last Updated: September 2024</div>
            <div class="policy-content">
                <h2>I. Introduction</h2>
                <p>This Privacy Policy explains how PlatesFull, LLC ("PlatesFull," "we," "us," or "our") collects, uses, and shares information about you when you use our website (www.PlatesFull.com), mobile application, and other services (collectively, the "Services"). This policy applies to all users of our Services, including clients ("Users"), chefs, and cook genies (collectively, "Chefs").</p>
                <p>We recommend that you read this policy carefully to understand our practices regarding your information and how we treat it.</p>
                <p>When you use PlatesFull, you trust us with your personal data. We're committed to keeping that trust. This notice describes the personal data we collect, how it's used and shared, and your choices regarding this data.</p>
                <p>This policy applies to users of PlatesFull's services globally, including:</p>
                <ul>
                    <li><strong>Clients:</strong> those who request or receive cooking services via their PlatesFull account.</li>
                    <li><strong>Chefs:</strong> those who provide cooking services individually via their PlatesFull account.</li>
                    <li><strong>Cook Genies:</strong> those who provide cooking assistance services via PlatesFull.</li>
                </ul>
                <p>All those subject to this notice are referred to as "users" in this notice.</p>

                <h2>II. Data Collections and Uses</h2>
                <h3>A. The Data We Collect</h3>
                <h5>PlatesFull collects:</h5>
                <h6>1. Data provided by users to PlatesFull, including:</h6>
                <ul>
                    <li><strong>User profile:</strong> name, email, phone number, password, address, profile picture, payment information</li>
                    <li><strong>Chef/Cook Genie profile:</strong> culinary qualifications, work history, languages spoken</li>
                    <li><strong>Identity verification:</strong> government-issued ID, date of birth</li>
                    <li><strong>User-submitted content:</strong> feedback, ratings, support messages</li>
                </ul>
                <h6>2. Data created during use of our services:</h6>
                <ul>
                    <li><strong>Location data</strong></li>
                    <li><strong>Transaction information:</strong> booking details, menus, payments</li>
                    <li><strong>Usage data:</strong> app features or pages viewed, app crashes</li>
                    <li><strong>Device data:</strong> messages between users and chefs</li>
                    <li><strong>Communications data:</strong> messages between users and chefs</li>
                </ul>
                <h6>3. Data from other sources:</h6>
                <ul>
                    <li>Users participating in our referral programs</li>
                    <li>PlatesFull account owners who request services for others</li>
                    <li>Users or others providing information in connection with claims or disputes</li>
                    <li>PlatesFull business partners through which users create or access their account</li>
                    <li>Publicly available sources</li>
                </ul>

                <h3>B. How We Use Data</h3>
                <h5>PlatesFull uses data to:</h5>
                <h6>1. Provide our services, including:</h6>
                <ul>
                    <li>Creating and updating accounts</li>
                    <li>Enabling cooking services and features</li>
                    <li>Processing payments</li>
                    <li>Providing customer support</li>
                </ul>
                <h6>2. Maintain safety and security:</h6>
                <ul>
                    <li>Verifying users' identity</li>
                    <li>Using data to prevent unsafe behavior</li>
                </ul>
                <h6>3. Improve our services:</h6>
                <ul>
                    <li>Performing research and analysis</li>
                    <li>Developing new features</li>
                </ul>
                <h6>4. Personalize user experience:</h6>
                <ul>
                    <li>Customizing content</li>
                    <li>Personalizing recommendations</li>
                </ul>
                <h6>5. Marketing and advertising:</h6>
                <ul>
                    <li>Sending promotions</li>
                    <li>Measuring effectiveness of ads</li>
                </ul>
                <h6>6. Legal proceedings:</h6>
                <ul>
                    <li>Investigating or addressing claims or disputes</li>
                </ul>

                <h2>III. Data Retention and Deletion</h2>
                <h4>PlatesFull uses data to:</h4>
                <h6>1. With other users:</h6>
                <ul>
                    <li>Sharing client's name and booking details with chefs</li>
                    <li>Sharing chef's profile and rating with clients</li>
                </ul>
                <h6>2. With PlatesFull subsidiaries and affiliates</h6>
                <h6>3. With PlatesFull service providers and business partners:</h6>
                <ul>
                    <li>Payment processors</li>
                    <li>Cloud storage providers</li>
                    <li>Marketing partners</li>
                </ul>
                <h6>4. For legal reasons or in the event of a dispute</h6>
                <h6>5. With user's consent</h6>

                <h2>IV. Data Retention and Deletion</h2>
                <p>PlatesFull retains user data for as long as necessary for the purposes described above. Users may request deletion of their account through the PlatesFull app or website. However, certain data may be retained as required by law or for legitimate business purposes.</p>

                <h2>V. Choice and Transparency</h2>
                <h4>PlatesFull provides users ways to access and control their data, including through:</h4>
                <h6>1. Privacy settings</h6>
                <h6>2. Device permissions</h6>
                <h6>3. In-app ratings pages</h6>
                <h6>4. Marketing choices</h6>
                <p>Users can request access to or copies of their data, changes or updates to their accounts, or deletion of their accounts.</p>

                <h2>VI. Updates to this Policy</h2>
                <p>We may occasionally update this notice. If we make significant changes, we will attempt to notify users in advance through the PlatesFull app or through other means, such as email, however, the users should review this policy for updates from time-to-time.</p>

                <h2>VII. Contact</h2>
                <p>Questions, comments, and requests regarding this Privacy Policy are welcomed and should be addressed as provided on PlatesFull Website or App.</p>
            </div>
        </article>
    </div>
</section>

<?php include('include-footer-new.php'); ?>
