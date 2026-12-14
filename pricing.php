<?php
require __DIR__ . '/includes/config.php';
$pageMeta = [
    'title' => 'Pricing: Social Media from ₹7,500/Month | Mega Techzy',
    'description' => 'Mega Techzy social media management starts from ₹7,500 per month. See what the starting package includes and how other services are quoted.',
    'path' => 'pricing',
    'schema_type' => 'WebPage',
    'about' => ['social media management price', 'digital marketing packages', 'Mega Techzy pricing'],
];
$pageSchemas = [breadcrumb_schema([
    ['name' => 'Home', 'path' => ''],
    ['name' => 'Pricing', 'path' => 'pricing'],
])];
$included = [
    '4 static posts, 4 carousels and 4 reels every month',
    'Instagram, Facebook, LinkedIn and YouTube',
    'Captions and hashtags for every post',
    'Monthly content calendar, approved by you before we start',
    'Google Business Profile: 4 posts and review replies',
    'Monthly performance report',
];
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>
<main id="main" class="agency-inner">
    <section class="page-hero">
        <div class="container narrow">
            <p class="eyebrow">Pricing</p>
            <h1>Social media packages from ₹7,500 per month</h1>
            <p>All prices are in Indian Rupees (INR). Your final price depends on how many posts and reels you need and which services you add.</p>
        </div>
    </section>
    <section class="section">
        <div class="container two-column">
            <div>
                <p class="eyebrow">Monthly package</p>
                <h2>What ₹7,500 per month includes</h2>
                <p>The starting package covers regular posting on your main platforms. Bigger packages add more posts and reels, content strategy, ads management and strategy calls. We share their price after a short call about your business.</p>
                <p><a class="btn btn-primary" href="/contact">Get your price</a></p>
            </div>
            <div class="check-list">
                <?php foreach ($included as $item): ?>
                    <div><?= icon_svg('check'); ?><span><?= e($item); ?></span></div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <article class="section article">
        <div class="container narrow">
            <h2>Other services</h2>
            <p>These are quoted in INR for each project, in writing, before any work starts:</p>
            <ul>
                <li><a href="/services/website-development">Website development</a></li>
                <li><a href="/services/seo">SEO</a></li>
                <li><a href="/services/google-ads">Google Ads</a> and <a href="/services/meta-ads">Meta Ads</a> management</li>
                <li><a href="/services/branding">Branding and graphic design</a></li>
                <li><a href="/services/video-marketing">Video and reel marketing</a></li>
            </ul>

            <h2>Good to know</h2>
            <ul>
                <li><strong>Billing:</strong> monthly packages are billed on the 1st of each month, in advance.</li>
                <li><strong>Ad spend is separate:</strong> money paid to Meta or Google for your ads is not part of our fee.</li>
                <li><strong>GST:</strong> we are not registered for GST at present, so no GST is charged on our bills.</li>
                <li><strong>Cancelling:</strong> see our <a href="/refund-policy">Refund &amp; Cancellation Policy</a> and <a href="/terms">Terms &amp; Conditions</a>.</li>
            </ul>

            <h2>Contact</h2>
            <p>Mega Techzy (proprietor: <?= e(OWNER_NAME); ?>)<br>
            <?= e(BUSINESS_ADDRESS); ?><br>
            Email: <a href="mailto:<?= e(CONTACT_EMAIL); ?>"><?= e(CONTACT_EMAIL); ?></a><br>
            Phone: <a href="tel:<?= e(CONTACT_PHONES[0]); ?>">+91 70201 62163</a> &middot; <a href="/contact">Contact us</a></p>
        </div>
    </article>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
