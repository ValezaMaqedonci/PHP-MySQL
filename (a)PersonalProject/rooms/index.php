
<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Our Rooms | Hotel Bellavista';

$checkIn = $_GET['check_in'] ?? '';
$checkOut = $_GET['check_out'] ?? '';
$guests = max(1, (int)($_GET['guests'] ?? 1));

$errors = [];
$rooms = [];

// High-quality room images
$roomImages = [
    'room1' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1600&q=90',
    'room2' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=1600&q=90',
    'room3' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1600&q=90',
    'room4' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1600&q=90',
];

$searching = $checkIn !== '' || $checkOut !== '';

if ($searching) {
    $today = date('Y-m-d');

    if (!$checkIn || !$checkOut) {
        $errors[] = 'Please select both check-in and check-out dates.';
    } elseif ($checkIn < $today || $checkOut <= $checkIn) {
        $errors[] = 'Please select valid dates.';
    }
}

if (!$errors) {
    if ($searching) {
        $sql = "
            SELECT rooms.*, room_types.name AS category
            FROM rooms
            JOIN room_types ON rooms.room_type_id = room_types.id
            WHERE rooms.status = 'available'
              AND rooms.capacity >= ?
              AND NOT EXISTS (
                  SELECT 1
                  FROM bookings
                  WHERE bookings.room_id = rooms.id
                    AND bookings.status IN ('pending', 'confirmed')
                    AND bookings.check_in < ?
                    AND bookings.check_out > ?
              )
            ORDER BY rooms.price ASC
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$guests, $checkOut, $checkIn]);

    } else {
        $stmt = $pdo->query("
            SELECT rooms.*, room_types.name AS category
            FROM rooms
            JOIN room_types ON rooms.room_type_id = room_types.id
            WHERE rooms.status = 'available'
            ORDER BY rooms.price ASC
        ");
    }

    $rooms = $stmt->fetchAll();
}

include __DIR__ . '/../includes/header.php';
?>

<main class="bellavista-rooms">

    <section class="rooms-hero">
        <div class="rooms-hero-overlay"></div>

        <div class="rooms-hero-content">
            <span>HOTEL BELLAVISTA</span>
            <h1>Our Rooms</h1>
            <p>Find your perfect place to relax.</p>
        </div>
    </section>

    <section class="rooms-page">

        <form class="room-search-form" action="index.php" method="GET">

            <div class="search-field">
                <label for="check_in">Check-in</label>
                <input
                    type="date"
                    id="check_in"
                    name="check_in"
                    min="<?= date('Y-m-d') ?>"
                    value="<?= e($checkIn) ?>"
                    required
                >
            </div>

            <div class="search-field">
                <label for="check_out">Check-out</label>
                <input
                    type="date"
                    id="check_out"
                    name="check_out"
                    min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                    value="<?= e($checkOut) ?>"
                    required
                >
            </div>

            <div class="search-field">
                <label for="guests">Guests</label>
                <input
                    type="number"
                    id="guests"
                    name="guests"
                    min="1"
                    max="20"
                    value="<?= $guests ?>"
                    required
                >
            </div>

            <button type="submit">Search Rooms</button>

        </form>

        <div class="rooms-heading">
            <span class="section-subtitle">ACCOMMODATION</span>
            <h2>Choose Your Stay</h2>
            <p>Explore our rooms and find the perfect space for your visit.</p>
        </div>

        <?php foreach ($errors as $message): ?>
            <div class="alert error"><?= e($message) ?></div>
        <?php endforeach; ?>

        <?php if (!$errors && empty($rooms)): ?>
            <div class="no-rooms">
                <h3>No rooms available</h3>
                <p>Try different dates or a smaller number of guests.</p>
            </div>
        <?php endif; ?>

        <div class="rooms-grid">

            <?php foreach ($rooms as $room): ?>

                <?php
                    // Match image using the database filename
                    $imageKey = strtolower(
                        pathinfo($room['image'] ?? '', PATHINFO_FILENAME)
                    );

                    $imageKey = str_replace(' ', '', $imageKey);

                    // Also support room numbers such as ROOM 1
                    $roomNumber = strtolower(
                        str_replace(' ', '', trim($room['room_number'] ?? ''))
                    );

                    $roomImage = $roomImages[$imageKey]
                        ?? $roomImages[$roomNumber]
                        ?? $roomImages['room' . (((int)$room['id'] - 1) % 4 + 1)];
                ?>

                <article class="room-card">

                    <a class="room-card-image"
                       href="<?= BASE_URL ?>rooms/details.php?id=<?= (int)$room['id'] ?>">

                        <img
                            src="<?= e($roomImage) ?>"
                            alt="<?= e($room['name']) ?>"
                            loading="lazy"
                        >

                    </a>

                    <div class="room-card-content">

                        <span class="room-category">
                            <?= e($room['category']) ?>
                        </span>

                        <h3><?= e($room['name']) ?></h3>

                        <p><?= e($room['description']) ?></p>

                        <div class="room-card-info">

                            <span>
                                <?= (int)$room['capacity'] ?> Guests
                            </span>

                            <strong>
                                €<?= number_format((float)$room['price'], 2) ?>
                                <small>/ night</small>
                            </strong>

                        </div>

                        <a class="room-details-btn"
                           href="<?= BASE_URL ?>rooms/details.php?id=<?= (int)$room['id'] ?>">
                            View Details <span>→</span>
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
