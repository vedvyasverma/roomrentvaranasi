<?php
$prefix = base_prefix();
?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-col">
            <a href="<?= e($prefix . 'index.php') ?>" class="brand brand-footer">
                <span class="brand-mark" aria-hidden="true">🏠</span>
                <span class="brand-text">
                    <strong><?= e(SITE_NAME) ?></strong>
                    <small>Rooms, PGs &amp; Flats in Kashi</small>
                </span>
            </a>
            <p class="footer-desc">
                Trusted rental discovery across Varanasi — helping BHU students, coaching aspirants, families, and working professionals find clean, verified stays without hassle.
            </p>
            <div class="footer-badges">
                <span class="pill-dark">✓ Verified Owners</span>
                <span class="pill-dark">✓ Direct Visit Booking</span>
            </div>
        </div>

        <div class="footer-col">
            <h4>Popular Localities</h4>
            <ul class="footer-links">
                <li><a href="<?= e($prefix . 'listings.php?locality=' . urlencode('BHU Lanka')) ?>">Rooms Near BHU Lanka</a></li>
                <li><a href="<?= e($prefix . 'listings.php?locality=' . urlencode('Assi Ghat')) ?>">Studios Near Assi Ghat</a></li>
                <li><a href="<?= e($prefix . 'listings.php?locality=' . urlencode('Durgakund')) ?>">Girls &amp; Boys PG Durgakund</a></li>
                <li><a href="<?= e($prefix . 'listings.php?locality=' . urlencode('Sigra')) ?>">1 BHK Flats in Sigra</a></li>
                <li><a href="<?= e($prefix . 'listings.php?locality=' . urlencode('Mahmoorganj')) ?>">Family Flats Mahmoorganj</a></li>
                <li><a href="<?= e($prefix . 'listings.php?locality=' . urlencode('Ravindrapuri')) ?>">Flats in Ravindrapuri</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Quick Links</h4>
            <ul class="footer-links">
                <li><a href="<?= e($prefix . 'listings.php') ?>">All Available Properties</a></li>
                <li><a href="<?= e($prefix . 'areas.php') ?>">Varanasi Rent &amp; Area Guide</a></li>
                <li><a href="<?= e($prefix . 'post-property.php') ?>">List Your Property (Free)</a></li>
                <li><a href="<?= e($prefix . 'contact.php') ?>">Request Custom Room</a></li>
                <li><a href="<?= e($prefix . 'admin/login.php') ?>">Admin Dashboard</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Varanasi Support Desk</h4>
            <ul class="footer-contact">
                <li>📍 <?= e(OFFICE_ADDRESS) ?></li>
                <li>📞 <a href="tel:<?= e(CONTACT_PHONE_RAW) ?>"><?= e(CONTACT_PHONE_DISPLAY) ?></a></li>
                <li>✉️ <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></li>
                <li>🕒 <?= e(OFFICE_HOURS) ?></li>
            </ul>
            <a class="btn btn-whatsapp btn-sm" style="margin-top: 12px;" href="<?= e(whatsapp_link('Namaste! Room Rent Varanasi se room details chahiye.')) ?>" target="_blank" rel="noopener">
                💬 Chat on WhatsApp
            </a>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <span>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. Built with HTML5 &amp; PHP 8.</span>
            <span>Made for Kashi Residents, Students &amp; Property Owners</span>
        </div>
    </div>
</footer>

<a class="floating-whatsapp" href="<?= e(whatsapp_link('Namaste! Mujhe Varanasi me room/flat rent par chahiye.')) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
    <span>💬</span>
    <span class="wa-label">WhatsApp</span>
</a>

<script src="<?= e($prefix . 'assets/js/app.js') ?>"></script>
</body>
</html>
