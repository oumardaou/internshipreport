<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'company') {
    header('Location: ../login.php');
    exit;
}
require_once '../config/db.php';
$user_id = $_SESSION['user_id'];
$opp_id = isset($_GET['opp_id']) ? intval($_GET['opp_id']) : 0;

// Fetch company id
$stmt = $conn->prepare('SELECT id FROM companies WHERE user_id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($company_id);
$stmt->fetch();
$stmt->close();

// Fetch applications
$applications = [];
if ($company_id) {
    $sql = 'SELECT a.id, a.opportunity_id, a.user_id, a.cover_letter, a.status, a.created_at, u.name, u.email, u.profile_image FROM applications a JOIN users u ON a.user_id = u.id JOIN opportunities o ON a.opportunity_id = o.id WHERE o.company_id = ?';
    $params = [$company_id];
    if ($opp_id) {
        $sql .= ' AND a.opportunity_id = ?';
        $params[] = $opp_id;
    }
    $stmt = $conn->prepare($sql . ' ORDER BY a.created_at DESC');
    if ($opp_id) {
        $stmt->bind_param('ii', $company_id, $opp_id);
    } else {
        $stmt->bind_param('i', $company_id);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $applications[] = $row;
    }
    $stmt->close();
}
include '../templates/header.php';
?>
<style>
    .dashboard-center-wrapper { display: flex; justify-content: center; align-items: flex-start; min-height: 80vh; position: relative; }
    .company-sidebar { position: sticky; top: 100px; padding: 2rem 1.2rem 1.2rem 1.2rem; background: #fff; border-radius: 1.2rem; box-shadow: 0 4px 24px 0 #5f59c320; min-width: 230px; z-index: 2; }
    .sidebar-link { display: flex; align-items: center; gap: 10px; padding: 0.75rem 1.2rem; border-radius: .9rem; color: #333; font-weight: 500; margin-bottom: 10px; transition: background .2s, color .2s, transform .18s; text-decoration: none; font-size: 1.07rem; }
    .sidebar-link.active, .sidebar-link:hover { background: #5f59c3; color: #fff !important; transform: translateX(5px) scale(1.03); }
    .sidebar-link i { font-size: 1.35rem; opacity: 0.93; }
    .dashboard-divider { display: none; }
    @media (min-width: 992px) { .dashboard-divider { display: block; width: 2px; background: linear-gradient(180deg, #e5e7f6 0%, #f5f6fa 100%); min-height: 420px; margin: 0 2.5rem 0 2.5rem; border-radius: 10px; } }
    .application-card { background: #fff; border-radius: 1.3rem; box-shadow: 0 4px 24px #5f59c320; padding: 2.3rem 2rem; max-width: 700px; margin: 2rem auto; }
    .application-list { margin-top: 1.5rem; }
    .application-list .card { margin-bottom: 1.2rem; }
    .profile-img-sm { width: 42px; height: 42px; border-radius: 50%; object-fit: cover; margin-right: 12px; }
    .badge-status { font-size: 0.95rem; }
    .badge-pending { background: #ffc107; color: #333; }
    .badge-accepted { background: #4caf50; color: #fff; }
    .badge-rejected { background: #f44336; color: #fff; }
    @media (max-width: 991px) { .dashboard-center-wrapper { flex-direction: column; align-items: stretch; } .application-card { padding: 1.5rem 0.7rem; } .company-sidebar { border-radius: 0; min-height: auto; padding: 1rem; } .dashboard-divider { display: none; } }
</style>
<div class="container dashboard-center-wrapper" style="margin-top: 90px;">
    <nav class="col-12 col-md-4 col-lg-3 mb-4 mb-lg-0">
        <div class="company-sidebar d-none d-lg-block">
            <a href="index.php" class="sidebar-link"><i class="uil uil-apps"></i> Dashboard</a>
            <a href="profile.php" class="sidebar-link"><i class="uil uil-user"></i> Company Profile</a>
            <a href="post-opportunity.php" class="sidebar-link"><i class="uil uil-plus-circle"></i> Post Opportunity</a>
            <a href="opportunities.php" class="sidebar-link"><i class="uil uil-briefcase"></i> My Opportunities</a>
            <a href="applications.php" class="sidebar-link active"><i class="uil uil-file-alt"></i> Applications</a>
            <a href="messaging.php" class="sidebar-link"><i class="uil uil-message"></i> Messaging</a>
            <a href="notifications.php" class="sidebar-link"><i class="uil uil-bell"></i> Notifications</a>
            <a href="analytics.php" class="sidebar-link"><i class="uil uil-chart"></i> Analytics</a>
            <a href="../logout.php" class="sidebar-link text-danger"><i class="uil uil-signout"></i> Logout</a>
        </div>
    </nav>
    <div class="dashboard-divider"></div>
    <div class="col-12 col-md-8 col-lg-7">
        <div class="application-card">
            <h3 class="mb-3 text-center">Applications<?php if ($opp_id) echo ' for Opportunity #' . $opp_id; ?></h3>
            <div class="application-list">
                <?php if (empty($applications)): ?>
                    <div class="alert alert-info">No applications found.</div>
                <?php else: ?>
                    <?php foreach ($applications as $app): ?>
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <img src="/<?php echo ltrim($app['profile_image'] ?: 'assets/images/user-default.png', '/'); ?>" class="profile-img-sm" alt="">
                                <div style="flex:1;">
                                    <div><strong><?php echo htmlspecialchars($app['name']); ?></strong> &mdash; <?php echo htmlspecialchars($app['email']); ?></div>
                                    <div class="text-muted" style="font-size:0.98rem;">Applied: <?php echo htmlspecialchars($app['created_at']); ?></div>
                                    <div>Cover Letter: <span style="font-size:0.97rem;"><?php echo htmlspecialchars(mb_strimwidth($app['cover_letter'], 0, 80, '...')); ?></span></div>
                                </div>
                                <span class="badge badge-status badge-<?php echo htmlspecialchars($app['status']); ?> ms-2">
                                    <?php echo ucfirst($app['status']); ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include '../templates/footer.php'; ?>
