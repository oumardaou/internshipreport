<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['opportunity_id'])) {
    $user_id = $_SESSION['user_id'];
    $opportunity_id = intval($_POST['opportunity_id']);
    // Check if already applied
    $stmt = $conn->prepare('SELECT id FROM applications WHERE user_id = ? AND opportunity_id = ?');
    $stmt->bind_param('ii', $user_id, $opportunity_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        $_SESSION['apply_message'] = 'You have already applied for this opportunity.';
    } else {
        $stmt->close();
        // Handle resume and cover letter uploads
        $upload_dir = '../assets/uploads/applications/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $resume_path = null;
        $cover_letter_path = null;
        if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['pdf', 'doc', 'docx'])) {
                $resume_name = 'resume_' . $user_id . '_' . uniqid() . '.' . $ext;
                $resume_dest = $upload_dir . $resume_name;
                if (move_uploaded_file($_FILES['resume']['tmp_name'], $resume_dest)) {
                    $resume_path = 'assets/uploads/applications/' . $resume_name;
                }
            }
        }
        if (isset($_FILES['cover_letter']) && $_FILES['cover_letter']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['cover_letter']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['pdf', 'doc', 'docx'])) {
                $cl_name = 'cover_' . $user_id . '_' . uniqid() . '.' . $ext;
                $cl_dest = $upload_dir . $cl_name;
                if (move_uploaded_file($_FILES['cover_letter']['tmp_name'], $cl_dest)) {
                    $cover_letter_path = 'assets/uploads/applications/' . $cl_name;
                }
            }
        }
        $stmt = $conn->prepare('INSERT INTO applications (user_id, opportunity_id, status, resume_path, cover_letter) VALUES (?, ?, ?, ?, ?)');
        $status = 'pending';
        if ($stmt->bind_param('iisss', $user_id, $opportunity_id, $status, $resume_path, $cover_letter_path) && $stmt->execute()) {
            $_SESSION['apply_message'] = 'Your application has been submitted!';
        } else {
            $_SESSION['apply_message'] = 'Failed to submit application.';
        }
        $stmt->close();
    }
    header('Location: opportunities.php');
    exit;
} else {
    header('Location: opportunities.php');
    exit;
}
