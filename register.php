<?php
require_once 'config/db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'student';
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $profile_image = null;

    // Validate required fields
    if (!$name || !$email || !$password) {
        $errors[] = 'Name, email, and password are required.';
    }

    // Handle profile image upload
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = 'assets/images/profiles/';
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $filename = uniqid() . '_' . basename($_FILES['profile_image']['name']);
        $targetFile = $targetDir . $filename;
        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetFile)) {
            $profile_image = $targetFile;
        }
    }

    // Check if email already exists
    $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors[] = 'Email already registered.';
    }
    $stmt->close();

    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (name, email, password, role, phone, address, profile_image, bio, gender, dob) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssssssss', $name, $email, $hashed, $role, $phone, $address, $profile_image, $bio, $gender, $dob);
        if ($stmt->execute()) {
            $new_user_id = $stmt->insert_id;
            $stmt->close();
            // If role is company, insert company record
            if ($role === 'company') {
                $company_name = $name;
                $contact_email = $email;
                $company_phone = $phone;
                $company_address = $address;
                $website = trim($_POST['website'] ?? '');
                $industry = trim($_POST['industry'] ?? '');
                $description = trim($_POST['bio'] ?? '');
                $linkedin = trim($_POST['linkedin'] ?? '');
                $facebook = trim($_POST['facebook'] ?? '');
                $twitter = trim($_POST['twitter'] ?? '');
                $logo = $profile_image;
                $stmt2 = $conn->prepare('INSERT INTO companies (user_id, company_name, industry, address, website, logo, description, contact_email, contact_phone, linkedin, facebook, twitter) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
                $stmt2->bind_param('isssssssssss', $new_user_id, $company_name, $industry, $company_address, $website, $logo, $description, $contact_email, $company_phone, $linkedin, $facebook, $twitter);
                $stmt2->execute();
                $stmt2->close();
            }
            header('Location: login.php?success=1');
            exit;
        } else {
            $errors[] = 'Registration failed. Please try again.';
            $stmt->close();
        }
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
        <h2>Create Account</h2>
        <p>Sign up to get started and access all features</p>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger fade-in">
                <?php foreach ($errors as $e) echo '<div><i class="uil uil-exclamation-circle"></i> ' . htmlspecialchars($e) . '</div>'; ?>
            </div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data" autocomplete="on" id="register-form">
    <!-- Step 1 -->
    <div class="register-step" id="register-step-1">
        <div class="form-group icon-input">
            <i class="uil uil-user"></i>
            <input type="text" name="name" class="form-control" placeholder="Full name" required autofocus>
        </div>
        <div class="form-group icon-input">
            <i class="uil uil-envelope"></i>
            <input type="email" name="email" class="form-control" placeholder="Email address" required>
        </div>
        <div class="form-group icon-input">
            <i class="uil uil-lock"></i>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <div class="form-group icon-input">
            <i class="uil uil-user-check"></i>
            <select name="role" class="form-control" required>
                <option value="student">Student</option>
                <option value="company">Company</option>
            </select>
        </div>
        <button type="button" class="btn btn-primary w-100 mt-2" id="next-step">Next</button>
    </div>
    <!-- Step 2 -->
    <div class="register-step" id="register-step-2" style="display:none">
        <div class="form-group icon-input">
            <i class="uil uil-phone"></i>
            <input type="text" name="phone" class="form-control" placeholder="Phone">
        </div>
        <div class="form-group icon-input">
            <i class="uil uil-location-point"></i>
            <input type="text" name="address" class="form-control" placeholder="Address">
        </div>
        <div class="form-group icon-input">
            <i class="uil uil-comment-alt-dots"></i>
            <textarea name="bio" class="form-control" placeholder="Short bio"></textarea>
        </div>
        <div class="form-group icon-input">
            <i class="uil uil-user"></i>
            <select name="gender" class="form-control">
                <option value="">Gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select>
        </div>
        <div class="form-group icon-input">
            <i class="uil uil-calendar-alt"></i>
            <input type="date" name="dob" class="form-control" placeholder="Date of Birth">
        </div>
        <div class="form-group">
    <label style="font-weight:500;color:#5f59c3;">Profile Image</label>
    <div class="profile-preview" style="position:relative;display:inline-block;">
        <i id="profile-img-icon" class="uil uil-user-circle" style="font-size:62px;color:#bdbdbd;position:absolute;left:12px;top:10px;"></i>
        <img src="" id="profile-img-preview" alt="Preview" style="width:62px;height:62px;border-radius:50%;object-fit:cover;display:none;position:absolute;left:12px;top:10px;">
        <input type="file" name="profile_image" class="form-control" accept="image/*" style="padding-left:80px;min-height:62px;">
    </div>
</div>
        <div class="d-flex justify-content-between">
            <button type="button" class="btn btn-secondary mt-2" id="prev-step">Back</button>
            <button type="submit" class="btn btn-primary mt-2">Register <i class="uil uil-user-plus ms-1"></i></button>
        </div>
    </div>
</form>
        <a href="login.php" class="switch-link mt-3">Already have an account? Login</a>
    </div>
</section>
<?php include 'templates/footer.php'; ?>
