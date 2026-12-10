<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/data.php';

$pageMeta = [
    'title' => 'Digital Marketing & Web Development Company in Pune | Mega Techzy',
    'description' => 'Pune-based digital marketing and web development company. SEO, websites, Google Ads and social media marketing for businesses in Pune, Solapur and India.',
    'path' => '',
    'about' => ['Pune', 'digital marketing', 'website development', 'SEO', 'Google Ads', 'social media marketing', 'lead generation'],
];
$pageSchemas = [
    website_schema(),
    faq_schema($homeFaqs),
    breadcrumb_schema([
        ['name' => 'Home', 'path' => ''],
    ]),
];
$industryShowcase = [
    ['name' => 'Manufacturing & B2B', 'image' => 'industry-manufacturing.webp', 'copy' => 'Industrial websites, technical SEO, LinkedIn marketing and lead generation for longer sales cycles.'],
    ['name' => 'Real Estate', 'image' => 'industry-real-estate.webp', 'copy' => 'Performance advertising, landing pages and enquiry campaigns for launches and ongoing inventory.'],
    ['name' => 'Healthcare & Clinics', 'image' => 'industry-healthcare.webp', 'copy' => 'Local SEO, trust-led websites and patient enquiry journeys designed for responsible growth.'],
    ['name' => 'Education', 'image' => 'industry-education.webp', 'copy' => 'Admissions-focused websites, search campaigns and social media for schools and training brands.'],
    ['name' => 'Retail & Ecommerce', 'image' => 'industry-commerce.webp', 'copy' => 'SEO, paid media and conversion-focused shopping experiences built around measurable sales.'],
];
$featuredHomeServiceSlugs = [
    'website-development',
    'video-marketing',
    'social-media',
    'branding',
    'seo',
    'google-ads',
    'lead-generation',
    'analytics',
];
$featuredHomeLocations = [
    'pune' => 'Digital Marketing in Pune',
    'pcmc' => 'Digital Marketing in PCMC',
    'mumbai' => 'Digital Marketing in Mumbai',
    'solapur' => 'Website Development in Solapur',
    'nashik' => 'Digital Marketing in Nashik',
    'nagpur' => 'Digital Marketing in Nagpur',
];
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>
<main id="main" class="agency-home">
    <section class="agency-hero">
        <div class="container agency-hero-grid">
            <div class="agency-hero-copy">
                <p class="agency-kicker"><span></span> Digital marketing, creative and web studio</p>
                <h1>Digital Marketing<br>&amp; Web Development<br><em>Company in Pune</em></h1>
                <p class="agency-lede">Mega Techzy helps businesses generate more enquiries and grow online through SEO, high-performing websites, Google Ads, social media marketing and conversion-focused digital strategies. From local businesses and clinics to manufacturers and growing brands, we build practical digital solutions focused on visibility, leads and measurable business growth.</p>
                <div class="agency-hero-actions">
                    <a class="agency-button agency-button-gold" href="/contact">Get a Free Consultation <?= icon_svg('arrow'); ?></a>
                    <a class="agency-text-link" href="/services/">Explore Our Services <span>&rarr;</span></a>
                </div>
                <div class="agency-hero-footer">
                    <span>Based in Maharashtra</span>
                    <span>Working across India</span>
                </div>
            </div>
            <div class="agency-hero-art" aria-label="Digital growth showcase">
                <div class="hero-orbit hero-orbit-one"></div>
                <div class="hero-orbit hero-orbit-two"></div>
                <div class="hero-growth-core">
                    <span class="hero-core-eyebrow"><i></i> Growth signal</span>
                    <strong>SEO</strong>
                    <span class="hero-core-copy">Organic visibility<br>built to compound</span>
                    <div class="hero-core-trend" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div>
                </div>
                <div class="hero-note hero-note-top"><strong>SEO</strong><span>Visibility</span></div>
                <div class="hero-note hero-note-bottom"><strong>ADS</strong><span>Momentum</span></div>
                <div class="hero-signal"><i></i><i></i><i></i><i></i><i></i></div>
            </div>
        </div>
        <div class="agency-scroll-cue">Scroll to discover <span>&darr;</span></div>
    </section>

    <section class="agency-marquee" aria-label="Mega Techzy capabilities">
        <div class="agency-marquee-track">
            <span>Websites</span><b>*</b><span>SEO</span><b>*</b><span>Paid Media</span><b>*</b><span>Branding</span><b>*</b><span>Automation</span><b>*</b><span>Lead Generation</span><b>*</b>
            <span>Websites</span><b>*</b><span>SEO</span><b>*</b><span>Paid Media</span><b>*</b><span>Branding</span><b>*</b>
        </div>
    </section>

    <section class="agency-statement section">
        <div class="container">
            <p class="agency-kicker dark-kicker"><span></span> The Mega Techzy approach</p>
            <div class="agency-statement-grid">
                <h2>Why Businesses Choose <em>Mega Techzy.</em></h2>
                <div>
                    <p><strong>In short:</strong> Mega Techzy is a Pune-based digital marketing and web development company, working since 2019. We help small and growing businesses in Pune, Pimpri-Chinchwad, Solapur, Nashik and across India get more qualified enquiries through websites, SEO, Google Ads and social media marketing.</p>
                    <ul class="agency-summary-list">
                        <li><strong>Who it is for:</strong> clinics, manufacturers, builders, coaching institutes, retailers and service businesses.</li>
                        <li><strong>What you get:</strong> a website that converts, visibility on Google and Maps, and campaigns measured by real leads.</li>
                        <li><strong>How we work:</strong> founder-led, with a written proposal within 24 hours and clear monthly reporting.</li>
                    </ul>
                    <a class="agency-text-link agency-text-link-dark" href="/about">Meet Mega Techzy <span>&rarr;</span></a>
                </div>
            </div>
        </div>
    </section>

    <section class="agency-work section" id="work">
        <div class="container agency-section-heading">
            <div>
                <p class="agency-kicker"><span></span> Selected work</p>
                <h2>Selected Digital<br><em>Work.</em></h2>
            </div>
                    <a class="agency-button agency-button-outline" href="/contact">Discuss a project <?= icon_svg('arrow'); ?></a>
        </div>
        <div class="container work-grid">
            <article class="work-tile work-tile-wide" data-reveal>
                <img src="<?= e(asset_url('images/mega-techzy-digital-growth-hero.webp')); ?>" alt="Digital growth dashboard and website design" loading="lazy" decoding="async" width="1712" height="960">
                <div class="work-tile-overlay">
                    <p>Digital Growth System</p>
                    <h3>Websites that become the centre of your marketing.</h3>
                    <span>Website development + analytics</span>
                </div>
            </article>
            <article class="work-tile work-tile-brand" data-reveal>
                <div class="work-brand-symbol">MT</div>
                <div class="work-tile-overlay">
                    <p>Brand Direction</p>
                    <h3>Identity with a clear point of view.</h3>
                    <span>Branding + creative strategy</span>
                </div>
            </article>
        </div>
        <div class="container project-intro">
            <p class="agency-kicker"><span></span> Recent client websites</p>
        </div>
        <?php include __DIR__ . '/includes/projects.php'; ?>
    </section>

    <section class="agency-services section">
        <div class="container agency-section-heading">
            <div>
                <p class="agency-kicker dark-kicker"><span></span> What we do</p>
                <h2>Digital Marketing Services<br><em>That Drive Business Growth.</em></h2>
            </div>
            <p class="agency-side-copy">Pick a focused service or connect every channel into one powerful growth engine.</p>
        </div>
        <div class="container agency-service-list">
            <?php $serviceNumber = 1; foreach ($featuredHomeServiceSlugs as $slug): if (!isset($services[$slug])) continue; $service = $services[$slug]; ?>
                <a class="agency-service-row" href="/services/<?= e($slug); ?>" data-reveal>
                    <span class="agency-service-no">0<?= $serviceNumber++; ?></span>
                    <span class="agency-service-icon"><?= icon_svg($service['icon']); ?></span>
                    <h3 class="agency-service-name"><?= e($service['name']); ?></h3>
                    <span class="agency-service-copy"><?= e($service['outcomes'][0]); ?></span>
                    <span class="agency-service-arrow"><?= icon_svg('arrow'); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="container agency-services-foot"><a class="agency-text-link agency-text-link-dark" href="/services/">See all 14 services <span>&rarr;</span></a></div>
    </section>

    <section class="agency-industries section">
        <div class="container agency-section-heading">
            <div>
                <p class="agency-kicker"><span></span> Industries</p>
                <h2>Digital Marketing Solutions<br><em>for Different Industries.</em></h2>
            </div>
            <p class="agency-side-copy light-copy">Every industry needs a different trust story, offer and conversion path. We shape the system around yours.</p>
        </div>
        <div class="container industry-showcase-grid">
            <?php foreach ($industryShowcase as $index => $industry): ?>
                <article class="industry-tile industry-tile-<?= $index + 1; ?>" data-reveal>
                    <img src="<?= e(asset_url('images/' . $industry['image'])); ?>" alt="<?= e($industry['name']); ?> marketing services" loading="lazy" decoding="async" width="1536" height="1024">
                    <div class="industry-tile-overlay">
                        <span>0<?= $index + 1; ?></span>
                        <h3><?= e($industry['name']); ?></h3>
                        <p><?= e($industry['copy']); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="container industry-chip-row">
            <span>Healthcare Software</span><span>Coaching &amp; Wellness</span><span>Non-profit &amp; Trusts</span><span>Events &amp; Venues</span><span>Consulting</span><span>Local Businesses</span>
        </div>
    </section>

    <section class="agency-locations section soft-section">
        <div class="container agency-section-heading">
            <div>
                <p class="agency-kicker dark-kicker"><span></span> Where we work</p>
                <h2>Serving Businesses Across<br><em>Maharashtra.</em></h2>
            </div>
            <p class="agency-side-copy">Our homepage introduces the full digital offering, while dedicated location pages explain the market, services and customer needs relevant to each city.</p>
        </div>
        <div class="container location-grid">
            <?php foreach ($featuredHomeLocations as $slug => $label): if (!isset($locations[$slug])) continue; ?>
                <a href="/locations/<?= e($slug); ?>"><?= e($label); ?> <?= icon_svg('arrow'); ?></a>
            <?php endforeach; ?>
        </div>
        <div class="container agency-services-foot"><a class="agency-text-link agency-text-link-dark" href="/locations/">Explore all service areas <span>&rarr;</span></a></div>
    </section>

    <section class="section">
        <div class="container narrow">
            <p class="eyebrow">Choose the right service</p>
            <h2>Which digital marketing service does your business need?</h2>
            <p>Start with your goal, not with a channel. This table shows where most businesses should begin.</p>
            <div class="article-table-wrap" role="region" aria-label="Which service to choose by business goal" tabindex="0">
                <table class="article-table">
                    <thead>
                        <tr><th scope="col">Your goal</th><th scope="col">Start with</th><th scope="col">Best for</th><th scope="col">When results show</th></tr>
                    </thead>
                    <tbody>
                        <tr><th scope="row">Look credible when customers check you online</th><td><a href="/services/website-development">Website development</a></td><td>New businesses or outdated, slow websites</td><td>At launch, usually 2 to 5 weeks</td></tr>
                        <tr><th scope="row">Get found on Google and Maps without paying per click</th><td><a href="/services/seo">SEO and local SEO</a></td><td>Clinics, local services and B2B suppliers</td><td>Early movement in weeks; competitive terms in 3 to 6 months</td></tr>
                        <tr><th scope="row">Get enquiries quickly</th><td><a href="/services/google-ads">Google Ads</a></td><td>People already searching for your service</td><td>Within days of launch</td></tr>
                        <tr><th scope="row">Reach new customers and build awareness</th><td><a href="/services/social-media">Social media marketing</a> and <a href="/services/meta-ads">Meta Ads</a></td><td>Retail, real estate, education and consumer brands</td><td>Ads within days; organic growth over months</td></tr>
                        <tr><th scope="row">Stop losing leads after they enquire</th><td><a href="/services/whatsapp-marketing">WhatsApp marketing and automation</a></td><td>Businesses with many enquiries and slow follow-up</td><td>As soon as the workflow is live</td></tr>
                    </tbody>
                </table>
            </div>
            <p>Not sure? Most local businesses get the best return from a fast website plus local SEO first, then add Google Ads for quicker leads. Read <a href="/blog/seo-vs-google-ads">SEO vs Google Ads</a> to decide.</p>
        </div>
    </section>

    <section class="agency-process section">
        <div class="container agency-section-heading">
            <div>
                <p class="agency-kicker dark-kicker"><span></span> How it moves</p>
                <h2>Our Digital Marketing<br><em>Process.</em></h2>
            </div>
        </div>
        <div class="container agency-process-grid">
            <?php foreach (['Discover' => 'We review your website, Google visibility, competitors and current lead sources.', 'Define' => 'You get a written plan with priorities, scope, timeline and price.', 'Create' => 'We build the website, pages, campaigns and tracking you approved.', 'Evolve' => 'Monthly reports show leads and rankings, and we improve what works.'] as $number => $copy): ?>
                <article data-reveal>
                    <span><?= str_pad((string) (array_search($number, array_keys(['Discover' => '', 'Define' => '', 'Create' => '', 'Evolve' => ''])) + 1), 2, '0', STR_PAD_LEFT); ?></span>
                    <h3><?= e($number); ?></h3>
                    <p><?= e($copy); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="agency-proof section">
        <div class="container agency-proof-grid">
            <div class="agency-proof-mark" aria-label="Established in 2019">20<span>19</span></div>
            <blockquote>100+ clients served through practical digital strategy, website development and marketing support.<cite>Mega Techzy delivery experience</cite></blockquote>
            <div class="agency-proof-stat"><strong>50+</strong><span>Website, SEO, advertising and automation projects delivered</span></div>
        </div>
    </section>

    <section class="agency-insights section">
        <div class="container agency-section-heading">
            <div>
                <p class="agency-kicker dark-kicker"><span></span> Fresh thinking</p>
                <h2>Digital Marketing<br><em>Insights.</em></h2>
            </div>
            <a class="agency-button agency-button-dark" href="/blog/">View all insights <?= icon_svg('arrow'); ?></a>
        </div>
        <?php if ($blogPosts): ?>
            <div class="container agency-insight-grid">
                <?php foreach (array_slice($blogPosts, 0, 6) as $index => $post): ?>
                    <article data-reveal>
                        <span>0<?= $index + 1; ?> / Insights</span>
                        <h3><a href="/blog/<?= e($post['slug']); ?>"><?= e($post['title']); ?></a></h3>
                        <a href="/blog/<?= e($post['slug']); ?>" aria-label="Read <?= e($post['title']); ?>"><?= icon_svg('arrow'); ?></a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="container"><p class="agency-side-copy">Approved insights are being prepared.</p></div>
        <?php endif; ?>
    </section>

    <section class="section soft-section faq-section">
        <div class="container narrow">
            <p class="eyebrow">FAQs</p>
            <h2>Frequently Asked Questions</h2>
            <?php foreach ($homeFaqs as $faq): ?>
                <details>
                    <summary><?= e($faq['q']); ?></summary>
                    <p><?= e($faq['a']); ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="agency-cta">
        <div class="container agency-cta-inner">
            <p class="agency-kicker"><span></span> Let us build something meaningful</p>
            <h2>Ready to Grow Your<br><em>Business Online?</em></h2>
            <a class="agency-button agency-button-gold" href="/contact">Tell us about your project <?= icon_svg('arrow'); ?></a>
        </div>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
