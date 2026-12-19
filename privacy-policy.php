<?php
require __DIR__ . '/includes/config.php';
$pageMeta = [
    'title' => 'Privacy Policy - Mega Techzy',
    'description' => 'How Mega Techzy collects, uses, keeps and protects personal data from this website under India\'s DPDP Act, and how to use your rights.',
    'path' => 'privacy-policy',
    'schema_type' => 'WebPage',
    'about' => ['Mega Techzy privacy policy', 'Digital Personal Data Protection Act 2023', 'website enquiries', 'cookies and consent'],
];
$pageSchemas = [breadcrumb_schema([
    ['name' => 'Home', 'path' => ''],
    ['name' => 'Privacy Policy', 'path' => 'privacy-policy'],
])];
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>
<main id="main" class="agency-inner">
    <section class="page-hero">
        <div class="container narrow">
            <p class="eyebrow">Privacy</p>
            <h1>Privacy Policy</h1>
            <p>What personal data Mega Techzy collects through this website, why, how long we keep it, and how you can use your rights under India's Digital Personal Data Protection Act, 2023 (DPDP Act).</p>
        </div>
    </section>
    <article class="section article">
        <div class="container narrow">
            <p><strong>Last updated: 19 December 2026</strong></p>

            <p><strong>In short:</strong> we collect the details you type into our enquiry form only to reply to you, with your consent. We do not sell your data. Analytics and ads cookies run only if you click Accept. We keep enquiry details for up to 2 years. You can ask us to see, correct or delete your data at any time by writing to <a href="mailto:<?= e(CONTACT_EMAIL); ?>"><?= e(CONTACT_EMAIL); ?></a>.</p>

            <h2>Who we are</h2>
            <p>Mega Techzy, a proprietorship of <?= e(OWNER_NAME); ?>, <?= e(BUSINESS_ADDRESS); ?> (&ldquo;we&rdquo;, &ldquo;us&rdquo;) runs www.megatechzy.com and decides how the personal data collected here is used. Under the DPDP Act we are the Data Fiduciary for this data.</p>

            <h2>What we collect</h2>
            <ul>
                <li><strong>Enquiry form:</strong> your name, phone number, email address, company name (optional), the service you are interested in, your message, and which page the form was on.</li>
                <li><strong>Paid Instagram audit (&#8377;499):</strong> on the audit form you give your name, WhatsApp number, Instagram ID, business type, marketing budget and when you want to start. We also look at your public Instagram profile and posts to write the audit. We never ask for your Instagram password.</li>
                <li><strong>Your consent:</strong> the date and version of this policy you agreed to when you sent the form.</li>
                <li><strong>Security data:</strong> to block spam and abuse, our server briefly uses your IP address. Cloudflare Turnstile, our &ldquo;I am human&rdquo; check, may also process your IP address and browser details.</li>
                <li><strong>Analytics and ads data, only if you click Accept:</strong> pages visited, device and browser type, approximate location and actions such as sending an enquiry, through Google Analytics and the Meta (Facebook) Pixel.</li>
            </ul>
            <p>We do not ask for passwords, payment details, government ID numbers or health information on this website. Please do not put such details in the message box.</p>

            <h2>Why we use it</h2>
            <ul>
                <li>To reply to your enquiry by phone, WhatsApp or email, understand your needs and send you a proposal.</li>
                <li>If you buy the Instagram audit: to prepare it, send it to you on WhatsApp, have one call with you about it, and handle a refund if you ask for one.</li>
                <li>To keep a record of enquiries in our internal customer management system (CRM), so the right team member follows up.</li>
                <li>To protect the website and form from spam, fraud and abuse.</li>
                <li>If you accept cookies: to measure website visits and the results of our own advertising.</li>
            </ul>
            <p>We use your data only for these purposes. We do not sell or rent it, and we do not add you to marketing lists unless you ask us to.</p>

            <h2>Your consent</h2>
            <p>We use the data you type into the form because you agree to it: the form cannot be sent without ticking the consent box. Analytics and ads cookies are used only after you click Accept on the cookie banner. You can withdraw consent at any time, as easily as you gave it: email <a href="mailto:<?= e(CONTACT_EMAIL); ?>"><?= e(CONTACT_EMAIL); ?></a> to stop us using your enquiry details, or use <button class="footer-cookie-link" type="button" data-cookie-settings>Cookie settings</button> to change your cookie choice. Withdrawing consent does not affect what was done before you withdrew it.</p>

            <h2 id="cookies">Cookies</h2>
            <ul>
                <li><strong>Always on (needed):</strong> a session cookie that keeps the enquiry form secure. Cloudflare Turnstile may also set cookies needed for its security check.</li>
                <li><strong>Only after Accept:</strong> Google Analytics cookies (such as <code>_ga</code>) and Meta Pixel cookies (such as <code>_fbp</code>).</li>
            </ul>
            <p>If you click Reject, or make no choice, Google Analytics and the Meta Pixel do not load. Your choice is saved in your browser and you can change it any time with &ldquo;Cookie settings&rdquo; at the bottom of every page.</p>

            <h2>Who we share it with</h2>
            <p>We share only what each service needs to do its job for us:</p>
            <ul>
                <li><strong>Our web host</strong>, which stores the website, the enquiry records and our CRM.</li>
                <li><strong>FormSubmit</strong> (formsubmit.co), which delivers your enquiry to our email inbox, and <strong>our email provider</strong>.</li>
                <li><strong>Cloudflare</strong>, for the Turnstile spam check.</li>
                <li><strong>Meta (WhatsApp)</strong>, if we reply to you on WhatsApp.</li>
                <li><strong>Cashfree Payments</strong>, our payment gateway, when a client pays a bill or buys the Instagram audit online. For the audit we give Cashfree your name and phone number to make the payment. Card, UPI and bank details are typed on Cashfree's secure page; we never see or store them, we only get the payment status, amount and reference.</li>
                <li><strong>Google and Meta</strong>, only if you click Accept on the cookie banner.</li>
            </ul>
            <p>Some of these services may process data outside India. We may also disclose data when the law requires it, or to protect our rights or someone's safety.</p>

            <h2>How long we keep it</h2>
            <ul>
                <li><strong>Enquiry details:</strong> up to 2 years after we receive them, then deleted. The website's own copy is deleted automatically.</li>
                <li><strong>Instagram audit details:</strong> up to 2 years after the audit, then deleted. Payment records are kept for as long as tax and accounting law requires.</li>
                <li><strong>If you become our client:</strong> for as long as we work together, and afterwards for as long as tax and accounting law requires.</li>
                <li><strong>Spam and security logs:</strong> 30 days. Rate-limit records: 1 day.</li>
                <li><strong>Analytics data:</strong> as set in Google Analytics and Meta, and only if you clicked Accept.</li>
            </ul>
            <p>If you withdraw consent or ask us to delete your data, we delete it sooner, unless a law requires us to keep it.</p>

            <h2>How we protect it</h2>
            <p>The website uses HTTPS. Enquiry files cannot be opened from the web. Our CRM needs a login, and each salesperson sees only the enquiries given to them. If a personal data breach happens, we will inform the people affected and the Data Protection Board of India as the law requires.</p>

            <h2>Your rights</h2>
            <p>Under the DPDP Act you can ask us to:</p>
            <ul>
                <li>tell you what personal data of yours we have, how we use it, and who we shared it with;</li>
                <li>correct, complete or update your data;</li>
                <li>delete your data, unless a law requires us to keep it;</li>
                <li>stop using your data, by withdrawing consent;</li>
                <li>answer a complaint through our Grievance Officer;</li>
                <li>let a person you nominate use these rights if you die or cannot act yourself.</li>
            </ul>
            <p>To use any of these rights, email <a href="mailto:<?= e(CONTACT_EMAIL); ?>"><?= e(CONTACT_EMAIL); ?></a> from the email address or with the phone number you gave us, so we can confirm it is you. We will reply as soon as we can, and within 30 days.</p>

            <h2>Grievance Officer</h2>
            <p>For a complaint or question about your personal data, contact our Grievance Officer:<br>
            <?= e(OWNER_NAME); ?>, Grievance Officer, Mega Techzy, <?= e(BUSINESS_ADDRESS); ?><br>
            Email: <a href="mailto:<?= e(CONTACT_EMAIL); ?>"><?= e(CONTACT_EMAIL); ?></a></p>
            <p>If you are not satisfied with our reply, you can complain to the Data Protection Board of India.</p>

            <h2>Children</h2>
            <p>This website and its enquiry form are meant for adults. Please do not send an enquiry if you are under 18. If we learn that we received a child's data without a parent's consent, we will delete it.</p>

            <h2>Links and changes</h2>
            <p>Our pages link to other websites, such as our clients' websites. Their privacy practices are their own. We may update this policy when our website, services or the law change. The date at the top shows the latest version. If a change affects how we use data you already gave us, we will ask for your consent again where the law requires it.</p>
        </div>
    </article>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
