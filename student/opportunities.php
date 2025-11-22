<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}
require_once '../config/db.php';

// Fetch available opportunities with filter/search
$where = [];
$params = [];
$types = '';

// $where[] = '(o.deadline IS NULL OR o.deadline >= CURDATE())';

if (!empty($_GET['search'])) {
    $where[] = '(o.title LIKE ? OR c.company_name LIKE ?)';
    $params[] = '%' . $_GET['search'] . '%';
    $params[] = '%' . $_GET['search'] . '%';
    $types .= 'ss';
}
if (!empty($_GET['type'])) {
    $where[] = 'o.type = ?';
    $params[] = $_GET['type'];
    $types .= 's';
}

$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$sql = "SELECT o.id, o.title, o.type, o.description, o.location, o.deadline, c.company_name
        FROM opportunities o
        JOIN companies c ON o.company_id = c.id
        $where_sql
        ORDER BY o.created_at DESC";
$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$opportunities = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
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
                <a href="applications.php" class="sidebar-link"><i class="uil uil-briefcase"></i> My Applications</a>
                <a href="opportunities.php" class="sidebar-link active"><i class="uil uil-search"></i> Browse Opportunities</a>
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
                    <a href="applications.php" class="sidebar-link"><i class="uil uil-briefcase"></i> My Applications</a>
                    <a href="opportunities.php" class="sidebar-link active"><i class="uil uil-search"></i> Browse Opportunities</a>
                    <a href="../logout.php" class="sidebar-link text-danger"><i class="uil uil-signout"></i> Logout</a>
                </div>
            </div>
        </nav>
        <!-- Main Content -->
        <main class="col-12 col-md-8 col-lg-7">
            <div class="bg-white p-4 rounded shadow-sm">
                <h2 class="mb-4 text-center">Browse Opportunities</h2>
                <?php if (isset($_SESSION['apply_message'])): ?>
                    <div class="alert alert-info text-center">
                        <?php echo $_SESSION['apply_message']; unset($_SESSION['apply_message']); ?>
                    </div>
                <?php endif; ?>
                <!-- Filter/Search Form -->
                <form class="row g-2 mb-4" method="get" action="">
                    <div class="col-12 col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Search by title or company" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                    </div>
                    <div class="col-12 col-md-3">
                        <select name="type" class="form-select">
                            <option value="">All Types</option>
                            <option value="job" <?php if(($_GET['type'] ?? '')==='job') echo 'selected'; ?>>Job</option>
                            <option value="internship" <?php if(($_GET['type'] ?? '')==='internship') echo 'selected'; ?>>Internship</option>
                            <option value="training" <?php if(($_GET['type'] ?? '')==='training') echo 'selected'; ?>>Training</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </form>
                <?php if (empty($opportunities)): ?>
                    <div class="alert alert-info text-center">No opportunities available at this time.</div>
                <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($opportunities as $opp): ?>
                        <div class="col-12 col-md-6">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title mb-1"><?php echo htmlspecialchars($opp['title']); ?></h5>
                                    <div class="mb-1"><span class="badge bg-primary"><?php echo ucfirst($opp['type']); ?></span> <span class="text-muted ms-2"><i class="uil uil-building"></i> <?php echo htmlspecialchars($opp['company_name']); ?></span></div>
                                    <div class="mb-2 text-muted"><i class="uil uil-map-marker"></i> <?php echo htmlspecialchars($opp['location']); ?></div>
                                    <p class="card-text" style="min-height: 48px;"><?php echo htmlspecialchars(mb_strimwidth($opp['description'], 0, 80, '...')); ?></p>
                                    <div class="mb-2 small text-muted"><i class="uil uil-calendar-alt"></i> Deadline: <?php echo $opp['deadline'] ? date('d M Y', strtotime($opp['deadline'])) : 'N/A'; ?></div>
                                    <a href="details.php?id=<?php echo $opp['id']; ?>" class="btn btn-outline-secondary btn-sm mb-1">Details</a>
                                    <form method="post" action="apply.php" enctype="multipart/form-data" class="d-inline">
                                        <input type="hidden" name="opportunity_id" value="<?php echo $opp['id']; ?>">
                                        <input type="file" name="resume" accept="application/pdf,.doc,.docx" class="form-control form-control-sm mb-1" style="max-width:180px;display:inline-block;">
                                        <input type="file" name="cover_letter" accept="application/pdf,.doc,.docx" class="form-control form-control-sm mb-1" style="max-width:180px;display:inline-block;">
                                        <button type="submit" class="btn btn-success btn-sm">Apply</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>
<?php include '../templates/footer.php'; ?>
