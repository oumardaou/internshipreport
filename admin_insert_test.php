<?php
// Run this ONCE to insert a test admin user, then delete this file for security.
require_once __DIR__ . '/config/db.php';

$name = 'Admin Test';
$email = 'admin@example.com';
$password = md5('admin123'); // Change to password_hash() for production
$role = 'admin';
$status = 'Active';
$created_at = date('Y-m-d H:i:s');

// Check if user already exists
$stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo 'Admin user already exists.';
    exit;
}
$stmt->close();

// Insert admin user
$stmt = $conn->prepare('INSERT INTO users (name, email, password, role, status, created_at) VALUES (?, ?, ?, ?, ?, ?)');
$stmt->bind_param('ssssss', $name, $email, $password, $role, $status, $created_at);
if ($stmt->execute()) {
    echo 'Test admin user inserted successfully!';
} else {
    echo 'Error inserting admin user: ' . $stmt->error;
}
$stmt->close();
$conn->close();
