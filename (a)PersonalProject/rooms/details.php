
<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app.php';
require_once __DIR__ . '/../includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    redirect('rooms/index.php');
}

$stmt = $pdo->prepare("
    SELECT rooms.*, room_types.name AS category,
           room_types.description AS category_description
    FROM rooms
    JOIN room_types ON rooms.room_type_id = room_types.id
    WHERE rooms.id = ?
    LIMIT 1
");

$stmt->execute([$id]);
$room = $stmt->fetch();

if (!$room) {
    http_response_code(404);
    exit('Room not found.');
}

$roomImages = [
    'ROOM 1' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1600&q=90',
    'ROOM 2' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=1600&q=90',
    'ROOM 3' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1600&q=90',
    'ROOM 4' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1600&q=90',
];

$roomNumber = strtoupper(trim($room['room_number']));
$roomImage = $roomImages[$roomNumber] ?? BASE_URL . 'img/' . $room['image'];

$pageTitle = $room['name'] . ' | Hotel Bellavista';

include __DIR__ . '/../includes/header.php';
?>

<main class="bellavista-room-details">

    <section class="room-details-hero">
        <div class="room-details-hero-overlay"></div>

        <div class="room-details-hero-content">
            <span>HOTEL BELLAVISTA</span>
            <h1><?= e($room['name']) ?></h1>
            <p>Comfort, elegance and a memorable stay.</p>
        </div>
    </section>

    <section class="room-detail-page">

        <div class="room-detail-image">
            <img
                src="<?= e($roomImage) ?>"
                alt="<?= e($room['name']) ?>"
            >
        </div>

        <div class="room-detail-content">

            <span class="section-subtitle">
                <?= e($room['category']) ?>
            </span>

            <h1><?= e($room['name']) ?></h1>

            <p><?= e($room['description']) ?></p>

            <div class="room-detail-meta">

                <div>
                    <span>Capacity</span>
                    <strong><?= (int)$room['capacity'] ?> Guests</strong>
                </div>

                <div>
                    <span>Room Number</span>
                    <strong><?= e($room['room_number']) ?></strong>
                </div>

                <div>
                    <span>Price per night</span>
                    <strong>€<?= number_format((float)$room['price'], 2) ?></strong>
                </div>

            </div>

            <?php if ($room['status'] === 'available'): ?>

                <a class="room-details-btn"
                   href="<?= BASE_URL ?>bookings/create.php?room_id=<?= (int)$room['id'] ?>">
                    Book This Room <span>→</span>
                </a>

            <?php else: ?>

                <p class="room-unavailable">
                    This room is currently unavailable.
                </p>

            <?php endif; ?>

        </div>

    </section>

    <section class="room-features">
        <h2>Room Features</h2>

        <div class="room-features-grid">
            <p>✓ Spacious and comfortable space</p>
            <p>✓ Free Wi-Fi</p>
            <p>✓ Modern interior design</p>
            <p>✓ Air conditioning</p>
        </div>
    </section>

    <div class="back-to-rooms">
        <a href="<?= BASE_URL ?>rooms/index.php">← Back to all rooms</a>
    </div>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
