<?php
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

$sessionRole = isset($_SESSION['user_role']) ? strtolower(trim((string)$_SESSION['user_role'])) : '';
$scriptPath = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? ''));
$isAdminFooter = $sessionRole === 'admin'
    || stripos($scriptPath, '/admin/') !== false
    || basename($scriptPath) === 'admin';
?>

<?php if ($isAdminFooter): ?>

    <footer class="site-footer admin-site-footer">
        <div class="footer-bottom">
            <p>
                &copy; <?= date('Y') ?> Hotel Bellavista.
                All rights reserved.
            </p>
        </div>
    </footer>

<?php else: ?>

    <footer class="site-footer">

        <div class="footer-content">

            <div class="footer-brand">
                <h2>hotel bellavista</h2>
                <span>— SPAIN —</span>

                <p>
                    Experience comfort, elegance and unforgettable
                    moments at Hotel Bellavista.
                </p>
            </div>

            <div class="footer-column">
                <h3>Explore</h3>
                <a href="<?= BASE_URL ?>index.php">Home</a>
                <a href="<?= BASE_URL ?>rooms/index.php">Our Rooms</a>
                <a href="<?= BASE_URL ?>about.php">About Us</a>
                <a href="<?= BASE_URL ?>gallery.php">Gallery</a>
            </div>

            <div class="footer-column">
                <h3>Information</h3>
                <a href="<?= BASE_URL ?>services.php">Services</a>
                <a href="<?= BASE_URL ?>contact.php">Contact</a>
                <a href="<?= BASE_URL ?>auth/login.php">My Account</a>
            </div>

            <div class="footer-column">
                <h3>Contact</h3>
                <p>Spain</p>
                <p>info@hotelbellavista.com</p>
                <p>+34 000 000 000</p>
            </div>

        </div>

        <div class="footer-bottom">
            <p>
                &copy; <?= date('Y') ?> Hotel Bellavista.
                All rights reserved.
            </p>
            <p>Designed with elegance in Spain.</p>
        </div>

    </footer>

<?php endif; ?>

<script src="<?= BASE_URL ?>assets/js/script.js"></script>

</body>
</html>
