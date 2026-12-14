<?php
require __DIR__ . '/includes/config.php';
$pageMeta = [
    'title' => 'Terms & Conditions - Mega Techzy',
    'description' => 'Terms for Mega Techzy services: packages, billing, online payments, client responsibilities, ownership of work, cancellation and governing law.',
    'path' => 'terms',
    'schema_type' => 'WebPage',
    'about' => ['Mega Techzy terms and conditions', 'digital marketing services terms', 'billing and payments'],
];
$pageSchemas = [breadcrumb_schema([
    ['name' => 'Home', 'path' => ''],
    ['name' => 'Terms & Conditions', 'path' => 'terms'],
])];
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>
<main id="main" class="agency-inner">
    <section class="page-hero">
        <div class="container narrow">
            <p class="eyebrow">Terms</p>
            <h1>Terms &amp; Conditions</h1>
            <p>The terms on which Mega Techzy provides its digital marketing, design and website services and takes payments.</p>
        </div>
    </section>
    <article class="section article">
        <div class="container narrow">
            <p><strong>Last updated: 14 December 2026</strong></p>

            <h2>Who we are</h2>
            <p>Mega Techzy is a proprietorship of <?= e(OWNER_NAME); ?>, registered under Udyam (MSME), at <?= e(BUSINESS_ADDRESS); ?> (&ldquo;we&rdquo;, &ldquo;us&rdquo;). These terms apply to everyone who uses www.megatechzy.com or buys our services (&ldquo;you&rdquo;, &ldquo;the client&rdquo;). By paying a bill or accepting a proposal you agree to them.</p>

            <h2>Our services</h2>
            <p>We provide social media management, video and graphic design, SEO, Google and Meta ads management, lead generation and website development. What is included, how many posts or pages, the timeline and the price are written in your proposal or package. Anything not written there is extra work and is quoted separately before we start it.</p>

            <h2>Prices and billing</h2>
            <ul>
                <li><strong>Monthly packages:</strong> billed on the 1st of each month, in advance, and due by the 5th.</li>
                <li><strong>One-time projects</strong> (such as a website): an advance as written in the proposal, the rest on delivery or by the milestones in the proposal.</li>
                <li><strong>Ad spend:</strong> the money paid to Meta, Google or another platform for your ads is separate from our fee. It is paid by you, or billed to you at cost when we pay it for you.</li>
                <li><strong>Taxes:</strong> we are not registered for GST at present, so no GST is charged on our bills. If we register, GST will be added as the law requires and shown on the bill.</li>
            </ul>

            <h2>Online payments</h2>
            <p>You can pay a bill by bank transfer, UPI, or online through our payment gateway Cashfree Payments (card, UPI, netbanking or wallet).</p>
            <ul>
                <li>Payments by <strong>UPI have no extra charge</strong>.</li>
                <li>Payments by <strong>card, netbanking or wallet carry the gateway&rsquo;s convenience fee</strong>, paid by you. The exact fee is shown on the payment page before you pay, and you can switch to UPI to avoid it.</li>
                <li>Card and bank details are entered on the gateway&rsquo;s secure page. We never see or store them.</li>
                <li>Your receipt is issued as soon as the payment is confirmed.</li>
            </ul>

            <h2>Late payment</h2>
            <p>If a bill is unpaid 15 days after its due date, we may pause work, scheduled posts and ads management until it is paid. Paused work restarts after payment and its dates move by the same number of days.</p>

            <h2>What we need from you</h2>
            <ul>
                <li>Correct business details, logos, photos and videos, and the right to let us use them.</li>
                <li>Access to the accounts we manage (such as your Facebook Page, Instagram, Google Business Profile or website hosting).</li>
                <li>Approvals and feedback on time. Delays in approvals move the delivery dates.</li>
            </ul>
            <p>You are responsible for the claims, offers and prices in content you ask us to publish, and for following the laws and platform rules of your industry.</p>

            <h2>Your photos and videos</h2>
            <p>Many posts and reels need photos or videos from you (for example shoots of your place, products, team or customers). If they do not reach us in time for that month&rsquo;s content calendar, the posts and reels that needed them cannot be made in that month. In that case:</p>
            <ul>
                <li>we are not responsible for those posts or reels not being made or published;</li>
                <li>they are <strong>not carried forward</strong> to the next month, and the month&rsquo;s fee is not reduced or refunded for them.</li>
            </ul>
            <p>Where possible we suggest another post that does not need your material, so the month still has content.</p>

            <h2>Results</h2>
            <p>We work to improve reach, rankings and leads, but results depend on many things outside our control, such as platform algorithms, competition and your offer. We do not guarantee a specific ranking, number of leads, followers or sales.</p>

            <h2>Ownership of work</h2>
            <p>Once the work is fully paid, the final designs, videos, website and content we made for you belong to you. We keep the right to use our own tools, templates and know-how, and to show the work in our portfolio unless you ask us in writing not to. Third-party items (stock images, fonts, plugins, themes) stay under their own licences.</p>

            <h2>Confidentiality</h2>
            <p>We keep your business information and account access private and use them only to do the work. Personal data is handled as described in our <a href="/privacy-policy">Privacy Policy</a>.</p>

            <h2>Cancellation and refunds</h2>
            <p>Monthly packages can be stopped with 15 days&rsquo; notice before the next month. Refunds follow our <a href="/refund-policy">Refund &amp; Cancellation Policy</a>.</p>

            <h2>Limit of liability</h2>
            <p>We are not liable for losses caused by third-party platforms (such as account blocks, outages or policy changes by Meta or Google), or for indirect losses such as lost profit. Our total liability for any claim is limited to the fees you paid us for the month in which the issue happened.</p>

            <h2>Governing law</h2>
            <p>These terms are governed by the laws of India. Any dispute will first be discussed in good faith; if it is not settled, the courts at Solapur, Maharashtra have jurisdiction.</p>

            <h2>Changes</h2>
            <p>We may update these terms. The date at the top shows the latest version. The terms in force when you pay a bill apply to that bill.</p>

            <h2>Contact</h2>
            <p>Mega Techzy (proprietor: <?= e(OWNER_NAME); ?>)<br>
            <?= e(BUSINESS_ADDRESS); ?><br>
            Email: <a href="mailto:<?= e(CONTACT_EMAIL); ?>"><?= e(CONTACT_EMAIL); ?></a><br>
            Phone: <a href="tel:<?= e(CONTACT_PHONES[0]); ?>">+91 70201 62163</a></p>
        </div>
    </article>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
