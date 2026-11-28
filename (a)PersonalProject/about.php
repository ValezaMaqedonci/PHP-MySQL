
<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/app.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'About Us | Hotel Bellavista';

include __DIR__ . '/includes/header.php';
?>

<main>

    <section class="about-hero">
        <div class="about-hero-content">
            <h1 style="text-align: center; font-size: 50px">Discover Our Story</h1>
            <p style="text-align: center; font-size: 20px">A place where comfort meets elegance.</p>
        </div>
    </section>

    <section class="about-section">
        <div class="about-image">
            <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=1000"
                 alt="Hotel Bellavista">
        </div>

        <div class="about-content">
            <span class="section-subtitle">ABOUT OUR HOTEL</span>
            <h2>Experience the Beauty of Spain</h2>

            <p>
                Hotel Bellavista is a welcoming destination designed for
                guests who appreciate comfort, elegance and exceptional
                hospitality.
            </p>

            <p>
                Located in beautiful Spain, our hotel offers a relaxing
                atmosphere, thoughtfully designed spaces and services
                that make every stay memorable.
            </p>

            <p>
                Whether you are visiting for a relaxing holiday or a
                special occasion, we are here to make your experience
                unforgettable.
            </p>
        </div>
    </section>

    <section class="about-values">
        <div>
            <h3>Our Mission</h3>
            <p>To provide every guest with comfort, care and a memorable stay.</p>
        </div>

        <div>
            <h3>Our Vision</h3>
            <p>To create a destination where hospitality and elegance come together.</p>
        </div>

        <div>
            <h3>Our Values</h3>
            <p>Quality, respect, attention to detail and exceptional service.</p>
        </div>
    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
