<?php
$host = 'localhost';
$user = 'root'; // Default XAMPP MySQL user
$pass = ''; // Default XAMPP MySQL password
$db_name = 'project_management';

$conn = new mysqli($host, $user, $pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

