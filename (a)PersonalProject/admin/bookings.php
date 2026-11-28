
<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pageTitle = 'Manage Bookings | Hotel Bellavista';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken()) {
        $error = 'Invalid request.';
    } else {

        $id = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';

        if ($id <= 0 || !in_array($status, ['pending', 'confirmed', 'cancelled'], true)) {
            $error = 'Invalid booking information.';
        } else {

            $check = $pdo->prepare("SELECT id FROM bookings WHERE id = ?");
            $check->execute([$id]);

if (!$check->fetch()) {
    $error = 'Booking not found.';
} else {
    $update = $pdo->prepare("
        UPDATE bookings
        SET status = ?
        WHERE id = ?
    ");

    $update->execute([$status, $id]);

    $success = 'Updated rows: ' . $update->rowCount();
}
        }
    }
}

if (isset($_SESSION['booking_success'])) {
    $success = $_SESSION['booking_success'];
    unset($_SESSION['booking_success']);
}

$bookings = $pdo->query("
    SELECT bookings.*,
           users.name AS customer_name,
           users.email AS customer_email,
           rooms.name AS room_name,
           rooms.room_number
    FROM bookings
    JOIN users ON bookings.user_id = users.id
    JOIN rooms ON bookings.room_id = rooms.id
    ORDER BY bookings.created_at DESC
")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<main class="admin-dashboard">

    <div class="admin-heading">
        <span>HOTEL BELLAVISTA</span>
        <h1>Manage Bookings</h1>
        <p>View and manage customer reservations.</p>
    </div>

    <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert success"><?= e($success) ?></div>
    <?php endif; ?>

    <section class="admin-section">
        <h2>All Reservations</h2>

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Room</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Guests</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Update</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?= e($booking['customer_name']) ?></td>
                            <td><?= e($booking['customer_email']) ?></td>
                            <td><?= e($booking['room_number']) ?> - <?= e($booking['room_name']) ?></td>
                            <td><?= e($booking['check_in']) ?></td>
                            <td><?= e($booking['check_out']) ?></td>
                            <td><?= (int)$booking['guests'] ?></td>
                            <td>€<?= number_format((float)$booking['total_price'], 2) ?></td>
                            <td><?= e(ucfirst($booking['status'])) ?></td>

                            <td>
                                <form method="POST">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                    <input type="hidden" name="id" value="<?= (int)$booking['id'] ?>">

                                    <select name="status">
                                        <option value="pending" <?= $booking['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="confirmed" <?= $booking['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                        <option value="cancelled" <?= $booking['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                    </select>

                                    <button type="submit">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($bookings)): ?>
                        <tr>
                            <td colspan="9">No bookings found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
