<?php
// This is the new student dashboard (formerly dashboard.php), renamed to index.php
// All dashboard logic and UI is preserved, with enhanced responsive and user-friendly design
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}
$name = $_SESSION['name'] ?? '';
$email = $_SESSION['email'] ?? '';
$user_id = $_SESSION['user_id'] ?? null;
$profile_image = '/skillsbridge.rw/assets/images/user-icon.png';
if ($user_id) {
    require_once '../config/db.php';
    $stmt = $conn->prepare('SELECT profile_image FROM users WHERE id = ?');
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $stmt->bind_result($img);
    if ($stmt->fetch() && $img) {
        $profile_image = '/skillsbridge.rw/assets/images/profiles/' . $img;
    }
    $stmt->close();
}
include '../templates/header.php';
?>
<style>
    body {
        background: linear-gradient(120deg, #f1f4fd 0%, #f8f9fa 100%);
        min-height: 100vh;
    }
    .dashboard-center-wrapper {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        min-height: 80vh;
        position: relative;
    }
    .student-sidebar {
        position: sticky;
        top: 100px;
        padding: 2rem 1.2rem 1.2rem 1.2rem;
        background: #fff;
        border-radius: 1.2rem;
        box-shadow: 0 4px 24px 0 #5f59c320;
        min-width: 230px;
        z-index: 2;
    }
    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 0.75rem 1.2rem;
        border-radius: .9rem;
        color: #333;
        font-weight: 500;
        margin-bottom: 10px;
        transition: background .2s, color .2s, transform .18s;
        text-decoration: none;
        font-size: 1.07rem;
    }
    .sidebar-link.active, .sidebar-link:hover {
        background: #5f59c3;
        color: #fff !important;
        transform: translateX(5px) scale(1.03);
    }
    .sidebar-link i {
        font-size: 1.35rem;
        opacity: 0.93;
    }
    .dashboard-divider {
        display: none;
    }
    @media (min-width: 992px) {
        .dashboard-divider {
            display: block;
            width: 2px;
            background: linear-gradient(180deg, #e5e7f6 0%, #f5f6fa 100%);
            min-height: 420px;
            margin: 0 2.5rem 0 2.5rem;
            border-radius: 10px;
        }
    }
    .dashboard-card {
        background: #fff;
        border-radius: 1.3rem;
        box-shadow: 0 4px 24px #5f59c320;
        padding: 2.7rem 2.1rem 2.1rem 2.1rem;
        margin-bottom: 2rem;
        animation: fadeInDown .7s;
    }
    .dashboard-avatar {
        width: 96px;
        height: 96px;
        object-fit: cover;
        border-radius: 50%;
        margin-bottom: 1.1rem;
        border: 3px solid #5f59c3;
        box-shadow: 0 2px 8px #5f59c344;
    }
    .dashboard-welcome {
        font-size: 1.25rem;
        font-weight: 600;
        color: #5f59c3;
        margin-bottom: 0.4rem;
        letter-spacing: 0.01em;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .4em;
    }
    .dashboard-feature-list {
        display: flex;
        flex-wrap: wrap;
        gap: 1.5rem;
        justify-content: center;
        margin-top: 1.2rem;
    }
    .dashboard-feature-card {
        flex: 1 1 220px;
        min-width: 220px;
        background: #f8f9fa;
        border-radius: 1.2rem;
        box-shadow: 0 1px 8px #5f59c311;
        padding: 1.6rem 1.1rem;
        text-align: center;
        transition: box-shadow .2s, background .2s, transform .18s;
        cursor: pointer;
        border: none;
        outline: none;
        animation: fadeInUp .65s;
    }
    .dashboard-feature-card:hover {
        box-shadow: 0 8px 24px #5f59c344;
        background: #f3f1ff;
        transform: translateY(-6px) scale(1.04);
    }
    .dashboard-feature-icon {
        font-size: 2.6rem;
        color: #5f59c3;
        margin-bottom: .8rem;
        transition: color .2s;
    }
    .dashboard-feature-card:hover .dashboard-feature-icon {
        color: #463d9b;
    }
    .dashboard-feature-card .fw-bold {
        font-size: 1.08rem;
        margin-bottom: .3rem;
    }
    .dashboard-feature-card .small {
        font-size: .97rem;
        color: #777;
    }
    @media (max-width: 991px) {
        .dashboard-center-wrapper { flex-direction: column; align-items: stretch; }
        .dashboard-card { padding: 1.5rem 0.7rem; }
        .dashboard-feature-list { gap: 1rem; }
        .student-sidebar { border-radius: 0; min-height: auto; padding: 1rem; }
        .dashboard-divider { display: none; }
    }
    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: none; }
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: none; }
    }
</style>
<div class="container dashboard-center-wrapper" style="margin-top: 90px;">
    <nav class="col-12 col-md-4 col-lg-3 mb-4 mb-lg-0">
        <div class="student-sidebar d-none d-lg-block">
            <a href="index.php" class="sidebar-link active"><i class="uil uil-apps"></i> Dashboard</a>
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
    <div class="dashboard-divider"></div>
    <div class="col-12 col-md-8 col-lg-7">
        <div class="dashboard-card">
            <div class="text-center mb-3">
                <img src="<?php echo htmlspecialchars($profile_image); ?>" alt="Profile" class="dashboard-avatar">
                <div class="dashboard-welcome">Hi <?php echo htmlspecialchars(explode(' ', trim($name))[0] ?? 'there'); ?>! <span>👋</span></div>
                <div class="text-muted mb-2" style="font-size:.98rem;">Email: <?php echo htmlspecialchars($email); ?></div>
            </div>
            <div class="dashboard-feature-list">
                <a href="profile.php" class="dashboard-feature-card">
                    <div class="dashboard-feature-icon"><i class="uil uil-user"></i></div>
                    <div class="fw-bold">Profile</div>
                    <div class="small text-muted">View and update your personal info</div>
                </a>
                <a href="applications.php" class="dashboard-feature-card">
                    <div class="dashboard-feature-icon"><i class="uil uil-briefcase"></i></div>
                    <div class="fw-bold">My Applications</div>
                    <div class="small text-muted">See your recent job/training applications</div>
                </a>
                <a href="opportunities.php" class="dashboard-feature-card">
                    <div class="dashboard-feature-icon"><i class="uil uil-search"></i></div>
                    <div class="fw-bold">Browse Opportunities</div>
                    <div class="small text-muted">Find jobs, internships, and trainings</div>
                </a>
                <a href="bookmarks.php" class="dashboard-feature-card">
                    <div class="dashboard-feature-icon"><i class="uil uil-bookmark"></i></div>
                    <div class="fw-bold">Bookmarks</div>
                    <div class="small text-muted">Saved opportunities</div>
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
                <a href="messaging.php" class="dashboard-feature-card">
                    <div class="dashboard-feature-icon"><i class="uil uil-message"></i></div>
                    <div class="fw-bold">Messaging</div>
                    <div class="small text-muted">Communicate with companies</div>
                </a>
                <a href="profile.php#education" class="dashboard-feature-card">
                    <div class="dashboard-feature-icon"><i class="uil uil-graduation-cap"></i></div>
                    <div class="fw-bold">Education</div>
                    <div class="small text-muted">Manage your education history</div>
                </a>
                <a href="profile.php#experience" class="dashboard-feature-card">
                    <div class="dashboard-feature-icon"><i class="uil uil-briefcase-alt"></i></div>
                    <div class="fw-bold">Experience</div>
                    <div class="small text-muted">Add your work experience</div>
                </a>
                <a href="profile.php#skills" class="dashboard-feature-card">
                    <div class="dashboard-feature-icon"><i class="uil uil-lightbulb"></i></div>
                    <div class="fw-bold">Skills</div>
                    <div class="small text-muted">Showcase your skills</div>
                </a>
            </div>
        </div>
    </div>
</div>
<?php include '../templates/footer.php'; ?>
