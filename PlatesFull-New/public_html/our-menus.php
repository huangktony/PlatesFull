<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
try { include('include-config.php'); } catch (\Throwable $e) { /* DB not available — page uses hardcoded data */ }

$pageTitle = 'Our Menus | Platesfull';
$pageDescription = 'Explore chef-curated menu experiences — from weekly meal prep to private multi-course dinners.';

$experiences = [
    ['slug'=>'weekly-meal-prep','title'=>'Weekly Meal Prep','desc'=>'Healthy, portioned meals prepped for the week by a personal chef. Tailored to your dietary needs.','price'=>'From $50/person','image'=>$domainName.'/assets/img/experiences/weekly-meal-prep.webp',
     'details'=>['what'=>'5 days of chef-prepared meals, portioned and labeled for easy reheating.','dishes'=>'Grilled chicken bowls, salmon teriyaki, roasted veggie quinoa, turkey meatballs, shrimp stir-fry','dietary'=>'Gluten-free, keto, vegan, and vegetarian options available']],
    ['slug'=>'private-dinner','title'=>'Private Dinner Party','desc'=>'A multi-course dining experience in the comfort of your home. Chef handles everything from grocery shopping to cleanup.','price'=>'From $100/person','image'=>$domainName.'/assets/img/experiences/private-dinner.webp',
     'details'=>['what'=>'3-5 course dinner with wine pairing suggestions. Chef shops, cooks, serves, and cleans.','dishes'=>'Burrata salad, lobster bisque, pan-seared duck breast, truffle risotto, chocolate lava cake','dietary'=>'Fully customizable to any dietary restriction or preference']],
    ['slug'=>'brunch-experience','title'=>'Brunch Experience','desc'=>'Elevate your weekend with a chef-prepared brunch — perfect for gatherings, celebrations, or a lazy Sunday.','price'=>'From $75/person','image'=>$domainName.'/assets/img/experiences/brunch.webp',
     'details'=>['what'=>'Sweet and savory brunch spread with fresh juices and coffee service.','dishes'=>'Eggs Benedict, avocado toast, French toast, smoked salmon platter, fresh fruit tart','dietary'=>'Vegan and gluten-free alternatives available']],
    ['slug'=>'holiday-feast','title'=>'Holiday Feast','desc'=>'Let a chef handle your holiday dinner — Thanksgiving, Christmas, Hanukkah, or any celebration.','price'=>'From $120/person','image'=>$domainName.'/assets/img/experiences/holiday-feast.webp',
     'details'=>['what'=>'Full holiday menu including appetizers, mains, sides, and desserts. Chef manages everything.','dishes'=>'Roasted turkey, honey-glazed ham, mashed potatoes, cranberry sauce, pecan pie','dietary'=>'Customizable for vegetarian, dairy-free, and other preferences']],
];

include('include-header-new.php');
?>

<!-- ─── Hero ─── -->
<section class="hero-menus">
    <div class="hero-menus-bg" style="background-image:url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1600&h=600&fit=crop')" aria-hidden="true"></div>
    <div class="hero-menus-overlay"></div>
    <div class="container hero-menus-inner" style="padding:3rem 1rem">
        <h1 class="page-title" style="color:#fff">Chef-Curated Menu Experiences</h1>
        <p class="page-subtitle" style="color:rgba(255,255,255,0.9)">From casual meal prep to luxury multi-course dinners — all in your home.</p>
    </div>
</section>

<!-- ─── Menu Grid ─── -->
<section class="section">
    <div class="container">
        <div class="menu-experience-grid">
            <?php foreach ($experiences as $exp): ?>
            <a href="/our-menus/<?php echo $exp['slug']; ?>" class="menu-experience-link">
                <div class="card">
                    <div class="menu-experience-image-wrap">
                        <img src="<?php echo $exp['image']; ?>" alt="<?php echo htmlspecialchars($exp['title']); ?>" loading="lazy">
                    </div>
                    <div class="menu-experience-body">
                        <h2 class="menu-experience-title"><?php echo htmlspecialchars($exp['title']); ?></h2>
                        <p class="menu-experience-desc"><?php echo htmlspecialchars($exp['desc']); ?></p>
                        <p class="menu-experience-price"><?php echo $exp['price']; ?></p>
                        <span class="menu-experience-cta">View Details →</span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ─── CTA ─── -->
<section class="cta-banner fade-in-section">
    <div class="container">
        <h2>Ready to book your experience?</h2>
        <p>Tell us about your event and we'll match you with the perfect chef.</p>
        <a href="/customer-enquiry" class="btn btn-lg" style="background:#fff;color:var(--color-accent);font-weight:700;border-radius:var(--radius);padding:0.9rem 2rem">Get a Free Quote</a>
    </div>
</section>

<?php include('include-footer-new.php'); ?>