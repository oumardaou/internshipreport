<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}
$name = $_SESSION['name'] ?? '';
$email = $_SESSION['email'] ?? '';

include '../templates/header.php';
?>
<style>
    .dashboard-center-wrapper {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .dashboard-card {
        max-width: 600px;
        margin: auto;
        border-radius: 1rem;
        box-shadow: 0 4px 24px 0 #5f59c322;
        background: #fff;
    }
    .dashboard-avatar {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #5f59c3;
        margin-bottom: 1rem;
    }
    .dashboard-feature-card {
        border-radius: .8rem;
        box-shadow: 0 2px 8px 0 #5f59c311;
        transition: box-shadow .2s, transform .2s;
        cursor: pointer;
    }
    .dashboard-feature-card:hover {
        box-shadow: 0 6px 24px 0 #5f59c355;
        transform: translateY(-4px) scale(1.03);
    }
    .dashboard-feature-icon {
        font-size: 2rem;
        color: #5f59c3;
        margin-bottom: .5rem;
    }
    .dashboard-section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #5f59c3;
        margin-bottom: .7rem;
    }
    @media (max-width: 767px) {
        .dashboard-card { padding: 1.3rem .5rem; }
    }
    .student-sidebar {
        padding: 2rem;
        background: #fff;
        border-radius: 1rem;
        box-shadow: 0 2px 8px 0 #5f59c311;
    }
    .sidebar-link {
        display: block;
        padding: .5rem 1rem;
        border-bottom: 1px solid #f0f0f0;
        color: #333;
        text-decoration: none;
    }
    .sidebar-link:hover {
        background: #f9f9f9;
    }
    .sidebar-link i {
        margin-right: .5rem;
    }
</style>
<div class="container dashboard-center-wrapper" style="margin-top: 90px;">
    <div class="row justify-content-center">
        <!-- Sidebar -->
        <nav class="col-12 col-md-4 col-lg-3 mb-4 mb-lg-0">
            <div class="student-sidebar d-none d-lg-block">
                <a href="profile.php" class="sidebar-link"><i class="uil uil-user"></i> Profile</a>
                <a href="applications.php" class="sidebar-link"><i class="uil uil-briefcase"></i> My Applications</a>
                <a href="opportunities.php" class="sidebar-link"><i class="uil uil-search"></i> Browse Opportunities</a>
                <a href="bookmarks.php" class="sidebar-link"><i class="uil uil-bookmark"></i> Bookmarks</a>
                <a href="notifications.php" class="sidebar-link"><i class="uil uil-bell"></i> Notifications</a>
                <a href="analytics.php" class="sidebar-link"><i class="uil uil-chart"></i> Analytics</a>
                <a href="messaging.php" class="sidebar-link"><i class="uil uil-message"></i> Messaging</a>
                <a href="profile.php#education" class="sidebar-link"><i class="uil uil-graduation-cap"></i> Education</a>
                <a href="profile.php#experience" class="sidebar-link"><i class="uil uil-briefcase-alt"></i> Experience</a>
                <a href="profile.php#skills" class="sidebar-link"><i class="uil uil-lightbulb"></i> Skills</a>
                <a href="../logout.php" class="sidebar-link text-danger"><i class="uil uil-signout"></i> Logout</a>
            </div>
        </nav>
        <div class="col-12 col-md-6">
            <div class="dashboard-card p-4">
                <div class="text-center mb-3">
                    <img src="/skillsbridge.rw/assets/images/user-icon.png" alt="Profile" class="dashboard-avatar">
                    <h2 class="mb-1" style="font-size:1.5rem;">Welcome, <?php echo htmlspecialchars($name); ?>!</h2>
                    <div class="text-muted mb-2" style="font-size:.98rem;">Email: <?php echo htmlspecialchars($email); ?></div>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="card dashboard-feature-card text-center p-3 h-100">
                    <div class="dashboard-feature-icon"><i class="uil uil-search"></i></div>
                    <div class="fw-bold">Browse Opportunities</div>
                    <div class="small text-muted">Find jobs and trainings to apply for</div>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <a href="../logout.php" class="card dashboard-feature-card text-center p-3 h-100 text-decoration-none">
                    <div class="dashboard-feature-icon text-danger"><i class="uil uil-signout"></i></div>
                    <div class="fw-bold text-danger">Logout</div>
                    <div class="small text-muted">Sign out of your account</div>
                </a>
            </div>
        </div>
        <div class="dashboard-section-title">Notifications</div>
        <div class="alert alert-info p-2 mb-0 text-center" style="font-size:.95rem;">
            No new notifications at this time.
        </div>
    </div>
</div>
<?php include '../templates/footer.php'; ?>
