<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-about">
            <a class="footer-wordmark" href="/" aria-label="Mega Techzy home">
                <img src="<?= e(asset_url('images/mega-techzy-logo-460.webp')); ?>" alt="Mega Techzy" width="230" height="72" style="display:block;width:230px;height:auto;object-fit:contain;" loading="lazy">
            </a>
            <p>Premium digital marketing, website development, SEO, paid ads, automation and lead generation for ambitious businesses.</p>
            <span class="footer-availability"><i></i> Available for select projects</span>
        </div>
        <div class="footer-links">
            <h2>Services</h2>
            <a href="/services/website-development">Website Development</a>
            <a href="/services/video-marketing">Video &amp; Reel Marketing</a>
            <a href="/services/social-media">Social Media Management</a>
            <a href="/services/branding">Branding &amp; Graphic Design</a>
            <a href="/services/seo">SEO</a>
            <a href="/services/google-ads">Google Ads</a>
            <a href="/services/lead-generation">Lead Generation</a>
        </div>
        <div class="footer-links">
            <h2>Locations</h2>
            <a href="/locations/mumbai">Mumbai</a>
            <a href="/locations/pune">Pune</a>
            <a href="/locations/nagpur">Nagpur</a>
            <a href="/locations/nashik">Nashik</a>
            <a href="/locations/">All Maharashtra cities</a>
        </div>
        <div class="footer-contact">
            <span class="footer-contact-label">Have an idea?</span>
            <h2>Contact</h2>
            <a href="mailto:<?= e(CONTACT_EMAIL); ?>"><?= e(CONTACT_EMAIL); ?></a>
            <a href="tel:<?= e(CONTACT_PHONES[0]); ?>">+91 70201 62163</a>
            <a href="tel:<?= e(CONTACT_PHONES[1]); ?>">+91 99754 52779</a>
            <address class="footer-address">Solapur, Maharashtra</address>
            <button class="footer-enquiry" type="button" data-open-modal>Start an enquiry <span>&rarr;</span></button>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>&copy; <?= date('Y'); ?> Mega Techzy. All rights reserved.</span>
        <a href="/pricing">Pricing</a>
        <a href="/contact">Contact</a>
        <a href="/careers">Careers</a>
        <a href="/terms">Terms</a>
        <a href="/refund-policy">Refund Policy</a>
        <a href="/privacy-policy">Privacy Policy</a>
        <button class="footer-cookie-link" type="button" data-cookie-settings>Cookie settings</button>
        <a href="/sitemap.xml">Sitemap</a>
    </div>
</footer>

<div class="modal" data-modal hidden>
    <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <button class="modal-close" type="button" data-close-modal aria-label="Close enquiry form">&times;</button>
        <h2 id="modal-title">Get Free SEO & Growth Audit</h2>
        <p>Share your website details and our team will send a custom growth plan within 24 hours.</p>
        <?php $formContext = 'Popup audit enquiry'; include __DIR__ . '/lead-form.php'; ?>
    </div>
</div>


<div class="cookie-banner" data-cookie-banner hidden role="region" aria-label="Cookie choice">
    <p>We use cookies for Google Analytics and Meta (Facebook) ads measurement only if you allow it. Cookies needed for the site and form security are always on. <a href="/privacy-policy#cookies">Privacy Policy</a></p>
    <div class="cookie-banner-actions">
        <button type="button" class="cookie-reject" data-cookie-choice="denied">Reject</button>
        <button type="button" class="cookie-accept" data-cookie-choice="granted">Accept</button>
    </div>
</div>

<?php if (turnstile_keys()['site'] !== ''): ?>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
<?php endif; ?>
<script src="<?= e(asset_url('js/main.js')); ?>" defer></script>
</body>
</html>
