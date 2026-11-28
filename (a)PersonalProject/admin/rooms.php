
<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pageTitle = 'Manage Rooms | Hotel Bellavista';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken()) {
        $error = 'Invalid request. Please try again.';
    } else {

        $action = $_POST['action'] ?? '';

        if ($action === 'delete') {

            $id = (int)($_POST['id'] ?? 0);

            $stmt = $pdo->prepare("
                SELECT COUNT(*) FROM bookings
                WHERE room_id = ?
            ");
            $stmt->execute([$id]);

            if ($stmt->fetchColumn() > 0) {
                $error = 'This room has bookings and cannot be deleted.';
            } else {
                $stmt = $pdo->prepare("DELETE FROM rooms WHERE id = ?");
                $stmt->execute([$id]);
                $success = 'Room deleted successfully.';
            }

        } elseif ($action === 'update') {

            $id = (int)($_POST['id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $price = (float)($_POST['price'] ?? 0);
            $capacity = (int)($_POST['capacity'] ?? 0);
            $status = $_POST['status'] ?? '';

            if (
                $id < 1 ||
                $name === '' ||
                $price <= 0 ||
                $capacity < 1 ||
                !in_array($status, ['available', 'unavailable'], true)
            ) {
                $error = 'Please enter valid room information.';
            } else {
                $stmt = $pdo->prepare("
                    UPDATE rooms
                    SET name = ?, description = ?, price = ?,
                        capacity = ?, status = ?
                    WHERE id = ?
                ");

                $stmt->execute([
                    $name,
                    $description,
                    $price,
                    $capacity,
                    $status,
                    $id
                ]);

                $success = 'Room updated successfully.';
            }

        } elseif ($action === 'add') {

            $roomTypeId = (int)($_POST['room_type_id'] ?? 0);
            $roomNumber = trim($_POST['room_number'] ?? '');
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $price = (float)($_POST['price'] ?? 0);
            $capacity = (int)($_POST['capacity'] ?? 0);
            $image = trim($_POST['image'] ?? '');

            if (
                $roomTypeId < 1 ||
                $roomNumber === '' ||
                $name === '' ||
                $price <= 0 ||
                $capacity < 1 ||
                $image === ''
            ) {
                $error = 'Please complete all room fields correctly.';
            } else {

                $stmt = $pdo->prepare("
                    SELECT id FROM room_types WHERE id = ?
                ");
                $stmt->execute([$roomTypeId]);

                if (!$stmt->fetch()) {
                    $error = 'Invalid room category.';
                } else {
                    $stmt = $pdo->prepare("
                        INSERT INTO rooms
                        (room_type_id, room_number, name, description,
                         price, capacity, image, status)
                        VALUES (?, ?, ?, ?, ?, ?, ?, 'available')
                    ");

                    $stmt->execute([
                        $roomTypeId,
                        $roomNumber,
                        $name,
                        $description,
                        $price,
                        $capacity,
                        $image
                    ]);

                    $success = 'Room added successfully.';
                }
            }
        }
    }
}

$rooms = $pdo->query("
    SELECT rooms.*, room_types.name AS category
    FROM rooms
    JOIN room_types ON rooms.room_type_id = room_types.id
    ORDER BY rooms.id DESC
")->fetchAll();

$roomTypes = $pdo->query("
    SELECT id, name FROM room_types ORDER BY id
")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<main class="admin-dashboard">

    <div class="admin-heading">
        <span>HOTEL BELLAVISTA</span>
        <h1>Manage Rooms</h1>
        <p>Add, edit and manage your hotel rooms.</p>
    </div>

    <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert success"><?= e($success) ?></div>
    <?php endif; ?>

    <section class="admin-section">

        <h2>Add New Room</h2>

        <form method="POST" class="admin-form">

            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="action" value="add">

            <label>Room Category</label>
            <select name="room_type_id" required>
                <option value="">Select category</option>
                <?php foreach ($roomTypes as $type): ?>
                    <option value="<?= (int)$type['id'] ?>">
                        <?= e($type['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Room Number</label>
            <input type="text" name="room_number" required>

            <label>Room Name</label>
            <input type="text" name="name" required>

            <label>Description</label>
            <textarea name="description" required></textarea>

            <label>Price per Night (€)</label>
            <input type="number" name="price" min="0.01" step="0.01" required>

            <label>Capacity</label>
            <input type="number" name="capacity" min="1" required>

            <label>Image Filename</label>
            <input type="text" name="image" placeholder="standard-room.jpg" required>

            <button type="submit">Add Room</button>

        </form>

    </section>

    <section class="admin-section">

        <h2>All Rooms</h2>

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Room</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($rooms as $room): ?>
                        <tr>
                            <td><?= e($room['room_number']) ?> - <?= e($room['name']) ?></td>
                            <td><?= e($room['category']) ?></td>
                            <td>€<?= number_format((float)$room['price'], 2) ?></td>
                            <td><?= (int)$room['capacity'] ?></td>
                            <td><?= e(ucfirst($room['status'])) ?></td>
                            <td>

                                <details>
                                    <summary>Edit</summary>

                                    <form method="POST" class="admin-form">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="id" value="<?= (int)$room['id'] ?>">

                                        <label>Name</label>
                                        <input type="text" name="name" value="<?= e($room['name']) ?>" required>

                                        <label>Description</label>
                                        <textarea name="description" required><?= e($room['description']) ?></textarea>

                                        <label>Price</label>
                                        <input type="number" name="price" step="0.01" min="0.01" value="<?= e($room['price']) ?>" required>

                                        <label>Capacity</label>
                                        <input type="number" name="capacity" min="1" value="<?= (int)$room['capacity'] ?>" required>

                                        <label>Status</label>
                                        <select name="status">
                                            <option value="available" <?= $room['status'] === 'available' ? 'selected' : '' ?>>Available</option>
                                            <option value="unavailable" <?= $room['status'] === 'unavailable' ? 'selected' : '' ?>>Unavailable</option>
                                        </select>

                                        <button type="submit">Save Changes</button>
                                    </form>
                                </details>

                                <form method="POST" onsubmit="return confirm('Delete this room?');">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$room['id'] ?>">
                                    <button type="submit">Delete</button>
                                </form>

                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($rooms)): ?>
                        <tr><td colspan="6">No rooms found.</td></tr>
                    <?php endif; ?>

                </tbody>
            </table>
        </div>

    </section>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
