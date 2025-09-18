<?php
// Database configuration
$host = "localhost:3307"; // Change to "localhost:3307" if you changed MySQL port in XAMPP
$user = "root";      // Default XAMPP username
$pass = "";          // Default XAMPP password is empty
$db   = "expense_tracker"; // The database you created in phpMyAdmin

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
