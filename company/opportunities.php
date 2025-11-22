<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'company') {
    header('Location: ../login.php');
    exit;
}
require_once '../config/db.php';
$user_id = $_SESSION['user_id'];

// Fetch company id
$stmt = $conn->prepare('SELECT id FROM companies WHERE user_id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($company_id);
$stmt->fetch();
$stmt->close();

// Fetch opportunities for this company
$opps = [];
if ($company_id) {
    $q = $conn->prepare('SELECT id, type, title, description, deadline, created_at FROM opportunities WHERE company_id = ? ORDER BY created_at DESC');
    $q->bind_param('i', $company_id);
    $q->execute();
    $res = $q->get_result();
    while ($row = $res->fetch_assoc()) {
        $opps[] = $row;
    }
    $q->close();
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
    .opportunity-card { background: #fff; border-radius: 1.3rem; box-shadow: 0 4px 24px #5f59c320; padding: 2.3rem 2rem; max-width: 700px; margin: 2rem auto; }
    .opportunity-list { margin-top: 1.5rem; }
    .opportunity-list .card { margin-bottom: 1.2rem; }
    .badge-job { background: #5f59c3; }
    .badge-internship { background: #4caf50; }
    .badge-training { background: #ff9800; }
    .alert-success { margin-bottom: 1.5rem; }
    @media (max-width: 991px) { .dashboard-center-wrapper { flex-direction: column; align-items: stretch; } .opportunity-card { padding: 1.5rem 0.7rem; } .company-sidebar { border-radius: 0; min-height: auto; padding: 1rem; } .dashboard-divider { display: none; } }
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
        <div class="opportunity-card">
            <h3 class="mb-3 text-center">My Opportunities</h3>
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">Opportunity posted successfully!</div>
            <?php endif; ?>
            <div class="opportunity-list">
                <?php if (empty($opps)): ?>
                    <div class="alert alert-info">No opportunities posted yet.</div>
                <?php else: ?>
                    <?php foreach ($opps as $opp): ?>
                        <div class="card">
                            <div class="card-body">
                                <span class="badge <?php echo 'badge-' . htmlspecialchars($opp['type']); ?> mb-2">
                                    <?php echo ucfirst($opp['type']); ?>
                                </span>
                                <h5 class="card-title mb-1"><?php echo htmlspecialchars($opp['title']); ?></h5>
                                <div class="mb-2 text-muted" style="font-size:0.96rem;">
                                    Deadline: <?php echo $opp['deadline'] ? htmlspecialchars($opp['deadline']) : 'N/A'; ?>
                                </div>
                                <p class="card-text" style="font-size:0.98rem;">
                                    <?php echo htmlspecialchars(mb_strimwidth($opp['description'], 0, 120, '...')); ?>
                                </p>
                                <div class="text-end">
                                    <a href="opportunity-details.php?id=<?php echo $opp['id']; ?>" class="btn btn-sm btn-outline-primary">Details</a>
                                    <a href="edit-opportunity.php?id=<?php echo $opp['id']; ?>" class="btn btn-sm btn-secondary ms-1">Edit</a>
                                    <a href="delete-opportunity.php?id=<?php echo $opp['id']; ?>" class="btn btn-sm btn-danger ms-1" onclick="return confirm('Are you sure you want to delete this opportunity?');">Delete</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include '../templates/footer.php'; ?>
