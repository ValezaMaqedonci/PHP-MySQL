
<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pageTitle = 'Admin Dashboard | Hotel Bellavista';

// Dashboard statistics
$totalRooms = (int)$pdo->query("
    SELECT COUNT(*) FROM rooms
")->fetchColumn();

$availableRooms = (int)$pdo->query("
    SELECT COUNT(*) FROM rooms
    WHERE status = 'available'
")->fetchColumn();

$totalBookings = (int)$pdo->query("
    SELECT COUNT(*) FROM bookings
")->fetchColumn();

$pendingBookings = (int)$pdo->query("
    SELECT COUNT(*) FROM bookings
    WHERE status = 'pending'
")->fetchColumn();

$totalUsers = (int)$pdo->query("
    SELECT COUNT(*) FROM users
")->fetchColumn();

$totalRevenue = (float)$pdo->query("
    SELECT COALESCE(SUM(total_price), 0)
    FROM bookings
    WHERE status = 'confirmed'
")->fetchColumn();

// Recent bookings
$recentBookings = $pdo->query("
    SELECT
        bookings.id,
        bookings.check_in,
        bookings.check_out,
        bookings.total_price,
        bookings.status,
        users.name AS customer_name,
        rooms.name AS room_name,
        rooms.room_number
    FROM bookings
    JOIN users ON bookings.user_id = users.id
    JOIN rooms ON bookings.room_id = rooms.id
    ORDER BY bookings.created_at DESC
    LIMIT 5
")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<main class="admin-dashboard">

    <section class="admin-heading">
        <span>HOTEL BELLAVISTA</span>
        <h1>Admin Dashboard</h1>
        <p>
            Welcome back, <?= e($_SESSION['user_name'] ?? 'Admin') ?>.
            Here's what's happening at your hotel.
        </p>
    </section>

    <section class="admin-stats">

        <div class="admin-stat-card">
            <span>Total Rooms</span>
            <h2><?= $totalRooms ?></h2>
            <p>Registered hotel rooms</p>
        </div>

        <div class="admin-stat-card">
            <span>Available Rooms</span>
            <h2><?= $availableRooms ?></h2>
            <p>Currently available</p>
        </div>

        <div class="admin-stat-card">
            <span>Total Bookings</span>
            <h2><?= $totalBookings ?></h2>
            <p>All reservations</p>
        </div>

        <div class="admin-stat-card">
            <span>Pending Bookings</span>
            <h2><?= $pendingBookings ?></h2>
            <p>Awaiting confirmation</p>
        </div>

        <div class="admin-stat-card">
            <span>Total Users</span>
            <h2><?= $totalUsers ?></h2>
            <p>Registered accounts</p>
        </div>

        <div class="admin-stat-card">
            <span>Confirmed Revenue</span>
            <h2>€<?= number_format($totalRevenue, 2) ?></h2>
            <p>From confirmed bookings</p>
        </div>

    </section>

    <section class="admin-section">

        <div class="admin-section-heading">
            <div>
                <span class="section-subtitle">ADMINISTRATION</span>
                <h2>Manage Your Hotel</h2>
            </div>
        </div>

        <div class="admin-management-grid">

            <a href="<?= BASE_URL ?>admin/rooms.php"
               class="admin-management-card">

                <span class="admin-card-icon">01</span>
                <h3>Manage Rooms</h3>
                <p>
                    Add new rooms, update room information,
                    prices and availability.
                </p>
                <span class="admin-card-link">Manage Rooms →</span>

            </a>

            <a href="<?= BASE_URL ?>admin/bookings.php"
               class="admin-management-card">

                <span class="admin-card-icon">02</span>
                <h3>Manage Bookings</h3>
                <p>
                    Review customer reservations and
                    update their booking status.
                </p>
                <span class="admin-card-link">View Bookings →</span>

            </a>

            <a href="<?= BASE_URL ?>admin/users.php"
               class="admin-management-card">

                <span class="admin-card-icon">03</span>
                <h3>Manage Users</h3>
                <p>
                    View registered accounts and
                    manage customer and admin roles.
                </p>
                <span class="admin-card-link">View Users →</span>

            </a>

        </div>

    </section>

    <section class="admin-section">

        <div class="admin-section-heading">
            <div>
                <span class="section-subtitle">LATEST ACTIVITY</span>
                <h2>Recent Bookings</h2>
            </div>

            <a href="<?= BASE_URL ?>admin/bookings.php"
               class="admin-view-all">
                View All →
            </a>
        </div>

        <div class="admin-table-wrapper">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Room</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Total Price</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($recentBookings as $booking): ?>

                        <tr>
                            <td><?= e($booking['customer_name']) ?></td>

                            <td>
                                <?= e($booking['room_number']) ?>
                                - <?= e($booking['room_name']) ?>
                            </td>

                            <td><?= e($booking['check_in']) ?></td>

                            <td><?= e($booking['check_out']) ?></td>

                            <td>
                                €<?= number_format(
                                    (float)$booking['total_price'],
                                    2
                                ) ?>
                            </td>

                            <td>
                                <span class="booking-status status-<?= e($booking['status']) ?>">
                                    <?= e(ucfirst($booking['status'])) ?>
                                </span>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                    <?php if (empty($recentBookings)): ?>
                        <tr>
                            <td colspan="6">
                                No bookings available yet.
                            </td>
                        </tr>
                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

    <section class="admin-footer">
        <p>
            Hotel Bellavista Administration
            <span>·</span>
            <?= date('Y') ?>
        </p>
    </section>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
