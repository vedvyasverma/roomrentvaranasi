</main>
<footer class="site-footer">
    <div class="container footer-grid footer-grid-mockup">
        <div class="footer-col">
            <a href="<?= e(url('/')) ?>" class="brand brand-footer">
                <span class="brand-mark" aria-hidden="true"><?= brand_logo_svg('dark') ?></span>
                <span class="brand-text">
                    <strong><?= e(SITE_NAME) ?></strong>
                    <small>Rooms, Flats &amp; Houses in Banaras</small>
                </span>
            </a>
            <p class="footer-desc">
                Find Your Perfect Room, Flat or Independent House in Varanasi with verified photos and direct contact.
            </p>
            <div class="footer-social-pills">
                <a href="<?= e(tel_link(CONTACT_PHONE_RAW)) ?>" class="f-pill f-pill-call" title="Call <?= e(CONTACT_PHONE_DISPLAY) ?>" aria-label="Call <?= e(CONTACT_PHONE_DISPLAY) ?>"><?= icon('phone') ?></a>
                <a href="<?= e(whatsapp_link('Namaste! Mujhe Varanasi me room/flat rent par chahiye.')) ?>" target="_blank" rel="noopener nofollow" class="f-pill f-pill-wa" title="WhatsApp Us" aria-label="Chat on WhatsApp"><?= icon('whatsapp') ?></a>
                <?php if (defined('GMB_REVIEW_URL') && GMB_REVIEW_URL !== ''): ?>
                    <a href="<?= e(GMB_REVIEW_URL) ?>" target="_blank" rel="noopener nofollow" class="f-pill f-pill-gmb" title="Review Us on Google" aria-label="Review Room Rent Varanasi on Google"><?= icon('star') ?></a>
                <?php endif; ?>
                <a href="mailto:<?= e(CONTACT_EMAIL) ?>" class="f-pill f-pill-mail" title="Email Us" aria-label="Email <?= e(CONTACT_EMAIL) ?>"><?= icon('mail') ?></a>
            </div>
        </div>

        <div class="footer-col">
            <h2 class="footer-title">Quick Links</h2>
            <ul class="footer-links">
                <li><a href="<?= e(url('/')) ?>">Home</a></li>
                <li><a href="<?= e(url('/rooms/')) ?>">Rooms &amp; Flats</a></li>
                <li><a href="<?= e(landing_url('2bhk-flat')) ?>">2 BHK Flats</a></li>
                <li><a href="<?= e(landing_url('1bhk-flat')) ?>">1 BHK Flats</a></li>
                <li><a href="<?= e(url('/post-property/')) ?>">Post Property</a></li>
                <li><a href="<?= e(url('/blog/')) ?>">Rental Blog</a></li>
                <li><a href="<?= e(url('/about-us/')) ?>">About Us</a></li>
                <li><a href="<?= e(url('/contact/')) ?>">Contact</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h2 class="footer-title">Popular Areas</h2>
            <ul class="footer-links footer-links-2col">
                <?php foreach (active_locality_pages() as $key => $lp): ?>
                    <li><a href="<?= e(landing_url($key)) ?>"><?= e($lp['name']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="footer-col">
            <h2 class="footer-title">Contact Us</h2>
            <ul class="footer-contact">
                <li class="icon-row"><?= icon('phone') ?> <a href="<?= e(tel_link(CONTACT_PHONE_RAW)) ?>"><?= e(CONTACT_PHONE_DISPLAY) ?></a></li>
                <li class="icon-row"><?= icon('mail') ?> <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></li>
                <li class="icon-row"><?= icon('map-pin') ?> <span><?= e(OFFICE_ADDRESS) ?></span></li>
                <li class="icon-row"><?= icon('clock') ?> <span><?= e(OFFICE_HOURS) ?></span></li>
                <?php if (defined('GMB_REVIEW_URL') && GMB_REVIEW_URL !== ''): ?>
                    <li class="icon-row"><?= icon('star') ?> <a href="<?= e(GMB_REVIEW_URL) ?>" target="_blank" rel="noopener nofollow">Google Business Profile</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <span>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</span>
            <span>
                <a href="<?= e(url('/privacy-policy/')) ?>">Privacy Policy</a> &middot;
                <a href="<?= e(url('/disclaimer/')) ?>">Disclaimer</a> &middot;
                <a href="<?= e(url('/terms-and-conditions/')) ?>">Terms &amp; Conditions</a> &middot;
                <a href="<?= e(url('/sitemap.xml')) ?>">Sitemap</a> &middot;
                <a href="<?= e(url('/llms.txt')) ?>">llms.txt</a>
            </span>
        </div>
    </div>
</footer>

<a class="floating-whatsapp" href="<?= e(whatsapp_link('Namaste! Mujhe Varanasi me room/flat rent par chahiye.')) ?>" target="_blank" rel="noopener nofollow" aria-label="Chat on WhatsApp">
    <?= icon('whatsapp') ?>
    <span class="wa-label">WhatsApp</span>
</a>

<script src="<?= e(asset_url('assets/js/app.js')) ?>?v=14" defer></script>
</body>
</html>
