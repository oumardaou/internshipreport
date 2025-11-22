<?php
// Database configuration
$host = 'localhost';
$db   = 'staigpiy_skillsbridge';
$user = 'root';
$pass = 'Omo99707199';

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
?>
