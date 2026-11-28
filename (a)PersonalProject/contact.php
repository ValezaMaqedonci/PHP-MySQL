
<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/app.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Contact Us | Hotel Bellavista';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $error = 'Invalid request. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if ($name === '' || $email === '' || $subject === '' || $message === '') {
            $error = 'Please complete all fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO contact_messages (name, email, subject, message)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->execute([$name, $email, $subject, $message]);

            $success = 'Thank you for contacting Hotel Bellavista. Your message has been received.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<main>
    <section class="contact-hero">
        <div>
            <span>WE ARE HERE FOR YOU</span>
            <h1>Get In Touch</h1>
            <p>We would love to hear from you.</p>
        </div>
    </section>

    <section class="contact-section">
        <div class="contact-info">
            <span class="section-subtitle">CONTACT BELLAVISTA</span>
            <h2>Let's Start a Conversation</h2>
            <p>Have a question or need assistance? Send us a message and our team will be happy to help.</p>

            <div class="contact-detail">
                <h3>Location</h3>
                <p>Spain</p>
            </div>

            <div class="contact-detail">
                <h3>Email</h3>
                <p>info@hotelbellavista.com</p>
            </div>

            <div class="contact-detail">
                <h3>Reception</h3>
                <p>Available to assist our guests.</p>
            </div>
        </div>

        <div class="contact-form-card">
            <h2>Send Us a Message</h2>

            <?php if ($error): ?>
                <div class="alert error"><?= e($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert success"><?= e($success) ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

                <label>Your Name</label>
                <input type="text" name="name" maxlength="100" required>

                <label>Email Address</label>
                <input type="email" name="email" maxlength="150" required>

                <label>Subject</label>
                <input type="text" name="subject" maxlength="150" required>

                <label>Your Message</label>
                <textarea name="message" rows="6" maxlength="5000" required></textarea>

                <button type="submit">Send Message</button>
            </form>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
