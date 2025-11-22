<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'company') {
    header('Location: ../login.php');
    exit;
}
require_once '../config/db.php';

$user_id = $_SESSION['user_id'];
// Fetch company info (from users and companies tables)
$stmt = $conn->prepare('SELECT u.name, u.email, u.profile_image, c.company_name, c.logo FROM users u LEFT JOIN companies c ON c.user_id = u.id WHERE u.id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($name, $email, $profile_image, $company_name, $logo);
$stmt->fetch();
$stmt->close();
$display_logo = '/skillsbridge.rw/assets/images/company-default.png';
if ($logo) {
    $display_logo = (strpos($logo, '/') === 0 ? $logo : '/' . $logo);
} elseif ($profile_image) {
    $display_logo = (strpos($profile_image, '/') === 0 ? $profile_image : '/' . $profile_image);
}

include '../templates/header.php';
?>
<style>
    body { background: linear-gradient(120deg, #f1f4fd 0%, #f8f9fa 100%); min-height: 100vh; }
    .dashboard-center-wrapper { display: flex; justify-content: center; align-items: flex-start; min-height: 80vh; position: relative; }
    .company-sidebar { position: sticky; top: 100px; padding: 2rem 1.2rem 1.2rem 1.2rem; background: #fff; border-radius: 1.2rem; box-shadow: 0 4px 24px 0 #5f59c320; min-width: 230px; z-index: 2; }
    .sidebar-link { display: flex; align-items: center; gap: 10px; padding: 0.75rem 1.2rem; border-radius: .9rem; color: #333; font-weight: 500; margin-bottom: 10px; transition: background .2s, color .2s, transform .18s; text-decoration: none; font-size: 1.07rem; }
    .sidebar-link.active, .sidebar-link:hover { background: #5f59c3; color: #fff !important; transform: translateX(5px) scale(1.03); }
    .sidebar-link i { font-size: 1.35rem; opacity: 0.93; }
    .dashboard-divider { display: none; }
    @media (min-width: 992px) { .dashboard-divider { display: block; width: 2px; background: linear-gradient(180deg, #e5e7f6 0%, #f5f6fa 100%); min-height: 420px; margin: 0 2.5rem 0 2.5rem; border-radius: 10px; } }
    .dashboard-card { background: #fff; border-radius: 1.3rem; box-shadow: 0 4px 24px #5f59c320; padding: 2.7rem 2.1rem 2.1rem 2.1rem; margin-bottom: 2rem; animation: fadeInDown .7s; }
    .dashboard-avatar { width: 96px; height: 96px; object-fit: cover; border-radius: 50%; margin-bottom: 1.1rem; border: 3px solid #5f59c3; box-shadow: 0 2px 8px #5f59c344; }
    .dashboard-welcome { font-size: 1.25rem; font-weight: 600; color: #5f59c3; margin-bottom: 0.4rem; letter-spacing: 0.01em; display: flex; align-items: center; justify-content: center; gap: .4em; }
    .dashboard-feature-list { display: flex; flex-wrap: wrap; gap: 1.5rem; justify-content: center; margin-top: 1.2rem; }
    .dashboard-feature-card { flex: 1 1 220px; min-width: 220px; background: #f8f9fa; border-radius: 1.2rem; box-shadow: 0 1px 8px #5f59c311; padding: 1.6rem 1.1rem; text-align: center; transition: box-shadow .2s, background .2s, transform .18s; cursor: pointer; border: none; outline: none; animation: fadeInUp .65s; }
    .dashboard-feature-card:hover { box-shadow: 0 8px 24px #5f59c344; background: #f3f1ff; transform: translateY(-6px) scale(1.04); }
    .dashboard-feature-icon { font-size: 2.6rem; color: #5f59c3; margin-bottom: .8rem; transition: color .2s; }
    .dashboard-feature-card:hover .dashboard-feature-icon { color: #463d9b; }
    .dashboard-feature-card .fw-bold { font-size: 1.08rem; margin-bottom: .3rem; }
    .dashboard-feature-card .small { font-size: .97rem; color: #777; }
    @media (max-width: 991px) { .dashboard-center-wrapper { flex-direction: column; align-items: stretch; } .dashboard-card { padding: 1.5rem 0.7rem; } .dashboard-feature-list { gap: 1rem; } .company-sidebar { border-radius: 0; min-height: auto; padding: 1rem; } .dashboard-divider { display: none; } }
    @keyframes fadeInDown { from { opacity: 0; transform: translateY(-30px); } to { opacity: 1; transform: none; } }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: none; } }
</style>
<div class="container dashboard-center-wrapper" style="margin-top: 90px;">
    <nav class="col-12 col-md-4 col-lg-3 mb-4 mb-lg-0">
        <div class="company-sidebar d-none d-lg-block">
            <a href="index.php" class="sidebar-link active"><i class="uil uil-apps"></i> Dashboard</a>
            <a href="profile.php" class="sidebar-link"><i class="uil uil-user"></i> Company Profile</a>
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
        <div class="dashboard-card">
            <div class="text-center mb-3">
                <img src="<?php echo htmlspecialchars($display_logo); ?>" alt="Logo" class="dashboard-avatar">
                <div class="dashboard-welcome">Welcome, <?php echo htmlspecialchars($company_name ?: $name); ?>! <span>🏢</span></div>
                <div class="text-muted mb-2" style="font-size:.98rem;">Email: <?php echo htmlspecialchars($email); ?></div>
            </div>
            <div class="dashboard-feature-list">
                <a href="profile.php" class="dashboard-feature-card">
                    <div class="dashboard-feature-icon"><i class="uil uil-user"></i></div>
                    <div class="fw-bold">Company Profile</div>
                    <div class="small text-muted">View and update your company info</div>
                </a>
                <a href="post-opportunity.php" class="dashboard-feature-card">
                    <div class="dashboard-feature-icon"><i class="uil uil-plus-circle"></i></div>
                    <div class="fw-bold">Post Opportunity</div>
                    <div class="small text-muted">Create a new job, internship, or training</div>
                </a>
                <a href="opportunities.php" class="dashboard-feature-card">
                    <div class="dashboard-feature-icon"><i class="uil uil-briefcase"></i></div>
                    <div class="fw-bold">My Opportunities</div>
                    <div class="small text-muted">Manage your posted opportunities</div>
                </a>
                <a href="applications.php" class="dashboard-feature-card">
                    <div class="dashboard-feature-icon"><i class="uil uil-file-alt"></i></div>
                    <div class="fw-bold">Applications</div>
                    <div class="small text-muted">View and manage received applications</div>
                </a>
                <a href="messaging.php" class="dashboard-feature-card">
                    <div class="dashboard-feature-icon"><i class="uil uil-message"></i></div>
                    <div class="fw-bold">Messaging</div>
                    <div class="small text-muted">Communicate with applicants</div>
                </a>
                <a href="notifications.php" class="dashboard-feature-card">
                    <div class="dashboard-feature-icon"><i class="uil uil-bell"></i></div>
                    <div class="fw-bold">Notifications</div>
                    <div class="small text-muted">Stay updated on new events</div>
                </a>
                <a href="analytics.php" class="dashboard-feature-card">
                    <div class="dashboard-feature-icon"><i class="uil uil-chart"></i></div>
                    <div class="fw-bold">Analytics</div>
                    <div class="small text-muted">Track your activity and stats</div>
                </a>
            </div>
        </div>
    </div>
</div>
<?php include '../templates/footer.php'; ?>
