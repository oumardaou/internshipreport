<?php
// Admin Dashboard - Skills Bridge
// Uses existing header and footer templates, Bootstrap, and Skills Bridge styles

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
require_once '../templates/header.php';
?>
<style>
    /* Enhanced Admin Dashboard Styles */
    .dashboard-card {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 4px 24px 0 rgba(34, 41, 47, 0.08);
        transition: box-shadow 0.2s;
    }
    .dashboard-card:hover {
        box-shadow: 0 8px 32px 0 rgba(34, 41, 47, 0.16);
    }
    .dashboard-card .icon {
        font-size: 2.5rem;
        padding: 1.2rem;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
    }
    .dashboard-users-table tbody tr:hover {
        background: #f4f7fa;
        transition: background 0.2s;
    }
    .dashboard-users-table td, .dashboard-users-table th {
        vertical-align: middle;
    }
    .role-badge {
        font-size: 0.9em;
        padding: 0.3em 0.7em;
        border-radius: 0.5em;
        color: #fff;
    }
    .role-student { background: #6c63ff; }
    .role-company { background: #00b894; }
    .role-admin { background: #fd6e6a; }
    .user-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        object-fit: cover;
        margin-right: 0.7em;
        border: 2px solid #eee;
    }
    @media (max-width: 768px) {
        .dashboard-card .icon { font-size: 1.5rem; padding: 0.7rem; }
        .dashboard-users-table td, .dashboard-users-table th { font-size: 0.95em; }
    }
</style>
<?php
require_once '../config/db.php';

// Fetch dashboard statistics
$total_users = 0;
$total_jobs = 0;
$total_applications = 0;
$total_reports = 0;
$recent_users = [];

// Total users
$res = $conn->query("SELECT COUNT(*) as cnt FROM users");
if ($res && $row = $res->fetch_assoc()) {
    $total_users = $row['cnt'];
}
// Total jobs (opportunities)
$res = $conn->query("SELECT COUNT(*) as cnt FROM opportunities");
if ($res && $row = $res->fetch_assoc()) {
    $total_jobs = $row['cnt'];
}
// Total applications
$res = $conn->query("SELECT COUNT(*) as cnt FROM applications");
if ($res && $row = $res->fetch_assoc()) {
    $total_applications = $row['cnt'];
}
// Total reports (if you have a reports table, otherwise leave as 0)
if ($conn->query("SHOW TABLES LIKE 'reports'")->num_rows) {
    $res = $conn->query("SELECT COUNT(*) as cnt FROM reports");
    if ($res && $row = $res->fetch_assoc()) {
        $total_reports = $row['cnt'];
    }
}
// Fetch recent users (latest 3)
$res = $conn->query("SELECT id, name, email, role, created_at, profile_image FROM users ORDER BY created_at DESC LIMIT 3");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $recent_users[] = $row;
    }
}
?>

<div class="container-fluid">
    <div class="row min-vh-100">
        <!-- Sidebar -->
        <nav id="adminSidebar" class="col-md-2 d-none d-md-block bg-light sidebar py-4">
            <div class="sidebar-sticky">
                <h5 class="mb-4 text-primary"><i class="mdi mdi-view-dashboard"></i> Admin Panel</h5>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link active" href="index.php"><i class="mdi mdi-home"></i> Dashboard</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="users.php"><i class="mdi mdi-account-multiple"></i> Users</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="jobs.php"><i class="mdi mdi-briefcase"></i> Jobs</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="reports.php"><i class="mdi mdi-file-chart"></i> Reports</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="settings.php"><i class="mdi mdi-cog"></i> Settings</a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main role="main" class="col-md-10 ms-sm-auto px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
                <h2 class="h3">Admin Dashboard</h2>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <button type="button" class="btn btn-sm btn-outline-primary">Export</button>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle">
                        <i class="mdi mdi-account-circle"></i> Admin
                    </button>
                </div>
            </div>

            <!-- Dashboard Widgets -->
            <div class="row g-4 mb-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="dashboard-card card shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 bg-primary text-white rounded-circle p-3 me-3">
                                    <i class="mdi mdi-account-multiple fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Total Users</h5>
                                    <h3 class="mb-0"><?php echo $total_users; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="dashboard-card card shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 bg-success text-white rounded-circle p-3 me-3">
                                    <i class="mdi mdi-briefcase fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Jobs Posted</h5>
                                    <h3 class="mb-0"><?php echo $total_jobs; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="dashboard-card card shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 bg-warning text-white rounded-circle p-3 me-3">
                                    <i class="mdi mdi-file-chart fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Applications</h5>
                                    <h3 class="mb-0"><?php echo $total_applications; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="dashboard-card card shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 bg-danger text-white rounded-circle p-3 me-3">
                                    <i class="mdi mdi-alert-circle fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Reports</h5>
                                    <h3 class="mb-0"><?php echo $total_reports; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Table -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-bottom-0">
                    <h5 class="mb-0">Recent User Registrations</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="dashboard-users-table table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Role</th>
                                    <th scope="col">Joined</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
<?php foreach ($recent_users as $i => $user): ?>
<tr>
    <th scope="row"><?php echo $i+1; ?></th>
    <td class="d-flex align-items-center">
        <?php if (!empty($user['profile_image'])): ?>
            <img src="../<?php echo htmlspecialchars($user['profile_image']); ?>" class="user-avatar" alt="Avatar">
        <?php else: ?>
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['name']); ?>&background=6c63ff&color=fff&size=64" class="user-avatar" alt="Avatar">
        <?php endif; ?>
        <span><?php echo htmlspecialchars($user['name']); ?></span>
    </td>
    <td><?php echo htmlspecialchars($user['email']); ?></td>
    <td>
        <span class="role-badge role-<?php echo htmlspecialchars($user['role']); ?>">
            <?php echo htmlspecialchars(ucfirst($user['role'])); ?>
        </span>
    </td>
    <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($user['created_at']))); ?></td>
</tr>
<?php endforeach; ?>
</tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="pt-4 my-md-4 pt-md-5 border-top">
                <div class="text-center text-muted">&copy; <?php echo date('Y'); ?> Skills Bridge Admin Dashboard</div>
            </footer>
        </main>
    </div>
</div>

<!-- Responsive Sidebar Toggle Script -->
<script>
    // Sidebar toggle for mobile
    document.addEventListener('DOMContentLoaded', function () {
        var sidebar = document.getElementById('adminSidebar');
        var toggleBtn = document.getElementById('sidebarToggle');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function () {
                sidebar.classList.toggle('d-none');
            });
        }
    });
</script>

<?php
require_once '../templates/footer.php';
?>
