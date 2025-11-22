<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
require_once '../templates/header.php';
require_once '../config/db.php';

// Fetch all users
$users = [];
$res = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $users[] = $row;
    }
}
?>

<div class="container py-4">
    <h2>Manage Users</h2>
    <table class="table table-bordered table-striped mt-3">
        <thead>
            <tr>
                <th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $i => $user): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($user['name']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['role']) ?></td>
                <td><?= htmlspecialchars(date('Y-m-d', strtotime($user['created_at']))) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../templates/footer.php'; ?>
