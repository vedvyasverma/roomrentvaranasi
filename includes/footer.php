</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-col">
            <a href="<?= e(url('/')) ?>" class="brand brand-footer">
                <span class="brand-mark" aria-hidden="true"><?= brand_logo_svg() ?></span>
                <span class="brand-text">
                    <strong><?= e(SITE_NAME) ?></strong>
                    <small>Rooms, PGs &amp; Flats in Varanasi</small>
                </span>
            </a>
            <p class="footer-desc">
                Room Rent Varanasi helps BHU students, coaching aspirants, working professionals and families find clean, verified rooms and flats for rent across Banaras – with direct owner contact.
            </p>
            <ul class="footer-contact">
                <li class="icon-row"><?= icon('map-pin') ?> <span><?= e(OFFICE_ADDRESS) ?></span></li>
                <li class="icon-row"><?= icon('phone') ?> <a href="<?= e(tel_link(CONTACT_PHONE_RAW)) ?>"><?= e(CONTACT_PHONE_DISPLAY) ?></a></li>
                <li class="icon-row"><?= icon('mail') ?> <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></li>
                <li class="icon-row"><?= icon('clock') ?> <span><?= e(OFFICE_HOURS) ?></span></li>
            </ul>
        </div>

        <div class="footer-col">
            <h2 class="footer-title">Room for Rent by Area</h2>
            <ul class="footer-links footer-links-2col">
                <?php foreach (active_locality_pages() as $key => $lp): ?>
                    <li><a href="<?= e(landing_url($key)) ?>"><?= e(str_starts_with($lp['slug'], 'flat-') ? 'Flat in ' . $lp['name'] : 'Room in ' . $lp['name']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="footer-col">
            <h2 class="footer-title">Popular Searches</h2>
            <ul class="footer-links">
                <?php foreach (active_intent_pages() as $key => $ip): ?>
                    <li><a href="<?= e(landing_url($key)) ?>"><?= e($ip['h1']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="footer-col">
            <h2 class="footer-title">Quick Links &amp; Policies</h2>
            <ul class="footer-links">
                <li><a href="<?= e(url('/rooms/')) ?>">All Rooms for Rent in Varanasi</a></li>
                <li><a href="<?= e(url('/varanasi-areas/')) ?>">Varanasi Area &amp; Rent Guide</a></li>
                <li><a href="<?= e(url('/blog/')) ?>">Varanasi Rental Blog</a></li>
                <li><a href="<?= e(url('/post-property/')) ?>">List Your Room (Free)</a></li>
                <li><a href="<?= e(url('/about-us/')) ?>">About Us</a></li>
                <li><a href="<?= e(url('/contact/')) ?>">Contact Us</a></li>
                <li><a href="<?= e(url('/privacy-policy/')) ?>">Privacy Policy</a></li>
                <li><a href="<?= e(url('/disclaimer/')) ?>">Disclaimer</a></li>
                <li><a href="<?= e(url('/terms-and-conditions/')) ?>">Terms &amp; Conditions</a></li>
                <li><a href="<?= e(url('/sitemap.xml')) ?>">Sitemap (XML)</a> &middot; <a href="<?= e(url('/llms.txt')) ?>">llms.txt</a></li>
            </ul>
            <a class="btn btn-whatsapp btn-sm" style="margin-top: 14px;" href="<?= e(whatsapp_link('Namaste! Room Rent Varanasi se room details chahiye.')) ?>" target="_blank" rel="noopener nofollow">
                <?= icon('whatsapp') ?> Chat on WhatsApp
            </a>
            <?php if (defined('GMB_REVIEW_URL') && GMB_REVIEW_URL !== ''): ?>
                <a class="btn btn-google-review btn-sm" style="margin-top: 8px;" href="<?= e(GMB_REVIEW_URL) ?>" target="_blank" rel="noopener nofollow">
                    <?= icon('star') ?> Review Us on Google
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <span>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</span>
            <span>
                <a href="<?= e(url('/privacy-policy/')) ?>">Privacy Policy</a> &middot;
                <a href="<?= e(url('/disclaimer/')) ?>">Disclaimer</a> &middot;
                <a href="<?= e(url('/terms-and-conditions/')) ?>">Terms</a> &middot;
                <a href="<?= e(url('/sitemap.xml')) ?>">Sitemap</a> &middot;
                <a href="<?= e(url('/robots.txt')) ?>">Robots.txt</a> &middot;
                <a href="<?= e(url('/llms.txt')) ?>">llms.txt</a>
            </span>
        </div>
    </div>
</footer>

<a class="floating-whatsapp" href="<?= e(whatsapp_link('Namaste! Mujhe Varanasi me room/flat rent par chahiye.')) ?>" target="_blank" rel="noopener nofollow" aria-label="Chat on WhatsApp">
    <?= icon('whatsapp') ?>
    <span class="wa-label">WhatsApp</span>
</a>

<script src="<?= e(asset_url('assets/js/app.js')) ?>?v=11" defer></script>
</body>
</html>
