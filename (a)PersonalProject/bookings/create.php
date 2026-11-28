
<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    redirect('auth/login.php');
}

$roomId = (int)($_GET['room_id'] ?? $_POST['room_id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT * FROM rooms
    WHERE id = ? AND status = 'available'
    LIMIT 1
");
$stmt->execute([$roomId]);
$room = $stmt->fetch();

if (!$room) {
    http_response_code(404);
    exit('Room not found or unavailable.');
}

$error = '';
$checkIn = $_POST['check_in'] ?? $_GET['check_in'] ?? '';
$checkOut = $_POST['check_out'] ?? $_GET['check_out'] ?? '';
$guests = (int)($_POST['guests'] ?? $_GET['guests'] ?? 1);
$totalPrice = 0;
$nights = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken()) {
        $error = 'Invalid request. Please try again.';
    } else {
        $today = date('Y-m-d');

        $start = DateTime::createFromFormat('!Y-m-d', $checkIn);
        $end = DateTime::createFromFormat('!Y-m-d', $checkOut);

        if (!$start || !$end ||
            $start->format('Y-m-d') !== $checkIn ||
            $end->format('Y-m-d') !== $checkOut ||
            $checkIn < $today ||
            $checkOut <= $checkIn) {

            $error = 'Please select valid check-in and check-out dates.';

        } elseif ($guests < 1 || $guests > (int)$room['capacity']) {
            $error = 'The selected number of guests exceeds room capacity.';

        } else {
            $nights = (int)$start->diff($end)->days;
            $totalPrice = $nights * (float)$room['price'];

            try {
                $pdo->beginTransaction();

                // Lock the room while checking and creating the booking.
                $lock = $pdo->prepare("
                    SELECT id FROM rooms
                    WHERE id = ? AND status = 'available'
                    FOR UPDATE
                ");
                $lock->execute([$roomId]);

                if (!$lock->fetch()) {
                    throw new Exception('This room is no longer available.');
                }

                $check = $pdo->prepare("
                    SELECT id FROM bookings
                    WHERE room_id = ?
                      AND status IN ('pending', 'confirmed')
                      AND check_in < ?
                      AND check_out > ?
                    LIMIT 1
                ");

                $check->execute([$roomId, $checkOut, $checkIn]);

                if ($check->fetch()) {
                    throw new Exception('This room is already booked for the selected dates.');
                }

                $insert = $pdo->prepare("
                    INSERT INTO bookings
                    (user_id, room_id, check_in, check_out, guests, total_price, status)
                    VALUES (?, ?, ?, ?, ?, ?, 'pending')
                ");

                $insert->execute([
                    $_SESSION['user_id'],
                    $roomId,
                    $checkIn,
                    $checkOut,
                    $guests,
                    $totalPrice
                ]);

                $bookingId = $pdo->lastInsertId();

                $pdo->commit();

                redirect('bookings/my-bookings.php');

            } catch (Exception $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                $error = $exception->getMessage();
            }
        }
    }
}

$pageTitle = 'Book a Room | Hotel Bellavista';
include __DIR__ . '/../includes/header.php';
?>

<main class="booking-page">

    <div class="booking-heading">
        <span class="section-subtitle">HOTEL BELLAVISTA</span>
        <h1>Complete Your Booking</h1>
        <p>Choose your dates and prepare for your stay.</p>
    </div>

    <div class="booking-layout">

        <div class="booking-form-card">
            <h2>Your Reservation</h2>

            <?php if ($error): ?>
                <div class="alert error"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="csrf_token"
                       value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="room_id"
                       value="<?= (int)$room['id'] ?>">

                <label>Check-in Date</label>
                <input type="date" name="check_in"
                       min="<?= date('Y-m-d') ?>"
                       value="<?= e($checkIn) ?>" required>

                <label>Check-out Date</label>
                <input type="date" name="check_out"
                       min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                       value="<?= e($checkOut) ?>" required>

                <label>Number of Guests</label>
                <input type="number" name="guests"
                       min="1" max="<?= (int)$room['capacity'] ?>"
                       value="<?= max(1, $guests) ?>" required>

                <button type="submit">Confirm Reservation</button>
            </form>
        </div>

        <div class="booking-summary">
            <img src="<?= BASE_URL ?>img/<?= e($room['image']) ?>"
                 alt="<?= e($room['name']) ?>">

            <div class="booking-summary-content">
                <span class="section-subtitle">YOUR ROOM</span>
                <h2><?= e($room['name']) ?></h2>

                <p><?= e($room['description']) ?></p>

                <div class="summary-row">
                    <span>Price per night</span>
                    <strong>€<?= number_format((float)$room['price'], 2) ?></strong>
                </div>

                <?php if ($checkIn && $checkOut &&
                    $checkOut > $checkIn &&
                    $checkIn >= date('Y-m-d')): ?>

                    <?php
                    $nights = (int)(new DateTime($checkIn))
                        ->diff(new DateTime($checkOut))->days;
                    $totalPrice = $nights * (float)$room['price'];
                    ?>

                    <div class="summary-row">
                        <span>Number of nights</span>
                        <strong><?= $nights ?></strong>
                    </div>

                    <div class="summary-total">
                        <span>Estimated Total</span>
                        <strong>€<?= number_format($totalPrice, 2) ?></strong>
                    </div>
                <?php else: ?>
                    <p>Select your dates to see the estimated total.</p>
                <?php endif; ?>
            </div>
        </div>

    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
