<?php
// db_connection.php

$servername = "localhost"; // Usually localhost
$username = "root"; // Default XAMPP MySQL username
$password = ""; // Default XAMPP MySQL password (empty by default)
$dbname = "project_management"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
