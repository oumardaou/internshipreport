<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}
require_once '../config/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: opportunities.php');
    exit;
}
$opportunity_id = intval($_GET['id']);

$sql = "SELECT o.*, c.company_name, c.website, c.logo, c.description AS company_desc
        FROM opportunities o
        JOIN companies c ON o.company_id = c.id
        WHERE o.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $opportunity_id);
$stmt->execute();
$result = $stmt->get_result();
$opp = $result->fetch_assoc();
$stmt->close();

if (!$opp) {
    header('Location: opportunities.php');
    exit;
}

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
                <a href="opportunities.php" class="btn btn-link mb-3"><i class="uil uil-arrow-left"></i> Back to Opportunities</a>
                <h2 class="mb-1"><?php echo htmlspecialchars($opp['title']); ?></h2>
                <div class="mb-2">
                    <span class="badge bg-primary"><?php echo ucfirst($opp['type']); ?></span>
                    <span class="text-muted ms-2"><i class="uil uil-building"></i> <?php echo htmlspecialchars($opp['company_name']); ?></span>
                    <span class="text-muted ms-2"><i class="uil uil-map-marker"></i> <?php echo htmlspecialchars($opp['location']); ?></span>
                </div>
                <div class="mb-2 small text-muted"><i class="uil uil-calendar-alt"></i> Deadline: <?php echo $opp['deadline'] ? date('d M Y', strtotime($opp['deadline'])) : 'N/A'; ?></div>
                <h5 class="mt-4">Description</h5>
                <p><?php echo nl2br(htmlspecialchars($opp['description'])); ?></p>
                <?php if (!empty($opp['requirements'])): ?>
                    <h5 class="mt-4">Requirements</h5>
                    <p><?php echo nl2br(htmlspecialchars($opp['requirements'])); ?></p>
                <?php endif; ?>
                <?php if (!empty($opp['benefits'])): ?>
                    <h5 class="mt-4">Benefits</h5>
                    <p><?php echo nl2br(htmlspecialchars($opp['benefits'])); ?></p>
                <?php endif; ?>
                <?php if (!empty($opp['application_instructions'])): ?>
                    <h5 class="mt-4">Application Instructions</h5>
                    <p><?php echo nl2br(htmlspecialchars($opp['application_instructions'])); ?></p>
                <?php endif; ?>
                <h5 class="mt-4">About the Company</h5>
                <div class="d-flex align-items-center mb-2">
                    <?php if (!empty($opp['logo'])): ?>
                        <img src="<?php echo htmlspecialchars($opp['logo']); ?>" alt="Logo" class="me-2" style="width:48px;height:48px;object-fit:cover;border-radius:8px;">
                    <?php endif; ?>
                    <strong><?php echo htmlspecialchars($opp['company_name']); ?></strong>
                </div>
                <div class="mb-2">
                    <?php if (!empty($opp['website'])): ?>
                        <a href="<?php echo htmlspecialchars($opp['website']); ?>" target="_blank" class="me-2"><i class="uil uil-globe"></i> Website</a>
                    <?php endif; ?>
                </div>
                <?php if (!empty($opp['company_desc'])): ?>
                    <p><?php echo nl2br(htmlspecialchars($opp['company_desc'])); ?></p>
                <?php endif; ?>
                <form method="post" action="apply.php" enctype="multipart/form-data" class="mt-4">
                    <input type="hidden" name="opportunity_id" value="<?php echo $opp['id']; ?>">
                    <div class="mb-2">
                        <label class="form-label">Resume (PDF, DOC, DOCX)</label>
                        <input type="file" name="resume" accept="application/pdf,.doc,.docx" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Cover Letter (PDF, DOC, DOCX)</label>
                        <input type="file" name="cover_letter" accept="application/pdf,.doc,.docx" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-success">Apply</button>
                </form>
            </div>
        </main>
    </div>
</div>
<?php include '../templates/footer.php'; ?>
