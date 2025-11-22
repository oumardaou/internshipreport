<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

require_once '../config/db.php';

// Handle accept/deny action
if (isset($_POST['action'], $_POST['job_id'])) {
    $action = $_POST['action'];
    $job_id = intval($_POST['job_id']);

    if (in_array($action, ['accept', 'deny'])) {
        $new_status = ($action === 'accept') ? 'accepted' : 'denied';
        $stmt = $conn->prepare("UPDATE opportunities SET status = ? WHERE id = ?");
        $stmt->bind_param('si', $new_status, $job_id);
        $stmt->execute();
        $stmt->close();

        // Redirect to avoid form resubmission
        header('Location: jobs.php');
        exit;
    }
}

// Fetch all jobs with status
$sql = "
    SELECT o.id, o.title, o.location, o.created_at, o.status, c.company_name
    FROM opportunities o
    LEFT JOIN companies c ON o.company_id = c.id
    ORDER BY o.created_at DESC
";
$res = $conn->query($sql);
$jobs = [];
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $jobs[] = $row;
    }
}

require_once '../templates/header.php';
?>

<div class="container py-4">
    <h2>Manage Job Opportunities</h2>
    <table class="table table-bordered table-striped mt-3">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Company</th>
                <th>Location</th>
                <th>Posted</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($jobs as $i => $job): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($job['title']) ?></td>
                <td><?= htmlspecialchars($job['company_name'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($job['location']) ?></td>
                <td><?= htmlspecialchars(date('Y-m-d', strtotime($job['created_at']))) ?></td>
                <td>
                    <span class="badge 
                    <?php 
                        echo $job['status'] === 'accepted' ? 'bg-success' : 
                             ($job['status'] === 'denied' ? 'bg-danger' : 'bg-secondary'); 
                    ?>">
                    <?= htmlspecialchars(ucfirst($job['status'])) ?>
                    </span>
                </td>
                <td>
                    <?php if ($job['status'] === 'pending'): ?>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                        <button type="submit" name="action" value="accept" class="btn btn-sm btn-success">Accept</button>
                    </form>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                        <button type="submit" name="action" value="deny" class="btn btn-sm btn-danger">Deny</button>
                    </form>
                    <?php else: ?>
                        <em>No actions available</em>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../templates/footer.php'; ?>
