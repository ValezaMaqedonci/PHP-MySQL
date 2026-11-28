
<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/app.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Our Services | Hotel Bellavista';
include __DIR__ . '/includes/header.php';
?>

<main>
    <section class="services-hero">
        <div>
            <span>COMFORT & LUXURY</span>
            <h1>Our Services</h1>
            <p>Everything you need for an unforgettable stay.</p>
        </div>
    </section>

    <section class="services-intro">
        <span class="section-subtitle">EXPERIENCE BELLAVISTA</span>
        <h2>Designed Around Your Comfort</h2>
        <p>Enjoy carefully selected services designed to make your stay relaxing, comfortable and memorable.</p>
    </section>

    <section class="services-grid">
        <article class="service-card">
            <div class="service-icon">01</div>
            <h3>Luxury Accommodation</h3>
            <p>Beautifully designed rooms offering comfort, privacy and a peaceful atmosphere.</p>
        </article>

        <article class="service-card">
            <div class="service-icon">02</div>
            <h3>Swimming Pool</h3>
            <p>Relax and enjoy peaceful moments by our refreshing swimming pool.</p>
        </article>

        <article class="service-card">
            <div class="service-icon">03</div>
            <h3>Restaurant</h3>
            <p>Discover a welcoming dining atmosphere and carefully prepared meals.</p>
        </article>

        <article class="service-card">
            <div class="service-icon">04</div>
            <h3>Wellness & Spa</h3>
            <p>Take time to relax and enjoy a peaceful wellness experience.</p>
        </article>

        <article class="service-card">
            <div class="service-icon">05</div>
            <h3>Free Wi-Fi</h3>
            <p>Stay connected throughout your visit with convenient internet access.</p>
        </article>

        <article class="service-card">
            <div class="service-icon">06</div>
            <h3>Guest Support</h3>
            <p>Our team is available to help with your questions and accommodation needs.</p>
        </article>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
