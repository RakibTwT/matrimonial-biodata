<?php
// config/config.php

$host = "localhost";
$user = "root";         // default for XAMPP
$pass = "";             // default empty in XAMPP
$db   = "matrimonial_biodata_db";

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Force UTF-8 encoding
$conn->set_charset("utf8mb4");
