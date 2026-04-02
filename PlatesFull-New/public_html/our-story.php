<?php
include('include-config.php');

$pageTitle = 'Our Story | Platesfull';
$pageDescription = 'Learn how Platesfull started and the mission behind connecting chefs and home cooks with families.';

ob_start();
include('include-gtag.php');
$gtagOutput = ob_get_clean();

$extraHead = $gtagOutput . <<<HTML
<style>
  .story-wrap { padding-bottom: var(--space-3xl); }
  .story-card {
    display: grid;
    gap: clamp(1.5rem, 3vw, 2.5rem);
    grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
    padding: clamp(1.5rem, 3vw, 2.5rem);
  }
  .story-media {
    border-radius: var(--radius-lg);
    overflow: hidden;
    min-height: 320px;
    background: var(--color-border);
  }
  .story-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .story-copy h2 {
    font-family: var(--font-display);
    font-size: clamp(1.8rem, 4vw, 2.4rem);
    margin: 0 0 0.75rem;
  }
  .story-copy p {
    color: var(--color-text-muted);
    line-height: 1.75;
    margin: 0 0 1rem;
  }
  .story-tag {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.45rem 0.9rem;
    border-radius: 999px;
    background: rgba(196, 92, 62, 0.08);
    color: var(--color-accent);
    font-size: 0.82rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    margin-bottom: 1rem;
  }
  @media (max-width: 900px) {
    .story-card { grid-template-columns: 1fr; }
    .story-media { min-height: 260px; }
  }
</style>
HTML;

include('include-header-new.php');
?>

<section class="page-header">
    <div class="container">
        <h1 class="page-title">Our Story</h1>
        <p class="page-subtitle">Why Platesfull exists, and how we’re making chef-led dining more accessible at home.</p>
    </div>
</section>

<section class="section story-wrap">
    <div class="container">
        <article class="card story-card">
            <div class="story-media">
                <img src="<?php echo $domainName; ?>/assets/img/others/chef1.png" alt="Platesfull chef preparing food">
            </div>
            <div class="story-copy">
                <div class="story-tag">Founded in Austin, Texas</div>
                <h2>Welcome to Platesfull</h2>
                <p>Platesfull is a modern platform that connects passionate chefs and skilled home cooks with individuals and families seeking healthy, affordable, and memorable meals prepared in their own kitchens.</p>
                <p>Founded by Sheela Sharon, a well-known Austin real estate entrepreneur, Platesfull began in 2019 after she and her husband saw how difficult it was to find high-quality chef services that felt both personal and accessible.</p>
                <p>The company paused during COVID-19 while Sheela focused on growing her real estate business, but the original idea stayed alive. In 2023, Platesfull was revived with a clearer mission: make it easier for people to access talented culinary professionals while creating meaningful opportunities for chefs and home cooks.</p>
                <p>With a background in marketing, an MBA, and hands-on food business experience through ventures like Sweet Zions Bakehouse, Sheela built Platesfull to be more than a booking site. It is designed as a trusted bridge between culinary talent and the households looking for a better dining experience.</p>
                <p>At its core, Platesfull is about creating memorable meals, supporting independent culinary professionals, and making elevated in-home dining feel practical, welcoming, and personal.</p>
            </div>
        </article>
    </div>
</section>

<?php include('include-footer-new.php'); ?>
