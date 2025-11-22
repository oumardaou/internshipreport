<?php
require_once 'config/db.php';
session_start();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$email || !$password) {
        $errors[] = 'Email and password are required.';
    } else {
        $stmt = $conn->prepare('SELECT id, name, email, password, role FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $name, $email, $hash, $role);
            $stmt->fetch();
            // For admin, allow MD5 check for legacy/test admin
if (password_verify($password, $hash) || ($role === 'admin' && $hash === md5($password))) {
                $_SESSION['user_id'] = $id;
                $_SESSION['name'] = $name;
                $_SESSION['email'] = $email;
                $_SESSION['role'] = $role;
                // Redirect based on role
                if ($role === 'admin') {
                    header('Location: admin/index.php');
                } elseif ($role === 'company') {
                    header('Location: company/index.php');
                } else {
                    header('Location: student/index.php');
                }
                exit;
            } else {
                $errors[] = 'Invalid credentials.';
            }
        } else {
            $errors[] = 'No user found with that email.';
        }
        $stmt->close();
    }
}
?>
<?php include 'templates/header.php'; ?>
<link rel="stylesheet" href="assets/css/auth.css">
<link rel="stylesheet" href="assets/css/icons.css">
<script src="assets/js/auth.js" defer></script>
<section class="auth-section">
    <div class="auth-card shadow-lg">
        <div class="brand">
            <img src="assets/images/logo-light.png" alt="Skills Bridge Logo">
            <span style="font-size:1.4rem;font-weight:700;color:#5f59c3;">Skills Bridge</span>
        </div>
        <h2>Welcome Back!</h2>
        <p>Sign in to access your dashboard</p>
<?php if (isset($_GET['msg']) && $_GET['msg']): ?>
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="uil uil-exclamation-circle"></i> <?php echo htmlspecialchars($_GET['msg']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger fade-in">
                <?php foreach ($errors as $e) echo '<div><i class="uil uil-exclamation-circle"></i> ' . htmlspecialchars($e) . '</div>'; ?>
            </div>
        <?php endif; ?>
        <form method="post" autocomplete="on">
            <div class="form-group icon-input">
                <i class="uil uil-envelope"></i>
                <input type="email" name="email" class="form-control" placeholder="Email address" required autofocus>
            </div>
            <div class="form-group icon-input">
                <i class="uil uil-lock"></i>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 mt-2">Login <i class="uil uil-signin ms-1"></i></button>
        </form>
        <a href="register.php" class="switch-link mt-3">Don't have an account? Register</a>
    </div>
</section>
<?php include 'templates/footer.php'; ?>
