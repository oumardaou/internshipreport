<?php
// admin/reports.php - Admin Reports Page

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

require_once '../config/db.php';
require_once '../templates/header.php';

// Fetch reports with user info
$reports = [];
$sql = "
    SELECT reports.id, users.name AS reporter, subject, description, reports.created_at
    FROM reports
    JOIN users ON reports.user_id = users.id
    ORDER BY reports.created_at DESC
";
$res = $conn->query($sql);
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $reports[] = $row;
    }
}
?>

<div class="container mt-5">
    <h2 class="mb-4">User Reports</h2>
    <?php if (count($reports) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Reporter</th>
                        <th>Subject</th>
                        <th>Description</th>
                        <th>Date Submitted</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reports as $i => $report): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($report['reporter']) ?></td>
                            <td><?= htmlspecialchars($report['subject']) ?></td>
                            <td><?= nl2br(htmlspecialchars($report['description'])) ?></td>
                            <td><?= date('Y-m-d H:i', strtotime($report['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No reports have been submitted yet.</div>
    <?php endif; ?>
</div>

<?php require_once '../templates/footer.php'; ?>
