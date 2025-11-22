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

if ($company_id && $opp_id) {
    $stmt = $conn->prepare('DELETE FROM opportunities WHERE id = ? AND company_id = ?');
    $stmt->bind_param('ii', $opp_id, $company_id);
    $stmt->execute();
    $stmt->close();
}
header('Location: opportunities.php?deleted=1');
exit;
