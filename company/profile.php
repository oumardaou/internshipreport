<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'company') {
    header('Location: ../login.php');
    exit;
}
require_once '../config/db.php';
$user_id = $_SESSION['user_id'];

// Handle form submission for updating company profile
$success = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_name = trim($_POST['company_name'] ?? '');
    $industry = trim($_POST['industry'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $website = trim($_POST['website'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $contact_email = trim($_POST['contact_email'] ?? '');
    $contact_phone = trim($_POST['contact_phone'] ?? '');
    $linkedin = trim($_POST['linkedin'] ?? '');
    $facebook = trim($_POST['facebook'] ?? '');
    $twitter = trim($_POST['twitter'] ?? '');
    $logo_path = null;
    // Handle logo upload
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '', $_FILES['logo']['name']);
        $target_dir = '../assets/images/companies/';
        $target_path = $target_dir . $filename;
        if (move_uploaded_file($_FILES['logo']['tmp_name'], $target_path)) {
            $logo_path = 'assets/images/companies/' . $filename;
        } else {
            $error = 'Failed to upload logo.';
        }
    }
    if (!$error) {
        // Update companies table with all fields
        $sql = "UPDATE companies SET company_name=?, industry=?, address=?, website=?, description=?, contact_email=?, contact_phone=?, linkedin=?, facebook=?, twitter=?";
        $params = [$company_name ?: null, $industry ?: null, $address ?: null, $website ?: null, $description ?: null, $contact_email ?: null, $contact_phone ?: null, $linkedin ?: null, $facebook ?: null, $twitter ?: null];
        if ($logo_path) {
            $sql .= ", logo=?";
            $params[] = $logo_path;
        }
        $sql .= " WHERE user_id=?";
        $params[] = $user_id;
        // Build types string (all s except last param is i)
        $types = str_repeat('s', count($params) - 1) . 'i';
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $success = $stmt->execute();
        $stmt->close();
        if ($success) {
            header('Location: profile.php?success=1');
            exit;
        } else {
            $error = 'Failed to update company profile.';
        }
    }
}
// Fetch all company info from both companies and users tables
$stmt = $conn->prepare('SELECT c.company_name, c.industry, c.address, c.website, c.logo, c.description, c.contact_email, c.contact_phone, c.linkedin, c.facebook, c.twitter, u.name, u.email, u.phone, u.address, u.profile_image, u.bio, u.linkedin, u.facebook, u.twitter FROM companies c JOIN users u ON c.user_id = u.id WHERE c.user_id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($company_name, $industry, $address, $website, $logo, $description, $contact_email, $contact_phone, $linkedin, $facebook, $twitter, $user_name, $user_email, $user_phone, $user_address, $profile_image, $bio, $user_linkedin, $user_facebook, $user_twitter);
$stmt->fetch();
$stmt->close();
// Prefer company fields, fallback to user fields if company fields are empty
$company_name = $company_name ?: $user_name;
$contact_email = $contact_email ?: $user_email;
$contact_phone = $contact_phone ?: $user_phone;
$address = $address ?: $user_address;
$linkedin = $linkedin ?: $user_linkedin;
$facebook = $facebook ?: $user_facebook;
$twitter = $twitter ?: $user_twitter;
$display_logo = $logo ? ('/' . ltrim($logo, '/')) : ($profile_image ? ('/' . ltrim($profile_image, '/')) : '/skillsbridge.rw/assets/images/company-default.png');
include '../templates/header.php';
?>
<style>
.profile-card { background: #fff; border-radius: 1.3rem; box-shadow: 0 4px 24px #5f59c320; padding: 2.3rem 2rem; max-width: 650px; margin: 2rem auto; }
.profile-logo { width: 90px; height: 90px; object-fit: cover; border-radius: 50%; border: 3px solid #5f59c3; box-shadow: 0 2px 8px #5f59c344; margin-bottom: 1.1rem; }
.profile-form label { font-weight: 500; }
.profile-form input, .profile-form textarea { border-radius: .7rem; }
.profile-form .form-control:focus { box-shadow: 0 0 0 2px #5f59c344; border-color: #5f59c3; }
.btn-primary { background: #5f59c3; border: none; border-radius: .7rem; }
</style>
<style>
    .dashboard-center-wrapper { display: flex; justify-content: center; align-items: flex-start; min-height: 80vh; position: relative; }
    .company-sidebar { position: sticky; top: 100px; padding: 2rem 1.2rem 1.2rem 1.2rem; background: #fff; border-radius: 1.2rem; box-shadow: 0 4px 24px 0 #5f59c320; min-width: 230px; z-index: 2; }
    .sidebar-link { display: flex; align-items: center; gap: 10px; padding: 0.75rem 1.2rem; border-radius: .9rem; color: #333; font-weight: 500; margin-bottom: 10px; transition: background .2s, color .2s, transform .18s; text-decoration: none; font-size: 1.07rem; }
    .sidebar-link.active, .sidebar-link:hover { background: #5f59c3; color: #fff !important; transform: translateX(5px) scale(1.03); }
    .sidebar-link i { font-size: 1.35rem; opacity: 0.93; }
    .dashboard-divider { display: none; }
    @media (min-width: 992px) { .dashboard-divider { display: block; width: 2px; background: linear-gradient(180deg, #e5e7f6 0%, #f5f6fa 100%); min-height: 420px; margin: 0 2.5rem 0 2.5rem; border-radius: 10px; } }
    .profile-card { background: #fff; border-radius: 1.3rem; box-shadow: 0 4px 24px #5f59c320; padding: 2.3rem 2rem; max-width: 650px; margin: 2rem auto; }
    .profile-logo { width: 90px; height: 90px; object-fit: cover; border-radius: 50%; border: 3px solid #5f59c3; box-shadow: 0 2px 8px #5f59c344; margin-bottom: 1.1rem; }
    .profile-form label { font-weight: 500; }
    .profile-form input, .profile-form textarea { border-radius: .7rem; }
    .profile-form .form-control:focus { box-shadow: 0 0 0 2px #5f59c344; border-color: #5f59c3; }
    .btn-primary { background: #5f59c3; border: none; border-radius: .7rem; }
    @media (max-width: 991px) { .dashboard-center-wrapper { flex-direction: column; align-items: stretch; } .profile-card { padding: 1.5rem 0.7rem; } .company-sidebar { border-radius: 0; min-height: auto; padding: 1rem; } .dashboard-divider { display: none; } }
</style>
<div class="container dashboard-center-wrapper" style="margin-top: 90px;">
    <nav class="col-12 col-md-4 col-lg-3 mb-4 mb-lg-0">
        <div class="company-sidebar d-none d-lg-block">
            <a href="index.php" class="sidebar-link"><i class="uil uil-apps"></i> Dashboard</a>
            <a href="profile.php" class="sidebar-link active"><i class="uil uil-user"></i> Company Profile</a>
            <a href="post-opportunity.php" class="sidebar-link"><i class="uil uil-plus-circle"></i> Post Opportunity</a>
            <a href="opportunities.php" class="sidebar-link"><i class="uil uil-briefcase"></i> My Opportunities</a>
            <a href="applications.php" class="sidebar-link"><i class="uil uil-file-alt"></i> Applications</a>
            <a href="messaging.php" class="sidebar-link"><i class="uil uil-message"></i> Messaging</a>
            <a href="notifications.php" class="sidebar-link"><i class="uil uil-bell"></i> Notifications</a>
            <a href="analytics.php" class="sidebar-link"><i class="uil uil-chart"></i> Analytics</a>
            <a href="../logout.php" class="sidebar-link text-danger"><i class="uil uil-signout"></i> Logout</a>
        </div>
    </nav>
    <div class="dashboard-divider"></div>
    <div class="col-12 col-md-8 col-lg-7">
        <div class="profile-card">
            <div class="text-center mb-3">
                <img src="<?php echo htmlspecialchars($display_logo); ?>" alt="Logo" class="profile-logo">
                <h3 class="mb-0">Company Profile</h3>
            </div>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php elseif (isset($_GET['success'])): ?>
                <div class="alert alert-success">Profile updated successfully.</div>
            <?php endif; ?>
            <form class="profile-form" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="company_name" class="form-label">Company Name</label>
                    <input type="text" class="form-control" id="company_name" name="company_name" value="<?php echo htmlspecialchars($company_name); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="industry" class="form-label">Industry</label>
                    <input type="text" class="form-control" id="industry" name="industry" value="<?php echo htmlspecialchars($industry); ?>">
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" class="form-control" id="address" name="address" value="<?php echo htmlspecialchars($address); ?>">
                </div>
                <div class="mb-3">
                    <label for="website" class="form-label">Website</label>
                    <input type="url" class="form-control" id="website" name="website" value="<?php echo htmlspecialchars($website); ?>">
                </div>
                <div class="mb-3">
                    <label for="contact_email" class="form-label">Contact Email</label>
                    <input type="email" class="form-control" id="contact_email" name="contact_email" value="<?php echo htmlspecialchars($contact_email); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="contact_phone" class="form-label">Contact Phone</label>
                    <input type="text" class="form-control" id="contact_phone" name="contact_phone" value="<?php echo htmlspecialchars($contact_phone); ?>">
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($description); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="linkedin" class="form-label">LinkedIn</label>
                    <input type="url" class="form-control" id="linkedin" name="linkedin" value="<?php echo htmlspecialchars($linkedin); ?>">
                </div>
                <div class="mb-3">
                    <label for="facebook" class="form-label">Facebook</label>
                    <input type="url" class="form-control" id="facebook" name="facebook" value="<?php echo htmlspecialchars($facebook); ?>">
                </div>
                <div class="mb-3">
                    <label for="twitter" class="form-label">Twitter</label>
                    <input type="url" class="form-control" id="twitter" name="twitter" value="<?php echo htmlspecialchars($twitter); ?>">
                </div>
                <div class="mb-3">
                    <label for="logo" class="form-label">Company Logo</label>
                    <input class="form-control" type="file" id="logo" name="logo" accept="image/*">
                </div>
                <button type="submit" class="btn btn-primary w-100">Update Profile</button>
            </form>
        </div>
    </div>
</div>
<?php include '../templates/footer.php'; ?>
