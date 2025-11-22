<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}
require_once '../config/db.php';

$user_id = $_SESSION['user_id'];
$errors = [];
$success = '';

// Fetch user info
$stmt = $conn->prepare('SELECT name, email, phone, address, bio, gender, dob, profile_image FROM users WHERE id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($name, $email, $phone, $address, $bio, $gender, $dob, $profile_image);
$stmt->fetch();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $bio = trim($_POST['bio']);
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    // Handle profile image upload
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $img_name = basename($_FILES['profile_image']['name']);
        $profile_dir = '../assets/images/profiles/';
        if (!is_dir($profile_dir)) {
            mkdir($profile_dir, 0777, true);
        }
        $target = $profile_dir . $img_name;
        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target)) {
            $profile_image = $img_name;
        } else {
            $errors[] = 'Failed to upload image.';
        }
    }
    // Update user info
    if (empty($errors)) {
        $stmt = $conn->prepare('UPDATE users SET name=?, phone=?, address=?, bio=?, gender=?, dob=?, profile_image=? WHERE id=?');
        $stmt->bind_param('sssssssi', $name, $phone, $address, $bio, $gender, $dob, $profile_image, $user_id);
        if ($stmt->execute()) {
            $success = 'Profile updated successfully!';
        } else {
            $errors[] = 'Failed to update profile.';
        }
        $stmt->close();
    }
}

include '../templates/header.php';
?>

<style>
    .student-sidebar {
        min-height: 100vh;
        background: #f8f9fa;
        border-radius: 1rem;
        box-shadow: 0 2px 12px #5f59c311;
        padding: 2rem 1rem 1rem 1rem;
    }
    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 0.7rem 1rem;
        border-radius: .7rem;
        color: #333;
        font-weight: 500;
        margin-bottom: 8px;
        transition: background .2s, color .2s;
        text-decoration: none;
    }
    .sidebar-link.active, .sidebar-link:hover {
        background: #5f59c3;
        color: #fff !important;
    }
    .sidebar-link i {
        font-size: 1.3rem;
    }
    @media (max-width: 991px) {
        .student-sidebar { border-radius: 0; min-height: auto; padding: 1rem; }
    }
</style>
<div class="container-fluid py-4" style="margin-top:90px;">
    <div class="row justify-content-center">
        <!-- Sidebar -->
        <nav class="col-12 col-md-4 col-lg-3 mb-4 mb-lg-0">
            <div class="student-sidebar d-none d-lg-block">
                <a href="profile.php" class="sidebar-link active"><i class="uil uil-user"></i> Profile</a>
                <a href="applications.php" class="sidebar-link"><i class="uil uil-briefcase"></i> My Applications</a>
                <a href="opportunities.php" class="sidebar-link"><i class="uil uil-search"></i> Browse Opportunities</a>
                <a href="../logout.php" class="sidebar-link text-danger"><i class="uil uil-signout"></i> Logout</a>
            </div>
            <!-- Offcanvas for mobile sidebar -->
            <button class="btn btn-outline-primary d-lg-none mb-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#studentSidebarOffcanvas">
                <i class="uil uil-bars"></i> Menu
            </button>
            <div class="offcanvas offcanvas-start" tabindex="-1" id="studentSidebarOffcanvas">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body">
                    <a href="profile.php" class="sidebar-link active"><i class="uil uil-user"></i> Profile</a>
                    <a href="applications.php" class="sidebar-link"><i class="uil uil-briefcase"></i> My Applications</a>
                    <a href="opportunities.php" class="sidebar-link"><i class="uil uil-search"></i> Browse Opportunities</a>
                    <a href="../logout.php" class="sidebar-link text-danger"><i class="uil uil-signout"></i> Logout</a>
                </div>
            </div>
        </nav>
        <!-- Main Content -->
        <main class="col-12 col-md-8 col-lg-6">
            <div class="bg-white p-4 rounded shadow-sm">
                <h2 class="mb-4 text-center">My Profile</h2>
                <?php if ($success): ?>
                    <div class="alert alert-success"> <?php echo $success; ?> </div>
                <?php endif; ?>
                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $e) echo '<div>' . htmlspecialchars($e) . '</div>'; ?>
                    </div>
                <?php endif; ?>
                <form method="post" enctype="multipart/form-data">
                    <div class="text-center mb-3">
                        <img src="<?php echo $profile_image ? '/skillsbridge.rw/assets/images/profiles/' . htmlspecialchars($profile_image) : '/skillsbridge.rw/assets/images/user-icon.png'; ?>" class="rounded-circle" style="width:90px;height:90px;object-fit:cover;border:3px solid #5f59c3;">
                        <div class="mt-2">
                            <input type="file" name="profile_image" accept="image/*" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($phone); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($address); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bio</label>
                        <textarea name="bio" class="form-control"><?php echo htmlspecialchars($bio); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select">
                            <option value="">Select</option>
                            <option value="male" <?php if ($gender==='male') echo 'selected'; ?>>Male</option>
                            <option value="female" <?php if ($gender==='female') echo 'selected'; ?>>Female</option>
                            <option value="other" <?php if ($gender==='other') echo 'selected'; ?>>Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="dob" class="form-control" value="<?php echo htmlspecialchars($dob); ?>">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update Profile</button>
                </form>
            </div>
        </main>
    </div>
</div>
<?php include '../templates/footer.php'; ?>
