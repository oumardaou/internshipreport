<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

require_once '../config/db.php';
require_once '../templates/header.php';

$admin_id = $_SESSION['user_id'];
$success = $error = "";

// Fetch admin info
$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($name) || empty($email)) {
        $error = "Name and email are required.";
    } else {
        // Update name and email
        $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?" . (!empty($password) ? ", password = ?" : "") . " WHERE id = ?");
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt->bind_param("sssi", $name, $email, $hashed_password, $admin_id);
        } else {
            $stmt->bind_param("ssi", $name, $email, $admin_id);
        }

        if ($stmt->execute()) {
            $success = "Settings updated successfully.";
            $_SESSION['email'] = $email;
        } else {
            $error = "Failed to update settings.";
        }
    }
}
?>

<div class="container mt-5">
    <h2 class="mb-4">Admin Settings</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" type="text" class="form-control" value="<?= htmlspecialchars($admin['name']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" value="<?= htmlspecialchars($admin['email']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">New Password <small class="text-muted">(Leave blank to keep current)</small></label>
            <input name="password" type="password" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update Settings</button>
    </form>
</div>

<?php require_once '../templates/footer.php'; ?>
