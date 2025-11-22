<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}
require_once '../config/db.php';
$user_id = $_SESSION['user_id'];

// Fetch applications for this student
$sql = "SELECT a.id, a.created_at, a.status, o.title AS opportunity_title, o.type AS opportunity_type, c.company_name
        FROM applications a
        JOIN opportunities o ON a.opportunity_id = o.id
        JOIN companies c ON o.company_id = c.id
        WHERE a.user_id = ?
        ORDER BY a.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$applications = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

include '../templates/header.php';
?>
<style>
    .student-sidebar { min-height: 100vh; background: #f8f9fa; border-radius: 1rem; box-shadow: 0 2px 12px #5f59c311; padding: 2rem 1rem 1rem 1rem; }
    .sidebar-link { display: flex; align-items: center; gap: 10px; padding: 0.7rem 1rem; border-radius: .7rem; color: #333; font-weight: 500; margin-bottom: 8px; transition: background .2s, color .2s; text-decoration: none; }
    .sidebar-link.active, .sidebar-link:hover { background: #5f59c3; color: #fff !important; }
    .sidebar-link i { font-size: 1.3rem; }
    @media (max-width: 991px) { .student-sidebar { border-radius: 0; min-height: auto; padding: 1rem; } }
</style>
<div class="container-fluid py-4" style="margin-top:90px;">
    <div class="row justify-content-center">
        <!-- Sidebar -->
        <nav class="col-12 col-md-4 col-lg-3 mb-4 mb-lg-0">
            <div class="student-sidebar d-none d-lg-block">
                <a href="profile.php" class="sidebar-link"><i class="uil uil-user"></i> Profile</a>
                <a href="applications.php" class="sidebar-link active"><i class="uil uil-briefcase"></i> My Applications</a>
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
                    <a href="profile.php" class="sidebar-link"><i class="uil uil-user"></i> Profile</a>
                    <a href="applications.php" class="sidebar-link active"><i class="uil uil-briefcase"></i> My Applications</a>
                    <a href="opportunities.php" class="sidebar-link"><i class="uil uil-search"></i> Browse Opportunities</a>
                    <a href="../logout.php" class="sidebar-link text-danger"><i class="uil uil-signout"></i> Logout</a>
                </div>
            </div>
        </nav>
        <!-- Main Content -->
        <main class="col-12 col-md-8 col-lg-7">
            <div class="bg-white p-4 rounded shadow-sm">
                <h2 class="mb-4 text-center">My Applications</h2>
                <?php if (empty($applications)): ?>
                    <div class="alert alert-info text-center">You have not applied to any jobs or trainings yet.</div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Company</th>
                                <th>Type</th>
                                <th>Date Applied</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($applications as $i => $app): ?>
                            <tr>
                                <td><?php echo $i+1; ?></td>
                                <td><?php echo htmlspecialchars($app['opportunity_title']); ?></td>
                                <td><?php echo htmlspecialchars($app['company_name']); ?></td>
                                <td><?php echo htmlspecialchars(ucfirst($app['opportunity_type'])); ?></td>
                                <td><?php echo date('d M Y', strtotime($app['created_at'])); ?></td>
                                <td>
                                    <?php if ($app['status'] === 'pending'): ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php elseif ($app['status'] === 'accepted'): ?>
                                        <span class="badge bg-success">Accepted</span>
                                    <?php elseif ($app['status'] === 'rejected'): ?>
                                        <span class="badge bg-danger">Rejected</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Other</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>
<?php include '../templates/footer.php'; ?>
