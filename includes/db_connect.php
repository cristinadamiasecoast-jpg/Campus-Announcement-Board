<?php
$servername = "sql206.infinityfree.com";   // MySQL Host Name
$username   = "if0_40071069";              // MySQL User Name
$password   = "T3y0dmoujw0fO";             // Your vPanel Password
$dbname     = "if0_40071069_campus_db";    // MySQL DB Name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}
?>
