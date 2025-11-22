<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'company') {
    header('Location: ../login.php');
    exit;
}
require_once '../config/db.php';
$user_id = $_SESSION['user_id'];

// Fetch company id for this user
$stmt = $conn->prepare('SELECT id FROM companies WHERE user_id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($company_id);
$stmt->fetch();
$stmt->close();


$success = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $requirements = trim($_POST['requirements'] ?? '');
    $salary = trim($_POST['salary'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $employment_type = $_POST['employment_type'] ?? '';
    $work_mode = $_POST['work_mode'] ?? '';

    $deadline = $_POST['deadline'] ?? null;
    if (!$type || !$title || !$employment_type || !$work_mode) {
        $error = 'Please fill all required fields.';
    } else {
        $stmt = $conn->prepare('INSERT INTO opportunities (company_id, type, title, description, requirements, salary, location, employment_type, work_mode, deadline) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('isssssssss', $company_id, $type, $title, $description, $requirements, $salary, $location, $employment_type, $work_mode, $deadline);
        $success = $stmt->execute();
        $stmt->close();
        if ($success) {
            header('Location: opportunities.php?success=1');
            exit;
        } else {
            $error = 'Failed to post opportunity.';
        }
    }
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
    .post-card { background: #fff; border-radius: 1.3rem; box-shadow: 0 4px 24px #5f59c320; padding: 2.3rem 2rem; max-width: 700px; margin: 2rem auto; }
    .post-form label { font-weight: 500; }
    .post-form input, .post-form textarea, .post-form select { border-radius: .7rem; }
    .post-form .form-control:focus { box-shadow: 0 0 0 2px #5f59c344; border-color: #5f59c3; }
    .btn-primary { background: #5f59c3; border: none; border-radius: .7rem; }
    @media (max-width: 991px) { .dashboard-center-wrapper { flex-direction: column; align-items: stretch; } .post-card { padding: 1.5rem 0.7rem; } .company-sidebar { border-radius: 0; min-height: auto; padding: 1rem; } .dashboard-divider { display: none; } }
</style>
<div class="container dashboard-center-wrapper" style="margin-top: 90px;">
    <nav class="col-12 col-md-4 col-lg-3 mb-4 mb-lg-0">
        <div class="company-sidebar d-none d-lg-block">
            <a href="index.php" class="sidebar-link"><i class="uil uil-apps"></i> Dashboard</a>
            <a href="profile.php" class="sidebar-link"><i class="uil uil-user"></i> Company Profile</a>
            <a href="post-opportunity.php" class="sidebar-link active"><i class="uil uil-plus-circle"></i> Post Opportunity</a>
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
        <div class="post-card">
            <h3 class="mb-3 text-center">Post a New Opportunity</h3>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form class="post-form" method="post">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="">Select...</option>
                            <option value="job">Job</option>
                            <option value="internship">Internship</option>
                            <option value="training">Training</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                </div>
                <div class="mb-3 mt-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label for="requirements" class="form-label">Requirements</label>
                    <textarea class="form-control" id="requirements" name="requirements" rows="2"></textarea>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="salary" class="form-label">Salary</label>
                        <input type="text" class="form-control" id="salary" name="salary">
                    </div>
                    <div class="col-md-6">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" class="form-control" id="location" name="location">
                    </div>
                </div>
                <div class="row g-3 mt-3">
                    <div class="col-md-6">
                        <label for="employment_type" class="form-label">Employment Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="employment_type" name="employment_type" required>
                            <option value="">Select...</option>
                            <option value="full-time">Full-time</option>
                            <option value="part-time">Part-time</option>
                            <option value="contract">Contract</option>
                            <option value="temporary">Temporary</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="work_mode" class="form-label">Work Mode <span class="text-danger">*</span></label>
                        <select class="form-select" id="work_mode" name="work_mode" required>
                            <option value="">Select...</option>
                            <option value="on-site">On-site</option>
                            <option value="remote">Remote</option>
                            <option value="hybrid">Hybrid</option>
                        </select>
                    </div>
                </div>
                <div class="row g-3 mt-3">
                    <div class="col-md-6">
                        <label for="deadline" class="form-label">Deadline</label>
                        <input type="date" class="form-control" id="deadline" name="deadline">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 mt-4">Post Opportunity</button>
            </form>
        </div>
    </div>
</div>
<?php include '../templates/footer.php'; ?>
