
<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pageTitle = 'Manage Users | Hotel Bellavista';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken()) {
        $error = 'Invalid request.';
    } else {

        $id = (int)($_POST['id'] ?? 0);
        $role = $_POST['role'] ?? '';

        if ($id === (int)$_SESSION['user_id']) {
            $error = 'You cannot change your own role.';
        } elseif (!in_array($role, ['customer', 'admin'], true)) {
            $error = 'Invalid user role.';
        } else {

            $stmt = $pdo->prepare("
                UPDATE users
                SET role = ?
                WHERE id = ?
            ");

            $stmt->execute([$role, $id]);

            $success = 'User role updated successfully.';
        }
    }
}

$users = $pdo->query("
    SELECT id, name, email, role
    FROM users
    ORDER BY id DESC
")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<main class="admin-dashboard">

    <div class="admin-heading">
        <span>HOTEL BELLAVISTA</span>
        <h1>Manage Users</h1>
        <p>View registered customers and administrators.</p>
    </div>

    <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert success"><?= e($success) ?></div>
    <?php endif; ?>

    <section class="admin-section">

        <h2>Registered Users</h2>

        <div class="admin-table-wrapper">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Change Role</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($users as $user): ?>

                        <tr>
                            <td><?= (int)$user['id'] ?></td>
                            <td><?= e($user['name']) ?></td>
                            <td><?= e($user['email']) ?></td>
                            <td><?= e(ucfirst($user['role'])) ?></td>

                            <td>

                                <?php if ((int)$user['id'] !== (int)$_SESSION['user_id']): ?>

                                    <form method="POST">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$user['id'] ?>">

                                        <select name="role">
                                            <option value="customer" <?= $user['role'] === 'customer' ? 'selected' : '' ?>>Customer</option>
                                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                        </select>

                                        <button type="submit">Update</button>
                                    </form>

                                <?php else: ?>

                                    Current Account

                                <?php endif; ?>

                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
