<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'company') {
    header('Location: ../login.php');
    exit;
}
require_once '../config/db.php';
$user_id = $_SESSION['user_id'];

$opp_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch company id
$stmt = $conn->prepare('SELECT id FROM companies WHERE user_id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($company_id);
$stmt->fetch();
$stmt->close();

if (!$company_id || !$opp_id) {
    header('Location: opportunities.php');
    exit;
}

// Fetch opportunity details
$stmt = $conn->prepare('SELECT id, type, title, description, requirements, salary, location, employment_type, work_mode, deadline, created_at FROM opportunities WHERE id = ? AND company_id = ?');
$stmt->bind_param('ii', $opp_id, $company_id);
$stmt->execute();
$res = $stmt->get_result();
$opp = $res->fetch_assoc();
$stmt->close();
if (!$opp) {
    header('Location: opportunities.php');
    exit;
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
    .details-card { background: #fff; border-radius: 1.3rem; box-shadow: 0 4px 24px #5f59c320; padding: 2.3rem 2rem; max-width: 700px; margin: 2rem auto; }
    .badge-job { background: #5f59c3; }
    .badge-internship { background: #4caf50; }
    .badge-training { background: #ff9800; }
    .details-label { color: #5f59c3; font-weight: 500; }
    .details-value { font-size: 1.08rem; }
    .details-actions { margin-top: 2rem; }
    @media (max-width: 991px) { .dashboard-center-wrapper { flex-direction: column; align-items: stretch; } .details-card { padding: 1.5rem 0.7rem; } .company-sidebar { border-radius: 0; min-height: auto; padding: 1rem; } .dashboard-divider { display: none; } }
</style>
<div class="container dashboard-center-wrapper" style="margin-top: 90px;">
    <nav class="col-12 col-md-4 col-lg-3 mb-4 mb-lg-0">
        <div class="company-sidebar d-none d-lg-block">
            <a href="index.php" class="sidebar-link"><i class="uil uil-apps"></i> Dashboard</a>
            <a href="profile.php" class="sidebar-link"><i class="uil uil-user"></i> Company Profile</a>
            <a href="post-opportunity.php" class="sidebar-link"><i class="uil uil-plus-circle"></i> Post Opportunity</a>
            <a href="opportunities.php" class="sidebar-link active"><i class="uil uil-briefcase"></i> My Opportunities</a>
            <a href="applications.php" class="sidebar-link"><i class="uil uil-file-alt"></i> Applications</a>
            <a href="messaging.php" class="sidebar-link"><i class="uil uil-message"></i> Messaging</a>
            <a href="notifications.php" class="sidebar-link"><i class="uil uil-bell"></i> Notifications</a>
            <a href="analytics.php" class="sidebar-link"><i class="uil uil-chart"></i> Analytics</a>
            <a href="../logout.php" class="sidebar-link text-danger"><i class="uil uil-signout"></i> Logout</a>
        </div>
    </nav>
    <div class="dashboard-divider"></div>
    <div class="col-12 col-md-8 col-lg-7">
        <div class="details-card">
        <span class="badge <?php echo 'badge-' . htmlspecialchars($opp['type']); ?> mb-2">
            <?php echo ucfirst($opp['type']); ?>
        </span>
        <h3 class="mb-2"><?php echo htmlspecialchars($opp['title']); ?></h3>
        <div class="mb-2 text-muted">Posted on: <?php echo htmlspecialchars($opp['created_at']); ?></div>
        <div class="mb-3">
            <span class="details-label">Deadline:</span>
            <span class="details-value"><?php echo $opp['deadline'] ? htmlspecialchars($opp['deadline']) : 'N/A'; ?></span>
        </div>
        <div class="mb-3">
            <span class="details-label">Employment Type:</span>
            <span class="details-value"><?php echo htmlspecialchars($opp['employment_type']); ?></span>
        </div>
        <div class="mb-3">
            <span class="details-label">Work Mode:</span>
            <span class="details-value"><?php echo htmlspecialchars($opp['work_mode']); ?></span>
        </div>
        <div class="mb-3">
            <span class="details-label">Location:</span>
            <span class="details-value"><?php echo htmlspecialchars($opp['location']); ?></span>
        </div>
        <div class="mb-3">
            <span class="details-label">Salary:</span>
            <span class="details-value"><?php echo $opp['salary'] ? htmlspecialchars($opp['salary']) : 'N/A'; ?></span>
        </div>
        <div class="mb-3">
            <span class="details-label">Description:</span>
            <div class="details-value"><?php echo nl2br(htmlspecialchars($opp['description'])); ?></div>
        </div>
        <div class="mb-3">
            <span class="details-label">Requirements:</span>
            <div class="details-value"><?php echo nl2br(htmlspecialchars($opp['requirements'])); ?></div>
        </div>
        <div class="details-actions">
            <a href="edit-opportunity.php?id=<?php echo $opp['id']; ?>" class="btn btn-primary me-2">Edit</a>
            <a href="delete-opportunity.php?id=<?php echo $opp['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this opportunity?');">Delete</a>
            <a href="applications.php?opp_id=<?php echo $opp['id']; ?>" class="btn btn-outline-secondary ms-2">View Applications</a>
            <a href="opportunities.php" class="btn btn-light ms-2">Back to List</a>
        </div>
    </div>
</div>
<?php include '../templates/footer.php'; ?>
