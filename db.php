<?php
// db.php - Database connection file

$host = 'localhost';     // Database host, usually localhost
$user = 'root';          // Database username
$pass = '';              // Database password
$dbname = 'expense_tracker'; // Database name

// Create a new MySQLi connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check if connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
