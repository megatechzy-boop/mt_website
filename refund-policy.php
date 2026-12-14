<?php
require __DIR__ . '/includes/config.php';
$pageMeta = [
    'title' => 'Refund & Cancellation Policy - Mega Techzy',
    'description' => 'When Mega Techzy refunds a payment, how to cancel a monthly package or project, how long a refund takes and how services are delivered.',
    'path' => 'refund-policy',
    'schema_type' => 'WebPage',
    'about' => ['Mega Techzy refund policy', 'cancellation policy', 'service delivery'],
];
$pageSchemas = [breadcrumb_schema([
    ['name' => 'Home', 'path' => ''],
    ['name' => 'Refund & Cancellation Policy', 'path' => 'refund-policy'],
])];
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>
<main id="main" class="agency-inner">
    <section class="page-hero">
        <div class="container narrow">
            <p class="eyebrow">Refunds</p>
            <h1>Refund &amp; Cancellation Policy</h1>
            <p>How to cancel a Mega Techzy service, when you get money back, and how long it takes.</p>
        </div>
    </section>
    <article class="section article">
        <div class="container narrow">
            <p><strong>Last updated: 14 December 2026</strong></p>

            <p><strong>In short:</strong> cancel before we start and you get a full refund. Once a month&rsquo;s work has started, that month is not refunded. Money spent on ads with Meta or Google cannot be refunded by us. Refunds reach you within 5&ndash;7 working days after we approve them.</p>

            <h2>Monthly packages</h2>
            <ul>
                <li><strong>Cancel before the month&rsquo;s work starts</strong> (before we share that month&rsquo;s content calendar or start its work): full refund of that month&rsquo;s fee.</li>
                <li><strong>After the month&rsquo;s work has started:</strong> that month&rsquo;s fee is not refunded, and we finish the month&rsquo;s work as planned.</li>
                <li><strong>To stop a package:</strong> tell us at least 15 days before the next month starts. No further bills are made after that.</li>
                <li><strong>Posts or reels waiting for your photos or videos:</strong> if your material does not reach us in time and they cannot be made that month, they are not carried forward and not refunded (see our <a href="/terms">Terms</a>).</li>
            </ul>

            <h2>One-time projects (websites, branding, videos)</h2>
            <ul>
                <li><strong>Cancelled before work starts:</strong> full refund of the advance.</li>
                <li><strong>Cancelled after work starts:</strong> we keep payment for the work done until that day (shared with you in writing) and refund the rest of the advance. The work done is handed over to you.</li>
                <li><strong>After delivery and your approval:</strong> no refund. We fix any problem with what we delivered, as written in the proposal.</li>
            </ul>

            <h2>What is never refunded by us</h2>
            <ul>
                <li>Ad spend already used on Meta, Google or other platforms. Unused ad balance stays in your own ad account.</li>
                <li>Third-party costs bought for you at your request, such as domains, hosting, paid plugins or stock media, once bought.</li>
            </ul>

            <h2>Payments made twice or by mistake</h2>
            <p>If you paid the same bill twice, or paid more than the bill, the extra amount is refunded in full, or adjusted in your next bill if you prefer.</p>

            <h2>How refunds are paid</h2>
            <ul>
                <li>Refunds go back to the same method you paid with: card, UPI, netbanking or wallet through our payment gateway, or bank transfer to the account you paid from.</li>
                <li>We approve a refund within 2 working days of agreeing it. The money reaches you within 5&ndash;7 working days after that, depending on your bank.</li>
                <li>For an online payment, the gateway&rsquo;s convenience fee is refunded together with the payment when the full payment is refunded.</li>
            </ul>

            <h2>How to cancel or ask for a refund</h2>
            <p>Email <a href="mailto:<?= e(CONTACT_EMAIL); ?>"><?= e(CONTACT_EMAIL); ?></a> or WhatsApp <a href="tel:<?= e(CONTACT_PHONES[0]); ?>">+91 70201 62163</a> with your business name, the bill or receipt number and the reason. We reply within 2 working days.</p>

            <h2>Delivery of services</h2>
            <p>All our services are delivered online: designs, videos, reports and website files are shared by email, WhatsApp, our client app or in your own accounts. Nothing is shipped physically. Delivery dates are the ones in your proposal or monthly content calendar.</p>

            <h2>Contact</h2>
            <p>Mega Techzy (proprietor: <?= e(OWNER_NAME); ?>)<br>
            <?= e(BUSINESS_ADDRESS); ?><br>
            Email: <a href="mailto:<?= e(CONTACT_EMAIL); ?>"><?= e(CONTACT_EMAIL); ?></a></p>
            <p>See also our <a href="/terms">Terms &amp; Conditions</a> and <a href="/privacy-policy">Privacy Policy</a>.</p>
        </div>
    </article>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
