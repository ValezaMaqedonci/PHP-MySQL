
<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    redirect('auth/login.php');
}

$pageTitle = 'My Bookings | Hotel Bellavista';

$stmt = $pdo->prepare("
    SELECT bookings.*, rooms.name AS room_name,
           rooms.image AS room_image,
           rooms.room_number
    FROM bookings
    JOIN rooms ON bookings.room_id = rooms.id
    WHERE bookings.user_id = ?
    ORDER BY bookings.created_at DESC
");

$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<main class="my-bookings-page">

    <div class="my-bookings-heading">
        <span class="section-subtitle">YOUR STAYS</span>
        <h1>My Bookings</h1>
        <p>Manage and view your reservations at Hotel Bellavista.</p>
    </div>

    <?php if (empty($bookings)): ?>

        <div class="no-bookings">
            <h2>No bookings yet</h2>
            <p>You haven't made a reservation yet.</p>
            <a class="room-details-btn"
               href="<?= BASE_URL ?>rooms/index.php">
                Explore Rooms
            </a>
        </div>

    <?php else: ?>

        <div class="my-bookings-list">

            <?php foreach ($bookings as $booking): ?>

                <article class="my-booking-card">

                    <img src="<?= BASE_URL ?>img/<?= e($booking['room_image']) ?>"
                         alt="<?= e($booking['room_name']) ?>">

                    <div class="my-booking-content">
                        <span class="booking-status status-<?= e($booking['status']) ?>">
                            <?= e(ucfirst(str_replace('_', ' ', $booking['status']))) ?>
                        </span>

                        <h2><?= e($booking['room_name']) ?></h2>

                        <p>Room: <?= e($booking['room_number']) ?></p>
                        <p>Check-in: <?= e($booking['check_in']) ?></p>
                        <p>Check-out: <?= e($booking['check_out']) ?></p>
                        <p>Guests: <?= (int)$booking['guests'] ?></p>

                        <strong class="booking-price">
                            €<?= number_format((float)$booking['total_price'], 2) ?>
                        </strong>
                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
