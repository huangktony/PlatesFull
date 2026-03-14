<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
try { include('include-config.php'); } catch (\Throwable $e) { /* DB not available — page uses hardcoded data */ }

$pageTitle = 'FAQs | Platesfull';
$pageDescription = 'Find answers to all your questions about booking a personal chef with Platesfull.';

$extraHead = '
<script type="application/ld+json">
{
  "@context":"https://schema.org","@type":"FAQPage",
  "mainEntity":[
    {"@type":"Question","name":"Are the chefs on your platform real professionals?","acceptedAnswer":{"@type":"Answer","text":"Absolutely! We collaborate with professionally trained chefs. Our selection process is rigorous with only around 5% of applicants making the cut."}},
    {"@type":"Question","name":"What is Cook Genie?","acceptedAnswer":{"@type":"Answer","text":"Cook Genies are passionate home cooks and those with professional restaurant and food truck experience."}},
    {"@type":"Question","name":"I have a small kitchen — can the chef cook in it?","acceptedAnswer":{"@type":"Answer","text":"Yes. Our chefs adapt to kitchens of varying sizes and use equipment available in your home."}},
    {"@type":"Question","name":"What is the cancellation and refund policy?","acceptedAnswer":{"@type":"Answer","text":"Cancellations beyond 168 hours: 10% fee. 120-168 hours: 50% fee + actuals. Under 120 hours: no refund."}},
    {"@type":"Question","name":"Is the grocery cost included?","acceptedAnswer":{"@type":"Answer","text":"Groceries are normally not included by default but can be requested during the booking process."}},
    {"@type":"Question","name":"Can I chat with the chef before booking?","acceptedAnswer":{"@type":"Answer","text":"Yes! Use the Message Chef option to ask questions. After booking you communicate directly."}},
    {"@type":"Question","name":"What happens if the chef cancels?","acceptedAnswer":{"@type":"Answer","text":"We find a replacement chef. If not possible we issue a full 100% refund."}},
    {"@type":"Question","name":"Does Platesfull carry insurance?","acceptedAnswer":{"@type":"Answer","text":"All chefs are insured through our partner for up to $5 million in coverage."}},
    {"@type":"Question","name":"How does Platesfull ensure safety?","acceptedAnswer":{"@type":"Answer","text":"We thoroughly vet all chefs through comprehensive background checks and interviews."}},
    {"@type":"Question","name":"Can I book a Chef earlier than 5 days?","acceptedAnswer":{"@type":"Answer","text":"Yes. You can book up to 48 hours in advance though a premium charge may apply."}},
    {"@type":"Question","name":"How do we pay the Chef a tip?","acceptedAnswer":{"@type":"Answer","text":"Tipping is completely optional. We believe chefs should charge what they deserve for their services."}},
    {"@type":"Question","name":"Do you offer party helpers?","acceptedAnswer":{"@type":"Answer","text":"Yes, our party helpers assist with setup, serving, cleaning, and other event tasks."}}
  ]
}
</script>
';

$faqs = [
    ['q' => 'Are the chefs on your platform real professionals?', 'a' => 'Absolutely! We collaborate with a diverse array of professionally trained chefs, each with their own unique culinary journey. Our selection process is rigorous, with only around 5% of applicants making the cut. Our roster includes up-and-coming talents, seasoned veterans, and even Michelin-rated maestros.'],
    ['q' => 'What is Cook Genie?', 'a' => 'Cook Genies encompasses a diverse group of individuals passionate about cooking, ranging from seasoned home cooks to those with professional restaurant and food truck experience. While they may not hold culinary degrees, our home cooks boast extensive experience in preparing delicious meals.'],
    ['q' => 'I have a small kitchen — can the chef cook in it?', 'a' => 'Our chefs are well-versed in adapting to kitchens of varying sizes. Typically, our chefs utilize the equipment available in customers\' homes. If you require additional items, let us know — there may be an extra cost. Once booked, you\'ll communicate directly with your chef through the Platesfull portal.'],
    ['q' => 'What is the cancellation and refund policy?', 'a' => 'Cancellations beyond 168 hours prior: 10% fee. Between 120–168 hours: 50% fee plus actuals incurred by the chef. Under 120 hours: no refund. Rescheduling is at the chef\'s discretion.'],
    ['q' => 'Is the grocery cost included?', 'a' => 'Groceries are normally not included by default. They should be requested during the booking process. Many customers find the overall experience surprisingly affordable — often comparable to dining out at a restaurant but far more personal.'],
    ['q' => 'Can I chat with the chef before booking?', 'a' => 'We greatly encourage customers to engage with our chefs and collaborate on crafting a menu that perfectly suits their preferences. Once your booking is confirmed, you\'ll communicate directly with the chef.'],
    ['q' => 'What happens if the chef cancels?', 'a' => 'If a chef needs to cancel, we\'re committed to finding you a replacement. If that isn\'t possible, we issue a full 100% refund. Payment is only released to the chef after they\'ve successfully catered your event. You have until 12 PM the next day to raise any concerns.'],
    ['q' => 'Does Platesfull carry insurance?', 'a' => 'Yes! All Platesfull chefs are comprehensively insured through our partner, Collective Benefits, for up to $5 million in coverage.'],
    ['q' => 'How does Platesfull ensure safety?', 'a' => 'We thoroughly vet all chefs through comprehensive background checks and interviews. We also provide liability insurance and appropriate support for your peace of mind.'],
    ['q' => 'Can I book a Chef earlier than 5 days?', 'a' => 'Yes. You can book up to 48 hours in advance and even work with the chef for an earlier slot. However, bookings within 48 hours may come with a premium charge.'],
    ['q' => 'How do we pay the Chef a tip?', 'a' => 'At Platesfull, we believe chefs are skilled professionals who price their services based on expertise. Tipping is completely optional and at your discretion.'],
    ['q' => 'Do you offer party helpers?', 'a' => 'Yes! Our party helpers assist with setup, serving, cleaning, and other event tasks — so you can focus on enjoying time with your guests.'],
];

include('include-header-new.php');
?>

<section class="page-header">
    <div class="container">
        <h1 class="page-title">Frequently Asked Questions</h1>
        <p class="page-subtitle">Everything you need to know about booking a personal chef</p>
    </div>
</section>

<section class="section">
    <div class="container container-narrow">
        <div class="faq-list">
            <?php foreach ($faqs as $i => $faq): ?>
            <div class="faq-item card">
                <button type="button" class="faq-question" aria-expanded="false">
                    <span><?php echo htmlspecialchars($faq['q']); ?></span>
                    <span class="faq-icon" aria-hidden="true">+</span>
                </button>
                <div class="faq-answer">
                    <p><?php echo htmlspecialchars($faq['a']); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center;margin-top:2.5rem">
            <p style="font-weight:600;margin-bottom:0.5rem">Still have questions?</p>
            <a href="/customer-enquiry" class="btn btn-primary">Send it to us</a>
        </div>
    </div>
</section>

<?php include('include-footer-new.php'); ?>