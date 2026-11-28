
<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/app.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Gallery | Hotel Bellavista';
include __DIR__ . '/includes/header.php';
?>

<main>
    <section class="gallery-hero">
        <div>
            <span>EXPLORE BELLAVISTA</span>
            <h1>Our Gallery</h1>
            <p>A glimpse into the Bellavista experience.</p>
        </div>
    </section>

    <section class="gallery-section">
        <div class="gallery-heading">
            <span class="section-subtitle">OUR COLLECTION</span>
            <h2>Moments Worth Remembering</h2>
            <p>Discover the spaces and atmosphere that make Hotel Bellavista special.</p>
        </div>

        <div class="gallery-grid">
            <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=900" alt="Hotel exterior">
            <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=900" alt="Luxury hotel room">
            <img src="https://images.unsplash.com/photo-1575429198097-0414ec08e8cd?w=900" alt="Swimming pool">
            <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=900" alt="Restaurant">
            <img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=900" alt="Spa">
            <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=900" alt="Hotel interior">
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
